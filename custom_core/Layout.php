<?php
/**
 * Faridpur Web Host - Custom Core UI Layout Renderer
 * Implements the exact Faridpur-FastyCloud & PutulHost Theme
 * Fully independent of WHMCS licensing
 */

namespace CustomCore;

class Layout
{
    /**
     * Renders Public Website Header matching header.tpl exactly
     */
    public static function header(string $title = "Client Area", string $activeNav = "clientarea"): void
    {
        Auth::initSession();
        $isLoggedIn = Auth::isUserLoggedIn();
        $clientName = $isLoggedIn ? htmlspecialchars($_SESSION['fwh_name'] ?? 'Client') : '';
        $clientEmail = $isLoggedIn ? htmlspecialchars($_SESSION['fwh_email'] ?? '') : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($title) ?> - Faridpur Web Host</title>
    <link rel="canonical" href="https://faridpurwebhost.com<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>" />
    <link rel="shortcut icon" href="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="/templates/faridpur-fastycloud/css/all.min.css" rel="stylesheet">
    <link href="/templates/faridpur-fastycloud/css/theme.min.css" rel="stylesheet">
    <link href="/templates/faridpur-fastycloud/css/style.css" rel="stylesheet">
    <link href="/templates/faridpur-fastycloud/css/responsive.css" rel="stylesheet">
    <link href="/templates/faridpur-fastycloud/css/custom.css" rel="stylesheet">

    <style>
        .fwh-top-ticker-bar {
            background: #16a34a !important;
            color: #ffffff !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            position: relative !important;
            z-index: 1050 !important;
            display: flex !important;
            align-items: center !important;
            height: 38px !important;
            overflow: hidden !important;
            line-height: 38px !important;
            width: 100% !important;
        }
        .fwh-ticker-badge {
            background: #0f172a !important;
            color: #ffffff !important;
            padding: 0 16px !important;
            height: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            font-weight: 800 !important;
            font-size: 12.5px !important;
            white-space: nowrap !important;
            z-index: 10 !important;
            flex-shrink: 0 !important;
            text-transform: uppercase !important;
        }
        .fwh-ticker-badge i { color: #22c55e !important; margin-right: 6px; }
        .fwh-ticker-marquee-wrap {
            flex: 1 !important;
            overflow: hidden !important;
            position: relative !important;
            height: 38px !important;
        }
        .fwh-ticker-track {
            display: inline-flex !important;
            align-items: center !important;
            white-space: nowrap !important;
            animation: fwhSeamlessMarquee 45s linear infinite !important;
        }
        .fwh-ticker-track:hover { animation-play-state: paused !important; }
        .fwh-ticker-item {
            color: #ffffff !important;
            text-decoration: none !important;
            padding: 0 20px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            font-weight: 600 !important;
        }
        .fwh-ticker-item:hover { color: #fef08a !important; text-decoration: underline !important; }
        @keyframes fwhSeamlessMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .fwh-topbar {
            background: #06192e !important;
            color: #94a3b8 !important;
            font-size: 13px !important;
            padding: 8px 0 !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
        }
        .fwh-topbar a { color: #cbd5e1 !important; text-decoration: none !important; font-weight: 500; }
        .fwh-topbar a:hover { color: #38bdf8 !important; }
        .fwh-topbar-pill {
            background: rgba(34, 197, 94, 0.15) !important;
            color: #22c55e !important;
            padding: 3px 10px !important;
            border-radius: 20px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .fasty-header {
            background: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 12px 0 !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 1030 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03) !important;
        }
        .fasty-header .container {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        .fasty-nav {
            display: flex !important;
            align-items: center !important;
            gap: 22px !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .fasty-nav > li > a {
            color: #1e293b !important;
            font-weight: 600 !important;
            font-size: 14.5px !important;
            text-decoration: none !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            transition: all 0.2s !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
        }
        .fasty-nav > li.active > a, .fasty-nav > li > a:hover {
            color: #1b5eaf !important;
            background: #f0f7ff !important;
        }
        .header-actions {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }
        .btn-cart-circle {
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            background: #f1f5f9 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #334155 !important;
            text-decoration: none !important;
            position: relative !important;
        }
        .btn-cart-badge {
            position: absolute !important;
            top: -2px !important;
            right: -2px !important;
            background: #16a34a !important;
            color: #fff !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            width: 18px !important;
            height: 18px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .btn-header-login {
            background: #f1f5f9 !important;
            color: #1b5eaf !important;
            font-weight: 700 !important;
            font-size: 13.5px !important;
            padding: 8px 16px !important;
            border-radius: 30px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .btn-header-reg {
            background: #1b5eaf !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 13.5px !important;
            padding: 8px 18px !important;
            border-radius: 30px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        /* Mobile Header & Responsive Drawer Styling */
        @media (max-width: 991px) {
            .fwh-topbar {
                display: none !important;
            }
            .fwh-top-ticker-bar {
                font-size: 11.5px !important;
                padding: 4px 8px !important;
            }
            .fasty-header {
                padding: 8px 0 !important;
            }
            .fasty-header .brand-logo img {
                height: 34px !important;
                max-width: 140px !important;
                object-fit: contain !important;
            }
            .header-actions {
                gap: 6px !important;
            }
            .btn-cart-circle {
                width: 36px !important;
                height: 36px !important;
            }
            .btn-header-reg, .btn-header-login {
                padding: 6px 12px !important;
                font-size: 12px !important;
            }
            .btn-header-user-text {
                display: none !important;
            }
            .btn-mobile-menu-toggle {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border-radius: 8px;
                background: #f1f5f9;
                color: #0f172a;
                border: 1px solid #cbd5e1;
                font-size: 16px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .btn-mobile-menu-toggle:hover {
                background: #e2e8f0;
                color: #00b074;
            }
        }
        @media (min-width: 992px) {
            .btn-mobile-menu-toggle {
                display: none !important;
            }
            .fwh-mobile-drawer, .fwh-mobile-drawer-backdrop {
                display: none !important;
            }
        }

        /* Mobile Drawer Menu */
        .fwh-mobile-drawer-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 2000;
            backdrop-filter: blur(3px);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .fwh-mobile-drawer-backdrop.show {
            display: block;
            opacity: 1;
        }
        .fwh-mobile-drawer {
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
            width: 300px;
            max-width: 86vw;
            background: #ffffff;
            z-index: 2010;
            box-shadow: -6px 0 25px rgba(0,0,0,0.25);
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }
        .fwh-mobile-drawer.show {
            transform: translateX(0);
        }
        .fwh-drawer-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #06192e;
        }
        .fwh-drawer-close-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fwh-drawer-body {
            padding: 18px 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .fwh-drawer-user-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
        }
        .fwh-drawer-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .fwh-drawer-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #1e293b;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.15s, color 0.15s;
        }
        .fwh-drawer-nav-link:hover, .fwh-drawer-nav-link.active {
            background: #ecfdf5;
            color: #00b074;
        }
        .fwh-drawer-nav-link i {
            width: 20px;
            font-size: 15px;
            color: #64748b;
        }
        .fwh-drawer-nav-link:hover i, .fwh-drawer-nav-link.active i {
            color: #00b074;
        }
        .fwh-drawer-footer {
            padding: 16px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
        }
    </style>
</head>
<body>
<?php if (!empty($_SESSION['fwh_impersonated_by_admin']) && Auth::isAdminLoggedIn()): ?>
<!-- Admin impersonation bar: always visible while viewing as a client -->
<div style="background:#0f172a;color:#fff;padding:10px 16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;font-size:13.5px;position:relative;z-index:1200;">
    <span><i class="fas fa-user-shield" style="color:#38bdf8;"></i>
        Viewing as client: <strong><?= htmlspecialchars($_SESSION['fwh_impersonated_client_name'] ?? $_SESSION['fwh_name'] ?? 'Client') ?></strong>
        <?php if (!empty($_SESSION['fwh_client_id'])): ?>(#<?= (int)$_SESSION['fwh_client_id'] ?>)<?php endif; ?>
    </span>
    <span style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="/clientarea.php" style="background:rgba(255,255,255,.12);color:#fff;text-decoration:none;padding:7px 14px;border-radius:6px;font-weight:700;">Client Profile</a>
        <a href="/admin/clientsummary.php?id=<?= (int)($_SESSION['fwh_client_id'] ?? 0) ?>" style="background:#1b5eaf;color:#fff;text-decoration:none;padding:7px 14px;border-radius:6px;font-weight:800;"><i class="fas fa-arrow-left"></i> Back to Admin</a>
    </span>
</div>
<?php endif; ?>

<!-- 1. Top Notice Green Marquee Ticker -->
<div class="fwh-top-ticker-bar">
    <div class="fwh-ticker-badge">
        <i class="fas fa-bullhorn"></i> NOTICE:
    </div>
    <div class="fwh-ticker-marquee-wrap">
        <div class="fwh-ticker-track">
            <a href="/web-hosting.php" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Free .COM Domain &amp; 5 GB Web Hosting 1599 TK
            </a>
            <a href="https://wa.me/8801796382854" target="_blank" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Helpline and WhatsApp: +880 1796-382854
            </a>
            <a href="/web-hosting.php" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Free .COM Domain &amp; 5 GB Web Hosting 1599 TK
            </a>
            <a href="https://wa.me/8801796382854" target="_blank" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Helpline and WhatsApp: +880 1796-382854
            </a>
            <a href="/web-hosting.php" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Free .COM Domain &amp; 5 GB Web Hosting 1599 TK
            </a>
            <a href="https://wa.me/8801796382854" target="_blank" class="fwh-ticker-item">
                <i class="fas fa-star" style="color: #facc15; font-size: 11px;"></i> Helpline and WhatsApp: +880 1796-382854
            </a>
        </div>
    </div>
</div>

<!-- 2. Dark Blue Sub-bar -->
<div class="fwh-topbar">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 18px;">
            <span class="fwh-topbar-pill"><i class="fas fa-bolt"></i> HIGH-SPEED CLOUD NETWORK</span>
            <a href="https://wa.me/8801796382854" target="_blank"><i class="fab fa-whatsapp" style="color: #22c55e;"></i> +880 1796-382854 (WhatsApp Support)</a>
            <a href="mailto:support@faridpurwebhost.com"><i class="far fa-envelope"></i> support@faridpurwebhost.com</a>
        </div>
        <div style="display: flex; align-items: center; gap: 18px;">
            <a href="/announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a>
            <a href="/serverstatus.php"><i class="fas fa-chart-bar"></i> Network Status</a>
            <span><i class="fas fa-money-bill"></i> BDT (TK)</span>
            <span><i class="fas fa-globe"></i> English</span>
        </div>
    </div>
</div>

<!-- 3. Main Navbar -->
<header class="fasty-header">
    <div class="container">
        <a href="/" class="brand-logo">
            <img src="/templates/faridpur-fastycloud/img/uploads/logo_1789371176.png" alt="Faridpur Web Host" height="42" onerror="this.onerror=null; this.src='/templates/faridpur-fastycloud/img/logo.svg';">
        </a>

        <nav class="d-none d-lg-block">
            <ul class="fasty-nav">
                <li class="<?= $activeNav === 'home' ? 'active' : '' ?>"><a href="/">Home</a></li>
                <li class="<?= $activeNav === 'hosting' ? 'active' : '' ?>">
                    <a href="/web-hosting.php">Hosting <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                </li>
                <li class="<?= $activeNav === 'domains' ? 'active' : '' ?>">
                    <a href="/domain-checker.php">Domains <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                </li>
                <li>
                    <a href="/bd-domain.php">.BD Domain <span style="background: #22c55e; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 7px; border-radius: 12px; text-transform: uppercase;">HOT</span></a>
                </li>
                <li>
                    <a href="/tools.php">Tools <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                </li>
                <li>
                    <a href="/submitticket.php">Support <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="/cart.php" class="btn-cart-circle" title="View Cart">
                <i class="fas fa-shopping-cart"></i>
                <span class="btn-cart-badge">0</span>
            </a>
            <?php if ($isLoggedIn): ?>
                <a href="/clientarea.php" class="btn-header-reg" title="Client Area">
                    <i class="fas fa-user-circle"></i> <span class="btn-header-user-text"><?= $clientName ?></span>
                </a>
                <a href="/logout.php" class="btn-header-login d-none d-md-inline-flex" title="Logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php else: ?>
                <a href="/login.php" class="btn-header-login"><i class="fas fa-user"></i> Login</a>
                <a href="/register.php" class="btn-header-reg d-none d-sm-inline-flex"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
            <button type="button" class="btn-mobile-menu-toggle" onclick="toggleFwhMobileDrawer()" aria-label="Open Mobile Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="fwh-mobile-drawer-backdrop" id="fwhMobileDrawerBackdrop" onclick="toggleFwhMobileDrawer()"></div>
<aside class="fwh-mobile-drawer" id="fwhMobileNavDrawer">
    <div class="fwh-drawer-header">
        <a href="/" class="brand-logo">
            <img src="/templates/faridpur-fastycloud/img/uploads/logo_white_1789371176.png" alt="Faridpur Web Host" height="32" onerror="this.onerror=null; this.src='/templates/faridpur-fastycloud/img/logo-white.svg';">
        </a>
        <button type="button" class="fwh-drawer-close-btn" onclick="toggleFwhMobileDrawer()" aria-label="Close Menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="fwh-drawer-body">
        <?php if ($isLoggedIn): ?>
            <div class="fwh-drawer-user-card">
                <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 4px;">Signed in as</div>
                <div style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin-bottom: 12px;"><?= $clientName ?></div>
                <div style="display: flex; gap: 8px;">
                    <a href="/clientarea.php" class="btn-fwh-primary" style="flex: 1; text-align: center; padding: 8px 12px; font-size: 12.5px; text-decoration: none;">Client Portal</a>
                    <a href="/logout.php" style="padding: 8px 12px; font-size: 12.5px; border: 1px solid #cbd5e1; border-radius: 8px; color: #dc2626; text-decoration: none; font-weight: 600;">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <div style="display: flex; gap: 8px; margin-bottom: 6px;">
                <a href="/login.php" class="btn-fwh-primary" style="flex: 1; text-align: center; padding: 10px; font-size: 13.5px; text-decoration: none;">Login</a>
                <a href="/register.php" style="flex: 1; text-align: center; padding: 10px; font-size: 13.5px; border: 1.5px solid #1b5eaf; border-radius: 8px; color: #1b5eaf; text-decoration: none; font-weight: 700;">Register</a>
            </div>
        <?php endif; ?>

        <ul class="fwh-drawer-nav-list">
            <li><a href="/" class="fwh-drawer-nav-link <?= $activeNav === 'home' ? 'active' : '' ?>"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="/web-hosting.php" class="fwh-drawer-nav-link <?= $activeNav === 'hosting' ? 'active' : '' ?>"><i class="fas fa-server"></i> Web Hosting</a></li>
            <li><a href="/domain-checker.php" class="fwh-drawer-nav-link <?= $activeNav === 'domains' ? 'active' : '' ?>"><i class="fas fa-globe"></i> Domain Checker</a></li>
            <li><a href="/bd-domain.php" class="fwh-drawer-nav-link"><i class="fas fa-flag"></i> .BD Domain Registration</a></li>
            <li><a href="/whois.php" class="fwh-drawer-nav-link"><i class="fas fa-search"></i> WHOIS Domain Lookup</a></li>
            <li><a href="/submitticket.php" class="fwh-drawer-nav-link"><i class="fas fa-life-ring"></i> Support Tickets</a></li>
            <li><a href="/serverstatus.php" class="fwh-drawer-nav-link"><i class="fas fa-chart-line"></i> Server &amp; Network Status</a></li>
            <li><a href="/cart.php" class="fwh-drawer-nav-link"><i class="fas fa-shopping-cart"></i> View Shopping Cart</a></li>
        </ul>
    </div>

    <div class="fwh-drawer-footer">
        <a href="https://wa.me/8801796382854" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #22c55e; color: #ffffff; padding: 10px 14px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 13px; margin-bottom: 8px;">
            <i class="fab fa-whatsapp" style="font-size: 16px;"></i> WhatsApp Support (+880 1796-382854)
        </a>
        <div style="font-size: 11.5px; color: #64748b; text-align: center;">24/7 Dedicated Server Monitoring</div>
    </div>
</aside>

<script>
function toggleFwhMobileDrawer() {
    var drawer = document.getElementById('fwhMobileNavDrawer');
    var backdrop = document.getElementById('fwhMobileDrawerBackdrop');
    if (drawer && backdrop) {
        var isOpen = drawer.classList.contains('show');
        if (isOpen) {
            drawer.classList.remove('show');
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        } else {
            drawer.classList.add('show');
            backdrop.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }
}
</script>
<?php
    }

    /**
     * Renders Public Website Footer matching footer.tpl exactly
     */
    public static function footer(): void
    {
?>
    <!-- Pre-Footer Quick CTA Banner -->
    <div class="container" style="margin-top: 50px;">
        <div class="fasty-prefooter-cta" style="background: linear-gradient(135deg, #064e3b 0%, #022c22 100%); border-radius: 18px; padding: 32px 36px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <h3 style="font-size: 20px; font-weight: 800; margin: 0 0 6px 0; color: #ffffff;">Need Help Choosing the Right Hosting Plan?</h3>
                <p style="margin: 0; color: #a7f3d0; font-size: 14px;">Our Faridpur Web Host engineers are available 24/7 on WhatsApp to assist your migration &amp; setup.</p>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="https://wa.me/8801796382854" target="_blank" class="btn-cta-whatsapp" style="background: #22c55e; color: #fff; padding: 10px 20px; border-radius: 30px; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fab fa-whatsapp" style="font-size: 18px;"></i> Chat on WhatsApp
                </a>
                <a href="/contact.php" style="background: transparent; color: #fff; border: 1.5px solid rgba(255,255,255,0.4); padding: 10px 20px; border-radius: 30px; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="far fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <footer class="fasty-footer ph-footer-layout" style="background: #022c22; color: #94a3b8; padding: 60px 0 30px 0; margin-top: 50px; font-family: 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif;">
        <div class="container">
            <div class="ph-footer-bottom-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 36px; margin-bottom: 50px;">
                <!-- Col 1: Our Address -->
                <div class="ph-fb-col">
                    <h4 class="ph-fb-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 14px; border-bottom: 2px solid #22c55e; display: inline-block; padding-bottom: 4px;">Our Address</h4>
                    <div style="font-size: 13.5px; line-height: 1.8;">
                        <h5 style="color: #ffffff; font-weight: 700; margin: 0 0 6px 0; font-size: 15px;">Faridpur Web Host</h5>
                        <p style="margin-bottom: 12px; color: #a7f3d0;">Faridpur Sadar, Faridpur - 7800, Dhaka - Bangladesh</p>
                        <p style="margin-bottom: 4px;"><i class="fas fa-phone-alt" style="color: #22c55e;"></i> <a href="tel:+8801796382854" style="color: #cbd5e1; text-decoration: none;">+880 1796-382854</a> <span style="font-size: 11.5px; color: #6ee7b7;">(10AM-8PM)</span></p>
                        <p><i class="far fa-envelope" style="color: #38bdf8;"></i> <a href="mailto:support@faridpurwebhost.com" style="color: #cbd5e1; text-decoration: none;">support@faridpurwebhost.com</a></p>
                    </div>
                </div>

                <!-- Col 2: Payment Options -->
                <div class="ph-fb-col">
                    <h4 class="ph-fb-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 14px; border-bottom: 2px solid #22c55e; display: inline-block; padding-bottom: 4px;">Payment Options</h4>
                    <div>
                        <img src="/templates/faridpur-fastycloud/img/payments/payment-methods.png" alt="Payment Options - bKash, Nagad, Rocket, BRAC Bank" style="max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 14px;" onerror="this.onerror=null; this.style.display='none';">
                        <div>
                            <a href="/affiliates.php" style="background: #059669; color: #ffffff; padding: 6px 16px; border-radius: 6px; font-weight: 800; font-size: 12px; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px;">AFFILIATE</a>
                        </div>
                    </div>
                </div>

                <!-- Col 3: Connect With Us -->
                <div class="ph-fb-col">
                    <h4 class="ph-fb-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 14px; border-bottom: 2px solid #22c55e; display: inline-block; padding-bottom: 4px;">Connect With Us</h4>
                    <p style="font-size: 13.5px; margin-bottom: 14px; color: #a7f3d0;">To get updates follow us on Facebook, Twitters etc.</p>
                    <div style="display: flex; gap: 10px; margin-bottom: 16px;">
                        <a href="https://www.facebook.com/FaridpurWebHost" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.1); color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/FaridpurWebHost" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.1); color: #fff; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fab fa-twitter"></i></a>
                        <a href="https://wa.me/8801796382854" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.1); color: #22c55e; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.youtube.com/@FaridpurWebHost" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.1); color: #ef4444; display: flex; align-items: center; justify-content: center; text-decoration: none;"><i class="fab fa-youtube"></i></a>
                    </div>
                    <div>
                        <a href="https://wa.me/8801796382854" target="_blank" style="background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e; color: #22c55e; padding: 7px 16px; border-radius: 20px; font-weight: 700; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fab fa-whatsapp"></i> 24/7 WhatsApp Helpdesk
                        </a>
                    </div>
                </div>

                <!-- Col 4: Company -->
                <div class="ph-fb-col">
                    <h4 class="ph-fb-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 14px; border-bottom: 2px solid #22c55e; display: inline-block; padding-bottom: 4px;">Company</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; line-height: 2; font-size: 13.5px;">
                        <li><a href="/terms.php" style="color: #cbd5e1; text-decoration: none;">Terms &amp; Conditions</a></li>
                        <li><a href="/privacy.php" style="color: #cbd5e1; text-decoration: none;">Privacy Policy</a></li>
                        <li><a href="/refund.php" style="color: #cbd5e1; text-decoration: none;">Refund Policy</a></li>
                        <li><a href="/contact.php" style="color: #cbd5e1; text-decoration: none;">Contact Us</a></li>
                        <li><a href="/about.php" style="color: #cbd5e1; text-decoration: none;">About Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Professional Grounding & Local Cloud Ecosystem Card -->
            <div class="fwh-pro-footer-card" style="background: rgba(0,0,0,0.25); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px 28px; margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <span style="background: rgba(34, 197, 94, 0.2); color: #4ade80; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                            <i class="fas fa-map-marker-alt"></i> ফরিদপুর ও জাতীয় ক্লাউড হাব
                        </span>
                        <span style="background: rgba(56, 189, 248, 0.2); color: #38bdf8; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                            <i class="fas fa-shield-alt"></i> ট্রেড রেজিস্টার্ড ও বিশ্বস্ত প্রোভাইডার
                        </span>
                    </div>
                    <div style="color: #4ade80; font-size: 12.5px; font-weight: 700;">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e; margin-right: 6px;"></span> ৯৯.৯% সার্ভার আপটাইম মনিটরড
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <h5 style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">
                        ফরিদপুর ওয়েব হোস্ট <span style="font-weight: 400; font-size: 13.5px; color: #a7f3d0;">(Faridpur Web Host)</span>
                    </h5>
                    <p style="font-size: 13.5px; line-height: 1.7; color: #cbd5e1; margin-bottom: 14px;">
                        ফরিদপুর এবং সমগ্র বাংলাদেশের নির্ভরযোগ্য ক্লাউড ওয়েব হোস্টিং, সাশ্রয়ী মূল্যে ডোমেইন রেজিস্ট্রেশন, উচ্চগতির ই-কমার্স হোস্টিং ও রিয়েল-টাইম অটোমেটেড ডোমেইন রিসেলার সার্ভিস প্রোভাইডার। বিকাশ, নগদ ও রকেটে অটোমেটিক ইনস্ট্যান্ট অ্যাক্টিভেশন এবং ২৪/৭ বাংলা ও ইংরেজি সার্বক্ষণিক টেকনিক্যাল সাপোর্ট।
                    </p>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 13px; color: #e2e8f0;">
                        <div><i class="fas fa-bolt" style="color: #22c55e;"></i> পিওর NVMe Gen4 ক্লাউড</div>
                        <div><i class="fas fa-shield-alt" style="color: #38bdf8;"></i> ফ্রি SSL ও Imunify360</div>
                        <div><i class="fas fa-wallet" style="color: #facc15;"></i> বিকাশ, নগদ, রকেট ইনস্ট্যান্ট পে</div>
                        <div><i class="fas fa-headset" style="color: #ec4899;"></i> ২৪/৭ লাইভ হোয়াটসঅ্যাপ সাপোর্ট</div>
                    </div>
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px; display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #94a3b8;"><i class="fas fa-compass"></i> কুইক সার্ভিস ও ফ্রি নেটওয়ার্ক টুলস:</span>
                    <a href="/web-hosting.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">NVMe ওয়েব হোস্টিং</a>
                    <a href="/ecommerce-hosting.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">ই-কমার্স হোস্টিং</a>
                    <a href="/domain-checker.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">ডোমেইন রেজিস্ট্রেশন</a>
                    <a href="/reseller_domain_pricing.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">ডোমেইন রিসেলার</a>
                    <a href="/tools.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">ওয়েবমাস্টার টুলস</a>
                    <a href="/ssl_checker.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">SSL চেকার</a>
                    <a href="/dns_lookup.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">DNS লুকআপ</a>
                    <a href="/whois.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">Whois সার্চ</a>
                    <a href="/serverstatus.php" style="background: rgba(255,255,255,0.08); color: #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">সার্ভার স্ট্যাটাস</a>
                </div>
            </div>

            <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 20px; text-align: center; font-size: 13px; color: #64748b;">
                &copy; <?= date('Y') ?> <strong style="color: #cbd5e1;">Faridpur Web Host</strong>. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Widget -->
    <a href="https://wa.me/8801796382854" target="_blank" style="position: fixed; right: 24px; bottom: 24px; width: 56px; height: 56px; border-radius: 50%; background: #22c55e; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 4px 20px rgba(34, 197, 94, 0.4); z-index: 9999; text-decoration: none;">
        <i class="fab fa-whatsapp"></i>
    </a>
</body>
</html>
<?php
    }
}
