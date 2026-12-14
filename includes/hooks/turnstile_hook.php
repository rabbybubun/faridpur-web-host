<?php
/**
 * Cloudflare Turnstile Integration for WHMCS
 * Site Key: 0x4AAAAAAE9cXnpshDCrJINL
 * Secret Key: loaded from custom_core/turnstile_secret.php
 * Complies with Cloudflare Turnstile Canonical Siteverify Specification
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

define('TURNSTILE_SITE_KEY', '0x4AAAAAAE9cXnpshDCrJINL');
$__tsFile = dirname(__DIR__, 2) . '/custom_core/turnstile_secret.php';
define('TURNSTILE_SECRET_KEY', file_exists($__tsFile) ? (require $__tsFile) : (getenv('TURNSTILE_SECRET_KEY') ?: ''));
define('TURNSTILE_VERIFY_URL', 'https://challenges.cloudflare.com/turnstile/v0/siteverify');

/**
 * Verify Turnstile token against Cloudflare's siteverify endpoint
 */
function verifyTurnstileResponse($token = null) {
    // If logged-in client or admin, bypass
    if (!empty($_SESSION['uid']) || !empty($_SESSION['adminid'])) {
        return true;
    }

    // Bypass for Google / Social OAuth callbacks or authentications
    if (!empty($_REQUEST['authprovider']) || !empty($_POST['oauth_state']) || !empty($_SESSION['oauth_state']) || !empty($_POST['g-signin']) || !empty($_POST['credential'])) {
        return true;
    }

    if (!$token) {
        $token = $_POST['cf-turnstile-response'] ?? $_POST['g-recaptcha-response'] ?? '';
    }

    if (empty($token)) {
        return false;
    }

    if (strlen($token) > 2048) {
        return false;
    }

    // Determine client IP
    $clientIp = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $clientIp = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }

    $postData = [
        'secret' => TURNSTILE_SECRET_KEY,
        'response' => $token,
        'remoteip' => $clientIp
    ];

    $ch = curl_init(TURNSTILE_VERIFY_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        // Fallback: If Cloudflare service is unreachable, avoid locking out users
        return true;
    }

    $result = json_decode($response, true);
    if (!is_array($result) || empty($result['success'])) {
        return false;
    }

    // Hostname check
    $allowedHostnames = ['faridpurwebhost.com', 'www.faridpurwebhost.com'];
    if (!empty($result['hostname']) && !in_array(strtolower($result['hostname']), $allowedHostnames, true)) {
        if ($result['hostname'] !== 'localhost' && $result['hostname'] !== '127.0.0.1') {
            return false;
        }
    }

    return true;
}

/**
 * Hook: Inject Cloudflare Turnstile script in ClientAreaHeadOutput
 */
add_hook('ClientAreaHeadOutput', 1, function($vars) {
    $script = '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>' . "\n";
    $css = '<style>
    .cf-turnstile-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 16px 0 20px;
        min-height: 65px;
        width: 100%;
    }
    .cf-turnstile-wrap .cf-turnstile {
        margin: 0 auto;
    }
    /* Hide legacy WHMCS default captcha image box */
    #default-captcha-domainchecker,
    .captchaimage,
    #inputCaptchaImage,
    #inputCaptcha,
    .default-captcha {
        display: none !important;
    }
    </style>' . "\n";
    return $script . $css;
});

/**
 * Hook: Auto-inject Turnstile widget container into all registration, cart, transfer, and ticket forms
 */
add_hook('ClientAreaFooterOutput', 1, function($vars) {
    $siteKey = TURNSTILE_SITE_KEY;
    $output = <<<HTML
<script>
document.addEventListener("DOMContentLoaded", function() {
    function injectTurnstile(formSelector, buttonSelector, actionName) {
        var form = document.querySelector(formSelector);
        if (!form) return;
        if (form.querySelector(".cf-turnstile")) return;

        var btn = form.querySelector(buttonSelector);
        if (!btn) return;

        var wrap = document.createElement("div");
        wrap.className = "cf-turnstile-wrap";
        var widget = document.createElement("div");
        widget.className = "cf-turnstile";
        widget.setAttribute("data-sitekey", "{$siteKey}");
        widget.setAttribute("data-theme", "light");
        widget.setAttribute("data-action", actionName);
        wrap.appendChild(widget);

        btn.parentNode.insertBefore(wrap, btn);
    }

    // 1. Registration form
    injectTurnstile("form#frmRegister, form[action*='register.php']", "button[type='submit'], input[type='submit']", "register");

    // 2. Checkout order form (cart.php?a=checkout)
    injectTurnstile("form#orderfrm, form[action*='cart.php?a=checkout']", "#btnCompleteOrder, button[type='submit'], input[type='submit']", "checkout");

    // 3. Domain transfer form
    injectTurnstile("form#frmDomainTransfer, form[action*='addDomainTransfer']", "#btnTransferDomain, button[type='submit']", "transfer");

    // 4. Contact form
    injectTurnstile("form[action*='contact.php']", "button[type='submit'], input[type='submit']", "contact");

    // 5. Support ticket form
    injectTurnstile("form#submitticket, form[action*='submitticket.php']", "#openTicketSubmit, button[type='submit'], input[type='submit']", "ticket");

    // 6. Password reset form
    injectTurnstile("form[action*='pwreset.php']", "button[type='submit'], input[type='submit']", "pwreset");
    // Remove hidden legacy WHMCS #inputCaptcha so checkout AJAX login never blocks on empty hidden captcha
    var legacyCap = document.getElementById('inputCaptcha');
    if (legacyCap) { legacyCap.remove(); }
});
</script>
HTML;
    return $output;
});

/**
 * Hook: Ensure WHMCS legacy captcha session does not trigger false positives
 */
add_hook('ClientAreaPageRegister', 1, function($vars) {
    if (isset($_SESSION['captchaValue'])) {
        unset($_SESSION['captchaValue']);
    }
});

add_hook('ClientAreaPageCart', 1, function($vars) {
    if (isset($_SESSION['captchaValue'])) {
        unset($_SESSION['captchaValue']);
    }
});

/**
 * Hook: Validate Registration & Checkout Signup
 */
add_hook('ClientDetailsValidation', 1, function($vars) {
    if (!empty($_POST)) {
        // If logged in or logging in as existing customer via checkout AJAX, bypass Turnstile
        if (!empty($_SESSION['uid']) || !empty($_POST['loginemail']) || !empty($_POST['username']) || !empty($_POST['ajax']) || ($_POST['custtype'] ?? '') === 'existing') {
            return [];
        }
        if (!verifyTurnstileResponse()) {
            return [
                'Cloudflare Security' => 'Please complete the Cloudflare Turnstile security verification to proceed.'
            ];
        }
    }
    return [];
});

/**
 * Hook: Validate Contact Form
 */
add_hook('ContactFormValidation', 1, function($vars) {
    if (!empty($_POST)) {
        if (!verifyTurnstileResponse()) {
            return 'Please complete the Cloudflare Turnstile security verification to proceed.';
        }
    }
});

/**
 * Hook: Validate Support Ticket Submission
 */
add_hook('TicketOpenValidation', 1, function($vars) {
    if (!empty($_POST)) {
        if (!verifyTurnstileResponse()) {
            return [
                'Please complete the Cloudflare Turnstile security verification before submitting your ticket.'
            ];
        }
    }
    return [];
});
