<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, Csrf, Request, Response, Settings, SiteMessages};

/** Owner portal "Site messages": the shared notices, one text per place and language. Permission: site-messages. POST {mount}/site-messages/act. */
final class Messages
{
    public static function view(Request $q): array
    {
        $rows = [];
        foreach (SiteMessages::slots() as $slot => $def) {
            $r = ['slot' => $slot, 'icon' => $def['icon'], 'where' => $def['where'], 'langs' => []];
            foreach (SiteMessages::LANGS as $l) {
                $r['langs'][$l] = ['custom' => SiteMessages::custom($slot, $l), 'text' => implode("\n", SiteMessages::lines($slot, $l)), 'default' => implode("\n", SiteMessages::defaults($slot, $l))];
            }
            $rows[] = $r;
        }
        $open = (string)($q->query['slot'] ?? '');
        return ['kind' => 'messages', 'rows' => $rows, 'open' => SiteMessages::has($open) ? $open : '', 'max' => SiteMessages::MAX_LINE, 'maxLines' => SiteMessages::MAX_LINES];
    }

    public static function act(Request $q): Response
    {
        if ($r = Auth::require('site-messages')) return $r;
        $slot = (string)($q->post['slot'] ?? '');
        $back = admin_url('site-messages/') . (SiteMessages::has($slot) ? '?slot=' . rawurlencode($slot) : '');
        if (!Csrf::check($q)) { Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        if (!SiteMessages::has($slot)) { Admin::flash('error', tr3('Unknown place.', 'Emplacement inconnu.', 'موضع غير معروف.')); return Response::redirect(admin_url('site-messages/')); }
        $by = (string)(Auth::user()['name'] ?? 'owner');
        $note = trim((string)($q->post['note'] ?? ''));
        $do = (string)($q->post['do'] ?? 'save');
        $changed = 0;
        if ($do === 'reset') {
            foreach (SiteMessages::LANGS as $l) if (Settings::set(SiteMessages::key($slot, $l), '', false, $by, 'Site message reset: ' . $note)) $changed++;
            Admin::audit('site-messages.reset', $slot, $changed . ' language(s) back to the default' . ($note !== '' ? ' · ' . $note : ''));
            Admin::flash('ok', tr3('Back to the built-in wording.', 'Retour au texte d’origine.', 'عادت إلى الصياغة الأصلية.'));
            return Response::redirect($back);
        }
        if ($note === '') { Admin::flash('error', tr3('Write a short reason: it goes to the audit log.', 'Écrivez une courte raison : elle va au journal d’audit.', 'اكتب سببا قصيرا: يدخل سجل التدقيق.')); return Response::redirect($back); }
        $new = [];
        foreach (SiteMessages::LANGS as $l) {
            $raw = str_replace(["\r\n", "\r"], "\n", trim((string)($q->post['text_' . $l] ?? '')));
            if (($p = SiteMessages::problem($raw)) !== '') { Admin::flash('error', strtoupper($l) . ': ' . $p); return Response::redirect($back); }
            // An unchanged built-in text is not stored: the slot keeps following the built-in wording.
            $same = $raw === implode("\n", SiteMessages::defaults($slot, $l));
            $new[$l] = $same ? '' : implode("\n", SiteMessages::split($raw));
        }
        foreach ($new as $l => $v) if (Settings::set(SiteMessages::key($slot, $l), $v, false, $by, 'Site message: ' . $note)) $changed++;
        Admin::audit('site-messages.save', $slot, $changed . ' language(s) changed · ' . $note);
        Admin::flash('ok', $changed ? tr3('Saved. The new text is live now.', 'Enregistré. Le nouveau texte est en ligne.', 'تم الحفظ. النص الجديد منشور الآن.') : tr3('Nothing changed.', 'Rien n’a changé.', 'لم يتغير شيء.'));
        return Response::redirect($back);
    }
}
