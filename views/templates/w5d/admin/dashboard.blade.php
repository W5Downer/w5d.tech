@extends('admin.layout')
@section('title', tr3('Command Center', 'Centre de commande', 'مركز القيادة'))
@section('content')
@php
  $cur = \W5D\Variables::get('money.currency');
  $max = max(1, max(array_column($series ?: [['n' => 1]], 'n')));
  $cards = [
    [tr3('Active subscriptions', 'Abonnements actifs', 'الاشتراكات النشطة'), $k['subs_active'] ?? 0, 'repeat', ($k['parts_day'] ?? 0) . ' ' . tr3('parts / day committed', 'parts / jour engagées', 'حصص / يوم ملتزم بها')],
    [tr3('Pledged (demo, sum of schedules)', 'Engagé (démo, somme des échéanciers)', 'الالتزامات (تجريبي، مجموع الجداول)'), number_format((float)($k['pledged_total'] ?? 0), 2) . ' ' . $cur, 'coins', ($k['orders'] ?? 0) . ' ' . tr3('orders', 'commandes', 'طلبات') . ' · ' . ($k['contributors'] ?? 0) . ' ' . tr3('contributors', 'contributeurs', 'مساهمون')],
    [tr3('Manager applications', 'Candidatures de responsables', 'طلبات المديرين'), $k['mgr_all'] ?? 0, 'user-check', ($k['mgr_new'] ?? 0) . ' ' . tr3('awaiting review', 'en attente d examen', 'بانتظار المراجعة')],
    [tr3('Inbox', 'Boîte de réception', 'صندوق الوارد'), $k['inbox_new'] ?? 0, 'inbox', tr3('new messages', 'nouveaux messages', 'رسائل جديدة') . ' · ' . ($k['newsletter'] ?? 0) . ' ' . tr3('newsletter', 'lettre d information', 'النشرة')],
  ];
@endphp
<header class="flex flex-wrap items-end justify-between gap-4 mb-8">
  <div><p class="eyebrow">{{ __('admin.title') }}</p><div class="flex items-center gap-3"><h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">{{ tr3('Command Center', 'Centre de commande', 'مركز القيادة') }}</h1><span class="hidden lg:inline-flex">{{ help_btn('admin.command-center', tr3('Command Center', 'Centre de commande', 'مركز القيادة'), 'start', 'page') }}</span></div><p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ tr3('Figures as of', 'Chiffres au', 'الأرقام بتاريخ') }} {{ \W5D\Variables::get('dates.as_of') }} · {{ tr3('payment mode', 'mode de paiement', 'وضع الدفع') }} <strong>{{ \W5D\Env::get('PAYMENT_MODE', 'demo') }}</strong></p></div>
  @if($canSeed)
  <div class="flex gap-2">
    <form method="post" action="{{ admin_url('seed') }}">{!! csrf_field() !!}<input type="hidden" name="do" value="seed"><button class="btn-focus text-sm" type="submit">{{ icon('database', 'w-4 h-4') }} {{ __('admin.demo_data') }}</button></form>
    <form method="post" action="{{ admin_url('seed') }}" data-confirm="{{ tr3('Remove all demo data? Real records are not touched.', 'Supprimer toutes les données de démo ? Les données réelles ne sont pas touchées.', 'حذف كل بيانات التجربة؟ السجلات الحقيقية لا تتأثر.') }}">{!! csrf_field() !!}<input type="hidden" name="do" value="purge"><button class="btn-ghost text-sm" type="submit">{{ tr3('Purge demo', 'Purger la démo', 'حذف بيانات التجربة') }}</button></form>
  </div>
  @endif
</header>
@if(!$db)<p class="mb-6 rounded-lg border border-red-500/40 bg-red-500/10 p-4 text-sm">{{ tr3('Database unavailable. Run', 'Base indisponible. Exécutez', 'قاعدة البيانات غير متاحة. شغّل') }} <code>php bin/migrate.php</code>.</p>@endif

