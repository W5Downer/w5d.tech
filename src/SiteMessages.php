<?php
declare(strict_types=1);

namespace W5D;

/**
 * Owner/admin-managed notices that used to be one hard-coded sentence repeated on every page and in every e-mail.
 * Each place has its own slot with its own text per language. Without an override the slot falls back to a
 * default built from lang/*.php, so a fresh install reads exactly as before. Overrides live in app_settings
 * (key msg.<slot>.<lang>) and every change is written to settings_audit through Settings::set().
 * Text may use **bold**, *em*, [label](/path) and {{ tokens }} from config/variables.php (see rich()).
 * One line = one item (a bullet or a paragraph, depending on the place).
 */
final class SiteMessages
{
    public const LANGS = ['en', 'fr', 'ar'];
    public const MAX_LINE = 600;
    public const MAX_LINES = 6;

    /**
     * slot => where it shows, and the lang keys that build its default (one line each).
     * `defaults` entries are lang keys (limits.jobs ...) so wording stays in one place until the owner changes it.
     */
    public static function slots(): array
    {
        return [
            'site_footer' => ['icon' => 'scale', 'defaults' => ['limits.jobs', 'limits.design', 'limits.returns'],
                'where' => ['en' => 'Top of the footer on every public page (box “Declared limits”, one line per bullet).', 'fr' => 'Haut du pied de page de chaque page publique (encadré « Limites déclarées », une ligne par puce).', 'ar' => 'أعلى تذييل كل صفحة عامة (مربع «الحدود المعلنة»، سطر لكل نقطة).']],
            'email_footer' => ['icon' => 'mail', 'defaults' => ['smsg.email'],
                'where' => ['en' => 'Grey box at the bottom of every e-mail, above the address line.', 'fr' => 'Encadré gris en bas de chaque e-mail, au-dessus de la ligne d’adresse.', 'ar' => 'مربع رمادي أسفل كل رسالة بريد، فوق سطر العنوان.']],
            'group_footer' => ['icon' => 'users', 'defaults' => ['bg.disclosure'],
                'where' => ['en' => 'Disclosure box on the Businesses.group pages (and wherever the group disclosure block is used).', 'fr' => 'Encadré de déclaration sur les pages Businesses.group (et partout où le bloc de déclaration du groupe est utilisé).', 'ar' => 'مربع الإفصاح في صفحات Businesses.group (وأينما استُخدمت كتلة إفصاح المجموعة).']],
            'checkout_note' => ['icon' => 'credit-card', 'defaults' => ['limits.jobs', 'limits.returns'],
                'where' => ['en' => 'Next to the payment and contribution steps (checkout wizard, payment choice, QCM payment).', 'fr' => 'À côté des étapes de paiement et de contribution (assistant, choix du paiement, paiement QCM).', 'ar' => 'بجانب خطوات الدفع والمساهمة (المعالج، اختيار الدفع، دفع الاختبارات).']],
            'account_note' => ['icon' => 'user', 'defaults' => ['smsg.account'],
                'where' => ['en' => 'Small print at the bottom of the signed-in account pages (panel, plan, invoices, certificates, QCM).', 'fr' => 'Petits caractères en bas des pages du compte connecté (tableau de bord, plan, factures, certificats, QCM).', 'ar' => 'الخط الصغير أسفل صفحات الحساب (اللوحة، الخطة، الفواتير، الشهادات، الاختبارات).']],
            'notice_block' => ['icon' => 'info', 'defaults' => ['limits.jobs', 'limits.design', 'limits.returns'],
                'where' => ['en' => 'The “limits” notice section on content pages, when the page itself does not write its own items.', 'fr' => 'La section d’avis « limites » des pages de contenu, quand la page n’écrit pas ses propres éléments.', 'ar' => 'قسم تنبيه «الحدود» في صفحات المحتوى عندما لا تكتب الصفحة عناصرها بنفسها.']],
            'faq_job' => ['icon' => 'message-square', 'defaults' => ['limits.jobs'],
                'where' => ['en' => 'Answer to “Is this a job?” in the FAQ.', 'fr' => 'Réponse à « Est-ce un emploi ? » dans la FAQ.', 'ar' => 'الجواب عن «هل هذه وظيفة؟» في الأسئلة الشائعة.']],
        ];
    }

