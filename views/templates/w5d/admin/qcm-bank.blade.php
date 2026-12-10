@php
  $svcs = $v['services']; $slug = $v['slug']; $lv = $v['level']; $can = $v['can'];
  $base = admin_url('qcm-bank/');
  $q = fn(array $x = []) => $base . '?' . http_build_query(array_filter(['service' => $slug, 'level' => $lv ?: null, 'page' => null] + $x, fn($z) => $z !== null && $z !== ''));
  $ed = $v['edit']; $form = $v['new'] || $ed;
  $tx = fn($a, $k) => is_array($a) ? ($a[$k] ?? '') : '';
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('One JSON file per service in', 'Un fichier JSON par service dans', 'ملف JSON واحد لكل خدمة في') }} <code>data/qcm/</code>. {{ tr3('Each service needs enough active questions at a level for a round to run (target', 'Chaque service a besoin d’assez de questions actives à un niveau pour qu’une session se déroule (objectif', 'تحتاج كل خدمة إلى عدد كافٍ من الأسئلة النشطة في المستوى لتشغيل الجولة (الهدف') }} {{ $v['target'] }} {{ tr3('per service). Questions carry English, French and Arabic text; answers are never shown to people in graded rounds. Rounds already started keep their own copy.', 'par service). Les questions portent un texte anglais, français et arabe ; les réponses ne sont jamais montrées lors des sessions notées. Les sessions déjà commencées gardent leur propre copie.', 'لكل خدمة). تحمل الأسئلة نصوصًا بالإنجليزية والفرنسية والعربية؛ ولا تُعرض الإجابات أبدًا في الجولات المقيَّمة. الجولات التي بدأت تحتفظ بنسختها الخاصة.') }}</p>

<form method="get" action="{{ $base }}" class="mb-4 flex flex-wrap items-end gap-3">
  <div class="grow min-w-[16rem]"><label for="bk-svc" class="block text-xs mb-1">{{ tr3('Service', 'Service', 'الخدمة') }}</label><select id="bk-svc" name="service" class="field" {!! svc_attr(array_keys($svcs)) !!}>@foreach($svcs as $k => $n)<option value="{{ $k }}"{!! svc_opt($k) !!} @if($k === $slug) selected @endif>{{ $n }}</option>@endforeach</select></div>
  <div><label for="bk-lv" class="block text-xs mb-1">{{ tr3('Level', 'Niveau', 'المستوى') }}</label><select id="bk-lv" name="level" class="field"><option value="0">{{ tr3('All', 'Tous', 'الكل') }}</option>@foreach([1,2,3,4] as $l)<option value="{{ $l }}" @if($lv === $l) selected @endif>L{{ $l }}</option>@endforeach</select></div>
  <button class="btn-focus" type="submit">{{ tr3('Show', 'Afficher', 'عرض') }}</button>
  <a class="btn-ghost" href="{{ $base . 'export/?service=' . rawurlencode($slug) }}">{{ icon('download', 'w-4 h-4') }} {{ tr3('Export JSON', 'Exporter en JSON', 'تصدير JSON') }}</a>
  @if($can['create'])<a class="btn-peak" href="{{ $q(['new' => 1]) }}">{{ icon('plus', 'w-4 h-4') }} {{ tr3('New question', 'Nouvelle question', 'سؤال جديد') }}</a>@endif
</form>

