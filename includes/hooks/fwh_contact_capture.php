<?php
/**
 * Faridpur Web Host - Contact Form Capture Hook
 * Saves all contact.php submissions into fwh_contact_messages for Admin review
 */
if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

add_hook('ClientAreaPageContact', 1, function ($vars) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'send') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name !== '' && $email !== '' && $message !== '') {
            try {
                Capsule::statement("
                    CREATE TABLE IF NOT EXISTS `fwh_contact_messages` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `name` VARCHAR(255) NOT NULL,
                        `email` VARCHAR(255) NOT NULL,
                        `subject` VARCHAR(500) NOT NULL DEFAULT '',
                        `message` TEXT NOT NULL,
                        `ip_address` VARCHAR(64) NOT NULL DEFAULT '',
                        `status` VARCHAR(32) NOT NULL DEFAULT 'New',
                        `admin_reply` TEXT NULL,
                        `replied_at` DATETIME NULL,
                        `created_at` DATETIME NOT NULL
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");

                $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? ($_SERVER['REMOTE_ADDR'] ?? '');
                Capsule::table('fwh_contact_messages')->insert([
                    'name' => $name,
                    'email' => $email,
                    'subject' => $subject,
                    'message' => $message,
                    'ip_address' => substr((string)$ip, 0, 64),
                    'status' => 'New',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (\Throwable $e) {
                // Silent so contact.php continues normally
            }
        }
    }
});
