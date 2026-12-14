<?php
/**
 * Faridpur Web Host - Admin Reseller Management
 * Manage resellers, credit balances, allowed IPs, API keys, and domain assignments
 */
require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    $cid = (int)($_POST['client_id'] ?? 0);

    if ($act === 'add_reseller' && $cid > 0) {
        $grp = (int)($_POST['group_id'] ?? 0);
        $ips = trim($_POST['allowed_ips'] ?? '');
        $key = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
        $chk = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ? LIMIT 1");
        $chk->execute([$cid]);
        if ($chk->fetch()) {
            $db->prepare("UPDATE mod_domainsreseller_clients SET status = 'active', group_id = ?, allowed_ips = ?, updated_at = NOW() WHERE client_id = ?")
               ->execute([$grp, $ips, $cid]);
            $msg = "Existing reseller #{$cid} updated and activated.";
        } else {
            $db->prepare("INSERT INTO mod_domainsreseller_clients (client_id, group_id, api_key, allowed_ips, status, setup_fee_paid, invoice_id, created_at, updated_at) VALUES (?, ?, ?, ?, 'active', 1, 0, NOW(), NOW())")
               ->execute([$cid, $grp, $key, $ips]);
            $msg = "Reseller account activated for Client #{$cid}!";
        }
    } elseif ($act === 'toggle_status' && $cid > 0) {
        $newStatus = ($_POST['new_status'] === 'active') ? 'active' : 'suspended';
        $db->prepare("UPDATE mod_domainsreseller_clients SET status = ?, updated_at = NOW() WHERE client_id = ?")
           ->execute([$newStatus, $cid]);
        $msg = "Reseller #{$cid} status changed to {$newStatus}.";
    } elseif ($act === 'adjust_credit' && $cid > 0) {
        $amt = (float)($_POST['amount'] ?? 0);
        $mode = ($_POST['mode'] ?? 'add') === 'deduct' ? -1 : 1;
        $note = trim($_POST['note'] ?? 'Admin Reseller Credit Adjustment');
        if ($amt > 0) {
            $delta = $amt * $mode;
            $cur = (float)$db->query("SELECT credit FROM tblclients WHERE id = {$cid}")->fetchColumn();
            $newCred = max(0, $cur + $delta);
            $db->prepare("UPDATE tblclients SET credit = ? WHERE id = ?")->execute([$newCred, $cid]);
            $db->prepare("INSERT INTO tblcredit (clientid, date, description, amount) VALUES (?, CURDATE(), ?, ?)")
               ->execute([$cid, $note, $delta]);
            $msg = "Credit updated for Client #{$cid}. New balance: TK " . number_format($newCred, 2);
        }
    } elseif ($act === 'update_reseller' && $cid > 0) {
        $grp = (int)($_POST['group_id'] ?? 0);
        $ips = trim($_POST['allowed_ips'] ?? '');
        $db->prepare("UPDATE mod_domainsreseller_clients SET group_id = ?, allowed_ips = ?, updated_at = NOW() WHERE client_id = ?")
           ->execute([$grp, $ips, $cid]);
        $msg = "Reseller #{$cid} settings saved.";
    } elseif ($act === 'regen_key' && $cid > 0) {
        $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
        $db->prepare("UPDATE mod_domainsreseller_clients SET api_key = ?, updated_at = NOW() WHERE client_id = ?")
           ->execute([$newKey, $cid]);
        $msg = "New API Key generated for Reseller #{$cid}.";
    } elseif ($act === 'assign_domain' && $cid > 0) {
        $domName = strtolower(trim($_POST['domain'] ?? ''));
        $dRow = $db->prepare("SELECT id, domain FROM tbldomains WHERE domain = ? AND userid = ? LIMIT 1");
        $dRow->execute([$domName, $cid]);
        $dr = $dRow->fetch();
        if ($dr) {
            $chk = $db->prepare("SELECT id FROM mod_domainsreseller_assigned_domains WHERE domain = ? AND client_id = ?");
            $chk->execute([$domName, $cid]);
            if (!$chk->fetch()) {
                $db->prepare("INSERT INTO mod_domainsreseller_assigned_domains (client_id, domain_id, domain, assigned_at) VALUES (?, ?, ?, NOW())")
                   ->execute([$cid, $dr['id'], $domName]);
            }
            $msg = "Assigned {$domName} to Reseller #{$cid}.";
        } else {
            $err = "Domain '{$domName}' not found under Client #{$cid}.";
        }
    }
}

