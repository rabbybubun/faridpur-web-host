<?php
/**
 * Faridpur Web Host - Admin Client Directory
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
$search = trim($_GET['q'] ?? '');
$msg = '';

// Handle Add Client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
    $fn = trim($_POST['firstname'] ?? '');
    $ln = trim($_POST['lastname'] ?? '');
    $em = trim($_POST['email'] ?? '');
    $ph = trim($_POST['phone'] ?? '');
    $co = trim($_POST['company'] ?? '');
    $pw = trim($_POST['password'] ?? '');

    if (!empty($fn) && !empty($em) && !empty($pw)) {
        $hashed = password_hash($pw, PASSWORD_BCRYPT);
        $db->prepare("INSERT INTO tblclients (firstname, lastname, companyname, email, phonenumber, password, datecreated, status) VALUES (?, ?, ?, ?, ?, '', CURDATE(), 'Active')")->execute([$fn, $ln, $co, $em, $ph]);
        $cid = $db->lastInsertId();

        $db->prepare("INSERT INTO tblusers (first_name, last_name, email, password, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())")->execute([$fn, $ln, $em, $hashed]);
        $uid = $db->lastInsertId();

        $db->prepare("INSERT INTO tblusers_clients (auth_user_id, client_id, created_at, updated_at) VALUES (?, ?, NOW(), NOW())")->execute([$uid, $cid]);
        $msg = "Client {$fn} {$ln} (#{$cid}) added successfully!";
    }
}

// Handle Delete Client (cascade all related data)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_client'])) {
    $delId = (int)($_POST['client_id'] ?? 0);
    if ($delId > 0) {
        // Get auth_user_id(s) linked to this client before deleting links
        $authStmt = $db->prepare("SELECT auth_user_id FROM tblusers_clients WHERE client_id = ?");
        $authStmt->execute([$delId]);
        $authUserIds = $authStmt->fetchAll(PDO::FETCH_COLUMN);

        // Get hosting IDs for addon cleanup
        $hostStmt = $db->prepare("SELECT id FROM tblhosting WHERE userid = ?");
        $hostStmt->execute([$delId]);
        $hostingIds = $hostStmt->fetchAll(PDO::FETCH_COLUMN);

        // Get invoice IDs for invoice items cleanup
        $invStmt = $db->prepare("SELECT id FROM tblinvoices WHERE userid = ?");
        $invStmt->execute([$delId]);
        $invoiceIds = $invStmt->fetchAll(PDO::FETCH_COLUMN);

        // Get ticket IDs for ticket replies cleanup
        $tickStmt = $db->prepare("SELECT id FROM tbltickets WHERE userid = ?");
        $tickStmt->execute([$delId]);
        $ticketIds = $tickStmt->fetchAll(PDO::FETCH_COLUMN);

        $db->beginTransaction();
        try {
            // Delete hosting addons linked to client's services
            if (!empty($hostingIds)) {
                $phIds = implode(',', array_map('intval', $hostingIds));
                $db->exec("DELETE FROM tblhostingaddons WHERE hostingid IN ({$phIds})");
            }

            // Delete invoice items linked to client's invoices
            if (!empty($invoiceIds)) {
                $piIds = implode(',', array_map('intval', $invoiceIds));
                $db->exec("DELETE FROM tblinvoiceitems WHERE invoiceid IN ({$piIds})");
            }

            // Delete ticket replies linked to client's tickets
            if (!empty($ticketIds)) {
                $ptIds = implode(',', array_map('intval', $ticketIds));
                $db->exec("DELETE FROM tblticketreplies WHERE tid IN ({$ptIds})");
            }

            // Tables with userid = client id
            $userIdTables = [
                'tblaccounts','tblactivitylog','tblbillableitems','tblclientsfiles',
                'tblcontacts','tbldomains','tblemails','tblhosting',
                'tblhostingaddons','tblinvoiceitems','tblinvoices',
                'tblmarketing_consent','tblnotes','tblorders','tblpaymethods',
                'tblquotes','tblsslorders','tblticketreplies','tbltickets',
                'tblupgrades','mod_kyc_submissions'
            ];
            foreach ($userIdTables as $tbl) {
                try { $db->prepare("DELETE FROM {$tbl} WHERE userid = ?")->execute([$delId]); } catch (\Exception $e) {}
            }

            // Tables with clientid
            $clientidTables = ['tblaffiliates','tblcredit'];
            foreach ($clientidTables as $tbl) {
                try { $db->prepare("DELETE FROM {$tbl} WHERE clientid = ?")->execute([$delId]); } catch (\Exception $e) {}
            }

            // Tables with client_id
            $clientIdTables = [
                'fwh_email_accounts','fwh_kyc_verifications',
                'mod_client_cancelled_records','mod_client_support_pins',
                'mod_domainsreseller_assigned_domains','mod_domainsreseller_clients',
                'mod_domainsreseller_logs','mod_domainsreseller_pricing',
                'tblauthn_account_links','tblbillingnoteitems','tblbillingnotes',
                'tbloauthserver_access_tokens','tbloauthserver_auth_codes',
                'tbloauthserver_client_scopes','tbloauthserver_user_authz',
                'tblservicedata','tblusers_clients','tbluser_invites'
            ];
            foreach ($clientIdTables as $tbl) {
                try { $db->prepare("DELETE FROM {$tbl} WHERE client_id = ?")->execute([$delId]); } catch (\Exception $e) {}
            }

            // Delete linked auth users from tblusers
            if (!empty($authUserIds)) {
                foreach ($authUserIds as $auid) {
                    // Only delete if not linked to any other client
                    $otherLinks = $db->prepare("SELECT COUNT(*) FROM tblusers_clients WHERE auth_user_id = ?");
                    $otherLinks->execute([$auid]);
                    if ((int)$otherLinks->fetchColumn() === 0) {
                        $db->prepare("DELETE FROM tblusers WHERE id = ?")->execute([$auid]);
                    }
                }
            }

            // Finally delete the client record
            $db->prepare("DELETE FROM tblclients WHERE id = ?")->execute([$delId]);

            $db->commit();
            $msg = "Client #{$delId} and all related data permanently deleted.";
        } catch (\Exception $e) {
            $db->rollBack();
            $msg = "Error deleting client #{$delId}: " . $e->getMessage();
        }
    }
}

// Smart Search Interceptor
if (!empty($search)) {
    $cleanPin = preg_replace('/\s+/', '', $search);
    
    // 1. Check 6-digit Support PIN lookup
    if (ctype_digit($cleanPin) && strlen($cleanPin) >= 4 && strlen($cleanPin) <= 8) {
        try {
            $pinCheck = $db->prepare("SELECT client_id FROM mod_client_support_pins WHERE pin = ? LIMIT 1");
            $pinCheck->execute([$cleanPin]);
            $pinRow = $pinCheck->fetch();
            if ($pinRow && !empty($pinRow['client_id'])) {
                header("Location: clientsummary.php?id=" . (int)$pinRow['client_id'] . "&msg=" . urlencode("Verified Client by Support PIN: #{$cleanPin}"));
                exit;
            }
        } catch (\Exception $e) {}
    }

    // 2. Check exact client ID (#ID or ID)
    if (preg_match('/^#?(\d+)$/', $search, $m)) {
        $checkId = (int)$m[1];
        $idCheck = $db->query("SELECT id FROM tblclients WHERE id = {$checkId} LIMIT 1")->fetch();
        if ($idCheck) {
            header("Location: clientsummary.php?id=" . $checkId);
            exit;
        }
    }

    // 3. Check domain name search (e.g. domain.com)
    if (strpos($search, '.') !== false) {
        $domCheck = $db->prepare("SELECT userid FROM tbldomains WHERE domain LIKE ? LIMIT 1");
        $domCheck->execute(["%{$search}%"]);
        $domRow = $domCheck->fetch();
        if ($domRow && !empty($domRow['userid'])) {
            header("Location: clientsummary.php?id=" . (int)$domRow['userid'] . "&msg=" . urlencode("Client located for domain: {$search}"));
            exit;
        }
    }
}

// Query Clients
$sql = "
    SELECT c.*, 
        (SELECT COUNT(*) FROM tblhosting WHERE userid = c.id) AS services_count,
        (SELECT COUNT(*) FROM tbldomains WHERE userid = c.id) AS domains_count,
        (SELECT COUNT(*) FROM tblinvoices WHERE userid = c.id AND status = 'Unpaid') AS unpaid_count
    FROM tblclients c
";
$params = [];
if (!empty($search)) {
    $sql .= " WHERE c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ? OR c.companyname LIKE ? OR c.phonenumber LIKE ?";
    $term = "%{$search}%";
    $params = [$term, $term, $term, $term, $term];
}
$sql .= " ORDER BY c.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$clients = $stmt->fetchAll();

AdminLayout::header("Clients", "clients");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Client Management</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Total <?= count($clients) ?> clients registered in system</p>
    </div>

    <div style="display: flex; gap: 10px;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search name, email, phone..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 240px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search)): ?>
                <a href="clients.php" class="btn-topbar">Clear</a>
            <?php endif; ?>
        </form>
        <button type="button" onclick="document.getElementById('addClientBox').style.display='block'" class="btn-primary-admin">
            <i class="fas fa-user-plus"></i> Add New Client
        </button>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Add Client Box -->
<div id="addClientBox" style="display: none; background: #ffffff; border: 1.5px solid #1b5eaf; border-radius: 14px; padding: 25px; margin-bottom: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.06);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-user-plus" style="color: #1b5eaf;"></i> Add New Client</h3>
        <button type="button" onclick="document.getElementById('addClientBox').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">&times;</button>
    </div>
    <form method="POST" action="">
        <input type="hidden" name="add_client" value="1">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 16px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">First Name *</label>
                <input type="text" name="firstname" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Last Name</label>
                <input type="text" name="lastname" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Email Address *</label>
                <input type="email" name="email" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Phone Number</label>
                <input type="text" name="phone" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Company Name</label>
                <input type="text" name="company" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Password *</label>
                <input type="password" name="password" required placeholder="Min 6 characters" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
        </div>
        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> Save Client</button>
    </form>
</div>

<!-- Table Card -->
<div class="panel-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client Name / Company</th>
                <th>Email Address</th>
                <th>Phone</th>
                <th>Active Services</th>
                <th>Domains</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clients)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        No clients found matching your search.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($clients as $c): ?>
                    <tr>
                        <td><strong>#<?= $c['id'] ?></strong></td>
                        <td>
                            <a href="clientsummary.php?id=<?= $c['id'] ?>" style="color: #0f172a; text-decoration: none;">
                                <strong style="color: #0f172a; font-size: 14px;"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?></strong>
                            </a>
                            <?php if (!empty($c['companyname'])): ?>
                                <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($c['companyname']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="mailto:<?= htmlspecialchars($c['email']) ?>" style="color: #1b5eaf; text-decoration: none;">
                                <?= htmlspecialchars($c['email']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($c['phonenumber'] ?: '-') ?></td>
                        <td>
                            <span style="font-weight: 700; color: #16a34a;"><?= $c['services_count'] ?></span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #0891b2;"><?= $c['domains_count'] ?></span>
                        </td>
                        <td>
                            <span class="badge-status badge-<?= strtolower($c['status']) ?>"><?= htmlspecialchars($c['status']) ?></span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                <a href="clientsummary.php?id=<?= $c['id'] ?>" class="btn-sm-act" title="View 360 Client Summary" style="font-weight:700;">
                                    <i class="fas fa-id-badge" style="color:#1b5eaf;"></i> Summary
                                </a>
                                <a href="loginasclient.php?id=<?= $c['id'] ?>" target="_blank" class="btn-sm-act" title="Login as Client into portal" style="color: #00b074; font-weight:700;">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                <a href="services.php?client_id=<?= $c['id'] ?>" class="btn-sm-act" title="View Services">
                                    <i class="fas fa-server"></i> Services
                                </a>
                                <a href="invoices.php?client_id=<?= $c['id'] ?>" class="btn-sm-act" title="View Invoices">
                                    <i class="fas fa-file-invoice"></i> Invoices
                                </a>
                                <button type="button" onclick="confirmDeleteClient(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['firstname'] . ' ' . $c['lastname']), ENT_QUOTES) ?>')" class="btn-sm-act" title="Delete Client & All Data" style="color: #dc2626; border-color: #fecaca; background: #fef2f2; cursor: pointer;">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Delete Client Confirmation Modal -->
<div id="deleteClientModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:30px; max-width:460px; width:90%; box-shadow:0 25px 60px rgba(0,0,0,0.2); text-align:center;">
        <div style="width:64px; height:64px; background:#fef2f2; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
            <i class="fas fa-exclamation-triangle" style="font-size:28px; color:#dc2626;"></i>
        </div>
        <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:0 0 8px;">Delete Client Permanently?</h3>
        <p style="font-size:13.5px; color:#64748b; margin:0 0 6px;">You are about to delete:</p>
        <p id="deleteClientName" style="font-size:15px; font-weight:700; color:#dc2626; margin:0 0 16px;"></p>
        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:14px; margin-bottom:20px; text-align:left;">
            <p style="font-size:12.5px; font-weight:700; color:#991b1b; margin:0 0 8px;"><i class="fas fa-skull-crossbones"></i> This will permanently delete:</p>
            <ul style="font-size:12px; color:#991b1b; margin:0; padding-left:18px; line-height:1.8;">
                <li>All services & hosting accounts</li>
                <li>All domains & DNS records</li>
                <li>All invoices & billing records</li>
                <li>All support tickets & replies</li>
                <li>All emails, notes & activity logs</li>
                <li>KYC verifications, affiliates & reseller data</li>
                <li>OAuth tokens & user login credentials</li>
            </ul>
        </div>
        <form method="POST" action="" id="deleteClientForm">
            <input type="hidden" name="delete_client" value="1">
            <input type="hidden" name="client_id" id="deleteClientId" value="">
            <div style="display:flex; gap:10px; justify-content:center;">
                <button type="button" onclick="document.getElementById('deleteClientModal').style.display='none'" style="padding:10px 24px; background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; border-radius:10px; font-size:13.5px; font-weight:700; cursor:pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding:10px 24px; background:#dc2626; color:#fff; border:none; border-radius:10px; font-size:13.5px; font-weight:700; cursor:pointer;">
                    <i class="fas fa-trash-alt"></i> Yes, Delete Forever
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDeleteClient(clientId, clientName) {
    document.getElementById('deleteClientId').value = clientId;
    document.getElementById('deleteClientName').textContent = '#' + clientId + ' — ' + clientName;
    document.getElementById('deleteClientModal').style.display = 'flex';
}
</script>

<?php AdminLayout::footer(); ?>
