<?php
/**
 * Faridpur Web Host - Admin KYC Verification Management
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

// Check if kyc table or custom field exists
// Custom field 1 is "Your NID/Date of Birth Certificate Number"
// Let's create a lightweight tbl_kyc_verifications table if it doesn't exist to store status & admin notes
$db->exec("CREATE TABLE IF NOT EXISTS fwh_kyc_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL UNIQUE,
    document_type VARCHAR(64) DEFAULT 'NID / Birth Certificate',
    document_number VARCHAR(128) DEFAULT '',
    document_file VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    admin_notes TEXT,
    reviewed_by VARCHAR(128) DEFAULT NULL,
    reviewed_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// Sync existing NID submissions from tblcustomfieldsvalues into fwh_kyc_verifications if not present
$nidRows = $db->query("SELECT v.relid as client_id, v.value as doc_num, c.datecreated FROM tblcustomfieldsvalues v JOIN tblclients c ON v.relid = c.id WHERE v.fieldid = 1 AND v.value != ''")->fetchAll(PDO::FETCH_ASSOC);
foreach ($nidRows as $nr) {
    $cId = (int)$nr['client_id'];
    $docNum = trim($nr['doc_num']);
    if (!empty($docNum)) {
        $exists = $db->query("SELECT id FROM fwh_kyc_verifications WHERE client_id = {$cId}")->fetch();
        if (!$exists) {
            $stmt = $db->prepare("INSERT INTO fwh_kyc_verifications (client_id, document_number, status, created_at) VALUES (?, ?, 'pending', ?)");
            $stmt->execute([$cId, $docNum, $nr['datecreated'] ?: date('Y-m-d H:i:s')]);
        }
    }
}

// Handle Approve / Reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $kycId = (int)($_POST['kyc_id'] ?? 0);
    $adminNotes = trim($_POST['admin_notes'] ?? '');
    $adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';

    if ($kycId > 0 && in_array($action, ['approve', 'reject'])) {
        $newStatus = ($action === 'approve') ? 'verified' : 'rejected';
        $cId = (int)$db->query("SELECT client_id FROM fwh_kyc_verifications WHERE id = {$kycId}")->fetchColumn();

        $stmt = $db->prepare("UPDATE fwh_kyc_verifications SET status = ?, admin_notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->execute([$newStatus, $adminNotes, $adminUser, $kycId]);

        // Sync mod_kyc_submissions for Client Area
        $modStatus = ($action === 'approve') ? 'Approved' : 'Rejected';
        if ($cId > 0) {
            $db->prepare("UPDATE mod_kyc_submissions SET status = ?, admin_notes = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW() WHERE userid = ?")
               ->execute([$modStatus, $adminNotes, $adminUser, $cId]);

            // Dispatch automated email notification with anti-duplicate guard
            require_once dirname(__DIR__) . '/includes/hooks/fwh_kyc_notifications.php';
            if (function_exists('fwh_send_kyc_email')) {
                fwh_send_kyc_email($cId, ($action === 'approve') ? 'approved' : 'rejected', [
                    'reason' => $adminNotes,
                    'notes' => $adminNotes
                ]);
            }
        }

        $msg = "KYC Record #{$kycId} has been successfully updated to " . ucfirst($newStatus) . " and notification email dispatched to client!";
    }
}

// Filter by status
$statusFilter = $_GET['status'] ?? 'all';
$searchQuery = trim($_GET['q'] ?? '');

$sql = "SELECT k.*, c.firstname, c.lastname, c.email, c.phonenumber, c.companyname,
        (SELECT m.name_bn FROM mod_kyc_submissions m WHERE m.userid = k.client_id ORDER BY m.id DESC LIMIT 1) AS name_bn
        FROM fwh_kyc_verifications k 
        JOIN tblclients c ON k.client_id = c.id 
        WHERE 1=1";
$params = [];

if ($statusFilter !== 'all' && in_array($statusFilter, ['pending', 'verified', 'rejected'])) {
    $sql .= " AND k.status = ?";
    $params[] = $statusFilter;
}

if (!empty($searchQuery)) {
    $sql .= " AND (c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ? OR k.document_number LIKE ?)";
    $qWild = "%{$searchQuery}%";
    $params[] = $qWild;
    $params[] = $qWild;
    $params[] = $qWild;
    $params[] = $qWild;
}

$sql .= " ORDER BY (k.status = 'pending') DESC, k.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$kycList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Counts
$totalCount = (int)$db->query("SELECT COUNT(*) FROM fwh_kyc_verifications")->fetchColumn();
$pendingCount = (int)$db->query("SELECT COUNT(*) FROM fwh_kyc_verifications WHERE status = 'pending'")->fetchColumn();
$verifiedCount = (int)$db->query("SELECT COUNT(*) FROM fwh_kyc_verifications WHERE status = 'verified'")->fetchColumn();
$rejectedCount = (int)$db->query("SELECT COUNT(*) FROM fwh_kyc_verifications WHERE status = 'rejected'")->fetchColumn();

AdminLayout::header("KYC Verification", "kyc");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">KYC & Identity Verification Queue</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Review Bangladeshi NID, Passport, and Trade License submissions for BTRC compliance</p>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Summary Stat Cards -->
<div class="stats-grid mb-4" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div>
            <div class="stat-value"><?= $totalCount ?></div>
            <div class="stat-label">Total Submissions</div>
        </div>
        <div class="stat-icon" style="background: #eff6ff; color: #1b5eaf;"><i class="fas fa-id-card"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-value" style="color: #d97706;"><?= $pendingCount ?></div>
            <div class="stat-label">Pending Verification</div>
        </div>
        <div class="stat-icon" style="background: #fffbeb; color: #d97706;"><i class="fas fa-hourglass-half"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-value" style="color: #16a34a;"><?= $verifiedCount ?></div>
            <div class="stat-label">Approved & Verified</div>
        </div>
        <div class="stat-icon" style="background: #f0fdf4; color: #16a34a;"><i class="fas fa-check-double"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-value" style="color: #dc2626;"><?= $rejectedCount ?></div>
            <div class="stat-label">Rejected / Invalid</div>
        </div>
        <div class="stat-icon" style="background: #fef2f2; color: #dc2626;"><i class="fas fa-times-circle"></i></div>
    </div>
</div>

<!-- Filter Tabs & Search -->
<div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <div style="padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; gap: 8px;">
            <a href="kyc.php?status=all" class="btn-topbar <?= $statusFilter === 'all' ? 'active' : '' ?>" style="<?= $statusFilter === 'all' ? 'background: #1b5eaf; color: #fff;' : '' ?>">All (<?= $totalCount ?>)</a>
            <a href="kyc.php?status=pending" class="btn-topbar <?= $statusFilter === 'pending' ? 'active' : '' ?>" style="<?= $statusFilter === 'pending' ? 'background: #d97706; color: #fff;' : '' ?>">Pending (<?= $pendingCount ?>)</a>
            <a href="kyc.php?status=verified" class="btn-topbar <?= $statusFilter === 'verified' ? 'active' : '' ?>" style="<?= $statusFilter === 'verified' ? 'background: #16a34a; color: #fff;' : '' ?>">Verified (<?= $verifiedCount ?>)</a>
            <a href="kyc.php?status=rejected" class="btn-topbar <?= $statusFilter === 'rejected' ? 'active' : '' ?>" style="<?= $statusFilter === 'rejected' ? 'background: #dc2626; color: #fff;' : '' ?>">Rejected (<?= $rejectedCount ?>)</a>
        </div>
        <form method="GET" action="kyc.php" style="display: flex; gap: 8px;">
            <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
            <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Search client name, email, NID..." class="form-control" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 240px;">
            <button type="submit" class="btn-primary-admin" style="padding: 6px 14px; font-size: 12px;"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table class="table-modern" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; text-align: left;">
                    <th style="padding: 14px 20px;">Client Info</th>
                    <th style="padding: 14px 16px;">Document Type</th>
                    <th style="padding: 14px 16px;">ID / NID Number</th>
                    <th style="padding: 14px 16px;">Status</th>
                    <th style="padding: 14px 16px;">Reviewed By</th>
                    <th style="padding: 14px 20px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kycList)): ?>
                    <tr>
                        <td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 14px;">
                            <i class="fas fa-folder-open" style="font-size: 28px; margin-bottom: 10px; display: block;"></i>
                            No KYC verification records found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kycList as $item): 
                        $statusClass = 'badge-orange';
                        $statusText = 'Pending Review';
                        if ($item['status'] === 'verified') {
                            $statusClass = 'badge-green';
                            $statusText = 'Verified';
                        } elseif ($item['status'] === 'rejected') {
                            $statusClass = 'badge-red';
                            $statusText = 'Rejected';
                        }
                    ?>
                        <tr style="border-bottom: 1px solid #f1f5f9; font-size: 13px;">
                            <td style="padding: 14px 20px;">
                                <div style="font-weight: 700; color: #0f172a;">
                                    <a href="clients.php?action=edit&id=<?= $item['client_id'] ?>" style="color: #1b5eaf; text-decoration: none;">
                                        <?= htmlspecialchars($item['firstname'] . ' ' . $item['lastname']) ?>
                                    </a>
                                </div>
                                <?php if (!empty($item['name_bn'])): ?>
                                    <div style="font-size: 13px; color: #0f766e; font-weight: 600; margin-top: 2px;"><?= htmlspecialchars($item['name_bn']) ?></div>
                                <?php endif; ?>
                                <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($item['email']) ?> | <?= htmlspecialchars($item['phonenumber']) ?></div>
                            </td>
                            <td style="padding: 14px 16px; color: #334155; font-weight: 600;">
                                <?= htmlspecialchars($item['document_type']) ?>
                            </td>
                            <td style="padding: 14px 16px; font-weight: 700; color: #0f172a; font-family: monospace; font-size: 13.5px;">
                                <?= htmlspecialchars($item['document_number'] ?: 'Not Provided') ?>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span class="badge <?= $statusClass ?>" style="padding: 4px 10px; border-radius: 50px; font-size: 11.5px; font-weight: 700;">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td style="padding: 14px 16px; color: #64748b; font-size: 12px;">
                                <?php if (!empty($item['reviewed_by'])): ?>
                                    <div><strong><?= htmlspecialchars($item['reviewed_by']) ?></strong></div>
                                    <small><?= htmlspecialchars($item['reviewed_at']) ?></small>
                                <?php else: ?>
                                    <span style="color: #94a3b8;">Not Reviewed</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <?php if ($item['status'] !== 'verified'): ?>
                                        <form method="POST" action="kyc.php" style="display: inline;">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="kyc_id" value="<?= $item['id'] ?>">
                                            <button type="submit" class="btn-sm-act" style="background: #16a34a; color: #fff; border-color: #16a34a;" title="Approve KYC">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($item['status'] !== 'rejected'): ?>
                                        <button type="button" onclick="openRejectModal(<?= $item['id'] ?>, '<?= htmlspecialchars(addslashes($item['firstname'] . ' ' . $item['lastname'])) ?>')" class="btn-sm-act" style="color: #dc2626; border-color: #fecaca;" title="Reject KYC">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Reject -->
<div id="rejectModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; width: 440px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Reject KYC Submission</h3>
        <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Please state the reason for rejecting <span id="rejectClientName" style="font-weight: 700; color: #0f172a;"></span>'s KYC.</p>
        <form method="POST" action="kyc.php">
            <input type="hidden" name="action" value="reject">
            <input type="hidden" name="kyc_id" id="rejectKycId" value="">
            <div style="margin-bottom: 16px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Reason for Rejection</label>
                <textarea name="admin_notes" rows="3" required placeholder="e.g. Incomplete NID digits or document mismatch." class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;"></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('rejectModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background: #dc2626;"><i class="fas fa-times mr-1"></i> Confirm Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal(id, name) {
    document.getElementById('rejectKycId').value = id;
    document.getElementById('rejectClientName').innerText = name;
    document.getElementById('rejectModal').style.display = 'flex';
}
</script>

<?php
AdminLayout::footer();
?>
