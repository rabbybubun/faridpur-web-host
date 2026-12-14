<?php
/**
 * FaridpurWebHost - Reseller Invoice Paid & Checkout Activation Hook + Email Notifications
 * 1. Automatically activates reseller account, generates API key, and sets client group
 * 2. Action-based email notifications:
 *    - Domain Reseller Application Received (on Checkout)
 *    - Domain Reseller Account Activated & API Ready (on Invoice Paid / Order Accepted)
 *    - Domain Reseller Low Balance Alert
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

/**
 * Send Domain Reseller Action Email
 *
 * @param int $userId
 * @param string $action 'activated' | 'application_received' | 'low_balance'
 * @param array $extra
 * @return bool
 */
function domain_reseller_send_email($userId, $action, $extra = [])
{
    $userId = (int)$userId;
    if (!$userId) {
        return false;
    }

    try {
        $client = Capsule::table('tblclients')->where('id', $userId)->first();
        if (!$client) {
            return false;
        }

        $systemUrl = rtrim(\WHMCS\Config\Setting::getValue('SystemURL') ?: 'https://faridpurwebhost.com', '/');
        $clientName = trim($client->firstname . ' ' . $client->lastname) ?: 'Valued Reseller';
        
        $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $userId)->first();
        $apiKey = $extra['api_key'] ?? ($reseller->api_key ?? 'Contact Support');
        $invoiceId = $extra['invoice_id'] ?? ($reseller->invoice_id ?? 0);
        $amountDue = $extra['amount_due'] ?? '500.00 BDT';
        $currentBalance = $extra['current_balance'] ?? ($client->credit ? ($client->credit . ' BDT') : '0.00 BDT');

        $templateMap = [
            'activated' => 'Domain Reseller Account Activated',
            'application_received' => 'Domain Reseller Application Received',
            'low_balance' => 'Domain Reseller Low Balance Alert',
        ];

        $tplName = $templateMap[$action] ?? null;
        if (!$tplName) {
            return false;
        }

        $template = Capsule::table('tblemailtemplates')->where('name', $tplName)->first();
        if (!$template || $template->disabled) {
            return false;
        }

        $subject = $template->subject;
        $message = $template->message;

        $replacements = [
            '{$client_name}' => htmlspecialchars($clientName, ENT_QUOTES),
            '{$reseller_id}' => $userId,
            '{$reseller_api_key}' => htmlspecialchars($apiKey, ENT_QUOTES),
            '{$api_endpoint_url}' => $systemUrl . '/modules/addons/DomainsReseller/api/index.php',
            '{$download_module_url}' => $systemUrl . '/modules/addons/DomainsReseller/downloads/FaridpurReseller.zip',
            '{$reseller_dashboard_url}' => $systemUrl . '/index.php?m=DomainsReseller',
            '{$company_domain}' => $systemUrl,
            '{$invoice_id}' => $invoiceId,
            '{$invoice_url}' => $systemUrl . '/viewinvoice.php?id=' . $invoiceId,
            '{$amount_due}' => htmlspecialchars($amountDue, ENT_QUOTES),
            '{$current_balance}' => htmlspecialchars($currentBalance, ENT_QUOTES),
            '{$add_funds_url}' => $systemUrl . '/clientarea.php?action=addfunds',
        ];

        foreach ($replacements as $search => $replace) {
            $subject = str_replace($search, $replace, $subject);
            $message = str_replace($search, $replace, $message);
        }

        $mailerFile = dirname(__DIR__, 2) . '/custom_core/Mailer.php';
        $sent = false;
        if (file_exists($mailerFile)) {
            require_once $mailerFile;
            $sent = \CustomCore\Mailer::send((int)$userId, (string)$client->email, (string)$subject, (string)$message, (string)$tplName);
        }

        if ($sent) {
            logActivity("Domain Reseller: '{$tplName}' email dispatched successfully to {$client->email} (Client #{$userId})");
            return true;
        } else {
            logActivity("Domain Reseller: Failed to send '{$tplName}' email to Client #{$userId}");
            return false;
        }
    } catch (\Exception $e) {
        logActivity("Domain Reseller Email Error (Client #{$userId}): " . $e->getMessage());
        return false;
    }
}

