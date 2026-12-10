<?php
declare(strict_types=1);

namespace W5D;

/**
 * SQLite -> MySQL/TiDB translation. The application and db/migrations/*.sql are written in SQLite SQL (the default engine);
 * when the active engine is MySQL (TiDB Cloud or any MySQL server) every query and every migration passes through here.
 *
 *  - query():      the handful of SQLite-only constructs the code uses at run time (date('now'), INSERT OR IGNORE, ON CONFLICT, excluded.x).
 *  - split()/translate(): schema files. TEXT becomes VARCHAR(191) when it is indexed, VARCHAR(n) when it has a default, DATETIME when it defaults to
 *    CURRENT_TIMESTAMP, LONGTEXT otherwise; INTEGER PRIMARY KEY AUTOINCREMENT becomes BIGINT AUTO_INCREMENT; partial indexes lose their WHERE
 *    (MySQL unique indexes already allow several NULLs); append-only triggers become SIGNAL triggers (TiDB has no triggers: they are skipped there).
 */
final class Dialect
{
    /** Tables whose rows may never be updated or deleted (append-only by trigger on engines that have triggers). */
    public const APPEND_ONLY = ['funding_records', 'ads_rejection_log'];
    /** Tables the portal itself writes to while it copies and switches (the audit trail): a difference of a few rows there is expected, not a failed copy. */
    /** Definitions of the columns that a migration renames (table.old => MySQL definition), for engines without RENAME COLUMN. */
    const RENAMED_COLUMNS = ['contributor_orders.investor_id' => 'BIGINT NOT NULL', 'contributor_subscriptions.investor_id' => 'BIGINT NOT NULL', 'payments.investor_id' => 'BIGINT NULL'];
    const LIVE_LOG = ['audit_log', 'settings_audit', 'variable_audit', 'analytics_daily'];

    /* ================================================================ run-time queries */

    /** @return array{0:string,1:array} */
    public static function query(string $sql, array $p = []): array
    {
        if (!preg_match('/datetime\s*\(|\bdate\s*\(\s*\'now|INSERT\s+OR\s|ON\s+CONFLICT|\bexcluded\./i', $sql)) return [$sql, $p];
        $orig = $sql;
        // datetime('now', ?) : the bound value "-7 days" becomes the integer -7
        if (preg_match_all("/datetime\(\s*'now'\s*,\s*\?\s*\)/i", $orig, $mm, PREG_OFFSET_CAPTURE)) {
            foreach ($mm[0] as [$txt, $off]) {
                $i = substr_count(substr($orig, 0, (int)$off), '?');
                if (isset($p[$i]) && preg_match('/^\s*([+-]?\d+)\s*days?\s*$/i', (string)$p[$i], $d)) $p[$i] = (int)$d[1];
            }
        }
        $dt = "'%Y-%m-%d %H:%i:%s'";
        $sql = preg_replace("/datetime\(\s*'now'\s*,\s*\?\s*\)/i", "DATE_FORMAT(DATE_ADD(UTC_TIMESTAMP(), INTERVAL ? DAY), $dt)", $sql);
        $sql = preg_replace("/datetime\(\s*'now'\s*\)/i", "DATE_FORMAT(UTC_TIMESTAMP(), $dt)", $sql);
        $sql = preg_replace("/date\(\s*'now'\s*,\s*'start of month'\s*\)/i", "DATE_FORMAT(UTC_TIMESTAMP(), '%Y-%m-01')", $sql);
        $sql = preg_replace("/date\(\s*'now'\s*,\s*'([+-]?\d+)\s*days?'\s*\)/i", "DATE_FORMAT(DATE_ADD(UTC_TIMESTAMP(), INTERVAL $1 DAY), '%Y-%m-%d')", $sql);
        $sql = preg_replace("/date\(\s*'now'\s*\)/i", "DATE_FORMAT(UTC_TIMESTAMP(), '%Y-%m-%d')", $sql);
        $sql = preg_replace('/\bINSERT\s+OR\s+IGNORE\s+INTO\b/i', 'INSERT IGNORE INTO', $sql);
        $sql = preg_replace('/\bINSERT\s+OR\s+REPLACE\s+INTO\b/i', 'REPLACE INTO', $sql);
        $sql = preg_replace('/ON\s+CONFLICT\s*\([^)]*\)\s*DO\s+UPDATE\s+SET/i', 'ON DUPLICATE KEY UPDATE', $sql);
        $sql = preg_replace('/\bexcluded\.(\w+)/i', 'VALUES($1)', $sql);
        return [$sql, $p];
    }

    /* ================================================================ schema files */

