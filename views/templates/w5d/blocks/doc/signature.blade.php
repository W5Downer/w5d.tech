<section class="mt-8" aria-label="{{ tr3('Approval and signature', 'Approbation et signature', 'الاعتماد والتوقيع') }}">
  @if(!empty($d['title']))<h3 class="font-display font-semibold">{{ rich($d['title']) }}</h3>@endif
  <div class="mt-3 grid gap-4 sm:grid-cols-2">
    @foreach($d['parties'] as $p)
    <div class="rounded-2xl border border-slate-300 dark:border-white/15 p-4 min-h-[8rem] flex flex-col justify-between">
      <p class="font-medium">{{ rich($p['name']) }}@if($p['role'])<span class="block text-xs text-slate-600 dark:text-slate-400">{{ rich($p['role']) }}</span>@endif</p>
      <p class="mt-6 border-t border-dashed border-slate-400 pt-1 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Date and signature', 'Date et signature', 'التاريخ والتوقيع') }}</p>
    </div>
    @endforeach
  </div>
</section>
