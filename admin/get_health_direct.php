<?php
include __DIR__ . '/../configuration.php';

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_username, $db_password);
$stmt = $pdo->query("SELECT id, password FROM tbladmins LIMIT 1");
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

session_name('WHMCS' . substr(md5($cc_encryption_hash), 0, 16));
session_start();
$_SESSION['adminid'] = $admin['id'];
$_SESSION['adminpw'] = $admin['password'];
$_GET['export'] = 'text';

require_once __DIR__ . '/systemhealthandupdates.php';
