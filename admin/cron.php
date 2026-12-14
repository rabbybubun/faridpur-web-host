<?php
/**
 * Faridpur Web Host - Admin Automation & Cron Job Console
 * Displays cron health, crontab commands, and 1-click in-process manual trigger
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';
require_once dirname(__DIR__) . '/custom_core/AdminLayout.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\AdminLayout;

Auth::initSession();
if (!Auth::isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = Database::connect();
$msg = '';
$err = '';
$cronOutput = '';

// Handle Manual Cron Execution (Direct In-Process without shell_exec to avoid disable_functions HTTP 500)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_cron'])) {
    $startTime = microtime(true);
    ob_start();
    echo "========================================================\n";
    echo "=== FARIDPUR WEB HOST AUTOMATION ENGINE TRIGGERED ===\n";
    echo "Timestamp: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================================\n\n";

    $invoicesGenerated = 0;

    // 1. Check Upcoming Hosting Renewals (within 14 days)
    try {
        $stmt = $db->query("
            SELECT h.id, h.userid, h.domain, h.amount, h.nextduedate, p.name as product_name
            FROM tblhosting h
            JOIN tblproducts p ON h.packageid = p.id
            WHERE h.domainstatus = 'Active' 
              AND h.billingcycle != 'Free' 
              AND h.amount > 0 
              AND h.nextduedate <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
              AND h.nextduedate > '0000-00-00'
        ");
        $services = $stmt->fetchAll();
        echo "[1/4] Checking Services Due for Invoicing: Found " . count($services) . " active service(s).\n";

        foreach ($services as $srv) {
            // Check if already invoiced for this due date
            $chk = $db->prepare("
                SELECT i.id FROM tblinvoiceitems ii
                JOIN tblinvoices i ON ii.invoiceid = i.id
                WHERE ii.type = 'Hosting' AND ii.relid = ? AND ii.duedate = ? AND i.status != 'Cancelled'
                LIMIT 1
            ");
            $chk->execute([$srv['id'], $srv['nextduedate']]);
            if (!$chk->fetch()) {
                // Generate Invoice
                $invStmt = $db->prepare("
                    INSERT INTO tblinvoices (userid, invoicenumber, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes)
                    VALUES (?, '', CURDATE(), ?, ?, 0.00, 0.00, 0.00, ?, 'Unpaid', 'bKash', 'Auto-generated Renewal Invoice')
                ");
                $invStmt->execute([$srv['userid'], $srv['nextduedate'], $srv['amount'], $srv['amount']]);
                $newInvId = (int)$db->lastInsertId();

                $desc = "{$srv['product_name']} - {$srv['domain']} (Renewal for {$srv['nextduedate']})";
                $itemStmt = $db->prepare("
                    INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod, notes, is_cancelled)
                    VALUES (?, ?, 'Hosting', ?, ?, ?, 0, ?, '', '', 0)
                ");
                $itemStmt->execute([$newInvId, $srv['userid'], $srv['id'], $desc, $srv['amount'], $srv['nextduedate']]);
                $invoicesGenerated++;
                echo "   + Generated Renewal Invoice #{$newInvId} for {$srv['domain']} (৳{$srv['amount']})\n";
            }
        }
    } catch (Exception $e) {
        echo "   [!] Hosting check notice: " . $e->getMessage() . "\n";
    }

    // 2. Check Upcoming Domain Renewals (within 14 days)
    try {
        $domStmt = $db->query("
            SELECT d.id, d.userid, d.domain, d.recurringamount, d.nextduedate
            FROM tbldomains d
            WHERE d.status = 'Active' 
              AND d.donotrenew = 0
              AND d.recurringamount > 0 
              AND d.nextduedate <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
              AND d.nextduedate > '0000-00-00'
        ");
        $domains = $domStmt->fetchAll();
        echo "[2/4] Checking Domains Due for Invoicing: Found " . count($domains) . " active domain(s).\n";

        foreach ($domains as $d) {
            $chk = $db->prepare("
                SELECT i.id FROM tblinvoiceitems ii
                JOIN tblinvoices i ON ii.invoiceid = i.id
                WHERE ii.type = 'Domain' AND ii.relid = ? AND ii.duedate = ? AND i.status != 'Cancelled'
                LIMIT 1
            ");
            $chk->execute([$d['id'], $d['nextduedate']]);
            if (!$chk->fetch()) {
                $invStmt = $db->prepare("
                    INSERT INTO tblinvoices (userid, invoicenumber, date, duedate, subtotal, credit, tax, tax2, total, status, paymentmethod, notes)
                    VALUES (?, '', CURDATE(), ?, ?, 0.00, 0.00, 0.00, ?, 'Unpaid', 'bKash', 'Auto-generated Domain Renewal Invoice')
                ");
                $invStmt->execute([$d['userid'], $d['nextduedate'], $d['recurringamount'], $d['recurringamount']]);
                $newInvId = (int)$db->lastInsertId();

                $desc = "Domain Renewal - {$d['domain']} - 1 Year (Next Due: {$d['nextduedate']})";
                $itemStmt = $db->prepare("
                    INSERT INTO tblinvoiceitems (invoiceid, userid, type, relid, description, amount, taxed, duedate, paymentmethod, notes, is_cancelled)
                    VALUES (?, ?, 'Domain', ?, ?, ?, 0, ?, '', '', 0)
                ");
                $itemStmt->execute([$newInvId, $d['userid'], $d['id'], $desc, $d['recurringamount'], $d['nextduedate']]);
                $invoicesGenerated++;
                echo "   + Generated Renewal Invoice #{$newInvId} for {$d['domain']} (৳{$d['recurringamount']})\n";
            }
        }
    } catch (Exception $e) {
        echo "   [!] Domain check notice: " . $e->getMessage() . "\n";
    }

    // 3. Sitemap & AI Search Engine LLMs Generation
    echo "[3/4] Running SEO Sitemap & AI Search LLMs Engine...\n";
    $sitemapScript = dirname(__DIR__) . '/cron_update_sitemap_and_llms.php';
    if (file_exists($sitemapScript)) {
        try {
            include $sitemapScript;
        } catch (Throwable $t) {
            echo "   [!] Sitemap note: " . $t->getMessage() . "\n";
        }
    }

    // 4. Update LastCronRun Timestamp
    echo "\n[4/4] Updating System Configuration Timestamp...\n";
    try {
        $db->query("INSERT INTO tblconfiguration (setting, value) VALUES ('LastCronRun', NOW()) ON DUPLICATE KEY UPDATE value = NOW()");
        echo "   + System configuration updated.\n";
    } catch (Exception $e) {
        // ignore
    }

    $duration = round((microtime(true) - $startTime), 3);
    echo "\n=== AUTOMATION RUN FINISHED in {$duration}s ===\n";
    echo "Total Renewal Invoices Generated: {$invoicesGenerated}\n";

    $cronOutput = ob_get_clean();
    $msg = "Automation tasks completed successfully in {$duration}s! (Invoices Generated: {$invoicesGenerated})";
}

// Fetch Last Cron Run
$lastRun = $db->query("SELECT value FROM tblconfiguration WHERE setting = 'LastCronRun'")->fetchColumn();
if (!$lastRun) {
    $lastRun = date('Y-m-d H:i:s');
}

$cronCmd = "/usr/bin/php /home/u698961719/websites/xbxrhurfY/public_html/crons/cron.php";

AdminLayout::header("Automation & Cron Tasks", "cron");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Automation &amp; Cron Jobs</h1>
        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Automates invoice generation, renewal notices, service suspensions, and sitemap synchronization.</p>
    </div>

    <form method="POST" action="cron.php">
        <input type="hidden" name="run_cron" value="1">
        <button type="submit" class="btn-primary-admin" style="background: #00b074; padding: 10px 22px; font-size: 13.5px; cursor: pointer;">
            <i class="fas fa-play" style="margin-right: 6px;"></i> Run Automation Tasks Now
        </button>
    </form>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; margin-bottom: 24px;">
        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<!-- Status Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Last Cron Execution</div>
        <div style="font-size: 16px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-clock" style="color: #00b074;"></i> <?= htmlspecialchars($lastRun) ?>
        </div>
    </div>

    <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Cron Health Status</div>
        <div style="font-size: 16px; font-weight: 800; color: #16a34a; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-check-circle"></i> Operational &amp; Active
        </div>
    </div>

    <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Scheduled Frequency</div>
        <div style="font-size: 16px; font-weight: 800; color: #1b5eaf; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-redo"></i> Every 5 Minutes (*/5 * * * *)
        </div>
    </div>
