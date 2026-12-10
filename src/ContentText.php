<?php
declare(strict_types=1);

namespace W5D;

/**
 * Page text edited in the portal. The JSON file stays the default; a row in content_text (slug, path) overrides ONE translatable leaf
 * in all three languages. Removing the row restores the file text. Validation mirrors bin/lint.php so an edit can never publish a
 * hard-coded price, an unresolved token or a missing language.
 */
final class ContentText
{
    private static array $cache = [];

    /** @return array<string,array{en:string,fr:string,ar:string}> path => texts */
    public static function overrides(string $slug): array
    {
        if (isset(self::$cache[$slug])) return self::$cache[$slug];
        $o = [];
        try {
            if (DB::available()) foreach (DB::all('SELECT path, en, fr, ar FROM content_text WHERE slug = ?', [$slug]) as $r) $o[$r['path']] = ['en' => $r['en'], 'fr' => $r['fr'], 'ar' => $r['ar']];
        } catch (\Throwable) {}
        return self::$cache[$slug] = $o;
    }

    public static function forget(): void { self::$cache = []; }

    /** Apply the stored overrides to a decoded page. Unknown paths are ignored (the page structure may have changed). */
    public static function apply(string $slug, array $page): array
    {
        foreach (self::overrides($slug) as $path => $t) {
            $cur = self::at($page, $path);
            if (is_array($cur) && self::isLeaf($cur)) self::put($page, $path, $t);
        }
        return $page;
    }

    public static function isLeaf(mixed $n): bool
    {
        return is_array($n) && $n !== [] && isset($n['en']) && !array_diff(array_keys($n), ['en', 'fr', 'ar']);
    }

    /** @return array<string,array> path => leaf, for every translatable leaf of a decoded page */
    public static function leaves(array $n, string $p = ''): array
    {
        if (self::isLeaf($n)) return [$p => $n];
        $o = [];
        foreach ($n as $k => $v) if (is_array($v)) $o += self::leaves($v, $p === '' ? (string)$k : "$p.$k");
        return $o;
    }

    public static function at(array $a, string $path): mixed
    {
        foreach (explode('.', $path) as $k) { if (!is_array($a) || !array_key_exists($k, $a)) return null; $a = $a[$k]; }
        return $a;
    }

    private static function put(array &$a, string $path, array $v): void
    {
        $ref = &$a;
        foreach (explode('.', $path) as $k) $ref = &$ref[$k];
        $ref = $v + (is_array($ref) ? $ref : []);
    }

    /** The untouched file version of a page (no overrides). */
    public static function original(string $slug): ?array
    {
        if (!preg_match('/^[a-z0-9][a-z0-9\-]*$/', $slug)) return null;
        $f = ROOT . "/data/content/pages/$slug.json";
        $j = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
        return is_array($j) ? $j : null;
    }

    /** Problems with one edited leaf (empty = fine). Same rules as bin/lint.php. */
    public static function problems(array $t): array
    {
        $e = [];
        $en = trim((string)($t['en'] ?? ''));
        foreach (['en', 'fr', 'ar'] as $l) {
            $s = trim((string)($t[$l] ?? ''));
            if ($s === '' && $en !== '') { $e[] = "$l: missing"; continue; }
            if (mb_strlen($s) > 4000) $e[] = "$l: too long";
            if (preg_match_all('/\{\{\s*([a-z_][a-z0-9_.]*)/i', $s, $m)) foreach ($m[1] as $tok) if (Variables::get($tok) === null) $e[] = "$l: unknown token " . $tok;
            if (preg_match('/\{\{\s*hr\./i', $s)) $e[] = "$l: owner-only token";
            if (preg_match('/\b\d[\d.,]*\s?(TND|DT|dinars?)\b/iu', $s, $m)) $e[] = "$l: hard-coded price '{$m[0]}' (use a token)";
            if (preg_match('/130[ ,.\x{202f}\x{00a0}]?000/u', $s)) $e[] = "$l: hard-coded 130,000 (use {{ d.experts_target }})";
            if (preg_match('/\b2027\b/', $s)) $e[] = "$l: hard-coded year (use {{ dates.offer_year }})";
            if (($hit = Funding::hardcodedAmount($s)) !== null) $e[] = "$l: hard-coded funding amount '$hit'";
        }
        return $e;
    }
}
