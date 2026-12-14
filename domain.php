<?php
/**
 * FaridpurWebHost - Dedicated Domain Registration & Pricing Page
 */
use WHMCS\ClientArea;
use WHMCS\Database\Capsule;

define("CLIENTAREA", true);
require __DIR__ . '/init.php';

// Currency handling (Default: BDT Currency ID 2)
$currencyId = 2;
if (isset($_GET['currency']) && is_numeric($_GET['currency']) && (int)$_GET['currency'] > 0) {
    $currencyId = (int)$_GET['currency'];
    $_SESSION['currency'] = $currencyId;
    if (class_exists('WHMCS\Session')) {
        \WHMCS\Session::set('currency', $currencyId);
    }
} elseif (isset($_SESSION['currency']) && is_numeric($_SESSION['currency']) && (int)$_SESSION['currency'] > 0) {
    $currencyId = (int)$_SESSION['currency'];
}

$currency = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
if (!$currency) {
    $currency = Capsule::table('tblcurrencies')->where('default', 1)->first();
    $currencyId = $currency ? (int)$currency->id : 2;
}

$isUsd = (strtoupper((string)$currency->code) === 'USD');
$currSymbol = $isUsd ? '$' : '৳';

// Fetch live TLD pricing
$rows = Capsule::table('tbldomainpricing as d')
    ->join('tblpricing as p', 'p.relid', '=', 'd.id')
    ->whereIn('p.type', ['domainregister', 'domainrenew', 'domaintransfer'])
    ->where('p.currency', $currencyId)
    ->orderBy('d.order', 'asc')
    ->orderBy('d.id', 'asc')
    ->select('d.id', 'd.extension', 'd.group', 'p.type', 'p.msetupfee', 'p.qsetupfee')
    ->get();

$tldsMap = [];
foreach ($rows as $r) {
    $ext = strtolower(trim((string)$r->extension));
    if (empty($ext)) continue;
    if (!isset($tldsMap[$ext])) {
        $tldsMap[$ext] = [
            'ext' => $ext,
            'group' => strtolower(trim((string)$r->group)),
            'register' => null,
            'renew' => null,
            'transfer' => null,
            'years' => 1,
        ];
    }
    $p1 = (float)$r->msetupfee;
    $p2 = (float)$r->qsetupfee;
    $val = ($p1 > 0) ? $p1 : (($p2 > 0) ? $p2 : null);
    if ($r->type === 'domainregister') {
        $tldsMap[$ext]['register'] = $val;
        $tldsMap[$ext]['years'] = ($p1 > 0) ? 1 : (($p2 > 0) ? 2 : 1);
    } elseif ($r->type === 'domainrenew') {
        $tldsMap[$ext]['renew'] = $val;
    } elseif ($r->type === 'domaintransfer') {
        $tldsMap[$ext]['transfer'] = $val;
    }
}

$domainPricingList = [];
$lowestPrice = null;
foreach ($tldsMap as $item) {
    if ($item['register'] === null || $item['register'] <= 0) {
        continue;
    }
    if ($lowestPrice === null || $item['register'] < $lowestPrice) {
        $lowestPrice = $item['register'];
    }
    $item['reg_fmt'] = $currSymbol . number_format($item['register'], ($item['register'] == floor($item['register'])) ? 0 : 2);
    $item['ren_fmt'] = $item['renew'] ? $currSymbol . number_format($item['renew'], ($item['renew'] == floor($item['renew'])) ? 0 : 2) : '—';
    $item['trf_fmt'] = $item['transfer'] ? $currSymbol . number_format($item['transfer'], ($item['transfer'] == floor($item['transfer'])) ? 0 : 2) : '—';
    $item['is_low'] = (!$isUsd && $item['register'] <= 1000) || ($isUsd && $item['register'] <= 10);
    $item['is_offer'] = in_array($item['group'], ['hot', 'sale', 'new']) || in_array($item['ext'], ['.com', '.net', '.org', '.xyz', '.top', '.site']);
    $domainPricingList[] = $item;
}

// Featured quick TLD strip
$priorityExts = ['.com', '.net', '.org', '.xyz', '.info', '.top', '.site'];
$featuredTlds = [];
foreach ($priorityExts as $pe) {
    if (isset($tldsMap[$pe]) && $tldsMap[$pe]['register'] > 0) {
        $p = $tldsMap[$pe]['register'];
        $featuredTlds[] = [
            'ext' => $pe,
            'price_fmt' => $currSymbol . number_format($p, ($p == floor($p)) ? 0 : 2),
        ];
    }
}
if (count($featuredTlds) < 5) {
    $featuredTlds = array_slice(array_map(function($x) {
        return ['ext' => $x['ext'], 'price_fmt' => $x['reg_fmt']];
    }, $domainPricingList), 0, 7);
}

$lowestFmt = $lowestPrice !== null ? $currSymbol . number_format($lowestPrice, ($lowestPrice == floor($lowestPrice)) ? 0 : 2) : ($currSymbol . '399');

$ca = new ClientArea();
$ca->setPageTitle("Domain Registration & Pricing | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', 'Home');
$ca->addToBreadCrumb('domain.php', 'Domains');
$ca->initPage();

$ca->assign('domainPricingList', $domainPricingList);
$ca->assign('featuredTlds', $featuredTlds);
$ca->assign('lowestPriceFmt', $lowestFmt);
$ca->assign('currSymbol', $currSymbol);
$ca->assign('templatefile', 'domain');
$ca->setTemplate('domain');
$ca->output();
