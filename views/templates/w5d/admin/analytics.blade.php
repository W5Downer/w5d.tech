@php
  $r = $v['r'];
  $act = admin_url('w5d-analytics/act');
  $n = fn($x) => number_format((int)$x, 0, '.', ' ');
  $max = $r ? max(1, ...array_map(fn($d) => (int)$d['v'], $r['daily'] ?: [['v' => 1]])) : 1;
  $devName = ['desktop' => tr3('Computer', 'Ordinateur', 'حاسوب'), 'mobile' => tr3('Phone', 'Téléphone', 'هاتف'), 'tablet' => tr3('Tablet', 'Tablette', 'لوحي')];
  $langName = ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'];
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('W5D’s own visit counter. It counts every visit to the public pages, including visitors who chose “Essential only”, because it sets no cookie and keeps no personal data: only daily totals per page, language, device type and referring site. Numbers are stored in', 'Le compteur de visites propre à W5D. Il compte chaque visite des pages publiques, y compris les visiteurs qui ont choisi « Essentiel uniquement », car il ne dépose aucun cookie et ne garde aucune donnée personnelle : seulement des totaux quotidiens par page, langue, type d’appareil et site d’origine. Les chiffres sont enregistrés dans', 'عدّاد الزيارات الخاص بـ W5D. يحسب كل زيارة للصفحات العامة، بمن فيهم من اختاروا «الضروري فقط»، لأنه لا يضع أي كوكي ولا يحتفظ ببيانات شخصية: مجاميع يومية فقط لكل صفحة ولغة ونوع جهاز وموقع إحالة. تُحفظ الأرقام في') }} <strong>{{ $v['engine'] }}</strong>.</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif

@if(!$r)
  <p class="rounded-lg border border-amber-500/40 bg-amber-500/10 p-3 text-sm">{{ tr3('The database is not reachable, so there are no numbers to show.', 'La base de données est inaccessible : aucun chiffre à afficher.', 'قاعدة البيانات غير متاحة، لا توجد أرقام لعرضها.') }}</p>
@else
<nav class="mb-4 flex flex-wrap gap-2" aria-label="{{ tr3('Period', 'Période', 'الفترة') }}">
  @foreach([7 => tr3('7 days', '7 jours', '7 أيام'), 30 => tr3('30 days', '30 jours', '30 يوما'), 90 => tr3('90 days', '90 jours', '90 يوما'), 365 => tr3('1 year', '1 an', 'سنة')] as $d => $lbl)
    <a class="{{ $v['days'] === $d ? 'btn-peak' : 'btn-ghost' }}" href="{{ admin_url('w5d-analytics/') }}?days={{ $d }}" @if($v['days'] === $d) aria-current="true" @endif>{{ $lbl }}</a>
  @endforeach
</nav>

<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 mb-6">
  @foreach([[tr3('Today', 'Aujourd’hui', 'اليوم'), $r['today']], [tr3('Last 7 days', '7 derniers jours', 'آخر 7 أيام'), $r['w7']], [tr3('Selected period', 'Période choisie', 'الفترة المختارة'), $r['range']]] as [$lbl, $t])
    <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4">
      <h2 class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-400">{{ $lbl }}</h2>
      <p class="mt-1 font-display text-2xl font-bold tabular-nums">{{ $n($t['v']) }} <span class="text-sm font-normal text-slate-600 dark:text-slate-400">{{ tr3('page views', 'pages vues', 'مشاهدة') }}</span></p>
      <p class="text-sm text-slate-600 dark:text-slate-400 tabular-nums">~{{ $n($t['u']) }} {{ tr3('visitors', 'visiteurs', 'زائرا') }}</p>
    </section>
  @endforeach
  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4">
    <h2 class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-400">{{ tr3('Direct visits', 'Visites directes', 'زيارات مباشرة') }}</h2>
    <p class="mt-1 font-display text-2xl font-bold tabular-nums">{{ $n($r['direct']) }}</p>
    <p class="text-sm text-slate-600 dark:text-slate-400">{{ tr3('no referring site', 'sans site d’origine', 'بدون موقع إحالة') }}</p>
  </section>
</div>

