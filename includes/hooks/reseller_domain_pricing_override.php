<?php
/**
 * Faridpur Web Host - Automatic Reseller Domain Pricing Override Hook
 * 
 * Intercepts all domain registration, renewal, and transfer orders.
 * Applies custom reseller pricing from mod_domainsreseller_pricing based on:
 * Single Reseller Override > Group Override > Default Reseller Pricing.
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

add_hook('OrderDomainPricingOverride', 1, function ($vars) {
    try {
        $domain = isset($vars['domain']) ? strtolower(trim($vars['domain'])) : '';
        if (empty($domain)) {
            return null;
        }

        // Determine user ID
        $userId = 0;
        if (!empty($GLOBALS['currentResellerClientId'])) {
            $userId = (int)$GLOBALS['currentResellerClientId'];
        } elseif (!empty($vars['clientid'])) {
            $userId = (int)$vars['clientid'];
        } elseif (!empty($vars['userid'])) {
            $userId = (int)$vars['userid'];
        } elseif (isset($_SESSION['uid']) && $_SESSION['uid'] > 0) {
            $userId = (int)$_SESSION['uid'];
        }

        if (!$userId) {
            return null;
        }

        // Check if user is an active domain reseller
        $reseller = Capsule::table('mod_domainsreseller_clients')
            ->where('client_id', $userId)
            ->where('status', 'active')
            ->first();

        if (!$reseller) {
            return null;
        }

        // Determine client currency
        $client = Capsule::table('tblclients')->where('id', $userId)->first();
        if (!$client) {
            return null;
        }
        $currencyId = $client->currency ? (int)$client->currency : 1;
        $groupId = (int)$reseller->group_id;

        // Extract TLD from domain
        $parts = explode('.', $domain);
        if (count($parts) > 1) {
            array_shift($parts);
            $tld = '.' . implode('.', $parts);
        } else {
            $tld = '.' . $domain;
        }

        // Resolve price row using hierarchy: Client Specific > Group > Default (group 0, client 0)
        $priceRow = Capsule::table('mod_domainsreseller_pricing')
            ->where('extension', $tld)
            ->where('currency_id', $currencyId)
            ->where('client_id', $userId)
            ->first();

        if (!$priceRow && $groupId > 0) {
            $priceRow = Capsule::table('mod_domainsreseller_pricing')
                ->where('extension', $tld)
                ->where('currency_id', $currencyId)
                ->where('group_id', $groupId)
                ->where('client_id', 0)
                ->first();
        }

        if (!$priceRow) {
            $priceRow = Capsule::table('mod_domainsreseller_pricing')
                ->where('extension', $tld)
                ->where('currency_id', $currencyId)
                ->where('group_id', 0)
                ->where('client_id', 0)
                ->first();
        }

        if (!$priceRow) {
            return null;
        }

        $regPeriod = isset($vars['regperiod']) ? (int)$vars['regperiod'] : 1;
        if ($regPeriod < 1) $regPeriod = 1;

        $registerPrice = (float)$priceRow->register * $regPeriod;
        $renewPrice = (float)$priceRow->renew;
        $transferPrice = (float)$priceRow->transfer;

        return [
            'firstPaymentAmount' => $registerPrice,
            'recurringAmount' => $renewPrice,
            'register' => $registerPrice,
            'renew' => $renewPrice,
            'transfer' => $transferPrice,
        ];
    } catch (\Exception $e) {
        logActivity("Reseller Domain Pricing Override Hook Error: " . $e->getMessage());
        return null;
    }
});
