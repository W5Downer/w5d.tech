@php
  $can = $v['can']; $t = $v['totals']; $tk = $v['tokens']; $b = admin_url('funding/'); $cur = \W5D\Variables::get('money.currency');
  $badge = fn($ok) => $ok ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'border-amber-500/40 bg-amber-500/10 text-amber-800 dark:text-amber-200';
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('Mode', 'Mode', 'الوضع') }} <code>{{ $tk['mode'] }}</code>. {{ tr3('Every switch and amount is a', 'Chaque interrupteur et chaque montant est un jeton', 'كل مفتاح وكل مبلغ هو رمز') }} <code>.env</code> {{ tr3('token (see', '(voir', '(انظر') }} <code>.env.example</code>). {{ tr3('A channel is open only when every condition is proven; if a check cannot run, it stays closed. The legal and fiscal wording is research to verify with a Tunisian accountant and lawyer', 'Un canal n’est ouvert que lorsque chaque condition est prouvée ; si un contrôle ne peut pas s’exécuter, il reste fermé. Les formulations juridiques et fiscales sont des recherches à faire vérifier par un comptable et un avocat tunisiens', 'لا تُفتح القناة إلا عند إثبات كل الشروط؛ وإذا تعذّر إجراء فحص تبقى مغلقة. الصياغة القانونية والضريبية مجرد بحث يجب التحقق منه مع محاسب ومحامٍ تونسيين') }} (<code>docs/LEGAL-REVIEW.md</code>).</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash data-kind="{{ $flash['kind'] === 'ok' ? 'ok' : 'error' }}">{{ $flash['msg'] }}</p>@endif
@if($v['errors'])<div class="mb-6 rounded-2xl border border-red-500/40 bg-red-500/10 p-4 text-sm" role="alert" data-funding-errors><p class="font-semibold">{{ tr3('Configuration errors: the build fails until these are fixed.', 'Erreurs de configuration : la construction échoue tant qu’elles ne sont pas corrigées.', 'أخطاء في الإعداد: يفشل البناء حتى تُصحَّح.') }}</p><ul class="list-disc ps-5 mt-1">@foreach($v['errors'] as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<h2 class="font-display font-semibold mb-3">{{ tr3('Registry activation fund: required vs achieved', 'Fonds d’activation du registre : requis et atteint', 'صندوق تفعيل السجل: المطلوب والمحقَّق') }}</h2>
<div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5" data-funding-fund>
  <dl class="grid gap-4 sm:grid-cols-4 text-sm">
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Required (target)', 'Requis (objectif)', 'المطلوب (الهدف)') }}</dt><dd class="font-display text-2xl font-bold">{{ $tk['rne_budget_tnd'] }} {{ $cur }}</dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Achieved (restricted F2 + completed F4)', 'Atteint (F2 affecté + F4 finalisé)', 'المحقَّق (F2 مقيَّد + F4 مكتمل)') }}</dt><dd class="font-display text-2xl font-bold">{{ $tk['achieved_tnd'] }} {{ $cur }}</dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Gap', 'Écart', 'الفجوة') }}</dt><dd class="font-display text-2xl font-bold">{{ $tk['gap_tnd'] }} {{ $cur }}</dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('In escrow (not a sale)', 'En séquestre (pas une vente)', 'في الضمان (ليس بيعًا)') }}</dt><dd class="font-display text-2xl font-bold">{{ $tk['f4_escrowed_tnd'] }} {{ $cur }}</dd></div>
  </dl>
  <div class="mt-4 h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $t['pct'] }}"><i class="block h-full bg-gradient-to-r from-violet-500 to-cyan-500" style="width: {{ $t['pct'] }}%"></i></div>
  <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ $t['pct'] }}% {{ tr3('of the target. Sponsors counted:', 'de l’objectif. Sponsors comptés :', 'من الهدف. عدد الرعاة المحتسبين:') }} {{ $t['sponsors'] }}. {{ tr3('Activation fee token:', 'Jeton des frais d’activation :', 'رمز رسوم التفعيل:') }} {{ $tk['rne_fee_tnd'] }} {{ $cur }}. {{ tr3('Minimum sponsorship:', 'Parrainage minimum :', 'الحد الأدنى للرعاية:') }} {{ $tk['f2_min_tnd'] }} {{ $cur }}.</p>
