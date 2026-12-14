<?php
// Script to send all client email templates to user Rabby (Client ID 1)
require_once __DIR__ . '/init.php';
use WHMCS\Database\Capsule;

// Prevent script timeout
@set_time_limit(300);
@ini_set('max_execution_time', 300);

$clientId = 1;
$userId = 1;
$domainId = 1;
$serviceId = 1;
$invoiceId = 20261211;
$ticketId = 9;

// Fetch all templates except admin
$templates = Capsule::table('tblemailtemplates')
    ->where('type', '!=', 'admin')
    ->orderBy('type')
    ->orderBy('name')
    ->get(['id', 'type', 'name']);

$report = [
    'recipient' => 'Md. Rabby Islam (rabbyislam.tech@gmail.com)',
    'total_templates' => count($templates),
    'successful_count' => 0,
    'failed_count' => 0,
    'results' => []
];

foreach ($templates as $tpl) {
    $type = $tpl->type;
    $name = $tpl->name;
    
    // Choose appropriate relative ID based on template type
    $relId = $clientId;
    if ($type === 'domain') {
        $relId = $domainId;
    } elseif ($type === 'product') {
        $relId = $serviceId;
    } elseif ($type === 'invoice') {
        $relId = $invoiceId;
    } elseif ($type === 'support') {
        $relId = $ticketId;
    } elseif ($type === 'user' || $type === 'invite') {
        $relId = $userId;
    }
    
    $params = [
        'messagename' => $name,
        'id' => $relId
    ];
    
    $apiRes = localAPI('SendEmail', $params);
    $status = ($apiRes['result'] ?? '') === 'success' ? 'success' : 'failed';
    
    if ($status === 'success') {
        $report['successful_count']++;
    } else {
        $report['failed_count']++;
    }
    
    $report['results'][] = [
        'id' => $tpl->id,
        'name' => $name,
        'type' => $type,
        'status' => $status,
        'error' => $apiRes['message'] ?? null
    ];
    
    // 150ms sleep to be gentle on SMTP server
    usleep(150000);
}

header('Content-Type: application/json');
echo json_encode($report, JSON_PRETTY_PRINT);

@unlink(__FILE__);
exit;
