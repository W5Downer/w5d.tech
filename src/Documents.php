<?php
declare(strict_types=1);

namespace W5D;

/**
 * Official-document library.
 *
 * Every document is a Markdown file in a directory tree:   <root>/<directory>/<file>.<lang>.md   (lang = en | fr | ar)
 * and has a URL alias:   /documents/<alias>/     (default alias = directory/file; override with `alias:` in the front matter).
 *
 * Three roots, the last two are read-only starter material:
 *   1. storage/documents       written by the owner dashboard, NEVER in git. Holds every edited document.
 *   2. data/documents          public seeds only (lint refuses a restricted document here: the repository is public).
 *   3. storage/documents-seed  restricted starter drafts (git-ignored, shipped in the server package only).
 * A file in storage/documents replaces a seed with the same path (the first edit copies the text there).
 *
 * Access (per document, strictest value across its language files wins):
 *   visibility  public < account (any signed-in account, e.g. a candidate) < customer < team < owner
 *   roles       optional extra list of role slugs allowed (the owner always passes)
 *   status      only approved / published documents are shown to people below the team level
 */
final class Documents
{
    public const LANGS = ['en', 'fr', 'ar'];
    public const VISIBILITY = ['public' => 0, 'account' => 1, 'customer' => 2, 'team' => 3, 'owner' => 4];
    public const STATUS = ['draft', 'review', 'owner_approval', 'approved', 'published', 'superseded', 'archived'];
    /** statuses an author (non-owner) may set */
    public const AUTHOR_STATUS = ['draft', 'review', 'owner_approval'];
    public const LIVE = ['approved', 'published'];
    public const LEGAL = ['none', 'required', 'done'];

    private static ?array $cache = null;

    public static function privateRoot(): string { return ROOT . '/storage/documents'; }
    public static function seedRoot(): string { return ROOT . '/data/documents'; }
    /** Restricted starter drafts: read-only, git-ignored, shipped only inside the server package (never in the public repository). */
    public static function privateSeedRoot(): string { return ROOT . '/storage/documents-seed'; }
    public static function roots(): array { return [self::privateRoot(), self::seedRoot(), self::privateSeedRoot()]; }

    public static function reset(): void { self::$cache = null; }

    /* ------------------------------------------------------------------ reading */

