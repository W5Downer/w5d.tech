<?php
declare(strict_types=1);
/**
 * Validate (and optionally merge) a question batch with the same rules as the portal importer.
 *
 *   php bin/qcm-validate.php batch.json                 validate only, exit 1 on any error
 *   php bin/qcm-validate.php batch.json --merge         validate, then merge into data/qcm/<service>.json (all-or-nothing)
 *   php bin/qcm-validate.php batch.json --service=slug  force the service (default: "service" key of the file, or id prefix)
 *
 * Extra checks beyond Qcm::validate: id prefix = service, id level = level, no duplicate id, no duplicate English stem
 * (inside the file and against the stored bank), right answers not clustered on one letter, no literal number that is a config token.
 */
require __DIR__ . '/_boot.php';

use W5D\Qcm;

$file = $argv[1] ?? ''; $merge = in_array('--merge', $argv, true); $svc = '';
foreach ($argv as $a) if (str_starts_with($a, '--service=')) $svc = substr($a, 10);
if (!is_file($file)) { fwrite(STDERR, "usage: php bin/qcm-validate.php batch.json [--merge] [--service=slug]\n"); exit(2); }
$j = json_decode((string)file_get_contents($file), true);
$list = is_array($j) && isset($j['questions']) ? $j['questions'] : (is_array($j) && array_is_list($j) ? $j : null);
if (!$list) { fwrite(STDERR, "not a question list\n"); exit(2); }
if ($svc === '') $svc = (string)($j['service'] ?? '');
if ($svc === '' && isset($list[0]['id'])) $svc = (string)preg_replace('/\.L\d\..*$/', '', (string)$list[0]['id']);
if (!Qcm::validSlug($svc)) { fwrite(STDERR, "unknown service '$svc'\n"); exit(2); }

$errs = []; $seen = []; $stems = []; $letters = [];
foreach (Qcm::bank($svc) as $b) $stems[mb_strtolower(trim((string)($b['q']['en'] ?? '')))] = $b['id'];
foreach ($list as $i => $q) {
    $id = (string)($q['id'] ?? ('#' . ($i + 1)));
    $q['active'] = array_key_exists('active', $q) ? (bool)$q['active'] : true;
    $list[$i] = $q;
    $e = Qcm::validate($q);
    if (!str_starts_with($id, $svc . '.L')) $e[] = 'id must start with ' . $svc . '.L';
    elseif (preg_match('/\.L(\d)\./', $id, $m) && (int)$m[1] !== (int)($q['level'] ?? 0)) $e[] = 'id level and level differ';
    if (isset($seen[$id])) $e[] = 'duplicate id in the file';
    $seen[$id] = 1;
    $stem = mb_strtolower(trim((string)($q['q']['en'] ?? '')));
    if ($stem !== '' && isset($stems[$stem]) && $stems[$stem] !== $id) $e[] = 'same English question as ' . $stems[$stem];
    $stems[$stem] = $id;
    $blob = json_encode([$q['q'] ?? '', $q['choices'] ?? '', $q['explain'] ?? ''], JSON_UNESCAPED_UNICODE);
    if (preg_match('/\b(19|20)\d{2}\b/', (string)$blob)) $e[] = 'contains a year: use a token or remove it';
    if (preg_match('/\b(guaranteed|salary|job offer|you will be hired)\b/i', (string)$blob)) $e[] = 'promise wording (job/income/guarantee)';
    if (empty($q['explain']) || !is_array($q['explain'])) $e[] = 'explain (en, fr, ar) is required';
    foreach ((array)($q['answer'] ?? []) as $a) $letters[$a] = ($letters[$a] ?? 0) + 1;
    if ($e) $errs[] = $id . ': ' . implode('; ', array_slice($e, 0, 3));
}
$n = count($list);
if ($n >= 20) { $mx = max($letters ?: [0]); if ($mx / max(1, array_sum($letters)) > 0.5) $errs[] = 'batch: more than half of the right answers sit on one letter'; }
if ($errs) { echo count($errs), " problem(s) in $n question(s):\n  ", implode("\n  ", array_slice($errs, 0, 40)), "\n"; exit(1); }
echo "OK: $n question(s) valid for $svc\n";
if (!$merge) exit(0);
$bank = Qcm::bank($svc); $pos = []; foreach ($bank as $k => $x) $pos[$x['id']] = $k; $add = 0; $upd = 0;
foreach ($list as $x) { if (isset($pos[$x['id']])) { $bank[$pos[$x['id']]] = $x; $upd++; } else { $bank[] = $x; $pos[$x['id']] = count($bank) - 1; $add++; } }
usort($bank, fn($a, $b) => strnatcmp($a['id'], $b['id']));
Qcm::save($svc, $bank);
echo "merged into data/qcm/$svc.json: +$add added, ~$upd updated, total ", count($bank), "\n";
