@php
  $L = $v['limits'];
  $mb = fn($b) => $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB';
  $act = admin_url('images/');
  $D = $v['disk']; $G = $v['grp']; $g = $v['g'];
  $bl = ['img_cards' => tr3('Card pictures', 'Images des cartes', 'صور البطاقات'), 'img_social' => tr3('Social pictures', 'Images sociales', 'الصور الاجتماعية'), 'img_team' => tr3('Team photos', 'Photos de l’équipe', 'صور الفريق'), 'img_library' => tr3('Library', 'Bibliothèque', 'المكتبة'),
         'assets' => tr3('Fonts, CSS, JS, icons', 'Polices, CSS, JS, icônes', 'الخطوط وCSS وJS والأيقونات'), 'sessions' => tr3('Sessions', 'Sessions', 'الجلسات'), 'logs' => tr3('Logs', 'Journaux', 'السجلات'), 'backups' => tr3('Backups', 'Sauvegardes', 'النسخ الاحتياطية'),
         'db' => tr3('Database', 'Base de données', 'قاعدة البيانات'), 'cache' => tr3('Scratch files', 'Fichiers temporaires', 'ملفات مؤقتة'), 'dev' => tr3('Tools, tests, docs', 'Outils, tests, docs', 'الأدوات والاختبارات والوثائق'), 'code' => tr3('Application code', 'Code de l’application', 'كود التطبيق')];
  $gl = ['cards' => tr3('Cards', 'Cartes', 'البطاقات'), 'team' => tr3('Team', 'Équipe', 'الفريق'), 'library' => tr3('Library', 'Bibliothèque', 'المكتبة'), 'social' => tr3('Social (read only)', 'Social (lecture seule)', 'اجتماعية (للقراءة فقط)')];
  $qs = fn(array $o) => '?' . http_build_query(array_filter(['g' => $o['g'] ?? $g, 'q' => $o['q'] ?? $v['q'], 'p' => ($o['p'] ?? 1) > 1 ? $o['p'] : null], fn($x) => $x !== null && $x !== ''));
@endphp
@if(!$v['gd'])
  <p class="mb-5 rounded-2xl border border-amber-500/40 bg-amber-500/10 p-4 text-sm" role="alert">{{ icon('triangle-alert', 'w-4 h-4 inline') }} {{ tr3('This server has no GD extension with WebP support, so pictures cannot be converted. Ask the host to enable the PHP "gd" extension (with WebP), then reload this page.', 'Ce serveur n’a pas l’extension GD avec WebP : les images ne peuvent pas être converties. Demandez à l’hébergeur d’activer l’extension PHP « gd » (avec WebP), puis rechargez la page.', 'لا يملك هذا الخادم امتداد GD مع دعم WebP، فلا يمكن تحويل الصور. اطلب من المستضيف تفعيل امتداد PHP «gd» (مع WebP) ثم أعد تحميل الصفحة.') }}</p>
@endif
@if(!$v['zip'])
  <p class="mb-5 rounded-2xl border border-amber-500/40 bg-amber-500/10 p-4 text-sm">{{ tr3('ZIP files are not available on this server (PHP "zip" extension missing). Pictures can still be dropped one by one.', 'Les fichiers ZIP ne sont pas disponibles sur ce serveur (extension PHP « zip » absente). Vous pouvez toujours déposer les images une par une.', 'ملفات ZIP غير متاحة على هذا الخادم (امتداد PHP «zip» غير مثبت). ما زال بإمكانك إسقاط الصور واحدة واحدة.') }}</p>
@endif


