<?php
/**
 * Faridpur Web Host - Standalone Client Logout
 */

require_once __DIR__ . '/custom_core/Auth.php';

use CustomCore\Auth;

Auth::logoutUser();
header("Location: /login.php?loggedout=1");
exit;
