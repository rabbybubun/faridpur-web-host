<?php
/**
 * KYC & Account Navigation Hook + Automated Action-Based Notifications
 * 1. Secondary Navbar items (KYC Verification, User Management, Email History)
 * 2. Dynamic clientKycStats passed to ClientArea pages & Dashboard
 * 3. Action-based KYC email notifications (Required on Order, Approved, Rejected)
 * 4. Admin Addons Menu injection
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\View\Menu\Item as MenuItem;
use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Send KYC Notification Email to Client
 *
 * @param int $userId
 * @param string $type 'required' | 'approved' | 'rejected'
 * @param array $extra
 * @return bool
 */
function kyc_send_email($userId, $type, $extra = [])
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
        $clientName = trim($client->firstname . ' ' . $client->lastname) ?: 'Valued Client';
        $submissionId = $extra['submission_id'] ?? ($extra['id'] ?? 0);
        $documentType = $extra['document_type'] ?? 'National ID';
        $approvedDate = date('Y-m-d H:i');
        $rejectionReason = !empty($extra['reason']) ? $extra['reason'] : (!empty($extra['notes']) ? $extra['notes'] : 'Document images were blurry, expired, or did not match account details.');

        $templateMap = [
            'required' => 'KYC Verification Required',
            'approved' => 'KYC Verification Approved',
            'rejected' => 'KYC Verification Rejected',
        ];

        $tplName = $templateMap[$type] ?? null;
        if (!$tplName) {
            return false;
        }

        $template = Capsule::table('tblemailtemplates')->where('name', $tplName)->first();
        if (!$template || $template->disabled) {
            return false;
        }

        $subject = $template->subject;
        $message = $template->message;

        // Replace variables
        $replacements = [
            '{$client_name}' => htmlspecialchars($clientName, ENT_QUOTES),
            '{$kyc_url}' => $systemUrl . '/kyc.php',
            '{$company_domain}' => $systemUrl,
            '{$submission_id}' => $submissionId,
            '{$document_type}' => htmlspecialchars($documentType, ENT_QUOTES),
            '{$approved_date}' => $approvedDate,
            '{$rejection_reason}' => nl2br(htmlspecialchars($rejectionReason, ENT_QUOTES)),
        ];

        foreach ($replacements as $search => $replace) {
            $subject = str_replace($search, $replace, $subject);
            $message = str_replace($search, $replace, $message);
        }

        // Send via CustomCore\Mailer (license-free)
        $mailerFile = dirname(__DIR__, 2) . '/custom_core/Mailer.php';
        $sent = false;
        if (file_exists($mailerFile)) {
            require_once $mailerFile;
            $sent = \CustomCore\Mailer::send((int)$userId, (string)$client->email, (string)$subject, (string)$message, (string)$tplName);
        }

        if ($sent) {
            logActivity("KYC Verification: '{$tplName}' email sent successfully to {$client->email} (Client #{$userId})");
            return true;
        } else {
            logActivity("KYC Verification: Failed to send '{$tplName}' email to Client #{$userId}");
            return false;
        }
    } catch (\Exception $e) {
        logActivity("KYC Verification Email Error (Client #{$userId}): " . $e->getMessage());
        return false;
    }
}

/**
 * Check if client requires KYC and trigger 'KYC Verification Required' email on order
 *
 * @param int $orderId
 */
