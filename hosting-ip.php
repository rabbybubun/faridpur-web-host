<?php
/**
 * Faridpur Web Host - Hosting IP & Server Geolocation Checker Tool
 * Inspects server IP, country/city, ISP, ASN, reverse DNS (PTR), and network latency
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Hosting IP & Server Geolocation Checker - Find Host Info & ASN | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('hosting-ip.php', 'Hosting IP Checker');
$ca->initPage();

function sanitizeHostInput($input) {
    $h = trim($input);
    $h = preg_replace('#^https?://#i', '', $h);
    $h = preg_replace('#/.*$#', '', $h);
    $h = preg_replace('#:[0-9]+$#', '', $h);
    $h = strtolower(trim($h));
    return $h;
}

$searchedHost = '';
$geoData = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['host'])) {
    $rawHost = $_POST['host'] ?? $_GET['host'] ?? '';
    $searchedHost = sanitizeHostInput($rawHost);

    if (empty($searchedHost)) {
        $error = 'Please enter a valid domain name or IP address (e.g. faridpurwebhost.com or 1.1.1.1).';
    } else {
        $ip = filter_var($searchedHost, FILTER_VALIDATE_IP) ? $searchedHost : @gethostbyname($searchedHost);

        if (!$ip || $ip === $searchedHost && !filter_var($ip, FILTER_VALIDATE_IP)) {
            $error = "Could not resolve an IP address for \"{$searchedHost}\".";
        } else {
            // Reverse DNS (PTR)
            $ptr = @gethostbyaddr($ip);

            // Fetch Geolocation & ASN from ip-api.com
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => "http://ip-api.com/json/{$ip}?fields=status,message,country,countryCode,regionName,city,zip,lat,lon,timezone,isp,org,as,query",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_CONNECTTIMEOUT => 2
            ]);
            $raw = curl_exec($ch);
            curl_close($ch);

            $api = $raw ? json_decode($raw, true) : [];

            // Country flag emoji helper
            $flag = '🌐';
            if (!empty($api['countryCode'])) {
                $code = strtoupper($api['countryCode']);
                $flag = mb_chr(ord($code[0]) + 127397, 'UTF-8') . mb_chr(ord($code[1]) + 127397, 'UTF-8');
            }

            // Check IPv6
            $ipv6 = null;
            $v6Records = @dns_get_record($searchedHost, DNS_AAAA);
            if (!empty($v6Records[0]['ipv6'])) {
                $ipv6 = $v6Records[0]['ipv6'];
            }

            $geoData = [
                'target' => $searchedHost,
                'ip' => $ip,
                'ipv6' => $ipv6,
                'ptr' => ($ptr && $ptr !== $ip) ? $ptr : 'No PTR record found',
                'country' => $api['country'] ?? 'Unknown',
                'countryCode' => $api['countryCode'] ?? '',
                'flag' => $flag,
                'city' => $api['city'] ?? 'Unknown',
                'region' => $api['regionName'] ?? '',
                'zip' => $api['zip'] ?? '',
                'timezone' => $api['timezone'] ?? 'UTC',
                'coordinates' => (!empty($api['lat']) && !empty($api['lon'])) ? "{$api['lat']}, {$api['lon']}" : 'N/A',
                'isp' => $api['isp'] ?? 'Unknown ISP',
                'org' => $api['org'] ?? ($api['isp'] ?? 'Unknown'),
                'as' => $api['as'] ?? 'N/A'
            ];
        }
    }
}

$ca->assign('searchedHost', $searchedHost);
$ca->assign('geoData', $geoData);
$ca->assign('error', $error);

$ca->setTemplate('hosting-ip');
$ca->output();
