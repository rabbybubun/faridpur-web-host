<?php
/**
 * Faridpur Web Host - Online Port Checker & Scanner Tool
 * Test open ports and service availability for any IP address or domain
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Free Online Port Checker & Port Scanner Tool | Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('port-checker.php', 'Port Checker');
$ca->initPage();

function sanitizePortHost($input) {
    $h = trim($input);
    $h = preg_replace('#^https?://#i', '', $h);
    $h = preg_replace('#/.*$#', '', $h);
    $h = preg_replace('#:[0-9]+$#', '', $h);
    $h = strtolower(trim($h));
    $h = preg_replace('#[^a-z0-9\.\-]#i', '', $h);
    return $h;
}

$standardPorts = [
    80 => ['service' => 'HTTP', 'desc' => 'Standard Web Traffic', 'badge' => 'Web'],
    443 => ['service' => 'HTTPS', 'desc' => 'Encrypted Web Traffic', 'badge' => 'SSL/TLS'],
    21 => ['service' => 'FTP', 'desc' => 'File Transfer Protocol', 'badge' => 'Files'],
    22 => ['service' => 'SSH / SFTP', 'desc' => 'Secure Remote Shell', 'badge' => 'Admin'],
    25 => ['service' => 'SMTP', 'desc' => 'Mail Delivery Routing', 'badge' => 'Mail'],
    587 => ['service' => 'SMTP Submission', 'desc' => 'Secure Mail Submission', 'badge' => 'Mail'],
    3306 => ['service' => 'MySQL / MariaDB', 'desc' => 'Database Server', 'badge' => 'Database'],
    2083 => ['service' => 'cPanel SSL', 'desc' => 'cPanel User Dashboard', 'badge' => 'Hosting'],
    2087 => ['service' => 'WHM SSL', 'desc' => 'Web Host Manager', 'badge' => 'Hosting'],
    8080 => ['service' => 'HTTP Proxy/Alt', 'desc' => 'Alternative Web Service', 'badge' => 'Web']
];

$searchedHost = '';
$customPort = 80;
$scanAllStandard = false;
$portResults = [];
$resolvedIp = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || !empty($_GET['host'])) {
    $rawHost = $_POST['host'] ?? $_GET['host'] ?? '';
    $searchedHost = sanitizePortHost($rawHost);
    $customPort = (int)($_POST['port'] ?? $_GET['port'] ?? 80);
    $scanAllStandard = !empty($_POST['scan_all'] ?? $_GET['scan_all'] ?? false);

    if (empty($searchedHost)) {
        $error = 'Please enter a valid IP address or domain name (e.g. faridpurwebhost.com or 1.1.1.1).';
    } else {
        $resolvedIp = @gethostbyname($searchedHost);

        $portsToScan = [];
        if ($scanAllStandard) {
            foreach ($standardPorts as $p => $info) {
                $portsToScan[$p] = $info;
            }
        } else {
            if ($customPort < 1 || $customPort > 65535) $customPort = 80;
            $info = $standardPorts[$customPort] ?? [
                'service' => 'Custom Port ' . $customPort,
                'desc' => 'User Specified TCP Port',
                'badge' => 'Custom'
            ];
            $portsToScan[$customPort] = $info;
        }

        foreach ($portsToScan as $port => $info) {
            $start = microtime(true);
            $fp = @fsockopen($searchedHost, $port, $errno, $errstr, 1.5);
            $latency = round((microtime(true) - $start) * 1000);

            $isOpen = ($fp !== false);
            if ($fp) {
                fclose($fp);
            }

            $portResults[] = [
                'port' => $port,
                'service' => $info['service'],
                'desc' => $info['desc'],
                'badge' => $info['badge'],
                'isOpen' => $isOpen,
                'status' => $isOpen ? 'Open' : 'Closed / Filtered',
                'latency' => $latency
            ];
        }
    }
}

$ca->assign('searchedHost', $searchedHost);
$ca->assign('customPort', $customPort);
$ca->assign('scanAllStandard', $scanAllStandard);
$ca->assign('resolvedIp', $resolvedIp);
$ca->assign('portResults', $portResults);
$ca->assign('standardPorts', $standardPorts);
$ca->assign('error', $error);

$ca->setTemplate('port-checker');
$ca->output();
