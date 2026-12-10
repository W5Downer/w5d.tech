@php
  $act = admin_url('database/act');
  $mb = fn($b) => $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : round($b / 1024) . ' KB';
  $remote = $v['driver'] !== 'sqlite';
@endphp
<p class="mb-4 max-w-3xl text-sm text-slate-600 dark:text-slate-400">{{ tr3('The site can keep its data in the local SQLite file or in one of up to five free MySQL-compatible databases (for example TiDB Cloud Starter). A remote database keeps the small server disk free. Nothing changes until you press "Use this database", and you can go back to the local file at any time.', 'Le site peut garder ses données dans le fichier SQLite local ou dans l’une de cinq bases gratuites compatibles MySQL (par exemple TiDB Cloud Starter). Une base distante libère le petit disque du serveur. Rien ne change tant que vous n’appuyez pas sur « Utiliser cette base », et vous pouvez revenir au fichier local à tout moment.', 'يمكن للموقع حفظ بياناته في ملف SQLite المحلي أو في إحدى خمس قواعد مجانية متوافقة مع MySQL (مثل TiDB Cloud Starter). القاعدة البعيدة تُبقي قرص الخادم الصغير فارغا. لا يتغير شيء حتى تضغط «استخدام هذه القاعدة»، ويمكنك العودة إلى الملف المحلي في أي وقت.') }}</p>
@if(!empty($flash))<p class="mb-4 rounded-lg border p-3 text-sm {{ $flash['kind'] === 'ok' ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-red-500/40 bg-red-500/10' }}" role="status" data-swal-flash>{{ $flash['msg'] }}</p>@endif
@if(!$v['pdo'])<p class="mb-4 rounded-lg border border-amber-500/40 bg-amber-500/10 p-3 text-sm" role="alert">{{ tr3('The PHP extension pdo_mysql is not installed on this server, so remote databases cannot be used here. Ask the host to enable it.', 'L’extension PHP pdo_mysql n’est pas installée sur ce serveur : les bases distantes ne peuvent pas être utilisées ici. Demandez à l’hébergeur de l’activer.', 'إضافة PHP‏ pdo_mysql غير مثبتة على هذا الخادم، لذا لا يمكن استخدام القواعد البعيدة هنا. اطلب من المستضيف تفعيلها.') }}</p>@endif

<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="db-now">
  <h2 id="db-now" class="font-display font-semibold">{{ icon('server', 'w-4 h-4 inline') }} {{ tr3('Engine in use now', 'Moteur utilisé maintenant', 'المحرك المستخدم الآن') }}</h2>
  <p class="mt-2 text-sm"><span class="tier-badge">{{ $remote ? ($v['info']['name'] ?? 'MySQL') : 'SQLite (local)' }}</span>
    @if($remote && !empty($v['info']['host']))<span class="ms-2 font-mono text-xs" dir="ltr">{{ $v['info']['host'] }}</span>@endif</p>
  <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ tr3('Local file', 'Fichier local', 'الملف المحلي') }}: {{ $mb($v['local']['bytes']) }} <code class="font-mono text-xs" dir="ltr">{{ $v['local']['path'] }}</code></p>
  @if($remote)
  <form method="post" action="{{ $act }}" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end" data-confirm="{{ tr3('Go back to the local SQLite file? Changes made on the remote database since the last copy are not carried over.', 'Revenir au fichier SQLite local ? Les changements faits sur la base distante depuis la dernière copie ne sont pas reportés.', 'العودة إلى ملف SQLite المحلي؟ التغييرات التي حدثت في القاعدة البعيدة منذ آخر نسخة لا تنتقل.') }}">
    {!! csrf_field() !!}<input type="hidden" name="do" value="local">
    <div><label class="block text-sm mb-1" for="loc-note">{{ tr3('Reason (10 characters or more)', 'Motif (10 caractères ou plus)', 'السبب (10 أحرف أو أكثر)') }}</label><input id="loc-note" class="field" name="note" minlength="10" maxlength="400" required></div>
    <button class="btn-ghost" type="submit">{{ tr3('Use the local SQLite file', 'Utiliser le fichier SQLite local', 'استخدام ملف SQLite المحلي') }}</button>
  </form>
  <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Emergency way back if this portal is unreachable: run "php bin/db-switch.php use local" on the server.', 'Retour d’urgence si ce portail est inaccessible : exécutez « php bin/db-switch.php use local » sur le serveur.', 'طريق العودة الطارئ إن تعذر الوصول إلى هذه اللوحة: نفّذ «php bin/db-switch.php use local» على الخادم.') }}</p>
  @endif
</section>

