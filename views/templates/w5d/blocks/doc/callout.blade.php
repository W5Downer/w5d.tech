@php
  $k = $d['kind'] ?? 'note';
  $tone = ['note' => 'border-sky-500/40 bg-sky-500/10', 'warning' => 'border-amber-500/40 bg-amber-500/10', 'lawyer' => 'border-violet-500/40 bg-violet-500/10', 'owner' => 'border-rose-500/40 bg-rose-500/10'][$k] ?? 'border-sky-500/40 bg-sky-500/10';
  $ico = ['note' => 'info', 'warning' => 'triangle-alert', 'lawyer' => 'scale', 'owner' => 'lock'][$k] ?? 'info';
  $def = ['note' => tr3('Note', 'Remarque', 'ملاحظة'), 'warning' => tr3('Warning', 'Attention', 'تنبيه'), 'lawyer' => tr3('Lawyer to confirm', 'À confirmer par un avocat', 'يؤكّده محامٍ'), 'owner' => tr3('Owner only', 'Propriétaire uniquement', 'للمالك فقط')][$k] ?? '';
@endphp
<aside class="mt-6 rounded-2xl border p-5 {{ $tone }}" role="note">
  <p class="font-display font-semibold flex items-center gap-2">{{ icon($ico, 'w-5 h-5') }} {{ !empty($d['title']) ? rich($d['title']) : $def }}</p>
  <div class="text-sm">@foreach($d['blocks'] as $b)@widget('doc/' . $b['type'], $b)@endforeach</div>
</aside>