<section class="mb-6 rounded-2xl border border-violet-500/30 bg-violet-500/5 p-5" aria-label="{{ tr3('Your desk', 'Votre bureau', 'مكتبك') }}" data-desk-role="{{ $user['role'] ?? '' }}">
  <p class="eyebrow">{{ tr3('Your desk', 'Votre bureau', 'مكتبك') }} · {{ t($desk['label']) }}</p>
  <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ t($desk['blurb']) }}</p>
  @if($desk['queues'])
  <ul class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($desk['queues'] as $qq)<li><a class="block rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-3 hover:border-violet-500/50" href="{{ $qq['href'] }}"><span class="block font-display text-2xl font-bold">{{ $qq['count'] }}</span><span class="text-xs text-slate-600 dark:text-slate-400">{{ t($qq['label']) }}</span></a></li>@endforeach
  </ul>
  @endif
  <ul class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($desk['widgets'] as [$wi, $wl, $wb])<li class="rounded-xl border border-slate-200 dark:border-white/10 p-3"><p class="flex items-center gap-2 text-sm font-semibold">{{ icon($wi, 'w-4 h-4 text-violet-500') }} {{ t($wl) }}</p><p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ t($wb) }}</p></li>@endforeach
  </ul>
  <p class="mt-4 text-sm"><a class="btn-link" href="{{ admin_url('api-docs/') }}">{{ icon('code', 'w-4 h-4') }} {{ tr3('API and documentation for my role', 'API et documentation pour mon rôle', 'واجهة API ووثائق دوري') }}</a></p>
</section>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ tr3('Key figures', 'Chiffres clés', 'الأرقام الرئيسية') }}">
  @foreach($cards as [$label, $val, $ic, $sub])
    <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5">
      <div class="flex items-center justify-between text-slate-600 dark:text-slate-400 text-xs uppercase tracking-wider">{{ $label }} {{ icon($ic, 'w-4 h-4') }}</div>
      <p class="font-display text-3xl font-bold mt-2 text-slate-900 dark:text-white">{{ $val }}</p><p class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $sub }}</p>
    </div>
  @endforeach
</section>

<section class="grid gap-6 lg:grid-cols-3 mt-6">
  <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5">
    <h2 class="font-display font-semibold text-slate-900 dark:text-white">{{ tr3('Orders, last 14 days', 'Commandes, 14 derniers jours', 'الطلبات، آخر 14 يومًا') }}</h2>
    <svg viewBox="0 0 280 90" class="w-full mt-4" role="img" aria-label="{{ tr3('Orders per day, last 14 days', 'Commandes par jour, 14 derniers jours', 'الطلبات يوميًا، آخر 14 يومًا') }}">
      @foreach($series as $i => $p)
        @php $h = $p['n'] / $max * 70; @endphp
        <rect x="{{ $i * 20 + 2 }}" y="{{ 78 - $h }}" width="14" height="{{ max(1.5, $h) }}" rx="2" class="fill-brand-500"><title>{{ $p['d'] }}: {{ $p['n'] }}</title></rect>
        <text x="{{ $i * 20 + 9 }}" y="88" text-anchor="middle" font-size="6" class="fill-slate-500">{{ substr($p['d'], 8) }}</text>
      @endforeach
    </svg>
  </div>
  <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5">
    <h2 class="font-display font-semibold text-slate-900 dark:text-white">{{ tr3('Price today', 'Prix du jour', 'سعر اليوم') }}</h2>
    <p class="font-display text-4xl font-bold mt-3">{{ number_format($price['day'], 2) }} <span class="text-base font-medium">{{ $price['currency'] }}</span></p>
    <p class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('per part per day', 'par part et par jour', 'للحصة في اليوم') }} · {{ tr3('week', 'semaine', 'أسبوع') }} {{ number_format($price['week'], 2) }}</p>
    <dl class="grid grid-cols-2 gap-2 text-sm mt-4"><div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('p (progress)', 'p (avancement)', 'p (التقدّم)') }}</dt><dd class="font-mono">{{ number_format($price['p'], 4) }}</dd></div><div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('t (time)', 't (temps)', 't (الزمن)') }}</dt><dd class="font-mono">{{ number_format($price['t'], 4) }}</dd></div></dl>
    <a class="btn-focus mt-4 text-sm" href="{{ admin_url('progressive-pricing/') }}">{{ icon('trending-up', 'w-4 h-4') }} {{ tr3('Progressive Pricing', 'Tarification progressive', 'التسعير التدريجي') }}</a>
  </div>
</section>

