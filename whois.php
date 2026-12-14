<?php
/**
 * Faridpur Web Host - Domain WHOIS Lookup Tool
 * Query domain registrar, creation/expiration dates, status, nameservers, and raw record
 */

use WHMCS\ClientArea;
use WHMCS\Database\Capsule;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Free WHOIS Domain Lookup - Check Domain Owner & Registrar Info | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('whois.php', 'WHOIS Lookup');
$ca->initPage();

function sanitizeWhoisDomain($input) {
    $domain = trim($input);
    $domain = preg_replace('#^https?://#i', '', $domain);
    $domain = preg_replace('#^www\.#i', '', $domain);
    $domain = preg_replace('#/.*$#', '', $domain);
    $domain = preg_replace('#:[0-9]+$#', '', $domain);
    $domain = strtolower(trim($domain));
    $domain = preg_replace('#[^a-z0-9\.\-]#i', '', $domain);
    return $domain;
}

function querySocketWhois($server, $query, $timeout = 3.5) {
    $fp = @fsockopen($server, 43, $errno, $errstr, $timeout);
    if (!$fp) return false;
    stream_set_timeout($fp, 4);
    fputs($fp, $query . "\r\n");
    $out = '';
    while (!feof($fp)) {
        $out .= fgets($fp, 256);
        if (strlen($out) > 65536) break;
    }
    fclose($fp);
    return $out;
}

function getWhoisDomainPrice($tld) {
    try {
        $currencyId = isset($_SESSION['currency']) ? (int)$_SESSION['currency'] : 2; // Default 2 = BDT
        $curr = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
        if (!$curr) {
            $curr = Capsule::table('tblcurrencies')->where('default', 1)->first();
            $currencyId = $curr ? $curr->id : 2;
        }
        $prefix = ($curr && $curr->code === 'BDT') ? '&#2547; ' : ($curr ? $curr->prefix : '&#2547; ');
        $suffix = ($curr && $curr->code === 'BDT') ? '' : ($curr ? ' ' . $curr->suffix : '');

        $tldFormatted = '.' . ltrim($tld, '.');
        $pricingTld = Capsule::table('tbldomainpricing')
            ->where('extension', $tldFormatted)
            ->first();

        if ($pricingTld) {
            $pricingRow = Capsule::table('tblpricing')
                ->where('type', 'domainregister')
                ->where('currency', $currencyId)
                ->where('relid', $pricingTld->id)
                ->first();

            if ($pricingRow && $pricingRow->msetupfee > 0) {
                return $prefix . number_format($pricingRow->msetupfee, 2) . $suffix . '/yr';
            }
        }
    } catch (\Throwable $e) {}
    return null;
}

