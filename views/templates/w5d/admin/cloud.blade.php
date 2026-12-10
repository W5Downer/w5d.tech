@php
  $act = admin_url('cloud-storage/act');
  $c = $v['c'];
  $mb = fn($b) => $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB';
  $gl = ['cards' => tr3('Cards (service and project pictures)', 'Cartes (images des services et projets)', 'البطاقات (صور الخدمات والمشاريع)'), 'team' => tr3('Team photos', 'Photos de l’équipe', 'صور الفريق'), 'library' => tr3('Image library uploads', 'Images de la bibliothèque', 'صور المكتبة المرفوعة')];
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('Pictures can live in a free Cloudflare R2 bucket instead of the small server disk. Copy them to R2, check that the copy is complete, turn on serving from R2, then free the local copies. Every step can be reversed with "Bring back". Documents, company details and private files are never sent to R2.', 'Les images peuvent vivre dans un bucket Cloudflare R2 gratuit au lieu du petit disque du serveur. Copiez-les vers R2, vérifiez que la copie est complète, activez l’affichage depuis R2, puis libérez les copies locales. Chaque étape est réversible avec « Rapatrier ». Les documents, les données de l’entreprise et les fichiers privés ne sont jamais envoyés vers R2.', 'يمكن أن تعيش الصور في حاوية Cloudflare R2 مجانية بدل قرص الخادم الصغير. انسخها إلى R2، وتحقق من اكتمال النسخ، فعّل العرض من R2، ثم حرّر النسخ المحلية. كل خطوة قابلة للعكس عبر «إعادة». الوثائق وبيانات الشركة والملفات الخاصة لا تُرسل أبدا إلى R2.') }}</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif
@if(!$v['curl'])<p class="mb-4 rounded-lg border border-amber-500/40 bg-amber-500/10 p-3 text-sm" role="alert">{{ tr3('The PHP extension curl is not installed on this server, so R2 cannot be reached from here.', 'L’extension PHP curl n’est pas installée sur ce serveur : R2 est injoignable d’ici.', 'إضافة PHP‏ curl غير مثبتة على هذا الخادم، لذا يتعذر الوصول إلى R2 من هنا.') }}</p>@endif

<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="r2-set">
  <h2 id="r2-set" class="font-display font-semibold">{{ icon('hard-drive', 'w-4 h-4 inline') }} {{ tr3('Cloudflare R2 settings', 'Réglages Cloudflare R2', 'إعدادات Cloudflare R2') }}
    <span class="ms-2 tier-badge">{{ $c['enabled'] ? tr3('Serving from R2', 'Affichage depuis R2', 'العرض من R2') : ($c['configured'] ? tr3('Saved, not serving', 'Enregistré, pas d’affichage', 'محفوظ، دون عرض') : tr3('Not set up', 'Non configuré', 'غير مُعدّ')) }}</span></h2>
  <form method="post" action="{{ $act }}" class="mt-4 grid gap-3 sm:grid-cols-2">
    {!! csrf_field() !!}<input type="hidden" name="do" value="save">
    <div><label class="block text-sm mb-1" for="r2-acc">{{ tr3('Account id (32 characters)', 'Identifiant de compte (32 caractères)', 'معرّف الحساب (32 حرفا)') }}</label><input id="r2-acc" class="field" dir="ltr" name="account_id" maxlength="32" required value="{{ $c['account_id'] }}"></div>
    <div><label class="block text-sm mb-1" for="r2-bk">{{ tr3('Bucket name', 'Nom du bucket', 'اسم الحاوية') }}</label><input id="r2-bk" class="field" dir="ltr" name="bucket" maxlength="63" required value="{{ $c['bucket'] }}"></div>
    <div><label class="block text-sm mb-1" for="r2-kid">{{ tr3('Access key id', 'Identifiant de clé d’accès', 'معرّف مفتاح الوصول') }}@if($c['has_keys']) <span class="text-xs text-slate-600 dark:text-slate-400">({{ tr3('stored encrypted; leave empty to keep', 'stocké chiffré ; laissez vide pour garder', 'مخزن مشفرا؛ اتركه فارغا للإبقاء') }})</span>@endif</label><input id="r2-kid" class="field" dir="ltr" name="access_key_id" autocomplete="off" maxlength="64" @if(!$c['has_keys']) required @endif></div>
    <div><label class="block text-sm mb-1" for="r2-sec">{{ tr3('Secret access key', 'Clé d’accès secrète', 'مفتاح الوصول السري') }}</label><input id="r2-sec" class="field" dir="ltr" type="password" name="secret_access_key" autocomplete="new-password" maxlength="128" @if(!$c['has_keys']) required @endif></div>
    <div><label class="block text-sm mb-1" for="r2-pub">{{ tr3('Public address of the bucket (https://…)', 'Adresse publique du bucket (https://…)', 'العنوان العام للحاوية (https://…)') }}</label><input id="r2-pub" class="field" dir="ltr" name="public_base" maxlength="200" placeholder="https://pub-xxxx.r2.dev" value="{{ $c['public_base'] }}"></div>
    <div><label class="block text-sm mb-1" for="r2-pre">{{ tr3('Folder prefix (optional)', 'Préfixe de dossier (facultatif)', 'بادئة المجلد (اختياري)') }}</label><input id="r2-pre" class="field" dir="ltr" name="prefix" maxlength="60" value="{{ $c['prefix'] }}"></div>
    <label class="sm:col-span-2 flex items-center gap-2 text-sm"><input type="checkbox" name="enabled" value="1" @if($c['enabled']) checked @endif> {{ tr3('Serve pictures from R2 when the local file is missing (needs the public address)', 'Afficher les images depuis R2 quand le fichier local manque (adresse publique requise)', 'عرض الصور من R2 عند غياب الملف المحلي (يتطلب العنوان العام)') }}</label>
    <div class="sm:col-span-2"><button class="btn-ghost" type="submit">{{ icon('save', 'w-4 h-4') }} {{ tr3('Save settings', 'Enregistrer les réglages', 'حفظ الإعدادات') }}</button></div>
  </form>
  @if($c['configured'])
  <form method="post" action="{{ $act }}" class="mt-3">{!! csrf_field() !!}<input type="hidden" name="do" value="test"><button class="btn-ghost" type="submit">{{ tr3('Test: write, read and delete a small file', 'Test : écrire, lire et supprimer un petit fichier', 'اختبار: كتابة وقراءة وحذف ملف صغير') }}</button></form>
  @endif
  <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">{{ tr3('In Cloudflare: R2 > Create bucket > Manage API tokens (Object Read and Write on this bucket) > enable the public r2.dev address or attach your own domain. The free tier holds 10 GB.', 'Dans Cloudflare : R2 > Créer un bucket > Gérer les jetons API (lecture et écriture d’objets sur ce bucket) > activer l’adresse publique r2.dev ou lier votre domaine. L’offre gratuite contient 10 Go.', 'في Cloudflare: R2 > إنشاء حاوية > إدارة رموز API (قراءة وكتابة الكائنات على هذه الحاوية) > فعّل عنوان r2.dev العام أو اربط نطاقك. الطبقة المجانية تتسع لـ 10 جيجابايت.') }}</p>
