<?php
/**
 * Faridpur Web Host - Admin Email Template Management Suite
 * Manage WHMCS email templates, edit subject/body, preview, and send test emails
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
$action = $_GET['action'] ?? 'list';
$tplId = (int)($_GET['id'] ?? 0);

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'save_template') {
        $id = (int)$_POST['template_id'];
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $disabled = isset($_POST['disabled']) ? 1 : 0;

        if ($id > 0 && !empty($subject) && !empty($message)) {
            $db->prepare("UPDATE tblemailtemplates SET subject = ?, message = ?, disabled = ? WHERE id = ?")
               ->execute([$subject, $message, $disabled, $id]);
            $msg = "Email template updated successfully!";
        } else {
            $err = "Subject and message body cannot be empty.";
        }
    } elseif ($act === 'send_test_email') {
        $id = (int)$_POST['template_id'];
        $targetEmail = trim($_POST['test_email'] ?? '');

        $tpl = $db->query("SELECT * FROM tblemailtemplates WHERE id = {$id} LIMIT 1")->fetch();
        if ($tpl && !empty($targetEmail)) {
            $sampleVars = [
                'client_name' => 'Demo Administrator',
                'client_email' => $targetEmail,
                'company_name' => 'Faridpur Web Host',
                'company_domain' => 'https://faridpurwebhost.com',
                'whmcs_url' => 'https://faridpurwebhost.com/',
                'invoice_id' => '20261001',
                'invoice_total' => '1,650.00',
                'service_domain' => 'example-preview.com',
                'otp_code' => '849201',
            ];

            $subject = $tpl['subject'];
            $body = $tpl['message'];
            foreach ($sampleVars as $k => $v) {
                $subject = str_replace('{$' . $k . '}', $v, $subject);
                $body = str_replace('{$' . $k . '}', $v, $body);
            }

            $sent = Mailer::send(0, $targetEmail, "[TEST PREVIEW] " . $subject, $body, $tpl['name']);
            if ($sent) {
                $msg = "Test email triggered and sent to {$targetEmail} successfully!";
            } else {
                $err = "Server failed to deliver email to {$targetEmail}.";
            }
        } else {
            $err = "Invalid template or recipient email.";
        }
    }
}

// Edit Single Template View
if ($action === 'edit' && $tplId > 0) {
    $tpl = $db->query("SELECT * FROM tblemailtemplates WHERE id = {$tplId} LIMIT 1")->fetch();
    if (!$tpl) {
        header("Location: emailtemplates.php");
        exit;
    }

    AdminLayout::header("Edit Email Template: " . htmlspecialchars($tpl['name']), "emailtemplates");
    ?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <a href="emailtemplates.php" style="color: #1b5eaf; font-size: 13.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                <i class="fas fa-arrow-left"></i> Back to Templates
            </a>
            <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0;">
                <?= htmlspecialchars($tpl['name']) ?>
                <span style="font-size: 12px; font-weight: 700; background: #e0f2fe; color: #0284c7; padding: 3px 8px; border-radius: 6px; margin-left: 8px;">
                    <?= strtoupper($tpl['type']) ?>
                </span>
            </h1>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Left: Edit Form -->
        <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save_template">
                <input type="hidden" name="template_id" value="<?= $tpl['id'] ?>">

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Email Subject *</label>
                    <input type="text" name="subject" value="<?= htmlspecialchars($tpl['subject']) ?>" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Email Body (HTML Supported) *</label>
                    <textarea name="message" rows="18" required style="width: 100%; padding: 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: monospace; font-size: 13px; line-height: 1.5; box-sizing: border-box;"><?= htmlspecialchars($tpl['message']) ?></textarea>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #475569; cursor: pointer;">
                        <input type="checkbox" name="disabled" value="1" <?= !empty($tpl['disabled']) ? 'checked' : '' ?>>
                        Disable this email notification
                    </label>

                    <button type="submit" class="btn-primary-admin" style="padding: 10px 24px; font-size: 13.5px;">
                        <i class="fas fa-save"></i> Save Template
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Test Sender & Variables Reference -->
        <div>
            <!-- Test Sender Card -->
            <div class="panel-card" style="background: #ffffff; border: 1.5px solid #00b074; border-radius: 14px; padding: 22px; margin-bottom: 24px;">
                <h3 style="font-size: 15px; font-weight: 800; color: #065f46; margin: 0 0 10px 0;">
                    <i class="fas fa-paper-plane"></i> Send Live Test Email
                </h3>
                <p style="font-size: 12.5px; color: #64748b; margin-bottom: 14px;">
                    Verify formatting and live delivery to your inbox.
                </p>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="send_test_email">
                    <input type="hidden" name="template_id" value="<?= $tpl['id'] ?>">
                    <div style="margin-bottom: 12px;">
                        <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Recipient Email Address</label>
                        <input type="email" name="test_email" required value="<?= htmlspecialchars($_SESSION['fwh_admin_email'] ?? 'contact@faridpurwebhost.com') ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                    </div>
                    <button type="submit" class="btn-primary-admin" style="background: #00b074; width: 100%; font-size: 13px;">
                        <i class="fas fa-envelope"></i> Send Test Now
                    </button>
                </form>
            </div>

            <!-- Merge Tags Reference -->
            <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px;">
                <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">
                    <i class="fas fa-code"></i> Available Merge Tags
                </h3>
                <div style="font-size: 12px; color: #475569; line-height: 1.8;">
                    <code>{$client_name}</code> - Client Full Name<br>
                    <code>{$client_email}</code> - Client Email<br>
                    <code>{$company_name}</code> - Faridpur Web Host<br>
                    <code>{$company_domain}</code> - Main Website URL<br>
                    <code>{$whmcs_url}</code> - Client Portal Link<br>
                    <code>{$invoice_id}</code> - Invoice Number<br>
                    <code>{$invoice_total}</code> - Invoice Total Amount<br>
                    <code>{$service_domain}</code> - Package Domain Name<br>
                    <code>{$otp_code}</code> - 6-Digit 2FA Code
                </div>
            </div>
        </div>
    </div>
    <?php
    AdminLayout::footer();
    exit;
}

// List Templates View
$typeFilter = trim($_GET['type'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "SELECT id, type, name, subject, disabled FROM tblemailtemplates WHERE 1=1";
$params = [];

if (!empty($typeFilter)) {
    $sql .= " AND type = ?";
    $params[] = $typeFilter;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR subject LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term;
    $params[] = $term;
}

$sql .= " ORDER BY type ASC, name ASC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$templates = $stmt->fetchAll();

$allTypes = $db->query("SELECT DISTINCT type FROM tblemailtemplates ORDER BY type ASC")->fetchAll(PDO::FETCH_COLUMN);

AdminLayout::header("Email Templates", "emailtemplates");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Email Templates Management</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Customize automated email messages sent to clients for invoicing, services, domains, and security.</p>
    </div>

    <form method="GET" action="" style="display: flex; gap: 8px;">
        <select name="type" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff;">
            <option value="">All Categories (<?= count($templates) ?>)</option>
            <?php foreach ($allTypes as $t): ?>
                <option value="<?= $t ?>" <?= $typeFilter === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search templates..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 200px;">
        <button type="submit" class="btn-topbar"><i class="fas fa-search"></i></button>
        <?php if (!empty($search) || !empty($typeFilter)): ?>
            <a href="emailtemplates.php" class="btn-topbar">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden;">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">Category</th>
                <th style="padding: 14px 16px;">Template Name</th>
                <th style="padding: 14px 16px;">Email Subject</th>
                <th style="padding: 14px 16px; text-align: center;">Status</th>
                <th style="padding: 14px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($templates as $t): ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 14px 16px;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 3px 8px; border-radius: 6px; background: #f1f5f9; color: #475569;">
                            <?= htmlspecialchars($t['type']) ?>
                        </span>
                    </td>
                    <td style="padding: 14px 16px;">
                        <a href="emailtemplates.php?action=edit&id=<?= $t['id'] ?>" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                            <?= htmlspecialchars($t['name']) ?>
                        </a>
                    </td>
                    <td style="padding: 14px 16px; color: #475569;">
                        <?= htmlspecialchars($t['subject']) ?>
                    </td>
                    <td style="padding: 14px 16px; text-align: center;">
                        <span style="font-size: 11px; font-weight: 700; color: <?= empty($t['disabled']) ? '#16a34a' : '#94a3b8' ?>;">
                            <?= empty($t['disabled']) ? 'Active' : 'Disabled' ?>
                        </span>
                    </td>
                    <td style="padding: 14px 16px; text-align: right;">
                        <a href="emailtemplates.php?action=edit&id=<?= $t['id'] ?>" class="btn-sm-act">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php AdminLayout::footer(); ?>
