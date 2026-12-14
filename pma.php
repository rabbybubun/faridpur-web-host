<?php
$user = $_REQUEST['username'] ?? ($_REQUEST['pma_user'] ?? '');
$db = $_REQUEST['db'] ?? ($_REQUEST['pma_db'] ?? '');
$params = [];
if (!empty($user)) $params['pma_user'] = $user;
if (!empty($db)) $params['pma_db'] = $db;
$qs = !empty($params) ? '?' . http_build_query($params) : '';
header('Location: phpmyadmin/signon.php' . $qs);
exit;
