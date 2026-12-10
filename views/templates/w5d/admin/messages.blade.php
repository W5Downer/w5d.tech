@php
  $act = admin_url('site-messages/act');
  $langName = ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية'];
  $cur = lang();
  $slotName = [
    'site_footer' => tr3('Website footer', 'Pied de page du site', 'تذييل الموقع'),
    'email_footer' => tr3('E-mail footer', 'Pied des e-mails', 'تذييل البريد'),
    'group_footer' => tr3('Businesses.group pages', 'Pages Businesses.group', 'صفحات Businesses.group'),
    'checkout_note' => tr3('Payment and contribution steps', 'Étapes de paiement et de contribution', 'خطوات الدفع والمساهمة'),
    'account_note' => tr3('Account pages', 'Pages du compte', 'صفحات الحساب'),
    'notice_block' => tr3('“Limits” notice on content pages', 'Avis « limites » des pages de contenu', 'تنبيه «الحدود» في صفحات المحتوى'),
    'faq_job' => tr3('FAQ: “Is this a job?”', 'FAQ : « Est-ce un emploi ? »', 'الأسئلة: «هل هذه وظيفة؟»'),
  ];
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('The same sentence used to be printed on every page and in every e-mail. Now each place has its own text, in each language. Pick a place, write what it should say, and give a short reason. One line becomes one bullet or paragraph. You can use **bold**, *italic*, [label](/page/) and variables written between double curly braces, as in the Variables screen. “Back to default” restores the built-in wording.', 'La même phrase était imprimée sur chaque page et dans chaque e-mail. Chaque emplacement a maintenant son propre texte, dans chaque langue. Choisissez un emplacement, écrivez ce qu’il doit dire et donnez une courte raison. Une ligne devient une puce ou un paragraphe. Vous pouvez utiliser **gras**, *italique*, [libellé](/page/) et des variables écrites entre doubles accolades, comme dans l’écran Variables. « Revenir au défaut » rétablit le texte d’origine.', 'كانت الجملة نفسها تُطبع في كل صفحة وكل رسالة بريد. الآن لكل موضع نصه الخاص بكل لغة. اختر موضعا واكتب ما يجب أن يقوله وأعط سببا قصيرا. السطر الواحد يصبح نقطة أو فقرة. يمكنك استعمال **عريض** و*مائل* و[نص](/page/) ومتغيرات بين قوسين معقوفين مزدوجين كما في شاشة المتغيرات. «العودة إلى الافتراضي» تعيد الصياغة الأصلية.') }}</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif

<div class="space-y-3 max-w-4xl">
@foreach($v['rows'] as $row)
  @php $isOpen = $v['open'] === $row['slot']; $any = in_array(true, array_column($row['langs'], 'custom'), true); @endphp
  <details class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5" id="msg-{{ $row['slot'] }}" @if($isOpen) open @endif>
    <summary class="cursor-pointer list-none p-4 sm:p-5 flex items-start gap-3">
      <span class="mt-0.5 text-violet-600 dark:text-violet-300">{{ icon($row['icon'], 'w-5 h-5') }}</span>
      <span class="flex-1 min-w-0">
        <span class="block font-display font-semibold">{{ $slotName[$row['slot']] ?? $row['slot'] }}</span>
        <span class="block text-sm text-slate-600 dark:text-slate-400">{{ $row['where'][$cur] ?? $row['where']['en'] }}</span>
      </span>
      <span class="tier-badge shrink-0">{{ $any ? tr3('Edited', 'Modifié', 'معدّل') : tr3('Default', 'Défaut', 'افتراضي') }}</span>
    </summary>
    <div class="border-t border-slate-200 dark:border-white/10 p-4 sm:p-5">
      <form method="post" action="{{ $act }}" class="space-y-4">
        {!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $row['slot'] }}"><input type="hidden" name="do" value="save">
        @foreach($row['langs'] as $l => $x)
          <label class="block text-sm"><span class="font-semibold">{{ $langName[$l] }}</span>
            @if($x['custom'])<span class="ms-2 text-xs text-slate-600 dark:text-slate-400">({{ tr3('edited', 'modifié', 'معدّل') }})</span>@endif
            <textarea name="text_{{ $l }}" rows="4" maxlength="{{ $v['max'] * $v['maxLines'] }}" lang="{{ $l }}" dir="{{ $l === 'ar' ? 'rtl' : 'ltr' }}" class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-white/20 bg-white dark:bg-white/5 px-3 py-2 text-sm">{{ $x['text'] }}</textarea>
          </label>
        @endforeach
        <label class="block text-sm"><span class="font-semibold">{{ tr3('Reason for the change', 'Raison du changement', 'سبب التعديل') }}</span>
          <input type="text" name="note" maxlength="200" required class="mt-1 block w-full max-w-xl rounded-lg border border-slate-300 dark:border-white/20 bg-white dark:bg-white/5 px-3 py-2 text-sm"></label>
        <p class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('Up to', 'Jusqu’à', 'حتى') }} {{ $v['maxLines'] }} {{ tr3('lines of', 'lignes de', 'أسطر من') }} {{ $v['max'] }} {{ tr3('characters. No HTML. Never promise a job, an income or a return.', 'caractères. Pas de HTML. Ne promettez jamais un emploi, un revenu ou un rendement.', 'حرفا. بلا HTML. لا تَعِد أبدا بوظيفة أو دخل أو عائد.') }}</p>
        <button type="submit" class="btn-peak">{{ tr3('Save this place', 'Enregistrer cet emplacement', 'حفظ هذا الموضع') }}</button>
      </form>
      @if($any)
      <form method="post" action="{{ $act }}" class="mt-3" data-confirm="{{ tr3('Restore the built-in wording for this place in all languages?', 'Rétablir le texte d’origine de cet emplacement dans toutes les langues ?', 'استعادة الصياغة الأصلية لهذا الموضع بكل اللغات؟') }}">
        {!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $row['slot'] }}"><input type="hidden" name="do" value="reset"><input type="hidden" name="note" value="back to default">
        <button type="submit" class="btn-ghost">{{ tr3('Back to default', 'Revenir au défaut', 'العودة إلى الافتراضي') }}</button>
      </form>
      @endif
    </div>
  </details>
@endforeach
</div>
