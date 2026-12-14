<?php
/**
 * Faridpur Web Host - Admin Activity, Email & API Logs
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
$tab = $_GET['tab'] ?? 'emails';
if (!in_array($tab, ['emails', 'activity', 'api'])) $tab = 'emails';
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'resend_email') {
        $eid = (int)($_POST['email_id'] ?? 0);
        $st = $db->prepare("SELECT * FROM tblemails WHERE id = ? LIMIT 1");
        $st->execute([$eid]);
        $em = $st->fetch();
        if ($em && !empty($em['to'])) {
            $ok = Mailer::send((int)$em['userid'], $em['to'], $em['subject'], $em['message']);
            if ($ok) $msg = "Email #{$eid} resent to {$em['to']}.";
            else $err = "Failed to resend email #{$eid}.";
        }
    } elseif ($act === 'delete_log') {
        $ltype = $_POST['log_type'] ?? '';
        $lid = (int)($_POST['log_id'] ?? 0);
        $tblMap = ['emails' => 'tblemails', 'activity' => 'tblactivitylog', 'api' => 'mod_domainsreseller_logs'];
        if (isset($tblMap[$ltype]) && $lid > 0) {
            $db->prepare("DELETE FROM `{$tblMap[$ltype]}` WHERE id = ?")->execute([$lid]);
            $msg = "Log #{$lid} deleted.";
        }
    } elseif ($act === 'clear_logs') {
        $ltype = $_POST['log_type'] ?? '';
        $tblMap = ['emails' => 'tblemails', 'activity' => 'tblactivitylog', 'api' => 'mod_domainsreseller_logs'];
        if (isset($tblMap[$ltype])) {
            $db->exec("DELETE FROM `{$tblMap[$ltype]}`");
            $msg = "All " . htmlspecialchars($ltype) . " logs cleared.";
        }
    }
}

AdminLayout::header("Activity & Email Logs", "logs");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div style="background:#fee2e2; color:#b91c1c; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #e2e8f0; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; gap:8px;">
        <a href="logs.php?tab=emails" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $tab === 'emails' ? '#00b074' : '#64748b' ?>; border-bottom:3px solid <?= $tab === 'emails' ? '#00b074' : 'transparent' ?>;">Email Logs</a>
        <a href="logs.php?tab=activity" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $tab === 'activity' ? '#00b074' : '#64748b' ?>; border-bottom:3px solid <?= $tab === 'activity' ? '#00b074' : 'transparent' ?>;">System Activity</a>
        <a href="logs.php?tab=api" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $tab === 'api' ? '#00b074' : '#64748b' ?>; border-bottom:3px solid <?= $tab === 'api' ? '#00b074' : 'transparent' ?>;">Reseller API Logs</a>
    </div>
    <form method="POST" style="margin:0 0 6px;" onsubmit="return confirm('Clear ALL <?= htmlspecialchars($tab) ?> logs? This cannot be undone.');">
        <input type="hidden" name="action" value="clear_logs">
        <input type="hidden" name="log_type" value="<?= htmlspecialchars($tab) ?>">
        <button type="submit" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:7px 14px; border-radius:8px; font-size:12.5px; font-weight:700; cursor:pointer;">
            <i class="fas fa-trash-alt"></i> Clear All <?= ucfirst(htmlspecialchars($tab)) ?> Logs
        </button>
    </form>
</div>

<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
<?php if ($tab === 'emails'):
    $rows = $db->query("SELECT e.*, c.firstname, c.lastname FROM tblemails e LEFT JOIN tblclients c ON c.id = e.userid ORDER BY e.id DESC LIMIT 200")->fetchAll();
?>
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Date</th><th style="padding:12px 16px;">Recipient</th><th style="padding:12px 16px;">Subject</th><th style="padding:12px 16px;">Status</th><th style="padding:12px 16px; text-align:right;">Action</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px; white-space:nowrap; color:#64748b;"><?= htmlspecialchars($r['date']) ?></td>
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($r['to']) ?></strong><div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''))) ?></div></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars($r['subject']) ?></td>
                <td style="padding:12px 16px;"><?= !empty($r['failed']) ? '<span style="color:#dc2626; font-weight:700;">Failed</span>' : '<span style="color:#16a34a; font-weight:700;">Sent</span>' ?></td>
                <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="resend_email"><input type="hidden" name="email_id" value="<?= (int)$r['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-paper-plane"></i> Resend</button></form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this email log?');"><input type="hidden" name="action" value="delete_log"><input type="hidden" name="log_type" value="emails"><input type="hidden" name="log_id" value="<?= (int)$r['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;" title="Delete"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($tab === 'activity'):
    $rows = $db->query("SELECT * FROM tblactivitylog ORDER BY id DESC LIMIT 200")->fetchAll();
?>
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Date</th><th style="padding:12px 16px;">Description</th><th style="padding:12px 16px;">User</th><th style="padding:12px 16px;">IP</th><th style="padding:12px 16px; text-align:right;">Action</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px; white-space:nowrap; color:#64748b;"><?= htmlspecialchars($r['date']) ?></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars($r['description']) ?></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars($r['user']) ?></td>
                <td style="padding:12px 16px; font-family:monospace;"><?= htmlspecialchars($r['ipaddr']) ?></td>
                <td style="padding:12px 16px; text-align:right;"><form method="POST" style="display:inline;" onsubmit="return confirm('Delete this activity log?');"><input type="hidden" name="action" value="delete_log"><input type="hidden" name="log_type" value="activity"><input type="hidden" name="log_id" value="<?= (int)$r['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;" title="Delete"><i class="fas fa-trash"></i></button></form></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else:
    $rows = $db->query("SELECT l.*, c.email FROM mod_domainsreseller_logs l LEFT JOIN tblclients c ON c.id = l.client_id ORDER BY l.id DESC LIMIT 200")->fetchAll();
?>
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Time</th><th style="padding:12px 16px;">Reseller</th><th style="padding:12px 16px;">Action</th><th style="padding:12px 16px;">Status</th><th style="padding:12px 16px;">IP</th><th style="padding:12px 16px; text-align:right;">Delete</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px; white-space:nowrap; color:#64748b;"><?= htmlspecialchars($r['created_at']) ?></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars($r['email'] ?? ('#' . $r['client_id'])) ?></td>
                <td style="padding:12px 16px;"><code><?= htmlspecialchars($r['action']) ?></code></td>
                <td style="padding:12px 16px;"><span style="font-weight:700; color:<?= (int)$r['status_code'] >= 400 ? '#dc2626' : '#16a34a' ?>;"><?= (int)$r['status_code'] ?></span></td>
                <td style="padding:12px 16px; font-family:monospace;"><?= htmlspecialchars($r['ip_address']) ?></td>
                <td style="padding:12px 16px; text-align:right;"><form method="POST" style="display:inline;" onsubmit="return confirm('Delete this API log?');"><input type="hidden" name="action" value="delete_log"><input type="hidden" name="log_type" value="api"><input type="hidden" name="log_id" value="<?= (int)$r['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;" title="Delete"><i class="fas fa-trash"></i></button></form></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php AdminLayout::footer(); ?>
