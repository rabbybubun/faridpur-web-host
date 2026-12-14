<?php
/**
 * Faridpur Web Host - Robots.txt Validator & Crawler Directive Auditor Tool
 * Fetches, parses, and validates robots.txt for Googlebot, Bingbot, and checks sitemap links
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Robots.txt Validator & Checker - Audit Crawler Directives | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('robots-checker.php', 'Robots.txt Validator');
$ca->initPage();

function sanitizeRobotsUrl($input) {
    $d = trim($input);
    $d = preg_replace('#^https?://#i', '', $d);
    $d = preg_replace('#/.*$#', '', $d);
    return strtolower(trim($d));
}

$searchedDomain = '';
$robotsData = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['domain'])) {
    $raw = $_POST['domain'] ?? $_GET['domain'] ?? '';
    $searchedDomain = sanitizeRobotsUrl($raw);

    if (empty($searchedDomain)) {
        $error = 'Please enter a valid domain name (e.g. faridpurwebhost.com).';
    } else {
        $robotsUrl = 'https://' . $searchedDomain . '/robots.txt';

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $robotsUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Googlebot/2.1'
        ]);

        $content = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 404 || $content === false || empty(trim($content))) {
            $robotsData = [
                'exists' => false,
                'httpCode' => $httpCode,
                'url' => $robotsUrl,
                'content' => '',
                'disallows' => [],
                'allows' => [],
                'sitemaps' => [],
                'blocksAll' => false
            ];
        } else {
            $lines = explode("\n", $content);
            $disallows = [];
            $allows = [];
            $sitemaps = [];
            $blocksAll = false;

            foreach ($lines as $line) {
                $line = trim($line);
                if (preg_match('/^Disallow:\s*(.*)$/i', $line, $m)) {
                    $val = trim($m[1]);
                    $disallows[] = $val;
                    if ($val === '/') {
                        $blocksAll = true;
                    }
                } elseif (preg_match('/^Allow:\s*(.*)$/i', $line, $m)) {
                    $allows[] = trim($m[1]);
                } elseif (preg_match('/^Sitemap:\s*(.*)$/i', $line, $m)) {
                    $sitemaps[] = trim($m[1]);
                }
            }

            $robotsData = [
                'exists' => true,
                'httpCode' => $httpCode,
                'url' => $robotsUrl,
                'content' => $content,
                'disallows' => $disallows,
                'allows' => $allows,
                'sitemaps' => $sitemaps,
                'blocksAll' => $blocksAll
            ];
        }
    }
}

$ca->assign('searchedDomain', $searchedDomain);
$ca->assign('robotsData', $robotsData);
$ca->assign('error', $error);

$ca->setTemplate('robots-checker');
$ca->output();
