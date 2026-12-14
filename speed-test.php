<?php
/**
 * Faridpur Web Host - Website Speed Test Tool
 * Diagnoses webpage latency, TTFB, DNS resolution time, SSL handshake, and download speed
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Website Speed Test - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('speed-test.php', 'Speed Test');
$ca->initPage();

function runSpeedTest($url) {
    $url = trim($url);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }

    $parsed = parse_url($url);
    if (empty($parsed['host'])) {
        return [
            'status' => 'fail',
            'error' => 'Please enter a valid website address or domain name.'
        ];
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 6);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) FaridpurWebHost-SpeedTester/2.0');

    $content = curl_exec($ch);
    $curlErr = curl_error($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    if ($content === false && !empty($curlErr)) {
        return [
            'status' => 'fail',
            'error' => 'Connection failed: ' . htmlspecialchars($curlErr)
        ];
    }

    $dnsTime = round(($info['namelookup_time'] ?? 0) * 1000);
    $connectTime = round((($info['connect_time'] ?? 0) - ($info['namelookup_time'] ?? 0)) * 1000);
    if ($connectTime < 0) $connectTime = 0;
    
    $sslTime = 0;
    if (!empty($info['appconnect_time']) && $info['appconnect_time'] > 0) {
        $sslTime = round(($info['appconnect_time'] - $info['connect_time']) * 1000);
        if ($sslTime < 0) $sslTime = 0;
    }

    $ttfb = round((($info['starttransfer_time'] ?? 0) - max($info['appconnect_time'] ?? 0, $info['connect_time'] ?? 0)) * 1000);
    if ($ttfb < 0) $ttfb = 0;

    $downloadTime = round((($info['total_time'] ?? 0) - ($info['starttransfer_time'] ?? 0)) * 1000);
    if ($downloadTime < 0) $downloadTime = 0;

    $totalTimeMs = round(($info['total_time'] ?? 0) * 1000);
    $downloadKb = round(($info['size_download'] ?? 0) / 1024, 2);
    $speedKbps = round((($info['speed_download'] ?? 0) * 8) / 1024, 1);

    // Rating determination
    $rating = 'Excellent';
    $ratingColor = '#10b981';
    $score = 95;
    if ($totalTimeMs > 2500) {
        $rating = 'Needs Improvement';
        $ratingColor = '#ef4444';
        $score = 48;
    } elseif ($totalTimeMs > 1500) {
        $rating = 'Moderate';
        $ratingColor = '#f59e0b';
        $score = 72;
    } elseif ($totalTimeMs > 800) {
        $rating = 'Good';
        $ratingColor = '#3b82f6';
        $score = 86;
    }

    return [
        'status' => 'success',
        'target_url' => $url,
        'final_url' => $info['url'] ?? $url,
        'http_code' => $info['http_code'] ?? 200,
        'score' => $score,
        'rating' => $rating,
        'rating_color' => $ratingColor,
        'total_time_ms' => $totalTimeMs,
        'dns_time_ms' => $dnsTime,
        'connect_time_ms' => $connectTime,
        'ssl_time_ms' => $sslTime,
        'ttfb_ms' => $ttfb,
        'download_time_ms' => $downloadTime,
        'download_kb' => $downloadKb,
        'speed_kbps' => $speedKbps,
        'primary_ip' => $info['primary_ip'] ?? 'N/A',
        'content_type' => $info['content_type'] ?? 'text/html',
        'redirect_count' => $info['redirect_count'] ?? 0
    ];
}

$testUrl = isset($_REQUEST['url']) ? trim($_REQUEST['url']) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$speedResult = null;
if (!empty($testUrl)) {
    $speedResult = runSpeedTest($testUrl);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($speedResult);
        exit;
    }
}

$ca->assign('testUrl', $testUrl);
$ca->assign('speedResult', $speedResult);

$ca->setTemplate('speed-test');
$ca->output();
