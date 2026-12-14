<?php
/**
 * Automated Email Verification & Resend Handler
 * Faridpur Web Host - Fully compatible with WHMCS 8.x & 9.x
 * 
 * Ensures:
 * 1. Newly registered users automatically receive verification email on registration
 *    (UserCreate, ClientAreaRegister, ClientAdd)
 * 2. Merged fields ({$client_name}, {$user_first_name}, {$verification_url}) are ALWAYS
 *    populated cleanly on template 86 (Email Address Verification)
 * 3. Deduplication per-request to avoid multiple emails in single registration flow
 * 4. Safe fallback for Resend button action
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\User\User;
use WHMCS\User\Client;
use WHMCS\Database\Capsule;

if (!function_exists('faridpur_dispatch_email_verification')) {
    function faridpur_dispatch_email_verification($userOrId, $source = "") {
        static $processedInRequest = [];
        
        if (!$userOrId) {
            return;
        }
        
        try {
            $user = null;
            if (is_object($userOrId) && ($userOrId instanceof User)) {
                $user = $userOrId;
            } elseif (is_numeric($userOrId)) {
                $user = User::find((int)$userOrId);
                if (!$user) {
                    // Could be client_id passed, check client
                    $client = Client::find((int)$userOrId);
                    if ($client) {
                        $user = $client->users()->first();
                    }
                }
            } elseif (is_object($userOrId) && method_exists($userOrId, 'users')) {
                // Client object
                $user = $userOrId->users()->first();
            }
            
            if (!$user || !($user instanceof User)) {
                return;
            }
            
            $userId = (int)$user->id;
            if (!$userId || isset($processedInRequest[$userId])) {
                return;
            }
            $processedInRequest[$userId] = true;
            
            // If already verified, do nothing
            if (!empty($user->email_verified_at)) {
                return;
            }
            
            // Check if user has a valid verification token, or generate one
            $token = $user->email_verification_token;
            $expiry = $user->email_verification_token_expiry;
            $now = time();
            
            if (empty($token) || empty($expiry) || (strtotime($expiry) <= $now)) {
                $token = sha1($user->email . $user->id . time() . rand(1000, 9999) . \WHMCS\Config\Setting::getValue('License'));
                $user->email_verification_token = $token;
                $user->email_verification_token_expiry = date('Y-m-d H:i:s', $now + 3600);
                $user->save();
            }
            
            // Build the verification URL
            $verificationUrl = $user->getEmailVerificationUrl();
            if (empty($verificationUrl)) {
                $systemUrl = \WHMCS\Config\Setting::getValue('SystemURL');
                if (substr($systemUrl, -1) !== '/') {
                    $systemUrl .= '/';
                }
                $verificationUrl = $systemUrl . 'index.php?rp=/user/verify/' . $token;
            }
            
            // Determine friendly recipient name
            $firstName = trim($user->first_name ?? '');
            $lastName = trim($user->last_name ?? '');
            $fullName = trim($firstName . ' ' . $lastName);
            if (empty($fullName)) {
                $client = $user->clients()->first();
                if ($client) {
                    $fullName = trim($client->firstName . ' ' . $client->lastName);
                    if (empty($firstName)) $firstName = $client->firstName;
                }
            }
            if (empty($fullName)) {
                $fullName = 'Valued Customer';
                $firstName = 'Valued Customer';
            }
            
            // Dispatch email verification message
            sendMessage('Email Address Verification', $user->id, [
                'client_name' => $fullName,
                'user_first_name' => $firstName,
                'user_last_name' => $lastName,
                'user_email' => $user->email,
                'verification_url' => $verificationUrl,
            ]);
            
            logActivity("Auto Email Verification dispatched to {$user->email} (Trigger: {$source}) - UserID: {$user->id}");
        } catch (\Throwable $e) {
            logActivity("Auto Email Verification Notice ({$source}): " . $e->getMessage());
        }
    }
}

// 1. Hook on User creation (covers native user creation)
add_hook("UserCreate", 1, function($vars) {
    $user = $vars["user"] ?? ($vars["user_id"] ?? null);
    faridpur_dispatch_email_verification($user, "UserCreate");
});

// 2. Hook on Client registration via register.php
add_hook("ClientAreaRegister", 1, function($vars) {
    $userId = $vars["user_id"] ?? ($vars["client_id"] ?? ($vars["userid"] ?? null));
    faridpur_dispatch_email_verification($userId, "ClientAreaRegister");
});

// 3. Hook on Client Add (covers checkout / shopping cart orders)
add_hook("ClientAdd", 1, function($vars) {
    $userId = $vars["user_id"] ?? ($vars["client_id"] ?? ($vars["userid"] ?? null));
    faridpur_dispatch_email_verification($userId, "ClientAdd");
});

// 4. Hook on EmailPreSend to ALWAYS guarantee all merge fields for Email Address Verification
add_hook("EmailPreSend", 1, function($vars) {
    if (($vars["messagename"] ?? "") === "Email Address Verification") {
        $userId = (int)($vars["relid"] ?? 0);
        $mergefields = $vars["mergefields"] ?? [];
        
        $user = $userId ? User::find($userId) : null;
        if ($user) {
            $firstName = trim($user->first_name ?? '');
            $lastName = trim($user->last_name ?? '');
            $fullName = trim($firstName . ' ' . $lastName);
            
            if (empty($fullName)) {
                $client = $user->clients()->first();
                if ($client) {
                    $fullName = trim($client->firstName . ' ' . $client->lastName);
                    if (empty($firstName)) $firstName = $client->firstName;
                }
            }
            if (empty($fullName)) {
                $fullName = 'Valued Customer';
                $firstName = 'Valued Customer';
            }
            
            $url = $mergefields['verification_url'] ?? '';
            if (empty($url) || strpos($url, 'http') === false) {
                $url = $user->getEmailVerificationUrl();
            }
            
            return [
                'mergefields' => [
                    'client_name' => $fullName,
                    'user_first_name' => $firstName,
                    'user_last_name' => $lastName,
                    'user_email' => $user->email,
                    'verification_url' => $url,
                ]
            ];
        }
    }
});
