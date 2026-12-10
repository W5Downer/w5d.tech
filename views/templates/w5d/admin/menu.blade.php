@extends('admin.layout')
@section('title', t($menu['label']))
@section('content')
<header class="mb-6"><p class="eyebrow">{{ __('admin.title') }}</p><div class="flex items-center gap-3"><h1 class="font-display text-2xl sm:text-3xl font-bold flex items-center gap-3 text-slate-900 dark:text-white min-w-0">{{ icon($menu['icon'], 'w-7 h-7 text-brand-500 shrink-0') }} <span class="min-w-0">{{ t($menu['label']) }}</span></h1><span class="hidden lg:inline-flex">{{ help_btn('admin.' . $menu['slug'], t($menu['label']), 'start', 'page') }}</span></div></header>

@if($v['kind'] === 'crud')
  @php $can = $v['can']; $slug = $v['slug']; $d = $v['def']; @endphp
  <div class="mb-4 flex flex-wrap items-center gap-3">
    @if(in_array('create', $can, true))<a class="btn-peak" href="{{ admin_url($slug . '/new/') }}">{{ icon('plus', 'w-4 h-4') }} {{ __('ux.crud_new') }}</a>@endif
    <p class="text-xs text-slate-600 dark:text-slate-400">
      {{ __('ux.crud_you_can') }}:
      @forelse($can as $a)<span class="tier-badge">{{ __('ux.crud_' . $a . '_l') }}</span> @empty<span class="tier-badge">{{ __('ux.crud_readonly') }}</span>@endforelse
      @if(!empty($v['scoped']))· {{ __('ux.crud_scope') }}@endif
    </p>
  </div>
  @if(!empty($v['error']))<p class="mb-4 rounded-lg border border-red-500/40 bg-red-500/10 p-3 text-sm">{{ $v['error'] }}</p>@endif
  @if(empty($v['rows']))
    <p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-400">{{ __('ux.crud_none') }}</p>
  @else
    @php $cols = array_keys($v['rows'][0]); $hasAct = count(array_intersect($can, ['update', 'delete'])) > 0; @endphp
    @if(count($v['rows']) > 12)<div class="mb-3"><label class="sr-only" for="adm-filter">{{ __('ux.crud_search') }}</label><input id="adm-filter" type="search" class="field max-w-sm" placeholder="{{ __('ux.crud_search') }}" data-filter="#adm-table"></div>@endif
    <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 overflow-hidden">
      <table class="w5-table w5-stack"><thead><tr>@foreach($cols as $c)<th scope="col">{{ $c }}</th>@endforeach @if($hasAct)<th scope="col">{{ __('ux.crud_actions') }}</th>@endif</tr></thead>
      <tbody id="adm-table">
        @foreach($v['rows'] as $row)
          <tr data-filter-item="{{ mb_strtolower(implode(' ', array_map('strval', $row))) }}">
            @foreach($row as $c => $cell)<td data-label="{{ $c }}" @if(is_numeric($cell)) class="tabular-nums" @endif>@if($c === 'status')<span class="tier-badge">{{ $cell }}</span>@else{{ is_float($cell) ? number_format($cell, 2) : $cell }}@endif</td>@endforeach
            @if($hasAct)
            <td data-label="{{ __('ux.crud_actions') }}"><div class="flex flex-wrap gap-1.5">
              @if(in_array('update', $can, true))<a class="btn-ghost !py-1 !px-2 text-xs" href="{{ admin_url($slug . '/' . $row['id'] . '/edit/') }}" aria-label="{{ __('ux.crud_edit') }} #{{ $row['id'] }}">{{ icon('pencil', 'w-3.5 h-3.5') }} {{ __('ux.crud_edit') }}</a>@endif
              @if(in_array('delete', $can, true))
                <form method="post" action="{{ admin_url($slug . '/delete') }}" data-confirm="{{ __('ux.crud_confirm') }}">{!! csrf_field() !!}<input type="hidden" name="id" value="{{ $row['id'] }}"><button class="btn-ghost !py-1 !px-2 text-xs text-red-600 dark:text-red-400" type="submit" aria-label="{{ __('ux.crud_delete') }} #{{ $row['id'] }}">{{ icon('trash-2', 'w-3.5 h-3.5') }} {{ __('ux.crud_delete') }}</button></form>
              @endif
            </div></td>
            @endif
          </tr>
        @endforeach
      </tbody></table>
    </div>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">{{ count($v['rows']) }} {{ __('ux.crud_rows') }}</p>
  @endif

