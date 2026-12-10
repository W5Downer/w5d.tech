<?php
declare(strict_types=1);

namespace W5D;

/**
 * Head metadata: language-specific canonical + hreflang cluster, Open Graph, Twitter cards and a typed JSON-LD graph
 * (Organization, WebSite, WebPage subtypes, BreadcrumbList, ItemList, FAQPage, Service, CreativeWork, Offer).
 *
 * Language URLs: every public page exists at /en/..., /fr/... and /ar/... (the unprefixed URL still answers by cookie/Accept-Language and
 * canonicalises to the visitor's language URL). hreflang x-default points at the English URL.
 */
final class Seo
{
    /** Set by controllers (Pages::render) so the layout can describe the page. */
    private static array $page = [];
    public static function page(array $p): void { self::$page = $p; }

    public static function orgName(): string { return (string)Env::get('SEO_ORG_NAME', 'W5D TECH'); }

    private static function plain(string $s): string { return trim(preg_replace('/\s+/u', ' ', strip_tags(str_replace(['**', '`'], '', $s)))); }

    /** Absolute URL of a canonical path in one language. */
    public static function langUrl(string $path, string $l): string
    {
        $path = '/' . ltrim($path, '/');
        return Env::baseUrl() . url('/' . $l . $path);
    }

    /** @return array<string,string> hreflang => absolute URL (en, fr, ar, x-default) */
    public static function alternates(string $path): array
    {
        $o = [];
        foreach (Lang::SUPPORTED as $l) $o[$l] = self::langUrl($path, $l);
        $o['x-default'] = $o['en'];
        return $o;
    }

    /** Last-modified timestamp of a canonical path (content file or record), or null. */
    public static function modified(string $path): ?int
    {
        static $map = null;
        if ($map === null) { try { $map = array_map(fn($m) => (int)$m['mod'], \W5D\Controllers\Docs::sitemapUrls()); } catch (\Throwable) { $map = []; } }
        return $map[$path] ?? null;
    }

    /** Breadcrumb trail [[label, path], ...] derived from the canonical path. */
    public static function crumbs(string $path): array
    {
        $labels = ['macro-works' => __('nav.macro'), 'services' => __('nav.services'), 'projects' => __('nav.projects'), 'contribute' => __('nav.contribute'), 'pricing' => __('nav.pricing'),
            'careers' => __('nav.careers'), 'join' => __('nav.join'), 'trust' => __('nav.trust'), 'countries' => __('nav.company'), 'tn' => __('nav.tunisia'), 'for' => __('nav.audiences'), 'account' => __('acct.account'),
            'businesses-group' => 'Businesses.group', 'ecosystem' => tr3('Ecosystem', 'Écosystème', 'المنظومة')];
        $coll = ['macro-works' => ['macros', 'name'], 'services' => ['services', 'title'], 'projects' => ['projects', 'name']];
        $out = [[__('nav.home'), '/']];
        $acc = '';
        $segs = array_values(array_filter(explode('/', trim($path, '/'))));
        foreach ($segs as $i => $s) {
            $acc .= '/' . $s;
            $last = $i === count($segs) - 1;
            $label = $labels[$s] ?? null;
            if ($i === 1 && isset($coll[$segs[0]]) && ($rec = Content::get($coll[$segs[0]][0], $s))) $label = t($rec[$coll[$segs[0]][1]] ?? '');
            elseif ($label === null || ($last && !isset($labels[$s]))) $label = self::$page['title_short'] ?? ucfirst(str_replace('-', ' ', $s));
            $out[] = [self::plain((string)$label), $acc . '/'];
        }
        return $out;
    }

    /** schema.org page type for a path. */
    private static function pageType(string $path): string
    {
        if (!empty(self::$page['ld_type'])) return (string)self::$page['ld_type'];
        if (in_array($path, ['/macro-works/', '/services/', '/projects/', '/sitemap/', '/ecosystem/', '/businesses-group/', '/for/'], true) || preg_match('#^/macro-works/[^/]+/$#', $path)) return 'CollectionPage';
        return match ($path) { '/about/' => 'AboutPage', '/contact/' => 'ContactPage', '/faq/' => 'FAQPage', '/certification/verify/' => 'CheckoutPage', default => 'WebPage' };
    }

