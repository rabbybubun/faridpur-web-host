<?php
/**
 * Faridpur Web Host - Modern Client Registration (PutulHost / Fastycloud Theme Style)
 * Creates records in tblclients, tblusers, tblusers_clients
 */

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';

use CustomCore\Auth;
use CustomCore\Database;

Auth::initSession();

if (Auth::isUserLoggedIn()) {
    header("Location: /clientarea.php");
    exit;
}

$error = '';
$firstname = '';
$lastname = '';
$email = '';
$phone = '';
$company = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $db = Database::connect();

        // Check if email already registered
        $stmt = $db->prepare("SELECT id FROM tblusers WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email address already exists. Please sign in.';
        } else {
            // Hash password with native Bcrypt
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // 1. Insert tblclients
            $cStmt = $db->prepare("
                INSERT INTO tblclients (firstname, lastname, companyname, email, phonenumber, password, datecreated, status)
                VALUES (?, ?, ?, ?, ?, '', CURDATE(), 'Active')
            ");
            $cStmt->execute([$firstname, $lastname, $company, $email, $phone]);
            $clientId = (int)$db->lastInsertId();

            // 2. Insert tblusers
            $uStmt = $db->prepare("
                INSERT INTO tblusers (first_name, last_name, email, password, created_at, updated_at)
                VALUES (?, ?, ?, ?, NOW(), NOW())
            ");
            $uStmt->execute([$firstname, $lastname, $email, $hashedPassword]);
            $userId = (int)$db->lastInsertId();

            // 3. Insert tblusers_clients
            $ucStmt = $db->prepare("
                INSERT INTO tblusers_clients (auth_user_id, client_id, created_at, updated_at)
                VALUES (?, ?, NOW(), NOW())
            ");
            $ucStmt->execute([$userId, $clientId]);

            // Log in the user immediately
            Auth::loginUser($email, $password);
            header("Location: /clientarea.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Create an Account - Faridpur Web Host</title>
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
            font-family: 'Inter', sans-serif;
            background: var(--slate-100);
            min-height: 100vh;
        }

        .reg-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* LEFT PANEL */
        .reg-left {
            flex: 0 0 40%;
            background: linear-gradient(155deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
            color: #fff;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .reg-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(16,185,129,.2), transparent),
                        radial-gradient(ellipse 60% 50% at 80% 80%, rgba(163,230,53,.15), transparent);
            pointer-events: none;
        }

        .reg-brand img {
            max-height: 48px;
            width: auto;
            object-fit: contain;
            display: block;
            position: relative;
            z-index: 2;
        }

        .reg-left-body {
            position: relative;
            z-index: 2;
            margin: auto 0;
        }

        .reg-tag {
            font-size: 11px;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
            display: block;
        }

        .reg-h {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 14px;
        }
        .reg-h span { color: var(--accent); }

        .reg-sub {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .reg-feat {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .reg-feat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: #a3e635;
            font-size: 16px;
        }

        .reg-feat-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            display: block;
        }
        .reg-feat-desc {
            font-size: 12px;
            color: rgba(255,255,255,0.6);
            display: block;
        }

        /* RIGHT PANEL */
        .reg-right {
            flex: 1;
            padding: 40px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .reg-card {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            border-radius: 20px;
            padding: 38px 36px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,.04), 0 20px 40px -8px rgba(0,0,0,.08);
            border: 1px solid var(--slate-200);
        }

        .reg-card h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .reg-card p {
            font-size: 13.5px;
            color: var(--slate-600);
            margin-bottom: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }
        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-800);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            font-size: 13.5px;
            color: var(--slate-800);
            border: 1.5px solid var(--slate-200);
            border-radius: 9px;
            outline: none;
            transition: all .2s;
            font-family: inherit;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5,150,105,.12);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #059669, #047857);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(5,150,105,.3);
            margin-top: 10px;
        }
        .btn-submit:hover { opacity: .95; }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-footer {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--slate-200);
            text-align: center;
            font-size: 13px;
            color: var(--slate-600);
        }

        @media (max-width: 900px) {
            .reg-left { display: none; }
            .reg-card { box-shadow: none; border: none; padding: 15px; }
            body, .reg-right { background: #fff; }
        }
    </style>
</head>
<body>

<div class="reg-wrapper">
    <!-- LEFT PANEL -->
    <div class="reg-left">
        <div class="reg-brand">
            <a href="/">
                <img src="/templates/faridpur-fastycloud/img/uploads/logo_white_1789371176.png" alt="Faridpur Web Host" onerror="this.onerror=null; this.src='/templates/faridpur-fastycloud/img/logo-white.svg';">
            </a>
        </div>

        <div class="reg-left-body">
            <span class="reg-tag">Fast &amp; Reliable Hosting</span>
            <h2 class="reg-h">Join Thousands of <span>Growing Businesses</span></h2>
            <p class="reg-sub">Create your account in seconds to manage domains, cPanel accounts and high-performance NVMe cloud hosting.</p>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-bolt"></i></div>
                <div>
                    <span class="reg-feat-title">Instant Setup</span>
                    <span class="reg-feat-desc">Your hosting account activates immediately after payment</span>
                </div>
            </div>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <span class="reg-feat-title">DDoS Protection</span>
                    <span class="reg-feat-desc">Enterprise security shielding your website 24/7</span>
                </div>
            </div>

            <div class="reg-feat">
                <div class="reg-feat-icon"><i class="fas fa-headset"></i></div>
                <div>
                    <span class="reg-feat-title">24/7 Support</span>
                    <span class="reg-feat-desc">Local Bangladeshi and international expert team</span>
                </div>
            </div>
        </div>

        <div style="font-size: 12px; color: rgba(255,255,255,0.5);">
            &copy; <?= date('Y') ?> Faridpur Web Host. All Rights Reserved.
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="reg-right">
        <div class="reg-card">
            <a href="/" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: var(--slate-600); text-decoration: none; margin-bottom: 14px;">
                <i class="fas fa-arrow-left"></i> Back to Homepage
            </a>

            <h1>Create an Account</h1>
            <p>Fill out the details below to register your client portal.</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-grid">
                    <div>
                        <label class="form-label">First Name *</label>
                        <input type="text" name="firstname" value="<?= htmlspecialchars($firstname) ?>" required class="form-control" placeholder="John">
                    </div>
                    <div>
                        <label class="form-label">Last Name *</label>
                        <input type="text" name="lastname" value="<?= htmlspecialchars($lastname) ?>" required class="form-control" placeholder="Doe">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required class="form-control" placeholder="name@example.com">
                </div>

                <div class="form-grid">
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" class="form-control" placeholder="017xxxxxxxx">
                    </div>
                    <div>
                        <label class="form-label">Company Name (Optional)</label>
                        <input type="text" name="company" value="<?= htmlspecialchars($company) ?>" class="form-control" placeholder="Company Ltd.">
                    </div>
                </div>

                <div class="form-grid">
                    <div>
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" required class="form-control" placeholder="Min 6 characters">
                    </div>
                    <div>
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="confirm_password" required class="form-control" placeholder="Repeat password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Complete Registration
                </button>
            </form>

            <!-- Google Sign Up -->
            <div style="display: flex; align-items: center; margin: 20px 0 16px 0;">
                <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                <span style="padding: 0 12px; font-size: 11.5px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">Or sign up with</span>
                <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
            </div>

            <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 8px;">
                <script src="https://accounts.google.com/gsi/client" async defer></script>
                <div id="g_id_onload"
                    data-client_id="546708890177-7jbla0aiv9pu84cejpacog3d2pums7jg.apps.googleusercontent.com"
                    data-callback="onGoogleSignUp"
                    data-ux_mode="popup"
                    data-auto_prompt="false"
                    style="display: none"
                ></div>
                <div class="g_id_signin"
                    data-type="standard"
                    data-shape="rectangular"
                    data-theme="outline"
                    data-text="signup_with"
                    data-size="large"
                    data-logo_alignment="left"
                    data-width="320"
                ></div>
            </div>

            <script>
            function onGoogleSignUp(response) {
                if (!response || !response.credential) return;
                var form = document.createElement("form");
                form.method = "POST";
                form.action = "/index.php?rp=/auth/provider/google_signin/finalize";
                var inputToken = document.createElement("input");
                inputToken.type = "hidden";
                inputToken.name = "id_token";
                inputToken.value = response.credential;
                form.appendChild(inputToken);
                var inputFail = document.createElement("input");
                inputFail.type = "hidden";
                inputFail.name = "fail_if_exists";
                inputFail.value = "0";
                form.appendChild(inputFail);
                document.body.appendChild(form);
                form.submit();
            }
            </script>

            <div class="card-footer">
                Already registered? <a href="/login.php" style="color: #059669; font-weight: 700; text-decoration: none;">Sign In Here</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
