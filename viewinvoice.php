<?php
/**
 * Faridpur Web Host - Standalone Invoice Viewer & Payment Center
 * Fully independent of WHMCS licensing
 */

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';
require_once __DIR__ . '/custom_core/Billing.php';
require_once __DIR__ . '/custom_core/Layout.php';

use CustomCore\Auth;
use CustomCore\Billing;
use CustomCore\Layout;
use CustomCore\Database;

Auth::initSession();

$invoiceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$invoiceId) {
    die("Invalid Invoice ID.");
}

$clientId = Auth::getCurrentClientId();
$isAdmin = Auth::isAdminLoggedIn();

// If not logged in as client or admin, redirect to login
if (!$clientId && !$isAdmin) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$invoice = Billing::getInvoiceDetails($invoiceId, $isAdmin ? null : $clientId);
if (!$invoice) {
    die("Invoice not found or access denied.");
}

$client = $invoice['client'];
$items = $invoice['items'];
$isPaid = strtolower($invoice['status']) === 'paid';
$invoiceNum = !empty($invoice['invoicenum']) ? $invoice['invoicenum'] : '#' . $invoice['id'];

// Handle Admin Quick Pay Action
$adminMsg = '';
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_mark_paid'])) {
    $db = Database::connect();
    $amount = (float)$invoice['total'];
    $method = trim($_POST['admin_gateway'] ?? 'Manual');
    $trx = trim($_POST['admin_transid'] ?? '');
    if (empty($trx)) {
        $trx = 'ADMIN-' . time();
    }

    // 1. Record in tblaccounts
    $stmt = $db->prepare("
        INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, rate, transid, invoiceid)
        VALUES (?, 2, ?, NOW(), ?, ?, 0.00, 0.00, 1.00000, ?, ?)
    ");
    $stmt->execute([$invoice['userid'], $method, "Invoice #{$invoiceId} Paid by Admin via {$method}", $amount, $trx, $invoiceId]);

    // 2. Update tblinvoices
    $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW(), paymentmethod = ? WHERE id = ?")->execute([$method, $invoiceId]);

    // 3. Auto-activate associated order/services
    $order = $db->query("SELECT id FROM tblorders WHERE invoiceid = {$invoiceId} LIMIT 1")->fetch();
    if ($order) {
        $db->prepare("UPDATE tblorders SET status = 'Active' WHERE id = ?")->execute([$order['id']]);
        $db->prepare("UPDATE tblhosting SET domainstatus = 'Active' WHERE orderid = ?")->execute([$order['id']]);
        $db->prepare("UPDATE tbldomains SET status = 'Active' WHERE orderid = ?")->execute([$order['id']]);
    }

    header("Location: viewinvoice.php?id={$invoiceId}&paid_admin=1");
    exit;
}

// Handle payment notification submission from client
$paymentSubmitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_payment'])) {
    $method = trim($_POST['method'] ?? 'bKash');
    $trxId = trim($_POST['trx_id'] ?? '');
    $senderPhone = trim($_POST['sender_phone'] ?? '');

    if (!empty($trxId)) {
        $db = Database::connect();
        $noteText = "Client submitted payment via {$method} | TrxID: {$trxId} | Sender: {$senderPhone} at " . date('Y-m-d H:i:s');
        $db->prepare("UPDATE tblinvoices SET notes = CONCAT(IFNULL(notes,''), '\n', ?) WHERE id = ?")->execute([$noteText, $invoiceId]);
        $paymentSubmitted = true;
    }
}

Layout::header("Invoice {$invoiceNum}", "invoices");
?>

