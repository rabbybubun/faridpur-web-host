<?php
/**
 * Faridpur Web Host - IP Lookup Tool
 * Query IPv4, IPv6 and domain geolocation, ISP, ASN, and network info
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("IP Address Lookup - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('ip-lookup.php', 'IP Lookup');
$ca->initPage();

function getClientIpAddress() {
    $headers = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED_FOR',
        'REMOTE_ADDR'
    ];
    foreach ($headers as $h) {
        if (!empty($_SERVER[$h])) {
            $ips = explode(',', $_SERVER[$h]);
            $ip = trim($ips[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '127.0.0.1';
}

function queryIpDetails($query) {
    $query = trim($query);
    $query = preg_replace('#^https?://#i', '', $query);
    $query = preg_replace('#/.*$#', '', $query);
    $query = preg_replace('#:[0-9]+$#', '', $query);

    // If host is domain, resolve IP
    $resolvedIp = $query;
    if (!filter_var($query, FILTER_VALIDATE_IP)) {
        $ip = @gethostbyname($query);
        if ($ip && $ip !== $query) {
            $resolvedIp = $ip;
        }
    }

    $data = [
        'query' => $query,
        'ip' => $resolvedIp,
        'status' => 'success',
        'country' => 'Unknown',
        'countryCode' => 'UN',
        'region' => 'N/A',
        'city' => 'N/A',
        'zip' => 'N/A',
        'lat' => 0,
        'lon' => 0,
        'timezone' => 'UTC',
        'isp' => 'Unknown ISP',
        'org' => 'Unknown Org',
        'as' => 'N/A',
        'reverse' => @gethostbyaddr($resolvedIp) ?: $resolvedIp,
        'error' => null
    ];

    if (!filter_var($resolvedIp, FILTER_VALIDATE_IP)) {
        $data['status'] = 'fail';
        $data['error'] = 'Invalid IP address or domain hostname provided.';
        return $data;
    }

    // Call free geolocation API with timeout
    $apiUrl = "http://ip-api.com/json/" . urlencode($resolvedIp) . "?fields=status,message,country,countryCode,region,regionName,city,zip,lat,lon,timezone,isp,org,as,query";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 4);
    curl_setopt($ch, CURLOPT_USERAGENT, 'FaridpurWebHost-IPLookup/1.0');
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp && $httpCode === 200) {
        $json = @json_decode($resp, true);
        if (!empty($json) && $json['status'] === 'success') {
            $data['country'] = $json['country'] ?? 'Unknown';
            $data['countryCode'] = strtoupper($json['countryCode'] ?? 'UN');
            $data['region'] = $json['regionName'] ?? ($json['region'] ?? 'N/A');
            $data['city'] = $json['city'] ?? 'N/A';
            $data['zip'] = $json['zip'] ?? 'N/A';
            $data['lat'] = $json['lat'] ?? 0;
            $data['lon'] = $json['lon'] ?? 0;
            $data['timezone'] = $json['timezone'] ?? 'UTC';
            $data['isp'] = $json['isp'] ?? 'N/A';
            $data['org'] = $json['org'] ?? 'N/A';
            $data['as'] = $json['as'] ?? 'N/A';
        }
    }

    return $data;
}

$userIp = getClientIpAddress();
$searchIp = isset($_REQUEST['ip']) ? trim($_REQUEST['ip']) : $userIp;
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$ipResult = null;
if (!empty($searchIp)) {
    $ipResult = queryIpDetails($searchIp);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($ipResult);
        exit;
    }
}

$ca->assign('userIp', $userIp);
$ca->assign('searchIp', $searchIp);
$ca->assign('ipResult', $ipResult);

$ca->setTemplate('ip-lookup');
$ca->output();
