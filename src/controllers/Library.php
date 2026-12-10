<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, Csrf, Documents, Lang, Markdown, Request, Response, ViewEnv};

/**
 * Official documents: public reader (/documents/...) and owner-portal management (menu "documents").
 * Access is decided per document by W5D\Documents (visibility, roles, status). A document the viewer may not read answers 404,
 * except an Account-level document for a signed-out visitor, which asks to sign in.
 */
final class Library
{
    private const NOINDEX = ['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store, private'];
    private const REVIEWED = ['lawyer', 'lawyer!', 'accountant', 'broker', 'dpo'];

    /* ============================ public reader ============================ */

    public static function index(Request $q): Response
    {
        ViewEnv::share('canonicalPath', '/documents/');
        $lang = Lang::current();
        $groups = []; $anyPublic = false;
        foreach (Documents::all() as $d) {
            $ok = Documents::readable($d);
            if (!$ok) continue;
            $use = in_array($lang, $ok, true) ? $lang : (in_array('en', $ok, true) ? 'en' : $ok[0]);
            $m = $d['langs'][$use]['meta'];
            $vis = Documents::visibilityOf($d);
            if ($vis === 'public' && in_array($m['status'], Documents::LIVE, true)) $anyPublic = true;
            $groups[$d['dir'] === '' ? '.' : $d['dir']][] = ['alias' => $d['alias'], 'title' => $m['title'] ?? $d['file'], 'desc' => $m['description'] ?? '', 'status' => $m['status'],
                'vis' => $vis, 'version' => $m['version'] ?? '', 'langs' => $ok, 'lang' => $use, 'id' => $m['id'] ?? ''];
        }
        ksort($groups);
        $res = Response::html(view('pages.documents', ['title' => tr3('Official documents', 'Documents officiels', 'الوثائق الرسمية'), 'groups' => $groups, 'rank' => Documents::viewerRank(), 'anyPublic' => $anyPublic]));
        return Documents::viewerRank() > 0 || !$anyPublic ? $res->withHeaders(self::NOINDEX) : $res;
    }

    public static function show(Request $q): Response
    {
        $path = trim((string)($q->params['path'] ?? ''), '/');
        $raw = false;
        if (str_ends_with($path, '.md')) { $raw = true; $path = substr($path, 0, -3); }
        $d = Documents::byAlias($path);
        if (!$d) return not_found();
        $langs = Documents::readable($d);
        if (!$langs) {
            // an Account-level document that would be readable once signed in: ask to sign in, reveal nothing else
            if (Documents::viewerRank() === 0 && Documents::visibilityOf($d) === 'account' && Documents::readable($d, 1, 'user')) {
                return Response::redirect(url('/account/login/') . '?next=' . rawurlencode('/documents/' . $d['alias'] . '/'))->withHeaders(self::NOINDEX);
            }
            return not_found();
        }
        $want = Lang::current();
        $lang = in_array($want, $langs, true) ? $want : (in_array('en', $langs, true) ? 'en' : $langs[0]);
        $doc = Documents::load($d, $lang);
        if (!$doc) return not_found();
        $status = $doc['meta']['status'];
        $public = Documents::visibilityOf($d) === 'public' && in_array($status, Documents::LIVE, true);
        $h = $public ? [] : self::NOINDEX;

        if ($raw) {
            return Response::text(Documents::compose($doc['meta'], $doc['body']), 'text/markdown')
                ->withHeaders($h + ['Content-Disposition' => 'inline; filename="' . basename($d['file']) . '.' . $lang . '.md"']);
        }
        ViewEnv::share('canonicalPath', '/documents/' . $d['alias'] . '/');
        $blocks = Markdown::blocks($doc['body']);
        $toc = [];
        foreach ($blocks as $b) if (($b['type'] ?? '') === 'heading' && in_array($b['level'], [1, 2, 3], true)) $toc[] = $b;
        $res = Response::html(view('pages.document', [
            'title' => (string)($doc['meta']['title'] ?? $d['file']), 'description' => (string)($doc['meta']['description'] ?? ''),
            'robots' => $public ? 'index,follow' : 'noindex,nofollow', 'doc' => $doc, 'blocks' => $blocks, 'toc' => $toc, 'alias' => $d['alias'], 'dir' => $d['dir'],
            'lang' => $lang, 'langs' => $langs, 'fallback' => $lang !== $want, 'want' => $want, 'canEdit' => Documents::canEdit($d), 'key' => $d['key'],
        ]));
        return $h ? $res->withHeaders($h) : $res;
    }

    /* ============================ owner portal ============================ */

    private static function owner(): bool { return Auth::role() === 'owner'; }
    private static function back(string $to = ''): string { return admin_url('documents/' . $to); }
    private static function gate(): ?Response { return Auth::require('documents'); }

    private static function page(string $title, array $v): Response
    {
        $menu = null;
        foreach (\W5D\ACL::matrix()['menus'] as $m) if ($m['slug'] === 'documents') $menu = $m;
        $res = Admin::page('admin.menu', ['title' => $title, 'active' => 'documents', 'menu' => $menu, 'v' => $v, 'flash' => $_SESSION['_admin_flash'] ?? null, 'back' => 'documents']);
        return $res;
    }

