<?php
/**
 * Faridpur Web Host - Website Security Headers Scanner & Grade Auditor
 * Analyzes HSTS, CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, and awards a Security Grade (A+ to F)
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Website Security Headers Scanner & Grade Auditor - Free OWASP Test | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('security-headers.php', 'Security Headers');
$ca->initPage();

function sanitizeSecUrl($input) {
    $url = trim($input);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return $url;
}

$searchedUrl = '';
$audit = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['url'])) {
    $raw = $_POST['url'] ?? $_GET['url'] ?? '';
    $searchedUrl = sanitizeSecUrl($raw);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $searchedUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) FaridpurWebHost-SecScanner/2.0'
    ]);

    $rawResponse = curl_exec($ch);
    $curlErr = curl_error($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    if ($rawResponse === false) {
        $error = 'Could not fetch headers: ' . ($curlErr ?: 'Server timed out or connection failed.');
    } else {
        // Parse raw headers into associative array
        $headerLines = explode("\r\n", $rawResponse);
        $headers = [];
        foreach ($headerLines as $line) {
            if (strpos($line, ':') !== false) {
                list($k, $v) = explode(':', $line, 2);
                $headers[strtolower(trim($k))] = trim($v);
            }
        }

        $checks = [];
        $score = 100;

        // 1. HSTS
        if (!empty($headers['strict-transport-security'])) {
            $checks['hsts'] = [
                'status' => 'pass',
                'name' => 'Strict-Transport-Security (HSTS)',
                'val' => $headers['strict-transport-security'],
                'desc' => 'Enforces HTTPS encryption and prevents SSL-stripping attacks.'
            ];
        } else {
            $score -= 25;
            $checks['hsts'] = [
                'status' => 'fail',
                'name' => 'Strict-Transport-Security (HSTS)',
                'val' => 'Missing',
                'desc' => 'Missing HSTS header. Connections can be vulnerable to downgrade attacks.'
            ];
        }

        // 2. CSP
        if (!empty($headers['content-security-policy'])) {
            $checks['csp'] = [
                'status' => 'pass',
                'name' => 'Content-Security-Policy (CSP)',
                'val' => substr($headers['content-security-policy'], 0, 100) . '...',
                'desc' => 'Restricts script execution sources to prevent Cross-Site Scripting (XSS).'
            ];
        } else {
            $score -= 25;
            $checks['csp'] = [
                'status' => 'fail',
                'name' => 'Content-Security-Policy (CSP)',
                'val' => 'Missing',
                'desc' => 'Missing CSP header. Highly vulnerable to XSS and malicious script injection.'
            ];
        }

        // 3. X-Frame-Options
        if (!empty($headers['x-frame-options'])) {
            $checks['xfo'] = [
                'status' => 'pass',
                'name' => 'X-Frame-Options',
                'val' => $headers['x-frame-options'],
                'desc' => 'Prevents clickjacking by disabling embedding inside external iframes.'
            ];
        } else {
            $score -= 15;
            $checks['xfo'] = [
                'status' => 'fail',
                'name' => 'X-Frame-Options',
                'val' => 'Missing',
                'desc' => 'Missing X-Frame-Options. Site can be embedded in malicious iframes.'
            ];
        }

        // 4. X-Content-Type-Options
        if (!empty($headers['x-content-type-options']) && strtolower($headers['x-content-type-options']) === 'nosniff') {
            $checks['xcto'] = [
                'status' => 'pass',
                'name' => 'X-Content-Type-Options',
                'val' => 'nosniff',
                'desc' => 'Prevents browsers from MIME-sniffing away from the declared content-type.'
            ];
        } else {
            $score -= 15;
            $checks['xcto'] = [
                'status' => 'fail',
                'name' => 'X-Content-Type-Options',
                'val' => 'Missing or Invalid',
                'desc' => 'Should be set to "nosniff" to prevent MIME confusion attacks.'
            ];
        }

        // 5. Referrer-Policy
        if (!empty($headers['referrer-policy'])) {
            $checks['ref'] = [
                'status' => 'pass',
                'name' => 'Referrer-Policy',
                'val' => $headers['referrer-policy'],
                'desc' => 'Controls how much referrer information is sent with outbound requests.'
            ];
        } else {
            $score -= 10;
            $checks['ref'] = [
                'status' => 'warn',
                'name' => 'Referrer-Policy',
                'val' => 'Missing',
                'desc' => 'Missing Referrer-Policy. May leak sensitive URL paths to third parties.'
            ];
        }

        // 6. Permissions-Policy
        if (!empty($headers['permissions-policy'])) {
            $checks['perm'] = [
                'status' => 'pass',
                'name' => 'Permissions-Policy',
                'val' => substr($headers['permissions-policy'], 0, 70) . '...',
                'desc' => 'Restricts browser hardware access (camera, microphone, geolocation).'
            ];
        } else {
            $score -= 10;
            $checks['perm'] = [
                'status' => 'warn',
                'name' => 'Permissions-Policy',
                'val' => 'Missing',
                'desc' => 'Allows default browser feature access without restrictions.'
            ];
        }

        // Grade calculation
        $score = max(0, $score);
        $grade = 'F';
        if ($score >= 95) $grade = 'A+';
        elseif ($score >= 85) $grade = 'A';
        elseif ($score >= 70) $grade = 'B';
        elseif ($score >= 50) $grade = 'C';
        elseif ($score >= 35) $grade = 'D';

        $audit = [
            'url' => $searchedUrl,
            'score' => $score,
            'grade' => $grade,
            'checks' => $checks,
            'rawHeaders' => $rawResponse
        ];
    }
}

$ca->assign('searchedUrl', $searchedUrl);
$ca->assign('audit', $audit);
$ca->assign('error', $error);

$ca->setTemplate('security-headers');
$ca->output();
