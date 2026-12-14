<?php
/**
 * Faridpur Web Host - Admin Promotions & Discount Coupons Manager
 * Create, edit, and track promotional promo codes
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

// Handle Add / Delete Promotion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_promotion') {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $type = trim($_POST['type'] ?? 'Percentage');
        $value = (float)($_POST['value'] ?? 0);
        $recurring = isset($_POST['recurring']) ? 1 : 0;
        $maxuses = (int)($_POST['maxuses'] ?? 0);
        $startdate = trim($_POST['startdate'] ?? date('Y-m-d'));
        $expirationdate = trim($_POST['expirationdate'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (!empty($code) && $value > 0) {
            // Check if code already exists
            $exists = $db->prepare("SELECT id FROM tblpromotions WHERE code = ? LIMIT 1");
            $exists->execute([$code]);
            if ($exists->fetch()) {
                $err = "Coupon code '{$code}' already exists. Please choose a different code.";
            } else {
                $expVal = !empty($expirationdate) ? $expirationdate : '0000-00-00';
                $stmt = $db->prepare("
                    INSERT INTO tblpromotions (code, type, recurring, value, cycles, applies_to, requires, requires_existing, start_date, expiration_date, max_uses, uses, notes)
                    VALUES (?, ?, ?, ?, '', '', '', '', ?, ?, ?, 0, ?)
                ");
                $stmt->execute([$code, $type, $recurring, $value, $startdate, $expVal, $maxuses, $notes]);
                $msg = "Coupon code '{$code}' created successfully!";
            }
        } else {
            $err = "Coupon code and positive discount value are required.";
        }
    } elseif ($_POST['action'] === 'delete_promotion') {
        $promoId = (int)$_POST['promo_id'];
        $db->prepare("DELETE FROM tblpromotions WHERE id = ?")->execute([$promoId]);
        $msg = "Promotion #{$promoId} deleted.";
    }
}

// Fetch Promotions
$promotions = $db->query("SELECT * FROM tblpromotions ORDER BY id DESC")->fetchAll();

AdminLayout::header("Promo Codes & Coupons", "promotions");
?>

<style>
    .fwh-modal {
        display: none;
        position: fixed;
        z-index: 999;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15,23,42,0.6);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .fwh-modal.active { display: flex; }
    .fwh-modal-content {
        background: #ffffff;
        border-radius: 14px;
        max-width: 550px;
        width: 100%;
        padding: 24px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    }
</style>

<?php if ($msg): ?>
    <div style="background: #dcfce7; color: #15803d; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if ($err): ?>
    <div style="background: #fee2e2; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">Promotions & Coupons</h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 2px 0 0 0;">Manage discount coupon codes for store checkout</p>
    </div>

    <button type="button" onclick="openAddPromoModal()" class="btn-primary-admin" style="background:#00b074; border:none; padding: 10px 18px; border-radius: 8px; color:#fff; font-weight:700; cursor:pointer;">
        <i class="fas fa-plus"></i> Create Promotion
    </button>
</div>

<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 14px 16px;">Coupon Code</th>
                <th style="padding: 14px 16px;">Type</th>
                <th style="padding: 14px 16px;">Discount Value</th>
                <th style="padding: 14px 16px;">Cycle Mode</th>
                <th style="padding: 14px 16px;">Uses / Limit</th>
                <th style="padding: 14px 16px;">Valid Until</th>
                <th style="padding: 14px 16px;">Status</th>
                <th style="padding: 14px 16px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($promotions)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-tags" style="font-size: 28px; margin-bottom: 8px; display: block; color: #94a3b8;"></i>
                        No promotions or coupons created yet. Click "Create Promotion" to add one.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($promotions as $p): ?>
                    <?php
                        $isExpired = (!empty($p['expiration_date']) && $p['expiration_date'] !== '0000-00-00' && strtotime($p['expiration_date']) < time());
                        $isMaxed = ($p['max_uses'] > 0 && $p['uses'] >= $p['max_uses']);
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px;">
                            <code style="background: #f1f5f9; color: #0f172a; padding: 4px 8px; border-radius: 6px; font-weight: 700; font-size: 13.5px; border: 1px solid #cbd5e1;">
                                <?= htmlspecialchars($p['code']) ?>
                            </code>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= htmlspecialchars($p['type']) ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <strong style="color: #00b074; font-size: 15px;">
                                <?= $p['type'] === 'Percentage' ? $p['value'] . '%' : '৳' . number_format($p['value'], 2) ?>
                            </strong>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= $p['recurring'] ? 'Recurring' : 'One Time' ?>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= $p['uses'] ?> / <?= $p['max_uses'] > 0 ? $p['max_uses'] : 'Unlimited' ?>
                        </td>
                        <td style="padding: 14px 16px; color: #475569;">
                            <?= (!empty($p['expiration_date']) && $p['expiration_date'] !== '0000-00-00') ? date('M d, Y', strtotime($p['expiration_date'])) : 'No Expiry' ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <?php if ($isExpired): ?>
                                <span class="badge" style="background:#fee2e2; color:#b91c1c; font-weight:700;">Expired</span>
                            <?php elseif ($isMaxed): ?>
                                <span class="badge" style="background:#fef3c7; color:#b45309; font-weight:700;">Limit Reached</span>
                            <?php else: ?>
                                <span class="badge" style="background:#dcfce7; color:#15803d; font-weight:700;">Active</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 16px; text-align: right;">
                            <form method="post" style="display:inline;" onsubmit="return confirm('Delete coupon code <?= htmlspecialchars($p['code']) ?>?');">
                                <input type="hidden" name="action" value="delete_promotion">
                                <input type="hidden" name="promo_id" value="<?= $p['id'] ?>">
                                <button type="submit" style="background:none; border:none; color:#94a3b8; cursor:pointer;" title="Delete Coupon">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Promotion Modal -->
<div id="modalAddPromo" class="fwh-modal">
    <div class="fwh-modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin:0;">Create Promotion Code</h3>
            <button type="button" onclick="closeAddPromoModal()" style="border:none; background:none; font-size:20px; cursor:pointer; color:#64748b;">&times;</button>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="add_promotion">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Promo Code *</label>
                    <input type="text" name="code" required placeholder="e.g. SPECIAL20" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px; text-transform:uppercase;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Discount Type</label>
                    <select name="type" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                        <option value="Percentage">Percentage (%)</option>
                        <option value="Fixed Amount">Fixed Amount (BDT)</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Discount Value *</label>
                    <input type="number" step="0.01" name="value" required placeholder="e.g. 20 or 250" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Max Uses (0 for Unlimited)</label>
                    <input type="number" name="maxuses" value="0" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Start Date</label>
                    <input type="date" name="startdate" value="<?= date('Y-m-d') ?>" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Expiration Date (Optional)</label>
                    <input type="date" name="expirationdate" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
                </div>
            </div>
            <div style="margin-bottom: 14px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; color: #0f172a; cursor: pointer;">
                    <input type="checkbox" name="recurring" value="1">
                    Apply discount to recurring renewals (not just first invoice)
                </label>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display:block; margin-bottom: 4px;">Admin Notes (Optional)</label>
                <input type="text" name="notes" placeholder="e.g. Eid special campaign" style="width: 100%; height: 42px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 12px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px;">
                <button type="button" onclick="closeAddPromoModal()" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background:#00b074; border:none; padding:10px 20px; border-radius:8px; color:#fff; font-weight:700; cursor:pointer;">
                    Save Coupon
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddPromoModal() {
    document.getElementById('modalAddPromo').classList.add('active');
}
function closeAddPromoModal() {
    document.getElementById('modalAddPromo').classList.remove('active');
}
</script>

<?php AdminLayout::footer(); ?>
