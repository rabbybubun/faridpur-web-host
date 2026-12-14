<?php
/**
 * Faridpur Web Host - Invoice & Service Cancellation Action Handler
 * Processes client requests to cancel unpaid invoices and associated services
 */

use WHMCS\Database\Capsule;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

header('Content-Type: application/json');

$clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
if ($clientId <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'You must be logged in to perform this action.'
    ]);
    exit;
}

// Enforce POST method only (blocks CSRF via GET/img tags)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed. Only POST requests are permitted.'
    ]);
    exit;
}

// CSRF Protection: Validate token
if (function_exists('check_token')) {
    check_token();
} elseif (!empty($_SESSION['token'])) {
    $submittedToken = (string)($_POST['token'] ?? '');
    if (!hash_equals((string)$_SESSION['token'], $submittedToken)) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid or expired security token. Please refresh the page.'
        ]);
        exit;
    }
}

$action = $_POST['action'] ?? '';
$invoiceId = (int)($_POST['invoice_id'] ?? 0);
$reason = trim($_POST['reason'] ?? 'Cancelled upon client request - will not pay invoice');

if ($action !== 'cancel_invoice' || $invoiceId <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request parameters.'
    ]);
    exit;
}

try {
    // 1. Fetch invoice and verify ownership
    $invoice = Capsule::table('tblinvoices')
        ->where('id', $invoiceId)
        ->where('userid', $clientId)
        ->first();

    if (!$invoice) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invoice not found or does not belong to your account.'
        ]);
        exit;
    }

    if (strtolower($invoice->status) !== 'unpaid') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Only unpaid invoices can be cancelled. Current status is ' . ucfirst($invoice->status) . '.'
        ]);
        exit;
    }

    $now = date('Y-m-d H:i:s');
    $formattedDate = date('d M Y, h:i A');

    // 2. Fetch all line items associated with this invoice
    $items = Capsule::table('tblinvoiceitems')
        ->where('invoiceid', $invoiceId)
        ->get();

    $cancelledServices = [];
    $cancelledDomains = [];

    foreach ($items as $item) {
        $type = $item->type;
        $relid = (int)$item->relid;

        if ($relid <= 0) continue;

        // A. Hosting/Service Line Items
        if (in_array(strtolower($type), ['hosting', 'service', 'addon'])) {
            $service = Capsule::table('tblhosting')
                ->where('id', $relid)
                ->where('userid', $clientId)
                ->first();

            if ($service) {
                // Cancel pending or active service tied to this unpaid invoice
                $oldStatus = $service->domainstatus;
                $serviceNote = "\n[Cancelled upon Client Request with Invoice #{$invoiceId} on {$now} (Prior Status: {$oldStatus})]";
                
                Capsule::table('tblhosting')
                    ->where('id', $relid)
                    ->update([
                        'domainstatus' => 'Cancelled',
                        'notes' => Capsule::raw("CONCAT(COALESCE(notes, ''), ' " . addslashes($serviceNote) . "')"),
                        'updated_at' => $now
                    ]);

                // Insert into tblcancelrequests if not already present
                $hasReq = Capsule::table('tblcancelrequests')->where('relid', $relid)->exists();
                if (!$hasReq) {
                    Capsule::table('tblcancelrequests')->insert([
                        'date' => $now,
                        'relid' => $relid,
                        'reason' => "Cancelled by Client alongside Unpaid Invoice #{$invoiceId}: " . substr($reason, 0, 200),
                        'type' => 'Immediate',
                        'created_at' => $now,
                        'updated_at' => $now
                    ]);
                }

                $cancelledServices[] = $relid;
            }
        }

        // B. Domain Line Items
        if (in_array(strtolower($type), ['domainregister', 'domaintransfer', 'domainrenew', 'domain'])) {
            $domain = Capsule::table('tbldomains')
                ->where('id', $relid)
                ->where('userid', $clientId)
                ->first();

            if ($domain && strtolower($domain->status) === 'pending') {
                $domainNote = "\n[Cancelled upon Client Request with Invoice #{$invoiceId} on {$now}]";
                Capsule::table('tbldomains')
                    ->where('id', $relid)
                    ->update([
                        'status' => 'Cancelled',
                        'additionalnotes' => Capsule::raw("CONCAT(COALESCE(additionalnotes, ''), ' " . addslashes($domainNote) . "')"),
                        'updated_at' => $now
                    ]);

                $cancelledDomains[] = $relid;
            }
        }
    }

    // 3. Update Invoice Status to Cancelled
    $invoiceNote = "\n[Invoice & Associated Services Cancelled by Client Request on {$now}]";
    Capsule::table('tblinvoices')
        ->where('id', $invoiceId)
        ->update([
            'status' => 'Cancelled',
            'notes' => Capsule::raw("CONCAT(COALESCE(notes, ''), ' " . addslashes($invoiceNote) . "')"),
            'updated_at' => $now
        ]);

    // 4. Record in mod_client_cancelled_records
    if (Capsule::schema()->hasTable('mod_client_cancelled_records')) {
        Capsule::table('mod_client_cancelled_records')->insert([
            'invoice_id' => $invoiceId,
            'client_id' => $clientId,
            'service_ids' => !empty($cancelledServices) ? implode(',', $cancelledServices) : null,
            'domain_ids' => !empty($cancelledDomains) ? implode(',', $cancelledDomains) : null,
            'cancelled_at' => $now,
            'reason' => $reason,
            'cancelled_by' => 'Client',
            'created_at' => $now,
            'updated_at' => $now
        ]);
    }

    // 5. Log Activity in WHMCS
    logActivity("Client #{$clientId} cancelled Invoice #{$invoiceId} and associated services (" . count($cancelledServices) . " services, " . count($cancelledDomains) . " domains) upon client request", $clientId);

    echo json_encode([
        'status' => 'success',
        'message' => "Invoice #{$invoiceId} and all associated services have been cancelled successfully upon your request.",
        'cancelled_at' => $formattedDate,
        'services_count' => count($cancelledServices),
        'domains_count' => count($cancelledDomains)
    ]);
    exit;

} catch (\Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'An error occurred while cancelling the invoice: ' . $e->getMessage()
    ]);
    exit;
}
