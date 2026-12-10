<?php
declare(strict_types=1);

namespace W5D;

/**
 * Cloudflare R2 (S3-compatible, free tier) as the home of the media pictures, so the small disk of the host is not used by them.
 *
 * - Settings (account id, bucket, public URL, access keys) live in the audited, encrypted Settings store. Keys are never printed or logged.
 * - sync: uploads the pictures of the chosen groups in small batches (resumable; a manifest in storage/cache remembers what is already there).
 * - free local copies: deletes a local picture ONLY after R2 confirms the same size for that key. restore brings them back.
 * - asset(): a picture that is not on disk is served from the public R2 address (see helpers.php); the page CSP lists that one origin.
 * Social share images are never moved (crawlers and the web manifest need them on the site itself).
 */
final class CloudStore
{
    public const GROUPS = ['cards' => 'Cards (service and project pictures)', 'team' => 'Team photos', 'library' => 'Image library uploads'];
    private const ROOT = '/htdocs/assets/_base/images';
    private const REGION = 'auto';

    private static function manifestFile(): string { return ROOT . '/storage/cache/cloud-manifest.json'; }
    private static function histFile(): string { return ROOT . '/storage/cache/cloud-history.json'; }

    /* ------------------------------------------------------------------ settings */

    private static function k(string $k): string { return (string)Settings::get('r2.' . $k, ''); }

    public static function configured(): bool
    {
        return preg_match('/^[a-f0-9]{32}$/', self::k('account_id')) && self::k('bucket') !== '' && self::k('access_key_id') !== '' && self::k('secret_access_key') !== '';
    }

    public static function enabled(): bool
    {
        static $e; // one answer per request: this is called for every picture on a page
        return $e ??= (Settings::get('r2.enabled', '0') === '1' && self::configured() && self::publicBase() !== '' && DB::available());
    }

    public static function publicBase(): string { return rtrim(self::k('public_base'), '/'); }
    private static function prefix(): string { $p = trim(self::k('prefix'), '/'); return $p === '' ? '' : $p . '/'; }

    /** The one origin the CSP must allow for pictures (empty when R2 is not serving). */
    public static function origin(): string
    {
        if (!self::enabled()) return '';
        $u = parse_url(self::publicBase());
        return isset($u['scheme'], $u['host']) ? $u['scheme'] . '://' . $u['host'] . (isset($u['port']) ? ':' . $u['port'] : '') : '';
    }

    public static function endpoint(): string
    {
        $o = (string)Env::get('R2_ENDPOINT_OVERRIDE', ''); // tests only; the portal can never point the server at another host
        if ($o !== '' && preg_match('#^https?://[A-Za-z0-9.\-]+(:\d+)?$#', $o)) return $o;
        return 'https://' . self::k('account_id') . '.r2.cloudflarestorage.com';
    }

    /** @return list<string> errors */
    public static function saveSettings(array $in, string $by): array
    {
        $e = [];
        $acc = strtolower(trim((string)($in['account_id'] ?? '')));
        $bucket = trim((string)($in['bucket'] ?? ''));
        $pub = rtrim(trim((string)($in['public_base'] ?? '')), '/');
        $prefix = trim((string)($in['prefix'] ?? ''), "/ \t");
        if (!preg_match('/^[a-f0-9]{32}$/', $acc)) $e[] = 'The account id is the 32-character code shown on the Cloudflare R2 page.';
        if (!preg_match('/^[a-z0-9][a-z0-9\-]{1,61}[a-z0-9]$/', $bucket)) $e[] = 'The bucket name uses lowercase letters, digits and dashes (3 to 63).';
        if ($pub !== '' && !preg_match('#^https://[A-Za-z0-9][A-Za-z0-9.\-]*(:\d+)?(/[A-Za-z0-9._~\-/]*)?$#', $pub)) $e[] = 'The public address must start with https:// (the r2.dev address or your own domain), without spaces.';
        if ($prefix !== '' && !preg_match('#^[A-Za-z0-9._\-/]{1,60}$#', $prefix)) $e[] = 'The folder prefix uses letters, digits, dots, dashes and slashes only.';
        $kid = trim((string)($in['access_key_id'] ?? '')); $sec = trim((string)($in['secret_access_key'] ?? ''));
        if ($kid !== '' && !preg_match('/^[A-Za-z0-9]{16,64}$/', $kid)) $e[] = 'The access key id is a code of letters and digits.';
        if ($sec !== '' && !preg_match('/^[A-Za-z0-9\/+=_\-]{20,128}$/', $sec)) $e[] = 'The secret access key looks wrong.';
        if (!self::configured() && ($kid === '' || $sec === '')) $e[] = 'Enter both keys the first time. They are stored encrypted and never shown again.';
        if (!empty($in['enabled']) && $pub === '' ) $e[] = 'To serve pictures from R2 the public address is required. Turn it on in Cloudflare (R2 > bucket > Settings > Public access).';
        if ($e) return $e;
        Settings::set('r2.account_id', $acc, false, $by);
        Settings::set('r2.bucket', $bucket, false, $by);
        Settings::set('r2.public_base', $pub, false, $by);
        Settings::set('r2.prefix', $prefix, false, $by);
        if ($kid !== '') Settings::set('r2.access_key_id', $kid, true, $by);
        if ($sec !== '') Settings::set('r2.secret_access_key', $sec, true, $by);
        Settings::set('r2.enabled', !empty($in['enabled']) ? '1' : '0', false, $by);
        Settings::reset();
        return [];
    }

