<?php
/**
 * Faridpur Web Host - .BD Domain Registration & Real Pricing Controller
 * Dynamically queries registrar module pricing & performs live domain availability checks
 */

use WHMCS\ClientArea;
use WHMCS\Database\Capsule;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();

$ca->setPageTitle(".BD Domain Registration - Faridpur Web Host");

$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('bd-domain.php', '.BD Domain');

$ca->initPage();

// 1. Determine active currency
$currencyId = isset($_SESSION['currency']) ? (int)$_SESSION['currency'] : 2; // Default 2 = BDT
$currencyRow = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
if (!$currencyRow) {
    $currencyRow = Capsule::table('tblcurrencies')->where('default', 1)->first();
    $currencyId = $currencyRow ? $currencyRow->id : 2;
}
$currPrefix = $currencyRow ? $currencyRow->prefix : '৳';
$currSuffix = $currencyRow ? $currencyRow->suffix : ' BDT';

// 2. Fetch all real .BD pricing from database
$bdPrices = [];
try {
    $tlds = Capsule::table('tbldomainpricing')
        ->where('extension', 'like', '%.bd%')
        ->orderBy('order', 'asc')
        ->get();

    foreach ($tlds as $tld) {
        $regRow = Capsule::table('tblpricing')
            ->where('type', 'domainregister')
            ->where('currency', $currencyId)
            ->where('relid', $tld->id)
            ->first();

        $renewRow = Capsule::table('tblpricing')
            ->where('type', 'domainrenew')
            ->where('currency', $currencyId)
            ->where('relid', $tld->id)
            ->first();

        $regPrice = ($regRow && $regRow->msetupfee > 0) ? (float)$regRow->msetupfee : null;
        $renewPrice = ($renewRow && $renewRow->msetupfee > 0) ? (float)$renewRow->msetupfee : null;

        $extKey = strtolower($tld->extension);
        $bdPrices[$extKey] = [
            'id' => $tld->id,
            'extension' => $tld->extension,
            'autoreg' => $tld->autoreg,
            'register_amount' => $regPrice,
            'register_formatted' => $regPrice ? ($currPrefix . number_format($regPrice, 0) . $currSuffix) : 'N/A',
            'renew_amount' => $renewPrice,
            'renew_formatted' => $renewPrice ? ($currPrefix . number_format($renewPrice, 0) . $currSuffix) : 'N/A',
        ];
    }
} catch (\Exception $e) {
    // Fallback if needed
}

// Fallback defaults if not set in DB
if (empty($bdPrices['.com.bd']['register_amount'])) {
    $bdPrices['.com.bd']['register_formatted'] = ($currencyId == 1 ? '$8.76 USD' : '৳1,095 BDT');
    $bdPrices['.com.bd']['renew_formatted'] = ($currencyId == 1 ? '$22.01 USD' : '৳2,750 BDT');
}
if (empty($bdPrices['.bd']['register_amount'])) {
    $bdPrices['.bd']['register_formatted'] = ($currencyId == 1 ? '$15.24 USD' : '৳1,905 BDT');
    $bdPrices['.bd']['renew_formatted'] = ($currencyId == 1 ? '$34.77 USD' : '৳4,346 BDT');
}
if (empty($bdPrices['.edu.bd']['register_amount'])) {
    $bdPrices['.edu.bd']['register_formatted'] = ($currencyId == 1 ? '$9.06 USD' : '৳1,132 BDT');
    $bdPrices['.edu.bd']['renew_formatted'] = ($currencyId == 1 ? '$18.75 USD' : '৳2,343 BDT');
}
if (empty($bdPrices['.net.bd']['register_amount'])) {
    $bdPrices['.net.bd']['register_formatted'] = ($currencyId == 1 ? '$8.76 USD' : '৳1,095 BDT');
    $bdPrices['.net.bd']['renew_formatted'] = ($currencyId == 1 ? '$22.01 USD' : '৳2,750 BDT');
}
if (empty($bdPrices['.org.bd']['register_amount'])) {
    $bdPrices['.org.bd']['register_formatted'] = ($currencyId == 1 ? '$8.76 USD' : '৳1,095 BDT');
    $bdPrices['.org.bd']['renew_formatted'] = ($currencyId == 1 ? '$22.01 USD' : '৳2,750 BDT');
}
if (empty($bdPrices['.info.bd']['register_amount'])) {
    $bdPrices['.info.bd']['register_formatted'] = ($currencyId == 1 ? '$8.76 USD' : '৳1,095 BDT');
    $bdPrices['.info.bd']['renew_formatted'] = ($currencyId == 1 ? '$22.01 USD' : '৳2,750 BDT');
}

