@php
  $act = admin_url('content/text/');
  $lbl = fn($x) => is_array($x) ? ($x[lang()] ?? $x['en'] ?? '') : (string)$x;
  $nm = ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'];
@endphp
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif
@if($v['mode'] === 'list')
  <p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('Every visible text of every page can be changed here, in English, French and Arabic, without touching any file. A change shows on the site at once and is recorded with your reason. "Restore" brings back the text shipped with the site. Prices and dates are never typed into text: use the tokens, and change the amount in Variables.', 'Chaque texte visible de chaque page peut être modifié ici, en anglais, français et arabe, sans toucher à aucun fichier. Une modification apparaît aussitôt sur le site et est consignée avec votre motif. « Rétablir » ramène le texte d’origine. Les prix et les dates ne se tapent jamais dans le texte : utilisez les jetons et changez le montant dans Variables.', 'يمكن تغيير كل نص ظاهر في كل صفحة هنا، بالإنجليزية والفرنسية والعربية، دون لمس أي ملف. يظهر التغيير في الموقع فورا ويُسجَّل مع سببك. «استعادة» تعيد النص الأصلي. لا تُكتب الأسعار والتواريخ في النص أبدا: استعمل الرموز وغيّر المبلغ في المتغيرات.') }}</p>
  <form method="get" action="{{ admin_url('content/') }}" class="mb-4"><label class="sr-only" for="pt-find">{{ tr3('Search pages', 'Rechercher des pages', 'ابحث في الصفحات') }}</label><input id="pt-find" type="search" class="field max-w-sm" placeholder="{{ tr3('Filter pages', 'Filtrer les pages', 'تصفية الصفحات') }}" data-filter="#pt-list"></form>
  <div id="pt-list" class="overflow-x-auto"><table class="w-full text-sm tabular-nums"><thead><tr><th class="py-2 pe-3 text-start">{{ tr3('Page', 'Page', 'الصفحة') }}</th><th class="py-2 pe-3 text-start">{{ tr3('Texts', 'Textes', 'النصوص') }}</th><th class="py-2 pe-3 text-start">{{ tr3('Edited', 'Modifiés', 'المعدّلة') }}</th><th class="py-2"></th></tr></thead><tbody>
  @foreach($v['pages'] as $p)<tr class="border-t border-slate-200 dark:border-white/10" data-filter-item="{{ mb_strtolower($p['slug'] . ' ' . $lbl($p['title'])) }}"><td class="py-2 pe-3"><span class="font-medium">{{ $lbl($p['title']) }}</span> <code class="font-mono text-xs opacity-70" dir="ltr">{{ $p['slug'] }}</code></td><td class="py-2 pe-3">{{ $p['leaves'] }}</td><td class="py-2 pe-3">{{ $p['edited'] ?: '–' }}</td><td class="py-2 text-end"><a class="btn-ghost !py-1 !px-3 text-xs" href="{{ admin_url('content/') }}?slug={{ $p['slug'] }}">{{ icon('pencil', 'w-3.5 h-3.5') }} {{ tr3('Edit texts', 'Modifier les textes', 'تعديل النصوص') }}</a></td></tr>@endforeach
  </tbody></table></div>