{{-- ================= disk meter ================= --}}
<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="disk-h" data-disk data-state="{{ $D['state'] }}">
  <div class="flex flex-wrap items-baseline justify-between gap-2">
    <h2 id="disk-h" class="font-display font-semibold">{{ icon('hard-drive', 'w-4 h-4 inline') }} {{ tr3('Disk space', 'Espace disque', 'مساحة القرص') }}</h2>
    <p class="text-sm tabular-nums" data-disk-text>{{ $mb($D['total']) }} / {{ $mb($D['quota']) }} · {{ $D['pct'] }}% · {{ tr3('free', 'libre', 'متاح') }} {{ $mb($D['free']) }}</p>
  </div>
  <div class="disk-bar mt-3" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $D['pct'] }}" aria-label="{{ tr3('Disk space used', 'Espace disque utilisé', 'مساحة القرص المستخدمة') }}"><i data-disk-bar style="width: {{ $D['pct'] }}%"></i></div>
  @if($D['state'] !== 'ok')<p class="mt-3 text-sm {{ $D['state'] === 'full' ? 'text-red-700 dark:text-red-300' : 'text-amber-800 dark:text-amber-300' }}" role="status">{{ $D['state'] === 'full' ? tr3('The quota is almost full: new pictures are refused until you free some space. Use the tools below.', 'Le quota est presque plein : les nouvelles images sont refusées tant que vous ne libérez pas de la place. Utilisez les outils ci-dessous.', 'الحصة شبه ممتلئة: تُرفض الصور الجديدة حتى تحرر بعض المساحة. استخدم الأدوات أدناه.') : tr3('The quota is getting tight. The tools below free space without touching what visitors see.', 'Le quota devient serré. Les outils ci-dessous libèrent de la place sans toucher à ce que voient les visiteurs.', 'الحصة تضيق. الأدوات أدناه تحرر مساحة دون المساس بما يراه الزوار.') }}</p>@endif
  <details class="mt-3 text-sm"><summary class="cursor-pointer select-none text-slate-600 dark:text-slate-300">{{ tr3('Where the space goes', 'Où va l’espace', 'أين تذهب المساحة') }}</summary>
    <ul class="mt-2 grid gap-x-6 gap-y-1 sm:grid-cols-2 lg:grid-cols-3 tabular-nums">
      @foreach((function($a){ arsort($a); return $a; })($D['buckets']) as $k => $b)<li class="flex justify-between gap-3"><span>{{ $bl[$k] ?? $k }}</span><span class="text-slate-600 dark:text-slate-400">{{ $mb($b) }}</span></li>@endforeach
    </ul>
    <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('The quota is the number in DISK_QUOTA_MB (set in the .env file); the meter adds up the files of this project. Your host may count a little differently (for example mailboxes or its own copies), so keep a margin.', 'Le quota est le nombre de DISK_QUOTA_MB (défini dans le fichier .env) ; le compteur additionne les fichiers de ce projet. Votre hébergeur peut compter un peu autrement (par exemple les boîtes e-mail ou ses propres copies), gardez donc une marge.', 'الحصة هي الرقم في DISK_QUOTA_MB (يُضبط في ملف .env)؛ والعداد يجمع ملفات هذا المشروع. قد يحسب مضيفك بشكل مختلف قليلا (مثل صناديق البريد أو نسخه الخاصة)، فاترك هامشا.') }}</p>
  </details>
</section>

