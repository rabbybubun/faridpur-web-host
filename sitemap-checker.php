<?php
/**
 * Faridpur Web Host - XML Sitemap Validator & URL Counter Tool
 * Validates XML sitemap formatting, counts indexed URLs, and checks sitemap index hierarchies
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("XML Sitemap Validator & Checker - Audit Sitemaps & URLs | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('sitemap-checker.php', 'Sitemap Checker');
$ca->initPage();

function sanitizeSitemapUrl($input) {
    $url = trim($input);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    if (strpos($url, '.xml') === false && !preg_match('#/sitemap#i', $url)) {
        $url = rtrim($url, '/') . '/sitemap.xml';
    }
    return $url;
}

$searchedUrl = '';
$sitemapData = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['url'])) {
    $raw = $_POST['url'] ?? $_GET['url'] ?? '';
    $searchedUrl = sanitizeSitemapUrl($raw);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $searchedUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) FaridpurWebHost-SitemapChecker/2.0'
    ]);

    $xmlRaw = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 404 || empty($xmlRaw)) {
        $error = "Could not fetch XML sitemap at \"{$searchedUrl}\" (HTTP {$httpCode}).";
    } else {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlRaw);
        $errors = libxml_get_errors();
        libxml_clear_errors();

        if ($xml === false) {
            $error = 'Invalid XML format in sitemap. XML parsing errors encountered.';
        } else {
            $isIndex = ($xml->getName() === 'sitemapindex');
            $sampleUrls = [];

            if ($isIndex) {
                $totalItems = count($xml->sitemap);
                foreach ($xml->sitemap as $sm) {
                    if (count($sampleUrls) < 10) {
                        $sampleUrls[] = [
                            'loc' => (string)$sm->loc,
                            'lastmod' => (string)$sm->lastmod ?: 'N/A'
                        ];
                    }
                }
            } else {
                $totalItems = count($xml->url);
                foreach ($xml->url as $u) {
                    if (count($sampleUrls) < 10) {
                        $sampleUrls[] = [
                            'loc' => (string)$u->loc,
                            'lastmod' => (string)$u->lastmod ?: 'N/A',
                            'priority' => (string)$u->priority ?: 'N/A'
                        ];
                    }
                }
            }

            $sitemapData = [
                'url' => $searchedUrl,
                'httpCode' => $httpCode,
                'isIndex' => $isIndex,
                'type' => $isIndex ? 'Sitemap Index File' : 'Standard URL Sitemap',
                'totalItems' => $totalItems,
                'sampleUrls' => $sampleUrls,
                'fileSizeKb' => round(strlen($xmlRaw) / 1024, 1)
            ];
        }
    }
}

$ca->assign('searchedUrl', $searchedUrl);
$ca->assign('sitemapData', $sitemapData);
$ca->assign('error', $error);

$ca->setTemplate('sitemap-checker');
$ca->output();