$resellers = $db->query("
    SELECT r.*, c.firstname, c.lastname, c.email, c.credit,
           (SELECT COUNT(*) FROM mod_domainsreseller_assigned_domains a WHERE a.client_id = r.client_id) AS assigned_count,
           (SELECT COUNT(*) FROM tbldomains d WHERE d.userid = r.client_id) AS total_domains
    FROM mod_domainsreseller_clients r
    LEFT JOIN tblclients c ON c.id = r.client_id
    ORDER BY r.id DESC
")->fetchAll();

$groups = [];
try {
    $groups = $db->query("SELECT id, name FROM mod_domainsreseller_groups ORDER BY name ASC")->fetchAll();
} catch (\Throwable $e) {}

$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY id DESC")->fetchAll();

AdminLayout::header("Reseller Management", "resellers");
?>

<?php if ($msg): ?>
    <div style="background: #dcfce7; color: #15803d; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>
<?php if ($err): ?>
    <div style="background: #fee2e2; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0; font-size: 20px; font-weight: 800; color: #0f172a;">Domain Resellers (<?= count($resellers) ?>)</h2>
        <p style="margin: 4px 0 0; font-size: 13px; color: #64748b;">Control reseller status, credit balances, API keys, IP whitelists, and assigned domains.</p>
    </div>
    <button type="button" onclick="document.getElementById('addResellerModal').style.display='flex'" style="background: #0284c7; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">
        <i class="fas fa-user-plus"></i> Add / Activate Reseller
    </button>
</div>

<div class="panel-card" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden;">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 12px 16px;">Reseller</th>
                <th style="padding: 12px 16px;">Credit Balance</th>
                <th style="padding: 12px 16px;">Domains</th>
                <th style="padding: 12px 16px;">API Key &amp; Allowed IPs</th>
                <th style="padding: 12px 16px;">Status</th>
                <th style="padding: 12px 16px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resellers as $r): ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 12px 16px;">
                        <a href="clientsummary.php?id=<?= (int)$r['client_id'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                            <?= htmlspecialchars(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')) ?: 'Client #' . $r['client_id']) ?>
                        </a>
                        <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($r['email'] ?? '') ?> (ID: #<?= (int)$r['client_id'] ?>)</div>
                    </td>
                    <td style="padding: 12px 16px; font-weight: 800; color: #00b074;">
                        TK <?= number_format((float)($r['credit'] ?? 0), 2) ?>
                    </td>
                    <td style="padding: 12px 16px;">
                        <strong><?= (int)$r['assigned_count'] ?></strong> assigned / <?= (int)$r['total_domains'] ?> total
                    </td>
                    <td style="padding: 12px 16px;">
                        <code style="font-size: 11.5px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?= htmlspecialchars($r['api_key'] ?? '') ?></code>
                        <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">IPs: <?= htmlspecialchars($r['allowed_ips'] ?: 'Any (*)') ?></div>
                    </td>
                    <td style="padding: 12px 16px;">
                        <span style="padding: 4px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 700; background: <?= $r['status'] === 'active' ? '#dcfce7' : '#fee2e2' ?>; color: <?= $r['status'] === 'active' ? '#15803d' : '#b91c1c' ?>;">
                            <?= ucfirst(htmlspecialchars($r['status'])) ?>
                        </span>
                    </td>
                    <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                        <button type="button" onclick='openCreditModal(<?= (int)$r["client_id"] ?>, <?= json_encode($r["email"] ?? "") ?>)' class="btn-topbar" style="font-size: 11.5px; padding: 5px 8px;" title="Adjust Credit">
                            <i class="fas fa-wallet"></i> Credit
                        </button>
                        <button type="button" onclick='openEditReseller(<?= json_encode(["client_id" => (int)$r["client_id"], "group_id" => (int)$r["group_id"], "allowed_ips" => $r["allowed_ips"], "email" => $r["email"]]) ?>)' class="btn-topbar" style="font-size: 11.5px; padding: 5px 8px;" title="Edit Settings">
                            <i class="fas fa-cog"></i>
                        </button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Regenerate API key for this reseller?');">
                            <input type="hidden" name="action" value="regen_key">
                            <input type="hidden" name="client_id" value="<?= (int)$r['client_id'] ?>">
                            <button type="submit" class="btn-topbar" style="font-size: 11.5px; padding: 5px 8px;" title="Regenerate API Key"><i class="fas fa-key"></i></button>
                        </form>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="client_id" value="<?= (int)$r['client_id'] ?>">
                            <input type="hidden" name="new_status" value="<?= $r['status'] === 'active' ? 'suspended' : 'active' ?>">
                            <button type="submit" class="btn-topbar" style="font-size: 11.5px; padding: 5px 8px; color: <?= $r['status'] === 'active' ? '#dc2626' : '#16a34a' ?>;" title="<?= $r['status'] === 'active' ? 'Suspend' : 'Activate' ?>">
                                <i class="fas <?= $r['status'] === 'active' ? 'fa-ban' : 'fa-check' ?>"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Reseller Modal -->
<div id="addResellerModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:460px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Add / Activate Reseller</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_reseller">
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Select Client</label>
                <select name="client_id" required style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px;">
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Pricing Group</label>
                <select name="group_id" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="0">Default Reseller Pricing</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:16px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Allowed IPs (comma-separated, blank = any)</label>
                <input type="text" name="allowed_ips" placeholder="e.g. 147.124.212.50" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('addResellerModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Activate</button>
            </div>
        </form>
    </div>
</div>

<!-- Credit Modal -->
<div id="creditModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:420px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Adjust Reseller Credit (<span id="credEmail"></span>)</h3>
        <form method="POST">
            <input type="hidden" name="action" value="adjust_credit">
            <input type="hidden" name="client_id" id="credCid" value="0">
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Action</label>
                <select name="mode" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="add">Add Credit (+)</option>
                    <option value="deduct">Deduct Credit (-)</option>
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Amount (BDT)</label>
                <input type="number" step="0.01" name="amount" required style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Note</label>
                <input type="text" name="note" value="Admin Reseller Credit Adjustment" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('creditModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#00b074; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Apply</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Reseller Modal -->
<div id="editResellerModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:440px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Edit Reseller (<span id="edResEmail"></span>)</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update_reseller">
            <input type="hidden" name="client_id" id="edResCid" value="0">
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Pricing Group</label>
                <select name="group_id" id="edResGrp" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="0">Default Reseller Pricing</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:16px;">
                <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Allowed IPs</label>
                <input type="text" name="allowed_ips" id="edResIps" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editResellerModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreditModal(cid, email) {
    document.getElementById('credCid').value = cid;
    document.getElementById('credEmail').innerText = email;
    document.getElementById('creditModal').style.display = 'flex';
}
function openEditReseller(r) {
    document.getElementById('edResCid').value = r.client_id;
    document.getElementById('edResEmail').innerText = r.email || ('#' + r.client_id);
    document.getElementById('edResGrp').value = r.group_id || 0;
    document.getElementById('edResIps').value = r.allowed_ips || '';
    document.getElementById('editResellerModal').style.display = 'flex';
}
</script>
<?php AdminLayout::footer(); ?>
