@php
  $tok = '{' . '{ money.base_week|money }' . '}';
  $vl = ['public' => tr3('Public', 'Public', 'عام'), 'account' => tr3('Signed-in accounts', 'Comptes connectés', 'الحسابات المسجّلة'), 'customer' => tr3('Customers', 'Clients', 'العملاء'), 'team' => tr3('Team', 'Équipe', 'الفريق'), 'owner' => tr3('Owner only', 'Propriétaire uniquement', 'المالك فقط')];
  $rl = ['none' => '', 'lawyer' => tr3('Lawyer', 'Avocat', 'محامٍ'), 'lawyer!' => tr3('Lawyer (mandatory)', 'Avocat (obligatoire)', 'محامٍ (إلزامي)'), 'accountant' => tr3('Accountant', 'Comptable', 'محاسب'), 'broker' => tr3('Broker', 'Courtier', 'وسيط'), 'dpo' => tr3('DPO and lawyer', 'DPO et avocat', 'مسؤول الحماية ومحامٍ')];
  $sl = ['draft' => 'Draft', 'review' => 'Review', 'owner_approval' => 'Owner approval required', 'approved' => 'Approved', 'published' => 'Published', 'superseded' => 'Superseded', 'archived' => 'Archived'];
@endphp
@if($v['mode'] === 'list')
  <p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('Official documents are Markdown files in a folder tree, one file per language, with a URL alias and an access level. Create the skeleton from the catalogue, write each language, record the professional review where one is required, then ask the owner to approve.', 'Les documents officiels sont des fichiers Markdown dans une arborescence, un fichier par langue, avec un alias d’URL et un niveau d’accès. Créez le squelette depuis le catalogue, rédigez chaque langue, enregistrez la revue professionnelle lorsqu’elle est requise, puis demandez l’approbation du propriétaire.', 'الوثائق الرسمية ملفات Markdown في شجرة مجلدات، ملف لكل لغة، مع اختصار رابط ومستوى وصول. أنشئ الهيكل من الفهرس، واكتب كل لغة، وسجّل المراجعة المهنية حيث تلزم، ثم اطلب اعتماد المالك.') }}</p>
  @if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status">{{ $flash['msg'] }}</p>@endif
  @if(!$v['writable'])<p class="mb-4 rounded-lg border border-red-500/40 bg-red-500/10 p-3 text-sm">{{ tr3('The folder storage/documents is not writable: nothing can be saved until the host gives the web user write access.', 'Le dossier storage/documents n’est pas accessible en écriture : rien ne peut être enregistré tant que l’hébergeur n’accorde pas l’écriture à l’utilisateur web.', 'مجلد storage/documents غير قابل للكتابة: لا يمكن حفظ شيء حتى يمنح المضيف صلاحية الكتابة.') }}</p>@endif
  <ul class="mb-6 flex flex-wrap gap-3 text-sm">
    <li class="tier-badge">{{ tr3('Catalogue', 'Catalogue', 'الفهرس') }}: {{ $v['stats']['catalogue'] }}</li>
    <li class="tier-badge">{{ tr3('Started', 'Commencés', 'بدأت كتابتها') }}: {{ $v['stats']['written'] }}</li>
    <li class="tier-badge">{{ tr3('Files', 'Fichiers', 'الملفات') }}: {{ $v['stats']['files'] }}</li>
    <li class="tier-badge">{{ tr3('Awaiting owner approval', 'En attente d’approbation', 'بانتظار الاعتماد') }}: {{ $v['stats']['review'] }}</li>
    <li class="tier-badge">{{ tr3('Approved or published files', 'Fichiers approuvés ou publiés', 'ملفات معتمدة أو منشورة') }}: {{ $v['stats']['live'] }}</li>
  </ul>
  <div class="mb-4 flex flex-wrap items-center gap-3">
    <a class="btn-peak" href="{{ admin_url('documents/edit/') }}">{{ icon('plus', 'w-4 h-4') }} {{ tr3('New document', 'Nouveau document', 'وثيقة جديدة') }}</a>
    <label class="sr-only" for="doc-filter">{{ tr3('Search', 'Rechercher', 'بحث') }}</label>
    <input id="doc-filter" type="search" class="field max-w-sm" placeholder="{{ tr3('Search documents', 'Rechercher des documents', 'ابحث في الوثائق') }}" data-filter="#doc-list">
    <a class="btn-ghost" href="{{ url('/documents/') }}">{{ icon('book-open', 'w-4 h-4') }} {{ tr3('Open the public library', 'Ouvrir la bibliothèque publique', 'فتح المكتبة العامة') }}</a>
  </div>
  <div id="doc-list" class="space-y-4">
  @foreach($v['groups'] as $g => $rows)
    <details class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5" @if(count($v['groups']) < 3) open @endif>
      <summary class="cursor-pointer select-none px-4 sm:px-5 py-3 font-display font-semibold flex items-center justify-between gap-3"><span>{{ $g }}</span><span class="text-xs font-normal text-slate-600 dark:text-slate-400">{{ count($rows) }}</span></summary>
      <div class="divide-y divide-slate-200 dark:divide-white/10 border-t border-slate-200 dark:border-white/10">
      @foreach($rows as $r)
        <div class="px-4 sm:px-5 py-3 grid gap-3 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center" data-filter-item="{{ mb_strtolower($r['id'] . ' ' . $r['title'] . ' ' . $r['key'] . ' ' . $r['desc'] . ' ' . $r['owner']) }}">
          <div class="min-w-0">
            <p class="font-medium"><span class="font-mono text-xs opacity-70">{{ $r['id'] }}</span> {{ $r['title'] }}</p>
            @if($r['desc'])<p class="text-xs text-slate-600 dark:text-slate-400">{{ $r['desc'] }}</p>@endif
            <p class="mt-1 flex flex-wrap items-center gap-2 text-xs">
              <span class="tier-badge">{{ $vl[$r['vis']] ?? $r['vis'] }}</span>
              @if($rl[$r['review']] ?? '')<span class="tier-badge">{{ icon('scale', 'w-3 h-3') }} {{ $rl[$r['review']] }}</span>@endif
              @if($r['owner'])<span class="text-slate-600 dark:text-slate-400">{{ $r['owner'] }}</span>@endif
              <code class="font-mono text-slate-600 dark:text-slate-400" dir="ltr">/documents/{{ $r['alias'] }}/</code>
            </p>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            @foreach(['en', 'fr', 'ar'] as $lg)
              @php $l = $r['langs'][$lg]; $need = in_array($lg, $r['want'], true); @endphp
              @if($l && $r['can'])<a class="btn-ghost !py-1 !px-2 text-xs" href="{{ admin_url('documents/edit/') }}?key={{ rawurlencode($r['key']) }}&amp;lang={{ $lg }}" title="{{ $sl[$l['status']] ?? $l['status'] }} · {{ $l['words'] }} words">{{ strtoupper($lg) }} · {{ $sl[$l['status']] ?? $l['status'] }}</a>
              @elseif($r['can'] && $r['exists'] && $need)<a class="btn-ghost !py-1 !px-2 text-xs opacity-70" href="{{ admin_url('documents/edit/') }}?key={{ rawurlencode($r['key']) }}&amp;lang={{ $lg }}">{{ strtoupper($lg) }} +</a>
              @elseif($l)<span class="text-xs">{{ strtoupper($lg) }}</span>@endif
            @endforeach
            @if(!$r['exists'] && $r['can'])
              <form method="post" action="{{ admin_url('documents/skeleton') }}">{!! csrf_field() !!}<input type="hidden" name="key" value="{{ $r['key'] }}"><button class="btn-ghost !py-1 !px-2 text-xs" type="submit">{{ icon('plus', 'w-3.5 h-3.5') }} {{ tr3('Create skeleton', 'Créer le squelette', 'إنشاء الهيكل') }}</button></form>
            @endif
          </div>
        </div>
      @endforeach
      </div>
    </details>
  @endforeach
  </div>
  <details class="mt-8 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 text-sm">
    <summary class="cursor-pointer font-display font-semibold">{{ tr3('Legal bases named in the catalogue (to be confirmed by counsel)', 'Bases juridiques citées dans le catalogue (à confirmer par un conseil)', 'الأسس القانونية المذكورة في الفهرس (يؤكّدها مستشار قانوني)') }}</summary>
    <ul class="mt-3 list-disc ps-5 space-y-1">@foreach($v['basis'] as $k => $b)<li><span class="font-mono">{{ $k }}</span>: {{ $b }}</li>@endforeach</ul>
  </details>
