<?php
declare(strict_types=1);

namespace W5D;

/**
 * Copies every table between the local SQLite file and a MySQL-compatible database (either direction), then compares row counts.
 * Used by the portal "Database" screen and by bin/db-switch.php. Append-only tables are never emptied: only rows that are missing are added.
 * The source is never modified.
 */
final class DbSync
{
    private const SKIP = ['schema_migrations', 'sqlite_sequence'];

    public static function sqlite(): \PDO
    {
        $path = Env::get('DB_PATH', 'storage/w5d.sqlite');
        if ($path[0] !== '/') $path = ROOT . '/' . $path;
        $pdo = new \PDO('sqlite:' . $path, null, null, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC]);
        $pdo->exec('PRAGMA busy_timeout = 5000');
        return $pdo;
    }

    private static function kind(\PDO $p): string { return $p->getAttribute(\PDO::ATTR_DRIVER_NAME); }

    /** @return list<string> column names of a table */
    private static function columns(\PDO $p, string $t): array
    {
        if (self::kind($p) === 'sqlite') return array_map(fn($r) => (string)$r['name'], $p->query('PRAGMA table_info(' . $t . ')')->fetchAll());
        $st = $p->prepare('SELECT column_name FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? ORDER BY ordinal_position');
        $st->execute([$t]);
        return array_map('strval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }

    private static function q(\PDO $p, string $id): string { return self::kind($p) === 'sqlite' ? '"' . $id . '"' : '`' . $id . '`'; }

    /** @return array<string,int> table => rows */
    public static function counts(\PDO $p): array
    {
        $o = [];
        foreach (DB::tables($p) as $t) if (!in_array($t, self::SKIP, true)) $o[$t] = (int)$p->query('SELECT COUNT(*) FROM ' . self::q($p, $t))->fetchColumn();
        return $o;
    }

    /** Make sure the destination has every table (migrations are applied on connect for MySQL; here for a fresh SQLite). */
    public static function prepare(\PDO $dst): array
    {
        Migrator::$ran = false;
        return Migrator::run($dst, true);
    }

    /**
     * @return array{ok:bool,tables:int,rows:int,log:list<string>,errors:list<string>,diff:array<string,array{0:int,1:int}>}
     */
    public static function copy(\PDO $src, \PDO $dst): array
    {
        @set_time_limit(0);
        $log = []; $errors = []; $rows = 0; $tables = 0;
        $dstKind = self::kind($dst);
        if ($dstKind === 'mysql') $dst->exec('SET FOREIGN_KEY_CHECKS = 0');
        $have = DB::tables($dst);
        foreach (DB::tables($src) as $t) {
            if (in_array($t, self::SKIP, true)) continue;
            if (!in_array($t, $have, true)) { $errors[] = "$t: missing in the destination (prepare it first)"; continue; }
            $sc = self::columns($src, $t); $dc = self::columns($dst, $t);
            $cols = array_values(array_intersect($sc, $dc));
            if (!$cols) { $errors[] = "$t: no common column"; continue; }
            $append = in_array($t, Dialect::APPEND_ONLY, true);
            try {
                if ($append) { $have_ids = []; }
                else if ($dstKind === 'mysql') $dst->exec('TRUNCATE TABLE ' . self::q($dst, $t));
                else $dst->exec('DELETE FROM ' . self::q($dst, $t));
                $verb = $append ? ($dstKind === 'mysql' ? 'INSERT IGNORE' : 'INSERT OR IGNORE') : 'INSERT';
                $qs = implode(',', array_map(fn($c) => self::q($dst, $c), $cols));
                $one = '(' . implode(',', array_fill(0, count($cols), '?')) . ')';
                $read = $src->query('SELECT ' . implode(',', array_map(fn($c) => self::q($src, $c), $cols)) . ' FROM ' . self::q($src, $t));
                $batch = []; $n = 0;
                $flush = function () use (&$batch, $dst, $verb, $t, $qs, $one) {
                    if (!$batch) return;
                    $sql = $verb . ' INTO ' . self::q($dst, $t) . " ($qs) VALUES " . implode(',', array_fill(0, count($batch), $one));
                    $flat = [];
                    foreach ($batch as $r) foreach ($r as $v) $flat[] = $v;
                    $dst->prepare($sql)->execute($flat);
                    $batch = [];
                };
                if ($dstKind === 'sqlite') $dst->exec('BEGIN');
                while ($r = $read->fetch(\PDO::FETCH_NUM)) {
                    $batch[] = $r; $n++;
                    if (count($batch) >= 100) $flush();
                }
                $flush();
                if ($dstKind === 'sqlite') $dst->exec('COMMIT');
                $rows += $n; $tables++;
                $log[] = "$t: $n";
            } catch (\Throwable $e) {
                if ($dstKind === 'sqlite') { try { $dst->exec('ROLLBACK'); } catch (\Throwable) {} }
                $errors[] = "$t: " . mb_substr($e->getMessage(), 0, 200);
            }
        }
        if ($dstKind === 'mysql') $dst->exec('SET FOREIGN_KEY_CHECKS = 1');
        $a = self::counts($src); $b = self::counts($dst); $diff = [];
        foreach ($a as $t => $n) if (($b[$t] ?? -1) !== $n && !in_array($t, Dialect::APPEND_ONLY, true) && !in_array($t, Dialect::LIVE_LOG, true)) $diff[$t] = [$n, $b[$t] ?? -1];
        return ['ok' => !$errors && !$diff, 'tables' => $tables, 'rows' => $rows, 'log' => $log, 'errors' => $errors, 'diff' => $diff];
    }

    /** Connection test: version, table count, migrations, latency. Never throws. */
    public static function test(array $c): array
    {
        $t0 = microtime(true);
        try {
            $pdo = DB::mysql($c);
            $ver = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
            $tables = DB::tables($pdo);
            $mig = in_array('schema_migrations', $tables, true) ? (int)$pdo->query('SELECT COUNT(*) FROM schema_migrations')->fetchColumn() : 0;
            $cipher = '';
            try { $cipher = (string)($pdo->query("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->fetch(\PDO::FETCH_NUM)[1] ?? ''); } catch (\Throwable) {}
            return ['ok' => true, 'version' => $ver, 'tables' => count($tables), 'migrations' => $mig, 'ms' => (int)round((microtime(true) - $t0) * 1000), 'tls' => $cipher !== '', 'tidb' => stripos($ver, 'tidb') !== false];
        } catch (\Throwable $e) {
            $m = preg_replace('/(password|using password)[^,;)]*/i', '$1 …', $e->getMessage());
            return ['ok' => false, 'error' => mb_substr((string)$m, 0, 240), 'ms' => (int)round((microtime(true) - $t0) * 1000)];
        }
    }
}