function kyc_check_and_send_required_email_for_order($orderId)
{
    $orderId = (int)$orderId;
    if (!$orderId) {
        return;
    }

    try {
        $order = Capsule::table('tblorders')->where('id', $orderId)->first();
        if (!$order || !$order->userid) {
            return;
        }

        $userId = (int)$order->userid;

        // 1. Check if client is already KYC approved
        if (Capsule::schema()->hasTable('mod_kyc_submissions')) {
            $isApproved = Capsule::table('mod_kyc_submissions')
                ->where('userid', $userId)
                ->where('status', 'Approved')
                ->exists();

            if ($isApproved) {
                return; // Already verified!
            }
        }

        // 2. Prevent spam: Check if KYC Required email was sent in the last 24 hours
        $recentEmail = Capsule::table('tblemails')
            ->where('userid', $userId)
            ->where('subject', 'like', '%Please Complete Your KYC Verification%')
            ->where('date', '>=', date('Y-m-d H:i:s', strtotime('-24 hours')))
            ->first();

        if ($recentEmail) {
            return; // Recently sent, avoid duplicates
        }

        // 3. Trigger email
        kyc_send_email($userId, 'required');
    } catch (\Exception $e) {
        logActivity("KYC Order Check Hook Error: " . $e->getMessage());
    }
}

// 1. Hook into WHMCS Secondary Navbar (User Dropdown Menu)
add_hook('ClientAreaSecondaryNavbar', 100, function (MenuItem $secondaryNavbar) {
    $accountMenu = $secondaryNavbar->getChild('Account');
    if (!$accountMenu) {
        return;
    }

    $accountDetails = $accountMenu->getChild('Account Details');
    if ($accountDetails) {
        $accountDetails->setOrder(10);
    }

    if (!$accountMenu->getChild('KYC Verification')) {
        $accountMenu->addChild('KYC Verification', [
            'label' => 'KYC Verification',
            'uri' => 'kyc.php',
            'order' => 15,
            'icon' => 'fas fa-id-card',
        ]);
    } else {
        $accountMenu->getChild('KYC Verification')->setOrder(15)->setUri('kyc.php');
    }

    if (!$accountMenu->getChild('User Management')) {
        $accountMenu->addChild('User Management', [
            'label' => 'User Management',
            'uri' => 'index.php?rp=/account/users',
            'order' => 20,
            'icon' => 'fas fa-users-cog',
        ]);
    } else {
        $accountMenu->getChild('User Management')->setOrder(20);
    }

    $contacts = $accountMenu->getChild('Contacts');
    if ($contacts) {
        $contacts->setOrder(30);
    }

    $accountSecurity = $accountMenu->getChild('Account Security');
    if ($accountSecurity) {
        $accountSecurity->setOrder(40);
    }

    if (!$accountMenu->getChild('Email History')) {
        $accountMenu->addChild('Email History', [
            'label' => 'Email History',
            'uri' => 'clientarea.php?action=emails',
            'order' => 50,
            'icon' => 'fas fa-envelope-open-text',
        ]);
    } else {
        $accountMenu->getChild('Email History')->setOrder(50)->setUri('clientarea.php?action=emails');
    }

    $divider1 = $accountMenu->getChild('Divider 1') ?? $accountMenu->getChild('Account Divider');
    if ($divider1) {
        $divider1->setOrder(55);
    }

    $userProfile = $accountMenu->getChild('Your Profile') ?? $accountMenu->getChild('User Profile');
    if ($userProfile) {
        $userProfile->setOrder(60);
    }

    $changePw = $accountMenu->getChild('Change Password');
    if ($changePw) {
        $changePw->setOrder(70);
    }

    $securitySettings = $accountMenu->getChild('Security Settings');
    if ($securitySettings) {
        $securitySettings->setOrder(80);
    }

    $divider2 = $accountMenu->getChild('Divider 2') ?? $accountMenu->getChild('Profile Divider');
    if ($divider2) {
        $divider2->setOrder(85);
    }

    $logout = $accountMenu->getChild('Logout');
    if ($logout) {
        $logout->setOrder(90);
    }
});

