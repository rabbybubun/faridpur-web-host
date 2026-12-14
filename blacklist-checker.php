<?php
/**
 * Faridpur Web Host - IP & Domain Anti-Spam Blacklist Checker Tool
 * Scans host IP against major DNSBL & RBL databases (Spamhaus, Barracuda, SpamCop, SORBS)
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Free IP & Domain Blacklist Checker - Scan Spamhaus, Barracuda & RBLs | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('blacklist-checker.php', 'Blacklist Checker');
$ca->initPage();

function sanitizeBlTarget($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    return strtolower(trim($d));
}

$rblLists = [
    ['name' => 'Spamhaus ZEN', 'zone' => 'zen.spamhaus.org', 'desc' => 'Composite anti-spam blacklist'],
    ['name' => 'Barracuda BRBL', 'zone' => 'b.barracudacentral.org', 'desc' => 'Barracuda Networks Reputation'],
    ['name' => 'SpamCop', 'zone' => 'bl.spamcop.net', 'desc' => 'Spam reporting system database'],
    ['name' => 'SORBS Aggregate', 'zone' => 'dnsbl.sorbs.net', 'desc' => 'Spam and Open Relay Blocking System'],
    ['name' => 'Abuseat CBL', 'zone' => 'cbl.abuseat.org', 'desc' => 'Composite Blocking List'],
    ['name' => 'Mailspike IP', 'zone' => 'bl.mailspike.net', 'desc' => 'Reputation and botnet tracker'],
    ['name' => 'Backscatterer', 'zone' => 'ips.backscatterer.org', 'desc' => 'Misconfigured NDR and autoresponder blacklist'],
    ['name' => 'GBUdb Truncate', 'zone' => 'truncate.gbudb.net', 'desc' => 'Real-time collaborative spam detector']
];

$searchedHost = '';
$resolvedIp = '';
$scanResults = [];
$totalListed = 0;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['host'])) {
    $raw = $_POST['host'] ?? $_GET['host'] ?? '';
    $searchedHost = sanitizeBlTarget($raw);

    if (empty($searchedHost)) {
        $error = 'Please enter an IP address or domain name (e.g. faridpurwebhost.com or 1.1.1.1).';
    } else {
        $ip = filter_var($searchedHost, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? $searchedHost : @gethostbyname($searchedHost);

        if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $error = "Could not resolve an IPv4 address for \"{$searchedHost}\".";
        } else {
            $resolvedIp = $ip;
            $reversedIp = implode('.', array_reverse(explode('.', $ip)));

            foreach ($rblLists as $rbl) {
                $lookup = $reversedIp . '.' . $rbl['zone'];
                $res = @gethostbyname($lookup);
                $isListed = ($res !== $lookup);

                if ($isListed) {
                    $totalListed++;
                }

                $scanResults[] = [
                    'name' => $rbl['name'],
                    'zone' => $rbl['zone'],
                    'desc' => $rbl['desc'],
                    'isListed' => $isListed,
                    'status' => $isListed ? 'Listed' : 'Clean'
                ];
            }
        }
    }
}

$ca->assign('searchedHost', $searchedHost);
$ca->assign('resolvedIp', $resolvedIp);
$ca->assign('scanResults', $scanResults);
$ca->assign('totalListed', $totalListed);
$ca->assign('totalChecked', count($rblLists));
$ca->assign('error', $error);

$ca->setTemplate('blacklist-checker');
$ca->output();
