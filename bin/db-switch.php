<?php
// php bin/db-switch.php status | use local | use <slot> | test <slot> | sync <slot> [push|pull]
// Works without the web portal, so a bad remote database can always be left again:  php bin/db-switch.php use local
require __DIR__ . '/_boot.php';
use W5D\{DbProfiles, DbSync, DB};

$cmd = $argv[1] ?? 'status'; $arg = $argv[2] ?? ''; $dir = $argv[3] ?? 'push';
$say = fn(string $s) => print($s . "\n");
switch ($cmd) {
    case 'status':
        $a = DbProfiles::active();
        $say('active engine: ' . ($a ? 'mysql profile ' . $a['slot'] . ' (' . $a['name'] . ' @ ' . $a['host'] . ')' : 'local SQLite (' . DB::driver() . ')'));
        foreach (DbProfiles::all() as $s => $p) $say(sprintf('  slot %d  %-20s %s:%d/%s  user %s  tls %s  last test %s', $s, $p['name'], $p['host'], $p['port'], $p['database'], $p['username'], !empty($p['tls']) ? 'on' : 'off', $p['last_test'] ?: '-'));
        break;
    case 'use':
        if ($arg === 'local') { DbProfiles::setActive(null, 'cli', 'cli'); $say('now using the local SQLite file'); break; }
        $slot = (int)$arg; $p = DbProfiles::get($slot);
        if (!$p) { $say('no such slot'); exit(1); }
        $t = DbSync::test(['host' => $p['host'], 'port' => $p['port'], 'database' => $p['database'], 'username' => $p['username'], 'password' => DbProfiles::password($p), 'tls' => !empty($p['tls'])]);
        if (!$t['ok']) { $say('refused: ' . $t['error']); exit(1); }
        DbProfiles::setActive($slot, 'cli', 'cli'); $say("now using slot $slot (" . $t['version'] . ')');
        break;
    case 'test':
        $p = DbProfiles::get((int)$arg); if (!$p) { $say('no such slot'); exit(1); }
        $say(json_encode(DbSync::test(['host' => $p['host'], 'port' => $p['port'], 'database' => $p['database'], 'username' => $p['username'], 'password' => DbProfiles::password($p), 'tls' => !empty($p['tls'])])));
        break;
    case 'sync':
        $p = DbProfiles::get((int)$arg); if (!$p) { $say('no such slot'); exit(1); }
        $my = DB::mysql(['host' => $p['host'], 'port' => $p['port'], 'database' => $p['database'], 'username' => $p['username'], 'password' => DbProfiles::password($p), 'tls' => !empty($p['tls'])]);
        W5D\Migrator::$ran = false; W5D\Migrator::run($my, true);
        $lo = DbSync::sqlite();
        $r = $dir === 'pull' ? DbSync::copy($my, $lo) : DbSync::copy($lo, $my);
        $say(($r['ok'] ? 'OK' : 'PROBLEM') . ": {$r['tables']} tables, {$r['rows']} rows"); foreach ($r['errors'] as $e) $say('  ! ' . $e); foreach ($r['diff'] as $t => $d) $say("  count differs $t: {$d[0]} vs {$d[1]}");
        exit($r['ok'] ? 0 : 1);
    default: $say('usage: status | use local | use <slot> | test <slot> | sync <slot> [push|pull]'); exit(1);
}
