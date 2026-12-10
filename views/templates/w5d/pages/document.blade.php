@extends('layouts.app')
@section('title', $title . ' · W5D')
@section('description', $description ?? '')
@section('robots', $robots ?? 'noindex,nofollow')
@section('content')
<article class="pt-32 pb-16 sm:pb-20">
  <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
    <nav class="text-sm text-slate-600 dark:text-slate-400" aria-label="{{ tr3('Breadcrumb', 'Fil d’Ariane', 'مسار التصفح') }}">
      <a class="underline" href="{{ url('/documents/') }}">{{ tr3('Official documents', 'Documents officiels', 'الوثائق الرسمية') }}</a>
      @if($dir)@foreach(explode('/', $dir) as $seg) / <span>{{ str_replace('-', ' ', $seg) }}</span>@endforeach @endif
    </nav>
    <p class="eyebrow mt-6">{{ tr3('Official document', 'Document officiel', 'وثيقة رسمية') }}</p>
    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
    @if(!empty($description))<p class="mt-4 text-lg text-slate-600 dark:text-slate-400">{{ rich($description) }}</p>@endif
    <x-doc-meta :meta="$doc['meta']" :lang="$lang" />
    <div class="mt-5 flex flex-wrap items-center gap-3 text-sm">
      @foreach($langs as $lg)
        @if($lg !== $lang)<a class="btn-ghost !py-1.5 !px-3" href="{{ url('/language/' . $lg) }}?r={{ rawurlencode('/documents/' . $alias . '/') }}" hreflang="{{ $lg }}">{{ icon('languages', 'w-4 h-4') }} {{ ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'][$lg] }}</a>@endif
      @endforeach
      <a class="btn-ghost !py-1.5 !px-3" href="{{ url('/documents/' . $alias . '.md') }}">{{ icon('download', 'w-4 h-4') }} Markdown</a>
      <button type="button" class="btn-ghost !py-1.5 !px-3" data-print>{{ icon('printer', 'w-4 h-4') }} {{ tr3('Print', 'Imprimer', 'طباعة') }}</button>
      @if($canEdit)<a class="btn-ghost !py-1.5 !px-3" href="{{ admin_url('documents/edit/') }}?key={{ rawurlencode($key) }}&amp;lang={{ $lang }}">{{ icon('pencil', 'w-4 h-4') }} {{ tr3('Edit in the dashboard', 'Modifier dans le tableau de bord', 'تحرير في لوحة التحكم') }}</a>@endif
    </div>
    @if($fallback)<p class="mt-5 rounded-xl border border-amber-500/40 bg-amber-500/10 p-3 text-sm">{{ tr3('This document is not available in your language yet. It is shown in:', 'Ce document n’est pas encore disponible dans votre langue. Il s’affiche en :', 'هذه الوثيقة غير متاحة بلغتك بعد. تُعرض بـ:') }} {{ ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'][$lang] }}.</p>@endif
    @if(!in_array($doc['meta']['status'], ['approved', 'published'], true))<p class="mt-5 rounded-xl border border-amber-500/40 bg-amber-500/10 p-3 text-sm" role="status">{{ tr3('Not approved. This text is a working draft and is not an official commitment of W5D.', 'Non approuvé. Ce texte est un brouillon de travail et n’engage pas W5D.', 'غير معتمد. هذا النص مسودة عمل ولا يُلزم W5D.') }}</p>@endif
    <x-doc-toc :items="$toc" />
    <div class="doc-body" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}" lang="{{ $lang }}">
      @foreach($blocks as $b)@widget('doc/' . $b['type'], $b)@endforeach
    </div>
  </div>
</article>
@endsection
