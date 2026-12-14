<?php
/**
 * Faridpur Web Host - Enterprise Email & Notification Engine
 * Sends styled HTML emails, merges WHMCS templates, and logs to tblemails
 */

namespace CustomCore;

use PDO;

class Mailer
{
    private static function getDb(): PDO
    {
        return Database::connect();
    }

    /**
     * Send an email using an existing WHMCS template name or raw message
     */
    public static function send(int $userId, string $toEmail, string $subject, string $bodyHtml, ?string $templateName = null): bool
    {
        $db = self::getDb();

        // 1. Fetch system config for mail headers/footers
        $cfgRows = $db->query("SELECT setting, value FROM tblconfiguration WHERE setting IN ('SystemEmailsFromName', 'SystemEmailsFromEmail', 'EmailGlobalHeader', 'EmailGlobalFooter', 'EmailCSS', 'CompanyName', 'Domain')")->fetchAll(PDO::FETCH_KEY_PAIR);

        $fromName = $cfgRows['SystemEmailsFromName'] ?? 'Faridpur Web Host';
        $fromEmail = $cfgRows['SystemEmailsFromEmail'] ?? 'noreply@faridpurwebhost.com';
        $companyName = $cfgRows['CompanyName'] ?? 'Faridpur Web Host';
        $companyDomain = $cfgRows['Domain'] ?? 'https://faridpurwebhost.com';
        $globalHeader = $cfgRows['EmailGlobalHeader'] ?? '';
        $globalFooter = $cfgRows['EmailGlobalFooter'] ?? '';
        $css = $cfgRows['EmailCSS'] ?? '';

        // Inject CSS and variables into global header & footer
        $globalHeader = str_replace('[EmailCSS]', $css, $globalHeader);
        $globalHeader = str_replace(['{$company_name}', '{$company_domain}', '{$charset}', '{$whmcs_url}'], [$companyName, $companyDomain, 'UTF-8', $companyDomain . '/'], $globalHeader);
        $globalFooter = str_replace(['{$company_name}', '{$company_domain}', '{$whmcs_url}'], [$companyName, $companyDomain, $companyDomain . '/'], $globalFooter);

        // Assemble full HTML email
        if (strpos($bodyHtml, '<html') === false) {
            $fullHtml = $globalHeader . $bodyHtml . $globalFooter;
        } else {
            $fullHtml = $bodyHtml;
        }

        // Email Headers
        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=UTF-8';
        $headers[] = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$fromEmail}>";
        $headers[] = "Reply-To: {$fromEmail}";
        $headers[] = 'X-Mailer: FWH-MailEngine/3.0';

        $headerStr = implode("\r\n", $headers);
        $encodedSubject = "=?UTF-8?B?" . base64_encode($subject) . "?=";

        // 2. Deliver mail
        $sent = @mail($toEmail, $encodedSubject, $fullHtml, $headerStr);

        // 3. Log into tblemails for Client Email History
        if ($userId > 0) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO tblemails (userid, subject, message, date, `to`, created_at, updated_at)
                    VALUES (?, ?, ?, NOW(), ?, NOW(), NOW())
                ");
                $stmt->execute([$userId, $subject, $fullHtml, $toEmail]);
            } catch (\Exception $e) {
                // Ignore DB logging errors if any
            }
        }

        return $sent;
    }

    /**
     * Send email using a WHMCS template from tblemailtemplates
     */
    public static function sendTemplate(string $templateName, int $userId, array $vars = []): bool
    {
        $db = self::getDb();

        // Fetch client details
        $client = $db->query("SELECT id, firstname, lastname, email, companyname FROM tblclients WHERE id = {$userId} LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if (!$client) {
            return false;
        }

        // Fetch email template
        $stmt = $db->prepare("SELECT subject, message, disabled FROM tblemailtemplates WHERE name = ? AND disabled = 0 LIMIT 1");
        $stmt->execute([$templateName]);
        $tpl = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$tpl) {
            return false;
        }

        $subject = $tpl['subject'];
        $message = $tpl['message'];

        // Merge standard variables
        $clientName = trim($client['firstname'] . ' ' . $client['lastname']);
        $defaultVars = [
            'client_name'       => $clientName,
            'client_first_name' => $client['firstname'],
            'client_last_name'  => $client['lastname'],
            'client_email'      => $client['email'],
            'client_company'    => $client['companyname'] ?: $clientName,
            'company_name'      => 'Faridpur Web Host',
            'company_domain'    => 'https://faridpurwebhost.com',
            'whmcs_url'         => 'https://faridpurwebhost.com/',
        ];

        $mergedVars = array_merge($defaultVars, $vars);

        foreach ($mergedVars as $k => $v) {
            $subject = str_replace('{$' . $k . '}', (string)$v, $subject);
            $message = str_replace('{$' . $k . '}', (string)$v, $message);
        }

        return self::send($userId, $client['email'], $subject, $message, $templateName);
    }

    /**
     * Send 2FA Verification Code Email
     */
    public static function send2FACode(int $userId, string $toEmail, string $otpCode): bool
    {
        $subject = "{$otpCode} is your Two-Factor Security Code - Faridpur Web Host";
        $body = "
            <h2 style='color:#0f172a; margin-top:0;'>Two-Factor Authentication Security Code</h2>
            <p>You recently requested a security verification code to access or configure your Faridpur Web Host account.</p>
            <div style='background:#f8fafc; border:2px dashed #00b074; border-radius:10px; padding:20px; text-align:center; margin:24px 0;'>
                <div style='font-size:12px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;'>Your 6-Digit Verification Code</div>
                <div style='font-size:32px; font-weight:900; color:#00b074; letter-spacing:6px; font-family:monospace;'>{$otpCode}</div>
                <div style='font-size:12px; color:#94a3b8; margin-top:8px;'>This code is valid for 10 minutes. Do not share this code with anyone.</div>
            </div>
            <p style='color:#64748b; font-size:13px;'>If you did not initiate this request, please change your password immediately or contact our support team.</p>
        ";
        return self::send($userId, $toEmail, $subject, $body, 'Two-Factor Email Verification Code');
    }
}
