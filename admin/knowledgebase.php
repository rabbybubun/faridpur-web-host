<?php
/**
 * Faridpur Web Host - Admin Knowledgebase Manager
 * Manage Knowledgebase Categories & Articles (Bangla & English UTF-8)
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
$tab = $_GET['tab'] ?? 'articles';
if (!in_array($tab, ['articles', 'categories'])) $tab = 'articles';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];

    if ($act === 'save_category') {
        $cid = (int)($_POST['cat_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $hidden = !empty($_POST['hidden']) ? 1 : 0;
        if ($name !== '') {
            if ($cid > 0) {
                $db->prepare("UPDATE tblknowledgebasecats SET name = ?, description = ?, hidden = ? WHERE id = ?")->execute([$name, $desc, $hidden, $cid]);
                $msg = "Category updated!";
            } else {
                $db->prepare("INSERT INTO tblknowledgebasecats (parentid, name, description, hidden, catid, language) VALUES (0, ?, ?, ?, 0, '')")->execute([$name, $desc, $hidden]);
                $msg = "Category created!";
            }
        } else {
            $err = "Category name is required.";
        }
    } elseif ($act === 'delete_category') {
        $cid = (int)($_POST['cat_id'] ?? 0);
        if ($cid > 0) {
            $db->prepare("DELETE FROM tblknowledgebaselinks WHERE categoryid = ?")->execute([$cid]);
            $db->prepare("DELETE FROM tblknowledgebasecats WHERE id = ?")->execute([$cid]);
            $msg = "Category #{$cid} deleted.";
        }
    } elseif ($act === 'save_article') {
        $aid = (int)($_POST['article_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $article = trim($_POST['article'] ?? '');
        $catId = (int)($_POST['category_id'] ?? 0);
        $private = !empty($_POST['private']) ? 1 : 0;
        $order = (int)($_POST['order'] ?? 0);
        if ($title !== '' && $article !== '') {
            if ($aid > 0) {
                $db->prepare("UPDATE tblknowledgebase SET title = ?, article = ?, private = ?, `order` = ? WHERE id = ?")->execute([$title, $article, $private, $order, $aid]);
                $db->prepare("DELETE FROM tblknowledgebaselinks WHERE articleid = ?")->execute([$aid]);
                if ($catId > 0) {
                    $db->prepare("INSERT INTO tblknowledgebaselinks (categoryid, articleid) VALUES (?, ?)")->execute([$catId, $aid]);
                }
                $msg = "Article #{$aid} updated successfully!";
            } else {
                $db->prepare("INSERT INTO tblknowledgebase (title, article, views, useful, votes, private, `order`, parentid, language) VALUES (?, ?, 0, 0, 0, ?, ?, 0, '')")->execute([$title, $article, $private, $order]);
                $newId = (int)$db->lastInsertId();
                if ($catId > 0 && $newId > 0) {
                    $db->prepare("INSERT INTO tblknowledgebaselinks (categoryid, articleid) VALUES (?, ?)")->execute([$catId, $newId]);
                }
                $msg = "New Knowledgebase article #{$newId} published!";
            }
        } else {
            $err = "Article title and content are required.";
        }
    } elseif ($act === 'delete_article') {
        $aid = (int)($_POST['article_id'] ?? 0);
        if ($aid > 0) {
            $db->prepare("DELETE FROM tblknowledgebaselinks WHERE articleid = ?")->execute([$aid]);
            $db->prepare("DELETE FROM tblknowledgebase WHERE id = ?")->execute([$aid]);
            $msg = "Article #{$aid} deleted.";
        }
    }
}

$categories = $db->query("
    SELECT c.*, (SELECT COUNT(*) FROM tblknowledgebaselinks l WHERE l.categoryid = c.id) AS article_count
    FROM tblknowledgebasecats c
    ORDER BY c.id ASC
")->fetchAll();

$articles = $db->query("
    SELECT k.*,
           (SELECT l.categoryid FROM tblknowledgebaselinks l WHERE l.articleid = k.id LIMIT 1) AS category_id,
           (SELECT c.name FROM tblknowledgebaselinks l JOIN tblknowledgebasecats c ON c.id = l.categoryid WHERE l.articleid = k.id LIMIT 1) AS category_name
    FROM tblknowledgebase k
    ORDER BY k.id DESC
")->fetchAll();

AdminLayout::header("Knowledgebase Manager", "knowledgebase");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div style="background:#fee2e2; color:#b91c1c; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:20px; font-weight:800;">Knowledgebase Manager (<?= count($articles) ?> Articles)</h2>
        <p style="margin:4px 0 0; font-size:13px; color:#64748b;">Write &amp; organize help center articles in Bangla or English.</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="/index.php?rp=/knowledgebase" target="_blank" class="btn-topbar" style="text-decoration:none;"><i class="fas fa-external-link-alt"></i> View Frontend</a>
        <button type="button" onclick="openCatModal()" class="btn-topbar"><i class="fas fa-folder-plus"></i> Add Category</button>
        <button type="button" onclick="openArticleModal()" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-plus"></i> Write Article</button>
    </div>
</div>

<div style="display:flex; gap:8px; border-bottom:2px solid #e2e8f0; margin-bottom:20px;">
    <a href="knowledgebase.php?tab=articles" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $tab === 'articles' ? '#00b074' : '#64748b' ?>; border-bottom:3px solid <?= $tab === 'articles' ? '#00b074' : 'transparent' ?>;">Articles (<?= count($articles) ?>)</a>
    <a href="knowledgebase.php?tab=categories" style="padding:10px 18px; font-weight:700; text-decoration:none; color:<?= $tab === 'categories' ? '#00b074' : '#64748b' ?>; border-bottom:3px solid <?= $tab === 'categories' ? '#00b074' : 'transparent' ?>;">Categories (<?= count($categories) ?>)</a>
</div>

<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
<?php if ($tab === 'articles'): ?>
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">ID</th><th style="padding:12px 16px;">Title</th><th style="padding:12px 16px;">Category</th><th style="padding:12px 16px;">Views</th><th style="padding:12px 16px; text-align:right;">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($articles as $a): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;">#<?= (int)$a['id'] ?></td>
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($a['title']) ?></strong><?= !empty($a['private']) ? ' <span style="background:#fef3c7; color:#b45309; padding:2px 6px; border-radius:4px; font-size:11px;">Private</span>' : '' ?></td>
                <td style="padding:12px 16px;"><span style="background:#f1f5f9; padding:3px 8px; border-radius:6px; font-size:12px; font-weight:600;"><?= htmlspecialchars($a['category_name'] ?: 'Uncategorized') ?></span></td>
                <td style="padding:12px 16px;"><?= (int)$a['views'] ?></td>
                <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                    <button type="button" onclick="openArticleModal(<?= (int)$a['id'] ?>)" class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-edit"></i> Edit</button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this article?');"><input type="hidden" name="action" value="delete_article"><input type="hidden" name="article_id" value="<?= (int)$a['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">ID</th><th style="padding:12px 16px;">Category Name</th><th style="padding:12px 16px;">Description</th><th style="padding:12px 16px;">Articles</th><th style="padding:12px 16px; text-align:right;">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;">#<?= (int)$c['id'] ?></td>
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($c['name']) ?></strong><?= !empty($c['hidden']) ? ' <span style="background:#fee2e2; color:#b91c1c; padding:2px 6px; border-radius:4px; font-size:11px;">Hidden</span>' : '' ?></td>
                <td style="padding:12px 16px; color:#64748b;"><?= htmlspecialchars($c['description']) ?></td>
                <td style="padding:12px 16px;"><?= (int)$c['article_count'] ?></td>
                <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                    <button type="button" onclick="openCatModal(<?= (int)$c['id'] ?>)" class="btn-topbar" style="font-size:11.5px; padding:4px 10px;"><i class="fas fa-edit"></i> Edit</button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?');"><input type="hidden" name="action" value="delete_category"><input type="hidden" name="cat_id" value="<?= (int)$c['id'] ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:4px 8px; color:#dc2626;"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>

<!-- Article Modal -->
<div id="kbArticleModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:720px; width:100%; padding:24px; max-height:92vh; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 id="kbArtModalTitle" style="margin:0; font-size:16px; font-weight:800;">Write Knowledgebase Article</h3>
            <button type="button" onclick="document.getElementById('kbArticleModal').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="knowledgebase.php?tab=articles">
            <input type="hidden" name="action" value="save_article">
            <input type="hidden" name="article_id" id="kbArtId" value="0">
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Article Title *</label><input type="text" name="title" id="kbArtTitle" required style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="display:grid; grid-template-columns:2fr 1fr; gap:12px; margin-bottom:12px;">
                <div><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Category</label><select name="category_id" id="kbArtCat" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px;"><option value="0">-- Uncategorized --</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select></div>
                <div><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Sort Order</label><input type="number" name="order" id="kbArtOrder" value="0" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            </div>
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Article Content (HTML / Text) *</label><textarea name="article" id="kbArtBody" required rows="11" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; font-family:inherit; line-height:1.6;"></textarea></div>
            <div style="margin-bottom:16px;"><label style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600;"><input type="checkbox" name="private" id="kbArtPriv" value="1"> Private (Logged-in clients only)</label></div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('kbArticleModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 18px; border-radius:8px; font-weight:700; cursor:pointer;">Publish / Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Category Modal -->
<div id="kbCatModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:460px; width:100%; padding:24px;">
        <h3 id="kbCatModalTitle" style="margin:0 0 14px; font-size:16px; font-weight:800;">Add Category</h3>
        <form method="POST" action="knowledgebase.php?tab=categories">
            <input type="hidden" name="action" value="save_category">
            <input type="hidden" name="cat_id" id="kbCatId" value="0">
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Category Name *</label><input type="text" name="name" id="kbCatName" required style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Description</label><textarea name="description" id="kbCatDesc" rows="3" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></textarea></div>
            <div style="margin-bottom:16px;"><label style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600;"><input type="checkbox" name="hidden" id="kbCatHidden" value="1"> Hidden</label></div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('kbCatModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#00b074; color:#fff; border:none; padding:9px 18px; border-radius:8px; font-weight:700; cursor:pointer;">Save Category</button>
            </div>
        </form>
    </div>
</div>

<?php
$kbArticlesMap = [];
foreach ($articles as $a) {
    $kbArticlesMap[(int)$a['id']] = [
        'id' => (int)$a['id'],
        'title' => (string)$a['title'],
        'article' => (string)$a['article'],
        'category_id' => (int)$a['category_id'],
        'private' => (int)$a['private'],
        'order' => (int)$a['order'],
    ];
}
$kbCatsMap = [];
foreach ($categories as $c) {
    $kbCatsMap[(int)$c['id']] = [
        'id' => (int)$c['id'],
        'name' => (string)$c['name'],
        'description' => (string)$c['description'],
        'hidden' => (int)$c['hidden'],
    ];
}
?>
<script>
var kbArticlesMap = <?= json_encode($kbArticlesMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
var kbCatsMap = <?= json_encode($kbCatsMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

function openArticleModal(id) {
    var a = (id && kbArticlesMap[id]) ? kbArticlesMap[id] : null;
    document.getElementById('kbArtId').value = a ? a.id : 0;
    document.getElementById('kbArtModalTitle').innerText = a ? ('Edit Article #' + a.id) : 'Write Knowledgebase Article';
    document.getElementById('kbArtTitle').value = a ? a.title : '';
    document.getElementById('kbArtBody').value = a ? a.article : '';
    document.getElementById('kbArtCat').value = a ? (a.category_id || 0) : 0;
    document.getElementById('kbArtOrder').value = a ? (a.order || 0) : 0;
    document.getElementById('kbArtPriv').checked = !!(a && a.private);
    document.getElementById('kbArticleModal').style.display = 'flex';
}
function openCatModal(id) {
    var c = (id && kbCatsMap[id]) ? kbCatsMap[id] : null;
    document.getElementById('kbCatId').value = c ? c.id : 0;
    document.getElementById('kbCatModalTitle').innerText = c ? ('Edit Category #' + c.id) : 'Add Category';
    document.getElementById('kbCatName').value = c ? c.name : '';
    document.getElementById('kbCatDesc').value = c ? (c.description || '') : '';
    document.getElementById('kbCatHidden').checked = !!(c && c.hidden);
    document.getElementById('kbCatModal').style.display = 'flex';
}
</script>
<?php AdminLayout::footer(); ?>
