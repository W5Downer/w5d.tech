<?php
declare(strict_types=1);

namespace W5D;

/**
 * Owner/admin "Cache manager": the caches this site really has, what each one holds, and a safe way to empty or refresh it.
 *
 *  - views    compiled templates (storage/framework/views)            clear, or clear + rebuild
 *  - opcache  PHP's compiled-code cache (only if the host enables it)  reset
 *  - counters small recomputable files in storage/cache (QCM counts, disk-usage figures)   clear
 *  - assets   browser cache of CSS / JS / pictures: every asset URL carries ?v=<file time>[.<revision>]; raising the revision gives
 *             every file a new URL, so visitors' browsers fetch fresh copies (the revision lives in app_settings, audited)
 *
 * Deliberately NOT offered: the AdSense content gate, the Cloudflare R2 manifest, rate-limit counters and cron locks. Emptying them
 * would close ads until recomputed, re-upload every picture, reset login throttling or allow a job to run twice.
 * Nothing here takes a path from the request: every target is a fixed id.
 */
final class CacheManager
{
    public const IDS = ['views_rebuild', 'views_clear', 'opcache', 'counters', 'assets', 'all'];
    private const REV_KEY = 'cache.asset_rev';
    private const COUNTERS = ['qcm-counts.json', 'disk-usage.json'];
    private static ?string $rev = null;

    /** Revision appended to asset URLs ('' = never raised). Never throws: asset() is called on every page. */
    public static function assetRev(): string
    {
        if (self::$rev !== null) return self::$rev;
        try { $r = (string)(Settings::get(self::REV_KEY) ?? ''); } catch (\Throwable) { $r = ''; }
        return self::$rev = (preg_match('/^\d{1,9}$/', $r) && $r !== '0') ? $r : '';
    }