@if($v['can'])
{{-- ================= upload (queue) ================= --}}
<form method="post" action="{{ $act . 'upload' }}" enctype="multipart/form-data" class="mb-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5 grid gap-4" data-img-form data-queue="{{ $act . 'queue' }}" data-match="{{ $act . 'match' }}" data-max-files="{{ $L['files'] }}" data-max-post="{{ $L['post'] }}" data-max-file="{{ min($L['upload'], $L['picture']) }}" data-zip="{{ $v['zip'] ? 1 : 0 }}" novalidate>
  {!! csrf_field() !!}
  <label for="img-files" class="img-drop" data-dropzone tabindex="0">
    {{ icon('upload', 'w-8 h-8') }}
    <span class="font-semibold">{{ tr3('Drop pictures or a ZIP here', 'Déposez des images ou un ZIP ici', 'أسقط الصور أو ملف ZIP هنا') }}</span>
    <span class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('or click to choose. JPEG, PNG, GIF, WebP' . ($v['zip'] ? ' or ZIP' : ''), 'ou cliquez pour choisir. JPEG, PNG, GIF, WebP' . ($v['zip'] ? ' ou ZIP' : ''), 'أو انقر للاختيار. JPEG وPNG وGIF وWebP' . ($v['zip'] ? ' أو ZIP' : '')) }}</span>
    <span class="text-xs tabular-nums" data-drop-list aria-live="polite"></span>
    <input id="img-files" class="sr-only" type="file" name="files[]" multiple accept="image/jpeg,image/png,image/gif,image/webp{{ $v['zip'] ? ',.zip,application/zip' : '' }}" data-drop-input>
  </label>

  <div class="rounded-xl border border-brand-500/30 bg-brand-500/5 p-3 text-sm" data-queue-box hidden>
    <div class="flex flex-wrap items-center justify-between gap-2"><strong data-queue-title></strong><button type="button" class="btn-link text-xs" data-queue-clear>{{ tr3('Clear the list', 'Vider la liste', 'مسح القائمة') }}</button></div>
    <ul class="img-queue mt-2" data-queue-list aria-live="polite"></ul>
  </div>

  <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
    <div class="lg:col-span-2"><label class="block text-xs mb-1" for="img-mode">{{ tr3('What to do with each file', 'Que faire de chaque fichier', 'ماذا نفعل بكل ملف') }}</label>
      <select id="img-mode" class="field" name="mode">
        <option value="auto">{{ tr3('Smart: replace the site picture with the same file name, otherwise add to the library', 'Intelligent : remplacer l’image du site de même nom, sinon l’ajouter à la bibliothèque', 'ذكي: استبدال صورة الموقع التي لها الاسم نفسه وإلا إضافتها إلى المكتبة') }}</option>
        <option value="replace">{{ tr3('Only replace site pictures (skip files whose name matches nothing)', 'Remplacer uniquement les images du site (ignorer les noms sans correspondance)', 'استبدال صور الموقع فقط (تخطي الملفات التي لا يطابق اسمها شيئا)') }}</option>
        <option value="library">{{ tr3('Only add to the library at the size below', 'Ajouter uniquement à la bibliothèque à la taille ci-dessous', 'إضافة إلى المكتبة فقط بالحجم أدناه') }}</option>
      </select></div>
    <div><label class="block text-xs mb-1" for="img-w">{{ tr3('Width (px)', 'Largeur (px)', 'العرض (بكسل)') }}</label><input id="img-w" class="field" name="w" type="number" inputmode="numeric" min="64" max="4096" value="1280" data-size="w"></div>
    <div><label class="block text-xs mb-1" for="img-h">{{ tr3('Height (px)', 'Hauteur (px)', 'الارتفاع (بكسل)') }}</label><input id="img-h" class="field" name="h" type="number" inputmode="numeric" min="64" max="4096" value="720" data-size="h"></div>
    <div><label class="block text-xs mb-1" for="img-q">{{ tr3('Quality', 'Qualité', 'الجودة') }}</label><select id="img-q" class="field" name="quality"><option value="70">70</option><option value="80" selected>80</option><option value="90">90</option></select></div>
    <div class="sm:col-span-2 lg:col-span-2"><label class="block text-xs mb-1" for="img-fit">{{ tr3('Fit (new library pictures)', 'Cadrage (nouvelles images de la bibliothèque)', 'الملاءمة (صور المكتبة الجديدة)') }}</label><select id="img-fit" class="field" name="fit"><option value="cover">{{ tr3('Fill the frame (centre crop)', 'Remplir le cadre (recadrage centré)', 'ملء الإطار (قص مركزي)') }}</option><option value="contain">{{ tr3('Whole picture (transparent bars)', 'Image entière (bandes transparentes)', 'الصورة كاملة (أشرطة شفافة)') }}</option></select></div>
  </div>
  <div class="flex flex-wrap gap-2 items-center text-xs">
    <span class="text-slate-600 dark:text-slate-400">{{ tr3('Presets', 'Préréglages', 'إعدادات جاهزة') }}:</span>
    <button type="button" class="btn-ghost rounded-lg px-3 py-1.5" data-preset="1280x720">16:9 · 1280×720</button>
    <button type="button" class="btn-ghost rounded-lg px-3 py-1.5" data-preset="640x360">16:9 · 640×360</button>
    <button type="button" class="btn-ghost rounded-lg px-3 py-1.5" data-preset="1200x630">1200×630</button>
    <button type="button" class="btn-ghost rounded-lg px-3 py-1.5" data-preset="800x800">1:1 · 800×800</button>
  </div>
  <div><button class="btn-peak" type="submit" data-queue-go>{{ icon('image', 'w-4 h-4') }} {{ tr3('Resize, convert to WebP and replace', 'Redimensionner, convertir en WebP et remplacer', 'تغيير الحجم والتحويل إلى WebP والاستبدال') }}</button>
    <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Name a file like the picture it replaces (for example img-0123.png replaces card picture IMG-0123 together with its small version; maher-w5d-owner.jpg replaces the team photo). The new picture is cut to the exact size of the old one, saved as .webp and squeezed to a small file size; the original is not kept. Social share pictures (og-*) are never changed here.', 'Nommez un fichier comme l’image qu’il remplace (par exemple img-0123.png remplace l’image de carte IMG-0123 avec sa petite version ; maher-w5d-owner.jpg remplace la photo de l’équipe). La nouvelle image est recadrée à la taille exacte de l’ancienne, enregistrée en .webp et compressée en un petit fichier ; l’original n’est pas conservé. Les images de partage social (og-*) ne sont jamais modifiées ici.', 'سمِّ الملف باسم الصورة التي يستبدلها (مثلا img-0123.png يستبدل صورة البطاقة IMG-0123 مع نسختها الصغيرة؛ و maher-w5d-owner.jpg يستبدل صورة الفريق). تُقص الصورة الجديدة بالحجم الدقيق للقديمة وتُحفظ بصيغة .webp وتُضغط إلى ملف صغير؛ ولا يُحتفظ بالأصل. صور المشاركة الاجتماعية (og-*) لا تُغيَّر هنا أبدا.') }}</p>
    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Choose as many files as you like: they are sent in small batches (at most ' . $L['files'] . ' files and ' . $mb($L['post']) . ' per batch on this server) and a progress window shows what is done and what is left.', 'Choisissez autant de fichiers que vous voulez : ils sont envoyés par petits lots (au plus ' . $L['files'] . ' fichiers et ' . $mb($L['post']) . ' par lot sur ce serveur) et une fenêtre de progression montre ce qui est fait et ce qui reste.', 'اختر ما تشاء من الملفات: تُرسل على دفعات صغيرة (حتى ' . $L['files'] . ' ملفا و ' . $mb($L['post']) . ' في الدفعة على هذا الخادم) وتعرض نافذة التقدم ما أُنجز وما تبقى.') }}</p>
    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Limits on this server: ' . $mb($L['picture']) . ' per picture, ' . $mb($L['upload']) . ' per file' . ($v['zip'] ? ', up to ' . $L['zip_files'] . ' pictures per ZIP.' : '.'), 'Limites de ce serveur : ' . $mb($L['picture']) . ' par image, ' . $mb($L['upload']) . ' par fichier' . ($v['zip'] ? ', jusqu’à ' . $L['zip_files'] . ' images par ZIP.' : '.'), 'حدود هذا الخادم: ' . $mb($L['picture']) . ' للصورة، ' . $mb($L['upload']) . ' للملف' . ($v['zip'] ? '، وحتى ' . $L['zip_files'] . ' صورة في كل ZIP.' : '.')) }}</p></div>