function performWhoisQuery($domain) {
    $domain = sanitizeWhoisDomain($domain);
    if (empty($domain) || strpos($domain, '.') === false) {
        return [
            'domain' => $domain,
            'error' => 'Please enter a valid domain name with extension (e.g. yourbrand.com or company.com.bd).'
        ];
    }

    $parts = explode('.', $domain);
    $sld = $parts[0];
    $tld = implode('.', array_slice($parts, 1));

    // Handle .bd ccTLDs via authoritative DNS & BTCL roots
    $isBd = preg_match('#\.(bd|com\.bd|net\.bd|org\.bd|edu\.bd|ac\.bd|gov\.bd|info\.bd)$#i', $domain);
    if ($isBd) {
        $hasNs = @dns_get_record($domain, DNS_NS);
        $hasA = @dns_get_record($domain, DNS_A);
        $hasSoa = @dns_get_record($domain, DNS_SOA);

        $isAvailable = empty($hasNs) && empty($hasA) && empty($hasSoa);
        
        $nsList = [];
        if (!empty($hasNs)) {
            foreach ($hasNs as $n) {
                if (!empty($n['target'])) $nsList[] = strtolower(rtrim(trim($n['target']), '.'));
            }
        }

        $price = $isAvailable ? getWhoisDomainPrice($tld) : null;

        $rawText = "Domain Name: " . strtoupper($domain) . "\n";
        $rawText .= "Registry: BTCL (Bangladesh Telecommunications Company Limited)\n";
        $rawText .= "Registry Domain Extension: ." . $tld . "\n";
        $rawText .= "Status: " . ($isAvailable ? "Available for Registration" : "Active / Delegated in DNS") . "\n";
        if (!empty($nsList)) {
            $rawText .= "Authoritative Name Servers:\n";
            foreach ($nsList as $ns) {
                $rawText .= "  " . $ns . "\n";
            }
        }
        $rawText .= "\nRegistry Notes:\n.BD domains are administered by Bangladesh Telecommunications Company Limited (BTCL).\nRegistration is open via Faridpur Web Host automated portal.\n";

        return [
            'domain' => $domain,
            'isAvailable' => $isAvailable,
            'pricing' => $price,
            'registrar' => 'BTCL (Bangladesh Telecommunications Company Limited)',
            'status' => $isAvailable ? 'Available' : 'Active / Delegated in DNS',
            'creationDate' => 'N/A',
            'expirationDate' => 'N/A',
            'updatedDate' => 'N/A',
            'nameservers' => array_values(array_unique($nsList)),
            'rawWhois' => $rawText
        ];
    }

    // TLD Server map
    $tldServers = [
        'com' => 'whois.verisign-grs.com',
        'net' => 'whois.verisign-grs.com',
        'org' => 'whois.pir.org',
        'info' => 'whois.afilias.net',
        'biz' => 'whois.biz',
        'us' => 'whois.nic.us',
        'uk' => 'whois.nic.uk',
        'co.uk' => 'whois.nic.uk',
        'ca' => 'whois.cira.ca',
        'in' => 'whois.registry.in',
        'co.in' => 'whois.registry.in',
        'xyz' => 'whois.nic.xyz',
        'online' => 'whois.nic.online',
        'site' => 'whois.nic.site',
        'top' => 'whois.nic.top',
        'club' => 'whois.nic.club',
        'store' => 'whois.nic.store',
        'tech' => 'whois.nic.tech',
        'vip' => 'whois.nic.vip',
        'shop' => 'whois.nic.shop',
        'app' => 'whois.nic.google',
        'dev' => 'whois.nic.google',
        'io' => 'whois.nic.io',
        'me' => 'whois.nic.me',
        'co' => 'whois.nic.co',
        'tv' => 'whois.nic.tv',
        'cc' => 'whois.nic.cc',
        'de' => 'whois.denic.de',
        'eu' => 'whois.eu',
        'nl' => 'whois.domain-registry.nl',
        'fr' => 'whois.nic.fr',
        'ru' => 'whois.tcinet.ru',
        'ch' => 'whois.nic.ch',
        'it' => 'whois.nic.it',
        'ai' => 'whois.nic.ai'
    ];

    $whoisServer = $tldServers[$tld] ?? null;
    if (!$whoisServer) {
        $iana = querySocketWhois('whois.iana.org', $tld, 3.0);
        if ($iana && preg_match('/whois:\s+([^\s]+)/i', $iana, $m)) {
            $whoisServer = trim($m[1]);
        } else {
            $whoisServer = 'whois.iana.org';
        }
    }

    $raw = querySocketWhois($whoisServer, $domain, 3.5);
    if (!$raw) {
        $hasDns = @checkdnsrr($domain, 'ANY');
        return [
            'domain' => $domain,
            'isAvailable' => !$hasDns,
            'pricing' => !$hasDns ? getWhoisDomainPrice($tld) : null,
            'registrar' => 'Registry Level',
            'status' => $hasDns ? 'Active / Registered' : 'Available',
            'creationDate' => 'N/A',
            'expirationDate' => 'N/A',
            'updatedDate' => 'N/A',
            'nameservers' => [],
            'rawWhois' => "WHOIS server ({$whoisServer}) was temporarily unresponsive.\nDNS verification indicates the domain is " . ($hasDns ? "registered." : "available.")
        ];
    }

    // Availability patterns
    $availPatterns = [
        'No match for',
        'NOT FOUND',
        'Not Registered',
        'Status: free',
        'Status: AVAILABLE',
        'is available for registration',
        'No Data Found',
        'No entries found',
        'Domain not found',
        'The queried object does not exist'
    ];
    $isAvailable = false;
    foreach ($availPatterns as $p) {
        if (stripos($raw, $p) !== false) {
            $isAvailable = true;
            break;
        }
    }

    // Registrar referral server query (e.g. Verisign thin WHOIS -> registrar thick WHOIS)
    if (!$isAvailable && preg_match('/Registrar WHOIS Server:\s*([^\r\n]+)/i', $raw, $m)) {
        $regServer = trim($m[1]);
        if (!empty($regServer) && strtolower($regServer) !== strtolower($whoisServer)) {
            $regRaw = querySocketWhois($regServer, $domain, 3.0);
            if ($regRaw && strlen($regRaw) > 200) {
                $raw = $regRaw . "\n\n--- Registry WHOIS ---\n" . $raw;
            }
        }
    }

    // Parse registrar
    $registrar = 'Protected / Registry Level';
    if (preg_match('/Registrar:\s*([^\r\n]+)/i', $raw, $m)) {
        $registrar = trim($m[1]);
    } elseif (preg_match('/Registrar Name:\s*([^\r\n]+)/i', $raw, $m)) {
        $registrar = trim($m[1]);
    } elseif (preg_match('/Sponsoring Registrar:\s*([^\r\n]+)/i', $raw, $m)) {
        $registrar = trim($m[1]);
    }

    // Parse status
    $status = 'Active';
    if (preg_match('/Domain Status:\s*([^\s\r\n]+)/i', $raw, $m)) {
        $status = trim($m[1]);
    } elseif (preg_match('/Status:\s*([^\s\r\n]+)/i', $raw, $m)) {
        $status = trim($m[1]);
    }

    // Parse dates
    $creationDate = 'N/A';
    if (preg_match('/(?:Creation Date|Created On|Registered On|Registration Time|created):\s*([^\r\n]+)/i', $raw, $m)) {
        $creationDate = trim($m[1]);
        $time = strtotime($creationDate);
        if ($time) $creationDate = date('d M Y, H:i T', $time);
    }

    $expirationDate = 'N/A';
    if (preg_match('/(?:Registry Expiry Date|Registrar Registration Expiration Date|Expiration Date|Expires On|paid-till):\s*([^\r\n]+)/i', $raw, $m)) {
        $expirationDate = trim($m[1]);
        $time = strtotime($expirationDate);
        if ($time) $expirationDate = date('d M Y, H:i T', $time);
    }

    $updatedDate = 'N/A';
    if (preg_match('/(?:Updated Date|Last Updated|last-modified):\s*([^\r\n]+)/i', $raw, $m)) {
        $updatedDate = trim($m[1]);
        $time = strtotime($updatedDate);
        if ($time) $updatedDate = date('d M Y, H:i T', $time);
    }

    // Parse nameservers
    $nameservers = [];
    if (preg_match_all('/(?:Name Server|nserver):\s*([^\s\r\n]+)/i', $raw, $m)) {
        foreach ($m[1] as $ns) {
            $cleanNs = strtolower(rtrim(trim($ns), '.'));
            if (!empty($cleanNs) && strpos($cleanNs, '.') !== false) {
                $nameservers[] = $cleanNs;
            }
        }
    }
    if (empty($nameservers)) {
        $dnsNs = @dns_get_record($domain, DNS_NS);
        if ($dnsNs) {
            foreach ($dnsNs as $n) {
                if (!empty($n['target'])) {
                    $nameservers[] = strtolower(rtrim(trim($n['target']), '.'));
                }
            }
        }
    }
    $nameservers = array_values(array_unique($nameservers));

    $price = $isAvailable ? getWhoisDomainPrice($tld) : null;

    return [
        'domain' => $domain,
        'isAvailable' => $isAvailable,
        'pricing' => $price,
        'registrar' => $registrar,
        'status' => $status,
        'creationDate' => $creationDate,
        'expirationDate' => $expirationDate,
        'updatedDate' => $updatedDate,
        'nameservers' => $nameservers,
        'rawWhois' => trim($raw)
    ];
}

$rawInput = $_REQUEST['domain'] ?? '';
$searchDomain = !empty($rawInput) ? sanitizeWhoisDomain($rawInput) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$whoisData = null;
if (!empty($searchDomain)) {
    $whoisData = performWhoisQuery($searchDomain);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($whoisData);
        exit;
    }
}

$ca->assign('searchDomain', $searchDomain);
$ca->assign('whoisData', $whoisData);

$ca->setTemplate('whois');
$ca->output();
