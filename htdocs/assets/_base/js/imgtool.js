/* imgtool.js — owner image library: upload queue (loops over ALL chosen files in small batches, with a progress window),
 * per-picture "Replace" buttons, and the space tools. First-party, CSP-safe, needs swal.js for the dialogs.
 * The server accepts at most max_file_uploads files and post_max_size bytes per request; the queue cuts the list to fit
 * (data-max-files / data-max-post / data-max-file on the form) and sends one batch after the other, so nothing has to be remembered. */
(function () {
  'use strict';
  var doc = document, $ = function (s, r) { return (r || doc).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || doc).querySelectorAll(s)); };
  var S = window.W5Swal; if (!S) return;
  var lang = (doc.documentElement.lang || 'en').slice(0, 2);
  var T = {
    en: { files: 'files', sel: 'selected', ready: 'Ready to send', send: 'Sending', batch: 'Batch', of: 'of', left: 'left', done: 'Finished', saved: 'saved', replaced: 'replaced', skipped: 'skipped', failed: 'Not sent', retry: 'Try the rest again', none: 'Choose at least one picture first.', toBig: 'Larger than the server allows for one file:', replace: 'replace', add: 'add to library', social: 'refused (social picture)', nomatch: 'no site picture with this name', zip: 'ZIP: every picture inside is handled', conn: 'The connection broke. Check the network and press “Try the rest again”.', session: 'Your session ended. Sign in again, then choose the files again.', csrf: 'The page is out of date. Reload it and try again.', cleared: 'List cleared.', again: 'Try again', stop: 'Stop after this batch', result: 'Result', run: 'Run this clean-up now?', preview: 'Check', freed: 'space freed', nothing: 'Nothing to clean here.', replacing: 'Replace picture', pick: 'Choose the new picture', working: 'Working…', mode: 'Only the file name decides which picture is replaced.', dupGroups: 'Duplicate groups', apply: 'Remove them', cancel: 'Leave them', total: 'total' },
    fr: { files: 'fichiers', sel: 'sélectionnés', ready: 'Prêt à envoyer', send: 'Envoi', batch: 'Lot', of: 'sur', left: 'restants', done: 'Terminé', saved: 'enregistrées', replaced: 'remplacées', skipped: 'ignorées', failed: 'Non envoyés', retry: 'Réessayer le reste', none: 'Choisissez d’abord au moins une image.', toBig: 'Plus grand que ce que le serveur autorise pour un fichier :', replace: 'remplacer', add: 'ajouter à la bibliothèque', social: 'refusée (image sociale)', nomatch: 'aucune image du site de ce nom', zip: 'ZIP : chaque image à l’intérieur est traitée', conn: 'La connexion a été coupée. Vérifiez le réseau puis appuyez sur « Réessayer le reste ».', session: 'Votre session est terminée. Reconnectez-vous, puis choisissez de nouveau les fichiers.', csrf: 'La page est périmée. Rechargez-la et réessayez.', cleared: 'Liste vidée.', again: 'Réessayer', stop: 'Arrêter après ce lot', result: 'Résultat', run: 'Lancer ce nettoyage maintenant ?', preview: 'Vérifier', freed: 'espace libéré', nothing: 'Rien à nettoyer ici.', replacing: 'Remplacer l’image', pick: 'Choisissez la nouvelle image', working: 'Traitement…', mode: 'Seul le nom du fichier décide quelle image est remplacée.', dupGroups: 'Groupes de doublons', apply: 'Les supprimer', cancel: 'Les laisser', total: 'au total' },
    ar: { files: 'ملفات', sel: 'محددة', ready: 'جاهز للإرسال', send: 'جارٍ الإرسال', batch: 'الدفعة', of: 'من', left: 'متبقية', done: 'اكتمل', saved: 'محفوظة', replaced: 'مستبدلة', skipped: 'متجاهلة', failed: 'لم تُرسل', retry: 'أعد محاولة الباقي', none: 'اختر صورة واحدة على الأقل أولا.', toBig: 'أكبر مما يسمح به الخادم للملف الواحد:', replace: 'استبدال', add: 'إضافة إلى المكتبة', social: 'مرفوضة (صورة اجتماعية)', nomatch: 'لا توجد صورة بهذا الاسم في الموقع', zip: 'ZIP: تُعالج كل صورة بداخله', conn: 'انقطع الاتصال. تحقق من الشبكة ثم اضغط «أعد محاولة الباقي».', session: 'انتهت جلستك. سجّل الدخول من جديد ثم اختر الملفات مرة أخرى.', csrf: 'الصفحة قديمة. أعد تحميلها وحاول مرة أخرى.', cleared: 'تم مسح القائمة.', again: 'حاول مرة أخرى', stop: 'إيقاف بعد هذه الدفعة', result: 'النتيجة', run: 'تشغيل هذا التنظيف الآن؟', preview: 'فحص', freed: 'مساحة محررة', nothing: 'لا شيء للتنظيف هنا.', replacing: 'استبدال الصورة', pick: 'اختر الصورة الجديدة', working: 'جارٍ العمل…', mode: 'اسم الملف وحده يحدد أي صورة تُستبدل.', dupGroups: 'مجموعات المكررات', apply: 'احذفها', cancel: 'اتركها', total: 'المجموع' }
  }[lang] || null;
  T = T || {}; var X = function (k) { return T[k] || ''; };
  var mbTxt = function (b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; };
  var el = function (t, c, x) { var e = doc.createElement(t); if (c) e.className = c; if (x != null) e.textContent = x; return e; };

  /* ---------- the disk meter (updated after every batch / tool) ---------- */
  function paintDisk(d) {
    if (!d) return; var box = $('[data-disk]'); if (!box) return;
    var bar = $('[data-disk-bar]', box), tx = $('[data-disk-text]', box), pb = $('.disk-bar', box);
    if (bar) bar.style.width = d.pct + '%'; if (pb) pb.setAttribute('aria-valuenow', String(d.pct));
    if (tx) tx.textContent = mbTxt(d.total) + ' / ' + mbTxt(d.quota) + ' · ' + d.pct + '% · ' + mbTxt(d.free);
    box.setAttribute('data-state', d.state);
  }

  /* ---------- upload queue ---------- */
  var form = $('[data-img-form]'); if (!form) { wireTools(); return; }
  var input = $('[data-drop-input]', form), box = $('[data-queue-box]', form), list = $('[data-queue-list]', form), title = $('[data-queue-title]', form);
  var maxFiles = Math.max(1, parseInt(form.getAttribute('data-max-files'), 10) || 20), maxPost = parseInt(form.getAttribute('data-max-post'), 10) || 8388608, maxFile = parseInt(form.getAttribute('data-max-file'), 10) || 2097152;
  var queue = [];   /* {file, state: wait|sending|ok|replaced|skipped|error, note, act, to} */
  var cleanBytes = Math.floor(maxPost * 0.85) - 65536;  /* leave room for the form fields and multipart framing */

  function addFiles(fs) {
    Array.prototype.forEach.call(fs, function (f) {
      if (queue.some(function (q) { return q.file.name === f.name && q.file.size === f.size && q.file.lastModified === f.lastModified; })) return;
      var q = { file: f, state: 'wait', note: '', act: '' };
      if (f.size > maxFile && !/\.zip$/i.test(f.name)) { q.state = 'error'; q.note = X('toBig') + ' ' + mbTxt(maxFile); }
      queue.push(q);
    });
    if (input) { try { input.value = ''; } catch (e) {} }
    render(); classify();
  }
  function classify() {
    var names = queue.filter(function (q) { return q.state === 'wait' && !q.act; }).slice(0, 400);
    if (!names.length) return;
    var fd = new FormData(); fd.append('_csrf', $('[name=_csrf]', form).value);
    names.forEach(function (q) { fd.append('names[]', q.file.name); });
    fetch(form.getAttribute('data-match'), { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch', Accept: 'application/json' } })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (j) { if (!j || !j.items) return; j.items.forEach(function (it, i) { if (names[i]) { names[i].act = it.act; names[i].to = it.to || ''; } }); render(); })
      .catch(function () {});
  }
  function actText(q) {
    var mode = ($('[name=mode]', form) || {}).value || 'auto';
    if (q.act === 'zip') return X('zip');
    if (q.act === 'social') return X('social');
    if (q.act === 'replace' && mode !== 'library') return '→ ' + X('replace') + ' ' + q.to;
    if (mode === 'replace') return X('nomatch');
    if (q.act === 'replace' || q.act === 'new') return '→ ' + X('add');
    return '';
  }
  function render() {
    if (!box) return;
    box.hidden = !queue.length;
    var wait = queue.filter(function (q) { return q.state === 'wait'; }).length, bytes = 0; queue.forEach(function (q) { bytes += q.file.size; });
    title.textContent = queue.length + ' ' + X('files') + ' · ' + mbTxt(bytes) + (wait !== queue.length ? ' · ' + wait + ' ' + X('left') : '');
    list.textContent = '';
    queue.slice(0, 200).forEach(function (q, i) {
      var li = el('li', 'img-q is-' + q.state), n = el('span', 'img-q-n', q.file.name), s = el('span', 'img-q-s', (q.note || (q.state === 'wait' ? actText(q) : '')) + ' · ' + mbTxt(q.file.size));
      var rm = el('button', 'img-q-x', '×'); rm.type = 'button'; rm.setAttribute('aria-label', q.file.name + ' ×');
      rm.addEventListener('click', function () { queue.splice(i, 1); render(); });
      li.appendChild(n); li.appendChild(s); if (q.state === 'wait' || q.state === 'error') li.appendChild(rm); list.appendChild(li);
    });
    if (queue.length > 200) list.appendChild(el('li', 'img-q', '… +' + (queue.length - 200)));
  }
  if (input) input.addEventListener('change', function () { addFiles(input.files || []); }, true);
  var zone = $('[data-dropzone]', form);
  if (zone) zone.addEventListener('drop', function (e) { var dt = e.dataTransfer; if (dt && dt.files && dt.files.length) { e.stopImmediatePropagation(); e.preventDefault(); zone.classList.remove('is-over'); addFiles(dt.files); } }, true);
  var clr = $('[data-queue-clear]', form); if (clr) clr.addEventListener('click', function () { queue = []; render(); S.toast('info', X('cleared')); });
  var mode = $('[name=mode]', form); if (mode) mode.addEventListener('change', render);
  /* the drop zone's own file counter is replaced by the list */
  var dl = $('[data-drop-list]', form); if (dl) new MutationObserver(function () { if (dl.textContent) dl.textContent = ''; }).observe(dl, { childList: true });

  /* cut the waiting files into batches: at most maxFiles per request and cleanBytes of file data */
  function nextBatch() {
    var b = [], bytes = 0;
    for (var i = 0; i < queue.length; i++) {
      var q = queue[i]; if (q.state !== 'wait') continue;
      if (b.length >= maxFiles) break;
      if (b.length && bytes + q.file.size > cleanBytes) break;
      b.push(q); bytes += q.file.size;
    }
    return b;
  }
  var running = false, stopFlag = false;
  function run() {
    if (running) return;
    var total = queue.filter(function (q) { return q.state === 'wait'; }).length;
    if (!total) { S.toast('warn', X('none')); return; }
    running = true; stopFlag = false;
    var doneN = 0, tally = { ok: 0, replaced: 0, skipped: 0, error: 0 }, batchNo = 0, saved = 0, fatal = '';
    var pr = S.progress({ title: X('send'), text: X('mode') });
    var abort = null;
    function pct() { return total ? Math.round(doneN * 100 / total) : 100; }
    function step() {
      var b = nextBatch();
      if (!b.length || stopFlag || fatal) return finish();
      batchNo++;
      var batches = batchNo + Math.ceil(queue.filter(function (q) { return q.state === 'wait'; }).length / maxFiles) - 1;
      b.forEach(function (q) { q.state = 'sending'; });
      pr.set(pct(), X('batch') + ' ' + batchNo + ' ' + X('of') + ' ' + batches + ' · ' + doneN + '/' + total + ' · ' + (total - doneN) + ' ' + X('left'));
      var fd = new FormData();
      $$('input[name],select[name]', form).forEach(function (f) { if (f.type !== 'file' && f.name !== 'files[]') fd.append(f.name, f.value); });
      b.forEach(function (q) { fd.append('files[]', q.file, q.file.name); });
      var xhr = new XMLHttpRequest(); abort = xhr;
      xhr.open('POST', form.getAttribute('data-queue')); xhr.setRequestHeader('Accept', 'application/json'); xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.upload.addEventListener('progress', function (e) { if (e.lengthComputable) pr.set(Math.min(99, Math.round((doneN + b.length * (e.loaded / e.total) * 0.5) * 100 / total)), X('batch') + ' ' + batchNo + ' ' + X('of') + ' ' + batches + ' · ' + Math.round(e.loaded * 100 / e.total) + '% · ' + doneN + '/' + total); });
      xhr.addEventListener('load', function () {
        var j = null; try { j = JSON.parse(xhr.responseText); } catch (e) {}
        if (!j || !j.ok) {
          b.forEach(function (q) { q.state = 'wait'; });
          if (xhr.status === 401) fatal = X('session'); else if (xhr.status === 419) fatal = X('csrf');
          else if (xhr.status === 413 && b.length > 1) { cleanBytes = Math.max(65536, Math.floor(cleanBytes / 2)); maxFiles = Math.max(1, Math.floor(b.length / 2)); batchNo--; return step(); }
          else { b.forEach(function (q) { q.state = 'error'; q.note = (j && j.error) || ('HTTP ' + xhr.status); tally.error++; doneN++; }); }
          return step();
        }
        var by = {}; (j.made || []).forEach(function (m) { by[m.name] = m; }); var sk = {}; (j.skipped || []).forEach(function (m) { sk[m.name] = m; });
        b.forEach(function (q) {
          var m = by[q.file.name], k = sk[q.file.name];
          if (/\.zip$/i.test(q.file.name)) { q.state = 'ok'; q.note = (j.made || []).length + ' ' + X('saved'); tally.ok += (j.made || []).filter(function (x) { return x.kind === 'new'; }).length; tally.replaced += (j.made || []).filter(function (x) { return x.kind === 'replaced'; }).length; tally.skipped += (j.skipped || []).length; }
          else if (m) { q.state = m.kind === 'replaced' ? 'replaced' : 'ok'; q.note = (m.kind === 'replaced' ? X('replaced') + ' ' + m.file + (m.n > 1 ? ' (+' + (m.n - 1) + ')' : '') : '→ ' + m.file) + ' · ' + m.from_kb + ' → ' + m.to_kb + ' KB'; tally[m.kind === 'replaced' ? 'replaced' : 'ok']++; }
          else if (k) { q.state = 'skipped'; q.note = k.error; tally.skipped++; }
          else { q.state = 'skipped'; q.note = '?'; tally.skipped++; }
          doneN++;
        });
        paintDisk(j.disk); render(); pr.set(pct(), doneN + '/' + total);
        setTimeout(step, 30);
      });
      xhr.addEventListener('error', function () { b.forEach(function (q) { q.state = 'wait'; }); fatal = X('conn'); step(); });
      xhr.addEventListener('timeout', function () { b.forEach(function (q) { q.state = 'wait'; }); fatal = X('conn'); step(); });
      xhr.timeout = 180000; xhr.send(fd);
    }
    function finish() {
      running = false; render();
      var left = queue.filter(function (q) { return q.state === 'wait'; }).length;
      var ul = el('ul', 'w5-result');
      queue.filter(function (q) { return q.state === 'skipped' || q.state === 'error'; }).slice(0, 40).forEach(function (q) { var li = el('li', 'img-q is-' + q.state); li.appendChild(el('span', 'img-q-n', q.file.name)); li.appendChild(el('span', 'img-q-s', q.note)); ul.appendChild(li); });
      var line = tally.ok + ' ' + X('saved') + ' · ' + tally.replaced + ' ' + X('replaced') + ' · ' + (tally.skipped + tally.error) + ' ' + X('skipped') + (left ? ' · ' + left + ' ' + X('left') : '');
      var kind = fatal || left ? 'warn' : (tally.ok + tally.replaced ? (tally.skipped + tally.error ? 'warn' : 'ok') : 'error');
      pr.set(100, ''); var p = pr.done(kind, fatal ? X('failed') : X('done'), fatal ? fatal + ' ' + line : line, { node: ul.children.length ? ul : null });
      p.then(function () {
        queue = queue.filter(function (q) { return q.state === 'wait' || q.state === 'error' || q.state === 'skipped'; });
        if (!left && !queue.length && (tally.ok + tally.replaced)) { location.href = location.pathname + '?g=' + (tally.replaced && !tally.ok ? 'cards' : 'library'); return; }
        render();
      });
    }
    step();
  }
  form.addEventListener('submit', function (e) {
    if (!window.XMLHttpRequest || !window.FormData) return;     /* very old browser: the classic form posts as before */
    e.preventDefault();
    if (!queue.length) { S.toast('warn', X('none')); return; }
    run();
  });

  /* ---------- per-picture Replace ---------- */
  var rin = $('[data-replace-input]');
  $$('[data-replace]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!rin) return;
      rin.onchange = function () {
        var f = rin.files && rin.files[0]; if (!f) return;
        var ext = (f.name.match(/\.[a-z0-9]+$/i) || ['.png'])[0].toLowerCase();
        var renamed; try { renamed = new File([f], b.getAttribute('data-replace') + ext, { type: f.type, lastModified: f.lastModified }); } catch (e) { return; }
        rin.value = ''; queue = []; var sel = $('[name=mode]', form); if (sel) sel.value = 'replace';
        addFiles([renamed]); S.confirm({ title: X('replacing') + ' ' + b.getAttribute('data-label'), text: f.name + ' → ' + b.getAttribute('data-label') + ' · ' + mbTxt(f.size) }).then(function (y) { if (y) run(); else { queue = []; render(); } });
      };
      rin.click();
    });
  });
  wireTools();

  /* ---------- space tools ---------- */
  function wireTools() {
    var sec = $('[data-tools]'); if (!sec) return;
    $$('[data-tool]', sec).forEach(function (b) {
      b.addEventListener('click', function () {
        var tool = b.getAttribute('data-tool'), wrap = b.closest('div'), grp = $('[data-tool-group]', wrap), preview = b.getAttribute('data-preview') === '1';
        function call(apply) {
          var fd = new FormData(); fd.append('_csrf', sec.getAttribute('data-csrf')); fd.append('tool', tool); fd.append('apply', apply ? '1' : '0'); if (grp) fd.append('group', grp.value);
          b.disabled = true;
          return fetch(sec.getAttribute('data-url'), { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch', Accept: 'application/json' } })
            .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'HTTP ' + r.status }; }); })
            .then(function (j) { b.disabled = false; return j; }, function () { b.disabled = false; return { ok: false, error: X('conn') }; });
        }
        function show(j, applied) {
          if (!j.ok) { S.alert({ kind: 'error', title: X('failed'), text: j.error || '?' }); return; }
          paintDisk(j.disk);
          if (!j.n && !j.freed) { S.toast('info', X('nothing')); return; }
          S.toast(applied ? 'ok' : 'info', j.message);
        }
        if (preview) {
          call(false).then(function (j) {
            if (!j.ok) return show(j, false);
            if (!j.n) { paintDisk(j.disk); return S.toast('info', X('nothing')); }
            var ul = el('ul', 'w5-result'); (j.sample || []).forEach(function (s) { ul.appendChild(el('li', 'img-q', Array.isArray(s) ? s.join(' = ') : String(s))); });
            S.confirm({ title: j.n + ' ' + j.label, text: X('freed') + ': ' + j.freed_h, node: ul, danger: true, ok: X('apply'), cancel: X('cancel') }).then(function (y) { if (y) call(true).then(function (k) { show(k, true); }); });
          });
        } else {
          S.confirm({ text: b.getAttribute('data-ask') || X('run') }).then(function (y) { if (y) call(true).then(function (k) { show(k, true); }); });
        }
      });
    });
  }
})();
