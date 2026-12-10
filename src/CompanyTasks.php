<?php
declare(strict_types=1);

namespace W5D;

/**
 * Owner checklist for the company status (portal: "Company status").
 *
 * Each task is something the owner really does outside the site (a registration, a contract, a review). Ticking it records WHO and WHEN,
 * and a reference + real date where the task produces one. Two kinds of effect on the site:
 *   - milestone tasks (ae_registration, co_registration) decide company.legal_form, which only the owner sees and which gates ONLINE payment methods (see registryVerified());
 *   - "var" tasks write one variable (contact mailbox, hours, reply time, brand, review date) through the same audited store as the
 *     Variables screen.
 * Nothing here is public: the screen, the task rows and the status page are for the signed-in owner only.
 */
final class CompanyTasks
{
    public const LEGAL_FORMS = ['pending', 'auto_entrepreneur', 'company'];

    private static function L(string $en, string $fr, string $ar): array { return ['en' => $en, 'fr' => $fr, 'ar' => $ar]; }

    /** @return list<array{key:string,group:string,icon:string,title:array,body:array,ref:bool,milestone:?string,var:?string,input:?string}> */
    public static function all(): array
    {
        $L = fn(string $en, string $fr, string $ar) => self::L($en, $fr, $ar);
        return [
            ['key' => 'ae_registration', 'group' => 'registration', 'icon' => 'user-check', 'ref' => true, 'milestone' => 'auto_entrepreneur', 'var' => null, 'input' => null,
                'title' => $L('Auto-entrepreneur registration issued', 'Immatriculation auto-entrepreneur délivrée', 'صدور تسجيل المقاول الذاتي'),
                'body' => $L('Write the reference exactly as the authority issued it, with its real date. Ticking this sets the legal form to auto_entrepreneur, and the footer of every page says so.', 'Saisissez la référence exactement comme l’autorité l’a délivrée, avec sa vraie date. Cocher cette tâche règle la forme juridique sur auto_entrepreneur, et le pied de chaque page le dit.', 'اكتب المرجع كما صدر عن الجهة مع تاريخه الحقيقي. بتأشير هذه المهمة يصبح الشكل القانوني auto_entrepreneur ويذكر تذييل كل صفحة ذلك.')],
            ['key' => 'co_registration', 'group' => 'registration', 'icon' => 'building-2', 'ref' => true, 'milestone' => 'company', 'var' => null, 'input' => null,
                'title' => $L('Company registered (registry extract issued)', 'Société immatriculée (extrait du registre délivré)', 'تسجيل الشركة (صدور مستخرج السجل)'),
                'body' => $L('Write the registry reference and its real date. Ticking this sets the legal form to company; it outranks the auto-entrepreneur step. Then complete the imprint page with the real details from the extract, never invented ones.', 'Saisissez la référence du registre et sa vraie date. Cocher cette tâche règle la forme juridique sur company ; elle prime sur l’étape auto-entrepreneur. Complétez ensuite la page des mentions légales avec les vraies informations de l’extrait, jamais inventées.', 'اكتب مرجع السجل وتاريخه الحقيقي. بتأشير هذه المهمة يصبح الشكل القانوني company وهي تتقدم على خطوة المقاول الذاتي. ثم أكمل صفحة الإشعار القانوني بالمعلومات الحقيقية من المستخرج، لا بمعلومات مختلقة.')],
            ['key' => 'tax_id', 'group' => 'registration', 'icon' => 'landmark', 'ref' => true, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Tax identifier issued (matricule fiscal)', 'Identifiant fiscal délivré (matricule fiscal)', 'صدور المعرّف الجبائي (matricule fiscal)'),
                'body' => $L('Keep the reference here for your own file. The number itself goes in VAT_MATRICULE_FISCAL in the .env file, real value only; it is never typed in this portal.', 'Gardez la référence ici pour votre dossier. Le numéro lui-même va dans VAT_MATRICULE_FISCAL du fichier .env, valeur réelle uniquement ; il n’est jamais saisi dans ce portail.', 'احتفظ بالمرجع هنا لملفك. أما الرقم نفسه فيوضع في VAT_MATRICULE_FISCAL داخل ملف .env بقيمته الحقيقية فقط، ولا يُكتب في هذه البوابة أبدا.')],
            ['key' => 'bank_account', 'group' => 'money', 'icon' => 'wallet', 'ref' => false, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Bank or D17 account opened in the right name', 'Compte bancaire ou D17 ouvert au bon nom', 'فتح حساب بنكي أو D17 باسم الجهة الصحيحة'),
                'body' => $L('In your own name as an auto-entrepreneur, in the company name once a company exists. Then enter it in Payment methods.', 'À votre nom en tant qu’auto-entrepreneur, au nom de la société dès qu’elle existe. Saisissez-le ensuite dans Moyens de paiement.', 'باسمك كمقاول ذاتي وباسم الشركة متى وُجدت. ثم أدخله في طرق الدفع.')],
            ['key' => 'accountant', 'group' => 'money', 'icon' => 'calculator', 'ref' => false, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Accountant confirmed the regime and the invoicing', 'Comptable : régime et facturation confirmés', 'تأكيد المحاسب للنظام والفوترة'),
                'body' => $L('Limits of the regime, VAT treatment and what an invoice must show. Written confirmation, kept in your file.', 'Plafonds du régime, traitement de la TVA et mentions d’une facture. Confirmation écrite, conservée dans votre dossier.', 'حدود النظام ومعاملة الأداء على القيمة المضافة وما يجب أن تتضمنه الفاتورة. تأكيد مكتوب محفوظ في ملفك.')],
            ['key' => 'lawyer', 'group' => 'money', 'icon' => 'scale', 'ref' => false, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Lawyer reviewed the legal pages', 'Avocat : pages juridiques relues', 'مراجعة المحامي للصفحات القانونية'),
                'body' => $L('Terms, privacy, refunds and imprint, read against docs/LEGAL-REVIEW.md before any live payment is announced.', 'Conditions, confidentialité, remboursements et mentions légales, relus avec docs/LEGAL-REVIEW.md avant toute annonce de paiement réel.', 'الشروط والخصوصية والاسترداد والإشعار القانوني، تُراجع مع docs/LEGAL-REVIEW.md قبل الإعلان عن أي دفع حقيقي.')],
            ['key' => 'provider_contract', 'group' => 'money', 'icon' => 'handshake', 'ref' => false, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Online payment provider contract signed', 'Contrat avec un prestataire de paiement en ligne signé', 'توقيع عقد مع مزوّد دفع إلكتروني'),
                'body' => $L('Only when the provider accepts your status. Test in its sandbox, then with one small real payment, before switching it on.', 'Seulement si le prestataire accepte votre statut. Testez dans son bac à sable puis avec un petit paiement réel avant de l’activer.', 'فقط إذا قبل المزوّد وضعك. جرّب في بيئته التجريبية ثم بدفعة حقيقية صغيرة قبل التفعيل.')],
            ['key' => 'startup_act', 'group' => 'money', 'icon' => 'rocket', 'ref' => true, 'milestone' => null, 'var' => null, 'input' => null,
                'title' => $L('Startup Act application filed', 'Demande Startup Act déposée', 'إيداع ملف Startup Act'),
                'body' => $L('Write the file reference and its date. Its real status goes in F5_STARTUP_ACT_APPLICATION in the .env file.', 'Saisissez la référence du dossier et sa date. Son statut réel va dans F5_STARTUP_ACT_APPLICATION du fichier .env.', 'اكتب مرجع الملف وتاريخه. أما حالته الحقيقية فتوضع في F5_STARTUP_ACT_APPLICATION داخل ملف .env.')],
            ['key' => 'contact_mailbox', 'group' => 'site', 'icon' => 'mail', 'ref' => false, 'milestone' => null, 'var' => 'company.privacy_contact', 'input' => 'email',
                'title' => $L('Privacy and contact mailbox exists and is read', 'La boîte de contact et de confidentialité existe et est lue', 'صندوق الاتصال والخصوصية موجود ويُقرأ'),
                'body' => $L('The address shown in the footer and in the legal pages. Ticking saves it as the variable company.privacy_contact.', 'L’adresse affichée dans le pied de page et les pages juridiques. Cocher l’enregistre dans la variable company.privacy_contact.', 'العنوان الظاهر في التذييل والصفحات القانونية. التأشير يحفظه في المتغير company.privacy_contact.')],
            ['key' => 'opening_hours', 'group' => 'site', 'icon' => 'clock', 'ref' => false, 'milestone' => null, 'var' => 'company.hours', 'input' => 'text',
                'title' => $L('Opening hours confirmed', 'Horaires confirmés', 'تأكيد ساعات العمل'),
                'body' => $L('The hours shown in the footer. Ticking saves them as the variable company.hours.', 'Les horaires affichés dans le pied de page. Cocher les enregistre dans la variable company.hours.', 'الساعات الظاهرة في التذييل. التأشير يحفظها في المتغير company.hours.')],
            ['key' => 'reply_days', 'group' => 'site', 'icon' => 'timer', 'ref' => false, 'milestone' => null, 'var' => 'company.response_days', 'input' => 'number',
                'title' => $L('Reply time you can really keep', 'Délai de réponse que vous pouvez tenir', 'مدة رد تستطيع الالتزام بها'),
                'body' => $L('Working days to answer a message. It is printed on the contact and legal pages, so only promise what you keep. Saved as company.response_days.', 'Jours ouvrés pour répondre à un message. Il est imprimé sur les pages de contact et juridiques : ne promettez que ce que vous tenez. Enregistré dans company.response_days.', 'أيام العمل للرد على رسالة. تُطبع في صفحات الاتصال والصفحات القانونية فلا تعد إلا بما تلتزم به. تُحفظ في company.response_days.')],
            ['key' => 'brand_name', 'group' => 'site', 'icon' => 'tag', 'ref' => false, 'milestone' => null, 'var' => 'company.brand', 'input' => 'text',
                'title' => $L('Publisher name matches the registration', 'Nom de l’éditeur conforme à l’immatriculation', 'اسم الناشر مطابق للتسجيل'),
                'body' => $L('The name printed in the footer and the imprint. Ticking saves it as company.brand.', 'Le nom imprimé dans le pied de page et les mentions légales. Cocher l’enregistre dans company.brand.', 'الاسم المطبوع في التذييل والإشعار القانوني. التأشير يحفظه في company.brand.')],
            ['key' => 'figures_reviewed', 'group' => 'site', 'icon' => 'calendar-check', 'ref' => false, 'milestone' => null, 'var' => 'dates.as_of', 'input' => 'date',
                'title' => $L('Published figures reviewed and dated', 'Chiffres publiés relus et datés', 'مراجعة الأرقام المنشورة وتأريخها'),
                'body' => $L('Every figure on the site is “as of” a date. Ticking saves the review date as dates.as_of; only tick it after you really re-read the figures.', 'Chaque chiffre du site est « à la date de ». Cocher enregistre la date de revue dans dates.as_of ; ne cochez qu’après avoir vraiment relu les chiffres.', 'كل رقم في الموقع «حتى تاريخ». التأشير يحفظ تاريخ المراجعة في dates.as_of، ولا تؤشر إلا بعد أن تعيد قراءة الأرقام فعلا.')],
        ];
    }

