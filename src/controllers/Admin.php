<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{ACL, Catalog, ApiGuide, Auth, Funding, Gateways, StaffAuth, Content, Crud, Csrf, DB, Dash, Env, Pricing, Request, Response, Rollup, Variables, ViewEnv};

/** Owner portal. Mounted at /{ADMIN_URL_PATH}. Every action re-checks session, permission and CSRF. */
final class Admin
{
    /** status values an admin may set, per table (whitelist) */
    private const STATUSES = [
        'manager_applications' => ['received', 'shortlisted', 'interview', 'accepted', 'declined'],
        'contact_messages' => ['new', 'read', 'answered', 'archived'],
        'contributor_subscriptions' => ['active', 'paused', 'cancelled'],
    ];
    private const STATUS_PERM = ['manager_applications' => 'managers', 'contact_messages' => 'messages', 'contributor_subscriptions' => 'contributors.read'];

    public static function page(string $view, array $data, int $status = 200): Response
    {
        ViewEnv::share('canonicalPath', '/');
        $role = Auth::role();
        $data += ['menus' => ACL::menus($role), 'menuGroups' => ACL::groups($role), 'user' => Auth::user(), 'title' => 'W5D', 'active' => ''];
        return Response::html(view($view, $data), $status)->withHeaders(['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store']);
    }

    public static function flash(string $kind, string $msg): void { $_SESSION['_admin_flash'] = ['kind' => $kind, 'msg' => $msg]; }

    public static function audit(string $action, string $subject = '', string $detail = ''): void
    {
        try { DB::insert('audit_log', ['country_id' => 'tn', 'actor' => (string)(Auth::user()['name'] ?? 'system'), 'action' => $action, 'subject' => $subject, 'detail' => mb_substr($detail, 0, 1000)]); } catch (\Throwable) {}
    }

    /* ================= auth ================= */
    public static function login(Request $q): Response
    {
        if (Auth::check()) return Response::redirect(admin_url());
        $err = null; $step = 'email'; $email = (string)($_SESSION['staff_pending'] ?? '');
        $expired = !empty($_SESSION['_staff_expired']); unset($_SESSION['_staff_expired']);
        $m = fn(string $en, string $fr, string $ar) => t(['en' => $en, 'fr' => $fr, 'ar' => $ar]);
        if ($q->isPost()) {
            $do = (string)($q->post['do'] ?? 'request');
            if (!Csrf::check($q)) $err = __('msg.csrf');
            elseif ($do === 'reset') { unset($_SESSION['staff_pending']); $email = ''; }
            elseif ($do === 'password') {
                $email = StaffAuth::normalize((string)($q->post['email'] ?? ''));
                if (!StaffAuth::isStaffEmail($email)) $err = $m('Use your @' . StaffAuth::domain() . ' e-mail address.', 'Utilisez votre adresse e-mail @' . StaffAuth::domain() . '.', 'استخدم بريدك @' . StaffAuth::domain() . '.');
                elseif (\W5D\Integrations::captcha($q, 'admin') !== null) $err = t(\W5D\Integrations::message());
                else {
                    $who = StaffAuth::verifyPassword($email, (string)($q->post['password'] ?? ''), $q->ip());
                    if ($who) { unset($_SESSION['staff_pending']); $land = StaffAuth::signIn($who, $email); self::audit('login.password', $email, $who['role']); return Response::redirect($land); }
                    $err = $m('Wrong e-mail or password. You can also ask for a code by e-mail.', 'E-mail ou mot de passe incorrect. Vous pouvez aussi demander un code par e-mail.', 'البريد أو كلمة المرور غير صحيحة. يمكنك أيضا طلب رمز بالبريد.');
                }
                $step = 'email';
            }
            elseif ($do === 'request') {
                $email = StaffAuth::normalize((string)($q->post['email'] ?? ''));
                if (!StaffAuth::isStaffEmail($email)) $err = $m('Use your @' . StaffAuth::domain() . ' e-mail address.', 'Utilisez votre adresse e-mail @' . StaffAuth::domain() . '.', 'استخدم بريدك @' . StaffAuth::domain() . '.');
                elseif (\W5D\Integrations::captcha($q, 'admin') !== null) $err = t(\W5D\Integrations::message());
                else {
                    $r = StaffAuth::request($email, $q->ip(), lang());
                    if ($r['ok']) { $_SESSION['staff_pending'] = $email; $step = 'code'; }
                    else $err = $r['error'] === 'rate' ? $m('Too many requests. Wait a few minutes and try again.', 'Trop de demandes. Patientez quelques minutes.', 'طلبات كثيرة. انتظر بضع دقائق.') : $m('The service is temporarily unavailable.', 'Le service est momentanément indisponible.', 'الخدمة غير متاحة مؤقتا.');
                }
            } elseif ($do === 'verify') {
                $step = 'code';
                if ($email === '') { $step = 'email'; $err = $m('Start again: enter your e-mail address.', 'Recommencez : saisissez votre adresse e-mail.', 'ابدأ من جديد: أدخل بريدك.'); }
                else {
                    $who = StaffAuth::verify($email, (string)($q->post['code'] ?? ''), $q->ip());
                    if ($who) { unset($_SESSION['staff_pending']); $land = StaffAuth::signIn($who, $email); self::audit('login.code', $email, $who['role']); return Response::redirect($land); }
                    $err = $m('This code is wrong, expired or already used. Ask for a new one.', 'Ce code est faux, expiré ou déjà utilisé. Demandez-en un nouveau.', 'الرمز خاطئ أو منتهٍ أو مستعمل. اطلب رمزا جديدا.');
                }
            }
            if ($email !== '' && $do !== 'reset' && $do !== 'password' && $step === 'email' && !$err) $step = 'code';
        } elseif ($email !== '') $step = 'code';
        return self::page('admin.login', ['title' => __('admin.login'), 'error' => $err, 'step' => $step, 'email' => $email, 'masked' => $email !== '' ? StaffAuth::mask($email) : '', 'expired' => $expired, 'ttl' => StaffAuth::ttlMinutes()]);
    }