    /** Split a SQLite script into statements (quotes, -- comments and CREATE TRIGGER ... END are understood). */
    public static function split(string $sql): array
    {
        $out = []; $cur = ''; $n = strlen($sql); $q = false;
        for ($i = 0; $i < $n; $i++) {
            $c = $sql[$i];
            if ($q) {
                $cur .= $c;
                if ($c === "'") { if (($sql[$i + 1] ?? '') === "'") { $cur .= "'"; $i++; } else $q = false; }
                continue;
            }
            if ($c === "'") { $q = true; $cur .= $c; continue; }
            if ($c === '-' && ($sql[$i + 1] ?? '') === '-') { while ($i < $n && $sql[$i] !== "\n") $i++; $cur .= "\n"; continue; }
            if ($c === ';') {
                $t = trim($cur);
                if (preg_match('/^CREATE\s+TRIGGER/i', $t) && !preg_match('/\bEND\s*$/i', $t)) { $cur .= $c; continue; }
                if ($t !== '') $out[] = $t;
                $cur = '';
                continue;
            }
            $cur .= $c;
        }
        if (trim($cur) !== '') $out[] = trim($cur);
        return $out;
    }

    /** Split on commas that are not inside parentheses or quotes. */
    private static function topSplit(string $s): array
    {
        $out = []; $cur = ''; $d = 0; $q = false;
        for ($i = 0, $n = strlen($s); $i < $n; $i++) {
            $c = $s[$i];
            if ($q) { $cur .= $c; if ($c === "'") { if (($s[$i + 1] ?? '') === "'") { $cur .= "'"; $i++; } else $q = false; } continue; }
            if ($c === "'") { $q = true; $cur .= $c; continue; }
            if ($c === '(') $d++;
            if ($c === ')') $d--;
            if ($c === ',' && $d === 0) { $out[] = trim($cur); $cur = ''; continue; }
            $cur .= $c;
        }
        if (trim($cur) !== '') $out[] = trim($cur);
        return $out;
    }

    /** @return array<string,true> "table.column" => true for every column that sits in a key or an index */
    public static function indexed(array $statements): array
    {
        $set = [];
        foreach ($statements as $st) {
            if (preg_match('/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(\w+)\s*\((.*)\)\s*$/is', $st, $m)) {
                foreach (self::topSplit($m[2]) as $part) {
                    if (preg_match('/^(?:UNIQUE|PRIMARY\s+KEY)\s*\(([^)]*)\)/i', $part, $k)) {
                        foreach (explode(',', $k[1]) as $c) $set[$m[1] . '.' . trim($c)] = true;
                    } elseif (preg_match('/^(\w+)\s+\w+(.*)$/is', $part, $c) && preg_match('/\b(UNIQUE|PRIMARY\s+KEY)\b/i', $c[2])) {
                        $set[$m[1] . '.' . $c[1]] = true;
                    }
                }
            } elseif (preg_match('/^CREATE\s+(?:UNIQUE\s+)?INDEX\s+\w+\s+ON\s+(\w+)\s*\(([^)]*)\)/i', $st, $m)) {
                foreach (explode(',', $m[2]) as $c) $set[$m[1] . '.' . trim(preg_replace('/\s+(ASC|DESC)$/i', '', trim($c)))] = true;
            }
        }
        return $set;
    }

    private static function colType(string $table, string $col, string $type, string $rest, array $idx): array
    {
        $type = strtoupper($type);
        if ($type === 'INTEGER') {
            if (preg_match('/^\s*PRIMARY\s+KEY\s+AUTOINCREMENT/i', $rest)) return ['BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY', preg_replace('/^\s*PRIMARY\s+KEY\s+AUTOINCREMENT/i', '', $rest)];
            return ['BIGINT', $rest];
        }
        if ($type === 'REAL') return ['DOUBLE', $rest];
        $hasDefault = (bool)preg_match('/\bDEFAULT\b/i', $rest);
        if (preg_match('/\bDEFAULT\s+CURRENT_TIMESTAMP\b/i', $rest)) return ['DATETIME', $rest];
        if (isset($idx[$table . '.' . $col]) || preg_match('/\b(UNIQUE|PRIMARY\s+KEY)\b/i', $rest)) return ['VARCHAR(191)', $rest];
        if ($hasDefault) {
            $n = 255;
            if (preg_match('/^answers/i', $col)) $n = 8000;
            elseif (preg_match('/^(body|text|desc|pitch|reason|payload|json|data|meta)/i', $col)) $n = 2000;
            elseif (preg_match('/^(note|detail|message)/i', $col)) $n = 1000;
            return ['VARCHAR(' . $n . ')', $rest];
        }
        return ['LONGTEXT', $rest];
    }

