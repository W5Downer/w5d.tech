<?php
declare(strict_types=1);

namespace W5D;

/**
 * W5D Analytics: the site's own, first-party visit counter.
 *
 *  - Recorded on the server after the page is sent, so it works for every visitor, including those who chose "Essential only".
 *  - Cookieless and anonymous: only daily counters per page / language / device class / referring host are stored
 *    (table analytics_daily). No IP address, user agent, cookie or user id is written to the database.
 *  - "Visitors" is approximate: a one-way marker (IP + browser type, salted with the secret key and the date) lives in a
 *    small file for the current UTC day only and is deleted afterwards; it never reaches the database.
 *  - Goes to the active database: the local SQLite file, or the TiDB / MySQL profile when one is switched on.
 *  - The owner can switch it off (Settings analytics.enabled) and sets how many days are kept (analytics.keep_days).
 */
final class Analytics
{
    public const KEEP_DEFAULT = 400;

    public static function enabled(): bool
    {
        return Settings::bool('analytics.enabled', true) !== false;
    }

    public static function keepDays(): int
    {
        $d = (int)Settings::get('analytics.keep_days', (string)self::KEEP_DEFAULT);
        return max(30, min(1100, $d ?: self::KEEP_DEFAULT));
    }

    /** Which requests are counted: real people reading public HTML pages. */
    public static function counts(Request $req, Response $res): bool
    {
        if (PHP_SAPI === 'cli' || $req->method !== 'GET' || $res->status !== 200) return false;
        if (!str_starts_with((string)($res->headers['Content-Type'] ?? ''), 'text/html')) return false;
        $cfg = trim((string)Env::get('ADMIN_URL_PATH', ''), '/'); // the owner portal is never counted, whatever its secret mount is
        $p = $req->path;
        if ($cfg !== '' && ($p === '/' . $cfg || str_starts_with($p, '/' . $cfg . '/'))) return false;
        if ($cfg === '' && preg_match('#^/panel-[a-z0-9]+(/|$)#', $p)) return false;
        if (preg_match('#^/(api|cron|pay|install|language|lang|assets|account|checkout|subscription|invoice|certificate)(/|$)#', $p)) return false;
        $h = $_SERVER;
        if (strtolower((string)($h['HTTP_PURPOSE'] ?? $h['HTTP_SEC_PURPOSE'] ?? $h['HTTP_X_MOZ'] ?? '')) !== '') return false; // prefetch / prerender
        return !self::isBot((string)($h['HTTP_USER_AGENT'] ?? ''));
    }

    public static function isBot(string $ua): bool
    {
        if ($ua === '') return true;
        return (bool)preg_match('/bot|crawl|spider|slurp|preview|monitor|uptime|pingdom|headless|lighthouse|curl|wget|python|java\/|go-http|php|httpclient|scrapy|facebookexternalhit|whatsapp|telegram|discord|embedly|validator|checker|scanner|axios|node-fetch|okhttp/i', $ua);
    }

    public static function device(string $ua): string
    {
        if (preg_match('/ipad|tablet|kindle|silk|playbook|(android(?!.*mobile))/i', $ua)) return 'tablet';
        if (preg_match('/mobi|iphone|ipod|android|phone|opera mini/i', $ua)) return 'mobile';
        return 'desktop';
    }

    /** Referring host only (never the path or query), '' for direct visits and for our own pages. */
    public static function refHost(string $ref): string
    {
        $h = strtolower((string)parse_url($ref, PHP_URL_HOST));
        if ($h === '') return '';
        $own = strtolower((string)parse_url(Env::baseUrl(), PHP_URL_HOST));
        $strip = fn(string $x) => preg_replace('/^(www|m|l)\./', '', $x);
        if ($own !== '' && $strip($h) === $strip($own)) return '';
        return mb_substr(preg_replace('/[^a-z0-9.\-]/', '', $strip($h)), 0, 120);
    }