</div>

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('Channels', 'Canaux', 'القنوات') }}</h2>
<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
@foreach($v['channels'] as $c)
  <div class="rounded-2xl border p-4 {{ $badge($c['available']) }}" data-channel="{{ $c['channel'] }}" data-available="{{ $c['available'] ? '1' : '0' }}">
    <p class="font-display font-semibold">{{ $c['channel'] }} · {{ $c['available'] ? tr3('available', 'disponible', 'متاح') : tr3('unavailable', 'indisponible', 'غير متاح') }}</p>
    <p class="text-sm mt-1">{{ $c['reason_text'] }}</p><p class="text-xs mt-1 font-mono opacity-70">{{ $c['reason_code'] }}</p>
  </div>
@endforeach
</div>

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('F1 · Owner auto-entrepreneur registration', 'F1 · Immatriculation auto-entrepreneur du propriétaire', 'F1 · تسجيل المالك كمقاول ذاتي') }}</h2>
@if($v['ae'])<p class="text-sm mb-3">{{ tr3('Recorded:', 'Enregistré :', 'سُجّل:') }} <span class="font-mono">{{ $v['ae']['rvalue'] }}</span> {{ tr3('on', 'le', 'بتاريخ') }} <strong>{{ $v['ae']['recorded_on'] }}</strong> {{ tr3('by', 'par', 'بواسطة') }} {{ $v['ae']['recorded_by'] }}.</p>@else<p class="text-sm mb-3 text-slate-600 dark:text-slate-400">{{ tr3('Not recorded. F1 stays closed until the authority’s reference and its date are entered.', 'Non enregistré. F1 reste fermé tant que la référence de l’autorité et sa date ne sont pas saisies.', 'غير مسجّل. تبقى F1 مغلقة حتى يُدخَل مرجع الجهة وتاريخه.') }}</p>@endif
@if($can)
<form method="post" action="{{ $b . 'record' }}" class="flex flex-wrap gap-2 items-end">{!! csrf_field() !!}
  <label class="text-xs">{{ tr3('Reference as issued', 'Référence telle que délivrée', 'المرجع كما صدر') }}<input class="field !py-1 text-sm block" name="reference" required maxlength="120"></label>
  <label class="text-xs">{{ tr3('Date', 'Date', 'التاريخ') }}<input class="field !py-1 text-sm block" name="recorded_on" type="date" required></label>
  <label class="text-xs">{{ tr3('Note', 'Note', 'ملاحظة') }}<input class="field !py-1 text-sm block" name="note" maxlength="300"></label>
  <button class="btn-focus text-sm" type="submit">{{ tr3('Record (append-only)', 'Enregistrer (ajout seul)', 'تسجيل (إضافة فقط)') }}</button>
</form>
@endif

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('F6 · Owner salary', 'F6 · Salaire du propriétaire', 'F6 · راتب المالك') }}</h2>
<div class="rounded-2xl border p-4 {{ $badge($v['salary']['state'] === 'deferred') }}" data-salary-tile data-salary-state="{{ $v['salary']['state'] }}">
  <p class="font-display font-semibold">{{ $v['salary']['state'] === 'deferred' ? tr3('Deferred', 'Différé', 'مؤجَّل') : ($v['salary']['state'] === 'condition_met' ? tr3('Deferral condition met', 'Condition de report remplie', 'شرط التأجيل متحقق') : tr3('Not deferred', 'Non différé', 'غير مؤجَّل')) }}</p>
  <p class="text-sm mt-1">{{ $v['salary']['text'] }}</p>
