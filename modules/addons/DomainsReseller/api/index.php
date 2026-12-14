<?php
/**
 * FaridpurWebHost - Domain Reseller REST API Engine
 * High-performance, fully automated API matching the standard WHMCS/ModulesGarden DomainsReseller specification
 */

// Allow CORS if needed
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, username, token, timestamp, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Initialize WHMCS
$whmcsInit = dirname(__DIR__, 4) . '/init.php';
if (!file_exists($whmcsInit)) {
    $whmcsInit = (isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/') : '') . '/init.php';
}
if (!file_exists($whmcsInit)) {
    $whmcsInit = '/home/zhxycopb/public_html/init.php';
}
if (!file_exists($whmcsInit)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'WHMCS init file not found']);
    exit;
}
require_once $whmcsInit;

use WHMCS\Database\Capsule;

// Helper to send JSON responses
$GLOBALS['apiLogId'] = null;
function sendResponse($data, $statusCode = 200) {
    if (!empty($GLOBALS['apiLogId'])) {
        try {
            Capsule::table('mod_domainsreseller_logs')
                ->where('id', $GLOBALS['apiLogId'])
                ->update([
                    'status_code' => (int)$statusCode,
                    'response_payload' => substr(json_encode($data, JSON_UNESCAPED_SLASHES), 0, 5000)
                ]);
        } catch (\Throwable $e) {
            // Silent
        }
    }
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// 1. Extract Headers
$headers = array_change_key_case(getallheaders(), CASE_LOWER);
$username = isset($headers['username']) ? trim($headers['username']) : (isset($_SERVER['HTTP_USERNAME']) ? trim($_SERVER['HTTP_USERNAME']) : '');
$token = isset($headers['token']) ? trim($headers['token']) : (isset($_SERVER['HTTP_TOKEN']) ? trim($_SERVER['HTTP_TOKEN']) : '');

// Fallback to query/post if testing
if (empty($username) && !empty($_REQUEST['username'])) {
    $username = trim($_REQUEST['username']);
}
if (empty($token) && !empty($_REQUEST['token'])) {
    $token = trim($_REQUEST['token']);
}

// 2. Client & Reseller Lookup
if (empty($username) || empty($token)) {
    sendResponse(['success' => false, 'error' => 'Missing authorization headers: username and token required'], 401);
}

$client = Capsule::table('tblclients')->where('email', $username)->first();
if (!$client) {
    sendResponse(['success' => false, 'error' => 'Unauthorized: Reseller account not found'], 401);
}

$reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $client->id)->first();
if (!$reseller || $reseller->status !== 'active') {
    sendResponse(['success' => false, 'error' => 'Unauthorized: Reseller account is inactive or pending setup fee payment'], 403);
}

// 3. IP Whitelist Validation
$callerIp = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0] : $_SERVER['REMOTE_ADDR']);
$callerIp = trim($callerIp);

if (!empty($reseller->allowed_ips)) {
    $allowedList = array_map('trim', explode(',', $reseller->allowed_ips));
    if (!in_array($callerIp, $allowedList) && !in_array('*', $allowedList)) {
        sendResponse(['success' => false, 'error' => "Unauthorized: Caller IP ($callerIp) is not in allowed IP list"], 403);
    }
}

// 4. HMAC Token Authentication
$apiKey = $reseller->api_key;
$now = time();
$validTokens = [
    base64_encode(hash_hmac("sha256", $apiKey, "{$username}:" . gmdate("y-m-d H", $now))),
    base64_encode(hash_hmac("sha256", $apiKey, "{$username}:" . gmdate("y-m-d H", $now - 3600))),
    base64_encode(hash_hmac("sha256", $apiKey, "{$username}:" . gmdate("y-m-d H", $now + 3600))),
    // Support raw API key as backup if direct authentication mode is used
    base64_encode($apiKey),
    $apiKey
];

if (!in_array($token, $validTokens)) {
    sendResponse(['success' => false, 'error' => 'Unauthorized: Invalid authentication token or signature mismatch'], 401);
}

// 5. Parse Action and URI
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$action = '';

if (isset($_GET['action']) && strlen(trim($_GET['action'])) > 0) {
    $action = trim($_GET['action']);
} elseif (isset($_SERVER['PATH_INFO']) && strlen(trim($_SERVER['PATH_INFO'])) > 0) {
    $action = trim($_SERVER['PATH_INFO'], '/');
} elseif (strpos($requestUri, $scriptName) !== false) {
    $sub = substr($requestUri, strpos($requestUri, $scriptName) + strlen($scriptName));
    $parsedPath = parse_url($sub, PHP_URL_PATH);
    $action = $parsedPath ? trim($parsedPath, '/') : '';
}

// Fallback to strip any leading slash or query
$action = trim(parse_url($action, PHP_URL_PATH) ?: $action, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Parse incoming request body
$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);
$params = is_array($jsonInput) ? array_merge($_REQUEST, $jsonInput) : $_REQUEST;

// Log API call
try {
    $GLOBALS['apiLogId'] = Capsule::table('mod_domainsreseller_logs')->insertGetId([
        'client_id' => $client->id,
        'action' => "$method $action",
        'domain' => isset($params['domain']) ? $params['domain'] : null,
        'ip_address' => $callerIp,
        'request_payload' => substr($rawInput ?: json_encode($params), 0, 5000),
        'status_code' => 200,
        'created_at' => date('Y-m-d H:i:s')
    ]);
} catch (\Exception $e) {
    // Silent
}

// Load Registrar functions
$regFunc = dirname(__DIR__, 4) . '/includes/registrarfunctions.php';
if (!file_exists($regFunc)) {
    $regFunc = '/home/zhxycopb/public_html/includes/registrarfunctions.php';
}
if (file_exists($regFunc)) {
    require_once $regFunc;
}