    /**
     * @return array<string,array{key:string,dir:string,file:string,alias:string,langs:array<string,array<string,mixed>>}>
     *   keyed by the file key "directory/file"
     */
    public static function all(): array
    {
        if (self::$cache !== null) return self::$cache;
        $docs = [];
        foreach (array_reverse(self::roots()) as $ri => $root) { // seed first, storage replaces it
            if (!is_dir($root)) continue;
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if (!$f->isFile() || !preg_match('#^(.+)\.(en|fr|ar)\.md$#', $f->getPathname(), $m)) continue;
                $rel = ltrim(substr($m[1], strlen($root)), '/');
                if (str_contains($rel, '/.') || $rel === '' || str_starts_with(basename($rel), '_')) continue;
                [$meta, $body] = Markdown::split((string)file_get_contents($f->getPathname()));
                $meta = self::norm($meta);
                $d = &$docs[$rel];
                $d ??= ['key' => $rel, 'dir' => trim(dirname($rel), '.'), 'file' => basename($rel), 'alias' => $rel, 'langs' => []];
                $d['langs'][$m[2]] = ['meta' => $meta, 'path' => $f->getPathname(), 'root' => $root === self::privateRoot() ? 'storage' : 'seed',
                    'bytes' => strlen($body), 'words' => str_word_count(Markdown::plain($body)), 'mtime' => (int)$f->getMTime()];
                if (!empty($meta['alias']) && ($m[2] === 'en' || empty($d['alias_set']))) { $d['alias'] = trim((string)$meta['alias'], '/'); $d['alias_set'] = true; }
                unset($d);
            }
        }
        ksort($docs);
        return self::$cache = $docs;
    }

    private static function norm(array $m): array
    {
        $m['status'] = in_array($m['status'] ?? '', self::STATUS, true) ? $m['status'] : 'draft';
        $m['visibility'] = isset(self::VISIBILITY[$m['visibility'] ?? '']) ? $m['visibility'] : 'owner'; // unknown = most restrictive
        $m['legal_review'] = in_array($m['legal_review'] ?? '', self::LEGAL, true) ? $m['legal_review'] : 'none';
        $m['roles'] = is_array($m['roles'] ?? null) ? $m['roles'] : [];
        return $m;
    }

    public static function byAlias(string $alias): ?array
    {
        $alias = trim($alias, '/');
        foreach (self::all() as $d) if ($d['alias'] === $alias) return $d;
        return null;
    }

    public static function find(string $key): ?array { return self::all()[trim($key, '/')] ?? null; }

    /** strictest visibility across the language files */
    public static function visibilityOf(array $d): string
    {
        $best = 'public';
        foreach ($d['langs'] as $l) if (self::VISIBILITY[$l['meta']['visibility']] > self::VISIBILITY[$best]) $best = $l['meta']['visibility'];
        return $best;
    }

    /** union of the role restrictions (a language file that restricts roles restricts the whole document) */
    public static function rolesOf(array $d): array
    {
        $r = [];
        foreach ($d['langs'] as $l) foreach ($l['meta']['roles'] as $x) $r[$x] = true;
        return array_keys($r);
    }

    public static function load(array $d, string $lang): ?array
    {
        $use = isset($d['langs'][$lang]) ? $lang : (isset($d['langs']['en']) ? 'en' : (array_key_first($d['langs']) ?: null));
        if ($use === null) return null;
        [$meta, $body] = Markdown::split((string)file_get_contents($d['langs'][$use]['path']));
        $meta = self::norm($meta);
        // access always uses the strictest document-level values
        $meta['visibility'] = self::visibilityOf($d);
        $meta['roles'] = self::rolesOf($d);
        return ['meta' => $meta, 'body' => $body, 'lang' => $use, 'fallback' => $use !== $lang, 'doc' => $d];
    }

    /* ------------------------------------------------------------------ access */

    public static function viewerRank(): int
    {
        if (PHP_SAPI !== 'cli' && Auth::check()) return Auth::role() === 'owner' ? 4 : 3;
        if (PHP_SAPI !== 'cli' && Account::check()) return in_array(Account::role(), ['customer', 'contributor'], true) ? 2 : 1;
        return 0;
    }

    public static function viewerRole(): string
    {
        if (PHP_SAPI !== 'cli' && Auth::check()) return Auth::role();
        return PHP_SAPI !== 'cli' && Account::check() ? Account::role() : 'guest';
    }

    /** May this viewer open this document (any language file)? */
    public static function canView(array $d, ?int $rank = null, ?string $role = null, ?string $status = null): bool
    {
        $rank ??= self::viewerRank(); $role ??= self::viewerRole();
        if ($rank >= 4) return true;
        if (self::VISIBILITY[self::visibilityOf($d)] > $rank) return false;
        $roles = self::rolesOf($d);
        if ($roles && !in_array($role, $roles, true)) return false;
        if ($rank >= 3) return true; // the team sees drafts of team-level documents
        $status ??= null;
        return $status !== null && in_array($status, self::LIVE, true);
    }

    /** Languages in which this viewer may read the document. */
    public static function readable(array $d, ?int $rank = null, ?string $role = null): array
    {
        $o = [];
        foreach ($d['langs'] as $lg => $l) if (self::canView($d, $rank, $role, $l['meta']['status'])) $o[] = $lg;
        return $o;
    }

    public static function canEdit(array $d): bool
    {
        if (!Auth::check() || !Auth::can('documents')) return false;
        return Auth::role() === 'owner' || self::VISIBILITY[self::visibilityOf($d)] <= 3;
    }

    /* ------------------------------------------------------------------ writing */

    public static function validKey(string $k): bool
    {
        return (bool)preg_match('#^[a-z0-9][a-z0-9-]{0,60}(/[a-z0-9][a-z0-9-]{0,60}){0,4}$#', $k) && !str_contains($k, '--');
    }

    public static function fileFor(string $key, string $lang): string { return self::privateRoot() . '/' . $key . '.' . $lang . '.md'; }

    public static function compose(array $meta, string $body): string
    {
        $o = "---\n";
        foreach ($meta as $k => $v) {
            if ($v === '' || $v === null || $v === []) continue;
            $v = is_array($v) ? '[' . implode(', ', array_map(fn($x) => str_replace([',', "\n"], ' ', (string)$x), $v)) . ']' : str_replace(["\r", "\n"], ' ', (string)$v);
            $o .= $k . ': ' . $v . "\n";
        }
        return $o . "---\n\n" . rtrim(str_replace("\r\n", "\n", $body)) . "\n";
    }

    /**
     * Validate and write one language file into storage/documents. Returns a list of error strings (empty = saved).
     * @param array<string,mixed> $in
     */
    public static function save(string $key, string $lang, array $in, string $body, string $actor, bool $isOwner): array
    {
        $e = [];
        if (!self::validKey($key)) $e[] = 'The directory and file name may use lowercase letters, digits and dashes only (up to five levels).';
        if (!in_array($lang, self::LANGS, true)) $e[] = 'Unknown language.';
        $title = trim((string)($in['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 160) $e[] = 'A title of 1 to 160 characters is required.';
        $vis = (string)($in['visibility'] ?? 'owner');
        if (!isset(self::VISIBILITY[$vis])) $e[] = 'Unknown visibility.';
        $status = (string)($in['status'] ?? 'draft');
        if (!in_array($status, self::STATUS, true)) $e[] = 'Unknown status.';
        elseif (!$isOwner && !in_array($status, self::AUTHOR_STATUS, true)) $e[] = 'Only the owner can set Approved, Published, Superseded or Archived.';
        if (!$isOwner && ($vis === 'owner')) $e[] = 'Only the owner can create or change an owner-only document.';
        $legal = (string)($in['legal_review'] ?? 'none');
        if (!in_array($legal, self::LEGAL, true)) $e[] = 'Unknown legal review value.';
        if (in_array($status, self::LIVE, true) && $legal === 'required') $e[] = 'This document needs a Tunisian lawyer or accountant review. Record the review (legal review = done, with reviewer name and date) before approving it.';
        if ($legal === 'done' && (trim((string)($in['reviewed_by'] ?? '')) === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($in['reviewed_on'] ?? '')))) $e[] = 'Legal review = done needs the reviewer name and the review date (YYYY-MM-DD).';
        $alias = trim((string)($in['alias'] ?? ''), "/ \t");
        if ($alias !== '' && !self::validKey($alias)) $e[] = 'The URL alias may use lowercase letters, digits, dashes and slashes only.';
        $roles = array_values(array_filter(array_map('trim', is_array($in['roles'] ?? null) ? $in['roles'] : explode(',', (string)($in['roles'] ?? '')))));
        foreach ($roles as $r) if (!in_array($r, ['admin', 'leader', 'manager', 'member', 'contributor', 'customer', 'user'], true)) $e[] = "Unknown role '$r'.";
        if (preg_match('/\{\{\s*hr\./i', $body)) $e[] = 'Owner-only pay tokens ({{ hr.* }}) must never appear in a document.';
        if (mb_strlen($body) > 400000) $e[] = 'The document is too large (400,000 characters at most).';
        $stripped = preg_replace('/\{\{.*?\}\}/s', '', $body) ?? $body;
        if (preg_match('/\b\d[\d.,]*\s?(TND|DT|dinars?)\b/iu', $stripped, $m)) $e[] = "Hard-coded amount '{$m[0]}': write money as a variable, for example {{ money.base_week|money }}.";
        if ($alias !== '') {
            $other = self::byAlias($alias);
            if ($other && $other['key'] !== $key) $e[] = 'This URL alias is already used by ' . $other['key'] . '.';
        } else {
            $other = self::byAlias($key);
            if ($other && $other['key'] !== $key) $e[] = 'This path is already used as a URL alias by ' . $other['key'] . '.';
        }
        preg_match_all('/\{\{\s*([a-z_][a-z0-9_.]*)/i', $body, $tk);
        foreach (array_unique($tk[1]) as $tok) if (Variables::get($tok) === null) $e[] = "Unknown variable {{ $tok }}.";
        if ($e) return $e;

        $existing = self::find($key);
        if ($existing && !self::canEdit($existing)) return ['You may not edit this document.'];
        $file = self::fileFor($key, $lang);
        // version history: the previous text is kept before it is replaced
        $prev = $existing['langs'][$lang]['path'] ?? null;
        if ($prev && is_file($prev)) self::snapshot($key, $lang, (string)file_get_contents($prev), $actor);
        $meta = [
            'id' => preg_replace('/[^A-Za-z0-9-]/', '', (string)($in['id'] ?? '')),
            'title' => $title, 'description' => trim((string)($in['description'] ?? '')), 'alias' => $alias,
            'status' => $status, 'visibility' => $vis, 'roles' => $roles,
            'version' => preg_match('/^\d+(\.\d+){0,2}$/', (string)($in['version'] ?? '')) ? (string)$in['version'] : '0.1',
            'date' => date('Y-m-d'), 'owner' => trim((string)($in['owner'] ?? '')),
            'legal_review' => $legal, 'reviewed_by' => trim((string)($in['reviewed_by'] ?? '')), 'reviewed_on' => (string)($in['reviewed_on'] ?? ''),
            'superseded_by' => trim((string)($in['superseded_by'] ?? '')), 'updated_by' => $actor,
        ];
        if (!is_dir(dirname($file)) && !@mkdir(dirname($file), 0775, true)) return ['The documents folder is not writable.'];
        if (@file_put_contents($file, self::compose($meta, $body), LOCK_EX) === false) return ['The file could not be written.'];
        @chmod($file, 0664);
        self::reset();
        return [];
    }

    public static function snapshot(string $key, string $lang, string $text, string $actor): void
    {
        $dir = self::privateRoot() . '/.versions/' . str_replace('/', '__', $key) . '/' . $lang;
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents($dir . '/' . date('Ymd-His') . '-' . preg_replace('/[^a-z0-9]+/i', '', $actor) . '.md', $text, LOCK_EX);
    }

    /** @return list<array{name:string,at:string,bytes:int}> newest first */
    public static function versions(string $key, string $lang): array
    {
        $dir = self::privateRoot() . '/.versions/' . str_replace('/', '__', $key) . '/' . $lang;
        $o = [];
        foreach (glob($dir . '/*.md') ?: [] as $f) $o[] = ['name' => basename($f), 'at' => date('Y-m-d H:i', (int)filemtime($f)), 'bytes' => (int)filesize($f)];
        usort($o, fn($a, $b) => strcmp($b['name'], $a['name']));
        return $o;
    }

    public static function version(string $key, string $lang, string $name): ?string
    {
        if (!preg_match('/^\d{8}-\d{6}-[A-Za-z0-9]*\.md$/', $name) || !self::validKey($key) || !in_array($lang, self::LANGS, true)) return null;
        $f = self::privateRoot() . '/.versions/' . str_replace('/', '__', $key) . '/' . $lang . '/' . $name;
        return is_file($f) ? (string)file_get_contents($f) : null;
    }

    /** Remove the storage copy (a seed of the same path comes back). Snapshots the text first. */
    public static function delete(string $key, string $lang, string $actor): bool
    {
        $f = self::fileFor($key, $lang);
        if (!self::validKey($key) || !in_array($lang, self::LANGS, true) || !is_file($f)) return false;
        self::snapshot($key, $lang, (string)file_get_contents($f), $actor);
        @unlink($f);
        self::reset();
        return true;
    }

    /* ------------------------------------------------------------------ catalogue skeletons */

    /** @return array<string,mixed> catalogue entries from config/documents.php */
    public static function catalogue(): array { static $c; return $c ??= require ROOT . '/config/documents.php'; }

    /** Standard section headings of the document standard (Prompt B, section 3) in the three languages. */
    public static function sections(string $lang): array
    {
        return match ($lang) {
            'fr' => ['Objet', 'Périmètre', 'Définitions', 'Contenu', 'Procédure', 'Documents liés', 'Références', 'Historique des révisions'],
            'ar' => ['الغرض', 'النطاق', 'التعريفات', 'المحتوى', 'الإجراءات', 'الوثائق ذات الصلة', 'المراجع', 'سجل المراجعات'],
            default => ['Purpose', 'Scope', 'Definitions', 'Content', 'Procedure', 'Related documents', 'References', 'Revision history'],
        };
    }

    public static function skeleton(array $c, string $lang): string
    {
        $s = self::sections($lang);
        $note = match ($lang) {
            'fr' => 'Brouillon à rédiger. Ne rien inventer : ce qui manque s’écrit « Non fourni par le propriétaire ».',
            'ar' => 'مسودة للكتابة. لا يُخترع شيء: ما هو ناقص يُكتب «لم يقدّمه المالك».',
            default => 'Draft to be written. Invent nothing: what is missing is written "Not provided by owner".',
        };
        $o = "::: note\n$note\n:::\n\n";
        foreach ($s as $i => $h) {
            $o .= '## ' . $h . "\n\n";
            if ($i === 0) $o .= ($c['desc'] ?? '') . "\n\n";
            elseif ($i === 7) $o .= "| Version | Date | Change |\n|---|---|---|\n| 0.1 | " . date('Y-m-d') . " | Skeleton created |\n\n";
            else $o .= "…\n\n";
        }
        return $o;
    }
}
