@php $tag = !empty($d['ordered']) ? 'ol' : 'ul'; @endphp
<{{ $tag }} class="mt-4 space-y-2 ps-6 text-slate-700 dark:text-slate-300 {{ !empty($d['ordered']) ? 'list-decimal' : 'list-disc' }}">
  @foreach($d['items'] as $it)<li class="leading-8 {{ ($it['depth'] ?? 0) > 0 ? 'ms-6' : '' }}">{{ rich($it['text']) }}</li>@endforeach
</{{ $tag }}>
