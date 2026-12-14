<?php
/**
 * Faridpur Web Host - Admin Quotes Management Suite
 * Modern, WHMCS-Style Multi-Service Pricing & Quotation System
 * Supports dynamic line items, quantity, discounts, taxes, presets, and 1-click invoice conversion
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

// ==========================================
// HANDLE ACTIONS
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'create_quote') {
        $subject = trim($_POST['subject'] ?? 'Hosting & Infrastructure Quotation');
        $userid = (int)($_POST['userid'] ?? 0);
        $stage = trim($_POST['stage'] ?? 'Delivered');
        $validuntil = trim($_POST['validuntil'] ?? date('Y-m-d', strtotime('+14 days')));
        $datecreated = trim($_POST['datecreated'] ?? date('Y-m-d'));
        $customernotes = trim($_POST['customernotes'] ?? '');
        $adminnotes = trim($_POST['adminnotes'] ?? '');
        $taxrate = (float)($_POST['taxrate'] ?? 0);

        // Fetch client details
        $client = null;
        if ($userid > 0) {
            $client = $db->query("SELECT * FROM tblclients WHERE id = {$userid} LIMIT 1")->fetch();
        }

        $fn = $client['firstname'] ?? trim($_POST['firstname'] ?? 'Valued');
        $ln = $client['lastname'] ?? trim($_POST['lastname'] ?? 'Client');
        $email = $client['email'] ?? trim($_POST['email'] ?? '');
        $company = $client['companyname'] ?? '';
        $addr1 = $client['address1'] ?? '';
        $city = $client['city'] ?? '';
        $state = $client['state'] ?? '';
        $postcode = $client['postcode'] ?? '';
        $country = $client['country'] ?? 'BD';
        $phone = $client['phonenumber'] ?? '';

        // Line items
        $descriptions = $_POST['item_desc'] ?? [];
        $quantities = $_POST['item_qty'] ?? [];
        $unitprices = $_POST['item_price'] ?? [];
        $discounts = $_POST['item_discount'] ?? [];
        $taxableFlags = $_POST['item_taxable'] ?? [];

        $validItems = [];
        $subtotal = 0.0;
        $taxableSubtotal = 0.0;

        foreach ($descriptions as $idx => $desc) {
            $desc = trim($desc);
            $qty = max(1, (int)($quantities[$idx] ?? 1));
            $unitprice = (float)($unitprices[$idx] ?? 0);
            $discount = max(0, min(100, (float)($discounts[$idx] ?? 0)));
            $isTaxable = !empty($taxableFlags[$idx]) ? 1 : 0;

            if (!empty($desc) && $unitprice > 0) {
                // Line amount = Qty * UnitPrice * (1 - Discount/100)
                $lineBase = round($qty * $unitprice, 2);
                $lineDiscountAmt = round($lineBase * ($discount / 100), 2);
                $lineTotal = round($lineBase - $lineDiscountAmt, 2);

                $validItems[] = [
                    'description' => $desc,
                    'quantity' => $qty,
                    'unitprice' => $unitprice,
                    'discount' => $discount,
                    'taxable' => $isTaxable,
                    'amount' => $lineTotal,
                ];

                $subtotal += $lineTotal;
                if ($isTaxable) {
                    $taxableSubtotal += $lineTotal;
                }
            }
        }

        if (!empty($subject) && !empty($validItems)) {
            $tax1 = ($taxrate > 0) ? round($taxableSubtotal * ($taxrate / 100), 2) : 0.0;
            $total = $subtotal + $tax1;

            $stmt = $db->prepare("
                INSERT INTO tblquotes 
                (subject, stage, validuntil, datecreated, lastmodified, userid, firstname, lastname, companyname, email, address1, city, state, postcode, country, phonenumber, currency, subtotal, tax1, tax2, total, customernotes, adminnotes)
                VALUES (?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 2, ?, ?, 0.00, ?, ?, ?)
            ");
            $stmt->execute([
                $subject, $stage, $validuntil, $datecreated, $userid,
                $fn, $ln, $company, $email, $addr1, $city, $state, $postcode, $country, $phone,
                $subtotal, $tax1, $total, $customernotes, $adminnotes
            ]);
            $newQid = (int)$db->lastInsertId();

            $itemStmt = $db->prepare("
                INSERT INTO tblquoteitems (quoteid, description, quantity, unitprice, discount, taxable)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            foreach ($validItems as $vi) {
                $itemStmt->execute([
                    $newQid,
                    $vi['description'],
                    $vi['quantity'],
                    $vi['unitprice'],
                    $vi['discount'],
                    $vi['taxable']
                ]);
            }

            $msg = "Quote #{$newQid} created successfully with " . count($validItems) . " line item(s) totaling TK " . number_format($total, 2) . "!";
        } else {
            $err = "Please enter a subject and at least one line item with a valid description and unit price.";
        }
    } elseif ($act === 'convert_to_invoice') {
        $qid = (int)$_POST['quote_id'];
        $q = $db->query("SELECT * FROM tblquotes WHERE id = {$qid} LIMIT 1")->fetch();

        if ($q) {
            $uid = (int)$q['userid'];
            $subtotal = (float)$q['subtotal'];
            $tax = (float)$q['tax1'];
            $total = (float)$q['total'];
            $notes = "Generated from Quote #{$qid} - {$q['subject']}";
            if (!empty($q['customernotes'])) {
                $notes .= "\nNotes: " . $q['customernotes'];
            }

            // Create Invoice in tblinvoices
            $stmt = $db->prepare("
                INSERT INTO tblinvoices (userid, invoicenum, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes, created_at, updated_at)
                VALUES (?, '', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), ?, 0.00, ?, 0.00, ?, 'Unpaid', 'bKash', ?, NOW(), NOW())
            ");
            $stmt->execute([$uid, $subtotal, $tax, $total, $notes]);
            $newInvId = (int)$db->lastInsertId();

            // Transfer all items from tblquoteitems to tblinvoiceitems
            $qItems = $db->query("SELECT * FROM tblquoteitems WHERE quoteid = {$qid}")->fetchAll();
            $itemStmt = $db->prepare("
                INSERT INTO tblinvoiceitems (invoiceid, userid, type, description, amount, taxed, duedate, paymentmethod)
                VALUES (?, ?, 'Item', ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'bKash')
            ");

            foreach ($qItems as $qi) {
                $desc = $qi['description'];
                $qty = max(1, (float)$qi['quantity']);
                $uprice = (float)$qi['unitprice'];
                $disc = (float)$qi['discount'];
                $lineAmt = round($qty * $uprice * (1 - $disc / 100), 2);

                if ($qty > 1) {
                    $desc .= " (Qty: " . $qty . " @ TK " . number_format($uprice, 2) . ")";
                }
                if ($disc > 0) {
                    $desc .= " [-{$disc}% off]";
                }
                $itemStmt->execute([
                    $newInvId,
                    $uid,
                    $desc,
                    $lineAmt,
                    $qi['taxable']
                ]);
            }

            // Mark Quote as Accepted
            $db->prepare("UPDATE tblquotes SET stage = 'Accepted', dateaccepted = CURDATE(), lastmodified = NOW() WHERE id = ?")->execute([$qid]);

            header("Location: invoices.php?q={$newInvId}&msg=" . urlencode("Quote #{$qid} converted into Invoice #{$newInvId} successfully!"));
            exit;
        } else {
            $err = "Quote not found.";
        }
    } elseif ($act === 'delete_quote') {
        $qid = (int)$_POST['quote_id'];
        $db->prepare("DELETE FROM tblquoteitems WHERE quoteid = ?")->execute([$qid]);
        $db->prepare("DELETE FROM tblquotes WHERE id = ?")->execute([$qid]);
        $msg = "Quote #{$qid} and its line items deleted successfully.";
    } elseif ($act === 'update_stage') {
        $qid = (int)$_POST['quote_id'];
        $stage = trim($_POST['stage'] ?? 'Delivered');
        $db->prepare("UPDATE tblquotes SET stage = ?, lastmodified = NOW() WHERE id = ?")->execute([$stage, $qid]);
        $msg = "Quote #{$qid} stage updated to {$stage}.";
    }
}

// Fetch Quotes
$statusFilter = trim($_GET['stage'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT q.*, CONCAT(q.firstname, ' ', q.lastname) AS client_name, c.email AS registered_email
    FROM tblquotes q
    LEFT JOIN tblclients c ON q.userid = c.id
    WHERE 1=1
";
$params = [];

if (!empty($statusFilter)) {
    $sql .= " AND q.stage = ?";
    $params[] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (q.id = ? OR q.subject LIKE ? OR q.firstname LIKE ? OR q.lastname LIKE ? OR q.companyname LIKE ? OR q.email LIKE ?)";
    $term = "%{$search}%";
    $searchId = is_numeric($search) ? (int)$search : 0;
    $params = array_merge($params, [$searchId, $term, $term, $term, $term, $term]);
}

$sql .= " ORDER BY q.id DESC LIMIT 100";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$quotes = $stmt->fetchAll();

// Count badges
$countDelivered = (int)$db->query("SELECT COUNT(*) FROM tblquotes WHERE stage = 'Delivered'")->fetchColumn();
$countAccepted = (int)$db->query("SELECT COUNT(*) FROM tblquotes WHERE stage = 'Accepted'")->fetchColumn();
$countDraft = (int)$db->query("SELECT COUNT(*) FROM tblquotes WHERE stage = 'Draft'")->fetchColumn();
$countLost = (int)$db->query("SELECT COUNT(*) FROM tblquotes WHERE stage = 'Lost'")->fetchColumn();
$countAll = (int)$db->query("SELECT COUNT(*) FROM tblquotes")->fetchColumn();

// Fetch quote items indexed by quoteid for quick preview
$quoteItemsMap = [];
if (!empty($quotes)) {
    $qids = array_column($quotes, 'id');
    $qidPlaceholders = implode(',', array_map('intval', $qids));
    $itemsStmt = $db->query("SELECT * FROM tblquoteitems WHERE quoteid IN ({$qidPlaceholders}) ORDER BY id ASC");
    while ($row = $itemsStmt->fetch()) {
        $quoteItemsMap[$row['quoteid']][] = $row;
    }
}

$allClients = $db->query("SELECT id, firstname, lastname, email, companyname FROM tblclients ORDER BY firstname ASC")->fetchAll();

// Product catalog for Quick Preset insertion
$catalogProducts = $db->query("
    SELECT p.id, p.name, pr.annually, pr.monthly 
    FROM tblproducts p 
    LEFT JOIN tblpricing pr ON p.id = pr.relid AND pr.type = 'product' AND pr.currency = 2 
    WHERE p.retired = 0 
    ORDER BY p.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

AdminLayout::header("Quotes & Proposals", "quotes");
?>

<style>
    .badge-stage {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
    }
    .stage-accepted { background: #dcfce7; color: #15803d; }
    .stage-delivered { background: #e0f2fe; color: #0284c7; }
    .stage-draft { background: #fef3c7; color: #b45309; }
    .stage-lost { background: #fee2e2; color: #dc2626; }
    .stage-onhold { background: #f1f5f9; color: #64748b; }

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

    .btn-convert-inv {
        background: #00b074;
        color: #ffffff;
        border: none;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-convert-inv:hover {
        background: #009963;
        color: #ffffff;
    }

    .quote-items-preview {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        margin-top: 8px;
        font-size: 12px;
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Quotes &amp; Proposals</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Create multi-item quotes with real-time discounts, tax calculation, and 1-click invoice conversion.</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <select name="stage" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                <option value="">All Stages (<?= $countAll ?>)</option>
                <option value="Delivered" <?= $statusFilter === 'Delivered' ? 'selected' : '' ?>>Delivered (<?= $countDelivered ?>)</option>
                <option value="Accepted" <?= $statusFilter === 'Accepted' ? 'selected' : '' ?>>Accepted (<?= $countAccepted ?>)</option>
                <option value="Draft" <?= $statusFilter === 'Draft' ? 'selected' : '' ?>>Draft (<?= $countDraft ?>)</option>
                <option value="Lost" <?= $statusFilter === 'Lost' ? 'selected' : '' ?>>Lost (<?= $countLost ?>)</option>
            </select>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Quote #, Client, Subject..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 200px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search) || !empty($statusFilter)): ?>
                <a href="quotes.php" class="btn-topbar">Reset</a>
            <?php endif; ?>
        </form>
        <button type="button" onclick="toggleCreateQuoteBox()" class="btn-primary-admin" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-file-signature"></i> <span id="createQuoteBtnText">Create New Quote</span>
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
     WHMCS MULTI-LINE ITEM QUOTE CREATION SUITE
     ======================================================== -->
<div id="createQuoteBox" style="display: none; background: #ffffff; border: 2px solid #1b5eaf; border-radius: 14px; padding: 24px; margin-bottom: 28px; box-shadow: 0 12px 36px rgba(27, 94, 175, 0.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #1b5eaf; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-file-signature"></i>
            </div>
            <div>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Create Quotation (WHMCS Multi-Service Layout)</h3>
                <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">Add multiple products, custom solutions, quantities, and item-level discounts with real-time totals.</p>
            </div>
        </div>
        <button type="button" onclick="toggleCreateQuoteBox()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
    </div>

    <form method="POST" action="" id="fwhQuoteForm">
        <input type="hidden" name="action" value="create_quote">

        <!-- Top Details Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 22px; background: #f8fafc; padding: 18px; border-radius: 10px; border: 1px solid #e2e8f0;">
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Quote Subject *</label>
                <input type="text" name="subject" required value="Agency Cloud Server &amp; Infrastructure Proposal" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; font-weight: 600;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Client Account *</label>
                <select name="userid" required style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; font-weight: 600;">
                    <option value="">-- Choose Client --</option>
                    <?php foreach ($allClients as $cl): ?>
                        <option value="<?= $cl['id'] ?>">
                            #<?= $cl['id'] ?> - <?= htmlspecialchars($cl['firstname'] . ' ' . $cl['lastname']) ?> <?= !empty($cl['companyname']) ? '(' . htmlspecialchars($cl['companyname']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Quote Stage</label>
                <select name="stage" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; font-weight: 700;">
                    <option value="Delivered" selected>Delivered (Sent to Client)</option>
                    <option value="Draft">Draft (Internal Working)</option>
                    <option value="On Hold">On Hold</option>
                    <option value="Accepted">Accepted</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Quote Date</label>
                <input type="date" name="datecreated" value="<?= date('Y-m-d') ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Valid Until</label>
                <input type="date" name="validuntil" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">Tax / VAT Rate (%)</label>
                <input type="number" step="0.1" name="taxrate" id="quoteTaxRate" value="0.0" onchange="calculateQuoteTotals()" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; background: #fff; box-sizing: border-box;">
            </div>
        </div>

        <!-- Line Items Section Header & Quick Add Toolbar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-list-check text-primary"></i> Quotation Line Items
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <select id="quickQuoteProductPicker" style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; background: #fff; font-weight: 600;">
                    <option value="">-- Quick Insert Package Preset --</option>
                    <?php foreach ($catalogProducts as $cp): ?>
                        <option value="<?= htmlspecialchars($cp['name']) ?>" data-price="<?= (float)($cp['annually'] ?: $cp['monthly'] ?: 1000) ?>">
                            Hosting: <?= htmlspecialchars($cp['name']) ?> (TK <?= number_format((float)($cp['annually'] ?: $cp['monthly'] ?: 1000), 2) ?>/yr)
                        </option>
                    <?php endforeach; ?>
                    <option value="Domain Registration .com - 1 Year" data-price="1384.71">Domain: .com Registration (TK 1,384.71/yr)</option>
                    <option value="Domain Renewal .com - 1 Year" data-price="1850.00">Domain: .com Renewal (TK 1,850.00/yr)</option>
                    <option value="BTCL .com.bd Domain Registration - 2 Years" data-price="1850.00">Domain: .com.bd BTCL (TK 1,850.00/2yr)</option>
                    <option value="Dedicated IPv4 Address - 1 Year" data-price="3500.00">Addon: Dedicated IPv4 (TK 3,500.00/yr)</option>
                    <option value="AlphaSSL Wildcard SSL Certificate" data-price="4500.00">Security: AlphaSSL Wildcard (TK 4,500.00/yr)</option>
                    <option value="Full WHMCS Setup &amp; White-Label Branding" data-price="5000.00">Service: WHMCS White-Label Setup (TK 5,000.00)</option>
                </select>
                <button type="button" class="btn-topbar" onclick="insertQuotePresetLineItem()" style="padding: 6px 12px; font-size: 12px; font-weight: 700;">
                    <i class="fas fa-magic"></i> Insert Preset
                </button>
            </div>
        </div>

        <!-- Line Items Table -->
        <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 16px;">
            <table class="line-item-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="width: 35px; text-align: center;">#</th>
                        <th style="width: 44%;">Item Description *</th>
                        <th style="width: 9%; text-align: center;">Qty</th>
                        <th style="width: 16%;">Unit Price (BDT) *</th>
                        <th style="width: 11%; text-align: center;">Discount (%)</th>
                        <th style="width: 6%; text-align: center;">Tax</th>
                        <th style="width: 14%; text-align: right;">Total (BDT)</th>
                        <th style="width: 4%; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="quoteLineItemsBody">
                    <!-- Row 1 -->
                    <tr>
                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">1</td>
                        <td>
                            <input type="text" name="item_desc[]" required placeholder="e.g. Swift Business Cloud Node - 1 Year" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                        </td>
                        <td>
                            <input type="number" min="1" step="1" name="item_qty[]" value="1" oninput="calculateQuoteTotals()" class="form-control quote-item-qty" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                        </td>
                        <td>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                                <input type="number" step="0.01" name="item_price[]" required placeholder="0.00" oninput="calculateQuoteTotals()" class="form-control quote-item-price" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
                            </div>
                        </td>
                        <td>
                            <input type="number" min="0" max="100" step="1" name="item_discount[]" value="0" oninput="calculateQuoteTotals()" class="form-control quote-item-discount" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="item_taxable[]" value="1" onchange="calculateQuoteTotals()">
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #0f172a;">
                            TK <span class="quote-line-total">0.00</span>
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeQuoteRow(this)" style="background: none; border: none; color: #cbd5e1; cursor: pointer; font-size: 14px;" title="Delete row">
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
                            <input type="number" min="1" step="1" name="item_qty[]" value="1" oninput="calculateQuoteTotals()" class="form-control quote-item-qty" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                        </td>
                        <td>
                            <div style="position: relative;">
                                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                                <input type="number" step="0.01" name="item_price[]" placeholder="0.00" oninput="calculateQuoteTotals()" class="form-control quote-item-price" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
                            </div>
                        </td>
                        <td>
                            <input type="number" min="0" max="100" step="1" name="item_discount[]" value="0" oninput="calculateQuoteTotals()" class="form-control quote-item-discount" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="item_taxable[]" value="1" onchange="calculateQuoteTotals()">
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #0f172a;">
                            TK <span class="quote-line-total">0.00</span>
                        </td>
                        <td style="text-align: center;">
                            <button type="button" onclick="removeQuoteRow(this)" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px;" title="Delete row">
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
                <button type="button" onclick="addQuoteRow()" class="btn-topbar" style="font-weight: 700; color: #00b074; border-color: #00b074;">
                    <i class="fas fa-plus mr-1"></i> Add Another Service / Line Item
                </button>
                <div style="display: flex; gap: 14px; margin-top: 14px; flex-wrap: wrap;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Client Notes / Proposal Summary</label>
                        <textarea name="customernotes" rows="2" placeholder="This quotation is valid for 14 days and covers managed deployment..." style="width: 290px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; box-sizing: border-box;"></textarea>
                    </div>
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Admin Private Notes</label>
                        <textarea name="adminnotes" rows="2" placeholder="Internal record or special negotiation details..." style="width: 260px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; box-sizing: border-box;"></textarea>
                    </div>
                </div>
            </div>

            <!-- Live Calculation Summary Card -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 20px; min-width: 270px; text-align: right;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #475569; margin-bottom: 6px;">
                    <span>Subtotal:</span>
                    <strong style="color: #0f172a;">TK <span id="dispQuoteSubtotal">0.00</span></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #475569; margin-bottom: 6px;">
                    <span>Discount Savings:</span>
                    <span style="color: #dc2626;">-TK <span id="dispQuoteDiscount">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #475569; margin-bottom: 8px;">
                    <span>Tax / VAT:</span>
                    <span style="color: #64748b;">TK <span id="dispQuoteTax">0.00</span></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; color: #16a34a; padding-top: 8px; border-top: 1px dashed #cbd5e1;">
                    <span>Total Estimate:</span>
                    <span>TK <span id="dispQuoteTotal">0.00</span></span>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e2e8f0;">
            <button type="button" onclick="toggleCreateQuoteBox()" class="btn-topbar">Cancel</button>
            <button type="submit" class="btn-primary-admin" style="padding: 10px 24px; font-size: 14px;">
                <i class="fas fa-paper-plane mr-1"></i> Save &amp; Deliver Quotation
            </button>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">Quote #</th>
                <th style="padding: 14px 16px;">Subject</th>
                <th style="padding: 14px 16px;">Client</th>
                <th style="padding: 14px 16px;">Created</th>
                <th style="padding: 14px 16px;">Valid Until</th>
                <th style="padding: 14px 16px;">Total Amount</th>
                <th style="padding: 14px 16px;">Stage</th>
                <th style="padding: 14px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($quotes)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-file-signature" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                        No quote records found. Click "Create New Quote" to generate one.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($quotes as $q): ?>
                    <?php 
                    $items = $quoteItemsMap[$q['id']] ?? [];
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px; vertical-align: top;">
                            <strong style="color: #1b5eaf; font-size: 14px;">#<?= $q['id'] ?></strong>
                        </td>
                        <td style="padding: 14px 16px; vertical-align: top;">
                            <div style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($q['subject']) ?></div>
                            <?php if (!empty($items)): ?>
                                <div style="margin-top: 4px;">
                                    <button type="button" onclick="toggleItemsPreview(<?= $q['id'] ?>)" style="background: none; border: none; padding: 0; color: #1b5eaf; font-size: 11.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fas fa-list"></i> <span id="toggleText_<?= $q['id'] ?>">View <?= count($items) ?> Line Item(s)</span>
                                    </button>
                                </div>
                                <div id="itemsPreview_<?= $q['id'] ?>" class="quote-items-preview" style="display: none;">
                                    <table style="width: 100%; border-collapse: collapse;">
                                        <?php foreach ($items as $it): 
                                            $itQty = max(1, (float)$it['quantity']);
                                            $itPrice = (float)$it['unitprice'];
                                            $itDisc = (float)$it['discount'];
                                            $itLineAmt = round($itQty * $itPrice * (1 - $itDisc / 100), 2);
                                        ?>
                                            <tr style="border-bottom: 1px dashed #e2e8f0;">
                                                <td style="padding: 4px 6px; font-weight: 600; color: #334155;"><?= htmlspecialchars($it['description']) ?></td>
                                                <td style="padding: 4px 6px; text-align: center; color: #64748b;">Qty: <?= (int)$itQty ?></td>
                                                <td style="padding: 4px 6px; text-align: right; color: #64748b;">@ &#2547; <?= number_format($itPrice, 2) ?></td>
                                                <?php if ($itDisc > 0): ?>
                                                    <td style="padding: 4px 6px; text-align: right; color: #dc2626;">-<?= $itDisc ?>%</td>
                                                <?php endif; ?>
                                                <td style="padding: 4px 6px; text-align: right; font-weight: 700; color: #0f172a;">&#2547; <?= number_format($itLineAmt, 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; vertical-align: top;">
                            <?php if ($q['userid'] > 0): ?>
                                <a href="clients.php?id=<?= $q['userid'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                    <?= htmlspecialchars($q['client_name'] ?: 'Client #' . $q['userid']) ?>
                                </a>
                            <?php else: ?>
                                <strong style="color: #0f172a;"><?= htmlspecialchars($q['firstname'] . ' ' . $q['lastname']) ?></strong>
                            <?php endif; ?>
                            <?php if (!empty($q['companyname'])): ?>
                                <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($q['companyname']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($q['email'])): ?>
                                <div style="font-size: 11.5px; color: #94a3b8;"><?= htmlspecialchars($q['email']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; color: #475569; vertical-align: top;"><?= htmlspecialchars($q['datecreated']) ?></td>
                        <td style="padding: 14px 16px; color: #475569; vertical-align: top;"><?= htmlspecialchars($q['validuntil']) ?></td>
                        <td style="padding: 14px 16px; vertical-align: top;">
                            <strong style="color: #0f172a; font-size: 14.5px;">&#2547; <?= number_format((float)$q['total'], 2) ?></strong>
                            <?php if ((float)$q['tax1'] > 0): ?>
                                <div style="font-size: 11px; color: #64748b;">(Incl. &#2547; <?= number_format((float)$q['tax1'], 2) ?> Tax)</div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; vertical-align: top;">
                            <?php
                            $stClass = 'stage-delivered';
                            if ($q['stage'] === 'Accepted') $stClass = 'stage-accepted';
                            elseif ($q['stage'] === 'Draft') $stClass = 'stage-draft';
                            elseif ($q['stage'] === 'Lost') $stClass = 'stage-lost';
                            elseif ($q['stage'] === 'On Hold') $stClass = 'stage-onhold';
                            ?>
                            <span class="badge-stage <?= $stClass ?>">
                                <?= htmlspecialchars($q['stage']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: right; vertical-align: top;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center; flex-wrap: wrap;">
                                <?php if ($q['stage'] !== 'Accepted'): ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="convert_to_invoice">
                                        <input type="hidden" name="quote_id" value="<?= $q['id'] ?>">
                                        <button type="submit" class="btn-convert-inv" title="Convert quote items directly into a WHMCS invoice">
                                            <i class="fas fa-file-invoice-dollar"></i> Convert to Invoice
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <!-- Quick Stage Selector Dropdown -->
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="action" value="update_stage">
                                    <input type="hidden" name="quote_id" value="<?= $q['id'] ?>">
                                    <select name="stage" onchange="this.form.submit()" style="padding: 4px 6px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 11.5px; background: #fff;">
                                        <option value="Delivered" <?= $q['stage'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="Accepted" <?= $q['stage'] === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                                        <option value="Draft" <?= $q['stage'] === 'Draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="On Hold" <?= $q['stage'] === 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                                        <option value="Lost" <?= $q['stage'] === 'Lost' ? 'selected' : '' ?>>Lost</option>
                                    </select>
                                </form>

                                <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete Quote #<?= $q['id'] ?> and all its items?');">
                                    <input type="hidden" name="action" value="delete_quote">
                                    <input type="hidden" name="quote_id" value="<?= $q['id'] ?>">
                                    <button type="submit" style="background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px 6px;" title="Delete quote"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleCreateQuoteBox() {
    var box = document.getElementById('createQuoteBox');
    var btnText = document.getElementById('createQuoteBtnText');
    if (box.style.display === 'none' || box.style.display === '') {
        box.style.display = 'block';
        btnText.innerText = 'Close Creator';
        box.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        box.style.display = 'none';
        btnText.innerText = 'Create New Quote';
    }
}

function toggleItemsPreview(qid) {
    var preview = document.getElementById('itemsPreview_' + qid);
    var text = document.getElementById('toggleText_' + qid);
    if (!preview) return;
    if (preview.style.display === 'none' || preview.style.display === '') {
        preview.style.display = 'block';
        if (text) text.innerText = 'Hide Line Items';
    } else {
        preview.style.display = 'none';
        if (text) text.innerText = 'View Line Items';
    }
}

function addQuoteRow(desc = '', price = '', qty = 1, discount = 0) {
    var tbody = document.getElementById('quoteLineItemsBody');
    var rowCount = tbody.rows.length + 1;

    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="text-align: center; color: #94a3b8; font-weight: 700;">${rowCount}</td>
        <td>
            <input type="text" name="item_desc[]" required value="${escapeHtml(desc)}" placeholder="Item or Service Description" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
        </td>
        <td>
            <input type="number" min="1" step="1" name="item_qty[]" value="${qty}" oninput="calculateQuoteTotals()" class="form-control quote-item-qty" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
        </td>
        <td>
            <div style="position: relative;">
                <span style="position: absolute; left: 8px; top: 7px; color: #64748b; font-weight: 700; font-size: 12px;">TK</span>
                <input type="number" step="0.01" name="item_price[]" required value="${price}" placeholder="0.00" oninput="calculateQuoteTotals()" class="form-control quote-item-price" style="width: 100%; padding: 7px 8px 7px 30px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; box-sizing: border-box;">
            </div>
        </td>
        <td>
            <input type="number" min="0" max="100" step="1" name="item_discount[]" value="${discount}" oninput="calculateQuoteTotals()" class="form-control quote-item-discount" style="width: 100%; padding: 7px 5px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-align: center; box-sizing: border-box;">
        </td>
        <td style="text-align: center;">
            <input type="checkbox" name="item_taxable[]" value="1" onchange="calculateQuoteTotals()">
        </td>
        <td style="text-align: right; font-weight: 700; color: #0f172a;">
            TK <span class="quote-line-total">0.00</span>
        </td>
        <td style="text-align: center;">
            <button type="button" onclick="removeQuoteRow(this)" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px;" title="Delete row">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    renumberQuoteRows();
    calculateQuoteTotals();
}

function removeQuoteRow(btn) {
    var tbody = document.getElementById('quoteLineItemsBody');
    if (tbody.rows.length <= 1) {
        alert("A quote must contain at least one line item.");
        return;
    }
    var tr = btn.closest('tr');
    tr.remove();
    renumberQuoteRows();
    calculateQuoteTotals();
}

function renumberQuoteRows() {
    var rows = document.querySelectorAll('#quoteLineItemsBody tr');
    rows.forEach(function(r, idx) {
        r.cells[0].innerText = (idx + 1);
    });
}

function insertQuotePresetLineItem() {
    var picker = document.getElementById('quickQuoteProductPicker');
    var selected = picker.options[picker.selectedIndex];
    if (!selected || !selected.value) return;

    var name = selected.value;
    var price = selected.getAttribute('data-price') || '0';

    addQuoteRow(name, price, 1, 0);
    picker.selectedIndex = 0;
}

function calculateQuoteTotals() {
    var rows = document.querySelectorAll('#quoteLineItemsBody tr');
    var rawSubtotal = 0.0;
    var totalDiscountAmt = 0.0;
    var taxableSubtotal = 0.0;

    rows.forEach(function(r) {
        var qtyInp = r.querySelector('.quote-item-qty');
        var priceInp = r.querySelector('.quote-item-price');
        var discountInp = r.querySelector('.quote-item-discount');
        var taxChk = r.querySelector('input[type="checkbox"]');
        var lineTotalSpan = r.querySelector('.quote-line-total');

        var qty = qtyInp ? (parseInt(qtyInp.value) || 1) : 1;
        var price = priceInp ? (parseFloat(priceInp.value) || 0) : 0;
        var discount = discountInp ? (parseFloat(discountInp.value) || 0) : 0;
        var isTaxable = taxChk ? taxChk.checked : false;

        var base = qty * price;
        var discAmt = base * (discount / 100);
        var lineTotal = Math.max(0, base - discAmt);

        if (lineTotalSpan) {
            lineTotalSpan.innerText = lineTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        rawSubtotal += base;
        totalDiscountAmt += discAmt;
        if (isTaxable) {
            taxableSubtotal += lineTotal;
        }
    });

    var netSubtotal = Math.max(0, rawSubtotal - totalDiscountAmt);
    var taxRate = parseFloat(document.getElementById('quoteTaxRate').value) || 0;
    var tax = (taxRate > 0) ? (taxableSubtotal * (taxRate / 100)) : 0.0;
    var grandTotal = netSubtotal + tax;

    document.getElementById('dispQuoteSubtotal').innerText = rawSubtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('dispQuoteDiscount').innerText = totalDiscountAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('dispQuoteTax').innerText = tax.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('dispQuoteTotal').innerText = grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

document.addEventListener('DOMContentLoaded', function() {
    calculateQuoteTotals();
});
</script>

<?php AdminLayout::footer(); ?>
