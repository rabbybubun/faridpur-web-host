<?php
// Abort WHMCS output buffering immediately
if (ob_get_level()) ob_end_clean();
header('Content-Type: text/plain; charset=utf-8');

// Read WHMCS DB config
$conf = [];
foreach (file('/home/zhxycopb/public_html/configuration.php') as $ln) {
    if (preg_match('/^\$(db_host|db_name|db_username|db_password|db_port)\s*=\s*["\'](.+?)["\']/', trim($ln), $m))
        $conf[$m[1]] = $m[2];
}

$dsn = "mysql:host={$conf['db_host']};dbname={$conf['db_name']};charset=utf8mb4";
$pdo = new PDO($dsn, $conf['db_username'], $conf['db_password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$out = "=== WHMCS EMAIL VERIFICATION DIAGNOSIS ===\n\n";

// SMTP config
$smtpKeys = ['MailType','SMTPHost','SMTPPort','SMTPSSLType','SMTPUsername','SystemEmailsFromEmail','EnableEmailVerification'];
$out .= "--- SMTP ---\n";
$st = $pdo->query("SELECT setting,value FROM tblconfiguration WHERE setting IN ('".implode("','",$smtpKeys)."')");
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $out .= "{$r['setting']} = {$r['value']}\n";

// Latest users
$out .= "\n--- LATEST USERS ---\n";
$st = $pdo->query("SELECT id,email,datecreated,email_verified_at,email_verification_token_expiry FROM tblusers ORDER BY id DESC LIMIT 10");
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r)
    $out .= "ID={$r['id']} {$r['email']} | created={$r['datecreated']} | verified=".($r['email_verified_at']??"NULL")." | token_exp=".($r['email_verification_token_expiry']??"NULL")."\n";

// Latest clients
$out .= "\n--- LATEST CLIENTS ---\n";
$st = $pdo->query("SELECT c.id,c.firstname,c.lastname,c.email,c.datecreated,uc.auth_user_id FROM tblclients c LEFT JOIN tblusers_clients uc ON uc.client_id=c.id ORDER BY c.id DESC LIMIT 10");
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r)
    $out .= "ID={$r['id']} {$r['firstname']} {$r['lastname']} <{$r['email']}> created={$r['datecreated']} user_id=".($r['auth_user_id']??"NULL")."\n";

// Activity log
$out .= "\n--- ACTIVITY LOG (email/verify/register last 20) ---\n";
$st = $pdo->query("SELECT date,description FROM tblactivitylog WHERE description LIKE '%Email%' OR description LIKE '%Verify%' OR description LIKE '%Register%' OR description LIKE '%Client Reg%' ORDER BY id DESC LIMIT 20");
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $out .= "[{$r['date']}] {$r['description']}\n";

// Error log
$out .= "\n--- ERROR LOG (last 10) ---\n";
$st = $pdo->query("SELECT created,type,message FROM tblerrorlog ORDER BY id DESC LIMIT 10");
foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $out .= "[{$r['created']}] [{$r['type']}] ".substr($r['message'],0,300)."\n";

// Hooks list
$out .= "\n--- HOOKS ---\n";
foreach (glob('/home/zhxycopb/public_html/includes/hooks/*.php') as $f) {
    $out .= basename($f)." (".filesize($f)."b)\n";
}

// auto_verify_email.php content
$hvf = '/home/zhxycopb/public_html/includes/hooks/auto_verify_email.php';
if (file_exists($hvf)) {
    $out .= "\n--- auto_verify_email.php ---\n".file_get_contents($hvf)."\n";
} else {
    $out .= "\nauto_verify_email.php: NOT FOUND\n";
}

echo $out;
exit;
