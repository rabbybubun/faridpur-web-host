<?php
/**
 * FaridpurWebHost - Shared Single Service Page Controller
 */
use WHMCS\ClientArea;

if (!defined("CLIENTAREA")) {
    define("CLIENTAREA", true);
}
require_once __DIR__ . '/init.php';

$servicesCatalog = [
    'ecommerce' => [
        'slug' => 'ecommerce',
        'url' => 'ecommerce-website.php',
        'title' => 'E-Commerce Website Development',
        'short_title' => 'E-Commerce Website',
        'category' => 'Web Development',
        'icon' => 'fas fa-shopping-cart',
        'color' => '#d97706',
        'bg' => '#fef3c7',
        'tagline' => 'Complete online store solution with bKash, Nagad, SSLCommerz & courier automation.',
        'price_from' => '৳8,500',
        'delivery' => '5–7 Working Days',
        'description' => 'Launch a high-converting online store built for Bangladesh & global customers. Includes mobile-first storefront, dynamic product variations, inventory & order management, local payment gateways, and automated invoice/SMS notifications.',
        'features' => [
            ['icon' => 'fas fa-credit-card', 'title' => 'bKash, Nagad & SSLCommerz', 'desc' => 'Seamless checkout with local mobile banking, cards, and Cash on Delivery.'],
            ['icon' => 'fas fa-truck', 'title' => 'Courier Integration', 'desc' => 'Ready for Steadfast, Pathao & RedX parcel booking directly from admin.'],
            ['icon' => 'fas fa-mobile-alt', 'title' => 'Mobile-First Design', 'desc' => 'App-like shopping experience optimized for Facebook & mobile traffic.'],
            ['icon' => 'fas fa-boxes', 'title' => 'Inventory & Variations', 'desc' => 'Manage sizes, colors, stock alerts, coupons, and flash sales easily.'],
            ['icon' => 'fas fa-chart-line', 'title' => 'Pixel & Analytics Ready', 'desc' => 'Facebook Pixel, Conversion API (CAPI), and Google Analytics 4 built-in.'],
            ['icon' => 'fas fa-shield-alt', 'title' => 'SSL & Speed Optimized', 'desc' => 'LiteSpeed caching, WebP images, and strong security hardening.'],
        ],
        'included' => [
            'Custom responsive storefront & admin dashboard',
            'Up to 50 initial products uploaded & configured',
            'bKash / Nagad / SSLCommerz gateway setup',
            'Free 1-month technical support & training',
        ],
    ],
    'landing' => [
        'slug' => 'landing',
        'url' => 'ecommerce-landing-page.php',
        'title' => 'E-Commerce Landing Page Design',
        'short_title' => 'Ecommerce Landing Page',
        'category' => 'Web Development',
        'icon' => 'fas fa-laptop-code',
        'color' => '#0284c7',
        'bg' => '#e0f2fe',
        'tagline' => 'High-converting single-product & campaign landing pages built for Facebook Ads.',
        'price_from' => '৳3,500',
        'delivery' => '2–3 Working Days',
        'description' => 'Maximize your ROAS with a distraction-free, fast-loading landing page featuring 1-step checkout right on the page—no cart friction, instant order capture, and Pixel/CAPI tracking.',
        'features' => [
            ['icon' => 'fas fa-bolt', 'title' => '1-Step Direct Checkout', 'desc' => 'Customers enter name, phone, and address directly on the landing page.'],
            ['icon' => 'fas fa-bullseye', 'title' => 'FB Pixel & CAPI Tracking', 'desc' => 'Accurate Purchase, InitiateCheckout, and ViewContent events.'],
            ['icon' => 'fas fa-tachometer-alt', 'title' => 'Ultra-Fast Load Speed', 'desc' => 'Loads in under 1.5 seconds on mobile 4G networks.'],
            ['icon' => 'fas fa-star', 'title' => 'Trust & Social Proof', 'desc' => 'Customer reviews, countdown timers, and FAQ accordions included.'],
            ['icon' => 'fas fa-phone-volume', 'title' => 'Fake Order Prevention', 'desc' => 'Phone number validation and IP/OTP protection options.'],
            ['icon' => 'fas fa-sync', 'title' => 'Easy Content Editing', 'desc' => 'Update prices, banners, and offers anytime without coding.'],
        ],
        'included' => [
            'High-converting copy layout & product gallery',
            'One-page checkout form with bKash / COD',
            'Facebook Pixel & Server-Side CAPI setup',
            'Mobile speed optimization & SSL setup',
        ],
    ],
    'newsportal' => [
        'slug' => 'newsportal',
        'url' => 'news-portal.php',
        'title' => 'News Portal Website Development',
        'short_title' => 'News Portal Website',
        'category' => 'Web Development',
        'icon' => 'fas fa-newspaper',
        'color' => '#7c3aed',
        'bg' => '#ede9fe',
        'tagline' => 'Modern Bangla & English news publishing platform with Google News SEO & ad zones.',
        'price_from' => '৳7,500',
        'delivery' => '4–6 Working Days',
        'description' => 'Built for online newspapers, regional portals, and digital magazines. Features breaking news ticker, category blocks, reporter accounts, photo/video galleries, and Google AdSense-ready ad slots.',
        'features' => [
            ['icon' => 'fas fa-language', 'title' => 'Bangla & English Ready', 'desc' => 'Clean SolaimanLipi / Hind Siliguri typography with crisp readability.'],
            ['icon' => 'fas fa-users', 'title' => 'Multi-Reporter Roles', 'desc' => 'Separate permissions for Reporters, Sub-Editors, and Chief Editors.'],
            ['icon' => 'fas fa-ad', 'title' => 'AdSense & Sponsor Slots', 'desc' => 'Pre-built header, sidebar, and in-article advertisement placements.'],
            ['icon' => 'fas fa-search', 'title' => 'News SEO & Schema', 'desc' => 'NewsArticle structured data, XML news sitemap, and OpenGraph cards.'],
            ['icon' => 'fas fa-share-square', 'title' => 'Auto Social Sharing', 'desc' => 'Clean Facebook preview cards with custom watermarked thumbnails.'],
            ['icon' => 'fas fa-bolt', 'title' => 'High-Traffic Caching', 'desc' => 'Handles viral traffic spikes smoothly with LiteSpeed page cache.'],
        ],
        'included' => [
            'Custom news portal design with breaking news ticker',
            'Reporter & editor workflow dashboard',
            'Google News XML sitemap & SEO setup',
            'Ad management zones & analytics integration',
        ],
    ],
    'epaper' => [
        'slug' => 'epaper',
        'url' => 'news-epaper.php',
        'title' => 'News Portal E-Paper Platform',
        'short_title' => 'News Portal E-Paper',
        'category' => 'Web Development',
        'icon' => 'fas fa-file-alt',
        'color' => '#16a34a',
        'bg' => '#dcfce7',
        'tagline' => 'Digital newspaper experience with interactive area mapping, PDF archive & mobile reader.',
        'price_from' => '৳9,000',
        'delivery' => '5–7 Working Days',
        'description' => 'Publish your daily print edition online with clickable news cutouts, date-wise archive calendar, zoomable page viewer, and instant social sharing of individual articles.',
        'features' => [
            ['icon' => 'fas fa-crop-alt', 'title' => 'Interactive News Mapping', 'desc' => 'Click any news block on the newspaper page to read or share it clearly.'],
            ['icon' => 'fas fa-calendar-alt', 'title' => 'Date-Wise Archive', 'desc' => 'Readers can browse past editions by date and page number.'],
            ['icon' => 'fas fa-file-pdf', 'title' => 'PDF Download & Print', 'desc' => 'One-click full edition PDF download or single-article image clip.'],
            ['icon' => 'fas fa-mobile-alt', 'title' => 'Mobile & Pinch Zoom', 'desc' => 'Smooth responsive viewer for smartphones and tablets.'],
            ['icon' => 'fas fa-ad', 'title' => 'Sponsor Banner Zones', 'desc' => 'Monetize your e-paper header, margins, and popup slots.'],
            ['icon' => 'fas fa-upload', 'title' => 'Easy Daily Upload', 'desc' => 'Publish a new daily issue in just a few minutes from admin.'],
        ],
        'included' => [
            'Interactive e-paper reader & area-mapping tool',
            'Date archive calendar & edition manager',
            'Article crop & social share card generator',
            'Admin training & documentation',
        ],
    ],
    'itsite' => [
        'slug' => 'itsite',
        'url' => 'it-website.php',
        'title' => 'Domain, Hosting & IT Company Website',
        'short_title' => 'Domain Host & IT Site',
        'category' => 'Web Development',
        'icon' => 'fas fa-globe',
        'color' => '#0369a1',
        'bg' => '#e0f2fe',
        'tagline' => 'Professional IT agency, software firm, or hosting business website with client portal.',
        'price_from' => '৳10,000',
        'delivery' => '5–8 Working Days',
        'description' => 'Establish instant credibility for your hosting provider, digital agency, or IT company. Includes service showcases, pricing comparison tables, portfolio grid, and WHMCS/client area integration.',
        'features' => [
            ['icon' => 'fas fa-server', 'title' => 'Pricing & Plan Tables', 'desc' => 'Interactive monthly/annual toggle and feature comparison cards.'],
            ['icon' => 'fas fa-search-dollar', 'title' => 'Domain Search Widget', 'desc' => 'Live domain availability checker integrated with your billing system.'],
            ['icon' => 'fas fa-briefcase', 'title' => 'Portfolio & Case Studies', 'desc' => 'Showcase completed websites, apps, and client testimonials.'],
            ['icon' => 'fas fa-headset', 'title' => 'Ticket & WhatsApp CTA', 'desc' => 'Direct lead capture via contact forms, tickets, and WhatsApp.'],
            ['icon' => 'fas fa-paint-brush', 'title' => 'Modern Corporate UI', 'desc' => 'Clean, high-trust B2B aesthetic customized to your brand colors.'],
            ['icon' => 'fas fa-rocket', 'title' => 'SEO & Core Web Vitals', 'desc' => 'Clean semantic HTML5 for top Google PageSpeed scores.'],
        ],
        'included' => [
            'Custom corporate/hosting UI & inner pages',
            'Pricing tables & service detail pages',
            'Contact/quote form & WhatsApp integration',
            'WHMCS theme matching (optional)',
        ],
    ],
    'social' => [
        'slug' => 'social',
        'url' => 'social-media-website.php',
        'title' => 'Social Media & Online Radio Platform',
        'short_title' => 'Social Media Website',
        'category' => 'Web Development',
        'icon' => 'fas fa-share-alt',
        'color' => '#db2777',
        'bg' => '#fce7f3',
        'tagline' => 'Community networking, user feeds, and online radio streaming web platform.',
        'price_from' => '৳12,000',
        'delivery' => '7–10 Working Days',
        'description' => 'Build your own niche social network, alumni community, or online radio station website with user profiles, live feeds, groups, messaging, and continuous audio streaming.',
        'features' => [
            ['icon' => 'fas fa-users', 'title' => 'Profiles, Feeds & Groups', 'desc' => 'Members can post updates, photos, react, comment, and join groups.'],
            ['icon' => 'fas fa-broadcast-tower', 'title' => 'Live Radio Streaming', 'desc' => 'Sticky HTML5 audio player supporting Icecast/Shoutcast streams.'],
            ['icon' => 'fas fa-comments', 'title' => 'Real-Time Notifications', 'desc' => 'Instant alerts for likes, comments, friend requests, and messages.'],
            ['icon' => 'fas fa-user-shield', 'title' => 'Moderation Controls', 'desc' => 'Content reporting, user verification badges, and spam filtering.'],
            ['icon' => 'fas fa-mobile-alt', 'title' => 'PWA Mobile Ready', 'desc' => 'Installable web app experience on Android and iOS browsers.'],
            ['icon' => 'fas fa-ad', 'title' => 'Monetization Ready', 'desc' => 'Sponsored posts, membership tiers, and banner ad support.'],
        ],
        'included' => [
            'Community / radio platform setup & branding',
            'User registration, login & profile system',
            'Audio stream player or social feed engine',
            'Admin moderation dashboard & setup guide',
        ],
    ],
    'plugin' => [
        'slug' => 'plugin',
        'url' => 'wordpress-plugin.php',
        'title' => 'Custom WordPress Plugin Development',
        'short_title' => 'WordPress Plugin',
        'category' => 'Web Development',
        'icon' => 'fab fa-wordpress',
        'color' => '#dc2626',
        'bg' => '#fee2e2',
        'tagline' => 'Custom WordPress & WooCommerce plugins, payment gateways & API integrations.',
        'price_from' => '৳5,000',
        'delivery' => '3–7 Working Days',
        'description' => 'Need a feature no off-the-shelf plugin offers? We develop clean, secure, update-safe WordPress & WooCommerce plugins for payment gateways, courier APIs, custom post types, and membership workflows.',
        'features' => [
            ['icon' => 'fas fa-code', 'title' => 'Clean WP Standards', 'desc' => 'Built with WordPress coding standards, hooks, and nonces.'],
            ['icon' => 'fas fa-shopping-bag', 'title' => 'WooCommerce Extensions', 'desc' => 'Custom checkout fields, shipping rules, and payment gateways.'],
            ['icon' => 'fas fa-plug', 'title' => '3rd-Party API Sync', 'desc' => 'Connect WordPress to ERP, CRM, SMS, or courier REST APIs.'],
            ['icon' => 'fas fa-lock', 'title' => 'Security Audited', 'desc' => 'Sanitized inputs, prepared SQL queries, and capability checks.'],
            ['icon' => 'fas fa-tachometer-alt', 'title' => 'Zero Bloat Performance', 'desc' => 'Lightweight assets loaded only where needed.'],
            ['icon' => 'fas fa-life-ring', 'title' => 'Source Code & Docs', 'desc' => 'Full ownership of source code with installation instructions.'],
        ],
        'included' => [
            'Custom plugin ZIP ready to install via WP Admin',
            'Admin settings page inside WordPress',
            'Full source code ownership',
            'Compatibility testing with latest WordPress & PHP 8.x',
        ],
    ],
    'bulksms' => [
        'slug' => 'bulksms',
        'url' => 'bulk-sms.php',
        'title' => 'Bulk SMS & OTP Gateway Solutions',
        'short_title' => 'Bulk SMS',
        'category' => 'Business Solutions',
        'icon' => 'fas fa-sms',
        'color' => '#b45309',
        'bg' => '#fef3c7',
        'tagline' => 'Masking & non-masking Bulk SMS with instant OTP API & WHMCS/WooCommerce integration.',
        'price_from' => '৳500',
        'delivery' => 'Instant Activation',
        'description' => 'Reach your customers directly on their phones with high-delivery Masking & Non-Masking SMS in Bangladesh. Ideal for OTP verification, order alerts, invoice reminders, and promotional campaigns.',
        'features' => [
            ['icon' => 'fas fa-id-badge', 'title' => 'Masking & Non-Masking', 'desc' => 'Send with your brand name (Sender ID) or dedicated local numbers.'],
            ['icon' => 'fas fa-key', 'title' => 'Fast OTP Delivery', 'desc' => 'High-priority routing for login, signup, and transaction OTPs.'],
            ['icon' => 'fas fa-code', 'title' => 'REST API & Webhooks', 'desc' => 'Simple HTTP/JSON API for PHP, Laravel, WordPress, and WHMCS.'],
            ['icon' => 'fas fa-file-excel', 'title' => 'Campaign & CSV Upload', 'desc' => 'Schedule bulk promotional SMS via Excel/CSV contact lists.'],
            ['icon' => 'fas fa-language', 'title' => 'Bangla Unicode Support', 'desc' => 'Send crisp Bangla and English messages with delivery reports.'],
            ['icon' => 'fas fa-chart-bar', 'title' => 'Live Delivery Logs', 'desc' => 'Track sent, delivered, and failed SMS in real time.'],
        ],
        'included' => [
            'Web-based SMS portal with contact groups',
            'API key & sample code (PHP / WordPress / WHMCS)',
            'No expiry validity on SMS credits (selected plans)',
            '24/7 technical integration support',
        ],
    ],
    'whmcs' => [
        'slug' => 'whmcs',
        'url' => 'whmcs-solution.php',
        'title' => 'Complete WHMCS Solutions & Custom Modules',
        'short_title' => 'WHMCS Solution',
        'category' => 'Business Solutions',
        'icon' => 'fas fa-server',
        'color' => '#0284c7',
        'bg' => '#e0f2fe',
        'tagline' => 'WHMCS installation, custom themes, bKash/Nagad gateways, registrar modules & automation.',
        'price_from' => '৳5,500',
        'delivery' => '3–6 Working Days',
        'description' => 'Automate your entire web hosting and domain business with expert WHMCS setup and custom development. We build custom client area themes, local payment gateways, domain reseller APIs, and automation hooks.',
        'features' => [
            ['icon' => 'fas fa-paint-brush', 'title' => 'Custom WHMCS Themes', 'desc' => 'Modern, mobile-friendly client area & order form customization.'],
            ['icon' => 'fas fa-money-bill-wave', 'title' => 'Local Payment Gateways', 'desc' => 'bKash, Nagad, Rocket, and SSLCommerz auto-verification modules.'],
            ['icon' => 'fas fa-globe', 'title' => 'Registrar & Reseller APIs', 'desc' => 'Custom registrar modules, .BD domain automation, and DNS tools.'],
            ['icon' => 'fas fa-cogs', 'title' => 'Server & Cron Automation', 'desc' => 'cPanel/WHM, Hostinger, DirectAdmin, and daily billing cron setup.'],
            ['icon' => 'fas fa-shield-alt', 'title' => 'Security & KYC Modules', 'desc' => 'Client KYC verification, Support PIN, and 2FA hardening.'],
            ['icon' => 'fas fa-wrench', 'title' => 'Bug Fixes & Upgrades', 'desc' => 'Safe WHMCS version upgrades, PHP 8 compatibility, and debugging.'],
        ],
        'included' => [
            'Full WHMCS configuration & security hardening',
            'Payment gateway & server provisioning setup',
            'Automated email & invoice templates',
            'Post-delivery support & troubleshooting',
        ],
    ],
    'graphics' => [
        'slug' => 'graphics',
        'url' => 'graphics-design.php',
        'title' => 'Graphics Design & Brand Identity',
        'short_title' => 'Graphics Design',
        'category' => 'Business Solutions',
        'icon' => 'fas fa-paint-brush',
        'color' => '#7c3aed',
        'bg' => '#ede9fe',
        'tagline' => 'Creative logos, social media ad creatives, banners & complete brand visuals.',
        'price_from' => '৳1,500',
        'delivery' => '1–3 Working Days',
        'description' => 'Stand out from the crowd with memorable visual branding. We design modern logos, Facebook/Instagram ad creatives, YouTube thumbnails, product packaging, and corporate stationery.',
        'features' => [
            ['icon' => 'fas fa-vector-square', 'title' => 'Logo & Brand Identity', 'desc' => 'Minimalist, scalable vector logos with color & typography guide.'],
            ['icon' => 'fas fa-bullhorn', 'title' => 'Social Media Creatives', 'desc' => 'Scroll-stopping Facebook & Instagram ad banners and carousels.'],
            ['icon' => 'fas fa-desktop', 'title' => 'UI/UX Web Banners', 'desc' => 'Hero sliders, promotional popups, and e-commerce product graphics.'],
            ['icon' => 'fas fa-print', 'title' => 'Print & Packaging', 'desc' => 'Business cards, flyers, brochures, and product labels in CMYK.'],
            ['icon' => 'fas fa-sync-alt', 'title' => 'Unlimited Revisions', 'desc' => 'Refinements until you are 100% satisfied with the final look.'],
            ['icon' => 'fas fa-file-archive', 'title' => 'All Source Files', 'desc' => 'Delivered in AI, PSD, SVG, PNG, and print-ready PDF formats.'],
        ],
        'included' => [
            'Multiple initial design concepts to choose from',
            'High-resolution PNG/JPG + vector source files',
            'Social media profile & cover sizing',
            'Fast turnaround & revision support',
        ],
    ],
    'software' => [
        'slug' => 'software',
        'url' => 'software-development.php',
        'title' => 'Custom Software Development',
        'short_title' => 'Software',
        'category' => 'Business Solutions',
        'icon' => 'fas fa-code',
        'color' => '#059669',
        'bg' => '#dcfce7',
        'tagline' => 'Custom web & desktop software: POS, Inventory, School, Hospital & ERP solutions.',
        'price_from' => '৳15,000',
        'delivery' => '10–21 Working Days',
        'description' => 'Automate your business operations with tailor-made cloud or local software. We build POS & Inventory systems, School/Coaching Management, Diagnostic/Hospital billing, and custom CRM/ERP portals.',
        'features' => [
            ['icon' => 'fas fa-cash-register', 'title' => 'POS & Inventory System', 'desc' => 'Barcode billing, stock alerts, profit/loss reports, and multi-branch sync.'],
            ['icon' => 'fas fa-graduation-cap', 'title' => 'School & Institute ERP', 'desc' => 'Student admission, attendance, fee collection, and automated result cards.'],
            ['icon' => 'fas fa-hospital', 'title' => 'Clinic & Diagnostic', 'desc' => 'Patient queue, test reports, doctor commission, and pharmacy billing.'],
            ['icon' => 'fas fa-user-lock', 'title' => 'Role-Based Access', 'desc' => 'Granular staff permissions, audit logs, and automated cloud backups.'],
            ['icon' => 'fas fa-sms', 'title' => 'SMS & PDF Invoices', 'desc' => 'Automatic payment receipts via thermal/A4 PDF and SMS alerts.'],
            ['icon' => 'fas fa-cloud', 'title' => 'Cloud or Local Server', 'desc' => 'Access securely from anywhere or deploy on your office server.'],
        ],
        'included' => [
            'Requirement analysis & custom database architecture',
            'Full web/cloud software deployment & SSL',
            'Staff training & user manual',
            'Dedicated maintenance & SLA support',
        ],
    ],
];

$slug = isset($serviceSlug) ? $serviceSlug : trim($_GET['s'] ?? 'ecommerce');
if (!isset($servicesCatalog[$slug])) {
    $slug = 'ecommerce';
}

$service = $servicesCatalog[$slug];
$relatedServices = array_values(array_filter($servicesCatalog, function($item) use ($slug) {
    return $item['slug'] !== $slug;
}));
$relatedServices = array_slice($relatedServices, 0, 4);

$ca = new ClientArea();
$ca->setPageTitle($service['title'] . " | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', 'Home');
$ca->addToBreadCrumb('services.php', 'Services');
$ca->addToBreadCrumb($service['url'], $service['short_title']);
$ca->initPage();

$ca->assign('service', $service);
$ca->assign('relatedServices', $relatedServices);
$ca->assign('templatefile', 'service-detail');
$ca->setTemplate('service-detail');
$ca->output();
