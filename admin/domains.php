<?php
/**
 * Faridpur Web Host - Admin Domain Management & Comprehensive Pricing Hub
 * Features:
 * 1. Registered Domains Lifecycle & 1-Click BDWebs Provisioning
 * 2. Customer Domain Pricing (Single & Bulk Updates)
 * 3. Reseller Groups Management & Reseller Tier Pricing (Single & Bulk Updates)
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
$tab = $_GET['tab'] ?? 'domains';
if (!in_array($tab, ['domains', 'pricing', 'resellers', 'api_logs'])) {
    $tab = 'domains';
}

// Helper to load BdwebsReseller config
function getBdwebsConfig($db) {
    if (!isset($GLOBALS['CONFIG']['Version'])) {
        $GLOBALS['CONFIG']['Version'] = '9.1.0';
    }
    if (!class_exists(\GuzzleHttp\Client::class)) {
        $autoload = dirname(__DIR__) . '/vendor/autoload.php';
        if (file_exists($autoload)) {
            require_once $autoload;
        }
    }
    if (!function_exists('logActivity')) {
        function logActivity($desc, $userid = 0) {
            try {
                $pdb = \CustomCore\Database::connect();
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $pdb->prepare("INSERT INTO tblactivitylog (date, description, user, userid, user_id, admin_id, ipaddr) VALUES (NOW(), ?, 'Admin', ?, ?, 0, ?)")
                    ->execute([(string)$desc, (int)$userid, (int)$userid, $ip]);
            } catch (\Throwable $e) {}
        }
    }
    if (!function_exists('logModuleCall')) {
        function logModuleCall($module, $action, $request, $response, $data = '', $variables = []) {}
    }
    $regOptions = \CustomCore\Database::getRegistrarConfig('BdwebsReseller');
    if (empty($regOptions['ApiEndpoint']) || !filter_var($regOptions['ApiEndpoint'], FILTER_VALIDATE_URL)) {
        $regOptions['ApiEndpoint'] = 'https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php';
    }
    return $regOptions;
}

// Exchange rate helper for USD conversion (Currency 1: USD, Currency 2: BDT)
$usdRate = (float)($db->query("SELECT rate FROM tblcurrencies WHERE id = 1")->fetchColumn() ?: 0.008);

// ==========================================
// POST ACTION HANDLERS
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ----------------------------------------------------
    // A. DOMAIN LIFECYCLE ACTIONS
    // ----------------------------------------------------
    if ($action === 'clear_api_logs') {
        $db->exec("DELETE FROM mod_domainsreseller_logs");
        $msg = "All Reseller API logs cleared successfully!";
    } elseif ($action === 'add_domain') {
        $uid = (int)($_POST['userid'] ?? 0);
        $domName = strtolower(trim($_POST['domain'] ?? ''));
        $registrar = trim($_POST['registrar'] ?? 'BdwebsReseller');
        $status = trim($_POST['status'] ?? 'Active');
        $regPeriod = max(1, (int)($_POST['registrationperiod'] ?? 1));
        $regDate = !empty($_POST['registrationdate']) ? trim($_POST['registrationdate']) : date('Y-m-d');
        $expDate = !empty($_POST['expirydate']) ? trim($_POST['expirydate']) : date('Y-m-d', strtotime("+{$regPeriod} years"));
        $nextDue = !empty($_POST['nextduedate']) ? trim($_POST['nextduedate']) : $expDate;
        $recAmount = (float)($_POST['recurringamount'] ?? 0);
        $assignReseller = !empty($_POST['assign_reseller']);

        if ($uid <= 0 || empty($domName) || strpos($domName, '.') === false) {
            $err = "Please select a client and enter a valid domain name.";
        } else {
            $exists = $db->prepare("SELECT id FROM tbldomains WHERE domain = ? LIMIT 1");
            $exists->execute([$domName]);
            if ($exists->fetch()) {
                $err = "Domain <strong>" . htmlspecialchars($domName) . "</strong> already exists in Registered Domains.";
            } else {
                $ins = $db->prepare("INSERT INTO tbldomains (userid, orderid, type, registrationdate, domain, firstpaymentamount, recurringamount, registrar, registrationperiod, expirydate, nextduedate, nextinvoicedate, status, paymentmethod, donotrenew, dnsmanagement, emailforwarding, idprotection) VALUES (?, 0, 'Register', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'uddoktapay', 0, 1, 0, 0)");
                $ins->execute([$uid, $regDate, $domName, $recAmount, $recAmount, $registrar, $regPeriod, $expDate, $nextDue, $nextDue, $status]);
                $newDomId = (int)$db->lastInsertId();

                if ($assignReseller && $newDomId > 0) {
                    $chkRes = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ? LIMIT 1");
                    $chkRes->execute([$uid]);
                    if ($chkRes->fetch()) {
                        $db->prepare("INSERT INTO mod_domainsreseller_assigned_domains (client_id, domain_id, domain, assigned_at) VALUES (?, ?, ?, NOW())")
                           ->execute([$uid, $newDomId, $domName]);
                    }
                }
                $msg = "Domain record <strong>" . htmlspecialchars($domName) . "</strong> (#{$newDomId}) added successfully!";
            }
        }
    } elseif ($action === 'edit_domain') {
        $did = (int)($_POST['domain_id'] ?? 0);
        $uid = (int)($_POST['userid'] ?? 0);
        $registrar = trim($_POST['registrar'] ?? '');
        $status = trim($_POST['status'] ?? 'Active');
        $regPeriod = max(1, (int)($_POST['registrationperiod'] ?? 1));
        $regDate = trim($_POST['registrationdate'] ?? '');
        $expDate = trim($_POST['expirydate'] ?? '');
        $nextDue = trim($_POST['nextduedate'] ?? '');
        $recAmount = (float)($_POST['recurringamount'] ?? 0);
        if ($did > 0 && $uid > 0) {
            $db->prepare("UPDATE tbldomains SET userid = ?, registrar = ?, status = ?, registrationperiod = ?, registrationdate = ?, expirydate = ?, nextduedate = ?, nextinvoicedate = ?, recurringamount = ? WHERE id = ?")
               ->execute([$uid, $registrar, $status, $regPeriod, $regDate, $expDate, $nextDue, $nextDue, $recAmount, $did]);
            $msg = "Domain #{$did} updated successfully!";
        }
    } elseif ($action === 'renew_bdwebs') {
        $did = (int)($_POST['domain_id'] ?? 0);
        $dStmt = $db->prepare("SELECT * FROM tbldomains WHERE id = ? LIMIT 1");
        $dStmt->execute([$did]);
        $dom = $dStmt->fetch();
        if ($dom) {
            $modFile = dirname(__DIR__) . '/modules/registrars/BdwebsReseller/BdwebsReseller.php';
            if (file_exists($modFile)) {
                require_once $modFile;
                $regOptions = getBdwebsConfig($db);
                $domName = strtolower(trim($dom['domain']));
                $dotPos = strpos($domName, '.');
                $regParams = array_merge($regOptions, [
                    'domainid' => $did,
                    'domainname' => $domName,
                    'sld' => $dotPos !== false ? substr($domName, 0, $dotPos) : $domName,
                    'tld' => $dotPos !== false ? substr($domName, $dotPos + 1) : '',
                    'regperiod' => 1,
                ]);
                $res = BdwebsReseller_RenewDomain($regParams);
                if (is_array($res) && !empty($res['error'])) {
                    $err = "Upstream renewal failed: " . $res['error'];
                } else {
                    $baseExp = (!empty($dom['expirydate']) && $dom['expirydate'] !== '0000-00-00') ? $dom['expirydate'] : date('Y-m-d');
                    $newExp = date('Y-m-d', strtotime($baseExp . ' +1 year'));
                    $db->prepare("UPDATE tbldomains SET expirydate = ?, nextduedate = ?, nextinvoicedate = ?, status = 'Active' WHERE id = ?")
                       ->execute([$newExp, $newExp, $newExp, $did]);
                    $msg = "Domain {$domName} renewed upstream for 1 year! New expiry: {$newExp}.";
                }
            } else {
                $err = "BdwebsReseller module not found.";
            }
        }
    } elseif ($action === 'update_status') {
        $did = (int)$_POST['domain_id'];
        $newStatus = trim($_POST['status']);
        $valid = ['Active', 'Pending', 'Expired', 'Cancelled', 'Fraud'];
        if (in_array($newStatus, $valid)) {
            $db->prepare("UPDATE tbldomains SET status = ? WHERE id = ?")->execute([$newStatus, $did]);
            $msg = "Domain #{$did} status updated to {$newStatus}.";
        }
    } elseif ($action === 'register_bdwebs') {
        $did = (int)$_POST['domain_id'];
        $dStmt = $db->prepare("SELECT d.*, c.firstname, c.lastname, c.companyname, c.email, c.address1, c.address2, c.city, c.state, c.postcode, c.country, c.phonenumber, c.tax_id FROM tbldomains d JOIN tblclients c ON d.userid = c.id WHERE d.id = ? LIMIT 1");
        $dStmt->execute([$did]);
        $dom = $dStmt->fetch();

        if ($dom) {
            $domainName = strtolower(trim($dom['domain']));
            $regOptions = getBdwebsConfig($db);

            $ns1 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver1'")->fetchColumn() ?: 'us6.myfastdns.com';
            $ns2 = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'DefaultNameserver2'")->fetchColumn() ?: 'us7.myfastdns.com';

            $regParams = array_merge($regOptions, [
                'domainid' => $did,
                'domainname' => $domainName,
                'regperiod' => $dom['registrationperiod'] ?: 1,
                'dnsmanagement' => $dom['dnsmanagement'],
                'emailforwarding' => $dom['emailforwarding'],
                'idprotection' => $dom['idprotection'],
                'firstname' => $dom['firstname'] ?? '',
                'lastname' => $dom['lastname'] ?? '',
                'companyname' => $dom['companyname'] ?? '',
                'email' => $dom['email'] ?? '',
                'address1' => $dom['address1'] ?? '',
                'address2' => $dom['address2'] ?? '',
                'city' => $dom['city'] ?? '',
                'state' => $dom['state'] ?? '',
                'postcode' => $dom['postcode'] ?? '',
                'country' => $dom['country'] ?? 'BD',
                'phonenumber' => $dom['phonenumber'] ?? '',
                'tax_id' => $dom['tax_id'] ?? '',
                'ns1' => $ns1,
                'ns2' => $ns2,
                'ns3' => '',
                'ns4' => '',
                'additionalfields' => []
            ]);

            $modFile = dirname(__DIR__) . '/modules/registrars/BdwebsReseller/BdwebsReseller.php';
            if (file_exists($modFile)) {
                require_once $modFile;
            }

            try {
                $regRes = BdwebsReseller_RegisterDomain($regParams);
                if ($regRes === 'success' || (is_array($regRes) && empty($regRes['error']))) {
                    $expYears = (int)($dom['registrationperiod'] ?: 1);
                    $expDate = date('Y-m-d', strtotime("+{$expYears} year"));
                    $db->prepare("UPDATE tbldomains SET status = 'Active', registrar = 'BdwebsReseller', registrationdate = CURDATE(), expirydate = ?, nextduedate = ?, additionalnotes = '' WHERE id = ?")->execute([$expDate, $expDate, $did]);

                    try {
                        BdwebsReseller_SaveNameservers($regParams);
                    } catch (\Throwable $nse) {}

                    $msg = "Domain {$domainName} registered successfully at BDWebs! Expiry date set to {$expDate}.";
                } else {
                    $errMsg = is_array($regRes) ? ($regRes['error'] ?? json_encode($regRes)) : (string)$regRes;
                    $err = "BDWebs registration failed: " . $errMsg;
                    $db->prepare("UPDATE tbldomains SET additionalnotes = ? WHERE id = ?")->execute(["Registration failed: " . $errMsg, $did]);
                }
            } catch (\Throwable $e) {
                $err = "Error registering domain: " . $e->getMessage();
            }
        }
    } elseif ($action === 'sync_registrar') {
        $did = (int)$_POST['domain_id'];
        $dStmt = $db->prepare("SELECT * FROM tbldomains WHERE id = ? LIMIT 1");
        $dStmt->execute([$did]);
        $dom = $dStmt->fetch();

        if ($dom && !empty($dom['registrar'])) {
            $regName = $dom['registrar'];
            $modFile = dirname(__DIR__) . "/modules/registrars/{$regName}/{$regName}.php";
            if (file_exists($modFile)) {
                require_once $modFile;
            }

            $regOptions = getBdwebsConfig($db);
            $params = array_merge($regOptions, [
                'domainname' => $dom['domain'],
                'domain' => $dom['domain']
            ]);

            try {
                $fn = "{$regName}_Sync";
                if (function_exists($fn)) {
                    $res = $fn($params);
                    if (is_array($res) && !empty($res['active'])) {
                        $upSql = "UPDATE tbldomains SET status = 'Active'";
                        $upParams = [];
                        if (!empty($res['expirydate'])) {
                            $upSql .= ", expirydate = ?, nextduedate = ?";
                            $upParams[] = $res['expirydate'];
                            $upParams[] = $res['expirydate'];
                        }
                        $upSql .= " WHERE id = ?";
                        $upParams[] = $did;
                        $db->prepare($upSql)->execute($upParams);
                        $msg = "Domain {$dom['domain']} successfully synced from {$regName}!";
                    } else {
                        $err = "Sync reported inactive or error: " . json_encode($res);
                    }
                } else {
                    $cfg = Configuration::create($params);
                    $call = new GetDomainInformation($cfg, ['domain' => $dom['domain']]);
                    $res = $call->process();
                    if (!empty($res['registrationStatus'])) {
                        $newSt = (strtolower($res['registrationStatus']) === 'active') ? 'Active' : $dom['status'];
                        $exp = !empty($res['expiryDate']) ? date('Y-m-d', strtotime($res['expiryDate'])) : $dom['expirydate'];
                        $db->prepare("UPDATE tbldomains SET status = ?, expirydate = ?, nextduedate = ? WHERE id = ?")->execute([$newSt, $exp, $exp, $did]);
                        $msg = "Domain {$dom['domain']} synced from BDWebs! Status: {$newSt}, Expiry: {$exp}";
                    }
                }
            } catch (\Throwable $e) {
                $err = "Sync failed: " . $e->getMessage();
            }
        }
    } elseif ($action === 'save_bd_fields') {
        $did = (int)$_POST['domain_id'];
        $fields = $_POST['extra_fields'] ?? [];
        foreach ($fields as $fname => $fval) {
            $fval = trim($fval);
            $chk = $db->prepare("SELECT id FROM tbldomainsadditionalfields WHERE domainid = ? AND name = ?");
            $chk->execute([$did, $fname]);
            if ($chk->fetch()) {
                $db->prepare("UPDATE tbldomainsadditionalfields SET value = ? WHERE domainid = ? AND name = ?")->execute([$fval, $did, $fname]);
            } else {
                $db->prepare("INSERT INTO tbldomainsadditionalfields (domainid, name, value) VALUES (?, ?, ?)")->execute([$did, $fname, $fval]);
            }
        }
        $msg = "BD Registry additional fields saved for domain #{$did}!";
    }

    // ----------------------------------------------------
    // B. CUSTOMER DOMAIN PRICING ACTIONS (SINGLE & BULK)
    // ----------------------------------------------------
    elseif ($action === 'update_customer_tld_pricing') {
        $tldId = (int)($_POST['tld_id'] ?? 0);
        $autoreg = trim($_POST['autoreg'] ?? 'BdwebsReseller');
        $dns = isset($_POST['dnsmanagement']) ? 1 : 0;
        $email = isset($_POST['emailforwarding']) ? 1 : 0;
        $idp = isset($_POST['idprotection']) ? 1 : 0;
        $epp = isset($_POST['eppcode']) ? 1 : 0;

        $regPriceBdt = (float)($_POST['register_bdt'] ?? 0);
        $transPriceBdt = (float)($_POST['transfer_bdt'] ?? 0);
        $renewPriceBdt = (float)($_POST['renew_bdt'] ?? 0);

        if ($tldId > 0 && $regPriceBdt > 0) {
            // Update tbldomainpricing
            $db->prepare("UPDATE tbldomainpricing SET autoreg = ?, dnsmanagement = ?, emailforwarding = ?, idprotection = ?, eppcode = ?, updated_at = NOW() WHERE id = ?")
               ->execute([$autoreg, $dns, $email, $idp, $epp, $tldId]);

            // Helper to update tblpricing for a type and currency
            $setTblPricing = function($type, $currId, $price1yr) use ($db, $tldId) {
                $chk = $db->prepare("SELECT id FROM tblpricing WHERE relid = ? AND type = ? AND currency = ? LIMIT 1");
                $chk->execute([$tldId, $type, $currId]);
                $row = $chk->fetch();
                $p2yr = round($price1yr * 2, 2);
                $p3yr = round($price1yr * 3, 2);
                $p4yr = round($price1yr * 4, 2);
                $p5yr = round($price1yr * 5, 2);

                if ($row) {
                    $db->prepare("UPDATE tblpricing SET msetupfee = ?, qsetupfee = ?, ssetupfee = ?, asetupfee = ?, bsetupfee = ? WHERE id = ?")
                       ->execute([$price1yr, $p2yr, $p3yr, $p4yr, $p5yr, $row['id']]);
                } else {
                    $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.00, -1.00, -1.00, -1.00, -1.00, -1.00, 0.00)")
                       ->execute([$type, $currId, $tldId, $price1yr, $p2yr, $p3yr, $p4yr, $p5yr]);
                }
            };

            // Currency 2: BDT
            $setTblPricing('domainregister', 2, $regPriceBdt);
            $setTblPricing('domaintransfer', 2, $transPriceBdt);
            $setTblPricing('domainrenew', 2, $renewPriceBdt);

            // Currency 1: USD (auto-converted via exchange rate)
            $regPriceUsd = round($regPriceBdt * $usdRate, 2);
            $transPriceUsd = round($transPriceBdt * $usdRate, 2);
            $renewPriceUsd = round($renewPriceBdt * $usdRate, 2);
            $setTblPricing('domainregister', 1, $regPriceUsd);
            $setTblPricing('domaintransfer', 1, $transPriceUsd);
            $setTblPricing('domainrenew', 1, $renewPriceUsd);

            $msg = "Customer pricing for TLD #{$tldId} updated successfully (BDT {$regPriceBdt} / USD {$regPriceUsd})!";
        } else {
            $err = "Invalid pricing values provided.";
        }
        $tab = 'pricing';
    } elseif ($action === 'bulk_update_customer_pricing') {
        $selectedIds = $_POST['selected_tlds'] ?? [];
        $adjType = $_POST['adj_type'] ?? 'percent_increase'; // percent_increase, percent_decrease, fixed_increase, fixed_decrease, set_fixed
        $adjVal = (float)($_POST['adj_value'] ?? 0);
        $targetField = $_POST['target_field'] ?? 'all'; // register, transfer, renew, all

        if (empty($selectedIds)) {
            $err = "No TLDs selected for bulk pricing update.";
        } else {
            $count = 0;
            foreach ($selectedIds as $tldId) {
                $tldId = (int)$tldId;
                if ($tldId <= 0) continue;

                $types = ($targetField === 'all') ? ['domainregister', 'domaintransfer', 'domainrenew'] : ['domain' . $targetField];
                foreach ($types as $typ) {
                    $currP = $db->prepare("SELECT id, msetupfee FROM tblpricing WHERE relid = ? AND type = ? AND currency = 2 LIMIT 1");
                    $currP->execute([$tldId, $typ]);
                    $row = $currP->fetch();
                    $oldPrice = $row ? (float)$row['msetupfee'] : 0.0;
                    $newPrice = $oldPrice;

                    if ($adjType === 'percent_increase') {
                        $newPrice = round($oldPrice * (1 + ($adjVal / 100)), 2);
                    } elseif ($adjType === 'percent_decrease') {
                        $newPrice = max(1.0, round($oldPrice * (1 - ($adjVal / 100)), 2));
                    } elseif ($adjType === 'fixed_increase') {
                        $newPrice = round($oldPrice + $adjVal, 2);
                    } elseif ($adjType === 'fixed_decrease') {
                        $newPrice = max(1.0, round($oldPrice - $adjVal, 2));
                    } elseif ($adjType === 'set_fixed') {
                        $newPrice = $adjVal;
                    }

                    if ($newPrice > 0) {
                        $p2yr = round($newPrice * 2, 2);
                        $p3yr = round($newPrice * 3, 2);
                        $p4yr = round($newPrice * 4, 2);
                        $p5yr = round($newPrice * 5, 2);

                        if ($row) {
                            $db->prepare("UPDATE tblpricing SET msetupfee = ?, qsetupfee = ?, ssetupfee = ?, asetupfee = ?, bsetupfee = ? WHERE id = ?")
                               ->execute([$newPrice, $p2yr, $p3yr, $p4yr, $p5yr, $row['id']]);
                        } else {
                            $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES (?, 2, ?, ?, ?, ?, ?, ?, 0.00, -1.00, -1.00, -1.00, -1.00, -1.00, 0.00)")
                               ->execute([$typ, $tldId, $newPrice, $p2yr, $p3yr, $p4yr, $p5yr]);
                        }

                        // Also update USD (Currency 1)
                        $usdPrice = round($newPrice * $usdRate, 2);
                        $u2yr = round($usdPrice * 2, 2);
                        $u3yr = round($usdPrice * 3, 2);
                        $u4yr = round($usdPrice * 4, 2);
                        $u5yr = round($usdPrice * 5, 2);
                        $chkU = $db->prepare("SELECT id FROM tblpricing WHERE relid = ? AND type = ? AND currency = 1 LIMIT 1");
                        $chkU->execute([$tldId, $typ]);
                        $rowU = $chkU->fetch();
                        if ($rowU) {
                            $db->prepare("UPDATE tblpricing SET msetupfee = ?, qsetupfee = ?, ssetupfee = ?, asetupfee = ?, bsetupfee = ? WHERE id = ?")
                               ->execute([$usdPrice, $u2yr, $u3yr, $u4yr, $u5yr, $rowU['id']]);
                        } else {
                            $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES (?, 1, ?, ?, ?, ?, ?, ?, 0.00, -1.00, -1.00, -1.00, -1.00, -1.00, 0.00)")
                               ->execute([$typ, $tldId, $usdPrice, $u2yr, $u3yr, $u4yr, $u5yr]);
                        }
                    }
                }
                $count++;
            }
            $msg = "Bulk customer pricing update applied across {$count} TLDs successfully!";
        }
        $tab = 'pricing';
    } elseif ($action === 'add_new_tld') {
        $ext = strtolower(trim($_POST['extension'] ?? ''));
        if (!str_starts_with($ext, '.')) $ext = '.' . $ext;
        $autoreg = trim($_POST['autoreg'] ?? 'BdwebsReseller');
        $regPrice = (float)($_POST['register_bdt'] ?? 1400);
        $transPrice = (float)($_POST['transfer_bdt'] ?? 1400);
        $renewPrice = (float)($_POST['renew_bdt'] ?? 1800);

        $chk = $db->prepare("SELECT id FROM tbldomainpricing WHERE extension = ? LIMIT 1");
        $chk->execute([$ext]);
        if ($chk->fetch()) {
            $err = "TLD extension {$ext} already exists in domain pricing.";
        } else {
            $maxOrder = (int)$db->query("SELECT MAX(`order`) FROM tbldomainpricing")->fetchColumn() + 1;
            $db->prepare("INSERT INTO tbldomainpricing (extension, dnsmanagement, emailforwarding, idprotection, eppcode, autoreg, `order`, `group`, grace_period, grace_period_fee, redemption_grace_period, redemption_grace_period_fee, created_at, updated_at) VALUES (?, 1, 1, 1, 1, ?, ?, '', -1, 0.00, -1, 0.00, NOW(), NOW())")
               ->execute([$ext, $autoreg, $maxOrder]);
            $newTldId = (int)$db->lastInsertId();

            foreach ([['domainregister', $regPrice], ['domaintransfer', $transPrice], ['domainrenew', $renewPrice]] as $item) {
                $typ = $item[0];
                $bdt = $item[1];
                $usd = round($bdt * $usdRate, 2);
                $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES (?, 2, ?, ?, ?, ?, ?, ?, 0.00, -1.00, -1.00, -1.00, -1.00, -1.00, 0.00)")
                   ->execute([$typ, $newTldId, $bdt, $bdt*2, $bdt*3, $bdt*4, $bdt*5]);
                $db->prepare("INSERT INTO tblpricing (type, currency, relid, msetupfee, qsetupfee, ssetupfee, asetupfee, bsetupfee, tsetupfee, monthly, quarterly, semiannually, annually, biennially, triennially) VALUES (?, 1, ?, ?, ?, ?, ?, ?, 0.00, -1.00, -1.00, -1.00, -1.00, -1.00, 0.00)")
                   ->execute([$typ, $newTldId, $usd, $usd*2, $usd*3, $usd*4, $usd*5]);
            }
            $msg = "New TLD {$ext} added with default pricing successfully!";
        }
        $tab = 'pricing';
    }

    // ----------------------------------------------------
    // C. RESELLER GROUPS & RESELLER PRICING (BULK & SINGLE)
    // ----------------------------------------------------
    elseif ($action === 'create_reseller_group') {
        $name = trim($_POST['group_name'] ?? '');
        $desc = trim($_POST['group_desc'] ?? '');
        $discount = (float)($_POST['discount_percent'] ?? 0);

        if (!empty($name)) {
            $db->prepare("INSERT INTO mod_domainsreseller_groups (name, description, discount_percent, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())")
               ->execute([$name, $desc, $discount]);
            $newGroupId = (int)$db->lastInsertId();

            // Optionally auto-populate group pricing based on discount percent
            if ($discount > 0) {
                $defaultP = $db->query("SELECT * FROM mod_domainsreseller_pricing WHERE group_id = 0 AND client_id = 0")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($defaultP as $dp) {
                    $mult = (1 - ($discount / 100));
                    $rReg = max(1.0, round($dp['register'] * $mult, 2));
                    $rRenew = max(1.0, round($dp['renew'] * $mult, 2));
                    $rTrans = max(1.0, round($dp['transfer'] * $mult, 2));
                    $db->prepare("INSERT INTO mod_domainsreseller_pricing (extension, currency_id, group_id, client_id, register, renew, transfer, created_at, updated_at) VALUES (?, ?, ?, 0, ?, ?, ?, NOW(), NOW())")
                       ->execute([$dp['extension'], $dp['currency_id'], $newGroupId, $rReg, $rRenew, $rTrans]);
                }
            }
            $msg = "Reseller Group '{$name}' created with {$discount}% discount tier!";
        } else {
            $err = "Group name is required.";
        }
        $tab = 'resellers';
    } elseif ($action === 'edit_reseller_group') {
        $gid = (int)($_POST['group_id'] ?? 0);
        $name = trim($_POST['group_name'] ?? '');
        $desc = trim($_POST['group_desc'] ?? '');
        $discount = (float)($_POST['discount_percent'] ?? 0);

        if ($gid > 0 && !empty($name)) {
            $db->prepare("UPDATE mod_domainsreseller_groups SET name = ?, description = ?, discount_percent = ?, updated_at = NOW() WHERE id = ?")
               ->execute([$name, $desc, $discount, $gid]);
            $msg = "Reseller Group #{$gid} updated successfully!";
        }
        $tab = 'resellers';
    } elseif ($action === 'delete_reseller_group') {
        $gid = (int)($_POST['group_id'] ?? 0);
        if ($gid > 0) {
            $db->prepare("DELETE FROM mod_domainsreseller_groups WHERE id = ?")->execute([$gid]);
            $db->prepare("DELETE FROM mod_domainsreseller_pricing WHERE group_id = ?")->execute([$gid]);
            $db->prepare("UPDATE mod_domainsreseller_clients SET group_id = 0 WHERE group_id = ?")->execute([$gid]);
            $msg = "Reseller Group #{$gid} and its associated group prices deleted. Members reset to default.";
        }
        $tab = 'resellers';
    } elseif ($action === 'assign_reseller_group') {
        $clientId = (int)($_POST['client_id'] ?? 0);
        $groupId = (int)($_POST['group_id'] ?? 0);
        if ($clientId > 0) {
            $chk = $db->prepare("SELECT id FROM mod_domainsreseller_clients WHERE client_id = ?");
            $chk->execute([$clientId]);
            if ($chk->fetch()) {
                $db->prepare("UPDATE mod_domainsreseller_clients SET group_id = ?, updated_at = NOW() WHERE client_id = ?")
                   ->execute([$groupId, $clientId]);
            } else {
                $key = strtoupper(bin2hex(random_bytes(16)));
                $db->prepare("INSERT INTO mod_domainsreseller_clients (client_id, group_id, api_key, allowed_ips, status, setup_fee_paid, invoice_id, created_at, updated_at) VALUES (?, ?, ?, '*', 'active', 1, 0, NOW(), NOW())")
                   ->execute([$clientId, $groupId, $key]);
            }
            $msg = "Reseller Client #{$clientId} successfully assigned to Group #{$groupId}!";
        }
        $tab = 'resellers';
    } elseif ($action === 'update_single_reseller_price') {
        $ext = trim($_POST['extension'] ?? '');
        $targetType = $_POST['target_type'] ?? 'default'; // default, group, client
        $targetId = (int)($_POST['target_id'] ?? 0);

        $regBdt = (float)($_POST['register_bdt'] ?? 0);
        $renewBdt = (float)($_POST['renew_bdt'] ?? 0);
        $transBdt = (float)($_POST['transfer_bdt'] ?? 0);

        $gid = ($targetType === 'group') ? $targetId : 0;
        $cid = ($targetType === 'client') ? $targetId : 0;

        if (!empty($ext) && $regBdt > 0) {
            // Helper for mod_domainsreseller_pricing upsert
            $saveResellerPricingRow = function($currId, $reg, $ren, $tra) use ($db, $ext, $gid, $cid) {
                $chk = $db->prepare("SELECT id FROM mod_domainsreseller_pricing WHERE extension = ? AND currency_id = ? AND group_id = ? AND client_id = ? LIMIT 1");
                $chk->execute([$ext, $currId, $gid, $cid]);
                $row = $chk->fetch();
                if ($row) {
                    $db->prepare("UPDATE mod_domainsreseller_pricing SET register = ?, renew = ?, transfer = ?, updated_at = NOW() WHERE id = ?")
                       ->execute([$reg, $ren, $tra, $row['id']]);
                } else {
                    $db->prepare("INSERT INTO mod_domainsreseller_pricing (extension, currency_id, group_id, client_id, register, renew, transfer, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                       ->execute([$ext, $currId, $gid, $cid, $reg, $ren, $tra]);
                }
            };

            // Currency 2: BDT
            $saveResellerPricingRow(2, $regBdt, $renewBdt, $transBdt);

            // Currency 1: USD (auto-converted)
            $regUsd = round($regBdt * $usdRate, 2);
            $renUsd = round($renewBdt * $usdRate, 2);
            $traUsd = round($transBdt * $usdRate, 2);
            $saveResellerPricingRow(1, $regUsd, $renUsd, $traUsd);

            $msg = "Reseller price for {$ext} updated successfully (Register: TK {$regBdt}, Renew: TK {$renewBdt})!";
        } else {
            $err = "Invalid reseller pricing values.";
        }
        $tab = 'resellers';
    } elseif ($action === 'bulk_update_reseller_pricing') {
        $selectedExts = $_POST['selected_extensions'] ?? [];
        $targetType = $_POST['target_type'] ?? 'default';
        $targetId = (int)($_POST['target_id'] ?? 0);
        $gid = ($targetType === 'group') ? $targetId : 0;
        $cid = ($targetType === 'client') ? $targetId : 0;

        $adjType = $_POST['adj_type'] ?? 'percent_decrease'; // percent_decrease, percent_increase, fixed_decrease, fixed_increase, set_fixed, from_customer
        $adjVal = (float)($_POST['adj_value'] ?? 0);
        $targetField = $_POST['target_field'] ?? 'all'; // register, renew, transfer, all

        if (empty($selectedExts)) {
            $err = "No TLD extensions selected for bulk reseller pricing update.";
        } else {
            $count = 0;
            foreach ($selectedExts as $ext) {
                $ext = trim($ext);
                if (empty($ext)) continue;

                // Fetch current reseller row (or fallback to customer price)
                $curStmt = $db->prepare("SELECT * FROM mod_domainsreseller_pricing WHERE extension = ? AND currency_id = 2 AND group_id = ? AND client_id = ? LIMIT 1");
                $curStmt->execute([$ext, $gid, $cid]);
                $rRow = $curStmt->fetch();

                if (!$rRow) {
                    // Fallback to default reseller or customer pricing
                    $curDef = $db->prepare("SELECT * FROM mod_domainsreseller_pricing WHERE extension = ? AND currency_id = 2 AND group_id = 0 AND client_id = 0 LIMIT 1");
                    $curDef->execute([$ext]);
                    $rRow = $curDef->fetch();
                }

                $reg = $rRow ? (float)$rRow['register'] : 1300.0;
                $ren = $rRow ? (float)$rRow['renew'] : 1800.0;
                $tra = $rRow ? (float)$rRow['transfer'] : 1500.0;

                // If calculating from customer price
                if ($adjType === 'from_customer') {
                    $tldRow = $db->prepare("SELECT id FROM tbldomainpricing WHERE extension = ? LIMIT 1");
                    $tldRow->execute([$ext]);
                    $tId = $tldRow->fetchColumn();
                    if ($tId) {
                        $cReg = (float)($db->query("SELECT msetupfee FROM tblpricing WHERE relid = {$tId} AND type = 'domainregister' AND currency = 2 LIMIT 1")->fetchColumn() ?: $reg);
                        $cRen = (float)($db->query("SELECT msetupfee FROM tblpricing WHERE relid = {$tId} AND type = 'domainrenew' AND currency = 2 LIMIT 1")->fetchColumn() ?: $ren);
                        $cTra = (float)($db->query("SELECT msetupfee FROM tblpricing WHERE relid = {$tId} AND type = 'domaintransfer' AND currency = 2 LIMIT 1")->fetchColumn() ?: $tra);

                        $discMult = max(0.5, (1 - ($adjVal / 100)));
                        $reg = round($cReg * $discMult, 2);
                        $ren = round($cRen * $discMult, 2);
                        $tra = round($cTra * $discMult, 2);
                    }
                } else {
                    $applyChange = function($val) use ($adjType, $adjVal) {
                        if ($adjType === 'percent_increase') return round($val * (1 + ($adjVal / 100)), 2);
                        if ($adjType === 'percent_decrease') return max(1.0, round($val * (1 - ($adjVal / 100)), 2));
                        if ($adjType === 'fixed_increase') return round($val + $adjVal, 2);
                        if ($adjType === 'fixed_decrease') return max(1.0, round($val - $adjVal, 2));
                        if ($adjType === 'set_fixed') return $adjVal;
                        return $val;
                    };

                    if ($targetField === 'all' || $targetField === 'register') $reg = $applyChange($reg);
                    if ($targetField === 'all' || $targetField === 'renew') $ren = $applyChange($ren);
                    if ($targetField === 'all' || $targetField === 'transfer') $tra = $applyChange($tra);
                }

                // Upsert BDT
                $chk = $db->prepare("SELECT id FROM mod_domainsreseller_pricing WHERE extension = ? AND currency_id = 2 AND group_id = ? AND client_id = ? LIMIT 1");
                $chk->execute([$ext, $gid, $cid]);
                $existId = $chk->fetchColumn();
                if ($existId) {
                    $db->prepare("UPDATE mod_domainsreseller_pricing SET register = ?, renew = ?, transfer = ?, updated_at = NOW() WHERE id = ?")
                       ->execute([$reg, $ren, $tra, $existId]);
                } else {
                    $db->prepare("INSERT INTO mod_domainsreseller_pricing (extension, currency_id, group_id, client_id, register, renew, transfer, created_at, updated_at) VALUES (?, 2, ?, ?, ?, ?, ?, NOW(), NOW())")
                       ->execute([$ext, $gid, $cid, $reg, $ren, $tra]);
                }

                // Upsert USD
                $usdReg = round($reg * $usdRate, 2);
                $usdRen = round($renew * $usdRate, 2);
                $usdTra = round($tra * $usdRate, 2);
                $chkU = $db->prepare("SELECT id FROM mod_domainsreseller_pricing WHERE extension = ? AND currency_id = 1 AND group_id = ? AND client_id = ? LIMIT 1");
                $chkU->execute([$ext, $gid, $cid]);
                $existU = $chkU->fetchColumn();
                if ($existU) {
                    $db->prepare("UPDATE mod_domainsreseller_pricing SET register = ?, renew = ?, transfer = ?, updated_at = NOW() WHERE id = ?")
                       ->execute([$usdReg, $usdRen, $usdTra, $existU]);
                } else {
                    $db->prepare("INSERT INTO mod_domainsreseller_pricing (extension, currency_id, group_id, client_id, register, renew, transfer, created_at, updated_at) VALUES (?, 1, ?, ?, ?, ?, ?, NOW(), NOW())")
                       ->execute([$ext, $gid, $cid, $usdReg, $usdRen, $usdTra]);
                }
                $count++;
            }
            $msg = "Bulk reseller pricing applied to {$count} TLDs successfully!";
        }
        $tab = 'resellers';
    }
}

// ==========================================
// DATA PREPARATION FOR VIEWS
// ==========================================

// 1. Registered Domains Listing Data
$clientId = isset($_GET['client_id']) ? (int)$_GET['client_id'] : 0;
$statusFilter = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT d.*, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email, c.companyname
    FROM tbldomains d
    LEFT JOIN tblclients c ON d.userid = c.id
    WHERE 1=1
";
$params = [];
if ($clientId > 0) { $sql .= " AND d.userid = ?"; $params[] = $clientId; }
if (!empty($statusFilter)) { $sql .= " AND d.status = ?"; $params[] = $statusFilter; }
if (!empty($search)) {
    $sql .= " AND (d.domain LIKE ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.email LIKE ?)";
    $term = "%{$search}%";
    $params = array_merge($params, [$term, $term, $term, $term]);
}
$sql .= " ORDER BY d.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$domains = $stmt->fetchAll();

$allClients = $db->query("SELECT id, firstname, lastname, email FROM tblclients ORDER BY firstname ASC")->fetchAll();

$domainIds = array_column($domains, 'id');
$extraFieldsByDomain = [];
if (!empty($domainIds)) {
    $in = implode(',', array_map('intval', $domainIds));
    $afRows = $db->query("SELECT domainid, name, value FROM tbldomainsadditionalfields WHERE domainid IN ($in)")->fetchAll();
    foreach ($afRows as $af) {
        $extraFieldsByDomain[$af['domainid']][$af['name']] = $af['value'];
    }
}

// 2. Customer Pricing Data (All TLDs)
$tldList = $db->query("SELECT * FROM tbldomainpricing ORDER BY `order` ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
$customerPricing = [];
foreach ($tldList as $t) {
    $pRows = $db->query("SELECT type, msetupfee FROM tblpricing WHERE relid = {$t['id']} AND currency = 2 AND type IN ('domainregister', 'domaintransfer', 'domainrenew')")->fetchAll(PDO::FETCH_KEY_PAIR);
    $customerPricing[$t['id']] = [
        'register' => (float)($pRows['domainregister'] ?? 0),
        'transfer' => (float)($pRows['domaintransfer'] ?? 0),
        'renew' => (float)($pRows['domainrenew'] ?? 0),
    ];
}

// 3. Reseller Groups & Reseller Pricing Data
$resellerGroups = $db->query("SELECT g.*, (SELECT COUNT(*) FROM mod_domainsreseller_clients WHERE group_id = g.id) AS member_count FROM mod_domainsreseller_groups g ORDER BY g.id ASC")->fetchAll(PDO::FETCH_ASSOC);

$resellerClients = $db->query("
    SELECT rc.*, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email, c.companyname, g.name AS group_name
    FROM mod_domainsreseller_clients rc
    JOIN tblclients c ON rc.client_id = c.id
    LEFT JOIN mod_domainsreseller_groups g ON rc.group_id = g.id
    ORDER BY rc.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Selected Reseller Target for Pricing
$resellerTargetType = $_GET['r_target_type'] ?? 'default'; // default, group, client
$resellerTargetId = (int)($_GET['r_target_id'] ?? 0);
$selectedGid = ($resellerTargetType === 'group') ? $resellerTargetId : 0;
$selectedCid = ($resellerTargetType === 'client') ? $resellerTargetId : 0;

$resellerPricesRaw = $db->prepare("SELECT * FROM mod_domainsreseller_pricing WHERE currency_id = 2 AND group_id = ? AND client_id = ?");
$resellerPricesRaw->execute([$selectedGid, $selectedCid]);
$resellerPricingMap = [];
foreach ($resellerPricesRaw->fetchAll(PDO::FETCH_ASSOC) as $rp) {
    $resellerPricingMap[$rp['extension']] = $rp;
}

// Default reseller fallback map
$defaultResellerRaw = $db->query("SELECT * FROM mod_domainsreseller_pricing WHERE currency_id = 2 AND group_id = 0 AND client_id = 0")->fetchAll(PDO::FETCH_ASSOC);
$defaultResellerMap = [];
foreach ($defaultResellerRaw as $dr) {
    $defaultResellerMap[$dr['extension']] = $dr;
}

// 4. Reseller API Logs Data
$totalApiLogs = 0;
$apiLogs = [];
$apiSearch = trim($_GET['log_q'] ?? '');
$apiStatus = trim($_GET['log_status'] ?? '');
try {
    $db->exec("CREATE TABLE IF NOT EXISTS `mod_domainsreseller_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `client_id` int(11) DEFAULT NULL,
        `action` varchar(128) NOT NULL,
        `domain` varchar(255) DEFAULT NULL,
        `ip_address` varchar(45) DEFAULT NULL,
        `request_payload` text DEFAULT NULL,
        `response_payload` text DEFAULT NULL,
        `status_code` varchar(32) DEFAULT NULL,
        `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `client_id` (`client_id`),
        KEY `action` (`action`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $totalApiLogs = (int)$db->query("SELECT COUNT(*) FROM mod_domainsreseller_logs")->fetchColumn();
    if ($tab === 'api_logs') {
        $logSql = "
            SELECT l.*, CONCAT(c.firstname, ' ', c.lastname) AS client_name, c.email AS client_email, c.companyname
            FROM mod_domainsreseller_logs l
            LEFT JOIN tblclients c ON l.client_id = c.id
            WHERE 1=1
        ";
        $logParams = [];
        if (!empty($apiSearch)) {
            $logSql .= " AND (l.action LIKE ? OR l.domain LIKE ? OR l.ip_address LIKE ? OR c.email LIKE ? OR c.firstname LIKE ?)";
            $term = "%{$apiSearch}%";
            $logParams = array_merge($logParams, [$term, $term, $term, $term, $term]);
        }
        if (!empty($apiStatus)) {
            $logSql .= " AND l.status_code = ?";
            $logParams[] = $apiStatus;
        }
        $logSql .= " ORDER BY l.id DESC LIMIT 200";
        $logStmt = $db->prepare($logSql);
        $logStmt->execute($logParams);
        $apiLogs = $logStmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\Throwable $e) {}

// Stats
$totalDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains")->fetchColumn();
$activeDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE status = 'Active'")->fetchColumn();
$pendingDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE status = 'Pending'")->fetchColumn();
$expiredDomains = (int)$db->query("SELECT COUNT(*) FROM tbldomains WHERE status = 'Expired'")->fetchColumn();

AdminLayout::header("Domains & Pricing Management");
?>

<!-- ==========================================
     TOP HEADER & TABS NAVIGATION
     ========================================== -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Domain Operations Hub</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Automated BDWebs provisioning, customer pricing &amp; wholesale reseller tier manager</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="registrars.php" class="btn-topbar" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-network-wired text-primary"></i> Registrar API Setup
        </a>
        <?php if ($tab === 'pricing'): ?>
            <button type="button" onclick="document.getElementById('addTldModal').style.display='flex'" class="btn-primary-admin">
                <i class="fas fa-plus-circle"></i> Add New TLD
            </button>
        <?php elseif ($tab === 'resellers'): ?>
            <button type="button" onclick="document.getElementById('createGroupModal').style.display='flex'" class="btn-primary-admin" style="background: #0284c7;">
                <i class="fas fa-layer-group"></i> Create Reseller Group
            </button>
        <?php elseif ($tab === 'api_logs'): ?>
            <a href="domains.php?tab=api_logs" class="btn-topbar" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-sync-alt"></i> Refresh API Logs
            </a>
            <form method="POST" action="domains.php?tab=api_logs" style="margin:0;" onsubmit="return confirm('Clear ALL Reseller API logs? This cannot be undone.');">
                <input type="hidden" name="action" value="clear_api_logs">
                <button type="submit" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                    <i class="fas fa-trash-alt"></i> Clear API Logs
                </button>
            </form>
        <?php else: ?>
            <button type="button" onclick="document.getElementById('addDomainModal').style.display='flex'" class="btn-primary-admin">
                <i class="fas fa-plus-circle"></i> Add Domain Record
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Tabs Bar -->
<div style="display: flex; gap: 8px; border-bottom: 2px solid #e2e8f0; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="domains.php?tab=domains" style="padding: 12px 20px; font-size: 14px; font-weight: 700; text-decoration: none; color: <?= $tab === 'domains' ? '#00b074' : '#64748b' ?>; border-bottom: 3px solid <?= $tab === 'domains' ? '#00b074' : 'transparent' ?>; margin-bottom: -2px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-globe"></i> Registered Domains <span style="background: <?= $tab === 'domains' ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $tab === 'domains' ? '#15803d' : '#475569' ?>; padding: 2px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800;"><?= $totalDomains ?></span>
    </a>
    <a href="domains.php?tab=pricing" style="padding: 12px 20px; font-size: 14px; font-weight: 700; text-decoration: none; color: <?= $tab === 'pricing' ? '#00b074' : '#64748b' ?>; border-bottom: 3px solid <?= $tab === 'pricing' ? '#00b074' : 'transparent' ?>; margin-bottom: -2px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-tags"></i> Customer Pricing (Bulk &amp; Single) <span style="background: <?= $tab === 'pricing' ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $tab === 'pricing' ? '#15803d' : '#475569' ?>; padding: 2px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800;"><?= count($tldList) ?> TLDs</span>
    </a>
    <a href="domains.php?tab=resellers" style="padding: 12px 20px; font-size: 14px; font-weight: 700; text-decoration: none; color: <?= $tab === 'resellers' ? '#0284c7' : '#64748b' ?>; border-bottom: 3px solid <?= $tab === 'resellers' ? '#0284c7' : 'transparent' ?>; margin-bottom: -2px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-users-cog"></i> Reseller Groups &amp; Wholesale Pricing <span style="background: <?= $tab === 'resellers' ? '#e0f2fe' : '#f1f5f9' ?>; color: <?= $tab === 'resellers' ? '#0369a1' : '#475569' ?>; padding: 2px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800;"><?= count($resellerGroups) ?> Groups</span>
    </a>
    <a href="domains.php?tab=api_logs" style="padding: 12px 20px; font-size: 14px; font-weight: 700; text-decoration: none; color: <?= $tab === 'api_logs' ? '#8b5cf6' : '#64748b' ?>; border-bottom: 3px solid <?= $tab === 'api_logs' ? '#8b5cf6' : 'transparent' ?>; margin-bottom: -2px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-terminal"></i> Reseller API Logs <span style="background: <?= $tab === 'api_logs' ? '#ede9fe' : '#f1f5f9' ?>; color: <?= $tab === 'api_logs' ? '#6d28d9' : '#475569' ?>; padding: 2px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800;"><?= $totalApiLogs ?></span>
    </a>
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

<!-- ==============================================================================
     TAB 1: REGISTERED DOMAINS LISTING
     ============================================================================== -->
<?php if ($tab === 'domains'): ?>
    <!-- Stats Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 16px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-globe"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 600; color: #64748b; text-transform: uppercase;">Total Domains</div>
                <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?= number_format($totalDomains) ?></div>
            </div>
        </div>

        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 16px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 600; color: #64748b; text-transform: uppercase;">Active Domains</div>
                <div style="font-size: 20px; font-weight: 800; color: #16a34a;"><?= number_format($activeDomains) ?></div>
            </div>
        </div>

        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 16px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #fffbeb; color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 600; color: #64748b; text-transform: uppercase;">Pending Registration</div>
                <div style="font-size: 20px; font-weight: 800; color: #d97706;"><?= number_format($pendingDomains) ?></div>
            </div>
        </div>

        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 16px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #fef2f2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 600; color: #64748b; text-transform: uppercase;">Expired</div>
                <div style="font-size: 20px; font-weight: 800; color: #dc2626;"><?= number_format($expiredDomains) ?></div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="domains.php" style="display: flex; gap: 12px; flex-wrap: wrap;">
            <input type="hidden" name="tab" value="domains">
            <div style="flex: 2; min-width: 220px;">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search domain name, client name or email..." class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
            </div>
            <div style="flex: 1; min-width: 160px;">
                <select name="status" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="">All Statuses</option>
                    <option value="Active" <?= $statusFilter === 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Pending" <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Expired" <?= $statusFilter === 'Expired' ? 'selected' : '' ?>>Expired</option>
                    <option value="Cancelled" <?= $statusFilter === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 180px;">
                <select name="client_id" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="0">All Clients</option>
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $clientId === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn-topbar" style="height: 38px;"><i class="fas fa-filter mr-1"></i> Filter</button>
                <?php if (!empty($search) || !empty($statusFilter) || $clientId > 0): ?>
                    <a href="domains.php?tab=domains" class="btn-topbar" style="height: 38px; text-decoration: none; display: inline-flex; align-items: center;">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Domains Table -->
    <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 15px; font-weight: 800; color: #0f172a;">All Registered Domains (<?= count($domains) ?>)</div>
        </div>
        <div class="table-responsive">
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; text-align: left; color: #475569;">
                        <th style="padding: 12px 16px;">Domain Name</th>
                        <th style="padding: 12px 16px;">Client</th>
                        <th style="padding: 12px 16px;">Registrar</th>
                        <th style="padding: 12px 16px;">Registration Date</th>
                        <th style="padding: 12px 16px;">Expiry Date</th>
                        <th style="padding: 12px 16px;">Recurring Fee</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($domains)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fas fa-globe" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                                No domain records matching your criteria.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($domains as $d): ?>
                            <?php
                            $isBd = (substr($d['domain'], -3) === '.bd' || str_contains($d['domain'], '.bd'));
                            $statusBg = '#dcfce7'; $statusFg = '#16a34a';
                            if ($d['status'] === 'Pending') { $statusBg = '#fef3c7'; $statusFg = '#d97706'; }
                            elseif ($d['status'] === 'Expired') { $statusBg = '#fee2e2'; $statusFg = '#dc2626'; }
                            elseif ($d['status'] === 'Cancelled') { $statusBg = '#f1f5f9'; $statusFg = '#64748b'; }
                            $extra = $extraFieldsByDomain[$d['id']] ?? [];
                            ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 16px;">
                                    <div style="font-weight: 800; color: #0f172a; font-size: 14px; display: flex; align-items: center; gap: 6px;">
                                        <a href="http://<?= htmlspecialchars($d['domain']) ?>" target="_blank" style="color: #0f172a; text-decoration: none;">
                                            <?= htmlspecialchars($d['domain']) ?>
                                        </a>
                                        <a href="http://<?= htmlspecialchars($d['domain']) ?>" target="_blank" style="color: #94a3b8; font-size: 11px;"><i class="fas fa-external-link-alt"></i></a>
                                        <?php if ($isBd): ?>
                                            <span style="background: #fef3c7; color: #b45309; padding: 1px 6px; border-radius: 4px; font-size: 10.5px; font-weight: 800;">.BD Registry</span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">
                                        ID: #<?= $d['id'] ?> | Term: <?= $d['registrationperiod'] ?> Year(s)
                                    </div>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <div style="font-weight: 700; color: #334155;">
                                        <a href="clients.php?id=<?= $d['userid'] ?>" style="color: #00b074; text-decoration: none;">
                                            <?= htmlspecialchars($d['client_name'] ?: 'Guest / Deleted') ?>
                                        </a>
                                    </div>
                                    <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($d['client_email']) ?></div>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: #f8fafc; border: 1px solid #cbd5e1; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700; color: #334155;">
                                        <?= htmlspecialchars($d['registrar'] ?: 'None') ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 16px;"><?= htmlspecialchars($d['registrationdate'] ?: '-') ?></td>
                                <td style="padding: 12px 16px; font-weight: 600; color: #334155;"><?= htmlspecialchars($d['expirydate'] ?: '-') ?></td>
                                <td style="padding: 12px 16px; font-weight: 800; color: #0f172a;">TK <?= number_format((float)$d['recurringamount'], 2) ?></td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: <?= $statusBg ?>; color: <?= $statusFg ?>; padding: 4px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 700;">
                                        <?= htmlspecialchars($d['status']) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; gap: 5px;">
                                        <?php if ($d['status'] === 'Pending' || empty($d['registrar']) || $d['registrar'] === 'BdwebsReseller'): ?>
                                            <form method="POST" action="domains.php?tab=domains" style="margin: 0;" onsubmit="return confirm('Register <?= htmlspecialchars($d['domain']) ?> upstream at BDWebs now?');">
                                                <input type="hidden" name="action" value="register_bdwebs">
                                                <input type="hidden" name="domain_id" value="<?= $d['id'] ?>">
                                                <button type="submit" class="btn-topbar" style="background: #00b074; color: #fff; font-size: 11.5px; padding: 4px 8px; border-radius: 6px;" title="1-Click BDWebs Register">
                                                    <i class="fas fa-play"></i> Register
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="POST" action="domains.php?tab=domains" style="margin: 0;" onsubmit="return confirm('Renew <?= htmlspecialchars($d['domain']) ?> upstream at BDWebs for 1 year?');">
                                            <input type="hidden" name="action" value="renew_bdwebs">
                                            <input type="hidden" name="domain_id" value="<?= $d['id'] ?>">
                                            <button type="submit" class="btn-topbar" style="font-size: 11.5px; padding: 4px 8px; border-radius: 6px; color: #0284c7;" title="Renew 1 Year Upstream">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </form>

                                        <button type="button" onclick='openEditDomainModal(<?= json_encode([
                                            "id" => (int)$d["id"],
                                            "userid" => (int)$d["userid"],
                                            "domain" => $d["domain"],
                                            "registrar" => $d["registrar"],
                                            "status" => $d["status"],
                                            "registrationperiod" => (int)$d["registrationperiod"],
                                            "registrationdate" => $d["registrationdate"],
                                            "expirydate" => $d["expirydate"],
                                            "nextduedate" => $d["nextduedate"],
                                            "recurringamount" => (float)$d["recurringamount"]
                                        ]) ?>)' class="btn-topbar" style="font-size: 11.5px; padding: 4px 8px; border-radius: 6px; color: #475569;" title="Edit Domain">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form method="POST" action="domains.php?tab=domains" style="margin: 0;">
                                            <input type="hidden" name="action" value="sync_registrar">
                                            <input type="hidden" name="domain_id" value="<?= $d['id'] ?>">
                                            <button type="submit" class="btn-topbar" style="font-size: 11.5px; padding: 4px 8px; border-radius: 6px;" title="Sync from Registrar">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>

                                        <?php if ($isBd): ?>
                                            <button type="button" onclick="openBdFieldsModal(<?= $d['id'] ?>, '<?= htmlspecialchars($d['domain']) ?>', <?= htmlspecialchars(json_encode($extra)) ?>)" class="btn-topbar" style="font-size: 11.5px; padding: 4px 8px; border-radius: 6px; color: #b45309;" title="Manage .BD Registry Extra Info">
                                                <i class="fas fa-id-card"></i> .BD
                                            </button>
                                        <?php endif; ?>

                                        <!-- Status Changer Dropdown -->
                                        <form method="POST" action="domains.php?tab=domains" style="margin: 0; display: inline-block;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="domain_id" value="<?= $d['id'] ?>">
                                            <select name="status" onchange="this.form.submit()" style="padding: 3px 6px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 11.5px; background: #fff; color: #334155; font-weight: 700;">
                                                <option value="Active" <?= $d['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                                                <option value="Pending" <?= $d['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="Expired" <?= $d['status'] === 'Expired' ? 'selected' : '' ?>>Expired</option>
                                                <option value="Cancelled" <?= $d['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<!-- ==============================================================================
     TAB 2: CUSTOMER DOMAIN PRICING (BULK & SINGLE)
     ============================================================================== -->
<?php elseif ($tab === 'pricing'): ?>
    <!-- Bulk Pricing Action Box -->
    <div class="card-box" style="background: #ffffff; border: 1.5px solid #00b074; border-radius: 12px; padding: 18px 22px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0, 176, 116, 0.05);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #ecfdf5; color: #00b074; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Bulk Customer Pricing Editor</h3>
                    <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">Select TLD extensions below and apply percentage or fixed price adjustments in 1-click.</p>
                </div>
            </div>
            <div>
                <span style="font-size: 12px; font-weight: 700; color: #00b074; background: #ecfdf5; padding: 4px 10px; border-radius: 20px;">
                    Active Currency: Bangladeshi Taka (TK / BDT) &amp; USD
                </span>
            </div>
        </div>

        <form method="POST" action="domains.php?tab=pricing" id="bulkCustomerForm">
            <input type="hidden" name="action" value="bulk_update_customer_pricing">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 2; min-width: 200px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Adjustment Operation</label>
                    <select name="adj_type" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 600;">
                        <option value="percent_increase">Increase by Percentage (%)</option>
                        <option value="percent_decrease">Decrease by Percentage (%)</option>
                        <option value="fixed_increase">Increase by Fixed BDT Amount (+TK)</option>
                        <option value="fixed_decrease">Decrease by Fixed BDT Amount (-TK)</option>
                        <option value="set_fixed">Set to Fixed Price (TK)</option>
                    </select>
                </div>

                <div style="flex: 1; min-width: 140px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Value (% or TK)</label>
                    <input type="number" step="0.01" name="adj_value" required placeholder="e.g. 5 or 100" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                </div>

                <div style="flex: 1.5; min-width: 170px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Target Action</label>
                    <select name="target_field" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 600;">
                        <option value="all">All (Registration, Renew, Transfer)</option>
                        <option value="register">Registration Only</option>
                        <option value="renew">Renewal Only</option>
                        <option value="transfer">Transfer Only</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-primary-admin" style="padding: 9px 18px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;" onclick="return confirm('Apply bulk price changes to selected TLDs?');">
                        <i class="fas fa-check-double"></i> Apply Bulk Update
                    </button>
                </div>
            </div>

            <!-- TLD Selection Controls -->
            <div style="display: flex; gap: 10px; align-items: center; margin-top: 14px; padding-top: 10px; border-top: 1px dashed #e2e8f0;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" id="selectAllCustomerTlds" onchange="toggleCustomerTldCheckboxes(this)"> Select All TLDs (<span id="selectedCustomerCount">0</span> selected)
                </label>
                <span style="color: #cbd5e1;">|</span>
                <button type="button" class="btn-topbar" style="padding: 2px 8px; font-size: 11px;" onclick="selectPopularCustomerTlds(['.com','.net','.org','.xyz','.info','.biz'])">Select Popular</button>
                <button type="button" class="btn-topbar" style="padding: 2px 8px; font-size: 11px;" onclick="selectBdCustomerTlds()">Select .BD TLDs</button>
                <button type="button" class="btn-topbar" style="padding: 2px 8px; font-size: 11px;" onclick="deselectAllCustomerTlds()">Clear Selection</button>
            </div>
    </div>

    <!-- Customer Pricing Table -->
    <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 15px; font-weight: 800; color: #0f172a;">Customer TLD Pricing Master List (<?= count($tldList) ?> Extensions)</div>
            <div style="font-size: 12px; color: #64748b;">Prices displayed in Bangladeshi Taka (TK / BDT)</div>
        </div>

        <div class="table-responsive">
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; text-align: left; color: #475569;">
                        <th style="padding: 12px 14px; width: 40px; text-align: center;">#</th>
                        <th style="padding: 12px 14px;">Extension</th>
                        <th style="padding: 12px 14px;">Registrar</th>
                        <th style="padding: 12px 14px;">1-Yr Register</th>
                        <th style="padding: 12px 14px;">1-Yr Transfer</th>
                        <th style="padding: 12px 14px;">1-Yr Renewal</th>
                        <th style="padding: 12px 14px;">Included Addons</th>
                        <th style="padding: 12px 14px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tldList as $t): ?>
                        <?php 
                        $prices = $customerPricing[$t['id']] ?? ['register' => 0, 'transfer' => 0, 'renew' => 0];
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px 14px; text-align: center;">
                                <input type="checkbox" name="selected_tlds[]" value="<?= $t['id'] ?>" class="customer-tld-cb" onchange="updateCustomerSelectedCount()" form="bulkCustomerForm">
                            </td>
                            <td style="padding: 10px 14px;">
                                <strong style="font-size: 14px; color: #0f172a;"><?= htmlspecialchars($t['extension']) ?></strong>
                            </td>
                            <td style="padding: 10px 14px;">
                                <span style="background: #f1f5f9; color: #334155; padding: 2px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 700;">
                                    <?= htmlspecialchars($t['autoreg'] ?: 'BdwebsReseller') ?>
                                </span>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 800; color: #0f172a;">
                                TK <?= number_format($prices['register'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 600; color: #475569;">
                                TK <?= number_format($prices['transfer'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 700; color: #0284c7;">
                                TK <?= number_format($prices['renew'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px;">
                                <div style="display: flex; gap: 4px; font-size: 10.5px; font-weight: 700;">
                                    <?php if ($t['dnsmanagement']): ?><span style="background: #ecfdf5; color: #15803d; padding: 1px 5px; border-radius: 3px;">DNS</span><?php endif; ?>
                                    <?php if ($t['emailforwarding']): ?><span style="background: #eff6ff; color: #1d4ed8; padding: 1px 5px; border-radius: 3px;">Email</span><?php endif; ?>
                                    <?php if ($t['idprotection']): ?><span style="background: #fef3c7; color: #b45309; padding: 1px 5px; border-radius: 3px;">ID Protect</span><?php endif; ?>
                                    <?php if ($t['eppcode']): ?><span style="background: #f1f5f9; color: #475569; padding: 1px 5px; border-radius: 3px;">EPP</span><?php endif; ?>
                                </div>
                            </td>
                            <td style="padding: 10px 14px; text-align: right;">
                                <button type="button" class="btn-topbar" style="padding: 4px 10px; font-size: 12px; font-weight: 700;" onclick="openSingleCustomerPricingModal(<?= htmlspecialchars(json_encode($t)) ?>, <?= htmlspecialchars(json_encode($prices)) ?>)">
                                    <i class="fas fa-edit"></i> Edit Single
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </form> <!-- end of bulkCustomerForm -->
    </div>

<!-- ==============================================================================
     TAB 3: RESELLER GROUPS & RESELLER WHOLESALE PRICING
     ============================================================================== -->
<?php elseif ($tab === 'resellers'): ?>
    <!-- Reseller Groups Management Header Section -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px;">
        <!-- Groups List -->
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Reseller Discount Groups</h3>
                    <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">Create custom reseller tiers (e.g. Gold, VIP) with automated discounts</p>
                </div>
                <button type="button" onclick="document.getElementById('createGroupModal').style.display='flex'" class="btn-primary-admin" style="padding: 6px 12px; font-size: 12px; background: #0284c7;">
                    <i class="fas fa-plus"></i> New Group
                </button>
            </div>

            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse; font-size: 12.5px;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; color: #475569;">
                            <th style="padding: 8px 10px;">Group Name</th>
                            <th style="padding: 8px 10px;">Description</th>
                            <th style="padding: 8px 10px;">Discount Tier</th>
                            <th style="padding: 8px 10px;">Resellers</th>
                            <th style="padding: 8px 10px; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Default General Group -->
                        <tr style="border-bottom: 1px solid #f1f5f9; background: <?= ($selectedGid === 0 && $resellerTargetType === 'default') ? '#f0fdf4' : '' ?>;">
                            <td style="padding: 8px 10px;">
                                <strong style="color: #0f172a;">Default Resellers</strong>
                            </td>
                            <td style="padding: 8px 10px; color: #64748b;">Standard base wholesale rate for all approved resellers</td>
                            <td style="padding: 8px 10px;"><span style="background: #f1f5f9; color: #334155; padding: 2px 6px; border-radius: 4px; font-weight: 700;">Base Rate</span></td>
                            <td style="padding: 8px 10px; font-weight: 700; color: #00b074;">All Active</td>
                            <td style="padding: 8px 10px; text-align: right;">
                                <a href="domains.php?tab=resellers&r_target_type=default&r_target_id=0" class="btn-topbar" style="padding: 3px 8px; font-size: 11px;">
                                    View Prices &rarr;
                                </a>
                            </td>
                        </tr>

                        <?php if (empty($resellerGroups)): ?>
                            <tr>
                                <td colspan="5" style="padding: 16px; text-align: center; color: #94a3b8;">
                                    No custom groups created yet. Click "New Group" to add a VIP tier!
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($resellerGroups as $rg): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9; background: ($selectedGid === (int)$rg['id'] && $resellerTargetType === 'group') ? '#eff6ff' : '' ?>;">
                                    <td style="padding: 8px 10px;">
                                        <strong style="color: #0284c7;"><?= htmlspecialchars($rg['name']) ?></strong>
                                    </td>
                                    <td style="padding: 8px 10px; color: #64748b;"><?= htmlspecialchars($rg['description'] ?: '-') ?></td>
                                    <td style="padding: 8px 10px;">
                                        <span style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 10px; font-weight: 800;">
                                            <?= number_format((float)$rg['discount_percent'], 1) ?>% Off
                                        </span>
                                    </td>
                                    <td style="padding: 8px 10px; font-weight: 800; color: #0f172a;"><?= $rg['member_count'] ?> Reseller(s)</td>
                                    <td style="padding: 8px 10px; text-align: right; white-space: nowrap;">
                                        <a href="domains.php?tab=resellers&r_target_type=group&r_target_id=<?= $rg['id'] ?>" class="btn-topbar" style="padding: 3px 8px; font-size: 11px;">
                                            Set Prices
                                        </a>
                                        <button type="button" class="btn-topbar" style="padding: 3px 6px; font-size: 11px; color: #dc2626;" onclick="deleteGroup(<?= $rg['id'] ?>, '<?= htmlspecialchars($rg['name']) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Member Assignment Card -->
        <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Assign Reseller to Group</h3>
            <p style="font-size: 12px; color: #64748b; margin: 0 0 14px 0;">Move authorized resellers into VIP/Gold groups.</p>

            <form method="POST" action="domains.php?tab=resellers">
                <input type="hidden" name="action" value="assign_reseller_group">
                <div style="margin-bottom: 12px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Select Reseller</label>
                    <select name="client_id" required class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;">
                        <?php foreach ($resellerClients as $rc): ?>
                            <option value="<?= $rc['client_id'] ?>">
                                <?= htmlspecialchars($rc['client_name']) ?> (<?= htmlspecialchars($rc['client_email']) ?>) <?= !empty($rc['group_name']) ? '[' . htmlspecialchars($rc['group_name']) . ']' : '[Default]' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 14px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Target Group</label>
                    <select name="group_id" class="form-control" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;">
                        <option value="0">Default Reseller (Base Tier)</option>
                        <?php foreach ($resellerGroups as $rg): ?>
                            <option value="<?= $rg['id'] ?>"><?= htmlspecialchars($rg['name']) ?> (<?= $rg['discount_percent'] ?>% Off)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-primary-admin" style="width: 100%; justify-content: center; font-size: 12.5px; padding: 8px;">
                    <i class="fas fa-user-tag"></i> Update Reseller Group
                </button>
            </form>
        </div>
    </div>

    <!-- Reseller Pricing Target Selector & Bulk Tool -->
    <div class="card-box" style="background: #ffffff; border: 1.5px solid #0284c7; border-radius: 12px; padding: 18px 22px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.05);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Reseller Wholesale Pricing &amp; Bulk Tool</h3>
                    <p style="font-size: 12.5px; color: #64748b; margin: 2px 0 0 0;">
                        Currently Editing: 
                        <strong style="color: #0284c7;">
                            <?php 
                            if ($resellerTargetType === 'group') {
                                foreach ($resellerGroups as $rg) { if ($rg['id'] == $resellerTargetId) echo htmlspecialchars($rg['name']) . " (" . $rg['discount_percent'] . "% Tier)"; }
                            } elseif ($resellerTargetType === 'client') {
                                echo "Individual Reseller Client #{$resellerTargetId}";
                            } else {
                                echo "Default Wholesale Resellers (group_id = 0)";
                            }
                            ?>
                        </strong>
                    </p>
                </div>
            </div>

            <!-- Switch Target Dropdown -->
            <form method="GET" action="domains.php" style="display: flex; gap: 8px; align-items: center;">
                <input type="hidden" name="tab" value="resellers">
                <label style="font-size: 12px; font-weight: 700; color: #475569;">Switch Scope:</label>
                <select name="r_target_type" id="rTargetType" onchange="this.form.submit()" style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; font-weight: 700;">
                    <option value="default" <?= $resellerTargetType === 'default' ? 'selected' : '' ?>>Default Wholesale Resellers</option>
                    <optgroup label="Reseller Groups">
                        <?php foreach ($resellerGroups as $rg): ?>
                            <option value="group" data-id="<?= $rg['id'] ?>" <?= ($resellerTargetType === 'group' && $resellerTargetId == $rg['id']) ? 'selected' : '' ?>>
                                Group: <?= htmlspecialchars($rg['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                </select>
                <?php if ($resellerTargetType === 'group'): ?>
                    <input type="hidden" name="r_target_id" value="<?= $resellerTargetId ?>">
                <?php endif; ?>
            </form>
        </div>

        <!-- Bulk Reseller Action Form -->
        <form method="POST" action="domains.php?tab=resellers" id="bulkResellerForm">
            <input type="hidden" name="action" value="bulk_update_reseller_pricing">
            <input type="hidden" name="target_type" value="<?= htmlspecialchars($resellerTargetType) ?>">
            <input type="hidden" name="target_id" value="<?= $resellerTargetId ?>">

            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 2; min-width: 200px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Bulk Operation</label>
                    <select name="adj_type" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 600;">
                        <option value="from_customer">Auto-Discount from Customer Price (% Off)</option>
                        <option value="percent_decrease">Decrease Current Reseller Price by %</option>
                        <option value="percent_increase">Increase Current Reseller Price by %</option>
                        <option value="fixed_decrease">Decrease by Fixed BDT (-TK)</option>
                        <option value="fixed_increase">Increase by Fixed BDT (+TK)</option>
                        <option value="set_fixed">Set Fixed Reseller Price (TK)</option>
                    </select>
                </div>

                <div style="flex: 1; min-width: 140px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Value (% or TK)</label>
                    <input type="number" step="0.01" name="adj_value" required placeholder="e.g. 8 or 100" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                </div>

                <div style="flex: 1.5; min-width: 170px;">
                    <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Target Action</label>
                    <select name="target_field" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 600;">
                        <option value="all">All (Registration, Renew, Transfer)</option>
                        <option value="register">Registration Only</option>
                        <option value="renew">Renewal Only</option>
                        <option value="transfer">Transfer Only</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-primary-admin" style="background: #0284c7; padding: 9px 18px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;" onclick="return confirm('Apply bulk changes to selected reseller TLDs?');">
                        <i class="fas fa-bolt"></i> Update Reseller Rates
                    </button>
                </div>
            </div>

            <!-- TLD Checkbox Selector -->
            <div style="display: flex; gap: 10px; align-items: center; margin-top: 14px; padding-top: 10px; border-top: 1px dashed #e2e8f0;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <input type="checkbox" id="selectAllResellerTlds" onchange="toggleResellerTldCheckboxes(this)"> Select All TLDs (<span id="selectedResellerCount">0</span> selected)
                </label>
                <span style="color: #cbd5e1;">|</span>
                <button type="button" class="btn-topbar" style="padding: 2px 8px; font-size: 11px;" onclick="selectPopularResellerTlds(['.com','.net','.org','.xyz','.info','.biz'])">Popular Extensions</button>
                <button type="button" class="btn-topbar" style="padding: 2px 8px; font-size: 11px;" onclick="deselectAllResellerTlds()">Clear Selection</button>
            </div>
    </div>

    <!-- Reseller Pricing Table -->
    <div class="card-box" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 15px; font-weight: 800; color: #0f172a;">Wholesale Reseller Pricing Grid (BDT)</div>
            <div style="font-size: 12px; color: #64748b;">Includes customer retail price comparison for margin visibility</div>
        </div>

        <div class="table-responsive">
            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; text-align: left; color: #475569;">
                        <th style="padding: 10px 14px; width: 40px; text-align: center;">#</th>
                        <th style="padding: 10px 14px;">TLD Extension</th>
                        <th style="padding: 10px 14px;">Reseller Register (TK)</th>
                        <th style="padding: 10px 14px;">Customer Price (TK)</th>
                        <th style="padding: 10px 14px;">Reseller Renew (TK)</th>
                        <th style="padding: 10px 14px;">Reseller Transfer (TK)</th>
                        <th style="padding: 10px 14px;">Tier Status</th>
                        <th style="padding: 10px 14px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tldList as $t): ?>
                        <?php 
                        $ext = $t['extension'];
                        $isCustomScope = isset($resellerPricingMap[$ext]);
                        $rPrice = $isCustomScope ? $resellerPricingMap[$ext] : ($defaultResellerMap[$ext] ?? ['register' => 0, 'renew' => 0, 'transfer' => 0]);
                        $cPrice = $customerPricing[$t['id']] ?? ['register' => 0, 'renew' => 0, 'transfer' => 0];
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px 14px; text-align: center;">
                                <input type="checkbox" name="selected_extensions[]" value="<?= htmlspecialchars($ext) ?>" class="reseller-tld-cb" onchange="updateResellerSelectedCount()" form="bulkResellerForm">
                            </td>
                            <td style="padding: 10px 14px;">
                                <strong style="font-size: 14px; color: #0f172a;"><?= htmlspecialchars($ext) ?></strong>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 800; color: #0284c7;">
                                TK <?= number_format((float)$rPrice['register'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px; color: #64748b;">
                                TK <?= number_format($cPrice['register'], 2) ?>
                                <?php if ($cPrice['register'] > (float)$rPrice['register'] && (float)$rPrice['register'] > 0): ?>
                                    <span style="font-size: 11px; font-weight: 800; color: #15803d; margin-left: 4px;">
                                        (-TK <?= number_format($cPrice['register'] - (float)$rPrice['register'], 0) ?>)
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 700; color: #334155;">
                                TK <?= number_format((float)$rPrice['renew'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px; font-weight: 700; color: #334155;">
                                TK <?= number_format((float)$rPrice['transfer'], 2) ?>
                            </td>
                            <td style="padding: 10px 14px;">
                                <?php if ($isCustomScope): ?>
                                    <span style="background: #e0f2fe; color: #0369a1; padding: 2px 7px; border-radius: 4px; font-size: 11px; font-weight: 800;">Group Custom</span>
                                <?php else: ?>
                                    <span style="background: #f1f5f9; color: #64748b; padding: 2px 7px; border-radius: 4px; font-size: 11px; font-weight: 700;">Base Wholesale</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 10px 14px; text-align: right;">
                                <button type="button" class="btn-topbar" style="padding: 4px 10px; font-size: 12px; font-weight: 700;" onclick="openSingleResellerPricingModal('<?= htmlspecialchars($ext) ?>', <?= (float)$rPrice['register'] ?>, <?= (float)$rPrice['renew'] ?>, <?= (float)$rPrice['transfer'] ?>)">
                                    <i class="fas fa-edit"></i> Edit Price
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </form>
    </div>

<!-- ==============================================================================
     TAB 4: RESELLER API ACTIVITY LOGS
     ============================================================================== -->
<?php elseif ($tab === 'api_logs'): ?>
    <!-- Reseller API Logs Content -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="card-box" style="padding: 18px; border-left: 4px solid #8b5cf6;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total API Calls</div>
            <div style="font-size: 24px; font-weight: 800; color: #0f172a; margin-top: 4px;"><?= $totalApiLogs ?></div>
            <div style="font-size: 12px; color: #8b5cf6; margin-top: 4px;"><i class="fas fa-terminal"></i> All recorded requests</div>
        </div>
        <div class="card-box" style="padding: 18px; border-left: 4px solid #00b074;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Successful Calls</div>
            <div style="font-size: 24px; font-weight: 800; color: #00b074; margin-top: 4px;">
                <?= count(array_filter($apiLogs, fn($l) => in_array($l['status_code'], ['200', '201', 'success']))) ?>
            </div>
            <div style="font-size: 12px; color: #16a34a; margin-top: 4px;"><i class="fas fa-check-circle"></i> Status 200 OK</div>
        </div>
        <div class="card-box" style="padding: 18px; border-left: 4px solid #ef4444;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Recent Errors</div>
            <div style="font-size: 24px; font-weight: 800; color: #ef4444; margin-top: 4px;">
                <?= count(array_filter($apiLogs, fn($l) => !in_array($l['status_code'], ['200', '201', 'success']) && !empty($l['status_code']))) ?>
            </div>
            <div style="font-size: 12px; color: #ef4444; margin-top: 4px;"><i class="fas fa-exclamation-triangle"></i> Review required</div>
        </div>
        <div class="card-box" style="padding: 18px; border-left: 4px solid #0284c7;">
            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Active Resellers</div>
            <div style="font-size: 24px; font-weight: 800; color: #0284c7; margin-top: 4px;">
                <?= count(array_unique(array_filter(array_column($apiLogs, 'client_id')))) ?>
            </div>
            <div style="font-size: 12px; color: #0284c7; margin-top: 4px;"><i class="fas fa-users"></i> Calling API</div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-box" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="domains.php" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="tab" value="api_logs">
            <div style="flex: 1; min-width: 250px;">
                <input type="text" name="log_q" value="<?= htmlspecialchars($apiSearch) ?>" placeholder="Search by Action, Domain, IP, Client Email..." class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
            </div>
            <div>
                <select name="log_status" class="form-control" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="">All Status Codes</option>
                    <option value="200" <?= $apiStatus === '200' ? 'selected' : '' ?>>200 OK</option>
                    <option value="400" <?= $apiStatus === '400' ? 'selected' : '' ?>>400 Bad Request</option>
                    <option value="401" <?= $apiStatus === '401' ? 'selected' : '' ?>>401 Unauthorized</option>
                    <option value="500" <?= $apiStatus === '500' ? 'selected' : '' ?>>500 Error</option>
                </select>
            </div>
            <button type="submit" class="btn-primary-admin" style="padding: 8px 16px;">
                <i class="fas fa-search"></i> Filter Logs
            </button>
            <?php if (!empty($apiSearch) || !empty($apiStatus)): ?>
                <a href="domains.php?tab=api_logs" class="btn-topbar" style="padding: 8px 14px; text-decoration: none;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="card-box" style="padding: 0; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <strong style="font-size: 15px; color: #0f172a;"><i class="fas fa-list"></i> Recent Reseller API Activity (Latest 200)</strong>
            <span style="font-size: 12.5px; color: #64748b;">Live endpoint monitoring &amp; audit trail</span>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #475569; font-weight: 700;">
                    <tr>
                        <th style="padding: 12px 16px;">#ID / Date</th>
                        <th style="padding: 12px 16px;">Reseller</th>
                        <th style="padding: 12px 16px;">Action / Endpoint</th>
                        <th style="padding: 12px 16px;">Target Domain</th>
                        <th style="padding: 12px 16px;">Client IP</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px; text-align: right;">Payload</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($apiLogs)): ?>
                        <tr>
                            <td colspan="7" style="padding: 30px; text-align: center; color: #64748b;">
                                <i class="fas fa-terminal" style="font-size: 32px; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                                No reseller API activity logs recorded yet. Incoming requests from Faridpur Web Host modules will appear here automatically.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($apiLogs as $l): ?>
                            <?php 
                            $stCode = $l['status_code'] ?? '200';
                            $stColor = ($stCode == '200' || $stCode == '201' || $stCode == 'success') ? '#15803d' : '#b91c1c';
                            $stBg = ($stCode == '200' || $stCode == '201' || $stCode == 'success') ? '#dcfce7' : '#fee2e2';
                            ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 16px; white-space: nowrap;">
                                    <strong style="color: #0f172a;">#<?= $l['id'] ?></strong>
                                    <div style="font-size: 11.5px; color: #64748b;"><?= htmlspecialchars($l['created_at']) ?></div>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <?php if (!empty($l['client_id'])): ?>
                                        <a href="clientsummary.php?id=<?= $l['client_id'] ?>" style="color: #0284c7; font-weight: 700; text-decoration: none;">
                                            <?= htmlspecialchars($l['client_name'] ?: 'Reseller #' . $l['client_id']) ?>
                                        </a>
                                        <div style="font-size: 11px; color: #64748b;"><?= htmlspecialchars($l['client_email']) ?></div>
                                    <?php else: ?>
                                        <span style="color: #94a3b8; font-style: italic;">Anonymous / Unauth</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <span style="font-family: monospace; font-size: 12px; font-weight: 700; color: #0f172a; background: #f1f5f9; padding: 3px 8px; border-radius: 6px;">
                                        <?= htmlspecialchars($l['action']) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 16px; font-weight: 600; color: #334155;">
                                    <?= htmlspecialchars($l['domain'] ?: '-') ?>
                                </td>
                                <td style="padding: 12px 16px; font-family: monospace; font-size: 12px; color: #64748b;">
                                    <?= htmlspecialchars($l['ip_address'] ?: '-') ?>
                                </td>
                                <td style="padding: 12px 16px;">
                                    <span style="background: <?= $stBg ?>; color: <?= $stColor ?>; padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 800;">
                                        <?= htmlspecialchars($stCode) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                                    <button type="button" class="btn-topbar" style="padding: 4px 10px; font-size: 11.5px; font-weight: 700;" onclick='openApiPayloadModal(<?= $l['id'] ?>, <?= json_encode($l['action']) ?>, <?= json_encode($l['domain'] ?? '') ?>, <?= json_encode($l['request_payload'] ?? '') ?>, <?= json_encode($l['response_payload'] ?? '') ?>)'>
                                        <i class="fas fa-code"></i> Inspect
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- ==============================================================================
     MODALS
     ============================================================================== -->

<!-- Modal: Single Customer TLD Edit -->
<div id="singleCustomerPricingModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 480px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Edit TLD: <span id="mExtName" style="color: #00b074;"></span></h3>
            <button type="button" onclick="document.getElementById('singleCustomerPricingModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="domains.php?tab=pricing">
            <input type="hidden" name="action" value="update_customer_tld_pricing">
            <input type="hidden" name="tld_id" id="mCustTldId" value="">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">1-Year Registration (TK)</label>
                    <input type="number" step="0.01" name="register_bdt" id="mCustRegBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">1-Year Renewal (TK)</label>
                    <input type="number" step="0.01" name="renew_bdt" id="mCustRenewBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">1-Year Transfer (TK)</label>
                    <input type="number" step="0.01" name="transfer_bdt" id="mCustTransferBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Upstream Registrar</label>
                    <select name="autoreg" id="mCustAutoreg" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                        <option value="BdwebsReseller">BdwebsReseller</option>
                        <option value="">None / Manual</option>
                    </select>
                </div>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 18px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 8px;">Included Free Addons:</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px; color: #475569;">
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="dnsmanagement" id="mCustDns"> DNS Management
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="emailforwarding" id="mCustEmail"> Email Forwarding
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="idprotection" id="mCustIdp"> ID Protection (Whois)
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="eppcode" id="mCustEpp"> EPP / Auth Code
                    </label>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('singleCustomerPricingModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save TLD Pricing</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Single Reseller TLD Edit -->
<div id="singleResellerPricingModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Reseller Price: <span id="mResExtName" style="color: #0284c7;"></span></h3>
            <button type="button" onclick="document.getElementById('singleResellerPricingModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="domains.php?tab=resellers">
            <input type="hidden" name="action" value="update_single_reseller_price">
            <input type="hidden" name="extension" id="mResExtInput" value="">
            <input type="hidden" name="target_type" value="<?= htmlspecialchars($resellerTargetType) ?>">
            <input type="hidden" name="target_id" value="<?= $resellerTargetId ?>">

            <div style="margin-bottom: 12px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Reseller Registration Price (TK)</label>
                <input type="number" step="0.01" name="register_bdt" id="mResRegBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; font-weight: 700;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Reseller Renewal Price (TK)</label>
                <input type="number" step="0.01" name="renew_bdt" id="mResRenewBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; font-weight: 700;">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Reseller Transfer Price (TK)</label>
                <input type="number" step="0.01" name="transfer_bdt" id="mResTransferBdt" required class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; font-weight: 700;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('singleResellerPricingModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background: #0284c7;"><i class="fas fa-save mr-1"></i> Save Reseller Rate</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Create Reseller Group -->
<div id="createGroupModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-layer-group text-primary mr-1"></i> Create Reseller Group</h3>
            <button type="button" onclick="document.getElementById('createGroupModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="domains.php?tab=resellers">
            <input type="hidden" name="action" value="create_reseller_group">

            <div style="margin-bottom: 12px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Group Name</label>
                <input type="text" name="group_name" required placeholder="e.g. Gold Reseller / VIP Tier" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Default Discount Percentage (%)</label>
                <input type="number" step="0.1" name="discount_percent" value="5.0" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
                <span style="font-size: 11px; color: #64748b;">Automatically applied to wholesale rates for this group</span>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Description / Internal Notes</label>
                <textarea name="group_desc" rows="2" placeholder="High volume partners with 50+ monthly domains" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12.5px;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('createGroupModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin" style="background: #0284c7;"><i class="fas fa-check mr-1"></i> Create Group</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Add New TLD -->
<div id="addTldModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;"><i class="fas fa-plus-circle text-primary mr-1"></i> Add New TLD Extension</h3>
            <button type="button" onclick="document.getElementById('addTldModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="domains.php?tab=pricing">
            <input type="hidden" name="action" value="add_new_tld">

            <div style="margin-bottom: 12px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Extension (e.g. .cloud, .shop)</label>
                <input type="text" name="extension" required placeholder=".cloud" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Register Price (TK)</label>
                    <input type="number" step="0.01" name="register_bdt" required placeholder="1400.00" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Renew Price (TK)</label>
                    <input type="number" step="0.01" name="renew_bdt" required placeholder="1800.00" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Transfer Price (TK)</label>
                    <input type="number" step="0.01" name="transfer_bdt" required placeholder="1400.00" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Registrar</label>
                    <select name="autoreg" class="form-control" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                        <option value="BdwebsReseller">BdwebsReseller</option>
                        <option value="">None / Manual</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('addTldModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-plus-circle mr-1"></i> Add TLD</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: .BD Fields -->
<div id="bdFieldsModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 500px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">.BD Registry Data: <span id="modalBdDomain" style="color: #00b074;"></span></h3>
            <button type="button" onclick="document.getElementById('bdFieldsModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="domains.php?tab=domains">
            <input type="hidden" name="action" value="save_bd_fields">
            <input type="hidden" name="domain_id" id="modalBdDomainId" value="">

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">National ID (NID) / Smart Card</label>
                <input type="text" name="extra_fields[NID / Smart Card Number]" id="fldNid" placeholder="10 or 17 digit NID number" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Trade License Number <span style="color: #94a3b8; font-weight: normal;">(Required for .com.bd)</span></label>
                <input type="text" name="extra_fields[Trade License Number]" id="fldTradeLicense" placeholder="Trade license number if corporate" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registrant Type</label>
                <select name="extra_fields[Registrant Type]" id="fldRegistrantType" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                    <option value="Individual">Individual (NID based)</option>
                    <option value="Company / Business">Company / Business (Trade License)</option>
                    <option value="Educational Institution">Educational Institution (.edu.bd)</option>
                    <option value="Government Organization">Government Organization (.gov.bd)</option>
                    <option value="NGO / Non-Profit">NGO / Non-Profit (.org.bd)</option>
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Institution / Entity Name</label>
                <input type="text" name="extra_fields[Company / Entity Name]" id="fldEntity" placeholder="Registered Company or School Name" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="document.getElementById('bdFieldsModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save mr-1"></i> Save Registry Fields</button>
            </div>
        </form>
    </div>
</div>

<script>
// Customer Bulk Checkboxes
function toggleCustomerTldCheckboxes(master) {
    var cbs = document.querySelectorAll('.customer-tld-cb');
    cbs.forEach(function(cb) { cb.checked = master.checked; });
    updateCustomerSelectedCount();
}

function updateCustomerSelectedCount() {
    var count = document.querySelectorAll('.customer-tld-cb:checked').length;
    var el = document.getElementById('selectedCustomerCount');
    if (el) el.innerText = count;
}

function selectPopularCustomerTlds(extList) {
    var cbs = document.querySelectorAll('.customer-tld-cb');
    cbs.forEach(function(cb) {
        var row = cb.closest('tr');
        var ext = row ? row.querySelector('strong').innerText.trim() : '';
        cb.checked = extList.includes(ext);
    });
    updateCustomerSelectedCount();
}

function selectBdCustomerTlds() {
    var cbs = document.querySelectorAll('.customer-tld-cb');
    cbs.forEach(function(cb) {
        var row = cb.closest('tr');
        var ext = row ? row.querySelector('strong').innerText.trim() : '';
        cb.checked = ext.endsWith('.bd');
    });
    updateCustomerSelectedCount();
}

function deselectAllCustomerTlds() {
    var cbs = document.querySelectorAll('.customer-tld-cb');
    cbs.forEach(function(cb) { cb.checked = false; });
    var master = document.getElementById('selectAllCustomerTlds');
    if (master) master.checked = false;
    updateCustomerSelectedCount();
}

// Reseller Bulk Checkboxes
function toggleResellerTldCheckboxes(master) {
    var cbs = document.querySelectorAll('.reseller-tld-cb');
    cbs.forEach(function(cb) { cb.checked = master.checked; });
    updateResellerSelectedCount();
}

function updateResellerSelectedCount() {
    var count = document.querySelectorAll('.reseller-tld-cb:checked').length;
    var el = document.getElementById('selectedResellerCount');
    if (el) el.innerText = count;
}

function selectPopularResellerTlds(extList) {
    var cbs = document.querySelectorAll('.reseller-tld-cb');
    cbs.forEach(function(cb) {
        var row = cb.closest('tr');
        var ext = row ? row.querySelector('strong').innerText.trim() : '';
        cb.checked = extList.includes(ext);
    });
    updateResellerSelectedCount();
}

function deselectAllResellerTlds() {
    var cbs = document.querySelectorAll('.reseller-tld-cb');
    cbs.forEach(function(cb) { cb.checked = false; });
    var master = document.getElementById('selectAllResellerTlds');
    if (master) master.checked = false;
    updateResellerSelectedCount();
}

// Modal open functions
function openSingleCustomerPricingModal(tldObj, priceObj) {
    document.getElementById('mCustTldId').value = tldObj.id;
    document.getElementById('mExtName').innerText = tldObj.extension;
    document.getElementById('mCustRegBdt').value = priceObj.register || 0;
    document.getElementById('mCustRenewBdt').value = priceObj.renew || 0;
    document.getElementById('mCustTransferBdt').value = priceObj.transfer || 0;
    document.getElementById('mCustAutoreg').value = tldObj.autoreg || 'BdwebsReseller';
    document.getElementById('mCustDns').checked = tldObj.dnsmanagement == 1;
    document.getElementById('mCustEmail').checked = tldObj.emailforwarding == 1;
    document.getElementById('mCustIdp').checked = tldObj.idprotection == 1;
    document.getElementById('mCustEpp').checked = tldObj.eppcode == 1;
    document.getElementById('singleCustomerPricingModal').style.display = 'flex';
}

function openSingleResellerPricingModal(ext, reg, ren, tra) {
    document.getElementById('mResExtName').innerText = ext;
    document.getElementById('mResExtInput').value = ext;
    document.getElementById('mResRegBdt').value = reg || 0;
    document.getElementById('mResRenewBdt').value = ren || 0;
    document.getElementById('mResTransferBdt').value = tra || 0;
    document.getElementById('singleResellerPricingModal').style.display = 'flex';
}

function openBdFieldsModal(id, domain, fields) {
    document.getElementById('modalBdDomainId').value = id;
    document.getElementById('modalBdDomain').innerText = domain;
    document.getElementById('fldNid').value = fields['NID / Smart Card Number'] || '';
    document.getElementById('fldTradeLicense').value = fields['Trade License Number'] || '';
    document.getElementById('fldRegistrantType').value = fields['Registrant Type'] || 'Individual';
    document.getElementById('fldEntity').value = fields['Company / Entity Name'] || '';
    document.getElementById('bdFieldsModal').style.display = 'flex';
}

function deleteGroup(id, name) {
    if (confirm("Are you sure you want to delete reseller group '" + name + "'? Any resellers in this group will return to default wholesale pricing.")) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'domains.php?tab=resellers';
        var actIn = document.createElement('input'); actIn.type = 'hidden'; actIn.name = 'action'; actIn.value = 'delete_reseller_group'; form.appendChild(actIn);
        var idIn = document.createElement('input'); idIn.type = 'hidden'; idIn.name = 'group_id'; idIn.value = id; form.appendChild(idIn);
        document.body.appendChild(form);
        form.submit();
    }
}

function openApiPayloadModal(id, action, domain, req, res) {
    document.getElementById('apiModalId').innerText = '#' + id;
    document.getElementById('apiModalAction').innerText = action || '-';
    document.getElementById('apiModalDomain').innerText = domain || '-';
    try {
        var rObj = typeof req === 'string' && req ? JSON.parse(req) : req;
        document.getElementById('apiModalReq').innerText = JSON.stringify(rObj, null, 2);
    } catch(e) {
        document.getElementById('apiModalReq').innerText = req || 'Empty';
    }
    try {
        var sObj = typeof res === 'string' && res ? JSON.parse(res) : res;
        document.getElementById('apiModalRes').innerText = JSON.stringify(sObj, null, 2);
    } catch(e) {
        document.getElementById('apiModalRes').innerText = res || 'Empty';
    }
    document.getElementById('apiPayloadModal').style.display = 'flex';
}
</script>

<!-- Modal: Reseller API Payload Inspector -->
<div id="apiPayloadModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 14px; max-width: 680px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); max-height: 90vh; display: flex; flex-direction: column;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">API Request Inspector <span id="apiModalId" style="color: #8b5cf6;"></span></h3>
            <button type="button" onclick="document.getElementById('apiPayloadModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>
        <div style="font-size: 13px; color: #64748b; margin-bottom: 14px;">
            Action: <strong id="apiModalAction" style="color: #0f172a;"></strong> | Target Domain: <strong id="apiModalDomain" style="color: #0f172a;"></strong>
        </div>
        <div style="overflow-y: auto; flex: 1;">
            <div style="margin-bottom: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Request Payload (JSON)</label>
                <pre id="apiModalReq" style="background: #0f172a; color: #38bdf8; padding: 12px; border-radius: 8px; font-size: 12px; font-family: monospace; white-space: pre-wrap; word-break: break-all; max-height: 200px; overflow-y: auto;"></pre>
            </div>
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Response Payload (JSON)</label>
                <pre id="apiModalRes" style="background: #0f172a; color: #4ade80; padding: 12px; border-radius: 8px; font-size: 12px; font-family: monospace; white-space: pre-wrap; word-break: break-all; max-height: 200px; overflow-y: auto;"></pre>
            </div>
        </div>
        <div style="margin-top: 18px; text-align: right;">
            <button type="button" onclick="document.getElementById('apiPayloadModal').style.display='none'" class="btn-topbar">Close</button>
        </div>
    </div>
</div>

<!-- Modal: Add Domain Record -->
<div id="addDomainModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #fff; border-radius: 14px; max-width: 560px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); max-height: 92vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                <i class="fas fa-globe" style="color: #0284c7; margin-right: 6px;"></i> Add Domain Record
            </h3>
            <button type="button" onclick="document.getElementById('addDomainModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="domains.php?tab=domains" style="margin: 0;">
            <input type="hidden" name="action" value="add_domain">
            <div style="margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Client *</label>
                <select name="userid" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <option value="">-- Select Client --</option>
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Domain Name *</label>
                <input type="text" name="domain" required placeholder="e.g. interiomax.com" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registrar</label>
                    <select name="registrar" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="BdwebsReseller" selected>BdwebsReseller</option>
                        <option value="">None</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Status</label>
                    <select name="status" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="Active" selected>Active</option>
                        <option value="Pending">Pending</option>
                        <option value="Expired">Expired</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registration Date</label>
                    <input type="date" name="registrationdate" value="<?= date('Y-m-d') ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Expiry Date</label>
                    <input type="date" name="expirydate" value="<?= date('Y-m-d', strtotime('+1 year')) ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Next Due Date</label>
                    <input type="date" name="nextduedate" value="<?= date('Y-m-d', strtotime('+1 year')) ?>" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Term (Years)</label>
                    <input type="number" name="registrationperiod" value="1" min="1" max="10" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Recurring Fee</label>
                    <input type="number" step="0.01" name="recurringamount" value="1650.00" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
            </div>
            <div style="margin-bottom: 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #0f172a; cursor: pointer; margin: 0;">
                    <input type="checkbox" name="assign_reseller" value="1" checked>
                    Also assign to client's Domain Reseller Panel (if active reseller)
                </label>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('addDomainModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> Save Domain Record</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Domain Record -->
<div id="editDomainModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #fff; border-radius: 14px; max-width: 560px; width: 100%; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); max-height: 92vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                Edit Domain: <span id="editDomTitle" style="color: #0284c7;"></span>
            </h3>
            <button type="button" onclick="document.getElementById('editDomainModal').style.display='none'" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="domains.php?tab=domains" style="margin: 0;">
            <input type="hidden" name="action" value="edit_domain">
            <input type="hidden" name="domain_id" id="editDomId" value="0">
            <div style="margin-bottom: 12px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Client</label>
                <select name="userid" id="editDomUser" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                    <?php foreach ($allClients as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['firstname'] . ' ' . $c['lastname']) ?> (<?= htmlspecialchars($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registrar</label>
                    <select name="registrar" id="editDomReg" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="BdwebsReseller">BdwebsReseller</option>
                        <option value="">None</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Status</label>
                    <select name="status" id="editDomStatus" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                        <option value="Active">Active</option>
                        <option value="Pending">Pending</option>
                        <option value="Expired">Expired</option>
                        <option value="Cancelled">Cancelled</option>
                        <option value="Fraud">Fraud</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registration Date</label>
                    <input type="date" name="registrationdate" id="editDomRegDate" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Expiry Date</label>
                    <input type="date" name="expirydate" id="editDomExpDate" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Next Due Date</label>
                    <input type="date" name="nextduedate" id="editDomDueDate" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Term (Years)</label>
                    <input type="number" name="registrationperiod" id="editDomTerm" min="1" max="10" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Recurring Fee</label>
                    <input type="number" step="0.01" name="recurringamount" id="editDomFee" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('editDomainModal').style.display='none'" class="btn-topbar">Cancel</button>
                <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> Update Domain</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEditDomainModal(d) {
    document.getElementById('editDomId').value = d.id;
    document.getElementById('editDomTitle').innerText = d.domain;
    document.getElementById('editDomUser').value = d.userid;
    document.getElementById('editDomReg').value = d.registrar || '';
    document.getElementById('editDomStatus').value = d.status || 'Active';
    document.getElementById('editDomRegDate').value = d.registrationdate || '';
    document.getElementById('editDomExpDate').value = d.expirydate || '';
    document.getElementById('editDomDueDate').value = d.nextduedate || '';
    document.getElementById('editDomTerm').value = d.registrationperiod || 1;
    document.getElementById('editDomFee').value = d.recurringamount || 0;
    document.getElementById('editDomainModal').style.display = 'flex';
}
</script>

<?php AdminLayout::footer(); ?>
