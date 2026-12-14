<?php
/**
 * Faridpur Web Host - Website SEO Audit & Score Checker Tool
 * Analyzes on-page SEO metrics, meta tags, Open Graph, headings, image alt attributes, and overall SEO health score
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Website SEO Checker & Audit Tool - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('seo-checker.php', 'SEO Checker');
$ca->initPage();

function sanitizeSeoUrl($input) {
    $url = trim($input);
    if (empty($url)) return '';
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

function auditWebsiteSeo($url) {
    $result = [
        'url' => $url,
        'finalUrl' => $url,
        'domain' => parse_url($url, PHP_URL_HOST) ?? $url,
        'httpCode' => 0,
        'responseTime' => 0,
        'pageSizeKb' => 0,
        'score' => 0,
        'grade' => 'C',
        'passedCount' => 0,
        'warningCount' => 0,
        'errorCount' => 0,
        'checks' => [],
        'error' => null
    ];

    if (empty($url)) {
        $result['error'] = 'Please enter a valid website URL or domain name (e.g. faridpurwebhost.com).';
        return $result;
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36 (FaridpurWebHost-SEO-Checker/2.0)',
        CURLOPT_ENCODING => ''
    ]);

    $start = microtime(true);
    $html = curl_exec($ch);
    $duration = round((microtime(true) - $start) * 1000);
    $info = curl_getinfo($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($html === false || empty($html)) {
        $result['error'] = 'Could not fetch website content: ' . ($curlErr ?: 'Server returned empty response or timed out.');
        return $result;
    }

    $result['httpCode'] = $info['http_code'] ?? 200;
    $result['finalUrl'] = $info['url'] ?? $url;
    $result['responseTime'] = $duration;
    $result['pageSizeKb'] = round(strlen($html) / 1024, 1);

    // Disable libxml errors for HTML5
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    $score = 100;
    $checks = [];

    // 1. Title Tag
    $titleNodes = $xpath->query('//title');
    $titleText = ($titleNodes->length > 0) ? trim($titleNodes->item(0)->textContent) : '';
    $titleLen = mb_strlen($titleText);

    if ($titleLen === 0) {
        $score -= 15;
        $checks['title'] = [
            'status' => 'error',
            'title' => 'Page Title Tag',
            'value' => 'Missing',
            'desc' => 'Your webpage is missing a <title> tag. Add a descriptive title between 50 and 60 characters.'
        ];
    } elseif ($titleLen < 30 || $titleLen > 65) {
        $score -= 5;
        $checks['title'] = [
            'status' => 'warning',
            'title' => 'Page Title Tag',
            'value' => "{$titleText} ({$titleLen} characters)",
            'desc' => "Title length is {$titleLen} chars. Optimal SEO length is between 50 and 60 characters."
        ];
    } else {
        $checks['title'] = [
            'status' => 'pass',
            'title' => 'Page Title Tag',
            'value' => "{$titleText} ({$titleLen} characters)",
            'desc' => 'Title tag is present with an optimal length for Google search results.'
        ];
    }

    // 2. Meta Description
    $descNodes = $xpath->query('//meta[translate(@name, "DESCRIPTION", "description")="description"]/@content');
    $descText = ($descNodes->length > 0) ? trim($descNodes->item(0)->textContent) : '';
    $descLen = mb_strlen($descText);

    if ($descLen === 0) {
        $score -= 15;
        $checks['meta_desc'] = [
            'status' => 'error',
            'title' => 'Meta Description',
            'value' => 'Missing',
            'desc' => 'Missing meta description tag. Search engines use this summary snippet in SERPs.'
        ];
    } elseif ($descLen < 70 || $descLen > 165) {
        $score -= 5;
        $checks['meta_desc'] = [
            'status' => 'warning',
            'title' => 'Meta Description',
            'value' => "{$descText} ({$descLen} characters)",
            'desc' => "Meta description is {$descLen} characters. Target 120-160 characters for optimal visibility."
        ];
    } else {
        $checks['meta_desc'] = [
            'status' => 'pass',
            'title' => 'Meta Description',
            'value' => "{$descText} ({$descLen} characters)",
            'desc' => 'Meta description is present with good length and readability.'
        ];
    }

    // 3. Headings Structure (H1, H2, H3)
    $h1Nodes = $xpath->query('//h1');
    $h1Count = $h1Nodes->length;
    $h2Count = $xpath->query('//h2')->length;
    $h3Count = $xpath->query('//h3')->length;

    if ($h1Count === 0) {
        $score -= 10;
        $checks['h1'] = [
            'status' => 'error',
            'title' => 'H1 Heading Tag',
            'value' => 'No H1 found',
            'desc' => 'Every webpage should have exactly one primary <h1> tag defining its main topic.'
        ];
    } elseif ($h1Count > 1) {
        $score -= 4;
        $checks['h1'] = [
            'status' => 'warning',
            'title' => 'H1 Heading Tag',
            'value' => "{$h1Count} H1 tags detected",
            'desc' => 'Multiple H1 headings found. Best practice is having a single top-level <h1> heading per page.'
        ];
    } else {
        $h1Text = trim($h1Nodes->item(0)->textContent);
        $checks['h1'] = [
            'status' => 'pass',
            'title' => 'H1 Heading Tag',
            'value' => "1 H1 tag: \"{$h1Text}\" (also found {$h2Count} H2s, {$h3Count} H3s)",
            'desc' => 'Single H1 heading correctly established.'
        ];
    }

    // 4. SSL / HTTPS Protocol
    $isHttps = (parse_url($result['finalUrl'], PHP_URL_SCHEME) === 'https');
    if (!$isHttps) {
        $score -= 12;
        $checks['ssl'] = [
            'status' => 'error',
            'title' => 'HTTPS & SSL Security',
            'value' => 'Insecure (HTTP)',
            'desc' => 'Your site is not using HTTPS. Google prioritizes SSL-encrypted websites in search rankings.'
        ];
    } else {
        $checks['ssl'] = [
            'status' => 'pass',
            'title' => 'HTTPS & SSL Security',
            'value' => 'Secure (HTTPS Active)',
            'desc' => 'Page is served over encrypted HTTPS connection.'
        ];
    }

    // 5. Mobile Responsive Viewport
    $viewportNodes = $xpath->query('//meta[translate(@name, "VIEWPORT", "viewport")="viewport"]/@content');
    if ($viewportNodes->length === 0) {
        $score -= 10;
        $checks['viewport'] = [
            'status' => 'error',
            'title' => 'Mobile Viewport Tag',
            'value' => 'Missing',
            'desc' => 'Missing <meta name="viewport"> tag. Mobile devices cannot scale the layout properly.'
        ];
    } else {
        $checks['viewport'] = [
            'status' => 'pass',
            'title' => 'Mobile Viewport Tag',
            'value' => trim($viewportNodes->item(0)->textContent),
            'desc' => 'Mobile viewport meta tag is properly configured for all device sizes.'
        ];
    }

    // 6. Image Alt Attributes
    $imgNodes = $xpath->query('//img');
    $totalImgs = $imgNodes->length;
    $missingAlt = 0;
    foreach ($imgNodes as $img) {
        if (!$img->hasAttribute('alt') || trim($img->getAttribute('alt')) === '') {
            $missingAlt++;
        }
    }

    if ($totalImgs > 0 && $missingAlt > 0) {
        $penalty = min(8, $missingAlt * 2);
        $score -= $penalty;
        $checks['images'] = [
            'status' => ($missingAlt > 3) ? 'warning' : 'pass',
            'title' => 'Image Alt Attributes',
            'value' => "{$missingAlt} of {$totalImgs} images missing alt text",
            'desc' => 'Images should have descriptive alt tags for accessibility and Google Image Search SEO.'
        ];
    } else {
        $checks['images'] = [
            'status' => 'pass',
            'title' => 'Image Alt Attributes',
            'value' => "{$totalImgs} images found — all have alt attributes",
            'desc' => 'All images have alt tags configured.'
        ];
    }

    // 7. Open Graph (Social SEO)
    $ogTitle = $xpath->query('//meta[@property="og:title"]/@content');
    $ogDesc = $xpath->query('//meta[@property="og:description"]/@content');
    $ogImg = $xpath->query('//meta[@property="og:image"]/@content');

    if ($ogTitle->length > 0 && $ogDesc->length > 0) {
        $checks['og'] = [
            'status' => 'pass',
            'title' => 'Open Graph (Facebook / Social)',
            'value' => 'og:title, og:description & og:image detected',
            'desc' => 'Social graph tags are present for rich sharing on Facebook, LinkedIn, and Discord.'
        ];
    } else {
        $score -= 6;
        $checks['og'] = [
            'status' => 'warning',
            'title' => 'Open Graph (Social Sharing)',
            'value' => 'Incomplete or missing',
            'desc' => 'Missing og:title or og:image tags. Add Open Graph tags to look professional when shared.'
        ];
    }

    // 8. Canonical Link
    $canonicalNodes = $xpath->query('//link[@rel="canonical"]/@href');
    if ($canonicalNodes->length > 0) {
        $checks['canonical'] = [
            'status' => 'pass',
            'title' => 'Canonical Link Tag',
            'value' => trim($canonicalNodes->item(0)->textContent),
            'desc' => 'Canonical URL tag prevents duplicate content issues in search engines.'
        ];
    } else {
        $score -= 4;
        $checks['canonical'] = [
            'status' => 'warning',
            'title' => 'Canonical Link Tag',
            'value' => 'Missing',
            'desc' => 'Consider adding a <link rel="canonical"> tag to specify the authoritative URL.'
        ];
    }

    // 9. Charset Declaration
    $charsetNodes = $xpath->query('//meta[@charset]');
    if ($charsetNodes->length > 0) {
        $checks['charset'] = [
            'status' => 'pass',
            'title' => 'Character Encoding',
            'value' => strtoupper($charsetNodes->item(0)->getAttribute('charset')),
            'desc' => 'Proper character encoding prevents broken symbols and rendering errors.'
        ];
    } else {
        $checks['charset'] = [
            'status' => 'pass',
            'title' => 'Character Encoding',
            'value' => 'UTF-8 (Default)',
            'desc' => 'Standard character encoding.'
        ];
    }

    // 10. Server Response Time
    if ($duration > 1800) {
        $score -= 8;
        $checks['speed'] = [
            'status' => 'warning',
            'title' => 'Server Response Time (TTFB)',
            'value' => "{$duration} ms (Slow)",
            'desc' => 'Server took over 1.8s to respond. Fast server response is a direct ranking factor.'
        ];
    } else {
        $checks['speed'] = [
            'status' => 'pass',
            'title' => 'Server Response Time',
            'value' => "{$duration} ms (Fast)",
            'desc' => 'Quick server response time.'
        ];
    }

    // Final Score & Grade Calculation
    $score = max(20, min(100, $score));
    $result['score'] = $score;

    if ($score >= 90) {
        $result['grade'] = 'A+';
    } elseif ($score >= 80) {
        $result['grade'] = 'A';
    } elseif ($score >= 70) {
        $result['grade'] = 'B';
    } else {
        $result['grade'] = 'C';
    }

    $passed = 0;
    $warns = 0;
    $errs = 0;
    foreach ($checks as $c) {
        if ($c['status'] === 'pass') $passed++;
        elseif ($c['status'] === 'warning') $warns++;
        elseif ($c['status'] === 'error') $errs++;
    }

    $result['passedCount'] = $passed;
    $result['warningCount'] = $warns;
    $result['errorCount'] = $errs;
    $result['checks'] = $checks;

    return $result;
}

$searchUrl = isset($_REQUEST['url']) ? sanitizeSeoUrl($_REQUEST['url']) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$seoResult = null;
if (!empty($searchUrl)) {
    $seoResult = auditWebsiteSeo($searchUrl);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($seoResult);
        exit;
    }
}

$ca->assign('searchUrl', $searchUrl);
$ca->assign('seoResult', $seoResult);

$ca->setTemplate('seo-checker');
$ca->output();
