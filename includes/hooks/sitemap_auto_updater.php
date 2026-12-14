<?php
/**
 * Faridpur Web Host - 24-Hour Automated Sitemap & LLMs Auto-Updater Hook
 * 
 * Automatically regenerates /sitemap.xml, /llms.txt, /llms-full.txt, and /.well-known/llms.txt:
 * - Every 24 hours automatically (via WHMCS DailyCronJob & 24h freshness check)
 * - Whenever a Knowledgebase article is added, edited, or deleted
 * - Whenever an Announcement is added, edited, or deleted
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function updateFaridpurSitemapAndLlmsOnDisk() {
    try {
        $rootDir = defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 2);
        $automationScript = $rootDir . '/cron_update_sitemap_and_llms.php';
        
        if (file_exists($automationScript)) {
            require_once $automationScript;
            if (function_exists('executeFaridpurAutomation')) {
                executeFaridpurAutomation($rootDir, false);
                return;
            }
        }

        // Fallback directly to sitemap.php if generator script is pending
        $sitemapScript = $rootDir . '/sitemap.php';
        if (file_exists($sitemapScript)) {
            if (!defined('WHMCS_HOOK_SITEMAP')) {
                define('WHMCS_HOOK_SITEMAP', true);
            }
            require_once $sitemapScript;
            if (function_exists('generateFaridpurSitemapXml')) {
                $xml = generateFaridpurSitemapXml();
                @file_put_contents($rootDir . '/sitemap.xml', $xml);
            }
        }
    } catch (\Throwable $e) {
        // Fail quietly so WHMCS operations are never interrupted
    }
}

// 1. Knowledgebase Hooks
add_hook('KnowledgebaseArticleAdd', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

add_hook('KnowledgebaseArticleEdit', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

add_hook('KnowledgebaseArticleDelete', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

// 2. Announcement Hooks
add_hook('AnnouncementAdd', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

add_hook('AnnouncementEdit', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

add_hook('AnnouncementDelete', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

// 3. Daily Automation Cron Hook (Fires every 24 hours on WHMCS cron)
add_hook('DailyCronJob', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

add_hook('AfterCronJob', 1, function($vars) {
    updateFaridpurSitemapAndLlmsOnDisk();
});

// 4. 24-Hour Freshness Guard (Ensures files are NEVER older than 24 hours even if cron is delayed)
add_hook('ClientAreaPage', 100, function($vars) {
    static $checked = false;
    if ($checked) return;
    $checked = true;

    $rootDir = defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 2);
    $llmsFile = $rootDir . '/llms.txt';
    $now = time();

    // If missing or older than 24 hours (86400 seconds), refresh immediately
    if (!file_exists($llmsFile) || ($now - filemtime($llmsFile)) >= 86400) {
        updateFaridpurSitemapAndLlmsOnDisk();
    }
});