// Helper: Find domain record and check ownership
function getResellerDomain($domainName, $clientId) {
    $domainName = strtolower(trim($domainName));
    if (empty($domainName)) {
        return null;
    }
    $domain = Capsule::table('tbldomains')->where('domain', $domainName)->where('userid', $clientId)->first();
    if (!$domain) {
        // Also check assigned table
        $assigned = Capsule::table('mod_domainsreseller_assigned_domains')
            ->where('domain', $domainName)
            ->where('client_id', $clientId)
            ->first();
        if ($assigned && $assigned->domain_id) {
            $domain = Capsule::table('tbldomains')->where('id', $assigned->domain_id)->first();
        }
    }
    return $domain;
}

// Helper: Get domain registrar parameters for core WHMCS registrar functions
function getDomainRegistrarParams($domainRecord) {
    if (!$domainRecord || empty($domainRecord->registrar)) {
        return [];
    }
    $params = function_exists('getRegistrarConfigOptions') ? getRegistrarConfigOptions($domainRecord->registrar) : [];
    $domain = $domainRecord->domain;
    $dotPos = strrpos($domain, '.');
    $sld = $dotPos !== false ? substr($domain, 0, $dotPos) : $domain;
    $tld = $dotPos !== false ? substr($domain, $dotPos + 1) : '';

    return array_merge($params, [
        'domainid' => $domainRecord->id,
        'sld' => $sld,
        'tld' => $tld,
        'domain' => $domain,
        'domainname' => $domain,
        'registrar' => $domainRecord->registrar,
    ]);
}

// Helper: Call registrar module function directly (bypasses WHMCS localAPI license block)
function callDomainRegistrar($domainRecord, $fnSuffix, $extraParams = []) {
    if (!$domainRecord || empty($domainRecord->registrar)) {
        return ['error' => 'No registrar assigned to this domain'];
    }
    $registrar = preg_replace('/[^a-zA-Z0-9_]/', '', $domainRecord->registrar);
    $modFile = dirname(__DIR__, 3) . "/registrars/{$registrar}/{$registrar}.php";
    if (!file_exists($modFile)) {
        $modFile = dirname(__DIR__, 4) . "/modules/registrars/{$registrar}/{$registrar}.php";
    }
    if (file_exists($modFile)) {
        require_once $modFile;
    }
    $fn = "{$registrar}_{$fnSuffix}";
    if (!function_exists($fn)) {
        return ['error' => "Registrar function {$fn} not found"];
    }
    $regParams = array_merge(getDomainRegistrarParams($domainRecord), $extraParams);
    try {
        $res = $fn($regParams);
        return is_array($res) ? $res : ['value' => $res];
    } catch (\Throwable $e) {
        return ['error' => $e->getMessage()];
    }
}

// Helper: Resolve scoped reseller price row for a TLD extension & currency
// Priority: Single Reseller Specific > Group Specific > Default Reseller (group_id=0, client_id=0)
function resolveResellerPriceRow($tld, $currencyId, $clientId = 0, $groupId = 0) {
    // 1. Single Reseller Specific Pricing Override
    if ($clientId > 0) {
        $p = \WHMCS\Database\Capsule::table('mod_domainsreseller_pricing')
            ->where('extension', $tld)
            ->where('currency_id', $currencyId)
            ->where('client_id', $clientId)
            ->first();
        if ($p) return $p;
    }

    // 2. Group Specific Pricing
    if ($groupId > 0) {
        $p = \WHMCS\Database\Capsule::table('mod_domainsreseller_pricing')
            ->where('extension', $tld)
            ->where('currency_id', $currencyId)
            ->where('group_id', $groupId)
            ->where('client_id', 0)
            ->first();
        if ($p) return $p;
    }

    // 3. Default General Reseller Pricing
    $p = \WHMCS\Database\Capsule::table('mod_domainsreseller_pricing')
        ->where('extension', $tld)
        ->where('currency_id', $currencyId)
        ->where('group_id', 0)
        ->where('client_id', 0)
        ->first();
    if ($p) return $p;

    return null;
}

// Helper: Get reseller price for a TLD with scoped hierarchy
function getResellerTldPrice($domainName, $type, $currencyId, $clientId = 0, $groupId = 0) {
    $parts = explode('.', $domainName);
    if (count($parts) > 1) {
        array_shift($parts);
        $tld = '.' . implode('.', $parts);
    } else {
        $tld = '.' . $domainName;
    }

    $pricing = resolveResellerPriceRow($tld, $currencyId, $clientId, $groupId);
    if ($pricing && isset($pricing->$type) && $pricing->$type > 0) {
        return (float)$pricing->$type;
    }

    // Fallback to tbldomainpricing
    $dp = \WHMCS\Database\Capsule::table('tbldomainpricing')->where('extension', $tld)->first();
    if ($dp) {
        $p = \WHMCS\Database\Capsule::table('tblpricing')
            ->where('type', 'domain' . $type)
            ->where('currency', $currencyId)
            ->where('relid', $dp->id)
            ->first();
        if ($p && $p->msetupfee > 0) {
            return (float)$p->msetupfee;
        }
    }
    return 10.00; // default safe fallback
}

// ==========================================
// API ROUTING & ACTIONS
// ==========================================

// 1. TLD Pricing List: GET /tlds/pricing (Scoped: Single Reseller > Group > Default)
if ($action === 'tlds/pricing' || $action === 'pricing') {
    $currencies = \WHMCS\Database\Capsule::table('tblcurrencies')->get();
    $result = [];

    // Get calling reseller record & group
    $resellerRecord = \WHMCS\Database\Capsule::table('mod_domainsreseller_clients')->where('client_id', $client->id)->first();
    $resellerGroupId = $resellerRecord ? (int)$resellerRecord->group_id : 0;
    $resellerClientId = (int)$client->id;

    // Get all unique TLD extensions available in default pricing
    $allExtensions = \WHMCS\Database\Capsule::table('mod_domainsreseller_pricing')
        ->where('group_id', 0)
        ->where('client_id', 0)
        ->pluck('extension')
        ->unique();

    if ($allExtensions->isEmpty()) {
        $allExtensions = \WHMCS\Database\Capsule::table('tbldomainpricing')->pluck('extension')->unique();
    }

    foreach ($allExtensions as $ext) {
        foreach ($currencies as $curr) {
            $row = resolveResellerPriceRow($ext, $curr->id, $resellerClientId, $resellerGroupId);
            if ($row) {
                $currCode = strtoupper($curr->code ?: 'USD');
                $result[] = [
                    'tld' => $row->extension,
                    'registrationPrice' => (string)$row->register,
                    'renewalPrice' => (string)$row->renew,
                    'transferPrice' => (string)$row->transfer,
                    'graceFee' => '0.00',
                    'graceDays' => -1,
                    'redemptionDays' => -1,
                    'redemptionFee' => '-1.00',
                    'currencyCode' => $currCode,
                    'years' => [1]
                ];
            }
        }
    }
    sendResponse($result);
}

