<?php
/**
 * Redirect /index.php?rp=/domain/pricing to /cart.php?a=add&domain=register
 * since Domain Pricing is integrated into the Domain Registration page.
 */
add_hook('ClientAreaPage', 1, function($vars) {
    $rp = $_GET['rp'] ?? ($_SERVER['REQUEST_URI'] ?? '');
    if (strpos($rp, '/domain/pricing') !== false) {
        header("Location: /cart.php?a=add&domain=register", true, 301);
        exit;
    }
});