</section>

@if($c['configured'])
<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="r2-files">
  <h2 id="r2-files" class="font-display font-semibold">{{ tr3('Pictures', 'Images', 'الصور') }} · {{ tr3('on R2', 'sur R2', 'على R2') }}: {{ $c['uploaded'] }}@if($c['last_sync']) · {{ tr3('last copy', 'dernière copie', 'آخر نسخ') }} {{ $c['last_sync'] }}@endif</h2>
  <div class="mt-3 overflow-x-auto"><table class="w-full text-sm tabular-nums"><thead><tr><th class="py-1 pe-3 text-start">{{ tr3('Group', 'Groupe', 'المجموعة') }}</th><th class="py-1 pe-3 text-start">{{ tr3('On disk', 'Sur le disque', 'على القرص') }}</th><th class="py-1 pe-3 text-start">{{ tr3('Size', 'Taille', 'الحجم') }}</th><th class="py-1 pe-3 text-start">{{ tr3('Also on R2', 'Aussi sur R2', 'أيضا على R2') }}</th><th class="py-1 text-start">{{ tr3('Only on R2', 'Seulement sur R2', 'على R2 فقط') }}</th></tr></thead><tbody>
  @foreach($v['local'] as $g => $r)<tr class="border-t border-slate-200 dark:border-white/10"><td class="py-1 pe-3">{{ $gl[$g] ?? $g }}</td><td class="py-1 pe-3">{{ $r['local'] }}</td><td class="py-1 pe-3">{{ $mb($r['bytes']) }}</td><td class="py-1 pe-3">{{ $r['uploaded'] }}</td><td class="py-1">{{ $r['remote_only'] }}</td></tr>@endforeach
  </tbody></table></div>
  <form method="post" action="{{ $act }}" class="mt-4">{!! csrf_field() !!}<input type="hidden" name="do" value="sync"><input type="hidden" name="n" value="40"><button class="btn-peak" type="submit">{{ icon('upload', 'w-4 h-4') }} {{ tr3('Copy pictures to R2 (one batch per press)', 'Copier les images vers R2 (un lot par pression)', 'نسخ الصور إلى R2 (دفعة لكل ضغطة)') }}</button></form>
  <form method="post" action="{{ $act }}" class="mt-5 grid gap-3 border-t border-slate-200 dark:border-white/10 pt-4 sm:grid-cols-2" data-confirm="{{ tr3('Run this action? It is recorded in the audit log.', 'Lancer cette action ? Elle est consignée dans le journal d’audit.', 'تنفيذ هذا الإجراء؟ يُسجَّل في سجل التدقيق.') }}">
    {!! csrf_field() !!}
    <div><label class="block text-sm mb-1" for="r2-grp">{{ tr3('Group', 'Groupe', 'المجموعة') }}</label><select id="r2-grp" class="field" name="group">@foreach($v['groups'] as $g => $l)<option value="{{ $g }}">{{ $gl[$g] ?? $g }}</option>@endforeach</select></div>
    <div><label class="block text-sm mb-1" for="r2-note">{{ tr3('Reason (10 characters or more)', 'Motif (10 caractères ou plus)', 'السبب (10 أحرف أو أكثر)') }}</label><input id="r2-note" class="field" name="note" minlength="10" maxlength="400" required></div>
    <div class="sm:col-span-2 flex flex-wrap gap-2">
      <button class="btn-ghost" type="submit" name="do" value="free">{{ tr3('Free the local copies (only those confirmed on R2)', 'Libérer les copies locales (seulement celles confirmées sur R2)', 'تحرير النسخ المحلية (المؤكدة على R2 فقط)') }}</button>
      <button class="btn-ghost" type="submit" name="do" value="restore">{{ tr3('Bring back from R2 to the disk', 'Rapatrier de R2 vers le disque', 'إعادة من R2 إلى القرص') }}</button>
    </div>
  </form>
  @if($v['hist'])<ul class="mt-4 space-y-1 text-xs text-slate-600 dark:text-slate-400">@foreach($v['hist'] as $h)<li><span class="tabular-nums">{{ $h['at'] }}</span> · {{ $h['what'] }}</li>@endforeach</ul>@endif
</section>
@endif