// 1. Link invoice to reseller record and send "Application Received" upon Cart Checkout
add_hook('AfterShoppingCartCheckout', 1, function ($vars) {
    $invoiceId = isset($vars['InvoiceID']) ? (int)$vars['InvoiceID'] : 0;
    if (!$invoiceId) {
        return;
    }

    try {
        $invoiceItems = Capsule::table('tblinvoiceitems')
            ->where('invoiceid', $invoiceId)
            ->where(function ($q) {
                $q->where('description', 'like', '%Domain Reseller%')
                  ->orWhere(function ($sub) {
                      $sub->where('type', 'Hosting')
                          ->whereIn('relid', function ($q2) {
                              $q2->select('id')->from('tblhosting')->where('packageid', 4);
                          });
                  });
            })
            ->get();

        foreach ($invoiceItems as $item) {
            if ($item->userid) {
                $userId = (int)$item->userid;
                $existing = Capsule::table('mod_domainsreseller_clients')->where('client_id', $userId)->first();
                if ($existing && $existing->status === 'active') {
                    continue; // Do not downgrade active reseller to pending
                }
                Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                    ['client_id' => $userId],
                    [
                        'invoice_id' => $invoiceId,
                        'status' => 'pending',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );

                // Fetch invoice total for email
                $inv = Capsule::table('tblinvoices')->where('id', $invoiceId)->first();
                $totalFormatted = $inv ? (number_format($inv->total, 2) . ' BDT') : '500.00 BDT';

                // Send Application Received email
                domain_reseller_send_email($userId, 'application_received', [
                    'invoice_id' => $invoiceId,
                    'amount_due' => $totalFormatted
                ]);
            }
        }
    } catch (\Exception $e) {
        logActivity("Domain Reseller Checkout Hook Error: " . $e->getMessage());
    }
});

// 2. Automatically activate reseller account & send "Account Activated" on Invoice Paid
add_hook('InvoicePaid', 1, function ($vars) {
    $invoiceId = (int)$vars['invoiceid'];

    try {
        $userId = 0;
        $reseller = Capsule::table('mod_domainsreseller_clients')
            ->where('invoice_id', $invoiceId)
            ->first();

        if ($reseller) {
            $userId = (int)$reseller->client_id;
        } else {
            // Check if any invoice item is for Domain Reseller
            $item = Capsule::table('tblinvoiceitems')
                ->where('invoiceid', $invoiceId)
                ->where(function ($q) {
                    $q->where('description', 'like', '%Domain Reseller%')
                      ->orWhere(function ($sub) {
                          $sub->where('type', 'Hosting')
                              ->whereIn('relid', function ($q2) {
                                  $q2->select('id')->from('tblhosting')->where('packageid', 4);
                              });
                      });
                })
                ->first();

            if ($item && $item->userid) {
                $userId = (int)$item->userid;
                $reseller = Capsule::table('mod_domainsreseller_clients')
                    ->where('client_id', $userId)
                    ->first();
            }
        }

        if ($userId) {
            $apiKey = ($reseller && !empty($reseller->api_key)) ? $reseller->api_key : strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));

            Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                ['client_id' => $userId],
                [
                    'status' => 'active',
                    'setup_fee_paid' => 1,
                    'invoice_id' => $invoiceId,
                    'api_key' => $apiKey,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            // Assign client to Domain Reseller Client Group (if exists)
            $resellerGroup = Capsule::table('tblclientgroups')->where('groupname', 'like', '%Reseller%')->first();
            if ($resellerGroup) {
                Capsule::table('tblclients')->where('id', $userId)->update([
                    'groupid' => $resellerGroup->id
                ]);
            }

            logActivity("Domain Reseller Account Auto-Activated for Client ID {$userId} (Invoice #{$invoiceId} Paid)");

            // Send Domain Reseller Account Activated email
            domain_reseller_send_email($userId, 'activated', [
                'api_key' => $apiKey,
                'invoice_id' => $invoiceId,
            ]);
        }
    } catch (\Exception $e) {
        logActivity("Domain Reseller InvoicePaid Hook Error: " . $e->getMessage());
    }
});

// 3. Also activate & email when admin accepts order
add_hook('AcceptOrder', 1, function ($vars) {
    $orderId = isset($vars['orderid']) ? (int)$vars['orderid'] : 0;
    if (!$orderId) {
        return;
    }

    try {
        $order = Capsule::table('tblorders')->where('id', $orderId)->first();
        if (!$order) {
            return;
        }

        // Check if order contains Domain Reseller product (PID 4)
        $hasResellerProduct = Capsule::table('tblhosting')
            ->where('orderid', $orderId)
            ->where('packageid', 4)
            ->exists();

        if ($hasResellerProduct) {
            $userId = (int)$order->userid;
            $reseller = Capsule::table('mod_domainsreseller_clients')->where('client_id', $userId)->first();
            $apiKey = ($reseller && !empty($reseller->api_key)) ? $reseller->api_key : strtoupper(substr(bin2hex(random_bytes(16)), 0, 32));

            Capsule::table('mod_domainsreseller_clients')->updateOrInsert(
                ['client_id' => $userId],
                [
                    'status' => 'active',
                    'setup_fee_paid' => 1,
                    'api_key' => $apiKey,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            $resellerGroup = Capsule::table('tblclientgroups')->where('groupname', 'like', '%Reseller%')->first();
            if ($resellerGroup) {
                Capsule::table('tblclients')->where('id', $userId)->update([
                    'groupid' => $resellerGroup->id
                ]);
            }

            domain_reseller_send_email($userId, 'activated', ['api_key' => $apiKey]);
        }
    } catch (\Exception $e) {}
});
