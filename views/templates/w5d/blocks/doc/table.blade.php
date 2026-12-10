<div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5">
  <table class="w5-table">
    <thead><tr>@foreach($d['head'] as $h)<th scope="col">{{ rich($h) }}</th>@endforeach</tr></thead>
    <tbody>@foreach($d['rows'] as $r)<tr>@foreach($d['head'] as $i => $h)<td>{{ rich($r[$i] ?? '') }}</td>@endforeach</tr>@endforeach</tbody>
  </table>
</div>