@elseif($v['kind'] === 'table')
  @if(!empty($v['note']))<p class="mb-4 text-sm text-slate-600 dark:text-slate-400">{{ $v['note'] }}</p>@endif
  @if(!empty($v['error']))<p class="mb-4 rounded-lg border border-red-500/40 bg-red-500/10 p-3 text-sm">{{ $v['error'] }}</p>@endif
  @if(empty($v['rows']))
    <p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-400">{{ __('lbl.none') }}</p>
  @else
    @php $cols = array_keys($v['rows'][0]); $st = $v['status_table'] ?? null; @endphp
    @if(count($v['rows']) > 12)<div class="mb-3"><label class="sr-only" for="adm-filter">{{ __('lbl.search') }}</label><input id="adm-filter" type="search" class="field max-w-sm" placeholder="{{ __('lbl.search') }}" data-filter="#adm-table"></div>@endif
    <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5">
      <table class="w5-table"><thead><tr>@foreach($cols as $c)<th scope="col">{{ $c }}</th>@endforeach @if($st)<th scope="col">{{ tr3('Set status', 'Définir le statut', 'تحديد الحالة') }}</th>@endif</tr></thead>
      <tbody id="adm-table">
        @foreach($v['rows'] as $row)
          <tr data-filter-item="{{ mb_strtolower(implode(' ', array_map('strval', $row))) }}">
            @foreach($row as $c => $cell)<td @if(is_numeric($cell)) class="tabular-nums" @endif>@if($c === 'status')<span class="tier-badge">{{ $cell }}</span>@else{{ is_float($cell) ? number_format($cell, 2) : $cell }}@endif</td>@endforeach
            @if($st)
            <td><form method="post" action="{{ admin_url('status') }}" class="flex gap-1">{!! csrf_field() !!}<input type="hidden" name="table" value="{{ $st }}"><input type="hidden" name="id" value="{{ $row['id'] }}"><input type="hidden" name="back" value="{{ $back }}">
              <label class="sr-only" for="s{{ $row['id'] }}">{{ tr3('Status', 'Statut', 'الحالة') }}</label><select id="s{{ $row['id'] }}" name="status" class="field !py-1 !text-xs">@foreach($v['statuses'] as $s)<option value="{{ $s }}" @if(($row['status'] ?? '') === $s) selected @endif>{{ $s }}</option>@endforeach</select><button class="btn-ghost !py-1 !px-2 text-xs" type="submit">{{ __('lbl.save') }}</button></form></td>
            @endif
          </tr>
        @endforeach
      </tbody></table>
    </div>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">{{ count($v['rows']) }} {{ __('admin.rows') }}</p>
  @endif

@elseif($v['kind'] === 'payments')
  <p class="mb-4 text-sm text-slate-600 dark:text-slate-400">{{ tr3('All payment methods. Manual ones (D17, bank transfer, Flouci wallet, Mobiflouss, Mobimoney, Telecomoney, La Poste): check the transfer in your own app, card or statement, then verify or reject. Online ones (Flouci, Konnect, Paymee) settle by themselves when the provider confirms; use “Re-check” if a webhook never arrived. Keys and switches:', 'Tous les moyens de paiement. Les moyens manuels (D17, virement bancaire, portefeuille Flouci, Mobiflouss, Mobimoney, Telecomoney, La Poste) : vérifiez le transfert dans votre application, carte ou relevé, puis validez ou rejetez. Les moyens en ligne (Flouci, Konnect, Paymee) se règlent seuls quand le prestataire confirme ; utilisez « Revérifier » si un webhook n’est jamais arrivé. Clés et interrupteurs :', 'جميع وسائل الدفع. اليدوية (D17 والتحويل البنكي ومحفظة فلوسي وMobiflouss وMobimoney وTelecomoney والبريد): تحقق من التحويل في تطبيقك أو بطاقتك أو كشفك ثم أكّد أو ارفض. الإلكترونية (Flouci وKonnect وPaymee) تُسوّى تلقائيًا عند تأكيد المزوّد؛ استخدم «إعادة التحقق» إذا لم يصل الـ webhook. المفاتيح والمفاتيح التشغيلية:') }} <a class="btn-link" href="{{ admin_url('payment-methods/') }}">{{ tr3('Payment methods', 'Moyens de paiement', 'وسائل الدفع') }}</a>. {{ tr3('The buyer is e-mailed on every outcome.', 'L’acheteur reçoit un e-mail à chaque issue.', 'يُرسَل بريد إلكتروني إلى المشتري عند كل نتيجة.') }}</p>
  @if(!empty($v['error']))<p class="mb-4 rounded-lg border border-red-500/40 bg-red-500/10 p-3 text-sm">{{ $v['error'] }}</p>@endif
  @if(empty($v['rows']))<p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-400">{{ __('lbl.none') }}</p>
  @else
  <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5">
    <table class="w5-table"><thead><tr><th>{{ tr3('Payment', 'Paiement', 'الدفعة') }}</th><th>{{ tr3('Order', 'Commande', 'الطلب') }}</th><th>{{ tr3('Buyer', 'Acheteur', 'المشتري') }}</th><th>{{ tr3('Method', 'Moyen', 'الوسيلة') }}</th><th class="text-end">{{ tr3('Amount', 'Montant', 'المبلغ') }}</th><th>{{ tr3('Sender', 'Expéditeur', 'المرسل') }}</th><th>{{ tr3('Txn / provider', 'Transaction / prestataire', 'المعاملة / المزوّد') }}</th><th>{{ tr3('Status', 'Statut', 'الحالة') }}</th><th>{{ tr3('Action', 'Action', 'إجراء') }}</th></tr></thead><tbody>
    @foreach($v['rows'] as $p)
      <tr>
        <td class="font-mono text-xs">{{ $p['ref'] }}<br><span class="text-slate-600 dark:text-slate-400">{{ $p['created_at'] }}</span></td>
        <td class="font-mono text-xs">{{ $p['order_ref'] }}</td>
        <td>{{ $p['full_name'] }}<br><span class="text-xs text-slate-600 dark:text-slate-400">{{ $p['email'] }}</span></td>
        <td><span class="tier-badge">{{ $p['method'] }}</span></td>
        <td class="text-end tabular-nums">{{ number_format((float)$p['amount'], 2) }} {{ $p['currency'] }}</td>
        <td dir="ltr">{{ $p['sender_gsm'] ?: '—' }}</td>
        <td class="font-mono text-xs">{{ $p['txn_ref'] ?: ($p['provider_ref'] ?? '—') }}@if(!empty($p['gateway_status']))<br><span class="text-slate-600 dark:text-slate-400">{{ $p['gateway_status'] }}</span>@endif</td>
        <td><span class="tier-badge">{{ $p['status'] }}</span>@if($p['note'])<br><span class="text-xs">{{ $p['note'] }}</span>@endif @if($p['verified_by'])<br><span class="text-xs text-slate-600 dark:text-slate-400">{{ $p['verified_by'] }}</span>@endif</td>
        <td>
          @if($p['status'] !== 'verified')
          <form method="post" action="{{ admin_url('payments/review') }}" class="flex flex-col gap-1 min-w-[10rem]">
            {!! csrf_field() !!}<input type="hidden" name="id" value="{{ $p['id'] }}">
            <input class="field !py-1 !text-xs" name="note" maxlength="300" placeholder="{{ tr3('Note (optional, sent to buyer)', 'Note (facultative, envoyée à l’acheteur)', 'ملاحظة (اختيارية، تُرسل إلى المشتري)') }}" aria-label="{{ tr3('Note', 'Note', 'ملاحظة') }}">
            @php $onl = !empty($p['provider_ref']); @endphp
            <div class="flex gap-1 flex-wrap">@if($onl)<button class="btn-focus !py-1 !px-2 text-xs" name="do" value="recheck" type="submit">{{ tr3('Re-check', 'Revérifier', 'إعادة التحقق') }}</button>@else<button class="btn-focus !py-1 !px-2 text-xs" name="do" value="verify" type="submit" @if(!$p['txn_ref']) disabled title="{{ tr3('No transaction reference yet', 'Pas encore de référence de transaction', 'لا مرجع معاملة بعد') }}" @endif>{{ tr3('Verify', 'Valider', 'تأكيد') }}</button>@endif<button class="btn-ghost !py-1 !px-2 text-xs" name="do" value="reject" type="submit">{{ tr3('Reject', 'Rejeter', 'رفض') }}</button></div>
          </form>
          @else — @endif
        </td>
      </tr>
    @endforeach
    </tbody></table>
  </div>
  @endif