<p class="mb-2 max-w-3xl text-xs text-slate-600 dark:text-slate-400">@if($v['generated']){{ tr3('Besides the stored questions below, each service level also draws from', 'En plus des questions enregistrées ci-dessous, chaque niveau de service puise aussi dans', 'إلى جانب الأسئلة المخزّنة أدناه، يسحب كل مستوى خدمة أيضًا من') }} <strong>{{ number_format($v['generated']) }}</strong> {{ tr3('generated questions (', 'questions générées (', 'سؤال مُولَّد (') }}{{ number_format($v['generated'] * 4) }} {{ tr3('per service, rebuilt on demand from the service sheet; they are not listed here). Change the number or switch them off in Variables → qcm (', 'par service, reconstruites à la demande à partir de la fiche du service ; elles ne sont pas listées ici). Modifiez le nombre ou désactivez-les dans Variables → qcm (', 'لكل خدمة، تُعاد بناؤها عند الطلب من ورقة الخدمة؛ وهي غير معروضة هنا). غيّر العدد أو أوقفها في المتغيرات ← qcm (') }}<code>generated_per_level</code>, <code>generated</code>{{ tr3('). The number of questions per round is set in QCM rules.', '). Le nombre de questions par session se règle dans les règles QCM.', '). عدد الأسئلة في كل جولة يُحدَّد في قواعد QCM.') }}@else {{ tr3('Generated questions are switched off: rounds draw only from the stored questions below.', 'Les questions générées sont désactivées : les sessions ne puisent que dans les questions enregistrées ci-dessous.', 'الأسئلة المُولَّدة متوقفة: تسحب الجولات من الأسئلة المخزّنة أدناه فقط.') }}@endif</p>
<p class="mb-4 flex flex-wrap gap-2 text-xs" aria-label="{{ tr3('Active questions per level', 'Questions actives par niveau', 'الأسئلة النشطة لكل مستوى') }}">@foreach($v['per_level'] as $l => $n)<span class="tier-badge">L{{ $l }}: {{ $n }} {{ tr3('stored', 'enregistrées', 'مخزّنة') }} @if($v['generated']) + {{ number_format($v['generated']) }} {{ tr3('generated', 'générées', 'مُولَّدة') }} @elseif($n < 10) · {{ tr3('too few for a 10-question round', 'trop peu pour une session de 10 questions', 'عدد قليل لجولة من 10 أسئلة') }} @endif</span>@endforeach</p>

@if($form && ($can['create'] || $can['update']))
<form method="post" action="{{ $base . 'save' }}" class="mb-8 rounded-2xl border border-violet-500/30 bg-white dark:bg-white/5 p-5 space-y-4" data-qcm-editor novalidate>
  {!! csrf_field() !!}<input type="hidden" name="service" value="{{ $slug }}"><input type="hidden" name="id" value="{{ $ed['id'] ?? '' }}">
  <h2 class="font-display text-lg font-semibold">{{ $ed ? tr3('Edit', 'Modifier', 'تعديل') . ' ' . $ed['id'] : tr3('New question', 'Nouvelle question', 'سؤال جديد') }}</h2>
  <div class="grid gap-3 sm:grid-cols-4">
    <div><label class="block text-xs mb-1" for="e-level">{{ tr3('Level', 'Niveau', 'المستوى') }}</label><select class="field" id="e-level" name="level" @if($ed) disabled @endif>@foreach([1,2,3,4] as $l)<option value="{{ $l }}" @if(($ed['level'] ?? $lv ?: 1) == $l) selected @endif>L{{ $l }}</option>@endforeach</select>@if($ed)<input type="hidden" name="level" value="{{ $ed['level'] }}">@endif</div>
    <div><label class="block text-xs mb-1" for="e-type">{{ tr3('Type', 'Type', 'النوع') }}</label><select class="field" id="e-type" name="type"><option value="single" @if(($ed['type'] ?? 'single') === 'single') selected @endif>{{ tr3('One right answer', 'Une seule bonne réponse', 'إجابة صحيحة واحدة') }}</option><option value="multiple" @if(($ed['type'] ?? '') === 'multiple') selected @endif>{{ tr3('Several right answers', 'Plusieurs bonnes réponses', 'عدة إجابات صحيحة') }}</option></select></div>
    <div class="sm:col-span-2"><label class="block text-xs mb-1" for="e-tags">{{ tr3('Tags (comma separated)', 'Étiquettes (séparées par des virgules)', 'الوسوم (مفصولة بفواصل)') }}</label><input class="field" id="e-tags" name="tags" value="{{ implode(', ', $ed['tags'] ?? []) }}"></div>
  </div>
  <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="active" value="1" @if(($ed['active'] ?? true)) checked @endif> {{ tr3('Active (can be drawn in rounds)', 'Active (peut être tirée dans les sessions)', 'نشط (يمكن سحبه في الجولات)') }}</label>
  @foreach(['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'] as $lc => $ln)
    <div><label class="block text-xs mb-1" for="e-q-{{ $lc }}">{{ tr3('Question', 'Question', 'السؤال') }} · {{ $ln }}</label><textarea class="field" id="e-q-{{ $lc }}" name="q_{{ $lc }}" rows="2" @if($lc === 'ar') dir="rtl" @endif>{{ $tx($ed['q'] ?? null, $lc) }}</textarea></div>
  @endforeach
  <fieldset class="space-y-3"><legend class="text-sm font-semibold">{{ tr3('Choices (2 to 8: leave unused ones empty). Tick the right ones.', 'Choix (2 à 8 : laissez vides ceux inutilisés). Cochez les bonnes réponses.', 'الخيارات (من 2 إلى 8: اترك غير المستخدمة فارغة). حدّد الصحيحة.') }}</legend>
    @foreach(\W5D\Qcm::IDS as $ci)
      @php $c = null; foreach (($ed['choices'] ?? []) as $x) if ($x['id'] === $ci) $c = $x; @endphp
      <div class="rounded-xl border border-slate-200 dark:border-white/10 p-3" data-choice="{{ $ci }}">
        <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="answer[]" value="{{ $ci }}" @if($c && in_array($ci, $ed['answer'] ?? [], true)) checked @endif> {{ tr3('Choice', 'Choix', 'الخيار') }} {{ strtoupper($ci) }} {{ tr3('is right', 'est juste', 'صحيح') }}</label>
        <div class="mt-2 grid gap-2 md:grid-cols-3">@foreach(['en', 'fr', 'ar'] as $lc)<input class="field" name="c{{ $ci }}_{{ $lc }}" value="{{ $tx($c['t'] ?? null, $lc) }}" placeholder="{{ strtoupper($lc) }}" aria-label="{{ tr3('Choice', 'Choix', 'الخيار') }} {{ strtoupper($ci) }} {{ strtoupper($lc) }}" @if($lc === 'ar') dir="rtl" @endif>@endforeach</div>
      </div>
    @endforeach
  </fieldset>
  @foreach(['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'] as $lc => $ln)
    <div><label class="block text-xs mb-1" for="e-x-{{ $lc }}">{{ tr3('Explanation (shown after practice rounds)', 'Explication (affichée après les sessions d’entraînement)', 'الشرح (يُعرض بعد جولات التدريب)') }} · {{ $ln }}</label><textarea class="field" id="e-x-{{ $lc }}" name="x_{{ $lc }}" rows="2" @if($lc === 'ar') dir="rtl" @endif>{{ $tx($ed['explain'] ?? null, $lc) }}</textarea></div>
  @endforeach
  <div class="flex gap-3"><button class="btn-peak" type="submit">{{ tr3('Save question', 'Enregistrer la question', 'حفظ السؤال') }}</button><a class="btn-ghost" href="{{ $q() }}">{{ tr3('Cancel', 'Annuler', 'إلغاء') }}</a></div>
