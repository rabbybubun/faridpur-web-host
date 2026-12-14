<?php
/**
 * Faridpur Web Host - Admin Servers & Hostinger API Nodes Manager
 */
require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';

use CustomCore\Auth;
use CustomCore\AdminLayout;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$jsonFile = dirname(__DIR__) . '/custom_core/hostinger_accounts.json';
$data = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['active_account_id' => 'default', 'accounts' => []];
if (!is_array($data)) $data = ['active_account_id' => 'default', 'accounts' => []];
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'save_node') {
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($_POST['node_id'] ?? ''));
        $label = trim($_POST['label'] ?? '');
        $token = trim($_POST['api_token'] ?? '');
        if ($id && $label && $token) {
            $data['accounts'][$id] = [
                'id' => $id,
                'label' => $label,
                'api_token' => $token,
                'status' => 'Configured',
                'last_tested' => $data['accounts'][$id]['last_tested'] ?? null,
            ];
            file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $msg = "Server node '{$label}' saved.";
        } else {
            $err = "Node ID, Label, and API Token are required.";
        }
    } elseif ($act === 'set_active') {
        $id = trim($_POST['node_id'] ?? '');
        if (isset($data['accounts'][$id])) {
            $data['active_account_id'] = $id;
            file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $msg = "Active Hostinger node switched to '{$id}'.";
        }
    } elseif ($act === 'test_node') {
        $id = trim($_POST['node_id'] ?? '');
        if (isset($data['accounts'][$id])) {
            $tok = $data['accounts'][$id]['api_token'];
            $ch = curl_init('https://developers.hostinger.com/api/hosting/v1/websites');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_HTTPHEADER => ["Authorization: Bearer {$tok}", "Accept: application/json"]
            ]);
            $res = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $data['accounts'][$id]['last_tested'] = date('Y-m-d H:i:s');
            $data['accounts'][$id]['status'] = ($code >= 200 && $code < 300) ? 'Connected' : "HTTP {$code}";
            file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            if ($code >= 200 && $code < 300) $msg = "Node '{$id}' connected successfully (HTTP {$code})!";
            else $err = "Node '{$id}' returned HTTP {$code}.";
        }
    }
}

AdminLayout::header("Servers & API Nodes", "servers");
?>
<?php if ($msg): ?><div style="background:#dcfce7; color:#15803d; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div style="background:#fee2e2; color:#b91c1c; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:20px; font-weight:800;">Hostinger API &amp; Server Nodes</h2>
        <p style="margin:4px 0 0; font-size:13px; color:#64748b;">Manage Hostinger agency API tokens and test live connectivity.</p>
    </div>
    <button type="button" onclick="document.getElementById('addNodeModal').style.display='flex'" style="background:#0284c7; color:#fff; border:none; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fas fa-plus"></i> Add / Update Node</button>
</div>

<div class="panel-card" style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
    <table class="admin-table" style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead><tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;"><th style="padding:12px 16px;">Node ID</th><th style="padding:12px 16px;">Label</th><th style="padding:12px 16px;">API Token</th><th style="padding:12px 16px;">Status</th><th style="padding:12px 16px; text-align:right;">Actions</th></tr></thead>
        <tbody>
        <?php foreach (($data['accounts'] ?? []) as $id => $acc): $isActive = (($data['active_account_id'] ?? '') === $id); ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;"><code><?= htmlspecialchars($id) ?></code> <?= $isActive ? '<span style="background:#dcfce7; color:#15803d; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:700;">Active Default</span>' : '' ?></td>
                <td style="padding:12px 16px; font-weight:700;"><?= htmlspecialchars($acc['label'] ?? $id) ?></td>
                <td style="padding:12px 16px; font-family:monospace; color:#64748b;"><?= htmlspecialchars(substr($acc['api_token'] ?? '', 0, 10) . '...' . substr($acc['api_token'] ?? '', -6)) ?></td>
                <td style="padding:12px 16px;"><strong><?= htmlspecialchars($acc['status'] ?? 'Configured') ?></strong><div style="font-size:11px; color:#64748b;">Tested: <?= htmlspecialchars($acc['last_tested'] ?: 'Never') ?></div></td>
                <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="test_node"><input type="hidden" name="node_id" value="<?= htmlspecialchars($id) ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:5px 10px;"><i class="fas fa-plug"></i> Test</button></form>
                    <?php if (!$isActive): ?>
                        <form method="POST" style="display:inline;"><input type="hidden" name="action" value="set_active"><input type="hidden" name="node_id" value="<?= htmlspecialchars($id) ?>"><button type="submit" class="btn-topbar" style="font-size:11.5px; padding:5px 10px; color:#00b074;">Set Default</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="addNodeModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:460px; width:100%; padding:24px;">
        <h3 style="margin:0 0 14px; font-size:16px; font-weight:800;">Add / Update Hostinger API Node</h3>
        <form method="POST">
            <input type="hidden" name="action" value="save_node">
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Node ID</label><input type="text" name="node_id" required placeholder="e.g. node2" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="margin-bottom:12px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Label</label><input type="text" name="label" required placeholder="e.g. Agency Node 2" style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="margin-bottom:16px;"><label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">API Bearer Token</label><input type="text" name="api_token" required style="width:100%; padding:9px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;"></div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('addNodeModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" style="background:#0284c7; color:#fff; border:none; padding:9px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Save Node</button>
            </div>
        </form>
    </div>
</div>
<?php AdminLayout::footer(); ?>
