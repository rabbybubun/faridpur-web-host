<?php
/**
 * KYC Document Secure Viewer & Downloader
 * Safely streams KYC documents to authenticated administrators, submission owners, or signed tokens.
 */

define("WHMCS", true);

require_once __DIR__ . '/init.php';
require_once __DIR__ . '/configuration.php';

use WHMCS\Database\Capsule;

try {
    $id = (int)($_GET['id'] ?? 0);
    $fileKey = $_GET['file'] ?? '';
    $download = isset($_GET['download']) && $_GET['download'] == '1';
    $allowedKeys = ['doc_front', 'doc_back', 'applicant_photo', 'doc_trade_license'];

    if ($id <= 0 || !in_array($fileKey, $allowedKeys)) {
        http_response_code(400);
        echo "Invalid document request.";
        exit;
    }

    // 1. Fetch submission record
    $submission = Capsule::table('mod_kyc_submissions')->where('id', $id)->first();
    if (!$submission || empty($submission->$fileKey)) {
        http_response_code(404);
        echo "Document record not found.";
        exit;
    }

    // 2. Token / Session Verification
    $secret = !empty($cc_encryption_hash) ? $cc_encryption_hash : 'faridpur_kyc_secret';
    $expectedToken = hash_hmac('sha256', "kyc_doc_{$id}_{$fileKey}", $secret);
    $tokenValid = (!empty($_GET['token']) && hash_equals($expectedToken, $_GET['token']));

    $isAdmin = !empty($_SESSION['adminid']) || !empty($_SESSION['admin_user']);
    $isOwner = (!empty($_SESSION['uid']) && $_SESSION['uid'] == $submission->userid);

    if (!$tokenValid && !$isAdmin && !$isOwner) {
        http_response_code(403);
        echo "Access denied. Please log in or use a valid verification link.";
        exit;
    }

    // 3. Verify file on disk
    $filename = basename($submission->$fileKey);
    $uploadDir = ROOTDIR . '/attachments/kyc';
    $filePath = $uploadDir . '/' . $filename;

    if (!file_exists($filePath) || !is_readable($filePath)) {
        http_response_code(404);
        echo "Document file does not exist on server: " . htmlspecialchars($filename);
        exit;
    }

    // 4. Determine MIME type
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimes = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'pdf'  => 'application/pdf',
    ];

    $mime = $mimes[$ext] ?? '';
    if (empty($mime) && function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $filePath);
        finfo_close($finfo);
    }
    if (empty($mime)) {
        $mime = 'application/octet-stream';
    }

    // 5. Clean output buffers to prevent corrupt binary output
    while (ob_get_level()) {
        ob_end_clean();
    }

    // 6. Send streaming headers
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($filePath));
    $disposition = $download ? 'attachment' : 'inline';
    header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
    header('Cache-Control: private, max-age=86400, must-revalidate');
    header('Pragma: public');
    header('X-Content-Type-Options: nosniff');

    readfile($filePath);
    exit;
} catch (\Throwable $e) {
    error_log("KYC_VIEW_ERROR: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    http_response_code(500);
    echo "An internal error occurred while loading the document. Please contact support.";
    exit;
}
