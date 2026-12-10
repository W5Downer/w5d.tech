@php $lv = max(1, min(4, (int)($d['level'] ?? 2))); $tag = 'h' . min(4, $lv + 1); $cls = [1 => 'text-3xl sm:text-4xl mt-10', 2 => 'text-2xl sm:text-3xl mt-10', 3 => 'text-xl mt-8', 4 => 'text-lg mt-6'][$lv]; @endphp
<{{ $tag }} id="{{ $d['id'] }}" class="font-display font-bold tracking-tight text-slate-900 dark:text-white scroll-mt-28 {{ $cls }}">{{ rich($d['text']) }}</{{ $tag }}>
