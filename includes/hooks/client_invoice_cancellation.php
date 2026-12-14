<?php
/**
 * Faridpur Web Host - Client Invoice & Associated Services Cancellation System
 * Allows clients to cancel unpaid invoices and associated services upon request.
 * Displays "Cancelled by Client Request" notices on the invoice and services.
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

// 1. Ensure tracking table exists
try {
    if (!Capsule::schema()->hasTable('mod_client_cancelled_records')) {
        Capsule::schema()->create('mod_client_cancelled_records', function ($table) {
            $table->increments('id');
            $table->integer('invoice_id')->index();
            $table->integer('client_id')->index();
            $table->text('service_ids')->nullable();
            $table->text('domain_ids')->nullable();
            $table->dateTime('cancelled_at');
            $table->text('reason')->nullable();
            $table->string('cancelled_by', 50)->default('Client');
            $table->timestamps();
        });
    }
} catch (\Exception $e) {}

// 2. Hook into View Invoice Page
add_hook('ClientAreaPageViewInvoice', 10, function ($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    $invoiceId = isset($vars['invoiceid']) ? (int)$vars['invoiceid'] : (isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0);
    
    if (!$invoiceId) {
        return [];
    }

    $canCancel = false;
    $isOwner = false;
    $cancelledByClient = false;
    $cancelledAtDate = '';

    try {
        $inv = Capsule::table('tblinvoices')->where('id', $invoiceId)->first();
        if ($inv) {
            $isOwner = ($clientId > 0 && $clientId === (int)$inv->userid);
            if ($isOwner && strtolower($inv->status) === 'unpaid') {
                $canCancel = true;
            }

            // Check if cancelled by client
            $rec = Capsule::table('mod_client_cancelled_records')->where('invoice_id', $invoiceId)->first();
            if ($rec) {
                $cancelledByClient = true;
                $cancelledAtDate = date('d M Y, h:i A', strtotime($rec->cancelled_at));
            } elseif (stripos($inv->notes ?? '', 'Cancelled by Client Request') !== false) {
                $cancelledByClient = true;
                if (preg_match('/Cancelled by Client Request on ([^\]]+)/i', $inv->notes, $m)) {
                    $cancelledAtDate = trim($m[1]);
                } else {
                    $cancelledAtDate = date('d M Y', strtotime($inv->date));
                }
            }
        }
    } catch (\Exception $e) {}

    return [
        'canCancelInvoice' => $canCancel,
        'isInvoiceOwner' => $isOwner,
        'cancelledByClient' => $cancelledByClient,
        'cancelledAtDate' => $cancelledAtDate,
    ];
});

// 3. Hook into Client Area Invoices List
add_hook('ClientAreaPageInvoices', 10, function ($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    $clientCancelledInvoices = [];

    if ($clientId > 0) {
        try {
            $records = Capsule::table('mod_client_cancelled_records')
                ->where('client_id', $clientId)
                ->pluck('cancelled_at', 'invoice_id');
            $clientCancelledInvoices = $records ? $records->toArray() : [];
        } catch (\Exception $e) {}
    }

    return [
        'clientCancelledInvoices' => $clientCancelledInvoices
    ];
});

// 4. Hook into Client Area Services List
add_hook('ClientAreaPageServices', 10, function ($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    $cancelledServicesList = [];
    if ($clientId > 0) {
        try {
            $services = Capsule::table('tblhosting')
                ->where('userid', $clientId)
                ->where('domainstatus', 'Cancelled')
                ->where('notes', 'LIKE', '%Cancelled upon Client Request%')
                ->pluck('id');
            $cancelledServicesList = $services ? $services->toArray() : [];
        } catch (\Exception $e) {}
    }
    return [
        'cancelledServicesList' => $cancelledServicesList
    ];
});

// 5. Hook into Client Area Product Details
add_hook('ClientAreaPageProductDetails', 10, function ($vars) {
    $clientId = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    $serviceId = isset($vars['id']) ? (int)$vars['id'] : 0;
    $serviceCancelledByClient = false;
    $serviceCancelDate = '';

    if ($serviceId > 0 && $clientId > 0) {
        try {
            $service = Capsule::table('tblhosting')->where('id', $serviceId)->where('userid', $clientId)->first();
            if ($service && stripos($service->notes ?? '', 'Cancelled upon Client Request') !== false) {
                $serviceCancelledByClient = true;
                if (preg_match('/Cancelled upon Client Request with Invoice #\d+ on ([^\]]+)/i', $service->notes, $m)) {
                    $serviceCancelDate = trim($m[1]);
                }
            }
        } catch (\Exception $e) {}
    }

    return [
        'serviceCancelledByClient' => $serviceCancelledByClient,
        'serviceCancelDate' => $serviceCancelDate
    ];
});
