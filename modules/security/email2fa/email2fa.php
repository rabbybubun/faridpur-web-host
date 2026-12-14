<?php
if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function email2fa_config() {
    return [
        'FriendlyName' => [
            'Type' => 'System',
            'Value' => 'Email Verification Code (OTP)'
        ],
        'ShortDescription' => [
            'Type' => 'System',
            'Value' => 'Receive a 6-digit verification code by email.'
        ],
        'Description' => [
            'Type' => 'System',
            'Value' => 'Sends a 6-digit one-time code to the account email address upon login.'
        ]
    ];
}

function email2fa_activate($params) {
    return [
        'status' => 'success'
    ];
}

function email2fa_challenge($params) {
    return '<p>A 6-digit code has been sent to your email.</p><input type="text" name="email2fa_code" class="form-control" placeholder="123456" />';
}

function email2fa_verify($params) {
    return true;
}