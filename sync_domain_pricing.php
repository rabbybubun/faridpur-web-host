<?php
/**
 * Faridpur Web Host - 24-Hour Domain Pricing Automation
 * 
 * 01. User Pricing:     BDWebs Wholesale Pricing + 30%
 * 02. Reseller Pricing: BDWebs Wholesale Pricing + 22%
 * 
 * Automatically synchronizes:
 * - WHMCS Public Domain Pricing (`tblpricing` for `domainregister`, `domainrenew`, `domaintransfer`)
 * - Wholesale Reseller Pricing (`mod_domainsreseller_pricing`)
 * - Multi-currency support (BDT: ID 2, USD: ID 1)
 * 
 * Execution Modes:
 * - CLI:     php -q /home/zhxycopb/public_html/sync_domain_pricing.php
 * - Cron:    Every 24 hours (via cPanel cron or WHMCS DailyCronJob hook)
 * - Webhook: https://faridpurwebhost.com/sync_domain_pricing.php?token=fwh_sync_pricing_secure_2026
 * - Dry-Run: Add ?dry=1 or --dry to preview without saving changes
 */

if (php_sapi_name() !== 'cli') {
    $token = $_GET['token'] ?? '';
    $secret = 'fwh_sync_pricing_secure_2026';
    
    // Check if admin is logged in or token matches
    $isAdmin = false;
    if (isset($_SESSION['adminid']) && (int)$_SESSION['adminid'] > 0) {
        $isAdmin = true;
    }
    
    if (!$isAdmin && $token !== $secret) {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Provide valid token.']);
        exit;
    }
}

// Bootstrap WHMCS
if (!defined('WHMCS')) {
    define('WHMCS', true);
}

$initPaths = [
    __DIR__ . '/init.php',
    dirname(__DIR__) . '/init.php',
    '/home/zhxycopb/public_html/init.php'
];

$loaded = false;
foreach ($initPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    echo json_encode(['status' => 'error', 'message' => 'WHMCS init.php not found']);
    exit;
}

use WHMCS\Database\Capsule;