    /** ItemList of records for collection pages. */
    private static function itemList(string $id, array $items): array
    {
        $n = 0; $els = [];
        foreach ($items as [$name, $url]) $els[] = ['@type' => 'ListItem', 'position' => ++$n, 'name' => self::plain($name), 'url' => $url];
        return ['@type' => 'ItemList', '@id' => $id, 'numberOfItems' => $n, 'itemListElement' => $els];
    }

    public static function graph(string $path, string $title, string $desc, string $robots, string $image): array
    {
        $base = Env::baseUrl();
        $l = lang();
        $url = self::langUrl($path, $l);
        $langs = Lang::SUPPORTED;
        $org = ['@type' => 'Organization', '@id' => $base . '/#org', 'name' => self::orgName(), 'url' => $base . '/', 'description' => self::plain(t(__('brand.tagline'))),
            'logo' => ['@type' => 'ImageObject', 'url' => abs_url('assets/_base/images/icon-512.png'), 'width' => 512, 'height' => 512],
            'image' => $image, 'email' => (string)Env::get('SEO_ORG_EMAIL', 'owner@w5d.tech'), 'areaServed' => 'TN', 'knowsLanguage' => $langs,
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'TN'],
            'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'customer support', 'email' => (string)Env::get('SEO_ORG_EMAIL', 'owner@w5d.tech'), 'availableLanguage' => $langs, 'url' => self::langUrl('/contact/', $l)]]];
        if ($s = array_values(Social::profiles())) $org['sameAs'] = $s;
        $g = [$org, ['@type' => 'WebSite', '@id' => $base . '/#site', 'url' => $base . '/', 'name' => 'W5D — World Five Dimensions', 'description' => self::plain(t(__('brand.tagline'))),
            'inLanguage' => $langs, 'publisher' => ['@id' => $base . '/#org']]];

        $mod = self::modified($path);
        $modIso = $mod ? gmdate('Y-m-d', min($mod, time())) : (string)Variables::get('dates.as_of');
        $page = ['@type' => self::pageType($path), '@id' => $url . '#page', 'url' => $url, 'name' => $title, 'description' => $desc, 'inLanguage' => $l,
            'isPartOf' => ['@id' => $base . '/#site'], 'about' => ['@id' => $base . '/#org'], 'publisher' => ['@id' => $base . '/#org'],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image], 'dateModified' => $modIso,
            'potentialAction' => [['@type' => 'ReadAction', 'target' => [$url]]]];
        $hasList = false;

        $crumbs = self::crumbs($path);
        if (count($crumbs) > 1) {
            $g[] = ['@type' => 'BreadcrumbList', '@id' => $url . '#crumbs', 'itemListElement' => array_map(fn($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => self::langUrl($c[1], $l)], $crumbs, array_keys($crumbs))];
            $page['breadcrumb'] = ['@id' => $url . '#crumbs'];
        }

