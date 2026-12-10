@php
  $act = admin_url('company-status/save');
  $pct = $v['total'] > 0 ? (int)round($v['done'] * 100 / $v['total']) : 0;
  $groups = [
    'registration' => tr3('Registration', 'Immatriculation', 'التسجيل'),
    'money' => tr3('Money and legal review', 'Argent et revue juridique', 'المال والمراجعة القانونية'),
    'site' => tr3('What the site prints', 'Ce que le site affiche', 'ما يعرضه الموقع'),
  ];
  $formName = [
    'pending' => tr3('Pending: no registration yet', 'En attente : pas encore d’immatriculation', 'قيد الانتظار: لا تسجيل بعد'),
    'auto_entrepreneur' => tr3('Auto-entrepreneur', 'Auto-entrepreneur', 'مقاول ذاتي'),
    'company' => tr3('Registered company', 'Société immatriculée', 'شركة مسجّلة'),
  ];
  $types = ['email' => 'email', 'text' => 'text', 'number' => 'number', 'date' => 'date'];
@endphp

<p class="mb-5 max-w-3xl text-sm text-slate-600 dark:text-slate-400" data-company-intro>{{ tr3('This page is for you only. Tick a task when you have really done it outside the site. Ticking records who and when, writes the variable the task governs, and online payment methods open only after a registration is recorded here (manual methods never wait for it). Nothing here is shown to visitors, and nothing is ticked for you.', 'Cette page n’est que pour vous. Cochez une tâche quand vous l’avez vraiment faite hors du site. Cocher enregistre qui et quand, écrit la variable que la tâche gouverne, et les moyens de paiement en ligne ne s’ouvrent qu’après l’enregistrement d’une immatriculation ici (les moyens manuels ne l’attendent jamais). Rien ici n’est montré aux visiteurs, et rien n’est coché à votre place.', 'هذه الصفحة لك وحدك. أشّر على المهمة عندما تنجزها فعلا خارج الموقع. التأشير يسجل من ومتى، ويكتب المتغير الذي تحكمه المهمة، ولا تُفتح طرق الدفع الإلكتروني إلا بعد تسجيل التسجيل هنا (الطرق اليدوية لا تنتظره أبدا). لا شيء هنا يُعرض للزوار ولا يُؤشَّر شيء نيابة عنك.') }}</p>

<section class="mb-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="co-sum-h" data-company-summary data-form="{{ $v['form'] }}">
  <h2 id="co-sum-h" class="font-display font-semibold">{{ icon('clipboard-check', 'w-4 h-4 inline') }} {{ tr3('Progress and current status', 'Avancement et statut actuel', 'التقدم والوضع الحالي') }}</h2>
  <div class="mt-3 flex flex-wrap items-baseline justify-between gap-2">
    <p class="text-sm tabular-nums" data-company-count>{{ $v['done'] }} / {{ $v['total'] }} · {{ $pct }}%</p>
    <p class="text-sm">{{ tr3('Private legal form (never printed publicly):', 'Forme juridique privée (jamais affichée publiquement) :', 'الشكل القانوني الخاص (لا يُعرض علنا أبدا):') }} <strong data-company-form>{{ $formName[$v['form']] ?? $v['form'] }}</strong> <code class="text-xs">company.legal_form = {{ $v['form'] }}</code></p>
  </div>
  <div class="mt-3 h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $pct }}" aria-label="{{ tr3('Tasks done', 'Tâches faites', 'المهام المنجزة') }}"><i class="block h-full bg-gradient-to-r from-violet-500 to-cyan-500" style="width: {{ $pct }}%"></i></div>
  @if($v['implied'] !== $v['form'])
    <p class="mt-3 rounded-lg border border-amber-500/40 bg-amber-500/10 p-3 text-sm" role="status">{{ tr3('The ticked registrations imply a different form than the variable holds. Tick or reopen a registration task to bring them back in line.', 'Les immatriculations cochées impliquent une autre forme que celle de la variable. Cochez ou rouvrez une tâche d’immatriculation pour les remettre d’accord.', 'التسجيلات المؤشَّر عليها تقتضي شكلا مختلفا عما يحمله المتغير. أشّر على مهمة تسجيل أو أعد فتحها لإعادتهما إلى الاتفاق.') }}</p>
  @endif
</section>

