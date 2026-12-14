<?php
/**
 * Faridpur Web Host - Website Uptime & Availability Checker Tool
 * Tests real-time availability, HTTP response status, DNS resolution, TLS handshake, and download speed
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Website Uptime & Availability Checker - Free Online Monitor | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('uptime-checker.php', 'Uptime Checker');
$ca->initPage();

function sanitizeUptimeUrl($input) {
    $url = trim($input);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return $url;
}

$searchedUrl = '';
$uptimeData = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['url'])) {
    $raw = $_POST['url'] ?? $_GET['url'] ?? '';
    $searchedUrl = sanitizeUptimeUrl($raw);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $searchedUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_NOBODY => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'FaridpurWebHost-UptimeMonitor/2.0'
    ]);

    $start = microtime(true);
    $res = curl_exec($ch);
    $totalDuration = round((microtime(true) - $start) * 1000);
    $info = curl_getinfo($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($res === false) {
        $uptimeData = [
            'isUp' => false,
            'status' => 'Down / Unreachable',
            'httpCode' => 0,
            'namelookup' => 0,
            'connect' => 0,
            'starttransfer' => 0,
            'totalTime' => $totalDuration,
            'error' => $curlErr ?: 'Connection timed out or failed to resolve.'
        ];
    } else {
        $httpCode = $info['http_code'] ?? 200;
        $isUp = ($httpCode >= 200 && $httpCode < 400);

        $uptimeData = [
            'isUp' => $isUp,
            'status' => $isUp ? 'Online (Operational)' : "Degraded (HTTP {$httpCode})",
            'httpCode' => $httpCode,
            'namelookup' => round(($info['namelookup_time'] ?? 0) * 1000),
            'connect' => round(($info['connect_time'] ?? 0) * 1000),
            'appconnect' => round(($info['appconnect_time'] ?? 0) * 1000), // TLS
            'starttransfer' => round(($info['starttransfer_time'] ?? 0) * 1000), // TTFB
            'totalTime' => $totalDuration,
            'effectiveUrl' => $info['url'] ?? $searchedUrl
        ];
    }
}

$ca->assign('searchedUrl', $searchedUrl);
$ca->assign('uptimeData', $uptimeData);
$ca->assign('error', $error);

$ca->setTemplate('uptime-checker');
$ca->output();
