<?php
/**
 * Faridpur Web Host - Admin Invoice & Billing Management
 * Enhanced WHMCS-style Invoicing with Multi-Service Pricing Line Items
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

// Handle Invoice Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'mark_paid') {
        $invId = (int)$_POST['invoice_id'];
        $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW() WHERE id = ?")->execute([$invId]);
        $msg = "Invoice #{$invId} marked as Paid.";
    } elseif ($_POST['action'] === 'record_payment') {
        $invId = (int)$_POST['invoice_id'];
        $amount = (float)$_POST['amount'];
        $gateway = trim($_POST['gateway'] ?? 'bKash');
        $transid = trim($_POST['transid'] ?? '');

        if ($invId > 0 && $amount > 0) {
            $inv = $db->query("SELECT userid FROM tblinvoices WHERE id = {$invId}")->fetch();
            $uid = $inv ? (int)$inv['userid'] : 0;

            // 1. Add to tblaccounts
            $stmt = $db->prepare("
                INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, rate, transid, invoiceid)
                VALUES (?, 2, ?, NOW(), ?, ?, 0.00, 0.00, 1.00000, ?, ?)
            ");
            $desc = "Invoice Payment #{$invId} via {$gateway}";
            $stmt->execute([$uid, $gateway, $desc, $amount, $transid, $invId]);

            // 2. Mark invoice Paid
            $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW(), paymentmethod = ? WHERE id = ?")->execute([$gateway, $invId]);
            $msg = "Payment of TK " . number_format($amount, 2) . " (TrxID: {$transid}) recorded for Invoice #{$invId}!";
        } else {
            $err = "Invalid payment amount.";
        }
    } elseif ($_POST['action'] === 'mark_unpaid') {
        $invId = (int)$_POST['invoice_id'];
        $db->prepare("UPDATE tblinvoices SET status = 'Unpaid', datepaid = NULL WHERE id = ?")->execute([$invId]);
        $msg = "Invoice #{$invId} marked as Unpaid.";
    } elseif ($_POST['action'] === 'cancel_invoice') {
        $invId = (int)$_POST['invoice_id'];
        $db->prepare("UPDATE tblinvoices SET status = 'Cancelled' WHERE id = ?")->execute([$invId]);
        $msg = "Invoice #{$invId} cancelled.";
    } elseif ($_POST['action'] === 'delete_invoice') {
        $invId = (int)$_POST['invoice_id'];
        $db->prepare("DELETE FROM tblinvoiceitems WHERE invoiceid = ?")->execute([$invId]);
        $db->prepare("DELETE FROM tblinvoices WHERE id = ?")->execute([$invId]);
        $msg = "Invoice #{$invId} and its line items deleted permanently.";
    } elseif ($_POST['action'] === 'create_invoice') {
        $userid = (int)$_POST['userid'];
        $duedate = trim($_POST['duedate'] ?: date('Y-m-d', strtotime('+7 days')));
        $invoicedate = trim($_POST['invoicedate'] ?: date('Y-m-d'));
        $paymentmethod = trim($_POST['paymentmethod'] ?? 'bKash');
        $status = trim($_POST['status'] ?? 'Unpaid');
        $taxrate = (float)($_POST['taxrate'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');

        $descriptions = $_POST['item_desc'] ?? [];
        $amounts = $_POST['item_amount'] ?? [];
        $types = $_POST['item_type'] ?? [];
        $taxedFlags = $_POST['item_taxed'] ?? [];

        $validItems = [];
        $subtotal = 0.0;

        foreach ($descriptions as $idx => $desc) {
            $desc = trim($desc);
            $amt = (float)($amounts[$idx] ?? 0);
            $typ = trim($types[$idx] ?? 'Item');
            $isTaxed = !empty($taxedFlags[$idx]) ? 1 : 0;

            if (!empty($desc) && $amt > 0) {
                $validItems[] = [
                    'desc' => $desc,
                    'amount' => $amt,
                    'type' => $typ,
                    'taxed' => $isTaxed,
                ];
                $subtotal += $amt;
            }
        }

        if ($userid > 0 && !empty($validItems)) {
            $tax = ($taxrate > 0) ? round($subtotal * ($taxrate / 100), 2) : 0.0;
            $total = $subtotal + $tax;

            $stmt = $db->prepare("
                INSERT INTO tblinvoices (userid, invoicenum, date, duedate, subtotal, credit, tax, tax2, total, taxrate, status, paymentmethod, notes, created_at, updated_at)
                VALUES (?, '', ?, ?, ?, 0.00, ?, 0.00, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$userid, $invoicedate, $duedate, $subtotal, $tax, $total, $taxrate, $status, $paymentmethod, $notes]);
            $newInvId = (int)$db->lastInsertId();

            $itemStmt = $db->prepare("
                INSERT INTO tblinvoiceitems (invoiceid, userid, type, description, amount, taxed, duedate, paymentmethod)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            foreach ($validItems as $vi) {
                $itemStmt->execute([$newInvId, $userid, $vi['type'], $vi['desc'], $vi['amount'], $vi['taxed'], $duedate, $paymentmethod]);
            }

            if ($status === 'Paid') {
                $db->prepare("UPDATE tblinvoices SET datepaid = NOW() WHERE id = ?")->execute([$newInvId]);
                $desc = "Invoice Payment #{$newInvId} via {$paymentmethod}";
                $db->prepare("
                    INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, rate, transid, invoiceid)
                    VALUES (?, 2, ?, NOW(), ?, ?, 0.00, 0.00, 1.00000, ?, ?)
                ")->execute([$userid, $paymentmethod, $desc, $total, 'INV-' . $newInvId, $newInvId]);
            }

            $msg = "Invoice #{$newInvId} generated successfully with " . count($validItems) . " line item(s) totaling TK " . number_format($total, 2) . "!";
        } else {
            $err = "Please select a client and add at least one line item with a valid description and amount.";
        }
    } elseif ($_POST['action'] === 'send_overdue_reminders') {
        require_once dirname(__DIR__) . '/custom_core/Mailer.php';
        
        $overdueInvoices = $db->query("
            SELECT i.id, i.total, i.duedate, c.id AS client_id, c.firstname, c.lastname, c.email, c.companyname
            FROM tblinvoices i
            JOIN tblclients c ON i.userid = c.id
            WHERE i.status = 'Unpaid' AND i.duedate < CURDATE()
            ORDER BY i.duedate ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $sentCount = 0;
        foreach ($overdueInvoices as $oi) {
            $clientName = trim($oi['firstname'] . ' ' . $oi['lastname']);
            $toEmail = $oi['email'];
            $invId = $oi['id'];
            $invTotal = number_format((float)$oi['total'], 2);
            $invDue = date('d M Y', strtotime($oi['duedate']));

            $subject = "Urgent: Invoice Overdue Reminder - Invoice #{$invId} (TK {$invTotal})";
            $body = "
                <p>Dear {$clientName},</p>
                <p>This is an automated payment reminder notification that your invoice <strong>#{$invId}</strong> was due on <strong>{$invDue}</strong> and remains unpaid.</p>
                <div style='background: #f8fafc; border-left: 4px solid #e11d48; padding: 14px 18px; margin: 16px 0; border-radius: 6px;'>
                    <p style='margin: 0 0 6px 0;'><strong>Invoice Number:</strong> #{$invId}</p>
                    <p style='margin: 0 0 6px 0;'><strong>Amount Due:</strong> TK {$invTotal}</p>
                    <p style='margin: 0;'><strong>Due Date:</strong> {$invDue}</p>
                </div>
                <p>To avoid service suspension or interruption, please make payment via bKash or Nagad and update your transaction reference in the client portal:</p>
                <p><a href='https://faridpurwebhost.com/viewinvoice.php?id={$invId}' style='background: #00b074; color: #ffffff; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;'>View &amp; Pay Invoice Online</a></p>
                <p>If you have already paid this invoice within the last few hours, please accept our thanks and disregard this message.</p>
                <p>Best regards,<br><strong>Faridpur Web Host Billing Department</strong></p>
            ";

            $sent = \CustomCore\Mailer::send((int)$oi['client_id'], $toEmail, $subject, $body, 'Invoice Overdue Notice');
            if ($sent) {
                $sentCount++;
            }
        }
        $msg = "Overdue payment reminder notifications sent to {$sentCount} client(s) with overdue invoices!";
    }
}

// Filters & Search
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : 0;
$statusFilter = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT i.*, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email, c.companyname
    FROM tblinvoices i
    LEFT JOIN tblclients c ON i.userid = c.id
    WHERE 1=1
";
$params = [];

if ($clientId > 0) {
    $sql .= " AND i.userid = ?";
    $params[] = $clientId;
}

if (!empty($statusFilter)) {
    $sql .= " AND i.status = ?";
    $params[] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (i.id = ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ?)";
    $term = "%{$search}%";
    $searchId = is_numeric($search) ? (int)$search : 0;
    $params = array_merge($params, [$searchId, $term, $term, $term]);
}

$sql .= " ORDER BY i.id DESC LIMIT 100";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$invoices = $stmt->fetchAll();

// Counts for Badges
$countUnpaid = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Unpaid'")->fetchColumn();
$countOverdue = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Unpaid' AND duedate < CURDATE()")->fetchColumn();
$countPaid = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Paid'")->fetchColumn();
$countCancelled = (int)$db->query("SELECT COUNT(*) FROM tblinvoices WHERE status = 'Cancelled'")->fetchColumn();
$countAll = (int)$db->query("SELECT COUNT(*) FROM tblinvoices")->fetchColumn();

$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY firstname ASC")->fetchAll();

// Common catalog packages for quick-add
$catalogProducts = $db->query("SELECT p.id, p.name, pr.annually, pr.monthly FROM tblproducts p LEFT JOIN tblpricing pr ON p.id = pr.relid AND pr.type = 'product' AND pr.currency = 2 WHERE p.retired = 0 ORDER BY p.id ASC")->fetchAll(PDO::FETCH_ASSOC);

AdminLayout::header("Invoices & Billing", "invoices");
?>

<style>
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
        max-width: 550px;
        width: 100%;
        padding: 24px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    }
    .badge-status {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
    }
    .badge-paid { background: #dcfce7; color: #16a34a; }
    .badge-unpaid { background: #fee2e2; color: #dc2626; }
    .badge-cancelled { background: #f1f5f9; color: #64748b; }

    .btn-sm-act {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .btn-sm-act:hover { background: #e2e8f0; }

    .btn-record-pay {
        background: #00b074;
        color: #ffffff;
        border: none;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .btn-record-pay:hover { background: #009963; }

    .line-item-table th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-align: left;
    }
    .line-item-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Invoices &amp; Billing</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Total <?= $countAll ?> invoices (<?= $countUnpaid ?> Unpaid)</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <?php if ($clientId > 0): ?>
                <input type="hidden" name="client_id" value="<?= $clientId ?>">
            <?php endif; ?>
            <select name="status" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                <option value="">All Statuses (<?= $countAll ?>)</option>
                <option value="Unpaid" <?= $statusFilter === 'Unpaid' ? 'selected' : '' ?>>Unpaid (<?= $countUnpaid ?>)</option>
                <option value="Paid" <?= $statusFilter === 'Paid' ? 'selected' : '' ?>>Paid (<?= $countPaid ?>)</option>
                <option value="Cancelled" <?= $statusFilter === 'Cancelled' ? 'selected' : '' ?>>Cancelled (<?= $countCancelled ?>)</option>
            </select>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Invoice #, Client name..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 200px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search) || !empty($statusFilter) || $clientId > 0): ?>
                <a href="invoices.php" class="btn-topbar">Reset</a>
            <?php endif; ?>
        </form>
        <form method="POST" action="" style="display: inline-block; margin: 0;" onsubmit="return confirm('Send automated email payment reminders to all clients with unpaid overdue invoices?');">
            <input type="hidden" name="action" value="send_overdue_reminders">
            <button type="submit" class="btn-topbar" style="background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; height: 38px;">
                <i class="fas fa-bell"></i> Send Overdue Reminders (<?= $countOverdue ?>)
            </button>
        </form>
        <button type="button" onclick="toggleCreateInvoiceBox()" class="btn-primary-admin" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-file-invoice"></i> <span id="createInvBtnText">Create New Invoice</span>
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

<!-- ========================================================
     WHMCS MULTI-LINE ITEM INVOICE CREATION SYSTEM
     ======================================================== -->
<div id="createInvoiceBox" style="display: none; background: #ffffff; border: 2px solid #1b5eaf; border-radius: 14px; padding: 24px; margin-bottom: 28px; box-shadow: 0 12px 36px rgba(27, 94, 175, 0.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #1b5eaf; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Create Invoice (WHMCS Multi-Item Format)</h3>
                <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">Add multiple hosting accounts, domain registrations, addons, or custom services to a single invoice.</p>
            </div>
        </div>
        <button type="button" onclick="toggleCreateInvoiceBox()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
    </div>

    <form method="POST" action="" id="fwhInvoiceForm">
        <input type="hidden" name="action" value="create_invoice">

        <!-- Top Details Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 22px; background: #f8fafc; padding: 18px; border-radius: 10px; border: 1px solid #e2e8f0;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Client Account *</label>
                <select name="userid" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; font-weight: 600;">
                    <option value="">-- Choose Client --</option>
                    <?php foreach ($allClients as $cl): ?>
                        <option value="<?= $cl['id'] ?>" <?= $clientId == $cl['id'] ? 'selected' : '' ?>>
                            #<?= $cl['id'] ?> - <?= htmlspecialchars($cl['firstname'] . ' ' . $cl['lastname']) ?> (<?= htmlspecialchars($cl['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Invoice Date</label>
                <input type="date" name="invoicedate" value="<?= date('Y-m-d') ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Due Date</label>
                <input type="date" name="duedate" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Payment Method</label>
                <select name="paymentmethod" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; font-weight: 600;">
                    <option value="bKash">bKash (Merchant / Personal)</option>
                    <option value="Nagad">Nagad</option>
                    <option value="Rocket">Rocket</option>
                    <option value="Bank">Bank Wire / Transfer</option>
                    <option value="SSLCommerz">SSLCommerz / Cards</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Invoice Status</label>
                <select name="status" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; font-weight: 700;">
                    <option value="Unpaid">Unpaid (Default)</option>
                    <option value="Paid">Mark as Paid &amp; Record</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Tax Rate (%)</label>
                <input type="number" step="0.1" name="taxrate" id="invTaxRate" value="0.0" onchange="calculateInvoiceTotals()" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
        </div>

        <!-- Line Items Section Header & Quick Add Toolbar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-list-ol text-primary"></i> Invoice Line Items
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <select id="quickProductPicker" style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; background: #fff; font-weight: 600;">
                    <option value="">-- Quick Insert Package Preset --</option>
                    <?php foreach ($catalogProducts as $cp): ?>
                        <option value="<?= htmlspecialchars($cp['name']) ?>" data-price="<?= (float)($cp['annually'] ?: $cp['monthly'] ?: 1000) ?>" data-type="Hosting">
                            Hosting: <?= htmlspecialchars($cp['name']) ?> (TK <?= number_format((float)($cp['annually'] ?: $cp['monthly'] ?: 1000), 2) ?>/yr)
                        </option>
                    <?php endforeach; ?>
                    <option value="Domain Registration .com - 1 Year" data-price="1384.71" data-type="DomainRegister">Domain: .com Registration (TK 1,384.71/yr)</option>
                    <option value="Domain Renewal .com - 1 Year" data-price="1850.00" data-type="DomainRenew">Domain: .com Renewal (TK 1,850.00/yr)</option>
                    <option value="BTCL .com.bd Domain Registration - 2 Years" data-price="1850.00" data-type="DomainRegister">Domain: .com.bd BTCL (TK 1,850.00/2yr)</option>
                    <option value="Dedicated IPv4 Address - 1 Year" data-price="3500.00" data-type="Addon">Addon: Dedicated IPv4 (TK 3,500.00/yr)</option>
                    <option value="Premium AlphaSSL Certificate" data-price="1200.00" data-type="Service">Service: AlphaSSL (TK 1,200.00)</option>
                </select>
                <button type="button" class="btn-topbar" onclick="insertPresetLineItem()" style="padding: 6px 12px; font-size: 12px; font-weight: 700;">
                    <i class="fas fa-magic"></i> Insert Preset
                </button>
            </div>
        </div>

        <!-- Line Items Table -->
        <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 16px;">
            <table class="line-item-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="width: 40px; text-align: center;">#</th>
                        <th style="width: 50%;">Item Description *</th>
                        <th style="width: 18%;">Item Type</th>
                        <th style="width: 20%;">Amount (BDT) *</th>
                        <th style="width: 7%; text-align: center;">Taxed</th>
                        <th style="width: 5%; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="invoiceLineItemsBody">
                    <!-- Row 1 -->
                    <tr>
                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">1</td>
                        <td>
                            <input type="text" name="item_desc[]" required placeholder="e.g. Starter Cloud Hosting - 1 Year (mysite.com)" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </td>
                        <td>
                            <select name="item_type[]" class="form-control" style="width: 100%; padding: 7px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;">
                                <option value="Hosting">Hosting</option>
                                <option value="DomainRegister">Domain Register</option>
                                <option value="DomainRenew">Domain Renew</option>
                                <option value="Addon">Addon</option>
                                <option value="Service">Service</option>
                                <option value="Item" selected>Custom Item</option>
                            </select>
                        </td>
                        <td>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                                <input type="number" step="0.01" name="item_amount[]" required placeholder="0.00" oninput="calculateInvoiceTotals()" class="form-control inv-item-amt" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="item_taxed[]" value="1" onchange="calculateInvoiceTotals()">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeInvoiceRow(this)" style="background: none; border: none; color: #cbd5e1; cursor: pointer; font-size: 14px;" title="Delete row">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr>
                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">2</td>
                        <td>
                            <input type="text" name="item_desc[]" placeholder="e.g. Domain Registration .com - 1 Year" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </td>
                        <td>
                            <select name="item_type[]" class="form-control" style="width: 100%; padding: 7px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;">
                                <option value="Hosting">Hosting</option>
                                <option value="DomainRegister" selected>Domain Register</option>
                                <option value="DomainRenew">Domain Renew</option>
                                <option value="Addon">Addon</option>
                                <option value="Service">Service</option>
                                <option value="Item">Custom Item</option>
                            </select>
                        </td>
                        <td>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                                <input type="number" step="0.01" name="item_amount[]" placeholder="0.00" oninput="calculateInvoiceTotals()" class="form-control inv-item-amt" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="item_taxed[]" value="1" onchange="calculateInvoiceTotals()">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeInvoiceRow(this)" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px;" title="Delete row">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Add Row Button & Bottom Summary Controls -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
            <div>
                <button type="button" onclick="addInvoiceRow()" class="btn-topbar" style="font-weight: 700; color: #00b074; border-color: #00b074;">
                    <i class="fas fa-plus mr-1"></i> Add Another Line Item
                </button>
                <div style="margin-top: 14px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Invoice Notes (Client Visible)</label>
                    <textarea name="notes" rows="2" placeholder="Thank you for your business. Please complete payment via bKash Merchant..." style="width: 320px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; box-sizing: border-box;"></textarea>
                </div>
            </div>

            <!-- Live Calculation Summary Card -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 20px; min-width: 260px; text-align: right;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #475569; margin-bottom: 6px;">
                    <span>Subtotal:</span>
                    <strong style="color: #0f172a;">TK <span id="dispInvSubtotal">0.00</span></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #475569; margin-bottom: 8px;">
                    <span>Tax / VAT:</span>
                    <span style="color: #64748b;">TK <span id="dispInvTax">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; color: #16a34a; padding-top: 8px; border-top: 1px dashed #cbd5e1;">
                    <span>Total Due:</span>
                    <span>TK <span id="dispInvTotal">0.00</span></span>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e2e8f0;">
            <button type="button" onclick="toggleCreateInvoiceBox()" class="btn-topbar">Cancel</button>
            <button type="submit" class="btn-primary-admin" style="padding: 10px 24px; font-size: 14px;">
                <i class="fas fa-check-circle mr-1"></i> Generate &amp; Save Invoice
            </button>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">Invoice #</th>
                <th style="padding: 14px 16px;">Client</th>
                <th style="padding: 14px 16px;">Invoice Date</th>
                <th style="padding: 14px 16px;">Due Date</th>
                <th style="padding: 14px 16px;">Total Amount</th>
                <th style="padding: 14px 16px;">Payment Method</th>
                <th style="padding: 14px 16px;">Status</th>
                <th style="padding: 14px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($invoices)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-file-invoice" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                        No invoice records found.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($invoices as $inv): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;">
                            <a href="/viewinvoice.php?id=<?= $inv['id'] ?>" target="_blank" style="color: #1b5eaf; font-weight: 800; text-decoration: none;">
                                #<?= htmlspecialchars(!empty($inv['invoicenum']) ? $inv['invoicenum'] : $inv['id']) ?>
                            </a>
                        </td>
                        <td style="padding: 14px 16px;">
                            <div style="font-weight: 700; color: #0f172a;">
                                <a href="clients.php?id=<?= $inv['userid'] ?>" style="color: #0f172a; text-decoration: none;">
                                    <?= htmlspecialchars($inv['client_name'] ?: 'Guest / Deleted') ?>
                                </a>
                            </div>
                            <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($inv['client_email']) ?></div>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= htmlspecialchars($inv['date']) ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <?php 
                            $isOverdue = ($inv['status'] === 'Unpaid' && strtotime($inv['duedate']) < time());
                            ?>
                            <span style="color: <?= $isOverdue ? '#dc2626; font-weight: 700;' : '#475569;' ?>">
                                <?= htmlspecialchars($inv['duedate']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px;">
                            <strong style="font-size: 14.5px; color: #0f172a;">TK <?= number_format((float)$inv['total'], 2) ?></strong>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= htmlspecialchars($inv['paymentmethod'] ?: 'bKash / Nagad') ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span class="badge-status badge-<?= strtolower($inv['status']) ?>">
                                <?= htmlspecialchars($inv['status']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                <a href="/viewinvoice.php?id=<?= $inv['id'] ?>" target="_blank" class="btn-sm-act" title="View & Print">
                                    <i class="fas fa-eye"></i> View
                                </a>

                                <?php if ($inv['status'] === 'Unpaid'): ?>
                                    <button type="button" onclick="openRecordPayModal(<?= $inv['id'] ?>, <?= $inv['total'] ?>, '<?= htmlspecialchars($inv['paymentmethod']) ?>')" class="btn-record-pay" title="Record bKash/Nagad Payment">
                                        <i class="fas fa-money-bill-wave"></i> Add Payment
                                    </button>
                                <?php elseif ($inv['status'] === 'Paid'): ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="mark_unpaid">
                                        <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
                                        <button type="submit" class="btn-sm-act" title="Revert to Unpaid">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Delete invoice #<?= $inv['id'] ?> permanently?');">
                                    <input type="hidden" name="action" value="delete_invoice">
                                    <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
                                    <button type="submit" style="background:none; border:none; color:#94a3b8; cursor:pointer;" title="Delete Invoice">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Record Payment Modal -->
<div id="modalRecordPay" class="fwh-modal">
    <div class="fwh-modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:0;" id="payModalTitle">Record Payment</h3>
            <button type="button" onclick="closeRecordPayModal()" style="border:none; background:none; font-size:20px; cursor:pointer; color:#64748b;">&times;</button>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="record_payment">
            <input type="hidden" name="invoice_id" id="payModalInvoiceId" value="">

            <div style="margin-bottom: 15px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:4px;">Amount Received (BDT)</label>
                <input type="number" step="0.01" name="amount" id="payModalAmount" required style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:700; box-sizing:border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:4px;">Payment Gateway / Method</label>
                <select name="gateway" id="payModalGateway" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; background:#fff; box-sizing:border-box;">
                    <option value="bKash">bKash</option>
                    <option value="Nagad">Nagad</option>
                    <option value="Rocket">Rocket</option>
                    <option value="Bank">Bank Wire Transfer</option>
                    <option value="Manual">Cash / Manual</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:4px;">Transaction ID / TrxID</label>
                <input type="text" name="transid" placeholder="e.g. 9J58LK12AA" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeRecordPayModal()" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background:#00b074;"><i class="fas fa-check mr-1"></i> Apply &amp; Mark Paid</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleCreateInvoiceBox() {
    var box = document.getElementById('createInvoiceBox');
    if (box.style.display === 'none' || box.style.display === '') {
        box.style.display = 'block';
        document.getElementById('createInvBtnText').innerText = 'Close Creator';
        calculateInvoiceTotals();
    } else {
        box.style.display = 'none';
        document.getElementById('createInvBtnText').innerText = 'Create New Invoice';
    }
}

function openRecordPayModal(id, total, method) {
    document.getElementById('payModalInvoiceId').value = id;
    document.getElementById('payModalAmount').value = total;
    document.getElementById('payModalTitle').innerText = 'Record Payment - Invoice #' + id;
    if (method) {
        var gw = document.getElementById('payModalGateway');
        for (var i = 0; i < gw.options.length; i++) {
            if (gw.options[i].value.toLowerCase() === method.toLowerCase()) {
                gw.selectedIndex = i;
                break;
            }
        }
    }
    document.getElementById('modalRecordPay').classList.add('active');
}

function closeRecordPayModal() {
    document.getElementById('modalRecordPay').classList.remove('active');
}

// Dynamic Invoice Lines Functions
function addInvoiceRow(desc = '', type = 'Item', price = '') {
    var tbody = document.getElementById('invoiceLineItemsBody');
    var rowCount = tbody.rows.length + 1;
    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="text-align: center; color: #94a3b8; font-weight: 700;">${rowCount}</td>
        <td>
            <input type="text" name="item_desc[]" required placeholder="e.g. Additional Service / Domain / Hosting" value="${escapeHtml(desc)}" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
        </td>
        <td>
            <select name="item_type[]" class="form-control" style="width: 100%; padding: 7px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;">
                <option value="Hosting" ${type === 'Hosting' ? 'selected' : ''}>Hosting</option>
                <option value="DomainRegister" ${type === 'DomainRegister' ? 'selected' : ''}>Domain Register</option>
                <option value="DomainRenew" ${type === 'DomainRenew' ? 'selected' : ''}>Domain Renew</option>
                <option value="Addon" ${type === 'Addon' ? 'selected' : ''}>Addon</option>
                <option value="Service" ${type === 'Service' ? 'selected' : ''}>Service</option>
                <option value="Item" ${type === 'Item' ? 'selected' : ''}>Custom Item</option>
            </select>
        </td>
        <td>
            <div style="position: relative;">
                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                <input type="number" step="0.01" name="item_amount[]" required placeholder="0.00" value="${price}" oninput="calculateInvoiceTotals()" class="form-control inv-item-amt" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
            </div>
        </td>
        <td style="text-align: center;">
            <input type="checkbox" name="item_taxed[]" value="1" onchange="calculateInvoiceTotals()">
        </td>
        <td style="text-align: center;">
            <button type="button" onclick="removeInvoiceRow(this)" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px;" title="Delete row">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    renumberInvoiceRows();
    calculateInvoiceTotals();
}

function removeInvoiceRow(btn) {
    var tbody = document.getElementById('invoiceLineItemsBody');
    if (tbody.rows.length <= 1) {
        alert("An invoice must contain at least one line item.");
        return;
    }
    var tr = btn.closest('tr');
    tr.remove();
    renumberInvoiceRows();
    calculateInvoiceTotals();
}

function renumberInvoiceRows() {
    var rows = document.querySelectorAll('#invoiceLineItemsBody tr');
    rows.forEach(function(r, idx) {
        r.cells[0].innerText = (idx + 1);
    });
}

function insertPresetLineItem() {
    var picker = document.getElementById('quickProductPicker');
    var selected = picker.options[picker.selectedIndex];
    if (!selected || !selected.value) return;

    var name = selected.value;
    var price = selected.getAttribute('data-price') || '0';
    var type = selected.getAttribute('data-type') || 'Hosting';

    addInvoiceRow(name, type, price);
    picker.selectedIndex = 0;
}

function calculateInvoiceTotals() {
    var amtInputs = document.querySelectorAll('.inv-item-amt');
    var subtotal = 0.0;
    amtInputs.forEach(function(inp) {
        var val = parseFloat(inp.value) || 0;
        subtotal += val;
    });

    var taxRate = parseFloat(document.getElementById('invTaxRate').value) || 0;
    var tax = (taxRate > 0) ? (subtotal * (taxRate / 100)) : 0.0;
    var total = subtotal + tax;

    document.getElementById('dispInvSubtotal').innerText = subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('dispInvTax').innerText = tax.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('dispInvTotal').innerText = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

document.addEventListener('DOMContentLoaded', function() {
    calculateInvoiceTotals();
});
</script>

<?php AdminLayout::footer(); ?>
