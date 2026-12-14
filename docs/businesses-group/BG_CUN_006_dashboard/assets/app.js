/* BG-CUN-006 dashboard — shared layout + data table engine (no build step) */
const NAV = [
  ['index.html','Home','🏠'],['dashboard.html','Executive Dashboard','📊'],
  ['businesses.html','Master Register','🏢'],['people.html','Decision-Makers','👤'],
  ['website_audit.html','Website Audit','🌐'],['bg_priority.html','BG Priority','⭐'],
  ['w5d_opportunities.html','W5D Opportunities','🛠️'],['w5d_exchange.html','W5D Exchange Value','🔁'],
  ['buildings.html','Buildings','🏙️'],['pipeline.html','Acquisition Pipeline','🧭'],
  ['sources.html','Sources Log','📚'],['assumptions.html','Pricing Assumptions','💱'],
  ['research_log.html','Research Log','📝'],['data.html','JSON Data / API','🗂️']
];
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const fmt = (v, money) => {
  if (v === null || v === undefined || v === '') return '<span class="text-slate-300">—</span>';
  if (typeof v === 'number') {
    if (money) return v.toLocaleString('fr-TN',{maximumFractionDigits:0}) + ' <span class="text-[10px] text-slate-400">TND</span>';
    if (v > 0 && v < 1 && !Number.isInteger(v)) return (v*100).toFixed(1)+'%';
    return v.toLocaleString('fr-TN',{maximumFractionDigits:2});
  }
  const s = String(v);
  if (/^https?:\/\//.test(s)) return `<a href="${esc(s)}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline break-all">${esc(s.replace(/^https?:\/\/(www\.)?/,'').slice(0,48))}${s.length>60?'…':''}</a>`;
  return esc(s);
};
const BADGE = [
  [/^(A\+|A)$/,'bg-emerald-100 text-emerald-800'],[/^B$/,'bg-sky-100 text-sky-800'],[/^C$/,'bg-amber-100 text-amber-800'],[/^(D|E)$/,'bg-slate-200 text-slate-700'],
  [/^R1/,'bg-emerald-100 text-emerald-800'],[/^R2/,'bg-teal-100 text-teal-800'],[/^R3/,'bg-sky-100 text-sky-800'],[/^R4/,'bg-amber-100 text-amber-800'],[/^R5/,'bg-rose-100 text-rose-800'],
  [/^High/i,'bg-emerald-100 text-emerald-800'],[/^Medium/i,'bg-amber-100 text-amber-800'],[/^Low/i,'bg-slate-200 text-slate-700'],
  [/^Verified/i,'bg-emerald-100 text-emerald-800'],[/^Probable/i,'bg-sky-100 text-sky-800'],[/^(Directory|UNVERIFIED|Unknown)/i,'bg-amber-100 text-amber-800'],
  [/INACC|NO WEBSITE|Not eligible|Unattractive/i,'bg-rose-100 text-rose-800'],[/^Accessible/i,'bg-emerald-100 text-emerald-800'],[/Blocked/i,'bg-amber-100 text-amber-800'],
  [/Qualification/,'bg-indigo-100 text-indigo-800'],[/Verification|Classification/,'bg-violet-100 text-violet-800'],[/^PROPOSED/,'bg-fuchsia-100 text-fuchsia-800'],[/^Candidate/,'bg-emerald-100 text-emerald-800'],
];
const badge = v => { const s=String(v??''); if(!s) return fmt(v); const m = BADGE.find(([re]) => re.test(s)); return `<span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium ${m?m[1]:'bg-slate-100 text-slate-700'}">${esc(s.length>42?s.slice(0,40)+'…':s)}</span>`; };

function getData(key){ return (window.BGDATA||{})[key]; }

function shell(active, title, subtitle){
  const nav = NAV.map(([h,l,i]) => `<a href="${h}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm ${h===active?'bg-white/15 text-white font-semibold':'text-indigo-100 hover:bg-white/10'}"><span>${i}</span>${l}</a>`).join('');
  document.body.className = 'bg-slate-50 text-slate-800 antialiased';
  document.body.insertAdjacentHTML('afterbegin', `
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>
  <aside id="sidebar" class="fixed z-40 inset-y-0 left-0 w-64 -translate-x-full lg:translate-x-0 transition-transform bg-gradient-to-b from-[#1F3864] to-indigo-900 p-4 overflow-y-auto">
    <a href="index.html" class="flex items-center gap-2 mb-6 px-2"><div class="h-9 w-9 rounded-xl bg-white/15 grid place-items-center font-bold text-white">BG</div><div><div class="text-white font-bold leading-tight">BG-CUN-006</div><div class="text-[11px] text-indigo-200">CUN Intelligence DB</div></div></a>
    <nav class="space-y-1">${nav}</nav>
    <div class="mt-6 rounded-lg bg-white/10 p-3 text-[11px] text-indigo-100">Snapshot 2026-12-13 · Partial census · Values marked ESTIMATED / PROPOSED are not agreements.</div>
  </aside>
  <div class="lg:pl-64 min-h-screen flex flex-col">
    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200">
      <div class="flex items-center gap-3 px-4 sm:px-6 py-3">
        <button id="menuBtn" class="lg:hidden rounded-md border border-slate-300 px-2 py-1 text-lg" aria-label="Menu">☰</button>
        <div class="min-w-0"><h1 class="text-lg sm:text-xl font-bold text-[#1F3864] truncate">${esc(title)}</h1>${subtitle?`<p class="text-xs text-slate-500 truncate">${esc(subtitle)}</p>`:''}</div>
      </div>
    </header>
    <main id="main" class="flex-1 p-4 sm:p-6 space-y-6"></main>
    <footer class="px-6 py-4 text-xs text-slate-400 border-t">Businesses.group × W5D · BG-CUN-006 · Data: <a class="underline" href="data.html">JSON files</a> · No fabricated records — unverified facts are labelled.</footer>
  </div>`);
  const sb=document.getElementById('sidebar'), ov=document.getElementById('overlay');
  const toggle=o=>{sb.classList.toggle('-translate-x-full',!o);ov.classList.toggle('hidden',!o);};
  document.getElementById('menuBtn').onclick=()=>toggle(true); ov.onclick=()=>toggle(false);
  return document.getElementById('main');
}

function kpiCards(items){
  return `<div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">${items.map(([l,v,c,money])=>`
   <div class="rounded-xl bg-white border border-slate-200 p-4 shadow-sm"><div class="text-[11px] uppercase tracking-wide text-slate-500">${esc(l)}</div>
   <div class="mt-1 text-2xl font-bold ${c||'text-[#1F3864]'}">${typeof v==='number'?(money?v.toLocaleString('fr-TN'):(v>0&&v<1?(v*100).toFixed(0)+'%':v.toLocaleString('fr-TN'))):esc(v)}${money?'<span class="text-xs font-medium text-slate-400"> TND</span>':''}</div></div>`).join('')}</div>`;
}

/* Generic data table: search, dropdown filters, sort, column picker, pagination, detail drawer, CSV/JSON export */
function dataTable(mount, ds, cfg){
  const cols = ds.columns; const recs = ds.records;
  let visible = new Set(cfg.visible || cols.slice(0,8).map(c=>c.key));
  let q='', filters={}, sortKey=null, sortDir=1, page=0; const per=cfg.perPage||25;
  const money = new Set(cfg.money||[]), badges=new Set(cfg.badges||[]);
  const fopts = (cfg.filters||[]).map(k=>({k,label:(cols.find(c=>c.key===k)||{}).label||k,vals:[...new Set(recs.map(r=>r[k]).filter(v=>v!==null&&v!==''))].sort()}));
  mount.innerHTML = `
  <div class="rounded-xl bg-white border border-slate-200 shadow-sm">
    <div class="p-4 flex flex-col gap-3 border-b border-slate-100">
      <div class="flex flex-col sm:flex-row gap-2">
        <input id="q" type="search" placeholder="Search all fields…" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <div class="flex gap-2">
          <button id="colBtn" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Columns</button>
          <button id="csvBtn" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">CSV</button>
          <a href="data/json/${ds.dataset}.json" download class="rounded-lg bg-[#1F3864] text-white px-3 py-2 text-sm hover:bg-indigo-800">JSON</a>
        </div>
      </div>
      <div class="flex flex-wrap gap-2">${fopts.map(f=>`<select data-f="${f.k}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs max-w-[14rem]"><option value="">${esc(f.label)}: all</option>${f.vals.map(v=>`<option>${esc(v)}</option>`).join('')}</select>`).join('')}</div>
      <div id="colPanel" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-1 max-h-60 overflow-y-auto rounded-lg bg-slate-50 p-3 text-xs">${cols.map(c=>`<label class="flex items-center gap-2"><input type="checkbox" value="${c.key}" ${visible.has(c.key)?'checked':''}>${esc(c.label)}</label>`).join('')}</div>
    </div>
    <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead id="th" class="bg-slate-50 text-left text-[11px] uppercase tracking-wide text-slate-500"></thead><tbody id="tb" class="divide-y divide-slate-100"></tbody></table></div>
    <div id="cards" class="md:hidden"></div>
    <div class="flex items-center justify-between p-3 text-xs text-slate-500 border-t border-slate-100"><span id="info"></span><div class="flex gap-1"><button id="prev" class="rounded border px-2 py-1 disabled:opacity-40">‹ Prev</button><button id="next" class="rounded border px-2 py-1 disabled:opacity-40">Next ›</button></div></div>
  </div>
  <div id="drawer" class="fixed inset-0 z-50 hidden"><div class="absolute inset-0 bg-black/40" data-close></div>
    <div class="absolute right-0 top-0 h-full w-full sm:w-[34rem] bg-white shadow-xl overflow-y-auto"><div class="sticky top-0 bg-white border-b p-4 flex justify-between items-center"><h3 id="dTitle" class="font-bold text-[#1F3864]"></h3><button data-close class="text-2xl leading-none">×</button></div><dl id="dBody" class="p-4 space-y-3 text-sm"></dl></div></div>`;
  const $=s=>mount.querySelector(s);
  const filtered=()=>{let r=recs.filter(x=>(!q||Object.values(x).some(v=>String(v??'').toLowerCase().includes(q)))&&Object.entries(filters).every(([k,v])=>!v||String(x[k])===v));
    if(sortKey) r=[...r].sort((a,b)=>{const A=a[sortKey],B=b[sortKey];return (typeof A==='number'&&typeof B==='number'?A-B:String(A??'').localeCompare(String(B??'')))*sortDir;}); return r;};
  const cell=(k,v)=>badges.has(k)?badge(v):fmt(v,money.has(k));
  function render(){
    const vc=cols.filter(c=>visible.has(c.key)); const rows=filtered(); const pages=Math.max(1,Math.ceil(rows.length/per)); page=Math.min(page,pages-1);
    const slice=rows.slice(page*per,page*per+per);
    $('#th').innerHTML='<tr>'+vc.map(c=>`<th class="px-3 py-2 whitespace-nowrap cursor-pointer hover:text-indigo-700" data-s="${c.key}">${esc(c.label)}${sortKey===c.key?(sortDir>0?' ▲':' ▼'):''}</th>`).join('')+'</tr>';
    $('#tb').innerHTML=slice.map((r,i)=>`<tr class="hover:bg-indigo-50/50 cursor-pointer hidden md:table-row" data-i="${recs.indexOf(r)}">${vc.map(c=>`<td class="px-3 py-2 align-top ${typeof r[c.key]==='number'?'text-right tabular-nums':''} max-w-xs">${cell(c.key,r[c.key])}</td>`).join('')}</tr>`).join('');
    $('#cards').innerHTML=slice.map(r=>`<div class="p-4 border-b border-slate-100 active:bg-indigo-50" data-i="${recs.indexOf(r)}"><div class="font-semibold text-[#1F3864]">${esc(r[cfg.titleKey||cols[0].key])}</div><div class="mt-1 grid grid-cols-2 gap-x-3 gap-y-1 text-xs">${vc.slice(1,7).map(c=>`<div class="text-slate-500">${esc(c.label)}</div><div>${cell(c.key,r[c.key])}</div>`).join('')}</div></div>`).join('');
    $('#info').textContent=`${rows.length} of ${recs.length} records · page ${page+1}/${pages}`;
    $('#prev').disabled=page===0; $('#next').disabled=page>=pages-1;
  }
  $('#q').oninput=e=>{q=e.target.value.toLowerCase();page=0;render();};
  mount.querySelectorAll('select[data-f]').forEach(s=>s.onchange=e=>{filters[s.dataset.f]=e.target.value;page=0;render();});
  $('#colBtn').onclick=()=>$('#colPanel').classList.toggle('hidden');
  $('#colPanel').onchange=e=>{e.target.checked?visible.add(e.target.value):visible.delete(e.target.value);render();};
  $('#th').onclick=e=>{const k=e.target.closest('th')?.dataset.s;if(!k)return;sortDir=sortKey===k?-sortDir:1;sortKey=k;render();};
  $('#prev').onclick=()=>{page--;render();}; $('#next').onclick=()=>{page++;render();};
  const open=e=>{const el=e.target.closest('[data-i]'); if(!el||e.target.closest('a'))return; const r=recs[+el.dataset.i];
    $('#dTitle').textContent=r[cfg.titleKey||cols[0].key]||'Record';
    $('#dBody').innerHTML=cols.map(c=>`<div class="grid grid-cols-5 gap-2 border-b border-slate-100 pb-2"><dt class="col-span-2 text-xs text-slate-500">${esc(c.label)}</dt><dd class="col-span-3 break-words">${cell(c.key,r[c.key])}</dd></div>`).join('');
    $('#drawer').classList.remove('hidden');};
  $('#tb').onclick=open; $('#cards').onclick=open;
  $('#drawer').onclick=e=>{if(e.target.hasAttribute('data-close'))$('#drawer').classList.add('hidden');};
  $('#csvBtn').onclick=()=>{const vc=cols.filter(c=>visible.has(c.key));const q2=v=>'"'+String(v??'').replace(/"/g,'""')+'"';
    const csv=[vc.map(c=>q2(c.label)).join(',')].concat(filtered().map(r=>vc.map(c=>q2(r[c.key])).join(','))).join('\n');
    const a=document.createElement('a');a.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv'}));a.download=ds.dataset+'.csv';a.click();};
  render();
}

function countBy(recs,k){const m={};recs.forEach(r=>{const v=r[k]??'—';m[v]=(m[v]||0)+1;});return Object.entries(m).sort((a,b)=>b[1]-a[1]);}
const PALETTE=['#1F3864','#4F46E5','#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#14B8A6','#F97316','#64748B','#EC4899','#84CC16','#06B6D4','#A855F7'];
function chart(id,type,labels,data,opts={}){
  const el=document.getElementById(id); if(!el||!window.Chart) return;
  return new Chart(el,{type,data:{labels,datasets:Array.isArray(data[0])?data.map((d,i)=>({label:opts.series?.[i]||'',data:d,backgroundColor:PALETTE[i+1],borderRadius:4})):[{data,backgroundColor:type==='line'?'#4F46E5':PALETTE,borderRadius:4,label:opts.label||''}]},
    options:{responsive:true,maintainAspectRatio:false,indexAxis:opts.horizontal?'y':'x',plugins:{legend:{display:type==='doughnut'||!!opts.series,position:'bottom',labels:{boxWidth:12,font:{size:11}}}},scales:type==='doughnut'?{}:{x:{stacked:!!opts.stacked,ticks:{font:{size:10}}},y:{stacked:!!opts.stacked,ticks:{font:{size:10}}}}}});
}
const card=(title,inner,cls='')=>`<section class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 ${cls}"><h2 class="text-sm font-semibold text-[#1F3864] mb-3">${title}</h2>${inner}</section>`;
const canvas=(id,h='h-64')=>`<div class="relative ${h}"><canvas id="${id}"></canvas></div>`;
