<?php
declare(strict_types=1);

namespace W5D;

/**
 * Owner image library: any uploaded picture (or every picture inside a ZIP) is re-encoded with GD into ONE uniform size
 * and the .webp format. Re-encoding is also the safety net: what is stored is always a fresh WebP made from decoded pixels,
 * never the uploaded bytes, so a polyglot or a script hidden in a "picture" cannot survive.
 *
 * Needs the PHP `gd` extension built with WebP (and `zip` for ZIP files). Both are checked by bin/preflight.php and the
 * System screen; when one is missing the tool says so instead of failing half way.
 */
final class Images
{
    public const DIR = '/htdocs/assets/_base/images/library';
    public const URL = 'images/library/';
    public const EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    public const MAX_BYTES = 10 * 1024 * 1024;      // one picture
    public const MAX_PIXELS = 16_000_000;           // decoded size guard (decompression bombs, memory)
    public const MAX_ZIP_FILES = 200;               // entries read from one ZIP
    public const MAX_ZIP_TOTAL = 150 * 1024 * 1024; // sum of the pictures inside one ZIP
    public const MAX_OUT = 300;                     // pictures produced by one request

    public static function gdOk(): bool { return extension_loaded('gd') && function_exists('imagewebp') && function_exists('imagecreatefromstring'); }
    public static function zipOk(): bool { return class_exists(\ZipArchive::class); }
    public static function dir(): string { return ROOT . self::DIR; }