@elseif($v['kind'] === 'settings')
  <p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ $v['intro'] }}</p>
  @if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash data-kind="{{ $flash['kind'] === 'ok' ? 'ok' : 'error' }}">{{ $flash['msg'] }}</p>@endif
  <form method="post" action="{{ $v['action'] }}" class="space-y-6" autocomplete="off">
    {!! csrf_field() !!}
    <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5">
      <label for="s-note" class="block text-sm font-medium mb-1">{{ tr3('Reason (required, kept in the change log)', 'Motif (obligatoire, conservé dans le journal des modifications)', 'السبب (إلزامي، يُحفظ في سجل التغييرات)') }}</label>
      <input id="s-note" name="note" class="field" minlength="10" maxlength="500" placeholder="{{ tr3('e.g. Sandbox keys entered for the first test', 'p. ex. clés bac à sable saisies pour le premier test', 'مثال: أُدخلت مفاتيح بيئة الاختبار للتجربة الأولى') }}" required>
      <button class="btn-peak mt-3" type="submit">{{ tr3('Save changes', 'Enregistrer les modifications', 'حفظ التغييرات') }}</button>
    </div>
    @foreach($v['items'] as $it)
    <fieldset class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" id="s-{{ $it['id'] }}">
      <input type="hidden" name="item[{{ $it['id'] }}]" value="1">
      <legend class="sr-only">{{ $it['name'] }}</legend>
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h2 class="font-display text-lg font-semibold flex items-center gap-2">{{ icon($it['icon'], 'w-5 h-5 text-brand-500') }} {{ $it['name'] }}</h2>
          <p class="mt-1 text-sm text-slate-600 dark:text-slate-400 max-w-3xl">{{ $it['doc'] }}</p>
        </div>
        <div class="flex items-center gap-3">
          @if($it['ready'])<span class="rounded-full px-2 py-0.5 text-xs bg-emerald-500/15 text-emerald-700 dark:text-emerald-300">{{ tr3('LIVE', 'EN LIGNE', 'مباشر') }}</span>
          @elseif(!empty($it['implicit']))<span class="rounded-full px-2 py-0.5 text-xs bg-slate-500/15 text-slate-600 dark:text-slate-300">{{ tr3('No token saved', 'Aucun jeton enregistré', 'لا يوجد رمز محفوظ') }}</span>
          @elseif($it['on'])<span class="rounded-full px-2 py-0.5 text-xs bg-red-500/15 text-red-700 dark:text-red-300">{{ tr3('ON but incomplete', 'ACTIVÉ mais incomplet', 'مفعّل لكن غير مكتمل') }}</span>
          @else<span class="rounded-full px-2 py-0.5 text-xs bg-slate-500/15 text-slate-600 dark:text-slate-300">{{ tr3('OFF', 'DÉSACTIVÉ', 'متوقف') }}</span>@endif
          @if(empty($it['implicit']))<label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="on[{{ $it['id'] }}]" value="1" @if($it['on']) checked @endif> {{ tr3('Enabled', 'Activé', 'مفعّل') }}</label>@endif
        </div>
      </div>
      @if(in_array($it['id'], $v['held'] ?? [], true))<p class="mt-3 rounded-lg border border-amber-500/40 bg-amber-500/10 p-3 text-xs" data-held>{{ tr3('Held for the recorded registration: this online method is complete but is not offered to buyers until the registration is recorded in Company status. Manual methods (D17, Flouci wallet, bank...) are not held.', 'En attente de l’immatriculation enregistrée : cette méthode en ligne est complète mais n’est pas proposée aux acheteurs tant que l’immatriculation n’est pas enregistrée dans Statut de l’entreprise. Les méthodes manuelles (D17, portefeuille Flouci, banque...) ne sont pas retenues.', 'محجوزة بانتظار التسجيل المثبت: هذه الوسيلة الإلكترونية مكتملة لكنها لا تُعرض على المشترين حتى يُسجَّل التسجيل في وضع الشركة. الوسائل اليدوية (D17 ومحفظة فلوسي والبنك...) غير محجوزة.') }}</p>@endif
      @if($it['missing'])<p class="mt-3 text-xs text-amber-700 dark:text-amber-300">{{ tr3('Missing or invalid:', 'Manquant ou invalide :', 'ناقص أو غير صالح:') }} {{ implode(', ', $it['missing']) }}. {{ tr3('It cannot go live until these are filled.', 'Ne peut pas être mis en ligne tant que ce n’est pas rempli.', 'لا يمكن تفعيلها قبل استكمال ذلك.') }}</p>@endif
      @if($it['src'] === 'env')<p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Currently read from the server .env. Saving here takes over from .env.', 'Actuellement lu depuis le .env du serveur. L’enregistrement ici prend le relais du .env.', 'تُقرأ حاليًا من ملف .env على الخادم. الحفظ هنا يحلّ محل .env.') }}</p>@endif
      @if(!empty($it['hook']))<p class="mt-3 text-xs">{{ tr3('Webhook URL to register at the provider:', 'URL de webhook à déclarer chez le prestataire :', 'رابط webhook لتسجيله لدى المزوّد:') }} <code class="font-mono select-all" dir="ltr">{{ $it['hook'] }}</code></p>@endif
      @if(!empty($it['note']))<p class="mt-2 text-xs text-amber-700 dark:text-amber-300">{{ $it['note'] }}</p>@endif
      @if(!empty($it['fee_note']))<p class="mt-2 text-xs text-slate-600 dark:text-slate-300"><strong>{{ tr3('Fees:', 'Frais :', 'الرسوم:') }}</strong> {{ $it['fee_note'] }}</p>@endif
      @if(!empty($it['guide']))
      <details class="mt-3 rounded-xl border border-slate-200 dark:border-white/10 p-3 text-sm" data-guide="{{ $it['id'] }}">
        <summary class="cursor-pointer font-semibold">{{ tr3('How this method works, step by step', 'Comment fonctionne ce moyen, pas à pas', 'كيف تعمل هذه الوسيلة خطوة بخطوة') }}</summary>
        <p class="mt-3 text-slate-700 dark:text-slate-300">{{ $it['guide']['what'] }}</p>
        <h3 class="mt-3 font-semibold">{{ tr3('1 · What you set up (once)', '1 · Ce que vous préparez (une fois)', '1 · ما تُعدّه (مرة واحدة)') }}</h3>
        <ol class="list-decimal ps-5 mt-1 space-y-1 text-slate-700 dark:text-slate-300">@foreach($it['guide']['owner'] as $g)<li>{{ $g }}</li>@endforeach</ol>
        <h3 class="mt-3 font-semibold">{{ tr3('2 · What the buyer does', '2 · Ce que fait l’acheteur', '2 · ما يفعله المشتري') }}</h3>
        <ol class="list-decimal ps-5 mt-1 space-y-1 text-slate-700 dark:text-slate-300">@foreach($it['guide']['buyer'] as $g)<li>{{ $g }}</li>@endforeach</ol>
        <h3 class="mt-3 font-semibold">{{ tr3('3 · How you check it before verifying', '3 · Comment vérifier avant de valider', '3 · كيف تتحقق قبل التأكيد') }}</h3>
        <p class="mt-1 text-slate-700 dark:text-slate-300">{{ $it['guide']['check'] }}</p>
        <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Verify only what you can see in your own app, card or statement. Tariffs of operators and La Poste change: confirm them in your own contract.', 'Ne validez que ce que vous voyez dans votre application, carte ou relevé. Les tarifs des opérateurs et de La Poste changent : confirmez-les dans votre contrat.', 'لا تؤكد إلا ما تراه في تطبيقك أو بطاقتك أو كشفك. تتغير تعريفات المشغلين والبريد: تأكد منها في عقدك.') }}</p>
      </details>
      @endif
      <div class="mt-4 grid gap-4 sm:grid-cols-2">
        @foreach($it['fields'] as $f)
          @php $fid = 'f-' . $it['id'] . '-' . $f['k']; $nm = 'f[' . $it['id'] . '][' . $f['k'] . ']'; @endphp
          @if($f['t'] === 'bool')
            <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" name="{{ $nm }}" value="1" @if($f['value'] === '1') checked @endif> {{ $f['label'] }}</label>
          @elseif($f['t'] === 'select')
            <div><label for="{{ $fid }}" class="block text-sm font-medium mb-1">{{ $f['label'] }}</label><select id="{{ $fid }}" name="{{ $nm }}" class="field">@foreach($f['options'] as $ov => $ol)<option value="{{ $ov }}" @if($f['value'] === (string)$ov) selected @endif>{{ $ol }}</option>@endforeach</select></div>
          @elseif($f['t'] === 'secret')
            <div><label for="{{ $fid }}" class="block text-sm font-medium mb-1">{{ $f['label'] }} @if($f['is_set'])<span class="rounded-full px-2 py-0.5 text-xs bg-emerald-500/15 text-emerald-700 dark:text-emerald-300">{{ tr3('stored (hidden)', 'enregistré (masqué)', 'محفوظ (مخفي)') }}</span>@else<span class="rounded-full px-2 py-0.5 text-xs bg-slate-500/15">{{ tr3('not set', 'non défini', 'غير مُعيَّن') }}</span>@endif</label>
              <input id="{{ $fid }}" type="password" name="{{ $nm }}" class="field" dir="ltr" autocomplete="new-password" spellcheck="false" placeholder="{{ $f['is_set'] ? tr3('leave empty to keep the stored value', 'laisser vide pour conserver la valeur enregistrée', 'اتركه فارغًا للإبقاء على القيمة المحفوظة') : tr3('paste the secret', 'coller le secret', 'الصق السر') }}">
              @if($f['is_set'])<label class="mt-1 flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400"><input type="checkbox" name="clear[{{ $it['id'] }}][{{ $f['k'] }}]" value="1"> {{ tr3('erase the stored value', 'effacer la valeur enregistrée', 'مسح القيمة المحفوظة') }}</label>@endif</div>
          @else
            <div><label for="{{ $fid }}" class="block text-sm font-medium mb-1">{{ $f['label'] }}@if(!empty($f['req'])) <span class="text-red-500" aria-hidden="true">*</span>@endif</label>
              <input id="{{ $fid }}" type="{{ $f['t'] === 'int' ? 'number' : 'text' }}" name="{{ $nm }}" class="field" dir="ltr" value="{{ $f['value'] }}" maxlength="300" @if($f['t'] === 'int') min="{{ $f['min'] ?? 0 }}" max="{{ $f['max'] ?? '' }}" @endif @if(in_array($f['t'], ['pct', 'dec'], true)) inputmode="decimal" pattern="[0-9]+([.,][0-9]{1,3})?" data-unit="{{ $f['t'] === 'pct' ? '%' : 'TND' }}" @endif @if(!empty($f['hint']))placeholder="{{ $f['hint'] }}"@endif spellcheck="false"></div>
          @endif
        @endforeach
      </div>
    </fieldset>
    @endforeach
  </form>
  <h2 class="font-display font-semibold mt-8 mb-3">{{ tr3('Change log', 'Journal des modifications', 'سجل التغييرات') }}</h2>
  @if($v['hist'])<div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('When', 'Quand', 'متى') }}</th><th>{{ tr3('By', 'Par', 'بواسطة') }}</th><th>{{ tr3('Setting', 'Réglage', 'الإعداد') }}</th><th>{{ tr3('Action', 'Action', 'إجراء') }}</th><th>{{ tr3('From', 'De', 'من') }}</th><th>{{ tr3('To', 'À', 'إلى') }}</th><th>{{ tr3('Reason', 'Motif', 'السبب') }}</th></tr></thead><tbody>@foreach($v['hist'] as $h)<tr><td class="font-mono text-xs">{{ $h['changed_at'] }}</td><td>{{ $h['changed_by'] }}</td><td class="font-mono text-xs">{{ $h['skey'] }}</td><td>{{ $h['action'] }}</td><td class="text-xs">{{ $h['old_value'] ?? tr3('(hidden)', '(masqué)', '(مخفي)') }}</td><td class="text-xs">{{ $h['new_value'] ?? tr3('(hidden)', '(masqué)', '(مخفي)') }}</td><td class="text-xs">{{ $h['note'] }}</td></tr>@endforeach</tbody></table></div>
  @else<p class="text-sm text-slate-600 dark:text-slate-400">{{ __('lbl.none') }}</p>@endif