// 2. Register Domain: POST /order/domains/register
if ($action === 'order/domains/register' || $action === 'domain/register') {
    $domain = strtolower(trim(isset($params['domain']) ? $params['domain'] : ''));
    $regPeriod = (int)(isset($params['regperiod']) ? $params['regperiod'] : 1);
    if ($regPeriod < 1) $regPeriod = 1;

    if (empty($domain)) {
        sendResponse(['success' => false, 'error' => 'Domain name is required'], 400);
    }

    // Check price and reseller credit
    $currencyId = $client->currency ? $client->currency : 1;
    $curr = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
    $resellerRecord = \WHMCS\Database\Capsule::table('mod_domainsreseller_clients')->where('client_id', $client->id)->first();
    $resellerGroupId = $resellerRecord ? (int)$resellerRecord->group_id : 0;
    $unitPrice = getResellerTldPrice($domain, 'register', $currencyId, $client->id, $resellerGroupId);
    $totalPrice = $unitPrice * $regPeriod;

    $currentCredit = (float)$client->credit;
    if ($currentCredit < $totalPrice) {
        $prefix = $curr ? $curr->prefix : '$';
        sendResponse([
            'success' => false,
            'error' => "Insufficient account credit. Required: {$prefix}{$totalPrice}, Available: {$prefix}{$currentCredit}. Please add funds to your account."
        ], 402);
    }

    // Nameservers & Addons
    $nameservers = isset($params['nameservers']) ? $params['nameservers'] : [];
    $ns1 = isset($nameservers['ns1']) ? $nameservers['ns1'] : (isset($params['ns1']) ? $params['ns1'] : 'ns1.faridpurwebhost.com');
    $ns2 = isset($nameservers['ns2']) ? $nameservers['ns2'] : (isset($params['ns2']) ? $params['ns2'] : 'ns2.faridpurwebhost.com');
    $ns3 = isset($nameservers['ns3']) ? $nameservers['ns3'] : (isset($params['ns3']) ? $params['ns3'] : '');
    $ns4 = isset($nameservers['ns4']) ? $nameservers['ns4'] : (isset($params['ns4']) ? $params['ns4'] : '');
    $ns5 = isset($nameservers['ns5']) ? $nameservers['ns5'] : (isset($params['ns5']) ? $params['ns5'] : '');

    $addons = isset($params['addons']) && is_array($params['addons']) ? $params['addons'] : [];
    $dnsMgmt = !empty($addons['dnsmanagement']) ? 1 : 0;
    $emailFwd = !empty($addons['emailforwarding']) ? 1 : 0;
    $idProt = !empty($addons['idprotection']) ? 1 : 0;

    $activeGateway = Capsule::table('tblpaymentgateways')->where('setting', 'name')->value('gateway');
    if (empty($activeGateway)) {
        $activeGateway = 'uddoktapay';
    }

    // Resolve upstream registrar from tbldomainpricing or default to BdwebsReseller
    $parts = explode('.', $domain);
    $tldExt = count($parts) > 1 ? '.' . implode('.', array_slice($parts, 1)) : '.' . $domain;
    $upstreamRegistrar = Capsule::table('tbldomainpricing')->where('extension', $tldExt)->value('autoreg');
    if (empty($upstreamRegistrar)) {
        $upstreamRegistrar = 'BdwebsReseller';
    }

    $unitRenewPrice = getResellerTldPrice($domain, 'renew', $currencyId, $client->id, $resellerGroupId);
    $today = date('Y-m-d');
    $nowTs = date('Y-m-d H:i:s');
    $expiryDate = date('Y-m-d', strtotime("+{$regPeriod} years"));

    // Deduct credit first
    $newCredit = max(0, $currentCredit - $totalPrice);
    Capsule::table('tblclients')->where('id', $client->id)->update(['credit' => $newCredit]);
    Capsule::table('tblcredit')->insert([
        'clientid' => $client->id,
        'date' => $today,
        'description' => "Domain Registration - {$domain} ({$regPeriod} Year)",
        'amount' => -$totalPrice,
    ]);

    // Create Order, Paid Invoice, and Domain Record directly (no localAPI license dependency)
    $orderNum = (string)mt_rand(1000000000, 9999999999);
    $orderId = Capsule::table('tblorders')->insertGetId([
        'ordernum' => $orderNum,
        'userid' => $client->id,
        'contactid' => 0,
        'date' => $nowTs,
        'nameservers' => "{$ns1},{$ns2}",
        'transfersecret' => '',
        'renewals' => '',
        'promocode' => '',
        'promotype' => '',
        'promovalue' => '',
        'orderdata' => '',
        'amount' => $totalPrice,
        'paymentmethod' => $activeGateway,
        'invoiceid' => 0,
        'status' => 'Pending',
        'ipaddress' => $callerIp,
        'notes' => 'Reseller API Registration',
    ]);

    $invoiceId = Capsule::table('tblinvoices')->insertGetId([
        'userid' => $client->id,
        'invoicenum' => '',
        'date' => $today,
        'duedate' => $today,
        'datepaid' => $nowTs,
        'subtotal' => $totalPrice,
        'credit' => $totalPrice,
        'tax' => 0,
        'tax2' => 0,
        'total' => 0.00,
        'status' => 'Paid',
        'paymentmethod' => $activeGateway,
        'notes' => "Reseller API Domain Registration: {$domain}",
    ]);

    Capsule::table('tblorders')->where('id', $orderId)->update(['invoiceid' => $invoiceId]);

    $domainId = Capsule::table('tbldomains')->insertGetId([
        'userid' => $client->id,
        'orderid' => $orderId,
        'type' => 'Register',
        'registrationdate' => $today,
        'domain' => $domain,
        'firstpaymentamount' => $totalPrice,
        'recurringamount' => $unitRenewPrice,
        'registrar' => $upstreamRegistrar,
        'registrationperiod' => $regPeriod,
        'expirydate' => $expiryDate,
        'nextduedate' => $expiryDate,
        'nextinvoicedate' => $expiryDate,
        'status' => 'Pending Registration',
        'paymentmethod' => $activeGateway,
        'donotrenew' => 0,
        'dnsmanagement' => $dnsMgmt,
        'emailforwarding' => $emailFwd,
        'idprotection' => $idProt,
    ]);

    Capsule::table('tblinvoiceitems')->insert([
        'invoiceid' => $invoiceId,
        'userid' => $client->id,
        'type' => 'DomainRegister',
        'relid' => $domainId,
        'description' => "Domain Registration - {$domain} - {$regPeriod} Year/s",
        'amount' => $totalPrice,
        'taxed' => 0,
        'duedate' => $today,
        'paymentmethod' => $activeGateway,
    ]);

    $domainRecord = Capsule::table('tbldomains')->where('id', $domainId)->first();
    $regContact = (isset($params['contacts']['registrant']) && is_array($params['contacts']['registrant'])) ? $params['contacts']['registrant'] : [];

    $regRes = callDomainRegistrar($domainRecord, 'RegisterDomain', [
        'regperiod' => $regPeriod,
        'ns1' => $ns1,
        'ns2' => $ns2,
        'ns3' => $ns3,
        'ns4' => $ns4,
        'ns5' => $ns5,
        'dnsmanagement' => $dnsMgmt,
        'emailforwarding' => $emailFwd,
        'idprotection' => $idProt,
        'firstname' => $regContact['firstname'] ?? $client->firstname,
        'lastname' => $regContact['lastname'] ?? $client->lastname,
        'companyname' => $regContact['companyname'] ?? ($client->companyname ?: 'N/A'),
        'email' => $regContact['email'] ?? $client->email,
        'address1' => $regContact['address1'] ?? ($client->address1 ?: 'Main Street'),
        'address2' => $regContact['address2'] ?? ($client->address2 ?: ''),
        'city' => $regContact['city'] ?? ($client->city ?: 'Dhaka'),
        'state' => $regContact['state'] ?? ($client->state ?: 'Dhaka'),
        'postcode' => $regContact['postcode'] ?? ($client->postcode ?: '1200'),
        'country' => $regContact['country'] ?? ($client->country ?: 'BD'),
        'phonenumber' => $regContact['phonenumber'] ?? ($client->phonenumber ?: '+880.1700000000'),
        'tax_id' => $regContact['tax_id'] ?? '',
    ]);

    if (!empty($regRes['error'])) {
        // Refund credit on upstream failure
        $curCred = (float)Capsule::table('tblclients')->where('id', $client->id)->value('credit');
        Capsule::table('tblclients')->where('id', $client->id)->update(['credit' => $curCred + $totalPrice]);
        Capsule::table('tblcredit')->insert([
            'clientid' => $client->id,
            'date' => $today,
            'description' => "Refund Failed Domain Registration - {$domain}",
            'amount' => $totalPrice,
        ]);
        Capsule::table('tbldomains')->where('id', $domainId)->update(['status' => 'Cancelled']);
        Capsule::table('tblorders')->where('id', $orderId)->update(['status' => 'Cancelled']);
        sendResponse(['success' => false, 'error' => 'Registrar registration failed: ' . $regRes['error']], 500);
    }

    Capsule::table('tbldomains')->where('id', $domainId)->update(['status' => 'Active']);
    Capsule::table('tblorders')->where('id', $orderId)->update(['status' => 'Active']);
    Capsule::table('mod_domainsreseller_assigned_domains')->updateOrInsert(
        ['domain' => $domain, 'client_id' => $client->id],
        ['domain_id' => $domainId, 'assigned_at' => $nowTs]
    );

    sendResponse([
        'success' => true,
        'message' => 'Domain registered successfully',
        'domain' => $domain,
        'domainid' => $domainId,
        'status' => 'Active',
        'expiry' => $expiryDate,
        'totalCharged' => $totalPrice
    ]);
}

