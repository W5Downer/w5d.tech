<?php
declare(strict_types=1);
/**
 * Build the question bank of the "W5D rules and documents" track (data/qcm/w5d-documents.json) from the PUBLIC official documents.
 *
 *   php bin/docs-qcm.php [--check]
 *
 * Only documents with visibility "public" are used, so a candidate can never learn the content of a restricted document from a question.
 * Questions are built from the text of the documents (title, purpose, content points) in en/fr/ar and are deterministic: same documents = same bank.
 * Levels:  L1 which document says this (purpose or a rule)   L2 which statement is in the document   L3 which statement is NOT in it
 *          L4 select all the statements that belong to the document (multiple answers)
 * Every question carries the tag doc:<key> so the owner can find, edit or switch it off in the QCM bank screen (menu: QCM bank, track "W5D rules and documents").
 * This is a working bank made from the documents' own words: the owner/admin should add scenario questions and review the wording.
 */
require __DIR__ . '/_boot.php';

use W5D\Markdown;
use W5D\Qcm;

$root = ROOT . '/data/documents';
$docs = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if (!$f->isFile() || !preg_match('#^(.+)\.(en|fr|ar)\.md$#', $f->getPathname(), $m)) continue;
    $key = ltrim(substr($m[1], strlen($root)), '/');
    [$meta, $body] = Markdown::split((string)file_get_contents($f->getPathname()));
    if (($meta['visibility'] ?? '') !== 'public') continue;
    $parts = preg_split('/^## .*$/m', $body);          // [0]=before first heading, 1=Purpose 2=Scope 3=Definitions 4=Content ...
    $purpose = trim((string)($parts[1] ?? ''));
    preg_match_all('/^- (.+)$/m', (string)($parts[4] ?? ''), $b);
    $docs[$key]['title'][$m[2]] = (string)($meta['title'] ?? $key);
    $docs[$key]['purpose'][$m[2]] = $purpose;
    $docs[$key]['points'][$m[2]] = array_map('trim', $b[1]);
}
ksort($docs);
// keep only documents with equal, usable content in the three languages
foreach ($docs as $k => $d) {
    $n = count($d['points']['en'] ?? []);
    if (count($d['title']) < 3 || $n < 4 || $n !== count($d['points']['fr'] ?? []) || $n !== count($d['points']['ar'] ?? [])) unset($docs[$k]);
}
$keys = array_keys($docs);
if (count($keys) < 6) { fwrite(STDERR, "not enough public documents\n"); exit(1); }

$tri = fn(callable $f): array => ['en' => $f('en'), 'fr' => $f('fr'), 'ar' => $f('ar')];
$pick = function (string $seed, array $pool, int $n): array {   // deterministic sample without repeats
    usort($pool, fn($a, $b) => crc32($seed . '|' . $a) <=> crc32($seed . '|' . $b));
    return array_slice($pool, 0, $n);
};
$out = []; $seq = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
$add = function (int $level, string $type, array $q, array $choices, array $right, array $explain, string $tag) use (&$out, &$seq, $tri): void {
    // choices: list of tri texts; $right = indexes of right ones; order is shuffled deterministically
    $seq[$level]++;
    $id = sprintf('%s.L%d.%03d', Qcm::DOCS, $level, $seq[$level]);
    $idx = range(0, count($choices) - 1);
    usort($idx, fn($a, $b) => crc32($id . $a) <=> crc32($id . $b));
    $ch = []; $ans = [];
    foreach ($idx as $pos => $orig) { $cid = Qcm::IDS[$pos]; $ch[] = ['id' => $cid, 't' => $choices[$orig]]; if (in_array($orig, $right, true)) $ans[] = $cid; }
    $out[] = ['id' => $id, 'level' => $level, 'type' => $type, 'active' => true, 'tags' => ['documents', $tag], 'q' => $q, 'choices' => $ch, 'answer' => $ans, 'explain' => $explain];
};
$P = fn(string $k, int $i): array => $tri(fn($l) => $docs[$k]['points'][$l][$i]);
$T = fn(string $k): array => $tri(fn($l) => $docs[$k]['title'][$l]);
$others = fn(string $k): array => array_values(array_diff($keys, [$k]));
$samePoint = function (string $k, string $en) use ($docs): bool { return in_array($en, $docs[$k]['points']['en'], true); };

