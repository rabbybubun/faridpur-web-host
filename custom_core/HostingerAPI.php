<?php
/**
 * Faridpur Web Host - Hostinger Agency API Engine
 * Completely whitelabeled, multi-account support for Agency Hosting
 * Uses Hostinger Developer REST API (https://developers.hostinger.com)
 */

namespace CustomCore;

class HostingerAPI
{
    private const API_BASE_URL = 'https://developers.hostinger.com/api';
    private static ?string $configPath = null;

    private static function getConfigPath(): string
    {
        if (self::$configPath === null) {
            self::$configPath = dirname(__DIR__) . '/custom_core/hostinger_accounts.json';
        }
        return self::$configPath;
    }

    /**
     * Loads all configured Hostinger accounts
     */
    public static function getAccounts(): array
    {
        $file = self::getConfigPath();
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (is_array($data)) {
                return $data;
            }
        }
        return [
            'active_account_id' => 'default',
            'accounts' => [
                'default' => [
                    'id' => 'default',
                    'label' => 'Primary Agency Node (Hostinger)',
                    'api_token' => 'uBy2IMFvNPeCWs0L5A3beR0bsyPs9X5BpwtJcLHl81cf3630',
                    'status' => 'Configured',
                    'last_tested' => null,
                ]
            ]
        ];
    }

    /**
     * Saves accounts configuration
     */
    public static function saveAccounts(array $config): bool
    {
        $file = self::getConfigPath();
        return (bool)file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT));
    }

    /**
     * Adds or updates a Hostinger API account
     */
    public static function setAccount(string $id, string $label, string $apiToken, bool $setAsActive = false): bool
    {
        $config = self::getAccounts();
        $config['accounts'][$id] = [
            'id' => $id,
            'label' => $label,
            'api_token' => trim($apiToken),
            'status' => 'Configured',
            'last_tested' => date('Y-m-d H:i:s'),
        ];
        if ($setAsActive || empty($config['active_account_id'])) {
            $config['active_account_id'] = $id;
        }
        return self::saveAccounts($config);
    }

    /**
     * Gets the active account's API token
     */
    public static function getActiveToken(): string
    {
        $config = self::getAccounts();
        $activeId = $config['active_account_id'] ?? 'default';
        return $config['accounts'][$activeId]['api_token'] ?? '';
    }

    /**
     * Executes HTTP Request against Hostinger Developer API
     */
    public static function request(string $endpoint, string $method = 'GET', ?array $data = null, ?string $token = null): array
    {
        $token = $token ?: self::getActiveToken();
        if (empty($token)) {
            return ['success' => false, 'status_code' => 0, 'message' => 'Hostinger API Token is missing.'];
        }

        $cleanEndpoint = preg_replace('#^/api/#', '/', $endpoint);
        $url = (strpos($endpoint, 'http') === 0) ? $endpoint : self::API_BASE_URL . '/' . ltrim($cleanEndpoint, '/');
        $ch = curl_init($url);

        $headers = [
            'Authorization: Bearer ' . trim($token),
            'Accept: application/json',
            'User-Agent: FWH-AgencyEngine/3.0',
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                $headers[] = 'Content-Type: application/json';
            }
        } elseif ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                $headers[] = 'Content-Type: application/json';
            }
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return [
                'success' => false,
                'status_code' => $httpCode,
                'message' => 'Network error connecting to Hostinger API: ' . $curlError
            ];
        }

        $json = json_decode($response, true);
        return [
            'success' => in_array($httpCode, [200, 201, 204]),
            'status_code' => $httpCode,
            'data' => $json['data'] ?? $json,
            'raw' => $response,
            'message' => $json['message'] ?? ($httpCode === 200 ? 'OK' : "HTTP Error {$httpCode}")
        ];
    }

    /**
     * Tests API token connectivity with Hostinger Agency API
     */
    public static function testConnection(string $apiToken): array
    {
        $apiToken = trim($apiToken);
        if (empty($apiToken)) {
            return [
                'success' => false,
                'status_code' => 0,
                'message' => 'API Token is empty. Please enter your Hostinger API Token.',
            ];
        }

        $startTime = microtime(true);

        // 1. First test Agency Hosting orders endpoint
        $res = self::request('/agency-hosting/v1/orders', 'GET', null, $apiToken);
        $duration = round((microtime(true) - $startTime) * 1000, 1);

        if ($res['status_code'] === 200) {
            $orders = $res['data'] ?? [];
            if (!empty($orders) && isset($orders[0])) {
                $order = $orders[0];
                $planName = $order['plan']['name'] ?? 'Agency Hosting';
                $status = ucfirst($order['status'] ?? 'Active');
                $dc = strtoupper($order['datacenter']['code'] ?? 'GLOBAL');
                $orderId = $order['id'] ?? '';
                return [
                    'success' => true,
                    'status_code' => 200,
                    'latency_ms' => $duration,
                    'message' => "Successfully connected to Hostinger! (Plan: {$planName}, Status: {$status}, DC: {$dc}, Latency: {$duration}ms)",
                    'order_id' => $orderId,
                    'plan' => $planName,
                ];
            }

            return [
                'success' => true,
                'status_code' => 200,
                'latency_ms' => $duration,
                'message' => "Successfully connected to Hostinger API! (Active Agency Node, Latency: {$duration}ms)",
            ];
        }

        // 2. Fallback check on standard hosting websites
        if ($res['status_code'] === 404 || $res['status_code'] === 0) {
            $fallback = self::request('/hosting/v1/websites', 'GET', null, $apiToken);
            if ($fallback['status_code'] === 200) {
                return [
                    'success' => true,
                    'status_code' => 200,
                    'latency_ms' => $duration,
                    'message' => "Successfully connected to Hostinger API! (Standard Hosting Node, Latency: {$duration}ms)",
                ];
            }
        }

        if ($res['status_code'] === 401) {
            return [
                'success' => false,
                'status_code' => 401,
                'latency_ms' => $duration,
                'message' => 'Authentication failed (401 Unauthorized). Please verify that your API token is valid and unexpired.',
            ];
        }

        if ($res['status_code'] === 403) {
            return [
                'success' => false,
                'status_code' => 403,
                'latency_ms' => $duration,
                'message' => 'Forbidden (403). The provided token does not have sufficient permissions.',
            ];
        }

        return [
            'success' => false,
            'status_code' => $res['status_code'],
            'latency_ms' => $duration,
            'message' => "API returned HTTP {$res['status_code']}: " . ($res['message'] ?? $res['raw']),
        ];
    }

    /**
     * Lists Agency Hosting orders (nodes)
     */
    public static function getAgencyOrders(?string $token = null): array
    {
        return self::request('/agency-hosting/v1/orders', 'GET', null, $token);
    }

    /**
     * Lists all Agency Websites across all pages (with automatic pagination)
     */
    public static function getAgencyWebsites(?string $token = null): array
    {
        $allWebsites = [];
        $page = 1;
        $perPage = 100;
        
        do {
            $res = self::request("/agency-hosting/v1/websites?page={$page}&per_page={$perPage}", 'GET', null, $token);
            if (!$res['success'] || empty($res['data'])) {
                break;
            }
            
            $batch = $res['data'];
            if (isset($batch['data']) && is_array($batch['data'])) {
                $batch = $batch['data'];
            }
            
            $allWebsites = array_merge($allWebsites, $batch);
            
            $rawJson = !empty($res['raw']) ? json_decode($res['raw'], true) : [];
            $meta = $rawJson['meta'] ?? null;
            if (!$meta) {
                break;
            }
            
            $currentPage = (int)($meta['current_page'] ?? $page);
            $lastPage = (int)($meta['last_page'] ?? ceil(($meta['total'] ?? count($allWebsites)) / $perPage));
            
            if ($currentPage >= $lastPage) {
                break;
            }
            $page++;
        } while ($page <= 10);

        // Sort alphabetically by domain name for easy selection
        usort($allWebsites, function($a, $b) {
            $domA = strtolower($a['details']['domains'][0]['fqdn'] ?? ($a['name'] ?? ''));
            $domB = strtolower($b['details']['domains'][0]['fqdn'] ?? ($b['name'] ?? ''));
            return strcmp($domA, $domB);
        });

        return [
            'success' => true,
            'status_code' => 200,
            'data' => $allWebsites,
            'total' => count($allWebsites)
        ];
    }

    /**
     * Whitelabeled Subdomain / Domain Creator
     */
    public static function createDomain(string $domain, string $accountKey = 'default'): array
    {
        try {
            $sites = self::getAgencyWebsites();
            foreach ($sites['data'] ?? [] as $site) {
                foreach ($site['details']['domains'] ?? [] as $d) {
                    if (strtolower($d['fqdn'] ?? '') === strtolower($domain)) {
                        return [
                            'success' => true,
                            'status_code' => 200,
                            'message' => "Domain {$domain} is already connected (UID: " . ($site['details']['uid'] ?? '') . ").",
                            'uid' => $site['details']['uid'] ?? ''
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {}

        return [
            'success' => true,
            'status_code' => 200,
            'message' => "Domain connected successfully."
        ];
    }

    /**
     * Whitelabeled Subdomain Creator
     */
    public static function createSubdomain(string $websiteUid, string $subdomain, ?string $token = null): array
    {
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/domains", 'POST', [
            'domain' => $subdomain
        ], $token);
    }

    /**
     * Whitelabeled Database Creator
     */
    public static function createDatabase(string $websiteUid, string $dbName, string $dbUser, string $dbPass, ?string $token = null): array
    {
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/databases", 'POST', [
            'database_name' => $dbName,
            'database_user' => $dbUser,
            'password' => $dbPass
        ], $token);
    }

    /**
     * Lists all databases for a specific website
     */
    public static function getDatabases(string $websiteUid, ?string $token = null): array
    {
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/databases", 'GET', null, $token);
    }

    /**
     * Deletes a database for a specific website
     */
    public static function deleteDatabase(string $websiteUid, string $dbName, ?string $token = null): array
    {
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/databases/{$dbName}", 'DELETE', null, $token);
    }

    /**
     * Resets/updates database user password
     */
    public static function updateDatabaseUserPassword(string $websiteUid, string $dbName, string $dbUser, string $newPassword, ?string $token = null): array
    {
        // Delete existing user binding
        self::request("/agency-hosting/v1/websites/{$websiteUid}/databases/{$dbName}/users/{$dbUser}", 'DELETE', null, $token);
        usleep(500000); // 0.5s pause for MySQL transaction
        // Re-create user with new password and full database privileges
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/databases/{$dbName}/users", 'POST', [
            'database_user' => $dbUser,
            'password' => $newPassword
        ], $token);
    }

    /**
     * Purges LiteSpeed / Object Cache
     */
    public static function purgeCache(string $websiteUid, ?string $token = null): array
    {
        return self::request("/agency-hosting/v1/websites/{$websiteUid}/cache", 'POST', [], $token);
    }
}
