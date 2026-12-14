<?php
/**
 * Faridpur Web Host - Ping Test Tool
 * Diagnoses server availability, packet loss, and round-trip latency (RTT) in milliseconds
 */

use WHMCS\ClientArea;

define("CLIENTAREA", true);

require __DIR__ . "/init.php";

$ca = new ClientArea();
$ca->setPageTitle("Online Ping Test - Faridpur Web Host");
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('tools.php', 'Tools');
$ca->addToBreadCrumb('ping-test.php', 'Ping Test');
$ca->initPage();

function runPingDiagnostics($target) {
    $target = trim($target);
    $target = preg_replace('#^https?://#i', '', $target);
    $target = preg_replace('#/.*$#', '', $target);
    $target = preg_replace('#:[0-9]+$#', '', $target);

    if (empty($target)) {
        return [
            'status' => 'fail',
            'error' => 'Please enter a valid hostname or IP address.'
        ];
    }

    $resolvedIp = $target;
    if (!filter_var($target, FILTER_VALIDATE_IP)) {
        $ip = @gethostbyname($target);
        if ($ip && $ip !== $target) {
            $resolvedIp = $ip;
        } else {
            return [
                'status' => 'fail',
                'error' => 'Could not resolve hostname "' . htmlspecialchars($target) . '" to an IP address.'
            ];
        }
    }

    // Determine open port for pinging (try 443 first, then 80)
    $port = 443;
    $testSocket = @fsockopen($resolvedIp, 443, $errCode, $errMsg, 1.5);
    if ($testSocket) {
        fclose($testSocket);
        $port = 443;
    } else {
        $testSocket80 = @fsockopen($resolvedIp, 80, $errCode, $errMsg, 1.5);
        if ($testSocket80) {
            fclose($testSocket80);
            $port = 80;
        }
    }

    $probes = 4;
    $latencies = [];
    $logs = [];

    for ($i = 1; $i <= $probes; $i++) {
        $start = microtime(true);
        $fp = @fsockopen($resolvedIp, $port, $errno, $errstr, 2.0);
        $end = microtime(true);

        if ($fp) {
            fclose($fp);
            $ms = round(($end - $start) * 1000, 2);
            $latencies[] = $ms;
            $logs[] = [
                'seq' => $i,
                'ip' => $resolvedIp,
                'bytes' => 64,
                'time_ms' => $ms,
                'status' => 'success'
            ];
        } else {
            $logs[] = [
                'seq' => $i,
                'ip' => $resolvedIp,
                'bytes' => 0,
                'time_ms' => null,
                'status' => 'timeout'
            ];
        }
        usleep(150000); // 150ms between probes
    }

    $sent = $probes;
    $received = count($latencies);
    $lost = $sent - $received;
    $lossRate = round(($lost / $sent) * 100);

    if ($received > 0) {
        $min = min($latencies);
        $max = max($latencies);
        $avg = round(array_sum($latencies) / $received, 2);
        $jitter = round($max - $min, 2);
    } else {
        $min = 0;
        $max = 0;
        $avg = 0;
        $jitter = 0;
    }

    $quality = 'Good';
    $qualityColor = '#10b981';
    if ($lossRate > 0 || $avg > 250) {
        $quality = 'Poor';
        $qualityColor = '#ef4444';
    } elseif ($avg > 120) {
        $quality = 'Moderate';
        $qualityColor = '#f59e0b';
    }

    return [
        'status' => 'success',
        'target' => $target,
        'resolved_ip' => $resolvedIp,
        'port' => $port,
        'sent' => $sent,
        'received' => $received,
        'loss_rate' => $lossRate,
        'min_ms' => $min,
        'avg_ms' => $avg,
        'max_ms' => $max,
        'jitter_ms' => $jitter,
        'quality' => $quality,
        'quality_color' => $qualityColor,
        'logs' => $logs
    ];
}

$targetHost = isset($_REQUEST['host']) ? trim($_REQUEST['host']) : '';
$isAjax = isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1';

$pingResult = null;
if (!empty($targetHost)) {
    $pingResult = runPingDiagnostics($targetHost);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($pingResult);
        exit;
    }
}

$ca->assign('targetHost', $targetHost);
$ca->assign('pingResult', $pingResult);

$ca->setTemplate('ping-test');
$ca->output();
