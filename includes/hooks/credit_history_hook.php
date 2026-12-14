<?php
/**
 * Faridpur Web Host - Credit History Hook
 * Handles redirection of clientarea.php?action=credithistory to credithistory.php
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

add_hook('ClientAreaPage', 1, function ($vars) {
    if (isset($_GET['action']) && in_array(strtolower($_GET['action']), ['credithistory', 'credit', 'credits'])) {
        global $CONFIG;
        $systemUrl = rtrim($CONFIG['SystemURL'] ?? '', '/');
        header("Location: " . $systemUrl . "/credithistory.php");
        exit;
    }
});
