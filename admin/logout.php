<?php
/**
 * Faridpur Web Host - Admin Logout
 */

require_once dirname(__DIR__) . '/custom_core/Auth.php';

use CustomCore\Auth;

Auth::logoutAdmin();
header("Location: login.php");
exit;
