<?php
/**
 * Faridpur Web Host - Admin Payment Gateways & Manual Deposit/Invoice Approval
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
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    $invId = (int)($_POST['invoice_id'] ?? 0);

    if ($act === 'approve_invoice' && $invId > 0) {
        $invStmt = $db->prepare("SELECT * FROM tblinvoices WHERE id = ? AND status = 'Unpaid' LIMIT 1");
        $invStmt->execute([$invId]);
        $inv = $invStmt->fetch();
        if ($inv) {
            $amt = (float)$inv['total'];
            $uid = (int)$inv['userid'];
            $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW() WHERE id = ?")->execute([$invId]);
            $db->prepare("INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, transid, invoiceid) VALUES (?, 2, ?, NOW(), ?, ?, 0, 0, ?, ?)")
               ->execute([$uid, $inv['paymentmethod'] ?: 'bKash', "Invoice #{$invId} Approved by Admin", $amt, 'ADM-' . $invId . '-' . time(), $invId]);

            // If AddFunds, add credit to client
            $items = $db->prepare("SELECT * FROM tblinvoiceitems WHERE invoiceid = ?");
            $items->execute([$invId]);
            foreach ($items->fetchAll() as $it) {
                if ($it['type'] === 'AddFunds') {
                    $cur = (float)$db->query("SELECT credit FROM tblclients WHERE id = {$uid}")->fetchColumn();
                    $db->prepare("UPDATE tblclients SET credit = ? WHERE id = ?")->execute([$cur + (float)$it['amount'], $uid]);
                    $db->prepare("INSERT INTO tblcredit (clientid, date, description, amount) VALUES (?, CURDATE(), ?, ?)")
                       ->execute([$uid, "Deposit Approved - Invoice #{$invId}", (float)$it['amount']]);
                } elseif ($it['type'] === 'DomainReseller') {
                    $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
                    $chk = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ?");
                    $chk->execute([$uid]);
                    if ($chk->fetch()) {
                        $db->prepare("UPDATE mod_domainsreseller_clients SET status = 'active', setup_fee_paid = 1, updated_at = NOW() WHERE client_id = ?")->execute([$uid]);
                    } else {
                        $db->prepare("INSERT INTO mod_domainsreseller_clients (client_id, group_id, api_key, allowed_ips, status, setup_fee_paid, invoice_id, created_at, updated_at) VALUES (?, 0, ?, '', 'active', 1, ?, NOW(), NOW())")
                           ->execute([$uid, $newKey, $invId]);
                    }
                }
            }
            try {
                Mailer::sendTemplate('Invoice Payment Confirmation', $uid, [
                    'invoice_num' => $invId,
                    'invoice_total' => 'TK ' . number_format($amt, 2),
                ]);
            } catch (\Throwable $e) {}
            $msg = "Invoice #{$invId} approved and marked Paid (TK " . number_format($amt, 2) . ").";
        } else {
            $err = "Invoice #{$invId} is not unpaid or not found.";
        }
    } elseif ($act === 'cancel_invoice' && $invId > 0) {
        $db->prepare("UPDATE tblinvoices SET status = 'Cancelled' WHERE id = ?")->execute([$invId]);
        $msg = "Invoice #{$invId} cancelled.";
    }
}

$pendingDeposits = $db->query("
    SELECT i.*, c.firstname, c.lastname, c.email,
           (SELECT GROUP_CONCAT(description SEPARATOR ' | ') FROM tblinvoiceitems WHERE invoiceid = i.id) AS items_desc
    FROM tblinvoices i
    LEFT JOIN tblclients c ON c.id = i.userid
    WHERE i.status = 'Unpaid'
    ORDER BY i.id DESC
    LIMIT 50
")->fetchAll();

$gateways = $db->query("SELECT gateway, setting, value FROM tblpaymentgateways WHERE setting IN ('name', 'visible', 'type') ORDER BY gateway")->fetchAll();
$gwList = [];
foreach ($gateways as $g) {
    $gwList[$g['gateway']][$g['setting']] = $g['value'];
}

AdminLayout::header("Payment Gateways & Approvals", "gateways");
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

<h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 800; color: #0f172a;">Pending Manual / Unpaid Invoices (<?= count($pendingDeposits) ?>)</h2>
<div class="panel-card" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 28px;">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 12px 16px;">Invoice #</th>
                <th style="padding: 12px 16px;">Client</th>
                <th style="padding: 12px 16px;">Method / Notes</th>
                <th style="padding: 12px 16px;">Items</th>
                <th style="padding: 12px 16px;">Amount</th>
                <th style="padding: 12px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pendingDeposits)): ?>
                <tr><td colspan="6" style="text-align:center; padding:32px; color:#64748b;">No unpaid invoices pending approval.</td></tr>
            <?php else: ?>
                <?php foreach ($pendingDeposits as $inv): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px 16px;"><strong>#<?= (int)$inv['id'] ?></strong><div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars($inv['date']) ?></div></td>
                        <td style="padding: 12px 16px;">
                            <a href="clientsummary.php?id=<?= (int)$inv['userid'] ?>" style="font-weight:700; color:#0f172a; text-decoration:none;"><?= htmlspecialchars(trim(($inv['firstname'] ?? '') . ' ' . ($inv['lastname'] ?? ''))) ?></a>
                            <div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars($inv['email'] ?? '') ?></div>
                        </td>
                        <td style="padding: 12px 16px;">
                            <strong><?= htmlspecialchars($inv['paymentmethod'] ?: 'bKash') ?></strong>
                            <?php if (!empty($inv['notes'])): ?><div style="font-size:11.5px; color:#0284c7;"><?= htmlspecialchars($inv['notes']) ?></div><?php endif; ?>
                        </td>
                        <td style="padding: 12px 16px; max-width: 260px; color:#475569;"><?= htmlspecialchars($inv['items_desc'] ?? '-') ?></td>
                        <td style="padding: 12px 16px; font-weight:800;">TK <?= number_format((float)$inv['total'], 2) ?></td>
                        <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Approve Invoice #<?= (int)$inv['id'] ?> as Paid?');">
                                <input type="hidden" name="action" value="approve_invoice">
                                <input type="hidden" name="invoice_id" value="<?= (int)$inv['id'] ?>">
                                <button type="submit" style="background:#00b074; color:#fff; border:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:700; cursor:pointer;"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Cancel Invoice #<?= (int)$inv['id'] ?>?');">
                                <input type="hidden" name="action" value="cancel_invoice">
                                <input type="hidden" name="invoice_id" value="<?= (int)$inv['id'] ?>">
                                <button type="submit" class="btn-topbar" style="font-size:12px; padding:5px 10px; color:#dc2626;"><i class="fas fa-times"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<h2 style="margin: 0 0 14px; font-size: 18px; font-weight: 800; color: #0f172a;">Configured Gateways</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
    <?php foreach ($gwList as $gwKey => $gwData): ?>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px;">
            <div style="font-weight:800; font-size:15px; color:#0f172a;"><?= htmlspecialchars($gwData['name'] ?? $gwKey) ?></div>
            <div style="font-size:12px; color:#64748b; margin-top:4px;">Module: <code><?= htmlspecialchars($gwKey) ?></code></div>
        </div>
    <?php endforeach; ?>
</div>
<?php AdminLayout::footer(); ?>
