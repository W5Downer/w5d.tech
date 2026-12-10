<?php
declare(strict_types=1);
/**
 * Build the starter drafts of the official documents (catalogue config/documents.php) in English, French and Arabic.
 *
 *   php bin/docs-seed.php [--src=docs/private/docgen] [--check]
 *
 * Source: text files with one block per document:   @directory/file  then  en: / fr: / ar:  lines.
 * Each line = "purpose | item | item | ..." (the first part is the purpose, the rest are the content points).
 * Output:  public documents  -> data/documents/<key>.<lang>.md          (in git, lint-checked, status owner_approval)
 *          other documents   -> storage/documents-seed/<key>.<lang>.md  (git-ignored, shipped only in the server package)
 * Every draft that the catalogue marks for a lawyer, accountant, DPO or broker review is written with legal_review: required
 * and can not be approved in the dashboard until the review is recorded. The texts are working drafts, never legal advice.
 */
require __DIR__ . '/_boot.php';

use W5D\Documents;
use W5D\Variables;

$opt = getopt('', ['src::', 'check']);
$src = (string)($opt['src'] ?? ROOT . '/docs/private/docgen');
$cat = Documents::catalogue()['entries'];
$basis = Documents::catalogue()['basis'];
$titles = require ROOT . '/config/documents-titles.php';

/* ---------- read the sources */
$data = [];
foreach (glob(rtrim($src, '/') . '/*.txt') ?: [] as $f) {
    $key = null;
    foreach (file($f, FILE_IGNORE_NEW_LINES) as $line) {
        $line = rtrim($line);
        if ($line === '' || $line[0] === '#') continue;
        if ($line[0] === '@') { $key = trim(substr($line, 1)); continue; }
        if ($key !== null && preg_match('/^(en|fr|ar):\s*(.+)$/u', $line, $m)) {
            $data[$key][$m[1]] = array_values(array_filter(array_map('trim', explode(' | ', $m[2])), fn($x) => $x !== ''));
        }
    }
}

$problems = [];
foreach ($cat as $k => $c) {
    if (!isset($data[$k])) { $problems[] = "no source: $k"; continue; }
    foreach (['en', 'fr', 'ar'] as $lg) {
        $n = count($data[$k][$lg] ?? []);
        if ($n < 4) $problems[] = "$k.$lg has $n parts (need at least 4)";
    }
    if (count($data[$k]['en'] ?? []) !== count($data[$k]['fr'] ?? []) || count($data[$k]['en'] ?? []) !== count($data[$k]['ar'] ?? [])) $problems[] = "$k: the three languages have different numbers of points";
}
foreach (array_diff_key($data, $cat) as $k => $_) $problems[] = "source not in the catalogue: $k";
if (isset($opt['check'])) {
    echo $problems ? implode("\n", $problems) . "\n" : "all " . count($cat) . " documents have en/fr/ar sources\n";
    exit($problems ? 1 : 0);
}

