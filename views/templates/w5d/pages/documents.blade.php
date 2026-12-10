@extends('layouts.app')
@section('title', $title . ' · W5D')
@section('description', tr3('Official W5D documents: terms, policies, procedures and templates, in English, French and Arabic.', 'Documents officiels de W5D : conditions, politiques, procédures et modèles, en anglais, français et arabe.', 'وثائق W5D الرسمية: الشروط والسياسات والإجراءات والنماذج بالإنجليزية والفرنسية والعربية.'))
@section('robots', ($anyPublic && $rank === 0) ? 'index,follow' : 'noindex,nofollow')
@section('content')
<section class="pt-32 pb-16 sm:pb-20">
  <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
    <p class="eyebrow">{{ tr3('Library', 'Bibliothèque', 'المكتبة') }}</p>
    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
    <p class="mt-4 max-w-3xl text-lg text-slate-600 dark:text-slate-400">{{ tr3('Each document shows its version, status and audience. Only approved documents are an official position of W5D.', 'Chaque document indique sa version, son statut et son public. Seuls les documents approuvés engagent W5D.', 'تُظهر كل وثيقة إصدارها وحالتها وفئتها. الوثائق المعتمدة وحدها تمثل موقف W5D الرسمي.') }}</p>
    @if(!$groups)
      <p class="mt-10 rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-400">{{ tr3('No document is published yet.', 'Aucun document n’est encore publié.', 'لا توجد وثائق منشورة بعد.') }}</p>
    @endif
    @foreach($groups as $dir => $items)
    <section class="mt-10" aria-labelledby="g-{{ md5($dir) }}">
      <h2 id="g-{{ md5($dir) }}" class="font-display text-xl font-semibold capitalize">{{ str_replace(['-', '/'], [' ', ' / '], $dir === '.' ? 'general' : $dir) }}</h2>
      <ul class="mt-4 grid gap-3">
        @foreach($items as $it)
        <li class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5 p-4">
          <a class="font-display font-semibold underline decoration-brand-500/40 hover:decoration-brand-500" href="{{ url('/documents/' . $it['alias'] . '/') }}">{{ $it['title'] }}</a>
          <span class="ms-2"><x-doc-badge kind="status" :value="$it['status']" /></span> <span><x-doc-badge kind="vis" :value="$it['vis']" /></span>
          @if($it['desc'])<p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ rich($it['desc']) }}</p>@endif
          <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">v{{ $it['version'] }} · {{ strtoupper(implode(' ', $it['langs'])) }}</p>
        </li>
        @endforeach
      </ul>
    </section>
    @endforeach
  </div>
</section>
@endsection