        // FAQPage from any faq blocks on the page
        $qa = [];
        foreach (self::$page['sections'] ?? [] as $s) {
            if (($s['type'] ?? '') !== 'faq') continue;
            foreach ($s['items'] ?? [] as $it) {
                $q = self::plain(t($it['q'] ?? '')); $a = self::plain(t($it['a'] ?? ''));
                if ($q !== '' && $a !== '') $qa[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
            }
        }
        if ($qa) { $g[] = ['@type' => 'FAQPage', '@id' => $url . '#faq', 'inLanguage' => $l, 'mainEntity' => $qa]; $page['hasPart'] = [['@id' => $url . '#faq']]; }

        // Collections: ItemList of what the page lists
        $listFor = null;
        if ($path === '/macro-works/') $listFor = array_map(fn($m) => [t($m['name']), self::langUrl('/macro-works/' . $m['slug'] . '/', $l)], array_values(Content::all('macros')));
        elseif ($path === '/projects/') $listFor = array_map(fn($p) => [t($p['name']), self::langUrl('/projects/' . $p['slug'] . '/', $l)], array_values(Content::all('projects')));
        elseif ($path === '/services/') $listFor = array_map(fn($s) => [t($s['title']), self::langUrl('/services/' . $s['slug'] . '/', $l)], array_values(Content::all('services')));
        elseif (preg_match('#^/macro-works/([^/]+)/$#', $path, $m)) $listFor = array_map(fn($s) => [t($s['title']), self::langUrl('/services/' . $s['slug'] . '/', $l)], array_values(Content::servicesOf($m[1])));
        if ($listFor) { $g[] = self::itemList($url . '#list', $listFor); $page['mainEntity'] = ['@id' => $url . '#list']; $hasList = true; }

        // Offer: the published daily price of one part (only where the price is the page subject)
        if (in_array($path, ['/contribute/', '/pricing/', '/checkout/', '/subscription/'], true)) {
            $g[] = ['@type' => 'Product', '@id' => $base . '/#part', 'name' => 'W5D part', 'description' => 'One part of W5D: a contribution to a certified path, not a job. No return is promised.', 'brand' => ['@id' => $base . '/#org'],
                'offers' => ['@type' => 'Offer', 'price' => number_format((float)Variables::get('price.day'), 2, '.', ''), 'priceCurrency' => (string)Variables::get('money.currency', 'TND'), 'availability' => 'https://schema.org/InStock', 'url' => self::langUrl('/checkout/', $l), 'areaServed' => 'TN']];
        }

        // Service pages
        if (preg_match('#^/services/([^/]+)/$#', $path, $m) && ($svc = Content::get('services', $m[1]))) {
            $macro = Content::get('macros', (string)($svc['macro'] ?? ''));
            $node = ['@type' => 'Service', '@id' => $url . '#service', 'name' => $title, 'description' => $desc, 'provider' => ['@id' => $base . '/#org'], 'areaServed' => ['@type' => 'Country', 'name' => 'Tunisia'], 'inLanguage' => $l,
                'serviceType' => ($svc['tier'] ?? 'core') === 'extension' ? 'Draft extension service (proposal, not offered yet)' : 'Certified weekly work package', 'termsOfService' => self::langUrl('/trust/terms/', $l)];
            if ($macro) $node['category'] = self::plain(t($macro['name']));
            $g[] = $node; $page['mainEntity'] = ['@id' => $url . '#service'];
        }
        // Project pages
        if (preg_match('#^/projects/([^/]+)/$#', $path, $m) && ($prj = Content::get('projects', $m[1]))) {
            $node = ['@type' => 'CreativeWork', '@id' => $url . '#project', 'name' => self::plain(t($prj['name'])), 'description' => self::plain(t($prj['tagline'] ?? '')), 'inLanguage' => $l,
                'creativeWorkStatus' => self::plain(t($prj['status_label'] ?? '')), 'publisher' => ['@id' => $base . '/#org'], 'dateModified' => (string)($prj['status_date'] ?? $modIso)];
            if (!empty($prj['parent']) && Content::get('projects', (string)$prj['parent'])) $node['isPartOf'] = ['@type' => 'CreativeWork', '@id' => self::langUrl('/projects/' . $prj['parent'] . '/', $l) . '#project'];
            if (!empty($prj['site']) && preg_match('#^https://#', (string)$prj['site'])) { $node['sameAs'] = [$prj['site']]; $node['url'] = $prj['site']; }
            $g[] = $node; $page['mainEntity'] = ['@id' => $url . '#project'];
        }

        if (!$hasList && empty($page['mainEntity'])) unset($page['mainEntity']);
        array_splice($g, 2, 0, [$page]);
        return $g;
    }

    public static function jsonLd(array $graph): string
    {
        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