    public static function logout(Request $q): Response
    {
        if (Csrf::check($q)) Auth::logout();
        return Response::redirect(admin_url('login'));
    }

    /* ================= command center ================= */
    private static function count(string $sql, array $p = []): int { try { return (int)DB::val($sql, $p); } catch (\Throwable) { return 0; } }

    public static function dashboard(Request $q): Response
    {
        if ($r = Auth::require('dashboard')) return $r;
        $dbOk = DB::available();
        $k = [];
        $recentOrders = $topManagers = $series = [];
        if ($dbOk) {
            $k = [
                'contributors' => self::count('SELECT COUNT(*) FROM contributors'),
                'orders' => self::count('SELECT COUNT(*) FROM contributor_orders'),
                'pledged_total' => (float)DB::val('SELECT COALESCE(SUM(total),0) FROM contributor_orders'),
                'subs_active' => self::count("SELECT COUNT(*) FROM contributor_subscriptions WHERE status='active'"),
                'subs_paused' => self::count("SELECT COUNT(*) FROM contributor_subscriptions WHERE status='paused'"),
                'parts_day' => self::count("SELECT COALESCE(SUM(parts_per_day),0) FROM contributor_subscriptions WHERE status='active'"),
                'mgr_new' => self::count("SELECT COUNT(*) FROM manager_applications WHERE status='received'"),
                'mgr_all' => self::count('SELECT COUNT(*) FROM manager_applications'),
                'inbox_new' => self::count("SELECT COUNT(*) FROM contact_messages WHERE status='new'"),
                'newsletter' => self::count('SELECT COUNT(*) FROM newsletter_subscribers'),
                'applicants' => self::count('SELECT COUNT(*) FROM applicants'),
                'elig' => self::count('SELECT COUNT(*) FROM eligibility_checks'),
            ];
            $recentOrders = DB::all('SELECT o.ref, o.parts_per_day, o.days, o.total, o.status, o.created_at, i.full_name FROM contributor_orders o JOIN contributors i ON i.id=o.contributor_id ORDER BY o.id DESC LIMIT 8');
            $topManagers = DB::all("SELECT ref, full_name, macro_slug, years, team_size_led, score, status FROM manager_applications WHERE status IN ('received','shortlisted') ORDER BY score DESC, id DESC LIMIT 8");
            $rows = DB::all("SELECT substr(created_at,1,10) AS d, COUNT(*) AS n, COALESCE(SUM(total),0) AS s FROM contributor_orders WHERE created_at >= date('now','-13 day') GROUP BY d");
            $by = array_column($rows, null, 'd');
            for ($i = 13; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $series[] = ['d' => $d, 'n' => (int)($by[$d]['n'] ?? 0), 's' => (float)($by[$d]['s'] ?? 0)]; }
        }
        return self::page('admin.dashboard', ['title' => 'Command Center', 'active' => 'command-center', 'db' => $dbOk, 'k' => $k, 'recentOrders' => $recentOrders, 'topManagers' => $topManagers, 'series' => $series,
            'desk' => Dash::desk(Auth::role()), 'price' => Variables::get('price'), 'rollup' => Rollup::kpis(), 'd' => Variables::get('d'), 'flash' => $_SESSION['_admin_flash'] ?? null, 'canSeed' => Auth::can('system')]);
    }