</form>
@endif

@if(empty($v['rows']))
  <p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-400">{{ tr3('No question for this selection.', 'Aucune question pour cette sélection.', 'لا أسئلة لهذا الاختيار.') }}</p>
@else
  <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 overflow-hidden">
    <table class="w5-table w5-stack"><thead><tr><th>ID</th><th>{{ tr3('Type', 'Type', 'النوع') }}</th><th>{{ tr3('Question (EN)', 'Question (EN)', 'السؤال (EN)') }}</th><th>{{ tr3('Right', 'Juste', 'الصحيح') }}</th><th>{{ tr3('State', 'État', 'الحالة') }}</th><th>{{ tr3('Actions', 'Actions', 'إجراءات') }}</th></tr></thead><tbody>
    @foreach($v['rows'] as $r)
      <tr>
        <td data-label="ID" class="font-mono text-xs">{{ $r['id'] }}</td>
        <td data-label="{{ tr3('Type', 'Type', 'النوع') }}">{{ $r['type'] === 'multiple' ? tr3('multi', 'multiple', 'متعدد') : tr3('single', 'unique', 'واحد') }}</td>
        <td data-label="{{ tr3('Question', 'Question', 'السؤال') }}">{{ mb_substr((string)($r['q']['en'] ?? ''), 0, 110) }}</td>
        <td data-label="{{ tr3('Right', 'Juste', 'الصحيح') }}" class="font-mono">{{ implode(',', $r['answer']) }}</td>
        <td data-label="{{ tr3('State', 'État', 'الحالة') }}"><span class="tier-badge">{{ !empty($r['active']) ? tr3('active', 'actif', 'نشط') : tr3('off', 'inactif', 'متوقف') }}</span></td>
        <td data-label="{{ tr3('Actions', 'Actions', 'إجراءات') }}"><div class="flex flex-wrap gap-1.5">
          @if($can['update'])<a class="btn-ghost !py-1 !px-2 text-xs" href="{{ $q(['edit' => $r['id'], 'page' => $v['page']]) }}">{{ icon('pencil', 'w-3.5 h-3.5') }} {{ tr3('Edit', 'Modifier', 'تعديل') }}</a>
          <form method="post" action="{{ $base . 'toggle' }}">{!! csrf_field() !!}<input type="hidden" name="service" value="{{ $slug }}"><input type="hidden" name="id" value="{{ $r['id'] }}"><input type="hidden" name="level" value="{{ $lv }}"><input type="hidden" name="page" value="{{ $v['page'] }}"><button class="btn-ghost !py-1 !px-2 text-xs" type="submit">{{ !empty($r['active']) ? tr3('Turn off', 'Désactiver', 'إيقاف') : tr3('Turn on', 'Activer', 'تفعيل') }}</button></form>@endif
          @if($can['delete'])<form method="post" action="{{ $base . 'delete' }}" data-confirm="{{ tr3('Delete', 'Supprimer', 'حذف') }} {{ $r['id'] }}?">{!! csrf_field() !!}<input type="hidden" name="service" value="{{ $slug }}"><input type="hidden" name="id" value="{{ $r['id'] }}"><input type="hidden" name="level" value="{{ $lv }}"><button class="btn-ghost !py-1 !px-2 text-xs" type="submit">{{ icon('trash-2', 'w-3.5 h-3.5') }} {{ tr3('Delete', 'Supprimer', 'حذف') }}</button></form>@endif
        </div></td>
      </tr>
    @endforeach
    </tbody></table>
  </div>
  <p class="mt-2 flex flex-wrap items-center gap-3 text-xs text-slate-600 dark:text-slate-400">{{ $v['total'] }} {{ tr3('question(s)', 'question(s)', 'سؤال') }} · {{ tr3('page', 'page', 'صفحة') }} {{ $v['page'] }} / {{ $v['pages'] }}
    @if($v['page'] > 1)<a class="btn-link" href="{{ $q(['page' => $v['page'] - 1]) }}">{{ tr3('Previous', 'Précédent', 'السابق') }}</a>@endif @if($v['page'] < $v['pages'])<a class="btn-link" href="{{ $q(['page' => $v['page'] + 1]) }}">{{ tr3('Next', 'Suivant', 'التالي') }}</a>@endif</p>
