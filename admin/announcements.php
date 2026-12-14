<?php
/**
 * Faridpur Web Host - Announcements Manager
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
$msgType = 'success';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_announcement'])) {
    $delId = (int)($_POST['ann_id'] ?? 0);
    if ($delId > 0) {
        $db->prepare("DELETE FROM tblannouncements WHERE id = ?")->execute([$delId]);
        $msg = "Announcement #{$delId} deleted.";
    }
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_announcement'])) {
    $annId     = (int)($_POST['ann_id'] ?? 0);
    $title     = trim($_POST['title'] ?? '');
    $body      = trim($_POST['announcement'] ?? '');
    $published = isset($_POST['published']) ? 1 : 0;
    $annDate   = trim($_POST['ann_date'] ?? date('Y-m-d H:i:s'));

    if (!empty($title) && !empty($body)) {
        if ($annId > 0) {
            $db->prepare("UPDATE tblannouncements SET title = ?, announcement = ?, published = ?, date = ?, updated_at = NOW() WHERE id = ?")
               ->execute([$title, $body, $published, $annDate, $annId]);
            $msg = "Announcement #{$annId} updated.";
        } else {
            $db->prepare("INSERT INTO tblannouncements (title, announcement, published, date, language, parentid, created_at, updated_at) VALUES (?, ?, ?, ?, '', 0, NOW(), NOW())")
               ->execute([$title, $body, $published, $annDate]);
            $msg = "New announcement created!";
        }
    } else {
        $msg = "Title and body are required.";
        $msgType = 'error';
    }
}

// Toggle Publish
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_publish'])) {
    $togId = (int)($_POST['ann_id'] ?? 0);
    if ($togId > 0) {
        $db->prepare("UPDATE tblannouncements SET published = IF(published=1,0,1), updated_at = NOW() WHERE id = ?")->execute([$togId]);
        $msg = "Announcement #{$togId} publish status toggled.";
    }
}

// Load edit record if editing
$editAnn = null;
if (isset($_GET['edit']) && (int)$_GET['edit'] > 0) {
    $eStmt = $db->prepare("SELECT * FROM tblannouncements WHERE id = ?");
    $eStmt->execute([(int)$_GET['edit']]);
    $editAnn = $eStmt->fetch(PDO::FETCH_ASSOC);
}

// Load all announcements
$announcements = $db->query("SELECT * FROM tblannouncements ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);

AdminLayout::header("Announcements", "system_settings");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">📢 Announcements Manager</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Total <?= count($announcements) ?> announcements &middot; <a href="system_settings.php" style="color:#1b5eaf; text-decoration:none;">&larr; Back to System Settings</a></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <button type="button" onclick="document.getElementById('annFormBox').style.display='block'; document.getElementById('annFormBox').scrollIntoView({behavior:'smooth'})" class="btn-primary-admin">
            <i class="fas fa-plus-circle"></i> New Announcement
        </button>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: <?= $msgType === 'error' ? '#fef2f2' : '#f0fdf4' ?>; border: 1px solid <?= $msgType === 'error' ? '#fecaca' : '#bbf7d0' ?>; color: <?= $msgType === 'error' ? '#dc2626' : '#16a34a' ?>; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px;">
        <i class="fas <?= $msgType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div id="annFormBox" style="display: <?= $editAnn ? 'block' : 'none' ?>; background: #ffffff; border: 1.5px solid #1b5eaf; border-radius: 14px; padding: 25px; margin-bottom: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.06);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
            <i class="fas fa-bullhorn" style="color: #1b5eaf;"></i>
            <?= $editAnn ? 'Edit Announcement #' . $editAnn['id'] : 'Create New Announcement' ?>
        </h3>
        <button type="button" onclick="document.getElementById('annFormBox').style.display='none'" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">&times;</button>
    </div>
    <form method="POST" action="announcements.php">
        <input type="hidden" name="save_announcement" value="1">
        <input type="hidden" name="ann_id" value="<?= $editAnn ? (int)$editAnn['id'] : 0 ?>">

        <div style="display: grid; grid-template-columns: 1fr 220px; gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Title *</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($editAnn['title'] ?? '') ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Date</label>
                <input type="datetime-local" name="ann_date" value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($editAnn['date'] ?? 'now'))) ?>" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Announcement Body *</label>
            <textarea name="announcement" required rows="8" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box; font-family: inherit; line-height: 1.6;"><?= htmlspecialchars($editAnn['announcement'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; align-items: center; gap: 20px;">
            <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; color: #475569; cursor: pointer;">
                <input type="checkbox" name="published" value="1" <?= (!$editAnn || ($editAnn['published'] ?? 0)) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: #16a34a;">
                Published (visible on frontend)
            </label>
            <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> <?= $editAnn ? 'Update' : 'Create' ?> Announcement</button>
        </div>
    </form>
</div>

<!-- Announcements Table -->
<div class="panel-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Status</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($announcements)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
                        No announcements yet. Create one above!
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($announcements as $a): ?>
                    <tr>
                        <td><strong>#<?= $a['id'] ?></strong></td>
                        <td>
                            <strong style="font-size: 14px; color: #0f172a;"><?= htmlspecialchars($a['title']) ?></strong>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 3px; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= htmlspecialchars(mb_substr(strip_tags($a['announcement']), 0, 100)) ?>...
                            </div>
                        </td>
                        <td style="font-size: 13px; color: #475569; white-space: nowrap;">
                            <?= date('d M Y, h:i A', strtotime($a['date'])) ?>
                        </td>
                        <td>
                            <?php if ($a['published']): ?>
                                <span class="badge-status badge-active">Published</span>
                            <?php else: ?>
                                <span class="badge-status badge-inactive" style="background:#fef2f2; color:#dc2626;">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                <a href="announcements.php?edit=<?= $a['id'] ?>" class="btn-sm-act" title="Edit" style="font-weight:700;">
                                    <i class="fas fa-edit" style="color:#1b5eaf;"></i> Edit
                                </a>
                                <form method="POST" action="" style="margin:0;" onsubmit="return confirm('Toggle publish status?')">
                                    <input type="hidden" name="toggle_publish" value="1">
                                    <input type="hidden" name="ann_id" value="<?= $a['id'] ?>">
                                    <button type="submit" class="btn-sm-act" title="Toggle Publish" style="cursor:pointer; color: <?= $a['published'] ? '#d97706' : '#16a34a' ?>;">
                                        <i class="fas <?= $a['published'] ? 'fa-eye-slash' : 'fa-eye' ?>"></i> <?= $a['published'] ? 'Unpublish' : 'Publish' ?>
                                    </button>
                                </form>
                                <form method="POST" action="" style="margin:0;" onsubmit="return confirm('Delete this announcement permanently?')">
                                    <input type="hidden" name="delete_announcement" value="1">
                                    <input type="hidden" name="ann_id" value="<?= $a['id'] ?>">
                                    <button type="submit" class="btn-sm-act" title="Delete" style="cursor:pointer; color: #dc2626;">
                                        <i class="fas fa-trash-alt"></i> Delete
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

<?php AdminLayout::footer(); ?>
