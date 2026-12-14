<?php
/**
 * Faridpur Web Host - Terms of Service Controller
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();

$ca->setPageTitle("Terms of Service - Faridpur Web Host");

$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('terms.php', 'Terms of Service');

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

$ca->setTemplate('terms');

$ca->output();