</div>

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('F2 · Restricted sponsorships', 'F2 · Parrainages affectés', 'F2 · رعايات مقيَّدة') }}</h2>
<p class="text-sm mb-3 text-slate-600 dark:text-slate-400">{{ tr3('Templates:', 'Modèles :', 'النماذج:') }} <a class="btn-link" href="{{ $b . 'download/?kind=f2&pdf=1' }}">{{ tr3('sponsorship agreement (PDF)', 'accord de parrainage (PDF)', 'اتفاقية الرعاية (PDF)') }}</a>. {{ tr3('Public form:', 'Formulaire public :', 'النموذج العام:') }} <a class="btn-link" href="{{ url('/sponsor/') }}">/sponsor/</a>. {{ tr3('A pledge is not money: it counts only after you record the signed agreement and the arrival date.', 'Une promesse n’est pas de l’argent : elle ne compte qu’après l’enregistrement de l’accord signé et de la date d’arrivée.', 'التعهّد ليس مالًا: لا يُحتسب إلا بعد تسجيل الاتفاقية الموقّعة وتاريخ الوصول.') }}</p>
@if(!$v['sponsorships'])<p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-5 text-sm text-slate-600 dark:text-slate-400">{{ tr3('No pledge yet.', 'Aucune promesse pour l’instant.', 'لا تعهّدات بعد.') }}</p>@else
<div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('Ref', 'Réf.', 'المرجع') }}</th><th>{{ tr3('Sponsor', 'Sponsor', 'الراعي') }}</th><th class="text-end">{{ tr3('Amount', 'Montant', 'المبلغ') }}</th><th>{{ tr3('Status', 'Statut', 'الحالة') }}</th><th>{{ tr3('Action', 'Action', 'إجراء') }}</th></tr></thead><tbody>
@foreach($v['sponsorships'] as $s)
  <tr><td class="font-mono text-xs">{{ $s['ref'] }}<br><span class="text-slate-600 dark:text-slate-400">{{ substr((string)$s['created_at'], 0, 10) }}</span></td><td>{{ $s['sponsor_name'] }}<br><span class="text-xs text-slate-600 dark:text-slate-400">{{ $s['email'] }}</span></td><td class="text-end tabular-nums">{{ number_format((float)$s['amount_tnd'], 2) }}</td><td><span class="tier-badge">{{ $s['status'] }}</span>@if($s['received_on'])<br><span class="text-xs">{{ $s['received_on'] }} · {{ $s['agreement_ref'] }}</span>@endif</td>
  <td>@if($can)
    @if($s['status'] === 'pledged')<form method="post" action="{{ $b . 'sponsorship' }}" class="flex flex-wrap gap-1.5 items-center">{!! csrf_field() !!}<input type="hidden" name="id" value="{{ $s['id'] }}"><input class="field !py-1 text-xs w-36" name="agreement_ref" placeholder="{{ tr3('Signed agreement ref', 'Réf. de l’accord signé', 'مرجع الاتفاقية الموقّعة') }}" aria-label="{{ tr3('Agreement reference', 'Référence de l’accord', 'مرجع الاتفاقية') }}"><input class="field !py-1 text-xs" type="date" name="on" aria-label="{{ tr3('Date received', 'Date de réception', 'تاريخ الاستلام') }}"><button class="btn-focus !py-1 !px-2 text-xs" name="status" value="received" type="submit">{{ tr3('Mark received', 'Marquer reçu', 'تحديد كمستلم') }}</button><button class="btn-ghost !py-1 !px-2 text-xs" name="status" value="cancelled" type="submit">{{ tr3('Cancel', 'Annuler', 'إلغاء') }}</button></form>
    @elseif($s['status'] === 'received')<form method="post" action="{{ $b . 'sponsorship' }}" class="flex gap-1.5 items-center">{!! csrf_field() !!}<input type="hidden" name="id" value="{{ $s['id'] }}"><input class="field !py-1 text-xs" type="date" name="on" aria-label="{{ tr3('Date refunded', 'Date de remboursement', 'تاريخ الاسترداد') }}"><button class="btn-ghost !py-1 !px-2 text-xs" name="status" value="refunded" type="submit">{{ tr3('Refund', 'Rembourser', 'استرداد') }}</button></form>@endif
    <a class="btn-link text-xs" href="{{ $b . 'download/?kind=f2&id=' . $s['id'] }}">{{ tr3('Agreement (.txt)', 'Accord (.txt)', 'الاتفاقية (.txt)') }}</a>
  @endif</td></tr>
@endforeach</tbody></table></div>
@endif

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('F4 · Pre-sold credits (escrow until', 'F4 · Crédits prévendus (séquestre jusqu’à', 'F4 · أرصدة مباعة مسبقًا (ضمان حتى') }} “{{ $tk['f4_condition'] }}”)</h2>
<p class="text-sm mb-3 text-slate-600 dark:text-slate-400">{{ tr3('Template:', 'Modèle :', 'النموذج:') }} <a class="btn-link" href="{{ $b . 'download/?kind=f4&pdf=1' }}">{{ tr3('pre-sale contract (PDF)', 'contrat de prévente (PDF)', 'عقد البيع المسبق (PDF)') }}</a>. {{ tr3('Condition met now:', 'Condition remplie actuellement :', 'الشرط متحقق الآن:') }} <strong data-condition-met="{{ $v['condition_met'] ? '1' : '0' }}">{{ $v['condition_met'] ? tr3('yes', 'oui', 'نعم') : tr3('no', 'non', 'لا') }}</strong>. {{ tr3('A pre-sale is never a completed sale before that.', 'Une prévente n’est jamais une vente conclue avant cela.', 'البيع المسبق ليس بيعًا مكتملًا قبل ذلك.') }}</p>
@if($can)
<form method="post" action="{{ $b . 'presale' }}" class="mb-4 flex flex-wrap gap-2 items-end">{!! csrf_field() !!}<input type="hidden" name="do" value="add">
  <label class="text-xs">{{ tr3('Client', 'Client', 'العميل') }}<input class="field !py-1 text-sm block" name="client_name" required maxlength="120"></label>
  <label class="text-xs">{{ tr3('E-mail', 'E-mail', 'البريد الإلكتروني') }}<input class="field !py-1 text-sm block" name="email" type="email" required></label>
  <label class="text-xs">{{ tr3('Amount', 'Montant', 'المبلغ') }}<input class="field !py-1 text-sm block w-28" name="amount" required inputmode="decimal"></label>
  <label class="text-xs">{{ tr3('Credits', 'Crédits', 'الأرصدة') }}<input class="field !py-1 text-sm block w-20" name="credits" type="number" min="1" required></label>
  <button class="btn-focus text-sm" type="submit">{{ tr3('Draft contract', 'Rédiger le contrat', 'صياغة العقد') }}</button>