    /* ================= generic menu ================= */
    public static function menu(Request $q): Response
    {
        $slug = (string)($q->params['menu'] ?? '');
        $menu = null;
        foreach (ACL::matrix()['menus'] as $m) if ($m['slug'] === $slug) $menu = $m;
        if (!$menu) return Response::html(view('pages.404', ['title' => '404']), 404);
        if ($r = Auth::require($menu['perm'])) return $r;
        $custom = match ($slug) { 'invoices' => Bills::vInvoices(), 'my-invoices' => Bills::vMine(), 'plan-subscriptions' => Bills::vPlanSubs(), 'milestones' => Bills::vMilestones(), 'placements' => Bills::vPlacements(), 'images' => Media::view(), 'company-status' => Company::view(), 'documents' => Library::view($q), 'content' => PageText::view($q), 'database' => Infra::vDatabase($q), 'cloud-storage' => Infra::vCloud($q), 'cache-manager' => Caches::view(), 'w5d-analytics' => Stats::view($q), 'site-messages' => Messages::view($q), default => null };
        $view = $custom ?? (Crud::has($slug) ? self::vCrud($slug) : match ($slug) {
            'progressive-pricing' => self::vPricing(),
            'qcm-bank' => Programs::vBank($q),
            'qcm-review' => Programs::vReview(),
            'affiliates' => Programs::vAffiliates(),
            'certificates' => Programs::vCertificates(),
            'manager-applications' => self::vTable('SELECT id, ref, full_name, email, macro_slug AS macro, years, team_size_led AS team, region_slug AS region, score, status, created_at FROM manager_applications ORDER BY score DESC, id DESC LIMIT 300', 'manager_applications'),
            'subscriptions' => self::vTable('SELECT s.id, s.order_ref AS ref, i.full_name, i.email, s.parts_per_day AS parts, s.macro_slug AS macro, s.next_charge_on AS next_charge, s.status, s.created_at FROM contributor_subscriptions s JOIN contributors i ON i.id=s.contributor_id ORDER BY s.id DESC LIMIT 300', 'contributor_subscriptions'),
            'payments-d17' => self::vPayments(),
            'payment-methods' => self::vPayMethods(),
            'integrations' => self::vIntegrations(),
            'funding' => Funds::view(),
            'mail-outbox' => self::vTable('SELECT id, to_email AS "to", template, lang, driver, status, substr(COALESCE(error, \'\'),1,120) AS error, created_at FROM mail_outbox ORDER BY id DESC LIMIT 300'),
            'inbox' => self::vTable('SELECT id, desk, name, email, subject, substr(body,1,160) AS message, status, created_at FROM contact_messages ORDER BY id DESC LIMIT 300', 'contact_messages'),
            'contributors' => self::vTable('SELECT i.id, i.full_name, i.email, i.kind, i.organisation, COUNT(o.id) AS orders, COALESCE(SUM(o.total),0) AS pledged, i.created_at FROM contributors i LEFT JOIN contributor_orders o ON o.contributor_id=i.id GROUP BY i.id ORDER BY pledged DESC LIMIT 300'),
            'applicants' => self::vTable('SELECT id, full_name, email, macro_slug AS macro, service_slug AS service, diploma, status, created_at FROM applicants ORDER BY id DESC LIMIT 300'),
            'communications' => self::vTable("SELECT 'newsletter' AS list, n.email, n.lang, CASE WHEN n.unsubscribed_at IS NOT NULL OR s.email IS NOT NULL THEN 'unsubscribed' ELSE 'active' END AS state, COALESCE(n.unsubscribed_at, s.created_at, '') AS unsubscribed_at, COALESCE(s.source, '') AS source, n.created_at FROM newsletter_subscribers n LEFT JOIN mail_suppressions s ON lower(s.email)=lower(n.email) UNION ALL SELECT 'suppression', s.email, '', 'unsubscribed', s.created_at, s.source || ' / ' || s.scope, s.created_at FROM mail_suppressions s WHERE lower(s.email) NOT IN (SELECT lower(email) FROM newsletter_subscribers) ORDER BY 7 DESC LIMIT 300"),
            'audit' => self::vTable('SELECT id, actor, action, subject, detail, created_at FROM audit_log ORDER BY id DESC LIMIT 300'),
            'services' => self::vList(array_map(fn($s) => ['#' => $s['id'], 'slug' => $s['slug'], 'macro' => $s['macro'], 'title' => t($s['title'], 'en'), 'cohort' => $s['cohort'], 'diploma' => $s['diploma']], array_values(Content::all('services'))), ['note' => 'Source of truth: data/content/services/*.json (read-only here; edit JSON, then run bin/sync-content.php).']),
            'projects' => self::vList(array_map(fn($p) => ['#' => $p['id'], 'slug' => $p['slug'], 'status' => $p['status'], 'dated' => $p['status_date'] ?? '', 'name' => t($p['name'], 'en')], array_values(Content::all('projects'))), ['note' => 'Source: data/content/projects/*.json. Status changes are dated and must carry evidence.']),
            'regions-hubs' => self::vList(array_map(fn($r) => ['#' => $r['order'] ?? '', 'slug' => $r['slug'], 'en' => t($r['name'], 'en'), 'fr' => t($r['name'], 'fr'), 'ar' => t($r['name'], 'ar')], Content::file('countries/tn.json')['regions'] ?? [])),
            'content' => self::vList(array_map(fn($p) => ['slug' => $p['slug'], 'title' => t($p['title'], 'en'), 'sections' => count($p['sections'] ?? []), 'robots' => $p['robots'] ?? 'index,follow'], array_values(Content::all('pages'))), ['note' => 'Pages are JSON section lists rendered by blocks. Edit data/content/pages/*.json.']),
            'variables' => self::vVariables(),
            'system' => self::vSystem(),
            'setup-guide' => self::vSetup(),
            'api-docs' => self::vApi($q),
            // Operational screens backed by the platform tables (read-only lists; never expose secrets).
            'countries' => self::vTable('SELECT country_id AS id, iso, name_en AS name, currency, timezone, active, created_at FROM countries ORDER BY country_id'),
            'campaigns' => self::vTable('SELECT id, country_id AS country, name, channel, utm, daily_quota AS quota, active FROM campaigns ORDER BY id DESC LIMIT 300'),
            'verification' => self::vTable('SELECT v.id, v.country_id AS country, a.full_name AS applicant, v.kind, v.result, v.reviewer_id AS reviewer, v.created_at FROM verifications v LEFT JOIN applicants a ON a.id = v.applicant_id ORDER BY v.id DESC LIMIT 300'),
            'academies' => self::vTable('SELECT id, country_id AS country, service_slug AS service, level, starts_on, seats FROM cohorts ORDER BY starts_on DESC, id DESC LIMIT 300'),
            'teams' => self::vTable('SELECT t.id, t.country_id AS country, t.name, t.service_slug AS service, t.manager_id AS manager, t.cap, (SELECT COUNT(*) FROM team_members m WHERE m.team_id = t.id) AS members FROM teams t ORDER BY t.id DESC LIMIT 300'),
            'weekly' => self::vTable('SELECT w.id, w.week_id AS week, a.full_name AS member, w.service_slug AS service, w.units, w.status, substr(COALESCE(w.evidence, \'\'),1,100) AS evidence, w.created_at FROM weekly_reports w LEFT JOIN applicants a ON a.id = w.applicant_id ORDER BY w.id DESC LIMIT 300'),
            'clients' => self::vTable('SELECT c.id, c.country_id AS country, c.name, c.email, (SELECT COUNT(*) FROM contracts k WHERE k.client_id = c.id) AS contracts, c.created_at FROM clients c ORDER BY c.id DESC LIMIT 300'),
            'quality' => self::vTable('SELECT q.id, q.country_id AS country, a.full_name AS applicant, q.service_slug AS service, substr(COALESCE(q.task, \'\'),1,100) AS task, q.status, q.reviewer_id AS reviewer, q.created_at FROM cert_submissions q LEFT JOIN applicants a ON a.id = q.applicant_id ORDER BY q.id DESC LIMIT 300'),
            'payroll' => self::vTable('SELECT id, country_id AS country, period, posts, amount, status FROM payroll_runs ORDER BY period DESC, id DESC LIMIT 300'),
            'support' => self::vTable('SELECT id, country_id AS country, subject, requester, status, due_at, created_at FROM tickets ORDER BY id DESC LIMIT 300'),
            // password_hash and tokens are deliberately NOT selected.
            'users' => self::vTable('SELECT id, name, email, role_slug AS role, lang, active, CASE WHEN email_verified_at IS NULL THEN \'no\' ELSE \'yes\' END AS verified, COALESCE(last_login_at, \'\') AS last_login, created_at FROM users ORDER BY id DESC LIMIT 300'),
            'reports' => self::vTable('SELECT day, country_id AS country, macro_slug AS macro, registered, verified, certified, reports_submitted AS submitted, reports_approved AS approved FROM rollups_daily ORDER BY day DESC, macro_slug LIMIT 300'),
            'compliance' => self::vTable('SELECT id, country_id AS country, subject_ref AS subject, purpose, granted, created_at FROM consents ORDER BY id DESC LIMIT 300'),
            default => ['kind' => 'preview'],
        });
        return self::page('admin.menu', ['title' => t($menu['label']), 'active' => $slug, 'menu' => $menu, 'v' => $view, 'flash' => $_SESSION['_admin_flash'] ?? null, 'back' => $slug]);
    }