    public static function find(string $key): ?array
    {
        foreach (self::all() as $t) if ($t['key'] === $key) return $t;
        return null;
    }

    /** @return array<string,array> task_key => row */
    public static function rows(): array
    {
        $o = [];
        try { if (DB::available()) foreach (DB::all('SELECT task_key, done, ref, ref_date, done_by, done_at FROM company_tasks') as $r) $o[$r['task_key']] = $r; } catch (\Throwable) {}
        return $o;
    }

    /**
     * True when a registration milestone (auto-entrepreneur or company) is ticked with its reference and date.
     * Only ONLINE payment methods (a provider API) need it; manual methods (D17, Flouci wallet by phone, bank, post) never do.
     * Nothing about the registration is printed on a public page: this is a private owner record.
     */
    public static function registryVerified(): bool { return self::formFor(self::rows()) !== 'pending'; }

    /** The legal form the ticked milestones imply: company outranks auto_entrepreneur, which outranks pending. */
    public static function formFor(array $rows): string
    {
        if (!empty($rows['co_registration']['done'])) return 'company';
        if (!empty($rows['ae_registration']['done'])) return 'auto_entrepreneur';
        return 'pending';
    }

    /** Validate a submitted value for a "var" task. Returns the cleaned string or null. */
    public static function cleanValue(array $task, string $raw): ?string
    {
        $raw = trim($raw);
        $path = (string)$task['var'];
        if ($raw === '') return null;
        if ($task['input'] === 'email' && !filter_var($raw, FILTER_VALIDATE_EMAIL)) return null;
        if ($task['input'] === 'number' && !preg_match('/^\d{1,3}$/', $raw)) return null;
        if ($task['input'] === 'date') {
            $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
            if (!$d || $d->format('Y-m-d') !== $raw || $raw > date('Y-m-d')) return null;
        }
        $def = Variables::leaves(Variables::defaults())[$path] ?? null;
        return $def !== null && Variables::cast($def, $raw) !== null ? $raw : null;
    }
}
