@props(['items' => []])
@if(count($items) > 2)
<nav class="mt-6 rounded-2xl border border-slate-200 dark:border-white/10 p-5" aria-label="{{ tr3('Contents', 'Sommaire', 'المحتويات') }}">
  <p class="font-display font-semibold">{{ tr3('Contents', 'Sommaire', 'المحتويات') }}</p>
  <ol class="mt-2 space-y-1 text-sm">@foreach($items as $h)<li class="{{ $h['level'] > 2 ? 'ms-5' : '' }}"><a class="underline decoration-brand-500/40 hover:decoration-brand-500" href="#{{ $h['id'] }}">{{ rich($h['text']) }}</a></li>@endforeach</ol>
</nav>
@endif
