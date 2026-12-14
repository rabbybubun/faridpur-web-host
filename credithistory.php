<?php
use WHMCS\ClientArea;
use WHMCS\Database\Capsule;

define('CLIENTAREA', true);
if (!defined('WHMCS')) {
    require_once __DIR__ . '/init.php';
}

$ca = new ClientArea();
$ca->setPageTitle('Credit History');
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('clientarea.php', Lang::trans('clientareatitle'));
$ca->addToBreadCrumb('credithistory.php', 'Credit History');
$ca->initPage();
$ca->requireLogin();

$uid = (int)\WHMCS\Session::get('uid');
$client = Capsule::table('tblclients')->where('id', $uid)->first();
$balance = $client ? (float)$client->credit : 0.00;

$currency = getCurrency($uid);
$currencyPrefix = !empty($currency['prefix']) ? $currency['prefix'] : 'TK ';
$currencySuffix = !empty($currency['suffix']) ? $currency['suffix'] : ' BDT';

// Fetch all credit logs
$rawCredits = Capsule::table('tblcredit')
    ->where('clientid', $uid)
    ->orderBy('id', 'desc')
    ->get();

$credits = [];
$totalDeposited = 0.00;
$totalUsed = 0.00;
$depositedCount = 0;
$usedCount = 0;

foreach ($rawCredits as $rc) {
    $amt = (float)$rc->amount;
    $isPositive = ($amt > 0);
    if ($isPositive) {
        $totalDeposited += $amt;
        $depositedCount++;
        $type = 'Credit Added';
        $typeClass = 'deposit';
        $typeIcon = 'fa-arrow-down';
    } else {
        $totalUsed += abs($amt);
        $usedCount++;
        $type = 'Credit Used';
        $typeClass = 'usage';
        $typeIcon = 'fa-arrow-up';
    }

    // Try extracting invoice number from description or relid
    $invNum = '';
    $invId = 0;
    if ($rc->relid > 0) {
        $invId = (int)$rc->relid;
        $inv = Capsule::table('tblinvoices')->where('id', $invId)->where('userid', $uid)->first();
        if ($inv) {
            $invNum = !empty($inv->invoicenum) ? $inv->invoicenum : (string)$inv->id;
        }
    }
    if (!$invNum && preg_match('/Invoice\s*#?([0-9]+)/i', $rc->description, $m)) {
        $possibleNum = $m[1];
        $inv = Capsule::table('tblinvoices')->where(function($q) use ($possibleNum) {
            $q->where('id', $possibleNum)->orWhere('invoicenum', $possibleNum);
        })->where('userid', $uid)->first();
        if ($inv) {
            $invId = $inv->id;
            $invNum = !empty($inv->invoicenum) ? $inv->invoicenum : (string)$inv->id;
        } else {
            $invNum = $possibleNum;
        }
    }

    // Human-friendly description formatting
    $cleanDesc = $rc->description;
    if (preg_match('/Fund Credit Note \d+ for Invoice #?(\d+)/i', $rc->description, $dm)) {
        $cleanDesc = 'Payment Applied to Invoice #' . $dm[1];
    } elseif (preg_match('/Add Funds Invoice #?(\d+)/i', $rc->description, $dm)) {
        $cleanDesc = 'Deposit via Invoice #' . $dm[1];
    } elseif (preg_match('/Invoice #?(\d+) Overpayment/i', $rc->description, $dm)) {
        $cleanDesc = 'Overpayment Credited from Invoice #' . $dm[1];
    }

    $credits[] = [
        'id' => $rc->id,
        'date' => date('d M Y', strtotime($rc->date)),
        'raw_date' => $rc->date,
        'description' => $cleanDesc,
        'original_description' => $rc->description,
        'amount' => $amt,
        'amount_abs' => abs($amt),
        'amount_formatted' => ($isPositive ? '+' : '-') . $currencyPrefix . number_format(abs($amt), 2) . $currencySuffix,
        'is_positive' => $isPositive,
        'type' => $type,
        'type_class' => $typeClass,
        'type_icon' => $typeIcon,
        'invoice_id' => $invId,
        'invoice_num' => $invNum,
    ];
}

$creditStats = [
    'balance' => $balance,
    'balanceFormatted' => $currencyPrefix . number_format($balance, 2) . $currencySuffix,
    'totalDeposited' => $totalDeposited,
    'totalDepositedFormatted' => $currencyPrefix . number_format($totalDeposited, 2) . $currencySuffix,
    'depositedCount' => $depositedCount,
    'totalUsed' => $totalUsed,
    'totalUsedFormatted' => $currencyPrefix . number_format($totalUsed, 2) . $currencySuffix,
    'usedCount' => $usedCount,
    'totalTransactions' => count($credits),
];

$ca->assign('credits', $credits);
$ca->assign('creditStats', $creditStats);
$ca->assign('clientCreditBalance', $balance);
$ca->assign('currencyPrefix', $currencyPrefix);
$ca->assign('currencySuffix', $currencySuffix);

$ca->setTemplate('credithistory');
$ca->output();
