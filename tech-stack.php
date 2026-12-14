<?php
/**
 * Faridpur Web Host - Website Technology & Tech Stack Detector Tool
 * Detects CMS, Web Server, Programming Language, CDN, JS Libraries, and Analytics
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Website Technology Stack Detector - Find CMS, Server & Scripts | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('tech-stack.php', 'Tech Stack Detector');
$ca->initPage();

function sanitizeTechUrl($input) {
    $url = trim($input);
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return $url;
}

$searchedUrl = '';
$detectedStack = [];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['url'])) {
    $rawUrl = $_POST['url'] ?? $_GET['url'] ?? '';
    $searchedUrl = sanitizeTechUrl($rawUrl);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $searchedUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36'
    ]);

    $response = curl_exec($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        $error = 'Could not fetch website. Please check the URL: ' . ($curlErr ?: 'Connection failed');
    } else {
        $headers = substr($response, 0, $headerSize);
        $body = substr($response, $headerSize);

        $stack = [
            'cms' => [],
            'server' => [],
            'language' => [],
            'cdn' => [],
            'javascript' => [],
            'analytics' => []
        ];

        // 1. CMS Detection
        if (stripos($body, 'wp-content') !== false || stripos($body, 'wp-includes') !== false || stripos($headers, 'X-Pingback') !== false) {
            $stack['cms'][] = ['name' => 'WordPress', 'icon' => 'fab fa-wordpress', 'color' => '#21759b'];
        }
        if (stripos($body, 'Joomla!') !== false || stripos($body, '/media/jui/') !== false) {
            $stack['cms'][] = ['name' => 'Joomla', 'icon' => 'fab fa-joomla', 'color' => '#185b9b'];
        }
        if (stripos($body, 'Drupal') !== false || stripos($headers, 'X-Drupal-Cache') !== false) {
            $stack['cms'][] = ['name' => 'Drupal', 'icon' => 'fab fa-drupal', 'color' => '#0678be'];
        }
        if (stripos($body, 'cdn.shopify.com') !== false || stripos($headers, 'X-ShopId') !== false) {
            $stack['cms'][] = ['name' => 'Shopify', 'icon' => 'fab fa-shopify', 'color' => '#96bf48'];
        }
        if (stripos($body, 'whmcs') !== false || stripos($body, 'cart.php?a=') !== false) {
            $stack['cms'][] = ['name' => 'WHMCS Billing', 'icon' => 'fas fa-cogs', 'color' => '#1b5eaf'];
        }
        if (empty($stack['cms'])) {
            $stack['cms'][] = ['name' => 'Custom HTML / Static', 'icon' => 'fas fa-code', 'color' => '#64748b'];
        }

        // 2. Web Server Detection
        if (stripos($headers, 'LiteSpeed') !== false || stripos($headers, 'lscache') !== false) {
            $stack['server'][] = ['name' => 'LiteSpeed Enterprise', 'icon' => 'fas fa-server', 'color' => '#10b981'];
        }
        if (stripos($headers, 'nginx') !== false) {
            $stack['server'][] = ['name' => 'Nginx', 'icon' => 'fas fa-server', 'color' => '#009639'];
        }
        if (stripos($headers, 'Apache') !== false) {
            $stack['server'][] = ['name' => 'Apache HTTP Server', 'icon' => 'fas fa-server', 'color' => '#d22128'];
        }
        if (stripos($headers, 'cloudflare') !== false) {
            $stack['server'][] = ['name' => 'Cloudflare Edge Proxy', 'icon' => 'fas fa-cloud', 'color' => '#f38020'];
        }

        // 3. Programming Language & Runtime
        if (stripos($headers, 'PHP') !== false || stripos($headers, 'X-Powered-By: PHP') !== false) {
            preg_match('/PHP\/([0-9\.]+)/i', $headers, $pm);
            $v = !empty($pm[1]) ? "PHP {$pm[1]}" : 'PHP';
            $stack['language'][] = ['name' => $v, 'icon' => 'fab fa-php', 'color' => '#777bb4'];
        } elseif (stripos($body, 'wp-content') !== false) {
            $stack['language'][] = ['name' => 'PHP (WordPress Engine)', 'icon' => 'fab fa-php', 'color' => '#777bb4'];
        }
        if (stripos($headers, 'Express') !== false || stripos($body, '_next/static') !== false) {
            $stack['language'][] = ['name' => 'Node.js / JavaScript Runtime', 'icon' => 'fab fa-node-js', 'color' => '#339933'];
        }

        // 4. CDN & Reverse Proxy
        if (stripos($headers, 'cf-ray') !== false || stripos($headers, 'cloudflare') !== false) {
            $stack['cdn'][] = ['name' => 'Cloudflare CDN', 'icon' => 'fas fa-shield-alt', 'color' => '#f38020'];
        }
        if (stripos($headers, 'fastly') !== false) {
            $stack['cdn'][] = ['name' => 'Fastly CDN', 'icon' => 'fas fa-bolt', 'color' => '#ff282d'];
        }

        // 5. JavaScript Frameworks & UI
        if (stripos($body, 'jquery') !== false) {
            $stack['javascript'][] = ['name' => 'jQuery', 'icon' => 'fab fa-js', 'color' => '#0769ad'];
        }
        if (stripos($body, 'bootstrap') !== false) {
            $stack['javascript'][] = ['name' => 'Bootstrap UI', 'icon' => 'fab fa-bootstrap', 'color' => '#7952b3'];
        }
        if (stripos($body, 'tailwindcss') !== false || stripos($body, 'tailwind') !== false) {
            $stack['javascript'][] = ['name' => 'Tailwind CSS', 'icon' => 'fas fa-wind', 'color' => '#38bdf8'];
        }
        if (stripos($body, 'react') !== false || stripos($body, '_next') !== false) {
            $stack['javascript'][] = ['name' => 'React.js', 'icon' => 'fab fa-react', 'color' => '#61dafb'];
        }
        if (stripos($body, 'vue') !== false) {
            $stack['javascript'][] = ['name' => 'Vue.js', 'icon' => 'fab fa-vuejs', 'color' => '#42b883'];
        }

        // 6. Analytics & Marketing
        if (stripos($body, 'google-analytics') !== false || stripos($body, 'gtag(') !== false || stripos($body, 'ga(') !== false) {
            $stack['analytics'][] = ['name' => 'Google Analytics', 'icon' => 'fas fa-chart-bar', 'color' => '#e37400'];
        }
        if (stripos($body, 'googletagmanager.com') !== false) {
            $stack['analytics'][] = ['name' => 'Google Tag Manager', 'icon' => 'fas fa-tag', 'color' => '#246fdb'];
        }
        if (stripos($body, 'fbevents.js') !== false || stripos($body, 'fbq(') !== false) {
            $stack['analytics'][] = ['name' => 'Facebook Pixel', 'icon' => 'fab fa-facebook', 'color' => '#1877f2'];
        }

        $detectedStack = $stack;
    }
}

$ca->assign('searchedUrl', $searchedUrl);
$ca->assign('detectedStack', $detectedStack);
$ca->assign('error', $error);

$ca->setTemplate('tech-stack');
$ca->output();
