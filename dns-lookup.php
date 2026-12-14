<?php
/**
 * Faridpur Web Host - DNS Lookup Tool
 * Query DNS records: A, AAAA, MX, NS, TXT, CNAME, SOA
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("DNS Records Lookup - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('dns-lookup.php', 'DNS Lookup');
$ca->initPage();

function sanitizeDnsDomain($input) {
    $domain = trim($input);
    $domain = preg_replace('#^https?://#i', '', $domain);
    $domain = preg_replace('#/.*$#', '', $domain);
    $domain = preg_replace('#:[0-9]+$#', '', $domain);
    $domain = strtolower(trim($domain));
    $domain = preg_replace('#[^a-z0-9\.\-]#i', '', $domain);
    return $domain;
}

function queryAllDnsRecords($domain) {
    $result = [
        'domain' => $domain,
        'records' => [
            'A' => [],
            'AAAA' => [],
            'MX' => [],
            'NS' => [],
            'TXT' => [],
            'CNAME' => [],
            'SOA' => []
        ],
        'totalCount' => 0,
        'error' => null
    ];

    if (empty($domain) || strpos($domain, '.') === false) {
        $result['error'] = 'Please enter a valid domain name (e.g. faridpurwebhost.com or google.com).';
        return $result;
    }

    $all = @dns_get_record($domain, DNS_ALL);
    if (empty($all)) {
        // Fallback to individual checks
        $types = [
            'A' => DNS_A,
            'AAAA' => DNS_AAAA,
            'MX' => DNS_MX,
            'NS' => DNS_NS,
            'TXT' => DNS_TXT,
            'CNAME' => DNS_CNAME,
            'SOA' => DNS_SOA
        ];
        $all = [];
        foreach ($types as $k => $constVal) {
            $r = @dns_get_record($domain, $constVal);
            if (!empty($r) && is_array($r)) {
                $all = array_merge($all, $r);
            }
        }
    }

    if (!empty($all) && is_array($all)) {
        foreach ($all as $rec) {
            $type = strtoupper($rec['type'] ?? '');
            if (!isset($result['records'][$type])) {
                $result['records'][$type] = [];
            }
            $clean = [
                'host' => $rec['host'] ?? $domain,
                'type' => $type,
                'ttl' => $rec['ttl'] ?? 300,
                'target' => ''
            ];

            if ($type === 'A') {
                $clean['target'] = $rec['ip'] ?? '';
            } elseif ($type === 'AAAA') {
                $clean['target'] = $rec['ipv6'] ?? '';
            } elseif ($type === 'MX') {
                $clean['target'] = ($rec['target'] ?? '') . ' (Priority: ' . ($rec['pri'] ?? 0) . ')';
            } elseif ($type === 'NS') {
                $clean['target'] = $rec['target'] ?? '';
            } elseif ($type === 'TXT') {
                $clean['target'] = $rec['txt'] ?? ($rec['entries'] ? implode(" ", $rec['entries']) : '');
            } elseif ($type === 'CNAME') {
                $clean['target'] = $rec['target'] ?? '';
            } elseif ($type === 'SOA') {
                $clean['target'] = "Primary NS: " . ($rec['mname'] ?? '') . " | Email: " . ($rec['rname'] ?? '') . " | Serial: " . ($rec['serial'] ?? '');
            } else {
                $clean['target'] = json_encode($rec);
            }

            $result['records'][$type][] = $clean;
            $result['totalCount']++;
        }
    }

    return $result;
}

$searchDomain = isset($_REQUEST['domain']) ? sanitizeDnsDomain($_REQUEST['domain']) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$dnsResult = null;
if (!empty($searchDomain)) {
    $dnsResult = queryAllDnsRecords($searchDomain);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($dnsResult);
        exit;
    }
}

$ca->assign('searchDomain', $searchDomain);
$ca->assign('dnsResult', $dnsResult);

$ca->setTemplate('dns-lookup');
$ca->output();
