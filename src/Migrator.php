<?php
declare(strict_types=1);

namespace W5D;

/** Applies db/migrations/*.sql in order. Called automatically by DB::pdo() so a fresh deployment never meets "no such table". */
final class Migrator
{
    public static bool $ran = false;

    /** @return string[] names applied now */
    public static function run(\PDO $pdo, bool $force = false): array
    {
        if (self::$ran && !$force) return [];
        self::$ran = true;
        if ($pdo->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'mysql') return self::runMysql($pdo);
        $files = glob(ROOT . '/db/migrations/*.sql') ?: [];
        sort($files);
        $pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (name TEXT PRIMARY KEY, applied_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $done = $pdo->query('SELECT name FROM schema_migrations')->fetchAll(\PDO::FETCH_COLUMN);
        $applied = [];
        foreach ($files as $f) {
            $name = basename($f);
            if (in_array($name, $done, true)) continue;
            $pdo->exec('BEGIN IMMEDIATE');
            try {
                // another request may have applied it while we waited for the lock
                $st = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE name=?');
                $st->execute([$name]);
                if (!$st->fetchColumn()) {
                    $pdo->exec((string)file_get_contents($f));
                    $pdo->prepare('INSERT INTO schema_migrations(name) VALUES (?)')->execute([$name]);
                    $applied[] = $name;
                }
                $pdo->exec('COMMIT');
            } catch (\Throwable $e) {
                try { $pdo->exec('ROLLBACK'); } catch (\Throwable) {}
                throw new \RuntimeException("Migration $name failed: " . $e->getMessage(), 0, $e);
            }
        }
        if ($applied && in_array('001_initial.sql', $applied, true)) {
            // fresh database: seed reference data (countries, regions, roles, permissions)
            self::$pending = true;
        }
        return $applied;
    }

    public static bool $pending = false;

    /** MySQL / TiDB: the same files, translated by Dialect. DDL cannot be rolled back there, so a statement that is already done is skipped on replay. */
    private static function runMysql(\PDO $pdo): array
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS schema_migrations (name VARCHAR(191) NOT NULL PRIMARY KEY, applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin');
        $done = $pdo->query('SELECT name FROM schema_migrations')->fetchAll(\PDO::FETCH_COLUMN);
        $files = glob(ROOT . '/db/migrations/*.sql') ?: [];
        sort($files);
        $todo = array_values(array_filter($files, fn($f) => !in_array(basename($f), $done, true)));
        if (!$todo) return [];
        $lock = (int)$pdo->query("SELECT GET_LOCK('w5d_migrate', 30)")->fetchColumn();
        if (!$lock) throw new \RuntimeException('Another request is migrating the database; try again in a moment.');
        $applied = [];
        try {
            $ver = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
            $plan = Dialect::plan($files, stripos($ver, 'tidb') === false);
            $done = $pdo->query('SELECT name FROM schema_migrations')->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($plan as $name => $statements) {
                if (in_array($name, $done, true)) continue;
                foreach ($statements as $st) {
                    try { $pdo->exec($st); }
                    catch (\Throwable $e) { if (!Dialect::benign($e)) throw new \RuntimeException("Migration $name failed: " . $e->getMessage() . ' [' . mb_substr(preg_replace('/\s+/', ' ', $st), 0, 120) . ']', 0, $e); }
                }
                $pdo->prepare('INSERT INTO schema_migrations(name) VALUES (?)')->execute([$name]);
                $applied[] = $name;
            }
        } finally {
            $pdo->query("SELECT RELEASE_LOCK('w5d_migrate')");
        }
        if ($applied && in_array('001_initial.sql', $applied, true)) self::$pending = true;
        return $applied;
    }
}
