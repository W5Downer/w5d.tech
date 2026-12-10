<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, CloudStore, Csrf, DB, DbProfiles, DbSync, Dialect, Migrator, Request, Response};

/**
 * Owner/admin portal: "Database" (local SQLite <-> up to five MySQL / TiDB Cloud databases) and "Cloud storage" (Cloudflare R2 for media files).
 * Both exist to relieve the small disk quota of the host. Passwords and keys are sealed, never printed, never logged.
 */
final class Infra
{
    private static function who(): string { return (string)(Auth::user()['name'] ?? 'owner'); }
    private static function back(string $slug): string { return admin_url($slug . '/'); }
    private static function noteOk(string $n): bool { return mb_strlen(trim($n)) >= 10 && mb_strlen($n) <= 400; }

    private static function prof(array $p): array
    {
        return ['host' => $p['host'], 'port' => (int)$p['port'], 'database' => $p['database'], 'username' => $p['username'], 'password' => DbProfiles::password($p), 'tls' => !empty($p['tls'])];
    }

    /* ================================================================ Database */

    public static function vDatabase(Request $q): array
    {
        $local = ['path' => (string)\W5D\Env::get('DB_PATH', 'storage/w5d.sqlite'), 'bytes' => 0, 'tables' => 0, 'rows' => 0];
        $p = $local['path']; if ($p === '' || $p[0] !== '/') $p = ROOT . '/' . $p;
        foreach ([$p, $p . '-wal'] as $f) if (is_file($f)) $local['bytes'] += (int)filesize($f);
        $counts = null; $cmp = (int)($q->query['compare'] ?? 0); $cmpErr = '';
        if ($cmp && ($pr = DbProfiles::get($cmp))) {
            try {
                $lo = DbSync::sqlite(); $a = DbSync::counts($lo);
                $b = DbSync::counts(DB::mysql(self::prof($pr)));
                $counts = []; foreach ($a as $t => $n) $counts[] = ['t' => $t, 'local' => $n, 'remote' => $b[$t] ?? null, 'live' => in_array($t, Dialect::LIVE_LOG, true)];
                $local['tables'] = count($a); $local['rows'] = array_sum($a);
            } catch (\Throwable $e) { $cmpErr = mb_substr($e->getMessage(), 0, 200); }
        }
        $slots = [];
        for ($i = 1; $i <= DbProfiles::MAX; $i++) { $pr = DbProfiles::get($i); $slots[$i] = $pr ? DbProfiles::view($pr) : null; }
        return ['kind' => 'database', 'local' => $local, 'slots' => $slots, 'active' => DbProfiles::activeSlot(), 'info' => DbProfiles::activeInfo(), 'driver' => DB::driver(),
            'counts' => $counts, 'cmp' => $cmp, 'cmpErr' => $cmpErr, 'max' => DbProfiles::MAX, 'ca' => is_file('/etc/ssl/certs/ca-certificates.crt') || is_file('/etc/pki/tls/certs/ca-bundle.crt') || is_file('/etc/ssl/cert.pem'),
            'pdo' => extension_loaded('pdo_mysql')];
    }