</form>
@endif
@if($v['presales'])
<div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('Ref', 'Réf.', 'المرجع') }}</th><th>{{ tr3('Client', 'Client', 'العميل') }}</th><th class="text-end">{{ tr3('Amount', 'Montant', 'المبلغ') }}</th><th>{{ tr3('Credits', 'Crédits', 'الأرصدة') }}</th><th>{{ tr3('Status', 'Statut', 'الحالة') }}</th><th>{{ tr3('Action', 'Action', 'إجراء') }}</th></tr></thead><tbody>
@foreach($v['presales'] as $p)
  <tr><td class="font-mono text-xs">{{ $p['ref'] }}</td><td>{{ $p['client_name'] }}<br><span class="text-xs text-slate-600 dark:text-slate-400">{{ $p['email'] }}</span></td><td class="text-end tabular-nums">{{ number_format((float)$p['amount_tnd'], 2) }}</td><td>{{ $p['credits'] }}</td><td><span class="tier-badge">{{ $p['status'] }}</span>@if($p['escrow_ref'])<br><span class="text-xs">{{ $p['escrow_ref'] }} · {{ $p['escrowed_on'] }}</span>@endif</td>
  <td>@if($can)<form method="post" action="{{ $b . 'presale' }}" class="flex flex-wrap gap-1.5 items-center">{!! csrf_field() !!}<input type="hidden" name="id" value="{{ $p['id'] }}"><input class="field !py-1 text-xs" type="date" name="on" aria-label="{{ tr3('Date', 'Date', 'التاريخ') }}">@if($p['status'] === 'draft')<input class="field !py-1 text-xs w-32" name="escrow_ref" placeholder="{{ tr3('Escrow ref', 'Réf. séquestre', 'مرجع الضمان') }}" aria-label="{{ tr3('Escrow reference', 'Référence du séquestre', 'مرجع الضمان') }}"><button class="btn-focus !py-1 !px-2 text-xs" name="do" value="escrowed" type="submit">{{ tr3('Escrowed', 'Mis en séquestre', 'وُضع في الضمان') }}</button>@endif @if($p['status'] === 'escrowed')<button class="btn-focus !py-1 !px-2 text-xs" name="do" value="completed" type="submit">{{ tr3('Complete', 'Finaliser', 'إكمال') }}</button>@endif @if(in_array($p['status'], ['draft', 'escrowed'], true))<button class="btn-ghost !py-1 !px-2 text-xs" name="do" value="refunded" type="submit">{{ tr3('Refund', 'Rembourser', 'استرداد') }}</button>@endif</form>
    <a class="btn-link text-xs" href="{{ $b . 'download/?kind=f4&id=' . $p['id'] }}">{{ tr3('Contract (.txt)', 'Contrat (.txt)', 'العقد (.txt)') }}</a>@endif</td></tr>
@endforeach</tbody></table></div>
@endif