    /** What the server will accept, for the screen. */
    public static function limits(): array
    {
        $b = static function (string $v): int {
            $n = (int)$v; $u = strtolower(substr(trim($v), -1));
            return match ($u) { 'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n };
        };
        return ['upload' => $b((string)ini_get('upload_max_filesize')), 'post' => $b((string)ini_get('post_max_size')), 'files' => (int)ini_get('max_file_uploads'),
            'picture' => self::MAX_BYTES, 'pixels' => self::MAX_PIXELS, 'zip_files' => self::MAX_ZIP_FILES];
    }

    public static function slug(string $name): string
    {
        $base = pathinfo(basename(str_replace('\\', '/', $name)), PATHINFO_FILENAME);
        $base = strtolower((string)preg_replace('/[^a-zA-Z0-9]+/', '-', (string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $base)));
        $base = trim($base, '-');
        return $base === '' ? 'image' : substr($base, 0, 60);
    }

    public static function validFile(string $f): bool { return (bool)preg_match('/^[a-z0-9][a-z0-9-]{0,63}(?:-\d{1,3})?\.webp$/', $f); }

    /**
     * Decode `$bytes`, fit it to $w x $h and return [webp bytes|null, error|null, source width, source height].
     * $fit: cover (fill the frame, centre-crop) or contain (whole picture, transparent bars).
     * $maxBytes: size budget; the quality is lowered step by step (never below 45) until the picture fits, which is how the
     * 100 MB disk quota is protected without the owner having to tune anything.
     */
    public static function convert(string $bytes, int $w, int $h, string $fit = 'cover', int $quality = 80, ?int $maxBytes = null): array
    {
        if (!self::gdOk()) return [null, tr3('The server has no GD/WebP support.', 'Le serveur n’a pas la prise en charge GD/WebP.', 'الخادم لا يدعم GD/WebP.'), 0, 0];
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) return [null, tr3('Larger than ', 'Plus grand que ', 'أكبر من ') . (self::MAX_BYTES >> 20) . tr3(' MB or empty.', ' Mo ou vide.', ' ميغابايت أو فارغ.'), 0, 0];
        $info = @getimagesizefromstring($bytes);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true)) return [null, tr3('Not a JPEG, PNG, GIF or WebP picture.', 'Ce n’est pas une image JPEG, PNG, GIF ou WebP.', 'ليست صورة JPEG أو PNG أو GIF أو WebP.'), 0, 0];
        [$sw, $sh] = [(int)$info[0], (int)$info[1]];
        if ($sw < 1 || $sh < 1 || $sw * $sh > self::MAX_PIXELS) return [null, 'Too many pixels (' . $sw . 'x' . $sh . '; the limit is ' . number_format(self::MAX_PIXELS / 1e6, 0) . ' megapixels).', $sw, $sh];
        $src = @imagecreatefromstring($bytes);
        if (!$src) return [null, tr3('The picture could not be decoded.', 'L’image n’a pas pu être décodée.', 'تعذر فك ترميز الصورة.'), $sw, $sh];
        // Phones store the rotation in EXIF: honour it so every output is upright.
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data') && function_exists('imagerotate')) {
            try {
                $ex = @exif_read_data('data://image/jpeg;base64,' . base64_encode($bytes));
                $deg = match ((int)($ex['Orientation'] ?? 1)) { 3 => 180, 6 => -90, 8 => 90, default => 0 };
                if ($deg !== 0 && ($rot = @imagerotate($src, $deg, 0))) { $src = $rot; [$sw, $sh] = [imagesx($src), imagesy($src)]; }
            } catch (\Throwable) {}
        }
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false); imagesavealpha($dst, true);
        imagefill($dst, 0, 0, (int)imagecolorallocatealpha($dst, 0, 0, 0, 127));
        if ($fit === 'contain') {
            $s = min($w / $sw, $h / $sh); $dw = max(1, (int)round($sw * $s)); $dh = max(1, (int)round($sh * $s));
            imagecopyresampled($dst, $src, intdiv($w - $dw, 2), intdiv($h - $dh, 2), 0, 0, $dw, $dh, $sw, $sh);
        } else {
            $s = max($w / $sw, $h / $sh); $cw = max(1, (int)round($w / $s)); $ch = max(1, (int)round($h / $s));
            imagecopyresampled($dst, $src, 0, 0, intdiv($sw - $cw, 2), intdiv($sh - $ch, 2), $w, $h, $cw, $ch);
        }
        $q = max(30, min(95, $quality));
        do {
            ob_start(); $ok = imagewebp($dst, null, $q); $out = (string)ob_get_clean();
            if (!$ok || $maxBytes === null || strlen($out) <= $maxBytes || $q <= 45) break;
            $q = max(45, $q - 8);
        } while (true);
        unset($src, $dst);
        return $ok && $out !== '' ? [$out, null, $sw, $sh] : [null, tr3('WebP encoding failed.', 'L’encodage WebP a échoué.', 'فشل ترميز WebP.'), $sw, $sh];
    }

    /** Store WebP bytes under a safe, unique name; returns the file name. */
    public static function save(string $name, string $webp): string
    {
        $dir = self::dir();
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $base = self::slug($name); $f = $base . '.webp'; $i = 2;
        while (is_file($dir . '/' . $f)) $f = $base . '-' . $i++ . '.webp';
        if (file_put_contents($dir . '/' . $f, $webp, LOCK_EX) === false) throw new \RuntimeException('Cannot write to ' . self::DIR);
        @chmod($dir . '/' . $f, 0644);
        \W5D\CloudStore::mirror('library/' . $f, $dir . '/' . $f); // no-op unless R2 is on; never throws
        return $f;
    }

    /** @return list<array{file:string,bytes:int,w:int,h:int,at:int}> newest first */
    public static function library(): array
    {
        $rows = [];
        foreach (glob(self::dir() . '/*.webp') ?: [] as $p) {
            $sz = @getimagesize($p);
            $rows[] = ['file' => basename($p), 'bytes' => (int)filesize($p), 'w' => (int)($sz[0] ?? 0), 'h' => (int)($sz[1] ?? 0), 'at' => (int)filemtime($p)];
        }
        usort($rows, fn($a, $b) => $b['at'] <=> $a['at'] ?: strcmp($a['file'], $b['file']));
        return $rows;
    }

    public static function delete(string $file): bool
    {
        return self::validFile($file) && is_file(self::dir() . '/' . $file) && @unlink(self::dir() . '/' . $file);
    }


    /* ================= replace site pictures by file name ================= */

    public const IMG = '/htdocs/assets/_base/images';
    public const VARIANTS = ['-320', '-360', '-sq'];
    /** Folders whose pictures can be replaced by uploading a file with the same name. Social images are NOT in this list on purpose. */
    public const GROUPS = ['cards' => 'cards', 'team' => 'team'];

    /** Size budget for one picture: about a quarter of a byte per pixel. */
    public static function budget(int $w, int $h): int { return max(8 * 1024, (int)($w * $h * 0.25)); }

    /** Normalise an uploaded name to the stem used on disk: IMG_5.PNG -> img-0005 (card numbers are 4 digits). */
    public static function stem(string $name): string
    {
        $s = self::slug($name);
        if (preg_match('/^img-?(\d{1,4})((?:-320)?)$/', $s, $m)) return 'img-' . str_pad($m[1], 4, '0', STR_PAD_LEFT) . $m[2];
        return $s;
    }

    public static function isSocial(string $stem): bool
    {
        return str_starts_with($stem, 'og-') || is_file(ROOT . self::IMG . '/social/' . $stem . '.jpg');
    }

    /**
     * Which existing site pictures does this stem stand for? Only files that already exist are ever returned, so a file name can
     * never create a new file in cards/ or team/.
     * @return array{group:string,stem:string,files:list<array{path:string,rel:string,w:int,h:int,bytes:int}>}|null
     */
    public static function target(string $stem, bool $withLibrary = false): ?array
    {
        if (!preg_match('/^[a-z0-9][a-z0-9-]{0,63}$/', $stem)) return null;
        $dirs = ['cards' => ROOT . self::IMG . '/cards', 'team' => ROOT . self::IMG . '/team'];
        if ($withLibrary) $dirs['library'] = self::dir();
        foreach ($dirs as $g => $dir) {
            $names = [];
            if (preg_match('/^(.*)(-320|-360|-sq)$/', $stem, $m) && is_file($dir . '/' . $stem . '.webp') && ($g !== 'library')) $names = [$stem];   // an explicit variant
            elseif (is_file($dir . '/' . $stem . '.webp')) {
                if ($g === 'cards' && !preg_match('/^img-\d{4}$/', $stem)) continue;
                $names = [$stem];
                if ($g !== 'library') foreach (self::VARIANTS as $v) if (is_file($dir . '/' . $stem . $v . '.webp')) $names[] = $stem . $v;
            }
            if (!$names) continue;
            $files = [];
            foreach ($names as $n) {
                $p = $dir . '/' . $n . '.webp'; $sz = @getimagesize($p);
                if (!$sz) continue;
                $files[] = ['path' => $p, 'rel' => $g . '/' . $n . '.webp', 'w' => (int)$sz[0], 'h' => (int)$sz[1], 'bytes' => (int)filesize($p)];
            }
            if ($files) return ['group' => $g, 'stem' => $stem, 'files' => $files];
        }
        return null;
    }

    /**
     * Re-encode `$bytes` into every file of the target at that file's own pixel size, under its size budget.
     * @return array{0:?array,1:?string} [['files'=>list<string>,'before'=>int,'after'=>int,'sw'=>int,'sh'=>int], error]
     */
    public static function replace(array $t, string $bytes, int $quality, ?int &$room = null): array
    {
        $out = []; $before = 0; $after = 0; $sw = $sh = 0; $names = [];
        foreach ($t['files'] as $f) {
            [$webp, $err, $sw, $sh] = self::convert($bytes, $f['w'], $f['h'], 'cover', $quality, self::budget($f['w'], $f['h']));
            if ($webp === null) return [null, $err];
            $out[] = [$f, $webp]; $before += $f['bytes']; $after += strlen($webp);
        }
        if ($room !== null && $after - $before > $room) return [null, tr3('Not enough room left on the disk quota for this picture. Use the space tools below, then try again.', 'Plus assez de place dans le quota disque pour cette image. Utilisez les outils d’espace ci-dessous, puis réessayez.', 'لا توجد مساحة كافية في حصة القرص لهذه الصورة. استخدم أدوات المساحة أدناه ثم حاول مرة أخرى.')];
        foreach ($out as [$f, $webp]) {
            $tmp = $f['path'] . '.tmp' . getmypid();
            if (file_put_contents($tmp, $webp, LOCK_EX) === false || !@rename($tmp, $f['path'])) { @unlink($tmp); return [null, tr3('Could not be saved (storage not writable).', 'Enregistrement impossible (stockage non inscriptible).', 'تعذر الحفظ (التخزين غير قابل للكتابة).')]; }
            @chmod($f['path'], 0644); $names[] = $f['rel'];
        }
        if ($room !== null) $room -= ($after - $before);
        clearstatcache();
        return [['files' => $names, 'before' => $before, 'after' => $after, 'sw' => $sw, 'sh' => $sh], null];
    }

    /** index => [key,title,page] for the card pictures registered in data/cards/manifest.json. */
    public static function cardInfo(): array
    {
        static $m = null; if ($m !== null) return $m;
        $m = []; $f = ROOT . '/data/cards/manifest.json';
        $j = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
        foreach (($j['cards'] ?? []) as $key => $c) foreach (($c['images'] ?? []) as $im) $m[(int)($im['index'] ?? 0)] = ['key' => (string)$key, 'title' => (string)($c['title'] ?? ''), 'page' => (string)($c['page'] ?? '')];
        return $m;
    }

    /** One page of a picture group for the screen. @return array{rows:list<array>,total:int,pages:int,page:int,bytes:int} */
    public static function group(string $g, string $q = '', int $page = 1, int $per = 24): array
    {
        $rows = []; $bytes = 0; $q = strtolower(trim($q));
        if ($g === 'social') {   // shown for reference only: these are the share pictures, never replaced from this screen
            foreach (glob(ROOT . self::IMG . '/social/*.jpg') ?: [] as $p) {
                $n = basename($p, '.jpg'); $bytes += (int)filesize($p);
                if ($q !== '' && !str_contains($n, $q)) continue;
                $dim = @getimagesize($p);
                $rows[] = ['file' => $n . '.jpg', 'stem' => $n, 'bytes' => (int)filesize($p), 'w' => (int)($dim[0] ?? 0), 'h' => (int)($dim[1] ?? 0), 'at' => (int)filemtime($p), 'kind' => 'social', 'title' => '', 'page' => '', 'key' => ''];
            }
            usort($rows, fn($a, $b) => strcmp($a['stem'], $b['stem']));
        } elseif ($g === 'library') {
            foreach (self::library() as $r) { $bytes += $r['bytes']; if ($q === '' || str_contains($r['file'], $q)) $rows[] = $r + ['stem' => substr($r['file'], 0, -5), 'kind' => 'library']; }
        } else {
            $dir = ROOT . self::IMG . '/' . ($g === 'team' ? 'team' : 'cards'); $info = $g === 'cards' ? self::cardInfo() : [];
            foreach (glob($dir . '/*.webp') ?: [] as $p) {
                $n = basename($p, '.webp'); $sz = filesize($p); $bytes += (int)$sz;
                if (preg_match('/-(320|360|sq)$/', $n)) continue;                       // variants ride along with their base picture
                $meta = $g === 'cards' && preg_match('/^img-(\d{4})$/', $n, $m) ? ($info[(int)$m[1]] ?? ['title' => '', 'page' => '', 'key' => '']) : ['title' => '', 'page' => '', 'key' => ''];
                if ($q !== '' && !str_contains($n, $q) && !str_contains(strtolower($meta['title'] . ' ' . $meta['page']), $q)) continue;
                $vb = 0; foreach (self::VARIANTS as $v) $vb += (int)@filesize($dir . '/' . $n . $v . '.webp');
                $dim = @getimagesize($p);
                $rows[] = ['file' => $n . '.webp', 'stem' => $n, 'bytes' => (int)$sz + $vb, 'w' => (int)($dim[0] ?? 0), 'h' => (int)($dim[1] ?? 0), 'at' => (int)filemtime($p), 'kind' => $g] + $meta;
            }
            usort($rows, fn($a, $b) => strcmp($a['stem'], $b['stem']));
        }
        $total = count($rows); $pages = max(1, (int)ceil($total / $per)); $page = max(1, min($pages, $page));
        return ['rows' => array_slice($rows, ($page - 1) * $per, $per), 'total' => $total, 'pages' => $pages, 'page' => $page, 'bytes' => $bytes];
    }

    /** Quick counts for the group tabs. */
    public static function counts(): array
    {
        $c = [];
        foreach (['cards' => '/cards', 'team' => '/team', 'social' => '/social'] as $k => $d) {
            $n = 0; $b = 0;
            foreach (glob(ROOT . self::IMG . $d . '/*.{webp,jpg}', GLOB_BRACE) ?: [] as $p) { if ($k !== 'social' && preg_match('/-(320|360|sq)\.webp$/', $p)) continue; $n++; $b += (int)filesize($p); }
            $c[$k] = ['n' => $n, 'bytes' => $b];
        }
        $lib = self::library(); $c['library'] = ['n' => count($lib), 'bytes' => array_sum(array_column($lib, 'bytes'))];
        return $c;
    }

    /**
     * Re-encode the pictures of a group at a lower quality and keep the result only when it is clearly smaller (at least 4 %).
     * @return array{n:int,freed:int,seen:int}
     */
    public static function recompress(string $g, int $quality = 70): array
    {
        if (!self::gdOk() || !in_array($g, ['cards', 'team', 'library'], true)) return ['n' => 0, 'freed' => 0, 'seen' => 0];
        $dir = $g === 'library' ? self::dir() : ROOT . self::IMG . '/' . $g; $n = 0; $freed = 0; $seen = 0;
        foreach (glob($dir . '/*.webp') ?: [] as $p) {
            $seen++; $old = (int)filesize($p);
            $raw = @file_get_contents($p); $sz = @getimagesize($p);
            if ($raw === false || !$sz) continue;
            [$webp] = self::convert($raw, (int)$sz[0], (int)$sz[1], 'cover', max(45, min(90, $quality)));
            if ($webp !== null && strlen($webp) <= $old * 0.96) {
                $tmp = $p . '.tmp' . getmypid();
                if (file_put_contents($tmp, $webp, LOCK_EX) !== false && @rename($tmp, $p)) { $n++; $freed += $old - strlen($webp); } else @unlink($tmp);
            }
        }
        clearstatcache();
        return ['n' => $n, 'freed' => $freed, 'seen' => $seen];
    }

    /**
     * Pictures inside a ZIP, read straight into memory (nothing is extracted to disk, so path tricks such as ../ cannot matter).
     * @return array{0:list<array{name:string,bytes:string}>,1:list<array{name:string,error:string}>} [pictures, skipped]
     */
    public static function zipPictures(string $path): array
    {
        $pics = []; $skip = [];
        if (!self::zipOk()) return [[], [['name' => basename($path), 'error' => tr3('The server has no ZIP support.', 'Le serveur ne prend pas en charge ZIP.', 'الخادم لا يدعم ZIP.')]]];
        $z = new \ZipArchive();
        if ($z->open($path, \ZipArchive::RDONLY) !== true) return [[], [['name' => 'ZIP', 'error' => tr3('Not a readable ZIP file.', 'Fichier ZIP illisible.', 'ملف ZIP غير قابل للقراءة.')]]];
        $total = 0;
        $n = min($z->numFiles, 5000);
        for ($i = 0; $i < $n; $i++) {
            $st = $z->statIndex($i); if (!$st) continue;
            $name = (string)$st['name'];
            if (str_ends_with($name, '/') || str_starts_with($name, '__MACOSX/') || str_starts_with(basename($name), '.')) continue;
            if (!in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), self::EXT, true)) { $skip[] = ['name' => basename($name), 'error' => tr3('Not a picture type we accept (JPEG, PNG, GIF, WebP).', 'Type d’image non accepté (JPEG, PNG, GIF, WebP).', 'نوع صورة غير مقبول (JPEG وPNG وGIF وWebP).')]; continue; }
            if (count($pics) >= self::MAX_ZIP_FILES) { $skip[] = ['name' => basename($name), 'error' => 'Skipped: more than ' . self::MAX_ZIP_FILES . ' pictures in the ZIP.']; continue; }
            if ((int)$st['size'] > self::MAX_BYTES) { $skip[] = ['name' => basename($name), 'error' => tr3('Larger than ', 'Plus grand que ', 'أكبر من ') . (self::MAX_BYTES >> 20) . tr3(' MB.', ' Mo.', ' ميغابايت.')]; continue; }
            if ($total + (int)$st['size'] > self::MAX_ZIP_TOTAL) { $skip[] = ['name' => basename($name), 'error' => 'Skipped: the ZIP holds more than ' . (self::MAX_ZIP_TOTAL >> 20) . ' MB of pictures.']; continue; }
            $fp = $z->getStream($name); if (!$fp) { $skip[] = ['name' => basename($name), 'error' => tr3('Could not be read (encrypted or damaged).', 'Lecture impossible (chiffré ou endommagé).', 'تعذرت القراءة (مشفّر أو تالف).')]; continue; }
            $buf = (string)stream_get_contents($fp, self::MAX_BYTES + 1); fclose($fp);   // never trust the declared size
            if (strlen($buf) > self::MAX_BYTES) { $skip[] = ['name' => basename($name), 'error' => tr3('Larger than ', 'Plus grand que ', 'أكبر من ') . (self::MAX_BYTES >> 20) . tr3(' MB.', ' Mo.', ' ميغابايت.')]; continue; }
            $total += strlen($buf);
            $pics[] = ['name' => basename(str_replace('\\', '/', $name)), 'bytes' => $buf];
        }
        $z->close();
        return [$pics, $skip];
    }
}
