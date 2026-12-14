/* Businesses.group — countdown + interest form (shared by hero and final slide). */
(function(){
  var BG = window.BG, CFG = window.BG_CONFIG;

  /* ---------------- Countdown ---------------- */
  BG.initCountdown = function(root){
    if(!root) return;
    var target = Date.parse(CFG.launch.date);          // offset in ISO string => timezone-safe
    var els = {d:root.querySelector('[data-cd="d"]'), h:root.querySelector('[data-cd="h"]'),
               m:root.querySelector('[data-cd="m"]'), s:root.querySelector('[data-cd="s"]')};
    var note = root.querySelector('[data-cd-note]'), date = root.querySelector('[data-cd-date]');
    var live = root.querySelector('[data-cd-live]'), prev = {}, timer;
    function pad(n){ return n < 10 ? '0' + n : String(n); }
    function labels(){
      if(note){ note.textContent = BG.t(CFG.launch.approved ? 'cd.official' : 'cd.placeholder');
        note.classList.toggle('is-placeholder', !CFG.launch.approved); }
      if(date && !isNaN(target)){
        date.textContent = new Intl.DateTimeFormat(BG.lang === 'ar' ? 'ar' : BG.lang,
          {dateStyle:'long', timeStyle:'short', timeZone:'UTC'}).format(new Date(target)) + ' UTC';
      }
    }
    function set(k, v){
      if(prev[k] === v) return; prev[k] = v;
      els[k].textContent = v;
      if(!BG.reducedMotion){ els[k].classList.remove('tick'); void els[k].offsetWidth; els[k].classList.add('tick'); }
    }
    function update(){
      var diff = Math.max(0, (isNaN(target) ? 0 : target) - Date.now());   // never negative
      var s = Math.floor(diff / 1000);
      set('d', String(Math.floor(s / 86400))); set('h', pad(Math.floor(s % 86400 / 3600)));
      set('m', pad(Math.floor(s % 3600 / 60))); set('s', pad(s % 60));
      if(diff === 0){ clearInterval(timer); root.classList.add('is-done'); if(live) live.textContent = BG.t('cd.done'); }
    }
    labels(); update();
    timer = setInterval(update, 1000);
    document.addEventListener('bg:lang', labels);
  };

  /* ---------------- Interest form ---------------- */
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  BG.initForm = function(form){
    if(!form) return;
    var input = form.querySelector('input[type="email"]'), btn = form.querySelector('button[type="submit"]'),
        status = form.querySelector('[data-status]'), hp = form.querySelector('input[name="company_website"]'),
        opened = Date.now(), lastSent = 0, busy = false, lastKey = null;
    function show(key, kind, extraKey){
      lastKey = [key, kind, extraKey];
      status.className = 'form-status ' + (kind || '');
      status.textContent = BG.t(key) + (extraKey ? ' ' + BG.t(extraKey) : '');
      input.setAttribute('aria-invalid', kind === 'error' ? 'true' : 'false');
    }
    document.addEventListener('bg:lang', function(){ if(lastKey) show(lastKey[0], lastKey[1], lastKey[2]);
      btn.querySelector('span').textContent = BG.t(busy ? 'form.loading' : 'form.btn'); });
    input.addEventListener('input', function(){ if(status.classList.contains('error')){ status.textContent=''; status.className='form-status'; lastKey=null; input.setAttribute('aria-invalid','false'); } });
    form.addEventListener('submit', function(e){
      e.preventDefault();
      if(busy) return;
      var v = input.value.trim();
      if(!v) return show('form.err.empty', 'error');
      if(v.length > 254 || !EMAIL.test(v)) return show('form.err.invalid', 'error');
      if(Date.now() - lastSent < CFG.form.cooldownSeconds * 1000) return show('form.err.wait', 'error');
      // Bots: filled honeypot or instant submit -> pretend success, send nothing.
      var bot = (hp && hp.value) || (Date.now() - opened < CFG.form.minSecondsBeforeSubmit * 1000);
      busy = true; btn.disabled = true; form.classList.add('is-loading');
      btn.querySelector('span').textContent = BG.t('form.loading');
      // result: true | 'demo' | 'invalid' | 'wait' | false
      var done = function(res){
        busy = false; btn.disabled = false; form.classList.remove('is-loading');
        btn.querySelector('span').textContent = BG.t('form.btn');
        if(res === true || res === 'demo'){ lastSent = Date.now(); input.value = ''; show('form.ok', 'ok', res === 'demo' ? 'form.demo' : null); }
        else if(res === 'invalid') show('form.err.invalid', 'error');
        else if(res === 'wait') show('form.err.wait', 'error');
        else show('form.err.server', 'error');
      };
      if(!CFG.form.endpoint){ setTimeout(function(){ done('demo'); }, 700); return; }
      if(bot){ setTimeout(function(){ done(true); }, 700); return; }
      // Server MUST re-validate, rate-limit and verify anti-abuse; this is only the client half.
      BG.request(CFG.form.endpoint, {method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({email:v, lang:BG.lang, source:'bg-prelaunch', elapsedMs: Date.now() - opened, consent:false})})
        .then(function(r){
          if(r.ok || r.status === 409) return done(true);      // 409 = already registered: same friendly reply
          if(r.status === 422) return done('invalid');
          if(r.status === 429) return done('wait');
          done(false);
        }).catch(function(){ done(false); });
    });
  };
})();