<h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('AdSense (accrued, never a dependency)', 'AdSense (cumulé, jamais une dépendance)', 'AdSense (مستحق، وليس اعتمادًا)') }}</h2>
<div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 text-sm" data-ads-box>
  <dl class="grid gap-4 sm:grid-cols-4">
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Status', 'Statut', 'الحالة') }}</dt><dd class="font-display text-xl font-bold">{{ $v['ads']['status'] }}</dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Accrued', 'Cumulé', 'المستحق') }}</dt><dd class="font-display text-xl font-bold">{{ $tk['ads_accrued_tnd'] }} {{ $cur }} <span class="text-xs font-normal">({{ $tk['ads_accrued_usd'] }} USD)</span></dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Withdrawn', 'Retiré', 'المسحوب') }}</dt><dd class="font-display text-xl font-bold">{{ $tk['ads_withdrawn_tnd'] }} {{ $cur }}</dd></div>
    <div><dt class="text-slate-600 dark:text-slate-400">{{ tr3('Withdrawal allowed', 'Retrait autorisé', 'السحب مسموح') }}</dt><dd class="font-display text-xl font-bold">{{ $v['ads']['can_withdraw'] ? tr3('yes', 'oui', 'نعم') : tr3('no', 'non', 'لا') }}</dd></div>
  </dl>
  <p class="mt-3" data-ads-gate="{{ $v['gate']['ok'] ? '1' : '0' }}"><strong>{{ tr3('Can apply:', 'Peut candidater :', 'يمكن التقديم:') }} {{ $v['gate']['ok'] ? tr3('yes', 'oui', 'نعم') : tr3('no', 'non', 'لا') }}.</strong> {{ $v['gate']['reason_text'] }} {{ tr3('Substantive pages', 'Pages substantielles', 'الصفحات الجوهرية') }} {{ $v['gate']['counted'] }} / {{ $v['gate']['needed'] }} ({{ tr3('service', 'service', 'خدمة') }} {{ $v['gate']['by_kind']['service'] ?? 0 }}, {{ tr3('macro', 'macro', 'ماكرو') }} {{ $v['gate']['by_kind']['macro'] ?? 0 }}, {{ tr3('trust', 'confiance', 'الثقة') }} {{ $v['gate']['by_kind']['trust'] ?? 0 }}; {{ tr3('each needs 5', '5 requises pour chacune', '5 لكل نوع') }}). {{ tr3('Refresh with', 'Actualiser avec', 'للتحديث استخدم') }} <code>php bin/ads-gate.php</code>{{ $v['gate']['computed_at'] ? ' (' . tr3('last', 'dernier', 'آخر') . ' ' . substr($v['gate']['computed_at'], 0, 16) . ')' : '' }}.</p>
</div>
<h3 class="font-display font-semibold mt-6 mb-2 text-sm">{{ tr3('Rejection log (append-only)', 'Journal des rejets (ajout seul)', 'سجل الرفض (إضافة فقط)') }}</h3>
@if($can)
<form method="post" action="{{ $b . 'ads-rejection' }}" class="mb-3 flex flex-wrap gap-2 items-end">{!! csrf_field() !!}
  <label class="text-xs">{{ tr3('Date', 'Date', 'التاريخ') }}<input class="field !py-1 text-sm block" type="date" name="date" required></label>
  <label class="text-xs">{{ tr3('Rejection type', 'Type de rejet', 'نوع الرفض') }}<input class="field !py-1 text-sm block" name="rejection_type" required maxlength="120"></label>
  <label class="text-xs grow">{{ tr3('Corrective action', 'Action corrective', 'الإجراء التصحيحي') }}<input class="field !py-1 text-sm block w-full" name="corrective_action" required maxlength="1000"></label>
  <button class="btn-focus text-sm" type="submit">{{ tr3('Log', 'Consigner', 'تسجيل') }}</button>
</form>
@endif
@if($v['rejections'])
<div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('Date', 'Date', 'التاريخ') }}</th><th>{{ tr3('Type', 'Type', 'النوع') }}</th><th>{{ tr3('Corrective action', 'Action corrective', 'الإجراء التصحيحي') }}</th><th>{{ tr3('Re-applied', 'Redéposé', 'أُعيد التقديم') }}</th></tr></thead><tbody>
@foreach($v['rejections'] as $r)<tr><td class="font-mono text-xs">{{ $r['date'] }}</td><td>{{ $r['rejection_type'] }}</td><td class="max-w-md text-xs">{{ $r['corrective_action'] }}</td><td>@if($r['reapplied_at']){{ $r['reapplied_at'] }}@elseif($can)<form method="post" action="{{ $b . 'ads-reapplied' }}" class="flex gap-1.5">{!! csrf_field() !!}<input type="hidden" name="id" value="{{ $r['id'] }}"><input class="field !py-1 text-xs" type="date" name="on" aria-label="{{ tr3('Re-applied on', 'Redéposé le', 'أُعيد التقديم في') }}"><button class="btn-ghost !py-1 !px-2 text-xs" type="submit">{{ tr3('Set', 'Définir', 'تحديد') }}</button></form>@else —@endif</td></tr>@endforeach
</tbody></table></div>
@else<p class="text-sm text-slate-600 dark:text-slate-400">{{ tr3('No rejection logged.', 'Aucun rejet consigné.', 'لا رفض مسجّل.') }}</p>@endif