@if($v['counts'] !== null || $v['cmpErr'])
<section class="mb-6 rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 p-4 sm:p-5" aria-labelledby="db-cmp">
  <h2 id="db-cmp" class="font-display font-semibold">{{ tr3('Row counts: local and database', 'Nombre de lignes : local et base', 'عدد الصفوف: المحلي والقاعدة') }} #{{ $v['cmp'] }}</h2>
  @if($v['cmpErr'])<p class="mt-2 text-sm text-red-700 dark:text-red-300">{{ $v['cmpErr'] }}</p>@else
  <div class="mt-3 max-h-80 overflow-auto"><table class="w-full text-sm tabular-nums"><thead><tr class="text-start"><th class="py-1 pe-3 text-start">{{ tr3('Table', 'Table', 'الجدول') }}</th><th class="py-1 pe-3 text-start">SQLite</th><th class="py-1 text-start">MySQL</th></tr></thead><tbody>
    @foreach($v['counts'] as $r)<tr class="border-t border-slate-200 dark:border-white/10 {{ $r['remote'] !== $r['local'] && empty($r['live']) ? 'bg-amber-500/10' : '' }}"><td class="py-1 pe-3 font-mono text-xs" dir="ltr">{{ $r['t'] }}</td><td class="py-1 pe-3">{{ $r['local'] }}</td><td class="py-1">{{ $r['remote'] ?? '–' }}</td></tr>@endforeach
  </tbody></table></div>
  <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">{{ tr3('Rows highlighted differ between the two sides. The audit trail may differ by a few rows: the portal writes to it while copying. Anything customers do between the copy and the switch stays on the old side, so switch at a quiet moment.', 'Les lignes surlignées diffèrent entre les deux côtés. Le journal d’audit peut différer de quelques lignes : le portail y écrit pendant la copie. Ce que font les clients entre la copie et le basculement reste du côté de l’ancienne base : basculez à un moment calme.', 'الصفوف المظللة تختلف بين الجهتين. قد يختلف سجل التدقيق بصفوف قليلة لأن اللوحة تكتب فيه أثناء النسخ. ما يفعله العملاء بين النسخ والتبديل يبقى في القاعدة القديمة، فبدّل في وقت هادئ.') }}</p>@endif
</section>
@endif

