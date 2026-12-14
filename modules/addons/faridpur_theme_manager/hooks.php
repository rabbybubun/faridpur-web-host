<?php
/**
 * Faridpur Theme Manager - Client Area Hook
 * Automatically injects theme options into Smarty ($themeSettings)
 * and real-time WHMCS domain pricing into Smarty ($dynamicDomainPricing)
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('ClientAreaPage', 1, function ($vars) {
    $settings = [];

    // Query database settings
    try {
        if (Capsule::schema()->hasTable('mod_faridpur_theme_settings')) {
            $rows = Capsule::table('mod_faridpur_theme_settings')->get();
            foreach ($rows as $row) {
                $settings[$row->setting] = $row->value;
            }
        }
    } catch (\Exception $e) {
        // Table not ready, ignore gracefully
    }

    // Dynamic Domain Pricing from WHMCS Database (tbldomainpricing & tblpricing)
    $dynamicDomainPricing = [];
    try {
        $currencyId = 1;
        if (isset($_SESSION['currency']) && is_numeric($_SESSION['currency'])) {
            $currencyId = (int)$_SESSION['currency'];
        } elseif (isset($vars['activeCurrency']) && !empty($vars['activeCurrency']['id'])) {
            $currencyId = (int)$vars['activeCurrency']['id'];
        } elseif (Capsule::schema()->hasTable('tblcurrencies')) {
            $defaultCurr = Capsule::table('tblcurrencies')->where('default', 1)->first();
            if ($defaultCurr) {
                $currencyId = (int)$defaultCurr->id;
            }
        }

        $currency = Capsule::table('tblcurrencies')->where('id', $currencyId)->first();
        $prefix = $currency ? $currency->prefix : '$';
        $suffix = $currency ? $currency->suffix : '';
        $code   = $currency ? strtoupper($currency->code) : 'USD';

        $tldPrices = Capsule::table('tbldomainpricing')
            ->join('tblpricing', 'tbldomainpricing.id', '=', 'tblpricing.relid')
            ->where('tblpricing.type', 'domainregister')
            ->where('tblpricing.currency', $currencyId)
            ->select('tbldomainpricing.extension', 'tblpricing.msetupfee as price')
            ->get();

        foreach ($tldPrices as $item) {
            $ext = strtolower(trim($item->extension));
            if (!empty($ext)) {
                if ($ext[0] !== '.') {
                    $ext = '.' . $ext;
                }
                $numericPrice = (float)$item->price;
                if ($code === 'BDT') {
                    $formatted = number_format(round($numericPrice)) . '৳';
                } else {
                    $formatted = $prefix . number_format($numericPrice, 2) . $suffix;
                }
                $dynamicDomainPricing[$ext] = $formatted;
            }
        }
    } catch (\Exception $e) {
        // Ignore gracefully
    }

    // Default Fallbacks if module not yet configured
    $defaults = [
        'primary_color' => '#1b5eaf',
        'accent_color' => '#00d084',
        'header_dark_color' => '#0a254a',
        'logo_url' => '',
        'logo_white_url' => '',
        'favicon_url' => '',
        'whatsapp_number' => '+880 1796-382854',
        'whatsapp_msg' => 'Hello Faridpur Web Host, I need help with hosting',
        'show_whatsapp' => '1',
        'show_topbar' => '1',
        'topbar_badge' => 'High-Speed Cloud Network',
        'support_email' => 'support@faridpurwebhost.com',
        'facebook_url' => 'https://www.facebook.com/FaridpurWebHost',
        'hero_badge' => 'Ultra-Fast Global NVMe Cloud Network',
        'hero_title' => 'Supercharge Your Web Presence with Ultra-Fast Cloud Hosting',
        'hero_subtitle' => 'Experience up to 10x faster page loading with pure NVMe SSDs, LiteSpeed Web Server, automated daily backups, and dedicated 24/7 WhatsApp engineering support from Faridpur Web Host.',
        'hero_btn1_text' => 'View Hosting Plans',
        'hero_btn1_url' => '#pricing-plans',
        'hero_btn2_text' => 'Search Domain',
        'hero_btn2_url' => '#domain-search',
        'show_domain_search' => '1',
        'domain_search_title' => 'Find and Secure Your Ideal Domain Name',
        'domain_search_desc' => 'Search your brand name today. Free DNS management, email forwarding, and privacy protection included.',
        'annual_discount_badge' => 'Save 20%',
        'starter_pid' => '1',
        'pro_pid' => '2',
        'biz_pid' => '3',
        'show_bkash' => '1',
        'show_nagad' => '1',
        'show_rocket' => '1',
        'show_upay' => '1',
        'show_bank' => '1',
        'footer_bio' => 'Faridpur Web Host delivers next-generation cloud infrastructure, ultra-fast NVMe storage, LiteSpeed Web Server, and dependable 24/7 engineering support for personal, business, and enterprise websites in Bangladesh & globally.',
        'office_address' => 'Faridpur, Dhaka, Bangladesh',
        'office_hours' => '24/7 Technical Support Available',
        'seo_title' => 'Faridpur Web Host - Best & Ultra-Fast NVMe Cloud Hosting in Bangladesh',
        'seo_meta_desc' => 'Faridpur Web Host provides ultra-fast NVMe cloud hosting, cPanel web hosting, domain registration, and 24/7 dedicated support in Bangladesh.',
        'seo_keywords' => 'web hosting bangladesh, cpanel hosting, nvme ssd hosting, faridpur web host, domain registration bd, cheap web hosting bd',
        'seo_robots' => 'index, follow',
        'seo_og_image' => '',
        'seo_twitter_handle' => '@FaridpurWebHost',
        'google_search_console' => '',
        'google_analytics_id' => '',
        'fb_pixel_id' => ''
    ];

    foreach ($defaults as $k => $v) {
        if (!isset($settings[$k]) || $settings[$k] === '') {
            $settings[$k] = $v;
        }
    }

    // Prepare Tracking & Social Snippets
    $fbPixelCode = '';
    if (!empty($settings['fb_pixel_id'])) {
        $rawPixel = trim($settings['fb_pixel_id']);
        if (stripos($rawPixel, '<script') !== false) {
            $fbPixelCode = $rawPixel;
        } else {
            $pixelId = preg_replace('/[^0-9]/', '', $rawPixel);
            if (empty($pixelId)) {
                $pixelId = $rawPixel;
            }
            $fbPixelCode = "<!-- Meta Pixel Code -->\n"
                . "<script>\n"
                . "!function(f,b,e,v,n,t,s)\n"
                . "{if(f.fbq)return;n=f.fbq=function(){n.callMethod?\n"
                . "n.callMethod.apply(n,arguments):n.queue.push(arguments)};\n"
                . "if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';\n"
                . "n.queue=[];t=b.createElement(e);t.async=!0;\n"
                . "t.src=v;s=b.getElementsByTagName(e)[0];\n"
                . "s.parentNode.insertBefore(t,s)}(window, document,'script',\n"
                . "'https://connect.facebook.net/en_US/fbevents.js');\n"
                . "fbq('init', '" . addslashes($pixelId) . "');\n"
                . "fbq('track', 'PageView');\n"
                . "</script>\n"
                . "<noscript><img height=\"1\" width=\"1\" style=\"display:none\"\n"
                . "src=\"https://www.facebook.com/tr?id=" . urlencode($pixelId) . "&ev=PageView&noscript=1\"\n"
                . "/></noscript>\n"
                . "<!-- End Meta Pixel Code -->";
        }
    }
    $settings['fb_pixel_code'] = $fbPixelCode;

    $googleAnalyticsCode = '';
    if (!empty($settings['google_analytics_id'])) {
        $rawGa = trim($settings['google_analytics_id']);
        if (stripos($rawGa, '<script') !== false) {
            $googleAnalyticsCode = $rawGa;
        } else {
            $gaId = htmlspecialchars($rawGa, ENT_QUOTES, 'UTF-8');
            $googleAnalyticsCode = "<!-- Google tag (gtag.js) -->\n"
                . "<script async src=\"https://www.googletagmanager.com/gtag/js?id=" . $gaId . "\"></script>\n"
                . "<script>\n"
                . "  window.dataLayer = window.dataLayer || [];\n"
                . "  function gtag(){dataLayer.push(arguments);}\n"
                . "  gtag('js', new Date());\n"
                . "  gtag('config', '" . $gaId . "');\n"
                . "</script>";
        }
    }
    $settings['google_analytics_code'] = $googleAnalyticsCode;

    $googleSearchConsoleCode = '';
    if (!empty($settings['google_search_console'])) {
        $rawGsc = trim($settings['google_search_console']);
        if (stripos($rawGsc, 'content=') !== false) {
            $googleSearchConsoleCode = $rawGsc;
        } else {
            $googleSearchConsoleCode = '<meta name="google-site-verification" content="' . htmlspecialchars($rawGsc, ENT_QUOTES, 'UTF-8') . '">';
        }
    }
    $settings['google_search_console_code'] = $googleSearchConsoleCode;

    $sysUrl = isset($vars['systemurl']) ? $vars['systemurl'] : '';
    if (!empty($settings['seo_og_image'])) {
        if (strpos($settings['seo_og_image'], 'http://') === 0 || strpos($settings['seo_og_image'], 'https://') === 0) {
            $settings['seo_og_image_url'] = $settings['seo_og_image'];
        } else {
            $settings['seo_og_image_url'] = rtrim($sysUrl, '/') . '/' . ltrim($settings['seo_og_image'], '/');
        }
    } else {
        $settings['seo_og_image_url'] = '';
    }

    $settings['whatsapp_clean'] = preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '8801796382854');

    $clientUserInitial = '';
    if (!empty($vars['clientsdetails']['firstname'])) {
        $clientUserInitial = strtoupper(substr(trim($vars['clientsdetails']['firstname']), 0, 1));
    }

    return [
        'themeSettings' => $settings,
        'fbPixelCode' => $fbPixelCode,
        'googleAnalyticsCode' => $googleAnalyticsCode,
        'googleSearchConsoleCode' => $googleSearchConsoleCode,
        'clientUserInitial' => $clientUserInitial,
        'dynamicDomainPricing' => $dynamicDomainPricing
    ];
});
