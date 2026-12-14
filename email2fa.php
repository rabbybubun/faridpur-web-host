<?php
/**
 * Faridpur Web Host - Email Two-Factor Authentication
 * Handles both AJAX configuration (setup/confirm/disable) and login challenge verification
 */

require_once __DIR__ . '/init.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Helper: Get currently logged in user
$auth = new \WHMCS\Authentication\CurrentUser();
$currentUser = $auth->user();
if (!$currentUser && !empty($_SESSION['uid'])) {
    $currentUser = \WHMCS\User\User::find($_SESSION['uid']);
}

// -------------------------------------------------------------
// SECTION 1: AJAX Endpoints for Authenticated Users (Setup/Toggle)
// -------------------------------------------------------------
$action = $_POST['action'] ?? $_GET['action'] ?? $_REQUEST['action'] ?? '';
if (in_array($action, ['send_setup', 'confirm_setup', 'disable'])) {
    header('Content-Type: application/json; charset=utf-8');

    if (!$currentUser) {
        echo json_encode(['success' => false, 'message' => 'Please sign in to configure Two-Factor Authentication.']);
        exit;
    }

    if ($action === 'send_setup') {
        $otp = (string) mt_rand(100000, 999999);
        $record = Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->first();
        if ($record) {
            Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->update([
                'otp_code' => $otp,
                'otp_expires_at' => date('Y-m-d H:i:s', time() + 600),
                'attempts' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            Capsule::table('mod_email_2fa')->insert([
                'user_id' => $currentUser->id,
                'enabled' => 0,
                'otp_code' => $otp,
                'otp_expires_at' => date('Y-m-d H:i:s', time() + 600),
                'attempts' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $fullName = trim($currentUser->first_name . ' ' . $currentUser->last_name);
        if (empty($fullName)) $fullName = $currentUser->email;

        try {
            sendMessage('Two-Factor Email Verification Code', $currentUser->id, [
                'otp_code' => $otp,
                'client_name' => $fullName,
            ]);
            echo json_encode([
                'success' => true,
                'message' => 'A 6-digit verification code has been dispatched to ' . htmlspecialchars($currentUser->email) . '.'
            ]);
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to dispatch verification email: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    if ($action === 'confirm_setup') {
        $code = preg_replace('/[^0-9]/', '', $_POST['otp_code'] ?? '');
        if (strlen($code) !== 6) {
            echo json_encode(['success' => false, 'message' => 'Please enter the complete 6-digit verification code.']);
            exit;
        }

        $record = Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->first();
        if (!$record || empty($record->otp_code)) {
            echo json_encode(['success' => false, 'message' => 'No active verification code was found. Please click "Resend" to get a new code.']);
            exit;
        }

        if (strtotime($record->otp_expires_at) < time()) {
            echo json_encode(['success' => false, 'message' => 'Verification code has expired. Please click "Resend" to get a new code.']);
            exit;
        }

        if ($record->attempts >= 5) {
            echo json_encode(['success' => false, 'message' => 'Too many failed attempts. Please click "Resend" to get a new code.']);
            exit;
        }

        if ($record->otp_code !== $code) {
            Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->increment('attempts');
            $remaining = 4 - $record->attempts;
            echo json_encode([
                'success' => false,
                'message' => 'Incorrect verification code. ' . max(0, $remaining) . ' attempts remaining.'
            ]);
            exit;
        }

        // Successfully verified - activate 2FA
        Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->update([
            'enabled' => 1,
            'otp_code' => null,
            'otp_expires_at' => null,
            'attempts' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        logActivity("User #{$currentUser->id} ({$currentUser->email}) enabled Email Two-Factor Authentication");

        echo json_encode([
            'success' => true,
            'message' => 'Email Two-Factor Authentication is now enabled successfully!'
        ]);
        exit;
    }

    if ($action === 'disable') {
        Capsule::table('mod_email_2fa')->where('user_id', $currentUser->id)->update([
            'enabled' => 0,
            'otp_code' => null,
            'otp_expires_at' => null,
            'attempts' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        logActivity("User #{$currentUser->id} ({$currentUser->email}) disabled Email Two-Factor Authentication");

        echo json_encode([
            'success' => true,
            'message' => 'Email Two-Factor Authentication has been disabled.'
        ]);
        exit;
    }
}

// -------------------------------------------------------------
// SECTION 2: Login Challenge for Pending 2FA Users
// -------------------------------------------------------------
if (empty($_SESSION['email_2fa_pending_uid'])) {
    if ($currentUser) {
        header("Location: index.php?rp=/user/security");
        exit;
    }
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION['email_2fa_pending_uid'];
$user = WHMCS\User\User::find($userId);

if (!$user) {
    unset($_SESSION['email_2fa_pending_uid']);
    header("Location: login.php");
    exit;
}

$record = Capsule::table('mod_email_2fa')->where('user_id', $userId)->first();
if (!$record || (int)$record->enabled !== 1) {
    // If not enabled, bypass and log in
    $_SESSION['email_2fa_verified'] = true;
    $authManager = new WHMCS\Authentication\AuthManager();
    $authManager->login($user);
    unset($_SESSION['email_2fa_pending_uid'], $_SESSION['email_2fa_pending_email'], $_SESSION['email_2fa_pending_name']);
    header("Location: clientarea.php");
    exit;
}

$error = '';
$success = '';

// Handle Cancel Action
if (isset($_GET['action']) && $_GET['action'] === 'cancel') {
    unset(
        $_SESSION['email_2fa_pending_uid'],
        $_SESSION['email_2fa_pending_email'],
        $_SESSION['email_2fa_pending_name'],
        $_SESSION['email_2fa_remember'],
        $_SESSION['email_2fa_sent_at']
    );
    header("Location: login.php");
    exit;
}

// Handle Resend Action
if (isset($_GET['action']) && $_GET['action'] === 'resend') {
    $lastSent = $_SESSION['email_2fa_sent_at'] ?? 0;
    if (time() - $lastSent < 30) {
        $remaining = 30 - (time() - $lastSent);
        $error = "Please wait {$remaining} seconds before requesting a new code.";
    } else {
        $newOtp = (string) mt_rand(100000, 999999);
        Capsule::table('mod_email_2fa')->where('user_id', $userId)->update([
            'otp_code' => $newOtp,
            'otp_expires_at' => date('Y-m-d H:i:s', time() + 600),
            'attempts' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $fullName = trim($user->first_name . ' ' . $user->last_name);
        if (empty($fullName)) $fullName = $user->email;

        try {
            sendMessage('Two-Factor Email Verification Code', $user->id, [
                'otp_code' => $newOtp,
                'client_name' => $fullName,
            ]);
            $_SESSION['email_2fa_sent_at'] = time();
            $success = "A fresh 6-digit verification code has been dispatched to your email.";
        } catch (\Throwable $e) {
            $error = "Failed to resend code: " . $e->getMessage();
        }
    }
}

// Handle Code Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['otp_code'])) {
    $submittedCode = preg_replace('/[^0-9]/', '', $_POST['otp_code']);

    if (empty($submittedCode) || strlen($submittedCode) !== 6) {
        $error = "Please enter the complete 6-digit verification code.";
    } elseif ($record->attempts >= 5) {
        $error = "Too many incorrect attempts. Please click 'Resend Code' below to receive a new code.";
    } elseif (empty($record->otp_code) || strtotime($record->otp_expires_at) < time()) {
        $error = "Your verification code has expired. Please click 'Resend Code' to receive a new one.";
    } elseif ($record->otp_code !== $submittedCode) {
        Capsule::table('mod_email_2fa')->where('user_id', $userId)->increment('attempts');
        $remainingAttempts = 4 - $record->attempts;
        if ($remainingAttempts > 0) {
            $error = "Incorrect verification code. Please check your email and try again ({$remainingAttempts} attempts remaining).";
        } else {
            $error = "Incorrect code. Maximum attempts reached. Please click 'Resend Code' to get a new code.";
        }
    } else {
        // Verification Successful!
        Capsule::table('mod_email_2fa')->where('user_id', $userId)->update([
            'otp_code' => null,
            'otp_expires_at' => null,
            'attempts' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['email_2fa_verified'] = true;

        $authManager = new WHMCS\Authentication\AuthManager();
        $authManager->login($user);

        if (!empty($_SESSION['email_2fa_remember'])) {
            try {
                $authManager->setRememberCookie();
            } catch (\Throwable $e) {}
        }

        unset(
            $_SESSION['email_2fa_pending_uid'],
            $_SESSION['email_2fa_pending_email'],
            $_SESSION['email_2fa_pending_name'],
            $_SESSION['email_2fa_remember'],
            $_SESSION['email_2fa_sent_at']
        );

        logActivity("User #{$user->id} ({$user->email}) passed Email Two-Factor Authentication");

        header("Location: clientarea.php");
        exit;
    }
}

// Helper: Mask email
function maskEmailAddress($email) {
    $parts = explode('@', $email);
    if (count($parts) !== 2) return $email;
    $name = $parts[0];
    $domain = $parts[1];
    $len = strlen($name);
    if ($len <= 2) {
        $maskedName = substr($name, 0, 1) . '*';
    } else {
        $maskedName = substr($name, 0, 2) . str_repeat('*', min(6, $len - 2)) . substr($name, -1);
    }
    return $maskedName . '@' . $domain;
}

$maskedEmail = maskEmailAddress($user->email);
$companyName = \WHMCS\Config\Setting::getValue('CompanyName') ?: 'Faridpur Web Host';
$systemUrl = rtrim(\WHMCS\Config\Setting::getValue('SystemURL'), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Two-Step Verification - <?php echo htmlspecialchars($companyName); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --primary-light: #ecfdf5;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            background-image: 
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.08) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(14, 165, 233, 0.08) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--text-dark);
        }
        .container {
            width: 100%;
            max-width: 480px;
        }
        .logo-wrap {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo-wrap img {
            max-height: 48px;
            max-width: 230px;
            height: auto;
        }
        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02), 0 0 0 1px rgba(0, 0, 0, 0.03);
            padding: 36px 32px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #06b6d4);
        }
        .icon-badge {
            width: 64px;
            height: 64px;
            background: var(--primary-light);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 26px;
            margin-bottom: 20px;
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0.1);
        }
        h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .subtitle {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 24px;
        }
        .email-highlight {
            font-weight: 700;
            color: var(--text-dark);
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 4px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
        }
        .alert-success {
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #166534;
        }
        .otp-group {
            margin-bottom: 24px;
        }
        .otp-input {
            width: 100%;
            font-family: 'JetBrains Mono', monospace;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 12px;
            text-align: center;
            padding: 14px 10px;
            border: 2px solid var(--border);
            border-radius: 12px;
            outline: none;
            transition: all 0.2s ease;
            background: #fcfcfd;
            color: var(--text-dark);
        }
        .otp-input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }
        .btn-submit:active {
            transform: translateY(0);
        }
        .footer-actions {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 13.5px;
        }
        .resend-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.15s;
        }
        .resend-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        .resend-link.disabled {
            color: var(--text-muted);
            pointer-events: none;
            text-decoration: none;
        }
        .cancel-link {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.15s;
        }
        .cancel-link:hover {
            color: var(--text-dark);
        }
        .help-text {
            margin-top: 14px;
            font-size: 12.5px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo-wrap">
        <a href="<?php echo htmlspecialchars($systemUrl); ?>/index.php">
            <img src="<?php echo htmlspecialchars($systemUrl); ?>/templates/faridpur-fastycloud/img/logo.svg" alt="<?php echo htmlspecialchars($companyName); ?>" onerror="this.src='<?php echo htmlspecialchars($systemUrl); ?>/assets/img/logo.png';" />
        </a>
    </div>

    <div class="card">
        <div class="icon-badge">
            <i class="fas fa-shield-halved"></i>
        </div>

        <h1>Two-Step Verification</h1>
        <p class="subtitle">
            Enter the 6-digit verification code sent to your registered email address:<br>
            <span class="email-highlight"><?php echo htmlspecialchars($maskedEmail); ?></span>
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle" style="font-size:16px;"></i>
                <div><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="font-size:16px;"></i>
                <div><?php echo htmlspecialchars($success); ?></div>
            </div>
        <?php endif; ?>

        <form method="post" action="email2fa.php" id="otpForm">
            <div class="otp-group">
                <input type="text" name="otp_code" id="otpCode" class="otp-input"
                       maxlength="6" inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code"
                       placeholder="••••••" autofocus required>
            </div>

            <button type="submit" class="btn-submit" id="btnSubmit">
                <i class="fas fa-unlock"></i> Verify & Sign In
            </button>
        </form>

        <div class="footer-actions">
            <div>
                <span style="color:var(--text-muted);">Didn't receive the email?</span>
                <a href="email2fa.php?action=resend" class="resend-link" id="resendLink">Resend Code</a>
                <span id="countdownText" style="color:var(--text-muted); font-size:12.5px; display:none;"></span>
            </div>
            <div>
                <a href="email2fa.php?action=cancel" class="cancel-link">
                    <i class="fas fa-arrow-left" style="font-size:11px;"></i> Cancel & Return to Login
                </a>
            </div>
        </div>

        <div class="help-text">
            <i class="far fa-clock"></i> Code expires in 10 minutes. Check your Spam folder if needed.
        </div>
    </div>
</div>

<script>
    const otpInput = document.getElementById('otpCode');
    const otpForm = document.getElementById('otpForm');
    const resendLink = document.getElementById('resendLink');
    const countdownText = document.getElementById('countdownText');

    otpInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 6) {
            setTimeout(() => otpForm.submit(), 150);
        }
    });

    otpInput.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text');
        const digits = text.replace(/[^0-9]/g, '').slice(0, 6);
        this.value = digits;
        if (digits.length === 6) {
            setTimeout(() => otpForm.submit(), 150);
        }
    });

    let countdown = 30;
    <?php if (isset($_GET['action']) && $_GET['action'] === 'resend'): ?>
    startCooldown();
    <?php endif; ?>

    function startCooldown() {
        resendLink.classList.add('disabled');
        resendLink.style.display = 'none';
        countdownText.style.display = 'inline';
        countdownText.textContent = `(Wait ${countdown}s to resend)`;

        const timer = setInterval(() => {
            countdown--;
            if (countdown <= 0) {
                clearInterval(timer);
                resendLink.classList.remove('disabled');
                resendLink.style.display = 'inline';
                countdownText.style.display = 'none';
                countdown = 30;
            } else {
                countdownText.textContent = `(Wait ${countdown}s to resend)`;
            }
        }, 1000);
    }
</script>

</body>
</html>
