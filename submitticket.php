<?php
/**
 * Faridpur Web Host - Standalone Support Ticket Creation
 */

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';
require_once __DIR__ . '/custom_core/Layout.php';

use CustomCore\Auth;
use CustomCore\Layout;
use CustomCore\Database;

Auth::initSession();

if (!Auth::isUserLoggedIn()) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$clientId = Auth::getCurrentClientId();
$client = Auth::getCurrentClient();
$db = Database::connect();
$error = '';

$departments = $db->query("SELECT id, name, description FROM tblticketdepartments WHERE hidden = 0 ORDER BY `order` ASC")->fetchAll();
if (empty($departments)) {
    $departments = [
        ['id' => 1, 'name' => 'Technical Support', 'description' => 'Server & Hosting assistance'],
        ['id' => 2, 'name' => 'Billing & Accounts', 'description' => 'Invoices & Payments'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptId = (int)($_POST['dept_id'] ?? 1);
    $subject = trim($_POST['subject'] ?? '');
    $urgency = trim($_POST['urgency'] ?? 'Medium');
    $message = trim($_POST['message'] ?? '');

    if (empty($subject) || empty($message)) {
        $error = 'Please enter both subject and message.';
    } else {
        // Generate unique ticket number (e.g. 6-digit TID)
        $tid = rand(100000, 999999);
        $clientName = trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? ''));

        $stmt = $db->prepare("
            INSERT INTO tbltickets (tid, did, userid, name, email, title, message, status, urgency, date, lastreply)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Open', ?, NOW(), NOW())
        ");
        $stmt->execute([$tid, $deptId, $clientId, $clientName, $client['email'], $subject, $message, $urgency]);
        $ticketId = $db->lastInsertId();

        header("Location: /clientarea.php?action=tickets&created=1");
        exit;
    }
}

Layout::header("Submit Support Ticket", "tickets");
?>

<div style="max-width: 760px; margin: 40px auto; padding: 0 20px;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 35px; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
        <div style="margin-bottom: 25px;">
            <a href="/clientarea.php?action=tickets" style="font-size: 13.5px; color: #1b5eaf; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Back to Tickets
            </a>
            <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 12px 0 6px 0;">Open a Support Ticket</h1>
            <p style="font-size: 13.5px; color: #64748b; margin: 0;">Our 24/7 senior server engineers will assist you immediately</p>
        </div>

        <?php if (!empty($error)): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <style>@media (max-width: 640px) { .ticket-form-grid { grid-template-columns: 1fr !important; gap: 14px !important; } }</style>
        <div class="ticket-form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Department</label>
                    <select name="dept_id" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Urgency / Priority</label>
                    <select name="urgency" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High (Urgent)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Subject *</label>
                <input type="text" name="subject" required placeholder="Brief summary of your inquiry (e.g. cPanel login issue, DNS question)" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Message / Technical Details *</label>
                <textarea name="message" rows="6" required placeholder="Please describe your issue with relevant domain names, error messages or steps to reproduce..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>

            <button type="submit" class="btn-fwh-primary" style="padding: 12px 24px; font-size: 14.5px;">
                <i class="fas fa-paper-plane"></i> Submit Ticket
            </button>
        </form>
    </div>
</div>

<?php Layout::footer(); ?>
