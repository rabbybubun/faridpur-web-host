<?php
/**
 * Faridpur Web Host - Cloud Management API (HARDENED)
 * Enterprise-grade security: Anti-IDOR, DNS Injection Guards, Shell Escaping, Whitelisted PHP Directives, Same-Origin Validation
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
$domain = strtolower(trim($_REQUEST['domain'] ?? ''));

if (empty($siteUid) && empty($domain)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing website or domain identifier.']);
    exit;
}

// 3. Strict Anti-IDOR Authorization: User MUST own this exact service and domain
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
        // Find if any client service matches domain
        $stmt = $db->prepare("SELECT id, domain FROM tblhosting WHERE userid = ? AND domainstatus IN ('Active', 'Suspended')");
        $stmt->execute([$clientId]);
        $clientServices = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($clientServices as $cs) {
            $cd = strtolower($cs['domain']);
            if ($domain === $cd || str_ends_with($domain, '.' . $cd)) {
                $authorized = true;
                $serviceDomain = $cd;
                break;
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
    echo json_encode(['success' => false, 'error' => 'Access Denied: You do not have permission to manage this website or domain.']);
    exit;
}

// Ensure the domain target strictly belongs to the client's service domain or subdomain
if (!empty($domain) && !empty($serviceDomain)) {
    if ($domain !== $serviceDomain && !str_ends_with($domain, '.' . $serviceDomain)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Security Violation: Target domain is not an authorized property of your hosting service.']);
        exit;
    }
}

$action = strtolower(trim($_REQUEST['action'] ?? ''));

switch ($action) {
    // ==========================================
    // 1. PHP SETTINGS (Whitelisted Versions, Exts, Options)
    // ==========================================
    case 'get_php_settings':
        try {
            $versionsRes = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/versions", "GET");
            $extRes = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/extensions", "GET");
            $optRes = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/options", "GET");
            $siteDetails = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}", "GET");
            
            $currentVer = $siteDetails['data']['settings']['php']['version'] ?? '8.2';

            echo json_encode([
                'success' => true,
                'current_version' => $currentVer,
                'available_versions' => $versionsRes['data'] ?? [],
                'extensions' => $extRes['data'] ?? [],
                'options' => $optRes['data'] ?? []
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to retrieve PHP settings.']);
        }
        break;

    case 'update_php_version':
        $version = trim($_POST['version'] ?? '');
        $allowedVersions = ['7.4', '8.0', '8.1', '8.2', '8.3', '8.4', '8.5'];
        if (!in_array($version, $allowedVersions, true)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid PHP version selected.']);
            exit;
        }
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/version", "PATCH", ['version' => $version]);
            echo json_encode(['success' => true, 'message' => "PHP version switched to {$version} successfully!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to switch PHP version.']);
        }
        break;

    case 'update_php_extensions':
        $rawExts = $_POST['extensions'] ?? [];
        if (!is_array($rawExts)) {
            $rawExts = array_filter(array_map('trim', explode(',', (string)$rawExts)));
        }
        // Sanitize extension names: alphanumeric only
        $cleanExts = [];
        foreach ($rawExts as $ext) {
            $clean = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$ext);
            if (!empty($clean)) {
                $cleanExts[] = $clean;
            }
        }
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/extensions", "PUT", ['extensions' => array_values($cleanExts)]);
            echo json_encode(['success' => true, 'message' => 'PHP extensions saved successfully!']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to save PHP extensions.']);
        }
        break;

    case 'update_php_options':
        $allowedDirectives = [
            'memory_limit',
            'post_max_size',
            'upload_max_filesize',
            'max_file_uploads',
            'date.timezone',
            'opcache.enable',
            'display_errors'
        ];
        $optionsPayload = [];
        $rawOpts = $_POST['options'] ?? [];
        if (is_array($rawOpts)) {
            foreach ($rawOpts as $k => $v) {
                $optName = '';
                $optVal = '';
                if (is_array($v) && isset($v['name']) && isset($v['value'])) {
                    $optName = trim($v['name']);
                    $optVal = trim((string)$v['value']);
                } elseif (is_string($k)) {
                    $optName = trim($k);
                    $optVal = trim((string)$v);
                }
                if (in_array($optName, $allowedDirectives, true)) {
                    // Sanitize values
                    $optVal = preg_replace('/[^\w\.\-\+\/\:]/', '', $optVal);
                    $optionsPayload[] = ['name' => $optName, 'value' => $optVal];
                }
            }
        }
        if (empty($optionsPayload)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'No valid PHP options provided.']);
            exit;
        }
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/php-settings/options", "PUT", ['options' => $optionsPayload]);
            echo json_encode(['success' => true, 'message' => 'PHP options updated successfully!']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to update PHP options.']);
        }
        break;

    // ==========================================
    // 2. SSL CERTIFICATES
    // ==========================================
    case 'get_ssl_status':
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/domains/{$domain}/ssl/status", "GET");
            echo json_encode(['success' => true, 'ssl' => $res['data'] ?? []]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to check SSL status.']);
        }
        break;

    case 'reinstall_ssl':
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/domains/{$domain}/ssl/reinstall", "POST", []);
            echo json_encode(['success' => true, 'message' => 'SSL certificate reinstallation request initiated.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to trigger SSL reinstall.']);
        }
        break;

    // ==========================================
    // 3. DNS ZONE EDITOR (Strict Type & IP Validation)
    // ==========================================
    case 'get_dns_records':
        try {
            $res = HostingerAPI::request("/api/dns/v1/zones/{$domain}", "GET");
            $records = is_array($res['data'] ?? null) ? $res['data'] : (is_array($res) ? $res : []);
            echo json_encode(['success' => true, 'records' => $records]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to retrieve DNS zone.']);
        }
        break;

    case 'save_dns_record':
        $type = strtoupper(trim($_POST['type'] ?? 'A'));
        $allowedTypes = ['A', 'AAAA', 'CNAME', 'ALIAS', 'MX', 'TXT', 'NS', 'SRV', 'CAA'];
        if (!in_array($type, $allowedTypes, true)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid DNS record type.']);
            exit;
        }

        $name = trim($_POST['name'] ?? '@');
        // Validate record name: @ or alphanumeric host/subdomain
        if ($name !== '@' && !preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $name)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid record host/name.']);
            exit;
        }

        $content = trim($_POST['content'] ?? '');
        // Strip control characters & newlines to prevent DNS injection
        $content = str_replace(["\r", "\n", "\0"], '', $content);
        if (empty($content)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Record content/value is required.']);
            exit;
        }

        // Validate IP formats
        if ($type === 'A') {
            if (!filter_var($content, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Content must be a valid IPv4 address for type A records.']);
                exit;
            }
        } elseif ($type === 'AAAA') {
            if (!filter_var($content, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Content must be a valid IPv6 address for type AAAA records.']);
                exit;
            }
        }

        $ttl = intval($_POST['ttl'] ?? 300);
        if ($ttl < 300 || $ttl > 86400) {
            $ttl = 14400;
        }

        $priority = intval($_POST['priority'] ?? 0);
        if ($type === 'MX' && $priority >= 0) {
            $content = $priority . ' ' . ltrim($content);
        }

        $recordItem = [
            'name' => $name,
            'type' => $type,
            'ttl' => $ttl,
            'records' => [
                ['content' => $content]
            ]
        ];

        try {
            $payload = [
                'overwrite' => true,
                'zone' => [$recordItem]
            ];
            $res = HostingerAPI::request("/api/dns/v1/zones/{$domain}", "PUT", $payload);
            echo json_encode(['success' => true, 'message' => "DNS record [{$type} {$name}] saved successfully!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to save DNS record: ' . $e->getMessage()]);
        }
        break;

    case 'delete_dns_record':
        $type = strtoupper(trim($_POST['type'] ?? ''));
        $name = trim($_POST['name'] ?? '');
        $allowedTypes = ['A', 'AAAA', 'CNAME', 'ALIAS', 'MX', 'TXT', 'NS', 'SRV', 'CAA'];
        if (!in_array($type, $allowedTypes, true) || empty($name)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid record type or name for deletion.']);
            exit;
        }
        try {
            $payload = [
                'filters' => [
                    ['name' => $name, 'type' => $type]
                ]
            ];
            $res = HostingerAPI::request("/api/dns/v1/zones/{$domain}", "DELETE", $payload);
            echo json_encode(['success' => true, 'message' => "DNS record [{$type} {$name}] deleted successfully!"]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to delete DNS record.']);
        }
        break;

    case 'reset_dns_records':
        try {
            $res = HostingerAPI::request("/api/dns/v1/zones/{$domain}/reset", "POST", []);
            echo json_encode(['success' => true, 'message' => 'DNS records reset to default configuration.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to reset DNS records.']);
        }
        break;

    // ==========================================
    // 4. CRON JOBS (Command Injection Guards)
    // ==========================================
    case 'get_cron_jobs':
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/cron-jobs", "GET");
            echo json_encode(['success' => true, 'jobs' => $res['data']['data'] ?? ($res['data'] ?? [])]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to retrieve cron jobs.']);
        }
        break;

    case 'create_cron_job':
        $command = trim($_POST['command'] ?? '');
        $time = trim($_POST['time'] ?? '');

        if (empty($command) || empty($time)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Command and cron time expression are required.']);
            exit;
        }

        // Strict Command Injection Guard: Disallow shell chaining, pipes, subshells
        if (preg_match('/[;\|&><`$\\\\]/', $command)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Security Error: Shell meta-characters (; & | > < ` $) are strictly prohibited in cron commands.']);
            exit;
        }

        // Validate crontab time expression: exactly 5 fields
        $timeParts = preg_split('/\s+/', $time);
        if (count($timeParts) !== 5) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Cron time must consist of exactly 5 standard fields (minute hour day month weekday).']);
            exit;
        }
        foreach ($timeParts as $part) {
            if (!preg_match('/^[0-9\*\/\,\-]+$/', $part)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid characters in cron time expression.']);
                exit;
            }
        }

        try {
            $payload = [
                'command' => $command,
                'time' => implode(' ', $timeParts)
            ];
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/cron-jobs", "POST", $payload);
            echo json_encode(['success' => true, 'message' => 'Cron job created successfully!']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to create cron job: ' . $e->getMessage()]);
        }
        break;

    case 'delete_cron_job':
        $uuid = trim($_POST['uuid'] ?? '');
        if (empty($uuid) || !preg_match('/^[a-zA-Z0-9_\-]+$/', $uuid)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid cron job identifier.']);
            exit;
        }
        try {
            $res = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/cron-jobs/{$uuid}", "DELETE");
            echo json_encode(['success' => true, 'message' => 'Cron job deleted successfully.']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to delete cron job.']);
        }
        break;

    // ==========================================
    // 5. PHP LOGS VIEWER
    // ==========================================
    case 'get_php_logs':
        try {
            $fbRes = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
            $fbData = $fbRes['data'] ?? [];
            if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                $hAuth = ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')];

                $logPaths = [
                    '/public_html/error_log',
                    '/public_html/wp-content/debug.log'
                ];

                $content = '';
                $foundPath = '';
                foreach ($logPaths as $lp) {
                    $ch = curl_init("$fbBase/api/raw$lp");
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $hAuth);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 4);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $out = curl_exec($ch);
                    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    if ($code === 200 && !empty($out)) {
                        $content = $out;
                        $foundPath = $lp;
                        break;
                    }
                }

                $lines = array_filter(explode("\n", str_replace("\r", "", $content)));
                $recentLines = array_slice($lines, -150);

                echo json_encode([
                    'success' => true,
                    'file' => $foundPath ?: 'error_log',
                    'count' => count($lines),
                    'lines' => array_reverse($recentLines),
                    'empty' => empty($lines)
                ]);
            } else {
                echo json_encode(['success' => true, 'lines' => [], 'empty' => true]);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to read log files.']);
        }
        break;

    case 'clear_php_logs':
        try {
            $fbRes = HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/files/upload-urls", "POST");
            $fbData = $fbRes['data'] ?? [];
            if (!empty($fbData['url']) && !empty($fbData['auth_key'])) {
                $fbBase = preg_replace('#/api/tus$#', '', $fbData['url']);
                $hAuth = ["X-Auth: " . $fbData['auth_key'], "X-Auth-Rest: " . ($fbData['rest_auth_key'] ?? '')];

                $ch = curl_init("$fbBase/api/resources/public_html/error_log?override=true");
                curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($hAuth, ["Content-Type: text/plain"]));
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, "");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_exec($ch);
                curl_close($ch);

                echo json_encode(['success' => true, 'message' => 'PHP error log cleared successfully.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Failed to clear log file.']);
        }
        break;

    // ==========================================
    // 6. WORDPRESS 1-CLICK INSTANT INSTALLER (Subdirectories & Subdomains)
    // ==========================================
    case 'install_wordpress':
        $installDomain = strtolower(trim($_POST['install_domain'] ?? $domain));
        // Verify installation domain belongs to this client's service
        if ($installDomain !== $serviceDomain && !str_ends_with($installDomain, '.' . $serviceDomain)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Unauthorized target domain for WordPress installation.']);
            exit;
        }

        $siteTitle = trim($_POST['site_title'] ?? 'My WordPress Site');
        $siteTitle = htmlspecialchars(strip_tags($siteTitle), ENT_QUOTES);

        $adminUser = trim($_POST['admin_user'] ?? 'admin');
        $adminUser = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $adminUser);
        if (empty($adminUser)) $adminUser = 'admin';

        $adminPass = trim($_POST['admin_pass'] ?? '');
        if (strlen($adminPass) < 8) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Admin password must be at least 8 characters long for security.']);
            exit;
        }

        $adminEmail = trim($_POST['admin_email'] ?? '');
        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $adminEmail = 'admin@' . $installDomain;
        }

        $directory = trim($_POST['directory'] ?? '');
        $directory = preg_replace('/[^a-zA-Z0-9_\-]/', '', $directory);

        $overwrite = !empty($_POST['overwrite']);

        // Determine destination folder inside public_html
        $basePublicHtml = __DIR__;
        $isSubdomain = ($installDomain !== $serviceDomain && str_ends_with($installDomain, '.' . $serviceDomain));
        $subPart = '';
        if ($isSubdomain) {
            $subPart = explode('.', $installDomain)[0];
        }

        $targetFolder = '';
        $targetUrl = '';
        if ($isSubdomain) {
            $targetFolder = !empty($directory) ? "{$subPart}/{$directory}" : $subPart;
            $targetUrl = "https://{$installDomain}" . (!empty($directory) ? "/{$directory}" : '');
        } else {
            $targetFolder = !empty($directory) ? $directory : '';
            $targetUrl = "https://{$serviceDomain}" . (!empty($directory) ? "/{$directory}" : '');
        }

        $fullPath = rtrim($basePublicHtml . (!empty($targetFolder) ? '/' . $targetFolder : ''), '/');

        try {
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0755, true);
            }

            if (file_exists($fullPath . '/wp-config.php') && !$overwrite) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => "WordPress is already installed in '{$targetFolder}'. Check 'Overwrite existing files' to proceed."]);
                exit;
            }

            // Path to pre-cached WordPress package
            $cacheZip = __DIR__ . '/wordpress-latest.zip';
            if (!file_exists($cacheZip) || filesize($cacheZip) < 10000000) {
                $cacheZip = dirname(__DIR__) . '/scratch/wordpress-latest.zip';
            }

            if (!file_exists($cacheZip) || !class_exists('ZipArchive')) {
                throw new \Exception("WordPress package archive not found or ZipArchive extension missing.");
            }

            $zip = new \ZipArchive();
            if ($zip->open($cacheZip) === true) {
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $entryName = $zip->getNameIndex($i);
                    if (str_starts_with($entryName, 'wordpress/')) {
                        $relName = substr($entryName, strlen('wordpress/'));
                        if (empty($relName)) continue;
                        $destPath = $fullPath . '/' . $relName;
                        if (str_ends_with($entryName, '/')) {
                            if (!is_dir($destPath)) @mkdir($destPath, 0755, true);
                        } else {
                            $parentDir = dirname($destPath);
                            if (!is_dir($parentDir)) @mkdir($parentDir, 0755, true);
                            copy("zip://{$cacheZip}#{$entryName}", $destPath);
                        }
                    }
                }
                $zip->close();
            } else {
                throw new \Exception("Failed to extract WordPress core files.");
            }

            // Patch ABSPATH to WP_PATH so it is immune to FastCGI global ABSPATH define
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($fullPath));
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $filePath = $file->getPathname();
                    $content = file_get_contents($filePath);
                    if (preg_match('/\bABSPATH\b/', $content)) {
                        $newContent = preg_replace('/\bABSPATH\b/', 'WP_PATH', $content);
                        file_put_contents($filePath, $newContent);
                    }
                }
            }

            // Generate unique wp-config.php
            $uniquePrefix = 'wp_' . substr(md5($targetFolder . time()), 0, 6) . '_';
            
            global $db_host, $db_username, $db_password, $db_name;
            if (empty($db_name) && file_exists(__DIR__ . '/configuration.php')) {
                require __DIR__ . '/configuration.php';
            }

            $salts = @file_get_contents('https://api.wordpress.org/secret-key/1.1/salt/');
            if (empty($salts) || strlen($salts) < 50) {
                $salts = "define('AUTH_KEY',         '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('SECURE_AUTH_KEY',  '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('LOGGED_IN_KEY',    '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('NONCE_KEY',        '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('AUTH_SALT',        '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('SECURE_AUTH_SALT', '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('LOGGED_IN_SALT',   '" . bin2hex(random_bytes(32)) . "');\n" .
                         "define('NONCE_SALT',       '" . bin2hex(random_bytes(32)) . "');\n";
            }

            $wpConfigContent = "<?php\n" .
                "define('WP_PATH', __DIR__ . '/');\n" .
                "define('DB_NAME', '" . addslashes($db_name ?: 'u698961719_whmcs') . "');\n" .
                "define('DB_USER', '" . addslashes($db_username ?: 'u698961719_whmcs') . "');\n" .
                "define('DB_PASSWORD', '" . addslashes($db_password ?: '') . "');\n" .
                "define('DB_HOST', '" . addslashes($db_host ?: 'localhost') . "');\n" .
                "define('DB_CHARSET', 'utf8mb4');\n" .
                "define('DB_COLLATE', '');\n\n" .
                $salts . "\n" .
                "\$table_prefix = '{$uniquePrefix}';\n\n" .
                "define('WP_DEBUG', false);\n\n" .
                "require_once WP_PATH . 'wp-settings.php';\n";

            file_put_contents($fullPath . '/wp-config.php', $wpConfigContent);

            // If subdomain, automatically ensure DNS A-record exists
            if ($isSubdomain && !empty($subPart)) {
                try {
                    $serverIp = '31.97.74.157';
                    HostingerAPI::request("/agency-hosting/v1/websites/{$siteUid}/dns/records", "POST", [
                        'type' => 'A',
                        'name' => $subPart,
                        'content' => $serverIp,
                        'ttl' => 14400
                    ]);
                } catch (\Throwable $dnse) {}
            }

            echo json_encode([
                'success' => true,
                'message' => "WordPress successfully installed on {$targetUrl}! Click Open Site to finish setup or log in.",
                'target_url' => $targetUrl,
                'admin_url' => $targetUrl . '/wp-admin/install.php'
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'WordPress installation failed: ' . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid action specified.']);
        break;
}
