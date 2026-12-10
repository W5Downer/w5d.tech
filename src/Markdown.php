<?php
declare(strict_types=1);

namespace W5D;

/**
 * Markdown subset for the official-document library (data/documents/**.md).
 *
 * The parser does not produce HTML. It produces a list of typed BLOCKS that the Blade widgets in
 * views/templates/w5d/blocks/doc/*.blade.php render (so the markup, the escaping, the {{ tokens }} and the Arabic
 * bidi isolation all go through the same helpers as every other page: rich(), t(), Variables::resolve()).
 *
 * Supported: front matter (--- key: value ---), # to #### headings, paragraphs, - / 1. lists, | tables |, > quotes,
 * ``` code ```, --- rules, and two directive blocks:
 *   ::: note|warning|lawyer|owner [Title]   ...markdown...   :::
 *   ::: signature                           one "Name | Role" per line   :::
 * Raw HTML is never passed through: it is escaped by the widgets.
 */
final class Markdown
{
    /** @return array{0:array<string,mixed>,1:string} front matter and body */
    public static function split(string $src): array
    {
        $src = str_replace(["\r\n", "\r"], "\n", $src);
        $src = ltrim($src, "\u{FEFF}");
        $meta = [];
        if (str_starts_with($src, "---\n") && ($end = strpos($src, "\n---\n", 3)) !== false) {
            foreach (explode("\n", substr($src, 4, $end - 4)) as $line) {
                if (trim($line) === '' || $line[0] === '#' || !str_contains($line, ':')) continue;
                [$k, $v] = array_map('trim', explode(':', $line, 2));
                if ($k === '') continue;
                if (str_starts_with($v, '[') && str_ends_with($v, ']')) {
                    $v = array_values(array_filter(array_map(fn($x) => trim($x, " \t\"'"), explode(',', substr($v, 1, -1))), fn($x) => $x !== ''));
                } else {
                    $v = trim($v, "\"'");
                }
                $meta[$k] = $v;
            }
            $src = substr($src, $end + 5);
        }
        return [$meta, ltrim($src, "\n")];
    }

    /** @return list<array<string,mixed>> */
    public static function blocks(string $body): array
    {
        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $body));
        return self::parse($lines);
    }

    public static function slug(string $s): string
    {
        $s = mb_strtolower(trim(strip_tags($s)));
        $s = preg_replace('/\{\{.*?\}\}/u', '', $s) ?? $s;
        $s = preg_replace('/[^\p{L}\p{N}]+/u', '-', $s) ?? $s;
        return trim($s, '-') ?: 'section';
    }

    /** @param list<string> $L @return list<array<string,mixed>> */
    private static function parse(array $L): array
    {
        $out = []; $n = count($L); $i = 0; $ids = [];
        while ($i < $n) {
            $line = $L[$i];
            if (trim($line) === '') { $i++; continue; }

            // fenced code
            if (preg_match('/^```\s*([\w-]*)\s*$/', $line, $m)) {
                $code = []; $i++;
                while ($i < $n && !preg_match('/^```\s*$/', $L[$i])) $code[] = $L[$i++];
                $i++;
                $out[] = ['type' => 'code', 'lang' => $m[1], 'text' => implode("\n", $code)];
                continue;
            }
            // directive blocks
            if (preg_match('/^:::\s*(note|warning|lawyer|owner|signature)\s*(.*)$/i', $line, $m)) {
                $kind = strtolower($m[1]); $title = trim($m[2]); $inner = []; $i++;
                while ($i < $n && !preg_match('/^:::\s*$/', $L[$i])) $inner[] = $L[$i++];
                $i++;
                if ($kind === 'signature') {
                    $p = [];
                    foreach ($inner as $x) {
                        if (trim($x) === '') continue;
                        $c = array_map('trim', explode('|', ltrim(trim($x), '-* ')));
                        $p[] = ['name' => $c[0] ?? '', 'role' => $c[1] ?? ''];
                    }
                    $out[] = ['type' => 'signature', 'title' => $title, 'parties' => $p];
                } else {
                    $out[] = ['type' => 'callout', 'kind' => $kind, 'title' => $title, 'blocks' => self::parse($inner)];
                }
                continue;
            }
            // heading
            if (preg_match('/^(#{1,4})\s+(.+?)\s*#*\s*$/', $line, $m)) {
                $id = self::slug($m[2]); $base = $id; $k = 2;
                while (isset($ids[$id])) $id = $base . '-' . $k++;
                $ids[$id] = true;
                $out[] = ['type' => 'heading', 'level' => strlen($m[1]), 'text' => $m[2], 'id' => $id];
                $i++; continue;
            }
            // rule
            if (preg_match('/^(-{3,}|\*{3,}|_{3,})\s*$/', $line)) { $out[] = ['type' => 'rule']; $i++; continue; }
            // quote
            if (str_starts_with(ltrim($line), '>')) {
                $q = [];
                while ($i < $n && str_starts_with(ltrim($L[$i]), '>')) { $q[] = trim(preg_replace('/^\s*>\s?/', '', $L[$i]) ?? ''); $i++; }
                $out[] = ['type' => 'quote', 'text' => trim(implode(' ', $q))];
                continue;
            }
            // table
            if (str_contains($line, '|') && $i + 1 < $n && preg_match('/^\s*\|?\s*:?-{2,}:?\s*(\|\s*:?-{2,}:?\s*)*\|?\s*$/', $L[$i + 1])) {
                $cells = fn(string $r): array => array_map('trim', explode('|', trim(trim($r), '|')));
                $head = $cells($line); $rows = []; $i += 2;
                while ($i < $n && trim($L[$i]) !== '' && str_contains($L[$i], '|')) $rows[] = $cells($L[$i++]);
                $out[] = ['type' => 'table', 'head' => $head, 'rows' => $rows];
                continue;
            }
            // list
            if (preg_match('/^(\s*)([-*+]|\d+[.)])\s+(.*)$/', $line)) {
                $ordered = (bool)preg_match('/^\s*\d+[.)]\s/', $line); $items = [];
                while ($i < $n && preg_match('/^(\s*)([-*+]|\d+[.)])\s+(.*)$/', $L[$i], $m)) {
                    $items[] = ['depth' => min(2, intdiv(strlen(str_replace("\t", '  ', $m[1])), 2)), 'text' => trim($m[3])];
                    $i++;
                    // continuation lines (indented, not a new item)
                    while ($i < $n && trim($L[$i]) !== '' && preg_match('/^\s{2,}\S/', $L[$i]) && !preg_match('/^\s*([-*+]|\d+[.)])\s+/', $L[$i])) {
                        $items[count($items) - 1]['text'] .= ' ' . trim($L[$i]); $i++;
                    }
                }
                $out[] = ['type' => 'list', 'ordered' => $ordered, 'items' => $items];
                continue;
            }
            // paragraph
            $p = [];
            while ($i < $n && trim($L[$i]) !== '' && !preg_match('/^(#{1,4}\s|```|:::|>|\s*([-*+]|\d+[.)])\s+|-{3,}\s*$)/', $L[$i])) { $p[] = trim($L[$i]); $i++; }
            if ($p === []) { $p[] = trim($L[$i]); $i++; }
            $out[] = ['type' => 'paragraph', 'text' => implode(' ', $p)];
        }
        return $out;
    }

    /** Plain text of all blocks (search, word count, lint). */
    public static function plain(string $body): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags(preg_replace('/[`*_>#|:]+/u', ' ', $body) ?? $body)) ?? '');
    }
}
