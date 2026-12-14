<?php
/**
 * Faridpur Web Host - Admin Orders Management
 * Full WHMCS-style order tracking, 1-click order acceptance, fraud prevention & provisioning
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';
require_once dirname(__DIR__) . '/custom_core/HostingerAPI.php';
require_once dirname(__DIR__) . '/custom_core/Mailer.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use CustomCore\HostingerAPI;
use CustomCore\Mailer;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';
$msg = '';
$err = '';

// Handle Actions (Create, Accept, Cancel, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $orderId = (int)($_POST['order_id'] ?? 0);

    if ($action === 'create_order') {
        $uid = (int)($_POST['userid'] ?? 0);
        $orderType = trim($_POST['order_type'] ?? 'domain');
        $domName = strtolower(trim($_POST['domain'] ?? ''));
        $packageId = (int)($_POST['packageid'] ?? 0);
        $billingCycle = trim($_POST['billingcycle'] ?? 'Annually');
        $amount = (float)($_POST['amount'] ?? 0);
        $genInvoice = !empty($_POST['generate_invoice']);
        $acceptNow = !empty($_POST['accept_now']);
        $paymentMethod = trim($_POST['paymentmethod'] ?? 'uddoktapay');

        if ($uid <= 0) {
            $err = "Please select a client.";
        } else {
            $today = date('Y-m-d');
            $nowTs = date('Y-m-d H:i:s');
            $orderNum = (string)mt_rand(1000000000, 9999999999);
            $orderStatus = $acceptNow ? 'Active' : 'Pending';
            $invStatus = $acceptNow ? 'Paid' : 'Unpaid';

            $newOrderId = (int)$db->prepare("INSERT INTO tblorders (ordernum, userid, contactid, date, nameservers, transfersecret, renewals, promocode, promotype, promovalue, orderdata, amount, paymentmethod, invoiceid, status, ipaddress, notes) VALUES (?, ?, 0, ?, '', '', '', '', '', '', '', ?, ?, 0, ?, ?, 'Admin Created Order')")
                ->execute([$orderNum, $uid, $nowTs, $amount, $paymentMethod, $orderStatus, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']) ? (int)$db->lastInsertId() : 0;

            $newInvId = 0;
            if ($genInvoice && $newOrderId > 0) {
                $db->prepare("INSERT INTO tblinvoices (userid, invoicenum, date, duedate, datepaid, subtotal, credit, tax, tax2, total, status, paymentmethod, notes) VALUES (?, '', ?, ?, ?, ?, 0, 0, 0, ?, ?, ?, '')")
                   ->execute([$uid, $today, $today, $acceptNow ? $nowTs : '0000-00-00 00:00:00', $amount, $amount, $invStatus, $paymentMethod]);
                $newInvId = (int)$db->lastInsertId();
                $db->prepare("UPDATE tblorders SET invoiceid = ? WHERE id = ?")->execute([$newInvId, $newOrderId]);
            }

            if ($orderType === 'domain' && !empty($domName)) {
                $expDate = date('Y-m-d', strtotime('+1 year'));
                $domStatus = $acceptNow ? 'Active' : 'Pending';
                $db->prepare("INSERT INTO tbldomains (userid, orderid, type, registrationdate, domain, firstpaymentamount, recurringamount, registrar, registrationperiod, expirydate, nextduedate, nextinvoicedate, status, paymentmethod, donotrenew, dnsmanagement, emailforwarding, idprotection) VALUES (?, ?, 'Register', ?, ?, ?, ?, 'BdwebsReseller', 1, ?, ?, ?, ?, ?, 0, 1, 0, 0)")
                   ->execute([$uid, $newOrderId, $today, $domName, $amount, $amount, $expDate, $expDate, $expDate, $domStatus, $paymentMethod]);
                $relId = (int)$db->lastInsertId();
                if ($newInvId > 0) {
                    $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod) VALUES (?, ?, 'DomainRegister', ?, ?, ?, 0, ?, ?)")
                       ->execute([$newInvId, $uid, $relId, "Domain Registration - {$domName} - 1 Year/s", $amount, $today, $paymentMethod]);
                }
            } elseif ($orderType === 'hosting' && $packageId > 0) {
                $nextDue = ($billingCycle === 'Monthly') ? date('Y-m-d', strtotime('+1 month')) : date('Y-m-d', strtotime('+1 year'));
                $srvStatus = $acceptNow ? 'Active' : 'Pending';
                $db->prepare("INSERT INTO tblhosting (userid, orderid, packageid, server, regdate, domain, paymentmethod, firstpaymentamount, amount, billingcycle, nextduedate, nextinvoicedate, domainstatus) VALUES (?, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$uid, $newOrderId, $packageId, $today, $domName, $paymentMethod, $amount, $amount, $billingCycle, $nextDue, $nextDue, $srvStatus]);
                $relId = (int)$db->lastInsertId();
                if ($newInvId > 0) {
                    $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod) VALUES (?, ?, 'Hosting', ?, ?, ?, 0, ?, ?)")
                       ->execute([$newInvId, $uid, $relId, "Hosting Package #{$packageId}" . ($domName ? " ({$domName})" : ""), $amount, $today, $paymentMethod]);
                }
            } elseif ($orderType === 'reseller') {
                if ($newInvId > 0) {
                    $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod) VALUES (?, ?, 'DomainReseller', 0, 'Domain Reseller Account Activation', ?, 0, ?, ?)")
                       ->execute([$newInvId, $uid, $amount, $today, $paymentMethod]);
                }
                if ($acceptNow) {
                    $newKey = strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));
                    $chkR = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ? LIMIT 1");
                    $chkR->execute([$uid]);
                    if ($chkR->fetch()) {
                        $db->prepare("UPDATE mod_domainsreseller_clients SET status = 'active', setup_fee_paid = 1, updated_at = NOW() WHERE client_id = ?")->execute([$uid]);
                    } else {
                        $db->prepare("INSERT INTO mod_domainsreseller_clients (client_id, group_id, api_key, allowed_ips, status, setup_fee_paid, invoice_id, created_at, updated_at) VALUES (?, 0, ?, '', 'active', 1, ?, NOW(), NOW())")
                           ->execute([$uid, $newKey, $newInvId]);
                    }
                }
            }
            $msg = "Order #{$newOrderId} created successfully" . ($newInvId > 0 ? " (Invoice #{$newInvId})" : "") . ".";
        }
    } elseif ($orderId > 0) {
        $orderStmt = $db->prepare("SELECT * FROM tblorders WHERE id = ? LIMIT 1");
        $orderStmt->execute([$orderId]);
        $order = $orderStmt->fetch();

        if ($order) {
            if ($action === 'accept_order') {
                // 1. Mark Order as Active
                $db->prepare("UPDATE tblorders SET status = 'Active' WHERE id = ?")->execute([$orderId]);

                // 2. Mark Hosting Services as Active & trigger provisioning if needed
                $hostingItems = $db->query("SELECT h.*, p.name as package_name, p.servertype, p.configoption1 FROM tblhosting h JOIN tblproducts p ON h.packageid = p.id WHERE h.orderid = {$orderId}")->fetchAll();
                foreach ($hostingItems as $h) {
                    $db->prepare("UPDATE tblhosting SET domainstatus = 'Active' WHERE id = ?")->execute([$h['id']]);

                    // If servertype is hostinger_api, auto-create domain/subdomain on hostinger
                    if ($h['servertype'] === 'hostinger_api' && !empty($h['domain'])) {
                        try {
                            $accKey = $h['configoption1'] ?: 'default';
                            HostingerAPI::createDomain($h['domain'], $accKey);
                        } catch (\Exception $e) {}
                    }
                }

                // 3. Mark Domains as Active
                $db->prepare("UPDATE tbldomains SET status = 'Active' WHERE orderid = ?")->execute([$orderId]);

                // 4. Mark Invoice as Paid
                if (!empty($order['invoiceid'])) {
                    $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW() WHERE id = ?")->execute([$order['invoiceid']]);
                }

                try {
                    Mailer::sendTemplate('Order Confirmation', (int)$order['userid'], [
                        'order_number' => $order['ordernum'] ?: $orderId,
                        'order_id' => $orderId,
                    ]);
                } catch (\Throwable $e) {}

                $msg = "Order #{$orderId} accepted successfully! Associated services, domains, and invoice have been activated.";
            } elseif ($action === 'cancel_order') {
                $db->prepare("UPDATE tblorders SET status = 'Cancelled' WHERE id = ?")->execute([$orderId]);
                $db->prepare("UPDATE tblhosting SET domainstatus = 'Cancelled' WHERE orderid = ?")->execute([$orderId]);
                $db->prepare("UPDATE tbldomains SET status = 'Cancelled' WHERE orderid = ?")->execute([$orderId]);
                if (!empty($order['invoiceid'])) {
                    $db->prepare("UPDATE tblinvoices SET status = 'Cancelled' WHERE id = ?")->execute([$order['invoiceid']]);
                }
                $msg = "Order #{$orderId} has been cancelled.";
            } elseif ($action === 'set_fraud') {
                $db->prepare("UPDATE tblorders SET status = 'Fraud' WHERE id = ?")->execute([$orderId]);
                $db->prepare("UPDATE tblhosting SET domainstatus = 'Fraud' WHERE orderid = ?")->execute([$orderId]);
                $db->prepare("UPDATE tbldomains SET status = 'Fraud' WHERE orderid = ?")->execute([$orderId]);
                $msg = "Order #{$orderId} marked as Fraud.";
            } elseif ($action === 'delete_order') {
                $db->prepare("DELETE FROM tblorders WHERE id = ?")->execute([$orderId]);
                $msg = "Order #{$orderId} deleted permanently.";
            }
        } else {
            $err = "Order not found.";
        }
    }
}

// Filter by Status
$statusFilter = trim($_GET['status'] ?? 'all');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT o.*, 
        CONCAT(c.firstname, ' ', c.lastname) AS client_name,
        c.email AS client_email,
        c.companyname AS client_company,
        i.total AS invoice_total,
        i.status AS invoice_status
    FROM tblorders o
    LEFT JOIN tblclients c ON o.userid = c.id
    LEFT JOIN tblinvoices i ON o.invoiceid = i.id
    WHERE 1=1
";
$params = [];

if ($statusFilter !== 'all') {
    $sql .= " AND o.status = ?";
    $params[] = ucfirst($statusFilter);
}

if (!empty($search)) {
    $sql .= " AND (o.id = ? OR o.ordernum = ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ?)";
    $term = "%{$search}%";
    $params[] = (int)$search;
    $params[] = $search;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

$sql .= " ORDER BY o.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Counts for Badges
$countPending = (int)$db->query("SELECT COUNT(*) FROM tblorders WHERE status = 'Pending'")->fetchColumn();
$countActive = (int)$db->query("SELECT COUNT(*) FROM tblorders WHERE status = 'Active'")->fetchColumn();
$countCancelled = (int)$db->query("SELECT COUNT(*) FROM tblorders WHERE status = 'Cancelled'")->fetchColumn();
$countAll = (int)$db->query("SELECT COUNT(*) FROM tblorders")->fetchColumn();
$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY id DESC")->fetchAll();
$allProducts = $db->query("SELECT id, name FROM tblproducts ORDER BY name ASC")->fetchAll();

AdminLayout::header("Orders Management", "orders");
?>

<style>
    .orders-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .status-pill-nav {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        flex-wrap: wrap;
    }
    .status-pill {
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .status-pill:hover {
        color: #0f172a;
    }
    .status-pill.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        font-weight: 700;
    }
    .pill-counter {
        font-size: 11px;
        padding: 1px 6px;
        border-radius: 10px;
        background: #e2e8f0;
        color: #475569;
    }
    .status-pill.active .pill-counter {
        background: #1b5eaf;
        color: #ffffff;
    }
    .btn-accept-order {
        background: #00b074;
        color: #ffffff;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s;
    }
    .btn-accept-order:hover {
        background: #009963;
    }
    .btn-cancel-order {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .btn-cancel-order:hover {
        background: #fecaca;
    }
</style>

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

<div class="orders-top-bar">
    <div class="status-pill-nav">
        <a href="orders.php?status=all" class="status-pill <?= $statusFilter === 'all' ? 'active' : '' ?>">
            All Orders <span class="pill-counter"><?= $countAll ?></span>
        </a>
        <a href="orders.php?status=pending" class="status-pill <?= $statusFilter === 'pending' ? 'active' : '' ?>">
            <i class="fas fa-clock" style="color: #f59e0b;"></i> Pending <span class="pill-counter"><?= $countPending ?></span>
        </a>
        <a href="orders.php?status=active" class="status-pill <?= $statusFilter === 'active' ? 'active' : '' ?>">
            <i class="fas fa-check-circle" style="color: #10b981;"></i> Active <span class="pill-counter"><?= $countActive ?></span>
        </a>
        <a href="orders.php?status=cancelled" class="status-pill <?= $statusFilter === 'cancelled' ? 'active' : '' ?>">
            Cancelled <span class="pill-counter"><?= $countCancelled ?></span>
        </a>
    </div>

    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search Order ID, Client..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 220px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search)): ?>
                <a href="orders.php?status=<?= urlencode($statusFilter) ?>" class="btn-topbar">Clear</a>
            <?php endif; ?>
        </form>
        <button type="button" onclick="document.getElementById('addOrderModal').style.display='flex'" style="background: #0284c7; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-plus-circle"></i> New Order
        </button>
    </div>
</div>

<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table data-table" id="ordersTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">Order #</th>
                <th style="padding: 14px 16px;">Date & Time</th>
                <th style="padding: 14px 16px;">Client Name</th>
                <th style="padding: 14px 16px;">Payment Method</th>
                <th style="padding: 14px 16px;">Total</th>
                <th style="padding: 14px 16px;">Invoice Status</th>
                <th style="padding: 14px 16px;">Order Status</th>
                <th style="padding: 14px 16px; text-align: right;">Quick Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-box-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #94a3b8;"></i>
                        No orders found in this view.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;">
                            <strong>#<?= $o['id'] ?></strong>
                            <?php if (!empty($o['ordernum'])): ?>
                                <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($o['ordernum']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= date('M d, Y H:i', strtotime($o['date'])) ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <a href="clientsummary.php?id=<?= $o['userid'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                <?= htmlspecialchars($o['client_name'] ?: 'Unknown Client') ?>
                            </a>
                            <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($o['client_email']) ?></div>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= htmlspecialchars($o['paymentmethod'] ?: 'bKash / Nagad') ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <strong style="font-size: 14.5px; color: #0f172a;">&#2547; <?= number_format($o['amount'], 2) ?></strong>
                        </td>
                        <td style="padding: 14px 16px;">
                            <?php if ($o['invoiceid']): ?>
                                <a href="/viewinvoice.php?id=<?= $o['invoiceid'] ?>" target="_blank" style="text-decoration:none;">
                                    <span class="badge <?= $o['invoice_status'] === 'Paid' ? 'badge-success' : 'badge-danger' ?>" style="font-size:11.5px; padding: 3px 8px; border-radius: 6px;">
                                        Inv #<?= $o['invoiceid'] ?> (<?= htmlspecialchars($o['invoice_status']) ?>)
                                    </span>
                                </a>
                            <?php else: ?>
                                <span style="color: #94a3b8;">None</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span class="badge <?= $o['status'] === 'Active' ? 'badge-success' : ($o['status'] === 'Pending' ? 'badge-warning' : 'badge-secondary') ?>" style="font-size: 12px; font-weight:700; padding: 4px 10px; border-radius: 6px;">
                                <?= htmlspecialchars($o['status']) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                <?php if ($o['status'] === 'Pending'): ?>
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Accept order #<?= $o['id'] ?>? This will activate the services, domains, and invoice.');">
                                        <input type="hidden" name="action" value="accept_order">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <button type="submit" class="btn-accept-order" title="Accept Order & Activate Services">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($o['status'] !== 'Cancelled'): ?>
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Cancel order #<?= $o['id'] ?>?');">
                                        <input type="hidden" name="action" value="cancel_order">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <button type="submit" class="btn-cancel-order" title="Cancel Order">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete order #<?= $o['id'] ?>?');">
                                    <input type="hidden" name="action" value="delete_order">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <button type="submit" style="background:none; border:none; color:#94a3b8; cursor:pointer; padding: 4px;" title="Delete Order">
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

<!-- Modal: Create New Order -->
<div id="addOrderModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #fff; border-radius: 14px; max-width: 540px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); max-height: 92vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                <i class="fas fa-cart-plus" style="color: #0284c7; margin-right: 6px;"></i> Create New Order
            </h3>
            <button type="button" onclick="document.getElementById('addOrderModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="orders.php" style="margin: 0;">
            <input type="hidden" name="action" value="create_order">
            <div style="margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Client *</label>
                <select name="userid" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="">-- Select Client --</option>
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Order Type</label>
                    <select name="order_type" id="newOrderType" onchange="toggleOrderFields()" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="domain">Domain Registration</option>
                        <option value="hosting">Hosting Package</option>
                        <option value="reseller">Domain Reseller Activation</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Amount (BDT)</label>
                    <input type="number" step="0.01" name="amount" value="0.00" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
            </div>
            <div id="newOrderDomainWrap" style="margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Domain Name</label>
                <input type="text" name="domain" placeholder="e.g. example.com" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div id="newOrderPkgWrap" style="display: none; margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Hosting Product / Package</label>
                <select name="packageid" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="0">-- Select Package --</option>
                    <?php foreach ($allProducts as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Billing Cycle</label>
                    <select name="billingcycle" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="Annually">Annually (1 Year)</option>
                        <option value="Monthly">Monthly</option>
                        <option value="One Time">One Time</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Payment Method</label>
                    <select name="paymentmethod" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="uddoktapay">uddoktapay</option>
                        <option value="bkash">bKash</option>
                        <option value="banktransfer">Bank Transfer</option>
                    </select>
                </div>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; margin-bottom: 16px; display: flex; flex-direction: column; gap: 8px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #0f172a; cursor: pointer; margin: 0;">
                    <input type="checkbox" name="generate_invoice" value="1" checked> Generate Invoice
                </label>
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #0f172a; cursor: pointer; margin: 0;">
                    <input type="checkbox" name="accept_now" value="1"> Accept &amp; Activate Immediately
                </label>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('addOrderModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background: #0284c7; color: #fff; border: none; padding: 9px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">Submit Order</button>
            </div>
        </form>
    </div>
</div>
<script>
function toggleOrderFields() {
    var t = document.getElementById('newOrderType').value;
    document.getElementById('newOrderDomainWrap').style.display = (t === 'reseller') ? 'none' : 'block';
    document.getElementById('newOrderPkgWrap').style.display = (t === 'hosting') ? 'block' : 'none';
}
</script>

<?php AdminLayout::footer(); ?>