@endif

@if($can['create'])
<form method="post" action="{{ $base . 'import' }}" class="mt-10 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 space-y-3" data-confirm="{{ tr3('Import into this service?', 'Importer dans ce service ?', 'الاستيراد إلى هذه الخدمة؟') }}">
  {!! csrf_field() !!}<input type="hidden" name="service" value="{{ $slug }}">
  <h2 class="font-display text-lg font-semibold">{{ tr3('Import JSON into', 'Importer du JSON dans', 'استيراد JSON إلى') }} {{ $svcs[$slug] ?? $slug }}</h2>
  <p class="text-sm text-slate-600 dark:text-slate-400">{{ tr3('Paste a JSON array of questions (or an object with a', 'Collez un tableau JSON de questions (ou un objet avec un tableau', 'الصق مصفوفة JSON من الأسئلة (أو كائنًا بمصفوفة') }} <code>questions</code> {{ tr3('array) following', ') selon', '), وفق') }} <code>docs/qcm-generation-prompt.md</code>. {{ tr3('The import is all-or-nothing: one invalid question rejects the whole file and nothing is written. Ids must start with', 'L’import est tout ou rien : une question invalide rejette tout le fichier et rien n’est écrit. Les identifiants doivent commencer par', 'الاستيراد كلّي أو لا شيء: سؤال غير صالح واحد يرفض الملف كله ولا يُكتب شيء. يجب أن تبدأ المعرّفات بـ') }} <code>{{ $slug }}.L</code>.</p>
  <label class="sr-only" for="imp-json">JSON</label><textarea id="imp-json" name="json" rows="8" class="field font-mono text-xs" dir="ltr" placeholder='[{"id":"{{ $slug }}.L1.101","level":1,"type":"single","active":true,"q":{"en":"…","fr":"…","ar":"…"},"choices":[…],"answer":["a"]}]'></textarea>
  <div class="flex flex-wrap items-center gap-4 text-sm"><label class="flex items-center gap-2"><input type="radio" name="mode" value="merge" checked> {{ tr3('Merge (add new ids, update existing)', 'Fusionner (ajouter les nouveaux ids, mettre à jour les existants)', 'دمج (إضافة معرّفات جديدة وتحديث الموجودة)') }}</label>@if($can['delete'])<label class="flex items-center gap-2"><input type="radio" name="mode" value="replace"> {{ tr3('Replace the whole bank', 'Remplacer toute la banque', 'استبدال البنك كله') }}</label>@endif<button class="btn-focus" type="submit">{{ icon('upload', 'w-4 h-4') }} {{ tr3('Import', 'Importer', 'استيراد') }}</button></div>
</form>
@endif