@else
  <p class="mb-3"><a class="btn-ghost text-sm" href="{{ admin_url('content/') }}">{{ icon('arrow-left', 'w-4 h-4') }} {{ tr3('All pages', 'Toutes les pages', 'كل الصفحات') }}</a></p>
  <h2 class="font-display text-lg font-semibold">{{ $lbl($v['title']) }} <code class="font-mono text-xs opacity-70" dir="ltr">{{ $v['slug'] }}</code></h2>
  <form method="get" action="{{ admin_url('content/') }}" class="my-4 flex flex-wrap items-end gap-3"><input type="hidden" name="slug" value="{{ $v['slug'] }}"><div><label class="block text-sm mb-1" for="pt-q">{{ tr3('Find a text', 'Trouver un texte', 'ابحث عن نص') }}</label><input id="pt-q" class="field" name="q" value="{{ $v['q'] }}"></div><button class="btn-ghost" type="submit">{{ tr3('Search', 'Rechercher', 'بحث') }}</button><span class="text-sm text-slate-600 dark:text-slate-400">{{ count($v['rows']) }} {{ tr3('texts', 'textes', 'نصا') }} · {{ $v['edited'] }} {{ tr3('edited', 'modifiés', 'معدّلة') }}</span></form>
  @if(!$v['can'])<p class="mb-4 text-sm text-amber-800 dark:text-amber-300">{{ tr3('You can read the texts but not change them.', 'Vous pouvez lire les textes mais pas les modifier.', 'يمكنك قراءة النصوص دون تعديلها.') }}</p>@endif
  <div class="space-y-3">
  @foreach($v['rows'] as $i => $r)
    <details class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5" @if(count($v['rows']) <= 3) open @endif>
      <summary class="cursor-pointer select-none px-4 py-3 text-sm flex flex-wrap items-center justify-between gap-2"><span class="min-w-0"><code class="font-mono text-xs opacity-70" dir="ltr">{{ $r['path'] }}</code> · {{ mb_strimwidth(strip_tags((string)$r['cur']['en']), 0, 90, '…') }}</span>@if($r['edited'])<span class="tier-badge">{{ tr3('Edited', 'Modifié', 'معدّل') }}</span>@endif</summary>
      <div class="border-t border-slate-200 dark:border-white/10 p-4">
        <form method="post" action="{{ $act }}save" class="grid gap-3">
          {!! csrf_field() !!}<input type="hidden" name="slug" value="{{ $v['slug'] }}"><input type="hidden" name="path" value="{{ $r['path'] }}">
          @foreach(['en', 'fr', 'ar'] as $l)
          <div><label class="block text-sm mb-1" for="pt-{{ $i }}-{{ $l }}">{{ $nm[$l] }}</label><textarea id="pt-{{ $i }}-{{ $l }}" class="field" rows="{{ max(2, min(7, (int)ceil(mb_strlen((string)$r['cur'][$l]) / 90) + 1)) }}" name="{{ $l }}" maxlength="4000" @if($l === 'ar') dir="rtl" @endif @if(!$v['can']) readonly @endif>{{ $r['cur'][$l] }}</textarea></div>
          @endforeach
          @if($v['can'])
          <div><label class="block text-sm mb-1" for="pt-{{ $i }}-n">{{ tr3('Reason (10 characters or more)', 'Motif (10 caractères ou plus)', 'السبب (10 أحرف أو أكثر)') }}</label><input id="pt-{{ $i }}-n" class="field" name="note" minlength="10" maxlength="400" required></div>
          <div class="flex flex-wrap gap-2"><button class="btn-ghost" type="submit">{{ icon('save', 'w-4 h-4') }} {{ tr3('Save this text', 'Enregistrer ce texte', 'حفظ هذا النص') }}</button></div>
          @endif
        </form>
        @if($r['edited'] && $v['can'])
        <form method="post" action="{{ $act }}reset" class="mt-3 grid gap-2 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end" data-confirm="{{ tr3('Restore the text shipped with the site? Your edit is removed.', 'Rétablir le texte d’origine ? Votre modification est supprimée.', 'استعادة النص الأصلي؟ سيُحذف تعديلك.') }}">
          {!! csrf_field() !!}<input type="hidden" name="slug" value="{{ $v['slug'] }}"><input type="hidden" name="path" value="{{ $r['path'] }}">
          <div><label class="block text-sm mb-1" for="pt-{{ $i }}-rn">{{ tr3('Reason', 'Motif', 'السبب') }}</label><input id="pt-{{ $i }}-rn" class="field" name="note" minlength="10" maxlength="400" required></div>
          <button class="btn-ghost" type="submit">{{ tr3('Restore the shipped text', 'Rétablir le texte d’origine', 'استعادة النص الأصلي') }}</button>
        </form>
        <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Shipped text (English)', 'Texte d’origine (anglais)', 'النص الأصلي (الإنجليزية)') }}: {{ $r['file']['en'] }}</p>
        @endif
      </div>
    </details>
  @endforeach
  </div>
@endif