    /**
     * Translate ONE SQLite statement into MySQL statements.
     * @param array<string,true> $idx result of indexed() over the whole migration set
     * @return list<string>
     */
    public static function translate(string $st, array $idx, bool $triggers = true): array
    {
        $tail = ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin';
        if (preg_match('/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(\w+)\s*\((.*)\)\s*$/is', $st, $m)) {
            $parts = [];
            foreach (self::topSplit($m[2]) as $part) {
                if (preg_match('/^(\w+)\s+(INTEGER|TEXT|REAL)\b(.*)$/is', $part, $c)) {
                    [$t, $rest] = self::colType($m[1], $c[1], $c[2], $c[3], $idx);
                    $parts[] = trim($c[1] . ' ' . $t . ' ' . trim($rest));
                } else {
                    $parts[] = $part;
                }
            }
            return ['CREATE TABLE IF NOT EXISTS ' . $m[1] . " (\n  " . implode(",\n  ", $parts) . "\n)" . $tail];
        }
        if (preg_match('/^ALTER\s+TABLE\s+(\w+)\s+RENAME\s+TO\s+(\w+)$/i', $st, $m)) return ['RENAME TABLE ' . $m[1] . ' TO ' . $m[2]];
        if (preg_match('/^ALTER\s+TABLE\s+(\w+)\s+RENAME\s+COLUMN\s+(\w+)\s+TO\s+(\w+)$/i', $st, $m)) {
            // TiDB does not know RENAME COLUMN; CHANGE COLUMN needs the full definition, so the renamed columns are listed here
            $def = self::RENAMED_COLUMNS[$m[1] . '.' . $m[2]] ?? 'BIGINT';
            return ['ALTER TABLE ' . $m[1] . ' CHANGE COLUMN ' . $m[2] . ' ' . $m[3] . ' ' . $def];
        }
        if (preg_match('/^ALTER\s+TABLE\s+(\w+)\s+ADD\s+COLUMN\s+(\w+)\s+(INTEGER|TEXT|REAL)\b(.*)$/is', $st, $m)) {
            [$t, $rest] = self::colType($m[1], $m[2], $m[3], $m[4], $idx);
            return ['ALTER TABLE ' . $m[1] . ' ADD COLUMN ' . $m[2] . ' ' . $t . ' ' . trim($rest)];
        }
        if (preg_match('/^(CREATE\s+(?:UNIQUE\s+)?INDEX\s+\w+\s+ON\s+\w+\s*\([^)]*\))\s*(?:WHERE\s+.*)?$/is', $st, $m)) return [$m[1]];
        if (preg_match('/^CREATE\s+TRIGGER\s+(\w+)\s+(BEFORE|AFTER)\s+(UPDATE|DELETE|INSERT)\s+ON\s+(\w+)\s*(?:WHEN\s+(.*?))?\s*BEGIN\s+SELECT\s+RAISE\s*\(\s*ABORT\s*,\s*\'((?:[^\']|\'\')*)\'\s*\)\s*;\s*END$/is', $st, $m)) {
            if (!$triggers) return [];
            $msg = $m[6];
            $head = 'CREATE TRIGGER ' . $m[1] . ' ' . $m[2] . ' ' . $m[3] . ' ON ' . $m[4] . ' FOR EACH ROW ';
            $signal = "SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = '" . $msg . "'";
            if (trim($m[5]) === '') return ['DROP TRIGGER IF EXISTS ' . $m[1], $head . $signal];
            $cond = preg_replace('/(OLD\.\w+)\s+IS\s+NOT\s+(NEW\.\w+)/i', 'NOT ($1 <=> $2)', trim($m[5]));
            return ['DROP TRIGGER IF EXISTS ' . $m[1], $head . 'BEGIN IF ' . $cond . ' THEN ' . $signal . '; END IF; END'];
        }
        // INSERT / UPDATE / DELETE seeds: only the run-time constructs differ
        return [self::query($st)[0]];
    }

    /**
     * The whole migration set, translated. @return array<string,list<string>> file name => MySQL statements (in order)
     */
    public static function plan(array $files, bool $triggers = true): array
    {
        $by = []; $all = [];
        foreach ($files as $f) { $by[basename($f)] = self::split((string)file_get_contents($f)); $all = array_merge($all, $by[basename($f)]); }
        $idx = self::indexed($all);
        $out = [];
        foreach ($by as $name => $sts) {
            $out[$name] = [];
            foreach ($sts as $s) foreach (self::translate($s, $idx, $triggers) as $x) $out[$name][] = $x;
        }
        return $out;
    }

    /** Error codes that mean "already done" when a migration is replayed after a partial failure. */
    public static function benign(\Throwable $e): bool
    {
        return (bool)preg_match('/\b(1060|1061|1050|1091|1068)\b|Duplicate column|Duplicate key name|already exists/i', $e->getMessage());
    }
}