/* ---------- fixed wording */
$T = [
    'scope' => [
        'en' => ['public' => 'This document is public. It applies to everyone who reads it on the website.', 'account' => 'This document applies to people who hold a W5D account, for example candidates.', 'customer' => 'This document applies to the customers of W5D.', 'team' => 'This document applies to the W5D team.', 'owner' => 'This document is for the owner only.'],
        'fr' => ['public' => 'Ce document est public. Il s’applique à toute personne qui le lit sur le site.', 'account' => 'Ce document s’applique aux personnes qui ont un compte W5D, par exemple les candidats.', 'customer' => 'Ce document s’applique aux clients de W5D.', 'team' => 'Ce document s’applique à l’équipe W5D.', 'owner' => 'Ce document est réservé au propriétaire.'],
        'ar' => ['public' => 'هذه الوثيقة عمومية وتنطبق على كل من يقرأها في الموقع.', 'account' => 'تنطبق هذه الوثيقة على أصحاب الحسابات في W5D، مثل المترشحين.', 'customer' => 'تنطبق هذه الوثيقة على حرفاء W5D.', 'team' => 'تنطبق هذه الوثيقة على فريق W5D.', 'owner' => 'هذه الوثيقة خاصة بالمالك فقط.'],
    ],
    'defs' => ['en' => 'Terms follow the W5D glossary (English, French and Arabic).', 'fr' => 'Les termes suivent le glossaire W5D (français, anglais et arabe).', 'ar' => 'تتبع المصطلحات معجم W5D (بالعربية والفرنسية والإنجليزية).'],
    'proc' => [
        'en' => 'Owner of this document: %s. Every change is saved as a new version with its reason, and is approved before it applies.',
        'fr' => 'Responsable de ce document : %s. Toute modification est enregistrée comme nouvelle version avec son motif, puis approuvée avant d’être appliquée.',
        'ar' => 'مسؤول هذه الوثيقة: %s. يُحفظ كل تعديل كنسخة جديدة مع سببه ويُعتمد قبل أن يسري.',
    ],
    'status' => [
        'en' => 'Status: working draft written by W5D, waiting for the owner’s approval.',
        'fr' => 'Statut : projet de travail rédigé par W5D, en attente d’approbation du propriétaire.',
        'ar' => 'الحالة: مسودة عمل أعدّتها W5D في انتظار موافقة المالك.',
    ],
    'status_review' => [
        'en' => 'Status: working draft. It cannot be approved before the review below is recorded.',
        'fr' => 'Statut : projet de travail. Il ne peut pas être approuvé avant l’enregistrement de la revue ci-dessous.',
        'ar' => 'الحالة: مسودة عمل. لا يمكن اعتمادها قبل تسجيل المراجعة المذكورة أدناه.',
    ],
    'related' => ['en' => 'Related documents', 'fr' => 'Documents liés', 'ar' => 'الوثائق ذات الصلة'],
    'review' => [
        'en' => ['lawyer' => 'a Tunisian lawyer', 'lawyer!' => 'a Tunisian lawyer (mandatory)', 'accountant' => 'a Tunisian chartered accountant', 'dpo' => 'a data protection specialist', 'broker' => 'an insurance broker'],
        'fr' => ['lawyer' => 'un avocat tunisien', 'lawyer!' => 'un avocat tunisien (obligatoire)', 'accountant' => 'un expert-comptable tunisien', 'dpo' => 'un spécialiste de la protection des données', 'broker' => 'un courtier en assurance'],
        'ar' => ['lawyer' => 'محامٍ تونسي', 'lawyer!' => 'محامٍ تونسي (وجوبي)', 'accountant' => 'خبير محاسب تونسي', 'dpo' => 'مختص في حماية المعطيات', 'broker' => 'وسيط تأمين'],
    ],
    'review_text' => [
        'en' => 'This text is a working draft prepared by W5D from public sources. It is not legal advice. It must be read and confirmed by %s before it is approved or used.',
        'fr' => 'Ce texte est un projet de travail préparé par W5D à partir de sources publiques. Ce n’est pas un conseil juridique. Il doit être relu et confirmé par %s avant d’être approuvé ou utilisé.',
        'ar' => 'هذا النص مسودة عمل أعدّتها W5D انطلاقاً من مصادر عمومية، وهو ليس استشارة قانونية. يجب أن يقرأه %s ويؤكده قبل اعتماده أو استعماله.',
    ],
    'refs_none' => ['en' => 'No external reference. The text follows W5D’s own rules.', 'fr' => 'Aucune référence externe. Le texte suit les règles propres de W5D.', 'ar' => 'لا مرجع خارجي. يتبع النص القواعد الخاصة بـ W5D.'],
    'refs_note' => ['en' => 'Counsel confirms the current version and the exact articles before use.', 'fr' => 'Le conseil confirme la version en vigueur et les articles exacts avant tout usage.', 'ar' => 'يؤكد المستشار القانوني النسخة السارية والفصول الدقيقة قبل أي استعمال.'],
    'rev' => [
        'en' => ['Version', 'Date', 'Change', 'First working draft'],
        'fr' => ['Version', 'Date', 'Modification', 'Premier projet de travail'],
        'ar' => ['النسخة', 'التاريخ', 'التعديل', 'أول مسودة عمل'],
    ],
    'facts_private' => ['en' => 'Company identifiers, registration numbers and amounts: Not provided by owner.', 'fr' => 'Identifiants de la société, numéros d’enregistrement et montants : Non fourni par le propriétaire.', 'ar' => 'معرّفات الشركة وأرقام التسجيل والمبالغ: لم يقدّمه المالك.'],
    'facts_public' => ['en' => 'Company identification fields are published here once the owner has provided and approved them.', 'fr' => 'Les champs d’identification de la société sont publiés ici une fois fournis et approuvés par le propriétaire.', 'ar' => 'تُنشر هنا حقول تعريف الشركة بعد أن يقدّمها المالك ويعتمدها.'],
];
$basisFr = [
    'ECOM' => 'Loi n° 2000-83 sur les échanges et le commerce électroniques (informations du vendeur, confirmation, rétractation, signature électronique)',
    'CONS' => 'Loi n° 92-117 relative à la protection du consommateur (loyauté des transactions, information, garantie)',
    'DATA' => 'Loi organique n° 2004-63 portant sur la protection des données à caractère personnel (déclaration ou autorisation INPDP, transferts à l’étranger, destruction après conservation)',
    'TRAIN' => 'Loi n° 2008-10 relative à la formation professionnelle et cahier des charges des structures privées de formation',
    'RNE' => 'Loi n° 2018-52 relative au Registre national des entreprises',
    'STARTUP' => 'Startup Act (loi n° 2018-20) : demande du label',
    'LABOUR' => 'Code du travail et convention collective applicable à l’activité',
    'SARL' => 'Code des sociétés commerciales (dossier de constitution d’une SARL : statuts, certificat de dépôt bancaire, identité des associés et du gérant)',
];
$basisAr = [
    'ECOM' => 'القانون عدد 83 لسنة 2000 المتعلق بالمبادلات والتجارة الإلكترونية (معلومات البائع، التأكيد، العدول، الإمضاء الإلكتروني)',
    'CONS' => 'القانون عدد 117 لسنة 1992 المتعلق بحماية المستهلك (نزاهة المعاملات، الإعلام، الضمان)',
    'DATA' => 'القانون الأساسي عدد 63 لسنة 2004 المتعلق بحماية المعطيات الشخصية (التصريح أو الترخيص، النقل إلى الخارج، الإتلاف بعد الاحتفاظ)',
    'TRAIN' => 'القانون عدد 10 لسنة 2008 المتعلق بالتكوين المهني وكراس شروط هياكل التكوين الخاصة',
    'RNE' => 'القانون عدد 52 لسنة 2018 المتعلق بالسجل الوطني للمؤسسات',
    'STARTUP' => 'قانون المؤسسات الناشئة (القانون عدد 20 لسنة 2018): مطلب العلامة',
    'LABOUR' => 'مجلة الشغل والاتفاقية الجماعية المنطبقة على النشاط',
    'SARL' => 'مجلة الشركات التجارية (ملف تأسيس شركة محدودة المسؤولية: النظام الأساسي وشهادة الإيداع البنكي وهوية الشركاء والمسيّر)',
];
$basisText = ['en' => $basis, 'fr' => $basisFr, 'ar' => $basisAr];
$facts = ['juridical/company-statutes', 'juridical/legal-notices-text', 'juridical/shareholders-agreement-and-cap-table', 'juridical/trademark-domain-and-brand-registration-file', 'juridical/corporate-register-of-documents-and-deadlines', 'finance/company-registration-pack', 'finance/insurance-schedule', 'finance/funding-register', 'finance/annual-budget-and-cash-flow-forecast', 'data-protection/inpdp-declaration-or-authorisation-file', 'data-protection/request-to-transfer-personal-data-abroad', 'startup-act/startup-label-application-dossier', 'training/private-training-structure-declaration-file', 'tax/tax-registration-and-vat-regime-memo', 'tax/social-security-employer-file', 'commercial-law/general-terms-of-sale', 'commercial-law/pre-contract-information-sheet'];

