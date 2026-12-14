<?php
/**
 * Fast Domain Lookup & Session Lock Optimizer
 * 
 * In WHMCS, PHP sessions lock each concurrent request from the same user.
 * During domain availability checks, spotlight, and suggestions, requests are read-only.
 * By releasing the session lock early, requests execute concurrently without blocking
 * subsequent domain searches or cart operations.
 * 
 * CRITICAL: Requests with type 'owndomain', 'subdomain', 'incart', or any cart actions
 * MUST preserve the PHP session active so WHMCS can write the product and domain to $_SESSION['cart'].
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function whmcs_optimize_domain_session() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $type = $_POST['type'] ?? '';

    // Only close session early if this is strictly a read-only availability lookup!
    if (strpos($uri, '/domain/check') !== false) {
        $readOnlyTypes = ['domain', 'spotlight', 'suggestions'];
        if (in_array($type, $readOnlyTypes, true)) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
        }
    }
}

// Execute at early initialization
whmcs_optimize_domain_session();

add_hook('ClientAreaPage', 1, function($vars) {
    whmcs_optimize_domain_session();
});
