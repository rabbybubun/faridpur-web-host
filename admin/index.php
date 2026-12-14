<?php
/**
 * Faridpur Web Host - Admin Management Dashboard
 * Unified Overview Console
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

// Handle Quick Action: Mark Invoice Paid
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_paid_id'])) {
    $invId = (int)$_POST['mark_paid_id'];
    $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW() WHERE id = ?")->execute([$invId]);
    $msg = "Invoice #{$invId} marked as Paid successfully!";
}

// Fetch Overview Stats
$totalClients = (int)$db->query("SELECT COUNT(*) FROM tblclients")->fetchColumn();
$activeServices = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE domainstatus = 'Active'")->fetchColumn();
$activeDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE status = 'Active'")->fetchColumn();
$unpaidInvoices = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Unpaid'")->fetchColumn();
$unpaidAmount = (float)$db->query("SELECT SUM(total) FROM tblinvoices WHERE status = 'Unpaid'")->fetchColumn();
$openTickets = (int)$db->query("SELECT COUNT(*) FROM tbltickets WHERE status NOT IN ('Closed', 'Resolved')")->fetchColumn();

// Fetch Recent Unpaid Invoices
$recentUnpaid = $db->query("
    SELECT i.*, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email
    FROM tblinvoices i
    LEFT JOIN tblclients c ON i.userid = c.id
    WHERE i.status = 'Unpaid'
    ORDER BY i.id DESC
    LIMIT 10
")->fetchAll();

// Fetch Recent Open Tickets
$recentTickets = $db->query("
    SELECT t.*, d.name AS dept_name, CONCAT(c.firstname, ' ', c.lastname) AS client_name
    FROM tbltickets t
    LEFT JOIN tblticketdepartments d ON t.did = d.id
    LEFT JOIN tblclients c ON t.userid = c.id
    WHERE t.status NOT IN ('Closed', 'Resolved')
    ORDER BY t.id DESC
    LIMIT 10
")->fetchAll();

// Fetch Recent Hosting Accounts
$recentServices = $db->query("
    SELECT h.*, p.name AS product_name, CONCAT(c.firstname, ' ', c.lastname) AS client_name
    FROM tblhosting h
    LEFT JOIN tblproducts p ON h.packageid = p.id
    LEFT JOIN tblclients c ON h.userid = c.id
    ORDER BY h.id DESC
    LIMIT 8
")->fetchAll();

AdminLayout::header("Dashboard", "dashboard");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Welcome back, <?= htmlspecialchars($adminUser) ?>!</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Here is your live hosting business activity and quick management summary.</p>
    </div>

    <div style="display: flex; gap: 10px;">
        <a href="invoices.php" class="btn-topbar"><i class="fas fa-file-invoice"></i> All Invoices</a>
        <a href="clients.php" class="btn-primary-admin"><i class="fas fa-users"></i> Manage Clients</a>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-value"><?= $totalClients ?></div>
            <div class="stat-label">Total Clients</div>
        </div>
        <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
            <i class="fas fa-users"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-value"><?= $activeServices ?></div>
            <div class="stat-label">Active Hosting</div>
        </div>
        <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
            <i class="fas fa-server"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-value"><?= $activeDomains ?></div>
            <div class="stat-label">Active Domains</div>
        </div>
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-globe"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-value" style="color: #dc2626;">&#2547; <?= number_format($unpaidAmount, 2) ?></div>
            <div class="stat-label">Unpaid (<?= $unpaidInvoices ?> Invoices)</div>
        </div>
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-value" style="color: <?= $openTickets > 0 ? '#ea580c' : '#16a34a' ?>;"><?= $openTickets ?></div>
            <div class="stat-label">Pending Tickets</div>
        </div>
        <div class="stat-icon" style="background: #ffedd5; color: #ea580c;">
            <i class="fas fa-headset"></i>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 25px;">
    <!-- Recent Unpaid Invoices -->
    <div class="panel-card">
        <div style="padding: 18px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                <i class="fas fa-exclamation-circle" style="color: #dc2626;"></i> Urgent Unpaid Invoices
            </h3>
            <a href="invoices.php?status=Unpaid" style="font-size: 12.5px; font-weight: 700; color: #1b5eaf; text-decoration: none;">View All &rarr;</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Inv #</th>
                    <th>Client</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentUnpaid)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #16a34a; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> No unpaid invoices!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentUnpaid as $inv): ?>
                        <tr>
                            <td><strong>#<?= $inv['id'] ?></strong></td>
                            <td><?= htmlspecialchars($inv['client_name']) ?></td>
                            <td>
                                <span style="font-weight: 600; color: <?= strtotime($inv['duedate']) < time() ? '#dc2626' : '#64748b' ?>;">
                                    <?= htmlspecialchars($inv['duedate']) ?>
                                </span>
                            </td>
                            <td><strong>&#2547; <?= number_format((float)$inv['total'], 2) ?></strong></td>
                            <td style="text-align: right;">
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="mark_paid_id" value="<?= $inv['id'] ?>">
                                    <button type="submit" class="btn-sm-act" style="background: #16a34a; color: #fff; border-color: #16a34a;">
                                        Mark Paid
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Support Tickets -->
    <div class="panel-card">
        <div style="padding: 18px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                <i class="fas fa-ticket-alt" style="color: #ea580c;"></i> Open Support Tickets
            </h3>
            <a href="tickets.php?status=Open" style="font-size: 12.5px; font-weight: 700; color: #1b5eaf; text-decoration: none;">View All &rarr;</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>TID</th>
                    <th>Subject</th>
                    <th>Client</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentTickets)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #16a34a; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> All tickets resolved!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentTickets as $t): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars($t['tid']) ?></strong></td>
                            <td>
                                <a href="tickets.php?id=<?= $t['id'] ?>" style="color: #0f172a; font-weight: 600; text-decoration: none;">
                                    <?= htmlspecialchars(substr($t['title'], 0, 30)) ?><?= strlen($t['title']) > 30 ? '...' : '' ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($t['client_name']) ?></td>
                            <td>
                                <span class="badge-status badge-<?= strtolower($t['status']) ?>">
                                    <?= htmlspecialchars($t['status']) ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="tickets.php?id=<?= $t['id'] ?>" class="btn-sm-act" style="background: #1b5eaf; color: #fff; border-color: #1b5eaf;">
                                    Reply
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Active Hosting Accounts Overview -->
<div class="panel-card" style="margin-top: 25px;">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
            <i class="fas fa-cubes" style="color: #1b5eaf;"></i> Recent Hosting Accounts
        </h3>
        <a href="services.php" style="font-size: 12.5px; font-weight: 700; color: #1b5eaf; text-decoration: none;">All Services &rarr;</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Domain</th>
                <th>Client</th>
                <th>Package</th>
                <th>Billing Cycle</th>
                <th>Next Due Date</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentServices as $s): ?>
                <tr>
                    <td><strong>#<?= $s['id'] ?></strong></td>
                    <td>
                        <strong style="color: #0f172a;">
                            <a href="http://<?= htmlspecialchars($s['domain']) ?>" target="_blank" style="color: #0f172a; text-decoration: none;">
                                <?= htmlspecialchars($s['domain']) ?>
                            </a>
                        </strong>
                    </td>
                    <td><?= htmlspecialchars($s['client_name']) ?></td>
                    <td><?= htmlspecialchars($s['product_name'] ?? 'Web Hosting') ?></td>
                    <td><?= htmlspecialchars($s['billingcycle']) ?></td>
                    <td><?= htmlspecialchars($s['nextduedate']) ?></td>
                    <td>
                        <span class="badge-status badge-<?= strtolower($s['domainstatus']) ?>">
                            <?= htmlspecialchars($s['domainstatus']) ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <a href="https://<?= htmlspecialchars($s['domain']) ?>:2083" target="_blank" class="btn-sm-act" title="cPanel">
                            <i class="fab fa-cpanel" style="color: #ea580c;"></i>
                        </a>
                        <a href="services.php?client_id=<?= $s['userid'] ?>" class="btn-sm-act" title="Manage">
                            <i class="fas fa-edit"></i> Manage
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php AdminLayout::footer(); ?>