    public static function dirStats(string $dir, bool $recursive = false): array
    {
        $n = 0; $b = 0;
        if (!is_dir($dir)) return ['files' => 0, 'bytes' => 0];
        $it = $recursive ? new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)) : new \DirectoryIterator($dir);
        foreach ($it as $f) { if ($f->isFile()) { $n++; $b += (int)$f->getSize(); } }
        return ['files' => $n, 'bytes' => $b];
    }

    public static function opcache(): array
    {
        $o = ['available' => false, 'enabled' => false, 'scripts' => 0, 'used' => 0, 'free' => 0];
        if (!function_exists('opcache_get_status')) return $o;
        $s = @opcache_get_status(false);
        if (!is_array($s)) return $o;
        $o['available'] = true; $o['enabled'] = !empty($s['opcache_enabled']);
        $o['scripts'] = (int)($s['opcache_statistics']['num_cached_scripts'] ?? 0);
        $o['used'] = (int)($s['memory_usage']['used_memory'] ?? 0); $o['free'] = (int)($s['memory_usage']['free_memory'] ?? 0);
        return $o;
    }

    /** Compile every template straight into the cache. No shell call (exec() is often disabled on shared hosting). */
    public static function rebuildViews(): array
    {
        $n = 0; $err = [];
        foreach (ViewCache::sources() as $src) {
            try { ViewCache::compiled($src); $n++; }
            catch (\Throwable $e) { $err[str_replace(ROOT . '/', '', $src)] = mb_substr($e->getMessage(), 0, 160); }
        }
        return ['compiled' => $n, 'errors' => $err];
    }

    /** Screen data. */
    public static function view(): array
    {
        $vs = ViewCache::stats();
        $cnt = ['files' => 0, 'bytes' => 0];
        foreach (self::COUNTERS as $f) { $p = ROOT . '/storage/cache/' . $f; if (is_file($p)) { $cnt['files']++; $cnt['bytes'] += (int)filesize($p); } }
        $kept = [];
        foreach ([
            ['ads-gate.json', tr3('AdSense content check', 'Contrôle du contenu AdSense', 'فحص محتوى AdSense'), tr3('Emptying it would close the ad gate until the check is run again.', 'La vider fermerait l’accès publicitaire jusqu’au prochain contrôle.', 'تفريغه يغلق بوابة الإعلانات حتى يُعاد الفحص.')],
            ['cloud-manifest.json', tr3('Cloudflare R2 copy list', 'Liste des copies Cloudflare R2', 'قائمة نسخ Cloudflare R2'), tr3('It remembers which pictures are already on R2; emptying it would upload them all again.', 'Elle retient les images déjà sur R2 ; la vider les renverrait toutes.', 'تحفظ الصور الموجودة على R2؛ تفريغها يعيد رفعها كلها.')],
        ] as [$f, $l, $why]) { $p = ROOT . '/storage/cache/' . $f; $kept[] = ['label' => $l, 'why' => $why, 'bytes' => is_file($p) ? (int)filesize($p) : 0, 'present' => is_file($p)]; }
        $rl = self::dirStats(ROOT . '/storage/cache/rl');
        $kept[] = ['label' => tr3('Rate-limit counters', 'Compteurs de limitation', 'عدادات تحديد المحاولات'), 'why' => tr3('They throttle sign-in and forms; emptying them would reset the limits.', 'Ils freinent connexions et formulaires ; les vider réinitialiserait les limites.', 'تبطئ تسجيل الدخول والنماذج؛ تفريغها يعيد الحدود.'), 'bytes' => $rl['bytes'], 'present' => $rl['files'] > 0];
        return ['kind' => 'cache', 'views' => $vs, 'opcache' => self::opcache(), 'counters' => $cnt, 'rev' => self::assetRev(), 'kept' => $kept,
            'checkSources' => $vs['check_sources'], 'env' => (string)Env::get('APP_ENV', 'production')];
    }

    /** Run one action. @return array{ok:bool,msg:string,detail:string} */
    public static function run(string $id): array
    {
        switch ($id) {
            case 'views_clear':
                $n = ViewCache::clear();
                return ['ok' => true, 'msg' => $n . ' ' . tr3('compiled template file(s) removed. Each page recompiles the first time it is opened.', 'fichier(s) de gabarit compilé supprimé(s). Chaque page se recompile à sa première ouverture.', 'ملف(ات) قوالب مُجمَّعة حُذفت. تُعاد ترجمة كل صفحة عند أول فتح.'), 'detail' => 'removed ' . $n];
            case 'views_rebuild':
                $n = ViewCache::clear(); $w = self::rebuildViews();
                $bad = count($w['errors']);
                return ['ok' => $bad === 0, 'msg' => $w['compiled'] . ' ' . tr3('template(s) rebuilt', 'gabarit(s) reconstruit(s)', 'قالب(ات) أعيد بناؤها') . ($bad ? ' · ' . $bad . ' ' . tr3('with errors (see the server log)', 'avec erreurs (voir le journal du serveur)', 'بها أخطاء (راجع سجل الخادم)') : ''), 'detail' => 'removed ' . $n . ', compiled ' . $w['compiled'] . ', errors ' . $bad];
            case 'opcache':
                $o = self::opcache();
                if (!$o['available'] || !$o['enabled']) return ['ok' => false, 'msg' => tr3('PHP OPcache is not active on this server, so there is nothing to reset.', 'PHP OPcache n’est pas actif sur ce serveur : rien à réinitialiser.', 'PHP OPcache غير مفعّل على هذا الخادم، فلا شيء لإعادة ضبطه.'), 'detail' => 'unavailable'];
                $ok = function_exists('opcache_reset') && @opcache_reset();
                return ['ok' => $ok, 'msg' => $ok ? tr3('PHP OPcache reset. The next requests read the PHP files again.', 'PHP OPcache réinitialisé. Les prochaines requêtes relisent les fichiers PHP.', 'أُعيد ضبط PHP OPcache. ستقرأ الطلبات التالية ملفات PHP من جديد.') : tr3('The host does not allow resetting OPcache from the site. Ask the host, or wait for it to expire.', 'L’hébergeur n’autorise pas la réinitialisation d’OPcache depuis le site. Demandez-lui ou attendez l’expiration.', 'المضيف لا يسمح بإعادة ضبط OPcache من الموقع. اسأله أو انتظر انتهاء الصلاحية.'), 'detail' => $ok ? 'reset' : 'refused'];
            case 'counters':
                $n = 0;
                foreach (self::COUNTERS as $f) { $p = ROOT . '/storage/cache/' . $f; if (is_file($p) && @unlink($p)) $n++; }
                return ['ok' => true, 'msg' => $n . ' ' . tr3('counter file(s) removed; they are recomputed when next needed.', 'fichier(s) de compteur supprimé(s) ; recalculés au prochain besoin.', 'ملف(ات) عدادات حُذفت؛ ستُحسب من جديد عند الحاجة.'), 'detail' => 'removed ' . $n];
            case 'assets':
                $next = (int)(self::assetRev() ?: 0) + 1;
                $ok = Settings::set(self::REV_KEY, (string)$next, false, (string)(Auth::user()['name'] ?? 'owner'), 'Cache manager: refresh browser files');
                self::$rev = (string)$next;
                return ['ok' => true, 'msg' => tr3('Browser files refreshed (revision ', 'Fichiers du navigateur rafraîchis (révision ', 'حُدّثت ملفات المتصفح (المراجعة ') . $next . '). ' . tr3('Every CSS, script and picture now has a new address, so visitors download fresh copies on their next visit.', 'Chaque CSS, script et image a une nouvelle adresse : les visiteurs téléchargent des copies neuves à leur prochaine visite.', 'صار لكل ملف CSS وسكربت وصورة عنوان جديد، فيُحمّل الزوار نسخا جديدة في زيارتهم القادمة.'), 'detail' => 'revision ' . $next];
            case 'all':
                $parts = []; $ok = true;
                foreach (['views_rebuild', 'opcache', 'counters', 'assets'] as $k) { $r = self::run($k); $parts[] = $k . ':' . ($r['ok'] ? 'ok' : 'skip'); if (!$r['ok'] && $k !== 'opcache') $ok = false; }
                return ['ok' => $ok, 'msg' => tr3('Templates rebuilt, PHP OPcache reset where the host allows it, counters emptied and browser files refreshed.', 'Gabarits reconstruits, OPcache réinitialisé si l’hébergeur le permet, compteurs vidés et fichiers du navigateur rafraîchis.', 'أُعيد بناء القوالب، وأُعيد ضبط OPcache إن سمح المضيف، وفُرّغت العدادات وحُدّثت ملفات المتصفح.'), 'detail' => implode(', ', $parts)];
        }
        return ['ok' => false, 'msg' => tr3('Unknown action.', 'Action inconnue.', 'إجراء غير معروف.'), 'detail' => 'unknown'];
    }
}
