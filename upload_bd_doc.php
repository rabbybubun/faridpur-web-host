<?php
/**
 * Faridpur Web Host - .BD Domain Verification Document Upload Handler
 * Handles secure upload of NID / Passport / Trade License for BTCL registration
 */

require __DIR__ . '/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error occurred']);
    exit;
}

$domain = isset($_POST['domain']) ? trim($_POST['domain']) : 'general';
$docType = isset($_POST['doc_type']) ? trim($_POST['doc_type']) : 'document';

$allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
$origName = basename($_FILES['file']['name']);
$ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExts)) {
    echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, WEBP, and PDF documents are permitted.']);
    exit;
}

// Magic bytes MIME validation to prevent disguised executables
if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['file']['tmp_name']);
    finfo_close($finfo);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
    if (!in_array($mime, $allowedMimes)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file contents detected. Upload rejected.']);
        exit;
    }
}

// Max 10MB
if ($_FILES['file']['size'] > 10 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'File size exceeds maximum limit of 10MB']);
    exit;
}

$uploadDir = __DIR__ . '/attachments/bd_docs/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}
// Protect upload directory: completely block direct web access & script execution
@file_put_contents($uploadDir . 'index.php', '<?php exit;');
@file_put_contents($uploadDir . '.htaccess', "Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder Deny,Allow\nDeny from all\n</IfModule>");

$safeFilename = time() . '_' . substr(md5(uniqid(rand(), true)), 0, 8) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $origName);
$targetPath = $uploadDir . $safeFilename;

if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
    if (!isset($_SESSION['bd_uploaded_docs'])) {
        $_SESSION['bd_uploaded_docs'] = [];
    }
    if (!isset($_SESSION['bd_uploaded_docs'][$domain])) {
        $_SESSION['bd_uploaded_docs'][$domain] = [];
    }
    
    $docInfo = [
        'doc_type' => $docType,
        'orig_name' => $origName,
        'filename' => $safeFilename,
        'path' => 'attachments/bd_docs/' . $safeFilename,
        'time' => date('Y-m-d H:i:s')
    ];
    $_SESSION['bd_uploaded_docs'][$domain][] = $docInfo;

    echo json_encode([
        'success' => true,
        'message' => 'Document uploaded successfully',
        'file' => $origName,
        'doc_type' => $docType
    ]);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded document to server']);
    exit;
}
