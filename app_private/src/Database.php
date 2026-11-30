<?php
namespace Madar;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;
    private static array $config = [];

    public static function init(array $config): void {
        self::$config = $config;
    }

    public static function get(): PDO {
        if (self::$instance === null) {
            $cfg = self::$config['database'] ?? [];
            $driver = $cfg['driver'] ?? 'mysql';

            try {
                if ($driver === 'sqlite') {
                    $dbPath = $cfg['database'];
                    $dir = dirname($dbPath);
                    if (!is_dir($dir)) {
                        mkdir($dir, 0777, true);
                    }
                    self::$instance = new PDO("sqlite:" . $dbPath);
                    self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                    self::$instance->exec("PRAGMA foreign_keys = ON;");
                } else {
                    $dsn = sprintf(
                        "mysql:host=%s;port=%d;dbname=%s;charset=%s",
                        $cfg['host'] ?? 'localhost',
                        $cfg['port'] ?? 3306,
                        $cfg['database'] ?? 'madar_alard',
                        $cfg['charset'] ?? 'utf8mb4'
                    );

                    self::$instance = new PDO($dsn, $cfg['username'] ?? 'root', $cfg['password'] ?? '', [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . ($cfg['charset'] ?? 'utf8mb4') . " COLLATE " . ($cfg['collation'] ?? 'utf8mb4_unicode_ci')
                    ]);
                }
            } catch (PDOException $e) {
                error_log("Database Connection Error: " . $e->getMessage());
                throw new \RuntimeException("تعذر الاتصال بقاعدة البيانات. يرجى مراجعة إعدادات الاتصال في ملف config.php أو لوحة hPanel.");
            }
        }

        return self::$instance;
    }

    public static function query(string $sql, array $params = []): \PDOStatement {
        $stmt = self::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array {
        $result = self::query($sql, $params)->fetch();
        return $result ?: null;
    }

    public static function fetchAll(string $sql, array $params = []): array {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert(string $table, array $data): int {
        $keys = array_keys($data);
        $fields = implode(', ', array_map(fn($k) => "`$k`", $keys));
        $placeholders = implode(', ', array_map(fn($k) => ":$k", $keys));

        $sql = "INSERT INTO `$table` ($fields) VALUES ($placeholders)";
        self::query($sql, $data);
        return (int) self::get()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int {
        $setClauses = [];
        $params = [];
        foreach ($data as $key => $val) {
            $setClauses[] = "`$key` = :set_$key";
            $params["set_$key"] = $val;
        }
        $params = array_merge($params, $whereParams);
        $sql = "UPDATE `$table` SET " . implode(', ', $setClauses) . " WHERE $where";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    public static function delete(string $table, string $where, array $params = []): int {
        $sql = "DELETE FROM `$table` WHERE $where";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    public static function lastInsertId(): int {
        return (int) self::get()->lastInsertId();
    }

    public static function beginTransaction(): void {
        self::get()->beginTransaction();
    }

    public static function commit(): void {
        self::get()->commit();
    }

    public static function rollBack(): void {
        if (self::get()->inTransaction()) {
            self::get()->rollBack();
        }
    }
}
