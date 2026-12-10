<?php
declare(strict_types=1);

namespace W5D;

/**
 * Database profiles: up to five MySQL-compatible databases (TiDB Cloud Starter, any MySQL) next to the local SQLite file, and the choice of
 * which engine the site uses right now. Kept in two small files under storage/ (never in the database itself, so a broken remote database
 * can always be left again from the command line: php bin/db-switch.php use local). Passwords are sealed with the application key.
 */
final class DbProfiles
{
    public const MAX = 5;
    private static ?array $active = null;

    private static function file(): string { return ROOT . '/storage/db-profiles.json'; }
    private static function activeFile(): string { return ROOT . '/storage/db-active.json'; }

    private static function read(string $f): array
    {
        $j = is_file($f) ? json_decode((string)@file_get_contents($f), true) : null;
        return is_array($j) ? $j : [];
    }

    private static function write(string $f, array $d): void
    {
        @mkdir(dirname($f), 0775, true);
        $tmp = $f . '.' . bin2hex(random_bytes(3)) . '.tmp';
        file_put_contents($tmp, json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
        @chmod($tmp, 0600);
        rename($tmp, $f);
    }

    /** @return array<int,array> slot (1..5) => profile, password still sealed */
    public static function all(): array
    {
        $o = [];
        foreach (self::read(self::file()) as $k => $p) if (is_array($p) && ctype_digit((string)$k) && (int)$k >= 1 && (int)$k <= self::MAX) $o[(int)$k] = $p;
        ksort($o);
        return $o;
    }

    public static function get(int $slot): ?array { return self::all()[$slot] ?? null; }

    /** Profile without its password, for screens. */
    public static function view(array $p): array { $p['has_password'] = ($p['password'] ?? '') !== ''; unset($p['password']); return $p; }

    public static function password(array $p): string
    {
        $s = (string)($p['password'] ?? '');
        return $s === '' ? '' : (string)(Settings::decrypt($s) ?? '');
    }

    /** @return list<string> errors (empty = saved). An empty $in['password'] keeps the stored one. */
    public static function save(int $slot, array $in, string $by): array
    {
        $e = [];
        if ($slot < 1 || $slot > self::MAX) return ['Choose a slot from 1 to ' . self::MAX . '.'];
        $name = trim((string)($in['name'] ?? ''));
        $host = strtolower(trim((string)($in['host'] ?? '')));
        $port = (int)($in['port'] ?? 4000);
        $db = trim((string)($in['database'] ?? ''));
        $user = trim((string)($in['username'] ?? ''));
        if ($name === '' || mb_strlen($name) > 60) $e[] = 'A name of 1 to 60 characters is required.';
        if (!preg_match('/^[a-z0-9]([a-z0-9.\-]{0,200})$/', $host)) $e[] = 'The host is a name like gateway01.eu-central-1.prod.aws.tidbcloud.com (no http://, no port).';
        if ($port < 1 || $port > 65535) $e[] = 'The port is a number from 1 to 65535 (TiDB Cloud uses 4000).';
        if (!preg_match('/^[A-Za-z0-9_\-]{1,64}$/', $db)) $e[] = 'The database name uses letters, digits, dashes and underscores (up to 64).';
        if ($user === '' || mb_strlen($user) > 80 || preg_match('/[\s\'"`;]/', $user)) $e[] = 'The user name is required (TiDB Cloud shows it as prefix.root).';
        $old = self::get($slot);
        $pw = (string)($in['password'] ?? '');
        if ($pw === '' && !$old) $e[] = 'The password is required for a new profile.';
        if (mb_strlen($pw) > 200) $e[] = 'The password is too long.';
        if ($e) return $e;
        $tls = !empty($in['tls']) && $in['tls'] !== '0';
        $all = self::read(self::file());
        $all[(string)$slot] = ['name' => $name, 'host' => $host, 'port' => $port, 'database' => $db, 'username' => $user,
            'password' => $pw === '' ? (string)($old['password'] ?? '') : Settings::encrypt($pw), 'tls' => $tls,
            'created_by' => $old['created_by'] ?? $by, 'created_at' => $old['created_at'] ?? date('Y-m-d H:i:s'), 'updated_by' => $by, 'updated_at' => date('Y-m-d H:i:s'),
            'last_test' => $old['last_test'] ?? '', 'last_ok' => $old['last_ok'] ?? null, 'prepared' => $old['prepared'] ?? null];
        if ($old && ($old['host'] !== $host || $old['port'] !== $port || $old['database'] !== $db)) { $all[(string)$slot]['last_ok'] = null; $all[(string)$slot]['prepared'] = null; }
        self::write(self::file(), $all);
        return [];
    }

    /** Remember a connection test / preparation result on the profile. */
    public static function note(int $slot, array $kv): void
    {
        $all = self::read(self::file());
        if (!isset($all[(string)$slot])) return;
        $all[(string)$slot] = $kv + $all[(string)$slot];
        self::write(self::file(), $all);
    }

    public static function delete(int $slot): bool
    {
        $a = self::activeSlot();
        if ($a === $slot) return false;
        $all = self::read(self::file());
        if (!isset($all[(string)$slot])) return false;
        unset($all[(string)$slot]);
        self::write(self::file(), $all);
        return true;
    }

    /* ------------------------------------------------------------------ the active engine */

    /** @return ?array profile (with 'slot') when a MySQL profile is the active engine; null = local SQLite (or .env). */
    public static function active(): ?array
    {
        if (self::$active !== null) return self::$active ?: null;
        $a = self::read(self::activeFile());
        $slot = (int)($a['slot'] ?? 0);
        $p = $slot ? self::get($slot) : null;
        self::$active = $p ? (['slot' => $slot] + $p) : [];
        return self::$active ?: null;
    }

    public static function activeSlot(): ?int { $a = self::active(); return $a ? (int)$a['slot'] : null; }

    public static function activeInfo(): array { return self::read(self::activeFile()); }

    public static function setActive(?int $slot, string $by, string $note): void
    {
        self::write(self::activeFile(), ['slot' => $slot, 'by' => $by, 'at' => date('Y-m-d H:i:s'), 'note' => mb_substr($note, 0, 300)]);
        self::$active = null;
        DB::reset();
    }

    public static function forget(): void { self::$active = null; }
}