foreach ($keys as $k) {
    $tag = 'doc:' . $k; $n = count($docs[$k]['points']['en']);
    $title = $T($k);
    // ---- L1a: which document is described by this purpose?
    $d3 = $pick($k . '|L1a', $others($k), 3);
    $add(1, 'single',
        $tri(fn($l) => ['en' => 'Which document is described by this sentence: “%s”?', 'fr' => 'Quel document est décrit par cette phrase : « %s » ?', 'ar' => 'أي وثيقة تصفها هذه الجملة: «%s»؟'][$l] === '' ? '' : sprintf(['en' => 'Which document is described by this sentence: “%s”?', 'fr' => 'Quel document est décrit par cette phrase : « %s » ?', 'ar' => 'أي وثيقة تصفها هذه الجملة: «%s»؟'][$l], $docs[$k]['purpose'][$l])),
        array_merge([$title], array_map($T, $d3)), [0],
        $tri(fn($l) => ['en' => 'The sentence is the purpose of the document “%s”.', 'fr' => 'Cette phrase est l’objet du document « %s ».', 'ar' => 'هذه الجملة هي غرض الوثيقة «%s».'][$l] === '' ? '' : sprintf(['en' => 'The sentence is the purpose of the document “%s”.', 'fr' => 'Cette phrase est l’objet du document « %s ».', 'ar' => 'هذه الجملة هي غرض الوثيقة «%s».'][$l], $docs[$k]['title'][$l])), $tag);
    // ---- L1b: which document contains this rule? (two different points)
    foreach ([0, min(3, $n - 1)] as $i) {
        $en = $docs[$k]['points']['en'][$i];
        $pool = array_values(array_filter($others($k), fn($o) => !$samePoint($o, $en)));
        $d3 = $pick($k . '|L1b|' . $i, $pool, 3);
        $fmt = ['en' => 'Which document contains this rule: “%s”?', 'fr' => 'Quel document contient cette règle : « %s » ?', 'ar' => 'أي وثيقة تتضمن هذه القاعدة: «%s»؟'];
        $add(1, 'single', $tri(fn($l) => sprintf($fmt[$l], $docs[$k]['points'][$l][$i])), array_merge([$title], array_map($T, $d3)), [0],
            $tri(fn($l) => sprintf(['en' => 'This rule is written in “%s”.', 'fr' => 'Cette règle figure dans « %s ».', 'ar' => 'هذه القاعدة واردة في «%s».'][$l], $docs[$k]['title'][$l])), $tag);
    }
    // ---- L2: which statement is written in this document? (one per point)
    for ($i = 0; $i < $n; $i++) {
        $en = $docs[$k]['points']['en'][$i];
        $cands = [];
        foreach ($others($k) as $o) foreach ($docs[$o]['points']['en'] as $j => $x) if (!$samePoint($k, $x)) $cands[] = [$o, $j];
        $cands = array_values(array_unique($cands, SORT_REGULAR));
        $d = []; $seenEn = [$en];
        foreach ($pick($k . '|L2|' . $i, array_map(fn($c) => $c[0] . '#' . $c[1], $cands), 12) as $c) {
            [$o, $j] = explode('#', $c); $x = $docs[$o]['points']['en'][(int)$j];
            if (in_array($x, $seenEn, true)) continue;
            $seenEn[] = $x; $d[] = $P($o, (int)$j);
            if (count($d) === 3) break;
        }
        if (count($d) < 3) continue;
        $fmt = ['en' => 'Which statement is written in the document “%s”?', 'fr' => 'Quelle affirmation figure dans le document « %s » ?', 'ar' => 'أي عبارة وردت في الوثيقة «%s»؟'];
        $add(2, 'single', $tri(fn($l) => sprintf($fmt[$l], $docs[$k]['title'][$l])), array_merge([$P($k, $i)], $d), [0],
            $tri(fn($l) => sprintf(['en' => 'It is one of the points of “%s”.', 'fr' => 'C’est l’un des points de « %s ».', 'ar' => 'هي إحدى نقاط «%s».'][$l], $docs[$k]['title'][$l])), $tag);
    }
    // ---- L3: which statement is NOT part of this document? (3 per document)
    for ($r = 0; $r < 3; $r++) {
        $own = $pick($k . '|L3own|' . $r, range(0, $n - 1), 3);
        $cands = [];
        foreach ($others($k) as $o) foreach ($docs[$o]['points']['en'] as $j => $x) if (!$samePoint($k, $x)) $cands[] = $o . '#' . $j;
        [$o, $j] = explode('#', $pick($k . '|L3odd|' . $r, $cands, 1)[0]);
        $fmt = ['en' => 'Which statement is NOT part of the document “%s”?', 'fr' => 'Quelle affirmation ne fait PAS partie du document « %s » ?', 'ar' => 'أي عبارة ليست من الوثيقة «%s»؟'];
        $add(3, 'single', $tri(fn($l) => sprintf($fmt[$l], $docs[$k]['title'][$l])),
            array_merge([$P($o, (int)$j)], array_map(fn($i) => $P($k, $i), $own)), [0],
            $tri(fn($l) => sprintf(['en' => 'The other three statements are points of “%s”; this one belongs to another document.', 'fr' => 'Les trois autres affirmations sont des points de « %s » ; celle-ci appartient à un autre document.', 'ar' => 'العبارات الثلاث الأخرى من نقاط «%s» وهذه تعود لوثيقة أخرى.'][$l], $docs[$k]['title'][$l])), $tag);
    }
    // ---- L4: select all the statements that belong to this document (multiple answers: 2 or 3 right, 2 wrong)
    for ($r = 0; $r < 3; $r++) {
        $nr = $r === 1 ? 3 : 2;
        $own = $pick($k . '|L4own|' . $r, range(0, $n - 1), $nr);
        $cands = [];
        foreach ($others($k) as $o) foreach ($docs[$o]['points']['en'] as $j => $x) if (!$samePoint($k, $x)) $cands[] = $o . '#' . $j;
        $odd = []; $seenEn = [];
        foreach ($pick($k . '|L4odd|' . $r, $cands, 10) as $c) {
            [$o, $j] = explode('#', $c); $x = $docs[$o]['points']['en'][(int)$j];
            if (in_array($x, $seenEn, true)) continue;
            $seenEn[] = $x; $odd[] = $P($o, (int)$j);
            if (count($odd) === 2) break;
        }
        $fmt = ['en' => 'Select ALL the statements that belong to the document “%s”.', 'fr' => 'Sélectionnez TOUTES les affirmations qui font partie du document « %s ».', 'ar' => 'اختر كل العبارات التي تنتمي إلى الوثيقة «%s».'];
        $ch = array_merge(array_map(fn($i) => $P($k, $i), $own), $odd);
        $add(4, 'multiple', $tri(fn($l) => sprintf($fmt[$l], $docs[$k]['title'][$l])), $ch, range(0, $nr - 1),
            $tri(fn($l) => sprintf(['en' => 'Only the statements written in “%s” are right.', 'fr' => 'Seules les affirmations écrites dans « %s » sont justes.', 'ar' => 'العبارات الصحيحة هي التي وردت في «%s» فقط.'][$l], $docs[$k]['title'][$l])), $tag);
    }
}

$bad = [];
foreach ($out as $q) if ($e = Qcm::validate($q)) $bad[] = $q['id'] . ': ' . implode(', ', $e);
echo count($docs) . " public documents, " . count($out) . " questions (L1 {$seq[1]}, L2 {$seq[2]}, L3 {$seq[3]}, L4 {$seq[4]})\n";
if ($bad) { echo "INVALID:\n" . implode("\n", array_slice($bad, 0, 10)) . "\n"; exit(1); }
if (in_array('--check', $argv, true)) exit(0);
$lines = array_map(fn($q) => json_encode($q, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $out);
$txt = "{\n\"schema\": 1,\n\"service\": " . json_encode(Qcm::DOCS) . ",\n\"speciality\": \"\",\n\"questions\": [\n" . implode(",\n", $lines) . "\n]\n}\n";
file_put_contents(Qcm::dir() . '/' . Qcm::DOCS . '.json', $txt, LOCK_EX);
echo "written data/qcm/" . Qcm::DOCS . ".json\n";
