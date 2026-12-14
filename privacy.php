<?php
/**
 * Faridpur Web Host - Privacy Policy Controller
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();

$ca->setPageTitle("Privacy Policy - Faridpur Web Host");

$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('privacy.php', 'Privacy Policy');

$ca->initPage();

// Pull any dynamic theme settings if available
if (class_exists('WHMCS\Database\Capsule')) {
    try {
        $themeSettings = [];
        $rows = WHMCS\Database\Capsule::table('tbladdonmodules')
            ->where('module', 'faridpur_theme_manager')
            ->get();
        foreach ($rows as $row) {
            $themeSettings[$row->setting] = $row->value;
        }
        $ca->assign('themeSettings', $themeSettings);
    } catch (\Exception $e) {
        // Fallback gracefully
    }
}

$ca->setTemplate('privacy');

$ca->output();