<div class="grid gap-4 lg:grid-cols-2">
  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="an-days">
    <h2 id="an-days" class="font-display font-semibold">{{ tr3('Day by day', 'Jour par jour', 'يوما بيوم') }}</h2>
    @if(!$r['daily'])<p class="mt-3 text-sm text-slate-600 dark:text-slate-400">{{ tr3('No visit recorded yet. Counting starts with the next page opened by a visitor.', 'Aucune visite enregistrée pour l’instant. Le comptage démarre avec la prochaine page ouverte par un visiteur.', 'لا توجد زيارات مسجّلة بعد. يبدأ العدّ مع أول صفحة يفتحها زائر.') }}</p>
    @else
    <table class="mt-3 w-full text-sm tabular-nums"><caption class="sr-only">{{ tr3('Page views and visitors per day', 'Pages vues et visiteurs par jour', 'المشاهدات والزوار لكل يوم') }}</caption>
      <thead><tr class="text-start text-xs text-slate-600 dark:text-slate-400"><th scope="col" class="text-start py-1">{{ tr3('Day (UTC)', 'Jour (UTC)', 'اليوم (UTC)') }}</th><th scope="col" class="text-end">{{ tr3('Views', 'Vues', 'المشاهدات') }}</th><th scope="col" class="text-end">{{ tr3('Visitors', 'Visiteurs', 'الزوار') }}</th><th scope="col" class="w-1/3"><span class="sr-only">{{ tr3('Bar', 'Barre', 'شريط') }}</span></th></tr></thead>
      <tbody>@foreach(array_slice($r['daily'], 0, 31) as $d)
        <tr class="border-t border-slate-200/70 dark:border-white/10"><th scope="row" class="text-start font-normal py-1">{{ $d['ymd'] }}</th><td class="text-end">{{ $n($d['v']) }}</td><td class="text-end">{{ $n($d['u']) }}</td><td><progress class="w-full h-2" max="{{ $max }}" value="{{ (int)$d['v'] }}" aria-hidden="true"></progress></td></tr>
      @endforeach</tbody>
    </table>
    @endif
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="an-pages">
    <h2 id="an-pages" class="font-display font-semibold">{{ tr3('Most read pages', 'Pages les plus lues', 'الصفحات الأكثر قراءة') }}</h2>
    @if(!$r['pages'])<p class="mt-3 text-sm text-slate-600 dark:text-slate-400">—</p>@else
    <table class="mt-3 w-full text-sm tabular-nums">
      <thead><tr class="text-xs text-slate-600 dark:text-slate-400"><th scope="col" class="text-start py-1">{{ tr3('Page', 'Page', 'الصفحة') }}</th><th scope="col" class="text-end">{{ tr3('Views', 'Vues', 'المشاهدات') }}</th><th scope="col" class="text-end">{{ tr3('Visitors', 'Visiteurs', 'الزوار') }}</th></tr></thead>
      <tbody>@foreach($r['pages'] as $p)<tr class="border-t border-slate-200/70 dark:border-white/10"><th scope="row" class="text-start font-normal py-1 break-all" dir="ltr">{{ $p['page'] }}</th><td class="text-end">{{ $n($p['v']) }}</td><td class="text-end">{{ $n($p['u']) }}</td></tr>@endforeach</tbody>
    </table>
    @endif
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="an-src">
    <h2 id="an-src" class="font-display font-semibold">{{ tr3('Where visitors come from', 'D’où viennent les visiteurs', 'من أين يأتي الزوار') }}</h2>
    @if(!$r['refs'])<p class="mt-3 text-sm text-slate-600 dark:text-slate-400">{{ tr3('No referring site yet.', 'Aucun site d’origine pour l’instant.', 'لا موقع إحالة بعد.') }}</p>@else
    <ul class="mt-3 space-y-1 text-sm tabular-nums">@foreach($r['refs'] as $x)<li class="flex justify-between gap-3"><span dir="ltr">{{ $x['ref'] }}</span><span>{{ $n($x['v']) }}</span></li>@endforeach</ul>
    @endif
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="an-mix">
    <h2 id="an-mix" class="font-display font-semibold">{{ tr3('Language and device', 'Langue et appareil', 'اللغة والجهاز') }}</h2>
    <ul class="mt-3 space-y-1 text-sm tabular-nums">
      @foreach($r['langs'] as $x)<li class="flex justify-between gap-3"><span>{{ $langName[$x['lang']] ?? $x['lang'] }}</span><span>{{ $n($x['v']) }}</span></li>@endforeach
      @foreach($r['devices'] as $x)<li class="flex justify-between gap-3 text-slate-600 dark:text-slate-400"><span>{{ $devName[$x['device']] ?? $x['device'] }}</span><span>{{ $n($x['v']) }}</span></li>@endforeach
    </ul>
  </section>
