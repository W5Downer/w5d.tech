<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Account, Affiliate, ApiGuide, Auth, Billing, Csrf, DB, Dash, Env, Gateways, Integrations, Mail, OAuth, Payments, RateLimit, Request, Response, Secret, Session, Variables, ViewEnv};

/** Public accounts: sign in/up, e-mail verification, password reset, social login, user dashboard, D17 payment page. */
final class Accounts
{
    public static function m(string $en, string $fr, string $ar): array { return ['en' => $en, 'fr' => $fr, 'ar' => $ar]; }
    public static function flash(string $kind, array $msg): void { Session::flash('acct', ['kind' => $kind, 'msg' => $msg]); }

    public static function page(Request $q, string $view, array $data = [], int $status = 200): Response
    {
        ViewEnv::share('canonicalPath', rtrim($q->path, '/') . '/');
        $html = view($view, $data + ['errors' => $_SESSION['_errors'] ?? [], 'robots' => 'noindex,nofollow', 'flash' => Session::flash('acct'), 'devLink' => $_SESSION['_dev_link'] ?? null]);
        unset($_SESSION['_errors'], $_SESSION['_old'], $_SESSION['_dev_link']);
        return Response::html($html, $status)->withHeaders(['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store']);
    }

    /** True when the request comes from the sign-in/register modal (site.js sends X-W5D-Modal: 1). */
    private static function modal(): bool { return ($_SERVER['HTTP_X_W5D_MODAL'] ?? '') === '1'; }

    public static function jsonOut(array $data, int $status = 200): Response
    {
        return new Response((string)json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $status, ['Content-Type' => 'application/json; charset=utf-8', 'Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex, nofollow']);
    }

    /** Modal requests get JSON instead of the redirect-after-post: success => {ok, redirect|message}; failure => 422 {errors}. */
    private static function wrap(Response $r): Response
    {
        if (!self::modal() || $r->status < 300 || $r->status >= 400) return $r;
        $f = Session::flash('acct');
        return self::jsonOut(['ok' => true, 'redirect' => (string)($r->headers['Location'] ?? ''), 'message' => $f ? t($f['msg']) : null, 'kind' => $f['kind'] ?? 'ok']);
    }

    public static function bounce(Request $q, string $back, array $errors): Response
    {
        if (self::modal()) {
            $out = [];
            foreach ($errors as $k => $v) $out[$k] = is_array($v) ? t($v) : (string)$v;
            return self::jsonOut(['ok' => false, 'errors' => $out, 'resend' => $_SESSION['_resend'] ?? null], 422);
        }
        $_SESSION['_errors'] = $errors;
        $_SESSION['_old'] = array_map(fn($v) => is_scalar($v) ? (string)$v : '', array_diff_key($q->post, ['_csrf' => 1, 'website' => 1, 'password' => 1, 'password2' => 1, 'current' => 1]));
        return Response::redirect(url($back));
    }

    /** Guard buckets that an anonymous visitor can submit: these require the reCAPTCHA token when it is enabled. */
    public const CAPTCHA_BUCKETS = ['acct-login', 'acct-register', 'acct-resend', 'acct-forgot', 'acct-reset-set'];

    public static function guard(Request $q, string $bucket, string $back, int $max = 10, int $win = 600): ?Response
    {
        if (!Csrf::check($q)) return self::bounce($q, $back, ['_form' => self::m('Session expired. Reload and try again.', 'Session expirée. Rechargez et réessayez.', 'انتهت الجلسة. أعد التحميل وحاول مجددا.')]);
        if (!empty($q->post['website'])) return Response::redirect(url($back));
        if (!DB::available()) return self::bounce($q, $back, ['_form' => self::m('The service is temporarily unavailable.', 'Le service est momentanément indisponible.', 'الخدمة غير متاحة مؤقتا.')]);
        if (!RateLimit::hit($bucket . ':' . $q->ip(), $max, $win)) return self::bounce($q, $back, ['_form' => self::m('Too many attempts. Try again later.', 'Trop de tentatives. Réessayez plus tard.', 'محاولات كثيرة. حاول لاحقا.')]);
        // reCAPTCHA only on the forms an anonymous visitor can reach; signed-in actions (profile, QCM, payouts…) are CSRF + session protected.
        if (in_array($bucket, self::CAPTCHA_BUCKETS, true) && Integrations::captcha($q) !== null) return self::bounce($q, $back, ['_form' => Integrations::message()]);
        return null;
    }

    private static function nextQ(?string $n): string { return $n ? '?next=' . rawurlencode($n) : ''; }

    /* ======================= sign in ======================= */
    public static function login(Request $q): Response { return self::wrap(self::loginCore($q)); }