    /** Rows for the dashboard list: the catalogue plus any file that is not in it. */
    public static function view(Request $q): array
    {
        $cat = Documents::catalogue()['entries'];
        $all = Documents::all();
        $own = self::owner();
        $groups = []; $stats = ['catalogue' => count($cat), 'written' => 0, 'live' => 0, 'review' => 0, 'files' => 0];
        $rows = [];
        foreach ($cat as $key => $c) $rows[$key] = ['cat' => $c, 'doc' => $all[$key] ?? null];
        foreach ($all as $key => $d) if (!isset($rows[$key])) $rows[$key] = ['cat' => null, 'doc' => $d];
        foreach ($rows as $key => $r) {
            $d = $r['doc']; $c = $r['cat'];
            $vis = $d ? Documents::visibilityOf($d) : ($c['visibility'] ?? 'team');
            if (!$own && Documents::VISIBILITY[$vis] > 3) continue; // owner-only documents are invisible to other staff
            $g = $c['group'] ?? 'Other (not in the catalogue)';
            $langs = [];
            foreach (Documents::LANGS as $lg) {
                $l = $d['langs'][$lg] ?? null;
                $langs[$lg] = $l ? ['status' => $l['meta']['status'], 'root' => $l['root'], 'words' => $l['words']] : null;
                if ($l) {
                    $stats['files']++;
                    if (in_array($l['meta']['status'], Documents::LIVE, true)) $stats['live']++;
                    if ($l['meta']['status'] === 'owner_approval') $stats['review']++;
                }
            }
            if ($d) $stats['written']++;
            $t = $c['title'] ?? ($d ? (string)(($d['langs']['en'] ?? reset($d['langs']))['meta']['title'] ?? $key) : $key);
            $groups[$g][] = ['key' => $key, 'id' => $c['id'] ?? '', 'title' => $t, 'desc' => $c['desc'] ?? '', 'vis' => $vis, 'want' => $c['langs'] ?? ['en'],
                'review' => $c['review'] ?? 'none', 'owner' => $c['owner'] ?? '', 'basis' => $c['basis'] ?? '', 'langs' => $langs, 'alias' => $d['alias'] ?? $key,
                'can' => !$d || Documents::canEdit($d), 'exists' => (bool)$d];
        }
        ksort($groups);
        $root = Documents::privateRoot();
        return ['kind' => 'documents', 'mode' => 'list', 'groups' => $groups, 'stats' => $stats, 'basis' => Documents::catalogue()['basis'], 'owner' => $own,
            'writable' => is_dir($root) ? is_writable($root) : is_writable(dirname($root))];
    }

    /** GET: edit form. Query: key, lang, version (loads the text of an older version into the form). */
    public static function edit(Request $q, ?array $posted = null, array $errors = []): Response
    {
        if ($r = self::gate()) return $r;
        $key = trim((string)($q->query['key'] ?? $q->post['key'] ?? ''), '/');
        $lang = (string)($q->query['lang'] ?? $q->post['lang'] ?? 'en');
        if (!in_array($lang, Documents::LANGS, true)) $lang = 'en';
        $d = $key !== '' ? Documents::find($key) : null;
        if ($d && !Documents::canEdit($d)) { Admin::flash('error', 'You may not edit this document.'); return Response::redirect(self::back()); }
        $cat = Documents::catalogue()['entries'][$key] ?? null;
        $meta = ['title' => $cat['title'] ?? '', 'description' => '', 'alias' => '', 'status' => 'draft', 'visibility' => $cat['visibility'] ?? 'team', 'roles' => [], 'version' => '0.1',
            'owner' => $cat['owner'] ?? '', 'id' => $cat['id'] ?? '', 'legal_review' => in_array($cat['review'] ?? 'none', self::REVIEWED, true) ? 'required' : 'none',
            'reviewed_by' => '', 'reviewed_on' => '', 'superseded_by' => ''];
        $body = '';
        if ($d && isset($d['langs'][$lang])) {
            [$m, $body] = Markdown::split((string)file_get_contents($d['langs'][$lang]['path']));
            $meta = array_merge($meta, $m);
        } elseif ($d && isset($d['langs']['en'])) {
            $first = $d['langs']['en']['meta'];
            foreach (['visibility', 'roles', 'owner', 'id', 'legal_review', 'alias'] as $f) if (isset($first[$f])) $meta[$f] = $first[$f];
        }
        $meta['roles'] = is_array($meta['roles'] ?? null) ? $meta['roles'] : [];
        if ($cat && !($d && isset($d['langs'][$lang]))) $body = Documents::skeleton($cat, $lang);
        if (!empty($q->query['version']) && $key !== '' && ($old = Documents::version($key, $lang, (string)$q->query['version'])) !== null) {
            [, $body] = Markdown::split($old);
            Admin::flash('ok', 'Older version loaded into the editor. Nothing is saved until you press Save.');
        }
        if ($posted) { $meta = array_merge($meta, $posted['meta']); $body = $posted['body']; }
        $basis = $cat && !empty($cat['basis']) ? (Documents::catalogue()['basis'][$cat['basis']] ?? '') : '';
        $res = self::page(tr3('Edit document', 'Modifier le document', 'تحرير الوثيقة'), ['kind' => 'documents', 'mode' => 'edit', 'key' => $key, 'lang' => $lang, 'meta' => $meta, 'body' => $body,
            'errors' => $errors, 'exists' => $d !== null && isset($d['langs'][$lang]), 'doc' => $d, 'cat' => $cat, 'versions' => $key !== '' ? Documents::versions($key, $lang) : [],
            'owner' => self::owner(), 'basis' => $basis, 'alias' => $d['alias'] ?? $key]);
        unset($_SESSION['_admin_flash']);
        return $res;
    }

