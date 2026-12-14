<?php
/**
 * Faridpur Web Host - Admin Products & Provisioning Engine Manager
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
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$err = '';

// Load Hostinger accounts for provisioning dropdown
$hostingerConfig = HostingerAPI::getAccounts();
$hostingerAccounts = $hostingerConfig['accounts'] ?? [];

// Handle Product Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_product'])) {
        $pId = (int)($_POST['product_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $gid = (int)($_POST['gid'] ?? 1);
        $description = trim($_POST['description'] ?? '');
        $serverType = trim($_POST['servertype'] ?? 'cpanel'); // 'cpanel' or 'hostinger_api'
        $hostingerAcc = trim($_POST['hostinger_account'] ?? 'default');
        $monthlyPrice = (float)($_POST['monthly_price'] ?? 0);
        $annualPrice = (float)($_POST['annual_price'] ?? 0);

        if (empty($name)) {
            $err = "Product name cannot be empty.";
        } else {
            if ($pId > 0) {
                // Update product
                $stmt = $db->prepare("UPDATE tblproducts SET name = ?, gid = ?, description = ?, servertype = ?, configoption1 = ? WHERE id = ?");
                $stmt->execute([$name, $gid, $description, $serverType, $hostingerAcc, $pId]);

                // Update pricing in tblpricing (currency 2 is BDT, currency 1 is USD)
                $db->prepare("UPDATE tblpricing SET monthly = ?, annually = ? WHERE type = 'product' AND relid = ? AND currency = 2")
                   ->execute([$monthlyPrice, $annualPrice, $pId]);

                $msg = "Product [{$name}] updated successfully!";
            } else {
                // Insert new product
                $stmt = $db->prepare("INSERT INTO tblproducts (name, gid, type, description, servertype, configoption1, paytype) VALUES (?, ?, 'hostingaccount', ?, ?, ?, 'recurring')");
                $stmt->execute([$name, $gid, $description, $serverType, $hostingerAcc]);
                $newPId = $db->lastInsertId();

                // Insert pricing for BDT (currency 2) and USD (currency 1)
                $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES ('product', 2, ?, 0, 0, 0, 0, 0, 0, ?, 0, 0, ?, 0, 0)")
                   ->execute([$newPId, $monthlyPrice, $annualPrice]);

                $usdRate = (float)($db->query("SELECT rate FROM tblcurrencies WHERE id = 1")->fetchColumn() ?: 0.008);
                $usdMonthly = round($monthlyPrice * $usdRate, 2);
                $usdAnnually = round($annualPrice * $usdRate, 2);

                $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES ('product', 1, ?, 0, 0, 0, 0, 0, 0, ?, 0, 0, ?, 0, 0)")
                   ->execute([$newPId, $usdMonthly, $usdAnnually]);

                $msg = "New product [{$name}] created successfully!";
            }
        }
    }
}

// Fetch all product groups
$groups = $db->query("SELECT * FROM tblproductgroups ORDER BY `order` ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all products with pricing & active service counts
$products = $db->query("
    SELECT p.*, g.name as group_name,
           (SELECT monthly FROM tblpricing WHERE type = 'product' AND relid = p.id AND currency = 2 LIMIT 1) as bdt_monthly,
           (SELECT annually FROM tblpricing WHERE type = 'product' AND relid = p.id AND currency = 2 LIMIT 1) as bdt_annually,
           (SELECT COUNT(*) FROM tblhosting WHERE packageid = p.id AND domainstatus = 'Active') as active_count
    FROM tblproducts p
    LEFT JOIN tblproductgroups g ON p.gid = g.id
    ORDER BY p.gid ASC, p.`order` ASC, p.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

AdminLayout::header("Products & Services", "products");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Hosting Products & Provisioning Engines</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Configure hosting plans with Dual-Engine routing: cPanel / WHM or Whitelabeled Hostinger Agency Cloud API</p>
    </div>
    <button type="button" onclick="openAddProductModal()" class="btn-primary-admin">
        <i class="fas fa-plus mr-1"></i> Create New Hosting Plan
    </button>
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

<div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <div style="padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Available Hosting Packages</h3>
        <span style="font-size: 12.5px; color: #64748b;">Total Products: <strong><?= count($products) ?></strong></span>
    </div>

    <div style="overflow-x: auto;">
        <table class="table-modern" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; text-align: left;">
                    <th style="padding: 14px 20px;">Product Name & Group</th>
                    <th style="padding: 14px 16px;">Provisioning Engine</th>
                    <th style="padding: 14px 16px;">Agency Node Pool</th>
                    <th style="padding: 14px 16px;">Monthly Rate</th>
                    <th style="padding: 14px 16px;">Annual Rate</th>
                    <th style="padding: 14px 16px;">Active Clients</th>
                    <th style="padding: 14px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 14px;">
                            No hosting products configured yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): 
                        if ($p['servertype'] === 'hostinger_api') {
                            $engineBadge = '<span class="badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 50px; font-weight: 700; font-size: 11px;"><i class="fas fa-cloud mr-1"></i> Hostinger API (Whitelabel)</span>';
                            $nodeLabel = $hostingerAccounts[$p['configoption1']]['label'] ?? 'Default Agency Pool';
                        } elseif ($p['servertype'] === 'domainsreseller') {
                            $engineBadge = '<span class="badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 50px; font-weight: 700; font-size: 11px;"><i class="fas fa-layer-group mr-1"></i> Domain Reseller</span>';
                            $nodeLabel = 'FaridpurReseller Module';
                        } elseif ($p['servertype'] === 'none') {
                            $engineBadge = '<span class="badge" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 50px; font-weight: 700; font-size: 11px;"><i class="fas fa-cube mr-1"></i> Manual / Custom</span>';
                            $nodeLabel = 'No Server / Manual';
                        } else {
                            $engineBadge = '<span class="badge" style="background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; padding: 4px 10px; border-radius: 50px; font-weight: 700; font-size: 11px;"><i class="fab fa-cpanel mr-1"></i> cPanel / WHM Server</span>';
                            $nodeLabel = 'Primary WHM Server';
                        }
                    ?>
                        <tr style="border-bottom: 1px solid #f1f5f9; font-size: 13px;">
                            <td style="padding: 14px 20px;">
                                <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                    <?= htmlspecialchars($p['name']) ?>
                                </div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    <i class="fas fa-folder text-muted mr-1"></i> <?= htmlspecialchars($p['group_name'] ?: 'General Hosting') ?>
                                </div>
                            </td>
                            <td style="padding: 14px 16px;">
                                <?= $engineBadge ?>
                            </td>
                            <td style="padding: 14px 16px; color: #334155; font-size: 12.5px; font-weight: 600;">
                                <?= htmlspecialchars($nodeLabel) ?>
                            </td>
                            <td style="padding: 14px 16px; font-weight: 700; color: #16a34a;">
                                &#2547; <?= number_format((float)($p['bdt_monthly'] ?? 0), 2) ?>
                            </td>
                            <td style="padding: 14px 16px; font-weight: 700; color: #0f172a;">
                                &#2547; <?= number_format((float)($p['bdt_annually'] ?? 0), 2) ?>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span class="badge badge-green" style="padding: 3px 8px; border-radius: 50px; font-size: 11px;">
                                    <?= (int)$p['active_count'] ?> Active
                                </span>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <button type="button" onclick='openEditProductModal(<?= json_encode($p) ?>)' class="btn-sm-act">
                                    <i class="fas fa-edit"></i> Edit Plan
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Product Add / Edit -->
<div id="productModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; width: 560px; max-width: 95vw; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto;">
        <h3 id="productModalTitle" style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 16px;">Create Hosting Plan</h3>
        <form method="POST" action="products.php">
            <input type="hidden" name="save_product" value="1">
            <input type="hidden" name="product_id" id="prodId" value="0">

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Plan / Product Name</label>
                <input type="text" name="name" id="prodName" required placeholder="e.g. Starter Cloud SSD" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Product Group / Category</label>
                    <select name="gid" id="prodGid" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Provisioning Engine</label>
                    <select name="servertype" id="prodServerType" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" onchange="toggleEnginePool()">
                        <option value="hostinger_api">Hostinger Agency API (Whitelabel Cloud)</option>
                        <option value="cpanel">cPanel / WHM Server</option>
                        <option value="domainsreseller">Domain Reseller Module (Auto-Create Reseller Account)</option>
                        <option value="none">None / Manual Provisioning (Domain Reseller / Service)</option>
                    </select>
                </div>
            </div>

            <div id="hostingerPoolWrap" style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Hostinger Agency Account Pool</label>
                <select name="hostinger_account" id="prodHostingerAccount" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                    <?php foreach ($hostingerAccounts as $accId => $acc): ?>
                        <option value="<?= htmlspecialchars($accId) ?>"><?= htmlspecialchars($acc['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <small style="color: #64748b; font-size: 11px;">Whitelabel mode enabled. End-users only see 'Faridpur Web Host Cloud Control'.</small>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Monthly Price (BDT &#2547; )</label>
                    <input type="number" step="0.01" name="monthly_price" id="prodMonthly" placeholder="150.00" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Annual Price (BDT &#2547; )</label>
                    <input type="number" step="0.01" name="annual_price" id="prodAnnual" placeholder="1500.00" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Description & Specs</label>
                <textarea name="description" id="prodDesc" rows="3" placeholder="e.g. 10 GB NVMe Storage, Unlimited Bandwidth, Free SSL, 5 Subdomains" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('productModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save Plan</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleEnginePool() {
    var engine = document.getElementById('prodServerType').value;
    document.getElementById('hostingerPoolWrap').style.display = (engine === 'hostinger_api') ? 'block' : 'none';
}

function openAddProductModal() {
    document.getElementById('productModalTitle').innerText = "Create New Hosting Plan";
    document.getElementById('prodId').value = "0";
    document.getElementById('prodName').value = "";
    document.getElementById('prodGid').value = "1";
    document.getElementById('prodServerType').value = "hostinger_api";
    document.getElementById('prodMonthly').value = "150.00";
    document.getElementById('prodAnnual').value = "1500.00";
    document.getElementById('prodDesc').value = "";
    toggleEnginePool();
    document.getElementById('productModal').style.display = 'flex';
}

function openEditProductModal(p) {
    document.getElementById('productModalTitle').innerText = "Edit Plan: " + p.name;
    document.getElementById('prodId').value = p.id;
    document.getElementById('prodName').value = p.name;
    document.getElementById('prodGid').value = p.gid;
    document.getElementById('prodServerType').value = p.servertype || 'cpanel';
    if (p.configoption1) {
        document.getElementById('prodHostingerAccount').value = p.configoption1;
    }
    document.getElementById('prodMonthly').value = p.bdt_monthly || '0.00';
    document.getElementById('prodAnnual').value = p.bdt_annually || '0.00';
    document.getElementById('prodDesc').value = p.description || '';
    toggleEnginePool();
    document.getElementById('productModal').style.display = 'flex';
}
</script>

<?php
AdminLayout::footer();
?>
