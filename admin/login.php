<?php
/**
 * Faridpur Web Host - Standalone Admin Login
 * Zero-license, native Bcrypt authentication
 */

require_once dirname(__DIR__) . '/custom_core/Database.php';
require_once dirname(__DIR__) . '/custom_core/Auth.php';

use CustomCore\Auth;

Auth::initSession();

if (Auth::isAdminLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $res = Auth::loginAdmin($username, $password);
    if ($res['success']) {
        header("Location: index.php");
        exit;
    } else {
        $error = $res['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Faridpur Web Host</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f172a;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .brand-icon {
            width: 58px;
            height: 58px;
            background: #eff6ff;
            color: #1b5eaf;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 14px;
            color: #94a3b8;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s;
        }
        .input-wrap input:focus {
            border-color: #1b5eaf;
        }
        .btn-submit {
            width: 100%;
            background: #1b5eaf;
            color: #ffffff;
            padding: 13px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: #144988;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div style="text-align: center; margin-bottom: 25px;">
        <div class="brand-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">FWH Staff Portal</h2>
        <p style="font-size: 13px; color: #64748b; margin: 0;">Sign in to Faridpur Web Host Admin Console</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label">Username / Email</label>
            <div class="input-wrap">
                <i class="fas fa-user"></i>
                <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required placeholder="Admin username" autofocus>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Admin Password</label>
            <div class="input-wrap">
                <i class="fas fa-key"></i>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <span>Access Dashboard</span>
            <i class="fas fa-arrow-right"></i>
        </button>
    </form>
</div>

</body>
</html>