@elseif($v['kind'] === 'pricing')
  @php $k = $v['k']; $snap = $v['snap']; @endphp
  <div class="grid gap-6 lg:grid-cols-3">
    <form method="post" action="{{ admin_url('progressive-pricing/publish') }}" class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 sm:p-8 space-y-4">
      {!! csrf_field() !!}
      <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('price.formula') }}{{ '.' }} {{ tr3('Publishing writes an audit row and goes live on the public site, the API and the checkout immediately.', 'La publication écrit une ligne d’audit et prend effet immédiatement sur le site public, l’API et le paiement.', 'النشر يكتب سطر تدقيق ويصبح فعّالًا فورًا في الموقع العام وواجهة API وصفحة الدفع.') }}</p>
      <div class="grid gap-4 sm:grid-cols-2">
        <x-form-field name="alpha" type="number" :label="tr3('α (progress weight)', 'α (poids de l’avancement)', 'α (وزن التقدّم)')" :value="$k['alpha']" :required="true" hint="0 – 5" />
        <x-form-field name="beta" type="number" :label="tr3('β (time weight)', 'β (poids du temps)', 'β (وزن الزمن)')" :value="$k['beta']" :required="true" hint="0 – 5" />
        <x-form-field name="p_prog" type="number" :label="tr3('k (progress exponent)', 'k (exposant d’avancement)', 'k (أس التقدّم)')" :value="$k['p_prog']" :required="true" hint="0.5 – 5" />
        <x-form-field name="p_time" type="number" :label="tr3('m (time exponent)', 'm (exposant du temps)', 'm (أس الزمن)')" :value="$k['p_time']" :required="true" hint="0.5 – 5" />
        <x-form-field name="cap" type="number" :label="tr3('Cap (× base)', 'Plafond (× base)', 'السقف (× الأساس)')" :value="$k['cap']" :required="true" hint="1 – 10" />
      </div>
      <x-form-field name="note" type="textarea" :label="tr3('Reason (public audit trail)', 'Motif (piste d’audit publique)', 'السبب (سجل التدقيق العام)')" :required="true" :rows="3" />
      <button class="btn-peak" type="submit">{{ __('admin.publish') }}</button>
    </form>
    <div class="space-y-6">
      <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5"><p class="text-xs uppercase tracking-wider text-slate-600 dark:text-slate-400">{{ tr3('Live now', 'En ligne maintenant', 'المباشر الآن') }}</p><p class="font-display text-4xl font-bold mt-2">{{ number_format($snap['day'], 2) }} <span class="text-base">{{ $snap['currency'] }}</span></p><p class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('week', 'semaine', 'أسبوع') }} {{ number_format($snap['week'], 2) }} · p {{ number_format($snap['p'], 3) }} · t {{ number_format($snap['t'], 3) }}</p></div>
      <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-5 overflow-x-auto"><p class="text-xs uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-2">{{ tr3('Curve (p = t = x)', 'Courbe (p = t = x)', 'المنحنى (p = t = x)') }}</p><table class="w5-table"><thead><tr><th>x</th><th class="text-end">{{ tr3('day', 'jour', 'يوم') }}</th><th class="text-end">{{ tr3('week', 'semaine', 'أسبوع') }}</th></tr></thead><tbody>@foreach($v['curve'] as $c)<tr><td>{{ number_format($c['x'] * 100) }}%</td><td class="text-end tabular-nums">{{ number_format($c['day'], 2) }}</td><td class="text-end tabular-nums">{{ number_format($c['week'], 2) }}</td></tr>@endforeach</tbody></table></div>
    </div>
  </div>
  <h2 class="font-display font-semibold mt-8 mb-3">{{ tr3('Audit trail', 'Piste d’audit', 'سجل التدقيق') }}</h2>
  @if($v['hist'])<div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('When', 'Quand', 'متى') }}</th><th>{{ tr3('By', 'Par', 'بواسطة') }}</th><th>α</th><th>β</th><th>k</th><th>m</th><th>{{ tr3('cap', 'plafond', 'السقف') }}</th><th>{{ tr3('Reason', 'Motif', 'السبب') }}</th></tr></thead><tbody>@foreach($v['hist'] as $h)<tr><td class="font-mono text-xs">{{ $h['changed_at'] }}</td><td>{{ $h['changed_by'] }}</td><td>{{ $h['alpha'] }}</td><td>{{ $h['beta'] }}</td><td>{{ $h['p_prog'] }}</td><td>{{ $h['p_time'] }}</td><td>{{ $h['cap'] }}</td><td>{{ $h['note'] }}</td></tr>@endforeach</tbody></table></div>@else<p class="text-sm text-slate-600 dark:text-slate-400">{{ tr3('No change published yet: defaults from config apply.', 'Aucune modification publiée : les valeurs par défaut de la configuration s’appliquent.', 'لم يُنشر أي تغيير بعد: تُطبَّق القيم الافتراضية من الإعداد.') }}</p>@endif

