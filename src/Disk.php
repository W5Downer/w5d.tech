<?php
declare(strict_types=1);

namespace W5D;

/**
 * Disk budget of the site (the host gives a small quota, 100 MB by default; DISK_QUOTA_MB changes the number) and the safe
 * clean-up tools of the owner image library. Everything here works on fixed folders inside the project: nothing a visitor or
 * the owner types ever becomes a path. Each tool returns ['n' => files touched, 'freed' => bytes].
 */
final class Disk
{
    private const SKIP = ['.git', 'node_modules', 'prodtest'];

    public static function quota(): int { return max(10, (int)Env::get('DISK_QUOTA_MB', '100')) * 1048576; }

    /** Which bucket a path (relative to ROOT) is counted in. */
    public static function bucket(string $rel): string
    {
        $img = 'htdocs/assets/_base/images/';
        if (str_starts_with($rel, $img . 'cards/')) return 'img_cards';
        if (str_starts_with($rel, $img . 'social/')) return 'img_social';
        if (str_starts_with($rel, $img . 'team/')) return 'img_team';
        if (str_starts_with($rel, $img . 'library/')) return 'img_library';
        if (str_starts_with($rel, 'htdocs/')) return 'assets';
        if (str_starts_with($rel, 'storage/sessions/')) return 'sessions';
        if (str_starts_with($rel, 'storage/logs/')) return 'logs';
        if (str_starts_with($rel, 'storage/backups/') || str_starts_with($rel, 'storage/archive/')) return 'backups';
        if (preg_match('#^storage/[^/]+\.sqlite#', $rel)) return 'db';
        if (str_starts_with($rel, 'storage/')) return 'cache';
        if (preg_match('#^(tools|tests|docs|bin)/#', $rel)) return 'dev';
        return 'code';
    }

    /** @return array{total:int,quota:int,free:int,pct:int,buckets:array<string,int>,files:int,at:int,state:string} */
    public static function usage(bool $fresh = false): array
    {
        $cache = ROOT . '/storage/cache/disk-usage.json';
        if (!$fresh && is_file($cache) && time() - (int)filemtime($cache) < 30) {
            $j = json_decode((string)@file_get_contents($cache), true);
            if (is_array($j) && isset($j['total'])) { $j['quota'] = self::quota(); return self::shape($j); }
        }
        $b = []; $files = 0;
        $walk = function (string $dir, string $rel) use (&$walk, &$b, &$files): void {
            $h = @opendir($dir); if (!$h) return;
            while (($e = readdir($h)) !== false) {
                if ($e === '.' || $e === '..' || in_array($e, self::SKIP, true)) continue;
                $p = $dir . '/' . $e; $r = $rel === '' ? $e : $rel . '/' . $e;
                if (is_link($p)) continue;
                if (is_dir($p)) { $walk($p, $r); continue; }
                $s = (int)@filesize($p); $k = self::bucket($r);
                $b[$k] = ($b[$k] ?? 0) + $s; $files++;
            }
            closedir($h);
        };
        $walk(ROOT, '');
        $j = ['total' => array_sum($b), 'buckets' => $b, 'files' => $files, 'at' => time()];
        if (!is_dir(dirname($cache))) @mkdir(dirname($cache), 0775, true);
        @file_put_contents($cache, json_encode($j), LOCK_EX);
        $j['quota'] = self::quota();
        return self::shape($j);
    }

    private static function shape(array $j): array
    {
        $q = (int)$j['quota']; $t = (int)$j['total'];
        $j['free'] = max(0, $q - $t); $j['pct'] = (int)min(100, round($t * 100 / max(1, $q)));
        $j['state'] = $j['pct'] >= 97 ? 'full' : ($j['pct'] >= 85 ? 'tight' : 'ok');
        return $j;
    }

    public static function forget(): void { @unlink(ROOT . '/storage/cache/disk-usage.json'); }

    /** True when there is no room left for new pictures (replacements that shrink a file are always allowed). */
    public static function full(): bool { return self::usage(true)['state'] === 'full'; }

    /* ---------------- clean-up tools ---------------- */

    private static function purge(string $dir, int $olderThanSec, ?string $keep = null, string $glob = '*'): array
    {
        $n = 0; $freed = 0; $limit = time() - $olderThanSec;
        foreach (glob($dir . '/' . $glob) ?: [] as $f) {
            if (!is_file($f) || ($keep !== null && basename($f) === $keep)) continue;
            if ((int)@filemtime($f) > $limit) continue;
            $s = (int)@filesize($f);
            if (@unlink($f)) { $n++; $freed += $s; }
        }
        return ['n' => $n, 'freed' => $freed];
    }

