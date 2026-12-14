<?php
/**
 * Faridpur Web Host - Standalone Daily CLI Cron (License-Free)
 * Run via crontab: php /home/u698961719/websites/xbxrhurfY/public_html/crons/fwh_daily_cron.php
 */
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}

$root = dirname(__DIR__);
require_once $root . '/custom_core/Database.php';
require_once $root . '/custom_core/Mailer.php';

use CustomCore\Database;
use CustomCore\Mailer;

$db = Database::connect();
$invoicesGenerated = 0;

// 1. Hosting Renewal Invoices (14 days ahead)
try {
    $services = $db->query("
        SELECT h.id, h.userid, h.domain, h.amount, h.nextduedate, p.name AS product_name
        FROM tblhosting h
        JOIN tblproducts p ON h.packageid = p.id
        WHERE h.domainstatus = 'Active'
          AND h.billingcycle != 'Free'
          AND h.amount > 0
          AND h.nextduedate <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
          AND h.nextduedate > '0000-00-00'
    ")->fetchAll();

    foreach ($services as $srv) {
        $chk = $db->prepare("SELECT i.id FROM tblinvoiceitems ii JOIN tblinvoices i ON ii.invoiceid = i.id WHERE ii.type = 'Hosting' AND ii.relid = ? AND ii.duedate = ? AND i.status != 'Cancelled' LIMIT 1");
        $chk->execute([$srv['id'], $srv['nextduedate']]);
        if (!$chk->fetch()) {
            $db->prepare("INSERT INTO tblinvoices (userid, invoicenum, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes) VALUES (?, '', CURDATE(), ?, ?, 0.00, 0.00, 0.00, ?, 'Unpaid', 'bKash', 'Auto-generated Renewal Invoice')")
               ->execute([$srv['userid'], $srv['nextduedate'], $srv['amount'], $srv['amount']]);
            $invId = (int)$db->lastInsertId();
            $desc = "{$srv['product_name']} - {$srv['domain']} (Renewal for {$srv['nextduedate']})";
            $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod) VALUES (?, ?, 'Hosting', ?, ?, ?, 0, ?, '')")
               ->execute([$invId, $srv['userid'], $srv['id'], $desc, $srv['amount'], $srv['nextduedate']]);
            try { Mailer::sendTemplate('Invoice Created', (int)$srv['userid'], ['invoice_num' => $invId, 'invoice_date_due' => $srv['nextduedate'], 'invoice_total' => 'TK ' . number_format((float)$srv['amount'], 2)]); } catch (\Throwable $e) {}
            $invoicesGenerated++;
        }
    }
} catch (\Throwable $e) {
    echo "Hosting cron error: " . $e->getMessage() . "\n";
}

// 2. Domain Renewal Invoices (14 days ahead)
try {
    $domains = $db->query("
        SELECT d.id, d.userid, d.domain, d.recurringamount, d.nextduedate
        FROM tbldomains d
        WHERE d.status = 'Active'
          AND d.donotrenew = 0
          AND d.recurringamount > 0
          AND d.nextduedate <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
          AND d.nextduedate > '0000-00-00'
    ")->fetchAll();

    foreach ($domains as $d) {
        $chk = $db->prepare("SELECT i.id FROM tblinvoiceitems ii JOIN tblinvoices i ON ii.invoiceid = i.id WHERE ii.type = 'Domain' AND ii.relid = ? AND ii.duedate = ? AND i.status != 'Cancelled' LIMIT 1");
        $chk->execute([$d['id'], $d['nextduedate']]);
        if (!$chk->fetch()) {
            $db->prepare("INSERT INTO tblinvoices (userid, invoicenum, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes) VALUES (?, '', CURDATE(), ?, ?, 0.00, 0.00, 0.00, ?, 'Unpaid', 'bKash', 'Auto-generated Domain Renewal Invoice')")
               ->execute([$d['userid'], $d['nextduedate'], $d['recurringamount'], $d['recurringamount']]);
            $invId = (int)$db->lastInsertId();
            $desc = "Domain Renewal - {$d['domain']} - 1 Year (Next Due: {$d['nextduedate']})";
            $db->prepare("INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod) VALUES (?, ?, 'Domain', ?, ?, ?, 0, ?, '')")
               ->execute([$invId, $d['userid'], $d['id'], $desc, $d['recurringamount'], $d['nextduedate']]);
            try { Mailer::sendTemplate('Invoice Created', (int)$d['userid'], ['invoice_num' => $invId, 'invoice_date_due' => $d['nextduedate'], 'invoice_total' => 'TK ' . number_format((float)$d['recurringamount'], 2)]); } catch (\Throwable $e) {}
            $invoicesGenerated++;
        }
    }
} catch (\Throwable $e) {
    echo "Domain cron error: " . $e->getMessage() . "\n";
}

// 3. Mark Expired Domains
try {
    $db->exec("UPDATE tbldomains SET status = 'Expired' WHERE status = 'Active' AND expirydate > '0000-00-00' AND expirydate < DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
} catch (\Throwable $e) {}

// 4. Update LastCronRun & Log
try {
    $db->exec("INSERT INTO tblconfiguration (setting, value) VALUES ('LastCronRun', NOW()) ON DUPLICATE KEY UPDATE value = NOW()");
    $db->prepare("INSERT INTO tblactivitylog (date, description, user, userid, user_id, admin_id, ipaddr) VALUES (NOW(), ?, 'CLI Cron', 0, 0, 0, '127.0.0.1')")
       ->execute(["Daily CLI Cron completed. Invoices generated: {$invoicesGenerated}"]);
} catch (\Throwable $e) {}

echo "FWH Daily Cron completed at " . date('Y-m-d H:i:s') . " | Invoices generated: {$invoicesGenerated}\n";
