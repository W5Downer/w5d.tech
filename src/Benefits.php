<?php
declare(strict_types=1);

namespace W5D;

/**
 * What a contribution part gives back (round 10, owner validation 7: nobody buys a part with no benefit).
 * Benefits are owner-managed rows (contribution_benefits). When an order is paid, every active benefit is granted once
 * per order (benefit_grants, unique per order + benefit): qcm_credit grants waive QCM round fees automatically
 * (src/Qcm.php), manual grants are fulfilled by the owner. Benefits are personal and are never cash or a financial return.
 */
final class Benefits
{
    /** @return list<array> active benefits, owner order */
    public static function active(): array
    {
        if (!DB::available()) return [];
        try { return DB::all('SELECT * FROM contribution_benefits WHERE active = 1 ORDER BY sort, id'); } catch (\Throwable) { return []; }
    }

    /** A part may only be sold while at least one active benefit exists. */
    public static function sellable(): bool { return self::active() !== []; }

    /** Units a purchase of $parts parts grants for one benefit (whole units for credits, one decimal for seats). */
    public static function units(array $b, int $parts): float
    {
        $u = (float)$b['units_per_part'] * max(0, $parts);
        return $b['kind'] === 'qcm_credit' ? floor($u + 1e-9) : round($u, 1);
    }

    /** What an order of $parts parts will give: [name, body, units, kind, valid_days] per benefit (units > 0 only). */
    public static function preview(int $parts): array
    {
        $o = [];
        foreach (self::active() as $b) {
            $n = self::units($b, $parts);
            if ($n <= 0) continue;
            $o[] = ['name' => col3($b, 'name'), 'body' => col3($b, 'body'), 'units' => $n, 'kind' => (string)$b['kind'], 'days' => (int)$b['valid_days']];
        }
        return $o;
    }

    /** Total parts of an order: parts per day x days (every part carries the benefits). */
    public static function partsOf(array $order): int { return max(0, (int)$order['parts_per_day'] * (int)$order['days']); }

    /** Grant the benefits of a paid order, once. Idempotent (unique index on order + benefit). @return int grants created */
    public static function grantForOrder(string $orderRef, string $email): int
    {
        if ($orderRef === '' || $email === '') return 0;
        $o = DB::one('SELECT parts_per_day, days FROM contributor_orders WHERE ref = ?', [$orderRef]);
        if (!$o) return 0;
        $parts = self::partsOf($o); $n = 0;
        foreach (self::active() as $b) {
            $u = self::units($b, $parts);
            if ($u <= 0) continue;
            $exp = (int)$b['valid_days'] > 0 ? date('Y-m-d H:i:s', time() + (int)$b['valid_days'] * 86400) : null;
            $st = DB::q('INSERT OR IGNORE INTO benefit_grants (country_id, email, order_ref, benefit_id, kind, units, expires_at) VALUES (?,?,?,?,?,?,?)',
                ['tn', mb_strtolower($email), $orderRef, (int)$b['id'], (string)$b['kind'], $u, $exp]);
            $n += $st->rowCount();
        }
        return $n;
    }

    /** Grants of one person, newest first, with the benefit name in the visitor's language. */
    public static function forEmail(string $email): array
    {
        return DB::all('SELECT g.*, b.name_en, b.name_fr, b.name_ar FROM benefit_grants g JOIN contribution_benefits b ON b.id = g.benefit_id WHERE g.email = ? ORDER BY g.id DESC LIMIT 50', [mb_strtolower($email)]);
    }

    /** Owner marks a manual grant as fulfilled. */
    public static function fulfil(int $id, string $note = ''): bool
    {
        return DB::q("UPDATE benefit_grants SET status = 'fulfilled', note = ? WHERE id = ? AND kind = 'manual' AND status = 'granted'", [mb_substr($note, 0, 300), $id])->rowCount() === 1;
    }
}
