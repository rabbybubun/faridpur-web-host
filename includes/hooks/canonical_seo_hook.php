<?php
/**
 * Faridpur Web Host - Advanced Canonical SEO Engine
 * Ensures every single page, knowledgebase article, announcement, tool, and product
 * outputs an exact, authoritative self-referencing canonical URL.
 * Solves Google Search Console "Duplicate without user-selected canonical" & "Page with redirect".
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('ClientAreaPage', 10, function ($vars) {
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
    if ($host === 'www.faridpurwebhost.com') {
        header("Location: https://faridpurwebhost.com" . $reqUri, true, 301);
        exit;
    }
    $reqPath = parse_url($reqUri, PHP_URL_PATH);
    if ($reqPath === '/ecommerce-hosting.php') {
        header("Location: https://faridpurwebhost.com/web-hosting.php", true, 301);
        exit;
    }
    if ($reqPath === '/domain-checker.php') {
        header("Location: https://faridpurwebhost.com/domain.php", true, 301);
        exit;
    }

    $baseUrl = 'https://faridpurwebhost.com';
    $template = isset($vars['templatefile']) ? $vars['templatefile'] : '';
    $filename = isset($vars['filename']) ? $vars['filename'] : '';

    // If canonical is already explicitly set by tools_seo_hook and is valid, preserve it
    if (!empty($vars['canonicalUrl']) && $vars['canonicalUrl'] !== $baseUrl . '/index.php') {
        return ['canonicalUrl' => $vars['canonicalUrl']];
    }

    $canonicalUrl = '';

    // 1. Homepage & Root
    if ($template === 'homepage' || $filename === 'index' && empty($_SERVER['QUERY_STRING'])) {
        $canonicalUrl = $baseUrl . '/';
    }

    // 2. Knowledgebase Article View
    elseif ($template === 'knowledgebasearticle' || !empty($vars['kbarticle']['id'])) {
        $artId = (int)($vars['kbarticle']['id'] ?? $_REQUEST['id'] ?? 0);
        $title = $vars['kbarticle']['title'] ?? '';
        if (empty($title) && $artId > 0) {
            $art = Capsule::table('tblknowledgebase')->where('id', $artId)->first();
            $title = $art ? $art->title : '';
        }
        $slug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $title), '-');
        if (empty($slug)) $slug = 'article';
        $canonicalUrl = $baseUrl . "/index.php?rp=/knowledgebase/{$artId}/{$slug}.html";
    }

    // 3. Knowledgebase Category View
    elseif ($template === 'knowledgebasecat' || !empty($vars['kbcurrentcat']['id'])) {
        $catId = (int)($vars['kbcurrentcat']['id'] ?? $_REQUEST['id'] ?? 0);
        $name = $vars['kbcurrentcat']['name'] ?? '';
        if (empty($name) && $catId > 0) {
            $cat = Capsule::table('tblknowledgebasecats')->where('id', $catId)->first();
            $name = $cat ? $cat->name : '';
        }
        $slug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $name), '-');
        if (empty($slug)) $slug = 'category';
        $canonicalUrl = $baseUrl . "/index.php?rp=/knowledgebase/{$catId}/{$slug}";
    }

    // 4. Knowledgebase Root
    elseif ($template === 'knowledgebase') {
        $canonicalUrl = $baseUrl . '/index.php?rp=/knowledgebase';
    }

    // 5. Single Announcement View
    elseif ($template === 'viewannouncement' || (!empty($vars['id']) && $template === 'announcements')) {
        $annId = (int)($vars['id'] ?? $_REQUEST['id'] ?? 0);
        $title = $vars['title'] ?? '';
        if (empty($title) && $annId > 0) {
            $ann = Capsule::table('tblannouncements')->where('id', $annId)->first();
            $title = $ann ? $ann->title : '';
        }
        $slug = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', $title), '-');
        if (empty($slug)) $slug = 'announcement';
        $canonicalUrl = $baseUrl . "/index.php?rp=/announcements/{$annId}/{$slug}.html";
    }

    // 6. Announcements List
    elseif ($template === 'announcements') {
        $canonicalUrl = $baseUrl . '/index.php?rp=/announcements';
    }

    // 7. Contact Us
    elseif ($template === 'contact' || $filename === 'contact') {
        $canonicalUrl = $baseUrl . '/contact.php';
    }

    // 8. Order / Cart Pages
    elseif ($filename === 'cart') {
        if (!empty($_REQUEST['gid'])) {
            $canonicalUrl = $baseUrl . '/cart.php?gid=' . (int)$_REQUEST['gid'];
        } elseif (!empty($_REQUEST['a']) && $_REQUEST['a'] === 'add') {
            $domAction = $_REQUEST['domain'] ?? '';
            if ($domAction === 'register' || $domAction === 'transfer') {
                $canonicalUrl = $baseUrl . '/cart.php?a=add&domain=' . $domAction;
            }
        }
    }

    // 9. Standalone Tools & Pages in root
    elseif (!empty($filename) && file_exists(ROOTDIR . '/' . $filename . '.php') && $filename !== 'index') {
        $canonicalUrl = $baseUrl . '/' . $filename . '.php';
    }

    // 10. Fallback for clean URL
    if (empty($canonicalUrl)) {
        $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
        // Strip tracking query parameters
        $cleanPath = preg_replace('/(\?|&)(fbclid|gclid|utm_[a-z]+|token|currency|session)=[^&]*/i', '', $reqUri);
        $cleanPath = rtrim($cleanPath, '?&');
        if ($cleanPath === '/index.php' || empty($cleanPath)) {
            $canonicalUrl = $baseUrl . '/';
        } else {
            $canonicalUrl = $baseUrl . $cleanPath;
        }
    }

    return [
        'canonicalUrl' => $canonicalUrl
    ];
});
