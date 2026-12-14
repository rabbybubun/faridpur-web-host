<?php
/**
 * Faridpur Web Host - Custom Core Database Handler
 * Zero-license, direct high-performance PDO connection
 */

namespace CustomCore;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function connect(): PDO
    {
        if (self::$instance === null) {
            $configFile = dirname(__DIR__) . '/configuration.php';
            if (!file_exists($configFile)) {
                throw new \Exception("Configuration file not found.");
            }

            require $configFile;

            /** @var string $db_host */
            /** @var string $db_port */
            /** @var string $db_name */
            /** @var string $db_username */
            /** @var string $db_password */
            /** @var string $mysql_charset */

            $portStr = !empty($db_port) ? ";port={$db_port}" : "";
            $charset = "utf8mb4";
            $dsn = "mysql:host={$db_host}{$portStr};dbname={$db_name};charset={$charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $db_username, $db_password, $options);
            } catch (PDOException $e) {
                die("Database connection error: " . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$instance;
    }

    public static function getRegistrarConfig(string $registrar): array
    {
        $opts = [];
        $jsonFile = __DIR__ . '/registrars.json';
        if (file_exists($jsonFile)) {
            $all = json_decode(file_get_contents($jsonFile), true);
            if (is_array($all) && !empty($all[$registrar]) && is_array($all[$registrar])) {
                $opts = $all[$registrar];
            }
        }
        try {
            $db = self::connect();
            $st = $db->prepare("SELECT setting, value FROM tblregistrars WHERE registrar = ?");
            $st->execute([$registrar]);
            foreach ($st->fetchAll() as $r) {
                $val = $r['value'];
                if (strpos($val, '2$') !== 0 && !isset($opts[$r['setting']])) {
                    $opts[$r['setting']] = $val;
                }
            }
        } catch (\Throwable $e) {}
        return $opts;
    }
}
