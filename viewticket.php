<?php
/**
 * Faridpur Web Host - Standalone Ticket Thread Viewer & Reply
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

$ticketId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$ticketId) {
    die("Invalid Ticket ID.");
}

$clientId = Auth::getCurrentClientId();
$isAdmin = Auth::isAdminLoggedIn();

if (!$clientId && !$isAdmin) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$ticket = Billing::getTicketDetails($ticketId, $isAdmin ? null : $clientId);
if (!$ticket) {
    die("Ticket not found or access denied.");
}

$client = Auth::getCurrentClient();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $replyMsg = trim($_POST['reply_message'] ?? '');
    if (empty($replyMsg)) {
        $error = 'Reply message cannot be empty.';
    } else {
        $db = Database::connect();
        $senderName = $isAdmin ? 'Support Staff' : trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? ''));
        $senderEmail = $isAdmin ? 'support@faridpurwebhost.com' : ($client['email'] ?? '');
        $adminId = $isAdmin ? (int)$_SESSION['fwh_admin_id'] : 0;

        $rStmt = $db->prepare("
            INSERT INTO tblticketreplies (tid, userid, name, email, date, message, admin)
            VALUES (?, ?, ?, ?, NOW(), ?, ?)
        ");
        $rStmt->execute([$ticketId, $isAdmin ? 0 : $clientId, $senderName, $senderEmail, $replyMsg, $isAdmin ? $senderName : '']);

        // Update ticket lastreply and status
        $newStatus = $isAdmin ? 'Answered' : 'Customer-Reply';
        $db->prepare("UPDATE tbltickets SET status = ?, lastreply = NOW() WHERE id = ?")->execute([$newStatus, $ticketId]);

        header("Location: /viewticket.php?id={$ticketId}&replied=1");
        exit;
    }
}

Layout::header("Ticket #{$ticket['tid']}: {$ticket['title']}", "tickets");
?>

<div style="max-width: 860px; margin: 40px auto; padding: 0 20px;">
    <div style="margin-bottom: 20px;">
        <a href="/clientarea.php?action=tickets" class="btn-fwh-outline" style="font-size: 13.5px;">
            <i class="fas fa-arrow-left"></i> Back to Tickets
        </a>
    </div>

    <!-- Ticket Summary Card -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px;">
            <div>
                <div style="font-size: 12.5px; color: #64748b; font-weight: 600; text-transform: uppercase;">
                    <?= htmlspecialchars($ticket['dept_name'] ?? 'Support') ?> &bull; Ticket #<?= htmlspecialchars($ticket['tid'] ?? $ticket['id']) ?>
                </div>
                <h1 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 6px 0 0 0;">
                    <?= htmlspecialchars($ticket['title']) ?>
                </h1>
            </div>
            <div>
                <span class="badge-status badge-<?= strtolower($ticket['status']) ?>" style="font-size: 13px; padding: 5px 14px;">
                    <?= htmlspecialchars($ticket['status']) ?>
                </span>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['replied'])): ?>
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> Your reply was posted successfully.
        </div>
    <?php endif; ?>

    <!-- Main Message -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
        <div style="display: flex; justify-content: space-between; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px;">
            <div>
                <strong style="color: #0f172a;"><?= htmlspecialchars($ticket['name']) ?></strong>
                <span style="color: #64748b;">(<?= htmlspecialchars($ticket['email']) ?>)</span>
            </div>
            <div style="color: #94a3b8;"><?= htmlspecialchars($ticket['date']) ?></div>
        </div>
        <div style="font-size: 14.5px; line-height: 1.7; color: #334155;">
            <?= nl2br(htmlspecialchars($ticket['message'])) ?>
        </div>
    </div>

    <!-- Replies -->
    <?php if (!empty($ticket['replies'])): ?>
        <?php foreach ($ticket['replies'] as $reply):
            $isStaff = !empty($reply['admin']);
        ?>
            <div style="background: <?= $isStaff ? '#eff6ff' : '#ffffff' ?>; border: 1px solid <?= $isStaff ? '#bfdbfe' : '#e2e8f0' ?>; border-radius: 14px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid <?= $isStaff ? '#dbeafe' : '#f1f5f9' ?>; font-size: 13px;">
                    <div>
                        <strong style="color: <?= $isStaff ? '#1b5eaf' : '#0f172a' ?>;">
                            <?= $isStaff ? '<i class="fas fa-shield-alt"></i> ' : '' ?><?= htmlspecialchars($reply['name'] ?: ($isStaff ? 'Support Engineer' : 'Client')) ?>
                        </strong>
                        <?php if ($isStaff): ?>
                            <span style="background: #1b5eaf; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; margin-left: 6px;">Staff</span>
                        <?php endif; ?>
                    </div>
                    <div style="color: #94a3b8;"><?= htmlspecialchars($reply['date']) ?></div>
                </div>
                <div style="font-size: 14.5px; line-height: 1.7; color: #334155;">
                    <?= nl2br(htmlspecialchars($reply['message'])) ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Reply Box -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
        <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 14px 0; color: #0f172a;">
            <i class="fas fa-reply"></i> Post a Reply
        </h3>
        <form method="POST" action="">
            <textarea name="reply_message" rows="5" required placeholder="Type your message here..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box; font-family: inherit; margin-bottom: 14px;"></textarea>
            <button type="submit" class="btn-fwh-primary" style="padding: 10px 20px; font-size: 14px;">
                <i class="fas fa-paper-plane"></i> Submit Reply
            </button>
        </form>
    </div>

</div>

<?php Layout::footer(); ?>