</div>
@endif

<section class="mt-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="an-set">
  <h2 id="an-set" class="font-display font-semibold">{{ tr3('Settings', 'Réglages', 'الإعدادات') }}</h2>
  <form method="post" action="{{ $act }}" class="mt-3 space-y-4 max-w-xl">
    {!! csrf_field() !!}<input type="hidden" name="do" value="save">
    <label class="flex items-start gap-3 text-sm"><input type="checkbox" name="enabled" value="1" class="mt-1 w-4 h-4 accent-violet-600" @if($v['enabled']) checked @endif> <span><strong>{{ tr3('Count visits', 'Compter les visites', 'عدّ الزيارات') }}</strong><br><span class="text-slate-600 dark:text-slate-400">{{ tr3('Switch off to stop counting. Numbers already saved stay until they expire.', 'Désactivez pour arrêter de compter. Les chiffres déjà enregistrés restent jusqu’à leur expiration.', 'أوقفه لإيقاف العدّ. تبقى الأرقام المحفوظة حتى تنتهي مدتها.') }}</span></span></label>
    <label class="block text-sm"><span class="font-semibold">{{ tr3('Keep daily totals for (days)', 'Conserver les totaux quotidiens (jours)', 'مدة حفظ المجاميع اليومية (أيام)') }}</span>
      <input type="number" name="keep_days" min="30" max="1100" value="{{ $v['keep'] }}" class="mt-1 block w-32 rounded-lg border border-slate-300 dark:border-white/20 bg-white dark:bg-white/5 px-3 py-2"></label>
    <button type="submit" class="btn-peak">{{ tr3('Save', 'Enregistrer', 'حفظ') }}</button>
  </form>
  <form method="post" action="{{ $act }}" class="mt-4" data-confirm="{{ tr3('Remove daily totals older than the retention period?', 'Supprimer les totaux plus anciens que la durée de conservation ?', 'حذف المجاميع الأقدم من مدة الحفظ؟') }}">
    {!! csrf_field() !!}<input type="hidden" name="do" value="purge">
    <button type="submit" class="btn-ghost">{{ icon('trash-2', 'w-4 h-4 inline') }} {{ tr3('Remove expired totals now', 'Supprimer maintenant les totaux expirés', 'حذف المجاميع المنتهية الآن') }}</button>
  </form>
  <p class="mt-4 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Honest limits: “visitors” is an estimate (one anonymous marker per visitor per day, kept in a small file for that day only, never in the database). Bots and crawlers are filtered by their declared browser name, so a few can slip through. This is separate from Google Analytics, which only runs for visitors who accept.', 'Limites honnêtes : « visiteurs » est une estimation (un repère anonyme par visiteur et par jour, gardé dans un petit fichier pour ce jour seulement, jamais dans la base). Les robots sont filtrés d’après le nom de navigateur qu’ils déclarent ; quelques-uns peuvent passer. Ce compteur est distinct de Google Analytics, qui ne tourne que pour les visiteurs qui acceptent.', 'حدود صريحة: «الزوار» تقدير (علامة مجهولة واحدة لكل زائر في اليوم، تُحفظ في ملف صغير لذلك اليوم فقط وليس في قاعدة البيانات). تُصفّى الروبوتات بحسب اسم المتصفح الذي تعلنه فقد يفلت بعضها. هذا العدّاد منفصل عن Google Analytics الذي يعمل فقط للزوار الذين يوافقون.') }}</p>
</section>
