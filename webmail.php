<?php
$email = $_GET['email'] ?? '';
$target = '/webmail/';
if (!empty($email)) {
    $target .= '?email=' . urlencode($email);
}
header('Location: ' . $target);
exit;