@else
  @php $m = $v['meta']; $own = $v['owner']; $L3 = ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية']; @endphp
  @if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status">{{ $flash['msg'] }}</p>@endif
  @if($v['errors'])<div class="mb-4 rounded-lg border border-red-500/40 bg-red-500/10 p-3 text-sm" role="alert"><p class="font-semibold">{{ tr3('Not saved:', 'Non enregistré :', 'لم يُحفظ:') }}</p><ul class="list-disc ps-5">@foreach($v['errors'] as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  <p class="mb-4 text-sm"><a class="underline" href="{{ admin_url('documents/') }}">{{ icon('arrow-left', 'w-4 h-4 inline rtl:rotate-180') }} {{ tr3('All documents', 'Tous les documents', 'كل الوثائق') }}</a></p>
  @if($v['key'] !== '')
  <nav class="mb-4 flex flex-wrap gap-2" aria-label="{{ tr3('Language', 'Langue', 'اللغة') }}">
    @foreach($L3 as $lg => $nm)<a class="btn-ghost !py-1 !px-3 text-sm {{ $lg === $v['lang'] ? 'ring-2 ring-brand-500' : '' }}" href="{{ admin_url('documents/edit/') }}?key={{ rawurlencode($v['key']) }}&amp;lang={{ $lg }}" @if($lg === $v['lang']) aria-current="true" @endif>{{ $nm }}@if(!empty($v['doc']['langs'][$lg])) ✓@endif</a>@endforeach
  </nav>
  @endif
  @if($v['basis'])<p class="mb-4 rounded-xl border border-violet-500/40 bg-violet-500/10 p-3 text-sm">{{ icon('scale', 'w-4 h-4 inline') }} {{ $v['basis'] }} ({{ tr3('to be confirmed by counsel', 'à confirmer par un conseil', 'يؤكّده مستشار قانوني') }})</p>@endif
  <form method="post" action="{{ admin_url('documents/save') }}" class="space-y-5">
    {!! csrf_field() !!}
    <input type="hidden" name="lang" value="{{ $v['lang'] }}">
    <div class="grid gap-4 sm:grid-cols-2 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5">
      <div class="sm:col-span-2"><label class="block text-sm mb-1" for="d-key">{{ tr3('Directory and file (the path in the tree)', 'Dossier et fichier (le chemin dans l’arborescence)', 'المجلد والملف (المسار في الشجرة)') }}</label>
        <input id="d-key" class="field font-mono" dir="ltr" name="key" value="{{ $v['key'] }}" placeholder="legal/terms-of-sale" pattern="[a-z0-9][a-z0-9/\-]*" required @if($v['exists']) readonly @endif></div>
      <div class="sm:col-span-2"><label class="block text-sm mb-1" for="d-title">{{ tr3('Title', 'Titre', 'العنوان') }}</label><input id="d-title" class="field" name="title" maxlength="160" value="{{ $m['title'] ?? '' }}" required></div>
      <div class="sm:col-span-2"><label class="block text-sm mb-1" for="d-desc">{{ tr3('Short description', 'Description courte', 'وصف قصير') }}</label><input id="d-desc" class="field" name="description" value="{{ $m['description'] ?? '' }}"></div>
      <div><label class="block text-sm mb-1" for="d-alias">{{ tr3('URL alias (optional)', 'Alias d’URL (facultatif)', 'اختصار الرابط (اختياري)') }}</label><input id="d-alias" class="field font-mono" dir="ltr" name="alias" value="{{ $m['alias'] ?? '' }}" placeholder="terms"><p class="mt-1 text-xs text-slate-600 dark:text-slate-400" dir="ltr">/documents/<span>{{ $m['alias'] ?: ($v['key'] ?: 'directory/file') }}</span>/</p></div>
      <div><label class="block text-sm mb-1" for="d-id">{{ tr3('Document ID', 'Identifiant', 'رقم الوثيقة') }}</label><input id="d-id" class="field font-mono" dir="ltr" name="id" value="{{ $m['id'] ?? '' }}" placeholder="DT-075"></div>
      <div><label class="block text-sm mb-1" for="d-vis">{{ tr3('Access level', 'Niveau d’accès', 'مستوى الوصول') }}</label>
        <select id="d-vis" class="field" name="visibility">@foreach($vl as $k => $lab)@if($k !== 'owner' || $own)<option value="{{ $k }}" @if(($m['visibility'] ?? '') === $k) selected @endif>{{ $lab }}</option>@endif @endforeach</select></div>
      <div><label class="block text-sm mb-1" for="d-status">{{ tr3('Status', 'Statut', 'الحالة') }}</label>
        <select id="d-status" class="field" name="status">@foreach($sl as $k => $lab)@if($own || in_array($k, ['draft', 'review', 'owner_approval'], true))<option value="{{ $k }}" @if(($m['status'] ?? '') === $k) selected @endif>{{ $lab }}</option>@endif @endforeach</select></div>
      <fieldset class="sm:col-span-2"><legend class="block text-sm mb-1">{{ tr3('Limit to these roles (none ticked = everyone at that access level)', 'Limiter à ces rôles (aucun coché = tous ceux du niveau d’accès)', 'حصر في هذه الأدوار (بلا تحديد = كل من في مستوى الوصول)') }}</legend>
        <div class="flex flex-wrap gap-3 text-sm">@foreach(['admin', 'leader', 'manager', 'member', 'contributor', 'customer', 'user'] as $ro)<label class="inline-flex items-center gap-1.5"><input type="checkbox" name="roles[]" value="{{ $ro }}" @if(in_array($ro, $m['roles'] ?? [], true)) checked @endif> {{ $ro }}</label>@endforeach</div></fieldset>
      <div><label class="block text-sm mb-1" for="d-ver">{{ tr3('Version', 'Version', 'الإصدار') }}</label><input id="d-ver" class="field font-mono" dir="ltr" name="version" value="{{ $m['version'] ?? '0.1' }}"></div>
      <div><label class="block text-sm mb-1" for="d-own">{{ tr3('Responsible owner (position)', 'Responsable (poste)', 'المسؤول (المنصب)') }}</label><input id="d-own" class="field" name="owner" value="{{ $m['owner'] ?? '' }}"></div>
      <div><label class="block text-sm mb-1" for="d-lr">{{ tr3('Professional review', 'Revue professionnelle', 'المراجعة المهنية') }}</label>
        <select id="d-lr" class="field" name="legal_review">@foreach(['none' => tr3('Not required', 'Non requise', 'غير مطلوبة'), 'required' => tr3('Required, not done', 'Requise, non faite', 'مطلوبة ولم تتم'), 'done' => tr3('Done (name and date below)', 'Faite (nom et date ci-dessous)', 'تمت (الاسم والتاريخ أدناه)')] as $k => $lab)<option value="{{ $k }}" @if(($m['legal_review'] ?? '') === $k) selected @endif>{{ $lab }}</option>@endforeach</select></div>
      <div><label class="block text-sm mb-1" for="d-rb">{{ tr3('Reviewed by', 'Revu par', 'راجعها') }}</label><input id="d-rb" class="field" name="reviewed_by" value="{{ $m['reviewed_by'] ?? '' }}"></div>
      <div><label class="block text-sm mb-1" for="d-ro">{{ tr3('Review date', 'Date de revue', 'تاريخ المراجعة') }}</label><input id="d-ro" class="field" type="date" name="reviewed_on" value="{{ $m['reviewed_on'] ?? '' }}"></div>
      <div><label class="block text-sm mb-1" for="d-sb">{{ tr3('Replaced by (alias, if superseded)', 'Remplacé par (alias, si remplacé)', 'حلّت محلّها (الاختصار)') }}</label><input id="d-sb" class="field font-mono" dir="ltr" name="superseded_by" value="{{ $m['superseded_by'] ?? '' }}"></div>
    </div>
    <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5">
      <label class="block text-sm font-medium mb-1" for="d-body">{{ tr3('Text (Markdown)', 'Texte (Markdown)', 'النص (Markdown)') }} · {{ $L3[$v['lang']] }}</label>
      <p class="mb-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Headings #, lists, tables, quotes. Blocks: ::: note, ::: warning, ::: lawyer, ::: owner, ::: signature (one "Name | Role" per line), closed by :::. Write money as a variable, for example ' . $tok . '.', 'Titres #, listes, tableaux, citations. Blocs : ::: note, ::: warning, ::: lawyer, ::: owner, ::: signature (un « Nom | Rôle » par ligne), fermés par :::. Écrivez l’argent comme variable.', 'عناوين #، قوائم، جداول، اقتباسات. كتل: ::: note و::: warning و::: lawyer و::: owner و::: signature (سطر «الاسم | الصفة» لكل موقّع) وتُغلق بـ :::. اكتب المبالغ كمتغيرات.') }}</p>
      <textarea id="d-body" class="field font-mono text-sm" name="body" rows="26" dir="{{ $v['lang'] === 'ar' ? 'rtl' : 'ltr' }}" spellcheck="true">{{ $v['body'] }}</textarea>
      <div class="mt-3 flex flex-wrap items-center gap-3"><button class="btn-peak" type="submit">{{ tr3('Save', 'Enregistrer', 'حفظ') }}</button>
        @if($v['exists'])<a class="btn-ghost" href="{{ url('/documents/' . $v['alias'] . '/') }}">{{ tr3('Open the page', 'Ouvrir la page', 'فتح الصفحة') }}</a>@endif</div>
    </div>
  </form>
  @if($v['exists'] && ($v['doc']['langs'][$v['lang']]['root'] ?? '') === 'storage')
  <form method="post" action="{{ admin_url('documents/delete') }}" class="mt-3" data-confirm="{{ tr3('Delete this language file? The text stays in the version history.', 'Supprimer ce fichier de langue ? Le texte reste dans l’historique.', 'حذف ملف هذه اللغة؟ يبقى النص في سجل النسخ.') }}">{!! csrf_field() !!}<input type="hidden" name="key" value="{{ $v['key'] }}"><input type="hidden" name="lang" value="{{ $v['lang'] }}"><button class="btn-ghost text-red-600 dark:text-red-400" type="submit">{{ tr3('Delete this language file', 'Supprimer ce fichier de langue', 'حذف ملف هذه اللغة') }}</button></form>
  @endif
  @if($v['versions'])
  <h2 class="font-display font-semibold mt-8 mb-2">{{ tr3('Version history', 'Historique des versions', 'سجل النسخ') }}</h2>
  <ul class="text-sm space-y-1">@foreach($v['versions'] as $ver)<li><a class="underline font-mono" dir="ltr" href="{{ admin_url('documents/edit/') }}?key={{ rawurlencode($v['key']) }}&amp;lang={{ $v['lang'] }}&amp;version={{ rawurlencode($ver['name']) }}">{{ $ver['at'] }}</a> <span class="text-xs text-slate-600 dark:text-slate-400">{{ $ver['bytes'] }} bytes · {{ $ver['name'] }}</span></li>@endforeach</ul>
  @endif
@endif