<div class="space-y-4">
@foreach($v['slots'] as $i => $p)
  <details class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5" @if($v['active'] === $i || (!$p && $i === 1) || $v['cmp'] === $i) open @endif>
    <summary class="cursor-pointer select-none px-4 sm:px-5 py-3 font-display font-semibold flex flex-wrap items-center justify-between gap-3">
      <span>{{ tr3('Database', 'Base', 'قاعدة') }} {{ $i }}@if($p) · {{ $p['name'] }}@endif</span>
      <span class="text-xs font-normal">@if($v['active'] === $i)<span class="tier-badge">{{ tr3('In use', 'Utilisée', 'مستخدمة') }}</span>@elseif($p && !empty($p['prepared']))<span class="tier-badge">{{ tr3('Tables ready', 'Tables prêtes', 'الجداول جاهزة') }}</span>@elseif($p)<span class="tier-badge">{{ tr3('Saved', 'Enregistrée', 'محفوظة') }}</span>@else<span class="text-slate-600 dark:text-slate-400">{{ tr3('Free slot', 'Emplacement libre', 'خانة فارغة') }}</span>@endif</span>
    </summary>
    <div class="border-t border-slate-200 dark:border-white/10 p-4 sm:p-5 space-y-5">
      <form method="post" action="{{ $act }}" class="grid gap-3 sm:grid-cols-2">
        {!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $i }}">
        <div><label class="block text-sm mb-1" for="n-{{ $i }}">{{ tr3('Name', 'Nom', 'الاسم') }}</label><input id="n-{{ $i }}" class="field" name="name" maxlength="60" required value="{{ $p['name'] ?? '' }}"></div>
        <div><label class="block text-sm mb-1" for="h-{{ $i }}">{{ tr3('Host', 'Hôte', 'المضيف') }}</label><input id="h-{{ $i }}" class="field" dir="ltr" name="host" maxlength="200" required placeholder="gateway01.eu-central-1.prod.aws.tidbcloud.com" value="{{ $p['host'] ?? '' }}"></div>
        <div><label class="block text-sm mb-1" for="p-{{ $i }}">{{ tr3('Port', 'Port', 'المنفذ') }}</label><input id="p-{{ $i }}" class="field" dir="ltr" name="port" inputmode="numeric" required value="{{ $p['port'] ?? 4000 }}"></div>
        <div><label class="block text-sm mb-1" for="d-{{ $i }}">{{ tr3('Database name', 'Nom de la base', 'اسم القاعدة') }}</label><input id="d-{{ $i }}" class="field" dir="ltr" name="database" maxlength="64" required value="{{ $p['database'] ?? '' }}"></div>
        <div><label class="block text-sm mb-1" for="u-{{ $i }}">{{ tr3('User', 'Utilisateur', 'المستخدم') }}</label><input id="u-{{ $i }}" class="field" dir="ltr" name="username" maxlength="80" required autocomplete="off" value="{{ $p['username'] ?? '' }}"></div>
        <div><label class="block text-sm mb-1" for="w-{{ $i }}">{{ tr3('Password', 'Mot de passe', 'كلمة المرور') }}@if(!empty($p['has_password'])) <span class="text-xs text-slate-600 dark:text-slate-400">({{ tr3('stored encrypted; leave empty to keep it', 'stocké chiffré ; laissez vide pour le garder', 'مخزنة مشفرة؛ اتركها فارغة للإبقاء عليها') }})</span>@endif</label><input id="w-{{ $i }}" class="field" dir="ltr" type="password" name="password" maxlength="200" autocomplete="new-password" @if(empty($p['has_password'])) required @endif></div>
        <label class="sm:col-span-2 flex items-center gap-2 text-sm"><input type="checkbox" name="tls" value="1" @if(!$p || !empty($p['tls'])) checked @endif> {{ tr3('Encrypted connection (TLS, required by TiDB Cloud)', 'Connexion chiffrée (TLS, exigée par TiDB Cloud)', 'اتصال مشفّر (TLS، مطلوب في TiDB Cloud)') }}</label>
        <div class="sm:col-span-2 flex flex-wrap gap-2"><button class="btn-ghost" type="submit" name="do" value="save">{{ icon('save', 'w-4 h-4') }} {{ tr3('Save profile', 'Enregistrer le profil', 'حفظ الملف') }}</button></div>
      </form>
      @if($p)
      <div class="flex flex-wrap gap-2 border-t border-slate-200 dark:border-white/10 pt-4">
        <form method="post" action="{{ $act }}">{!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $i }}"><input type="hidden" name="do" value="test"><button class="btn-ghost" type="submit">{{ tr3('Test connection', 'Tester la connexion', 'اختبار الاتصال') }}</button></form>
        <form method="post" action="{{ $act }}">{!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $i }}"><input type="hidden" name="do" value="prepare"><button class="btn-ghost" type="submit">{{ tr3('Prepare tables', 'Préparer les tables', 'تجهيز الجداول') }}</button></form>
        <a class="btn-ghost" href="{{ admin_url('database/') }}?compare={{ $i }}">{{ tr3('Compare row counts', 'Comparer les lignes', 'مقارنة عدد الصفوف') }}</a>
      </div>
      @if(!empty($p['last_test']))<p class="text-xs text-slate-600 dark:text-slate-400">{{ tr3('Last test', 'Dernier test', 'آخر اختبار') }}: {{ $p['last_test'] }} · {{ !empty($p['last_ok']) ? tr3('worked', 'réussi', 'نجح') : tr3('failed', 'échoué', 'فشل') }}@if(!empty($p['last_sync'])) · {{ tr3('Last copy', 'Dernière copie', 'آخر نسخ') }}: {{ $p['last_sync'] }} ({{ $p['last_sync_dir'] === 'pull' ? tr3('remote to local', 'distant vers local', 'من البعيد إلى المحلي') : tr3('local to remote', 'local vers distant', 'من المحلي إلى البعيد') }})@endif</p>@endif
      <form method="post" action="{{ $act }}" class="grid gap-3 border-t border-slate-200 dark:border-white/10 pt-4 sm:grid-cols-2" data-confirm="{{ tr3('Run this action on this database? It is recorded in the audit log.', 'Lancer cette action sur cette base ? Elle est consignée dans le journal d’audit.', 'تنفيذ هذا الإجراء على هذه القاعدة؟ يُسجَّل في سجل التدقيق.') }}">
        {!! csrf_field() !!}<input type="hidden" name="slot" value="{{ $i }}">
        <div class="sm:col-span-2"><label class="block text-sm mb-1" for="note-{{ $i }}">{{ tr3('Reason (10 characters or more, kept in the audit log)', 'Motif (10 caractères ou plus, conservé dans le journal d’audit)', 'السبب (10 أحرف أو أكثر، يُحفظ في سجل التدقيق)') }}</label><input id="note-{{ $i }}" class="field" name="note" minlength="10" maxlength="400" required></div>
        <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" name="confirm" value="1"> {{ tr3('I understand: copying remote to local replaces local data, and switching to a database that is not a copy is allowed.', 'Je comprends : copier du distant vers le local remplace les données locales, et basculer vers une base qui n’est pas une copie est autorisé.', 'أفهم: النسخ من البعيد إلى المحلي يستبدل البيانات المحلية، والتبديل إلى قاعدة ليست نسخة مسموح.') }}</label>
        <div class="sm:col-span-2 flex flex-wrap gap-2">
          <button class="btn-ghost" type="submit" name="do" value="sync_push">{{ tr3('Copy local to this database', 'Copier le local vers cette base', 'نسخ المحلي إلى هذه القاعدة') }}</button>
          <button class="btn-ghost" type="submit" name="do" value="sync_pull">{{ tr3('Copy this database to local', 'Copier cette base vers le local', 'نسخ هذه القاعدة إلى المحلي') }}</button>
          @if($v['active'] !== $i)<button class="btn-peak" type="submit" name="do" value="use">{{ tr3('Use this database', 'Utiliser cette base', 'استخدام هذه القاعدة') }}</button>
          <button class="btn-ghost" type="submit" name="do" value="delete">{{ icon('trash-2', 'w-4 h-4') }} {{ tr3('Remove profile', 'Supprimer le profil', 'حذف الملف') }}</button>@endif
        </div>
      </form>
      @endif
    </div>
  </details>
@endforeach
</div>
