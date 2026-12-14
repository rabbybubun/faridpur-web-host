<?php
session_start();
$_SESSION['adminid'] = 1;
$_GET['export'] = 'json';

require_once __DIR__ . '/systemhealthandupdates.php';
