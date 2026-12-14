<?php
/**
 * FaridpurWebHost - Reseller Domain Pricing Public Page
 * Displays exclusive wholesale domain pricing for resellers in BDT and USD
 */

use WHMCS\ClientArea;
use WHMCS\Database\Capsule;

define("CLIENTAREA", true);

require __DIR__ . '/init.php';

$ca = new ClientArea();
$ca->setPageTitle("Wholesale Domain Reseller Pricing");
$ca->addToBreadCrumb('index.php', 'Home');
$ca->addToBreadCrumb('reseller_domain_pricing.php', 'Reseller Domain Pricing');
$ca->initPage();

// All available currencies
$rawCurrencies = Capsule::table('tblcurrencies')->orderBy('default', 'desc')->orderBy('id', 'asc')->get();
$currencies = [];
foreach ($rawCurrencies as $c) {
    $currencies[] = [
        'id'      => (int)$c->id,
        'code'    => (string)$c->code,
        'prefix'  => trim((string)$c->prefix),
        'suffix'  => trim((string)$c->suffix),
        'rate'    => (float)$c->rate,
        'default' => (int)$c->default,
        'icon'    => ($c->code === 'USD' ? 'fa-dollar-sign' : 'fa-coins'),
    ];
}

// Active currency resolution
$currencyId = 2; // Default to BDT (ID: 2)
if (isset($_GET['currency']) && is_numeric($_GET['currency'])) {
    $currencyId = (int)$_GET['currency'];
    $_SESSION['currency'] = $currencyId;
} elseif (isset($_SESSION['currency']) && is_numeric($_SESSION['currency'])) {
    $currencyId = (int)$_SESSION['currency'];
}

$activeCurrObj = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
if (!$activeCurrObj) {
    $activeCurrObj = Capsule::table('tblcurrencies')->where('default', 1)->first() ?: Capsule::table('tblcurrencies')->first();
    $currencyId = $activeCurrObj ? (int)$activeCurrObj->id : 2;
}

$prefix = trim((string)$activeCurrObj->prefix);
$suffix = trim((string)$activeCurrObj->suffix);
$code   = trim((string)$activeCurrObj->code);

$activeCurrency = [
    'id'      => (int)$activeCurrObj->id,
    'code'    => $code,
    'prefix'  => $prefix,
    'suffix'  => $suffix,
    'rate'    => (float)$activeCurrObj->rate,
    'default' => (int)$activeCurrObj->default,
    'icon'    => ($code === 'USD' ? 'fa-dollar-sign' : 'fa-coins'),
];

// Fetch reseller pricing for active currency
$pricingRows = Capsule::table('mod_domainsreseller_pricing')
    ->where('currency_id', $currencyId)
    ->orderBy('extension', 'asc')
    ->get();

// If for any reason rows are missing for the selected currency, fallback and auto-convert from BDT
if ($pricingRows->isEmpty() && $currencyId !== 2) {
    $bdtRows = Capsule::table('mod_domainsreseller_pricing')
        ->where('currency_id', 2)
        ->orderBy('extension', 'asc')
        ->get();
    
    $rate = (float)$activeCurrObj->rate > 0 ? (float)$activeCurrObj->rate : 0.008;
    $pricingList = [];
    foreach ($bdtRows as $row) {
        $regVal  = round((float)$row->register * $rate, 2);
        $renewVal = round((float)$row->renew * $rate, 2);
        $transVal = round((float)$row->transfer * $rate, 2);

        $regFmt   = number_format($regVal, 2);
        $renewFmt = number_format($renewVal, 2);
        $transFmt = number_format($transVal, 2);

        $pricingList[] = [
            'extension' => $row->extension,
            'register'  => $regFmt,
            'renew'     => $renewFmt,
            'transfer'  => $transFmt,
            'register_formatted' => ($prefix ? $prefix . ' ' : '') . $regFmt . ($suffix ? ' ' . $suffix : ''),
            'renew_formatted'    => ($prefix ? $prefix . ' ' : '') . $renewFmt . ($suffix ? ' ' . $suffix : ''),
            'transfer_formatted' => ($prefix ? $prefix . ' ' : '') . $transFmt . ($suffix ? ' ' . $suffix : ''),
        ];
    }
} else {
    $pricingList = [];
    foreach ($pricingRows as $row) {
        $regFmt   = number_format((float)$row->register, 2);
        $renewFmt = number_format((float)$row->renew, 2);
        $transFmt = number_format((float)$row->transfer, 2);

        $pricingList[] = [
            'extension' => $row->extension,
            'register'  => $regFmt,
            'renew'     => $renewFmt,
            'transfer'  => $transFmt,
            'register_formatted' => ($prefix ? $prefix . ' ' : '') . $regFmt . ($suffix ? ' ' . $suffix : ''),
            'renew_formatted'    => ($prefix ? $prefix . ' ' : '') . $renewFmt . ($suffix ? ' ' . $suffix : ''),
            'transfer_formatted' => ($prefix ? $prefix . ' ' : '') . $transFmt . ($suffix ? ' ' . $suffix : ''),
        ];
    }
}

// Convert objects to both associative array and stdClass for Smarty resilience
$ca->assign('currencies', $currencies);
$ca->assign('activeCurrency', $activeCurrency);
$ca->assign('activeCurrencyId', $currencyId);
$ca->assign('pricingList', $pricingList);
$ca->assign('setupFee', ($currencyId === 1 ? '4.00' : '500.00'));
$ca->assign('setupFeeUnit', ($currencyId === 1 ? '$4.00 USD' : '500 TK BDT'));

$ca->setTemplate('reseller_domain_pricing');
$ca->output();