    /* ================= CRUD with ACL (config/resources.php, src/Crud.php) ================= */
    private static function uid(): int { return (int)(Auth::user()['id'] ?? 0); }

    private static function vCrud(string $slug): array
    {
        if (in_array($slug, ['macro-works', 'services'], true)) Catalog::seed();
        $d = Crud::def($slug); $role = Auth::role();
        try { $rows = Crud::rows($slug, $role, self::uid()); } catch (\Throwable $e) { return ['kind' => 'crud', 'rows' => [], 'error' => $e->getMessage(), 'slug' => $slug, 'can' => [], 'def' => $d]; }
        $scoped = Crud::scopeCol($role, $d) !== null;
        return ['kind' => 'crud', 'rows' => $rows, 'slug' => $slug, 'def' => $d, 'can' => Crud::allowed($role, $slug), 'scoped' => $scoped, 'declared' => $d['actions']];
    }

    /** Resolve the menu + resource and re-check read and action perms; returns [menu, def] or a Response. */
    private static function crudGate(string $slug, string $action): array|Response
    {
        $menu = null;
        foreach (ACL::matrix()['menus'] as $m) if ($m['slug'] === $slug) $menu = $m;
        if (!$menu || !Crud::has($slug)) return Response::html(view('pages.404', ['title' => '404']), 404);
        if ($r = Auth::require($menu['perm'])) return $r;
        if (!Crud::can(Auth::role(), $slug, $action)) {
            self::audit('crud.denied', $slug, $action);
            return self::page('admin.forbidden', ['title' => 'Forbidden', 'active' => ''], 403);
        }
        return [$menu, Crud::def($slug)];
    }

    private static function crudForm(Request $q, string $slug, ?int $id): Response
    {
        $g = self::crudGate($slug, $id ? 'update' : 'create');
        if ($g instanceof Response) return $g;
        [$menu, $d] = $g;
        $row = null;
        if ($id) {
            $row = Crud::find($slug, $id, Auth::role(), self::uid()); if (!$row) return Response::html(view('pages.404', ['title' => '404']), 404);
            if (!Crud::editable($slug, $id)) { self::flash('error', 'This record is locked: it has already been invoiced or closed.'); return Response::redirect(admin_url($slug . '/')); }
        }
        $res = self::page('admin.crud-form', ['title' => t($menu['label']), 'active' => $slug, 'menu' => $menu, 'def' => $d, 'slug' => $slug, 'row' => $row, 'errors' => $_SESSION['_errors'] ?? [], 'flash' => $_SESSION['_admin_flash'] ?? null, 'role' => Auth::role()]);
        unset($_SESSION['_errors'], $_SESSION['_old']);
        return $res;
    }

    public static function crudNew(Request $q): Response { return self::crudForm($q, (string)($q->params['menu'] ?? ''), null); }
    public static function crudEdit(Request $q): Response { return self::crudForm($q, (string)($q->params['menu'] ?? ''), (int)($q->params['id'] ?? 0)); }

