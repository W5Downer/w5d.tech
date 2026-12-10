<?php
declare(strict_types=1);

namespace W5D;

/**
 * Owner-managed catalogue: Macro Works and Services (tables catalog_macros / catalog_services, migration 016).
 * The JSON files stay the default and the source of the first rows (seed). A row overrides the file text field by field
 * (an empty column keeps the file value); a new slug adds a record; enabled = 0 hides it. Nothing here is ever required:
 * with no rows, or no database, the site renders exactly from the files.
 */
final class Catalog
{
    public const MACRO_TEXT = ['name', 'tagline', 'question', 'unit', 'fields', 'boundary', 'why'];
    public const SERVICE_TEXT = ['title', 'short', 'abstract', 'boundary', 'evidence'];
    public const STATUSES = ['active', 'planned', 'draft', 'retired'];
    private static bool $seeded = false;

    private static function leaf(array $row, string $k): ?array
    {
        $o = [];
        foreach (['en', 'fr', 'ar'] as $l) { $v = trim((string)($row[$k . '_' . $l] ?? '')); if ($v !== '') $o[$l] = $v; }
        return $o ?: null;
    }

    /** @return array<string,array> rows keyed by slug (empty when the table is unavailable) */
    private static function rows(string $table): array
    {
        try {
            if (!DB::available()) return [];
            $o = [];
            foreach (DB::all("SELECT * FROM $table") as $r) $o[(string)$r['slug']] = $r;
            return $o;
        } catch (\Throwable) { return []; }
    }

    private static function merge(?array $base, ?array $over): ?array
    {
        if (!$over) return $base;
        return ($base ?? []) + $over + [];
    }

    /** Apply database rows over the file collection. @param array<string,array> $files */
    public static function overlay(string $collection, array $files): array
    {
        if ($collection === 'macros') {
            $rows = self::rows('catalog_macros');
            foreach ($rows as $slug => $r) {
                $b = $files[$slug] ?? null;
                if (!(int)$r['enabled']) { unset($files[$slug]); continue; }
                $m = $b ?? ['slug' => $slug, 'id' => 900 + (int)$r['id'], 'range' => '', 'placement' => '', 'body' => [], 'feeds' => ['en' => '—', 'fr' => '—', 'ar' => '—']];
                foreach (self::MACRO_TEXT as $k) { $t = self::leaf($r, $k); if ($t) $m[$k] = $t + ($m[$k] ?? []); }
                foreach (['icon', 'gradient'] as $k) if (trim((string)($r[$k] ?? '')) !== '') $m[$k] = (string)$r[$k];
                $m['order'] = (int)$r['sort_order'];
                if (!isset($m['id']) || $b === null) $m['id'] = $m['order'];
                $m['icon'] ??= 'layers'; $m['gradient'] ??= 'peak';
                foreach (self::MACRO_TEXT as $k) $m[$k] ??= ['en' => '', 'fr' => '', 'ar' => ''];
                $files[$slug] = $m;
            }
            return $files;
        }
        if ($collection === 'services') {
            $rows = self::rows('catalog_services');
            $maxId = 0; foreach ($files as $f) $maxId = max($maxId, (int)($f['id'] ?? 0));
            foreach ($rows as $slug => $r) {
                $b = $files[$slug] ?? null;
                if (!(int)$r['enabled']) { unset($files[$slug]); continue; }
                if ($b === null) {
                    $maxId = max($maxId, (int)$r['sort_id']) + ((int)$r['sort_id'] > 0 ? 0 : 1);
                    $b = ['slug' => $slug, 'id' => (int)$r['sort_id'] > 0 ? (int)$r['sort_id'] : $maxId, 'cohort' => '—', 'diploma' => '', 'long' => [], 'deliverables' => [], 'depends' => [], 'feeds' => [], 'risks' => [], 'sdg' => [],
                        'fields' => ['en' => '—', 'fr' => '—', 'ar' => '—'], 'region' => ['en' => 'Set by the owner.', 'fr' => 'Défini par le propriétaire.', 'ar' => 'يحددها المالك.'],
                        'kpi' => ['en' => 'No threshold is claimed yet.', 'fr' => 'Aucun seuil n’est revendiqué pour l’instant.', 'ar' => 'لا عتبة معلنة حتى الآن.']];
                } elseif ((int)$r['sort_id'] > 0) $b['id'] = (int)$r['sort_id'];
                foreach (self::SERVICE_TEXT as $k) { $t = self::leaf($r, $k); if ($t) $b[$k] = $t + ($b[$k] ?? []); }
                foreach (self::SERVICE_TEXT as $k) $b[$k] ??= ['en' => '', 'fr' => '', 'ar' => ''];
                $b['macro'] = (string)$r['macro_slug'] !== '' ? (string)$r['macro_slug'] : ($b['macro'] ?? '');
                $b['tier'] = in_array($r['tier'], ['core', 'extension'], true) ? $r['tier'] : ($b['tier'] ?? 'core');
                $st = in_array($r['status'], self::STATUSES, true) ? $r['status'] : 'active';
                if ($b['tier'] === 'extension' || $st !== 'active') {
                    $b['status'] = $st;
                    $b['status_label'] = ['en' => ucfirst($st), 'fr' => ['active' => 'Actif', 'planned' => 'Planifié', 'draft' => 'Brouillon', 'retired' => 'Retiré'][$st], 'ar' => ['active' => 'نشط', 'planned' => 'مخطط', 'draft' => 'مسودة', 'retired' => 'متقاعد'][$st]];
                }
                if (trim((string)($r['icon'] ?? '')) !== '') $b['icon'] = (string)$r['icon'];
                if (trim((string)($r['bg_primary'] ?? '')) !== '') $b['bg'] = ['primary' => (string)$r['bg_primary'], 'secondary' => $b['bg']['secondary'] ?? []];
                $files[$slug] = $b;
            }
            return $files;
        }
        return $files;
    }

