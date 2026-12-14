<?php
/**
 * Faridpur Web Host - Admin System Settings & Hostinger Agency API Management
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';
require_once dirname(__DIR__) . '/custom_core/HostingerAPI.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use CustomCore\HostingerAPI;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    if (isset($_GET['action'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Unauthorized admin session. Please log in again.']);
        exit;
    }
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';
$msg = '';
$err = '';
$backupDir = dirname(__DIR__) . '/backups_secure';
if (!is_dir($backupDir)) {
    @mkdir($backupDir, 0750, true);
}

// Download existing SQL backup
if (isset($_GET['download_backup'])) {
    $bFile = basename((string)$_GET['download_backup']);
    $bPath = $backupDir . '/' . $bFile;
    if (preg_match('/^fwh_backup_[0-9_-]+\.sql$/', $bFile) && file_exists($bPath)) {
        while (ob_get_level()) { ob_end_clean(); }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $bFile . '"');
        header('Content-Length: ' . filesize($bPath));
        readfile($bPath);
        exit;
    }
}

// AJAX Endpoint: Test Hostinger API Connection
if (isset($_GET['action']) && $_GET['action'] === 'test_hostinger_api') {
    header('Content-Type: application/json');
    $token = trim($_POST['api_token'] ?? '');
    $res = HostingerAPI::testConnection($token);
    echo json_encode($res);
    exit;
}

// Load / Save Settings
$settingsFile = dirname(__DIR__) . '/custom_core/settings.json';
$settings = [
    'company_name' => 'Faridpur Web Host',
    'support_email' => 'contact@faridpurwebhost.com',
    'phone_number' => '+8801900000000',
    'bkash_number' => '01700000000 (Personal)',
    'nagad_number' => '01700000000 (Personal)',
    'payment_instructions' => 'Send money to our bKash or Nagad personal number and use your Invoice Number as reference. After sending money, submit the Transaction ID.'
];

if (file_exists($settingsFile)) {
    $loaded = json_decode(file_get_contents($settingsFile), true);
    if (is_array($loaded)) {
        $settings = array_merge($settings, $loaded);
    }
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_general'])) {
        $settings['company_name'] = trim($_POST['company_name'] ?? '');
        $settings['support_email'] = trim($_POST['support_email'] ?? '');
        $settings['phone_number'] = trim($_POST['phone_number'] ?? '');
        $settings['bkash_number'] = trim($_POST['bkash_number'] ?? '');
        $settings['nagad_number'] = trim($_POST['nagad_number'] ?? '');
        $settings['payment_instructions'] = trim($_POST['payment_instructions'] ?? '');

        file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT));
        $msg = "System settings saved successfully!";
    } elseif (isset($_POST['create_db_backup'])) {
        try {
            $bName = 'fwh_backup_' . date('Y-m-d_H-i-s') . '.sql';
            $bPath = $backupDir . '/' . $bName;
            $fh = fopen($bPath, 'w');
            if (!$fh) {
                throw new \Exception("Cannot write to backups_secure/");
            }
            fwrite($fh, "-- FWH Control Database Backup\n-- Date: " . date('Y-m-d H:i:s') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n");
            $tables = $db->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($tables as $tbl) {
                $createRow = $db->query("SHOW CREATE TABLE `{$tbl}`")->fetch(\PDO::FETCH_NUM);
                fwrite($fh, "DROP TABLE IF EXISTS `{$tbl}`;\n" . $createRow[1] . ";\n\n");
                $rows = $db->query("SELECT * FROM `{$tbl}`", \PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $vals = array_map(function($v) use ($db) {
                        return $v === null ? 'NULL' : $db->quote((string)$v);
                    }, array_values($row));
                    fwrite($fh, "INSERT INTO `{$tbl}` VALUES (" . implode(',', $vals) . ");\n");
                }
                fwrite($fh, "\n");
            }
            fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($fh);
            $msg = "Database backup created: {$bName} (" . round(filesize($bPath) / 1024, 1) . " KB)";
        } catch (\Throwable $e) {
            $err = "Backup failed: " . $e->getMessage();
        }
    } elseif (isset($_POST['save_hostinger_account'])) {
        $accId = trim($_POST['acc_id'] ?? '');
        if (empty($accId)) {
            $accId = 'node_' . substr(md5(uniqid()), 0, 8);
        }
        $accLabel = trim($_POST['acc_label'] ?? 'Agency Cloud Node');
        $accToken = trim($_POST['acc_token'] ?? '');
        $setActive = isset($_POST['set_active']);

        if (empty($accToken)) {
            $err = "Hostinger API Token cannot be empty.";
        } else {
            HostingerAPI::setAccount($accId, $accLabel, $accToken, $setActive);
            $msg = "Hostinger Agency account [{$accLabel}] configured successfully!";
        }
    } elseif (isset($_POST['delete_hostinger_account'])) {
        $accId = trim($_POST['del_acc_id'] ?? '');
        $cfg = HostingerAPI::getAccounts();
        if (isset($cfg['accounts'][$accId])) {
            unset($cfg['accounts'][$accId]);
            if (($cfg['active_account_id'] ?? '') === $accId) {
                $cfg['active_account_id'] = array_key_first($cfg['accounts']) ?: 'default';
            }
            HostingerAPI::saveAccounts($cfg);
            $msg = "Hostinger account removed from the pool.";
        }
    } elseif (isset($_POST['change_password'])) {
        $newPass = trim($_POST['new_password'] ?? '');
        $confirmPass = trim($_POST['confirm_password'] ?? '');

        if (strlen($newPass) < 6) {
            $err = "Password must be at least 6 characters long.";
        } elseif ($newPass !== $confirmPass) {
            $err = "Passwords do not match.";
        } else {
            $hashed = password_hash($newPass, PASSWORD_BCRYPT);
            $db->prepare("UPDATE tbladmins SET password = ?, passwordhash = ? WHERE LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)")->execute([$hashed, $hashed, $adminUser, $adminUser]);
            $msg = "Admin password updated successfully!";
        }
    }
}

// Fetch Hostinger Accounts
$hostingerCfg = HostingerAPI::getAccounts();
$hostingerAccounts = $hostingerCfg['accounts'] ?? [];
$activeHostingerId = $hostingerCfg['active_account_id'] ?? 'default';

// System stats
$phpVersion = PHP_VERSION;
$mysqlVersion = $db->query("SELECT VERSION()")->fetchColumn();
$totalClients = (int)$db->query("SELECT COUNT(*) FROM tblclients")->fetchColumn();
$totalServices = (int)$db->query("SELECT COUNT(*) FROM tblhosting")->fetchColumn();
$totalDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains")->fetchColumn();

AdminLayout::header("System Settings & Hostinger API", "settings");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">System Settings & API Integrations</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Manage company details, Hostinger Agency API multi-account pools, and admin credentials</p>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if (!empty($err)): ?>
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<!-- Hostinger Agency Cloud API Multi-Account Card -->
<div class="card-box mb-4" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-network-wired" style="color: #6366f1;"></i> Hostinger Agency API & Multi-Account Engine
                <span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 11px; padding: 3px 8px; border-radius: 50px;">Whitelabel Mode</span>
            </h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Connect multiple Hostinger agency accounts for load balancing and client cloud management without exposing Hostinger/hPanel branding</p>
        </div>
        <button type="button" onclick="openAddHostingerModal()" class="btn-primary-admin" style="font-size: 12.5px; padding: 7px 14px; background: #6366f1;">
            <i class="fas fa-plus mr-1"></i> Connect Hostinger Account
        </button>
    </div>

    <!-- Active Accounts Table -->
    <div style="overflow-x: auto; margin-bottom: 20px;">
        <table class="table-modern" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; text-align: left;">
                    <th style="padding: 12px 18px;">Account Label / Name</th>
                    <th style="padding: 12px 16px;">API Token (Masked)</th>
                    <th style="padding: 12px 16px;">Status</th>
                    <th style="padding: 12px 16px;">Role</th>
                    <th style="padding: 12px 18px; text-align: right;">Live Test & Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hostingerAccounts as $accId => $acc): 
                    $isActive = ($accId === $activeHostingerId);
                    $maskedToken = !empty($acc['api_token']) ? (substr($acc['api_token'], 0, 8) . '••••••••' . substr($acc['api_token'], -6)) : 'No token set';
                ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; font-size: 13px;">
                        <td style="padding: 12px 18px; font-weight: 700; color: #0f172a;">
                            <i class="fas fa-server text-primary mr-2"></i> <?= htmlspecialchars($acc['label']) ?>
                        </td>
                        <td style="padding: 12px 16px; font-family: monospace; color: #475569; font-size: 12px;">
                            <?= htmlspecialchars($maskedToken) ?>
                        </td>
                        <td style="padding: 12px 16px;">
                            <?php if (!empty($acc['api_token'])): ?>
                                <span class="badge badge-green" style="font-size: 11px; padding: 3px 8px; border-radius: 50px;">Ready</span>
                            <?php else: ?>
                                <span class="badge badge-orange" style="font-size: 11px; padding: 3px 8px; border-radius: 50px;">Not Configured</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px 16px;">
                            <?php if ($isActive): ?>
                                <span class="badge" style="background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 50px;">Primary Default</span>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-size: 12px;">Secondary Pool</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px 18px; text-align: right;">
                            <div style="display: inline-flex; gap: 6px;">
                                <button type="button" onclick="testHostingerLive('<?= htmlspecialchars(addslashes($acc['api_token'])) ?>', '<?= htmlspecialchars(addslashes($acc['label'])) ?>')" class="btn-sm-act" style="background: #ecfdf5; color: #059669; border-color: #a7f3d0;" title="Test Live Connection">
                                    <i class="fas fa-bolt"></i> Test Connection
                                </button>
                                <button type="button" onclick='openEditHostingerModal(<?= json_encode($acc) ?>)' class="btn-sm-act" title="Edit Token">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <?php if (!$isActive): ?>
                                    <form method="POST" action="settings.php" style="display: inline;" onsubmit="return confirm('Remove this Hostinger account from the agency pool?');">
                                        <input type="hidden" name="delete_hostinger_account" value="1">
                                        <input type="hidden" name="del_acc_id" value="<?= htmlspecialchars($accId) ?>">
                                        <button type="submit" class="btn-sm-act" style="color: #dc2626; border-color: #fecaca;" title="Delete Account">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Live Test Results Box -->
    <div id="testResultBox" style="display: none; padding: 14px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600;"></div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
    <!-- Left: General Settings Form -->
    <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
            <i class="fas fa-sliders-h" style="color: #1b5eaf;"></i> General & Payment Settings
        </h3>
        <form method="POST" action="settings.php">
            <input type="hidden" name="save_general" value="1">
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">Company Brand Name</label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($settings['company_name']) ?>" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">Official Support Email</label>
                    <input type="email" name="support_email" value="<?= htmlspecialchars($settings['support_email']) ?>" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">Support Phone / WhatsApp</label>
                    <input type="text" name="phone_number" value="<?= htmlspecialchars($settings['phone_number']) ?>" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">bKash Account Number</label>
                    <input type="text" name="bkash_number" value="<?= htmlspecialchars($settings['bkash_number']) ?>" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
                <div>
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">Nagad Account Number</label>
                    <input type="text" name="nagad_number" value="<?= htmlspecialchars($settings['nagad_number']) ?>" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">Invoice Payment Instructions</label>
                <textarea name="payment_instructions" rows="3" class="form-control" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;"><?= htmlspecialchars($settings['payment_instructions']) ?></textarea>
            </div>

            <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save General Settings</button>
        </form>
    </div>

    <!-- Right: Password & System Environment -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <!-- Password Change -->
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                <i class="fas fa-key" style="color: #1b5eaf;"></i> Change Admin Password
            </h3>
            <form method="POST" action="settings.php">
                <input type="hidden" name="change_password" value="1">
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">New Password</label>
                    <input type="password" name="new_password" required placeholder="Min 6 characters" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Confirm New Password</label>
                    <input type="password" name="confirm_password" required placeholder="Retype password" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                </div>
                <button type="submit" class="btn-primary-admin" style="width: 100%; justify-content: center;"><i class="fas fa-lock mr-1"></i> Update Password</button>
            </form>
        </div>

        <!-- System Information -->
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                <i class="fas fa-info-circle" style="color: #64748b;"></i> Environment
            </h3>
            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Core Engine:</span>
                    <strong style="color: #16a34a;">FWH Zero-License v2.0</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">PHP Engine:</span>
                    <strong>PHP <?= $phpVersion ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Database:</span>
                    <strong>MySQL <?= substr($mysqlVersion, 0, 10) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Active Clients:</span>
                    <strong><?= $totalClients ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Total Hosting Accounts:</span>
                    <strong><?= $totalServices ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hostinger Account Add / Edit -->
<div id="hostingerModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; width: 500px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <h3 id="hostingerModalTitle" style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 16px;">Connect Hostinger Agency Account</h3>
        <form method="POST" action="settings.php">
            <input type="hidden" name="save_hostinger_account" value="1">
            <input type="hidden" name="acc_id" id="hAccId" value="">

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Account Label / Alias</label>
                <input type="text" name="acc_label" id="hAccLabel" required placeholder="e.g. Primary Agency Node #1" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Hostinger API Bearer Token</label>
                <input type="password" name="acc_token" id="hAccToken" required placeholder="eyJhbGciOi..." class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                <small style="color: #64748b; font-size: 11px;">Generate this token from your Hostinger API Management console.</small>
            </div>

            <div style="margin-bottom: 16px;">
                <button type="button" onclick="testModalToken()" class="btn-sm-act" style="width: 100%; justify-content: center; padding: 8px; font-size: 12.5px; background: #ecfdf5; color: #059669; border-color: #a7f3d0;">
                    <i class="fas fa-bolt mr-1"></i> Test Connection Before Saving
                </button>
                <div id="modalTestResult" style="display: none; margin-top: 10px; padding: 10px; border-radius: 8px; font-size: 12px; font-weight: 600;"></div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="set_active" id="hAccActive" value="1"> Set as Active Default for new client accounts
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('hostingerModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save Account</button>
            </div>
        </form>
    </div>
</div>

<script>
function testHostingerLive(token, label) {
    var box = document.getElementById('testResultBox');
    box.style.display = 'block';
    box.style.background = '#f8fafc';
    box.style.border = '1px solid #cbd5e1';
    box.style.color = '#334155';
    box.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Pinging Hostinger API gateway for [' + label + ']...';

    var fd = new FormData();
    fd.append('api_token', token);

    fetch('settings.php?action=test_hostinger_api', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            box.style.background = '#f0fdf4';
            box.style.border = '1px solid #bbf7d0';
            box.style.color = '#15803d';
            box.innerHTML = '<i class="fas fa-check-circle mr-2"></i> ' + data.message;
        } else {
            box.style.background = '#fef2f2';
            box.style.border = '1px solid #fecaca';
            box.style.color = '#dc2626';
            box.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> ' + data.message;
        }
    })
    .catch(err => {
        box.style.background = '#fef2f2';
        box.style.border = '1px solid #fecaca';
        box.style.color = '#dc2626';
        box.innerHTML = '<i class="fas fa-times-circle mr-2"></i> Failed to execute API test: ' + err;
    });
}

function testModalToken() {
    var token = document.getElementById('hAccToken').value;
    var resDiv = document.getElementById('modalTestResult');
    if (!token) {
        alert("Please enter a token first.");
        return;
    }
    resDiv.style.display = 'block';
    resDiv.style.background = '#f8fafc';
    resDiv.style.border = '1px solid #cbd5e1';
    resDiv.style.color = '#334155';
    resDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Testing token...';

    var fd = new FormData();
    fd.append('api_token', token);

    fetch('settings.php?action=test_hostinger_api', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            resDiv.style.background = '#f0fdf4';
            resDiv.style.border = '1px solid #bbf7d0';
            resDiv.style.color = '#15803d';
            resDiv.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Valid Token! Connected (' + (data.latency_ms || 0) + 'ms)';
        } else {
            resDiv.style.background = '#fef2f2';
            resDiv.style.border = '1px solid #fecaca';
            resDiv.style.color = '#dc2626';
            resDiv.innerHTML = '<i class="fas fa-times-circle mr-1"></i> ' + data.message;
        }
    })
    .catch(err => {
        resDiv.style.background = '#fef2f2';
        resDiv.style.border = '1px solid #fecaca';
        resDiv.style.color = '#dc2626';
        resDiv.innerHTML = 'Error: ' + err;
    });
}

function openAddHostingerModal() {
    document.getElementById('hostingerModalTitle').innerText = "Connect Hostinger Agency Account";
    document.getElementById('hAccId').value = "";
    document.getElementById('hAccLabel').value = "";
    document.getElementById('hAccToken').value = "";
    document.getElementById('hAccActive').checked = true;
    document.getElementById('modalTestResult').style.display = 'none';
    document.getElementById('hostingerModal').style.display = 'flex';
}

function openEditHostingerModal(acc) {
    document.getElementById('hostingerModalTitle').innerText = "Edit Hostinger Account: " + acc.label;
    document.getElementById('hAccId').value = acc.id;
    document.getElementById('hAccLabel').value = acc.label;
    document.getElementById('hAccToken').value = acc.api_token || "";
    document.getElementById('hAccActive').checked = false;
    document.getElementById('modalTestResult').style.display = 'none';
    document.getElementById('hostingerModal').style.display = 'flex';
}
</script>

<?php
$recentBackups = glob($backupDir . '/fwh_backup_*.sql') ?: [];
rsort($recentBackups);
$recentBackups = array_slice($recentBackups, 0, 5);
?>
<div class="panel-card" style="padding: 24px; margin-top: 24px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
        <div>
            <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a;"><i class="fas fa-database" style="color:#0284c7;"></i> 1-Click Database Backup</h3>
            <p style="margin:4px 0 0; font-size:13px; color:#64748b;">Create and download a full SQL snapshot in <code>backups_secure/</code>.</p>
        </div>
        <form method="POST" style="margin:0;">
            <input type="hidden" name="create_db_backup" value="1">
            <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:10px 18px; border-radius:8px; font-weight:700; cursor:pointer;">
                <i class="fas fa-download"></i> Create Backup Now
            </button>
        </form>
    </div>
    <?php if (!empty($recentBackups)): ?>
        <div style="border-top:1px solid #e2e8f0; padding-top:12px; display:flex; flex-direction:column; gap:8px;">
            <?php foreach ($recentBackups as $bp): $bn = basename($bp); ?>
                <div style="display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding:8px 12px; border-radius:8px; font-size:13px;">
                    <span><code><?= htmlspecialchars($bn) ?></code> (<?= round(filesize($bp)/1024, 1) ?> KB)</span>
                    <a href="settings.php?download_backup=<?= urlencode($bn) ?>" class="btn-topbar" style="font-size:12px; padding:4px 10px; text-decoration:none;"><i class="fas fa-file-download"></i> Download</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
AdminLayout::footer();
?>
