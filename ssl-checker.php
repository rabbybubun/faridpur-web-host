<?php
/**
 * Faridpur Web Host - SSL Certificate Checker Tool
 * Inspect SSL/TLS status, issuer, validity, expiration countdown, and cipher details
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("SSL Certificate Checker - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('ssl-checker.php', 'SSL Checker');
$ca->initPage();

function sanitizeSslHost($input) {
    $host = trim($input);
    $host = preg_replace('#^https?://#i', '', $host);
    $host = preg_replace('#/.*$#', '', $host);
    $host = preg_replace('#:[0-9]+$#', '', $host);
    $host = strtolower(trim($host));
    $host = preg_replace('#[^a-z0-9\.\-]#i', '', $host);
    return $host;
}

function checkSslCertificate($host) {
    $result = [
        'host' => $host,
        'isValid' => false,
        'isExpired' => false,
        'commonName' => 'N/A',
        'issuer' => 'N/A',
        'validFrom' => 'N/A',
        'validTo' => 'N/A',
        'daysLeft' => 0,
        'sans' => [],
        'signatureType' => 'N/A',
        'serialNumber' => 'N/A',
        'error' => null
    ];

    if (empty($host) || strpos($host, '.') === false) {
        $result['error'] = 'Please enter a valid domain name (e.g. faridpurwebhost.com or github.com).';
        return $result;
    }

    $g = stream_context_create([
        "ssl" => [
            "capture_peer_cert" => true,
            "verify_peer" => false,
            "verify_peer_name" => false,
            "timeout" => 5
        ]
    ]);

    $client = @stream_socket_client(
        "ssl://" . $host . ":443",
        $errno,
        $errstr,
        5,
        STREAM_CLIENT_CONNECT,
        $g
    );

    if (!$client) {
        $result['error'] = "Could not connect to {$host} on port 443 (SSL/TLS). Please verify the server is online and port 443 is open.";
        return $result;
    }

    $params = stream_context_get_params($client);
    fclose($client);

    if (empty($params['options']['ssl']['peer_certificate'])) {
        $result['error'] = "Could not retrieve SSL certificate from {$host}.";
        return $result;
    }

    $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);
    if (!$cert) {
        $result['error'] = "Could not parse X.509 certificate data.";
        return $result;
    }

    $validFromTime = $cert['validFrom_time_t'] ?? 0;
    $validToTime = $cert['validTo_time_t'] ?? 0;
    $now = time();

    $result['commonName'] = $cert['subject']['CN'] ?? $host;
    $result['issuer'] = $cert['issuer']['O'] ?? ($cert['issuer']['CN'] ?? 'Unknown CA');
    if (!empty($cert['issuer']['CN']) && !empty($cert['issuer']['O']) && $cert['issuer']['CN'] !== $cert['issuer']['O']) {
        $result['issuer'] = $cert['issuer']['O'] . ' (' . $cert['issuer']['CN'] . ')';
    }

    $result['validFrom'] = $validFromTime ? date('M d, Y H:i:s T', $validFromTime) : 'N/A';
    $result['validTo'] = $validToTime ? date('M d, Y H:i:s T', $validToTime) : 'N/A';

    $diffSec = $validToTime - $now;
    $daysRemaining = (int)floor($diffSec / 86400);
    $result['daysLeft'] = $daysRemaining;

    if ($now >= $validFromTime && $now <= $validToTime) {
        $result['isValid'] = true;
        $result['isExpired'] = false;
    } else {
        $result['isValid'] = false;
        $result['isExpired'] = ($now > $validToTime);
    }

    if (!empty($cert['extensions']['subjectAltName'])) {
        $sanList = explode(',', $cert['extensions']['subjectAltName']);
        foreach ($sanList as $san) {
            $san = trim(str_ireplace('DNS:', '', $san));
            if (!empty($san)) {
                $result['sans'][] = $san;
            }
        }
    }

    $result['signatureType'] = $cert['signatureTypeSN'] ?? 'N/A';
    $result['serialNumber'] = isset($cert['serialNumberHex']) ? $cert['serialNumberHex'] : (isset($cert['serialNumber']) ? $cert['serialNumber'] : 'N/A');

    return $result;
}

$searchHost = isset($_REQUEST['domain']) ? sanitizeSslHost($_REQUEST['domain']) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$sslResult = null;
if (!empty($searchHost)) {
    $sslResult = checkSslCertificate($searchHost);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($sslResult);
        exit;
    }
}

$ca->assign('searchHost', $searchHost);
$ca->assign('sslResult', $sslResult);

$ca->setTemplate('ssl-checker');
$ca->output();
