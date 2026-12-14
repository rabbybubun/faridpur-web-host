<?php
/**
 * Faridpur Web Host - Admin 360° Client Summary Hub
 * Comprehensive WHMCS-style profile view and management for a single client.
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
$adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';
$msg = '';
$err = '';

$clientId = (int)($_GET['id'] ?? 0);
if ($clientId <= 0) {
    header("Location: clients.php");
    exit;
}

// Fetch Client Info
$stmt = $db->prepare("SELECT * FROM tblclients WHERE id = ? LIMIT 1");
$stmt->execute([$clientId]);
$client = $stmt->fetch();

if (!$client) {
    die("Client not found.");
}

// Handle Profile Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $fn = trim($_POST['firstname'] ?? '');
        $ln = trim($_POST['lastname'] ?? '');
        $em = trim($_POST['email'] ?? '');
        $ph = trim($_POST['phonenumber'] ?? '');
        $co = trim($_POST['companyname'] ?? '');
        $st = trim($_POST['status'] ?? 'Active');
        $pw = trim($_POST['new_password'] ?? '');

        if (!empty($fn) && !empty($em)) {
            if (!empty($pw)) {
                $hash = password_hash($pw, PASSWORD_BCRYPT);
                $up = $db->prepare("UPDATE tblclients SET firstname = ?, lastname = ?, email = ?, phonenumber = ?, companyname = ?, status = ?, password = ? WHERE id = ?");
                $up->execute([$fn, $ln, $em, $ph, $co, $st, $hash, $clientId]);
            } else {
                $up = $db->prepare("UPDATE tblclients SET firstname = ?, lastname = ?, email = ?, phonenumber = ?, companyname = ?, status = ? WHERE id = ?");
                $up->execute([$fn, $ln, $em, $ph, $co, $st, $clientId]);
            }
            $msg = "Client profile updated successfully!";
            // Refresh client
            $stmt->execute([$clientId]);
            $client = $stmt->fetch();
        } else {
            $err = "First name and Email are required.";
        }
    } elseif (isset($_POST['quick_kyc_action'])) {
        $kycStatus = trim($_POST['kyc_status']);
        $db->prepare("UPDATE fwh_kyc_verifications SET status = ?, reviewed_by = ?, reviewed_at = NOW() WHERE client_id = ?")
           ->execute([$kycStatus, $adminUser, $clientId]);
        $msg = "Client KYC status updated to " . ucfirst($kycStatus) . ".";
    } elseif (isset($_POST['manage_credit'])) {
        $creditAmount = (float)($_POST['credit_amount'] ?? 0);
        $creditType = trim($_POST['credit_type'] ?? 'add');
        $creditDesc = trim($_POST['credit_desc'] ?? 'Credit Adjustment / Deposit Top-Up');
        $gateway = trim($_POST['credit_gateway'] ?? 'bKash');
        $trxid = trim($_POST['credit_trxid'] ?? '');

        if ($creditAmount > 0) {
            if ($creditType === 'remove') {
                $deduct = min($creditAmount, (float)$client['credit']);
                $db->prepare("UPDATE tblclients SET credit = credit - ? WHERE id = ?")->execute([$deduct, $clientId]);
                $db->prepare("INSERT INTO tblcredit (clientid, date, description, amount) VALUES (?, CURDATE(), ?, ?)")
                   ->execute([$clientId, "Credit Deduction: {$creditDesc}", -$deduct]);
                $msg = "Deducted TK " . number_format($deduct, 2) . " from client balance.";
            } else {
                $db->prepare("UPDATE tblclients SET credit = credit + ? WHERE id = ?")->execute([$creditAmount, $clientId]);
                $fullDesc = $creditDesc . ($trxid ? " (TrxID: {$trxid} via {$gateway})" : "");
                $db->prepare("INSERT INTO tblcredit (clientid, date, description, amount) VALUES (?, CURDATE(), ?, ?)")
                   ->execute([$clientId, $fullDesc, $creditAmount]);

                if (!empty($trxid)) {
                    $accDesc = "Deposit Top-Up for Client #{$clientId} via {$gateway} (TrxID: {$trxid})";
                    $db->prepare("
                        INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, rate, transid, invoiceid)
                        VALUES (?, 2, ?, NOW(), ?, ?, 0.00, 0.00, 1.00000, ?, 0)
                    ")->execute([$clientId, $gateway, $accDesc, $creditAmount, $trxid]);
                }
                $msg = "Successfully added TK " . number_format($creditAmount, 2) . " to client deposit balance!";
            }
            $stmt->execute([$clientId]);
            $client = $stmt->fetch();
        } else {
            $err = "Amount must be greater than zero.";
        }
    }
}

// Client Metrics
$servicesCount = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE userid = {$clientId}")->fetchColumn();
$domainsCount = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE userid = {$clientId}")->fetchColumn();
$unpaidInvoices = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE userid = {$clientId} AND status = 'Unpaid'")->fetchColumn();
$unpaidTotal = (float)$db->query("SELECT SUM(total) FROM tblinvoices WHERE userid = {$clientId} AND status = 'Unpaid'")->fetchColumn();
$totalSpent = (float)$db->query("SELECT SUM(total) FROM tblinvoices WHERE userid = {$clientId} AND status = 'Paid'")->fetchColumn();
$ticketsCount = (int)$db->query("SELECT COUNT(*) FROM tbltickets WHERE userid = {$clientId}")->fetchColumn();

// Fetch Client Items
$services = $db->query("
    SELECT h.*, p.name as package_name, p.servertype
    FROM tblhosting h
    LEFT JOIN tblproducts p ON h.packageid = p.id
    WHERE h.userid = {$clientId}
    ORDER BY h.id DESC
")->fetchAll();

$domains = $db->query("SELECT * FROM tbldomains WHERE userid = {$clientId} ORDER BY id DESC")->fetchAll();
$invoices = $db->query("SELECT * FROM tblinvoices WHERE userid = {$clientId} ORDER BY id DESC LIMIT 20")->fetchAll();
$tickets = $db->query("
    SELECT t.*, d.name as dept_name
    FROM tbltickets t
    LEFT JOIN tblticketdepartments d ON t.did = d.id
    WHERE t.userid = {$clientId}
    ORDER BY t.id DESC LIMIT 15
")->fetchAll();

// KYC Info
$kycInfo = null;
try {
    $kStmt = $db->prepare("SELECT * FROM fwh_kyc_verifications WHERE client_id = ? LIMIT 1");
    $kStmt->execute([$clientId]);
    $kycInfo = $kStmt->fetch();
} catch (\Exception $e) {}

// Support PIN Info
$supportPinRow = null;
try {
    $pinStmt = $db->prepare("SELECT pin FROM mod_client_support_pins WHERE client_id = ? LIMIT 1");
    $pinStmt->execute([$clientId]);
    $supportPinRow = $pinStmt->fetch();
} catch (\Exception $e) {}

// Reseller Status & Group
$resellerRow = null;
try {
    $rStmt = $db->prepare("
        SELECT r.*, g.name AS group_name 
        FROM mod_domainsreseller_clients r 
        LEFT JOIN mod_domainsreseller_groups g ON r.group_id = g.id 
        WHERE r.client_id = ? LIMIT 1
    ");
    $rStmt->execute([$clientId]);
    $resellerRow = $rStmt->fetch();
} catch (\Exception $e) {}

// Credit History
$creditHistory = [];
try {
    $crStmt = $db->prepare("SELECT * FROM tblcredit WHERE clientid = ? ORDER BY id DESC LIMIT 50");
    $crStmt->execute([$clientId]);
    $creditHistory = $crStmt->fetchAll();
} catch (\Exception $e) {}

AdminLayout::header("Client Summary: " . htmlspecialchars($client['firstname'] . ' ' . $client['lastname']), "clients");
?>

<style>
    .client-header-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .client-profile-main {
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .client-avatar-large {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: linear-gradient(135deg, #1b5eaf, #0d3a73);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(27,94,175,0.25);
    }
    .client-name-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .client-meta-line {
        color: #64748b;
        font-size: 14px;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .client-meta-line span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .client-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-login-client {
        background: #00b074;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 6px rgba(0,176,116,0.25);
        transition: all 0.2s;
    }
    .btn-login-client:hover {
        background: #009963;
        color: #ffffff;
        transform: translateY(-1px);
    }
    .btn-edit-profile {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13.5px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-edit-profile:hover {
        background: #e2e8f0;
    }

    /* Stats Grid */
    .client-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .stat-card-mini {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .stat-mini-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .stat-mini-val {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .stat-mini-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Tabs Bar */
    .fwh-tabs-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 20px;
        overflow-x: auto;
    }
    .fwh-tab-btn {
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        border: none;
        background: transparent;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .fwh-tab-btn:hover {
        color: #1b5eaf;
    }
    .fwh-tab-btn.active {
        color: #1b5eaf;
        border-bottom-color: #1b5eaf;
        font-weight: 700;
    }
    .tab-badge {
        font-size: 11px;
        padding: 2px 7px;
        border-radius: 10px;
        background: #e2e8f0;
        color: #475569;
    }

    /* Content Cards & Tables */
    .summary-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    .summary-card-header {
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .summary-card-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .fwh-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .fwh-table th {
        text-align: left;
        padding: 12px 16px;
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }
    .fwh-table td {
        padding: 13px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }
    .fwh-table tr:hover td {
        background: #f8fafc;
    }

    /* Badges */
    .badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
    }
    .badge-success { background: #dcfce7; color: #15803d; }
    .badge-warning { background: #fef3c7; color: #b45309; }
    .badge-danger { background: #fee2e2; color: #b91c1c; }
    .badge-info { background: #e0f2fe; color: #0369a1; }
    .badge-secondary { background: #f1f5f9; color: #475569; }

    /* Modal styling */
    .fwh-modal {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15,23,42,0.6);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .fwh-modal.active { display: flex; }
    .fwh-modal-content {
        background: #ffffff;
        border-radius: 14px;
        max-width: 600px;
        width: 100%;
        padding: 24px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    }
</style>

<?php if ($msg): ?>
    <div style="background: #dcfce7; color: #15803d; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if ($err): ?>
    <div style="background: #fee2e2; color: #b91c1c; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<!-- Client Header Profile -->
<div class="client-header-card">
    <div class="client-profile-main">
        <div class="client-avatar-large">
            <?= strtoupper(substr($client['firstname'], 0, 1)) ?>
        </div>
        <div>
            <div class="client-name-title">
                <?= htmlspecialchars($client['firstname'] . ' ' . $client['lastname']) ?>
                <span class="badge <?= $client['status'] === 'Active' ? 'badge-success' : 'badge-danger' ?>">
                    <?= htmlspecialchars($client['status']) ?>
                </span>
                <?php if ($kycInfo && $kycInfo['status'] === 'verified'): ?>
                    <span class="badge badge-success" title="Verified Identity"><i class="fas fa-check-circle"></i> KYC Verified</span>
                <?php else: ?>
                    <span class="badge badge-warning" title="KYC Unverified / Pending"><i class="fas fa-clock"></i> KYC Pending</span>
                <?php endif; ?>
                <?php if ($resellerRow): ?>
                    <span class="badge" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;" title="Domain Reseller Account">
                        <i class="fas fa-crown"></i> Reseller (<?= htmlspecialchars($resellerRow['group_name'] ?: 'Standard') ?>)
                    </span>
                <?php endif; ?>
                <?php if ($supportPinRow && !empty($supportPinRow['pin'])): ?>
                    <span class="badge" style="background: #eff6ff; color: #1b5eaf; border: 1px solid #bfdbfe; font-family: monospace;" title="Support PIN">
                        <i class="fas fa-shield-alt"></i> PIN: <?= htmlspecialchars($supportPinRow['pin']) ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="client-meta-line">
                <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($client['email']) ?></span>
                <?php if (!empty($client['phonenumber'])): ?>
                    <span><i class="fas fa-phone"></i> <?= htmlspecialchars($client['phonenumber']) ?></span>
                <?php endif; ?>
                <?php if (!empty($client['companyname'])): ?>
                    <span><i class="fas fa-building"></i> <?= htmlspecialchars($client['companyname']) ?></span>
                <?php endif; ?>
                <span><i class="fas fa-calendar-alt"></i> Client Since <?= date('M d, Y', strtotime($client['datecreated'])) ?></span>
            </div>
        </div>
    </div>
    <div class="client-header-actions">
        <button type="button" class="btn-topbar" onclick="openCreditModal()" style="font-weight: 700; color: #00b074; border-color: #00b074;">
            <i class="fas fa-coins"></i> Manage Credit / Top-Up
        </button>
        <a href="loginasclient.php?id=<?= $client['id'] ?>" target="_blank" class="btn-login-client" title="Log into customer portal as this user">
            <i class="fas fa-sign-in-alt"></i> Login as Client
        </a>
        <button type="button" class="btn-edit-profile" onclick="openEditModal()">
            <i class="fas fa-user-edit"></i> Edit Profile
        </button>
    </div>
</div>

<!-- Stats Counter Grid -->
<div class="client-stats-row">
    <div class="stat-card-mini" style="border: 1.5px solid #00b074; background: #f0fdf4;">
        <div class="stat-mini-icon" style="background: #dcfce7; color: #16a34a;">
            <i class="fas fa-coins"></i>
        </div>
        <div>
            <div class="stat-mini-val" style="color: #16a34a;">&#2547; <?= number_format((float)$client['credit'], 2) ?></div>
            <div class="stat-mini-label">Deposit Credit</div>
        </div>
    </div>
    <div class="stat-card-mini">
        <div class="stat-mini-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class="fas fa-server"></i>
        </div>
        <div>
            <div class="stat-mini-val"><?= $servicesCount ?></div>
            <div class="stat-mini-label">Services</div>
        </div>
    </div>
    <div class="stat-card-mini">
        <div class="stat-mini-icon" style="background: #dcfce7; color: #16a34a;">
            <i class="fas fa-globe"></i>
        </div>
        <div>
            <div class="stat-mini-val"><?= $domainsCount ?></div>
            <div class="stat-mini-label">Domains</div>
        </div>
    </div>
    <div class="stat-card-mini">
        <div class="stat-mini-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <div>
            <div class="stat-mini-val"><?= $unpaidInvoices ?> (&#2547; <?= number_format($unpaidTotal, 2) ?>)</div>
            <div class="stat-mini-label">Unpaid Invoices</div>
        </div>
    </div>
    <div class="stat-card-mini">
        <div class="stat-mini-icon" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div>
            <div class="stat-mini-val"><?= $ticketsCount ?></div>
            <div class="stat-mini-label">Tickets</div>
        </div>
    </div>
    <div class="stat-card-mini">
        <div class="stat-mini-icon" style="background: #f1f5f9; color: #475569;">
            <i class="fas fa-wallet"></i>
        </div>
        <div>
            <div class="stat-mini-val">&#2547; <?= number_format($totalSpent, 2) ?></div>
            <div class="stat-mini-label">Total Spend</div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="fwh-tabs-nav">
    <button type="button" class="fwh-tab-btn active" onclick="switchTab('tab-services', this)">
        <i class="fas fa-server"></i> Hosting & Services <span class="tab-badge"><?= $servicesCount ?></span>
    </button>
    <button type="button" class="fwh-tab-btn" onclick="switchTab('tab-domains', this)">
        <i class="fas fa-globe"></i> Domains <span class="tab-badge"><?= $domainsCount ?></span>
    </button>
    <button type="button" class="fwh-tab-btn" onclick="switchTab('tab-invoices', this)">
        <i class="fas fa-file-invoice-dollar"></i> Invoices <span class="tab-badge"><?= count($invoices) ?></span>
    </button>
    <button type="button" class="fwh-tab-btn" onclick="switchTab('tab-tickets', this)">
        <i class="fas fa-ticket-alt"></i> Support Tickets <span class="tab-badge"><?= $ticketsCount ?></span>
    </button>
    <button type="button" class="fwh-tab-btn" onclick="switchTab('tab-kyc', this)">
        <i class="fas fa-id-card"></i> KYC Verification
    </button>
    <button type="button" class="fwh-tab-btn" onclick="switchTab('tab-credit', this)">
        <i class="fas fa-coins"></i> Deposit &amp; Credit History <span class="tab-badge"><?= count($creditHistory) ?></span>
    </button>
</div>

<!-- TAB 1: SERVICES -->
<div id="tab-services" class="tab-pane active">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3>Hosting Services & Accounts</h3>
            <a href="services.php" class="badge badge-info" style="text-decoration:none;"><i class="fas fa-plus"></i> Manage Services</a>
        </div>
        <?php if (empty($services)): ?>
            <div style="padding: 30px; text-align: center; color: #64748b;">No hosting services found for this client.</div>
        <?php else: ?>
            <table class="fwh-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product / Service</th>
                        <th>Domain</th>
                        <th>Billing Cycle</th>
                        <th>Amount</th>
                        <th>Next Due</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $s): ?>
                        <tr>
                            <td>#<?= $s['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($s['package_name'] ?: 'Custom Package') ?></strong>
                                <div style="font-size:12px; color:#64748b;"><?= htmlspecialchars($s['servertype'] ?: 'cPanel') ?></div>
                            </td>
                            <td>
                                <a href="http://<?= htmlspecialchars($s['domain']) ?>" target="_blank" style="color:#1b5eaf; font-weight:600; text-decoration:none;">
                                    <?= htmlspecialchars($s['domain'] ?: 'No domain') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($s['billingcycle']) ?></td>
                            <td>&#2547; <?= number_format($s['amount'], 2) ?></td>
                            <td><?= $s['nextduedate'] ?: '-' ?></td>
                            <td>
                                <span class="badge <?= $s['domainstatus'] === 'Active' ? 'badge-success' : ($s['domainstatus'] === 'Suspended' ? 'badge-warning' : 'badge-danger') ?>">
                                    <?= htmlspecialchars($s['domainstatus']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="services.php?q=<?= urlencode($s['domain']) ?>" class="badge badge-info" style="text-decoration:none;">
                                    <i class="fas fa-cog"></i> Manage
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB 2: DOMAINS -->
<div id="tab-domains" class="tab-pane" style="display:none;">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3>Registered & Transferred Domains</h3>
            <a href="domains.php" class="badge badge-info" style="text-decoration:none;"><i class="fas fa-globe"></i> Manage Domains</a>
        </div>
        <?php if (empty($domains)): ?>
            <div style="padding: 30px; text-align: center; color: #64748b;">No domains found for this client.</div>
        <?php else: ?>
            <table class="fwh-table">
                <thead>
                    <tr>
                        <th>Domain</th>
                        <th>Registrar</th>
                        <th>Reg Date</th>
                        <th>Expiry Date</th>
                        <th>Recurring</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($domains as $d): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($d['domain']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($d['registrar'] ?: 'BDWebs') ?></td>
                            <td><?= $d['registrationdate'] ?: '-' ?></td>
                            <td><?= $d['expirydate'] ?: '-' ?></td>
                            <td>&#2547; <?= number_format($d['recurringamount'], 2) ?></td>
                            <td>
                                <span class="badge <?= $d['status'] === 'Active' ? 'badge-success' : 'badge-warning' ?>">
                                    <?= htmlspecialchars($d['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB 3: INVOICES -->
<div id="tab-invoices" class="tab-pane" style="display:none;">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3>Billing & Invoices</h3>
            <a href="invoices.php" class="badge badge-info" style="text-decoration:none;"><i class="fas fa-file-invoice"></i> All Invoices</a>
        </div>
        <?php if (empty($invoices)): ?>
            <div style="padding: 30px; text-align: center; color: #64748b;">No invoices found for this client.</div>
        <?php else: ?>
            <table class="fwh-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $inv): ?>
                        <tr>
                            <td><strong>#<?= $inv['id'] ?></strong></td>
                            <td><?= $inv['date'] ?></td>
                            <td><?= $inv['duedate'] ?></td>
                            <td><strong>&#2547; <?= number_format($inv['total'], 2) ?></strong></td>
                            <td><?= htmlspecialchars($inv['paymentmethod'] ?: 'bKash / Nagad') ?></td>
                            <td>
                                <span class="badge <?= $inv['status'] === 'Paid' ? 'badge-success' : ($inv['status'] === 'Unpaid' ? 'badge-danger' : 'badge-secondary') ?>">
                                    <?= htmlspecialchars($inv['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="/viewinvoice.php?id=<?= $inv['id'] ?>" target="_blank" class="badge badge-secondary" style="text-decoration:none;">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB 4: TICKETS -->
<div id="tab-tickets" class="tab-pane" style="display:none;">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3>Support Tickets</h3>
            <a href="tickets.php" class="badge badge-info" style="text-decoration:none;"><i class="fas fa-headset"></i> Support Desk</a>
        </div>
        <?php if (empty($tickets)): ?>
            <div style="padding: 30px; text-align: center; color: #64748b;">No support tickets found for this client.</div>
        <?php else: ?>
            <table class="fwh-table">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Department</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $tk): ?>
                        <tr>
                            <td>#<?= htmlspecialchars($tk['tid']) ?></td>
                            <td><?= htmlspecialchars($tk['dept_name'] ?: 'Technical Support') ?></td>
                            <td><strong><?= htmlspecialchars($tk['title']) ?></strong></td>
                            <td>
                                <span class="badge <?= $tk['status'] === 'Open' ? 'badge-danger' : ($tk['status'] === 'Answered' ? 'badge-info' : 'badge-success') ?>">
                                    <?= htmlspecialchars($tk['status']) ?>
                                </span>
                            </td>
                            <td><?= $tk['lastreply'] ?></td>
                            <td>
                                <a href="tickets.php?id=<?= $tk['id'] ?>" class="badge badge-info" style="text-decoration:none;">
                                    <i class="fas fa-reply"></i> Open Ticket
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB 5: KYC -->
<div id="tab-kyc" class="tab-pane" style="display:none;">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3>KYC Identity Verification Details</h3>
            <a href="kyc.php" class="badge badge-info" style="text-decoration:none;"><i class="fas fa-id-card"></i> KYC Queue</a>
        </div>
        <div style="padding: 24px;">
            <?php if (!$kycInfo): ?>
                <p style="color: #64748b;">No KYC verification record submitted yet.</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; max-width: 600px; margin-bottom: 24px;">
                    <div>
                        <div style="font-size: 12px; color: #64748b; font-weight:700; text-transform:uppercase;">Document Type</div>
                        <div style="font-size: 15px; font-weight: 600; color: #0f172a; margin-top: 4px;">
                            <?= htmlspecialchars($kycInfo['document_type'] ?: 'National ID / Birth Certificate') ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b; font-weight:700; text-transform:uppercase;">Document Number</div>
                        <div style="font-size: 15px; font-weight: 600; color: #0f172a; margin-top: 4px;">
                            <?= htmlspecialchars($kycInfo['document_number'] ?: 'Not provided') ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b; font-weight:700; text-transform:uppercase;">Verification Status</div>
                        <div style="margin-top: 4px;">
                            <span class="badge <?= $kycInfo['status'] === 'verified' ? 'badge-success' : ($kycInfo['status'] === 'rejected' ? 'badge-danger' : 'badge-warning') ?>" style="font-size: 13px;">
                                <?= ucfirst(htmlspecialchars($kycInfo['status'])) ?>
                            </span>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b; font-weight:700; text-transform:uppercase;">Last Reviewed</div>
                        <div style="font-size: 14px; color: #0f172a; margin-top: 4px;">
                            <?= $kycInfo['reviewed_at'] ? htmlspecialchars($kycInfo['reviewed_at']) . ' by ' . htmlspecialchars($kycInfo['reviewed_by']) : 'Pending Review' ?>
                        </div>
                    </div>
                </div>

                <form method="post" style="display: flex; gap: 10px;">
                    <input type="hidden" name="quick_kyc_action" value="1">
                    <?php if ($kycInfo['status'] !== 'verified'): ?>
                        <button type="submit" name="kyc_status" value="verified" class="badge badge-success" style="padding: 10px 18px; font-size: 14px; border:none; cursor:pointer;">
                            <i class="fas fa-check"></i> Approve KYC
                        </button>
                    <?php endif; ?>
                    <?php if ($kycInfo['status'] !== 'rejected'): ?>
                        <button type="submit" name="kyc_status" value="rejected" class="badge badge-danger" style="padding: 10px 18px; font-size: 14px; border:none; cursor:pointer;">
                            <i class="fas fa-times"></i> Reject KYC
                        </button>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- TAB: CREDIT HISTORY -->
<div id="tab-credit" class="tab-pane" style="display: none;">
    <div class="summary-card">
        <div class="summary-card-header">
            <h3><i class="fas fa-history mr-1" style="color: #00b074;"></i> Client Credit &amp; Balance Log</h3>
            <button type="button" onclick="openCreditModal()" class="btn-topbar" style="color: #00b074; border-color: #00b074; font-weight: 700;">
                <i class="fas fa-plus mr-1"></i> Add / Top-Up Credit
            </button>
        </div>
        <table class="fwh-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 60%;">Description / Reference</th>
                    <th style="width: 25%; text-align: right;">Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($creditHistory)): ?>
                    <tr>
                        <td colspan="3" style="text-align:center; padding: 30px; color:#64748b;">No credit adjustment records found. Current balance: &#2547; <?= number_format((float)$client['credit'], 2) ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($creditHistory as $cr): ?>
                        <tr>
                            <td style="color: #475569;"><?= htmlspecialchars($cr['date']) ?></td>
                            <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($cr['description']) ?></td>
                            <td style="font-weight: 700; text-align: right; color: <?= (float)$cr['amount'] >= 0 ? '#16a34a' : '#dc2626' ?>;">
                                <?= (float)$cr['amount'] >= 0 ? '+' : '' ?>&#2547; <?= number_format((float)$cr['amount'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Manage Credit Modal -->
<div class="fwh-modal" id="creditModal">
    <div class="fwh-modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-coins" style="color: #00b074;"></i> Manage Reseller / Client Credit
            </h3>
            <button type="button" onclick="closeCreditModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="manage_credit" value="1">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
                <div style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase;">Current Balance</div>
                <div style="font-size: 20px; font-weight: 800; color: #16a34a;">&#2547; <?= number_format((float)$client['credit'], 2) ?> BDT</div>
            </div>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Action</label>
                <select name="credit_type" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; font-weight: 600;">
                    <option value="add">Add Credit (Deposit Top-Up)</option>
                    <option value="remove">Deduct / Reverse Credit</option>
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Amount (BDT) *</label>
                    <input type="number" step="0.01" name="credit_amount" required placeholder="0.00" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; font-weight: 700;">
                </div>
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Payment Gateway</label>
                    <select name="credit_gateway" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px;">
                        <option value="bKash">bKash (Merchant / Personal)</option>
                        <option value="Nagad">Nagad</option>
                        <option value="Rocket">Rocket</option>
                        <option value="Bank">Bank Wire / Transfer</option>
                        <option value="Credit Adjustment">Manual Adjustment / Bonus</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Transaction ID (TrxID) - Optional</label>
                <input type="text" name="credit_trxid" placeholder="e.g. 9J29AK10P9" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 4px;">Description / Memo</label>
                <input type="text" name="credit_desc" value="Deposit Top-Up for Domain Reseller Orders" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeCreditModal()" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background:#00b074; color:#fff; border:none; padding:8px 18px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-check-circle"></i> Apply Credit</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Profile Modal -->
<div id="modalEditProfile" class="fwh-modal">
    <div class="fwh-modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:0;">Edit Client Profile</h3>
            <button type="button" onclick="closeEditModal()" style="border:none; background:none; font-size:20px; cursor:pointer; color:#64748b;">&times;</button>
        </div>
        <form method="post">
            <input type="hidden" name="update_profile" value="1">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">First Name</label>
                    <input type="text" name="firstname" value="<?= htmlspecialchars($client['firstname']) ?>" required style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Last Name</label>
                    <input type="text" name="lastname" value="<?= htmlspecialchars($client['lastname']) ?>" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" required style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Phone Number</label>
                    <input type="text" name="phonenumber" value="<?= htmlspecialchars($client['phonenumber']) ?>" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Company Name</label>
                    <input type="text" name="companyname" value="<?= htmlspecialchars($client['companyname']) ?>" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Account Status</label>
                    <select name="status" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                        <option value="Active" <?= $client['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $client['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="Closed" <?= $client['status'] === 'Closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Reset Password (Leave blank to keep current)</label>
                    <input type="password" name="new_password" placeholder="New Password" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px;">
                <button type="button" onclick="closeEditModal()" class="btn-edit-profile">Cancel</button>
                <button type="submit" class="btn-login-client" style="border:none; cursor:pointer;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchTab(tabId, btn) {
    document.querySelectorAll('.tab-pane').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.fwh-tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById(tabId).style.display = 'block';
    btn.classList.add('active');
}

function openCreditModal() {
    document.getElementById('creditModal').classList.add('active');
}

function closeCreditModal() {
    document.getElementById('creditModal').classList.remove('active');
}

function openEditModal() {
    document.getElementById('modalEditProfile').classList.add('active');
}

function closeEditModal() {
    document.getElementById('modalEditProfile').classList.remove('active');
}
</script>

<?php
AdminLayout::footer();
?>
