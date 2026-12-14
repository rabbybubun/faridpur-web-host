<?php
/**
 * Faridpur Web Host - URL Redirect Path Checker Tool
 * Trace complete redirect chains (301, 302, 307, 308), detect loops, and audit status codes
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("URL Redirect Checker - Trace 301, 302, 307 & Canonical Redirects | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('redirect-checker.php', 'Redirect Checker');
$ca->initPage();

function sanitizeRedirectUrl($input) {
    $url = trim($input);
    if (empty($url)) return '';
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

function traceRedirectChain($startUrl) {
    $visited = [];
    $chain = [];
    $currentUrl = $startUrl;
    $maxHops = 12;
    $loopDetected = false;
    $hop = 1;

    while ($hop <= $maxHops) {
        if (in_array(strtolower($currentUrl), $visited)) {
            $loopDetected = true;
            $chain[] = [
                'hop' => $hop,
                'httpCode' => 310,
                'url' => $currentUrl,
                'target' => 'Redirect Loop'
            ];
            break;
        }
        $visited[] = strtolower($currentUrl);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $currentUrl);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 7);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $redirectUrl = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        curl_close($ch);

        if ($resp === false || empty($httpCode)) {
            $chain[] = [
                'hop' => $hop,
                'httpCode' => 0,
                'url' => $currentUrl,
                'target' => null
            ];
            break;
        }

        if (in_array($httpCode, [301, 302, 303, 307, 308]) && !empty($redirectUrl)) {
            // Resolve relative redirects if any
            if (!preg_match('#^https?://#i', $redirectUrl)) {
                $parsed = parse_url($currentUrl);
                $base = $parsed['scheme'] . '://' . $parsed['host'] . (isset($parsed['port']) ? ':' . $parsed['port'] : '');
                $redirectUrl = rtrim($base, '/') . '/' . ltrim($redirectUrl, '/');
            }

            $chain[] = [
                'hop' => $hop,
                'httpCode' => $httpCode,
                'url' => $currentUrl,
                'target' => $redirectUrl
            ];
            $currentUrl = $redirectUrl;
            $hop++;
        } else {
            $chain[] = [
                'hop' => $hop,
                'httpCode' => $httpCode,
                'url' => $currentUrl,
                'target' => null
            ];
            break;
        }
    }

    $finalHop = end($chain);
    $finalUrl = $finalHop ? $finalHop['url'] : $startUrl;

    return [
        'chain' => $chain,
        'finalUrl' => $finalUrl,
        'totalHops' => count($chain),
        'loopDetected' => $loopDetected
    ];
}

$rawUrl = $_REQUEST['url'] ?? '';
$searchedUrl = !empty($rawUrl) ? sanitizeRedirectUrl($rawUrl) : '';
$chain = [];
$finalUrl = '';
$totalHops = 0;
$loopDetected = false;
$error = null;

if (!empty($rawUrl)) {
    if (empty($searchedUrl)) {
        $error = 'Please enter a valid URL (e.g. faridpurwebhost.com or bit.ly/example).';
    } else {
        $trace = traceRedirectChain($searchedUrl);
        $chain = $trace['chain'];
        $finalUrl = $trace['finalUrl'];
        $totalHops = $trace['totalHops'];
        $loopDetected = $trace['loopDetected'];
    }
}

$ca->assign('searchedUrl', $rawUrl);
$ca->assign('chain', $chain);
$ca->assign('finalUrl', $finalUrl);
$ca->assign('totalHops', $totalHops);
$ca->assign('loopDetected', $loopDetected);
$ca->assign('error', $error);

$ca->setTemplate('redirect-checker');
$ca->output();