@elseif($v['kind'] === 'variables')
  @php
    $gl = ['money' => tr3('Money', 'Argent', 'المال'), 'dates' => tr3('Dates', 'Dates', 'التواريخ'), 'experts' => tr3('Experts, spans and derivation', 'Experts, plages et dérivation', 'الخبراء والنطاقات والاشتقاق'), 'quality' => tr3('Quality and integrity', 'Qualité et intégrité', 'الجودة والنزاهة'), 'storage' => tr3('Storage budget (MB)', 'Budget de stockage (Mo)', 'ميزانية التخزين (ميغابايت)'), 'waves' => tr3('Wave cohorts', 'Cohortes de vagues', 'دفعات الموجات'), 'economics' => tr3('Unit economics (declared parameters)', 'Économie unitaire (paramètres déclarés)', 'اقتصاديات الوحدة (معاملات معلنة)'), 'gates' => tr3('Revenue gates and rules', 'Seuils et règles de revenus', 'بوابات وقواعد الإيرادات'), 'cat' => tr3('Revenue catalogue prices (A1-J3, TND)', 'Prix du catalogue de revenus (A1-J3, TND)', 'أسعار كتالوج الإيرادات (A1-J3، دينار)'), 'flags' => tr3('Behaviour switches', 'Interrupteurs de comportement', 'مفاتيح السلوك'), 'contributor' => tr3('Contributor limits', 'Limites des contributeurs', 'حدود المساهمين'), 'pricing' => tr3('Pricing function (published under Progressive Pricing)', 'Fonction de prix (publiée sous Tarification progressive)', 'دالة التسعير (تُنشر ضمن التسعير التدريجي)'), 'hr' => tr3('Recruitment pay (owner only, hidden from every public page, the API and content files)', 'Rémunération du recrutement (propriétaire seul, masquée de toute page publique, de l’API et des fichiers de contenu)', 'أجور التوظيف (للمالك فقط، مخفية عن كل صفحة عامة وواجهة API وملفات المحتوى)')];
    $isOwner = \W5D\Auth::role() === 'owner';
  @endphp
  <p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('Every number, date and switch the site prints comes from here. Change a value, give a reason, save: it goes live on every page, the API and the checkout, and is written to the change log below with your name and the date.', 'Chaque nombre, date et interrupteur affiché par le site vient d’ici. Changez une valeur, donnez un motif, enregistrez : elle prend effet sur toutes les pages, l’API et le paiement, et s’inscrit dans le journal ci-dessous avec votre nom et la date.', 'كل رقم وتاريخ ومفتاح يعرضه الموقع يأتي من هنا. غيّر قيمة وأعطِ سببًا واحفظ: تصبح فعّالة في كل الصفحات وواجهة API وصفحة الدفع، وتُسجَّل في سجل التغييرات أدناه باسمك والتاريخ.') }} <strong>{{ tr3('Reset', 'Réinitialiser', 'إعادة الضبط') }}</strong> {{ tr3('returns a value to the file default. Locked rows are records or are governed elsewhere.', 'ramène une valeur à sa valeur par défaut du fichier. Les lignes verrouillées sont des enregistrements ou sont gérées ailleurs.', 'تعيد القيمة إلى الافتراضي في الملف. الصفوف المقفلة سجلات أو تُدار في مكان آخر.') }}</p>
  @if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash data-kind="{{ $flash['kind'] === 'ok' ? 'ok' : 'error' }}">{{ $flash['msg'] }}</p>@endif
  <form method="post" action="{{ admin_url('variables/save') }}" class="space-y-6">
    {!! csrf_field() !!}
    <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5">
      <label for="v-note" class="block text-sm font-medium mb-1">{{ tr3('Reason (required, written to the change log)', 'Motif (obligatoire, inscrit dans le journal des modifications)', 'السبب (إلزامي، يُكتب في سجل التغييرات)') }}</label>
      <input id="v-note" name="note" class="field" minlength="10" maxlength="500" placeholder="{{ tr3('e.g. Wave 1 gate reviewed on the quarterly call', 'p. ex. seuil de la vague 1 revu lors de l’appel trimestriel', 'مثال: روجعت بوابة الموجة 1 في المكالمة الفصلية') }}" required>
      <button class="btn-peak mt-3" type="submit">{{ tr3('Save changes', 'Enregistrer les modifications', 'حفظ التغييرات') }}</button>
    </div>
    @foreach($v['groups'] as $g => $rows)
    @continue($g === 'hr' && !$isOwner)
    <details class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5" @if(in_array($g, ['money', 'dates', 'experts', 'flags'])) open @endif>
      <summary class="cursor-pointer select-none px-4 sm:px-5 py-3 font-display font-semibold flex items-center justify-between gap-3"><span>{{ $gl[$g] ?? ucfirst($g) }}</span><span class="text-xs font-normal text-slate-600 dark:text-slate-400">{{ count($rows) }}</span></summary>
      <div class="divide-y divide-slate-200 dark:divide-white/10 border-t border-slate-200 dark:border-white/10">
        @foreach($rows as $r)
          @php $key = str_replace('.', '__', $r['path']); @endphp
          <div class="grid gap-2 px-4 sm:px-5 py-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto] sm:items-center">
            <div class="min-w-0"><label for="v-{{ $key }}" class="block font-mono text-xs break-all text-slate-700 dark:text-slate-300">{{ $r['tok'] }}</label>
              <p class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('default', 'défaut', 'الافتراضي') }} {{ $r['default'] }}@if($r['overridden']) · <span class="text-amber-600 dark:text-amber-300">{{ tr3('changed by', 'modifié par', 'عدّله') }} {{ $r['by'] }}, {{ $r['at'] }}</span>@endif</p></div>
            @if($r['editable'])
              <input id="v-{{ $key }}" name="v[{{ $key }}]" value="{{ $r['value'] }}" class="field !py-1.5 text-sm" @if($r['type'] === 'date') type="date" @else type="text" inputmode="{{ $r['type'] === 'text' ? 'text' : 'decimal' }}" @endif>
              <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400 whitespace-nowrap"><input type="checkbox" name="reset[{{ $key }}]" value="1" @if(!$r['overridden']) disabled @endif> {{ tr3('Reset', 'Réinitialiser', 'إعادة الضبط') }}</label>
            @else
              <input value="{{ $r['value'] }}" class="field !py-1.5 text-sm opacity-60" disabled aria-label="{{ $r['path'] }} ({{ tr3('locked', 'verrouillé', 'مقفل') }})">
              <span class="text-xs text-slate-600 dark:text-slate-400 inline-flex items-center gap-1">{{ icon('lock', 'w-3.5 h-3.5') }} {{ tr3('Locked', 'Verrouillé', 'مقفل') }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </details>
    @endforeach
  </form>

  <h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('Derived values (read-only, computed from the numbers above)', 'Valeurs dérivées (lecture seule, calculées à partir des nombres ci-dessus)', 'قيم مشتقة (للقراءة فقط، محسوبة من الأرقام أعلاه)') }}</h2>
  <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><tbody>@foreach($v['derived'] as $r)<tr><th scope="row" class="font-mono text-xs">{{ $r['token'] }}</th><td class="tabular-nums">{{ $r['value'] }}</td></tr>@endforeach</tbody></table></div>

  <h2 class="font-display font-semibold mt-10 mb-3">{{ tr3('Change log', 'Journal des modifications', 'سجل التغييرات') }}</h2>
  @if($v['hist'])
  <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><thead><tr><th>{{ tr3('When', 'Quand', 'متى') }}</th><th>{{ tr3('By', 'Par', 'بواسطة') }}</th><th>{{ tr3('Variable', 'Variable', 'المتغير') }}</th><th>{{ tr3('From', 'De', 'من') }}</th><th>{{ tr3('To', 'À', 'إلى') }}</th><th>{{ tr3('Reason', 'Motif', 'السبب') }}</th></tr></thead><tbody>@foreach($v['hist'] as $h)<tr><td class="font-mono text-xs whitespace-nowrap">{{ $h['changed_at'] }}</td><td>{{ $h['changed_by'] }}</td><td class="font-mono text-xs">{{ $h['path'] }}</td>@php $mask = str_starts_with((string)$h['path'], 'hr.') && !$isOwner; @endphp<td>{{ $mask ? tr3('(owner only)', '(propriétaire seul)', '(للمالك فقط)') : $h['old_value'] }}</td><td>{{ $mask ? tr3('(owner only)', '(propriétaire seul)', '(للمالك فقط)') : $h['new_value'] }}</td><td>{{ $h['note'] }}</td></tr>@endforeach</tbody></table></div>
  @else<p class="text-sm text-slate-600 dark:text-slate-400">{{ tr3('No change yet: every value is the file default.', 'Aucune modification : chaque valeur est la valeur par défaut du fichier.', 'لا تغيير بعد: كل قيمة هي الافتراضية في الملف.') }}</p>@endif

