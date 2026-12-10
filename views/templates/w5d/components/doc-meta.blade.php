@props(['meta' => [], 'lang' => 'en'])
<dl class="mt-6 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2 rounded-2xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5 p-5">
  @if(!empty($meta['id']))<div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Document ID', 'Identifiant', 'رقم الوثيقة') }}</dt><dd class="font-mono">{{ $meta['id'] }}</dd></div>@endif
  <div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Version', 'Version', 'الإصدار') }}</dt><dd class="font-mono">{{ $meta['version'] ?? '0.1' }}@if(!empty($meta['date'])) · {{ $meta['date'] }}@endif</dd></div>
  <div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Status', 'Statut', 'الحالة') }}</dt><dd><x-doc-badge kind="status" :value="$meta['status'] ?? 'draft'" /></dd></div>
  <div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Audience', 'Public concerné', 'الفئة المعنية') }}</dt><dd><x-doc-badge kind="vis" :value="$meta['visibility'] ?? 'owner'" /></dd></div>
  @if(!empty($meta['owner']))<div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Responsible owner', 'Responsable', 'المسؤول') }}</dt><dd>{{ $meta['owner'] }}</dd></div>@endif
  @if(($meta['legal_review'] ?? 'none') === 'done')<div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Professional review', 'Revue professionnelle', 'المراجعة المهنية') }}</dt><dd>{{ $meta['reviewed_by'] ?? '' }} · {{ $meta['reviewed_on'] ?? '' }}</dd></div>
  @elseif(($meta['legal_review'] ?? 'none') === 'required')<div><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Professional review', 'Revue professionnelle', 'المراجعة المهنية') }}</dt><dd class="text-amber-700 dark:text-amber-300">{{ tr3('Required, not yet recorded', 'Requise, pas encore enregistrée', 'مطلوبة ولم تُسجَّل بعد') }}</dd></div>@endif
  @if(!empty($meta['superseded_by']))<div class="sm:col-span-2"><dt class="text-xs uppercase tracking-wider opacity-70">{{ tr3('Replaced by', 'Remplacé par', 'حلّت محلّها') }}</dt><dd><a class="underline" href="{{ url('/documents/' . $meta['superseded_by'] . '/') }}">{{ $meta['superseded_by'] }}</a></dd></div>@endif
</dl>