<section class="grid gap-6 lg:grid-cols-2 mt-6">
  <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 overflow-x-auto">
    <h2 class="font-display font-semibold mb-3 text-slate-900 dark:text-white">{{ tr3('Latest orders', 'Dernières commandes', 'آخر الطلبات') }}</h2>
    @if($recentOrders)<table class="w5-table"><thead><tr><th>{{ tr3('Ref', 'Réf.', 'المرجع') }}</th><th>{{ tr3('Contributor', 'Contributeur', 'المساهم') }}</th><th>{{ tr3('Parts × days', 'Parts × jours', 'حصص × أيام') }}</th><th class="text-end">{{ tr3('Total', 'Total', 'المجموع') }}</th></tr></thead><tbody>
      @foreach($recentOrders as $o)<tr><td class="font-mono text-xs">{{ $o['ref'] }}</td><td>{{ $o['full_name'] }}</td><td>{{ $o['parts_per_day'] }} × {{ $o['days'] }}</td><td class="text-end tabular-nums">{{ number_format((float)$o['total'], 2) }}</td></tr>@endforeach
    </tbody></table>@else<p class="text-sm text-slate-600 dark:text-slate-400">{{ __('lbl.none') }}</p>@endif
  </div>
  <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 overflow-x-auto">
    <div class="flex items-center justify-between mb-3"><h2 class="font-display font-semibold text-slate-900 dark:text-white">{{ tr3('Manager shortlist (by triage score)', 'Présélection des responsables (score de tri)', 'القائمة المختصرة للمديرين (حسب درجة الفرز)') }}</h2><a class="btn-link text-xs" href="{{ admin_url('manager-applications/') }}">{{ tr3('All', 'Tout', 'الكل') }}</a></div>
    @if($topManagers)<table class="w5-table"><thead><tr><th>{{ tr3('Candidate', 'Candidat', 'المرشح') }}</th><th>{{ tr3('Macro', 'Macro', 'ماكرو') }}</th><th>{{ tr3('Yrs / team', 'Ans / équipe', 'سنوات / فريق') }}</th><th class="text-end">{{ tr3('Score', 'Score', 'الدرجة') }}</th></tr></thead><tbody>
      @foreach($topManagers as $m)<tr><td>{{ $m['full_name'] }}<span class="block font-mono text-[0.65rem] text-slate-600 dark:text-slate-400">{{ $m['ref'] }}</span></td><td>{{ $m['macro_slug'] }}</td><td>{{ $m['years'] }} / {{ $m['team_size_led'] }}</td><td class="text-end font-bold tabular-nums">{{ $m['score'] }}</td></tr>@endforeach
    </tbody></table>@else<p class="text-sm text-slate-600 dark:text-slate-400">{{ __('lbl.none') }}</p>@endif
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-3">{{ tr3('Score is triage only: experience, team size, scenario rubric. A human decides.', 'Le score sert uniquement au tri : expérience, taille d équipe, grille de scénario. Un humain décide.', 'الدرجة للفرز فقط: الخبرة وحجم الفريق وشبكة السيناريو. القرار لإنسان.') }}</p>
  </div>
</section>

<section class="mt-6 rounded-2xl border border-amber-500/40 bg-amber-500/10 p-5 text-sm">
  <h2 class="font-display font-semibold flex items-center gap-2">{{ icon('scale', 'w-4 h-4') }} {{ tr3('Honest numbers (public KPIs read rollups only)', 'Chiffres honnêtes (les indicateurs publics ne lisent que les cumuls)', 'أرقام صادقة (المؤشرات العامة تقرأ الملخصات فقط)') }}</h2>
  <p class="mt-2">{{ tr3('Experts certified:', 'Experts certifiés :', 'الخبراء المعتمدون:') }} <strong>{{ $d['experts_current'] }}</strong> {{ tr3('of a design target of', 'sur un objectif de conception de', 'من هدف تصميمي قدره') }} {{ num($d['experts_target']) }} ({{ $d['progress_pct'] }}%). {{ tr3('Developers delivering today:', 'Développeurs en activité aujourd hui :', 'المطوّرون العاملون اليوم:') }} {{ \W5D\Variables::get('experts.developers_today') }}. {{ tr3('Registered / verified / certified (rollup', 'Inscrits / vérifiés / certifiés (cumul', 'مسجّلون / موثّقون / معتمدون (ملخص') }} {{ $rollup['as_of'] ?? tr3('none yet', 'aucun pour l instant', 'لا يوجد بعد') }}): {{ $rollup['registered'] }} / {{ $rollup['verified'] }} / {{ $rollup['certified'] }}.</p>
  <p class="mt-1 text-slate-600 dark:text-slate-400">{{ tr3('Demo seeding never writes rollups, so nothing shown on the public site is inflated.', 'Les données de démo n écrivent jamais les cumuls : rien de ce qui est affiché sur le site public n est gonflé.', 'بيانات التجربة لا تكتب الملخصات أبدًا، لذلك لا شيء مما يُعرض في الموقع العام مضخّم.') }}</p>
</section>
@endsection