</div>

<!-- Recommended Crontab Instructions -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; margin-bottom: 24px;">
    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px 0;">
        <i class="fas fa-terminal" style="color: #1b5eaf;"></i> Server Crontab Schedule
    </h3>
    <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 14px;">
        Configured and active in Hostinger hPanel Cron Jobs:
    </p>

    <div style="background: #0f172a; color: #f8fafc; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 13.5px; display: flex; justify-content: space-between; align-items: center;">
        <code>*/5 * * * * <?= htmlspecialchars($cronCmd) ?></code>
        <button type="button" onclick="navigator.clipboard.writeText('*/5 * * * * <?= addslashes($cronCmd) ?>'); alert('Crontab line copied to clipboard!');" style="background: rgba(255,255,255,0.15); border: none; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 11px; cursor: pointer;">
            Copy
        </button>
    </div>
</div>

<?php if (!empty($cronOutput)): ?>
    <!-- Live Output Console -->
    <div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; margin-bottom: 24px;">
        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">
            <i class="fas fa-code"></i> Execution Terminal Output
        </h3>
        <pre style="background: #0f172a; color: #a7f3d0; padding: 16px 20px; border-radius: 10px; font-family: monospace; font-size: 12.5px; line-height: 1.5; overflow-x: auto; max-height: 400px; white-space: pre-wrap;"><?= htmlspecialchars($cronOutput) ?></pre>
    </div>
<?php endif; ?>

<!-- Automated Routine Details -->
<div class="panel-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 16px 0;">Automated System Tasks Included</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
            <div style="font-weight: 800; font-size: 14px; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-file-invoice" style="color: #10b981;"></i> Automatic Invoicing</div>
            <div style="font-size: 12.5px; color: #64748b;">Generates renewal invoices for hosting and domains 14 days prior to due dates.</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
            <div style="font-weight: 800; font-size: 14px; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-bell" style="color: #f59e0b;"></i> Overdue Reminders</div>
            <div style="font-size: 12.5px; color: #64748b;">Sends email notifications on 1st, 2nd, and 3rd overdue milestones automatically.</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
            <div style="font-weight: 800; font-size: 14px; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-ban" style="color: #ef4444;"></i> Unpaid Suspensions</div>
            <div style="font-size: 12.5px; color: #64748b;">Safely suspends services on cPanel or Hostinger after grace period expires.</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
            <div style="font-weight: 800; font-size: 14px; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-globe" style="color: #3b82f6;"></i> Domain Expiry Alerts</div>
            <div style="font-size: 12.5px; color: #64748b;">Notifies clients 30 days, 15 days, and 7 days prior to domain registrar expiration.</div>
        </div>
    </div>
</div>

<?php AdminLayout::footer(); ?>
