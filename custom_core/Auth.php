<?php
/**
 * Faridpur Web Host - Custom Core Authentication Handler
 * Supports native WHMCS Bcrypt passwords seamlessly
 */

namespace CustomCore;

use PDO;

class Auth
{
    /** Session keys owned by the custom FWH admin/client portal. */
    private static function customSessionKeys(): array
    {
        return [
            'fwh_admin_id', 'fwh_admin_username', 'fwh_admin_email', 'fwh_admin_role',
            'fwh_user_id', 'fwh_client_id', 'fwh_name', 'fwh_email', 'fwh_company',
            'fwh_impersonated_by_admin', 'fwh_impersonated_client_name',
            'uid', 'cid', 'upw', 'adminid',
        ];
    }

    private static function startCustomSession(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }
        // One shared session for /admin/* and the client area: the cookie
        // MUST use path=/ or an admin login under /admin/ is never sent to
        // /viewinvoice.php or /clientarea.php (login redirect bug).
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
        // Drop any legacy duplicate cookie scoped to /admin so the browser
        // stops sending two different PHPSESSID values.
        if (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false && !headers_sent()) {
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => '/admin',
                'secure' => $https,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }

    public static function initSession(): void
    {
        static $initialized = false;
        if ($initialized) {
            if (session_status() === PHP_SESSION_NONE) {
                self::startCustomSession();
            }
            return;
        }
        $initialized = true;

        // Start/read the custom session FIRST and snapshot its auth keys.
        // WHMCS init.php starts its own session and replaces $_SESSION,
        // which used to wipe the admin login (invoice View -> login page)
        // and the login-as-client impersonation (no profile/back bar).
        self::startCustomSession();
        $snapshot = [];
        foreach (self::customSessionKeys() as $key) {
            if (isset($_SESSION[$key])) {
                $snapshot[$key] = $_SESSION[$key];
            }
        }

        if (PHP_SAPI !== 'cli' && !defined('WHMCS') && strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') === false) {
            if (!defined('CLIENTAREA')) {
                define('CLIENTAREA', true);
            }
            $whmcsInit = dirname(__DIR__) . '/init.php';
            if (file_exists($whmcsInit)) {
                require_once $whmcsInit;
            }
        }

        if (session_status() === PHP_SESSION_NONE) {
            self::startCustomSession();
        }
        // Restore custom auth keys over whatever WHMCS init left behind.
        foreach ($snapshot as $key => $value) {
            $_SESSION[$key] = $value;
        }
    }

    /**
     * Persist current custom auth keys into the shared PHPSESSID session so
     * admin and client-area pages see the same login/impersonation state,
     * even when WHMCS init switched the active session.
     */
    public static function persistCustomSession(): void
    {
        if (PHP_SAPI === 'cli' || session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }
        if (session_name() === 'PHPSESSID') {
            return; // already the shared session
        }
        $values = [];
        foreach (self::customSessionKeys() as $key) {
            if (isset($_SESSION[$key])) {
                $values[$key] = $_SESSION[$key];
            }
        }
        $activeName = session_name();
        $activeId = session_id();
        session_write_close();
        session_name('PHPSESSID');
        if (!empty($_COOKIE['PHPSESSID'])) {
            session_id($_COOKIE['PHPSESSID']);
        }
        self::startCustomSession();
        foreach (self::customSessionKeys() as $key) {
            unset($_SESSION[$key]);
        }
        foreach ($values as $key => $value) {
            $_SESSION[$key] = $value;
        }
        session_write_close();
        session_name($activeName);
        session_id($activeId);
        self::startCustomSession();
        foreach ($values as $key => $value) {
            $_SESSION[$key] = $value;
        }
    }