/* neighbours inside the same directory, for the "related" list */
$byDir = [];
foreach ($cat as $k => $c) $byDir[dirname($k)][] = $k;

/* ---------- write */
$written = ['public' => 0, 'private' => 0]; $bad = [];
foreach ($cat as $key => $c) {
    if (!isset($data[$key])) continue;
    $public = $c['visibility'] === 'public';
    $reviewKind = $c['review'];
    $needsReview = $reviewKind !== 'none';
    foreach (['en', 'fr', 'ar'] as $lg) {
        $parts = $data[$key][$lg] ?? [];
        if (count($parts) < 4) continue;
        $title = $lg === 'en' ? $c['title'] : $titles[$key][$lg === 'fr' ? 0 : 1];
        $purpose = array_shift($parts);
        $S = Documents::sections($lg);
        $o = '';
        $o .= '## ' . $S[0] . "\n\n" . $purpose . "\n\n";
        $o .= '## ' . $S[1] . "\n\n" . $T['scope'][$lg][$c['visibility']] . "\n\n";
        $o .= '## ' . $S[2] . "\n\n" . $T['defs'][$lg] . "\n\n";
        $o .= '## ' . $S[3] . "\n\n";
        foreach ($parts as $p) $o .= '- ' . $p . "\n";
        if (in_array($key, $facts, true)) $o .= '- ' . $T[$public ? 'facts_public' : 'facts_private'][$lg] . "\n";
        $o .= "\n## " . $S[4] . "\n\n" . sprintf($T['proc'][$lg], $c['owner']) . "\n\n" . $T[$needsReview ? 'status_review' : 'status'][$lg] . "\n\n";
        if ($needsReview) $o .= "::: lawyer\n" . sprintf($T['review_text'][$lg], $T['review'][$lg][$reviewKind] ?? $T['review'][$lg]['lawyer']) . "\n:::\n\n";
        $o .= '## ' . $S[5] . "\n\n";
        $sib = array_values(array_filter($byDir[dirname($key)], fn($k) => $k !== $key && (!$public || $cat[$k]['visibility'] === 'public')));
        $i = array_search($key, $byDir[dirname($key)], true); $rel = [];
        foreach ($sib as $k) { $rel[$k] = abs(array_search($k, $byDir[dirname($key)], true) - (int)$i); }
        asort($rel);
        foreach (array_slice(array_keys($rel), 0, 3) as $k) $o .= '- [' . ($lg === 'en' ? $cat[$k]['title'] : $titles[$k][$lg === 'fr' ? 0 : 1]) . '](/documents/' . $k . "/)\n";
        if (!$rel) $o .= '- ' . $T['refs_none'][$lg] . "\n";
        $o .= "\n## " . $S[6] . "\n\n";
        if ($c['basis'] !== '') $o .= '- ' . $basisText[$lg][$c['basis']] . "\n- " . $T['refs_note'][$lg] . "\n\n"; else $o .= $T['refs_none'][$lg] . "\n\n";
        $r = $T['rev'][$lg];
        $o .= '## ' . $S[7] . "\n\n| {$r[0]} | {$r[1]} | {$r[2]} |\n|---|---|---|\n| 0.1 | " . date('Y-m-d') . " | {$r[3]} |\n";

        // validation = what the dashboard applies to a saved document
        if (preg_match('/\b\d[\d.,]*\s?(TND|DT|dinars?)\b/iu', preg_replace('/\{\{.*?\}\}/s', '', $o) ?? $o)) $bad[] = "$key.$lg: hard-coded amount";
        preg_match_all('/\{\{\s*([a-z_][a-z0-9_.]*)/i', $o, $tk);
        foreach (array_unique($tk[1]) as $tok) if (Variables::get($tok) === null || str_starts_with($tok, 'hr.')) $bad[] = "$key.$lg: bad variable $tok";

        $meta = ['id' => $c['id'], 'title' => $title, 'description' => $lg === 'en' ? $c['desc'] : $purpose, 'status' => $needsReview ? 'draft' : 'owner_approval',
            'visibility' => $c['visibility'], 'version' => '0.1', 'date' => date('Y-m-d'), 'owner' => $c['owner'], 'legal_review' => $needsReview ? 'required' : 'none', 'updated_by' => 'W5D starter draft'];
        $base = $public ? ROOT . '/data/documents' : ROOT . '/storage/documents-seed';
        $f = $base . '/' . $key . '.' . $lg . '.md';
        if (!is_dir(dirname($f))) mkdir(dirname($f), 0775, true);
        file_put_contents($f, Documents::compose($meta, $o));
        $written[$public ? 'public' : 'private']++;
    }
}
echo "written: {$written['public']} public file(s) in data/documents, {$written['private']} restricted file(s) in storage/documents-seed\n";
if ($bad) { echo implode("\n", $bad) . "\n"; exit(1); }
if ($problems) { echo count($problems) . " catalogue item(s) still without a complete source:\n  " . implode("\n  ", array_slice($problems, 0, 12)) . (count($problems) > 12 ? "\n  …" : '') . "\n"; }