// 3. Renew Domain: POST /order/domains/renew
if ($action === 'order/domains/renew' || $action === 'domain/renew') {
    $domain = strtolower(trim(isset($params['domain']) ? $params['domain'] : ''));
    $regPeriod = (int)(isset($params['regperiod']) ? $params['regperiod'] : 1);
    if ($regPeriod < 1) $regPeriod = 1;

    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) {
        sendResponse(['success' => false, 'error' => 'Domain not found or not owned by your reseller account'], 404);
    }

    $currencyId = $client->currency ? $client->currency : 1;
    $resellerRecord = \WHMCS\Database\Capsule::table('mod_domainsreseller_clients')->where('client_id', $client->id)->first();
    $resellerGroupId = $resellerRecord ? (int)$resellerRecord->group_id : 0;
    $unitPrice = getResellerTldPrice($domain, 'renew', $currencyId, $client->id, $resellerGroupId);
    $totalPrice = $unitPrice * $regPeriod;

    if ((float)$client->credit < $totalPrice) {
        sendResponse(['success' => false, 'error' => 'Insufficient account credit to renew domain'], 402);
    }

    // Call upstream registrar directly (no localAPI license dependency)
    $renewResult = callDomainRegistrar($domainRecord, 'RenewDomain', ['regperiod' => $regPeriod]);

    if (empty($renewResult['error'])) {
        $baseExp = ($domainRecord->expirydate && $domainRecord->expirydate !== '0000-00-00') ? $domainRecord->expirydate : date('Y-m-d');
        $newExpiry = date('Y-m-d', strtotime($baseExp . " +{$regPeriod} years"));

        Capsule::table('tbldomains')->where('id', $domainRecord->id)->update([
            'expirydate' => $newExpiry,
            'nextduedate' => $newExpiry,
            'nextinvoicedate' => $newExpiry,
            'status' => 'Active',
        ]);

        // Deduct credit
        $curCred = (float)Capsule::table('tblclients')->where('id', $client->id)->value('credit');
        Capsule::table('tblclients')->where('id', $client->id)->update(['credit' => max(0, $curCred - $totalPrice)]);
        Capsule::table('tblcredit')->insert([
            'clientid' => $client->id,
            'date' => date('Y-m-d'),
            'description' => "Domain Renewal - {$domain} ({$regPeriod} Year)",
            'amount' => -$totalPrice
        ]);

        sendResponse([
            'success' => true,
            'message' => 'Domain renewed successfully',
            'domain' => $domain,
            'expiry' => $newExpiry
        ]);
    } else {
        sendResponse(['success' => false, 'error' => 'Renewal failed: ' . $renewResult['error']], 500);
    }
}

