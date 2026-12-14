<?php
/**
 * Faridpur Web Host - Standalone Support Tickets Gateway
 */
require_once __DIR__ . '/custom_core/Auth.php';

use CustomCore\Auth;

Auth::initSession();

if (Auth::isUserLoggedIn()) {
    header('Location: /clientarea.php?action=tickets');
    exit;
} else {
    header('Location: /login.php?redirect=' . urlencode('/clientarea.php?action=tickets'));
    exit;
}
