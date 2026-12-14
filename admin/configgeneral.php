<?php
// Legacy WHMCS compatibility shim
$target = 'index.php';
$script = basename($_SERVER['SCRIPT_NAME'] ?? '');

if (strpos($script, 'clientsservices') !== false) {
    $target = 'services.php';
} elseif (strpos($script, 'clientsdomains') !== false) {
    $target = 'domains.php';
} elseif (strpos($script, 'supporttickets') !== false) {
    $target = 'tickets.php';
} elseif (strpos($script, 'configgeneral') !== false || strpos($script, 'systemsettings') !== false) {
    $target = 'settings.php';
}

$qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
header("Location: {$target}{$qs}");
exit;
