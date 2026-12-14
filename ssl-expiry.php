<?php
/**
 * Faridpur Web Host - SSL Certificate Expiry Tracker & Renewal Alert Tool
 * Calculates days remaining until expiration, issuer CA, valid dates, and warns before expiration
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("SSL Certificate Expiry Checker - Track SSL Expiration Date | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('ssl-expiry.php', 'SSL Expiry Tracker');
$ca->initPage();

function sanitizeSslDomain($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    return strtolower(trim($d));
}

$searchedDomain = '';
$sslInfo = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $raw = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizeSslDomain($raw);

    if (empty($searchedDomain)) {
        $error = 'Please enter a valid domain name (e.g. faridpurwebhost.com).';
    } else {
        $g = stream_context_create([
            "ssl" => [
                "capture_peer_cert" => true,
                "verify_peer" => false,
                "verify_peer_name" => false
            ]
        ]);

        $r = @stream_socket_client("ssl://{$searchedDomain}:443", $errno, $errstr, 6, STREAM_CLIENT_CONNECT, $g);

        if (!$r) {
            $error = "Could not connect to {$searchedDomain} on port 443: {$errstr}";
        } else {
            $params = stream_context_get_params($r);
            $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);
            fclose($r);

            if (!$cert) {
                $error = "Failed to parse SSL certificate for {$searchedDomain}.";
            } else {
                $validFrom = $cert['validFrom_time_t'] ?? 0;
                $validTo = $cert['validTo_time_t'] ?? 0;
                $now = time();

                $daysRemaining = round(($validTo - $now) / 86400);
                $isExpired = ($daysRemaining < 0);

                $issuer = $cert['issuer']['O'] ?? ($cert['issuer']['CN'] ?? 'Unknown CA');
                $commonName = $cert['subject']['CN'] ?? $searchedDomain;
                $sans = $cert['extensions']['subjectAltName'] ?? '';

                $sslInfo = [
                    'domain' => $searchedDomain,
                    'commonName' => $commonName,
                    'issuer' => $issuer,
                    'validFrom' => date('d M Y, h:i A', $validFrom),
                    'validTo' => date('d M Y, h:i A', $validTo),
                    'daysRemaining' => $daysRemaining,
                    'isExpired' => $isExpired,
                    'sans' => $sans
                ];
            }
        }
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('sslInfo', $sslInfo);
$ca->assign('error', $error);

$ca->setTemplate('ssl-expiry');
$ca->output();
