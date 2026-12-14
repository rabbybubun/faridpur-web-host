<?php
/**
 * Faridpur Web Host - HTTP Response Headers & Protocol Inspector
 * Inspect server headers, HTTP protocol, compression, and security headers
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("HTTP Response Headers Checker - Inspect Server Headers | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('headers.php', 'HTTP Headers');
$ca->initPage();

function sanitizeHeadersUrl($input) {
    $url = trim($input);
    if (empty($url)) return '';
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

function analyzeHttpHeaders($targetUrl) {
    if (empty($targetUrl)) {
        return [
            'status' => 'fail',
            'error' => 'Please enter a valid website address (e.g. faridpurwebhost.com or google.com).'
        ];
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $targetUrl);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $targetUrl;
    curl_close($ch);

    if ($response === false || empty($response)) {
        return [
            'status' => 'fail',
            'error' => 'Could not connect to ' . htmlspecialchars($targetUrl) . '. Please ensure the server is online and reachable.'
        ];
    }

    $headerSections = explode("\r\n\r\n", trim($response));
    $lastSection = end($headerSections);
    $lines = explode("\r\n", $lastSection);

    $firstLine = array_shift($lines);
    $protocolStr = 'HTTP/1.1';
    if (preg_match('#^(HTTP/[0-9\.]+)#i', $firstLine, $m)) {
        $protocolStr = strtoupper($m[1]);
    }

    $allHeaders = [];
    $rawMap = [];
    foreach ($lines as $line) {
        if (strpos($line, ':') !== false) {
            list($key, $val) = explode(':', $line, 2);
            $cleanKey = trim($key);
            $cleanVal = trim($val);
            $allHeaders[] = [
                'name' => $cleanKey,
                'value' => $cleanVal
            ];
            $rawMap[strtolower($cleanKey)] = $cleanVal;
        }
    }

    $server = $rawMap['server'] ?? 'N/A';
    $contentType = $rawMap['content-type'] ?? 'N/A';

    $securityChecks = [
        [
            'header' => 'strict-transport-security',
            'name' => 'Strict-Transport-Security (HSTS)',
            'importance' => 'High',
            'desc' => 'Enforces secure HTTPS connections and prevents SSL stripping attacks.',
        ],
        [
            'header' => 'content-security-policy',
            'name' => 'Content-Security-Policy (CSP)',
            'importance' => 'High',
            'desc' => 'Restricts unauthorized scripts and assets to mitigate XSS and code injection.',
        ],
        [
            'header' => 'x-frame-options',
            'name' => 'X-Frame-Options',
            'importance' => 'High',
            'desc' => 'Prevents clickjacking attacks by controlling whether the site can be framed.',
        ],
        [
            'header' => 'x-content-type-options',
            'name' => 'X-Content-Type-Options',
            'importance' => 'Medium',
            'desc' => 'Stops browsers from MIME-sniffing away from the declared Content-Type.',
        ],
        [
            'header' => 'referrer-policy',
            'name' => 'Referrer-Policy',
            'importance' => 'Medium',
            'desc' => 'Protects user privacy by controlling how much referrer data is sent with requests.',
        ],
        [
            'header' => 'permissions-policy',
            'name' => 'Permissions-Policy',
            'importance' => 'Low',
            'desc' => 'Restricts access to browser features such as camera, microphone, and geolocation.',
        ]
    ];

    $passed = 0;
    $checksResult = [];
    foreach ($securityChecks as $sc) {
        $key = $sc['header'];
        $has = isset($rawMap[$key]) && !empty($rawMap[$key]);
        if ($has) $passed++;
        $checksResult[] = [
            'name' => $sc['name'],
            'importance' => $sc['importance'],
            'desc' => $sc['desc'],
            'status' => $has,
            'value' => $has ? $rawMap[$key] : 'Missing / Not Configured'
        ];
    }

    $total = count($securityChecks);
    if ($passed >= 5) {
        $grade = 'A+';
        $gradeColor = '#16a34a';
    } elseif ($passed >= 4) {
        $grade = 'A';
        $gradeColor = '#059669';
    } elseif ($passed >= 3) {
        $grade = 'B';
        $gradeColor = '#2563eb';
    } elseif ($passed >= 2) {
        $grade = 'C';
        $gradeColor = '#eab308';
    } elseif ($passed >= 1) {
        $grade = 'D';
        $gradeColor = '#ea580c';
    } else {
        $grade = 'F';
        $gradeColor = '#dc2626';
    }

    return [
        'status' => 'success',
        'grade' => $grade,
        'grade_color' => $gradeColor,
        'target_url' => $finalUrl,
        'http_protocol' => $protocolStr,
        'http_code' => $httpCode ?: 200,
        'server' => $server,
        'content_type' => $contentType,
        'passed_checks' => $passed,
        'total_checks' => $total,
        'security_checks' => $checksResult,
        'all_headers' => $allHeaders
    ];
}

$rawUrl = $_REQUEST['url'] ?? '';
$testUrl = !empty($rawUrl) ? sanitizeHeadersUrl($rawUrl) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$headerResult = null;
if (!empty($rawUrl)) {
    $headerResult = analyzeHttpHeaders($testUrl ?: $rawUrl);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($headerResult);
        exit;
    }
}

$ca->assign('testUrl', $testUrl ?: $rawUrl);
$ca->assign('headerResult', $headerResult);

$ca->setTemplate('headers');
$ca->output();