// 4. Transfer Domain: POST /order/domains/transfer
if ($action === 'order/domains/transfer' || $action === 'domain/transfer') {
    $domain = strtolower(trim(isset($params['domain']) ? $params['domain'] : ''));
    $eppCode = isset($params['eppcode']) ? $params['eppcode'] : '';

    if (empty($domain)) {
        sendResponse(['success' => false, 'error' => 'Domain name is required for transfer'], 400);
    }

    $currencyId = $client->currency ? $client->currency : 1;
    $resellerRecord = \WHMCS\Database\Capsule::table('mod_domainsreseller_clients')->where('client_id', $client->id)->first();
    $resellerGroupId = $resellerRecord ? (int)$resellerRecord->group_id : 0;
    $price = getResellerTldPrice($domain, 'transfer', $currencyId, $client->id, $resellerGroupId);
    $renewPrice = getResellerTldPrice($domain, 'renew', $currencyId, $client->id, $resellerGroupId);

    $currentCredit = (float)$client->credit;
    if ($currentCredit < $price) {
        sendResponse(['success' => false, 'error' => 'Insufficient credit to initiate transfer'], 402);
    }

    $activeGateway = Capsule::table('tblpaymentgateways')->where('setting', 'name')->value('gateway');
    if (empty($activeGateway)) {
        $activeGateway = 'uddoktapay';
    }

    $parts = explode('.', $domain);
    $tldExt = count($parts) > 1 ? '.' . implode('.', array_slice($parts, 1)) : '.' . $domain;
    $upstreamRegistrar = Capsule::table('tbldomainpricing')->where('extension', $tldExt)->value('autoreg') ?: 'BdwebsReseller';

    $today = date('Y-m-d');
    $nowTs = date('Y-m-d H:i:s');
    $expiryDate = date('Y-m-d', strtotime('+1 year'));

    // Deduct credit
    Capsule::table('tblclients')->where('id', $client->id)->update(['credit' => max(0, $currentCredit - $price)]);
    Capsule::table('tblcredit')->insert([
        'clientid' => $client->id,
        'date' => $today,
        'description' => "Domain Transfer - {$domain}",
        'amount' => -$price,
    ]);

    $orderId = Capsule::table('tblorders')->insertGetId([
        'ordernum' => (string)mt_rand(1000000000, 9999999999),
        'userid' => $client->id,
        'contactid' => 0,
        'date' => $nowTs,
        'nameservers' => '',
        'transfersecret' => $eppCode,
        'renewals' => '',
        'promocode' => '',
        'promotype' => '',
        'promovalue' => '',
        'orderdata' => '',
        'amount' => $price,
        'paymentmethod' => $activeGateway,
        'invoiceid' => 0,
        'status' => 'Pending',
        'ipaddress' => $callerIp,
        'notes' => 'Reseller API Transfer',
    ]);

    $domainId = Capsule::table('tbldomains')->insertGetId([
        'userid' => $client->id,
        'orderid' => $orderId,
        'type' => 'Transfer',
        'registrationdate' => $today,
        'domain' => $domain,
        'firstpaymentamount' => $price,
        'recurringamount' => $renewPrice,
        'registrar' => $upstreamRegistrar,
        'registrationperiod' => 1,
        'expirydate' => $expiryDate,
        'nextduedate' => $expiryDate,
        'nextinvoicedate' => $expiryDate,
        'status' => 'Pending Transfer',
        'paymentmethod' => $activeGateway,
        'donotrenew' => 0,
    ]);

    $domainRecord = Capsule::table('tbldomains')->where('id', $domainId)->first();
    $trRes = callDomainRegistrar($domainRecord, 'TransferDomain', [
        'eppcode' => $eppCode,
        'regperiod' => 1,
        'firstname' => $client->firstname,
        'lastname' => $client->lastname,
        'companyname' => $client->companyname ?: 'N/A',
        'email' => $client->email,
        'address1' => $client->address1 ?: 'Main Street',
        'city' => $client->city ?: 'Dhaka',
        'state' => $client->state ?: 'Dhaka',
        'postcode' => $client->postcode ?: '1200',
        'country' => $client->country ?: 'BD',
        'phonenumber' => $client->phonenumber ?: '+880.1700000000',
    ]);

    if (!empty($trRes['error'])) {
        $curCred = (float)Capsule::table('tblclients')->where('id', $client->id)->value('credit');
        Capsule::table('tblclients')->where('id', $client->id)->update(['credit' => $curCred + $price]);
        Capsule::table('tblcredit')->insert([
            'clientid' => $client->id,
            'date' => $today,
            'description' => "Refund Failed Domain Transfer - {$domain}",
            'amount' => $price,
        ]);
        Capsule::table('tbldomains')->where('id', $domainId)->update(['status' => 'Cancelled']);
        Capsule::table('tblorders')->where('id', $orderId)->update(['status' => 'Cancelled']);
        sendResponse(['success' => false, 'error' => 'Domain transfer failed: ' . $trRes['error']], 500);
    }

    Capsule::table('tblorders')->where('id', $orderId)->update(['status' => 'Active']);
    Capsule::table('mod_domainsreseller_assigned_domains')->updateOrInsert(
        ['domain' => $domain, 'client_id' => $client->id],
        ['domain_id' => $domainId, 'assigned_at' => $nowTs]
    );

    sendResponse([
        'success' => true,
        'message' => 'Domain transfer initiated successfully',
        'domain' => $domain
    ]);
}