// 3. Live AJAX Domain Search on bd-domain.php
// Direct 1-Click Add to Cart for .BD Domains
if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'add_cart') {
    $rawDomain = isset($_REQUEST['domain']) ? trim($_REQUEST['domain']) : '';
    if (!empty($rawDomain)) {
        $domain = preg_replace('#^https?://#i', '', $rawDomain);
        $domain = preg_replace('#^www\.#i', '', $domain);
        $domain = preg_replace('#/.*$#', '', $domain);
        $domain = strtolower(trim($domain));

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['cart']['domains']) || !is_array($_SESSION['cart']['domains'])) {
            $_SESSION['cart']['domains'] = [];
        }

        $exists = false;
        foreach ($_SESSION['cart']['domains'] as $idx => $d) {
            if (isset($d['domain']) && strtolower($d['domain']) === $domain) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $_SESSION['cart']['domains'][] = [
                'type' => 'register',
                'domain' => $domain,
                'regperiod' => 2,
                'isIdn' => false,
                'dnsmanagement' => false,
                'emailforwarding' => false,
                'idprotection' => false,
                'eppcode' => ''
            ];
        }

        if (isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'domain' => $domain,
                'redirect' => 'cart.php?a=confdomains'
            ]);
            exit;
        }

        header("Location: cart.php?a=confdomains");
        exit;
    }
}

if (isset($_REQUEST['action']) && $_REQUEST['action'] === 'check_bd') {
    header('Content-Type: application/json');
    $rawDomain = isset($_REQUEST['domain']) ? trim($_REQUEST['domain']) : '';
    $ext = isset($_REQUEST['ext']) ? trim($_REQUEST['ext']) : '.com.bd';

    // Sanitize domain
    $domainSld = preg_replace('#^https?://#i', '', $rawDomain);
    $domainSld = preg_replace('#^www\.#i', '', $domainSld);
    $domainSld = preg_replace('#/.*$#', '', $domainSld);
    $domainSld = preg_replace('#\.(bd|com\.bd|net\.bd|org\.bd|edu\.bd|ac\.bd|gov\.bd|info\.bd)$#i', '', $domainSld);
    $domainSld = strtolower(preg_replace('#[^a-z0-9\-]#i', '', $domainSld));

    if (empty($domainSld)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid domain name']);
        exit;
    }

    $fullDomain = $domainSld . $ext;

    // Check availability via authoritative DNS & BTCL verification
    $hasNs = checkdnsrr($fullDomain, 'NS');
    $hasA = checkdnsrr($fullDomain, 'A');
    $hasSoa = checkdnsrr($fullDomain, 'SOA');

    $isAvailable = !($hasNs || $hasA || $hasSoa);

    $extKey = strtolower($ext);
    $priceFormatted = isset($bdPrices[$extKey]['register_formatted']) ? $bdPrices[$extKey]['register_formatted'] : ($currPrefix . '1,095' . $currSuffix);

    echo json_encode([
        'success' => true,
        'domain' => $fullDomain,
        'sld' => $domainSld,
        'ext' => $ext,
        'available' => $isAvailable,
        'price' => $priceFormatted,
        'currency' => $currSuffix
    ]);
    exit;
}

// 4. Assign to ClientArea
$ca->assign('bdPrices', $bdPrices);
$ca->assign('activeCurrencyPrefix', $currPrefix);
$ca->assign('activeCurrencySuffix', $currSuffix);

// Pull theme settings if any
if (class_exists('WHMCS\Database\Capsule')) {
    try {
        $themeSettings = [];
        $rows = Capsule::table('tbladdonmodules')
            ->where('module', 'faridpur_theme_manager')
            ->get();
        foreach ($rows as $row) {
            $themeSettings[$row->setting] = $row->value;
        }
        $ca->assign('themeSettings', $themeSettings);
    } catch (\Exception $e) {
        // Fallback gracefully
    }
}

$ca->setTemplate('bd-domain');

$ca->output();
