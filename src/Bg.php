<?php
declare(strict_types=1);

namespace W5D;

/**
 * Businesses.group data shown on W5D pages (docs/businesses-group/00-pyramid-and-decisions-v1.2.md).
 * Everything printed is computed from data/bg/*: the taxonomy (15 sectors, 165 categories) and W5D's own crosswalk declaration
 * (130 rows, state "declared by W5D"). Nothing is typed twice and no count is stored in prose.
 */
final class Bg
{
    /** Delivery states a row may carry. Only the last two make a service offerable on the platform. */
    public const OFFERABLE = ['available_on_request', 'delivered_with_evidence'];

    private static ?array $cat = null;
    private static ?array $rows = null;

    /** @return array<string,array{id:string,name:string,sector:string}> category id => record */
    public static function categories(): array
    {
        if (self::$cat !== null) return self::$cat;
        $t = json_decode((string)@file_get_contents(ROOT . '/data/bg/taxonomy.json'), true) ?: [];
        $o = [];
        foreach ($t['sectors'] ?? [] as $s) foreach ($s['categories'] ?? [] as $c) $o[$c['id']] = ['id' => $c['id'], 'name' => $c['name'], 'sector' => $s['id']];
        return self::$cat = $o;
    }

    /** @return array<string,string> sector id => name */
    public static function sectors(): array
    {
        $t = json_decode((string)@file_get_contents(ROOT . '/data/bg/taxonomy.json'), true) ?: [];
        $o = [];
        foreach ($t['sectors'] ?? [] as $s) $o[$s['id']] = $s['name'];
        return $o;
    }

    /** @return list<array<string,string>> crosswalk rows, only for services that still exist and are enabled (core tier) */
    public static function rows(): array
    {
        if (self::$rows !== null) return self::$rows;
        $f = ROOT . '/data/bg/crosswalk.csv';
        $o = [];
        if (is_file($f) && ($h = fopen($f, 'r'))) {
            $head = fgetcsv($h, 0, ',', '"', '');
            while (($r = fgetcsv($h, 0, ',', '"', '')) !== false) {
                if (!$head || count($r) !== count($head)) continue;
                $row = array_combine($head, $r);
                if (Content::get('services', (string)$row['slug']) === null) continue; // soft-disabled or removed services leave the table
                $o[] = $row;
            }
            fclose($h);
        }
        return self::$rows = $o;
    }

    /** @return list<string> secondary category ids of a row */
    public static function secondary(array $row): array
    {
        return array_values(array_filter(array_map('trim', explode(';', (string)($row['secondary_category_ids'] ?? '')))));
    }

    /** Number of distinct categories touched by at least one W5D service (primary or secondary). Computed, never typed. */
    public static function touched(): int
    {
        $s = [];
        foreach (self::rows() as $r) { $s[$r['primary_category_id']] = 1; foreach (self::secondary($r) as $c) $s[$c] = 1; }
        return count($s);
    }

    public static function categoryTotal(): int { return count(self::categories()); }
    public static function sectorTotal(): int { return count(self::sectors()); }

    /** Rows with an offerable status (empty today: almost every service is Planned). */
    public static function offered(): array
    {
        return array_values(array_filter(self::rows(), fn($r) => in_array($r['delivery_status_default'], self::OFFERABLE, true)));
    }

    public static function regulated(): int
    {
        return count(array_filter(self::rows(), fn($r) => ($r['regulated_profession_flag'] ?? 'no') !== 'no'));
    }

    public static function statusLabel(string $s): string
    {
        return match ($s) {
            'available_on_request' => tr3('Available on request', 'Disponible sur demande', 'متاحة عند الطلب'),
            'delivered_with_evidence' => tr3('Delivered with evidence', 'Livrée avec preuves', 'نُفِّذت بأدلة'),
            'referral_or_coordination_only' => tr3('Referral or coordination only', 'Orientation ou coordination seulement', 'إحالة أو تنسيق فقط'),
            default => tr3('Planned', 'Planifiée', 'مخطط لها'),
        };
    }

    /** Tier letter => lang key. */
    public static function tierName(string $letter): string
    {
        return __('bg.tier_' . (['M' => 'member', 'L' => 'leader', 'P' => 'partner', 'F' => 'founder'][$letter] ?? 'member'));
    }
}