</form>

{{-- ================= space tools ================= --}}
<section class="mb-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="tools-h" data-tools data-url="{{ $act . 'tool' }}" data-csrf="{{ csrf_token() }}">
  <h2 id="tools-h" class="font-display font-semibold">{{ icon('wand-sparkles', 'w-4 h-4 inline') }} {{ tr3('Space tools', 'Outils d’espace', 'أدوات المساحة') }}</h2>
  <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Safe clean-ups for a small quota. None of them touches a picture that a page shows, except “Recompress”, which keeps the same size and makes the file lighter.', 'Des nettoyages sûrs pour un petit quota. Aucun ne touche une image affichée par une page, sauf « Recompresser », qui garde la même taille et allège le fichier.', 'تنظيفات آمنة لحصة صغيرة. لا تمس أي منها صورة تعرضها صفحة، عدا «إعادة الضغط» التي تُبقي الحجم نفسه وتخفف الملف.') }}</p>
  <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
    @php $tools = [
      ['recompress', 'sparkles', tr3('Recompress pictures', 'Recompresser les images', 'إعادة ضغط الصور'), tr3('Re-encode a group at quality 70 and keep the result only when it is clearly smaller.', 'Réencode un groupe à la qualité 70 et ne garde le résultat que s’il est nettement plus petit.', 'يعيد ترميز مجموعة بجودة 70 ولا يُبقي النتيجة إلا إذا كانت أصغر بوضوح.'), true],
      ['dupes', 'copy', tr3('Remove duplicates', 'Supprimer les doublons', 'إزالة المكررات'), tr3('Library pictures with identical content: the oldest is kept.', 'Images de bibliothèque au contenu identique : la plus ancienne est conservée.', 'صور المكتبة المتطابقة المحتوى: يُحتفظ بالأقدم.'), false],
      ['unused', 'search', tr3('Library pictures nobody uses', 'Images de bibliothèque inutilisées', 'صور مكتبة غير مستخدمة'), tr3('Older than 14 days and mentioned by no page, setting or template.', 'Plus anciennes que 14 jours et citées par aucune page, réglage ou gabarit.', 'أقدم من 14 يوما ولا تذكرها أي صفحة أو إعداد أو قالب.'), false],
      ['sessions', 'clock', tr3('Old sessions', 'Anciennes sessions', 'الجلسات القديمة'), tr3('Session files untouched for 3 days (people just sign in again).', 'Fichiers de session inutilisés depuis 3 jours (il suffit de se reconnecter).', 'ملفات جلسات لم تُمس منذ 3 أيام (يكفي تسجيل الدخول من جديد).'), false],
      ['logs', 'file-text', tr3('Old logs', 'Anciens journaux', 'السجلات القديمة'), tr3('Log files older than 14 days.', 'Fichiers journaux de plus de 14 jours.', 'ملفات سجلات أقدم من 14 يوما.'), false],
      ['cache', 'timer', tr3('Scratch files', 'Fichiers temporaires', 'ملفات مؤقتة'), tr3('Rate-limit counters and other temporary files older than a day.', 'Compteurs de limitation et autres fichiers temporaires de plus d’un jour.', 'عدادات التحديد وملفات مؤقتة أخرى أقدم من يوم.'), false],
      ['vacuum', 'database', tr3('Compact the database', 'Compacter la base de données', 'ضغط قاعدة البيانات'), tr3('Gives the free pages of the SQLite file back to the disk.', 'Rend au disque les pages libres du fichier SQLite.', 'يعيد الصفحات الحرة من ملف SQLite إلى القرص.'), false],
    ]; @endphp
    @foreach($tools as [$tk, $ti, $tl, $td, $tg])
      <div class="rounded-xl border border-slate-200 dark:border-white/10 p-3 flex flex-col gap-2">
        <p class="font-semibold text-sm">{{ icon($ti, 'w-4 h-4 inline text-brand-500') }} {{ $tl }}</p>
        <p class="text-xs text-slate-600 dark:text-slate-400 grow">{{ $td }}</p>
        @if($tg)<label class="sr-only" for="tg-{{ $tk }}">{{ tr3('Group', 'Groupe', 'المجموعة') }}</label><select id="tg-{{ $tk }}" class="field !py-1 !text-xs" data-tool-group><option value="cards">{{ $gl['cards'] }}</option><option value="team">{{ $gl['team'] }}</option><option value="library">{{ $gl['library'] }}</option></select>@endif
        <button type="button" class="btn-ghost rounded-lg px-3 py-1.5 text-xs" data-tool="{{ $tk }}" data-preview="{{ in_array($tk, ['dupes', 'unused']) ? 1 : 0 }}" data-ask="{{ tr3('Run this clean-up now?', 'Lancer ce nettoyage maintenant ?', 'تشغيل هذا التنظيف الآن؟') }}">{{ in_array($tk, ['dupes', 'unused']) ? tr3('Check first', 'Vérifier d’abord', 'افحص أولا') : tr3('Run', 'Lancer', 'تشغيل') }}</button>
      </div>
    @endforeach
  </div>
