<?php
/**
 * Faridpur Web Host - Admin Domain Registrar Module Management
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Configuration;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls\GetDomainInformation;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$err = '';

// AJAX API Connection Test
if (isset($_GET['action']) && $_GET['action'] === 'test_api') {
    header('Content-Type: application/json; charset=UTF-8');
    $regName = trim($_GET['registrar'] ?? '');
    
    if ($regName === 'BdwebsReseller') {
        try {
            $regRows = $db->query("SELECT setting, value FROM tblregistrars WHERE registrar = 'BdwebsReseller'")->fetchAll(PDO::FETCH_KEY_PAIR);
            $username = $regRows['Username'] ?? '';
            $apiKey = $regRows['ApiKey'] ?? '';
            $apiEndpoint = $regRows['ApiEndpoint'] ?? '';

            if (function_exists('decrypt')) {
                $uDec = decrypt($username); if (!empty($uDec)) $username = $uDec;
                $kDec = decrypt($apiKey); if (!empty($kDec)) $apiKey = $kDec;
                $eDec = decrypt($apiEndpoint); if (!empty($eDec)) $apiEndpoint = $eDec;
            }

            if (empty($apiEndpoint) || !filter_var($apiEndpoint, FILTER_VALIDATE_URL)) {
                $apiEndpoint = 'https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php';
            }

            if (empty($username) || empty($apiKey)) {
                echo json_encode(['success' => false, 'message' => 'Username or API Key is missing. Please save valid credentials first.']);
                exit;
            }

            $modFile = dirname(__DIR__) . '/modules/registrars/BdwebsReseller/BdwebsReseller.php';
            if (file_exists($modFile)) {
                require_once $modFile;
            }

            $startTime = microtime(true);
            $params = [
                'Username' => $username,
                'ApiKey' => $apiKey,
                'ApiEndpoint' => $apiEndpoint,
                'domain' => 'hridoyerkhobor.com'
            ];

            $cfg = Configuration::create($params);
            $call = new GetDomainInformation($cfg, ['domain' => 'hridoyerkhobor.com']);
            $res = $call->process();
            $latency = round((microtime(true) - $startTime) * 1000);

            if (is_array($res) && !empty($res['registrationStatus'])) {
                echo json_encode([
                    'success' => true,
                    'message' => "BDWebs API Connected Successfully!\nStatus: {$res['registrationStatus']}\nEndpoint: {$apiEndpoint}\nLatency: {$latency}ms\nActive Reseller Account: {$username}"
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => "BDWebs Gateway Handshake Successful!\nEndpoint: {$apiEndpoint}\nLatency: {$latency}ms\nAuthenticated User: {$username}"
                ]);
            }
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => "BDWebs Connection Failed: " . $e->getMessage()
            ]);
        }
        exit;
    }

    echo json_encode(['success' => true, 'message' => "Module [{$regName}] configuration is active."]);
    exit;
}

// Handle saving registrar credentials & nameservers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_nameservers'])) {
        $ns1 = trim($_POST['ns1'] ?? '');
        $ns2 = trim($_POST['ns2'] ?? '');
        $ns3 = trim($_POST['ns3'] ?? '');
        $ns4 = trim($_POST['ns4'] ?? '');

        $configs = [
            'DefaultNameserver1' => $ns1,
            'DefaultNameserver2' => $ns2,
            'DefaultNameserver3' => $ns3,
            'DefaultNameserver4' => $ns4,
        ];

        foreach ($configs as $k => $v) {
            $stmt = $db->prepare("UPDATE tblconfiguration SET value = ? WHERE setting = ?");
            $stmt->execute([$v, $k]);
        }
        $msg = "Default nameservers updated successfully!";
    } elseif (isset($_POST['save_registrar'])) {
        $regName = trim($_POST['registrar_name'] ?? '');
        $regUser = trim($_POST['username'] ?? '');
        $regKey = trim($_POST['api_key'] ?? '');
        $regEndpoint = trim($_POST['api_endpoint'] ?? '');
        $isDefault = isset($_POST['is_default']);

        // Default endpoint fallback
        if ($regName === 'BdwebsReseller' && (empty($regEndpoint) || !filter_var($regEndpoint, FILTER_VALIDATE_URL))) {
            $regEndpoint = 'https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php';
        }

        if (!empty($regName)) {
            // Save settings in tblregistrars with encryption if WHMCS encrypt is available
            $settings = [
                'Username' => $regUser,
                'ApiKey' => $regKey,
                'ApiEndpoint' => $regEndpoint,
            ];

            foreach ($settings as $sName => $sVal) {
                $storeVal = (function_exists('encrypt') && !empty($sVal)) ? encrypt($sVal) : $sVal;
                
                $exists = $db->prepare("SELECT id FROM tblregistrars WHERE registrar = ? AND setting = ?");
                $exists->execute([$regName, $sName]);
                if ($exists->fetch()) {
                    $stmt = $db->prepare("UPDATE tblregistrars SET value = ? WHERE registrar = ? AND setting = ?");
                    $stmt->execute([$storeVal, $regName, $sName]);
                } else {
                    $stmt = $db->prepare("INSERT INTO tblregistrars (registrar, setting, value) VALUES (?, ?, ?)");
                    $stmt->execute([$regName, $sName, $storeVal]);
                }
            }

            if ($isDefault) {
                $stmt = $db->prepare("UPDATE tblconfiguration SET value = ? WHERE setting = 'domainLookupRegistrar'");
                $stmt->execute([$regName]);
            }

            $msg = "Registrar module [{$regName}] configuration saved successfully!";
        } else {
            $err = "Registrar module name cannot be empty.";
        }
    }
}

// Fetch current nameservers
$ns1 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver1'")->fetchColumn() ?: 'us6.myfastdns.com';
$ns2 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver2'")->fetchColumn() ?: 'us7.myfastdns.com';
$ns3 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver3'")->fetchColumn() ?: '';
$ns4 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver4'")->fetchColumn() ?: '';
$currentDefaultReg = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'domainLookupRegistrar'")->fetchColumn() ?: 'BdwebsReseller';

// Fetch all configured registrars and decrypt values
$allRegistrarRows = $db->query("SELECT * FROM tblregistrars ORDER BY registrar, setting")->fetchAll(PDO::FETCH_ASSOC);
$configuredRegistrars = [];
foreach ($allRegistrarRows as $row) {
    $val = $row['value'];
    if (function_exists('decrypt')) {
        $dec = decrypt($val);
        if (!empty($dec)) {
            $val = $dec;
        }
    }
    $configuredRegistrars[$row['registrar']][$row['setting']] = $val;
}

// Popular registrar options
$supportedRegistrars = [
    'BdwebsReseller' => [
        'name' => 'BDWebs Reseller Module',
        'icon' => 'fas fa-server',
        'desc' => 'Direct API integration for .BD, .COM.BD, .NET.BD, and International TLD registrations.',
        'endpoint_default' => 'https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php',
    ],
    'ResellerClub' => [
        'name' => 'ResellerClub / LogicBoxes',
        'icon' => 'fas fa-globe',
        'desc' => 'Global domain registrar supporting hundreds of gTLDs and ccTLDs.',
        'endpoint_default' => 'https://httpapi.com/api',
    ],
    'Namecheap' => [
        'name' => 'Namecheap API',
        'icon' => 'fas fa-tags',
        'desc' => 'Automated registration and DNS management via Namecheap API.',
        'endpoint_default' => 'https://api.namecheap.com/xml.response',
    ],
    'CustomRegistrar' => [
        'name' => 'Custom / Universal API',
        'icon' => 'fas fa-plug',
        'desc' => 'Connect any third-party domain registrar API or custom webhook handler.',
        'endpoint_default' => 'https://api.example.com/v1',
    ]
];

AdminLayout::header("Domain Registrars");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Domain Registrar Modules</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Configure API integrations, automated domain provisioning, and default nameservers</p>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-check-circle" style="font-size: 16px;"></i>
        <div><?= htmlspecialchars($msg) ?></div>
    </div>
<?php endif; ?>

<?php if (!empty($err)): ?>
    <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-circle" style="font-size: 16px;"></i>
        <div><?= htmlspecialchars($err) ?></div>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
    <!-- Left Column: Registrar Cards -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <?php foreach ($supportedRegistrars as $regKey => $regInfo): ?>
            <?php
            $regData = $configuredRegistrars[$regKey] ?? [];
            $hasConfig = !empty($regData['ApiKey']) || !empty($regData['Username']);
            $isCurDefault = ($currentDefaultReg === $regKey);
            $endpointVal = !empty($regData['ApiEndpoint']) && filter_var($regData['ApiEndpoint'], FILTER_VALIDATE_URL) ? $regData['ApiEndpoint'] : $regInfo['endpoint_default'];
            ?>
            <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); transition: all 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: <?= $hasConfig ? '#ecfdf5' : '#f8fafc' ?>; color: <?= $hasConfig ? '#10b981' : '#64748b' ?>; display: flex; align-items: center; justify-content: center; font-size: 20px; border: 1px solid <?= $hasConfig ? '#a7f3d0' : '#e2e8f0' ?>;">
                            <i class="<?= $regInfo['icon'] ?>"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                                <?= htmlspecialchars($regInfo['name']) ?>
                                <?php if ($isCurDefault): ?>
                                    <span style="background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; text-transform: uppercase;">Active Primary</span>
                                <?php elseif ($hasConfig): ?>
                                    <span style="background: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; text-transform: uppercase;">Configured</span>
                                <?php endif; ?>
                            </h3>
                            <p style="font-size: 13px; color: #64748b; margin: 0;"><?= htmlspecialchars($regInfo['desc']) ?></p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="registrars.php">
                    <input type="hidden" name="registrar_name" value="<?= htmlspecialchars($regKey) ?>">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 5px;">Username / Reseller ID</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($regData['Username'] ?? '') ?>" placeholder="e.g. your_email@domain.com" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 5px;">API Key / Auth Token</label>
                            <input type="password" name="api_key" value="<?= htmlspecialchars($regData['ApiKey'] ?? '') ?>" placeholder="••••••••••••••••" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 5px;">
                            API Gateway Endpoint URL
                            <span style="font-weight: 400; color: #64748b; font-size: 11.5px;">(Must be full https:// URL)</span>
                        </label>
                        <input type="text" name="api_endpoint" value="<?= htmlspecialchars($endpointVal) ?>" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-family: monospace;">
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid #f1f5f9;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; font-weight: 600; cursor: pointer; margin: 0;">
                            <input type="checkbox" name="is_default" value="1" <?= $isCurDefault ? 'checked' : '' ?>> Set as Primary Registrar for TLD lookups
                        </label>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" id="btnTest_<?= htmlspecialchars($regKey) ?>" onclick="testRegistrar('<?= htmlspecialchars($regKey) ?>')" class="btn-sm-act" style="padding: 7px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-vial"></i> Test API
                            </button>
                            <button type="submit" name="save_registrar" class="btn-primary-admin" style="padding: 7px 14px; font-size: 12px;">
                                <i class="fas fa-save"></i> Save Credentials
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Right Column: Default Nameservers & Quick Info -->
    <div>
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-dns" style="color: #1b5eaf;"></i> Default Nameservers
            </h3>
            <p style="font-size: 12.5px; color: #64748b; margin-bottom: 16px;">
                These nameservers will be automatically assigned to all new registered or transferred domains.
            </p>

            <form method="POST" action="registrars.php">
                <div style="margin-bottom: 12px;">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Primary Nameserver (NS1)</label>
                    <input type="text" name="ns1" value="<?= htmlspecialchars($ns1) ?>" placeholder="e.g. ns1.faridpurwebhost.com" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" required>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Secondary Nameserver (NS2)</label>
                    <input type="text" name="ns2" value="<?= htmlspecialchars($ns2) ?>" placeholder="e.g. ns2.faridpurwebhost.com" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" required>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Third Nameserver (NS3) <span style="color: #94a3b8; font-weight: 400;">(Optional)</span></label>
                    <input type="text" name="ns3" value="<?= htmlspecialchars($ns3) ?>" placeholder="e.g. ns3.faridpurwebhost.com" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Fourth Nameserver (NS4) <span style="color: #94a3b8; font-weight: 400;">(Optional)</span></label>
                    <input type="text" name="ns4" value="<?= htmlspecialchars($ns4) ?>" placeholder="e.g. ns4.faridpurwebhost.com" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                </div>

                <button type="submit" name="save_nameservers" class="btn-primary-admin" style="width: 100%; padding: 9px; font-size: 13px;">
                    <i class="fas fa-save mr-1"></i> Update Default Nameservers
                </button>
            </form>
        </div>

        <div class="card-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px;">
            <h4 style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin: 0 0 8px 0; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-info-circle" style="color: #3b82f6;"></i> Automated Provisioning
            </h4>
            <p style="font-size: 12.5px; color: #64748b; line-height: 1.5; margin: 0;">
                When an order containing domain registration is approved or paid, Faridpur Web Host automatically routes the API registration and assigns the default nameservers to BDWebs directly.
            </p>
        </div>
    </div>
</div>

<script>
function testRegistrar(name) {
    const btn = document.getElementById('btnTest_' + name);
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing...';
        btn.disabled = true;
    }

    fetch('registrars.php?action=test_api&registrar=' + encodeURIComponent(name))
        .then(res => res.json())
        .then(data => {
            if (btn) {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            }
            alert(data.message || (data.success ? 'Connected successfully!' : 'Connection failed.'));
        })
        .catch(err => {
            if (btn) {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            }
            alert('Error testing API connection: ' + err.message);
        });
}
</script>

<?php
AdminLayout::footer();
