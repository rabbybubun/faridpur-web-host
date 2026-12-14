<?php
/**
 * Faridpur Web Host - 24-Hour Automated Domain Pricing Sync Hook
 * 
 * Automatically hooks into WHMCS DailyCronJob.
 * Every 24 hours when WHMCS executes daily cron tasks:
 * - Fetches wholesale rates from BDWebs
 * - Sets User Pricing = BDWebs + 30%
 * - Sets Reseller Pricing = BDWebs + 22%
 * - Updates tblpricing and mod_domainsreseller_pricing
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

add_hook('DailyCronJob', 1, function($vars) {
    $script = dirname(dirname(__DIR__)) . '/sync_domain_pricing.php';
    if (file_exists($script)) {
        require_once $script;
        if (function_exists('runFaridpurDomainPricingSync')) {
            $result = runFaridpurDomainPricingSync(false);
            logActivity("Faridpur 24-Hour Domain Pricing Sync: " . ($result['message'] ?? 'Executed successfully'));
        }
    }
});