</section>
@endif

@if(!empty($v['report']))
  @php $rep = $v['report']; @endphp
  <section class="mb-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-label="{{ tr3('Result of the last upload', 'Résultat du dernier envoi', 'نتيجة آخر رفع') }}">
    <h2 class="font-semibold mb-3">{{ tr3('Last upload', 'Dernier envoi', 'آخر رفع') }}: {{ count($rep['made']) }} {{ tr3('saved', 'enregistrée(s)', 'محفوظة') }}, {{ count($rep['skipped']) }} {{ tr3('skipped', 'ignorée(s)', 'متجاهلة') }}</h2>
    @if($rep['made'])<ul class="text-sm space-y-1 mb-3">@foreach($rep['made'] as $m)<li class="tabular-nums"><span class="font-mono text-xs">{{ $m['file'] }}</span> <span class="text-slate-600 dark:text-slate-400">← {{ $m['name'] }} · {{ $m['from'] }} · {{ $m['from_kb'] }} KB → {{ $m['to_kb'] }} KB @if(($m['kind'] ?? '') === 'replaced')· {{ tr3('replaced', 'remplacée', 'استُبدلت') }}@endif</span></li>@endforeach</ul>@endif
    @if($rep['skipped'])<ul class="text-sm space-y-1 text-red-700 dark:text-red-300">@foreach($rep['skipped'] as $m)<li><span class="font-mono text-xs">{{ $m['name'] }}</span>: {{ $m['error'] }}</li>@endforeach</ul>@endif
  </section>