    public static function status(): array
    {
        $m = self::manifest();
        return ['configured' => self::configured(), 'enabled' => self::enabled(), 'account_id' => self::k('account_id'), 'bucket' => self::k('bucket'), 'public_base' => self::publicBase(), 'prefix' => rtrim(self::k('prefix'), '/'),
            'has_keys' => Settings::isSet('r2.access_key_id') && Settings::isSet('r2.secret_access_key'), 'uploaded' => count($m['files'] ?? []), 'last_sync' => $m['last_sync'] ?? '', 'free_gb' => 10];
    }

    /* ------------------------------------------------------------------ local files */

    public static function dir(string $group): string { return ROOT . self::ROOT . '/' . $group; }

    /** @return list<array{rel:string,path:string,size:int}> files of a group (rel = group/name.webp) */
    public static function files(?string $group = null): array
    {
        $o = [];
        foreach ($group ? [$group] : array_keys(self::GROUPS) as $g) {
            if (!isset(self::GROUPS[$g])) continue;
            foreach (glob(self::dir($g) . '/*.webp') ?: [] as $p) $o[] = ['rel' => $g . '/' . basename($p), 'path' => $p, 'size' => (int)filesize($p)];
        }
        return $o;
    }

    public static function localSummary(): array
    {
        $m = self::manifest()['files'] ?? []; $o = [];
        foreach (self::GROUPS as $g => $label) {
            $local = self::files($g); $up = 0; $bytes = 0; $remoteOnly = 0;
            foreach ($local as $f) { $bytes += $f['size']; if (isset($m[$f['rel']]) && (int)$m[$f['rel']]['size'] === $f['size']) $up++; }
            foreach ($m as $rel => $x) if (str_starts_with($rel, $g . '/') && !is_file(ROOT . self::ROOT . '/' . $rel)) $remoteOnly++;
            $o[$g] = ['label' => $label, 'local' => count($local), 'bytes' => $bytes, 'uploaded' => $up, 'remote_only' => $remoteOnly];
        }
        return $o;
    }

    private static function manifest(): array
    {
        $j = is_file(self::manifestFile()) ? json_decode((string)@file_get_contents(self::manifestFile()), true) : null;
        return is_array($j) ? $j : ['files' => []];
    }

    private static function saveManifest(array $m): void
    {
        @mkdir(dirname(self::manifestFile()), 0775, true);
        file_put_contents(self::manifestFile(), json_encode($m), LOCK_EX);
    }

    public static function history(): array
    {
        $j = is_file(self::histFile()) ? json_decode((string)@file_get_contents(self::histFile()), true) : null;
        return is_array($j) ? array_slice($j, 0, 8) : [];
    }

    private static function log(string $what): void
    {
        $h = self::history(); array_unshift($h, ['at' => date('Y-m-d H:i:s'), 'what' => $what]);
        @mkdir(dirname(self::histFile()), 0775, true);
        file_put_contents(self::histFile(), json_encode(array_slice($h, 0, 8)), LOCK_EX);
    }

    /** Public address of a picture (group/name.webp), or '' when R2 is not serving it. */
    public static function url(string $rel): string
    {
        if (!self::enabled() || !preg_match('#^(cards|team|library)/[a-z0-9][a-z0-9\-]*\.webp$#', $rel)) return '';
        return self::publicBase() . '/' . self::prefix() . $rel;
    }

    /* ------------------------------------------------------------------ S3 / SigV4 */

    private static function enc(string $key): string { return implode('/', array_map('rawurlencode', explode('/', $key))); }