    public static function dbAct(Request $q): Response
    {
        if ($r = Auth::require('database')) return $r;
        $back = self::back('database');
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $L = fn(string $en, string $fr, string $ar) => tr3($en, $fr, $ar);
        $do = (string)($q->post['do'] ?? ''); $slot = (int)($q->post['slot'] ?? 0); $note = trim((string)($q->post['note'] ?? ''));
        $who = self::who();
        if ($do === 'sync_push' || $do === 'sync_pull') { $q->post['dir'] = substr($do, 5); $do = 'sync'; } // two buttons, no inline script (strict CSP)
        if (!extension_loaded('pdo_mysql') && $do !== 'local') { Admin::flash('error', $L('PHP extension pdo_mysql is not installed on this server.', 'L’extension PHP pdo_mysql n’est pas installée sur ce serveur.', 'إضافة PHP‏ pdo_mysql غير مثبتة على هذا الخادم.')); return Response::redirect($back); }
        $p = $slot ? DbProfiles::get($slot) : null;

        if ($do === 'save') {
            $e = DbProfiles::save($slot, $q->post, $who);
            if ($e) { Admin::flash('error', implode(' ', $e)); return Response::redirect($back); }
            Admin::audit('database.profile.save', 'slot ' . $slot, (string)($q->post['name'] ?? '') . ' @ ' . (string)($q->post['host'] ?? ''));
            Admin::flash('ok', $L('Profile saved. Test the connection next.', 'Profil enregistré. Testez maintenant la connexion.', 'تم حفظ الملف. اختبر الاتصال الآن.'));
            return Response::redirect($back);
        }
        if (!$p && $do !== 'local') { Admin::flash('error', $L('Choose a saved profile first.', 'Choisissez d’abord un profil enregistré.', 'اختر ملفا محفوظا أولا.')); return Response::redirect($back); }

        if ($do === 'test') {
            $t = DbSync::test(self::prof($p));
            DbProfiles::note($slot, ['last_test' => date('Y-m-d H:i:s'), 'last_ok' => $t['ok'] ? date('Y-m-d H:i:s') : null]);
            Admin::audit('database.test', 'slot ' . $slot, $t['ok'] ? 'ok ' . $t['version'] : 'failed');
            Admin::flash($t['ok'] ? 'ok' : 'error', $t['ok']
                ? $L('Connected: ', 'Connecté : ', 'تم الاتصال: ') . $t['version'] . ' · ' . $t['tables'] . ' ' . $L('tables', 'tables', 'جداول') . ' · ' . $t['ms'] . ' ms · TLS ' . ($t['tls'] ? $L('on', 'actif', 'مفعّل') : $L('off', 'inactif', 'غير مفعّل'))
                : $L('Connection failed: ', 'Échec de la connexion : ', 'فشل الاتصال: ') . $t['error']);
            return Response::redirect($back);
        }
        if ($do === 'prepare') {
            try {
                $pdo = DB::mysql(self::prof($p)); Migrator::$ran = false; $ap = Migrator::run($pdo, true);
                DbProfiles::note($slot, ['prepared' => date('Y-m-d H:i:s'), 'last_ok' => date('Y-m-d H:i:s'), 'last_test' => date('Y-m-d H:i:s')]);
                Admin::audit('database.prepare', 'slot ' . $slot, count($ap) . ' migration(s) applied');
                Admin::flash('ok', $L('Tables are ready. ', 'Les tables sont prêtes. ', 'الجداول جاهزة. ') . count($ap) . ' ' . $L('migration(s) applied now.', 'migration(s) appliquée(s) maintenant.', 'ترحيل مطبّق الآن.'));
            } catch (\Throwable $e) { Admin::flash('error', $L('Preparation failed: ', 'Échec de la préparation : ', 'فشل التجهيز: ') . mb_substr($e->getMessage(), 0, 220)); }
            return Response::redirect($back);
        }
        if ($do === 'sync') {
            $dir = (string)($q->post['dir'] ?? 'push');
            if (!self::noteOk($note)) { Admin::flash('error', $L('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.')); return Response::redirect($back); }
            if ($dir === 'pull' && empty($q->post['confirm'])) { Admin::flash('error', $L('Copying remote -> local replaces the local data. Tick the confirmation box.', 'Copier distant -> local remplace les données locales. Cochez la confirmation.', 'النسخ من البعيد إلى المحلي يستبدل البيانات المحلية. أكّد بالمربع.')); return Response::redirect($back); }
            try {
                $my = DB::mysql(self::prof($p)); Migrator::$ran = false; Migrator::run($my, true);
                $lo = DbSync::sqlite();
                $res = $dir === 'pull' ? DbSync::copy($my, $lo) : DbSync::copy($lo, $my);
                Admin::audit('database.sync.' . $dir, 'slot ' . $slot, $res['tables'] . ' tables, ' . $res['rows'] . ' rows; ' . ($res['ok'] ? 'counts equal' : 'PROBLEM') . '; ' . $note);
                if ($res['ok']) { DbProfiles::note($slot, ['prepared' => date('Y-m-d H:i:s'), 'last_sync' => date('Y-m-d H:i:s'), 'last_sync_dir' => $dir]); Admin::flash('ok', $L('Copied and verified: ', 'Copié et vérifié : ', 'تم النسخ والتحقق: ') . $res['tables'] . ' ' . $L('tables', 'tables', 'جداول') . ', ' . $res['rows'] . ' ' . $L('rows; every table has the same row count on both sides.', 'lignes ; chaque table a le même nombre de lignes des deux côtés.', 'صفا؛ لكل جدول العدد نفسه من الصفوف في الجهتين.')); }
                else Admin::flash('error', $L('Copy finished with problems: ', 'Copie terminée avec des problèmes : ', 'انتهى النسخ مع مشاكل: ') . implode(' | ', array_slice(array_merge($res['errors'], array_map(fn($t, $d) => "$t {$d[0]}/{$d[1]}", array_keys($res['diff']), $res['diff'])), 0, 4)));
            } catch (\Throwable $e) { Admin::flash('error', $L('Copy failed: ', 'Échec de la copie : ', 'فشل النسخ: ') . mb_substr($e->getMessage(), 0, 220)); }
            return Response::redirect($back . ($do === 'sync' ? '?compare=' . $slot : ''));
        }
        if ($do === 'use' || $do === 'local') {
            if (!self::noteOk($note)) { Admin::flash('error', $L('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.')); return Response::redirect($back); }
            if ($do === 'local') {
                Admin::audit('database.use', 'local', $note);
                DbProfiles::setActive(null, $who, $note);
                try { Admin::audit('database.use', 'local', $note); } catch (\Throwable) {}
                Admin::flash('ok', $L('The site now uses the local SQLite file.', 'Le site utilise maintenant le fichier SQLite local.', 'الموقع يستخدم الآن ملف SQLite المحلي.'));
                return Response::redirect($back);
            }
            $t = DbSync::test(self::prof($p));
            if (!$t['ok']) { Admin::flash('error', $L('Not switched: the connection failed (', 'Non basculé : la connexion a échoué (', 'لم يتم التبديل: فشل الاتصال (') . $t['error'] . ')'); return Response::redirect($back); }
            if (empty($p['prepared']) || $t['migrations'] < count(glob(ROOT . '/db/migrations/*.sql') ?: [])) { Admin::flash('error', $L('Not switched: press "Prepare tables" first.', 'Non basculé : appuyez d’abord sur « Préparer les tables ».', 'لم يتم التبديل: اضغط «تجهيز الجداول» أولا.')); return Response::redirect($back); }
            try {
                $a = DbSync::counts(DbSync::sqlite()); $b = DbSync::counts(DB::mysql(self::prof($p)));
                $diff = []; foreach ($a as $tb => $n) if (($b[$tb] ?? -1) !== $n && !in_array($tb, Dialect::APPEND_ONLY, true) && !in_array($tb, Dialect::LIVE_LOG, true)) $diff[] = $tb;
            } catch (\Throwable $e) { Admin::flash('error', $L('Not switched: ', 'Non basculé : ', 'لم يتم التبديل: ') . mb_substr($e->getMessage(), 0, 160)); return Response::redirect($back); }
            if ($diff && empty($q->post['confirm'])) { Admin::flash('error', $L('The remote database is not a copy of the local one (', 'La base distante n’est pas une copie de la locale (', 'قاعدة البيانات البعيدة ليست نسخة من المحلية (') . implode(', ', array_slice($diff, 0, 5)) . $L('). Copy first, or tick the confirmation box to switch anyway.', '). Copiez d’abord, ou cochez la confirmation pour basculer quand même.', '). انسخ أولا أو أكّد بالمربع للتبديل رغم ذلك.')); return Response::redirect($back . '?compare=' . $slot); }
            Admin::audit('database.use', 'slot ' . $slot, $p['name'] . ' @ ' . $p['host'] . ($diff ? ' (not a copy, confirmed)' : '') . '; ' . $note);
            DbProfiles::setActive($slot, $who, $note);
            try { Admin::audit('database.use', 'slot ' . $slot, $p['name'] . '; ' . $note); } catch (\Throwable) {}
            Admin::flash('ok', $L('The site now uses ', 'Le site utilise maintenant ', 'الموقع يستخدم الآن ') . $p['name'] . ' (' . $t['version'] . ').');
            return Response::redirect($back);
        }
        if ($do === 'delete') {
            if (!self::noteOk($note)) { Admin::flash('error', $L('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.')); return Response::redirect($back); }
            if (!DbProfiles::delete($slot)) { Admin::flash('error', $L('The active profile cannot be removed. Switch to another engine first.', 'Le profil actif ne peut pas être supprimé. Basculez d’abord vers un autre moteur.', 'لا يمكن حذف الملف النشط. بدّل المحرك أولا.')); return Response::redirect($back); }
            Admin::audit('database.profile.delete', 'slot ' . $slot, $note);
            Admin::flash('ok', $L('Profile removed (the remote database itself is untouched).', 'Profil supprimé (la base distante n’est pas touchée).', 'تم حذف الملف (قاعدة البيانات البعيدة لم تُمَسّ).'));
            return Response::redirect($back);
        }
        Admin::flash('error', $L('Unknown action.', 'Action inconnue.', 'إجراء غير معروف.'));
        return Response::redirect($back);
    }