    /** Insert one row per file record that has none, so the lists show everything and every record is editable. Idempotent. */
    public static function seed(): void
    {
        if (self::$seeded) return;
        try {
            if (!DB::available()) return;
            self::$seeded = true;
            $have = array_keys(self::rows('catalog_macros'));
            foreach (self::fileAll('macros') as $slug => $m) {
                if (in_array($slug, $have, true)) continue;
                $v = ['slug' => $slug, 'icon' => $m['icon'] ?? '', 'gradient' => $m['gradient'] ?? '', 'sort_order' => (int)($m['order'] ?? 100), 'enabled' => 1, 'origin' => 'file'];
                foreach (self::MACRO_TEXT as $k) foreach (['en', 'fr', 'ar'] as $l) $v[$k . '_' . $l] = (string)(($m[$k] ?? [])[$l] ?? '');
                DB::insert('catalog_macros', $v);
            }
            $have = array_keys(self::rows('catalog_services'));
            foreach (self::fileAll('services') as $slug => $s) {
                if (in_array($slug, $have, true)) continue;
                $v = ['slug' => $slug, 'macro_slug' => (string)$s['macro'], 'tier' => $s['tier'] ?? 'core', 'status' => ($s['tier'] ?? 'core') === 'extension' ? ($s['status'] ?? 'draft') : 'active',
                    'icon' => $s['icon'] ?? '', 'bg_primary' => $s['bg']['primary'] ?? '', 'sort_id' => (int)($s['id'] ?? 0), 'enabled' => 1, 'origin' => 'file'];
                foreach (self::SERVICE_TEXT as $k) foreach (['en', 'fr', 'ar'] as $l) $v[$k . '_' . $l] = (string)(($s[$k] ?? [])[$l] ?? '');
                DB::insert('catalog_services', $v);
            }
            Content::forget(); Variables::reset();
        } catch (\Throwable) { self::$seeded = false; }
    }

    /** The files alone (no overlay). */
    public static function fileAll(string $collection): array
    {
        $out = [];
        foreach (glob(ROOT . "/data/content/{$collection}/*.json") ?: [] as $f) {
            $j = json_decode((string)file_get_contents($f), true);
            if (is_array($j)) { $j['slug'] ??= basename($f, '.json'); $out[$j['slug']] = $j; }
        }
        return $out;
    }

    /** True for the two catalogue resources, so the portal can refresh caches after a write. */
    public static function touches(string $table): bool { return $table === 'catalog_macros' || $table === 'catalog_services'; }
}
