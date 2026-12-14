<?php
/**
 * Faridpur Web Host - Admin Currency Management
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

// Handle Currency Add / Edit / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_currency'])) {
        $currId = (int)($_POST['curr_id'] ?? 0);
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $prefix = trim($_POST['prefix'] ?? '');
        $suffix = trim($_POST['suffix'] ?? '');
        $format = (int)($_POST['format'] ?? 1);
        $rate = (float)($_POST['rate'] ?? 1.00000);
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        if (empty($code)) {
            $err = "Currency code is required (e.g. BDT, USD).";
        } else {
            if ($isDefault) {
                // Remove default flag from all others
                $db->exec("UPDATE tblcurrencies SET `default` = 0");
                $rate = 1.00000; // Base currency rate must be 1.0
            }

            if ($currId > 0) {
                // Update
                $stmt = $db->prepare("UPDATE tblcurrencies SET code = ?, prefix = ?, suffix = ?, format = ?, rate = ?, `default` = ? WHERE id = ?");
                $stmt->execute([$code, $prefix, $suffix, $format, $rate, $isDefault, $currId]);
                $msg = "Currency [{$code}] updated successfully!";
            } else {
                // Insert
                $stmt = $db->prepare("INSERT INTO tblcurrencies (code, prefix, suffix, format, rate, `default`) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$code, $prefix, $suffix, $format, $rate, $isDefault]);
                $msg = "New currency [{$code}] added successfully!";
            }
        }
    } elseif (isset($_POST['delete_currency'])) {
        $delId = (int)($_POST['del_id'] ?? 0);
        $curr = $db->query("SELECT * FROM tblcurrencies WHERE id = {$delId}")->fetch(PDO::FETCH_ASSOC);
        if ($curr && $curr['default'] == 1) {
            $err = "Cannot delete the default base currency.";
        } elseif ($curr) {
            $db->prepare("DELETE FROM tblcurrencies WHERE id = ?")->execute([$delId]);
            $msg = "Currency [{$curr['code']}] deleted successfully!";
        }
    }
}

// Fetch all currencies
$currencies = $db->query("SELECT * FROM tblcurrencies ORDER BY `default` DESC, id ASC")->fetchAll(PDO::FETCH_ASSOC);

AdminLayout::header("Currencies & Exchange Rates", "currencies");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Currency & Exchange Rate Management</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Configure multi-currency pricing, display symbols, and live conversion rates for BDT and USD</p>
    </div>
    <button type="button" onclick="openAddModal()" class="btn-primary-admin">
        <i class="fas fa-plus mr-1"></i> Add New Currency
    </button>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if (!empty($err)): ?>
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <div style="padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Active Store Currencies</h3>
        <span style="font-size: 12.5px; color: #64748b;">Base Currency: <strong>BDT (৳)</strong></span>
    </div>

    <div style="overflow-x: auto;">
        <table class="table-modern" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; text-align: left;">
                    <th style="padding: 14px 20px;">Currency Code</th>
                    <th style="padding: 14px 16px;">Prefix Symbol</th>
                    <th style="padding: 14px 16px;">Suffix</th>
                    <th style="padding: 14px 16px;">Format Sample</th>
                    <th style="padding: 14px 16px;">Conversion Rate</th>
                    <th style="padding: 14px 16px;">Base Default</th>
                    <th style="padding: 14px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($currencies as $c): 
                    $isDef = ($c['default'] == 1);
                    $sample = $c['prefix'] . '1,500.00' . $c['suffix'];
                ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; font-size: 13px;">
                        <td style="padding: 14px 20px; font-weight: 800; color: #0f172a; font-size: 14px;">
                            <?= htmlspecialchars($c['code']) ?>
                        </td>
                        <td style="padding: 14px 16px; font-weight: 700; color: #16a34a; font-size: 15px;">
                            <?= htmlspecialchars($c['prefix'] ?: '-') ?>
                        </td>
                        <td style="padding: 14px 16px; color: #64748b;">
                            <?= htmlspecialchars($c['suffix'] ?: '-') ?>
                        </td>
                        <td style="padding: 14px 16px; font-family: monospace; font-size: 13px; font-weight: 600; color: #334155;">
                            <?= htmlspecialchars($sample) ?>
                        </td>
                        <td style="padding: 14px 16px; font-weight: 700; color: #0f172a;">
                            <?= number_format((float)$c['rate'], 5) ?>
                            <?php if (!$isDef): ?>
                                <small style="display: block; color: #64748b; font-size: 11px;">1 Base = <?= number_format((float)$c['rate'], 5) ?> <?= htmlspecialchars($c['code']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <?php if ($isDef): ?>
                                <span class="badge badge-green" style="padding: 4px 10px; border-radius: 50px; font-size: 11px; font-weight: 700;">Default Base</span>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-size: 12px;">Secondary</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 20px; text-align: right;">
                            <div style="display: inline-flex; gap: 6px;">
                                <button type="button" onclick='openEditModal(<?= json_encode($c) ?>)' class="btn-sm-act" title="Edit Currency">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <?php if (!$isDef): ?>
                                    <form method="POST" action="currencies.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to remove this currency?');">
                                        <input type="hidden" name="delete_currency" value="1">
                                        <input type="hidden" name="del_id" value="<?= $c['id'] ?>">
                                        <button type="submit" class="btn-sm-act" style="color: #dc2626; border-color: #fecaca;" title="Delete Currency">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Currency Add/Edit -->
<div id="currModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; width: 480px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <h3 id="modalTitle" style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 16px;">Add New Currency</h3>
        <form method="POST" action="currencies.php">
            <input type="hidden" name="save_currency" value="1">
            <input type="hidden" name="curr_id" id="currId" value="0">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">ISO Code (e.g. BDT, USD)</label>
                    <input type="text" name="code" id="currCode" required placeholder="BDT" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Prefix Symbol (e.g. ৳, $)</label>
                    <input type="text" name="prefix" id="currPrefix" placeholder="TK " class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Suffix (e.g. BDT, USD)</label>
                    <input type="text" name="suffix" id="currSuffix" placeholder=" BDT" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Exchange Rate (relative to base)</label>
                    <input type="number" step="0.00001" name="rate" id="currRate" value="1.00000" required class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="is_default" id="currDefault" value="1"> Set as Store Default Base Currency
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('currModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save Currency</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = "Add New Currency";
    document.getElementById('currId').value = "0";
    document.getElementById('currCode').value = "";
    document.getElementById('currPrefix').value = "";
    document.getElementById('currSuffix').value = "";
    document.getElementById('currRate').value = "1.00000";
    document.getElementById('currDefault').checked = false;
    document.getElementById('currModal').style.display = 'flex';
}

function openEditModal(c) {
    document.getElementById('modalTitle').innerText = "Edit Currency: " + c.code;
    document.getElementById('currId').value = c.id;
    document.getElementById('currCode').value = c.code;
    document.getElementById('currPrefix').value = c.prefix;
    document.getElementById('currSuffix').value = c.suffix;
    document.getElementById('currRate').value = c.rate;
    document.getElementById('currDefault').checked = (c.default == 1);
    document.getElementById('currModal').style.display = 'flex';
}
</script>

<?php
AdminLayout::footer();
?>