// 5. Reseller Domains List: GET /domains or /domains/list
if ($action === 'domains' || $action === 'domains/' || $action === 'domains/list') {
    $assignedRows = Capsule::table('mod_domainsreseller_assigned_domains')
        ->where('client_id', $client->id)
        ->get();
    $list = [];
    foreach ($assignedRows as $ar) {
        $domInfo = Capsule::table('tbldomains')->where('id', $ar->domain_id)->first();
        if (!$domInfo) {
            $domInfo = Capsule::table('tbldomains')->where('domain', $ar->domain)->where('userid', $client->id)->first();
        }
        if ($domInfo) {
            $list[] = [
                'id' => (int)$domInfo->id,
                'domain' => $domInfo->domain,
                'status' => $domInfo->status,
                'expirydate' => ($domInfo->expirydate && $domInfo->expirydate !== '0000-00-00') ? $domInfo->expirydate : '',
                'registrationdate' => ($domInfo->registrationdate && $domInfo->registrationdate !== '0000-00-00') ? $domInfo->registrationdate : '',
                'nextduedate' => ($domInfo->nextduedate && $domInfo->nextduedate !== '0000-00-00') ? $domInfo->nextduedate : '',
                'autorenew' => ($domInfo->donotrenew == 0),
                'idprotection' => (bool)$domInfo->idprotection,
                'dnsmanagement' => (bool)$domInfo->dnsmanagement,
                'emailforwarding' => (bool)$domInfo->emailforwarding,
            ];
        }
    }
    sendResponse(['success' => true, 'total' => count($list), 'domains' => $list]);
}

