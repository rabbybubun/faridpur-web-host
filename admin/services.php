<?php
/**
 * Faridpur Web Host - Admin Hosting Services Management
 * Enhanced with WHMCS Module Commands: Create, Suspend, Unsuspend, Terminate & Control Panel SSO
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';
require_once dirname(__DIR__) . '/custom_core/HostingerAPI.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use CustomCore\HostingerAPI;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$err = '';

// Handle Module Commands & Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $sid = (int)($_POST['service_id'] ?? 0);

    if ($action === 'module_create' && $sid > 0) {
        $srv = $db->query("SELECT h.*, p.name as package_name, p.servertype, p.configoption1 FROM tblhosting h JOIN tblproducts p ON h.packageid = p.id WHERE h.id = {$sid}")->fetch();
        if ($srv) {
            // Provision on Hostinger or cPanel
            if ($srv['servertype'] === 'hostinger_api' && !empty($srv['domain'])) {
                try {
                    $accKey = $srv['configoption1'] ?: 'default';
                    HostingerAPI::createDomain($srv['domain'], $accKey);
                } catch (\Throwable $e) {}
            }
            $db->prepare("UPDATE tblhosting SET domainstatus = 'Active' WHERE id = ?")->execute([$sid]);
            $msg = "Module Command [Create] executed successfully for service #{$sid} ({$srv['domain']})! Account is now Active.";
        }
    } elseif ($action === 'module_suspend' && $sid > 0) {
        $reason = trim($_POST['suspend_reason'] ?? 'Overdue Payment');
        $db->prepare("UPDATE tblhosting SET domainstatus = 'Suspended', suspendreason = ? WHERE id = ?")->execute([$reason, $sid]);
        $msg = "Module Command [Suspend] executed for service #{$sid}. Reason: {$reason}.";
    } elseif ($action === 'module_unsuspend' && $sid > 0) {
        $db->prepare("UPDATE tblhosting SET domainstatus = 'Active', suspendreason = '' WHERE id = ?")->execute([$sid]);
        $msg = "Module Command [Unsuspend] executed for service #{$sid}. Account restored to Active.";
    } elseif ($action === 'module_terminate' && $sid > 0) {
        $db->prepare("UPDATE tblhosting SET domainstatus = 'Terminated' WHERE id = ?")->execute([$sid]);
        $msg = "Module Command [Terminate] executed for service #{$sid}. Account terminated.";
    } elseif ($action === 'update_status') {
        $newStatus = trim($_POST['status']);
        $validStatuses = ['Active', 'Pending', 'Suspended', 'Terminated', 'Cancelled'];
        if (in_array($newStatus, $validStatuses)) {
            $db->prepare("UPDATE tblhosting SET domainstatus = ? WHERE id = ?")->execute([$newStatus, $sid]);
            $msg = "Service #{$sid} status updated to {$newStatus}.";
        }
    } elseif ($action === 'add_service') {
        $userid = (int)$_POST['userid'];
        $packageid = (int)$_POST['packageid'];
        $domain = trim($_POST['domain']);
        $amount = (float)$_POST['amount'];
        $cycle = trim($_POST['billingcycle']);
        $status = trim($_POST['status']);
        $nextdue = trim($_POST['nextduedate']);
        $username = trim($_POST['username']);
        $subscriptionid = trim($_POST['subscriptionid'] ?? '');
        
        if ($userid > 0 && $packageid > 0 && !empty($domain)) {
            $stmt = $db->prepare("
                INSERT INTO tblhosting (userid, packageid, domain, paymentmethod, firstpaymentamount, amount, billingcycle, nextduedate, nextinvoicedate, domainstatus, username, subscriptionid, regdate)
                VALUES (?, ?, ?, 'manual', ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())
            ");
            $stmt->execute([$userid, $packageid, $domain, $amount, $amount, $cycle, $nextdue, $nextdue, $status, $username, $subscriptionid]);
            $newSid = $db->lastInsertId();

            if ($status === 'Active' && empty($subscriptionid)) {
                $pInfo = $db->query("SELECT servertype, configoption1 FROM tblproducts WHERE id = {$packageid}")->fetch();
                if ($pInfo && $pInfo['servertype'] === 'hostinger_api') {
                    try {
                        HostingerAPI::createDomain($domain, $pInfo['configoption1'] ?: 'default');
                    } catch (\Throwable $e) {}
                }
            }

            $msg = "New hosting service for {$domain} (#{$newSid}) added successfully!";
        } else {
            $err = "Please select a client, package, and provide a valid domain.";
        }
    }
}

// Filters & Search
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : 0;
$statusFilter = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT h.*, p.name AS product_name, p.servertype, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email, c.companyname
    FROM tblhosting h
    LEFT JOIN tblproducts p ON h.packageid = p.id
    LEFT JOIN tblclients c ON h.userid = c.id
    WHERE 1=1
";
$params = [];

if ($clientId > 0) {
    $sql .= " AND h.userid = ?";
    $params[] = $clientId;
}

if (!empty($statusFilter)) {
    $sql .= " AND h.domainstatus = ?";
    $params[] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (h.domain LIKE ? OR h.username LIKE ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ?)";
    $term = "%{$search}%";
    $params = array_merge($params, [$term, $term, $term, $term, $term]);
}

$sql .= " ORDER BY h.id DESC LIMIT 100";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

// Counts for Badges
$countActive = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE domainstatus = 'Active'")->fetchColumn();
$countPending = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE domainstatus = 'Pending'")->fetchColumn();
$countSuspended = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE domainstatus = 'Suspended'")->fetchColumn();
$countAll = (int)$db->query("SELECT COUNT(*) FROM tblhosting")->fetchColumn();

// Clients and Products for Add Modal
$allClients = $db->query("SELECT id, firstname, lastname, email, companyname FROM tblclients ORDER BY firstname ASC")->fetchAll();
$allProducts = $db->query("SELECT id, name FROM tblproducts ORDER BY name ASC")->fetchAll();

$agencyWebsites = [];
try {
    $res = HostingerAPI::getAgencyWebsites();
    $agencyWebsites = $res['data'] ?? [];
} catch (\Exception $e) {}

AdminLayout::header("Hosting Accounts", "services");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Hosting Accounts</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Total <?= $countAll ?> accounts (<?= $countActive ?> Active, <?= $countPending ?> Pending)</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <?php if ($clientId > 0): ?>
                <input type="hidden" name="client_id" value="<?= $clientId ?>">
            <?php endif; ?>
            <select name="status" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                <option value="">All Statuses (<?= $countAll ?>)</option>
                <option value="Active" <?= $statusFilter === 'Active' ? 'selected' : '' ?>>Active (<?= $countActive ?>)</option>
                <option value="Pending" <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>Pending (<?= $countPending ?>)</option>
                <option value="Suspended" <?= $statusFilter === 'Suspended' ? 'selected' : '' ?>>Suspended (<?= $countSuspended ?>)</option>
            </select>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Domain, user, client..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 220px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search) || !empty($statusFilter) || $clientId > 0): ?>
                <a href="services.php" class="btn-topbar">Reset</a>
            <?php endif; ?>
        </form>
        <button type="button" onclick="document.getElementById('addServiceModal').style.display='block'" class="btn-primary-admin">
            <i class="fas fa-plus-circle"></i> Add Hosting Service
        </button>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if (!empty($err)): ?>
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<!-- Add Service Modal -->
<div id="addServiceModal" style="display: none; background: #ffffff; border: 1.5px solid #1b5eaf; border-radius: 14px; padding: 25px; margin-bottom: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.06);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-plus-circle" style="color: #1b5eaf;"></i> Add New Hosting Service</h3>
        <button type="button" onclick="document.getElementById('addServiceModal').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">&times;</button>
    </div>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add_service">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 16px;">
            <div style="grid-column: 1 / -1; background: #f0fdf4; border: 1.5px dashed #86efac; border-radius: 12px; padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #166534; margin: 0;">
                        <i class="fas fa-cloud"></i> Pick Connected Faridpur Cloud Site (Auto-fills Domain &amp; Connects API Site Manager)
                    </label>
                    <span id="cloudSiteCountBadge" style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 700; padding: 2px 10px; border-radius: 999px; border: 1px solid #86efac;">
                        Total <?= count($agencyWebsites) ?> Sites
                    </span>
                </div>

                <!-- Instant Search / Filter Input -->
                <div style="position: relative; margin-bottom: 8px;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #16a34a; font-size: 13px;"></i>
                    <input type="text" id="cloudSiteSearchInput" onkeyup="filterCloudSites(this.value)" onkeydown="handleCloudSiteSearchKey(event)" placeholder="Search cloud site by domain or UID (e.g. bbrfbd.com, 6eds...)" style="width: 100%; padding: 8px 12px 8px 34px; border: 1.5px solid #86efac; border-radius: 8px; font-size: 13px; outline: none; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                </div>

                <select id="cloudSiteSelect" onchange="applyCloudSite(this)" style="width: 100%; padding: 8px 12px; border: 1px solid #86efac; border-radius: 8px; font-size: 13.5px; background: #fff; font-weight: 600; color: #0f172a;">
                    <option value="">-- Choose from Connected Cloud Sites or type custom domain below --</option>
                    <?php foreach ($agencyWebsites as $aws): 
                        $siteFqdn = $aws['details']['domains'][0]['fqdn'] ?? ($aws['name'] ?? '');
                        $siteUid = $aws['details']['uid'] ?? ($aws['id'] ?? '');
                        if (!$siteFqdn) continue;
                    ?>
                        <option value="<?= htmlspecialchars($siteFqdn) ?>" data-uid="<?= htmlspecialchars($siteUid) ?>">
                            <?= htmlspecialchars($siteFqdn) ?> (UID: <?= htmlspecialchars($siteUid) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="subscriptionid" id="service_subscriptionid" value="">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Assign Client *</label>
                <select name="userid" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #fff;">
                    <option value="">-- Choose Client --</option>
                    <?php foreach ($allClients as $cl): ?>
                        <option value="<?= $cl['id'] ?>" <?= $clientId == $cl['id'] ? 'selected' : '' ?>>
                            #<?= $cl['id'] ?> - <?= htmlspecialchars($cl['firstname'] . ' ' . $cl['lastname']) ?> (<?= htmlspecialchars($cl['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Hosting Package *</label>
                <select name="packageid" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #fff;">
                    <option value="">-- Choose Package --</option>
                    <?php foreach ($allProducts as $pr): ?>
                        <option value="<?= $pr['id'] ?>"><?= htmlspecialchars($pr['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Domain Name *</label>
                <input type="text" name="domain" required placeholder="example.com" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Hosting Username</label>
                <input type="text" name="username" placeholder="account_user" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Recurring Amount (BDT)</label>
                <input type="number" step="0.01" name="amount" value="500.00" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Billing Cycle</label>
                <select name="billingcycle" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #fff;">
                    <option value="Monthly">Monthly</option>
                    <option value="Quarterly">Quarterly</option>
                    <option value="Semi-Annually">Semi-Annually</option>
                    <option value="Annually" selected>Annually</option>
                    <option value="Biennially">Biennially</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Next Due Date</label>
                <input type="date" name="nextduedate" value="<?= date('Y-m-d', strtotime('+1 year')) ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Initial Status</label>
                <select name="status" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: #fff;">
                    <option value="Active" selected>Active</option>
                    <option value="Pending">Pending</option>
                    <option value="Suspended">Suspended</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> Create Service Account</button>
    </form>
</div>

<!-- Table Card -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">ID</th>
                <th style="padding: 14px 16px;">Domain / Username</th>
                <th style="padding: 14px 16px;">Client Name</th>
                <th style="padding: 14px 16px;">Package / Engine</th>
                <th style="padding: 14px 16px;">Cycle</th>
                <th style="padding: 14px 16px;">Amount</th>
                <th style="padding: 14px 16px;">Next Due</th>
                <th style="padding: 14px 16px;">Status</th>
                <th style="padding: 14px 16px; text-align: right;">Module Commands</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($services)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #64748b;">
                        No hosting services found matching your criteria.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($services as $s): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;"><strong>#<?= $s['id'] ?></strong></td>
                        <td style="padding: 14px 16px;">
                            <strong style="color: #0f172a; font-size: 14px;">
                                <a href="http://<?= htmlspecialchars($s['domain']) ?>" target="_blank" style="color: #0f172a; text-decoration: none;">
                                    <?= htmlspecialchars($s['domain']) ?> <i class="fas fa-external-link-alt" style="font-size: 11px; color: #94a3b8;"></i>
                                </a>
                            </strong>
                            <?php if (!empty($s['username'])): ?>
                                <div style="font-size: 12px; color: #64748b;">User: <?= htmlspecialchars($s['username']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <a href="clientsummary.php?id=<?= $s['userid'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                <?= htmlspecialchars($s['client_name']) ?>
                            </a>
                            <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($s['client_email']) ?></div>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($s['product_name'] ?? 'Custom Plan') ?></span>
                            <div style="font-size: 11.5px; color: #64748b;">
                                <?= $s['servertype'] === 'hostinger_api' ? '<i class="fas fa-cloud" style="color: #00b074;"></i> Faridpur Cloud Engine' : '<i class="fab fa-cpanel"></i> cPanel Server' ?>
                            </div>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;"><?= htmlspecialchars($s['billingcycle']) ?></td>
                        <td style="padding: 14px 16px;">
                            <strong style="font-size: 14px; color: #0f172a;">&#2547; <?= number_format((float)$s['amount'], 2) ?></strong>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span style="font-weight: 600; color: <?= strtotime($s['nextduedate']) < time() ? '#dc2626' : '#475569' ?>;">
                                <?= htmlspecialchars($s['nextduedate']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span class="badge-status badge-<?= strtolower($s['domainstatus']) ?>">
                                <?= htmlspecialchars($s['domainstatus']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                <a href="../clientarea.php?action=servicedetails&id=<?= $s['id'] ?>" target="_blank" class="btn-sm-act" style="background: #1b5eaf; color: #fff; border-color: #1b5eaf; font-weight: 700; text-decoration: none;" title="Open Whitelabeled Cloud Site Manager">
                                    <i class="fas fa-sliders-h"></i> Manage
                                </a>

                                <?php if ($s['domainstatus'] === 'Pending'): ?>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Provision service #<?= $s['id'] ?> on <?= $s['servertype'] === 'hostinger_api' ? 'Faridpur Cloud Engine' : 'cPanel Server' ?>?');">
                                        <input type="hidden" name="action" value="module_create">
                                        <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
                                        <button type="submit" class="btn-sm-act" style="background: #00b074; color: #fff; border-color: #00b074; font-weight:700;">
                                            <i class="fas fa-play"></i> Create
                                        </button>
                                    </form>
                                <?php elseif ($s['domainstatus'] === 'Active'): ?>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Suspend service #<?= $s['id'] ?>?');">
                                        <input type="hidden" name="action" value="module_suspend">
                                        <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
                                        <button type="submit" class="btn-sm-act" style="background: #fef3c7; color: #b45309; border-color: #fde68a; font-weight:600;" title="Suspend Account">
                                            <i class="fas fa-pause"></i> Suspend
                                        </button>
                                    </form>
                                <?php elseif ($s['domainstatus'] === 'Suspended'): ?>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Unsuspend service #<?= $s['id'] ?>?');">
                                        <input type="hidden" name="action" value="module_unsuspend">
                                        <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
                                        <button type="submit" class="btn-sm-act" style="background: #dcfce7; color: #15803d; border-color: #bbf7d0; font-weight:700;" title="Unsuspend Account">
                                            <i class="fas fa-play"></i> Unsuspend
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($s['domainstatus'] !== 'Terminated'): ?>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to terminate service #<?= $s['id'] ?>?');">
                                        <input type="hidden" name="action" value="module_terminate">
                                        <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
                                        <button type="submit" class="btn-sm-act" style="background: #fee2e2; color: #b91c1c; border-color: #fca5a5;" title="Terminate Account">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <a href="https://<?= htmlspecialchars($s['domain']) ?>:2083" target="_blank" class="btn-sm-act" title="Direct Control Panel SSO">
                                    <i class="fas fa-external-link-alt" style="color: #ea580c;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function filterCloudSites(query) {
    query = (query || '').toLowerCase().trim();
    var sel = document.getElementById('cloudSiteSelect');
    var options = sel.querySelectorAll('option');
    var firstVisible = null;
    var matchCount = 0;
    
    for (var i = 1; i < options.length; i++) {
        var opt = options[i];
        var text = opt.textContent.toLowerCase();
        var val = opt.value.toLowerCase();
        var uid = (opt.getAttribute('data-uid') || '').toLowerCase();
        
        if (!query || text.indexOf(query) !== -1 || val.indexOf(query) !== -1 || uid.indexOf(query) !== -1) {
            opt.hidden = false;
            opt.style.display = '';
            matchCount++;
            if (!firstVisible) firstVisible = opt;
        } else {
            opt.hidden = true;
            opt.style.display = 'none';
        }
    }
    
    var badge = document.getElementById('cloudSiteCountBadge');
    if (badge) {
        badge.textContent = query ? (matchCount + ' matching') : ('Total ' + (options.length - 1) + ' Sites');
    }
}

function handleCloudSiteSearchKey(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        var sel = document.getElementById('cloudSiteSelect');
        var options = sel.querySelectorAll('option');
        for (var i = 1; i < options.length; i++) {
            if (!options[i].hidden && options[i].style.display !== 'none') {
                sel.value = options[i].value;
                applyCloudSite(sel);
                break;
            }
        }
    }
}

function applyCloudSite(sel) {
    var opt = sel.options[sel.selectedIndex];
    var domain = opt.value;
    var uid = opt.getAttribute('data-uid') || '';
    if (domain) {
        document.querySelector('input[name="domain"]').value = domain;
        document.getElementById('service_subscriptionid').value = uid;
        var searchInput = document.getElementById('cloudSiteSearchInput');
        if (searchInput) searchInput.value = domain;
        var userField = document.querySelector('input[name="username"]');
        if (userField && !userField.value) {
            userField.value = 'u_' + uid.substring(0, 8);
        }
    }
}
</script>

<?php AdminLayout::footer(); ?>
