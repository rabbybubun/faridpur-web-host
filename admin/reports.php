<?php
/**
 * Faridpur Web Host - Admin Reports Center
 * Revenue Analytics, Monthly Breakdown, Top Clients, and Expiring Domains/Services
 */
require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';
require_once dirname(__DIR__) . '/custom_core/Mailer.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use CustomCore\Mailer;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$reportTab = $_GET['view'] ?? 'overview';
if (!in_array($reportTab, ['overview', 'monthly', 'expiring', 'clients'])) $reportTab = 'overview';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_expiry_reminder') {
    $uid = (int)($_POST['userid'] ?? 0);
    $item = trim($_POST['item'] ?? '');
    $due = trim($_POST['due'] ?? '');
    $c = $db->query("SELECT email, firstname FROM tblclients WHERE id = {$uid} LIMIT 1")->fetch();
    if ($c && !empty($c['email'])) {
        $subj = "Renewal Reminder: {$item} expires on {$due}";
        $body = "<p>Hello " . htmlspecialchars($c['firstname']) . ",</p><p>This is a friendly reminder that <strong>" . htmlspecialchars($item) . "</strong> is due for renewal on <strong>" . htmlspecialchars($due) . "</strong>.</p><p>Please log in to your <a href=\"https://faridpurwebhost.com/clientarea.php\">Client Portal</a> to renew and avoid service interruption.</p>";
        if (Mailer::send($uid, $c['email'], $subj, $body, 'Renewal Reminder')) {
            $msg = "Reminder email sent to {$c['email']} for {$item}.";
        }
    }
}

$revToday = (float)$db->query("SELECT COALESCE(SUM(amountin - fees), 0) FROM tblaccounts WHERE DATE(date) = CURDATE()")->fetchColumn();
$revMonth = (float)$db->query("SELECT COALESCE(SUM(amountin - fees), 0) FROM tblaccounts WHERE YEAR(date) = YEAR(CURDATE()) AND MONTH(date) = MONTH(CURDATE())")->fetchColumn();
$revYear = (float)$db->query("SELECT COALESCE(SUM(amountin - fees), 0) FROM tblaccounts WHERE YEAR(date) = YEAR(CURDATE())")->fetchColumn();
$revTotal = (float)$db->query("SELECT COALESCE(SUM(amountin - fees), 0) FROM tblaccounts")->fetchColumn();
$unpaidTotal = (float)$db->query("SELECT COALESCE(SUM(total), 0) FROM tblinvoices WHERE status = 'Unpaid'")->fetchColumn();
$activeDomainsCount = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE status = 'Active'")->fetchColumn();
$activeServicesCount = (int)$db->query("SELECT COUNT(*) FROM tblhosting WHERE domainstatus = 'Active'")->fetchColumn();