    /** Session files nobody has touched for $days days (the session in use is kept). */
    public static function sessions(int $days = 3): array
    {
        $keep = session_status() === PHP_SESSION_ACTIVE ? 'sess_' . session_id() : null;
        $r = self::purge(ROOT . '/storage/sessions', max(1, $days) * 86400, $keep, 'sess_*'); self::forget(); return $r;
    }

    /** Log files older than $days days. */
    public static function logs(int $days = 14): array { $r = self::purge(ROOT . '/storage/logs', max(1, $days) * 86400, null, '*.log'); self::forget(); return $r; }

    /** Rate-limit counters and similar scratch files older than a day (not the disk meter). */
    public static function cache(): array
    {
        $n = 0; $freed = 0; $limit = time() - 86400;
        $it = is_dir(ROOT . '/storage/cache') ? new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(ROOT . '/storage/cache', \FilesystemIterator::SKIP_DOTS)) : [];
        foreach ($it as $f) {
            if (!$f->isFile() || $f->getFilename() === 'disk-usage.json' || $f->getMTime() > $limit) continue;
            $s = $f->getSize(); if (@unlink($f->getPathname())) { $n++; $freed += $s; }
        }
        self::forget();
        return ['n' => $n, 'freed' => $freed];
    }

    /** SQLite VACUUM: returns the pages that were free to the file system. */
    public static function vacuum(): array
    {
        $p = Env::get('DB_PATH', 'storage/w5d.sqlite'); if ($p === '' || $p[0] !== '/') $p = ROOT . '/' . $p;
        if (Env::get('DB_DRIVER', 'sqlite') !== 'sqlite' || !is_file($p)) return ['n' => 0, 'freed' => 0];
        $before = (int)filesize($p);
        try { DB::pdo()->exec('VACUUM'); } catch (\Throwable) { return ['n' => 0, 'freed' => 0]; }
        clearstatcache(true, $p); self::forget();
        return ['n' => 1, 'freed' => max(0, $before - (int)filesize($p))];
    }

    /**
     * Library pictures with identical content: all but the oldest are removed.
     * @return array{n:int,freed:int,groups:list<list<string>>}
     */
    public static function dupes(bool $apply = false): array
    {
        $by = [];
        foreach (Images::library() as $r) { $h = (string)md5_file(Images::dir() . '/' . $r['file']); $by[$h][] = $r; }
        $n = 0; $freed = 0; $groups = [];
        foreach ($by as $rows) {
            if (count($rows) < 2) continue;
            usort($rows, fn($a, $b) => $a['at'] <=> $b['at'] ?: strcmp($a['file'], $b['file']));
            $groups[] = array_column($rows, 'file');
            foreach (array_slice($rows, 1) as $d) { $n++; $freed += $d['bytes']; if ($apply) Images::delete($d['file']); }
        }
        if ($apply) self::forget();
        return ['n' => $n, 'freed' => $freed, 'groups' => $groups];
    }

    /** Text of the places where a library picture can be referenced (content files, config, templates). */
    private static function corpus(): string
    {
        static $c = null; if ($c !== null) return $c;
        $c = '';
        foreach (['/data/content', '/config', '/views/templates'] as $d) {
            if (!is_dir(ROOT . $d)) continue;
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(ROOT . $d, \FilesystemIterator::SKIP_DOTS)) as $f) {
                if ($f->isFile() && preg_match('/\.(json|php)$/', $f->getFilename()) && $f->getSize() < 2_000_000) $c .= (string)file_get_contents($f->getPathname());
            }
        }
        return $c;
    }

    /** Library pictures that no page, setting or template mentions and that are older than $days days. */
    public static function unused(int $days = 14, bool $apply = false): array
    {
        $corpus = self::corpus(); $n = 0; $freed = 0; $files = [];
        foreach (Images::library() as $r) {
            if ($r['at'] > time() - $days * 86400 || str_contains($corpus, $r['file'])) continue;
            $files[] = $r['file']; $n++; $freed += $r['bytes'];
            if ($apply) Images::delete($r['file']);
        }
        if ($apply) self::forget();
        return ['n' => $n, 'freed' => $freed, 'files' => $files];
    }

    public static function mb(int $b): string { return $b >= 1048576 ? number_format($b / 1048576, 1) . ' MB' : number_format($b / 1024, 0) . ' KB'; }
}
