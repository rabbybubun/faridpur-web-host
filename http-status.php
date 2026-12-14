<?php
/**
 * Faridpur Web Host - HTTP Status Code & Protocol Checker Tool
 * Inspects server HTTP status codes, protocols (HTTP/1.1, HTTP/2, HTTP/3), response time, and explanations
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("HTTP Status Code & Protocol Checker - Inspect 200, 301, 404, 500 | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('http-status.php', 'HTTP Status Checker');
$ca->initPage();

function sanitizeStatusUrl($input) {
    $url = trim($input);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return $url;
}

$statusDescriptions = [
    200 => ['title' => '200 OK', 'class' => 'success', 'desc' => 'Standard response for successful HTTP requests. The requested resource was successfully retrieved.'],
    301 => ['title' => '301 Moved Permanently', 'class' => 'info', 'desc' => 'The target resource has been assigned a new permanent URI. Any future references should use this new URI.'],
    302 => ['title' => '302 Found (Temporary Redirect)', 'class' => 'info', 'desc' => 'The target resource resides temporarily under a different URI.'],
    400 => ['title' => '400 Bad Request', 'class' => 'warning', 'desc' => 'The server cannot or will not process the request due to an apparent client error.'],
    401 => ['title' => '401 Unauthorized', 'class' => 'warning', 'desc' => 'Authentication is required and has failed or has not yet been provided.'],
    403 => ['title' => '403 Forbidden', 'class' => 'danger', 'desc' => 'The server understood the request but refuses to authorize it (e.g. file permission restrictions or IP blocking).'],
    404 => ['title' => '404 Not Found', 'class' => 'danger', 'desc' => 'The requested resource could not be found on the server. Commonly caused by broken links or deleted files.'],
    500 => ['title' => '500 Internal Server Error', 'class' => 'danger', 'desc' => 'A generic error message indicating that an unexpected condition occurred on the server (e.g. PHP fatal error or bad .htaccess).'],
    502 => ['title' => '502 Bad Gateway', 'class' => 'danger', 'desc' => 'The server, while acting as a gateway or proxy, received an invalid response from the inbound upstream server.'],
    503 => ['title' => '503 Service Unavailable', 'class' => 'danger', 'desc' => 'The server is currently unable to handle the request due to temporary overloading or maintenance.']
];

$searchedUrl = '';
$statusData = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['url'])) {
    $raw = $_POST['url'] ?? $_GET['url'] ?? '';
    $searchedUrl = sanitizeStatusUrl($raw);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $searchedUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) FaridpurWebHost-HttpStatusChecker/2.0'
    ]);

    $start = microtime(true);
    $rawHeaders = curl_exec($ch);
    $duration = round((microtime(true) - $start) * 1000);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $httpVersion = curl_getinfo($ch, CURLINFO_HTTP_VERSION);
    $serverIp = curl_getinfo($ch, CURLINFO_PRIMARY_IP);
    curl_close($ch);

    if ($rawHeaders === false) {
        $error = 'Could not reach server. Please check the website URL and try again.';
    } else {
        $versionLabel = 'HTTP/1.1';
        if ($httpVersion === CURL_HTTP_VERSION_2_0 || $httpVersion === 2 || $httpVersion === 3) {
            $versionLabel = 'HTTP/2';
        } elseif ($httpVersion === 30) {
            $versionLabel = 'HTTP/3 (QUIC)';
        }

        $codeInfo = $statusDescriptions[$httpCode] ?? [
            'title' => "HTTP {$httpCode}",
            'class' => ($httpCode >= 200 && $httpCode < 400) ? 'success' : 'danger',
            'desc' => 'Standard HTTP response code returned by destination web server.'
        ];

        $statusData = [
            'url' => $searchedUrl,
            'code' => $httpCode,
            'info' => $codeInfo,
            'version' => $versionLabel,
            'serverIp' => $serverIp,
            'duration' => $duration
        ];
    }
}

$ca->assign('searchedUrl', $searchedUrl);
$ca->assign('statusData', $statusData);
$ca->assign('error', $error);

$ca->setTemplate('http-status');
$ca->output();
