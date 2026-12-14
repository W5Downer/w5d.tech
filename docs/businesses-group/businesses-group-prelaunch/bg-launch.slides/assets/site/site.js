/* Businesses.group — responsive page behaviour (carousel, charts, reveals, campaign grid). */
(function(){
  var BG = window.BG, CFG = window.BG_CONFIG, data = null, $ms = null, charts = {};
  var C = { violet:'#8B5CF6', indigo:'#6366F1', cyan:'#22D3EE', teal:'#06B6D4', pink:'#EC4899', grid:'rgba(148,163,184,.12)', text:'#CBD5E1', muted:'#94A3B8' };
  var SECTOR_COLORS = ['#8B5CF6','#6366F1','#06B6D4','#EC4899','#A78BFA','#22D3EE','#F472B6'];

  /* ---------- Scroll reveal (one-shot, cheap) ---------- */
  function initReveal(){
    var els = document.querySelectorAll('.reveal, .stagger');
    if(BG.reducedMotion || !('IntersectionObserver' in window)){ els.forEach(function(e){ e.classList.add('is-in'); }); return; }
    var io = new IntersectionObserver(function(entries){
      entries.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, {rootMargin:'0px 0px -8% 0px', threshold:.12});
    els.forEach(function(e){ io.observe(e); });
  }
  // Run a callback once when an element first becomes visible (charts, counters).
  function onVisible(el, fn){
    if(!el) return;
    if(BG.reducedMotion || !('IntersectionObserver' in window)) return fn();
    var io = new IntersectionObserver(function(en){ if(en[0].isIntersecting){ io.disconnect(); fn(); } }, {threshold:.25});
    io.observe(el);
  }

  /* ---------- Milestone cards ---------- */
  function netSvg(order, acc){
    var n = Math.min(3 + order, 12), pts = [], s = '';
    for(var i=0;i<n;i++){ var a = i / n * Math.PI * 2 + order, r = i === 0 ? 0 : (i % 2 ? 44 : 30);
      pts.push([75 + Math.cos(a) * r * 1.35, 55 + Math.sin(a) * r]); }
    for(var j=1;j<n;j++){ s += '<line x1="'+pts[0][0]+'" y1="'+pts[0][1]+'" x2="'+pts[j][0]+'" y2="'+pts[j][1]+'" stroke="'+acc+'" stroke-opacity=".5" stroke-width="1.5"/>';
      if(j > 1) s += '<line x1="'+pts[j-1][0]+'" y1="'+pts[j-1][1]+'" x2="'+pts[j][0]+'" y2="'+pts[j][1]+'" stroke="#F8FAFC" stroke-opacity=".18" stroke-width="1"/>'; }
    pts.forEach(function(p, k){ s += '<circle cx="'+p[0]+'" cy="'+p[1]+'" r="'+(k === 0 ? 7 : 4)+'" fill="'+(k === 0 ? acc : '#F8FAFC')+'" fill-opacity="'+(k === 0 ? 1 : .7)+'"/>'; });
    return '<svg class="h-16 w-24 shrink-0 sm:h-20 sm:w-28" viewBox="0 0 150 110" aria-hidden="true">' + s + '</svg>';
  }
  function card(m){
    var label = BG.t('m.milestone') + ' ' + m.order + ': ' + BG.pick(m.title) + ', ' + BG.t('status.' + m.status);
    return '<article class="lift relative flex h-full flex-col overflow-hidden rounded-3xl border ' + (m.campaign ? 'border-sky2-400/50' : 'border-slate-400/15') +
      ' bg-gradient-to-b from-ink-800 to-ink-900 p-6 sm:p-7" style="--acc:' + m.accent + '" aria-label="' + label + '">' +
      '<span class="absolute inset-x-0 top-0 h-1.5" style="background:' + m.accent + '"></span>' +
      '<div class="flex items-center justify-between gap-3">' +
        '<span class="text-xs uppercase tracking-widest text-slate-400 sm:text-sm">' + BG.t('m.milestone') + ' ' + BG.fmt(m.order) + ' / ' + BG.fmt(9) + '</span>' +
        '<span class="badge ' + m.status + ' inline-flex items-center gap-2 rounded-full border-2 border-brand-500 px-3 py-1 text-xs font-bold tracking-wider text-brand-300">' + BG.t('status.' + m.status) + '</span></div>' +
      '<div class="mt-5 flex items-end justify-between gap-3">' +
        '<div class="ms-target font-display text-6xl font-bold leading-none tabular-nums sm:text-7xl" style="color:' + m.accent + '" data-to="' + m.target + '">0</div>' + netSvg(m.order, m.accent) + '</div>' +
      '<h3 class="mt-6 font-display text-2xl font-bold leading-tight text-white sm:text-[1.7rem]">' + BG.pick(m.title) + '</h3>' +
      '<p class="mt-2 text-base leading-relaxed text-slate-400">' + BG.pick(m.objective) + '</p>' +
      '<div class="mt-auto pt-8"><div class="ms-bar h-2.5 overflow-hidden rounded-full bg-slate-400/15" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' + m.progress.toFixed(0) + '"><i data-w="' + m.progress + '"></i></div>' +
        '<div class="mt-3 flex justify-between gap-3 text-sm tabular-nums text-slate-400"><span>' + BG.fmt(m.validatedSubscriptions) + ' / ' + BG.fmt(m.target) + ' ' + BG.t('m.validated') + '</span>' +
        (m.campaign ? '<span class="rounded border border-dashed border-sky2-400 px-2 text-sky2-400">' + BG.t('m.campaign') + '</span>' : '<span>' + m.progress.toFixed(0) + '%</span>') + '</div></div>' +
    '</article>';
  }
  function animateCards(){
    document.querySelectorAll('#ms .owl-item.active .ms-target:not(.done), #ms:not(.owl-loaded) .ms-target:not(.done)').forEach(function(el){
      el.classList.add('done'); BG.countUp(el, +el.dataset.to, 1300); });
    document.querySelectorAll('#ms .ms-bar i').forEach(function(i){ i.style.width = Math.max(+i.dataset.w, 0) + '%'; });
  }
  function buildCarousel(){
    var el = document.getElementById('ms'), hasOwl = window.jQuery && jQuery.fn && jQuery.fn.owlCarousel;
    if($ms){ $ms.trigger('destroy.owl.carousel'); $ms.removeClass('owl-loaded owl-drag owl-rtl'); $ms.off(); }
    el.innerHTML = data.milestones.map(card).join('');
    if(!hasOwl){ animateCards(); return; }             // CDN failed: responsive CSS grid fallback
    $ms = jQuery(el);
    $ms.on('initialized.owl.carousel translated.owl.carousel resized.owl.carousel', function(){ setTimeout(animateCards, 30); });
    $ms.owlCarousel({
      rtl: BG.lang === 'ar', margin: 20, loop: false, rewind: true, dots: true, nav: false,
      autoplay: !BG.reducedMotion, autoplayTimeout: 6500, autoplayHoverPause: true, smartSpeed: BG.reducedMotion ? 0 : 650,
      responsive: { 0:{items:1, stagePadding:0}, 480:{items:1, stagePadding:36}, 768:{items:2, margin:20}, 1100:{items:3, margin:24} }
    });
    jQuery('#ms .owl-dot').each(function(i){ this.setAttribute('aria-label', BG.t('m.milestone') + ' ' + (i + 1)); });
  }

  /* ---------- Charts ---------- */
  function chartBase(){
    var rtl = BG.lang === 'ar', small = window.innerWidth < 640;
    Chart.defaults.font.family = rtl ? "'Cairo', sans-serif" : "'Inter', sans-serif";
    Chart.defaults.font.size = small ? 12 : 14; Chart.defaults.color = C.muted;
    return { rtl: rtl, small: small };
  }
  function tooltip(rtl){ return { rtl: rtl, padding: 12, backgroundColor: '#0B0B18', borderColor: 'rgba(139,92,246,.5)', borderWidth: 1 }; }

  function drawRoadmap(){
    var b = chartBase(), ms = data.milestones;
    if(charts.roadmap) charts.roadmap.destroy();
    charts.roadmap = new Chart(document.getElementById('c-roadmap'), {
      type: 'bar',
      data: { labels: ms.map(function(m){ return BG.fmt(m.target); }), datasets: [
        { label: BG.t('r.target'), data: ms.map(function(m){ return m.target; }),
          backgroundColor: ms.map(function(m){ return m.campaign ? C.cyan : 'rgba(139,92,246,.9)'; }), borderRadius: 8, borderSkipped: false, barPercentage: .7 },
        { label: BG.t('r.actual'), data: ms.map(function(m){ return m.validatedSubscriptions; }), backgroundColor: '#34D399', borderRadius: 8, barPercentage: .7 } ] },
      options: { responsive: true, maintainAspectRatio: false, locale: BG.lang,
        animation: BG.reducedMotion ? false : { duration: 1300, easing: 'easeOutQuart',
          delay: function(c){ return c.type === 'data' && c.mode === 'default' ? c.dataIndex * 100 : 0; } },
        plugins: { legend: { position: 'top', align: b.rtl ? 'start' : 'end', rtl: b.rtl, labels: { color: C.text, boxWidth: 12, boxHeight: 12 } },
          tooltip: Object.assign(tooltip(b.rtl), { callbacks: { title: function(i){ return BG.pick(ms[i[0].dataIndex].title); },
            label: function(i){ return i.dataset.label + ': ' + BG.fmt(i.raw); } } }) },
        scales: { x: { reverse: b.rtl, grid: { display: false }, ticks: { color: C.text, maxRotation: 0, autoSkip: false, font: { size: b.small ? 10 : 13 } } },
          y: { type: 'logarithmic', min: .8, max: 1200, position: b.rtl ? 'right' : 'left', grid: { color: C.grid },
               title: { display: !b.small, text: BG.t('r.log') },
               afterBuildTicks: function(a){ a.ticks = [1,10,100,1000].map(function(v){ return {value:v}; }); },
               ticks: { callback: function(v){ return BG.fmt(v); } } } } }
    });
  }
  function drawGrowth(){
    var b = chartBase(), ms = data.milestones, cv = document.getElementById('c-growth');
    var g = cv.getContext('2d').createLinearGradient(0, 0, 0, cv.parentElement.offsetHeight || 400);
    g.addColorStop(0, 'rgba(139,92,246,.45)'); g.addColorStop(1, 'rgba(6,182,212,0)');
    var per = 1100 / ms.length;
    if(charts.growth) charts.growth.destroy();
    charts.growth = new Chart(cv, {
      type: 'line',
      data: { labels: ms.map(function(m){ return 'M' + m.order; }), datasets: [{ label: BG.t('g.series'), data: ms.map(function(m){ return m.target; }),
        borderColor: '#A78BFA', backgroundColor: g, fill: true, tension: .35, borderWidth: 3,
        pointRadius: ms.map(function(m){ return m.campaign ? (b.small ? 7 : 9) : (b.small ? 4 : 6); }),
        pointBackgroundColor: ms.map(function(m){ return m.campaign ? C.cyan : '#0B0B18'; }),
        pointBorderColor: ms.map(function(m){ return m.campaign ? C.cyan : '#A78BFA'; }), pointBorderWidth: 2.5 }] },
      options: { responsive: true, maintainAspectRatio: false, locale: BG.lang,
        animation: BG.reducedMotion ? false : {
          x: { type: 'number', easing: 'linear', duration: per, from: NaN,
               delay: function(c){ if(c.type !== 'data' || c.xStarted) return 0; c.xStarted = true; return c.index * per; } },
          y: { type: 'number', easing: 'linear', duration: per,
               from: function(c){ return c.index === 0 ? c.chart.scales.y.getPixelForValue(0) : c.chart.getDatasetMeta(c.datasetIndex).data[c.index - 1].getProps(['y'], true).y; },
               delay: function(c){ if(c.type !== 'data' || c.yStarted) return 0; c.yStarted = true; return c.index * per; } } },
        plugins: { legend: { display: false }, tooltip: Object.assign(tooltip(b.rtl), { callbacks: {
          title: function(i){ return BG.pick(ms[i[0].dataIndex].title); }, label: function(i){ return BG.t('r.target') + ': ' + BG.fmt(i.raw); } } }) },
        scales: { x: { reverse: b.rtl, grid: { display: false }, title: { display: !b.small, text: BG.t('g.x') }, ticks: { color: C.text } },
          y: { beginAtZero: true, max: 1050, position: b.rtl ? 'right' : 'left', grid: { color: C.grid }, ticks: { stepSize: 250, callback: function(v){ return BG.fmt(v); } } } } }
    });
  }
  function drawComposition(){
    var b = chartBase(), sectors = CFG.sectors;
    document.getElementById('comp-legend').innerHTML = sectors.map(function(s, i){
      return '<li class="flex items-center gap-3 border-b border-slate-400/15 pb-3 text-base text-slate-200 sm:text-lg"><i class="h-3.5 w-3.5 shrink-0 rounded" style="background:' + SECTOR_COLORS[i] + '"></i>' + BG.pick(s) + '</li>'; }).join('');
    var legend = document.getElementById('comp-legend'); if(legend.classList.contains('is-in') || BG.reducedMotion) legend.classList.add('is-in');
    if(charts.comp) charts.comp.destroy();
    charts.comp = new Chart(document.getElementById('c-comp'), {
      type: 'doughnut',
      data: { labels: sectors.map(BG.pick), datasets: [{ data: sectors.map(function(){ return 1; }), backgroundColor: SECTOR_COLORS, borderColor: '#070711', borderWidth: b.small ? 3 : 5, hoverOffset: 12 }] },
      options: { responsive: true, maintainAspectRatio: true, cutout: '68%',
        animation: BG.reducedMotion ? false : { animateRotate: true, animateScale: true, duration: 1400, easing: 'easeOutQuart' },
        plugins: { legend: { display: false }, tooltip: Object.assign(tooltip(b.rtl), { callbacks: { label: function(i){ return i.label; } } }) } }
    });
  }
  var drawn = { roadmap:false, growth:false, comp:false };
  function initCharts(){
    if(!window.Chart){ document.documentElement.classList.add('no-chartjs'); drawLegendOnly(); return; }
    onVisible(document.getElementById('c-roadmap'), function(){ drawn.roadmap = true; drawRoadmap(); });
    onVisible(document.getElementById('c-growth'),  function(){ drawn.growth = true; drawGrowth(); });
    onVisible(document.getElementById('c-comp'),    function(){ drawn.comp = true; drawComposition(); });
  }
  function drawLegendOnly(){
    document.getElementById('comp-legend').innerHTML = CFG.sectors.map(function(s, i){
      return '<li class="flex items-center gap-3 border-b border-slate-400/15 pb-3 text-base text-slate-200"><i class="h-3.5 w-3.5 rounded" style="background:' + SECTOR_COLORS[i] + '"></i>' + BG.pick(s) + '</li>'; }).join('');
  }
  function redrawCharts(){
    if(!window.Chart) return drawLegendOnly();
    if(drawn.roadmap) drawRoadmap(); if(drawn.growth) drawGrowth(); if(drawn.comp) drawComposition();
  }

  /* ---------- Counters & campaign grid ---------- */
  var kpiVals = null;
  function initCounters(){
    document.querySelectorAll('[data-count]').forEach(function(el){ onVisible(el, function(){ BG.countUp(el, +el.dataset.count, 1300); }); });
    var c = data.campaign, alloc = c.allocationsVerified ? Math.min(c.allocated, c.positions) : 0;   // unverified => 0
    kpiVals = { positions:c.positions, uniquePrimaryCategories:c.uniquePrimaryCategories, allocated:alloc, remaining:c.positions - alloc };
    var box = document.getElementById('seats'), html = '';
    for(var i=0;i<c.positions;i++) html += '<span class="seat aspect-square rounded-full border-2 ' + (i < alloc ? 'alloc border-sky2-400 bg-sky2-400' : 'border-sky2-400/50') + '"></span>';
    box.innerHTML = html;
    box.setAttribute('aria-label', c.positions + ' campaign positions, ' + alloc + ' allocated, ' + (c.positions - alloc) + ' remaining.');
    onVisible(box, function(){
      var seats = box.children, k = 0;
      if(BG.reducedMotion){ for(var j=0;j<seats.length;j++) seats[j].classList.add('on'); return; }
      (function step(){ for(var s=0;s<6 && k<seats.length;s++,k++) seats[k].classList.add('on'); if(k<seats.length) requestAnimationFrame(step); })();
    });
    document.querySelectorAll('[data-k]').forEach(function(el){ onVisible(el, function(){ BG.countUp(el, kpiVals[el.dataset.k], 1300); }); });
  }

  /* ---------- Boot ---------- */
  function boot(){
    initReveal();
    BG.initCountdown(document.querySelectorAll('.countdown')[0]);
    BG.initCountdown(document.querySelectorAll('.countdown')[1]);
    document.querySelectorAll('.interest-form').forEach(BG.initForm);
    BG.data().then(function(d){ data = d; buildCarousel(); initCharts(); initCounters(); });
    // Optional live refresh from W5D OS (data.provider "api" + refreshSeconds > 0). Pauses while the tab is hidden.
    var every = Number(CFG.data && CFG.data.refreshSeconds) || 0;
    if(CFG.data && CFG.data.provider === 'api' && every > 0){
      setInterval(function(){
        if(document.hidden || !data) return;
        BG.data().then(function(d){
          var changed = d.validated !== data.validated || d.campaign.allocated !== data.campaign.allocated;
          data = d; if(changed){ buildCarousel(); redrawCharts(); }
        });
      }, Math.max(30, every) * 1000);
    }

    document.querySelector('.ms-prev').addEventListener('click', function(){ $ms && $ms.trigger('prev.owl.carousel'); });
    document.querySelector('.ms-next').addEventListener('click', function(){ $ms && $ms.trigger('next.owl.carousel'); });
    document.getElementById('ms').addEventListener('keydown', function(e){
      if(!$ms) return; var rtl = BG.lang === 'ar';
      if(e.key === 'ArrowRight'){ e.preventDefault(); $ms.trigger(rtl ? 'prev.owl.carousel' : 'next.owl.carousel'); }
      if(e.key === 'ArrowLeft'){  e.preventDefault(); $ms.trigger(rtl ? 'next.owl.carousel' : 'prev.owl.carousel'); }
    });
    document.addEventListener('visibilitychange', function(){ if($ms) $ms.trigger(document.hidden ? 'stop.owl.autoplay' : 'play.owl.autoplay'); });
    document.addEventListener('bg:lang', function(){
      if(!data) return; buildCarousel(); redrawCharts();
      document.querySelectorAll('[data-count]').forEach(function(el){ el.textContent = BG.fmt(+el.dataset.count); });
      if(kpiVals) document.querySelectorAll('[data-k]').forEach(function(el){ el.textContent = BG.fmt(kpiVals[el.dataset.k]); });
    });
    // Re-render charts only when crossing the mobile breakpoint (font sizes / tick density change).
    var wasSmall = window.innerWidth < 640, t;
    window.addEventListener('resize', function(){ clearTimeout(t); t = setTimeout(function(){
      var small = window.innerWidth < 640; if(small !== wasSmall){ wasSmall = small; redrawCharts(); } }, 200); });
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
