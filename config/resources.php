<?php
/**
 * CRUD resources of the portal (one per menu slug). Declarative: the engine (src/Crud.php) and the views read this file only.
 *
 *  table    SQL table (every row is written with country_id = 'tn')
 *  perm     permission base: the menu perm gates READING; "<perm>.create|update|delete" gate each write (config/roles.php or owner overrides)
 *  actions  which writes exist at all for this resource (a missing action is not offered to anyone, owner included)
 *  scope    role => column: that role only sees/edits rows whose column equals their own user id (row-level ACL)
 *  list     SELECT list for the table (aliases are the column headers)
 *  fields   name => [type, label[en,fr,ar], rules]   types: text|textarea|number|email|date|select|bool|ro
 */
$L = fn(string $en, string $fr, string $ar): array => ['en' => $en, 'fr' => $fr, 'ar' => $ar];
$services = function (): array {
    $o = ['' => '—'];
    foreach (\W5D\Content::core() as $s) $o[$s['slug']] = '#' . str_pad((string)$s['id'], 3, '0', STR_PAD_LEFT) . ' ' . t($s['title'], 'en');
    return $o;
};
// the QCM rule can also be fixed on the documents track (recruitment check)
$servicesQcm = function () use ($services): array { $o = $services(); $o[\W5D\Qcm::DOCS] = '— ' . \W5D\Qcm::trackTitle(\W5D\Qcm::DOCS)['en']; return $o; };

$macros = function (): array {
    $o = ['' => '—'];
    foreach (\W5D\Content::all('macros') as $m) $o[$m['slug']] = t($m['name'], 'en');
    return $o;
};
$macrosReq = function () use ($macros): array { $o = $macros(); unset($o['']); return $o; };
$iconOptions = function (): array {
    $o = ['' => '—'];
    $f = ROOT . '/htdocs/assets/_base/icons.json';
    $set = is_file($f) ? array_keys(json_decode((string)file_get_contents($f), true) ?: []) : [];
    sort($set);
    foreach ($set as $n) $o[$n] = $n;
    return $o;
};
$gradients = ['' => '—', 'peak' => 'peak', 'focus' => 'focus', 'calm' => 'calm', 'built' => 'built', 'cultures' => 'cultures', 'governance' => 'governance', 'sciences' => 'sciences', 'technology' => 'technology'];
$servicesReq = function () use ($services): array { $o = $services(); unset($o['']); return $o; };
$pick = fn(string $sql, string $fmt) => function () use ($sql, $fmt): array {
    $o = ['' => '—'];
    try { foreach (\W5D\DB::all($sql) as $r) $o[(string)$r['id']] = sprintf($fmt, $r['id'], $r['label']); } catch (\Throwable) {}
    return $o;
};
$clientsPick = $pick('SELECT id, name AS label FROM clients ORDER BY name LIMIT 500', '#%d %s');
$contractsPick = $pick("SELECT k.id AS id, (c.name || ' · ' || COALESCE(substr(k.scope,1,40),'')) AS label FROM contracts k LEFT JOIN clients c ON c.id = k.client_id ORDER BY k.id DESC LIMIT 500", '#%d %s');
$pubMail = '/^(?!.*@' . preg_quote(\W5D\StaffAuth::domain(), '/') . '$)/i';
$userGuards = ['SELECT COUNT(*) FROM teams WHERE manager_id = ?', 'SELECT COUNT(*) FROM affiliates WHERE user_id = ?', 'SELECT COUNT(*) FROM certificates WHERE user_id = ?', 'SELECT COUNT(*) FROM qcm_attempts WHERE user_id = ?'];
$userCascade = ['user_tokens' => 'user_id', 'social_accounts' => 'user_id', 'notifications' => 'user_id'];