    public static function crudSave(Request $q): Response
    {
        $slug = (string)($q->params['menu'] ?? '');
        $id = (int)($q->post['id'] ?? 0);
        $g = self::crudGate($slug, $id ? 'update' : 'create');
        if ($g instanceof Response) return $g;
        [, $d] = $g;
        $list = admin_url($slug . '/');
        $form = $id ? admin_url($slug . '/' . $id . '/edit/') : admin_url($slug . '/new/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($list); }
        $role = Auth::role(); $uid = self::uid();
        if ($id && !Crud::find($slug, $id, $role, $uid)) { self::flash('error', __('ux.crud_missing')); return Response::redirect($list); }
        if ($id && !Crud::editable($slug, $id)) { self::flash('error', 'This record is locked: it has already been invoiced or closed.'); return Response::redirect($list); }
        [$vals, $err] = Crud::validate($d, $q->post, $role, $uid, $id === 0);
        if ($err) {
            $_SESSION['_errors'] = $err;
            $_SESSION['_old'] = array_map(fn($v) => is_scalar($v) ? (string)$v : '', array_diff_key(array_intersect_key($q->post, $d['fields']), array_flip(Crud::secretFields($d))));
            foreach ($d['fields'] as $n => $f) if ($f[0] === 'bool') $_SESSION['_old'][$n] = ($q->post[$n] ?? '') === '1' ? '1' : '0';
            self::flash('error', __('ux.crud_invalid'));
            return Response::redirect($form);
        }
        try {
            if ($id) { Crud::update($slug, $id, $vals, $role, $uid); self::audit('crud.update', $d['table'] . '#' . $id, json_encode(Crud::redact($d, $vals), JSON_UNESCAPED_UNICODE) ?: ''); self::flash('ok', __('ux.crud_updated')); }
            else { $nid = Crud::create($slug, $vals, $uid); self::audit('crud.create', $d['table'] . '#' . $nid, json_encode(Crud::redact($d, $vals), JSON_UNESCAPED_UNICODE) ?: ''); self::flash('ok', __('ux.crud_created')); }
        } catch (\Throwable $e) { self::flash('error', __('ux.crud_failed')); }
        if (Catalog::touches($d['table'])) { Content::forget(); Variables::reset(); }
        return Response::redirect($list);
    }

    public static function crudDelete(Request $q): Response
    {
        $slug = (string)($q->params['menu'] ?? '');
        $g = self::crudGate($slug, 'delete');
        if ($g instanceof Response) return $g;
        [, $d] = $g;
        $list = admin_url($slug . '/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($list); }
        $id = (int)($q->post['id'] ?? 0);
        if ($d['table'] === 'users' && $id > 0) { // nobody removes the account they are signed in with
            $me = strtolower((string)(Auth::user()['email'] ?? $_SESSION['acct']['email'] ?? ''));
            $row = DB::one('SELECT email FROM users WHERE id = ?', [$id]);
            if ($row && (strtolower((string)$row['email']) === $me || (Auth::role() !== 'owner' && $id === self::uid()))) { self::flash('error', __('ux.crud_self')); return Response::redirect($list); }
        }
        try {
            if ($id > 0 && Crud::delete($slug, $id, Auth::role(), self::uid())) { if (Catalog::touches($d['table'])) { Content::forget(); Variables::reset(); } self::audit('crud.delete', $d['table'] . '#' . $id); self::flash('ok', __('ux.crud_deleted')); }
            else self::flash('error', __('ux.crud_missing'));
        } catch (\Throwable $e) { self::flash('error', __('ux.crud_in_use')); }
        return Response::redirect($list);
    }

    private static function vTable(string $sql, ?string $statusTable = null): array
    {
        try { $rows = DB::available() ? DB::all($sql) : []; } catch (\Throwable $e) { return ['kind' => 'table', 'rows' => [], 'error' => $e->getMessage()]; }
        return ['kind' => 'table', 'rows' => $rows, 'status_table' => $statusTable, 'statuses' => $statusTable ? self::STATUSES[$statusTable] : []];
    }

    private static function vPayments(): array
    {
        try {
            $rows = DB::available() ? DB::all('SELECT p.id, p.ref, p.order_ref, COALESCE(i.full_name, v.name) AS full_name, COALESCE(i.email, v.email) AS email, v.number AS invoice, p.method, p.provider_ref, p.gateway_status, p.amount, p.currency, p.sender_gsm, p.txn_ref, p.status, p.note, p.verified_by, p.created_at FROM payments p LEFT JOIN contributors i ON i.id = p.contributor_id LEFT JOIN invoices v ON v.id = p.invoice_id ORDER BY (p.status = \'pending\' AND p.txn_ref IS NOT NULL) DESC, p.id DESC LIMIT 300') : [];
        } catch (\Throwable $e) { return ['kind' => 'payments', 'rows' => [], 'error' => $e->getMessage()]; }
        return ['kind' => 'payments', 'rows' => $rows, 'enabled' => \W5D\Payments::enabled(), 'gsm' => \W5D\Payments::gsm()];
    }

    private static function vPayMethods(): array
    {
        $defs = \W5D\Gateways::all();
        return \W5D\SettingsForm::view($defs, 'pay', admin_url('payment-methods/save'),
            'Switch each payment method on or off and enter its keys. A method is offered to buyers only when it is ON and every required field is filled. Secrets are stored encrypted, are never shown again and never appear in the change log; leave a secret box empty to keep the stored value. Online methods settle only after the provider confirms the payment to this server (the browser return and the webhook are only hints).',
            ['held' => array_values(array_filter(array_keys($defs), fn($id) => \W5D\Gateways::heldForRegistry((string)$id))), 'site' => \W5D\Env::baseUrl(), 'pending' => self::count("SELECT COUNT(*) FROM payments WHERE status = 'pending' AND provider_ref IS NOT NULL")]);
    }

    public static function savePayMethods(Request $q): Response
    {
        if ($r = Auth::require('payment-methods')) return $r;
        $back = admin_url('payment-methods/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $note = trim((string)($q->post['note'] ?? ''));
        if (mb_strlen($note) < 10) { self::flash('error', 'A reason of at least 10 characters is required: every change is logged with your name and the date.'); return Response::redirect($back); }
        [$n, $errs] = \W5D\SettingsForm::save(\W5D\Gateways::all(), 'pay', $q->post, (string)(Auth::user()['name'] ?? 'owner'), $note);
        if ($n) self::audit('payment-methods.save', '', $n . ' setting(s) · ' . $note);
        self::flash($errs ? 'error' : 'ok', ($n ? $n . ' change(s) saved. ' : 'Nothing changed. ') . ($errs ? 'Not saved or not enabled: ' . implode('; ', $errs) . '.' : ''));
        return Response::redirect($back);
    }

    /** Owner setup guide: live state only (set / empty / ok), never a secret value. */
    private static function vSetup(): array
    {
        $set = fn(string $k): bool => trim((string)Env::get($k, '')) !== '';
        $keys = ['OWNER_EMAIL', 'STAFF_EMAIL_DOMAIN', 'APP_URL', 'ADMIN_URL_PATH', 'MAIL_DRIVER', 'MAIL_HOST', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS', 'MAIL_FOOTER_ADDRESS',
            'PAYMENT_MODE', 'PAYMENT_D17_ENABLED', 'PAYMENT_D17_GSM', 'VAT_MATRICULE_FISCAL', 'FUNDING_MODE', 'F1_AUTO_ENTREPRENEUR_ENABLED', 'F2_SPONSORSHIP_ENABLED', 'F4_PRE_SOLD_CREDITS_ENABLED',
            'F5_STARTUP_ACT_APPLICATION', 'ADS_STATUS', 'RNE_BUDGET_TND', 'OAUTH_GOOGLE_CLIENT_ID', 'OAUTH_GOOGLE_CLIENT_SECRET'];
        $state = [];
        foreach ($keys as $k) $state[$k] = $set($k);
        $pay = [];
        foreach (Gateways::all() as $id => $def) $pay[$id] = ['name' => $def['name'], 'kind' => $def['kind'], 'on' => Gateways::on($id), 'ready' => Gateways::enabled($id), 'missing' => Gateways::missing($id)];
        $lf = (string)Variables::get('company.legal_form');
        return ['kind' => 'setup', 'env' => $state, 'driver' => (string)Env::get('MAIL_DRIVER', 'log'), 'prod' => Env::get('APP_ENV', 'production') === 'production', 'channels' => Funding::all(), 'pay' => $pay,
            'legal_form' => in_array($lf, ['pending', 'auto_entrepreneur', 'company'], true) ? $lf : 'pending', 'payment_mode' => (string)Env::get('PAYMENT_MODE', 'demo'), 'tokens' => Funding::tokens(),
            'domain' => StaffAuth::domain(), 'owner' => StaffAuth::mask(StaffAuth::ownerEmail())];
    }

    private static function vIntegrations(): array
    {
        $defs = \W5D\Integrations::all();
        return \W5D\SettingsForm::view($defs, 'int', admin_url('integrations/save'),
            'Switch each third-party service on or off and enter its identifiers. A service goes live only when it is ON and every required field is valid. Measurement services (Google Analytics, Tag Manager, Google Ads, Meta Pixel) are written into the HTML of public pages so Google can detect them, but they store nothing until the visitor accepts the cookie banner (Consent Mode v2 starts denied), and they never run on this portal, the account area, payment pages or the unsubscribe page. Search-engine verification tokens have no switch: a valid token is published as soon as you save it. The Content-Security-Policy opens each service\'s domains only while it is live. reCAPTCHA is checked on the server for every public form; its secret key is stored encrypted and never shown again. Every change is logged with your reason.',
            ['site' => \W5D\Env::baseUrl()]);
    }

    public static function saveIntegrations(Request $q): Response
    {
        if ($r = Auth::require('integrations')) return $r;
        $back = admin_url('integrations/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $note = trim((string)($q->post['note'] ?? ''));
        if (mb_strlen($note) < 10) { self::flash('error', 'A reason of at least 10 characters is required: every change is logged with your name and the date.'); return Response::redirect($back); }
        [$n, $errs] = \W5D\SettingsForm::save(\W5D\Integrations::all(), 'int', $q->post, (string)(Auth::user()['name'] ?? 'owner'), $note);
        if ($n) self::audit('integrations.save', '', $n . ' setting(s) · ' . $note);
        self::flash($errs ? 'error' : 'ok', ($n ? $n . ' change(s) saved. ' : 'Nothing changed. ') . ($errs ? 'Not saved or not enabled: ' . implode('; ', $errs) . '.' : ''));
        return Response::redirect($back);
    }

    /** Verify or reject a D17 payment (permission: payments). Audited; the buyer is e-mailed and notified. */
    public static function reviewPayment(Request $q): Response
    {
        if ($r = Auth::require('payments')) return $r;
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect(admin_url('payments-d17/')); }
        return Accounts::review($q, fn(string $a, string $s = '', string $d = '') => self::audit($a, $s, $d));
    }

    /** API documentation for the signed-in role, inside the portal (owner can open every audience's guide). */
    private static function vApi(Request $q): array
    {
        $role = Auth::role();
        $tabs = $role === 'owner' ? ['owner', 'admin', 'leader', 'manager', 'member', 'contributor', 'customer', 'user', 'developer'] : [$role, 'developer'];
        $as = (string)($q->query['as'] ?? $role);
        if (!in_array($as, $tabs, true)) $as = $role;
        return ['kind' => 'api', 'guide' => ApiGuide::build($as, $role), 'tabs' => $tabs, 'as' => $as, 'tab_base' => admin_url('api-docs/'), 'role' => $role];
    }

    private static function vList(array $rows, array $extra = []): array { return ['kind' => 'table', 'rows' => $rows, 'readonly' => true] + $extra; }

    private static function vVariables(): array
    {
        $def = Variables::leaves(Variables::defaults());
        $cur = Variables::leaves(Variables::all());
        $ov = [];
        try { if (DB::available()) foreach (DB::all('SELECT path, value, changed_by, changed_at FROM variable_overrides') as $r) $ov[$r['path']] = $r; } catch (\Throwable) {}
        $groups = [];
        foreach ($def as $path => $d) {
            [$g] = explode('.', $path, 2);
            $groups[$g][] = ['path' => $path, 'tok' => '{' . '{ ' . $path . ' }' . '}', 'default' => $d, 'value' => $cur[$path] ?? $d, 'overridden' => isset($ov[$path]), 'by' => $ov[$path]['changed_by'] ?? '', 'at' => $ov[$path]['changed_at'] ?? '',
                'editable' => Variables::editable($path), 'type' => is_int($d) ? 'int' : (is_float($d) ? 'float' : (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$d) ? 'date' : 'text'))];
        }
        $derived = [];
        foreach (Variables::leaves(Variables::get('d', [])) as $k => $x) $derived[] = ['token' => '{' . '{ d.' . $k . ' }' . '}', 'value' => $x];
        $hist = [];
        try { if (DB::available()) $hist = DB::all('SELECT changed_at, changed_by, path, old_value, new_value, note FROM variable_audit ORDER BY id DESC LIMIT 40'); } catch (\Throwable) {}
        return ['kind' => 'variables', 'groups' => $groups, 'derived' => $derived, 'hist' => $hist];
    }

    public static function saveVariables(Request $q): Response
    {
        if ($r = Auth::require('variables')) return $r;
        $back = admin_url('variables/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $note = trim((string)($q->post['note'] ?? ''));
        if (mb_strlen($note) < 10) { self::flash('error', 'A reason of at least 10 characters is required: every change is logged with your name and the date.'); return Response::redirect($back); }
        $def = Variables::leaves(Variables::defaults());
        $cur = Variables::leaves(Variables::all());
        $in = is_array($q->post['v'] ?? null) ? $q->post['v'] : [];
        $reset = is_array($q->post['reset'] ?? null) ? $q->post['reset'] : [];
        $who = (string)(Auth::user()['name'] ?? 'owner');
        $changed = 0; $errs = [];
        foreach ($def as $path => $d) {
            $key = str_replace('.', '__', $path);
            if (!Variables::editable($path)) continue;
            if (isset($reset[$key])) {
                if (DB::val('SELECT COUNT(*) FROM variable_overrides WHERE path = ?', [$path])) {
                    DB::q('DELETE FROM variable_overrides WHERE path = ?', [$path]);
                    DB::insert('variable_audit', ['path' => $path, 'old_value' => (string)($cur[$path] ?? ''), 'new_value' => (string)$d, 'changed_by' => $who, 'note' => 'reset to default: ' . mb_substr($note, 0, 400)]);
                    $changed++;
                }
                continue;
            }
            if (!array_key_exists($key, $in)) continue;
            $raw = trim((string)$in[$key]);
            if ($raw === (string)($cur[$path] ?? '')) continue;
            $val = Variables::cast($d, $raw);
            if ($val === null) { $errs[] = $path; continue; }
            if (str_starts_with($path, 'flags.') && !in_array($val, [0, 1], true)) { $errs[] = $path . ' (use 0 or 1)'; continue; }
            if ((is_int($d) || is_float($d)) && $val < 0) { $errs[] = $path . ' (negative)'; continue; }
            if ($path === 'experts.span_cap' && $val < (int)($cur['experts.span_design'] ?? 10)) { $errs[] = $path . ' (cap below design span)'; continue; }
            DB::q('INSERT INTO variable_overrides(path, value, changed_by, note) VALUES (?,?,?,?) ON CONFLICT(path) DO UPDATE SET value = excluded.value, changed_by = excluded.changed_by, changed_at = CURRENT_TIMESTAMP, note = excluded.note', [$path, (string)$val, $who, mb_substr($note, 0, 500)]);
            DB::insert('variable_audit', ['path' => $path, 'old_value' => (string)($cur[$path] ?? ''), 'new_value' => (string)$val, 'changed_by' => $who, 'note' => mb_substr($note, 0, 500)]);
            $changed++;
        }
        if ($changed) self::audit('variables.save', 'variable_overrides', $changed . ' change(s) · ' . $note);
        Variables::reset();
        if ($errs) self::flash('error', 'Not saved (invalid value): ' . implode(', ', array_slice($errs, 0, 8)) . ($changed ? ". {$changed} other change(s) were saved." : '.'));
        else self::flash('ok', $changed ? "{$changed} change(s) saved, logged and live on every page." : 'Nothing changed.');
        return Response::redirect($back);
    }

    private static function vSystem(): array
    {
        $mig = []; try { $mig = array_column(DB::all('SELECT name FROM schema_migrations ORDER BY name'), 'name'); } catch (\Throwable) {}
        $dbFile = ROOT . '/storage/' . basename((string)Env::get('DB_DATABASE', 'w5d.sqlite'));
        $rows = [
            ['check' => 'PHP', 'value' => PHP_VERSION], ['check' => 'Database', 'value' => DB::available() ? 'connected (' . DB::driver() . (DB::config()['name'] ? ': ' . DB::config()['name'] : '') . ')' : 'unavailable'],
            ['check' => 'Migrations', 'value' => implode(', ', $mig) ?: 'none'], ['check' => 'Payment mode', 'value' => (string)Env::get('PAYMENT_MODE', 'demo')], ['check' => 'D17 (Tunisia)', 'value' => \W5D\Payments::enabled() ? 'enabled → ' . \W5D\Payments::gsm() : 'disabled'], ['check' => 'Mail driver', 'value' => (string)Env::get('MAIL_DRIVER', 'log') . (Env::get('MAIL_DRIVER', 'log') === 'smtp' ? ' → ' . Env::get('MAIL_HOST', '?') : '')], ['check' => 'APP_URL', 'value' => (string)(Env::get('APP_URL') ?: 'EMPTY (derived from request)')], ['check' => 'APP_ENV', 'value' => (string)Env::get('APP_ENV', '?')],
            ['check' => 'storage/ writable', 'value' => is_writable(ROOT . '/storage') ? 'yes' : 'NO'], ['check' => 'Content', 'value' => Content::count('services') . ' services · ' . Content::count('projects') . ' projects · ' . Content::count('pages') . ' pages'],
            ['check' => 'Image library (gd + WebP / zip)', 'value' => (\W5D\Images::gdOk() ? 'gd+WebP ready' : 'gd/WebP MISSING: pictures cannot be converted') . ' · ' . (\W5D\Images::zipOk() ? 'zip ready' : 'zip missing: single pictures only')],
            ['check' => 'Scheduled jobs', 'value' => (function (): string { $c = \W5D\Cron::status(); return 'CRON_MODE=' . \W5D\Cron::mode() . ' · ' . $c['text'] . ($c['level'] === 'ok' ? '' : ' · fix: one crontab line */5 * * * * php ' . ROOT . '/bin/cron.php, or CRON_MODE=web / request (docs/INSTALL.md, No cron on this host)'); })()],
            ['check' => 'Installer files', 'value' => ($left = \W5D\SysCheck::installerFiles()) ? 'STILL ON THE SERVER: ' . implode(', ', $left) . ' · delete them now that the site is installed' : 'removed'],
            ['check' => 'Compiled assets', 'value' => is_file(ROOT . '/htdocs/assets/_base/css/tailwind.css') ? 'present' : 'missing (run tools/build.mjs)'],
        ];
        return ['kind' => 'system', 'rows' => $rows, 'can_seed' => Auth::can('system')];
    }

    private static function vPricing(): array
    {
        $v = Variables::all();
        $hist = []; try { $hist = DB::available() ? DB::all("SELECT changed_by, changed_at, alpha, beta, p_prog, p_time, cap, note FROM pricing_audit WHERE country_id='tn' ORDER BY id DESC LIMIT 20") : []; } catch (\Throwable) {}
        return ['kind' => 'pricing', 'k' => $v['pricing'], 'snap' => Pricing::snapshot($v), 'curve' => Pricing::curve(10), 'hist' => $hist, 'base' => $v['money']['base_day']];
    }

    /* ================= actions ================= */
    public static function publishPricing(Request $q): Response
    {
        if ($r = Auth::require('pricing')) return $r;
        $back = admin_url('progressive-pricing/');
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $in = fn(string $k) => $q->post[$k] ?? '';
        $lim = ['alpha' => [0, 5], 'beta' => [0, 5], 'p_prog' => [0.5, 5], 'p_time' => [0.5, 5], 'cap' => [1, 10]];
        $row = [];
        foreach ($lim as $k => [$lo, $hi]) {
            $x = $in($k);
            if (!is_numeric($x) || (float)$x < $lo || (float)$x > $hi) { self::flash('error', "$k must be a number from $lo to $hi."); return Response::redirect($back); }
            $row[$k] = (float)$x;
        }
        $note = trim((string)$in('note'));
        if (mb_strlen($note) < 10) { self::flash('error', 'A reason of at least 10 characters is required: every price change is audited and public.'); return Response::redirect($back); }
        DB::insert('pricing_audit', ['country_id' => 'tn', 'changed_by' => (string)Auth::user()['name']] + $row + ['note' => mb_substr($note, 0, 500)]);
        self::audit('pricing.publish', 'pricing_audit', json_encode($row) . ' · ' . $note);
        Variables::reset();
        self::flash('ok', 'Published. The new function is live on /pricing/, /api/price.json and the checkout.');
        return Response::redirect($back);
    }

    public static function setStatus(Request $q): Response
    {
        $t = (string)($q->post['table'] ?? ''); $st = (string)($q->post['status'] ?? ''); $id = (int)($q->post['id'] ?? 0);
        $back = (string)($q->post['back'] ?? '');
        $to = preg_match('/^[a-z\-]+$/', $back) ? admin_url($back . '/') : admin_url();
        if (!isset(self::STATUSES[$t])) return Response::redirect($to);
        if ($r = Auth::require(self::STATUS_PERM[$t])) return $r;
        if (!Csrf::check($q)) { self::flash('error', __('msg.csrf')); return Response::redirect($to); }
        if (!in_array($st, self::STATUSES[$t], true) || $id < 1) return Response::redirect($to);
        DB::q("UPDATE $t SET status = ? WHERE id = ?", [$st, $id]);
        self::audit('status.set', "$t#$id", $st);
        self::flash('ok', "$t #$id → $st");
        return Response::redirect($to);
    }

    /** Seed or purge clearly-marked demo data (emails @example.test). Never touches rollups, so public KPIs stay honest. */
    public static function seed(Request $q): Response
    {
        if ($r = Auth::require('system')) return $r;
        if (!Csrf::check($q)) return Response::redirect(admin_url());
        $act = (string)($q->post['do'] ?? 'seed');
        if ($act === 'purge') {
            foreach (['contributor_subscriptions' => "contributor_id IN (SELECT id FROM contributors WHERE email LIKE '%@example.test')", 'contributor_orders' => "contributor_id IN (SELECT id FROM contributors WHERE email LIKE '%@example.test')", 'contributors' => "email LIKE '%@example.test'", 'manager_applications' => "email LIKE '%@example.test'", 'contact_messages' => "email LIKE '%@example.test'", 'newsletter_subscribers' => "email LIKE '%@example.test'", 'applicants' => "email LIKE '%@example.test'"] as $tb => $w) DB::q("DELETE FROM $tb WHERE $w");
            self::audit('demo.purge'); self::flash('ok', 'Demo data removed.');
            return Response::redirect(admin_url());
        }
        if (self::count("SELECT COUNT(*) FROM contributors WHERE email LIKE '%@example.test'") > 0) { self::flash('error', 'Demo data already present. Purge first.'); return Response::redirect(admin_url()); }
        $names = ['Amel Trabelsi', 'Karim Ben Salah', 'Sonia Mansouri', 'Yassine Gharbi', 'Leila Haddad', 'Omar Jebali', 'Ines Chaabane', 'Mehdi Ayari', 'Rania Bouazizi', 'Slim Khelifi', 'Nour Hamdi', 'Walid Sassi'];
        $i = 0;
        foreach ($names as $n) {
            $i++;
            $x = Checkout::core(['full_name' => $n, 'email' => 'contributor' . $i . '@example.test', 'kind' => $i % 4 === 0 ? 'company' : 'individual', 'parts_per_day' => (string)(1 + ($i * 3) % 9), 'days' => (string)(($i % 3 + 1) * 30), 'start_on' => date('Y-m-d', strtotime('+' . ($i % 5 + 1) . ' day')), 'cadence' => 'daily', 'macro' => Forms::MACROS[$i % 5], 'accept' => '1'], $i % 3 === 0 ? 'checkout' : 'subscription');
            if ($x['ok']) DB::q("UPDATE contributor_orders SET created_at = datetime('now', ?) WHERE ref = ?", ['-' . ($i % 12) . ' day', $x['data']['ref']]);
        }
        $govs = array_column(Content::file('countries/tn.json')['regions'] ?? [], 'slug');
        $scen = 'I would set a clear weekly rubric, ask for evidence on every report, escalate blockers before the deadline, and give written feedback; sampled reviews would be documented honestly.';
        foreach (['Hela Kacem' => [9, 40], 'Fares Mejri' => [4, 8], 'Dorra Ferchichi' => [12, 25], 'Anis Zouari' => [2, 0], 'Maryem Bejaoui' => [7, 15], 'Tarek Rezgui' => [15, 60]] as $n => [$yrs, $team]) {
            $i++;
            Forms::coreManager(['name' => $n, 'email' => 'manager' . $i . '@example.test', 'region' => $govs[$i % max(1, count($govs))] ?? 'tunis', 'macro' => Forms::MACROS[$i % 5], 'years' => (string)$yrs, 'team' => (string)$team, 'profile' => 'https://example.test/' . $i, 'motivation' => 'I want to build a verifiable, honest delivery culture for graduates in my region and have led similar programmes.', 'scenario' => $scen, 'accept' => '1']);
        }
        foreach (['contributors' => 'Is the 5% sampling fixed?', 'managers' => 'How is a team of ten formed?', 'press' => 'Can we quote the design equation?', 'partners' => 'Co-funding a cohort in Kasserine'] as $desk => $subj) {
            Forms::coreContact(['name' => 'Demo Sender', 'email' => 'sender' . (++$i) . '@example.test', 'desk' => $desk, 'subject' => $subj, 'message' => 'Demo message: ' . $subj . ' Please reply with the public source.']);
        }
        foreach (range(1, 5) as $j) DB::insert('newsletter_subscribers', ['country_id' => 'tn', 'email' => "news$j@example.test", 'lang' => ['en', 'fr', 'ar'][$j % 3]]);
        self::audit('demo.seed', '', 'contributors, orders, subscriptions, manager applications, messages');
        self::flash('ok', 'Demo data seeded (all @example.test). Public KPIs are unchanged: rollups are never seeded.');
        return Response::redirect(admin_url());
    }
}