@endif

{{-- ================= groups ================= --}}
<nav class="flex flex-wrap gap-2 mb-4" aria-label="{{ tr3('Picture groups', 'Groupes d’images', 'مجموعات الصور') }}">
  @foreach(['cards', 'team', 'library', 'social'] as $k)
    <a class="img-tab {{ $g === $k ? 'is-on' : '' }}" href="{{ $act . $qs(['g' => $k, 'q' => '']) }}" @if($g === $k) aria-current="page" @endif>{{ $gl[$k] }} <span class="tabular-nums opacity-70">{{ $v['counts'][$k]['n'] }} · {{ $mb($v['counts'][$k]['bytes']) }}</span></a>
  @endforeach
</nav>
<form method="get" action="{{ $act }}" class="mb-4 flex flex-wrap gap-2 items-end" role="search">
  <input type="hidden" name="g" value="{{ $g }}">
  <div class="grow max-w-md"><label class="block text-xs mb-1" for="img-search">{{ tr3('Search in this group (number, name, card title or page)', 'Rechercher dans ce groupe (numéro, nom, titre de carte ou page)', 'ابحث في هذه المجموعة (الرقم أو الاسم أو عنوان البطاقة أو الصفحة)') }}</label><input id="img-search" class="field" type="search" name="q" value="{{ $v['q'] }}" maxlength="60"></div>
  <button class="btn-ghost rounded-lg px-4 py-2.5 text-sm" type="submit">{{ icon('search', 'w-4 h-4 inline') }} {{ tr3('Search', 'Rechercher', 'بحث') }}</button>
  <p class="text-xs text-slate-600 dark:text-slate-400 tabular-nums">{{ $G['total'] }} · {{ $mb($G['bytes']) }}</p>
</form>