return [
    'campaigns' => [
        'table' => 'campaigns', 'perm' => 'campaigns', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Campaign', 'Campagne', 'حملة'), 'order' => 'id DESC',
        'list' => 'id, name, channel, utm, daily_quota AS quota, active',
        'fields' => [
            'name' => ['text', $L('Name', 'Nom', 'الاسم'), 'req' => true, 'max' => 120],
            'channel' => ['select', $L('Channel', 'Canal', 'القناة'), 'options' => ['web' => 'web', 'email' => 'email', 'social' => 'social', 'events' => 'events', 'partners' => 'partners', 'other' => 'other']],
            'utm' => ['text', $L('UTM tag', 'Étiquette UTM', 'وسم UTM'), 'max' => 80, 'pattern' => '/^[A-Za-z0-9_\-.]*$/'],
            'daily_quota' => ['number', $L('Daily quota', 'Quota quotidien', 'الحصة اليومية'), 'min' => 0, 'maxv' => 100000, 'default' => 0],
            'active' => ['bool', $L('Active', 'Active', 'نشطة'), 'default' => 1],
        ],
    ],
    'academies' => [
        'table' => 'cohorts', 'perm' => 'academies', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Cohort', 'Cohorte', 'دفعة'), 'order' => 'starts_on DESC, id DESC',
        'list' => 'id, service_slug AS service, level, starts_on, seats, active',
        'fields' => [
            'service_slug' => ['select', $L('Service', 'Service', 'الخدمة'), 'req' => true, 'options' => $services],
            'level' => ['select', $L('Level', 'Niveau', 'المستوى'), 'options' => ['L1' => 'L1', 'L2' => 'L2', 'L3' => 'L3', 'L4' => 'L4']],
            'starts_on' => ['date', $L('Starts on', 'Début', 'تاريخ البدء')],
            'seats' => ['number', $L('Seats', 'Places', 'المقاعد'), 'min' => 0, 'maxv' => 5000, 'default' => 0],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'teams' => [
        'table' => 'teams', 'perm' => 'teams', 'actions' => ['create', 'update', 'delete'], 'scope' => ['manager' => 'manager_id'],
        'title' => $L('Team', 'Équipe', 'فريق'), 'order' => 'id DESC',
        'list' => 'id, name, service_slug AS service, manager_id AS manager, cap, (SELECT COUNT(*) FROM team_members m WHERE m.team_id = teams.id) AS members, active',
        'fields' => [
            'name' => ['text', $L('Name', 'Nom', 'الاسم'), 'req' => true, 'max' => 120],
            'service_slug' => ['select', $L('Service', 'Service', 'الخدمة'), 'req' => true, 'options' => $services],
            'manager_id' => ['number', $L('Manager (user id)', 'Manager (id utilisateur)', 'المدير (معرّف المستخدم)'), 'min' => 1, 'maxv' => 99999999, 'scope_lock' => true],
            'cap' => ['number', $L('Capacity', 'Capacité', 'السعة'), 'min' => 1, 'maxv' => 200, 'default' => 12],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'clients' => [
        'table' => 'clients', 'perm' => 'clients', 'actions' => ['create', 'update', 'delete'], 'in_use' => ['SELECT COUNT(*) FROM contracts WHERE client_id = ?'],
        'title' => $L('Client', 'Client', 'عميل'), 'order' => 'id DESC',
        'list' => 'id, name, email, (SELECT COUNT(*) FROM contracts k WHERE k.client_id = clients.id) AS contracts, created_at, active',
        'fields' => [
            'name' => ['text', $L('Name', 'Nom', 'الاسم'), 'req' => true, 'max' => 120],
            'email' => ['email', $L('E-mail', 'E-mail', 'البريد'), 'max' => 160],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\\+?[0-9 ().\\-]{0,20}$/'],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'support' => [
        'table' => 'tickets', 'perm' => 'support', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Ticket', 'Ticket', 'تذكرة'), 'order' => 'id DESC',
        'list' => 'id, subject, requester, status, due_at, created_at',
        'fields' => [
            'subject' => ['text', $L('Subject', 'Sujet', 'الموضوع'), 'req' => true, 'max' => 160],
            'body' => ['textarea', $L('Details', 'Détails', 'التفاصيل'), 'max' => 4000],
            'requester' => ['text', $L('Requester (e-mail)', 'Demandeur (e-mail)', 'مقدّم الطلب (البريد)'), 'max' => 160],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['open' => 'open', 'in_progress' => 'in_progress', 'resolved' => 'resolved', 'closed' => 'closed'], 'default' => 'open'],
            'due_at' => ['date', $L('Due date', 'Échéance', 'تاريخ الاستحقاق')],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'payroll' => [
        'table' => 'payroll_runs', 'perm' => 'payroll', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Payroll run (simulated)', 'Cycle de paie (simulé)', 'دورة أجور (محاكاة)'), 'order' => 'period DESC, id DESC',
        'list' => 'id, period, posts, amount, status',
        'fields' => [
            'period' => ['text', $L('Period (YYYY-MM)', 'Période (AAAA-MM)', 'الفترة (YYYY-MM)'), 'req' => true, 'max' => 7, 'pattern' => '/^\d{4}-(0[1-9]|1[0-2])$/'],
            'posts' => ['number', $L('Posts', 'Postes', 'الوظائف'), 'min' => 0, 'maxv' => 1000000, 'default' => 0],
            'amount' => ['number', $L('Amount', 'Montant', 'المبلغ'), 'min' => 0, 'maxv' => 1000000000, 'step' => '0.01', 'default' => 0],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['simulated' => 'simulated', 'approved' => 'approved', 'paid' => 'paid'], 'default' => 'simulated'],
        ],
    ],
    'applicants' => [
        'table' => 'applicants', 'perm' => 'applicants', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM verifications WHERE applicant_id = ?', 'SELECT COUNT(*) FROM weekly_reports WHERE applicant_id = ?', 'SELECT COUNT(*) FROM cert_submissions WHERE applicant_id = ?', 'SELECT COUNT(*) FROM team_members WHERE applicant_id = ?'],
        'title' => $L('Applicant', 'Candidat', 'مترشح'), 'order' => 'id DESC',
        'list' => 'id, full_name, email, macro_slug AS macro, service_slug AS service, diploma, status, created_at',
        'fields' => [
            'cin' => ['text', $L('National ID (set once)', 'Pièce d’identité (saisie une fois)', 'رقم الهوية (يُدخل مرة واحدة)'), 'req' => true, 'max' => 40, 'pattern' => '/^[A-Za-z0-9\-]{3,40}$/', 'create_only' => true],
            'full_name' => ['text', $L('Full name', 'Nom complet', 'الاسم الكامل'), 'req' => true, 'max' => 160],
            'email' => ['email', $L('E-mail', 'E-mail', 'البريد'), 'max' => 160],
            'macro_slug' => ['select', $L('Macro work', 'Macro-œuvre', 'العمل الكبير'), 'options' => $macros],
            'service_slug' => ['select', $L('Service', 'Service', 'الخدمة'), 'options' => $services],
            'lang' => ['select', $L('Language', 'Langue', 'اللغة'), 'options' => ['en' => 'en', 'fr' => 'fr', 'ar' => 'ar']],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\+?[0-9 ().\-]{0,20}$/'],
            'diploma' => ['select', $L('Diploma', 'Diplôme', 'الشهادة'), 'options' => ['licence' => 'licence', 'maitrise' => 'maitrise', 'engineer' => 'engineer', 'phd' => 'phd', 'other' => 'other']],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['registered' => 'registered', 'verified' => 'verified', 'certified' => 'certified', 'rejected' => 'rejected']],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'verification' => [
        'table' => 'verifications', 'perm' => 'verification', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Verification', 'Vérification', 'تحقق'), 'order' => 'id DESC',
        'list' => 'id, applicant_id AS applicant, kind, result, reviewer_id AS reviewer, created_at',
        'fields' => [
            'applicant_id' => ['number', $L('Applicant (id)', 'Candidat (id)', 'المترشح (المعرّف)'), 'req' => true, 'min' => 1, 'maxv' => 99999999, 'create_only' => true],
            'kind' => ['text', $L('Kind of check', 'Type de contrôle', 'نوع التحقق'), 'req' => true, 'max' => 40, 'pattern' => '/^[A-Za-z0-9_\- ]{2,40}$/', 'create_only' => true],
            'result' => ['select', $L('Result', 'Résultat', 'النتيجة'), 'options' => ['pending' => 'pending', 'passed' => 'passed', 'failed' => 'failed']],
        ],
        'stamp' => ['reviewer_id' => 'uid'],
    ],
    'weekly' => [
        'table' => 'weekly_reports', 'perm' => 'weekly', 'actions' => ['create', 'update', 'delete'], 'scope' => ['manager' => 'manager_id'],
        'title' => $L('Weekly report', 'Rapport hebdomadaire', 'تقرير أسبوعي'), 'order' => 'id DESC',
        'list' => 'id, week_id AS week, applicant_id AS member, service_slug AS service, units, status, substr(COALESCE(evidence, \'\'),1,100) AS evidence, created_at',
        'fields' => [
            'week_id' => ['text', $L('Week (YYYY-Www)', 'Semaine (AAAA-Sss)', 'الأسبوع (YYYY-Www)'), 'req' => true, 'max' => 8, 'pattern' => '/^\d{4}-W(0[1-9]|[1-4]\d|5[0-3])$/', 'create_only' => true],
            'applicant_id' => ['number', $L('Member (applicant id)', 'Membre (id candidat)', 'العضو (معرّف المترشح)'), 'req' => true, 'min' => 1, 'maxv' => 99999999, 'create_only' => true],
            'service_slug' => ['select', $L('Service', 'Service', 'الخدمة'), 'req' => true, 'options' => $servicesReq, 'create_only' => true],
            'manager_id' => ['number', $L('Manager (user id)', 'Manager (id utilisateur)', 'المدير (معرّف المستخدم)'), 'min' => 1, 'maxv' => 99999999, 'scope_lock' => true],
            'units' => ['number', $L('Units', 'Unités', 'الوحدات'), 'min' => 0, 'maxv' => 100000],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['submitted' => 'submitted', 'approved' => 'approved', 'rejected' => 'rejected']],
            'evidence' => ['textarea', $L('Evidence', 'Preuves', 'الأدلة'), 'max' => 4000],
        ],
    ],
    'quality' => [
        'table' => 'cert_submissions', 'perm' => 'quality', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Certification submission', 'Soumission de certification', 'طلب اعتماد'), 'order' => 'id DESC',
        'list' => 'id, applicant_id AS applicant, service_slug AS service, substr(COALESCE(task, \'\'),1,100) AS task, status, reviewer_id AS reviewer, created_at',
        'fields' => [
            'applicant_id' => ['number', $L('Applicant (id)', 'Candidat (id)', 'المترشح (المعرّف)'), 'req' => true, 'min' => 1, 'maxv' => 99999999, 'create_only' => true],
            'service_slug' => ['select', $L('Service', 'Service', 'الخدمة'), 'req' => true, 'options' => $servicesReq, 'create_only' => true],
            'task' => ['textarea', $L('Task', 'Tâche', 'المهمة'), 'req' => true, 'max' => 4000, 'create_only' => true],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['submitted' => 'submitted', 'approved' => 'approved', 'rejected' => 'rejected']],
        ],
        'stamp' => ['reviewer_id' => 'uid'],
    ],
    'qcm-rules' => [
        'table' => 'qcm_rules', 'perm' => 'qcm-rules', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('QCM round', 'Session QCM', 'جولة اختبار'), 'order' => 'sort, id',
        'list' => 'id, name, name_fr, name_ar, purpose, level, question_count AS questions, minutes, pass_pct AS pass, fee, min_level, min_affiliates AS min_aff, min_tasks, min_practice_pct AS min_practice, cooldown_hours AS cooldown, max_per_day AS per_day, active',
        'fields' => [
            'name' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (إنجليزي)'), 'req' => true, 'max' => 80],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (فرنسي)'), 'req' => true, 'max' => 80],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (عربي)'), 'req' => true, 'max' => 80],
            'purpose' => ['select', $L('Purpose', 'Objectif', 'الغرض'), 'options' => ['practice' => 'practice', 'certification' => 'certification', 'upgrade' => 'upgrade']],
            'level' => ['select', $L('Question level', 'Niveau des questions', 'مستوى الأسئلة'), 'options' => ['1' => 'L1', '2' => 'L2', '3' => 'L3', '4' => 'L4']],
            'service_slug' => ['select', $L('Fixed service (empty = the person picks one of theirs)', 'Service fixe (vide = la personne choisit parmi les siens)', 'خدمة ثابتة (فارغ = يختار الشخص من خدماته)'), 'options' => $servicesQcm],
            'question_count' => ['number', $L('Questions per round', 'Questions par session', 'أسئلة الجولة'), 'min' => 1, 'maxv' => 100, 'default' => 10],
            'minutes' => ['number', $L('Minutes', 'Minutes', 'الدقائق'), 'min' => 1, 'maxv' => 240, 'default' => 10],
            'pass_pct' => ['number', $L('Pass mark %', 'Seuil de réussite %', 'نسبة النجاح %'), 'min' => 1, 'maxv' => 100, 'default' => 70],
            'fee' => ['number', $L('Fee when no price tier applies (0 = free)', 'Frais quand aucun palier ne s’applique (0 = gratuit)', 'الرسوم عند عدم انطباق شريحة سعر (0 = مجانا)'), 'min' => 0, 'maxv' => 100000, 'step' => 0.5, 'default' => 0],
            'min_level' => ['select', $L('Minimum certified level', 'Niveau certifié minimal', 'أدنى مستوى معتمد'), 'options' => ['0' => '—', '1' => 'L1', '2' => 'L2', '3' => 'L3']],
            'min_affiliates' => ['number', $L('Minimum affiliate sign-ups', 'Inscriptions d’affiliés minimales', 'أدنى عدد تسجيلات الإحالة'), 'min' => 0, 'maxv' => 10000, 'default' => 0],
            'min_tasks' => ['number', $L('Minimum approved tasks', 'Tâches approuvées minimales', 'أدنى عدد مهام مقبولة'), 'min' => 0, 'maxv' => 1000, 'default' => 0],
            'min_practice_pct' => ['number', $L('Minimum best practice score %', 'Meilleur score d’entraînement minimal %', 'أدنى أفضل نتيجة تدريب %'), 'min' => 0, 'maxv' => 100, 'default' => 0],
            'cooldown_hours' => ['number', $L('Wait between rounds (hours)', 'Attente entre sessions (heures)', 'الانتظار بين الجولات (ساعات)'), 'min' => 0, 'maxv' => 8760, 'default' => 0],
            'max_per_day' => ['number', $L('Maximum rounds per day (0 = no limit)', 'Sessions max par jour (0 = illimité)', 'أقصى جولات يوميا (0 = بلا حد)'), 'min' => 0, 'maxv' => 1000, 'default' => 0],
            'sort' => ['number', $L('Sort order', 'Ordre', 'الترتيب'), 'min' => 0, 'maxv' => 9999, 'default' => 100],
            'active' => ['bool', $L('Active', 'Active', 'نشطة'), 'default' => 1],
        ],
    ],
    'qcm-price-tiers' => [
        'table' => 'qcm_price_tiers', 'perm' => 'qcm-rules', 'wperm' => 'qcm-tiers', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('QCM price tier', 'Palier de prix QCM', 'شريحة سعر الاختبار'), 'order' => 'sort, id',
        'list' => 'id, name_en AS name, purpose, from_n AS from_round, to_n AS to_round, fee, min_best_pct AS min_best, active',
        'fields' => [
            'name_en' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (إنجليزي)'), 'req' => true, 'max' => 120],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (فرنسي)'), 'req' => true, 'max' => 120],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (عربي)'), 'req' => true, 'max' => 120],
            'purpose' => ['select', $L('Applies to', 'S’applique à', 'ينطبق على'), 'options' => ['any' => 'any', 'practice' => 'practice', 'certification' => 'certification', 'upgrade' => 'upgrade']],
            'from_n' => ['number', $L('From round number (per person and service)', 'À partir de la session n° (par personne et service)', 'من الجولة رقم (لكل شخص وخدمة)'), 'min' => 1, 'maxv' => 1000, 'default' => 1],
            'to_n' => ['number', $L('To round number (0 = no end)', 'Jusqu’à la session n° (0 = sans fin)', 'إلى الجولة رقم (0 = بلا نهاية)'), 'min' => 0, 'maxv' => 100000, 'default' => 0],
            'fee' => ['number', $L('Fee per round (0 = free)', 'Frais par session (0 = gratuit)', 'الرسوم لكل جولة (0 = مجانا)'), 'min' => 0, 'maxv' => 100000, 'step' => 0.5, 'default' => 0],
            'min_best_pct' => ['number', $L('Condition: best score so far in this service % (0 = none)', 'Condition : meilleur score déjà obtenu dans ce service % (0 = aucune)', 'شرط: أفضل نتيجة سابقة في هذه الخدمة % (0 = بلا شرط)'), 'min' => 0, 'maxv' => 100, 'default' => 0],
            'sort' => ['number', $L('Order (first matching tier wins)', 'Ordre (le premier palier concordant gagne)', 'الترتيب (أول شريحة مطابقة تُطبَّق)'), 'min' => 0, 'maxv' => 9999, 'default' => 100],
            'active' => ['bool', $L('Active', 'Actif', 'نشط'), 'default' => 1],
        ],
    ],
    'qcm-level-gates' => [
        'table' => 'qcm_level_gates', 'perm' => 'qcm-rules', 'wperm' => 'qcm-tiers', 'actions' => ['update'],
        'title' => $L('Level gate', 'Seuil de niveau', 'عتبة المستوى'), 'order' => 'level',
        'list' => 'id, level AS opens_level, min_prev_pct AS min_score_previous_level, active',
        'fields' => [
            'level' => ['ro', $L('Level that opens', 'Niveau qui s’ouvre', 'المستوى الذي يُفتح')],
            'min_prev_pct' => ['number', $L('Minimum best score % at the previous level of the same service', 'Score minimal % au niveau précédent du même service', 'أدنى أفضل نتيجة % في المستوى السابق من الخدمة نفسها'), 'req' => true, 'min' => 0, 'maxv' => 100, 'default' => 60],
            'active' => ['bool', $L('Gate active (off = the level is open)', 'Seuil actif (désactivé = niveau ouvert)', 'العتبة مفعّلة (إيقاف = المستوى مفتوح)'), 'default' => 1],
        ],
    ],
    'contribution-benefits' => [
        'table' => 'contribution_benefits', 'perm' => 'contributors', 'actions' => ['create', 'update'],
        'title' => $L('Contribution benefit', 'Avantage de contribution', 'ميزة المساهمة'), 'order' => 'sort, id',
        'list' => 'id, code, kind, name_en AS name, units_per_part AS units_per_part, valid_days AS days_valid, active',
        'fields' => [
            'code' => ['text', $L('Code (a-z, 0-9, dash)', 'Code (a-z, 0-9, tiret)', 'الرمز (a-z و0-9 وشرطة)'), 'req' => true, 'create_only' => true, 'max' => 40, 'pattern' => '/^[a-z0-9-]{2,40}$/'],
            'kind' => ['select', $L('Kind', 'Type', 'النوع'), 'options' => ['qcm_credit' => 'qcm_credit (automatic: pays one QCM round)', 'manual' => 'manual (the owner fulfils it)']],
            'name_en' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (إنجليزي)'), 'req' => true, 'max' => 120],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (فرنسي)'), 'req' => true, 'max' => 120],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (عربي)'), 'req' => true, 'max' => 120],
            'body_en' => ['textarea', $L('What it gives (English)', 'Ce que cela donne (anglais)', 'ما تمنحه (إنجليزي)'), 'req' => true, 'max' => 400],
            'body_fr' => ['textarea', $L('What it gives (French)', 'Ce que cela donne (français)', 'ما تمنحه (فرنسي)'), 'req' => true, 'max' => 400],
            'body_ar' => ['textarea', $L('What it gives (Arabic)', 'Ce que cela donne (arabe)', 'ما تمنحه (عربي)'), 'req' => true, 'max' => 400],
            'units_per_part' => ['number', $L('Units granted per part bought', 'Unités accordées par part achetée', 'الوحدات الممنوحة لكل حصة'), 'min' => 0, 'maxv' => 1000, 'step' => 0.1, 'default' => 1],
            'valid_days' => ['number', $L('Days a grant stays usable (0 = no end)', 'Jours de validité (0 = sans fin)', 'أيام صلاحية المنحة (0 = بلا نهاية)'), 'min' => 0, 'maxv' => 3650, 'default' => 365],
            'sort' => ['number', $L('Order', 'Ordre', 'الترتيب'), 'min' => 0, 'maxv' => 999, 'default' => 100],
            'active' => ['bool', $L('Offered with every part', 'Offert avec chaque part', 'يُمنح مع كل حصة'), 'default' => 1],
        ],
    ],
    'team' => [
        // Team access: the ONLY place a team address is created. Sign-in is by password or by e-mailed code (StaffAuth). The password is write-only here:
        // empty keeps the current one, a value is hashed (Argon2id) and never shown, logged or mailed.
        'table' => 'users', 'perm' => 'team', 'actions' => ['create', 'update', 'delete'], 'where' => "role_slug IN ('admin','leader','manager','member')", 'in_use' => $userGuards, 'cascade' => $userCascade,
        'on_create' => fn(array $v, int $uid) => ['email_verified_at' => date('Y-m-d H:i:s')],
        'title' => $L('Team member', 'Membre de l’équipe', 'عضو فريق'), 'order' => 'id DESC',
        'list' => 'id, name, email, role_slug AS role, active, COALESCE(last_login_at, \'\') AS last_login, created_at',
        'fields' => [
            'email' => ['email', $L('Team e-mail (the sign-in address)', 'E-mail d’équipe (adresse de connexion)', 'بريد الفريق (عنوان الدخول)'), 'req' => true, 'max' => 120, 'pattern' => '/^[A-Za-z0-9._%+\-]+@' . preg_quote(\W5D\StaffAuth::domain(), '/') . '$/'],
            'name' => ['text', $L('Name', 'Nom', 'الاسم'), 'req' => true, 'max' => 120],
            'role_slug' => ['select', $L('Role', 'Rôle', 'الدور'), 'req' => true, 'options' => ['admin' => 'admin', 'leader' => 'leader (super manager)', 'manager' => 'manager', 'member' => 'member']],
            'password_hash' => ['password', $L('Password (optional: the e-mailed code always works)', 'Mot de passe (facultatif : le code par e-mail fonctionne toujours)', 'كلمة المرور (اختيارية: الرمز البريدي يعمل دائما)'), 'max' => 200],
            'active' => ['bool', $L('Active (can sign in)', 'Actif (peut se connecter)', 'نشط (يمكنه الدخول)'), 'default' => 1],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\\+?[0-9 ().\\-]{0,20}$/'],
        ],
    ],
    'users' => [
        // password_hash and tokens are never selected, shown or written here.
        // Public accounts only. Team roles (admin/leader/manager/member) are created and changed in the Team menu (e-mail code sign-in),
        // so this screen can neither promote a public account to the team nor edit a team member.
        'table' => 'users', 'perm' => 'users', 'actions' => ['create', 'update', 'delete'], 'where' => "role_slug NOT IN ('admin','leader','manager','member')", 'in_use' => $userGuards, 'cascade' => $userCascade,
        'on_create' => fn(array $v, int $uid) => ['email_verified_at' => date('Y-m-d H:i:s')],
        'title' => $L('User', 'Utilisateur', 'مستخدم'), 'order' => 'id DESC',
        'list' => 'id, name, email, role_slug AS role, lang, active, CASE WHEN email_verified_at IS NULL THEN \'no\' ELSE \'yes\' END AS verified, COALESCE(last_login_at, \'\') AS last_login, created_at',
        'fields' => [
            'email' => ['email', $L('E-mail (set once)', 'E-mail (saisi une fois)', 'البريد (يُدخل مرة واحدة)'), 'req' => true, 'max' => 160, 'pattern' => $pubMail, 'create_only' => true],
            'name' => ['text', $L('Name', 'Nom', 'الاسم'), 'max' => 120],
            'role_slug' => ['select', $L('Role', 'Rôle', 'الدور'), 'req' => true, 'options' => ['contributor' => 'contributor', 'customer' => 'customer', 'user' => 'user']],
            'lang' => ['select', $L('Language', 'Langue', 'اللغة'), 'options' => ['en' => 'en', 'fr' => 'fr', 'ar' => 'ar']],
            'password_hash' => ['password', $L('Password (required for a new account; empty keeps the current one)', 'Mot de passe (obligatoire pour un nouveau compte ; vide = inchangé)', 'كلمة المرور (مطلوبة لحساب جديد؛ الفراغ يُبقي الحالية)'), 'req' => true, 'max' => 200],
            'active' => ['bool', $L('Active', 'Actif', 'نشط'), 'default' => 1],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\\+?[0-9 ().\\-]{0,20}$/'],
        ],
    ],

    // ------------------------------------------------------------------ reference data
    'countries' => [
        // The country code is the key; deletion is refused while regions, applicants or accounts still use it.
        'table' => 'countries', 'pk' => 'rowid', 'no_country' => true, 'perm' => 'countries', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM regions WHERE country_id = (SELECT country_id FROM countries WHERE rowid = ?)', 'SELECT COUNT(*) FROM applicants WHERE country_id = (SELECT country_id FROM countries WHERE rowid = ?)', 'SELECT COUNT(*) FROM users WHERE country_id = (SELECT country_id FROM countries WHERE rowid = ?)'],
        'title' => $L('Country', 'Pays', 'دولة'), 'order' => 'country_id',
        'list' => 'rowid AS id, country_id AS code, iso, name_en AS name, currency, timezone, active, created_at',
        'fields' => [
            'country_id' => ['text', $L('Code (2 letters, set once)', 'Code (2 lettres, saisi une fois)', 'الرمز (حرفان، يُدخل مرة واحدة)'), 'req' => true, 'max' => 2, 'pattern' => '/^[a-z]{2}$/', 'create_only' => true],
            'iso' => ['text', $L('ISO code (2 capital letters)', 'Code ISO (2 majuscules)', 'رمز ISO (حرفان كبيران)'), 'req' => true, 'max' => 2, 'pattern' => '/^[A-Z]{2}$/'],
            'name_en' => ['text', $L('Name', 'Nom', 'الاسم'), 'req' => true, 'max' => 80],
            'currency' => ['text', $L('Currency (3 capital letters)', 'Devise (3 majuscules)', 'العملة (3 أحرف كبيرة)'), 'req' => true, 'max' => 3, 'pattern' => '/^[A-Z]{3}$/'],
            'timezone' => ['text', $L('Time zone', 'Fuseau horaire', 'المنطقة الزمنية'), 'req' => true, 'max' => 60, 'pattern' => '/^[A-Za-z0-9_\/+\-]{3,60}$/'],
            'active' => ['bool', $L('Active', 'Actif', 'نشط'), 'default' => 1],
        ],
    ],
    'regions-hubs' => [
        'table' => 'regions', 'perm' => 'regions', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM applicants WHERE region_id = ?', 'SELECT COUNT(*) FROM users WHERE region_id = ?'],
        'title' => $L('Region or hub', 'Région ou pôle', 'جهة أو مركز'), 'order' => 'name_en',
        'list' => 'id, slug, name_en AS en, name_fr AS fr, name_ar AS ar, quota, active',
        'fields' => [
            'slug' => ['text', $L('Slug (set once)', 'Identifiant (saisi une fois)', 'المعرّف (يُدخل مرة واحدة)'), 'req' => true, 'max' => 60, 'pattern' => '/^[a-z0-9][a-z0-9\-]{1,59}$/', 'create_only' => true],
            'name_en' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (الإنجليزية)'), 'req' => true, 'max' => 80],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (الفرنسية)'), 'max' => 80],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (العربية)'), 'max' => 80],
            'quota' => ['number', $L('Quota', 'Quota', 'الحصة'), 'min' => 0, 'maxv' => 1000000, 'default' => 0],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
        ],
    ],
    // ------------------------------------------------------------------ catalogue (Macro Works and Services, src/Catalog.php)
    'macro-works' => [
        // Built-in macro works can be edited and disabled, never deleted; macro works you add can be deleted while no service uses them.
        'table' => 'catalog_macros', 'perm' => 'catalog', 'actions' => ['create', 'update', 'delete'], 'no_country' => true, 'on_create' => fn(array $v, int $uid): array => ['origin' => 'admin'],
        'in_use' => ["SELECT COUNT(*) FROM catalog_macros WHERE id = ? AND origin = 'file'", "SELECT COUNT(*) FROM catalog_services s JOIN catalog_macros m ON m.slug = s.macro_slug WHERE m.id = ?"],
        'title' => $L('Macro work', 'Macro-œuvre', 'عمل كبير'), 'order' => 'sort_order, id',
        'list' => 'id, slug, name_en AS name, sort_order AS sort, enabled, origin',
        'fields' => [
            'slug' => ['text', $L('Slug (set once)', 'Identifiant (saisi une fois)', 'المعرّف (يُدخل مرة واحدة)'), 'req' => true, 'max' => 40, 'pattern' => '/^[a-z0-9][a-z0-9\-]{1,39}$/', 'create_only' => true],
            'name_en' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (الإنجليزية)'), 'max' => 80, 'req' => true],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (الفرنسية)'), 'max' => 80],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (العربية)'), 'max' => 80],
            'tagline_en' => ['textarea', $L('Tagline (English)', 'Accroche (anglais)', 'الشعار (الإنجليزية)'), 'max' => 400],
            'tagline_fr' => ['textarea', $L('Tagline (French)', 'Accroche (français)', 'الشعار (الفرنسية)'), 'max' => 400],
            'tagline_ar' => ['textarea', $L('Tagline (Arabic)', 'Accroche (arabe)', 'الشعار (العربية)'), 'max' => 400],
            'question_en' => ['textarea', $L('Guiding question (English)', 'Question directrice (anglais)', 'السؤال الموجِّه (الإنجليزية)'), 'max' => 500],
            'question_fr' => ['textarea', $L('Guiding question (French)', 'Question directrice (français)', 'السؤال الموجِّه (الفرنسية)'), 'max' => 500],
            'question_ar' => ['textarea', $L('Guiding question (Arabic)', 'Question directrice (arabe)', 'السؤال الموجِّه (العربية)'), 'max' => 500],
            'unit_en' => ['textarea', $L('Unit of work (English)', 'Unité de travail (anglais)', 'وحدة العمل (الإنجليزية)'), 'max' => 500],
            'unit_fr' => ['textarea', $L('Unit of work (French)', 'Unité de travail (français)', 'وحدة العمل (الفرنسية)'), 'max' => 500],
            'unit_ar' => ['textarea', $L('Unit of work (Arabic)', 'Unité de travail (arabe)', 'وحدة العمل (العربية)'), 'max' => 500],
            'fields_en' => ['textarea', $L('Fields (English)', 'Disciplines (anglais)', 'التخصصات (الإنجليزية)'), 'max' => 500],
            'fields_fr' => ['textarea', $L('Fields (French)', 'Disciplines (français)', 'التخصصات (الفرنسية)'), 'max' => 500],
            'fields_ar' => ['textarea', $L('Fields (Arabic)', 'Disciplines (arabe)', 'التخصصات (العربية)'), 'max' => 500],
            'boundary_en' => ['textarea', $L('Boundary (English)', 'Limite (anglais)', 'الحد (الإنجليزية)'), 'max' => 600],
            'boundary_fr' => ['textarea', $L('Boundary (French)', 'Limite (français)', 'الحد (الفرنسية)'), 'max' => 600],
            'boundary_ar' => ['textarea', $L('Boundary (Arabic)', 'Limite (arabe)', 'الحد (العربية)'), 'max' => 600],
            'why_en' => ['textarea', $L('Why it matters (English)', 'Pourquoi c’est important (anglais)', 'لماذا يهم (الإنجليزية)'), 'max' => 900],
            'why_fr' => ['textarea', $L('Why it matters (French)', 'Pourquoi c’est important (français)', 'لماذا يهم (الفرنسية)'), 'max' => 900],
            'why_ar' => ['textarea', $L('Why it matters (Arabic)', 'Pourquoi c’est important (arabe)', 'لماذا يهم (العربية)'), 'max' => 900],
            'icon' => ['select', $L('Icon', 'Icône', 'الأيقونة'), 'options' => $iconOptions],
            'gradient' => ['select', $L('Colour theme', 'Thème de couleur', 'سمة اللون'), 'options' => $gradients],
            'sort_order' => ['number', $L('Display order', 'Ordre d’affichage', 'ترتيب العرض'), 'min' => 1, 'maxv' => 999, 'default' => 100],
            'enabled' => ['bool', $L('Visible on the site', 'Visible sur le site', 'ظاهر في الموقع'), 'default' => 1],
        ],
    ],
    'services' => [
        // Built-in services can be edited, disabled or set to retired, never deleted; services you add can be deleted while unused.
        'table' => 'catalog_services', 'perm' => 'catalog', 'actions' => ['create', 'update', 'delete'], 'no_country' => true, 'on_create' => fn(array $v, int $uid): array => ['origin' => 'admin'],
        'in_use' => ["SELECT COUNT(*) FROM catalog_services WHERE id = ? AND origin = 'file'", "SELECT COUNT(*) FROM applicants a JOIN catalog_services s ON s.slug = a.service_slug WHERE s.id = ?", "SELECT COUNT(*) FROM cohorts c JOIN catalog_services s ON s.slug = c.service_slug WHERE s.id = ?", "SELECT COUNT(*) FROM teams t JOIN catalog_services s ON s.slug = t.service_slug WHERE s.id = ?"],
        'title' => $L('Service', 'Service', 'خدمة'), 'order' => 'sort_id, id',
        'list' => 'id, sort_id AS num, slug, macro_slug AS macro, tier, status, enabled, origin',
        'fields' => [
            'slug' => ['text', $L('Slug (set once)', 'Identifiant (saisi une fois)', 'المعرّف (يُدخل مرة واحدة)'), 'req' => true, 'max' => 70, 'pattern' => '/^[a-z0-9][a-z0-9\-]{1,69}$/', 'create_only' => true],
            'macro_slug' => ['select', $L('Macro work', 'Macro-œuvre', 'العمل الكبير'), 'req' => true, 'options' => $macrosReq],
            'tier' => ['select', $L('Tier (core counts in the design ceiling)', 'Niveau (le noyau compte dans le plafond de conception)', 'المستوى (الأساسية تُحتسب في السقف التصميمي)'), 'options' => ['core' => 'core', 'extension' => 'extension'], 'default' => 'core'],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['active' => 'active', 'planned' => 'planned', 'draft' => 'draft', 'retired' => 'retired'], 'default' => 'active'],
            'title_en' => ['text', $L('Title (English)', 'Titre (anglais)', 'العنوان (الإنجليزية)'), 'max' => 120, 'req' => true],
            'title_fr' => ['text', $L('Title (French)', 'Titre (français)', 'العنوان (الفرنسية)'), 'max' => 120],
            'title_ar' => ['text', $L('Title (Arabic)', 'Titre (arabe)', 'العنوان (العربية)'), 'max' => 120],
            'short_en' => ['textarea', $L('Short line (English)', 'Phrase courte (anglais)', 'سطر مختصر (الإنجليزية)'), 'max' => 300],
            'short_fr' => ['textarea', $L('Short line (French)', 'Phrase courte (français)', 'سطر مختصر (الفرنسية)'), 'max' => 300],
            'short_ar' => ['textarea', $L('Short line (Arabic)', 'Phrase courte (arabe)', 'سطر مختصر (العربية)'), 'max' => 300],
            'abstract_en' => ['textarea', $L('Abstract (English)', 'Résumé (anglais)', 'الملخص (الإنجليزية)'), 'max' => 700],
            'abstract_fr' => ['textarea', $L('Abstract (French)', 'Résumé (français)', 'الملخص (الفرنسية)'), 'max' => 700],
            'abstract_ar' => ['textarea', $L('Abstract (Arabic)', 'Résumé (arabe)', 'الملخص (العربية)'), 'max' => 700],
            'boundary_en' => ['textarea', $L('Boundary (English)', 'Limite (anglais)', 'الحد (الإنجليزية)'), 'max' => 500],
            'boundary_fr' => ['textarea', $L('Boundary (French)', 'Limite (français)', 'الحد (الفرنسية)'), 'max' => 500],
            'boundary_ar' => ['textarea', $L('Boundary (Arabic)', 'Limite (arabe)', 'الحد (العربية)'), 'max' => 500],
            'evidence_en' => ['textarea', $L('Acceptance evidence (English)', 'Preuve d’acceptation (anglais)', 'دليل القبول (الإنجليزية)'), 'max' => 600],
            'evidence_fr' => ['textarea', $L('Acceptance evidence (French)', 'Preuve d’acceptation (français)', 'دليل القبول (الفرنسية)'), 'max' => 600],
            'evidence_ar' => ['textarea', $L('Acceptance evidence (Arabic)', 'Preuve d’acceptation (arabe)', 'دليل القبول (العربية)'), 'max' => 600],
            'icon' => ['select', $L('Icon', 'Icône', 'الأيقونة'), 'options' => $iconOptions],
            'bg_primary' => ['text', $L('Businesses.group category (e.g. C02)', 'Catégorie Businesses.group (ex. C02)', 'تصنيف Businesses.group (مثل C02)'), 'max' => 6, 'pattern' => '/^[A-Z][0-9]{2}$/'],
            'sort_id' => ['number', $L('Service number (0 = next free)', 'Numéro de service (0 = prochain libre)', 'رقم الخدمة (0 = التالي)'), 'min' => 0, 'maxv' => 9999, 'default' => 0],
            'enabled' => ['bool', $L('Visible on the site', 'Visible sur le site', 'ظاهر في الموقع'), 'default' => 1],
        ],
    ],

    'service-availability' => [
        // Country switch-board for the core services (the service texts themselves are content files in git).
        'table' => 'services_country', 'perm' => 'services', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Service in the country', 'Service dans le pays', 'خدمة في الدولة'), 'order' => 'id',
        'list' => 'id, service_slug AS service, active, seats, leader_id AS leader',
        'fields' => [
            'service_slug' => ['select', $L('Service (set once)', 'Service (saisi une fois)', 'الخدمة (تُدخل مرة واحدة)'), 'req' => true, 'options' => $servicesReq, 'create_only' => true],
            'active' => ['bool', $L('Open', 'Ouvert', 'مفتوحة'), 'default' => 0],
            'seats' => ['number', $L('Seats', 'Places', 'المقاعد'), 'min' => 0, 'maxv' => 100000, 'default' => 0],
            'leader_id' => ['number', $L('Service leader (user id)', 'Responsable du service (id utilisateur)', 'قائد الخدمة (معرّف المستخدم)'), 'min' => 1, 'maxv' => 99999999],
        ],
    ],

    // ------------------------------------------------------------------ people and money
    'contributors' => [
        'table' => 'contributors', 'perm' => 'contributors.read', 'wperm' => 'contributors', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM contributor_orders WHERE contributor_id = ?', 'SELECT COUNT(*) FROM contributor_subscriptions WHERE contributor_id = ?', 'SELECT COUNT(*) FROM payments WHERE contributor_id = ?'],
        'title' => $L('Contributor', 'Contributeur', 'مساهم'), 'order' => 'id DESC',
        'list' => 'id, full_name, email, kind, organisation, (SELECT COUNT(*) FROM contributor_orders o WHERE o.contributor_id = contributors.id) AS orders, (SELECT COALESCE(SUM(o.total),0) FROM contributor_orders o WHERE o.contributor_id = contributors.id) AS pledged, created_at, active',
        'fields' => [
            'email' => ['email', $L('E-mail (set once)', 'E-mail (saisi une fois)', 'البريد (يُدخل مرة واحدة)'), 'req' => true, 'max' => 160, 'create_only' => true],
            'full_name' => ['text', $L('Full name', 'Nom complet', 'الاسم الكامل'), 'req' => true, 'max' => 160],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\+?[0-9 ().\-]{0,20}$/'],
            'organisation' => ['text', $L('Organisation', 'Organisation', 'الجهة'), 'max' => 160],
            'kind' => ['select', $L('Kind', 'Type', 'النوع'), 'options' => ['individual' => 'individual', 'company' => 'company']],
            'lang' => ['select', $L('Language', 'Langue', 'اللغة'), 'options' => ['en' => 'en', 'fr' => 'fr', 'ar' => 'ar']],
            'accepted_limits' => ['bool', $L('Accepted the limits notice', 'A accepté l’avis de limites', 'قبل إشعار الحدود'), 'default' => 0],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'subscriptions' => [
        // Created by the public checkout; the owner can correct, pause, cancel or remove one.
        'table' => 'contributor_subscriptions', 'perm' => 'contributors.read', 'wperm' => 'subscriptions', 'actions' => ['update', 'delete'],
        'title' => $L('Daily subscription', 'Abonnement quotidien', 'اشتراك يومي'), 'order' => 'id DESC',
        'list' => 'id, order_ref AS ref, (SELECT i.full_name FROM contributors i WHERE i.id = contributor_subscriptions.contributor_id) AS contributor, parts_per_day AS parts, macro_slug AS macro, next_charge_on AS next_charge, status, created_at',
        'fields' => [
            'parts_per_day' => ['number', $L('Parts per day', 'Parts par jour', 'الحصص يوميا'), 'req' => true, 'min' => 1, 'maxv' => 1000],
            'macro_slug' => ['select', $L('Macro work', 'Macro-œuvre', 'العمل الكبير'), 'options' => $macros],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['active' => 'active', 'paused' => 'paused', 'cancelled' => 'cancelled']],
            'next_charge_on' => ['date', $L('Next charge on', 'Prochain prélèvement', 'الخصم القادم')],
            'paused_until' => ['date', $L('Paused until', 'En pause jusqu’au', 'متوقف حتى')],
        ],
    ],
    'manager-applications' => [
        'table' => 'manager_applications', 'perm' => 'managers', 'wperm' => 'managers', 'actions' => ['update', 'delete'],
        'title' => $L('Manager application', 'Candidature de manager', 'طلب مدير'), 'order' => 'score DESC, id DESC',
        'list' => 'id, ref, full_name, email, macro_slug AS macro, years, team_size_led AS team, region_slug AS region, score, status, created_at',
        'fields' => [
            'full_name' => ['text', $L('Full name', 'Nom complet', 'الاسم الكامل'), 'req' => true, 'max' => 160],
            'email' => ['email', $L('E-mail', 'E-mail', 'البريد'), 'req' => true, 'max' => 160],
            'phone' => ['text', $L('Phone', 'Téléphone', 'الهاتف'), 'max' => 40, 'pattern' => '/^\+?[0-9 ().\-]{0,20}$/'],
            'macro_slug' => ['select', $L('Macro work', 'Macro-œuvre', 'العمل الكبير'), 'options' => $macros],
            'years' => ['number', $L('Years of experience', 'Années d’expérience', 'سنوات الخبرة'), 'min' => 0, 'maxv' => 80, 'default' => 0],
            'team_size_led' => ['number', $L('Team size led', 'Taille d’équipe dirigée', 'حجم الفريق الذي قاده'), 'min' => 0, 'maxv' => 100000, 'default' => 0],
            'score' => ['number', $L('Score', 'Score', 'النقاط'), 'min' => 0, 'maxv' => 1000, 'default' => 0],
            'motivation' => ['ro', $L('Motivation', 'Motivation', 'الدافع')],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['received' => 'received', 'shortlisted' => 'shortlisted', 'interview' => 'interview', 'accepted' => 'accepted', 'declined' => 'declined']],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'inbox' => [
        'table' => 'contact_messages', 'perm' => 'messages', 'wperm' => 'messages', 'actions' => ['update', 'delete'],
        'title' => $L('Message', 'Message', 'رسالة'), 'order' => 'id DESC',
        'list' => 'id, desk, name, email, subject, substr(body,1,160) AS message, status, created_at',
        'fields' => [
            'name' => ['ro', $L('From', 'De', 'من')],
            'email' => ['ro', $L('E-mail', 'E-mail', 'البريد')],
            'subject' => ['ro', $L('Subject', 'Sujet', 'الموضوع')],
            'body' => ['ro', $L('Message', 'Message', 'الرسالة')],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['new' => 'new', 'read' => 'read', 'answered' => 'answered', 'archived' => 'archived']],
            'note' => ['textarea', $L('Internal note (never shown publicly)', 'Note interne (jamais publique)', 'ملاحظة داخلية (لا تظهر للعامة)'), 'max' => 1000],
        ],
    ],
    'communications' => [
        'table' => 'newsletter_subscribers', 'perm' => 'messages', 'wperm' => 'communications', 'actions' => ['create', 'update', 'delete'],
        'title' => $L('Newsletter subscriber', 'Abonné à la lettre', 'مشترك في النشرة'), 'order' => 'id DESC',
        'list' => "id, email, lang, CASE WHEN unsubscribed_at IS NOT NULL OR lower(email) IN (SELECT lower(email) FROM mail_suppressions) THEN 'unsubscribed' ELSE 'active' END AS state, COALESCE(unsubscribed_at, '') AS unsubscribed_at, created_at",
        'fields' => [
            'email' => ['email', $L('E-mail (set once)', 'E-mail (saisi une fois)', 'البريد (يُدخل مرة واحدة)'), 'req' => true, 'max' => 160, 'create_only' => true],
            'lang' => ['select', $L('Language', 'Langue', 'اللغة'), 'options' => ['en' => 'en', 'fr' => 'fr', 'ar' => 'ar']],
            'unsubscribed_at' => ['date', $L('Unsubscribed on (empty = subscribed)', 'Désabonné le (vide = abonné)', 'ألغى الاشتراك في (فارغ = مشترك)')],
        ],
    ],
    'mail-outbox' => [
        // The send log: entries can be removed (housekeeping) but never created or edited by hand.
        'table' => 'mail_outbox', 'no_country' => true, 'perm' => 'messages', 'wperm' => 'mail-outbox', 'actions' => ['delete'],
        'title' => $L('Mail log entry', 'Entrée du journal d’envoi', 'سجل رسالة'), 'order' => 'id DESC',
        'list' => 'id, to_email AS "to", template, lang, driver, status, substr(COALESCE(error, \'\'),1,120) AS error, created_at',
        'fields' => [],
    ],

    // ------------------------------------------------------------------ new menus
    'contracts' => [
        'table' => 'contracts', 'perm' => 'clients', 'wperm' => 'contracts', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM invoices WHERE contract_id = ?'],
        'title' => $L('Contract', 'Contrat', 'عقد'), 'order' => 'id DESC',
        'list' => 'id, (SELECT c.name FROM clients c WHERE c.id = contracts.client_id) AS client, substr(COALESCE(scope, \'\'),1,80) AS scope, hours, status, created_at',
        'fields' => [
            'client_id' => ['select', $L('Client', 'Client', 'العميل'), 'req' => true, 'options' => $clientsPick],
            'scope' => ['textarea', $L('Scope of work', 'Périmètre', 'نطاق العمل'), 'max' => 2000],
            'hours' => ['number', $L('Hours', 'Heures', 'الساعات'), 'min' => 0, 'maxv' => 1000000, 'default' => 0],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['draft' => 'draft', 'active' => 'active', 'completed' => 'completed', 'cancelled' => 'cancelled']],
        ],
    ],
    'directives' => [
        'table' => 'directives', 'perm' => 'weekly', 'wperm' => 'directives', 'actions' => ['create', 'update', 'delete'],
        'on_create' => fn(array $v, int $uid) => ['created_by' => $uid],
        'title' => $L('Weekly directive', 'Directive hebdomadaire', 'توجيه أسبوعي'), 'order' => 'id DESC',
        'list' => 'id, week_id AS week, service_slug AS service, substr(body,1,120) AS directive, created_by AS by_user, created_at, active',
        'fields' => [
            'week_id' => ['text', $L('Week (YYYY-Www)', 'Semaine (AAAA-Sss)', 'الأسبوع (YYYY-Www)'), 'req' => true, 'max' => 8, 'pattern' => '/^\d{4}-W(0[1-9]|[1-4]\d|5[0-3])$/'],
            'service_slug' => ['select', $L('Service (empty = all)', 'Service (vide = tous)', 'الخدمة (فارغ = الكل)'), 'options' => $services],
            'body' => ['textarea', $L('Directive', 'Directive', 'التوجيه'), 'req' => true, 'max' => 4000],
            'active' => ['bool', $L('Active (untick to disable)', 'Actif (décocher pour désactiver)', 'نشط (ألغِ التحديد للتعطيل)'), 'default' => 1],
        ],
    ],
    // ------------------------------------------------------------------ billing: the four revenue streams (prices are the owner's, never in code)
    'engagements' => [
        'table' => 'service_engagements', 'perm' => 'billing', 'wperm' => 'engagements', 'actions' => ['create', 'update', 'delete'],
        'in_use' => ['SELECT COUNT(*) FROM milestones WHERE engagement_id = ?'], 'editable_if' => "status IN ('draft','active')",
        'on_create' => fn(array $v, int $uid) => ['ref' => 'ENG-' . strtoupper(bin2hex(random_bytes(4))), 'created_by' => $uid],
        'title' => $L('Service engagement', 'Mission de service', 'مهمة خدمة'), 'order' => 'id DESC',
        'list' => 'id, ref, title, client_name AS client, client_email AS email, status, (SELECT COUNT(*) FROM milestones m WHERE m.engagement_id = service_engagements.id) AS milestones, created_at',
        'fields' => [
            'title' => ['text', $L('Project title', 'Titre du projet', 'عنوان المشروع'), 'req' => true, 'max' => 160],
            'scope' => ['textarea', $L('Scope (what is delivered, what is not)', 'Périmètre (ce qui est livré, ce qui ne l’est pas)', 'النطاق (ما يُسلَّم وما لا يُسلَّم)'), 'max' => 3000],
            'client_name' => ['text', $L('Client name', 'Nom du client', 'اسم العميل'), 'max' => 120],
            'client_email' => ['email', $L('Client e-mail (invoices go here)', 'E-mail du client (les factures y sont envoyées)', 'بريد العميل (تُرسل الفواتير إليه)'), 'req' => true, 'max' => 160],
            'status' => ['select', $L('Status', 'Statut', 'الحالة'), 'options' => ['draft' => 'draft', 'active' => 'active', 'completed' => 'completed', 'cancelled' => 'cancelled']],
        ],
    ],
    'milestones' => [
        'table' => 'milestones', 'perm' => 'billing', 'wperm' => 'milestones', 'actions' => ['create', 'update'], 'editable_if' => "status = 'planned'",
        'title' => $L('Milestone', 'Jalon', 'مرحلة'), 'order' => 'id DESC',
        'list' => 'id, engagement_id AS engagement, title, amount, due_on, status',
        'fields' => [
            'engagement_id' => ['select', $L('Engagement', 'Mission', 'المهمة'), 'req' => true, 'create_only' => true, 'options' => $pick("SELECT id, title || ' (' || ref || ')' AS label FROM service_engagements WHERE status IN ('draft','active') ORDER BY id DESC LIMIT 300", '#%d %s')],
            'title' => ['text', $L('Milestone', 'Jalon', 'المرحلة'), 'req' => true, 'max' => 160],
            'description' => ['textarea', $L('Acceptance criteria (what the reviewer checks)', 'Critères d’acceptation (ce que le relecteur vérifie)', 'معايير القبول (ما يفحصه المراجع)'), 'max' => 2000],
            'amount' => ['number', $L('Amount', 'Montant', 'المبلغ'), 'req' => true, 'min' => 0, 'maxv' => 1000000000, 'step' => '0.01'],
            'due_on' => ['date', $L('Due date', 'Échéance', 'تاريخ الاستحقاق')],
        ],
    ],
    'plans' => [
        'table' => 'plans', 'perm' => 'billing', 'wperm' => 'plans', 'actions' => ['create', 'update'],
        'on_create' => fn(array $v, int $uid) => [],
        'title' => $L('Subscription plan', 'Formule d’abonnement', 'باقة اشتراك'), 'order' => 'sort, id',
        'list' => 'id, code, name_en AS name, price AS per_month, price_year AS per_year, seats_included AS seats, seat_price AS extra_seat, pipeline_access AS pipeline, weekly_reports AS weekly, quote_only AS quote, active',
        'fields' => [
            'code' => ['text', $L('Code (a-z, 0-9, dash)', 'Code (a-z, 0-9, tiret)', 'الرمز (a-z و0-9 وشرطة)'), 'req' => true, 'create_only' => true, 'max' => 30, 'pattern' => '/^[a-z0-9-]{2,30}$/'],
            'name_en' => ['text', $L('Name (English)', 'Nom (anglais)', 'الاسم (إنجليزي)'), 'req' => true, 'max' => 60],
            'name_fr' => ['text', $L('Name (French)', 'Nom (français)', 'الاسم (فرنسي)'), 'req' => true, 'max' => 60],
            'name_ar' => ['text', $L('Name (Arabic)', 'Nom (arabe)', 'الاسم (عربي)'), 'req' => true, 'max' => 60],
            'price' => ['number', $L('Price per month (0 = not sold online)', 'Prix par mois (0 = non vendu en ligne)', 'السعر شهريا (0 = غير معروض للبيع)'), 'min' => 0, 'maxv' => 100000000, 'step' => '0.01', 'default' => 0],
            'price_year' => ['number', $L('Price per year (0 = no yearly billing)', 'Prix par an (0 = pas de facturation annuelle)', 'السعر سنويا (0 = بلا فوترة سنوية)'), 'min' => 0, 'maxv' => 100000000, 'step' => '0.01', 'default' => 0],
            'seats_included' => ['number', $L('Seats included', 'Sièges inclus', 'المقاعد المشمولة'), 'min' => 1, 'maxv' => 500, 'default' => 1],
            'seat_price' => ['number', $L('Price of each extra seat per month', 'Prix de chaque siège supplémentaire par mois', 'سعر كل مقعد إضافي شهريا'), 'min' => 0, 'maxv' => 100000000, 'step' => '0.01', 'default' => 0],
            'pipeline_access' => ['bool', $L('Includes pipeline access (anonymous counts of certified people)', 'Inclut l’accès au vivier (effectifs anonymes de personnes certifiées)', 'يشمل الوصول إلى الخط (أعداد مجهولة للمعتمدين)')],
            'weekly_reports' => ['bool', $L('Includes weekly review reports', 'Inclut les rapports hebdomadaires de relecture', 'يشمل تقارير المراجعة الأسبوعية')],
            'quote_only' => ['bool', $L('Quote only (no buy button: the partners desk answers)', 'Sur devis (pas de bouton d’achat : le bureau des partenaires répond)', 'عرض سعر فقط (بلا زر شراء: يردّ مكتب الشركاء)')],
            'active' => ['bool', $L('Shown on the public Plans page', 'Affichée sur la page publique des formules', 'تظهر في صفحة الباقات العامة')],
            'sort' => ['number', $L('Order', 'Ordre', 'الترتيب'), 'min' => 0, 'maxv' => 999, 'default' => 0],
            'note' => ['textarea', $L('Short note shown on the plan, English (optional)', 'Courte note affichée sur la formule, anglais (facultatif)', 'ملاحظة قصيرة تظهر على الباقة، إنجليزي (اختياري)'), 'max' => 300],
            'note_fr' => ['textarea', $L('Short note shown on the plan, French (optional)', 'Courte note affichée sur la formule, français (facultatif)', 'ملاحظة قصيرة تظهر على الباقة، فرنسي (اختياري)'), 'max' => 300],
            'note_ar' => ['textarea', $L('Short note shown on the plan, Arabic (optional)', 'Courte note affichée sur la formule, arabe (facultatif)', 'ملاحظة قصيرة تظهر على الباقة، عربي (اختياري)'), 'max' => 300],
        ],
    ],
    'cert-fees' => [
        'table' => 'cert_fees', 'perm' => 'billing', 'wperm' => 'cert-fees', 'actions' => ['create', 'update'],
        'title' => $L('Certification fee', 'Frais de certification', 'رسوم اعتماد'), 'order' => 'sort, id',
        'list' => 'id, name, name_fr, name_ar, kind, level, amount, (SELECT r.name FROM qcm_rules r WHERE r.id = cert_fees.rule_id) AS grants_pass_for, active',
        'fields' => [
            'name' => ['text', $L('Name shown to the person (English)', 'Nom affiché à la personne (anglais)', 'الاسم الظاهر للشخص (إنجليزي)'), 'req' => true, 'max' => 100],
            'name_fr' => ['text', $L('Name shown to the person (French)', 'Nom affiché à la personne (français)', 'الاسم الظاهر للشخص (فرنسي)'), 'req' => true, 'max' => 100],
            'name_ar' => ['text', $L('Name shown to the person (Arabic)', 'Nom affiché à la personne (arabe)', 'الاسم الظاهر للشخص (عربي)'), 'req' => true, 'max' => 100],
            'kind' => ['select', $L('Kind', 'Type', 'النوع'), 'options' => ['assessment' => 'assessment (one-time)', 'certification' => 'certification (one-time)', 'recertification' => 're-certification']],
            'level' => ['number', $L('Level (0 = any)', 'Niveau (0 = tous)', 'المستوى (0 = أي)'), 'min' => 0, 'maxv' => 9, 'default' => 0],
            'amount' => ['number', $L('Amount (0 = off)', 'Montant (0 = désactivé)', 'المبلغ (0 = متوقف)'), 'min' => 0, 'maxv' => 100000000, 'step' => '0.01', 'default' => 0],
            'rule_id' => ['select', $L('Paying unlocks one pass for this QCM round (optional)', 'Payer débloque un accès à cette session QCM (facultatif)', 'الدفع يفتح تصريحا لهذه الجولة (اختياري)'), 'options' => $pick('SELECT id, name AS label FROM qcm_rules ORDER BY id LIMIT 200', '#%d %s')],
            'active' => ['bool', $L('Offered to people now', 'Proposé maintenant', 'معروض الآن')],
            'sort' => ['number', $L('Order', 'Ordre', 'الترتيب'), 'min' => 0, 'maxv' => 999, 'default' => 0],
        ],
    ],
    'placements' => [
        'table' => 'placements', 'perm' => 'billing', 'wperm' => 'placements', 'actions' => ['create', 'update'], 'editable_if' => "status = 'proposed'",
        'on_create' => fn(array $v, int $uid) => ['ref' => 'PLC-' . strtoupper(bin2hex(random_bytes(4))), 'created_by' => $uid],
        'title' => $L('Placement', 'Placement', 'تعيين'), 'order' => 'id DESC',
        'list' => 'id, ref, title, contract_value, rate_pct, status',
        'fields' => [
            'kind' => ['select', $L('Kind', 'Type', 'النوع'), 'options' => ['supervised_work' => 'supervised work', 'enterprise_talent' => 'enterprise talent contract']],
            'client_id' => ['select', $L('Client (must have an e-mail)', 'Client (doit avoir un e-mail)', 'العميل (يجب أن يملك بريدا)'), 'req' => true, 'options' => $clientsPick],
            'contract_id' => ['select', $L('Contract (optional)', 'Contrat (facultatif)', 'العقد (اختياري)'), 'options' => $contractsPick],
            'title' => ['text', $L('What was matched', 'Ce qui a été mis en relation', 'ما جرت مطابقته'), 'req' => true, 'max' => 160],
            'talent_name' => ['text', $L('Person or team placed (internal)', 'Personne ou équipe placée (interne)', 'الشخص أو الفريق (داخلي)'), 'max' => 120],
            'contract_value' => ['number', $L('Contract value the commission applies to', 'Valeur du contrat sur laquelle s’applique la commission', 'قيمة العقد التي تُحتسب عليها العمولة'), 'req' => true, 'min' => 0, 'maxv' => 1000000000, 'step' => '0.01'],
            'rate_pct' => ['number', $L('Commission % (empty = the default rate from Variables)', 'Commission % (vide = taux par défaut des Variables)', 'نسبة العمولة % (فارغ = النسبة الافتراضية من المتغيرات)'), 'min' => 0, 'maxv' => 100, 'step' => '0.01'],
        ],
    ],
];
