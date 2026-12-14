<?php
// Use direct DB only - no WHMCS bootstrap
$lines = file('/home/zhxycopb/public_html/configuration.php');
$cfg = [];
foreach ($lines as $line) {
    if (preg_match('/^\$(\w+)\s*=\s*["\'](.+?)["\'];/', trim($line), $m)) {
        $cfg[$m[1]] = $m[2];
    }
}
$pdo = new PDO("mysql:host={$cfg['db_host']};dbname={$cfg['db_name']};charset=utf8", $cfg['db_username'], $cfg['db_password']);
echo "=== DB OK ===\n";
$stmt = $pdo->query("SELECT id, email, datecreated, email_verified_at, email_verification_token_expiry FROM tblusers ORDER BY id DESC LIMIT 10");
echo "=== USERS ===\n";
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "ID={$r['id']} {$r['email']} verified=" . ($r['email_verified_at']??"NULL") . " token_exp=" . ($r['email_verification_token_expiry']??"NULL") . "\n";
}
$stmt2 = $pdo->query("SELECT id, firstname, lastname, email, datecreated FROM tblclients ORDER BY id DESC LIMIT 10");
echo "=== CLIENTS ===\n";
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "ID={$r['id']} {$r['firstname']} {$r['lastname']} <{$r['email']}> created={$r['datecreated']}\n";
}
$stmt3 = $pdo->query("SELECT date, description FROM tblactivitylog WHERE description LIKE '%Email%' OR description LIKE '%Verify%' OR description LIKE '%Register%' OR description LIKE '%Client%' ORDER BY id DESC LIMIT 20");
echo "=== ACTIVITY LOG ===\n";
foreach ($stmt3->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "[{$r['date']}] {$r['description']}\n";
}
$stmt4 = $pdo->query("SELECT created, type, message FROM tblerrorlog ORDER BY id DESC LIMIT 10");
echo "=== ERROR LOG ===\n";
foreach ($stmt4->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "[{$r['created']}] [{$r['type']}] " . substr($r['message'],0,300) . "\n";
}
// Check hooks
echo "=== HOOKS ===\n";
foreach (glob('/home/zhxycopb/public_html/includes/hooks/*.php') as $f) {
    echo basename($f) . " (" . filesize($f) . "b)\n";
}
$hookFile = '/home/zhxycopb/public_html/includes/hooks/auto_verify_email.php';
if (file_exists($hookFile)) {
    echo "auto_verify_email.php content:\n" . file_get_contents($hookFile) . "\n";
}
echo "DONE\n";
