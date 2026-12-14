<?php
/**
 * Faridpur Web Host - Modern Client Login (PutulHost / Fastycloud Theme Style)
 * Zero-license, native Bcrypt authentication
 */

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';

use CustomCore\Auth;

Auth::initSession();

if (Auth::isUserLoggedIn()) {
    header("Location: /clientarea.php");
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['google_credential'])) {
        $res = Auth::loginWithGoogleToken($_POST['google_credential']);
        if ($res['success']) {
            $redirect = !empty($_GET['redirect']) ? $_GET['redirect'] : '/clientarea.php';
            header("Location: " . $redirect);
            exit;
        } else {
            $error = $res['message'];
        }
    } else {
        $email = trim($_POST['username'] ?? $_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $res = Auth::loginUser($email, $password);
        if ($res['success']) {
            $redirect = !empty($_GET['redirect']) ? $_GET['redirect'] : '/clientarea.php';
            header("Location: " . $redirect);
            exit;
        } else {
            $error = $res['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Client Login - Faridpur Web Host</title>
    <link rel="shortcut icon" href="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #065f46;
            --primary-dark: #064e3b;
            --primary-light: #047857;
            --accent: #a3e635;
            --blue: #0090e0;
            --blue-dark: #0055cc;
            --white: #ffffff;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-600: #475569;
            --slate-800: #1e293b;
            --dark: #0f172a;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--slate-100);
            min-height: 100vh;
            display: flex;
        }

        .lp-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: var(--slate-100);
        }

        .lp-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* LEFT SIDE */
        .lp-left {
            flex: 0 0 45%;
            background: linear-gradient(155deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
            color: #fff;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .lp-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(16,185,129,.18), transparent),
                       radial-gradient(ellipse 60% 50% at 80% 80%, rgba(163,230,53,.14), transparent);
            pointer-events: none;
        }

        .lp-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 38px 38px;
            pointer-events: none;
        }

        .lp-brand {
            position: relative;
            z-index: 2;
        }
        .lp-brand img {
            max-height: 48px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .lp-hero {
            position: relative;
            z-index: 2;
            margin: auto 0;
        }
        .lp-tag {
            font-size: 11px;
            font-weight: 700;
            color: rgba(163,230,53,.9);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
            display: block;
        }
        .lp-hero h2 {
            font-size: 30px;
            font-weight: 900;
            line-height: 1.25;
            margin: 0 0 14px;
            color: #fff;
        }
        .lp-hero h2 span { color: #a3e635; }
        .lp-hero > p {
            font-size: 14.5px;
            color: rgba(255,255,255,.75);
            margin: 0 0 28px;
            line-height: 1.65;
        }

        .lp-feature {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
            padding: 4px 0;
            transition: transform .2s;
        }
        .lp-feature:hover { transform: translateX(4px); }
        .lp-feature-ic {
            width: 42px; height: 42px;
            border-radius: 11px;
            background: linear-gradient(135deg, rgba(56,189,248,.22), rgba(56,189,248,.07));
            border: 1px solid rgba(56,189,248,.22);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
            color: #7dd3fc;
        }
        .lp-feature-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            display: block;
            line-height: 1.3;
        }
        .lp-feature-sub {
            font-size: 12px;
            color: rgba(255,255,255,.6);
            display: block;
            margin-top: 2px;
        }

        .lp-footer-text {
            position: relative;
            z-index: 2;
            font-size: 12px;
            color: rgba(255,255,255,.5);
        }

        /* RIGHT SIDE */
        .lp-right {
            flex: 1;
            padding: 40px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--slate-100);
            overflow-y: auto;
        }

        .lp-card {
            width: 100%;
            max-width: 440px;
            background: var(--white);
            border-radius: 20px;
            padding: 38px 36px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,.04), 0 20px 40px -8px rgba(0,0,0,.08);
            border: 1px solid var(--slate-200);
        }

        .lp-card-header {
            margin-bottom: 26px;
        }
        .lp-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-600);
            text-decoration: none;
            margin-bottom: 16px;
            transition: color .2s;
        }
        .lp-back-btn:hover { color: var(--primary); }

        .lp-card-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }
        .lp-card-header p {
            font-size: 14px;
            color: var(--slate-600);
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-800);
            margin-bottom: 7px;
        }

        .lp-pw-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 7px;
        }
        .lp-pw-header label { margin-bottom: 0; }
        .lp-forgot-link {
            font-size: 12.5px;
            font-weight: 600;
            color: #059669;
            text-decoration: none;
        }
        .lp-forgot-link:hover { text-decoration: underline; }

        .lp-input-wrap {
            position: relative;
        }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            font-size: 14px;
            color: var(--slate-800);
            background: #fff;
            border: 1.5px solid var(--slate-200);
            border-radius: 10px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            font-family: inherit;
        }
        .form-control:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5,150,105,.12);
        }

        .lp-eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--slate-400);
            cursor: pointer;
            padding: 4px;
            font-size: 14px;
        }
        .lp-eye-btn:hover { color: var(--slate-600); }

        .lp-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--slate-600);
            margin-bottom: 22px;
            cursor: pointer;
        }

        .lp-btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #059669, #047857);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 4px 14px rgba(5,150,105,.3);
        }
        .lp-btn-submit:hover {
            opacity: .95;
            transform: translateY(-1px);
        }

        .lp-card-footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--slate-200);
            text-align: center;
            font-size: 13.5px;
            color: var(--slate-600);
        }

        .lp-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 900px) {
            .lp-left { display: none; }
            .lp-card { box-shadow: none; border: none; background: transparent; padding: 10px; }
            body, .lp-right { background: #fff; }
        }
    </style>
</head>
<body>

<div class="lp-wrapper">
    <div class="lp-container">

        <!-- LEFT HERO -->
        <div class="lp-left">
            <div class="lp-brand">
                <a href="/">
                    <img src="/templates/faridpur-fastycloud/img/uploads/logo_white_1789371176.png" alt="Faridpur Web Host" onerror="this.src='/templates/faridpur-fastycloud/img/logo-white.svg';">
                </a>
            </div>

            <div class="lp-hero">
                <span class="lp-tag">Cloud Infrastructure</span>
                <h2>Ultra-Fast NVMe SSD<br>Web Hosting <span>in Bangladesh</span></h2>
                <p>Manage your domains, NVMe cloud services, cPanel accounts and billing with ease.</p>

                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-bolt"></i></div>
                    <div>
                        <span class="lp-feature-title">Pure NVMe Storage</span>
                        <span class="lp-feature-sub">Up to 20x faster data read/write speeds</span>
                    </div>
                </div>

                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <span class="lp-feature-title">99.9% Uptime Guarantee</span>
                        <span class="lp-feature-sub">Enterprise grade redundancy &amp; DDoS shielding</span>
                    </div>
                </div>

                <div class="lp-feature">
                    <div class="lp-feature-ic"><i class="fas fa-headset"></i></div>
                    <div>
                        <span class="lp-feature-title">24/7 Expert Support</span>
                        <span class="lp-feature-sub">Dedicated Bangla &amp; English support engineers</span>
                    </div>
                </div>
            </div>

            <div class="lp-footer-text">
                &copy; <?= date('Y') ?> Faridpur Web Host. All Rights Reserved.
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="lp-right">
            <div class="lp-card">
                <div class="lp-card-header">
                    <a href="/" class="lp-back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Homepage
                    </a>
                    <h1>Welcome Back!</h1>
                    <p>Sign in to access your client dashboard, cPanel &amp; billing.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="lp-alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['loggedout'])): ?>
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 14px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-check-circle"></i>
                        <div>You have been logged out successfully.</div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="lpEmail">Email Address</label>
                        <div class="lp-input-wrap">
                            <input type="email" name="username" id="lpEmail" class="form-control"
                                   placeholder="name@example.com" value="<?= htmlspecialchars($email) ?>" autofocus required autocomplete="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="lp-pw-header">
                            <label for="lpPassword">Password</label>
                            <a href="/pwreset.php" class="lp-forgot-link">Forgot Password?</a>
                        </div>
                        <div class="lp-input-wrap">
                            <input type="password" name="password" id="lpPassword" class="form-control"
                                   placeholder="Your account password" autocomplete="current-password" required>
                            <button type="button" class="lp-eye-btn" onclick="toggleLpPassword()" id="lpEyeBtn" title="Toggle password visibility">
                                <i class="fas fa-eye-slash" id="lpEyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <label class="lp-remember">
                        <input type="checkbox" name="rememberme" id="lpRemember" checked>
                        Remember me on this computer
                    </label>

                    <button type="submit" class="lp-btn-submit">
                        <i class="fas fa-sign-in-alt"></i> Sign In to Client Area
                    </button>
                </form>

                <!-- Google Sign In -->
                <div style="display: flex; align-items: center; margin: 20px 0 16px 0;">
                    <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                    <span style="padding: 0 12px; font-size: 11.5px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">Or sign in with</span>
                    <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                </div>

                <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 8px;">
                    <script src="https://accounts.google.com/gsi/client" async defer></script>
                    <div id="g_id_onload"
                        data-client_id="546708890177-7jbla0aiv9pu84cejpacog3d2pums7jg.apps.googleusercontent.com"
                        data-callback="onGoogleSignIn"
                        data-ux_mode="popup"
                        data-auto_prompt="false"
                        style="display: none"
                    ></div>
                    <div class="g_id_signin"
                        data-type="standard"
                        data-shape="rectangular"
                        data-theme="outline"
                        data-text="signin_with"
                        data-size="large"
                        data-logo_alignment="left"
                        data-width="320"
                    ></div>
                </div>

                <div class="lp-card-footer">
                    <span>Don't have an account?</span>
                    <a href="/register.php" style="margin-left: 6px; color: #059669; font-weight: 700; text-decoration: none;">Create a New Account</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function onGoogleSignIn(response) {
    if (!response || !response.credential) return;
    var form = document.createElement("form");
    form.method = "POST";
    form.action = window.location.href;
    var inputToken = document.createElement("input");
    inputToken.type = "hidden";
    inputToken.name = "google_credential";
    inputToken.value = response.credential;
    form.appendChild(inputToken);
    document.body.appendChild(form);
    form.submit();
}

function toggleLpPassword() {
    var pw = document.getElementById('lpPassword');
    var icon = document.getElementById('lpEyeIcon');
    if (!pw || !icon) return;
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        pw.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}
</script>

</body>
</html>