    private static function loginCore(Request $q): Response
    {
        if (Account::signedIn()) return Response::redirect(Account::check() ? Account::home(Account::user()) : admin_url());
        $next = Account::safeNext((string)$q->input('next', ''));
        $back = '/account/login/' . self::nextQ($next);
        if (!$q->isPost()) return self::page($q, 'account.auth', ['mode' => 'login', 'next' => $next, 'title' => __('acct.login'), 'providers' => OAuth::enabled(), 'resend' => $_SESSION['_resend'] ?? null]);
        if ($r = self::guard($q, 'acct-login', $back, 20, 900)) return $r;
        $id = trim((string)($q->post['identifier'] ?? '')); $pw = (string)($q->post['password'] ?? '');
        $bad = ['_form' => self::m('Wrong e-mail or password.', 'E-mail ou mot de passe incorrect.', 'البريد أو كلمة المرور غير صحيحة.')];
        $teamMsg = self::m('Team members sign in with their @' . \W5D\StaffAuth::domain() . ' address and a password or an e-mailed code: use the team sign-in page.', 'L’équipe se connecte avec son adresse @' . \W5D\StaffAuth::domain() . ' et un mot de passe ou un code reçu par e-mail : utilisez la page de connexion équipe.', 'يسجّل الفريق الدخول بعنوان @' . \W5D\StaffAuth::domain() . ' ورمز يصل بالبريد: استخدم صفحة دخول الفريق.');
        if ($id !== '' && \W5D\StaffAuth::isStaffEmail($id)) return self::bounce($q, $back, ['_form' => $teamMsg]); // no password path exists for team addresses; the sign-in URL is never printed here
        $email = mb_strtolower($id);
        if (!RateLimit::hit('acct-login-e:' . sha1($email), 8, 900)) return self::bounce($q, $back, ['_form' => self::m('Too many attempts. Try again later.', 'Trop de tentatives. Réessayez plus tard.', 'محاولات كثيرة. حاول لاحقا.')]);
        $u = filter_var($email, FILTER_VALIDATE_EMAIL) ? Account::byEmail($email) : null;
        if ($u && Account::isTeam($u)) return self::bounce($q, $back, ['_form' => $teamMsg]);
        if (!$u || !$u['password_hash'] || !password_verify($pw, $u['password_hash'])) { usleep(250000); return self::bounce($q, $back, $bad); }
        if (!(int)$u['active']) return self::bounce($q, $back, ['_form' => self::m('This account is disabled. Contact the desk.', 'Ce compte est désactivé. Contactez le bureau.', 'هذا الحساب معطّل. تواصل مع المكتب.')]);
        if (!$u['email_verified_at'] && Env::bool('AUTH_REQUIRE_VERIFIED', true)) {
            $_SESSION['_resend'] = $email;
            return self::bounce($q, $back, ['_form' => self::m('Confirm your e-mail first: open the link we sent you.', 'Confirmez d’abord votre e-mail : ouvrez le lien que nous vous avons envoyé.', 'أكّد بريدك أولا: افتح الرابط الذي أرسلناه إليك.')]);
        }
        if (password_needs_rehash($u['password_hash'], defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT)) DB::q('UPDATE users SET password_hash = ? WHERE id = ?', [Account::hash($pw), $u['id']]);
        unset($_SESSION['_resend']);
        Account::login($u, !empty($q->post['remember']));
        return Response::redirect($next ? url($next) : Account::home($u));
    }

    public static function logout(Request $q): Response
    {
        if (Csrf::check($q)) Account::logout();
        return Response::redirect(url('/'));
    }

    /** GET /account/modal/{login|register}: the sign-in or register form as an HTML fragment for the dialog (fresh CSRF, `next` kept). */
    public static function modalForm(Request $q): Response
    {
        $mode = (string)($q->params['mode'] ?? '');
        if (!in_array($mode, ['login', 'register'], true) || Account::signedIn()) return Response::html('', 204)->withHeaders(['Cache-Control' => 'no-store']);
        $next = Account::safeNext((string)$q->input('next', ''));
        $html = view('partials.auth-modal', ['mode' => $mode, 'next' => $next, 'providers' => OAuth::enabled(), 'errors' => [], 'resend' => null, 'flash' => Session::flash('acct')]);
        return Response::html($html)->withHeaders(['Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex, nofollow']);
    }

    /* ======================= register + verify ======================= */
    public static function register(Request $q): Response { return self::wrap(self::registerCore($q)); }

    private static function registerCore(Request $q): Response
    {
        if (Account::signedIn()) return Response::redirect(Account::home(Account::user()));
        $next = Account::safeNext((string)$q->input('next', ''));
        $back = '/account/register/' . self::nextQ($next);
        if (!$q->isPost()) return self::page($q, 'account.auth', ['mode' => 'register', 'title' => __('acct.register'), 'providers' => OAuth::enabled(), 'next' => $next]);
        if ($r = self::guard($q, 'acct-register', $back, 8, 3600)) return $r;
        $e = [];
        Forms::required($q->post, ['name'], $e);
        $email = Forms::email($q->post, 'email', $e);
        if ($email !== '' && \W5D\StaffAuth::isStaffEmail($email)) $e['email'] = self::m('Addresses @' . \W5D\StaffAuth::domain() . ' are for the team and cannot be used for a public account.', 'Les adresses @' . \W5D\StaffAuth::domain() . ' sont réservées à l’équipe et ne peuvent pas servir à un compte public.', 'عناوين @' . \W5D\StaffAuth::domain() . ' مخصصة للفريق ولا تصلح لحساب عام.');
        $pw = (string)($q->post['password'] ?? '');
        $e += Account::passwordErrors($pw, $email);
        if ($pw !== (string)($q->post['password2'] ?? '')) $e['password2'] = self::m('The two passwords differ.', 'Les deux mots de passe diffèrent.', 'كلمتا المرور غير متطابقتين.');
        $role = (string)($q->post['role'] ?? 'user');
        if (!in_array($role, Account::SELF_ROLES, true)) $role = 'user';
        Forms::accepted($q->post, $e);
        if ($e) return self::bounce($q, $back, $e);
        $u = Account::byEmail($email);
        if (!$u) {
            $id = Account::create($email, Forms::str($q->post, 'name', 120), $pw, $role, false, lang());
            $u = DB::one('SELECT * FROM users WHERE id = ?', [$id]);
            Affiliate::attach((int)$id);
            Account::sendVerification($u, $next);
            Mail::staff('New account', ['email' => $email, 'role' => $role]);
        } elseif (!$u['email_verified_at'] && RateLimit::hit('acct-verify:' . sha1($email), 3, 3600)) {
            Account::sendVerification($u, $next);
        }
        self::flash('ok', self::m('Almost done: we sent a confirmation link to this address (valid 3 days). If the address was already registered, sign in or reset your password.', 'Presque fini : nous avons envoyé un lien de confirmation à cette adresse (valable 3 jours). Si l’adresse était déjà inscrite, connectez-vous ou réinitialisez votre mot de passe.', 'أوشكنا: أرسلنا رابط تأكيد إلى هذا العنوان (صالح 3 أيام). إن كان العنوان مسجلا مسبقا فسجّل الدخول أو أعد تعيين كلمة المرور.'));
        return Response::redirect(url('/account/login/') . self::nextQ($next));
    }

