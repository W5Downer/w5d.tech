<?php
declare(strict_types=1);

namespace W5D\Controllers;

use W5D\{Auth, CompanyTasks, Csrf, DB, Request, Response, Variables};

/**
 * Owner portal > Company status: the checklist of real-world tasks that decide the company status shown on the site.
 * Owner only (perm "company" is not granted to any other role). Ticking a task records who and when, writes the variables it governs
 * through the audited Variables store, and recomputes company.legal_form from the registration milestones.
 */
final class Company
{
    public static function view(): array
    {
        $rows = CompanyTasks::rows();
        $tasks = CompanyTasks::all();
        $done = 0;
        foreach ($tasks as $t) if (!empty($rows[$t['key']]['done'])) $done++;
        $cur = (string)Variables::get('company.legal_form');
        $cur = in_array($cur, CompanyTasks::LEGAL_FORMS, true) ? $cur : 'pending';
        $vals = [];
        foreach ($tasks as $t) if ($t['var']) $vals[$t['key']] = (string)Variables::get($t['var'], '');
        $private = [];
        foreach ([['/status/', 'status'], ['/trust/sampling/', 'trust-sampling'], ['/ontology/', 'ontology']] as [$href, $slug]) {
            $p = \W5D\Content::page($slug);
            if ($p) $private[] = ['href' => $href, 'title' => $p['title']];
        }
        return ['kind' => 'company', 'tasks' => $tasks, 'rows' => $rows, 'done' => $done, 'total' => count($tasks), 'form' => $cur,
            'implied' => CompanyTasks::formFor($rows), 'vals' => $vals, 'private' => $private, 'today' => date('Y-m-d')];
    }

    public static function save(Request $q): Response
    {
        if ($r = Auth::require('company')) return $r;
        $back = admin_url('company-status/');
        if (!Csrf::check($q)) { \W5D\Controllers\Admin::flash('error', __('msg.csrf')); return Response::redirect($back); }
        $L = fn(string $en, string $fr, string $ar) => tr3($en, $fr, $ar);
        $task = CompanyTasks::find((string)($q->post['task'] ?? ''));
        $do = (string)($q->post['do'] ?? '');
        if (!$task || !in_array($do, ['tick', 'untick'], true)) { Admin::flash('error', $L('Unknown task.', 'Tâche inconnue.', 'مهمة غير معروفة.')); return Response::redirect($back); }
        $who = (string)(Auth::user()['name'] ?? 'owner');
        $key = $task['key'];
        $title = t($task['title'], 'en');

        if ($do === 'untick') {
            DB::q('UPDATE company_tasks SET done = 0, updated_at = CURRENT_TIMESTAMP WHERE task_key = ?', [$key]);
            $msg = $L('Task reopened.', 'Tâche rouverte.', 'أُعيد فتح المهمة.');
        } else {
            $ref = null; $refDate = null; $value = null;
            if ($task['ref']) {
                $ref = trim((string)($q->post['ref'] ?? '')); $refDate = trim((string)($q->post['ref_date'] ?? ''));
                $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $refDate);
                if (mb_strlen($ref) < 3 || mb_strlen($ref) > 120) { Admin::flash('error', $L('Write the reference exactly as issued (3 to 120 characters).', 'Saisissez la référence telle que délivrée (3 à 120 caractères).', 'اكتب المرجع كما صدر (من 3 إلى 120 حرفا).')); return Response::redirect($back); }
                if (!$d || $d->format('Y-m-d') !== $refDate || $refDate > date('Y-m-d')) { Admin::flash('error', $L('Give the real date of the document, not a date in the future.', 'Indiquez la vraie date du document, pas une date future.', 'اكتب التاريخ الحقيقي للوثيقة وليس تاريخا مستقبليا.')); return Response::redirect($back); }
            }
            if ($task['var']) {
                $value = CompanyTasks::cleanValue($task, (string)($q->post['value'] ?? ''));
                if ($value === null) { Admin::flash('error', $L('That value is not valid for this task.', 'Cette valeur n’est pas valide pour cette tâche.', 'هذه القيمة غير صالحة لهذه المهمة.')); return Response::redirect($back); }
                if (!Variables::set((string)$task['var'], $value, $who, 'Company status checklist: ' . $title)) { Admin::flash('error', $L('The variable could not be saved.', 'La variable n’a pas pu être enregistrée.', 'تعذّر حفظ المتغير.')); return Response::redirect($back); }
            }
            DB::q('INSERT INTO company_tasks(task_key, done, ref, ref_date, done_by, done_at, updated_at) VALUES (?,1,?,?,?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP) ON CONFLICT(task_key) DO UPDATE SET done = 1, ref = excluded.ref, ref_date = excluded.ref_date, done_by = excluded.done_by, done_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP', [$key, $ref, $refDate, $who]);
            $msg = $task['var'] ? $L('Task done and the variable saved.', 'Tâche faite et variable enregistrée.', 'أُنجزت المهمة وحُفظ المتغير.') : $L('Task marked done.', 'Tâche marquée faite.', 'أُشير إلى المهمة كمنجزة.');
        }

        // the registration milestones decide the legal form shown in the footer
        $form = CompanyTasks::formFor(CompanyTasks::rows());
        $before = (string)Variables::get('company.legal_form');
        $formNote = '';
        if ($task['milestone'] || $form !== $before) {
            if ($form !== $before && Variables::set('company.legal_form', $form, $who, 'Company status checklist: ' . $title)) $formNote = ' ' . $L('Legal form is now', 'La forme juridique est maintenant', 'الشكل القانوني الآن') . ' ' . $form . '.';
        }
        Admin::audit('company.task.' . $do, $key, $title . ($formNote !== '' ? ' · legal_form=' . $form : ''));
        Admin::flash('ok', $msg . $formNote);
        return Response::redirect($back);
    }
}