@elseif($v['kind'] === 'qcm-bank')
  @include('admin.qcm-bank')

@elseif($v['kind'] === 'qcm-review')
  @include('admin.qcm-review')

@elseif($v['kind'] === 'affiliates')
  @include('admin.affiliates')

@elseif($v['kind'] === 'certificates')
  @include('admin.certificates')

@elseif($v['kind'] === 'funding')
  @include('admin.funding')
@elseif($v['kind'] === 'setup')
  @include('admin.setup')

@elseif($v['kind'] === 'api')
  @include('partials.api-guide', ['guide' => $v['guide'], 'tabs' => $v['tabs'], 'as' => $v['as'], 'tab_base' => $v['tab_base'], 'role' => $v['role']])

@elseif($v['kind'] === 'system')
  <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5"><table class="w5-table"><tbody>@foreach($v['rows'] as $r)<tr><th scope="row" class="w-56">{{ $r['check'] }}</th><td>{{ $r['value'] }}</td></tr>@endforeach</tbody></table></div>

@elseif(str_starts_with((string)$v['kind'], 'bill-'))
  @include('admin.billing')

@elseif($v['kind'] === 'company')
  @include('admin.company')

@elseif($v['kind'] === 'documents')
  @include('admin.documents')

@elseif($v['kind'] === 'images')
  @include('admin.images')

