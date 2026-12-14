<?php
/**
 * Faridpur Web Host - Admin Frontend Shortcut & Sidebar Hook
 * Detects if an admin is logged in and injects variables & sidebar items to navigate to the Admin Panel
 */

use WHMCS\View\Menu\Item as MenuItem;

// 1. Assign Admin variables to all client area pages
add_hook('ClientAreaPage', 1, function($vars) {
    $adminId = !empty($_SESSION['adminid']) ? (int)$_SESSION['adminid'] : 0;
    $customAdminPath = !empty($GLOBALS['customadminpath']) ? $GLOBALS['customadminpath'] : 'admin';

    return [
        'isAdminLoggedIn' => ($adminId > 0),
        'adminId' => $adminId,
        'adminUrl' => '/' . $customAdminPath . '/',
    ];
});

// 2. Inject Admin Panel section to Primary Sidebar
add_hook('ClientAreaPrimarySidebar', -100, function(MenuItem $primarySidebar) {
    $adminId = !empty($_SESSION['adminid']) ? (int)$_SESSION['adminid'] : 0;

    if ($adminId > 0) {
        $customAdminPath = !empty($GLOBALS['customadminpath']) ? $GLOBALS['customadminpath'] : 'admin';

        $adminMenu = $primarySidebar->addChild('admin_panel_access', [
            'label' => 'Administrator Access',
            'order' => 1,
            'icon' => 'fas fa-user-shield text-danger',
        ]);
        $adminMenu->setClass('card-admin-access');

        $adminMenu->addChild('admin_dashboard', [
            'label' => 'Go to Admin Panel',
            'uri' => '/' . $customAdminPath . '/',
            'order' => 1,
            'icon' => 'fas fa-tachometer-alt text-danger',
        ]);

        $adminMenu->addChild('admin_clients', [
            'label' => 'Manage Clients',
            'uri' => '/' . $customAdminPath . '/clients.php',
            'order' => 2,
            'icon' => 'fas fa-users',
        ]);

        $adminMenu->addChild('admin_orders', [
            'label' => 'View Orders',
            'uri' => '/' . $customAdminPath . '/orders.php',
            'order' => 3,
            'icon' => 'fas fa-shopping-cart',
        ]);
    }
});