@if(empty($G['rows']))
  <p class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 p-8 text-center text-slate-600 dark:text-slate-300">{{ tr3('No picture here.', 'Aucune image ici.', 'لا توجد صور هنا.') }}</p>
@else
  <ul class="grid gap-4 grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
  @foreach($G['rows'] as $r)
    @php
      $sub = match($r['kind']) { 'cards' => 'cards/', 'team' => 'team/', 'social' => 'social/', default => 'library/' };
      $u = asset('images/' . $sub . $r['file']);
    @endphp
    <li class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 overflow-hidden flex flex-col">
      <img src="{{ $u }}" width="{{ $r['w'] }}" height="{{ $r['h'] }}" alt="" loading="lazy" decoding="async" class="w-full aspect-[16/9] object-contain bg-slate-100 dark:bg-white/5">
      <div class="p-3 text-xs flex flex-col gap-2 grow">
        <p class="font-mono break-all">{{ $r['file'] }}</p>
        @if(!empty($r['title']))<p class="text-slate-700 dark:text-slate-300" dir="auto">{{ $r['title'] }}@if(!empty($r['page'])) <span class="text-slate-500">· {{ $r['page'] }}</span>@endif</p>@endif
        <p class="tabular-nums text-slate-600 dark:text-slate-400">{{ $r['w'] }}×{{ $r['h'] }} · {{ $mb($r['bytes']) }}</p>
        @if($r['kind'] === 'library')<p><input class="field text-xs" readonly value="/assets/_base/{{ \W5D\Images::URL . $r['file'] }}" aria-label="{{ tr3('Address of', 'Adresse de', 'عنوان') }} {{ $r['file'] }}" data-select-all></p>@endif
        @if($v['can'] && $r['kind'] !== 'social')
        <div class="mt-auto flex flex-wrap gap-2">
          <button type="button" class="btn-ghost rounded-lg px-3 py-1.5 text-xs" data-replace="{{ $r['stem'] }}" data-label="{{ $r['file'] }}">{{ icon('refresh-cw', 'w-3.5 h-3.5 inline') }} {{ tr3('Replace', 'Remplacer', 'استبدال') }}</button>
          @if($r['kind'] === 'library')
          <form method="post" action="{{ $act . 'delete' }}" data-confirm="{{ tr3('Delete this picture? Pages that use it will show a broken image.', 'Supprimer cette image ? Les pages qui l’utilisent afficheront une image cassée.', 'حذف هذه الصورة؟ ستعرض الصفحات التي تستخدمها صورة مكسورة.') }}">{!! csrf_field() !!}<input type="hidden" name="file" value="{{ $r['file'] }}"><button class="btn-ghost rounded-lg px-3 py-1.5 text-xs" type="submit">{{ icon('trash-2', 'w-3.5 h-3.5 inline') }} {{ tr3('Delete', 'Supprimer', 'حذف') }}</button></form>
          @endif
        </div>
        @endif
      </div>
    </li>
  @endforeach
  </ul>
  @if($G['pages'] > 1)
  <nav class="mt-6 flex flex-wrap items-center justify-center gap-2 text-sm" aria-label="{{ tr3('Pages', 'Pages', 'الصفحات') }}">
    @if($G['page'] > 1)<a class="btn-ghost rounded-lg px-3 py-1.5" href="{{ $act . $qs(['p' => $G['page'] - 1]) }}">{{ icon('arrow-left', 'w-4 h-4 rtl:rotate-180') }}</a>@endif
    <span class="tabular-nums">{{ $G['page'] }} / {{ $G['pages'] }}</span>
    @if($G['page'] < $G['pages'])<a class="btn-ghost rounded-lg px-3 py-1.5" href="{{ $act . $qs(['p' => $G['page'] + 1]) }}">{{ icon('arrow-right', 'w-4 h-4 rtl:rotate-180') }}</a>@endif
  </nav>
  @endif
@endif
@if($v['can'])<input type="file" class="sr-only" accept="image/jpeg,image/png,image/gif,image/webp" data-replace-input tabindex="-1" aria-hidden="true">@endif
