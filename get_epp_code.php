<?php
if (!defined('WHMCS')) {
    require_once __DIR__ . '/init.php';
}
header('Content-Type: application/json');

$userId = (int)($_SESSION['uid'] ?? 0);
if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'Please log in to view the Auth Code.']);
    exit;
}

$domainId = (int)($_POST['domain_id'] ?? $_GET['domain_id'] ?? 0);
if (!$domainId) {
    echo json_encode(['success' => false, 'error' => 'Invalid domain ID.']);
    exit;
}

$dom = \WHMCS\Database\Capsule::table('tbldomains')->where('id', $domainId)->where('userid', $userId)->first();
if (!$dom) {
    echo json_encode(['success' => false, 'error' => 'Domain not found or unauthorized.']);
    exit;
}

$res = localAPI('DomainRequestEPP', ['domainid' => $domainId]);
if ($res['result'] === 'success') {
    echo json_encode([
        'success' => true,
        'eppcode' => $res['eppcode'] ?? '',
        'message' => $res['message'] ?? 'Auth code retrieved successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => $res['message'] ?? 'Could not retrieve Auth Code from registry. Please contact support.'
    ]);
}