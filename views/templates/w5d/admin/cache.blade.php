@php
  $act = admin_url('cache-manager/act');
  $mb = fn($b) => $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB';
  $o = $v['opcache'];
  $btn = function (string $do, string $ic, string $label, string $confirm) use ($act) {
      return '<form method="post" action="' . e($act) . '">' . csrf_field() . '<input type="hidden" name="do" value="' . e($do) . '"><button class="btn-ghost" type="submit">' . icon($ic, 'w-4 h-4 inline') . ' ' . e($label) . '</button></form>';
  };
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('A cache is a saved copy that makes the site faster. Sometimes a saved copy is out of date: after you upload new files, change a template, or when a visitor still sees an old style or script. Each card below says what it holds and what emptying it does. Emptying a cache is safe: it is rebuilt automatically, and nothing you wrote is lost. Every action is recorded in the audit log.', 'Un cache est une copie enregistrée qui accélère le site. Parfois cette copie est périmée : après un envoi de nouveaux fichiers, une modification de gabarit, ou quand un visiteur voit encore un ancien style ou script. Chaque carte ci-dessous dit ce qu’elle contient et ce que fait son vidage. Vider un cache est sans risque : il se reconstruit seul et rien de ce que vous avez écrit n’est perdu. Chaque action est inscrite au journal d’audit.', 'الذاكرة المؤقتة نسخة محفوظة تُسرّع الموقع. أحيانا تكون النسخة قديمة: بعد رفع ملفات جديدة، أو تعديل قالب، أو عندما يرى زائر نمطا أو سكربتا قديما. كل بطاقة أدناه تذكر ما تحتويه وما يفعله تفريغها. تفريغ الذاكرة المؤقتة آمن: تُعاد بناؤها تلقائيا ولا يضيع شيء كتبته. كل إجراء يُسجَّل في سجل التدقيق.') }}</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif

<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-all">
  <h2 id="cm-all" class="font-display font-semibold">{{ icon('refresh-cw', 'w-4 h-4 inline') }} {{ tr3('After uploading new files', 'Après l’envoi de nouveaux fichiers', 'بعد رفع ملفات جديدة') }}</h2>
  <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('One button for the usual case: rebuild the templates, reset PHP OPcache when the host allows it, empty the counters and give every CSS, script and picture a new address so browsers load fresh copies.', 'Un seul bouton pour le cas habituel : reconstruire les gabarits, réinitialiser OPcache si l’hébergeur le permet, vider les compteurs et donner une nouvelle adresse à chaque CSS, script et image pour que les navigateurs chargent des copies neuves.', 'زر واحد للحالة المعتادة: إعادة بناء القوالب، وإعادة ضبط OPcache إن سمح المضيف، وتفريغ العدادات، وإعطاء كل CSS وسكربت وصورة عنوانا جديدا ليحمّل المتصفح نسخا جديدة.') }}</p>
  <form method="post" action="{{ $act }}" class="mt-4">{!! csrf_field() !!}<input type="hidden" name="do" value="all"><button class="btn-peak" type="submit">{{ icon('refresh-cw', 'w-4 h-4') }} {{ tr3('Refresh all caches', 'Rafraîchir tous les caches', 'تحديث كل الذاكرات المؤقتة') }}</button></form>
</section>