    private static function syncWhmcsLogin(array $client, int $userId = 0): void
    {
        $clientId = (int)$client['id'];
        if ($userId <= 0) {
            try {
                $db = Database::connect();
                $st = $db->prepare("SELECT auth_user_id FROM tblusers_clients WHERE client_id = ? ORDER BY id ASC LIMIT 1");
                $st->execute([$clientId]);
                $userId = (int)$st->fetchColumn();
            } catch (\Throwable $e) {}
        }

        $_SESSION['fwh_user_id'] = $userId > 0 ? $userId : $clientId;
        $_SESSION['fwh_client_id'] = $clientId;
        $_SESSION['fwh_name'] = trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? ''));
        $_SESSION['fwh_email'] = $client['email'] ?? '';
        $_SESSION['fwh_company'] = $client['companyname'] ?? '';
        $_SESSION['uid'] = $clientId;
        $_SESSION['cid'] = $clientId;

        if (class_exists('\WHMCS\Session')) {
            try {
                \WHMCS\Session::set('uid', $clientId);
                \WHMCS\Session::set('cid', $clientId);
            } catch (\Throwable $e) {}
        }
        if ($userId > 0 && class_exists('\WHMCS\User\User') && class_exists('\Auth')) {
            try {
                $whmcsUser = \WHMCS\User\User::find($userId);
                if ($whmcsUser) {
                    \Auth::login($whmcsUser);
                    \Auth::setClientId($clientId);
                }
            } catch (\Throwable $e) {}
        }
    }

    public static function loginWithGoogleToken(string $idToken): array
    {
        self::initSession();
        $idToken = trim($idToken);
        if (empty($idToken)) {
            return ['success' => false, 'message' => 'Missing Google authentication token.'];
        }

        $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $raw = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $payload = json_decode((string)$raw, true);
        $expectedClientId = '546708890177-7jbla0aiv9pu84cejpacog3d2pums7jg.apps.googleusercontent.com';
        if ($code !== 200 || !is_array($payload) || empty($payload['email']) || ($payload['aud'] ?? '') !== $expectedClientId) {
            return ['success' => false, 'message' => 'Google token verification failed. Please try again.'];
        }
        if (empty($payload['email_verified']) || ($payload['email_verified'] !== true && $payload['email_verified'] !== 'true')) {
            return ['success' => false, 'message' => 'Your Google email address is not verified.'];
        }

        $email = strtolower(trim($payload['email']));
        $firstName = trim($payload['given_name'] ?? '');
        $lastName = trim($payload['family_name'] ?? '');
        if (empty($firstName)) {
            $parts = explode(' ', trim($payload['name'] ?? 'Client'), 2);
            $firstName = $parts[0] ?: 'Client';
            $lastName = $lastName ?: ($parts[1] ?? '');
        }

        $db = Database::connect();

        // 1. Check existing tblusers
        $uStmt = $db->prepare("SELECT id FROM tblusers WHERE LOWER(email) = ? LIMIT 1");
        $uStmt->execute([$email]);
        $userId = (int)$uStmt->fetchColumn();

        $client = null;
        if ($userId > 0) {
            $cStmt = $db->prepare("
                SELECT c.id, c.firstname, c.lastname, c.companyname, c.email, c.status
                FROM tblusers_clients uc
                JOIN tblclients c ON uc.client_id = c.id
                WHERE uc.auth_user_id = ?
                ORDER BY uc.client_id ASC
                LIMIT 1
            ");
            $cStmt->execute([$userId]);
            $client = $cStmt->fetch();
        }

        if (!$client) {
            $cfStmt = $db->prepare("SELECT id, firstname, lastname, companyname, email, status FROM tblclients WHERE LOWER(email) = ? LIMIT 1");
            $cfStmt->execute([$email]);
            $client = $cfStmt->fetch();
        }

        if ($client) {
            if (strtolower($client['status'] ?? 'Active') === 'closed') {
                return ['success' => false, 'message' => 'Your account is closed. Please contact support.'];
            }
            if ($userId <= 0) {
                $randHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
                $db->prepare("INSERT INTO tblusers (first_name, last_name, email, password, email_verified_at, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW(), NOW())")
                   ->execute([$firstName, $lastName, $email, $randHash]);
                $userId = (int)$db->lastInsertId();
                $db->prepare("INSERT INTO tblusers_clients (auth_user_id, client_id, owner, created_at, updated_at) VALUES (?, ?, 1, NOW(), NOW())")
                   ->execute([$userId, (int)$client['id']]);
            }
            self::syncWhmcsLogin($client, $userId);
            return ['success' => true, 'client' => $client];
        }

        // 2. Auto-create new account for new Gmail user
        $randHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
        $db->beginTransaction();
        try {
            $db->prepare("INSERT INTO tblclients (firstname, lastname, companyname, email, currency, datecreated, status, email_verified) VALUES (?, ?, '', ?, 2, CURDATE(), 'Active', 1)")
               ->execute([$firstName, $lastName, $email]);
            $newClientId = (int)$db->lastInsertId();

            $db->prepare("INSERT INTO tblusers (first_name, last_name, email, password, email_verified_at, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW(), NOW())")
               ->execute([$firstName, $lastName, $email, $randHash]);
            $newUserId = (int)$db->lastInsertId();

            $db->prepare("INSERT INTO tblusers_clients (auth_user_id, client_id, owner, created_at, updated_at) VALUES (?, ?, 1, NOW(), NOW())")
               ->execute([$newUserId, $newClientId]);

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Could not create account with Google: ' . $e->getMessage()];
        }

        $newClient = [
            'id' => $newClientId,
            'firstname' => $firstName,
            'lastname' => $lastName,
            'companyname' => '',
            'email' => $email,
            'status' => 'Active',
        ];
        self::syncWhmcsLogin($newClient, $newUserId);
        return ['success' => true, 'client' => $newClient];
    }

    public static function loginUser(string $email, string $password): array
    {
        self::initSession();
        $db = Database::connect();
        $email = trim($email);

        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Please enter both email and password.'];
        }

        // 1. Check tblusers
        $stmt = $db->prepare("SELECT id, email, password FROM tblusers WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            // Find linked client in tblusers_clients
            $clientStmt = $db->prepare("
                SELECT c.id, c.firstname, c.lastname, c.companyname, c.email, c.status
                FROM tblusers_clients uc
                JOIN tblclients c ON uc.client_id = c.id
                WHERE uc.auth_user_id = ?
                ORDER BY uc.client_id ASC
                LIMIT 1
            ");
            $clientStmt->execute([$user['id']]);
            $client = $clientStmt->fetch();

            if (!$client) {
                // Direct fallback matching email in tblclients
                $cfStmt = $db->prepare("SELECT id, firstname, lastname, companyname, email, status FROM tblclients WHERE email = ? LIMIT 1");
                $cfStmt->execute([$email]);
                $client = $cfStmt->fetch();
            }

            if ($client) {
                if (strtolower($client['status'] ?? 'Active') === 'closed') {
                    return ['success' => false, 'message' => 'Your account is closed. Please contact support.'];
                }

                self::syncWhmcsLogin($client, (int)$user['id']);

                return ['success' => true, 'client' => $client];
            }
        }

        // 2. Direct fallback to tblclients (for older accounts without tblusers record)
        $cStmt = $db->prepare("SELECT id, firstname, lastname, companyname, email, password, status FROM tblclients WHERE email = ? LIMIT 1");
        $cStmt->execute([$email]);
        $clientDirect = $cStmt->fetch();

        if ($clientDirect && !empty($clientDirect['password']) && password_verify($password, $clientDirect['password'])) {
            self::syncWhmcsLogin($clientDirect, 0);

            return ['success' => true, 'client' => $clientDirect];
        }

        return ['success' => false, 'message' => 'Invalid email or password. Please try again.'];
    }

    public static function isUserLoggedIn(): bool
    {
        self::initSession();
        if (!empty($_SESSION['fwh_impersonated_by_admin']) && !self::isAdminLoggedIn()) {
            self::logoutUser();
            return false;
        }
        if (!empty($_SESSION['fwh_client_id']) || !empty($_SESSION['uid'])) {
            return true;
        }
        if (class_exists('\Auth')) {
            try {
                $whmcsClient = \Auth::client();
                if ($whmcsClient && !empty($whmcsClient->id)) {
                    $_SESSION['fwh_client_id'] = (int)$whmcsClient->id;
                    $_SESSION['uid'] = (int)$whmcsClient->id;
                    return true;
                }
            } catch (\Throwable $e) {}
        }
        return false;
    }

    public static function getCurrentClientId(): ?int
    {
        self::initSession();
        if (!empty($_SESSION['fwh_client_id'])) {
            return (int)$_SESSION['fwh_client_id'];
        }
        if (!empty($_SESSION['uid'])) {
            return (int)$_SESSION['uid'];
        }
        if (class_exists('\Auth')) {
            try {
                $whmcsClient = \Auth::client();
                if ($whmcsClient && !empty($whmcsClient->id)) {
                    return (int)$whmcsClient->id;
                }
            } catch (\Throwable $e) {}
        }
        return null;
    }

    public static function getCurrentClient(): ?array
    {
        $clientId = self::getCurrentClientId();
        if (!$clientId) {
            return null;
        }

        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM tblclients WHERE id = ? LIMIT 1");
        $stmt->execute([$clientId]);
        return $stmt->fetch() ?: null;
    }

    public static function logoutUser(): void
    {
        self::initSession();
        if (class_exists('\Auth')) {
            try {
                \Auth::logout();
            } catch (\Throwable $e) {}
        }
        unset(
            $_SESSION['fwh_user_id'],
            $_SESSION['fwh_client_id'],
            $_SESSION['fwh_name'],
            $_SESSION['fwh_email'],
            $_SESSION['fwh_company'],
            $_SESSION['uid'],
            $_SESSION['cid'],
            $_SESSION['upw'],
            $_SESSION['fwh_impersonated_by_admin'],
            $_SESSION['fwh_impersonated_client_name']
        );
        self::persistCustomSession();
    }

    public static function loginAdmin(string $username, string $password): array
    {
        self::initSession();
        $db = Database::connect();
        $username = trim($username);

        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Please enter username and password.'];
        }

        $stmt = $db->prepare("
            SELECT id, username, email, password, passwordhash, roleid, disabled 
            FROM tbladmins 
            WHERE (LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)) 
            LIMIT 1
        ");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if ($admin) {
            $isPasswordValid = false;

            if (!empty($admin['passwordhash']) && password_verify($password, $admin['passwordhash'])) {
                $isPasswordValid = true;
            } elseif (!empty($admin['password']) && password_verify($password, $admin['password'])) {
                $isPasswordValid = true;
            }

            if ($isPasswordValid) {
                if (!empty($admin['disabled'])) {
                    return ['success' => false, 'message' => 'This admin account is disabled.'];
                }

                $_SESSION['fwh_admin_id'] = $admin['id'];
                $_SESSION['fwh_admin_username'] = $admin['username'];
                $_SESSION['fwh_admin_email'] = $admin['email'];
                $_SESSION['fwh_admin_role'] = $admin['roleid'];
                self::persistCustomSession();

                return ['success' => true, 'admin' => $admin];
            }
        }

        return ['success' => false, 'message' => 'Invalid admin username or password.'];
    }

    public static function isAdminLoggedIn(): bool
    {
        self::initSession();
        if (!empty($_SESSION['fwh_admin_id'])) {
            return true;
        }
        if (!empty($_SESSION['adminid'])) {
            $_SESSION['fwh_admin_id'] = (int)$_SESSION['adminid'];
            if (empty($_SESSION['fwh_admin_username'])) {
                try {
                    $db = Database::connect();
                    $stmt = $db->prepare("SELECT username, email, roleid FROM tbladmins WHERE id = ?");
                    $stmt->execute([(int)$_SESSION['adminid']]);
                    $adm = $stmt->fetch();
                    if ($adm) {
                        $_SESSION['fwh_admin_username'] = $adm['username'];
                        $_SESSION['fwh_admin_email'] = $adm['email'];
                        $_SESSION['fwh_admin_role'] = ($adm['roleid'] == 1) ? 'Super Admin' : 'Admin';
                    } else {
                        $_SESSION['fwh_admin_username'] = 'Admin';
                    }
                } catch (\Throwable $e) {
                    $_SESSION['fwh_admin_username'] = 'Admin';
                }
            }
            return true;
        }
        return false;
    }

    public static function getAdminRoleId(): int
    {
        self::initSession();
        if (isset($_SESSION['fwh_admin_role']) && is_numeric($_SESSION['fwh_admin_role'])) {
            return (int)$_SESSION['fwh_admin_role'];
        }
        $aid = (int)($_SESSION['fwh_admin_id'] ?? 0);
        if ($aid > 0) {
            try {
                $db = Database::connect();
                $st = $db->prepare("SELECT roleid FROM tbladmins WHERE id = ? LIMIT 1");
                $st->execute([$aid]);
                $rid = (int)$st->fetchColumn();
                if ($rid > 0) {
                    $_SESSION['fwh_admin_role'] = $rid;
                    return $rid;
                }
            } catch (\Throwable $e) {}
        }
        return 1;
    }

    public static function logoutAdmin(): void
    {
        self::initSession();
        if (!empty($_SESSION['fwh_impersonated_by_admin'])) {
            self::logoutUser();
        }
        unset(
            $_SESSION['fwh_admin_id'],
            $_SESSION['fwh_admin_username'],
            $_SESSION['fwh_admin_email'],
            $_SESSION['fwh_admin_role'],
            $_SESSION['adminid']
        );
        self::persistCustomSession();
    }

    public static function is2FAEnabled($clientId = null): bool
    {
        if (!$clientId) {
            $clientId = self::getCurrentClientId();
        }
        if (!$clientId) {
            return false;
        }
        try {
            $db = Database::connect();
            $stmt = $db->prepare("SELECT authmodule FROM tblclients WHERE id = ?");
            $stmt->execute([(int)$clientId]);
            $module = $stmt->fetchColumn();
            return !empty($module);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function destroySession(): void
    {
        self::initSession();
        self::logoutUser();
        self::logoutAdmin();
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }
}