    /** @return array{0:int,1:string,2:array} status, body, response headers */
    private static function req(string $method, string $key, string $body = '', string $type = ''): array
    {
        $bucket = self::k('bucket'); $ep = self::endpoint(); $host = parse_url($ep, PHP_URL_HOST) . ((($pt = parse_url($ep, PHP_URL_PORT)) ? ':' . $pt : ''));
        $uri = '/' . $bucket . ($key === '' ? '' : '/' . self::enc($key));
        $now = gmdate('Ymd\THis\Z'); $day = substr($now, 0, 8);
        $ph = hash('sha256', $body);
        $h = ['host' => $host, 'x-amz-content-sha256' => $ph, 'x-amz-date' => $now];
        if ($type !== '') $h['content-type'] = $type;
        ksort($h);
        $canon = ''; foreach ($h as $a => $b) $canon .= $a . ':' . trim($b) . "\n";
        $signed = implode(';', array_keys($h));
        $cr = $method . "\n" . $uri . "\n\n" . $canon . "\n" . $signed . "\n" . $ph;
        $scope = $day . '/' . self::REGION . '/s3/aws4_request';
        $sts = "AWS4-HMAC-SHA256\n" . $now . "\n" . $scope . "\n" . hash('sha256', $cr);
        $k = hash_hmac('sha256', 'aws4_request', hash_hmac('sha256', 's3', hash_hmac('sha256', self::REGION, hash_hmac('sha256', $day, 'AWS4' . self::k('secret_access_key'), true), true), true), true);
        $auth = 'AWS4-HMAC-SHA256 Credential=' . self::k('access_key_id') . '/' . $scope . ', SignedHeaders=' . $signed . ', Signature=' . hash_hmac('sha256', $sts, $k);
        $hd = ['Authorization: ' . $auth];
        foreach ($h as $a => $b) if ($a !== 'host') $hd[] = $a . ': ' . $b;
        $rh = [];
        $c = curl_init($ep . $uri);
        curl_setopt_array($c, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => $hd, CURLOPT_TIMEOUT => 25, CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_FOLLOWLOCATION => false, CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$rh) { if (str_contains($line, ':')) { [$a, $b] = explode(':', $line, 2); $rh[strtolower(trim($a))] = trim($b); } return strlen($line); }]);
        if ($method === 'PUT') curl_setopt($c, CURLOPT_POSTFIELDS, $body);
        if ($method === 'HEAD') curl_setopt($c, CURLOPT_NOBODY, true);
        $out = curl_exec($c); $st = (int)curl_getinfo($c, CURLINFO_RESPONSE_CODE); $err = curl_error($c);
        curl_close($c);
        if ($out === false) return [0, $err, []];
        return [$st, (string)$out, $rh];
    }

    private static function why(int $st, string $body): string
    {
        if ($st === 0) return 'could not reach Cloudflare (' . mb_substr($body, 0, 80) . ')';
        if (preg_match('#<Code>([^<]+)</Code>#', $body, $m)) return $m[1] . ' (HTTP ' . $st . ')';
        return 'HTTP ' . $st;
    }

    public static function put(string $rel, string $path): array
    {
        $b = (string)@file_get_contents($path);
        if ($b === '') return [false, 'empty file'];
        [$st, $body] = self::req('PUT', self::prefix() . $rel, $b, 'image/webp');
        return $st >= 200 && $st < 300 ? [true, ''] : [false, self::why($st, $body)];
    }

    public static function head(string $rel): ?int
    {
        [$st, , $h] = self::req('HEAD', self::prefix() . $rel);
        return $st === 200 ? (int)($h['content-length'] ?? -1) : null;
    }

    public static function get(string $rel): ?string
    {
        [$st, $body] = self::req('GET', self::prefix() . $rel);
        return $st === 200 ? $body : null;
    }

    public static function remove(string $rel): bool
    {
        [$st] = self::req('DELETE', self::prefix() . $rel);
        return $st >= 200 && $st < 300 || $st === 404;
    }

    public static function test(): array
    {
        if (!self::configured()) return ['ok' => false, 'error' => 'Save the account id, bucket and both keys first.'];
        $t0 = microtime(true); $key = '_w5d-test/' . bin2hex(random_bytes(4)) . '.txt'; $val = 'w5d ' . date('c');
        [$st, $b] = self::req('PUT', self::prefix() . $key, $val, 'text/plain');
        if ($st < 200 || $st >= 300) return ['ok' => false, 'error' => 'write: ' . self::why($st, $b)];
        [$st, $b] = self::req('GET', self::prefix() . $key);
        if ($st !== 200 || $b !== $val) return ['ok' => false, 'error' => 'read: ' . self::why($st, $b)];
        [$st, $b] = self::req('DELETE', self::prefix() . $key);
        if ($st < 200 || $st >= 300) return ['ok' => false, 'error' => 'delete: ' . self::why($st, $b)];
        return ['ok' => true, 'ms' => (int)round((microtime(true) - $t0) * 1000)];
    }

    /* ------------------------------------------------------------------ sync / free / restore */

    /** Upload the next files that are not on R2 yet. */
    public static function syncBatch(int $n = 25): array
    {
        if (!self::configured()) return ['ok' => false, 'message' => 'Save the R2 settings first.', 'done' => 0, 'left' => 0, 'total' => 0, 'failed' => 0, 'finished' => false];
        $m = self::manifest(); $files = self::files(); $todo = [];
        foreach ($files as $f) if (!isset($m['files'][$f['rel']]) || (int)$m['files'][$f['rel']]['size'] !== $f['size']) $todo[] = $f;
        $done = 0; $fail = 0; $first = '';
        foreach (array_slice($todo, 0, $n) as $f) {
            [$ok, $why] = self::put($f['rel'], $f['path']);
            if ($ok) { $m['files'][$f['rel']] = ['size' => $f['size'], 'at' => date('Y-m-d H:i:s')]; $done++; }
            else { $fail++; $first = $first ?: ($f['rel'] . ': ' . $why); }
        }
        $left = max(0, count($todo) - $done);
        $finished = $left === 0 || ($fail > 0 && $done === 0);
        if ($done || $left === 0) $m['last_sync'] = date('Y-m-d H:i:s');
        self::saveManifest($m);
        if ($finished) self::log('sync: ' . count($m['files']) . ' files on R2' . ($fail ? ', ' . $fail . ' failed' : ''));
        $msg = $fail && !$done ? 'Upload failed: ' . $first : ($left ? "Uploaded $done, $left to go." : 'All pictures are on Cloudflare R2 (' . count($m['files']) . ' files).');
        return ['ok' => !($fail && !$done), 'message' => $msg, 'done' => $done, 'left' => $left, 'total' => count($files), 'failed' => $fail, 'finished' => $finished];
    }

    /** Remove local copies that R2 holds with the same size (checked file by file). */
    public static function freeLocal(string $group, int $max = 150): array
    {
        if (!isset(self::GROUPS[$group])) return ['ok' => false, 'n' => 0, 'freed' => 0, 'message' => 'Choose a group.'];
        if (!self::enabled()) return ['ok' => false, 'n' => 0, 'freed' => 0, 'message' => 'Turn on serving from R2 first (with its public address): a picture is only removed from the disk when the site can show it from R2.'];
        $m = self::manifest(); $n = 0; $freed = 0; $skip = 0; $checked = 0; $left = 0;
        foreach (self::files($group) as $f) {
            if (!isset($m['files'][$f['rel']]) || (int)$m['files'][$f['rel']]['size'] !== $f['size']) { $skip++; continue; }
            if ($checked >= $max) { $left++; continue; }
            $checked++;
            if (self::head($f['rel']) === $f['size'] && @unlink($f['path'])) { $n++; $freed += $f['size']; } else $skip++;
        }
        Disk::forget();
        self::log("freed $n local copies of $group (" . Disk::mb($freed) . ')');
        return ['ok' => true, 'n' => $n, 'freed' => $freed, 'message' => "Removed $n local copies (" . Disk::mb($freed) . ' freed).' . ($left ? " $left more checked on the next press." : '') . ($skip ? " $skip kept (not confirmed on R2: synchronise first)." : '')];
    }

    /** Bring pictures back from R2 to the disk (the reverse of freeing). */
    public static function restoreLocal(string $group, int $max = 60): array
    {
        if (!isset(self::GROUPS[$group])) return ['ok' => false, 'n' => 0, 'message' => 'Choose a group.'];
        $m = self::manifest(); $n = 0; $left = 0; $bad = 0;
        foreach ($m['files'] ?? [] as $rel => $x) {
            if (!str_starts_with($rel, $group . '/') || !preg_match('#^[a-z]+/[a-z0-9][a-z0-9\-]*\.webp$#', $rel)) continue;
            $p = ROOT . self::ROOT . '/' . $rel;
            if (is_file($p)) continue;
            if ($n + $bad >= $max) { $left++; continue; }
            $b = self::get($rel);
            if ($b === null || strlen($b) !== (int)$x['size']) { $bad++; continue; }
            @mkdir(dirname($p), 0775, true); file_put_contents($p, $b, LOCK_EX); @chmod($p, 0644); $n++;
        }
        Disk::forget();
        self::log("restored $n pictures of $group");
        return ['ok' => true, 'n' => $n, 'message' => "Brought back $n pictures." . ($left ? " $left more on the next press." : '') . ($bad ? " $bad could not be read from R2." : '')];
    }

    /** Copy one new picture to R2 right after it is saved on the disk (library uploads). Never throws. */
    public static function mirror(string $rel, string $path): void
    {
        try {
            if (!self::enabled()) return;
            [$ok] = self::put($rel, $path);
            if ($ok) { $m = self::manifest(); $m['files'][$rel] = ['size' => (int)filesize($path), 'at' => date('Y-m-d H:i:s')]; self::saveManifest($m); }
        } catch (\Throwable) {}
    }
}
