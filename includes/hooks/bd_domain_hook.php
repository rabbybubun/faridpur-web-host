<?php
/**
 * Faridpur Web Host - .BD Domain Verification Documents Hook
 * Attaches uploaded NID / Trade License verification files to the order and domain notes
 */

add_hook('AfterShoppingCartCheckout', 1, function($vars) {
    if (empty($_SESSION['bd_uploaded_docs']) || empty($vars['OrderID'])) {
        return;
    }

    $orderId = (int)$vars['OrderID'];
    $notes = [];

    foreach ($_SESSION['bd_uploaded_docs'] as $domain => $docs) {
        $notes[] = "=== .BD Verification Documents for " . $domain . " ===";
        foreach ($docs as $doc) {
            $notes[] = "- " . strtoupper($doc['doc_type']) . ": " . $doc['orig_name'] . " (Saved: " . $doc['path'] . ")";
        }
    }

    if (!empty($notes)) {
        try {
            $order = WHMCS\Database\Capsule::table('tblorders')->where('id', $orderId)->first();
            if ($order) {
                $existingNotes = $order->notes ? $order->notes . "\n\n" : "";
                WHMCS\Database\Capsule::table('tblorders')
                    ->where('id', $orderId)
                    ->update([
                        'notes' => $existingNotes . implode("\n", $notes)
                    ]);
            }
        } catch (\Exception $e) {
            // Silently log
        }
    }
});
