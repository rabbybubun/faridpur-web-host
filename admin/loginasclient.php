<?php
/**
 * Faridpur Web Host - Admin 1-Click Client Impersonation
 * Allows administrators to securely log in as any client into the client portal.
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';

use CustomCore\Auth;
use CustomCore\Database;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$clientId = (int)($_GET['id'] ?? 0);
if ($clientId <= 0) {
    die("Invalid Client ID.");
}

$db = Database::connect();
$stmt = $db->prepare("SELECT id, firstname, lastname, companyname, email, status FROM tblclients WHERE id = ? LIMIT 1");
$stmt->execute([$clientId]);
$client = $stmt->fetch();

if (!$client) {
    die("Client not found.");
}

// Set Client Portal Session Variables
$_SESSION['fwh_client_id'] = $client['id'];
$_SESSION['fwh_name'] = trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? ''));
$_SESSION['fwh_email'] = $client['email'];
$_SESSION['fwh_company'] = $client['companyname'] ?? '';
$_SESSION['uid'] = $client['id'];
$_SESSION['cid'] = $client['id'];
$_SESSION['fwh_user_id'] = $client['id'];
$_SESSION['upw'] = '1';
$_SESSION['fwh_impersonated_by_admin'] = (int)($_SESSION['fwh_admin_id'] ?? 1);
$_SESSION['fwh_impersonated_client_name'] = $_SESSION['fwh_name'];
Auth::persistCustomSession();

// Log admin action into activity log if table exists
try {
    $adminUser = $_SESSION['fwh_admin_username'] ?? 'Admin';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $db->prepare("INSERT INTO tblactivitylog (date, description, user, userid, ipaddr) VALUES (NOW(), ?, ?, ?, ?)")
        ->execute(["Admin Impersonation: Logged in as {$client['firstname']} {$client['lastname']} (#{$client['id']})", $adminUser, $client['id'], $ip]);
} catch (\Exception $e) {
    // Ignore if log table not strict
}

header("Location: /clientarea.php");
exit;
