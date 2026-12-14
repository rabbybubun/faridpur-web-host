<?php
/**
 * Email Two-Factor Authentication Hook for WHMCS
 * Faridpur Web Host
 */

if (!defined("WHMCS")) die("Direct access denied");

use Illuminate\Database\Capsule\Manager as Capsule;

// Auto-create mod_email_2fa table if not exists
try {
    if (!Capsule::schema()->hasTable('mod_email_2fa')) {
        Capsule::schema()->create('mod_email_2fa', function ($table) {
            $table->increments('id');
            $table->integer('user_id')->unique();
            $table->tinyInteger('enabled')->default(0);
            $table->string('otp_code', 10)->nullable();
            $table->dateTime('otp_expires_at')->nullable();
            $table->integer('attempts')->default(0);
            $table->timestamps();
        });
    }
} catch (\Throwable $e) {}

// 1. Inject 2FA status into ClientAreaPage for user-security.tpl
add_hook('ClientAreaPage', 1, function($vars) {
    try {
        $auth = new \WHMCS\Authentication\CurrentUser();
        $currentUser = $auth->user();
        if (!$currentUser && !empty($_SESSION['uid'])) {
            $currentUser = \WHMCS\User\User::find($_SESSION['uid']);
        }

        if (!$currentUser) {
            return [];
        }

        $record = Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->first();
        $enabled = ($record && (int)$record->enabled === 1);

        return [
            'email2faEnabled' => $enabled,
            'userEmail' => $currentUser->email,
        ];
    } catch (\Throwable $e) {
        return [];
    }
});

// 2. Redirect legacy clientarea.php?action=security to modern index.php?rp=/user/security
add_hook('ClientAreaPageSecurity', 1, function($vars) {
    header("Location: index.php?rp=/user/security");
    exit;
});

// 3. Intercept Login via UserLogin Hook for 2FA challenge
add_hook('UserLogin', 1, function($vars) {
    $user = $vars['user'] ?? null;
    if (!$user) return;

    // Check if bypass flag is set (after successful 2FA verification in email2fa.php)
    if (!empty($_SESSION['email_2fa_verified'])) {
        unset($_SESSION['email_2fa_verified']);
        return;
    }

    // Check if Email 2FA is enabled for this user
    try {
        $record = Capsule::table('mod_email_2fa')->where('user_id', $user->id)->first();
        if ($record && (int)$record->enabled === 1) {
            // Generate secure 6-digit OTP
            $otp = (string) mt_rand(100000, 999999);
            Capsule::table('mod_email_2fa')->where('user_id', $user->id)->update([
                'otp_code' => $otp,
                'otp_expires_at' => date('Y-m-d H:i:s', time() + 600),
                'attempts' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $fullName = trim($user->first_name . ' ' . $user->last_name);
            if (empty($fullName)) $fullName = $user->email;

            // Send OTP email
            try {
                sendMessage('Two-Factor Email Verification Code', $user->id, [
                    'otp_code' => $otp,
                    'client_name' => $fullName,
                ]);
            } catch (\Throwable $e) {
                logActivity("Email 2FA dispatch error for User #{$user->id}: " . $e->getMessage());
            }

            // Set pending session variables
            $_SESSION['email_2fa_pending_uid'] = $user->id;
            $_SESSION['email_2fa_pending_email'] = $user->email;
            $_SESSION['email_2fa_pending_name'] = $fullName;
            $_SESSION['email_2fa_remember'] = !empty($vars['rememberMe']);
            $_SESSION['email_2fa_sent_at'] = time();

            // Log out active user from session so they cannot access protected pages without 2FA
            try {
                (new \WHMCS\Authentication\AuthManager())->logout();
            } catch (\Throwable $e) {}

            // Unset any remaining user session identifiers
            unset($_SESSION['uid'], $_SESSION['upw']);

            // Redirect to challenge screen
            $systemUrl = rtrim(\WHMCS\Config\Setting::getValue('SystemURL'), '/');
            header("Location: {$systemUrl}/email2fa.php");
            exit;
        }
    } catch (\Throwable $e) {
        logActivity("Email 2FA UserLogin hook exception: " . $e->getMessage());
    }
});
