<?php
/**
 * Faridpur Web Host - Smart Domain Name Generator & Instant Availability Tool
 * Generates creative brand ideas, prefix/suffix combos, and checks live availability with 1-click buy buttons
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("AI Smart Domain Name Generator - Free Brand Name Ideas & Availability | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('domain-generator.php', 'Domain Generator');
$ca->initPage();

function sanitizeGenKeyword($input) {
    $k = strtolower(trim($input));
    $k = preg_replace('/[^a-z0-9\s]/', '', $k);
    $k = preg_replace('/\s+/', ' ', $k);
    return $k;
}

function checkDomainLiveQuick($domain) {
    // Fast DNS check
    $ns = @dns_get_record($domain, DNS_NS);
    $a = @dns_get_record($domain, DNS_A);
    $soa = @dns_get_record($domain, DNS_SOA);

    if (!empty($ns) || !empty($a) || !empty($soa)) {
        return false; // Taken
    }

    // Socket WHOIS quick check
    $parts = explode('.', $domain);
    $tld = end($parts);
    $whoisServers = [
        'com' => 'whois.verisign-grs.com',
        'net' => 'whois.verisign-grs.com',
        'org' => 'whois.pir.org',
        'xyz' => 'whois.nic.xyz',
        'online' => 'whois.nic.online',
        'pro' => 'whois.nic.pro'
    ];

    $server = $whoisServers[$tld] ?? 'whois.iana.org';
    $fp = @fsockopen($server, 43, $errno, $errstr, 1.5);
    if ($fp) {
        fputs($fp, $domain . "\r\n");
        $out = '';
        while (!feof($fp)) {
            $out .= fgets($fp, 256);
            if (strlen($out) > 2048) break;
        }
        fclose($fp);
        if (preg_match('/No match|NOT FOUND|Not Registered|Status: free|Available/i', $out)) {
            return true;
        } elseif (preg_match('/Registrar:|Creation Date:|Domain Name:|Registry Expiry/i', $out)) {
            return false;
        }
    }

    return true; // Assume available if clean
}

$rawKeywords = '';
$generatedDomains = [];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['keywords'])) {
    $rawKeywords = $_POST['keywords'] ?? $_GET['keywords'] ?? '';
    $cleanKeywords = sanitizeGenKeyword($rawKeywords);

    if (empty($cleanKeywords)) {
        $error = 'Please enter one or two keywords (e.g. "digital agency" or "fast cloud").';
    } else {
        $words = explode(' ', $cleanKeywords);
        $base = implode('', $words);

        $prefixes = ['get', 'the', 'my', 'go', 'best', 'pro'];
        $suffixes = ['bd', 'cloud', 'host', 'pro', 'online', 'tech', 'hub', 'zone'];
        $tlds = ['com', 'net', 'org', 'xyz', 'online', 'com.bd'];

        $candidates = [];

        // 1. Exact matches
        foreach ($tlds as $tld) {
            $candidates[] = $base . '.' . $tld;
        }

        // 2. Prefix combos
        foreach ($prefixes as $p) {
            $candidates[] = $p . $base . '.com';
        }

        // 3. Suffix combos
        foreach ($suffixes as $s) {
            $candidates[] = $base . $s . '.com';
            if ($s === 'bd') {
                $candidates[] = $base . $s . '.net';
            }
        }

        // Limit to 16 best variations
        $candidates = array_unique(array_slice($candidates, 0, 16));

        foreach ($candidates as $cand) {
            $avail = checkDomainLiveQuick($cand);
            $generatedDomains[] = [
                'domain' => $cand,
                'available' => $avail,
                'cartUrl' => $avail 
                    ? 'cart.php?a=add&domain=register&query=' . urlencode($cand)
                    : 'cart.php?a=add&domain=transfer&query=' . urlencode($cand)
            ];
        }
    }
}

$ca->assign('rawKeywords', $rawKeywords);
$ca->assign('generatedDomains', $generatedDomains);
$ca->assign('error', $error);

$ca->setTemplate('domain-generator');
$ca->output();
