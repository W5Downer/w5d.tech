<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, Content, ContentText, Csrf, DB, Request, Response};

/**
 * Owner/admin portal, menu "Website & Content": edit any visible page text in en, fr and ar without touching files.
 * A saved edit is a row in content_text (one leaf, three languages); "Restore" deletes the row and the file text returns.
 * Every edit needs a reason and lands in the audit log. Validation is the same as bin/lint.php (no hard-coded prices, no unknown tokens).
 */
final class PageText
{
    private static function who(): string { return (string)(Auth::user()['name'] ?? 'owner'); }

    public static function view(Request $q): array
    {
        $slug = (string)($q->query['slug'] ?? '');
        $find = mb_strtolower(trim((string)($q->query['q'] ?? '')));
        if ($slug !== '' && ($orig = ContentText::original($slug)) !== null) {
            $ov = ContentText::overrides($slug); $rows = [];
            foreach (ContentText::leaves($orig) as $path => $leaf) {
                $cur = $ov[$path] ?? $leaf;
                $hay = mb_strtolower($path . ' ' . $cur['en'] . ' ' . ($cur['fr'] ?? '') . ' ' . ($cur['ar'] ?? ''));
                if ($find !== '' && !str_contains($hay, $find)) continue;
                $rows[] = ['path' => $path, 'cur' => $cur + ['fr' => '', 'ar' => ''], 'file' => $leaf + ['fr' => '', 'ar' => ''], 'edited' => isset($ov[$path])];
            }
            return ['kind' => 'pagetext', 'mode' => 'edit', 'slug' => $slug, 'title' => $orig['title'] ?? [], 'rows' => $rows, 'q' => $find, 'can' => Auth::can('content.update'), 'edited' => count($ov)];
        }
        $counts = [];
        try { foreach (DB::all('SELECT slug, COUNT(*) AS n FROM content_text GROUP BY slug') as $r) $counts[$r['slug']] = (int)$r['n']; } catch (\Throwable) {}
        $pages = [];
        foreach (Content::all('pages') as $s => $p) {
            $orig = ContentText::original((string)$s);
            $pages[] = ['slug' => $s, 'title' => $p['title'] ?? [], 'leaves' => $orig ? count(ContentText::leaves($orig)) : 0, 'edited' => $counts[$s] ?? 0, 'robots' => $p['robots'] ?? 'index,follow'];
        }
        return ['kind' => 'pagetext', 'mode' => 'list', 'pages' => $pages, 'q' => $find];
    }

    public static function save(Request $q): Response
    {
        if ($r = Auth::require('content.update')) return $r;
        $slug = (string)($q->post['slug'] ?? '');
        $back = admin_url('content/') . '?slug=' . rawurlencode($slug);
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $path = (string)($q->post['path'] ?? ''); $note = trim((string)($q->post['note'] ?? ''));
        $orig = ContentText::original($slug);
        $leaf = $orig ? (ContentText::leaves($orig)[$path] ?? null) : null;
        if (!$leaf) { Admin::flash('error', tr3('That text does not exist on this page.', 'Ce texte n’existe pas sur cette page.', 'هذا النص غير موجود في هذه الصفحة.')); return Response::redirect($back); }
        if (mb_strlen($note) < 10) { Admin::flash('error', tr3('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.')); return Response::redirect($back . '&q=' . rawurlencode($path)); }
        $t = []; foreach (['en', 'fr', 'ar'] as $l) $t[$l] = trim(str_replace("\r\n", "\n", (string)($q->post[$l] ?? '')));
        if ($t['en'] === '') { Admin::flash('error', tr3('English text is required (French and Arabic must follow).', 'Le texte anglais est requis (le français et l’arabe doivent suivre).', 'النص الإنجليزي مطلوب (ويجب أن يتبعه الفرنسي والعربي).')); return Response::redirect($back . '&q=' . rawurlencode($path)); }
        $pr = ContentText::problems($t);
        if ($pr) { Admin::flash('error', tr3('Not saved: ', 'Non enregistré : ', 'لم يُحفظ: ') . implode('; ', array_slice($pr, 0, 4))); return Response::redirect($back . '&q=' . rawurlencode($path)); }
        if ($t === array_intersect_key($leaf + ['fr' => '', 'ar' => ''], $t) && !isset(ContentText::overrides($slug)[$path])) { Admin::flash('ok', tr3('Nothing changed.', 'Rien n’a changé.', 'لم يتغير شيء.')); return Response::redirect($back); }
        DB::q('INSERT INTO content_text (slug, path, en, fr, ar, changed_by, changed_at) VALUES (?, ?, ?, ?, ?, ?, ?) ON CONFLICT(slug, path) DO UPDATE SET en = excluded.en, fr = excluded.fr, ar = excluded.ar, changed_by = excluded.changed_by, changed_at = excluded.changed_at',
            [$slug, $path, $t['en'], $t['fr'], $t['ar'], self::who(), date('Y-m-d H:i:s')]);
        ContentText::forget(); Content::forget();
        Admin::audit('content.text.save', $slug . ':' . $path, $note);
        Admin::flash('ok', tr3('Saved. The page shows the new text now.', 'Enregistré. La page affiche maintenant le nouveau texte.', 'تم الحفظ. تعرض الصفحة النص الجديد الآن.'));
        return Response::redirect($back . '&q=' . rawurlencode($path));
    }

    public static function reset(Request $q): Response
    {
        if ($r = Auth::require('content.update')) return $r;
        $slug = (string)($q->post['slug'] ?? ''); $path = (string)($q->post['path'] ?? '');
        $back = admin_url('content/') . '?slug=' . rawurlencode($slug);
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $note = trim((string)($q->post['note'] ?? ''));
        if (mb_strlen($note) < 10) { Admin::flash('error', tr3('Give a reason of at least 10 characters.', 'Donnez un motif d’au moins 10 caractères.', 'اكتب سببا من 10 أحرف على الأقل.')); return Response::redirect($back); }
        if (!DB::val('SELECT COUNT(*) FROM content_text WHERE slug = ? AND path = ?', [$slug, $path])) { Admin::flash('error', tr3('This text has no saved edit.', 'Ce texte n’a pas de modification enregistrée.', 'هذا النص ليس عليه تعديل محفوظ.')); return Response::redirect($back); }
        DB::q('DELETE FROM content_text WHERE slug = ? AND path = ?', [$slug, $path]);
        ContentText::forget(); Content::forget();
        Admin::audit('content.text.reset', $slug . ':' . $path, $note);
        Admin::flash('ok', tr3('Restored to the text shipped with the site.', 'Texte d’origine rétabli.', 'تمت استعادة النص الأصلي للموقع.'));
        return Response::redirect($back);
    }
}
