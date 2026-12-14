<?php
/**
 * Faridpur Theme Manager - Global WHMCS Hook
 * Injects dynamic theme options ($themeSettings) and real-time domain pricing ($dynamicDomainPricing)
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
        'hero_subtitle' => 'Experience up to 10x faster page loading with pure NVMe SSDs, LiteSpeed Web Server, automatic backups (3 backups per week), and dedicated 24/7 WhatsApp engineering support from Faridpur Web Host.',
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

    // Portal Data for Logged-In Clients (PutulHost-style dashboard)
    $expiringServices = [];
    $expiringDomains = [];
    $supportPin = '';
    $unpaidAmountFormatted = 'TK 0.00 BDT';
    $overdueAmountFormatted = 'TK 0.00 BDT';

    $uid = 0;
    if (isset($_SESSION['uid']) && is_numeric($_SESSION['uid'])) {
        $uid = (int)$_SESSION['uid'];
    } elseif (!empty($vars['clientsdetails']['id'])) {
        $uid = (int)$vars['clientsdetails']['id'];
    }

    if ($uid > 0) {
        // Unique 4-digit Support PIN stored in mod_client_support_pins
        try {
            if (!Capsule::schema()->hasTable('mod_client_support_pins')) {
                Capsule::schema()->create('mod_client_support_pins', function ($table) {
                    $table->integer('client_id')->primary();
                    $table->string('pin', 10);
                    $table->timestamps();
                });
            }
            $pinRec = Capsule::table('mod_client_support_pins')->where('client_id', $uid)->first();
            if ($pinRec && !empty($pinRec->pin)) {
                $supportPin = $pinRec->pin;
            } else {
                // Initialize unique random 4-digit PIN
                $supportPin = str_pad((string)mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
                Capsule::table('mod_client_support_pins')->updateOrInsert(
                    ['client_id' => $uid],
                    ['pin' => $supportPin, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
                );
            }
        } catch (\Exception $e) {
            $supportPin = str_pad((string)(($uid * 37 + 1289) % 10000), 4, '0', STR_PAD_LEFT);
        }

        // Expiring / Active Services
        try {
            if (Capsule::schema()->hasTable('tblhosting') && Capsule::schema()->hasTable('tblproducts')) {
                $rawServices = Capsule::table('tblhosting')
                    ->join('tblproducts', 'tblhosting.packageid', '=', 'tblproducts.id')
                    ->where('tblhosting.userid', $uid)
                    ->whereIn('tblhosting.domainstatus', ['Active', 'Suspended'])
                    ->select(
                        'tblhosting.id',
                        'tblhosting.domain',
                        'tblhosting.nextduedate',
                        'tblhosting.domainstatus',
                        'tblproducts.name as product_name'
                    )
                    ->orderBy('tblhosting.nextduedate', 'asc')
                    ->limit(5)
                    ->get();

                foreach ($rawServices as $srv) {
                    $days = null;
                    $dueStr = $srv->nextduedate;
                    if ($dueStr && $dueStr !== '0000-00-00') {
                        $dueTime = strtotime($dueStr);
                        $days = (int)ceil(($dueTime - time()) / 86400);
                    }
                    $expiringServices[] = [
                        'id' => $srv->id,
                        'name' => $srv->product_name . ($srv->domain ? ' - ' . $srv->domain : ''),
                        'domain' => $srv->domain,
                        'nextduedate' => ($dueStr && $dueStr !== '0000-00-00') ? date('d/m/Y', strtotime($dueStr)) : 'N/A',
                        'days' => $days,
                        'status' => $srv->domainstatus
                    ];
                }
            }
        } catch (\Exception $e) {}

        // Expiring / Active Domains
        try {
            if (Capsule::schema()->hasTable('tbldomains')) {
                $rawDomains = Capsule::table('tbldomains')
                    ->where('userid', $uid)
                    ->where('status', 'Active')
                    ->select('id', 'domain', 'expirydate', 'status')
                    ->orderBy('expirydate', 'asc')
                    ->limit(5)
                    ->get();

                foreach ($rawDomains as $dm) {
                    $days = null;
                    $expStr = $dm->expirydate;
                    if ($expStr && $expStr !== '0000-00-00') {
                        $expTime = strtotime($expStr);
                        $days = (int)ceil(($expTime - time()) / 86400);
                    }
                    $expiringDomains[] = [
                        'id' => $dm->id,
                        'domain' => $dm->domain,
                        'expirydate' => ($expStr && $expStr !== '0000-00-00') ? date('d/m/Y', strtotime($expStr)) : 'N/A',
                        'days' => $days,
                        'status' => $dm->status
                    ];
                }
            }
        } catch (\Exception $e) {}

        // Invoices Unpaid & Overdue Amounts
        try {
            if (Capsule::schema()->hasTable('tblinvoices')) {
                $unpaidSum = Capsule::table('tblinvoices')
                    ->where('userid', $uid)
                    ->where('status', 'Unpaid')
                    ->sum('total');

                $today = date('Y-m-d');
                $overdueSum = Capsule::table('tblinvoices')
                    ->where('userid', $uid)
                    ->where('status', 'Unpaid')
                    ->where('duedate', '<', $today)
                    ->sum('total');

                $unpaidAmountFormatted = 'TK ' . number_format((float)$unpaidSum, 2) . ' BDT';
                $overdueAmountFormatted = 'TK ' . number_format((float)$overdueSum, 2) . ' BDT';
            }
        } catch (\Exception $e) {}
        // Service Counts
        $serviceCounts = ['all' => 0, 'active' => 0, 'pending' => 0, 'suspended' => 0];
        try {
            if (Capsule::schema()->hasTable('tblhosting')) {
                $serviceCounts['all'] = Capsule::table('tblhosting')->where('userid', $uid)->count();
                $serviceCounts['active'] = Capsule::table('tblhosting')->where('userid', $uid)->where('domainstatus', 'Active')->count();
                $serviceCounts['pending'] = Capsule::table('tblhosting')->where('userid', $uid)->where('domainstatus', 'Pending')->count();
                $serviceCounts['suspended'] = Capsule::table('tblhosting')->where('userid', $uid)->where('domainstatus', 'Suspended')->count();
            }
        } catch (\Exception $e) {}

        // Domain Counts
        $domainCounts = ['all' => 0, 'active' => 0, 'expired' => 0, 'pending' => 0];
        try {
            if (Capsule::schema()->hasTable('tbldomains')) {
                $domainCounts['all'] = Capsule::table('tbldomains')->where('userid', $uid)->count();
                $domainCounts['active'] = Capsule::table('tbldomains')->where('userid', $uid)->where('status', 'Active')->count();
                $domainCounts['expired'] = Capsule::table('tbldomains')->where('userid', $uid)->where('status', 'Expired')->count();
                $domainCounts['pending'] = Capsule::table('tbldomains')->where('userid', $uid)->where('status', 'Pending')->count();
            }
        } catch (\Exception $e) {}

        // Invoice Stats for 5 Stat Cards (Total, Unpaid, Paid, Cancelled, Refunded)
        $invoiceStats = [
            'totalCount' => 0, 'totalAmount' => 'TK 0.00',
            'unpaidCount' => 0, 'unpaidAmount' => 'TK 0.00',
            'paidCount' => 0, 'paidAmount' => 'TK 0.00',
            'cancelledCount' => 0, 'cancelledAmount' => 'TK 0.00',
            'refundedCount' => 0, 'refundedAmount' => 'TK 0.00'
        ];
        try {
            if (Capsule::schema()->hasTable('tblinvoices')) {
                $allInvoices = Capsule::table('tblinvoices')->where('userid', $uid)->get();
                $totAmt = 0; $unpAmt = 0; $paidAmt = 0; $cancAmt = 0; $refAmt = 0;
                $totCnt = 0; $unpCnt = 0; $paidCnt = 0; $cancCnt = 0; $refCnt = 0;

                foreach ($allInvoices as $inv) {
                    $totCnt++;
                    $totAmt += (float)$inv->total;
                    $st = strtolower($inv->status);
                    if ($st === 'unpaid') {
                        $unpCnt++;
                        $unpAmt += (float)$inv->total;
                    } elseif ($st === 'paid') {
                        $paidCnt++;
                        $paidAmt += (float)$inv->total;
                    } elseif ($st === 'cancelled') {
                        $cancCnt++;
                        $cancAmt += (float)$inv->total;
                    } elseif ($st === 'refunded') {
                        $refCnt++;
                        $refAmt += (float)$inv->total;
                    }
                }

                $invoiceStats['totalCount'] = $totCnt;
                $invoiceStats['totalAmount'] = 'TK ' . number_format($totAmt, 2);
                $invoiceStats['unpaidCount'] = $unpCnt;
                $invoiceStats['unpaidAmount'] = 'TK ' . number_format($unpAmt, 2);
                $invoiceStats['paidCount'] = $paidCnt;
                $invoiceStats['paidAmount'] = 'TK ' . number_format($paidAmt, 2);
                $invoiceStats['cancelledCount'] = $cancCnt;
                $invoiceStats['cancelledAmount'] = 'TK ' . number_format($cancAmt, 2);
                $invoiceStats['refundedCount'] = $refCnt;
                $invoiceStats['refundedAmount'] = 'TK ' . number_format($refAmt, 2);
            }
        } catch (\Exception $e) {}
    }

    return [
        'themeSettings' => $settings,
        'fbPixelCode' => $fbPixelCode,
        'googleAnalyticsCode' => $googleAnalyticsCode,
        'googleSearchConsoleCode' => $googleSearchConsoleCode,
        'clientUserInitial' => $clientUserInitial,
        'dynamicDomainPricing' => $dynamicDomainPricing,
        'expiringServices' => $expiringServices,
        'expiringDomains' => $expiringDomains,
        'supportPin' => $supportPin,
        'unpaidAmountFormatted' => $unpaidAmountFormatted,
        'overdueAmountFormatted' => $overdueAmountFormatted,
        'serviceCounts' => $serviceCounts ?? ['all' => 0, 'active' => 0, 'pending' => 0, 'suspended' => 0],
        'domainCounts' => $domainCounts ?? ['all' => 0, 'active' => 0, 'expired' => 0, 'pending' => 0],
        'invoiceStats' => $invoiceStats ?? [
            'totalCount' => 0, 'totalAmount' => 'TK 0.00',
            'unpaidCount' => 0, 'unpaidAmount' => 'TK 0.00',
            'paidCount' => 0, 'paidAmount' => 'TK 0.00',
            'cancelledCount' => 0, 'cancelledAmount' => 'TK 0.00',
            'refundedCount' => 0, 'refundedAmount' => 'TK 0.00'
        ]
    ];
});

// Inject Custom Header Code to <head>
add_hook('ClientAreaHeadOutput', 1, function ($vars) {
    $out = '';
    try {
        if (Capsule::schema()->hasTable('mod_faridpur_theme_settings')) {
            $customHeader = Capsule::table('mod_faridpur_theme_settings')
                ->where('setting', 'custom_header_code')
                ->value('value');
            if (!empty($customHeader)) {
                $out .= "\n" . $customHeader . "\n";
            }
        }
    } catch (\Exception $e) {}
    return $out;
});

// Inject Custom Footer Code before </body>
add_hook('ClientAreaFooterOutput', 1, function ($vars) {
    $out = '';
    try {
        if (Capsule::schema()->hasTable('mod_faridpur_theme_settings')) {
            $customFooter = Capsule::table('mod_faridpur_theme_settings')
                ->where('setting', 'custom_footer_code')
                ->value('value');
            if (!empty($customFooter)) {
                $out .= "\n" . $customFooter . "\n";
            }
        }
    } catch (\Exception $e) {}
    return $out;
});