// 2. Pass comprehensive KYC status to client area pages & dashboard
add_hook('ClientAreaPage', 1, function ($vars) {
    $kycStats = [
        'total' => 0,
        'pending' => 0,
        'approved' => 0,
        'remaining' => 10,
        'latest_status' => null,
        'admin_notes' => '',
        'latest_id' => 0,
    ];

    if (!empty($vars['clientsdetails']['id'])) {
        $userId = (int)$vars['clientsdetails']['id'];
        try {
            if (Capsule::schema()->hasTable('mod_kyc_submissions')) {
                $total = Capsule::table('mod_kyc_submissions')->where('userid', $userId)->count();
                $pending = Capsule::table('mod_kyc_submissions')->where('userid', $userId)->where('status', 'Pending')->count();
                $approved = Capsule::table('mod_kyc_submissions')->where('userid', $userId)->where('status', 'Approved')->count();
                $latest = Capsule::table('mod_kyc_submissions')->where('userid', $userId)->orderBy('id', 'desc')->first();

                $kycStats['total'] = $total;
                $kycStats['pending'] = $pending;
                $kycStats['approved'] = $approved;
                $kycStats['remaining'] = max(0, 10 - $total);
                $kycStats['latest_status'] = $latest ? $latest->status : null;
                $kycStats['admin_notes'] = $latest ? $latest->admin_notes : '';
                $kycStats['latest_id'] = $latest ? $latest->id : 0;
            }
        } catch (\Exception $e) {
            // Ignore if table not created yet
        }
    }

    return [
        'clientKycStats' => $kycStats,
    ];
});

// 3. Automated trigger: Send KYC Verification Required when new orders (Domain/Hosting) are placed or paid
add_hook('OrderPaid', 1, function ($vars) {
    if (isset($vars['orderId'])) {
        kyc_check_and_send_required_email_for_order($vars['orderId']);
    }
});

add_hook('AfterShoppingCartCheckout', 20, function ($vars) {
    if (isset($vars['OrderID']) && (int)$vars['OrderID'] > 0) {
        kyc_check_and_send_required_email_for_order($vars['OrderID']);
    }
});

add_hook('AcceptOrder', 1, function ($vars) {
    if (isset($vars['orderid'])) {
        kyc_check_and_send_required_email_for_order($vars['orderid']);
    }
});

// 4. Guarantee KYC Verification appears in WHMCS Admin Area "Addons" Menu
add_hook('AdminAreaPage', 1, function ($vars) {
    $addonModules = $vars['addon_modules'] ?? [];
    if (!isset($addonModules['kyc_verification'])) {
        $addonModules['kyc_verification'] = 'KYC Verification';
    }
    return [
        'addon_modules' => $addonModules,
    ];
});

add_hook('AdminAreaFooterOutput', 1, function ($vars) {
    $pendingCount = 0;
    try {
        if (Capsule::schema()->hasTable('mod_kyc_submissions')) {
            $pendingCount = Capsule::table('mod_kyc_submissions')->where('status', 'Pending')->count();
        }
    } catch (\Exception $e) {}

    $badgeHtml = '';
    if ($pendingCount > 0) {
        $badgeHtml = '<span class=\"badge badge-danger\" style=\"background:#ef4444; color:#ffffff; font-size:10px; font-weight:700; padding:2px 6px; border-radius:10px; margin-left:6px;\">' . $pendingCount . '</span>';
    }

    return '
    <script>
    jQuery(document).ready(function($) {
        function injectKycAddonMenu() {
            var menuAddons = $("#Menu-Addons");
            if (menuAddons.length) {
                var ul = menuAddons.siblings("ul");
                if (!ul.length) {
                    ul = menuAddons.closest("li").find("ul");
                }
                if (ul.length && !ul.find("a[href*=\'module=kyc_verification\']").length) {
                    var kycHtml = \'<li><a id="Menu-Addons-KYC-Verification" href="addonmodules.php?module=kyc_verification" style="display:flex; align-items:center; justify-content:space-between; font-weight:600;"><span style="display:inline-flex; align-items:center; gap:6px;"><i class="fas fa-id-card text-success"></i> KYC Verification</span>' . $badgeHtml . '</a></li>\';
                    ul.prepend(kycHtml);
                }
            }
        }
        injectKycAddonMenu();
        setTimeout(injectKycAddonMenu, 300);
        setTimeout(injectKycAddonMenu, 1000);
    });
    </script>
    ';
});
