@php
  $mode = $d['mode'] ?? 'all';
  $rows = $mode === 'offer' ? \W5D\Bg::offered() : \W5D\Bg::rows();
  $macros = \W5D\Content::all('macros');
  $pick = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['macro'] ?? ''));
  if ($mode !== 'offer' && $pick !== '' && isset($macros[$pick])) $rows = array_values(array_filter($rows, fn($r) => $r['macro'] === $pick));
  $cats = \W5D\Bg::categories();
  $asOf = \W5D\Variables::get('dates.as_of');
@endphp
<x-section :d="$d">
  @if($mode !== 'offer')
  <nav class="flex flex-wrap gap-2 mb-5" aria-label="{{ tr3('Filter by macro work', 'Filtrer par macro-travail', 'التصفية حسب العمل الكبير') }}">
    <a class="tier-badge {{ $pick === '' ? 'ring-2 ring-brand-500' : '' }}" href="{{ url('/businesses-group/services/') }}">{{ tr3('All', 'Tous', 'الكل') }}</a>
    @foreach($macros as $m)<a class="tier-badge {{ $pick === $m['slug'] ? 'ring-2 ring-brand-500' : '' }}" href="{{ url('/businesses-group/services/') }}?macro={{ $m['slug'] }}">{{ t($m['name'] ?? $m['title'] ?? $m['slug']) }}</a>@endforeach
  </nav>
  @endif
  @if(!$rows)
    <p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/20 p-6 text-slate-700 dark:text-slate-300 max-w-3xl">{{ rich($d['empty'] ?? '') }} <span class="text-xs">{{ tr3('As of', 'Au', 'بتاريخ') }} {{ $asOf }}.</span></p>
  @else
  <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10">
    <table class="w5-table">
      <thead><tr>
        <th scope="col">{{ tr3('Service', 'Service', 'الخدمة') }}</th><th scope="col">{{ tr3('Macro work', 'Macro-travail', 'العمل الكبير') }}</th>
        <th scope="col">{{ tr3('Primary category', 'Catégorie principale', 'الفئة الرئيسية') }}</th><th scope="col">{{ tr3('Secondary', 'Secondaires', 'الفئات الثانوية') }}</th>
        <th scope="col">{{ tr3('Status', 'Statut', 'الحالة') }}</th><th scope="col">{{ tr3('Mapping', 'Correspondance', 'التصنيف') }}</th>
      </tr></thead>
      <tbody>
      @foreach($rows as $r)
        @php $sv = \W5D\Content::get('services', $r['slug']); @endphp
        <tr>
          <td><a class="link-underline" href="{{ url('/services/' . $r['slug'] . '/') }}">{{ t($sv['title'] ?? $r['title_en']) }}</a></td>
          <td>{{ t(($macros[$r['macro']]['name'] ?? $macros[$r['macro']]['title'] ?? $r['macro'])) }}</td>
          <td><span class="font-mono text-xs">{{ $r['primary_category_id'] }}</span> {{ $cats[$r['primary_category_id']]['name'] ?? '' }}</td>
          <td class="font-mono text-xs">{{ implode(', ', \W5D\Bg::secondary($r)) ?: '—' }}</td>
          <td><span class="tier-badge">{{ \W5D\Bg::statusLabel($r['delivery_status_default']) }}</span></td>
          <td class="text-xs">{{ tr3('Declared by W5D', 'Déclarée par W5D', 'بإعلان من W5D') }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  @endif
  @if(!empty($d['note']))<p class="text-xs text-slate-600 dark:text-slate-400 mt-3 max-w-3xl">{{ rich($d['note']) }}</p>@endif
  <x-ctas :list="$d['ctas'] ?? []" />
</x-section>
