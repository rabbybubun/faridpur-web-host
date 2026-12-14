<?php
/**
 * Faridpur Web Host - Admin Contact Form Messages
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

try {
    $db->exec("
        CREATE TABLE IF NOT EXISTS `fwh_contact_messages` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `email` VARCHAR(255) NOT NULL,
            `subject` VARCHAR(500) NOT NULL DEFAULT '',
            `message` TEXT NOT NULL,
            `ip_address` VARCHAR(64) NOT NULL DEFAULT '',
            `status` VARCHAR(32) NOT NULL DEFAULT 'New',
            `admin_reply` TEXT NULL,
            `replied_at` DATETIME NULL,
            `created_at` DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (\Throwable $e) {}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    $id = (int)($_POST['msg_id'] ?? 0);

    if ($act === 'reply_contact' && $id > 0) {
        $replyText = trim($_POST['reply_text'] ?? '');
        $row = $db->prepare("SELECT * FROM fwh_contact_messages WHERE id = ? LIMIT 1");
        $row->execute([$id]);
        $cm = $row->fetch();
        if ($cm && $replyText !== '') {
            $subj = "Re: " . ($cm['subject'] ?: 'Your Inquiry - Faridpur Web Host');
            $body = "<p>Hello " . htmlspecialchars($cm['name']) . ",</p><p>" . nl2br(htmlspecialchars($replyText)) . "</p>";
            $sent = Mailer::send(0, $cm['email'], $subj, $body, 'Contact Reply');
            $db->prepare("UPDATE fwh_contact_messages SET status = 'Replied', admin_reply = ?, replied_at = NOW() WHERE id = ?")
               ->execute([$replyText, $id]);
            $msg = $sent ? "Reply sent to {$cm['email']} and saved!" : "Reply saved (email delivery failed).";
        }
    } elseif ($act === 'mark_read' && $id > 0) {
        $db->prepare("UPDATE fwh_contact_messages SET status = 'Read' WHERE id = ? AND status = 'New'")->execute([$id]);
        $msg = "Message #{$id} marked as Read.";
    } elseif ($act === 'delete_contact' && $id > 0) {
        $db->prepare("DELETE FROM fwh_contact_messages WHERE id = ?")->execute([$id]);
        $msg = "Message #{$id} deleted.";
    }
}

$messages = $db->query("SELECT * FROM fwh_contact_messages ORDER BY id DESC LIMIT 200")->fetchAll();

AdminLayout::header("Contact Messages", "contact_messages");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div style="background:#fee2e2; color:#b91c1c; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:20px; font-weight:800;">Contact Form Messages (<?= count($messages) ?>)</h2>
        <p style="margin:4px 0 0; font-size:13px; color:#64748b;">All inquiries submitted from <code>/contact.php</code>.</p>
    </div>
    <a href="/contact.php" target="_blank" class="btn-topbar" style="text-decoration:none;"><i class="fas fa-external-link-alt"></i> Open Contact Page</a>
</div>

<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;">
                <th style="padding:12px 16px;">Date</th>
                <th style="padding:12px 16px;">Sender</th>
                <th style="padding:12px 16px;">Subject &amp; Message</th>
                <th style="padding:12px 16px;">Status</th>
                <th style="padding:12px 16px; text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($messages)): ?>
                <tr><td colspan="5" style="text-align:center; padding:36px; color:#64748b;">No contact form messages yet.</td></tr>
            <?php else: foreach ($messages as $m): ?>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:12px 16px; white-space:nowrap; color:#64748b;"><?= htmlspecialchars($m['created_at']) ?></td>
                    <td style="padding:12px 16px;">
                        <strong><?= htmlspecialchars($m['name']) ?></strong>
                        <div style="font-size:12px; color:#64748b;"><?= htmlspecialchars($m['email']) ?></div>
                        <div style="font-size:11px; color:#94a3b8;"><?= htmlspecialchars($m['ip_address']) ?></div>
                    </td>
                    <td style="padding:12px 16px; max-width:340px;">
                        <strong><?= htmlspecialchars($m['subject']) ?></strong>
                        <div style="font-size:12px; color:#475569; margin-top:2px;"><?= htmlspecialchars(mb_strimwidth($m['message'], 0, 120, '...')) ?></div>
                    </td>
                    <td style="padding:12px 16px;">
                        <span style="padding:3px 9px; border-radius:10px; font-size:11.5px; font-weight:700; background:<?= $m['status'] === 'Replied' ? '#dcfce7' : ($m['status'] === 'New' ? '#e0f2fe' : '#f1f5f9') ?>; color:<?= $m['status'] === 'Replied' ? '#15803d' : ($m['status'] === 'New' ? '#0284c7' : '#475569') ?>;">
                            <?= htmlspecialchars($m['status']) ?>
                        </span>
                    </td>
                    <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                        <button type="button" onclick='openContactModal(<?= json_encode($m) ?>)' class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-eye"></i> View / Reply</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?');"><input type="hidden" name="action" value="delete_contact"><input type="hidden" name="msg_id" value="<?= (int)$m['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<div id="contactModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:580px; width:100%; padding:24px; max-height:92vh; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h3 id="cmSubject" style="margin:0; font-size:16px; font-weight:800;"></h3>
            <button type="button" onclick="document.getElementById('contactModal').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
        </div>
        <div style="font-size:12.5px; color:#64748b; margin-bottom:12px;" id="cmMeta"></div>
        <div id="cmBody" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px; font-size:13.5px; white-space:pre-wrap; margin-bottom:16px;"></div>
        <form method="POST">
            <input type="hidden" name="action" value="reply_contact">
            <input type="hidden" name="msg_id" id="cmId" value="0">
            <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Send Email Reply</label>
            <textarea name="reply_text" id="cmReply" rows="5" required placeholder="Write your reply..." style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; margin-bottom:12px;"></textarea>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('contactModal').style.display='none'" class="btn-topbar">Close</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-paper-plane"></i> Send Reply</button>
            </div>
        </form>
    </div>
</div>
<script>
function openContactModal(m) {
    document.getElementById('cmId').value = m.id;
    document.getElementById('cmSubject').innerText = m.subject || 'Contact Inquiry';
    document.getElementById('cmMeta').innerText = m.name + ' <' + m.email + '> | ' + m.created_at;
    document.getElementById('cmBody').innerText = m.message;
    document.getElementById('cmReply').value = m.admin_reply || '';
    document.getElementById('contactModal').style.display = 'flex';
}
</script>
<?php AdminLayout::footer(); ?>