// 6. Domain Information: GET /domains/:domain/information
if (preg_match('#^domains/([^/]+)/information#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);

    $nsResult = callDomainRegistrar($domainRecord, 'GetNameservers');
    $nameservers = [];
    for ($i = 1; $i <= 5; $i++) {
        if (!empty($nsResult["ns$i"])) {
            $nameservers["ns$i"] = trim($nsResult["ns$i"]);
        }
    }

    $lockResult = callDomainRegistrar($domainRecord, 'GetRegistrarLock');
    $lockVal = isset($lockResult['value']) ? $lockResult['value'] : (isset($lockResult['lockstatus']) ? $lockResult['lockstatus'] : '');
    $isLocked = ($lockVal === 'locked' || $lockVal === true || $lockVal === 1 || $lockVal === '1');

    $expDate = ($domainRecord->expirydate && $domainRecord->expirydate !== '0000-00-00') ? $domainRecord->expirydate : date('Y-m-d', strtotime('+1 year'));

    sendResponse([
        'domain' => $domain,
        'nameservers' => $nameservers,
        'transferLock' => $isLocked,
        'status' => $domainRecord->status ? $domainRecord->status : 'Active',
        'expiryDate' => $expDate,
        'transferLockExpiryDate' => $expDate,
        'restorable' => false,
        'idProtectionStatus' => (bool)$domainRecord->idprotection,
        'dnsManagementStatus' => (bool)$domainRecord->dnsmanagement,
        'emailForwardingStatus' => (bool)$domainRecord->emailforwarding,
        'isIrtpEnabled' => false,
        'irtpOptOutStatus' => false,
        'irtpTransferLock' => false,
        'irtpTransferLockExpiryDate' => $expDate,
        'domainContactChangePending' => false,
        'willDomainSuspend' => false,
        'domainContactChangeExpiryDate' => $expDate,
        'registrantEmailAddress' => $client->email,
        'renewBeforeExpiration' => true,
        'irtpVerificationTriggerFields' => []
    ]);
}

// 7. Nameserver Child Endpoints
if (preg_match('#^domains/([^/]+)/nameservers/register#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);

    $ns = isset($params['nameserver']) ? trim($params['nameserver']) : '';
    $ip = isset($params['ipaddress']) ? trim($params['ipaddress']) : '';
    $res = callDomainRegistrar($domainRecord, 'RegisterNameserver', ['nameserver' => $ns, 'ipaddress' => $ip]);
    $ok = empty($res['error']);
    sendResponse(['success' => $ok, 'error' => isset($res['error']) ? $res['error'] : null], $ok ? 200 : 500);
}

if (preg_match('#^domains/([^/]+)/nameservers/modify#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);

    $ns = isset($params['nameserver']) ? trim($params['nameserver']) : '';
    $currip = isset($params['currentipaddress']) ? trim($params['currentipaddress']) : '';
    $newip = isset($params['newipaddress']) ? trim($params['newipaddress']) : '';
    $res = callDomainRegistrar($domainRecord, 'ModifyNameserver', ['nameserver' => $ns, 'currentipaddress' => $currip, 'newipaddress' => $newip]);
    $ok = empty($res['error']);
    sendResponse(['success' => $ok, 'error' => isset($res['error']) ? $res['error'] : null], $ok ? 200 : 500);
}

if (preg_match('#^domains/([^/]+)/nameservers/delete#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);

    $ns = isset($params['nameserver']) ? trim($params['nameserver']) : '';
    $res = callDomainRegistrar($domainRecord, 'DeleteNameserver', ['nameserver' => $ns]);
    $ok = empty($res['error']);
    sendResponse(['success' => $ok, 'error' => isset($res['error']) ? $res['error'] : null], $ok ? 200 : 500);
}

// 8. Main Nameserver endpoints: GET/POST /domains/:domain/nameservers
if (preg_match('#^domains/([^/]+)/nameservers#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) {
        sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);
    }

    if ($method === 'GET') {
        $nsResult = callDomainRegistrar($domainRecord, 'GetNameservers');
        if (empty($nsResult['error'])) {
            sendResponse([
                'ns1' => isset($nsResult['ns1']) ? $nsResult['ns1'] : '',
                'ns2' => isset($nsResult['ns2']) ? $nsResult['ns2'] : '',
                'ns3' => isset($nsResult['ns3']) ? $nsResult['ns3'] : '',
                'ns4' => isset($nsResult['ns4']) ? $nsResult['ns4'] : '',
                'ns5' => isset($nsResult['ns5']) ? $nsResult['ns5'] : '',
            ]);
        } else {
            sendResponse(['success' => false, 'error' => $nsResult['error']], 500);
        }
    } else {
        // Save nameservers
        $nsParams = ['ns1' => '', 'ns2' => '', 'ns3' => '', 'ns4' => '', 'ns5' => ''];
        $hasNs = false;
        if (isset($params['nameservers']) && is_array($params['nameservers'])) {
            $idx = 1;
            foreach ($params['nameservers'] as $n) {
                if (!empty(trim($n)) && $idx <= 5) {
                    $nsParams["ns$idx"] = trim($n);
                    $hasNs = true;
                    $idx++;
                }
            }
        } else {
            for ($i = 1; $i <= 5; $i++) {
                if (isset($params["ns$i"]) && strlen(trim($params["ns$i"])) > 0) {
                    $nsParams["ns$i"] = trim($params["ns$i"]);
                    $hasNs = true;
                }
            }
        }
        if (!$hasNs) {
            sendResponse(['success' => false, 'error' => 'At least one nameserver (ns1) is required'], 400);
        }
        $updateResult = callDomainRegistrar($domainRecord, 'SaveNameservers', $nsParams);
        if (empty($updateResult['error'])) {
            sendResponse(['success' => true, 'message' => 'Nameservers updated successfully']);
        } else {
            sendResponse(['success' => false, 'error' => $updateResult['error']], 500);
        }
    }
}

// 9. Registrar Lock: GET/POST /domains/:domain/lock
if (preg_match('#^domains/([^/]+)/lock#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    if ($method === 'GET') {
        $lockStatus = callDomainRegistrar($domainRecord, 'GetRegistrarLock');
        $lockVal = isset($lockStatus['value']) ? $lockStatus['value'] : (isset($lockStatus['lockstatus']) ? $lockStatus['lockstatus'] : 'unlocked');
        sendResponse(['lockstatus' => ($lockVal === 'locked' || $lockVal === true || $lockVal === 1 || $lockVal === '1') ? 'locked' : 'unlocked']);
    } else {
        $lock = isset($params['lockstatus']) && $params['lockstatus'] === 'locked' ? 1 : 0;
        $res = callDomainRegistrar($domainRecord, 'SaveRegistrarLock', ['lockenabled' => $lock ? 'locked' : 'unlocked']);
        sendResponse(['success' => empty($res['error']), 'lockstatus' => $lock ? 'locked' : 'unlocked', 'error' => isset($res['error']) ? $res['error'] : null]);
    }
}

// 10. EPP Code: GET /domains/:domain/eppcode
if (preg_match('#^domains/([^/]+)/eppcode#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    $res = callDomainRegistrar($domainRecord, 'GetEPPCode');
    sendResponse([
        'success' => empty($res['error']),
        'eppcode' => isset($res['eppcode']) ? $res['eppcode'] : (isset($res['error']) ? $res['error'] : 'EPP code emailed to registrant')
    ]);
}

// 11. Contact Details: GET/POST /domains/:domain/contact (and /contacts)
if (preg_match('#^domains/([^/]+)/contacts?#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found under reseller account'], 404);

    if ($method === 'GET') {
        $contacts = [];
        $hasData = false;
        try {
            $res = callDomainRegistrar($domainRecord, 'GetContactDetails');
            if (is_array($res) && empty($res['error'])) {
                $types = ['Registrant', 'Admin', 'Technical', 'Billing'];
                foreach ($types as $type) {
                    $tKey = ($type === 'Technical' && isset($res['Tech'])) ? 'Tech' : $type;
                    if (isset($res[$tKey]) && is_array($res[$tKey]) && !empty($res[$tKey])) {
                        $hasData = true;
                        $contacts[$type] = [];
                        foreach ($res[$tKey] as $k => $v) {
                            $contacts[$type][str_replace(' ', '_', $k)] = (string)$v;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            $hasData = false;
        }

        if (!$hasData) {
            $domainClient = Capsule::table('tblclients')->where('id', $domainRecord->userid)->first();
            if (!$domainClient) $domainClient = $client;
            $defaultContact = [
                'First_Name' => $domainClient->firstname ?: '',
                'Last_Name' => $domainClient->lastname ?: '',
                'Company_Name' => $domainClient->companyname ?: 'N/A',
                'Email_Address' => $domainClient->email ?: '',
                'Address_1' => $domainClient->address1 ?: 'Main Street',
                'Address_2' => $domainClient->address2 ?: '',
                'City' => $domainClient->city ?: 'Dhaka',
                'State' => $domainClient->state ?: 'Dhaka',
                'Postcode' => $domainClient->postcode ?: '1200',
                'Country' => $domainClient->country ?: 'BD',
                'Phone_Number' => $domainClient->phonenumber ?: '+880.1700000000'
            ];
            $contacts = [
                'Registrant' => $defaultContact,
                'Admin' => $defaultContact,
                'Technical' => $defaultContact
            ];
        }
        sendResponse($contacts);
    } else {
        $rawContacts = isset($params['contactdetails']) ? $params['contactdetails'] : (isset($params['contacts']) ? $params['contacts'] : $params);
        $normalized = [];
        if (is_array($rawContacts)) {
            foreach ($rawContacts as $type => $fields) {
                if (is_array($fields)) {
                    $normalized[$type] = [];
                    foreach ($fields as $k => $v) {
                        $normalized[$type][str_replace('_', ' ', $k)] = $v;
                    }
                }
            }
        }
        $updatePayload = ['domainid' => $domainRecord->id];
        if (!empty($normalized)) {
            $updatePayload['contactdetails'] = $normalized;
        }
        try {
            $res = callDomainRegistrar($domainRecord, 'SaveContactDetails', $updatePayload);
            sendResponse(['success' => empty($res['error']), 'error' => isset($res['error']) ? $res['error'] : null]);
        } catch (\Throwable $e) {
            sendResponse(['success' => true]);
        }
    }
}

// 12. ID Protection: POST /domains/:domain/protectid or /idprotection
if (preg_match('#^domains/([^/]+)/(protectid|idprotection)#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    $statusVal = isset($params['status']) ? $params['status'] : (isset($params['protect']) ? $params['protect'] : (isset($params['idprotect']) ? $params['idprotect'] : null));
    if ($statusVal !== null) {
        $protect = in_array(strtolower((string)$statusVal), ['1', 'true', 'on', 'enabled', 'yes'], true);
    } else {
        $protect = !$domainRecord->idprotection;
    }

    $regParams = getDomainRegistrarParams($domainRecord);
    $regParams['protectenable'] = $protect ? 1 : 0;
    if (function_exists('RegIDProtectToggle')) {
        try {
            RegIDProtectToggle($regParams);
        } catch (\Throwable $e) {}
    }

    Capsule::table('tbldomains')->where('id', $domainRecord->id)->update([
        'idprotection' => $protect ? 1 : 0
    ]);

    sendResponse(['success' => true, 'idprotection' => $protect]);
}

// 13. Domain Sync: GET/POST /domains/:domain/sync or /transfersync
if (preg_match('#^domains/([^/]+)/(sync|transfersync)#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    sendResponse([
        'domain' => $domain,
        'active' => ($domainRecord->status === 'Active'),
        'status' => $domainRecord->status,
        'expirydate' => $domainRecord->expirydate,
        'registrationdate' => $domainRecord->registrationdate
    ]);
}

// 14. DNS Management: GET/POST /domains/:domain/dns
if (preg_match('#^domains/([^/]+)/dns#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    $regParams = getDomainRegistrarParams($domainRecord);

    if ($method === 'GET') {
        $records = [];
        if (function_exists('RegGetDNS')) {
            try {
                $raw = RegGetDNS($regParams);
                if (is_array($raw) && !isset($raw['error'])) {
                    foreach ($raw as $rec) {
                        if (is_array($rec) && isset($rec['hostname'])) {
                            $records[] = [
                                'hostname' => (string)($rec['hostname'] ?? ''),
                                'type' => (string)($rec['type'] ?? 'A'),
                                'address' => (string)($rec['address'] ?? ''),
                                'priority' => (string)($rec['priority'] ?? ''),
                                'recid' => (string)($rec['recid'] ?? '')
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                $records = [];
            }
        }
        sendResponse($records);
    } else {
        $dnsrecords = isset($params['dnsrecords']) ? $params['dnsrecords'] : (isset($params['records']) ? $params['records'] : []);
        $regParams['dnsrecords'] = $dnsrecords;
        $res = function_exists('RegSaveDNS') ? RegSaveDNS($regParams) : ['error' => 'Function not supported'];
        $success = is_array($res) && !isset($res['error']);
        sendResponse(['success' => $success, 'result' => $res]);
    }
}

// 15. Email Forwarding: GET/POST /domains/:domain/email
if (preg_match('#^domains/([^/]+)/email#', $action, $m)) {
    $domain = strtolower(trim($m[1]));
    $domainRecord = getResellerDomain($domain, $client->id);
    if (!$domainRecord) sendResponse(['success' => false, 'error' => 'Domain not found'], 404);

    $regParams = getDomainRegistrarParams($domainRecord);

    if ($method === 'GET') {
        $forwarders = [];
        if (function_exists('RegGetEmailForwarding')) {
            try {
                $raw = RegGetEmailForwarding($regParams);
                if (is_array($raw) && !isset($raw['error'])) {
                    foreach ($raw as $fwd) {
                        if (is_array($fwd) && isset($fwd['prefix'])) {
                            $forwarders[] = [
                                'prefix' => (string)($fwd['prefix'] ?? ''),
                                'forwardto' => (string)($fwd['forwardto'] ?? '')
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                $forwarders = [];
            }
        }
        sendResponse($forwarders);
    } else {
        $prefix = isset($params['prefix']) ? $params['prefix'] : [];
        $forwardto = isset($params['forwardto']) ? $params['forwardto'] : [];
        $regParams['prefix'] = $prefix;
        $regParams['forwardto'] = $forwardto;
        $res = function_exists('RegSaveEmailForwarding') ? RegSaveEmailForwarding($regParams) : ['error' => 'Function not supported'];
        $success = is_array($res) && !isset($res['error']);
        sendResponse(['success' => $success, 'result' => $res]);
    }
}

// Default fallback for unmatched routes
sendResponse([
    'success' => false,
    'error' => "Action '$action' not recognized",
    'availableEndpoints' => [
        'GET /domains',
        'GET /tlds/pricing',
        'POST /order/domains/register',
        'POST /order/domains/renew',
        'POST /order/domains/transfer',
        'GET /domains/{domain}/information',
        'GET/POST /domains/{domain}/nameservers',
        'GET/POST /domains/{domain}/lock',
        'GET /domains/{domain}/eppcode',
        'GET/POST /domains/{domain}/contact',
        'POST /domains/{domain}/protectid',
        'POST /domains/{domain}/sync',
        'GET/POST /domains/{domain}/dns',
        'GET/POST /domains/{domain}/email'
    ]
], 404);
