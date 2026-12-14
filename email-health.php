<?php
/**
 * Faridpur Web Host - All-in-One Email Health & Deliverability Checker Tool
 * Unified diagnostic scanning MX, SPF, DKIM, DMARC, Blacklist, and Reverse DNS PTR
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("All-in-One Email Health & Deliverability Checker | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('email-health.php', 'Email Health');
$ca->initPage();

function sanitizeEmailHealthDomain($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    $d = strtolower(trim($d));
    $d = preg_replace('#[^a-z0-9\.\-]#i', '', $d);
    return $d;
}

$searchedDomain = '';
$audit = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $raw = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizeEmailHealthDomain($raw);

    if (empty($searchedDomain) || strpos($searchedDomain, '.') === false) {
        $error = 'Please enter a valid domain name (e.g. faridpurwebhost.com or yourbrand.com).';
    } else {
        $score = 100;
        $checks = [];

        // 1. MX Check
        $mxList = @dns_get_record($searchedDomain, DNS_MX);
        $mxCount = count($mxList);
        $primaryMxHost = !empty($mxList[0]['target']) ? $mxList[0]['target'] : '';
        $primaryMxIp = $primaryMxHost ? @gethostbyname($primaryMxHost) : '';

        if ($mxCount > 0) {
            $checks['mx'] = [
                'status' => 'pass',
                'title' => 'MX Records',
                'desc' => "Found {$mxCount} mail server(s). Primary: {$primaryMxHost}",
                'val' => $primaryMxHost
            ];
        } else {
            $score -= 30;
            $checks['mx'] = [
                'status' => 'fail',
                'title' => 'MX Records',
                'desc' => 'No MX records found. Emails cannot be delivered to this domain.',
                'val' => 'Missing'
            ];
        }

        // 2. Reverse DNS (PTR)
        if ($primaryMxIp && $primaryMxIp !== $primaryMxHost) {
            $ptr = @gethostbyaddr($primaryMxIp);
            if ($ptr && $ptr !== $primaryMxIp) {
                $checks['ptr'] = [
                    'status' => 'pass',
                    'title' => 'Reverse DNS (PTR)',
                    'desc' => "Valid PTR mapping detected: {$ptr}",
                    'val' => $ptr
                ];
            } else {
                $score -= 10;
                $checks['ptr'] = [
                    'status' => 'warn',
                    'title' => 'Reverse DNS (PTR)',
                    'desc' => 'PTR record not configured or does not match mail host.',
                    'val' => 'Incomplete PTR'
                ];
            }
        } else {
            $checks['ptr'] = [
                'status' => 'warn',
                'title' => 'Reverse DNS (PTR)',
                'desc' => 'Could not test PTR without active primary MX IP.',
                'val' => 'Skipped'
            ];
        }

        // 3. SPF Check
        $txtList = @dns_get_record($searchedDomain, DNS_TXT);
        $spfRecord = '';
        if (!empty($txtList)) {
            foreach ($txtList as $t) {
                if (stripos($t['txt'] ?? '', 'v=spf1') !== false) {
                    $spfRecord = $t['txt'];
                    break;
                }
            }
        }

        if ($spfRecord) {
            $checks['spf'] = [
                'status' => 'pass',
                'title' => 'SPF Record',
                'desc' => 'Sender Policy Framework configured to authenticate senders.',
                'val' => $spfRecord
            ];
        } else {
            $score -= 20;
            $checks['spf'] = [
                'status' => 'fail',
                'title' => 'SPF Record',
                'desc' => 'Missing SPF record. Gmail & Yahoo will flag outbound mail as spam.',
                'val' => 'Missing v=spf1'
            ];
        }

        // 4. DMARC Check
        $dmarcList = @dns_get_record('_dmarc.' . $searchedDomain, DNS_TXT);
        $dmarcRecord = '';
        if (!empty($dmarcList)) {
            foreach ($dmarcList as $t) {
                if (stripos($t['txt'] ?? '', 'v=DMARC1') !== false) {
                    $dmarcRecord = $t['txt'];
                    break;
                }
            }
        }

        if ($dmarcRecord) {
            $checks['dmarc'] = [
                'status' => 'pass',
                'title' => 'DMARC Record',
                'desc' => 'DMARC policy found protecting brand from domain spoofing.',
                'val' => $dmarcRecord
            ];
        } else {
            $score -= 15;
            $checks['dmarc'] = [
                'status' => 'fail',
                'title' => 'DMARC Record',
                'desc' => 'Missing _dmarc TXT record. Recommended for 100% email delivery.',
                'val' => 'Missing _dmarc'
            ];
        }

        // 5. DKIM Common Selectors Check
        $dkimSelectors = ['default', 'google', 'k1', 'mail', 's1', 'dkim'];
        $dkimFound = false;
        $foundSelector = '';
        foreach ($dkimSelectors as $sel) {
            $dkimDns = @dns_get_record($sel . '._domainkey.' . $searchedDomain, DNS_TXT);
            if (!empty($dkimDns[0]['txt']) && stripos($dkimDns[0]['txt'], 'v=DKIM1') !== false) {
                $dkimFound = true;
                $foundSelector = $sel;
                break;
            }
        }

        if ($dkimFound) {
            $checks['dkim'] = [
                'status' => 'pass',
                'title' => 'DKIM Signature Record',
                'desc' => "DomainKeys Identified Mail active on selector \"{$foundSelector}\".",
                'val' => "Active (Selector: {$foundSelector})"
            ];
        } else {
            $checks['dkim'] = [
                'status' => 'warn',
                'title' => 'DKIM Signature Record',
                'desc' => 'No standard DKIM selector detected (may use custom provider selector).',
                'val' => 'Custom / Unverified'
            ];
        }

        // 6. Blacklist Check on Primary MX IP
        $isBlacklisted = false;
        if ($primaryMxIp && filter_var($primaryMxIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $reversedIp = implode('.', array_reverse(explode('.', $primaryMxIp)));
            $dnsbl = 'zen.spamhaus.org';
            $rblLookup = @gethostbyname($reversedIp . '.' . $dnsbl);
            if ($rblLookup !== ($reversedIp . '.' . $dnsbl)) {
                $isBlacklisted = true;
            }
        }

        if ($isBlacklisted) {
            $score -= 25;
            $checks['blacklist'] = [
                'status' => 'fail',
                'title' => 'Spam Blacklist Status',
                'desc' => 'Primary MX IP is listed on Spamhaus ZEN. Mail may be rejected by receivers.',
                'val' => 'Listed on Spamhaus'
            ];
        } else {
            $checks['blacklist'] = [
                'status' => 'pass',
                'title' => 'Spam Blacklist Status',
                'desc' => 'Mail server IP is clean and not flagged on major DNSBL anti-spam lists.',
                'val' => 'Clean & Trusted'
            ];
        }

        $audit = [
            'domain' => $searchedDomain,
            'score' => max(0, $score),
            'checks' => $checks
        ];
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('audit', $audit);
$ca->assign('error', $error);

$ca->setTemplate('email-health');
$ca->output();
