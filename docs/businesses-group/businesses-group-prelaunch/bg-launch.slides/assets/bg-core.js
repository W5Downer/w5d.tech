/* Businesses.group — shared runtime: language, data provider, background motion. */
(function(){
  var CFG = window.BG_CONFIG, I18N = window.BG_I18N, SUPPORTED = ['en','fr','ar'], KEY = 'bg.lang';
  var BG = window.BG = {};
  BG.reducedMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Language: stored choice > browser language > English ---------- */
  function detect(){
    // ?lang=xx in the URL (for sharing/testing) > owner preview override > stored choice > browser > English
    try{ var q = new URLSearchParams(location.search).get('lang'); if(SUPPORTED.indexOf(q) > -1) return q; }catch(e){}
    if(SUPPORTED.indexOf(CFG.previewLang) > -1) return CFG.previewLang;
    try{ var s = localStorage.getItem(KEY); if(SUPPORTED.indexOf(s) > -1) return s; }catch(e){}
    var list = (navigator.languages && navigator.languages.length) ? navigator.languages : [navigator.language || 'en'];
    for(var i=0;i<list.length;i++){ var c = String(list[i]).slice(0,2).toLowerCase(); if(SUPPORTED.indexOf(c) > -1) return c; }
    return 'en';
  }
  BG.lang = detect();
  BG.t = function(key, lang){ var e = I18N[key]; if(!e) return key; return e[lang || BG.lang] || e.en; };
  BG.pick = function(obj){ return obj ? (obj[BG.lang] || obj.en) : ''; };
  BG.fmt = function(n){ return new Intl.NumberFormat(BG.lang === 'ar' ? 'ar' : BG.lang, {maximumFractionDigits:0}).format(n); };

  /* RTL: mirror every slide object horizontally (runtime only; authored LTR coordinates are kept in memory) */
  var ltrLeft = new WeakMap();
  function mirrorLayout(rtl){
    var box = document.querySelector('.slide-container'); if(!box) return;
    var W = box.offsetWidth || 1920;
    Array.prototype.forEach.call(box.children, function(el){
      if(!el.hasAttribute('data-object')) return;
      if(!ltrLeft.has(el)) ltrLeft.set(el, el.style.left);
      var orig = ltrLeft.get(el);
      if(!rtl){ el.style.left = orig; return; }
      var l = parseFloat(orig) || 0, w = el.offsetWidth;
      el.style.left = Math.max(0, Math.round(W - l - w)) + 'px';
    });
  }
  BG.applyLang = function(){
    var h = document.documentElement;
    h.lang = BG.lang; h.dir = BG.lang === 'ar' ? 'rtl' : 'ltr';
    mirrorLayout(BG.lang === 'ar');
    document.querySelectorAll('[data-i18n]').forEach(function(el){ el.textContent = BG.t(el.getAttribute('data-i18n')); });
    document.querySelectorAll('[data-i18n-ph]').forEach(function(el){ el.placeholder = BG.t(el.getAttribute('data-i18n-ph')); });
    document.querySelectorAll('[data-i18n-aria]').forEach(function(el){ el.setAttribute('aria-label', BG.t(el.getAttribute('data-i18n-aria'))); });
    document.querySelectorAll('.lang-switch button').forEach(function(b){ b.setAttribute('aria-pressed', b.dataset.lang === BG.lang ? 'true' : 'false'); });
    document.dispatchEvent(new CustomEvent('bg:lang', {detail:BG.lang}));
  };
  BG.setLang = function(l){
    if(SUPPORTED.indexOf(l) < 0) return;
    BG.lang = l; try{ localStorage.setItem(KEY, l); }catch(e){}
    BG.applyLang();
  };
  // keep every open slide/tab in sync
  window.addEventListener('storage', function(e){ if(e.key === KEY && e.newValue && e.newValue !== BG.lang){ BG.lang = e.newValue; BG.applyLang(); } });

  /* ---------- Data provider (static now, W5D OS API later) ---------- */
  function computeStatus(list, validated){
    var activeSet = false;
    return list.slice().sort(function(a,b){return a.order-b.order;}).map(function(m){
      var v = Math.max(0, Number(validated) || 0);
      var progress = Math.min(v / m.target * 100, 100);
      var status = 'GOAL';
      if(v >= m.target) status = 'VALIDATED';
      else if(v > 0 && !activeSet){ status = 'IN_PROGRESS'; activeSet = true; }
      return Object.assign({}, m, {validatedSubscriptions: Math.min(v, m.target), progress: progress, status: status});
    });
  }
  /* ---------- W5D OS request helper: base URL, timeout, CSRF, lang ---------- */
  var API = CFG.api || {};
  BG.url = function(path){
    if(!path) return '';
    if(/^https?:\/\//i.test(path)) return path;
    return (API.baseUrl || '').replace(/\/$/, '') + path;
  };
  BG.csrf = function(){
    var m = document.querySelector('meta[name="' + (API.csrfMeta || 'csrf-token') + '"]');
    return m && m.content ? m.content : '';
  };
  BG.request = function(path, opts){
    opts = opts || {};
    var headers = Object.assign({'Accept':'application/json'}, opts.headers || {});
    var method = (opts.method || 'GET').toUpperCase();
    if(method !== 'GET'){ var t = BG.csrf(); if(t) headers[API.csrfHeader || 'X-CSRF-Token'] = t; }
    var ctl = window.AbortController ? new AbortController() : null;
    var timer = ctl ? setTimeout(function(){ ctl.abort(); }, API.timeoutMs || 8000) : null;
    var u = BG.url(path); if(method === 'GET') u += (u.indexOf('?') > -1 ? '&' : '?') + 'lang=' + BG.lang;
    var clear = function(){ if(timer) clearTimeout(timer); };
    return fetch(u, {method: method, headers: headers, body: opts.body, credentials: API.credentials || 'same-origin',
        signal: ctl ? ctl.signal : undefined})
      .then(function(r){ clear(); return r; }, function(e){ clear(); throw e; });
  };

  var providers = {
    static: function(){
      return Promise.resolve({validated: CFG.validatedSubscriptions, campaign: CFG.campaign, source: 'static'});
    },
    // Public aggregates only — see bg-config.js data.endpoint for the contract.
    api: function(){
      return BG.request(CFG.data.endpoint)
        .then(function(r){ if(!r.ok) throw new Error(r.status); return r.json(); })
        .then(function(j){
          var n = Number(j.validatedSubscriptions);
          if(!isFinite(n) || n < 0) throw new Error('bad payload');
          if(j.launch && j.launch.date && !isNaN(Date.parse(j.launch.date))){
            CFG.launch.date = j.launch.date; CFG.launch.approved = j.launch.approved === true;
          }
          return {validated: Math.floor(n),
            campaign: Object.assign({}, CFG.campaign, {allocated: Math.max(0, Number(j.campaign && j.campaign.allocated) || 0),
              allocationsVerified: !!(j.campaign && j.campaign.verified === true)}), source:'api'};
        });
    }
  };
  BG.data = function(){
    var p = (CFG.data.provider === 'api' && CFG.data.endpoint) ? providers.api().catch(providers.static) : providers.static();
    return p.then(function(d){ d.milestones = computeStatus(CFG.milestones, d.validated); return d; });
  };

  /* ---------- Count-up ---------- */
  BG.countUp = function(el, to, ms){
    if(BG.reducedMotion || !to){ el.textContent = BG.fmt(to); return; }
    var t0 = null; ms = ms || 1400;
    function step(t){ if(!t0) t0 = t; var k = Math.min((t - t0) / ms, 1); k = 1 - Math.pow(1 - k, 3);
      el.textContent = BG.fmt(Math.round(to * k)); if(k < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  };

  /* ---------- Network background (lightweight, pauses when hidden) ---------- */
  BG.network = function(canvas){
    if(!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d'), W = canvas.width, H = canvas.height, N = 44, nodes = [], last = 0, raf;
    var seed = 7; function rnd(){ seed = (seed * 9301 + 49297) % 233280; return seed / 233280; }
    for(var i=0;i<N;i++) nodes.push({x:rnd()*W, y:rnd()*H, vx:(rnd()-.5)*.18, vy:(rnd()-.5)*.18, r:rnd()<.18?4:2.2, c:rnd()<.22});
    function draw(){
      ctx.clearRect(0,0,W,H);
      for(var i=0;i<N;i++){ for(var j=i+1;j<N;j++){
        var a=nodes[i], b=nodes[j], dx=a.x-b.x, dy=a.y-b.y, d=Math.sqrt(dx*dx+dy*dy);
        if(d<260){ ctx.strokeStyle = 'rgba(139,92,246,' + (0.22*(1-d/260)).toFixed(3) + ')'; ctx.lineWidth=1;
          ctx.beginPath(); ctx.moveTo(a.x,a.y); ctx.lineTo(b.x,b.y); ctx.stroke(); } } }
      nodes.forEach(function(n){ ctx.fillStyle = n.c ? 'rgba(34,211,238,.9)' : 'rgba(242,246,255,.35)';
        ctx.beginPath(); ctx.arc(n.x,n.y,n.r,0,Math.PI*2); ctx.fill(); });
    }
    function tick(t){
      raf = requestAnimationFrame(tick);
      if(t - last < 33) return; last = t;   // ~30 fps cap
      nodes.forEach(function(n){ n.x+=n.vx; n.y+=n.vy; if(n.x<0||n.x>W) n.vx*=-1; if(n.y<0||n.y>H) n.vy*=-1; });
      draw();
    }
    draw();
    if(BG.reducedMotion) return;
    raf = requestAnimationFrame(tick);
    document.addEventListener('visibilitychange', function(){
      if(document.hidden) cancelAnimationFrame(raf); else raf = requestAnimationFrame(tick);
    });
  };

  /* ---------- Boot ---------- */
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.lang-switch button').forEach(function(b){
      b.addEventListener('click', function(){ BG.setLang(b.dataset.lang); });
    });
    BG.network(document.getElementById('bg-net'));
    BG.applyLang();
  });
})();