    /* ================================================================ Cloud storage (Cloudflare R2) */

    public static function vCloud(Request $q): array
    {
        return ['kind' => 'cloud', 'c' => CloudStore::status(), 'local' => CloudStore::localSummary(), 'groups' => CloudStore::GROUPS, 'curl' => function_exists('curl_init'), 'hist' => CloudStore::history()];
    }

    public static function cloudAct(Request $q): Response
    {
        if ($r = Auth::require('cloud-storage')) return $r;
        $back = self::back('cloud-storage');
        $json = ($q->post['ajax'] ?? '') === '1';
        $fail = function (string $m) use ($back, $json) { if ($json) return Response::json(['ok' => false, 'error' => $m], 400, ['Cache-Control' => 'no-store']); Admin::flash('error', $m); return Response::redirect($back); };
        if (!Csrf::check($q)) return $fail(__('msg.csrf'));
        $L = fn(string $en, string $fr, string $ar) => tr3($en, $fr, $ar);
        $do = (string)($q->post['do'] ?? ''); $note = trim((string)($q->post['note'] ?? '')); $who = self::who();
        if (!function_exists('curl_init')) return $fail($L('PHP extension curl is not installed on this server.', 'L’extension PHP curl n’est pas installée sur ce serveur.', 'إضافة PHP‏ curl غير مثبتة على هذا الخادم.'));

        if ($do === 'save') {
            $e = CloudStore::saveSettings($q->post, $who);
            if ($e) return $fail(implode(' ', $e));
            Admin::audit('cloud.settings', 'r2', 'bucket ' . (string)($q->post['bucket'] ?? '') . ' enabled=' . (!empty($q->post['enabled']) ? '1' : '0'));
            Admin::flash('ok', $L('Settings saved.', 'Réglages enregistrés.', 'تم حفظ الإعدادات.'));
            return Response::redirect($back);
        }
        if ($do === 'test') {
            $t = CloudStore::test();
            Admin::audit('cloud.test', 'r2', $t['ok'] ? 'ok' : 'failed');
            Admin::flash($t['ok'] ? 'ok' : 'error', $t['ok'] ? $L('Cloudflare R2 answered: write, read and delete all work (', 'Cloudflare R2 répond : écriture, lecture et suppression fonctionnent (', 'ردّ Cloudflare R2: الكتابة والقراءة والحذف تعمل (') . $t['ms'] . ' ms).' : $L('Test failed: ', 'Test échoué : ', 'فشل الاختبار: ') . $t['error']);
            return Response::redirect($back);
        }
        if ($do === 'sync') { // one batch per call; the page repeats it until done (no PHP time limit problem)
            $r = CloudStore::syncBatch(max(1, min(60, (int)($q->post['n'] ?? 25))));
            if (!empty($r['finished'])) Admin::audit('cloud.sync', 'r2', $r['total'] . ' files, ' . $r['failed'] . ' failed');
            if ($json) return Response::json($r, $r['ok'] ? 200 : 400, ['Cache-Control' => 'no-store']);
            Admin::flash($r['ok'] ? 'ok' : 'error', $r['message']);
            return Response::redirect($back);
        }
        if ($do === 'free') {
            if (mb_strlen($note) < 10) return $fail($L('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.'));
            $g = (string)($q->post['group'] ?? '');
            $r = CloudStore::freeLocal($g);
            Admin::audit('cloud.free', 'r2:' . $g, $r['n'] . ' local copies removed, ' . $r['freed'] . ' bytes; ' . $note);
            Admin::flash($r['ok'] ? 'ok' : 'error', $r['message']);
            return Response::redirect($back);
        }
        if ($do === 'restore') {
            if (mb_strlen($note) < 10) return $fail($L('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.'));
            $r = CloudStore::restoreLocal((string)($q->post['group'] ?? ''));
            Admin::audit('cloud.restore', 'r2:' . (string)($q->post['group'] ?? ''), $r['n'] . ' files brought back; ' . $note);
            Admin::flash($r['ok'] ? 'ok' : 'error', $r['message']);
            return Response::redirect($back);
        }
        return $fail($L('Unknown action.', 'Action inconnue.', 'إجراء غير معروف.'));
    }
}
