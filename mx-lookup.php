<?php
/**
 * Faridpur Web Host - MX Record & Mail Server Health Checker Tool
 * Analyzes MX servers, priorities, IP mappings, reverse DNS (PTR), SPF, and DMARC
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Free MX Record Lookup & Mail Server Health Checker | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('mx-lookup.php', 'MX Lookup');
$ca->initPage();

function sanitizeMxDomain($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    $d = preg_replace('#:[0-9]+$#', '', $d);
    $d = strtolower(trim($d));
    $d = preg_replace('#[^a-z0-9\.\-]#i', '', $d);
    return $d;
}

$searchedDomain = '';
$mxRecords = [];
$spfRecord = null;
$dmarcRecord = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $raw = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizeMxDomain($raw);

    if (empty($searchedDomain) || strpos($searchedDomain, '.') === false) {
        $error = 'Please enter a valid domain name (e.g. faridpurwebhost.com or gmail.com).';
    } else {
        // Query MX Records
        $mxList = @dns_get_record($searchedDomain, DNS_MX);
        if (!empty($mxList)) {
            // Sort by priority (lowest number = highest priority)
            usort($mxList, function($a, $b) {
                return ($a['pri'] ?? 0) <=> ($b['pri'] ?? 0);
            });

            foreach ($mxList as $mx) {
                $target = $mx['target'] ?? '';
                $ip = @gethostbyname($target);
                $ptr = ($ip && $ip !== $target) ? @gethostbyaddr($ip) : '';
                $ptrValid = ($ptr && strtolower($ptr) === strtolower($target));

                $mxRecords[] = [
                    'host' => $target,
                    'priority' => $mx['pri'] ?? 10,
                    'ip' => ($ip !== $target) ? $ip : 'Unavailable',
                    'ptr' => $ptr ?: 'No PTR found',
                    'ptrValid' => $ptrValid
                ];
            }
        }

        // Query SPF Record (TXT containing v=spf1)
        $txtList = @dns_get_record($searchedDomain, DNS_TXT);
        if (!empty($txtList)) {
            foreach ($txtList as $txt) {
                $entry = $txt['txt'] ?? '';
                if (stripos($entry, 'v=spf1') !== false) {
                    $spfRecord = $entry;
                    break;
                }
            }
        }

        // Query DMARC Record (_dmarc.domain)
        $dmarcList = @dns_get_record('_dmarc.' . $searchedDomain, DNS_TXT);
        if (!empty($dmarcList)) {
            foreach ($dmarcList as $txt) {
                $entry = $txt['txt'] ?? '';
                if (stripos($entry, 'v=DMARC1') !== false) {
                    $dmarcRecord = $entry;
                    break;
                }
            }
        }
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('mxRecords', $mxRecords);
$ca->assign('spfRecord', $spfRecord);
$ca->assign('dmarcRecord', $dmarcRecord);
$ca->assign('error', $error);

$ca->setTemplate('mx-lookup');
$ca->output();