    public static function resend(Request $q): Response { return self::wrap(self::resendCore($q)); }

    private static function resendCore(Request $q): Response
    {
        if ($r = self::guard($q, 'acct-resend', '/account/login/', 6, 3600)) return $r;
        $email = mb_strtolower(trim((string)($q->post['email'] ?? '')));
        $u = filter_var($email, FILTER_VALIDATE_EMAIL) ? Account::byEmail($email) : null;
        if ($u && !$u['email_verified_at'] && RateLimit::hit('acct-verify:' . sha1($email), 3, 3600)) Account::sendVerification($u);
        unset($_SESSION['_resend']);
        self::flash('ok', self::m('If this address is waiting for confirmation, a new link was sent.', 'Si cette adresse attend une confirmation, un nouveau lien a été envoyé.', 'إن كان هذا العنوان بانتظار التأكيد فقد أُرسل رابط جديد.'));
        return Response::redirect(url('/account/login/'));
    }

    /**
     * E-mail confirmation link. Idempotent on purpose: mail scanners (Outlook Safe Links, Gmail, antivirus gateways)
     * open links before the person does, and a one-time token that a scanner burned used to leave the real click
     * with "invalid, expired or already used". Now: HEAD never changes anything; the first GET confirms the
     * address; a repeated GET of the same (unexpired) link for an address that is already confirmed shows success.
     */
    public static function verify(Request $q): Response
    {
        if ($q->method === 'HEAD') return new Response('', 200, ['Content-Type' => 'text/html; charset=utf-8', 'X-Robots-Tag' => 'noindex, nofollow']);
        $uid = DB::available() ? Account::confirmToken((string)($q->params['token'] ?? '')) : null;
        if (!$uid) {
            return self::page($q, 'account.auth', ['mode' => 'notice', 'title' => __('acct.verify'), 'ok' => false, 'resendForm' => true, 'text' => self::m('This confirmation link has expired or is not valid. Enter your e-mail address below and we will send a new one. If you already confirmed, just sign in.', 'Ce lien de confirmation a expiré ou n’est pas valide. Saisissez votre adresse e-mail ci-dessous et nous en enverrons un nouveau. Si vous avez déjà confirmé, connectez-vous simplement.', 'انتهت صلاحية رابط التأكيد أو أنه غير صالح. أدخل بريدك الإلكتروني أدناه وسنرسل رابطا جديدا. إن كنت قد أكّدت مسبقا فسجّل الدخول مباشرة.')], 410);
        }
        self::flash('ok', self::m('E-mail confirmed. You can sign in now.', 'E-mail confirmé. Vous pouvez vous connecter.', 'تم تأكيد البريد. يمكنك تسجيل الدخول الآن.'));
        return Response::redirect(url('/account/login/') . self::nextQ(Account::safeNext((string)$q->input('next', ''))));
    }

    /* ======================= password reset ======================= */
    public static function forgot(Request $q): Response
    {
        if (!$q->isPost()) return self::page($q, 'account.auth', ['mode' => 'forgot', 'title' => __('acct.forgot')]);
        if ($r = self::guard($q, 'acct-forgot', '/account/forgot/', 6, 3600)) return $r;
        $email = mb_strtolower(trim((string)($q->post['email'] ?? '')));
        $u = filter_var($email, FILTER_VALIDATE_EMAIL) ? Account::byEmail($email) : null;
        if ($u && (int)$u['active'] && RateLimit::hit('acct-reset:' . sha1($email), 3, 3600)) Account::sendReset($u);
        self::flash('ok', self::m('If an account uses this address, a reset link was sent (valid 60 minutes).', 'Si un compte utilise cette adresse, un lien de réinitialisation a été envoyé (valable 60 minutes).', 'إن كان هناك حساب بهذا العنوان فقد أُرسل رابط إعادة التعيين (صالح 60 دقيقة).'));
        return Response::redirect(url('/account/forgot/'));
    }

