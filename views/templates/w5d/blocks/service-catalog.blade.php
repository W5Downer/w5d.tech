@php $macro = $d['macro'] ?? null; $list = array_filter($macro ? \W5D\Content::servicesOf($macro) : \W5D\Content::all('services'), fn($s) => \W5D\Content::isCore($s)); $drafts = array_filter($macro ? \W5D\Content::servicesOf($macro) : \W5D\Content::all('services'), fn($s) => !\W5D\Content::isCore($s)); @endphp
<x-section :d="$d">
  <div class="mb-4"><label class="sr-only" for="svc-filter">{{ __('lbl.search') }}</label><input id="svc-filter" type="search" class="field max-w-sm" placeholder="{{ __('lbl.search') }}" data-filter="#svc-grid"></div>
  <ul id="svc-grid" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($list as $s)
      <li data-rvi="up" data-filter-item="{{ mb_strtolower(t($s['title']) . ' ' . $s['slug']) }}">
        <a href="{{ url('/services/' . $s['slug'] . '/') }}" class="group spot flex flex-col rounded-xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5 overflow-hidden hover:border-brand-500/60 transition h-full">
          <x-card-media :k="'service:' . $s['slug']" :alt="t($s['title'])" class="aspect-[16/7]" />
          <span class="flex gap-3 p-4"><span class="font-mono text-xs text-slate-600 dark:text-slate-400 pt-0.5">#{{ str_pad((string)$s['id'], 3, '0', STR_PAD_LEFT) }}</span>
          <span><span class="block font-semibold text-slate-900 dark:text-white text-sm">{{ t($s['title']) }}</span><span class="block text-xs text-slate-600 dark:text-slate-400 mt-1">{{ t($s['short']) }}</span></span></span>
        </a>
      </li>
    @endforeach
  </ul>
@if($drafts)
  <div class="mt-10" id="svc-drafts">
    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ tr3('Draft extension services', 'Services d’extension en brouillon', 'خدمات امتداد في طور المسودة') }}</h2>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-3xl">{{ tr3('Proposals only. They are shown beside the design ceiling, take no applications and are not counted in it.', 'Propositions seulement. Elles sont montrées à côté du plafond de conception, n’acceptent aucune candidature et n’y sont pas comptées.', 'مقترحات فقط. تُعرض بجوار السقف التصميمي ولا تقبل طلبات ولا تُحتسب فيه.') }}</p>
    <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 mt-4">
      @foreach($drafts as $s)
        <li data-filter-item="{{ mb_strtolower(t($s['title']) . ' ' . $s['slug']) }}">
          <a href="{{ url('/services/' . $s['slug'] . '/') }}" class="flex gap-3 p-4 rounded-xl border border-dashed border-slate-300 dark:border-white/20 bg-white/40 dark:bg-white/5 hover:border-brand-500/60 transition h-full">
            <span class="font-mono text-xs text-slate-600 dark:text-slate-400 pt-0.5">{{ $s['draft_code'] ?? '' }}</span>
            <span><span class="block font-semibold text-slate-900 dark:text-white text-sm">{{ t($s['title']) }} <span class="ms-1 inline-block rounded-full bg-amber-100 text-amber-900 dark:bg-amber-400/20 dark:text-amber-200 px-2 py-0.5 text-[11px] font-medium">{{ tr3('Draft', 'Brouillon', 'مسودة') }}</span></span><span class="block text-xs text-slate-600 dark:text-slate-400 mt-1">{{ t($s['short']) }}</span></span>
          </a>
        </li>
      @endforeach
    </ul>
  </div>
@endif
</x-section>