    public static function save(Request $q): Response
    {
        if ($r = self::gate()) return $r;
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect(self::back()); }
        $key = trim((string)($q->post['key'] ?? ''), '/ ');
        $lang = (string)($q->post['lang'] ?? 'en');
        $in = [];
        foreach (['title', 'description', 'alias', 'status', 'visibility', 'version', 'owner', 'id', 'legal_review', 'reviewed_by', 'reviewed_on', 'superseded_by'] as $f) $in[$f] = (string)($q->post[$f] ?? '');
        $in['roles'] = is_array($q->post['roles'] ?? null) ? array_map('strval', $q->post['roles']) : [];
        $body = (string)($q->post['body'] ?? '');
        $who = (string)(Auth::user()['name'] ?? 'owner');
        $errors = Documents::save($key, $lang, $in, $body, $who, self::owner());
        if ($errors) {
            $q->query = ['key' => $key, 'lang' => $lang] + $q->query;
            $res = self::edit($q, ['meta' => $in, 'body' => $body], $errors);
            $res->status = 422;
            return $res;
        }
        Admin::audit('document.save', $key . '.' . $lang, 'status=' . $in['status'] . ' visibility=' . $in['visibility']);
        Admin::flash('ok', tr3('Saved. Previous text kept in the version history.', 'Enregistré. L’ancien texte est conservé dans l’historique.', 'تم الحفظ. حُفظ النص السابق في سجل النسخ.'));
        return Response::redirect(self::back('edit/') . '?key=' . rawurlencode($key) . '&lang=' . $lang);
    }

    public static function delete(Request $q): Response
    {
        if ($r = self::gate()) return $r;
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect(self::back()); }
        $key = trim((string)($q->post['key'] ?? ''), '/'); $lang = (string)($q->post['lang'] ?? '');
        $d = Documents::find($key);
        if (!$d || !Documents::canEdit($d) || !isset($d['langs'][$lang]) || $d['langs'][$lang]['root'] !== 'storage') {
            Admin::flash('error', 'Nothing to delete (a seed file shipped with the repository cannot be deleted here).');
            return Response::redirect(self::back());
        }
        Documents::delete($key, $lang, (string)(Auth::user()['name'] ?? 'owner'));
        Admin::audit('document.delete', $key . '.' . $lang);
        Admin::flash('ok', 'Deleted. The text is kept in the version history.');
        return Response::redirect(self::back());
    }

    /** Write the skeleton files for the languages the catalogue asks for (never overwrites). */
    public static function skeleton(Request $q): Response
    {
        if ($r = self::gate()) return $r;
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect(self::back()); }
        $key = trim((string)($q->post['key'] ?? ''), '/');
        $c = Documents::catalogue()['entries'][$key] ?? null;
        if (!$c) { Admin::flash('error', 'Unknown catalogue entry.'); return Response::redirect(self::back()); }
        if (!self::owner() && Documents::VISIBILITY[$c['visibility']] > 3) { Admin::flash('error', 'Only the owner can create an owner-only document.'); return Response::redirect(self::back()); }
        $who = (string)(Auth::user()['name'] ?? 'owner'); $n = 0; $err = [];
        foreach ($c['langs'] as $lg) {
            $have = Documents::find($key);
            if ($have && isset($have['langs'][$lg])) continue;
            $e = Documents::save($key, $lg, ['title' => $c['title'], 'description' => $c['desc'], 'status' => 'draft', 'visibility' => $c['visibility'], 'owner' => $c['owner'], 'id' => $c['id'],
                'legal_review' => in_array($c['review'], self::REVIEWED, true) ? 'required' : 'none', 'version' => '0.1'], Documents::skeleton($c, $lg), $who, self::owner());
            if ($e) $err = array_merge($err, $e); else $n++;
        }
        Admin::audit('document.skeleton', $key, "$n file(s)");
        if ($err) Admin::flash('error', implode(' ', array_unique($err)));
        else Admin::flash('ok', $n ? "Skeleton written ($n language file(s)). Open each language to write the text." : 'All language files already exist.');
        return Response::redirect(self::back());
    }
}