    /** Count one page view. Never throws, never blocks the visitor (called after the response is sent). */
    public static function record(Request $req, Response $res): void
    {
        try {
            if (!self::counts($req, $res) || !self::enabled() || !DB::available()) return;
            $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
            $day = gmdate('Y-m-d');
            $page = '/' . trim(mb_substr($req->path, 0, 180), '/');
            if ($page !== '/') $page .= '/';
            $lang = Lang::current();
            $dev = self::device($ua);
            $ref = self::refHost((string)($_SERVER['HTTP_REFERER'] ?? ''));
            $new = self::firstToday($req->ip(), $ua, $day) ? 1 : 0;
            $k = sha1(implode('|', [$day, $page, $lang, $dev, $ref]));
            DB::q('INSERT INTO analytics_daily (k, ymd, page, lang, device, ref, views, visitors) VALUES (?,?,?,?,?,?,1,?) ON CONFLICT(k) DO UPDATE SET views = views + 1, visitors = visitors + ?',
                [$k, $day, $page, $lang, $dev, $ref, $new, $new]);
            if (random_int(1, 300) === 1) self::purge();
        } catch (\Throwable) {
            // analytics must never break a page
        }
    }

    /** True the first time this (anonymous, salted) marker is seen today. Files of earlier days are deleted. */
    private static function firstToday(string $ip, string $ua, string $day): bool
    {
        $dir = ROOT . '/storage/cache/an';
        $today = $dir . '/' . $day;
        if (!is_dir($today)) {
            @mkdir($today, 0775, true);
            foreach (glob($dir . '/*', GLOB_ONLYDIR) ?: [] as $d) if (basename($d) !== $day) { array_map('unlink', glob($d . '/*') ?: []); @rmdir($d); }
        }
        $f = $today . '/' . substr(hash('sha256', Secret::key() . '|' . $day . '|' . $ip . '|' . $ua), 0, 32);
        if (is_file($f)) return false;
        @touch($f);
        return true;
    }

    public static function purge(): int
    {
        $cut = gmdate('Y-m-d', time() - self::keepDays() * 86400);
        return DB::q('DELETE FROM analytics_daily WHERE ymd < ?', [$cut])->rowCount();
    }

    /** @return array<string,mixed> numbers for the owner screen */
    public static function report(int $days = 30): array
    {
        $days = max(1, min(366, $days));
        $from = gmdate('Y-m-d', time() - ($days - 1) * 86400);
        $tot = fn(string $f) => DB::one('SELECT COALESCE(SUM(views),0) v, COALESCE(SUM(visitors),0) u FROM analytics_daily WHERE ymd >= ?', [$f]) ?: ['v' => 0, 'u' => 0];
        $today = gmdate('Y-m-d');
        return [
            'days' => $days, 'from' => $from,
            'today' => $tot($today), 'w7' => $tot(gmdate('Y-m-d', time() - 6 * 86400)), 'range' => $tot($from),
            'daily' => DB::all('SELECT ymd, SUM(views) v, SUM(visitors) u FROM analytics_daily WHERE ymd >= ? GROUP BY ymd ORDER BY ymd DESC', [$from]),
            'pages' => DB::all('SELECT page, SUM(views) v, SUM(visitors) u FROM analytics_daily WHERE ymd >= ? GROUP BY page ORDER BY v DESC LIMIT 15', [$from]),
            'langs' => DB::all('SELECT lang, SUM(views) v FROM analytics_daily WHERE ymd >= ? GROUP BY lang ORDER BY v DESC', [$from]),
            'devices' => DB::all('SELECT device, SUM(views) v FROM analytics_daily WHERE ymd >= ? GROUP BY device ORDER BY v DESC', [$from]),
            'refs' => DB::all("SELECT ref, SUM(views) v FROM analytics_daily WHERE ymd >= ? AND ref <> '' GROUP BY ref ORDER BY v DESC LIMIT 10", [$from]),
            'direct' => (int)DB::val("SELECT COALESCE(SUM(views),0) FROM analytics_daily WHERE ymd >= ? AND ref = ''", [$from]),
            'rows' => (int)DB::val('SELECT COUNT(*) FROM analytics_daily'),
        ];
    }

    /** Where the numbers are stored right now, in plain words. */
    public static function engine(): string
    {
        $p = DbProfiles::active();
        if (!$p) return tr3('the local SQLite file', 'le fichier SQLite local', 'ملف SQLite المحلي');
        return tr3('the TiDB / MySQL database', 'la base TiDB / MySQL', 'قاعدة TiDB / MySQL') . ' “' . (string)($p['name'] ?? ('#' . $p['slot'])) . '”';
    }
}
