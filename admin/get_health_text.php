<?php
require_once __DIR__ . '/../init.php';
$admin = Illuminate\Database\Capsule\Manager::table('tbladmins')->first();
$_SESSION['adminid'] = $admin->id;
$_SESSION['adminpw'] = $admin->password;
$_GET['export'] = 'text';

require_once __DIR__ . '/systemhealthandupdates.php';
