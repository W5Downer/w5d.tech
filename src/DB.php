<?php
declare(strict_types=1);

namespace W5D;

/** Single PDO connection chosen from .env. SQLite is the default. */
final class DB
{
    private static ?\PDO $pdo = null;

    private static ?array $cfg = null;

    /** The engine in use: a MySQL profile chosen in the portal, else .env (DB_DRIVER). */
    public static function config(): array
    {
        if (self::$cfg) return self::$cfg;
        if ($p = DbProfiles::active()) {
            return self::$cfg = ['driver' => 'mysql', 'host' => $p['host'], 'port' => (int)$p['port'], 'database' => $p['database'], 'username' => $p['username'],
                'password' => DbProfiles::password($p), 'tls' => !empty($p['tls']), 'slot' => (int)$p['slot'], 'name' => $p['name']];
        }
        $d = (string)Env::get('DB_DRIVER', 'sqlite');
        return self::$cfg = ['driver' => $d, 'host' => Env::get('DB_HOST', 'localhost'), 'port' => (int)Env::get('DB_PORT', $d === 'mysql' ? '3306' : '5432'),
            'database' => Env::get('DB_DATABASE', 'w5d'), 'username' => Env::get('DB_USERNAME'), 'password' => Env::get('DB_PASSWORD'), 'tls' => Env::bool('DB_TLS', false), 'slot' => 0, 'name' => ''];
    }

    public static function driver(): string { return self::config()['driver']; }

    /** A MySQL/TiDB connection (also used by the portal to test a profile before it is activated). */
    public static function mysql(array $c): \PDO
    {
        $opt = [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC, \PDO::ATTR_EMULATE_PREPARES => false, \PDO::ATTR_TIMEOUT => 8];
        if (!empty($c['tls'])) {
            foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt', '/etc/ssl/cert.pem', '/etc/ssl/ca-bundle.pem'] as $ca) if (is_file($ca)) { $opt[\PDO::MYSQL_ATTR_SSL_CA] = $ca; break; }
            $opt[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int)$c['port'], $c['database']);
        $pdo = new \PDO($dsn, (string)$c['username'], (string)$c['password'], $opt);
        // UTC like SQLite's CURRENT_TIMESTAMP; lenient GROUP BY like SQLite; strict enough to refuse silent truncation
        $pdo->exec("SET time_zone = '+00:00'");
        $pdo->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
        return $pdo;
    }

    public static function pdo(): \PDO
    {
        if (self::$pdo) return self::$pdo;
        $c = self::config();
        $driver = $c['driver'];
        $opt = [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC];
        if ($driver === 'sqlite') {
            $path = Env::get('DB_PATH', 'storage/w5d.sqlite');
            if ($path[0] !== '/') $path = ROOT . '/' . $path;
            $new = !is_file($path);
            if (!is_dir(dirname($path))) @mkdir(dirname($path), 0775, true);
            $pdo = new \PDO('sqlite:' . $path, null, null, $opt);
            if ($new) @chmod($path, 0600);
            foreach (['journal_mode = WAL', 'foreign_keys = ON', 'busy_timeout = 5000', 'synchronous = NORMAL', 'wal_autocheckpoint = 1000'] as $p) {
                $pdo->exec('PRAGMA ' . $p);
            }
            if (Env::get('DB_AUTO_MIGRATE', 'true') !== 'false') Migrator::run($pdo);
        } elseif ($driver === 'mysql') {
            $pdo = self::mysql($c);
            if (Env::get('DB_AUTO_MIGRATE', 'true') !== 'false') Migrator::run($pdo);
        } elseif ($driver === 'pgsql') {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $c['host'], $c['port'], $c['database']);
            $pdo = new \PDO($dsn, $c['username'], $c['password'], $opt);
        } else {
            throw new \RuntimeException("Unsupported DB_DRIVER: $driver");
        }
        self::$pdo = $pdo;
        if (Migrator::$pending) { Migrator::$pending = false; RefData::sync(); }
        return $pdo;
    }

    public static function available(): bool
    {
        try { self::pdo(); return true; } catch (\Throwable) { return false; }
    }

    public static function q(string $sql, array $p = []): \PDOStatement
    {
        $pdo = self::pdo();
        if (self::$cfg['driver'] === 'mysql') [$sql, $p] = Dialect::query($sql, $p);
        $st = $pdo->prepare($sql);
        $st->execute($p);
        return $st;
    }

    public static function all(string $sql, array $p = []): array { return self::q($sql, $p)->fetchAll(); }
    public static function one(string $sql, array $p = []): ?array { return self::q($sql, $p)->fetch() ?: null; }
    public static function val(string $sql, array $p = []): mixed { $r = self::q($sql, $p)->fetch(\PDO::FETCH_NUM); return $r ? $r[0] : null; }

    public static function insert(string $table, array $row): int
    {
        $cols = array_keys($row);
        self::q('INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($row));
        return (int)self::pdo()->lastInsertId();
    }

    /** Forget the open connection (the browser installer switches to the database it has just configured). */
    public static function reset(): void { self::$pdo = null; self::$cfg = null; Migrator::$ran = false; }

    /** Table names of the active database. */
    public static function tables(?\PDO $pdo = null): array
    {
        $pdo ??= self::pdo();
        $sql = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'sqlite' ? "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name" : 'SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() ORDER BY table_name';
        return array_map('strval', $pdo->query($sql)->fetchAll(\PDO::FETCH_COLUMN));
    }
}