@elseif($v['kind'] === 'pagetext')
  @include('admin.pagetext')

@elseif($v['kind'] === 'database')
  @include('admin.database')

@elseif($v['kind'] === 'cloud')
  @include('admin.cloud')

@elseif($v['kind'] === 'analytics')
  @include('admin.analytics')
@elseif($v['kind'] === 'messages')
  @include('admin.messages')
@elseif($v['kind'] === 'cache')
  @include('admin.cache')

@else
  <div class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 max-w-2xl">
    <p class="tier-badge">{{ __('admin.read_only') }}</p>
    <h2 class="font-display text-xl font-semibold mt-3">{{ t($menu['label']) }}</h2>
    <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm">{{ tr3('This menu is part of the owner portal and is gated by permission', 'Ce menu fait partie du portail propriétaire et est protégé par la permission', 'هذه القائمة جزء من بوابة المالك ومحمية بالصلاحية') }} <code>{{ $menu['perm'] }}</code>. {{ tr3('Its data tables exist in the schema; the management screen ships with the next iteration. Nothing here changes public figures.', 'Ses tables de données existent dans le schéma ; l’écran de gestion arrivera à la prochaine itération. Rien ici ne modifie les chiffres publics.', 'جداول بياناتها موجودة في المخطط؛ وستصل شاشة الإدارة في الإصدار التالي. لا شيء هنا يغيّر الأرقام العامة.') }}</p>
    <a class="btn-focus mt-5 text-sm" href="{{ admin_url() }}">{{ tr3('Command Center', 'Centre de commande', 'مركز القيادة') }}</a>
  </div>
@endif
@endsection
