<?php
/**
 * Faridpur Web Host - Domain Availability Checker Tool
 * Instant multi-TLD availability search with 1-click registration links
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Free Domain Name Availability Checker - Search & Register Domains | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('domain-availability.php', 'Domain Availability');
$ca->initPage();

function sanitizeSearchDomain($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    $d = strtolower(trim($d));
    $d = preg_replace('#[^a-z0-9\.\-]#i', '', $d);
    return $d;
}

function checkTldAvailability($sld, $tld) {
    $domain = $sld . '.' . $tld;
    
    // Quick DNS SOA/NS verification
    $soa = @dns_get_record($domain, DNS_SOA);
    $ns = @dns_get_record($domain, DNS_NS);
    $a = @dns_get_record($domain, DNS_A);

    if (!empty($soa) || !empty($ns) || !empty($a)) {
        return [
            'domain' => $domain,
            'tld' => '.' . $tld,
            'available' => false,
            'status' => 'Taken',
            'cartUrl' => 'cart.php?a=add&domain=transfer&query=' . urlencode($domain)
        ];
    }

    // Socket WHOIS fallback
    $whoisServers = [
        'com' => 'whois.verisign-grs.com',
        'net' => 'whois.verisign-grs.com',
        'org' => 'whois.pir.org',
        'info' => 'whois.afilias.net',
        'biz' => 'whois.biz',
        'xyz' => 'whois.nic.xyz',
        'online' => 'whois.nic.online',
        'site' => 'whois.nic.site',
        'com.bd' => 'whois.btcl.com.bd'
    ];

    $server = $whoisServers[$tld] ?? 'whois.iana.org';
    $isAvailable = true;

    $fp = @fsockopen($server, 43, $errno, $errstr, 2.5);
    if ($fp) {
        fputs($fp, $domain . "\r\n");
        $out = '';
        while (!feof($fp)) {
            $out .= fgets($fp, 256);
            if (strlen($out) > 4096) break;
        }
        fclose($fp);

        if (preg_match('/No match|NOT FOUND|Not Registered|Status: free|Available/i', $out)) {
            $isAvailable = true;
        } elseif (preg_match('/Registrar:|Creation Date:|Domain Name:|Registry Expiry/i', $out)) {
            $isAvailable = false;
        }
    }

    return [
        'domain' => $domain,
        'tld' => '.' . $tld,
        'available' => $isAvailable,
        'status' => $isAvailable ? 'Available' : 'Taken',
        'cartUrl' => $isAvailable 
            ? 'cart.php?a=add&domain=register&query=' . urlencode($domain)
            : 'cart.php?a=add&domain=transfer&query=' . urlencode($domain)
    ];
}

$searchedDomain = '';
$results = [];
$primaryResult = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $rawInput = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizeSearchDomain($rawInput);

    if (empty($searchedDomain)) {
        $error = 'Please enter a valid domain name (e.g. mybrand.com or mycompany).';
    } else {
        // Extract SLD and TLD
        $parts = explode('.', $searchedDomain);
        $sld = $parts[0];
        $inputTld = count($parts) > 1 ? implode('.', array_slice($parts, 1)) : 'com';

        $popularTlds = ['com', 'net', 'org', 'xyz', 'info', 'online', 'com.bd'];
        if (!in_array($inputTld, $popularTlds)) {
            array_unshift($popularTlds, $inputTld);
        }

        foreach ($popularTlds as $tld) {
            $res = checkTldAvailability($sld, $tld);
            if ($tld === $inputTld) {
                $primaryResult = $res;
            }
            $results[] = $res;
        }

        if (!$primaryResult && !empty($results)) {
            $primaryResult = $results[0];
        }
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('primaryResult', $primaryResult);
$ca->assign('results', $results);
$ca->assign('error', $error);

$ca->setTemplate('domain-availability');
$ca->output();
