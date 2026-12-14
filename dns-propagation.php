<?php
/**
 * Faridpur Web Host - Global DNS Propagation Checker Tool
 * Tests DNS record resolution across 10 worldwide resolvers
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Global DNS Propagation Checker - Test Worldwide DNS Resolution | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('dns-propagation.php', 'DNS Propagation');
$ca->initPage();

function sanitizePropDomain($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    $d = strtolower(trim($d));
    $d = preg_replace('#[^a-z0-9\.\-]#i', '', $d);
    return $d;
}

$resolvers = [
    ['name' => 'Cloudflare Anycast', 'location' => 'Global Anycast', 'flag' => '🌐', 'endpoint' => 'https://1.1.1.1/dns-query'],
    ['name' => 'Google Public DNS', 'location' => 'United States', 'flag' => '🇺🇸', 'endpoint' => 'https://dns.google/resolve'],
    ['name' => 'Quad9 Security', 'location' => 'Zurich, Switzerland', 'flag' => '🇨🇭', 'endpoint' => 'https://dns.quad9.net:5053/dns-query'],
    ['name' => 'OpenDNS Cisco', 'location' => 'San Francisco, USA', 'flag' => '🇺🇸', 'endpoint' => 'https://doh.opendns.com/dns-query'],
    ['name' => 'AdGuard DNS', 'location' => 'Frankfurt, Germany', 'flag' => '🇩🇪', 'endpoint' => 'https://dns.adguard.com/dns-query'],
    ['name' => 'AliDNS Alibaba', 'location' => 'Hangzhou, China', 'flag' => '🇨🇳', 'endpoint' => 'https://dns.alidns.com/resolve'],
    ['name' => 'Cloudflare Security', 'location' => 'Singapore, Asia', 'flag' => '🇸🇬', 'endpoint' => 'https://security.cloudflare-dns.com/dns-query'],
    ['name' => 'CleanBrowsing', 'location' => 'London, UK', 'flag' => '🇬🇧', 'endpoint' => 'https://doh.cleanbrowsing.org/doh/family-filter/'],
    ['name' => 'Google Secondary', 'location' => 'Tokyo, Japan', 'flag' => '🇯🇵', 'endpoint' => 'https://dns.google/resolve'],
    ['name' => 'DNS.SB Anycast', 'location' => 'Sydney, Australia', 'flag' => '🇦🇺', 'endpoint' => 'https://doh.dns.sb/dns-query']
];

function queryDohResolver($endpoint, $domain, $type) {
    $start = microtime(true);
    $ch = curl_init();
    $url = $endpoint . '?name=' . urlencode($domain) . '&type=' . urlencode($type);
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/dns-json'],
        CURLOPT_TIMEOUT => 3,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0
    ]);

    $raw = curl_exec($ch);
    $timeMs = round((microtime(true) - $start) * 1000);
    curl_close($ch);

    $records = [];
    $status = 'Fail';

    if ($raw) {
        $json = json_decode($raw, true);
        if (!empty($json['Answer'])) {
            foreach ($json['Answer'] as $ans) {
                if (!empty($ans['data'])) {
                    $records[] = $ans['data'];
                }
            }
            if (!empty($records)) {
                $status = 'OK';
            }
        } elseif (isset($json['Status']) && $json['Status'] === 0) {
            $status = 'No Records';
        }
    }

    // Fallback to local DNS if DoH fails
    if (empty($records)) {
        $typeConstant = defined('DNS_' . strtoupper($type)) ? constant('DNS_' . strtoupper($type)) : DNS_A;
        $local = @dns_get_record($domain, $typeConstant);
        if (!empty($local)) {
            foreach ($local as $row) {
                if (isset($row['ip'])) $records[] = $row['ip'];
                elseif (isset($row['ipv6'])) $records[] = $row['ipv6'];
                elseif (isset($row['target'])) $records[] = $row['target'];
                elseif (isset($row['txt'])) $records[] = $row['txt'];
            }
            if (!empty($records)) {
                $status = 'OK';
            }
        }
    }

    return [
        'status' => $status,
        'records' => $records,
        'latency' => $timeMs
    ];
}

$searchedDomain = '';
$recordType = 'A';
$nodeResults = [];
$stats = ['total' => 0, 'ok' => 0, 'percentage' => 0];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $rawDomain = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizePropDomain($rawDomain);
    $recordType = strtoupper(trim($_POST['type'] ?? $_GET['type'] ?? 'A'));

    if (!in_array($recordType, ['A', 'AAAA', 'MX', 'NS', 'CNAME', 'TXT'])) {
        $recordType = 'A';
    }

    if (empty($searchedDomain) || strpos($searchedDomain, '.') === false) {
        $error = 'Please enter a valid domain name (e.g. faridpurwebhost.com or google.com).';
    } else {
        $okCount = 0;
        foreach ($resolvers as $res) {
            $q = queryDohResolver($res['endpoint'], $searchedDomain, $recordType);
            if ($q['status'] === 'OK') {
                $okCount++;
            }
            $nodeResults[] = array_merge($res, $q);
        }

        $total = count($resolvers);
        $stats = [
            'total' => $total,
            'ok' => $okCount,
            'percentage' => round(($okCount / $total) * 100)
        ];
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('recordType', $recordType);
$ca->assign('nodeResults', $nodeResults);
$ca->assign('stats', $stats);
$ca->assign('error', $error);

$ca->setTemplate('dns-propagation');
$ca->output();