    public static function reset(Request $q): Response
    {
        $tok = (string)($q->params['token'] ?? '');
        $back = '/account/reset/' . $tok . '/';
        if (!DB::available() || !Account::readToken($tok, 'reset', false)) return self::page($q, 'account.auth', ['mode' => 'notice', 'title' => __('acct.reset'), 'ok' => false, 'text' => self::m('This reset link is invalid, expired or already used.', 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.', 'رابط إعادة التعيين غير صالح أو منتهٍ أو مستعمل.')], 410);
        if (!$q->isPost()) return self::page($q, 'account.auth', ['mode' => 'reset', 'title' => __('acct.reset'), 'token' => $tok]);
        if ($r = self::guard($q, 'acct-reset-set', $back, 10, 3600)) return $r;
        $pw = (string)($q->post['password'] ?? '');
        $row = Account::readToken($tok, 'reset', false);
        $u = DB::one('SELECT * FROM users WHERE id = ?', [$row['user_id']]);
        $e = Account::passwordErrors($pw, (string)$u['email']);
        if ($pw !== (string)($q->post['password2'] ?? '')) $e['password2'] = self::m('The two passwords differ.', 'Les deux mots de passe diffèrent.', 'كلمتا المرور غير متطابقتين.');
        if ($e) return self::bounce($q, $back, $e);
        Account::readToken($tok, 'reset', true);
        DB::q('UPDATE users SET password_hash = ?, password_changed_at = CURRENT_TIMESTAMP, email_verified_at = COALESCE(email_verified_at, CURRENT_TIMESTAMP) WHERE id = ?', [Account::hash($pw), $u['id']]);
        Account::revokeAll((int)$u['id']);
        self::flash('ok', self::m('Password updated. Sign in with the new password.', 'Mot de passe mis à jour. Connectez-vous avec le nouveau.', 'تم تحديث كلمة المرور. سجّل الدخول بها.'));
        return Response::redirect(url('/account/login/'));
    }

    /* ======================= social login ======================= */
    public static function social(Request $q): Response
    {
        $p = (string)($q->params['provider'] ?? '');
        $url = OAuth::authorizeUrl($p, Account::safeNext((string)$q->input('next', '')));
        if (!$url) { self::flash('error', self::m('This sign-in method is not available.', 'Ce mode de connexion n’est pas disponible.', 'طريقة الدخول هذه غير متاحة.')); return Response::redirect(url('/account/login/')); }
        return Response::redirect($url);
    }

    public static function socialCallback(Request $q): Response
    {
        $p = (string)($q->params['provider'] ?? '');
        $fail = function () { self::flash('error', self::m('Social sign-in failed. Try again or use your e-mail.', 'La connexion sociale a échoué. Réessayez ou utilisez votre e-mail.', 'فشل الدخول الاجتماعي. حاول مجددا أو استخدم بريدك.')); return Response::redirect(url('/account/login/')); };
        if (!RateLimit::hit('acct-social:' . $q->ip(), 20, 900) || !DB::available()) return $fail();
        $code = (string)$q->input('code', ''); $state = (string)$q->input('state', '');
        if ($code === '' || $state === '' || $q->input('error')) { unset($_SESSION['oauth']); return $fail(); }
        $pr = OAuth::profile($p, $code, $state);
        if (!$pr || $pr['uid'] === '') return $fail();
        $link = DB::one('SELECT user_id FROM social_accounts WHERE provider = ? AND provider_uid = ?', [$p, $pr['uid']]);
        $u = $link ? DB::one('SELECT * FROM users WHERE id = ? AND active = 1', [$link['user_id']]) : null;
        if (!$u) {
            if (!$pr['email'] || !$pr['verified']) { self::flash('error', self::m('The provider did not share a verified e-mail address.', 'Le fournisseur n’a pas partagé d’adresse e-mail vérifiée.', 'لم يشارك المزوّد بريدا إلكترونيا موثّقا.')); return Response::redirect(url('/account/login/')); }
            $u = Account::byEmail($pr['email']);
            if (\W5D\StaffAuth::isStaffEmail((string)$pr['email']) || ($u && (Account::isTeam($u) || !in_array($u['role_slug'], Account::SELF_ROLES, true)))) { self::flash('error', self::m('Team accounts sign in with an e-mailed code on the team sign-in page.', 'Les comptes de l’équipe se connectent avec un code par e-mail sur la page de connexion équipe.', 'حسابات الفريق تسجّل الدخول برمز بريدي في صفحة دخول الفريق.')); return Response::redirect(url('/account/login/')); }
            if (!$u) { $id = Account::create($pr['email'], $pr['name'], null, 'user', true, lang()); $u = DB::one('SELECT * FROM users WHERE id = ?', [$id]); Affiliate::attach((int)$id); Affiliate::onVerified((int)$id); }
            elseif (!$u['email_verified_at']) { DB::q('UPDATE users SET email_verified_at = CURRENT_TIMESTAMP WHERE id = ?', [$u['id']]); $u['email_verified_at'] = date('Y-m-d H:i:s'); }
            DB::q('INSERT OR IGNORE INTO social_accounts(user_id, provider, provider_uid, email) VALUES (?,?,?,?)', [$u['id'], $p, $pr['uid'], $pr['email']]);
            // The provider's profile picture is deliberately NOT stored: nothing displays it (data minimisation, stated in the privacy policy).
        }
        Account::login($u, false);
        $n = Account::safeNext($pr['next'] ?? null);
        return Response::redirect($n ? url($n) : Account::home($u));
    }

    /* ======================= dashboard ======================= */
    public static function need(Request $q): ?Response
    {
        if (Account::check()) return null;
        if (Auth::check()) return Response::redirect(admin_url());
        return Response::redirect(url('/account/login/') . '?next=' . rawurlencode(rtrim($q->path, '/') . '/'));
    }

    /** Everything the dashboard needs for the signed-in user (by verified e-mail). */
    public static function data(array $u): array
    {
        $inv = DB::one('SELECT * FROM contributors WHERE country_id = ? AND email = ?', ['tn', $u['email']]);
        $orders = $subs = $pays = [];
        if ($inv) {
            $orders = DB::all('SELECT o.*, (SELECT status FROM payments p WHERE p.order_ref = o.ref ORDER BY p.id DESC LIMIT 1) AS pay_status FROM contributor_orders o WHERE o.contributor_id = ? ORDER BY o.id DESC LIMIT 50', [$inv['id']]);
            $subs = DB::all('SELECT * FROM contributor_subscriptions WHERE contributor_id = ? ORDER BY id DESC LIMIT 20', [$inv['id']]);
            $pays = DB::all('SELECT * FROM payments WHERE contributor_id = ? ORDER BY id DESC LIMIT 50', [$inv['id']]);
        }
        return [
            'contributor' => $inv, 'orders' => $orders, 'subs' => $subs, 'pays' => $pays,
            'applicant' => DB::one('SELECT * FROM applicants WHERE country_id = ? AND email = ? ORDER BY id DESC', ['tn', $u['email']]),
            'managers' => DB::all('SELECT ref, macro_slug, status, score, created_at FROM manager_applications WHERE email = ? ORDER BY id DESC LIMIT 5', [$u['email']]),
            'notes' => DB::all('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 50', [$u['id']]),
        ];
    }

    /** The single "next best action" for this person. */
    public static function nextAction(array $u, array $d): array
    {
        $L = [Pages::class, 'L'];
        foreach ($d['pays'] as $p) {
            if ($p['status'] === 'pending' && !$p['txn_ref']) return ['icon' => 'smartphone', 'title' => $L('Send your transaction reference', 'Envoyez votre référence de transaction', 'أرسل مرجع العملية'), 'body' => $L('Order ' . $p['order_ref'] . ' waits for your D17 payment details.', 'La commande ' . $p['order_ref'] . ' attend vos détails de paiement D17.', 'الطلب ' . $p['order_ref'] . ' بانتظار تفاصيل دفع D17.'), 'href' => Payments::link($p['order_ref']), 'cta' => $L('Open payment page', 'Ouvrir la page de paiement', 'افتح صفحة الدفع')];
            if ($p['status'] === 'rejected') return ['icon' => 'triangle-alert', 'title' => $L('A payment was rejected', 'Un paiement a été rejeté', 'تم رفض دفعة'), 'body' => $L('Check the reference and resubmit.', 'Vérifiez la référence et soumettez à nouveau.', 'تحقق من المرجع وأعد الإرسال.'), 'href' => Payments::link($p['order_ref']), 'cta' => $L('Fix it', 'Corriger', 'صحّح')];
        }
        if (!$u['phone'] || $u['phone'] === '') return ['icon' => 'user-round', 'title' => $L('Complete your profile', 'Complétez votre profil', 'أكمل ملفك'), 'body' => $L('A phone number lets us reach you about orders and D17 payments.', 'Un numéro de téléphone nous permet de vous joindre pour les commandes et les paiements D17.', 'رقم الهاتف يتيح لنا التواصل معك بشأن الطلبات ودفعات D17.'), 'href' => url('/account/profile/'), 'cta' => $L('Edit profile', 'Modifier le profil', 'عدّل الملف')];
        return match ($u['role_slug']) {
            'contributor' => $d['orders'] ? ['icon' => 'repeat', 'title' => $L('Keep a daily part going', 'Gardez une part quotidienne', 'واصل حصة يومية'), 'body' => $L('See today’s price and extend your schedule.', 'Voyez le prix du jour et prolongez votre calendrier.', 'اطّلع على سعر اليوم ومدّد جدولك.'), 'href' => url('/subscription/'), 'cta' => $L('Daily subscription', 'Abonnement quotidien', 'اشتراك يومي')]
                : ['icon' => 'coins', 'title' => $L('Take your first part', 'Prenez votre première part', 'احصل على حصتك الأولى'), 'body' => $L('Three steps, a full schedule, a reference you can verify.', 'Trois étapes, un calendrier complet, une référence vérifiable.', 'ثلاث خطوات وجدول كامل ومرجع يمكنك التحقق منه.'), 'href' => url('/checkout/'), 'cta' => $L('Take a part today', 'Prendre une part', 'احصل على حصة')],
            'customer' => ['icon' => 'briefcase', 'title' => $L('Describe the work you need', 'Décrivez le travail dont vous avez besoin', 'صف العمل الذي تحتاجه'), 'body' => $L('Browse the services, then write to the partners desk.', 'Parcourez les services puis écrivez au bureau des partenaires.', 'تصفّح الخدمات ثم اكتب إلى مكتب الشركاء.'), 'href' => url('/contact/') . '?desk=partners', 'cta' => $L('Request a quote', 'Demander un devis', 'اطلب عرض سعر')],
            default => $d['applicant'] ? ['icon' => 'badge-check', 'title' => $L('Your applicant file is ' . $d['applicant']['status'], 'Votre dossier est « ' . $d['applicant']['status'] . ' »', 'حالة ملفك: ' . $d['applicant']['status']), 'body' => $L('A human reviewer checks identity and eligibility next.', 'Un relecteur humain vérifie ensuite l’identité et l’éligibilité.', 'يتحقق مراجع بشري بعد ذلك من الهوية والأهلية.'), 'href' => url('/how-it-works/'), 'cta' => $L('How it works', 'Comment ça marche', 'كيف يعمل')]
                : ['icon' => 'graduation-cap', 'title' => $L('Check which service fits you', 'Voyez quel service vous convient', 'اعرف أي خدمة تناسبك'), 'body' => $L('Eligibility is indicative; a person confirms it at verification.', 'L’éligibilité est indicative ; une personne la confirme à la vérification.', 'الأهلية استرشادية ويؤكدها شخص عند التحقق.'), 'href' => url('/join/eligibility/'), 'cta' => $L('Check my eligibility', 'Vérifier mon éligibilité', 'تحقق من أهليتي')],
        };
    }

    public static function panel(Request $q): Response
    {
        if ($r = self::need($q)) return $r;
        $panel = (string)($q->params['panel'] ?? 'overview');
        if ($panel === '') $panel = 'overview';
        if (!in_array($panel, ['overview', 'orders', 'payments', 'applications', 'notifications', 'profile', 'security', 'api', 'qcm', 'certificates', 'affiliate', 'invoices', 'plan'], true)) return Pages::notFound($q);
        $u = Account::row();
        if (!$u) return Response::redirect(url('/account/login/'));
        $d = self::data($u);
        if ($panel === 'notifications' && $q->isPost() === false && ($d['notes'])) DB::q('UPDATE notifications SET read_at = CURRENT_TIMESTAMP WHERE user_id = ? AND read_at IS NULL', [$u['id']]);
        $titles = ['overview' => __('acct.overview'), 'orders' => __('acct.orders'), 'payments' => __('acct.payments'), 'applications' => __('acct.applications'), 'notifications' => __('acct.notifications'), 'profile' => __('acct.profile'), 'security' => __('acct.security'), 'api' => tr3('API & documentation', 'API et documentation', 'واجهة API والوثائق'),
            'qcm' => tr3('QCM & practice', 'QCM et entraînement', 'الاختبارات والتدريب'), 'certificates' => tr3('Certificates', 'Certificats', 'الشهادات'), 'affiliate' => tr3('Affiliate programme', 'Programme d’affiliation', 'برنامج الإحالة'),
            'invoices' => tr3('Invoices & bills', 'Factures', 'الفواتير'), 'plan' => tr3('Plan & seats', 'Formule et sièges', 'الباقة والمقاعد')];
        $role = (string)($u['role_slug'] ?? 'user');
        $extra = [];
        if ($panel === 'api') {
            $tabs = [$role, 'developer'];
            $as = (string)($q->query['as'] ?? $role);
            if (!in_array($as, $tabs, true)) $as = $role;
            $extra = ['guide' => ApiGuide::build($as, $role), 'tabs' => $tabs, 'as' => $as, 'tab_base' => url('/account/api/'), 'role' => $role];
        }
        if (in_array($panel, ['qcm', 'certificates', 'affiliate'], true)) $extra = Programs::panelData($panel, $u);
        if (in_array($panel, ['invoices', 'plan'], true)) $extra = Bills::panelData($panel, $u);
        return self::page($q, 'account.panel', ['panel' => $panel, 'title' => $titles[$panel], 'u' => $u, 'd' => $d, 'dash' => Dash::account($u, $d), 'next' => self::nextAction($u, $d), 'price' => Variables::get('price'), 'Lbl' => [Pages::class, 'L']] + $extra);
    }

    public static function profile(Request $q): Response
    {
        if ($r = self::need($q)) return $r;
        if ($r = self::guard($q, 'acct-profile', '/account/profile/', 30, 600)) return $r;
        $e = [];
        Forms::required($q->post, ['name'], $e);
        $phone = Forms::str($q->post, 'phone', 40);
        if ($phone !== '' && !preg_match('/^\+?[0-9 ().-]{6,20}$/', $phone)) $e['phone'] = self::m('Enter a valid phone number.', 'Saisissez un numéro valide.', 'أدخل رقم هاتف صالحا.');
        $lang = (string)($q->post['lang'] ?? 'en');
        if (!in_array($lang, \W5D\Lang::SUPPORTED, true)) $lang = 'en';
        if ($e) return self::bounce($q, '/account/profile/', $e);
        DB::q('UPDATE users SET name = ?, phone = ?, lang = ? WHERE id = ?', [Forms::str($q->post, 'name', 120), $phone, $lang, Account::id()]);
        $_SESSION['acct']['name'] = Forms::str($q->post, 'name', 120);
        \W5D\Lang::set($lang);
        self::flash('ok', self::m('Profile saved.', 'Profil enregistré.', 'تم حفظ الملف.'));
        return Response::redirect(url('/account/profile/'));
    }

    public static function security(Request $q): Response
    {
        if ($r = self::need($q)) return $r;
        if ($r = self::guard($q, 'acct-security', '/account/security/', 10, 900)) return $r;
        $u = Account::row();
        $act = (string)($q->post['do'] ?? 'password');
        if ($act === 'signout-all') {
            Account::revokeAll((int)$u['id']);
            self::flash('ok', self::m('Remember-me sessions on every device were revoked.', 'Les sessions « se souvenir de moi » de tous les appareils ont été révoquées.', 'تم إلغاء جلسات «تذكرني» على كل الأجهزة.'));
            return Response::redirect(url('/account/security/'));
        }
        $cur = (string)($q->post['current'] ?? ''); $pw = (string)($q->post['password'] ?? '');
        $e = [];
        if ($u['password_hash'] && !password_verify($cur, $u['password_hash'])) $e['current'] = self::m('Current password is wrong.', 'Le mot de passe actuel est incorrect.', 'كلمة المرور الحالية خاطئة.');
        $e += Account::passwordErrors($pw, (string)$u['email']);
        if ($pw !== (string)($q->post['password2'] ?? '')) $e['password2'] = self::m('The two passwords differ.', 'Les deux mots de passe diffèrent.', 'كلمتا المرور غير متطابقتين.');
        if ($e) return self::bounce($q, '/account/security/', $e);
        DB::q('UPDATE users SET password_hash = ?, password_changed_at = CURRENT_TIMESTAMP WHERE id = ?', [Account::hash($pw), $u['id']]);
        Account::revokeAll((int)$u['id']);
        session_regenerate_id(true);
        self::flash('ok', self::m('Password changed. Other devices were signed out.', 'Mot de passe modifié. Les autres appareils ont été déconnectés.', 'تم تغيير كلمة المرور وفُصلت الأجهزة الأخرى.'));
        return Response::redirect(url('/account/security/'));
    }

    /* ======================= payment page (every method) ======================= */
    public static function pay(Request $q): Response
    {
        $ref = (string)($q->params['ref'] ?? '');
        $sig = (string)$q->input('s', '');
        // One payment page for everything that is billed: an order reference (ORD-…) or any invoice number (INV-YYYY-NNNNN).
        $inv = null; $o = null;
        if (preg_match('/^ORD-[A-F0-9]{8}$/', $ref)) {
            $o = DB::one('SELECT o.*, i.full_name, i.email, i.phone FROM contributor_orders o JOIN contributors i ON i.id = o.contributor_id WHERE o.ref = ?', [$ref]);
            if ($o) $inv = Billing::forSource('order', $ref);
        } elseif ($inv = Billing::byNumber($ref)) {
            $ph = $inv['user_id'] ? (string)DB::val('SELECT phone FROM users WHERE id = ?', [$inv['user_id']]) : '';
            $o = ['ref' => $ref, 'full_name' => (string)$inv['name'], 'email' => (string)$inv['email'], 'phone' => $ph, 'total' => $inv['amount']];
        }
        if (!$o || !Secret::verify('pay:' . $ref, $sig) || ($inv && $inv['status'] === 'void')) return Pages::notFound($q);
        $p = $inv && !str_starts_with($ref, 'ORD-')
            ? DB::one('SELECT * FROM payments WHERE invoice_id = ? ORDER BY (status = \'verified\') DESC, id DESC', [$inv['id']])
            : DB::one('SELECT * FROM payments WHERE order_ref = ? ORDER BY id DESC', [$ref]);
        $payable = $inv && $inv['status'] === 'sent';
        $back = '/pay/' . $ref . '/?s=' . $sig;
        // Choose (or change) the way to pay: the same step for every kind of bill.
        $pickNow = $payable && (!$p || !Gateways::def((string)$p['method']) || (!Gateways::enabled((string)$p['method']) && $p['status'] !== 'verified') || isset($q->query['change']));
        if ($payable && $q->isPost() && ($q->post['do'] ?? '') === 'choose') {
            if ($r = self::guard($q, 'pay-submit', $back, 20, 3600)) return $r;
            $pick = (string)($q->post['method'] ?? '');
            $np = Billing::choose($inv, $pick);
            if (!$np) return self::bounce($q, $back, ['_form' => self::m('This payment method is not available right now.', 'Ce moyen de paiement n’est pas disponible pour le moment.', 'وسيلة الدفع هذه غير متاحة حاليا.')]);
            return Response::redirect(url($back));
        }
        if ($pickNow && !$q->isPost()) {
            $ids = Gateways::enabledIds();
            if (!$ids) return Pages::notFound($q);
            $rows = [];
            foreach ($ids as $id) $rows[] = ['id' => $id, 'name' => Gateways::short($id), 'online' => Gateways::online($id), 'icon' => Gateways::def($id)['icon'] ?? 'wallet', 'fee' => Gateways::fee($id, (float)$inv['amount']), 'line' => Gateways::feeBuyerLine($id, (float)$inv['amount'])];
            return self::page($q, 'account.pay-choose', ['title' => tr3('Choose how to pay', 'Choisissez comment payer', 'اختر طريقة الدفع'), 'o' => $o, 'inv' => $inv, 'lines' => Billing::lines((int)$inv['id']), 'methods' => $rows, 'sig' => $sig, 'ref' => $ref, 'current' => $p['method'] ?? null]);
        }
        if (!$p || !Gateways::def((string)$p['method'])) return Pages::notFound($q);
        $m = (string)$p['method'];
        $online = Gateways::online($m);
        // A method the owner has switched off since the bill was made can no longer be paid; a verified payment stays viewable.
        if (!Gateways::enabled($m) && $p['status'] !== 'verified') return Pages::notFound($q);
        if ($q->isPost()) {
            if ($r = self::guard($q, 'pay-submit', $back, 12, 3600)) return $r;
            if ($online) {
                // "Pay now" / "Try again": (re)create the hosted payment, then send the buyer to the provider.
                if ($p['status'] === 'verified') return Response::redirect(url($back));
                if (($q->post['do'] ?? '') === 'check' && $p['provider_ref']) { Payments::sync($p, 'buyer-recheck'); return Response::redirect(url($back)); }
                $url = ($p['status'] === 'pending' && $p['gateway_url'] && $p['gateway_status'] === 'started' && $p['started_at'] && time() - (int)strtotime($p['started_at'] . ' UTC') < 600) ? $p['gateway_url'] : null;
                if (!$url) $url = Payments::begin($p, ['name' => $o['full_name'], 'email' => $o['email'], 'phone' => $o['phone']]);
                if (!$url) return self::bounce($q, $back, ['_form' => self::m('The payment page could not be opened. Try again in a moment or choose another method.', 'La page de paiement n’a pas pu s’ouvrir. Réessayez dans un instant ou choisissez un autre moyen.', 'تعذّر فتح صفحة الدفع. حاول بعد لحظات أو اختر وسيلة أخرى.')]);
                return Response::redirect($url);   // external hosted page; the provider is not in form-action because this is a 302, not a form post
            }
            $e = [];
            $gsm = null;
            if (Gateways::senderIsPhone($m)) {
                $gsm = Payments::tnGsm((string)($q->post['sender_gsm'] ?? ''));
                if (!$gsm) $e['sender_gsm'] = self::m('This wallet is for Tunisian numbers only: use +216 followed by 8 digits.', 'Ce portefeuille est réservé aux numéros tunisiens : +216 suivi de 8 chiffres.', 'هذه المحفظة للأرقام التونسية فقط: +216 متبوعا بـ 8 أرقام.');
            } else {
                $gsm = mb_substr(trim((string)($q->post['sender_gsm'] ?? '')), 0, 60);
                if ($gsm === '') $e['sender_gsm'] = self::m('Enter the name or account of the sender.', 'Saisissez le nom ou le compte de l’émetteur.', 'أدخل اسم أو حساب المرسل.');
            }
            $txn = strtoupper(trim((string)($q->post['txn_ref'] ?? '')));
            if (!preg_match('/^[A-Z0-9\-]{6,32}$/', $txn)) $e['txn_ref'] = self::m('Enter the transaction reference (6 to 32 letters or digits).', 'Saisissez la référence de transaction (6 à 32 lettres ou chiffres).', 'أدخل مرجع العملية (من 6 إلى 32 حرفا أو رقما).');
            if ($p['status'] === 'verified') $e['_form'] = self::m('This payment is already verified.', 'Ce paiement est déjà vérifié.', 'تم التحقق من هذه الدفعة مسبقا.');
            if (($txn !== '' ? DB::one("SELECT id FROM payments WHERE txn_ref = ? AND id != ? AND status != 'rejected'", [$txn, $p['id']]) : null)) $e['txn_ref'] = self::m('This transaction reference was already used.', 'Cette référence de transaction a déjà été utilisée.', 'مرجع العملية هذا مستعمل من قبل.');
            if ($e) return self::bounce($q, $back, $e);
            DB::q("UPDATE payments SET sender_gsm = ?, txn_ref = ?, status = 'pending', note = NULL WHERE id = ?", [$gsm, $txn, $p['id']]);
            Billing::onSubmitted($p);
            $u = DB::one('SELECT id FROM users WHERE email = ?', [$o['email']]);
            $nm = Gateways::short($m);
            if ($u) Account::notify((int)$u['id'], tr3($nm . ' reference received', 'Référence ' . $nm . ' reçue', 'تم استلام مرجع ' . $nm), $p['ref'] . ' · ' . $txn, '/account/payments/');
            Mail::staff($nm . ' payment to verify', ['payment' => $p['ref'], 'order' => $ref, 'amount' => number_format(Payments::due($p), 2) . ' ' . $p['currency'], 'fee' => number_format((float)$p['fee'], 2) . ' ' . $p['currency'] . ' (' . $p['fee_payer'] . ')', 'sender' => $gsm, 'txn' => $txn]);
            self::flash('ok', self::m('Thank you. An administrator will verify the transfer by hand and we will e-mail you.', 'Merci. Un administrateur vérifiera le virement manuellement et nous vous écrirons.', 'شكرا. سيتحقق مسؤول من التحويل يدويا وسنراسلك.'));
            return Response::redirect(url($back));
        }
        $p = DB::one('SELECT * FROM payments WHERE id = ?', [$p['id']]);
        // A buyer who lands here while the provider has not yet confirmed (webhook still on its way) gets one look-up, rate-limited.
        if ($online && $p['status'] === 'pending' && $p['provider_ref'] && !empty($q->query['w']) && (!$p['checked_at'] || time() - (int)strtotime($p['checked_at'] . ' UTC') > 6)) { Payments::sync($p, 'pay-page'); $p = DB::one('SELECT * FROM payments WHERE id = ?', [$p['id']]); }
        return self::page($q, 'account.pay', ['title' => Gateways::short($m), 'o' => $o, 'p' => $p, 'm' => $m, 'online' => $online, 'ins' => $online ? null : Gateways::instructions($m, Payments::due($p)), 'sig' => $sig, 'inv' => $inv, 'lines' => $inv ? Billing::lines((int)$inv['id']) : [], 'canChange' => $payable && $p['status'] !== 'verified', 'waiting' => $online && $p['status'] === 'pending' && !empty($q->query['w'])]);
    }

    /* ======================= admin: D17 verification + user roles ======================= */
    public static function review(Request $q, callable $audit): Response
    {
        $id = (int)($q->post['id'] ?? 0); $do = (string)($q->post['do'] ?? '');
        $p = $id > 0 ? DB::one('SELECT p.* FROM payments p WHERE p.id = ?', [$id]) : null;
        $back = admin_url('payments-d17/');
        if (!$p || !in_array($do, ['verify', 'reject', 'recheck'], true) || $p['status'] === 'verified') return Response::redirect($back);
        $by = (string)(Auth::user()['name'] ?? 'admin');
        if ($do === 'recheck') {
            $st = Gateways::online((string)$p['method']) && $p['provider_ref'] ? Payments::sync($p, $by . ' (re-check)') : 'error';
            $_SESSION['_admin_flash'] = ['kind' => $st === 'error' ? 'error' : 'ok', 'msg' => $p['ref'] . ' → provider says: ' . $st];
            return Response::redirect($back);
        }
        $note = mb_substr(trim((string)($q->post['note'] ?? '')), 0, 300);
        Payments::settle($id, $do === 'verify', $by, $note);
        $_SESSION['_admin_flash'] = ['kind' => 'ok', 'msg' => $p['ref'] . ' → ' . ($do === 'verify' ? 'verified' : 'rejected')];
        return Response::redirect($back);
    }
}
