<?php
/**
 * FaridpurWebHost - Reseller Navigation Menu Hook
 * 1. Reseller Area does NOT show on frontend public navbar (only wholesale Reseller Pricing is shown)
 * 2. Once purchased/active, "Domain Reseller" menu appears in the user dashboard sidebar
 * 3. Injects $isDomainReseller & $is_domain_reseller_active into Smarty for client portal sidebar
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\View\Menu\Item as MenuItem;
use WHMCS\Database\Capsule;

// 1. Pass reseller status to Smarty template on all client area pages
add_hook('ClientAreaPage', 10, function ($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    $isReseller = false;
    if ($clientId > 0) {
        $reseller = Capsule::table('mod_domainsreseller_clients')
            ->where('client_id', $clientId)
            ->where('status', 'active')
            ->first();
        if ($reseller) {
            $isReseller = true;
        }
    }

    return [
        'isDomainReseller'          => $isReseller,
        'is_domain_reseller_active' => $isReseller,
    ];
});

// 2. Frontend Navbar: Keep Domain Reseller, Remove Reseller Area
add_hook('ClientAreaPrimaryNavbar', 100, function (MenuItem $primaryNavbar) {
    $domainsMenu = $primaryNavbar->getChild('Domains');
    if (!$domainsMenu) {
        return;
    }

    // Ensure Reseller Area is NOT on the public frontend navbar
    if ($domainsMenu->getChild('Reseller Area')) {
        $domainsMenu->removeChild('Reseller Area');
    }

    if ($domainsMenu->getChild('Reseller Pricing')) {
        $domainsMenu->removeChild('Reseller Pricing');
    }

    // Keep Domain Reseller on frontend so prospective resellers can view rates
    if (!$domainsMenu->getChild('Domain Reseller')) {
        $domainsMenu->addChild('Domain Reseller', [
            'label' => 'Domain Reseller',
            'uri'   => 'reseller_domain_pricing.php',
            'order' => 85,
            'icon'  => 'fas fa-tags',
        ]);
    }
});

// 3. Client Dashboard Sidebar: Show Reseller Area for WHMCS default sidebar menus
add_hook('ClientAreaPrimarySidebar', 100, function (MenuItem $primarySidebar) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    if (!$clientId) {
        return;
    }

    // Check if user is an active reseller
    $reseller = Capsule::table('mod_domainsreseller_clients')
        ->where('client_id', $clientId)
        ->where('status', 'active')
        ->first();

    if ($reseller) {
        $resellerPanel = $primarySidebar->getChild('Domain Reseller');
        if (!$resellerPanel) {
            $resellerPanel = $primarySidebar->addChild('Domain Reseller', [
                'label' => 'Domain Reseller',
                'order' => 25,
                'icon'  => 'fas fa-layer-group',
            ]);
        }

        $resellerPanel->addChild('Reseller Dashboard', [
            'label' => 'Reseller Dashboard',
            'uri'   => 'index.php?m=DomainsReseller',
            'order' => 10,
            'icon'  => 'fas fa-tachometer-alt',
        ]);

        $resellerPanel->addChild('Reseller Pricing', [
            'label' => 'Wholesale Pricing',
            'uri'   => 'reseller_domain_pricing.php',
            'order' => 20,
            'icon'  => 'fas fa-tags',
        ]);

        $resellerPanel->addChild('Download Module', [
            'label' => 'Download Module',
            'uri'   => 'index.php?m=DomainsReseller&action=download',
            'order' => 30,
            'icon'  => 'fas fa-download',
        ]);
    }
});
