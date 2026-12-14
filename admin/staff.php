<?php
/**
 * Faridpur Web Host - Admin Staff & Role Permissions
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'create_admin') {
        $user = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $fn = trim($_POST['firstname'] ?? '');
        $ln = trim($_POST['lastname'] ?? '');
        $roleId = (int)($_POST['roleid'] ?? 1);
        $pass = trim($_POST['password'] ?? '');
        if ($user && $email && strlen($pass) >= 6) {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $db->prepare("INSERT INTO tbladmins (roleid, username, password, passwordhash, firstname, lastname, email, template, language, disabled, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'blend', 'english', 0, NOW(), NOW())")
               ->execute([$roleId, $user, $hash, $hash, $fn, $ln, $email]);
            $msg = "Admin user '{$user}' created successfully!";
        } else {
            $err = "Username, email, and password (min 6 chars) are required.";
        }
    } elseif ($act === 'toggle_admin') {
        $aid = (int)($_POST['admin_id'] ?? 0);
        $dis = (int)($_POST['disabled'] ?? 0);
        if ($aid > 0) {
            $db->prepare("UPDATE tbladmins SET disabled = ?, updated_at = NOW() WHERE id = ?")->execute([$dis, $aid]);
            $msg = "Admin #{$aid} status updated.";
        }
    } elseif ($act === 'reset_pass') {
        $aid = (int)($_POST['admin_id'] ?? 0);
        $pass = trim($_POST['new_password'] ?? '');
        if ($aid > 0 && strlen($pass) >= 6) {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $db->prepare("UPDATE tbladmins SET password = ?, passwordhash = ?, updated_at = NOW() WHERE id = ?")->execute([$hash, $hash, $aid]);
            $msg = "Password updated for Admin #{$aid}.";
        } else {
            $err = "Password must be at least 6 characters.";
        }
    }
}

$admins = $db->query("SELECT a.*, r.name AS role_name FROM tbladmins a LEFT JOIN tbladminroles r ON r.id = a.roleid ORDER BY a.id ASC")->fetchAll();
$roles = $db->query("SELECT id, name FROM tbladminroles ORDER BY id ASC")->fetchAll();

AdminLayout::header("Staff & Permissions", "staff");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div style="background:#fee2e2; color:#b91c1c; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:20px; font-weight:800;">Admin Staff &amp; Roles (<?= count($admins) ?>)</h2>
        <p style="margin:4px 0 0; font-size:13px; color:#64748b;">Manage staff logins, roles, and access status.</p>
    </div>
    <button type="button" onclick="document.getElementById('addStaffModal').style.display='flex'" style="background:#0284c7; color:#fff; border:none; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-user-shield"></i> Add Staff</button>
</div>

<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Username</th><th style="padding:12px 16px;">Name &amp; Email</th><th style="padding:12px 16px;">Role</th><th style="padding:12px 16px;">Status</th><th style="padding:12px 16px; text-align:right;">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($admins as $a): ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($a['username']) ?></strong></td>
                <td style="padding:12px 16px;"><?= htmlspecialchars(trim($a['firstname'] . ' ' . $a['lastname'])) ?><div style="font-size:11.5px; color:#64748b;"><?= htmlspecialchars($a['email']) ?></div></td>
                <td style="padding:12px 16px;"><span style="background:#f1f5f9; padding:3px 8px; border-radius:6px; font-weight:700; font-size:11.5px;"><?= htmlspecialchars($a['role_name'] ?: 'Administrator') ?></span></td>
                <td style="padding:12px 16px;"><span style="font-weight:700; color:<?= empty($a['disabled']) ? '#16a34a' : '#dc2626' ?>;"><?= empty($a['disabled']) ? 'Active' : 'Disabled' ?></span></td>
                <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                    <button type="button" onclick='openStaffPass(<?= (int)$a["id"] ?>, <?= json_encode($a["username"]) ?>)' class="btn-topbar" style="font-size:11.5px; padding:5px 10px;"><i class="fas fa-key"></i> Password</button>
                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="toggle_admin"><input type="hidden" name="admin_id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="disabled" value="<?= empty($a['disabled']) ? 1 : 0 ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:5px 10px; color:<?= empty($a['disabled']) ? '#dc2626' : '#16a34a' ?>;"><?= empty($a['disabled']) ? 'Disable' : 'Enable' ?></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="addStaffModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:460px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Add Staff Member</h3>
        <form method="POST">
            <input type="hidden" name="action" value="create_admin">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:10px;">
                <div><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">First Name</label><input type="text" name="firstname" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
                <div><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Last Name</label><input type="text" name="lastname" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            </div>
            <div style="margin-bottom:10px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Username</label><input type="text" name="username" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="margin-bottom:10px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Email</label><input type="email" name="email" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="margin-bottom:10px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Role</label><select name="roleid" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px;"><?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option><?php endforeach; ?></select></div>
            <div style="margin-bottom:16px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Password</label><input type="password" name="password" required minlength="6" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('addStaffModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Create Staff</button>
            </div>
        </form>
    </div>
</div>

<div id="staffPassModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:380px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Reset Password (<span id="spUser"></span>)</h3>
        <form method="POST">
            <input type="hidden" name="action" value="reset_pass">
            <input type="hidden" name="admin_id" id="spId" value="0">
            <div style="margin-bottom:16px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">New Password (min 6 chars)</label><input type="password" name="new_password" required minlength="6" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('staffPassModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#00b074; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Update</button>
            </div>
        </form>
    </div>
</div>
<script>
function openStaffPass(id, user) {
    document.getElementById('spId').value = id;
    document.getElementById('spUser').innerText = user;
    document.getElementById('staffPassModal').style.display = 'flex';
}
</script>
<?php AdminLayout::footer(); ?>
