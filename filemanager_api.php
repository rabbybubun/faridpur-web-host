<?php
/**
 * Faridpur Web Host - Native In-Portal File Manager API (HARDENED)
 * Enterprise-grade security: Anti-IDOR, Strict Path Traversal Guards, CSRF/Origin Validation, File Sanitization
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/custom_core/Database.php';
require_once __DIR__ . '/custom_core/Auth.php';
require_once __DIR__ . '/custom_core/HostingerAPI.php';

use CustomCore\Auth;
use CustomCore\Database;
use CustomCore\HostingerAPI;

// 1. Authenticate Portal User
Auth::initSession();

$clientId = Auth::getCurrentClientId();
if (empty($clientId)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Session expired or not logged in. Please log in again.']);
    exit;
}

// 2. Strict CSRF & Same-Origin Protection
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if (in_array($requestMethod, ['POST', 'PUT', 'PATCH', 'DELETE'])) {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $allowedHost = 'faridpurwebhost.com';

    $originValid = false;
    if (!empty($origin)) {
        $originHost = parse_url($origin, PHP_URL_HOST);
        if ($originHost === $allowedHost) {
            $originValid = true;
        }
    } elseif (!empty($referer)) {
        $refererHost = parse_url($referer, PHP_URL_HOST);
        if ($refererHost === $allowedHost) {
            $originValid = true;
        }
    }

    if (!$originValid) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Security verification failed: Invalid request origin.']);
        exit;
    }
}

$siteUid = trim($_REQUEST['site_uid'] ?? '');
$serviceId = intval($_REQUEST['service_id'] ?? 0);

if (empty($siteUid)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing website identifier.']);
    exit;
}

// 3. Strict Anti-IDOR: Verify client owns service AND siteUid matches this exact service
$authorized = false;
$serviceDomain = '';

try {
    $db = Database::connect();
    if ($serviceId > 0) {
        $stmt = $db->prepare("SELECT id, domain, subscriptionid FROM tblhosting WHERE id = ? AND userid = ? AND domainstatus IN ('Active', 'Suspended') LIMIT 1");
        $stmt->execute([$serviceId, $clientId]);
        $svc = $stmt->fetch();
        if ($svc) {
            $serviceDomain = strtolower($svc['domain']);
            // Verify siteUid belongs to this service's domain or subscriptionid
            if (!empty($svc['subscriptionid']) && $svc['subscriptionid'] === $siteUid) {
                $authorized = true;
            } else {
                // Verify via Agency Websites
                $allSites = HostingerAPI::getAgencyWebsites();
                foreach ($allSites['data'] ?? [] as $s) {
                    $u = $s['details']['uid'] ?? ($s['id'] ?? '');
                    if ($u === $siteUid) {
                        $domains = $s['details']['domains'] ?? [];
                        foreach ($domains as $d) {
                            $fqdn = strtolower($d['fqdn'] ?? '');
                            if ($fqdn === $serviceDomain || str_ends_with($fqdn, '.' . $serviceDomain)) {
                                $authorized = true;
                                break 2;
                            }
                        }
                    }
                }
            }
        }
    } else {
        // Find if any client service matches siteUid
        $stmt = $db->prepare("SELECT id, domain FROM tblhosting WHERE userid = ? AND domainstatus IN ('Active', 'Suspended')");
        $stmt->execute([$clientId]);
        $clientServices = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $allSites = HostingerAPI::getAgencyWebsites();
        foreach ($allSites['data'] ?? [] as $s) {
            $u = $s['details']['uid'] ?? ($s['id'] ?? '');
            if ($u === $siteUid) {
                $domains = $s['details']['domains'] ?? [];
                foreach ($domains as $d) {
                    $fqdn = strtolower($d['fqdn'] ?? '');
                    foreach ($clientServices as $cs) {
                        $cd = strtolower($cs['domain']);
                        if ($fqdn === $cd || str_ends_with($fqdn, '.' . $cd)) {
                            $authorized = true;
                            $serviceDomain = $cd;
                            break 3;
                        }
                    }
                }
            }
        }
    }
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database authorization check failed.']);
    exit;
}

if (!$authorized) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Access Denied: Website identifier does not match your active service.']);
    exit;
}

// 4. Strict Path Traversal Guards
function sanitizeAndResolvePath(string $rawPath): ?string {
    // Remove null bytes and control chars
    $rawPath = str_replace(["\0", "\r", "\n"], '', $rawPath);
    // Replace backslashes with forward slashes
    $rawPath = str_replace('\\', '/', $rawPath);

    // Split segments and resolve '.' and '..'
    $segments = explode('/', $rawPath);
    $resolved = [];
    foreach ($segments as $seg) {
        $seg = trim($seg);
        if ($seg === '' || $seg === '.') {
            continue;
        }
        if ($seg === '..') {
            // Cannot pop above root
            if (empty($resolved)) {
                return null;
            }
            array_pop($resolved);
        } else {
            $resolved[] = $seg;
        }
    }

    $finalPath = '/' . implode('/', $resolved);

    // Strictly enforce containment within /public_html
    if ($finalPath !== '/public_html' && !str_starts_with($finalPath, '/public_html/')) {
        return null;
    }

    return $finalPath;
}

$rawPath = trim($_REQUEST['path'] ?? '/public_html');
$path = sanitizeAndResolvePath($rawPath);

if ($path === null) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Security Violation: Path traversal or restricted directory access detected.']);
    exit;
}

// 5. Get or Cache File Browser Upload Session Token
$sessionKey = 'fwh_fb_' . $siteUid;
$fbSession = $_SESSION[$sessionKey] ?? null;

if (!$fbSession || empty($fbSession['base_url']) || (time() > ($fbSession['expires_at'] ?? 0) - 300)) {
    $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
    $data = $res['data'] ?? [];
    if (empty($data['url']) || empty($data['auth_key'])) {
        http_response_code(502);
        echo json_encode(['success' => false, 'error' => 'Unable to establish secure connection to file storage backend.']);
        exit;
    }
    $fbSession = [
        'base_url' => preg_replace('#/api/tus$#', '', $data['url']),
        'auth_key' => $data['auth_key'],
        'rest_key' => $data['rest_auth_key'] ?? '',
        'expires_at' => time() + 7200,
    ];
    $_SESSION[$sessionKey] = $fbSession;
}

$baseUrl = $fbSession['base_url'];
$authKey = $fbSession['auth_key'];
$restKey = $fbSession['rest_key'];

// Helper for File Browser HTTP requests
function fbRequest($url, $method = 'GET', $body = null, $headers = []) {
    global $authKey, $restKey;
    $ch = curl_init($url);
    $allHeaders = array_merge([
        "X-Auth: $authKey",
        "X-Auth-Rest: $restKey",
    ], $headers);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    return ['status' => $status, 'body' => $response, 'type' => $contentType];
}

$action = strtolower(trim($_REQUEST['action'] ?? 'list'));

switch ($action) {
    case 'list':
        $res = fbRequest("$baseUrl/api/resources$path");
        if ($res['status'] >= 200 && $res['status'] < 300) {
            $json = json_decode($res['body'], true);
            $items = [];
            foreach ($json['items'] ?? [] as $item) {
                $items[] = [
                    'name' => htmlspecialchars($item['name'] ?? ''),
                    'path' => $item['path'] ?? '',
                    'isDir' => !empty($item['isDir']),
                    'size' => intval($item['size'] ?? 0),
                    'modified' => $item['modified'] ?? '',
                    'extension' => $item['extension'] ?? '',
                    'type' => $item['type'] ?? '',
                ];
            }
            usort($items, function($a, $b) {
                if ($a['isDir'] !== $b['isDir']) return $b['isDir'] <=> $a['isDir'];
                return strcasecmp($a['name'], $b['name']);
            });
            echo json_encode([
                'success' => true,
                'path' => $path,
                'items' => $items,
                'numFiles' => $json['numFiles'] ?? count($items),
                'numDirs' => $json['numDirs'] ?? 0,
            ]);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Failed to list directory contents.']);
        }
        break;

    case 'read':
        $res = fbRequest("$baseUrl/api/raw$path");
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode([
                'success' => true,
                'path' => $path,
                'content' => $res['body'],
                'mime' => $res['type'],
            ]);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Could not read file contents.']);
        }
        break;

    case 'save':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        $content = $_POST['content'] ?? '';
        $res = fbRequest("$baseUrl/api/resources$path?override=true", 'POST', $content, ['Content-Type: text/plain']);
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode(['success' => true, 'message' => 'File saved successfully!']);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Failed to save file.']);
        }
        break;

    case 'upload':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        if (empty($_FILES['file'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'No files received for upload.']);
            exit;
        }
        
        $files = $_FILES['file'];
        $fileList = [];
        if (is_array($files['name'])) {
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $cleanName = basename($files['name'][$i]);
                    // Sanitize filename
                    $cleanName = preg_replace('/[^\w\.\-\+]/', '_', $cleanName);
                    if (!empty($cleanName)) {
                        $fileList[] = [
                            'name' => $cleanName,
                            'tmp_name' => $files['tmp_name'][$i],
                            'size' => $files['size'][$i],
                        ];
                    }
                }
            }
        } else {
            if ($files['error'] === UPLOAD_ERR_OK) {
                $cleanName = basename($files['name']);
                $cleanName = preg_replace('/[^\w\.\-\+]/', '_', $cleanName);
                if (!empty($cleanName)) {
                    $fileList[] = [
                        'name' => $cleanName,
                        'tmp_name' => $files['tmp_name'],
                        'size' => $files['size'],
                    ];
                }
            }
        }

        if (empty($fileList)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Upload error: no valid files received.']);
            exit;
        }

        $uploadedCount = 0;
        $errors = [];
        foreach ($fileList as $f) {
            $destPath = rtrim($path, '/') . '/' . $f['name'];
            $fileContent = file_get_contents($f['tmp_name']);
            $res = fbRequest("$baseUrl/api/resources$destPath?override=true", 'POST', $fileContent, ['Content-Type: application/octet-stream']);
            if ($res['status'] >= 200 && $res['status'] < 300) {
                $uploadedCount++;
            } else {
                $errors[] = "Failed uploading " . $f['name'];
            }
        }

        echo json_encode([
            'success' => $uploadedCount > 0,
            'uploaded' => $uploadedCount,
            'errors' => $errors,
            'message' => "Successfully uploaded {$uploadedCount} file(s)!"
        ]);
        break;

    case 'mkdir':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        $name = trim($_POST['name'] ?? '');
        $name = preg_replace('/[^a-zA-Z0-9_\.-]/', '', $name);
        if (empty($name) || $name === '.' || $name === '..') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid folder name.']);
            exit;
        }
        $newDir = rtrim($path, '/') . '/' . $name . '/';
        $res = fbRequest("$baseUrl/api/resources$newDir", 'POST');
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode(['success' => true, 'message' => "Folder '{$name}' created!"]);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Could not create folder.']);
        }
        break;

    case 'newfile':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        $name = trim($_POST['name'] ?? '');
        $name = preg_replace('/[^a-zA-Z0-9_\.-]/', '', $name);
        if (empty($name) || $name === '.' || $name === '..') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid file name.']);
            exit;
        }
        $newFilePath = rtrim($path, '/') . '/' . $name;
        $content = $_POST['content'] ?? '';
        $res = fbRequest("$baseUrl/api/resources$newFilePath?override=true", 'POST', $content, ['Content-Type: text/plain']);
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode(['success' => true, 'message' => "File '{$name}' created!", 'path' => $newFilePath]);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Could not create file.']);
        }
        break;

    case 'delete':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        if ($path === '/public_html' || $path === '/public_html/') {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Cannot delete public_html root directory.']);
            exit;
        }
        $res = fbRequest("$baseUrl/api/resources$path", 'DELETE');
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode(['success' => true, 'message' => 'Item deleted successfully.']);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Failed to delete item.']);
        }
        break;

    case 'rename':
        if ($requestMethod !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST method required.']);
            exit;
        }
        $newName = trim($_POST['new_name'] ?? '');
        $newName = preg_replace('/[^a-zA-Z0-9_\.-]/', '', $newName);
        if (empty($newName) || $newName === '.' || $newName === '..') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid new name.']);
            exit;
        }
        $parentDir = dirname($path);
        $destPath = rtrim($parentDir, '/') . '/' . $newName;
        $res = fbRequest("$baseUrl/api/resources$path?action=rename&destination=" . urlencode($destPath), 'PATCH');
        if ($res['status'] >= 200 && $res['status'] < 300) {
            echo json_encode(['success' => true, 'message' => 'Renamed successfully.']);
        } else {
            http_response_code($res['status']);
            echo json_encode(['success' => false, 'error' => 'Failed to rename item.']);
        }
        break;

    case 'download':
        header_remove();
        $fileName = basename($path);
        $cleanFileName = preg_replace('/[^\w\.\-\+]/', '_', $fileName);
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $cleanFileName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        $ch = curl_init("$baseUrl/api/raw$path");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["X-Auth: $authKey", "X-Auth-Rest: $restKey"]);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_exec($ch);
        curl_close($ch);
        exit;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid action specified.']);
        break;
}