    public static function has(string $slot): bool { return isset(self::slots()[$slot]); }

    public static function key(string $slot, string $lang): string { return 'msg.' . $slot . '.' . $lang; }

    /** The built-in wording (no owner override), one line per item. */
    public static function defaults(string $slot, ?string $lang = null): array
    {
        $lang = in_array($lang, self::LANGS, true) ? $lang : Lang::current();
        $out = [];
        foreach (self::slots()[$slot]['defaults'] ?? [] as $k) $out[] = Lang::line($k, $lang);
        return $out;
    }

    /** True when the owner wrote a text for this slot and language. */
    public static function custom(string $slot, string $lang): bool { return Settings::get(self::key($slot, $lang)) !== null; }

    /** Items for one slot: the owner's lines when set, otherwise the defaults. Raw text, tokens not yet resolved. */
    public static function lines(string $slot, ?string $lang = null): array
    {
        if (!self::has($slot)) return [];
        $lang = in_array($lang, self::LANGS, true) ? $lang : Lang::current();
        $own = Settings::get(self::key($slot, $lang));
        if ($own !== null) {
            $l = self::split($own);
            if ($l) return $l;
        }
        return self::defaults($slot, $lang);
    }

    /** All items joined into one paragraph (FAQ answers, one-line places). */
    public static function text(string $slot, ?string $lang = null): string { return implode(' ', self::lines($slot, $lang)); }

    /** Same, rendered like page text (tokens resolved, Arabic isolated, tiny markup) and safe to print. */
    public static function html(string $slot, ?string $lang = null): Html { return rich(self::text($slot, $lang)); }

    /** @return Html[] one rendered item per line */
    public static function items(string $slot, ?string $lang = null): array { return array_map(fn($l) => rich($l), self::lines($slot, $lang)); }

    /** E-mail version: same markup, but relative links become absolute so they work in a mailbox. */
    public static function mail(string $slot, ?string $lang = null): Html
    {
        $t = preg_replace_callback('/\]\((\/[^)\s]*)\)/', fn($m) => '](' . abs_url($m[1]) . ')', self::text($slot, $lang));
        return rich($t);
    }

    public static function split(string $raw): array
    {
        $out = [];
        foreach (preg_split('/\R/u', $raw) ?: [] as $l) { $l = trim($l); if ($l !== '') $out[] = $l; }
        return $out;
    }

    /** Check one language's text. Returns '' when fine, otherwise a trilingual error message. */
    public static function problem(string $raw): string
    {
        $lines = self::split($raw);
        if (count($lines) > self::MAX_LINES) return tr3('Too many lines (maximum ' . self::MAX_LINES . ').', 'Trop de lignes (maximum ' . self::MAX_LINES . ').', 'عدد الأسطر كبير (الحد الأقصى ' . self::MAX_LINES . ').');
        foreach ($lines as $l) {
            if (mb_strlen($l) > self::MAX_LINE) return tr3('A line is longer than ' . self::MAX_LINE . ' characters.', 'Une ligne dépasse ' . self::MAX_LINE . ' caractères.', 'سطر يتجاوز ' . self::MAX_LINE . ' حرفا.');
            if (preg_match('/<\s*\/?\s*[a-z!]/i', $l)) return tr3('HTML is not accepted here. Use **bold**, *italic* and [label](/page/).', 'Le HTML n’est pas accepté ici. Utilisez **gras**, *italique* et [libellé](/page/).', 'لا يُقبل HTML هنا. استخدم **عريض** و*مائل* و[نص](/page/).');
            if (preg_match_all('/\{\{\s*([a-z_][a-z0-9_.]*)\s*(?:\|\s*\w+)?\s*\}\}/i', $l, $m)) {
                foreach ($m[1] as $tok) if (Variables::get($tok) === null) return tr3('Unknown variable: ' . $tok, 'Variable inconnue : ' . $tok, 'متغير غير معروف: ' . $tok);
            }
            if (preg_match('/\]\(\s*(?!\/|https?:\/\/|mailto:|#)/i', $l)) return tr3('A link must start with / or https://.', 'Un lien doit commencer par / ou https://.', 'يجب أن يبدأ الرابط بـ / أو https://.');
        }
        return '';
    }
}
