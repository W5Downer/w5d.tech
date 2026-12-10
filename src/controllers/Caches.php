<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, CacheManager, Csrf, Request, Response};

/** Owner portal "Cache manager": POST {mount}/cache-manager/act (do = fixed id). Permission: cache. CSRF-checked, audited. */
final class Caches
{
    public static function view(): array { return CacheManager::view(); }

    public static function act(Request $q): Response
    {
        if ($r = Auth::require('cache')) return $r;
        $back = admin_url('cache-manager/');
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $do = (string)($q->post['do'] ?? '');
        if (!in_array($do, CacheManager::IDS, true)) { Admin::flash('error', tr3('Unknown action.', 'Action inconnue.', 'إجراء غير معروف.')); return Response::redirect($back); }
        $res = CacheManager::run($do);
        Admin::audit('cache.' . $do, '', ($res['ok'] ? 'ok' : 'not done') . ' · ' . $res['detail']);
        Admin::flash($res['ok'] ? 'ok' : 'error', $res['msg']);
        return Response::redirect($back);
    }
}