@foreach($groups as $gk => $gl)
  <section class="mb-8" aria-labelledby="co-g-{{ $gk }}">
    <h2 id="co-g-{{ $gk }}" class="font-display font-semibold mb-3">{{ $gl }}</h2>
    <ul class="grid gap-3" role="list">
    @foreach($v['tasks'] as $t)
      @if($t['group'] === $gk)
        @php $r = $v['rows'][$t['key']] ?? null; $done = !empty($r['done']); $iid = 'co-' . $t['key']; @endphp
        <li class="rounded-2xl border p-4 {{ $done ? 'border-emerald-500/40 bg-emerald-500/5' : 'border-slate-200 dark:border-white/10 bg-white dark:bg-white/5' }}" data-task="{{ $t['key'] }}" data-done="{{ $done ? '1' : '0' }}">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 shrink-0 {{ $done ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500' }}">{{ icon($done ? 'circle-check' : $t['icon'], 'w-5 h-5') }}</span>
            <div class="min-w-0 flex-1">
              <h3 class="font-semibold">{{ t($t['title']) }} @if($done)<span class="tier-badge">{{ tr3('Done', 'Fait', 'منجز') }}</span>@endif</h3>
              <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ t($t['body']) }}</p>
              @if($done)
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                  {{ tr3('Done by', 'Fait par', 'أنجزها') }} {{ $r['done_by'] }} · {{ $r['done_at'] }} UTC
                  @if(!empty($r['ref']))· {{ tr3('Reference', 'Référence', 'المرجع') }} <code>{{ $r['ref'] }}</code> ({{ $r['ref_date'] }})@endif
                  @if($t['var'])· <code>{{ $t['var'] }}</code> = <code>{{ $v['vals'][$t['key']] ?? '' }}</code>@endif
                </p>
                <form method="post" action="{{ $act }}" class="mt-3">{!! csrf_field() !!}<input type="hidden" name="task" value="{{ $t['key'] }}"><input type="hidden" name="do" value="untick"><button class="btn-ghost !py-1 !px-3 text-xs" type="submit">{{ tr3('Reopen this task', 'Rouvrir cette tâche', 'إعادة فتح المهمة') }}</button></form>
              @else
                <form method="post" action="{{ $act }}" class="mt-3 flex flex-wrap items-end gap-3">{!! csrf_field() !!}<input type="hidden" name="task" value="{{ $t['key'] }}"><input type="hidden" name="do" value="tick">
                  @if($t['ref'])
                    <div><label class="block text-xs mb-1" for="{{ $iid }}-ref">{{ tr3('Reference as issued', 'Référence telle que délivrée', 'المرجع كما صدر') }}</label><input id="{{ $iid }}-ref" class="field" name="ref" type="text" minlength="3" maxlength="120" required autocomplete="off"></div>
                    <div><label class="block text-xs mb-1" for="{{ $iid }}-rd">{{ tr3('Date of the document', 'Date du document', 'تاريخ الوثيقة') }}</label><input id="{{ $iid }}-rd" class="field" name="ref_date" type="date" max="{{ $v['today'] }}" required></div>
                  @endif
                  @if($t['var'])
                    <div><label class="block text-xs mb-1" for="{{ $iid }}-val">{{ tr3('Value for', 'Valeur pour', 'القيمة لـ') }} <code>{{ $t['var'] }}</code></label><input id="{{ $iid }}-val" class="field" name="value" type="{{ $types[$t['input']] ?? 'text' }}" value="{{ $v['vals'][$t['key']] ?? '' }}" @if($t['input'] === 'number') min="1" max="999" inputmode="numeric" @endif @if($t['input'] === 'date') max="{{ $v['today'] }}" @endif required></div>
                  @endif
                  <button class="btn-ghost" type="submit">{{ icon('check', 'w-4 h-4') }} {{ tr3('I did this: tick it', 'Je l’ai fait : cocher', 'أنجزتها: أشّر عليها') }}</button>
                </form>
              @endif
            </div>
          </div>
        </li>
      @endif
    @endforeach
    </ul>
  </section>
@endforeach

<section class="mb-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="co-priv-h" data-company-private>
  <h2 id="co-priv-h" class="font-display font-semibold">{{ icon('lock', 'w-4 h-4 inline') }} {{ tr3('Private pages, visible to you only', 'Pages privées, visibles par vous seul', 'صفحات خاصة، تظهر لك وحدك') }}</h2>
  <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ tr3('Visitors, clients and the rest of the team get a “not found” page here. They are also kept out of the sitemap, the search and the public API. You see them because you are signed in as the owner.', 'Les visiteurs, les clients et le reste de l’équipe obtiennent une page « introuvable ». Elles sont aussi absentes du plan du site, de la recherche et de l’API publique. Vous les voyez parce que vous êtes connecté en tant que propriétaire.', 'يحصل الزوار والعملاء وبقية الفريق على صفحة «غير موجودة». وهي غائبة أيضا عن خريطة الموقع والبحث وواجهة API العامة. تراها لأنك مسجّل الدخول بصفتك المالك.') }}</p>
  <ul class="mt-3 grid gap-1 text-sm" role="list">
    @foreach($v['private'] as $p)<li><a class="btn-link" href="{{ $p['href'] }}">{{ t($p['title']) }}</a> <code class="text-xs">{{ $p['href'] }}</code></li>@endforeach
  </ul>
</section>

<p class="max-w-3xl text-xs text-slate-600 dark:text-slate-400">{{ tr3('This checklist is a memory aid, not legal advice. The site never claims a registration you have not ticked, and it never invents a number. The variables written here are also visible, with their history, in Variables.', 'Cette liste est un aide-mémoire, pas un conseil juridique. Le site n’affirme jamais une immatriculation que vous n’avez pas cochée et n’invente jamais un numéro. Les variables écrites ici sont aussi visibles, avec leur historique, dans Variables.', 'هذه القائمة معينة للذاكرة وليست نصيحة قانونية. لا يدّعي الموقع تسجيلا لم تؤشر عليه ولا يختلق رقما. والمتغيرات المكتوبة هنا تظهر أيضا مع سجلها في المتغيرات.') }}</p>