$monthlyIncome = $db->query("
    SELECT DATE_FORMAT(date, '%Y-%m') AS ym,
           COUNT(*) AS tx_count,
           COALESCE(SUM(amountin), 0) AS gross,
           COALESCE(SUM(fees), 0) AS fees,
           COALESCE(SUM(amountin - fees), 0) AS net
    FROM tblaccounts
    GROUP BY ym
    ORDER BY ym DESC
    LIMIT 12
")->fetchAll();

$topClients = $db->query("
    SELECT c.id, c.firstname, c.lastname, c.email, c.credit,
           COALESCE(SUM(a.amountin), 0) AS total_spent,
           (SELECT COUNT(*) FROM tbldomains d WHERE d.userid = c.id AND d.status = 'Active') AS active_domains,
           (SELECT COUNT(*) FROM tblhosting h WHERE h.userid = c.id AND h.domainstatus = 'Active') AS active_services
    FROM tblclients c
    LEFT JOIN tblaccounts a ON a.userid = c.id
    GROUP BY c.id
    ORDER BY total_spent DESC
    LIMIT 50
")->fetchAll();

$expiringDomains = $db->query("
    SELECT d.*, c.firstname, c.lastname, c.email
    FROM tbldomains d
    LEFT JOIN tblclients c ON c.id = d.userid
    WHERE d.status = 'Active' AND d.expirydate > '0000-00-00' AND d.expirydate <= DATE_ADD(CURDATE(), INTERVAL 45 DAY)
    ORDER BY d.expirydate ASC
")->fetchAll();

$expiringServices = $db->query("
    SELECT h.*, p.name AS pkg_name, c.firstname, c.lastname, c.email
    FROM tblhosting h
    LEFT JOIN tblproducts p ON p.id = h.packageid
    LEFT JOIN tblclients c ON c.id = h.userid
    WHERE h.domainstatus = 'Active' AND h.nextduedate > '0000-00-00' AND h.nextduedate <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY h.nextduedate ASC
")->fetchAll();

AdminLayout::header("Reports & Analytics", "reports");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div style="display:flex; gap:8px; border-bottom:2px solid #e2e8f0; margin-bottom:22px; flex-wrap:wrap;">
    <a href="reports.php?view=overview" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $reportTab === 'overview' ? '#1b5eaf' : '#64748b' ?>; border-bottom:3px solid <?= $reportTab === 'overview' ? '#1b5eaf' : 'transparent' ?>;">Overview</a>
    <a href="reports.php?view=monthly" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $reportTab === 'monthly' ? '#1b5eaf' : '#64748b' ?>; border-bottom:3px solid <?= $reportTab === 'monthly' ? '#1b5eaf' : 'transparent' ?>;">Monthly Income</a>
    <a href="reports.php?view=expiring" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $reportTab === 'expiring' ? '#1b5eaf' : '#64748b' ?>; border-bottom:3px solid <?= $reportTab === 'expiring' ? '#1b5eaf' : 'transparent' ?>;">Expiring Soon (<?= count($expiringDomains) + count($expiringServices) ?>)</a>
    <a href="reports.php?view=clients" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $reportTab === 'clients' ? '#1b5eaf' : '#64748b' ?>; border-bottom:3px solid <?= $reportTab === 'clients' ? '#1b5eaf' : 'transparent' ?>;">Top Clients</a>
</div>

<?php if ($reportTab === 'overview' || $reportTab === 'monthly'): ?>
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:16px; margin-bottom:24px;">
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Revenue Today</div>
        <div style="font-size:21px; font-weight:800; color:#00b074; margin-top:6px;">TK <?= number_format($revToday, 2) ?></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">This Month</div>
        <div style="font-size:21px; font-weight:800; color:#0284c7; margin-top:6px;">TK <?= number_format($revMonth, 2) ?></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">This Year</div>
        <div style="font-size:21px; font-weight:800; color:#7c3aed; margin-top:6px;">TK <?= number_format($revYear, 2) ?></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">All-Time Net</div>
        <div style="font-size:21px; font-weight:800; color:#0f172a; margin-top:6px;">TK <?= number_format($revTotal, 2) ?></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Unpaid Invoices</div>
        <div style="font-size:21px; font-weight:800; color:#dc2626; margin-top:6px;">TK <?= number_format($unpaidTotal, 2) ?></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
        <div style="font-size:11.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Active Assets</div>
        <div style="font-size:18px; font-weight:800; color:#0f172a; margin-top:6px;"><?= $activeDomainsCount ?> Domains &bull; <?= $activeServicesCount ?> Services</div>
    </div>
</div>

<h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">Monthly Income Statement</h3>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; margin-bottom:24px;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Month</th><th style="padding:12px 16px;">Transactions</th><th style="padding:12px 16px;">Gross Income</th><th style="padding:12px 16px;">Gateway Fees</th><th style="padding:12px 16px;">Net Revenue</th></tr></thead>
        <tbody>
        <?php if (empty($monthlyIncome)): ?>
            <tr><td colspan="5" style="text-align:center; padding:28px; color:#64748b;">No transactions recorded yet.</td></tr>
        <?php else: foreach ($monthlyIncome as $m): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($m['ym']) ?></strong></td>
                <td style="padding:12px 16px;"><?= (int)$m['tx_count'] ?></td>
                <td style="padding:12px 16px;">TK <?= number_format((float)$m['gross'], 2) ?></td>
                <td style="padding:12px 16px; color:#dc2626;">TK <?= number_format((float)$m['fees'], 2) ?></td>
                <td style="padding:12px 16px; font-weight:800; color:#00b074;">TK <?= number_format((float)$m['net'], 2) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php if ($reportTab === 'overview' || $reportTab === 'expiring'): ?>
<h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">Domains Expiring Within 45 Days (<?= count($expiringDomains) ?>)</h3>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; margin-bottom:24px;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Domain</th><th style="padding:12px 16px;">Client</th><th style="padding:12px 16px;">Expiry Date</th><th style="padding:12px 16px;">Recurring</th><th style="padding:12px 16px; text-align:right;">Action</th></tr></thead>
        <tbody>
        <?php if (empty($expiringDomains)): ?>
            <tr><td colspan="5" style="text-align:center; padding:28px; color:#64748b;">No domains expiring in the next 45 days.</td></tr>
        <?php else: foreach ($expiringDomains as $d): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($d['domain']) ?></strong></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars(trim(($d['firstname'] ?? '') . ' ' . ($d['lastname'] ?? ''))) ?> (<?= htmlspecialchars($d['email'] ?? '') ?>)</td>
                <td style="padding:12px 16px; font-weight:700; color:#dc2626;"><?= htmlspecialchars($d['expirydate']) ?></td>
                <td style="padding:12px 16px;">TK <?= number_format((float)$d['recurringamount'], 2) ?></td>
                <td style="padding:12px 16px; text-align:right;">
                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="send_expiry_reminder"><input type="hidden" name="userid" value="<?= (int)$d['userid'] ?>"><input type="hidden" name="item" value="<?= htmlspecialchars($d['domain']) ?>"><input type="hidden" name="due" value="<?= htmlspecialchars($d['expirydate']) ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-bell"></i> Send Reminder</button></form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">Hosting Services Due Within 30 Days (<?= count($expiringServices) ?>)</h3>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; margin-bottom:24px;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Service / Domain</th><th style="padding:12px 16px;">Client</th><th style="padding:12px 16px;">Next Due</th><th style="padding:12px 16px;">Amount</th><th style="padding:12px 16px; text-align:right;">Action</th></tr></thead>
        <tbody>
        <?php if (empty($expiringServices)): ?>
            <tr><td colspan="5" style="text-align:center; padding:28px; color:#64748b;">No hosting services due in the next 30 days.</td></tr>
        <?php else: foreach ($expiringServices as $s): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($s['pkg_name'] ?: 'Hosting') ?></strong> <span style="color:#64748b;">(<?= htmlspecialchars($s['domain'] ?: '-') ?>)</span></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars(trim(($s['firstname'] ?? '') . ' ' . ($s['lastname'] ?? ''))) ?></td>
                <td style="padding:12px 16px; font-weight:700; color:#d97706;"><?= htmlspecialchars($s['nextduedate']) ?></td>
                <td style="padding:12px 16px;">TK <?= number_format((float)$s['amount'], 2) ?></td>
                <td style="padding:12px 16px; text-align:right;">
                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="send_expiry_reminder"><input type="hidden" name="userid" value="<?= (int)$s['userid'] ?>"><input type="hidden" name="item" value="<?= htmlspecialchars(($s['pkg_name'] ?: 'Hosting') . ' ' . $s['domain']) ?>"><input type="hidden" name="due" value="<?= htmlspecialchars($s['nextduedate']) ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-bell"></i> Send Reminder</button></form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php if ($reportTab === 'clients'): ?>
<h3 style="font-size:16px; font-weight:800; margin:0 0 12px;">Top Clients by Total Spend</h3>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Client</th><th style="padding:12px 16px;">Active Domains</th><th style="padding:12px 16px;">Active Services</th><th style="padding:12px 16px;">Credit Balance</th><th style="padding:12px 16px;">Total Paid</th></tr></thead>
        <tbody>
        <?php foreach ($topClients as $tc): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><a href="clientsummary.php?id=<?= (int)$tc['id'] ?>" style="font-weight:700; color:#0f172a; text-decoration:none;"><?= htmlspecialchars(trim($tc['firstname'] . ' ' . $tc['lastname'])) ?></a><div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars($tc['email']) ?></div></td>
                <td style="padding:12px 16px;"><?= (int)$tc['active_domains'] ?></td>
                <td style="padding:12px 16px;"><?= (int)$tc['active_services'] ?></td>
                <td style="padding:12px 16px;">TK <?= number_format((float)$tc['credit'], 2) ?></td>
                <td style="padding:12px 16px; font-weight:800; color:#00b074;">TK <?= number_format((float)$tc['total_spent'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php AdminLayout::footer(); ?>
