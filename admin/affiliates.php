<?php
/**
 * Faridpur Web Host - Admin Affiliates & Payouts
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'adjust_balance') {
        $affId = (int)($_POST['affiliate_id'] ?? 0);
        $amt = (float)($_POST['amount'] ?? 0);
        if ($affId > 0 && $amt != 0) {
            $db->prepare("UPDATE tblaffiliates SET balance = GREATEST(0, balance + ?), updated_at = NOW() WHERE id = ?")->execute([$amt, $affId]);
            $msg = "Affiliate #{$affId} balance adjusted by TK " . number_format($amt, 2) . ".";
        }
    } elseif ($act === 'record_payout') {
        $affId = (int)($_POST['affiliate_id'] ?? 0);
        $amt = (float)($_POST['amount'] ?? 0);
        if ($affId > 0 && $amt > 0) {
            $db->prepare("INSERT INTO tblaffiliateswithdrawals (affiliateid, date, amount, created_at, updated_at) VALUES (?, CURDATE(), ?, NOW(), NOW())")->execute([$affId, $amt]);
            $db->prepare("UPDATE tblaffiliates SET balance = GREATEST(0, balance - ?), withdrawn = withdrawn + ?, updated_at = NOW() WHERE id = ?")->execute([$amt, $amt, $affId]);
            $msg = "Payout of TK " . number_format($amt, 2) . " recorded for Affiliate #{$affId}.";
        }
    }
}

$affiliates = $db->query("
    SELECT a.*, c.firstname, c.lastname, c.email
    FROM tblaffiliates a
    LEFT JOIN tblclients c ON c.id = a.clientid
    ORDER BY a.id DESC
")->fetchAll();

$withdrawals = $db->query("
    SELECT w.*, a.clientid, c.firstname, c.lastname, c.email
    FROM tblaffiliateswithdrawals w
    LEFT JOIN tblaffiliates a ON a.id = w.affiliateid
    LEFT JOIN tblclients c ON c.id = a.clientid
    ORDER BY w.id DESC LIMIT 30
")->fetchAll();

AdminLayout::header("Affiliates & Payouts", "affiliates");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<h2 style="margin:0 0 16px; font-size:20px; font-weight:800;">Registered Affiliates (<?= count($affiliates) ?>)</h2>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; margin-bottom:26px;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">ID</th><th style="padding:12px 16px;">Client</th><th style="padding:12px 16px;">Visitors</th><th style="padding:12px 16px;">Available Balance</th><th style="padding:12px 16px;">Withdrawn</th><th style="padding:12px 16px; text-align:right;">Actions</th></tr></thead>
        <tbody>
        <?php if (empty($affiliates)): ?>
            <tr><td colspan="6" style="text-align:center; padding:30px; color:#64748b;">No affiliates registered yet.</td></tr>
        <?php else: foreach ($affiliates as $af): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;">#<?= (int)$af['id'] ?></td>
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars(trim(($af['firstname'] ?? '') . ' ' . ($af['lastname'] ?? ''))) ?></strong><div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars($af['email'] ?? '') ?></div></td>
                <td style="padding:12px 16px;"><?= (int)$af['visitors'] ?></td>
                <td style="padding:12px 16px; font-weight:800; color:#00b074;">TK <?= number_format((float)$af['balance'], 2) ?></td>
                <td style="padding:12px 16px;">TK <?= number_format((float)$af['withdrawn'], 2) ?></td>
                <td style="padding:12px 16px; text-align:right;">
                    <form method="POST" style="display:inline-flex; gap:6px; align-items:center;">
                        <input type="hidden" name="action" value="record_payout">
                        <input type="hidden" name="affiliate_id" value="<?= (int)$af['id'] ?>">
                        <input type="number" step="0.01" name="amount" value="<?= (float)$af['balance'] ?>" style="width:90px; padding:4px 8px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;">
                        <button type="submit" class="btn-topbar" style="font-size:11.5px; padding:5px 10px; color:#0284c7;">Payout</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<h3 style="margin:0 0 12px; font-size:17px; font-weight:800;">Recent Payouts</h3>
<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Date</th><th style="padding:12px 16px;">Client</th><th style="padding:12px 16px;">Amount</th></tr></thead>
        <tbody>
        <?php if (empty($withdrawals)): ?>
            <tr><td colspan="3" style="text-align:center; padding:24px; color:#64748b;">No payouts recorded yet.</td></tr>
        <?php else: foreach ($withdrawals as $w): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><?= htmlspecialchars($w['date']) ?></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars(trim(($w['firstname'] ?? '') . ' ' . ($w['lastname'] ?? ''))) ?></td>
                <td style="padding:12px 16px; font-weight:700;">TK <?= number_format((float)$w['amount'], 2) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php AdminLayout::footer(); ?>