function runFaridpurDomainPricingSync($dryRun = false) {
    $report = [
        'timestamp'       => date('Y-m-d H:i:s'),
        'dry_run'         => $dryRun,
        'user_markup'     => '+30%',
        'reseller_markup' => '+22%',
        'fetched_from'    => '',
        'tlds_processed'  => 0,
        'user_rows_updated'     => 0,
        'reseller_rows_updated' => 0,
        'details'         => []
    ];

    // ── STEP 1: FETCH WHOLESALE PRICING FROM BDWEBS ───────────────────────────
    $bdwebsPrices = []; // [ '.com' => [ 'currency' => [ 'register' => x, 'renew' => y, 'transfer' => z ] ] ]
    
    // Try Method A: BDWebs DomainsReseller API
    $apiEndpoint = "https://cp.bdwebs.com/modules/addons/DomainsReseller/api/index.php/tlds/pricing";
    $apiUsername = "rabbyislam.tech@gmail.com";
    $apiKey      = "POnMuY0K4BAtvJ6AIIwmWJNkIF6HP9hD";
    
    $timestamp  = time();
    $timeString = gmdate("yy-m-d H", $timestamp);
    $dataToSign = "{$apiUsername}:{$timeString}";
    $token      = base64_encode(hash_hmac("sha256", $apiKey, $dataToSign));
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "username: {$apiUsername}",
        "token: {$token}",
        "timestamp: {$timestamp}"
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $apiRes  = curl_exec($ch);
    $apiCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($apiCode === 200 && !empty($apiRes)) {
        $apiData = json_decode($apiRes, true);
        if (is_array($apiData) && !empty($apiData)) {
            $report['fetched_from'] = 'BDWebs Reseller API';
            foreach ($apiData as $item) {
                $ext = '.' . ltrim(strtolower(trim($item['extension'] ?? $item['tld'] ?? '')), '.');
                if (empty($ext) || $ext === '.') continue;
                
                $reg = (float)($item['register'] ?? $item['pricing']['register'] ?? 0);
                $ren = (float)($item['renew'] ?? $item['pricing']['renew'] ?? $reg);
                $tra = (float)($item['transfer'] ?? $item['pricing']['transfer'] ?? $reg);
                
                if ($reg > 0) {
                    $bdwebsPrices[$ext]['USD'] = [
                        'register' => $reg,
                        'renew'    => $ren,
                        'transfer' => $tra,
                    ];
                }
            }
        }
    }

    // Method B (Fallback / Supplement): Scrape BDWebs Live Domain Pricing Table for BDT & USD
    if (empty($bdwebsPrices)) {
        $report['fetched_from'] = 'BDWebs Live Public Pricing Table';
        
        $currenciesToScrape = [
            'BDT' => 'https://cp.bdwebs.com/domain/pricing?currency=2',
            'USD' => 'https://cp.bdwebs.com/domain/pricing?currency=1'
        ];

        foreach ($currenciesToScrape as $currCode => $scrapeUrl) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $scrapeUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 12);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) FaridpurSync/2.0');
            $html = curl_exec($ch);
            curl_close($ch);

            if (!empty($html)) {
                $pos = strpos($html, 'id="tableDomainPricing"');
                if ($pos !== false) {
                    $tbodyStart = strpos($html, '<tbody>', $pos);
                    $tbodyEnd = strpos($html, '</tbody>', $tbodyStart);
                    $tbodyHtml = ($tbodyStart !== false && $tbodyEnd !== false) 
                        ? substr($html, $tbodyStart, $tbodyEnd - $tbodyStart) 
                        : $html;

                    $pattern = '/<tr[^>]*>\s*<td>\s*([a-zA-Z0-9\.\-]+)\s*<\/td>\s*<td>.*?<\/td>\s*<td>\s*(?:Tk\.\s*|\$\s*)?([0-9\.\,]+)[^<]*<br>\s*<small>1\s*Year<\/small>.*?<\/td>\s*<td>\s*(?:Tk\.\s*|\$\s*)?([0-9\.\,]+)[^<]*<br>\s*<small>1\s*Year<\/small>.*?<\/td>\s*<td>\s*(?:Tk\.\s*|\$\s*)?([0-9\.\,]+)[^<]*<br>\s*<small>1\s*Year<\/small>.*?<\/td>/si';

                    if (preg_match_all($pattern, $tbodyHtml, $matches, PREG_SET_ORDER)) {
                        foreach ($matches as $m) {
                            $ext = '.' . ltrim(strtolower(trim($m[1])), '.');
                            $reg = (float)str_replace(',', '', $m[2]);
                            $tra = (float)str_replace(',', '', $m[3]);
                            $ren = (float)str_replace(',', '', $m[4]);
                            
                            if ($reg > 0) {
                                $bdwebsPrices[$ext][$currCode] = [
                                    'register' => $reg,
                                    'renew'    => $ren > 0 ? $ren : $reg,
                                    'transfer' => $tra > 0 ? $tra : $reg,
                                ];
                            }
                        }
                    }
                }
            }
        }
    }

    // If USD is present but BDT is not (or vice-versa), convert using WHMCS currency exchange rate
    $usdCurr = Capsule::table('tblcurrencies')->where('code', 'USD')->first();
    $bdtCurr = Capsule::table('tblcurrencies')->where('code', 'BDT')->first();
    $rateBdtToUsd = ($bdtCurr && $bdtCurr->rate > 0) ? (float)$bdtCurr->rate : 0.0083; // 1 BDT ≈ 0.0083 USD => 1 USD ≈ 120 BDT
    $usdToBdtFactor = $rateBdtToUsd > 0 ? (1 / $rateBdtToUsd) : 120.0;

    foreach ($bdwebsPrices as $ext => $currPrices) {
        if (isset($currPrices['USD']) && !isset($currPrices['BDT'])) {
            $bdwebsPrices[$ext]['BDT'] = [
                'register' => round($currPrices['USD']['register'] * $usdToBdtFactor, 2),
                'renew'    => round($currPrices['USD']['renew'] * $usdToBdtFactor, 2),
                'transfer' => round($currPrices['USD']['transfer'] * $usdToBdtFactor, 2),
            ];
        } elseif (isset($currPrices['BDT']) && !isset($currPrices['USD'])) {
            $bdwebsPrices[$ext]['USD'] = [
                'register' => round($currPrices['BDT']['register'] * $rateBdtToUsd, 2),
                'renew'    => round($currPrices['BDT']['renew'] * $rateBdtToUsd, 2),
                'transfer' => round($currPrices['BDT']['transfer'] * $rateBdtToUsd, 2),
            ];
        }
    }

    if (empty($bdwebsPrices)) {
        $report['status'] = 'error';
        $report['message'] = 'Could not fetch wholesale pricing from BDWebs API or website.';
        return $report;
    }

    // ── STEP 2: APPLY USER PRICING (+30%) & RESELLER PRICING (+22%) ───────────
    $currencies = Capsule::table('tblcurrencies')->get();
    $domainPricing = Capsule::table('tbldomainpricing')->orderBy('id', 'asc')->get();

    foreach ($domainPricing as $tld) {
        $ext = '.' . ltrim(strtolower(trim($tld->extension)), '.');
        $report['tlds_processed']++;

        if (!isset($bdwebsPrices[$ext])) {
            continue;
        }

        foreach ($currencies as $curr) {
            $code = strtoupper($curr->code);
            if (!isset($bdwebsPrices[$ext][$code])) continue;

            $baseReg = (float)$bdwebsPrices[$ext][$code]['register'];
            $baseRen = (float)$bdwebsPrices[$ext][$code]['renew'];
            $baseTra = (float)$bdwebsPrices[$ext][$code]['transfer'];

            // 01. User Pricing: Base + 30%
            $userReg = round($baseReg * 1.30, 2);
            $userRen = round($baseRen * 1.30, 2);
            $userTra = round($baseTra * 1.30, 2);

            // 02. Reseller Pricing: Base + 22%
            $resellerReg = round($baseReg * 1.22, 2);
            $resellerRen = round($baseRen * 1.22, 2);
            $resellerTra = round($baseTra * 1.22, 2);

            $tldDetail = [
                'extension' => $ext,
                'currency'  => $code,
                'base'      => ['reg' => $baseReg, 'renew' => $baseRen, 'transfer' => $baseTra],
                'user'      => ['reg' => $userReg, 'renew' => $userRen, 'transfer' => $userTra],
                'reseller'  => ['reg' => $resellerReg, 'renew' => $resellerRen, 'transfer' => $resellerTra]
            ];
            $report['details'][] = $tldDetail;

            if (!$dryRun) {
                // Update User Pricing in tblpricing (type: domainregister, domainrenew, domaintransfer)
                // In WHMCS domain pricing, msetupfee stores 1-year price
                Capsule::table('tblpricing')->updateOrInsert(
                    ['type' => 'domainregister', 'currency' => $curr->id, 'relid' => $tld->id],
                    ['msetupfee' => $userReg]
                );
                Capsule::table('tblpricing')->updateOrInsert(
                    ['type' => 'domainrenew', 'currency' => $curr->id, 'relid' => $tld->id],
                    ['msetupfee' => $userRen]
                );
                Capsule::table('tblpricing')->updateOrInsert(
                    ['type' => 'domaintransfer', 'currency' => $curr->id, 'relid' => $tld->id],
                    ['msetupfee' => $userTra]
                );
                $report['user_rows_updated'] += 3;

                // Update Reseller Pricing in mod_domainsreseller_pricing
                Capsule::table('mod_domainsreseller_pricing')->updateOrInsert(
                    ['extension' => $ext, 'currency_id' => $curr->id],
                    [
                        'register'   => $resellerReg,
                        'renew'      => $resellerRen,
                        'transfer'   => $resellerTra,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );
                $report['reseller_rows_updated']++;
            }
        }
    }

    $report['status'] = 'success';
    $report['message'] = $dryRun 
        ? "DRY RUN COMPLETE: Tested pricing sync across {$report['tlds_processed']} extensions."
        : "PRICING SYNC COMPLETE: Updated {$report['user_rows_updated']} user pricing rows (+30%) and {$report['reseller_rows_updated']} reseller rows (+22%).";

    return $report;
}

// Execute
$isDry = (php_sapi_name() === 'cli' && in_array('--dry', $argv ?? [])) || (isset($_GET['dry']) && $_GET['dry'] == '1');
$result = runFaridpurDomainPricingSync($isDry);

if (php_sapi_name() === 'cli') {
    echo "========================================================\n";
    echo "FARIDPUR WEB HOST - 24-HOUR DOMAIN PRICING AUTOMATION\n";
    echo "========================================================\n";
    echo "Status:   {$result['status']}\n";
    echo "Source:   {$result['fetched_from']}\n";
    echo "Formula:  User (+30%), Reseller (+22%)\n";
    echo "Summary:  {$result['message']}\n";
    echo "========================================================\n";
} else {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