<div style="max-width: 900px; margin: 40px auto; padding: 0 20px;">

    <?php if ($isAdmin): ?>
        <!-- Admin Command Bar -->
        <div style="background: #0f172a; color: #ffffff; border-radius: 12px; padding: 14px 20px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(56, 189, 248, 0.2); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <div style="font-size: 14px; font-weight: 800; color: #ffffff;">Admin Billing Authority</div>
                    <div style="font-size: 12px; color: #94a3b8;">Viewing client invoice as Administrator</div>
                </div>
            </div>

            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <a href="/admin/invoices.php?action=edit&id=<?= $invoiceId ?>" style="background: rgba(255,255,255,0.12); color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-edit"></i> Open Admin Editor
                </a>

                <?php if (!$isPaid): ?>
                    <form method="POST" action="" style="display: flex; gap: 8px; align-items: center; margin: 0;">
                        <input type="hidden" name="admin_mark_paid" value="1">
                        <select name="admin_gateway" style="padding: 7px 10px; border-radius: 6px; font-size: 12px; border: 1px solid #475569; background: #1e293b; color: #fff;">
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Rocket">Rocket</option>
                            <option value="Bank">Bank Wire</option>
                            <option value="Manual">Manual / Cash</option>
                        </select>
                        <input type="text" name="admin_transid" placeholder="TrxID (e.g. 9J87K1)" style="padding: 7px 10px; border-radius: 6px; font-size: 12px; border: 1px solid #475569; background: #1e293b; color: #fff; width: 130px;">
                        <button type="submit" style="background: #00b074; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12.5px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                            <i class="fas fa-check-circle"></i> Mark Paid &amp; Activate
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['paid_admin'])): ?>
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; margin-bottom: 24px;">
            <i class="fas fa-check-circle mr-2"></i> Invoice #<?= $invoiceId ?> has been paid and marked Paid by Admin! Associated services are activated.
        </div>
    <?php endif; ?>

    <!-- Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <a href="<?= $isAdmin ? '/admin/invoices.php' : '/clientarea.php?action=invoices' ?>" class="btn-fwh-outline" style="font-size: 13.5px;">
            <i class="fas fa-arrow-left"></i> Back to Invoices
        </a>
        <button type="button" onclick="window.print()" class="btn-fwh-outline" style="font-size: 13.5px;">
            <i class="fas fa-print"></i> Print Invoice
        </button>
    </div>

    <!-- MAIN INVOICE PAPER -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">

        <!-- Invoice Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 30px;">
            <div>
                <img src="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png" alt="Faridpur Web Host" style="height: 42px; margin-bottom: 12px;" onerror="this.src='/templates/faridpur-fastycloud/images/logo.png'">
                <div style="font-size: 20px; font-weight: 800; color: #0f172a;">Faridpur Web Host</div>
                <div style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-top: 4px;">
                    Faridpur, Dhaka, Bangladesh<br>
                    support@faridpurwebhost.com | https://faridpurwebhost.com
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 26px; font-weight: 900; color: #0f172a; margin-bottom: 6px;">
                    INVOICE
                </div>
                <div style="font-size: 15px; font-weight: 700; color: #1b5eaf; margin-bottom: 10px;">
                    <?= htmlspecialchars($invoiceNum) ?>
                </div>
                <div>
                    <span class="badge-status badge-<?= strtolower($invoice['status']) ?>" style="font-size: 14px; padding: 6px 16px;">
                        <?= strtoupper($invoice['status']) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Meta Details Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin: 30px 0;">
            <div>
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; color: #94a3b8; margin-bottom: 6px;">Invoiced To</div>
                <div style="font-size: 15px; font-weight: 700; color: #0f172a;"><?= htmlspecialchars(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? '')) ?></div>
                <?php if (!empty($client['companyname'])): ?>
                    <div style="font-size: 13.5px; font-weight: 600; color: #475569;"><?= htmlspecialchars($client['companyname']) ?></div>
                <?php endif; ?>
                <div style="font-size: 13.5px; color: #64748b; margin-top: 4px; line-height: 1.5;">
                    <?= !empty($client['address1']) ? htmlspecialchars($client['address1']) . '<br>' : '' ?>
                    <?= !empty($client['city']) ? htmlspecialchars($client['city']) : '' ?><?= !empty($client['state']) ? ', ' . htmlspecialchars($client['state']) : '' ?><br>
                    <?= htmlspecialchars($client['email'] ?? '') ?>
                </div>
            </div>
            <div style="text-align: right;">
                <table style="display: inline-table; font-size: 13.5px; line-height: 2;">
                    <tr>
                        <td style="color: #64748b; padding-right: 15px; text-align: left;">Invoice Date:</td>
                        <td style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($invoice['date']) ?></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; padding-right: 15px; text-align: left;">Due Date:</td>
                        <td style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($invoice['duedate']) ?></td>
                    </tr>
                    <?php if ($isPaid && !empty($invoice['datepaid'])): ?>
                        <tr>
                            <td style="color: #64748b; padding-right: 15px; text-align: left;">Payment Date:</td>
                            <td style="font-weight: 700; color: #16a34a;"><?= htmlspecialchars($invoice['datepaid']) ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="fwh-table" style="margin-bottom: 30px; width: 100%;">
            <thead>
                <tr>
                    <th style="padding: 12px 16px;">Description</th>
                    <th style="text-align: right; padding: 12px 16px; width: 140px;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td style="padding: 16px;">Web Hosting / Domain Service</td>
                        <td style="text-align: right; padding: 16px; font-weight: 700;">৳ <?= number_format((float)$invoice['total'], 2) ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td style="padding: 16px; color: #1e293b; font-size: 14px; line-height: 1.5;">
                                <?= nl2br(htmlspecialchars($item['description'])) ?>
                            </td>
                            <td style="text-align: right; padding: 16px; font-weight: 700; font-size: 14.5px;">
                                ৳ <?= number_format((float)$item['amount'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Total Calculation Box -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 35px;">
            <div style="width: 280px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 20px;">
                <div style="display: flex; justify-content: space-between; font-size: 13.5px; color: #64748b; margin-bottom: 8px;">
                    <span>Sub Total:</span>
                    <strong style="color: #0f172a;">৳ <?= number_format((float)$invoice['subtotal'] > 0 ? (float)$invoice['subtotal'] : (float)$invoice['total'], 2) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13.5px; color: #64748b; margin-bottom: 8px;">
                    <span>Credit / Discount:</span>
                    <strong style="color: #0f172a;">৳ <?= number_format((float)($invoice['credit'] ?? 0), 2) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; color: #0f172a; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                    <span>Total Due:</span>
                    <span style="color: #1b5eaf;">৳ <?= number_format((float)$invoice['total'], 2) ?></span>
                </div>
            </div>
        </div>

        <?php if (!$isPaid): ?>
            <!-- PAYMENT GATEWAY & INSTRUCTIONS -->
            <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 14px; padding: 25px; margin-top: 20px;">
                <h3 style="font-size: 17px; font-weight: 800; color: #1e3a8a; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-money-check-alt"></i> Payment Instructions (বিকাশ / নগদ / ব্যাংক)
                </h3>
                <div style="font-size: 14px; color: #1e40af; line-height: 1.7; margin-bottom: 20px;">
                    অনুগ্রহ করে নিচের যেকোনো নম্বরে <strong>৳ <?= number_format((float)$invoice['total'], 2) ?></strong> সেন্ড মানি করুন এবং রেফারেন্সে ইনভয়েস নম্বর <code><?= htmlspecialchars($invoiceNum) ?></code> উল্লেখ করুন:
                    <div style="margin-top: 10px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                        <div style="background: #ffffff; padding: 12px 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
                            <strong style="color: #e11484;">bKash (Personal):</strong><br>
                            <span style="font-size: 16px; font-weight: 800; color: #0f172a;">01700-000000</span>
                        </div>
                        <div style="background: #ffffff; padding: 12px 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
                            <strong style="color: #f7941d;">Nagad (Personal):</strong><br>
                            <span style="font-size: 16px; font-weight: 800; color: #0f172a;">01700-000000</span>
                        </div>
                    </div>
                </div>

                <?php if ($paymentSubmitted): ?>
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 16px; border-radius: 10px; font-size: 14px; font-weight: 600;">
                        <i class="fas fa-check-circle"></i> ধন্যবাদ! আপনার পেমেন্ট তথ্য সফলভাবে পাঠানো হয়েছে। অ্যাডমিন ভেরিফাই করে ইনভয়েসটি পেইড মার্ক করবেন।
                    </div>
                <?php else: ?>
                    <form method="POST" action="" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px 20px;">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 12px; font-size: 14px;">
                            পেমেন্ট সম্পন্ন করার পর নিচের ফর্মটি পূরণ করুন:
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 14px;">
                            <div>
                                <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 4px;">Payment Method</label>
                                <select name="method" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                                    <option value="bKash">bKash</option>
                                    <option value="Nagad">Nagad</option>
                                    <option value="Rocket">Rocket</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 4px;">Transaction ID (TrxID)</label>
                                <input type="text" name="trx_id" required placeholder="e.g. 9J87K12L" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 4px;">Sender Phone / A/C</label>
                                <input type="text" name="sender_phone" placeholder="017xxxxxxxx" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                            </div>
                        </div>
                        <button type="submit" name="submit_payment" class="btn-fwh-primary" style="padding: 9px 18px; font-size: 13.5px;">
                            <i class="fas fa-paper-plane"></i> Submit Payment Verification
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

</div>

<?php Layout::footer(); ?>
