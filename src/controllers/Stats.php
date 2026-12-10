<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Analytics, Auth, Csrf, DB, Request, Response, Settings};

/** Owner portal "W5D Analytics": the site's own cookieless visit counter. Permission: analytics. POST {mount}/w5d-analytics/act. */
final class Stats
{
    public static function view(Request $q): array
    {
        $days = (int)($q->query['days'] ?? 30);
        if (!in_array($days, [7, 30, 90, 365], true)) $days = 30;
        try { $r = DB::available() ? Analytics::report($days) : null; } catch (\Throwable) { $r = null; }
        return ['kind' => 'analytics', 'r' => $r, 'days' => $days, 'enabled' => Analytics::enabled(), 'keep' => Analytics::keepDays(), 'engine' => Analytics::engine()];
    }

    public static function act(Request $q): Response
    {
        if ($r = Auth::require('analytics')) return $r;
        $back = admin_url('w5d-analytics/');
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $by = (string)(Auth::user()['name'] ?? 'owner');
        $do = (string)($q->post['do'] ?? '');
        if ($do === 'save') {
            $on = !empty($q->post['enabled']);
            $keep = max(30, min(1100, (int)($q->post['keep_days'] ?? Analytics::KEEP_DEFAULT)));
            Settings::set('analytics.enabled', $on ? '1' : '0', false, $by, 'W5D Analytics switch');
            Settings::set('analytics.keep_days', (string)$keep, false, $by, 'W5D Analytics retention');
            Admin::audit('analytics.save', '', ($on ? 'on' : 'off') . ' · keep ' . $keep . ' days');
            Admin::flash('ok', tr3('Saved.', 'Enregistré.', 'تم الحفظ.'));
        } elseif ($do === 'purge') {
            $n = Analytics::purge();
            Admin::audit('analytics.purge', '', $n . ' rows');
            Admin::flash('ok', tr3($n . ' old rows removed.', $n . ' anciennes lignes supprimées.', 'تم حذف ' . $n . ' صفا قديما.'));
        } else {
            Admin::flash('error', tr3('Unknown action.', 'Action inconnue.', 'إجراء غير معروف.'));
        }
        return Response::redirect($back);
    }
}
