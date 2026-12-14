<?php
/**
 * Faridpur Web Host - Admin Transactions & Revenue Ledger
 * Records and tracks all gateway payments, bank deposits, and manual entries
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
$err = '';

// Handle Add Manual Transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_transaction') {
        $userid = (int)($_POST['userid'] ?? 0);
        $invoiceid = (int)($_POST['invoiceid'] ?? 0);
        $gateway = trim($_POST['gateway'] ?? 'bKash');
        $transid = trim($_POST['transid'] ?? '');
        $amountin = (float)($_POST['amountin'] ?? 0);
        $fees = (float)($_POST['fees'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($amountin > 0) {
            $stmt = $db->prepare("
                INSERT INTO tblaccounts (userid, currency, gateway, date, description, amountin, fees, amountout, rate, transid, invoiceid)
                VALUES (?, 2, ?, NOW(), ?, ?, ?, 0.00, 1.00000, ?, ?)
            ");
            $stmt->execute([$userid, $gateway, $description, $amountin, $fees, $transid, $invoiceid]);

            // If linked to an invoice, mark invoice as Paid
            if ($invoiceid > 0) {
                $db->prepare("UPDATE tblinvoices SET status = 'Paid', datepaid = NOW() WHERE id = ?")->execute([$invoiceid]);
            }

            $msg = "Transaction for &#2547; " . number_format($amountin, 2) . " recorded successfully!";
        } else {
            $err = "Amount must be greater than zero.";
        }
    } elseif ($_POST['action'] === 'delete_transaction') {
        $trxId = (int)$_POST['transaction_id'];
        $db->prepare("DELETE FROM tblaccounts WHERE id = ?")->execute([$trxId]);
        $msg = "Transaction #{$trxId} deleted.";
    }
}

// Financial Metrics
$totalRevenue = (float)$db->query("SELECT SUM(amountin) FROM tblaccounts")->fetchColumn();
$todayRevenue = (float)$db->query("SELECT SUM(amountin) FROM tblaccounts WHERE DATE(date) = CURDATE()")->fetchColumn();
$monthRevenue = (float)$db->query("SELECT SUM(amountin) FROM tblaccounts WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())")->fetchColumn();
$totalTransactionsCount = (int)$db->query("SELECT COUNT(*) FROM tblaccounts")->fetchColumn();

// Query Transactions with Client Info
$search = trim($_GET['q'] ?? '');
$gatewayFilter = trim($_GET['gateway'] ?? '');

$sql = "
    SELECT a.*, 
        CONCAT(c.firstname, ' ', c.lastname) AS client_name,
        c.email AS client_email,
        c.companyname
    FROM tblaccounts a
    LEFT JOIN tblclients c ON a.userid = c.id
    WHERE 1=1
";
$params = [];

if (!empty($gatewayFilter)) {
    $sql .= " AND a.gateway = ?";
    $params[] = $gatewayFilter;
}

if (!empty($search)) {
    $sql .= " AND (a.id = ? OR a.transid LIKE ? OR a.description LIKE ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ?)";
    $term = "%{$search}%";
    $searchId = is_numeric($search) ? (int)$search : 0;
    $params = array_merge($params, [$searchId, $term, $term, $term, $term, $term]);
}

$sql .= " ORDER BY a.id DESC LIMIT 100";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY firstname ASC")->fetchAll();

AdminLayout::header("Transactions Ledger", "transactions");
?>

<style>
    .trx-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .trx-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .trx-icon-wrap {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .trx-stat-num {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .trx-stat-lbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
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

<!-- Financial Stat Cards -->
<div class="trx-stats-grid">
    <div class="trx-stat-card">
        <div class="trx-icon-wrap" style="background: #dcfce7; color: #16a34a;">
            <i class="fas fa-coins"></i>
        </div>
        <div>
            <div class="trx-stat-num">&#2547; <?= number_format($totalRevenue, 2) ?></div>
            <div class="trx-stat-lbl">Lifetime Revenue</div>
        </div>
    </div>
    <div class="trx-stat-card">
        <div class="trx-icon-wrap" style="background: #e0f2fe; color: #0284c7;">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div>
            <div class="trx-stat-num">&#2547; <?= number_format($monthRevenue, 2) ?></div>
            <div class="trx-stat-lbl">This Month</div>
        </div>
    </div>
    <div class="trx-stat-card">
        <div class="trx-icon-wrap" style="background: #fef3c7; color: #d97706;">
            <i class="fas fa-sun"></i>
        </div>
        <div>
            <div class="trx-stat-num">&#2547; <?= number_format($todayRevenue, 2) ?></div>
            <div class="trx-stat-lbl">Today's Inflow</div>
        </div>
    </div>
    <div class="trx-stat-card">
        <div class="trx-icon-wrap" style="background: #f1f5f9; color: #475569;">
            <i class="fas fa-receipt"></i>
        </div>
        <div>
            <div class="trx-stat-num"><?= $totalTransactionsCount ?></div>
            <div class="trx-stat-lbl">Total Payments</div>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">Payment Transactions Ledger</h2>
        <p style="font-size: 13px; color: #64748b; margin: 2px 0 0 0;">Showing latest transactions from all payment gateways</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <select name="gateway" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
                <option value="">All Gateways</option>
                <option value="bKash" <?= $gatewayFilter === 'bKash' ? 'selected' : '' ?>>bKash</option>
                <option value="Nagad" <?= $gatewayFilter === 'Nagad' ? 'selected' : '' ?>>Nagad</option>
                <option value="Rocket" <?= $gatewayFilter === 'Rocket' ? 'selected' : '' ?>>Rocket</option>
                <option value="Bank" <?= $gatewayFilter === 'Bank' ? 'selected' : '' ?>>Bank Transfer</option>
            </select>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search TrxID, Client..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 200px;">
            <button type="submit" class="btn-topbar"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search) || !empty($gatewayFilter)): ?>
                <a href="transactions.php" class="btn-topbar">Clear</a>
            <?php endif; ?>
        </form>

        <button type="button" onclick="openAddTrxModal()" class="btn-primary-admin" style="background:#00b074; border:none; padding: 8px 16px; border-radius: 8px; color:#fff; font-weight:700; cursor:pointer;">
            <i class="fas fa-plus"></i> Add Transaction
        </button>
    </div>
</div>

<!-- Transactions Table -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">ID</th>
                <th style="padding: 14px 16px;">Date & Time</th>
                <th style="padding: 14px 16px;">Client</th>
                <th style="padding: 14px 16px;">Gateway</th>
                <th style="padding: 14px 16px;">Transaction ID</th>
                <th style="padding: 14px 16px;">Invoice</th>
                <th style="padding: 14px 16px;">Amount In</th>
                <th style="padding: 14px 16px;">Fees</th>
                <th style="padding: 14px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-receipt" style="font-size: 28px; margin-bottom: 8px; display: block; color: #94a3b8;"></i>
                        No transactions recorded yet.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;"><strong>#<?= $t['id'] ?></strong></td>
                        <td style="padding: 14px 16px; color: #475569;"><?= date('M d, Y H:i', strtotime($t['date'])) ?></td>
                        <td style="padding: 14px 16px;">
                            <?php if ($t['userid']): ?>
                                <a href="clientsummary.php?id=<?= $t['userid'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                    <?= htmlspecialchars($t['client_name'] ?: 'Client #' . $t['userid']) ?>
                                </a>
                                <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($t['client_email']) ?></div>
                            <?php else: ?>
                                <span style="color: #94a3b8;">General</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <span class="badge" style="background:#f1f5f9; color:#0f172a; font-weight:700; border:1px solid #e2e8f0;">
                                <?= htmlspecialchars($t['gateway'] ?: 'Manual') ?>
                            </span>
                        </td>
                        <td style="padding: 14px 16px;">
                            <code style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 12.5px; color: #0f172a;">
                                <?= htmlspecialchars($t['transid'] ?: '—') ?>
                            </code>
                        </td>
                        <td style="padding: 14px 16px;">
                            <?php if ($t['invoiceid']): ?>
                                <a href="/viewinvoice.php?id=<?= $t['invoiceid'] ?>" target="_blank" style="color: #1b5eaf; font-weight:700; text-decoration:none;">
                                    #<?= $t['invoiceid'] ?>
                                </a>
                            <?php else: ?>
                                <span style="color: #94a3b8;">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <strong style="color: #16a34a; font-size: 14px;">+&#2547; <?= number_format($t['amountin'], 2) ?></strong>
                        </td>
                        <td style="padding: 14px 16px; color: #64748b;">
                            <?= $t['fees'] > 0 ? '&#2547; ' . number_format($t['fees'], 2) : '—' ?>
                        </td>
                        <td style="padding: 14px 16px; text-align: right;">
                            <form method="post" style="display:inline;" onsubmit="return confirm('Delete transaction record #<?= $t['id'] ?>?');">
                                <input type="hidden" name="action" value="delete_transaction">
                                <input type="hidden" name="transaction_id" value="<?= $t['id'] ?>">
                                <button type="submit" style="background:none; border:none; color:#94a3b8; cursor:pointer;" title="Delete Record">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Transaction Modal -->
<div id="modalAddTrx" class="fwh-modal">
    <div class="fwh-modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:0;">Record New Transaction</h3>
            <button type="button" onclick="closeAddTrxModal()" style="border:none; background:none; font-size:20px; cursor:pointer; color:#64748b;">&times;</button>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="add_transaction">
            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Client (Optional)</label>
                <select name="userid" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                    <option value="0">-- General / No Client --</option>
                    <?php foreach ($allClients as $cl): ?>
                        <option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['firstname'] . ' ' . $cl['lastname'] . ' (' . $cl['email'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Invoice ID (Optional)</label>
                    <input type="number" name="invoiceid" placeholder="e.g. 102" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Payment Gateway</label>
                    <select name="gateway" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                        <option value="bKash">bKash Personal / Merchant</option>
                        <option value="Nagad">Nagad Personal / Merchant</option>
                        <option value="Rocket">Rocket</option>
                        <option value="Bank">Bank Wire Transfer</option>
                        <option value="Manual">Cash / Manual Deposit</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Amount Received (BDT) *</label>
                    <input type="number" step="0.01" name="amountin" required placeholder="0.00" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Transaction / TrxID *</label>
                    <input type="text" name="transid" required placeholder="e.g. 9J28DA1K" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Description / Memo</label>
                <input type="text" name="description" placeholder="Payment received via bKash TrxID..." style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px;">
                <button type="button" onclick="closeAddTrxModal()" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background:#00b074; border:none; padding:10px 20px; border-radius:8px; color:#fff; font-weight:700; cursor:pointer;">
                    Save Transaction
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddTrxModal() {
    document.getElementById('modalAddTrx').classList.add('active');
}
function closeAddTrxModal() {
    document.getElementById('modalAddTrx').classList.remove('active');
}
</script>

<?php AdminLayout::footer(); ?>