<div class="grid gap-4 lg:grid-cols-2">
  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-views">
    <h2 id="cm-views" class="font-display font-semibold">{{ icon('layers', 'w-4 h-4 inline') }} {{ tr3('Compiled templates', 'Gabarits compilés', 'القوالب المُجمَّعة') }}</h2>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('Page templates are translated to PHP once and saved. On the live server the saved copy is trusted, so after you upload a changed template it can keep showing the old page until this cache is rebuilt.', 'Les gabarits de page sont traduits en PHP une fois puis enregistrés. Sur le serveur en ligne la copie enregistrée est utilisée telle quelle : après l’envoi d’un gabarit modifié, l’ancienne page peut rester affichée tant que ce cache n’est pas reconstruit.', 'تُترجم قوالب الصفحات إلى PHP مرة واحدة وتُحفظ. على الخادم الحي تُعتمد النسخة المحفوظة كما هي، فبعد رفع قالب معدّل قد تبقى الصفحة القديمة ظاهرة حتى تُعاد بناء هذه الذاكرة.') }}</p>
    <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm tabular-nums">
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Saved files', 'Fichiers enregistrés', 'الملفات المحفوظة') }}</dt><dd>{{ $v['views']['files'] }} / {{ $v['views']['templates'] }}</dd>
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Size', 'Taille', 'الحجم') }}</dt><dd>{{ $mb($v['views']['bytes']) }}</dd>
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Checks for edited templates', 'Contrôle des gabarits modifiés', 'فحص القوالب المعدّلة') }}</dt><dd>{{ $v['checkSources'] ? tr3('on (development)', 'actif (développement)', 'مفعّل (تطوير)') : tr3('off (production: rebuild after an upload)', 'inactif (production : reconstruire après un envoi)', 'متوقف (إنتاج: أعد البناء بعد الرفع)') }}</dd>
    </dl>
    <div class="mt-4 flex flex-wrap gap-2">
      {!! $btn('views_rebuild', 'refresh-cw', tr3('Clear and rebuild', 'Vider et reconstruire', 'تفريغ وإعادة بناء'), tr3('Clear and rebuild all compiled templates?', 'Vider et reconstruire tous les gabarits compilés ?', 'تفريغ وإعادة بناء كل القوالب المُجمَّعة؟')) !!}
      {!! $btn('views_clear', 'trash-2', tr3('Clear only', 'Vider seulement', 'تفريغ فقط'), tr3('Clear the compiled templates? Each page recompiles when first opened.', 'Vider les gabarits compilés ? Chaque page se recompile à sa première ouverture.', 'تفريغ القوالب المُجمَّعة؟ تُعاد ترجمة كل صفحة عند أول فتح.')) !!}
    </div>
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-assets">
    <h2 id="cm-assets" class="font-display font-semibold">{{ icon('hard-drive', 'w-4 h-4 inline') }} {{ tr3('Browser files (CSS, scripts, pictures)', 'Fichiers du navigateur (CSS, scripts, images)', 'ملفات المتصفح (CSS وسكربتات وصور)') }}</h2>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('Visitors’ browsers keep style, script and picture files for a long time. Every file address already changes when the file changes. If a file was replaced without its date changing, press the button: all addresses get a new revision number and browsers download fresh copies on their next visit.', 'Les navigateurs des visiteurs gardent longtemps les fichiers de style, de script et d’image. L’adresse de chaque fichier change déjà quand le fichier change. Si un fichier a été remplacé sans que sa date change, appuyez sur le bouton : toutes les adresses reçoivent un nouveau numéro de révision et les navigateurs téléchargent des copies neuves à leur prochaine visite.', 'تحتفظ متصفحات الزوار بملفات الأنماط والسكربتات والصور طويلا. يتغير عنوان كل ملف أصلا عندما يتغير الملف. إذا استُبدل ملف دون أن يتغير تاريخه فاضغط الزر: تأخذ كل العناوين رقم مراجعة جديدا وتحمّل المتصفحات نسخا جديدة في زيارتها القادمة.') }}</p>
    <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm tabular-nums">
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Revision number', 'Numéro de révision', 'رقم المراجعة') }}</dt><dd>{{ $v['rev'] === '' ? tr3('not raised yet', 'jamais augmenté', 'لم يُرفع بعد') : $v['rev'] }}</dd>
    </dl>
    <div class="mt-4">{!! $btn('assets', 'refresh-cw', tr3('Refresh browser files', 'Rafraîchir les fichiers du navigateur', 'تحديث ملفات المتصفح'), tr3('Give every CSS, script and picture a new address?', 'Donner une nouvelle adresse à chaque CSS, script et image ?', 'إعطاء كل CSS وسكربت وصورة عنوانا جديدا؟')) !!}</div>
    <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Pages themselves are never kept by browsers: the site sends “no-store” with every page.', 'Les pages elles-mêmes ne sont jamais conservées par les navigateurs : le site envoie « no-store » avec chaque page.', 'الصفحات نفسها لا تحتفظ بها المتصفحات: يرسل الموقع «no-store» مع كل صفحة.') }}</p>
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-op">
    <h2 id="cm-op" class="font-display font-semibold">{{ icon('cpu', 'w-4 h-4 inline') }} {{ tr3('PHP code cache (OPcache)', 'Cache du code PHP (OPcache)', 'ذاكرة كود PHP (OPcache)') }}</h2>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('The server keeps compiled PHP in memory. After uploading changed PHP files an old version can run for a short time. Resetting makes the server read the files again.', 'Le serveur garde le PHP compilé en mémoire. Après l’envoi de fichiers PHP modifiés, une ancienne version peut tourner un court moment. Réinitialiser force le serveur à relire les fichiers.', 'يحتفظ الخادم بـ PHP المُجمَّع في الذاكرة. بعد رفع ملفات PHP معدّلة قد تعمل نسخة قديمة لفترة قصيرة. إعادة الضبط تجعل الخادم يقرأ الملفات من جديد.') }}</p>
    <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm tabular-nums">
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('State', 'État', 'الحالة') }}</dt><dd>{{ $o['enabled'] ? tr3('active', 'actif', 'نشط') : tr3('not active on this server', 'non actif sur ce serveur', 'غير نشط على هذا الخادم') }}</dd>
      @if($o['enabled'])
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Cached scripts', 'Scripts en cache', 'السكربتات المخزنة') }}</dt><dd>{{ $o['scripts'] }}</dd>
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Memory used', 'Mémoire utilisée', 'الذاكرة المستخدمة') }}</dt><dd>{{ $mb($o['used']) }}</dd>
      @endif
    </dl>
    @if($o['enabled'])<div class="mt-4">{!! $btn('opcache', 'refresh-cw', tr3('Reset OPcache', 'Réinitialiser OPcache', 'إعادة ضبط OPcache'), tr3('Reset PHP OPcache?', 'Réinitialiser PHP OPcache ?', 'إعادة ضبط PHP OPcache؟')) !!}</div>@endif
  </section>

  <section class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-cnt">
    <h2 id="cm-cnt" class="font-display font-semibold">{{ icon('database', 'w-4 h-4 inline') }} {{ tr3('Counters and figures', 'Compteurs et chiffres', 'العدادات والأرقام') }}</h2>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('Small files that save a calculation: the number of questions per service and level, and the disk-space figures. They are recomputed the next time they are needed.', 'Petits fichiers qui évitent un calcul : le nombre de questions par service et niveau, et les chiffres d’espace disque. Ils sont recalculés au prochain besoin.', 'ملفات صغيرة توفر عملية حسابية: عدد الأسئلة لكل خدمة ومستوى، وأرقام مساحة القرص. تُحسب من جديد عند الحاجة.') }}</p>
    <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm tabular-nums">
      <dt class="text-slate-600 dark:text-slate-400">{{ tr3('Saved files', 'Fichiers enregistrés', 'الملفات المحفوظة') }}</dt><dd>{{ $v['counters']['files'] }} · {{ $mb($v['counters']['bytes']) }}</dd>
    </dl>
    <div class="mt-4">{!! $btn('counters', 'trash-2', tr3('Empty counters', 'Vider les compteurs', 'تفريغ العدادات'), tr3('Empty the counters?', 'Vider les compteurs ?', 'تفريغ العدادات؟')) !!}</div>
  </section>
</div>

<section class="mt-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="cm-kept">
  <h2 id="cm-kept" class="font-display font-semibold">{{ icon('shield-check', 'w-4 h-4 inline') }} {{ tr3('Kept on purpose (no button)', 'Conservés volontairement (pas de bouton)', 'محفوظة عمدا (بلا زر)') }}</h2>
  <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('These saved files are not caches in the usual sense: emptying them would break something, so the portal does not offer it.', 'Ces fichiers enregistrés ne sont pas des caches au sens habituel : les vider casserait quelque chose, le portail ne le propose donc pas.', 'هذه الملفات المحفوظة ليست ذاكرة مؤقتة بالمعنى المعتاد: تفريغها يعطّل شيئا، لذلك لا تعرض اللوحة ذلك.') }}</p>
  <ul class="mt-3 space-y-2 text-sm">@foreach($v['kept'] as $k)<li><strong>{{ $k['label'] }}</strong> <span class="tabular-nums text-slate-600 dark:text-slate-400">({{ $k['present'] ? $mb($k['bytes']) : tr3('empty', 'vide', 'فارغ') }})</span><br><span class="text-slate-600 dark:text-slate-400">{{ $k['why'] }}</span></li>@endforeach</ul>
</section>
