<?php
declare(strict_types=1);

namespace W5D;

/** JSON content store under data/content/{collection}/{slug}.json. Single source of truth. */
final class Content
{
    private static array $cache = [];

    /** Drop the in-memory copy (after the portal changes page text). */
    public static function forget(): void { self::$cache = []; }

    public static function all(string $collection): array
    {
        if (isset(self::$cache[$collection])) return self::$cache[$collection];
        $out = [];
        $files = glob(ROOT . "/data/content/{$collection}/*.json") ?: [];
        sort($files);
        foreach ($files as $f) {
            $j = json_decode((string)file_get_contents($f), true);
            if (!is_array($j)) continue;
            $slug = $j['slug'] ?? basename($f, '.json');
            $j['slug'] = $slug;
            if ($collection === 'pages') $j = ContentText::apply($slug, $j);
            $out[$slug] = $j;
        }
        if ($collection === 'services' || $collection === 'macros') $out = Catalog::overlay($collection, $out);
        if (in_array($collection, ['services', 'projects', 'macros'], true)) {
            uasort($out, fn($a, $b) => ($a['id'] ?? $a['order'] ?? 0) <=> ($b['id'] ?? $b['order'] ?? 0));
        }
        return self::$cache[$collection] = $out;
    }

    public static function get(string $collection, string $slug): ?array
    {
        if (!preg_match('/^[a-z0-9][a-z0-9\-]*$/', $slug)) return null;
        return self::all($collection)[$slug] ?? null;
    }

    public static function count(string $collection): int
    {
        if (isset(self::$cache[$collection])) return count(self::$cache[$collection]);
        if ($collection === 'services' || $collection === 'macros') return count(self::all($collection));
        return count(glob(ROOT . "/data/content/{$collection}/*.json") ?: []);
    }

    public static function page(string $slug): ?array { return self::get('pages', $slug); }
    public static function slider(string $name): ?array { return self::get('sliders', $name); }

    /** @return array<string,array> services of one macro, ordered by id */
    public static function servicesOf(string $macro): array
    {
        return array_filter(self::all('services'), fn($s) => ($s['macro'] ?? '') === $macro);
    }

    /** Core services only: the design ceiling, apply/eligibility/QCM flows. Extension services are draft proposals (decision D4). */
    public static function core(): array
    {
        return array_filter(self::all('services'), fn($s) => ($s['tier'] ?? 'core') !== 'extension');
    }

    /** Draft extension services shown beside, never inside, the design ceiling. */
    public static function extension(): array
    {
        return array_filter(self::all('services'), fn($s) => ($s['tier'] ?? 'core') === 'extension');
    }

    public static function isCore(?array $s): bool { return $s !== null && ($s['tier'] ?? 'core') !== 'extension'; }

    public static function file(string $rel): mixed
    {
        $f = ROOT . '/data/' . ltrim($rel, '/');
        if (!is_file($f)) return null;
        return self::$cache['file:' . $rel] ??= json_decode((string)file_get_contents($f), true);
    }
}
