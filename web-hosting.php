<?php
/**
 * FaridpurWebHost - Cloud NVMe Web Hosting (5 Packages)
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

$packageDefs = [
    [
        'pid' => 1,
        'name' => 'Starter',
        'badge' => 'Personal & Portfolio',
        'popular' => false,
        'storage' => '5 GB NVMe SSD',
        'websites' => '1 Website',
        'mailboxes' => '5 Mailboxes / website',
        'cpu_ram' => '2 CPU Cores / 4 GB RAM',
        'defaults' => ['annually' => $isUsd ? 15 : 1599, 'biennially' => $isUsd ? 25 : 2718, 'triennially' => $isUsd ? 33 : 3597],
    ],
    [
        'pid' => 2,
        'name' => 'Essential',
        'badge' => 'Small Business',
        'popular' => false,
        'storage' => '10 GB NVMe SSD',
        'websites' => '2 Websites',
        'mailboxes' => '5 Mailboxes / website',
        'cpu_ram' => '2 CPU Cores / 4 GB RAM',
        'defaults' => ['annually' => $isUsd ? 28 : 2999, 'biennially' => $isUsd ? 48 : 5099, 'triennially' => $isUsd ? 63 : 6749],
    ],
    [
        'pid' => 3,
        'name' => 'Business Pro',
        'badge' => 'Most Popular',
        'popular' => true,
        'storage' => '20 GB NVMe SSD',
        'websites' => '5 Websites',
        'mailboxes' => '5 Mailboxes / website',
        'cpu_ram' => '2 CPU Cores / 4 GB RAM',
        'defaults' => ['annually' => $isUsd ? 45 : 4999, 'biennially' => $isUsd ? 76 : 8499, 'triennially' => $isUsd ? 101 : 11249],
    ],
    [
        'pid' => 5,
        'name' => 'E-Commerce / Agency',
        'badge' => 'WooCommerce Ready',
        'popular' => false,
        'storage' => '40 GB NVMe SSD',
        'websites' => '10 Websites',
        'mailboxes' => '5 Mailboxes / website',
        'cpu_ram' => '2 CPU Cores / 4 GB RAM',
        'defaults' => ['annually' => $isUsd ? 75 : 8499, 'biennially' => $isUsd ? 128 : 14449, 'triennially' => $isUsd ? 169 : 19124],
    ],
    [
        'pid' => 6,
        'name' => 'Enterprise Cloud',
        'badge' => 'High Capacity',
        'popular' => false,
        'storage' => '75 GB NVMe SSD',
        'websites' => '20 Websites',
        'mailboxes' => '5 Mailboxes / website',
        'cpu_ram' => '2 CPU Cores / 4 GB RAM',
        'defaults' => ['annually' => $isUsd ? 135 : 14999, 'biennially' => $isUsd ? 229 : 25499, 'triennially' => $isUsd ? 304 : 33749],
    ],
];

$pids = array_column($packageDefs, 'pid');
$pricingRows = Capsule::table('tblpricing')
    ->where('type', 'product')
    ->where('currency', $currencyId)
    ->whereIn('relid', $pids)
    ->get()
    ->keyBy('relid');

$packages = [];
foreach ($packageDefs as $pkg) {
    $pr = $pricingRows->get($pkg['pid']);
    $p1 = ($pr && (float)$pr->annually > 0) ? (float)$pr->annually : $pkg['defaults']['annually'];
    $p2 = ($pr && (float)$pr->biennially > 0) ? (float)$pr->biennially : $pkg['defaults']['biennially'];
    $p3 = ($pr && (float)$pr->triennially > 0) ? (float)$pr->triennially : $pkg['defaults']['triennially'];

    $pkg['p1_fmt'] = $currSymbol . number_format($p1, 0);
    $pkg['p2_fmt'] = $currSymbol . number_format($p2, 0);
    $pkg['p3_fmt'] = $currSymbol . number_format($p3, 0);
    $pkg['p2_yr_fmt'] = $currSymbol . number_format(round($p2 / 2), 0);
    $pkg['p3_yr_fmt'] = $currSymbol . number_format(round($p3 / 3), 0);
    $packages[] = $pkg;
}

$ca = new ClientArea();
$ca->setPageTitle("Web Hosting Bangladesh | NVMe SSD & LiteSpeed Cloud | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', 'Home');
$ca->addToBreadCrumb('web-hosting.php', 'Web Hosting');
$ca->initPage();

$ca->assign('packages', $packages);
$ca->assign('currSymbol', $currSymbol);
$ca->assign('templatefile', 'web-hosting');
$ca->setTemplate('web-hosting');
$ca->output();
