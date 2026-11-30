<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, Csrf, Disk, Images, Request, Response};

/**
 * Owner image tool (menu "Image library").
 *  - Upload pictures or a ZIP: every picture is re-encoded to .webp. By file name it REPLACES the site picture of the same name
 *    (cards img-0123, their -320 variants, team photos, library pictures) at that picture's own size; social share images are never
 *    touched. A name that matches nothing becomes a new library picture at the size chosen on the screen.
 *  - The browser sends the files in batches (queue endpoint) so the PHP limit of 20 files per request never matters.
 *  - Space tools keep the whole site inside the host quota (100 MB by default).
 * Owner only (perm "media"). Nothing the visitor controls ever reaches a path; replaced files are looked up, never created.
 */
final class Media
{
    private static function back(string $g = ''): string { return admin_url('images/') . ($g !== '' ? '?g=' . $g : ''); }
    private static function ok(): bool { return Auth::check() && Auth::can('media'); }
    private static function json(array $d, int $st = 200): Response { return Response::json($d, $st, ['Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex, nofollow']); }

    public static function view(): array
    {
        $rep = $_SESSION['_img_report'] ?? null; unset($_SESSION['_img_report']);
        $g = (string)($_GET['g'] ?? 'cards'); if (!in_array($g, ['cards', 'team', 'library', 'social'], true)) $g = 'cards';
        $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 60); $page = max(1, (int)($_GET['p'] ?? 1));
        return ['kind' => 'images', 'g' => $g, 'q' => $q, 'grp' => Images::group($g, $q, $page), 'counts' => Images::counts(), 'disk' => Disk::usage(), 'gd' => Images::gdOk(), 'zip' => Images::zipOk(),
            'limits' => Images::limits(), 'report' => $rep, 'can' => Auth::can('media'), 'csrf' => \W5D\Csrf::token()];
    }

    /** What would happen to each file name: replace (where) / new / social (refused). Used by the queue list before sending. */
    public static function match(Request $q): Response
    {
        if (!self::ok()) return self::json(['ok' => false, 'error' => 'auth'], Auth::check() ? 403 : 401);
        if (!Csrf::check($q)) return self::json(['ok' => false, 'error' => __('msg.csrf')], 419);
        $names = $q->post['names'] ?? []; $out = [];
        foreach (is_array($names) ? array_slice($names, 0, 400) : [] as $n) {
            $n = (string)$n; $ext = strtolower(pathinfo($n, PATHINFO_EXTENSION));
            if ($ext === 'zip') { $out[] = ['name' => $n, 'act' => 'zip']; continue; }
            $out[] = ['name' => $n] + self::classify($n);
        }
        return self::json(['ok' => true, 'items' => $out]);
    }

    /** @return array{act:string,to?:string} */
    private static function classify(string $name, string $mode = 'auto'): array
    {
        $stem = Images::stem($name);
        if (Images::isSocial($stem)) return ['act' => 'social'];
        if ($mode !== 'library' && ($t = Images::target($stem, true))) return ['act' => 'replace', 'to' => $t['group'] . '/' . $stem . '.webp', 'n' => count($t['files'])];
        return ['act' => $mode === 'replace' ? 'nomatch' : 'new'];
    }

    /** POST /images/upload  (classic form, no JavaScript) */
    public static function upload(Request $q): Response
    {
        if ($r = Auth::require('media')) return $r;
        $len = (int)($_SERVER['CONTENT_LENGTH'] ?? 0); $lim = Images::limits();
        if ($len > 0 && $lim['post'] > 0 && $len > $lim['post'] && !$_POST) { Admin::flash('error', tr3('That upload is bigger than the server accepts in one go (', 'Cet envoi dépasse ce que le serveur accepte en une fois (', 'هذا الرفع أكبر مما يقبله الخادم دفعة واحدة (') . self::mb($lim['post']) . tr3('). Send fewer pictures at a time, or a smaller ZIP.', '). Envoyez moins d’images à la fois, ou un ZIP plus petit.', '). أرسل صورا أقل في كل مرة أو ملف ZIP أصغر.')); return Response::redirect(self::back()); }
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect(self::back()); }
        if (!Images::gdOk()) { Admin::flash('error', self::noGd()); return Response::redirect(self::back()); }
        $files = self::flatten($_FILES['files'] ?? null);
        if (!$files) { Admin::flash('error', tr3('Choose at least one picture or ZIP file.', 'Choisissez au moins une image ou un fichier ZIP.', 'اختر صورة واحدة على الأقل أو ملف ZIP.')); return Response::redirect(self::back()); }
        [$made, $skipped, $o] = self::process($files, $q->post);
        if ($made) Admin::audit('images.upload', (string)count($made), count($made) . ' picture(s) (' . $o['mode'] . ', ' . $o['w'] . 'x' . $o['h'] . ' ' . $o['fit'] . ', q' . $o['quality'] . '); ' . count($skipped) . ' skipped');
        $_SESSION['_img_report'] = ['made' => $made, 'skipped' => $skipped, 'w' => $o['w'], 'h' => $o['h']];
        $rep = count(array_filter($made, fn($m) => $m['kind'] === 'replaced')); $new = count($made) - $rep;
        Admin::flash($made ? 'ok' : 'error', $made
            ? ($new ? $new . tr3(' picture(s) saved as ', ' image(s) enregistrée(s) en ', ' صورة حُفظت بقياس ') . $o['w'] . '×' . $o['h'] . ' WebP. ' : '') . ($rep ? $rep . tr3(' site picture(s) replaced by name.', ' image(s) du site remplacée(s) par nom.', ' صورة من الموقع استُبدلت بالاسم.') : '') . ($skipped ? ' ' . count($skipped) . tr3(' skipped (see below).', ' ignorée(s) (voir ci-dessous).', ' تم تخطيها (انظر أدناه).') : '')
            : tr3('Nothing was saved (see below).', 'Rien n’a été enregistré (voir ci-dessous).', 'لم يُحفظ شيء (انظر أدناه).'));
        return Response::redirect(self::back($new ? 'library' : ($made ? 'cards' : '')));
    }

    /** POST /images/queue — one batch of the browser upload loop; answers JSON. */
    public static function queue(Request $q): Response
    {
        if (!self::ok()) return self::json(['ok' => false, 'error' => Auth::check() ? 'forbidden' : 'signed-out'], Auth::check() ? 403 : 401);
        $len = (int)($_SERVER['CONTENT_LENGTH'] ?? 0); $lim = Images::limits();
        if ($len > 0 && $lim['post'] > 0 && $len > $lim['post'] && !$_POST) return self::json(['ok' => false, 'error' => tr3('This batch is bigger than the server accepts (', 'Ce lot dépasse ce que le serveur accepte (', 'هذه الدفعة أكبر مما يقبله الخادم (') . self::mb($lim['post']) . ').', 'retry' => 'smaller'], 413);
        if (!Csrf::check($q)) return self::json(['ok' => false, 'error' => __('msg.csrf'), 'retry' => 'reload'], 419);
        if (!Images::gdOk()) return self::json(['ok' => false, 'error' => self::noGd()], 503);
        $files = self::flatten($_FILES['files'] ?? null);
        if (!$files) return self::json(['ok' => false, 'error' => tr3('No file arrived in this batch.', 'Aucun fichier n’est arrivé dans ce lot.', 'لم يصل أي ملف في هذه الدفعة.')], 400);
        [$made, $skipped, $o] = self::process($files, $q->post);
        if ($made) Admin::audit('images.upload', (string)count($made), count($made) . ' picture(s) via queue (' . $o['mode'] . '); ' . count($skipped) . ' skipped');
        $u = Disk::usage(true);
        return self::json(['ok' => true, 'made' => $made, 'skipped' => $skipped, 'disk' => ['pct' => $u['pct'], 'total' => $u['total'], 'quota' => $u['quota'], 'free' => $u['free'], 'state' => $u['state']]]);
    }

    /**
     * Shared by the form and the queue.
     * @return array{0:list<array>,1:list<array>,2:array}
     */
    private static function process(array $files, array $post): array
    {
        $w = max(64, min(4096, (int)($post['w'] ?? 1280))); $h = max(64, min(4096, (int)($post['h'] ?? 720)));
        $fit = ($post['fit'] ?? 'cover') === 'contain' ? 'contain' : 'cover';
        $quality = max(40, min(95, (int)($post['quality'] ?? 80)));
        $mode = (string)($post['mode'] ?? 'library'); if (!in_array($mode, ['library', 'replace', 'auto'], true)) $mode = 'library';
        $o = compact('w', 'h', 'fit', 'quality', 'mode');

        $inputs = []; $skipped = [];
        foreach ($files as $f) {
            $name = (string)$f['name'];
            if ($f['error'] !== UPLOAD_ERR_OK) { $skipped[] = ['name' => $name, 'error' => self::uploadError((int)$f['error'])]; continue; }
            if (!is_uploaded_file((string)$f['tmp_name'])) { $skipped[] = ['name' => $name, 'error' => tr3('Not a regular upload.', 'Envoi non valide.', 'رفع غير صالح.')]; continue; }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($ext === 'zip') {
                [$pics, $sk] = Images::zipPictures((string)$f['tmp_name']);
                array_push($inputs, ...$pics); array_push($skipped, ...$sk);
            } elseif (in_array($ext, Images::EXT, true)) {
                $inputs[] = ['name' => $name, 'bytes' => (string)file_get_contents((string)$f['tmp_name'], false, null, 0, Images::MAX_BYTES + 1)];
            } else {
                $skipped[] = ['name' => $name, 'error' => tr3('Only JPEG, PNG, GIF, WebP pictures or a ZIP of them.', 'Uniquement des images JPEG, PNG, GIF, WebP ou un ZIP de celles-ci.', 'صور JPEG وPNG وGIF وWebP أو ملف ZIP منها فقط.')];
            }
        }

        $room = Disk::usage(true)['free'];
        $made = [];
        foreach ($inputs as $in) {
            if (count($made) >= Images::MAX_OUT) { $skipped[] = ['name' => $in['name'], 'error' => tr3('Skipped: at most ', 'Ignorée : au maximum ', 'تم التخطي: الحد الأقصى ') . Images::MAX_OUT . tr3(' pictures per upload.', ' images par envoi.', ' صورة في كل رفع.')]; continue; }
            $c = self::classify($in['name'], $mode);
            if ($c['act'] === 'social') { $skipped[] = ['name' => $in['name'], 'error' => tr3('Social share pictures are not changed here (they are JPEG files managed separately).', 'Les images de partage social ne se changent pas ici (ce sont des fichiers JPEG gérés séparément).', 'صور المشاركة الاجتماعية لا تُغيَّر من هنا (هي ملفات JPEG تُدار بشكل منفصل).')]; continue; }
            if ($c['act'] === 'nomatch') { $skipped[] = ['name' => $in['name'], 'error' => tr3('No site picture has this name (nothing replaced).', 'Aucune image du site ne porte ce nom (rien de remplacé).', 'لا توجد صورة في الموقع بهذا الاسم (لم يُستبدل شيء).')]; continue; }
            if ($c['act'] === 'replace') {
                $t = Images::target(Images::stem($in['name']), true);
                [$res, $err] = $t ? Images::replace($t, $in['bytes'], $quality, $room) : [null, tr3('Picture not found.', 'Image introuvable.', 'الصورة غير موجودة.')];
                if ($res === null) { $skipped[] = ['name' => $in['name'], 'error' => (string)$err]; continue; }
                $made[] = ['name' => $in['name'], 'file' => $t['group'] . '/' . $t['stem'] . '.webp', 'kind' => 'replaced', 'group' => $t['group'], 'n' => count($res['files']), 'from' => $res['sw'] . 'x' . $res['sh'], 'from_kb' => (int)round(strlen($in['bytes']) / 1024), 'old_kb' => (int)round($res['before'] / 1024), 'to_kb' => (int)round($res['after'] / 1024)];
                continue;
            }
            [$webp, $err, $sw, $sh] = Images::convert($in['bytes'], $w, $h, $fit, $quality, Images::budget($w, $h) * 2);
            if ($webp === null) { $skipped[] = ['name' => $in['name'], 'error' => (string)$err]; continue; }
            if (strlen($webp) > $room) { $skipped[] = ['name' => $in['name'], 'error' => tr3('Not enough room left on the disk quota. Use the space tools, then try again.', 'Plus assez de place dans le quota disque. Utilisez les outils d’espace, puis réessayez.', 'لا توجد مساحة كافية في حصة القرص. استخدم أدوات المساحة ثم حاول مرة أخرى.')]; continue; }
            try { $file = Images::save($in['name'], $webp); }
            catch (\Throwable) { $skipped[] = ['name' => $in['name'], 'error' => tr3('Could not be saved (storage not writable).', 'Enregistrement impossible (stockage non inscriptible).', 'تعذر الحفظ (التخزين غير قابل للكتابة).')]; continue; }
            $room -= strlen($webp);
            $made[] = ['name' => $in['name'], 'file' => $file, 'kind' => 'new', 'group' => 'library', 'from' => $sw . 'x' . $sh, 'from_kb' => (int)round(strlen($in['bytes']) / 1024), 'to_kb' => (int)round(strlen($webp) / 1024)];
        }
        Disk::forget();
        return [$made, $skipped, $o];
    }

    /** POST /images/delete  (file) — library pictures only: card and team pictures are replaced, not deleted. */
    public static function delete(Request $q): Response
    {
        if ($r = Auth::require('media')) return $r;
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect(self::back()); }
        $f = (string)($q->post['file'] ?? '');
        if (Images::delete($f)) { Disk::forget(); Admin::audit('images.delete', $f); Admin::flash('ok', $f . tr3(' deleted. Pages that still point to it will show a broken picture.', ' supprimée. Les pages qui y renvoient encore afficheront une image cassée.', ' حُذفت. الصفحات التي ما زالت تشير إليها ستعرض صورة معطوبة.')); }
        else Admin::flash('error', tr3('No such picture.', 'Image introuvable.', 'الصورة غير موجودة.'));
        return Response::redirect(self::back('library'));
    }

    /** POST /images/tool  (tool, apply, days, quality, group) — the space tools. JSON when the request carries X-Requested-With, else a flash + redirect. */
    public static function tool(Request $q): Response
    {
        $ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== '';
        if (!$ajax && ($r = Auth::require('media'))) return $r;
        if ($ajax && !self::ok()) return self::json(['ok' => false, 'error' => Auth::check() ? 'forbidden' : 'signed-out'], Auth::check() ? 403 : 401);
        if (!Csrf::check($q)) return $ajax ? self::json(['ok' => false, 'error' => __('msg.csrf')], 419) : self::flashBack('error', __('msg.csrf'));
        $tool = (string)($q->post['tool'] ?? ''); $apply = ($q->post['apply'] ?? '1') === '1'; $days = max(1, min(365, (int)($q->post['days'] ?? 0)));
        $res = null; $label = '';
        switch ($tool) {
            case 'sessions': $res = Disk::sessions($days ?: 3); $label = tr3('old session files', 'fichiers de session anciens', 'ملفات جلسات قديمة'); break;
            case 'logs': $res = Disk::logs($days ?: 14); $label = tr3('old log files', 'fichiers journaux anciens', 'ملفات سجلات قديمة'); break;
            case 'cache': $res = Disk::cache(); $label = tr3('scratch files', 'fichiers temporaires', 'ملفات مؤقتة'); break;
            case 'vacuum': $res = Disk::vacuum(); $label = tr3('database compacted', 'base de données compactée', 'ضغط قاعدة البيانات'); break;
            case 'dupes': $res = Disk::dupes($apply); $label = tr3('duplicate library pictures', 'images de bibliothèque en double', 'صور مكررة في المكتبة'); break;
            case 'unused': $res = Disk::unused($days ?: 14, $apply); $label = tr3('library pictures no page uses', 'images de bibliothèque qu’aucune page n’utilise', 'صور مكتبة لا تستخدمها أي صفحة'); break;
            case 'recompress':
                $g = (string)($q->post['group'] ?? 'cards'); if (!in_array($g, ['cards', 'team', 'library'], true)) $g = 'cards';
                if (!Images::gdOk()) return $ajax ? self::json(['ok' => false, 'error' => self::noGd()], 503) : self::flashBack('error', self::noGd());
                $res = Images::recompress($g, max(45, min(90, (int)($q->post['quality'] ?? 70)))); $label = tr3('pictures recompressed', 'images recompressées', 'صور أعيد ضغطها'); break;
            default: return $ajax ? self::json(['ok' => false, 'error' => 'tool'], 400) : self::flashBack('error', tr3('Unknown tool.', 'Outil inconnu.', 'أداة غير معروفة.'));
        }
        Disk::forget();
        if ($apply) Admin::audit('images.tool', $tool, $res['n'] . ' item(s), ' . $res['freed'] . ' byte(s) freed');
        $u = Disk::usage(true);
        $msg = ($apply ? '' : tr3('Preview: ', 'Aperçu : ', 'معاينة: ')) . $res['n'] . ' ' . $label . ' · ' . tr3('space ', 'espace ', 'المساحة ') . Disk::mb((int)$res['freed']);
        if (!$ajax) return self::flashBack('ok', $msg);
        return self::json(['ok' => true, 'tool' => $tool, 'apply' => $apply, 'n' => (int)$res['n'], 'freed' => (int)$res['freed'], 'freed_h' => Disk::mb((int)$res['freed']), 'label' => $label, 'message' => $msg, 'sample' => array_slice($res['files'] ?? ($res['groups'] ?? []), 0, 8),
            'disk' => ['pct' => $u['pct'], 'total' => $u['total'], 'quota' => $u['quota'], 'free' => $u['free'], 'state' => $u['state']]]);
    }

    private static function flashBack(string $k, string $m): Response { Admin::flash($k, $m); return Response::redirect(self::back()); }
    private static function noGd(): string { return tr3('This server cannot make WebP pictures: the PHP "gd" extension with WebP support is missing. Ask the host to enable it (see System).', 'Ce serveur ne peut pas créer d’images WebP : l’extension PHP « gd » avec prise en charge WebP est absente. Demandez à l’hébergeur de l’activer (voir Système).', 'لا يستطيع هذا الخادم إنشاء صور WebP: إضافة PHP «gd» مع دعم WebP غير موجودة. اطلب من المضيف تفعيلها (انظر النظام).'); }

    /** $_FILES['files'] can be a single entry or the PHP "array of fields" shape. */
    private static function flatten(mixed $f): array
    {
        if (!is_array($f) || !isset($f['name'])) return [];
        if (!is_array($f['name'])) return $f['name'] === '' && ($f['error'] ?? 4) === UPLOAD_ERR_NO_FILE ? [] : [$f];
        $out = [];
        foreach ($f['name'] as $i => $n) {
            if ($n === '' && ($f['error'][$i] ?? 4) === UPLOAD_ERR_NO_FILE) continue;
            $out[] = ['name' => $n, 'tmp_name' => $f['tmp_name'][$i] ?? '', 'error' => $f['error'][$i] ?? UPLOAD_ERR_NO_FILE, 'size' => $f['size'][$i] ?? 0];
        }
        return $out;
    }

    private static function uploadError(int $e): string
    {
        return match ($e) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => tr3('Larger than the server allows per file (', 'Plus grand que ce que le serveur autorise par fichier (', 'أكبر مما يسمح به الخادم لكل ملف (') . self::mb(Images::limits()['upload']) . ').',
            UPLOAD_ERR_PARTIAL => tr3('Only partly received: try again.', 'Reçu partiellement : réessayez.', 'وصل جزء منه فقط: حاول مرة أخرى.'),
            default => tr3('Upload failed (code ', 'Échec de l’envoi (code ', 'فشل الرفع (الرمز ') . $e . ').',
        };
    }

    private static function mb(int $b): string { return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB'; }
}
