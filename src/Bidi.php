<?php
declare(strict_types=1);

namespace W5D;

/**
 * Arabic number and Latin-run hygiene.
 *
 * 1. isolate(): in a right-to-left paragraph, a left-to-right run that holds neutral characters
 *    ("12.73 TND", "5 × 26 × 1000", "2026-11-01", "(1 + α·p^k)") is re-ordered by the browser.
 *    Wrapping the run in the Unicode isolates LRI ... PDI keeps it in reading order. Plain
 *    numbers and single words are left alone (they already display correctly), and URLs, e-mail
 *    addresses, code spans and the target part of Markdown links are never touched.
 * 2. count(): number + noun agreement for Arabic (1 singular, 2 dual, 3-10 plural, 11-99 accusative
 *    singular, 100 and up genitive singular), driven by the 'plural' table in lang/ar.php.
 */
final class Bidi
{
    private const LRI = "\u{2066}";
    private const PDI = "\u{2069}";

    public static function isolate(string $s): string
    {
        if ($s === '' || !preg_match('/[\x{0600}-\x{06FF}]/u', $s)) return $s;
        // protected spans: returned unchanged
        $protect = '(?:\]\([^)\s]*\)|https?:\/\/[^\s)]+|[\w.+-]+@[\w-]+\.[\w.-]+|`[^`]*`|\{\{[^}]*\}\}|&[a-z#0-9]+;|<[^>]+>)';
        $core = '\(*[A-Za-z0-9α-ωΑ-Ω](?:[A-Za-z0-9α-ωΑ-Ω.,:%^_·\/\-–]*[A-Za-z0-9α-ωΑ-Ω%])?\)*';
        $sep = '(?:\s*[×+=·\-–\/<>≤≥÷]\s*|\s+)';
        $run = $core . '(?:' . $sep . $core . ')*';
        $parts = preg_split('/(' . $protect . ')/u', $s, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) return $s;
        foreach ($parts as $i => $p) {
            if ($i % 2 === 1 || $p === '') continue;
            $parts[$i] = preg_replace_callback('/' . $run . '/u', function (array $m): string {
                $t = $m[0];
                $multi = preg_match('/[A-Za-z0-9α-ωΑ-Ω)%]\s*[×+=·\-–\/<>≤≥÷\s]\s*\(*[A-Za-z0-9α-ωΑ-Ω]/u', $t) === 1;
                $joined = preg_match('/[\-–\/^·_]/u', $t) === 1;
                if (!$multi && !$joined) return $t;
                // keep a trailing/leading space or sentence mark outside the isolate
                return self::LRI . $t . self::PDI;
            }, $p) ?? $p;
        }
        return implode('', $parts);
    }

    /**
     * Number + noun in the active language, from the 'plural' table of lang/{code}.php.
     * en/fr: "singular|plural" (fr uses the singular for 0 and 1). ar: "one|two|few|many":
     * 1 -> one (already says "one"), 2 -> two (dual, no digit), 3-10 -> "N few", 0 and 11+ -> "N many".
     */
    public static function count(int|float $n, string $noun): string
    {
        $raw = Lang::line('plural.' . $noun);
        $f = str_contains($raw, '|') ? explode('|', $raw) : [];
        $i = (int)round((float)$n);
        $num = number_format((float)$n, 0, '.', ',');
        if ($f === []) return $num . ' ' . $noun;
        if (Lang::current() === 'ar' && count($f) >= 4) {
            [$one, $two, $few, $many] = $f;
            if ($i === 1) return $one;
            if ($i === 2) return $two;
            return $num . ' ' . (($i >= 3 && $i <= 10) ? $few : $many);
        }
        $single = Lang::current() === 'fr' ? $i <= 1 : $i === 1;
        return $num . ' ' . ($single ? $f[0] : ($f[1] ?? $f[0]));
    }
}
