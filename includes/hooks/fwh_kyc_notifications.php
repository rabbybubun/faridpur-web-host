<?php
/**
 * Faridpur Web Host - KYC Email Notification Engine
 * Sends automated, beautiful emails for KYC events:
 * 1. KYC Submitted (to client confirming receipt)
 * 2. KYC Approved (to client)
 * 3. KYC Rejected (to client with reason)
 * 
 * Includes strict Duplicate-Prevention Guard to never send double emails.
 */

if (!defined("WHMCS")) {
    // If included standalone or from custom core
}

use WHMCS\Database\Capsule;

if (!function_exists('fwh_send_kyc_email')) {
    function fwh_send_kyc_email(int $userId, string $event, array $data = []): bool
    {
        $userId = (int)$userId;
        if ($userId <= 0) {
            return false;
        }

        try {
            $client = Capsule::table('tblclients')->where('id', $userId)->first();
            if (!$client || empty($client->email)) {
                return false;
            }

            $clientName = trim($client->firstname . ' ' . $client->lastname) ?: 'Valued Client';
            $systemUrl = 'https://faridpurwebhost.com';
            $companyName = 'Faridpur Web Host';

            // Configure event templates
            $subject = '';
            $headline = '';
            $badgeColor = '#10b981';
            $bodyContent = '';

            switch ($event) {
                case 'submitted':
                    $subject = "KYC Verification Documents Received - {$companyName}";
                    $headline = "Documents Received & Under Review";
                    $badgeColor = "#f59e0b";
                    $bodyContent = "<p>Dear {$clientName},</p>
                    <p>We have received your identity verification (KYC) documents. Our compliance team is currently reviewing your submission.</p>
                    <div style='background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin:20px 0;'>
                        <p style='margin:0 0 8px 0;'><strong>Document Type:</strong> " . htmlspecialchars($data['document_type'] ?? 'National ID') . "</p>
                        <p style='margin:0 0 8px 0;'><strong>Document Number:</strong> " . htmlspecialchars($data['document_number'] ?? 'Provided') . "</p>
                        <p style='margin:0;'><strong>Status:</strong> <span style='color:#f59e0b; font-weight:700;'>Pending Verification</span></p>
                    </div>
                    <p>Verification is typically completed within 1 to 4 business hours. You will receive an automated email notification as soon as your account is verified.</p>";
                    break;

                case 'approved':
                    $subject = "Congratulations! Your KYC Verification is Approved - {$companyName}";
                    $headline = "Identity Verification Approved";
                    $badgeColor = "#10b981";
                    $bodyContent = "<p>Dear {$clientName},</p>
                    <p>Great news! Your account identity verification (KYC) has been <strong>successfully verified and approved</strong>.</p>
                    <div style='background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:16px; margin:20px 0;'>
                        <p style='margin:0 0 8px 0; color:#166534;'><strong>Verification Status:</strong> <span style='color:#16a34a; font-weight:800;'>VERIFIED / APPROVED</span></p>
                        <p style='margin:0 0 8px 0;'><strong>Reviewed On:</strong> " . date('d M Y, h:i A') . "</p>
                        <p style='margin:0;'><strong>Services:</strong> High-performance NVMe cloud hosting, domain registrations, and premium support are now fully unlocked for your account.</p>
                    </div>
                    <p>You can access your client portal anytime at <a href='{$systemUrl}/clientarea.php' style='color:#059669; font-weight:700;'>faridpurwebhost.com/clientarea.php</a>.</p>";
                    break;

                case 'rejected':
                case 'denied':
                    $reason = !empty($data['reason']) ? $data['reason'] : (!empty($data['admin_notes']) ? $data['admin_notes'] : 'Document images were blurry, expired, or did not match account details.');
                    $subject = "Action Required: KYC Verification Update - {$companyName}";
                    $headline = "KYC Verification Update";
                    $badgeColor = "#ef4444";
                    $bodyContent = "<p>Dear {$clientName},</p>
                    <p>Our compliance department has reviewed your KYC documents. Unfortunately, we were unable to approve your submission at this time.</p>
                    <div style='background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:16px; margin:20px 0;'>
                        <p style='margin:0 0 8px 0; color:#991b1b;'><strong>Reason for Rejection:</strong></p>
                        <p style='margin:0; font-weight:600; color:#b91c1c;'>" . nl2br(htmlspecialchars($reason)) . "</p>
                    </div>
                    <p><strong>Next Steps:</strong> Please log in to your client area and re-submit clear, valid documents at <a href='{$systemUrl}/clientarea.php?action=kyc' style='color:#059669; font-weight:700;'>Account Verification</a>.</p>";
                    break;

                default:
                    return false;
            }

            // ==============================================================
            // ANTI-DUPLICATE GUARD (Never send duplicate email within 10 min)
            // ==============================================================
            $tenMinsAgo = date('Y-m-d H:i:s', time() - 600);
            $alreadySent = Capsule::table('tblemails')
                ->where('userid', $userId)
                ->where('subject', $subject)
                ->where('date', '>=', $tenMinsAgo)
                ->exists();

            if ($alreadySent) {
                // Duplicate prevented!
                return true;
            }

            // Build full responsive HTML template
            $htmlMessage = '<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; color: #334155;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 40px 15px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background: #0f172a; padding: 28px 32px; text-align: left;">
                            <h2 style="color: #ffffff; margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -0.5px;">' . $companyName . '</h2>
                            <p style="color: #94a3b8; margin: 4px 0 0 0; font-size: 13px;">Cloud Hosting &amp; Domain Infrastructure</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px; line-height: 1.6; font-size: 14.5px;">
                            <div style="display: inline-block; padding: 4px 12px; background: ' . $badgeColor . '15; color: ' . $badgeColor . '; border-radius: 20px; font-size: 12px; font-weight: 800; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px;">
                                ' . $headline . '
                            </div>
                            ' . $bodyContent . '
                            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 28px 0;">
                            <p style="font-size: 12.5px; color: #94a3b8; margin: 0;">If you have any questions, feel free to reply to this email or open a support ticket from your client portal.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background: #f8fafc; padding: 20px 32px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0;">
                            &copy; ' . date('Y') . ' ' . $companyName . '. All rights reserved.<br>
                            Faridpur Sadar, Faridpur - 7800, Bangladesh.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

            // Send via CustomCore\Mailer (license-free)
            $mailerFile = dirname(__DIR__, 2) . '/custom_core/Mailer.php';
            if (file_exists($mailerFile)) {
                require_once $mailerFile;
                return \CustomCore\Mailer::send((int)$userId, (string)$client->email, (string)$subject, (string)$htmlMessage, 'KYC Notification');
            }
            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
