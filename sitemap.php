<?php
/**
 * Dynamic XML Sitemap Generator for Faridpur Web Host
 * Automatically queries and indexes:
 * - Core company & legal pages
 * - Domain ordering & BTCL .BD portal
 * - All 24 Webmaster & Network Diagnostic Tools
 * - All WHMCS Product Groups (Web Hosting, NVMe, etc.)
 * - All Knowledgebase Categories & 63+ Bilingual Articles
 * - All Published Announcements
 *
 * Automatically saves a synchronized copy to sitemap.xml on disk.
 */

use WHMCS\Database\Capsule;

// Function to generate the sitemap XML string
function generateFaridpurSitemapXml() {
    $baseUrl = 'https://faridpurwebhost.com';
    $today = date('Y-m-d') . 'T00:00:00+00:00';
    $urls = [];

    $addUrl = function($loc, $priority = 0.8, $changefreq = 'weekly', $lastmod = null) use (&$urls, $baseUrl, $today) {
        if (strpos($loc, 'http') !== 0) {
            $loc = $baseUrl . '/' . ltrim($loc, '/');
        }
        $urls[] = [
            'loc' => $loc,
            'lastmod' => $lastmod ?: $today,
            'changefreq' => $changefreq,
            'priority' => number_format((float)$priority, 2, '.', '')
        ];
    };

    // 1. Core & Company Pages
    $addUrl('/', 1.00, 'daily');
    $addUrl('/web-hosting.php', 0.95, 'daily');
    $addUrl('/ecommerce-hosting.php', 0.95, 'daily');
    $addUrl('/bd-domain.php', 0.95, 'daily');
    $addUrl('/reseller_domain_pricing.php', 0.90, 'daily');
    $addUrl('/whois.php', 0.90, 'daily');
    $addUrl('/tools.php', 0.90, 'weekly');
    $addUrl('/about.php', 0.80, 'monthly');
    $addUrl('/contact.php', 0.80, 'monthly');
    $addUrl('/privacy.php', 0.50, 'monthly');
    $addUrl('/terms.php', 0.50, 'monthly');
    $addUrl('/refund.php', 0.50, 'monthly');
    $addUrl('/cart.php?a=add&domain=register', 0.85, 'weekly');
    $addUrl('/cart.php?a=add&domain=transfer', 0.85, 'weekly');

    // 2. Standalone Diagnostic & SEO Tools
    $toolsList = [
        'ip-lookup.php', 'dns-lookup.php', 'ssl-checker.php', 'speed-test.php',
        'headers.php', 'ping-test.php', 'dns-propagation.php', 'domain-availability.php',
        'domain-generator.php', 'email-health.php', 'security-headers.php', 'seo-checker.php',
        'sitemap-checker.php', 'ssl-expiry.php', 'tech-stack.php', 'traceroute.php',
        'uptime-checker.php', 'blacklist-checker.php', 'port-checker.php', 'http-status.php',
        'hosting-ip.php', 'redirect-checker.php', 'robots-checker.php', 'mx-lookup.php'
    ];
    foreach ($toolsList as $tFile) {
        $filePath = __DIR__ . '/' . $tFile;
        $mod = file_exists($filePath) ? date('c', filemtime($filePath)) : null;
        $addUrl('/' . $tFile, 0.85, 'weekly', $mod);
    }

    // Connect to Database if WHMCS Capsule is not booted
    $dbConnected = false;
    if (class_exists('\WHMCS\Database\Capsule')) {
        try {
            Capsule::connection();
            $dbConnected = true;
        } catch (\Throwable $e) {
            $dbConnected = false;
        }
    }

    if (!$dbConnected && file_exists(__DIR__ . '/configuration.php')) {
        try {
            if (!defined('WHMCS')) {
                define('WHMCS', true);
            }
            require_once __DIR__ . '/configuration.php';
            require_once __DIR__ . '/vendor/autoload.php';
            $capsule = new Capsule();
            $capsule->addConnection([
                'driver'    => 'mysql',
                'host'      => $db_host,
                'database'  => $db_name,
                'username'  => $db_username,
                'password'  => $db_password,
                'charset'   => 'utf8',
                'collation' => 'utf8_unicode_ci',
                'prefix'    => '',
            ]);
            $capsule->setAsGlobal();
            $capsule->bootEloquent();
            $dbConnected = true;
        } catch (\Throwable $e) {
            $dbConnected = false;
        }
    }

    if ($dbConnected) {
        // 3. WHMCS Product Groups (Hosting packages)
        try {
            $prodGroups = Capsule::table('tblproductgroups')->where('hidden', 0)->get();
            foreach ($prodGroups as $pg) {
                $mod = !empty($pg->updated_at) ? date('c', strtotime($pg->updated_at)) : null;
                $groupSlug = !empty($pg->slug) ? $pg->slug : (!empty($pg->name) ? trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', strtolower($pg->name)), '-') : $pg->id);
                $addUrl('/index.php?rp=/store/' . $groupSlug, 0.85, 'weekly', $mod);
            }
        } catch (\Throwable $e) {}

        // 4. Knowledgebase Hub & Categories
        $addUrl('/index.php?rp=/knowledgebase', 0.90, 'daily');
        try {
            $kbCats = Capsule::table('tblknowledgebasecats')
                ->where('parentid', 0)
                ->where(function($q) {
                    $q->where('hidden', 0)->orWhere('hidden', '')->orWhereNull('hidden');
                })
                ->get();
            foreach ($kbCats as $c) {
                $catSlug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $c->name), '-');
                if (empty($catSlug)) $catSlug = 'category';
                $addUrl('/index.php?rp=/knowledgebase/' . $c->id . '/' . $catSlug, 0.80, 'weekly');
            }
        } catch (\Throwable $e) {}

        // 5. Knowledgebase Articles (All 63+ articles)
        try {
            $articles = Capsule::table('tblknowledgebase')
                ->where('parentid', 0)
                ->where(function($q) {
                    $q->where('private', 0)->orWhere('private', '')->orWhereNull('private')->orWhere('private', 'off');
                })
                ->orderBy('id', 'asc')
                ->get();

            foreach ($articles as $art) {
                $slug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $art->title), '-');
                if (empty($slug)) $slug = 'article';
                $addUrl('/index.php?rp=/knowledgebase/' . $art->id . '/' . $slug . '.html', 0.80, 'weekly');
            }
        } catch (\Throwable $e) {}

        // 6. Announcements
        $addUrl('/index.php?rp=/announcements', 0.85, 'daily');
        try {
            $announcements = Capsule::table('tblannouncements')
                ->where('published', 1)
                ->where('parentid', 0)
                ->get();
            foreach ($announcements as $ann) {
                $slug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $ann->title), '-');
                if (empty($slug)) $slug = 'announcement';
                $mod = !empty($ann->date) ? date('c', strtotime($ann->date)) : null;
                $addUrl('/index.php?rp=/announcements/' . $ann->id . '/' . $slug . '.html', 0.75, 'weekly', $mod);
            }
        } catch (\Throwable $e) {}
    }

    // Build XML Document
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
    $xml .= '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
    $xml .= '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9' . "\n";
    $xml .= '        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";

    foreach ($urls as $u) {
        $xml .= "    <url>\n";
        $xml .= "        <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
        $xml .= "        <lastmod>" . htmlspecialchars($u['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
        $xml .= "        <changefreq>" . htmlspecialchars($u['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
        $xml .= "        <priority>" . htmlspecialchars($u['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
        $xml .= "    </url>\n";
    }

    $xml .= "</urlset>\n";

    return $xml;
}

// Generate XML and write to disk if executed directly
if (!defined('WHMCS_HOOK_SITEMAP')) {
    $sitemapXml = generateFaridpurSitemapXml();

    // Auto-Sync: write fresh sitemap.xml to disk
    $diskSitemap = __DIR__ . '/sitemap.xml';
    @file_put_contents($diskSitemap, $sitemapXml);

    // Output HTTP response
    if (!headers_sent()) {
        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
    }

    echo $sitemapXml;
}
