(function(){
  const C = window.MSC_SCHEDULE || {}; if(!C.root) return;
  const ROOT=(C.root||'').replace(/\/?$/,'/');
  const NONCE=C.nonce||'';
  const $=(q,c=document)=>c.querySelector(q);
  const grid=$('#msc-sched-grid'); const rangeEl=$('.msc-sched-range'); const stat=$('#msc-sched-status');
  const modeButtons=document.querySelectorAll('.msc-mode-btn');
  const fmtDayFull=new Intl.DateTimeFormat(undefined,{weekday:'long', day:'numeric', month:'long'});
  const fmtTime=new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit'});
  function setStatus(m,err){ if(!stat) return; stat.textContent=m||''; stat.className=err?'msc-error':'msc-status'; }
  function weekStart(d){ const x=new Date(d); const day=(x.getDay()+6)%7; x.setHours(0,0,0,0); x.setDate(x.getDate()-day); return x; }
  function addDays(d,n){ const x=new Date(d); x.setDate(x.getDate()+n); return x; }
  function iso(d){ return d.getFullYear()+ '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0'); }
  let viewMode='week'; let currentWeekStart=weekStart(new Date()); let currentDay=new Date(); currentDay.setHours(0,0,0,0);
  function cell(html,cls){ const d=document.createElement('div'); d.className=cls||''; if(html) d.innerHTML=html; return d; }
  function parseHHMM(s){ const m=s&&s.match(/^(\d{1,2}):(\d{2})$/); if(!m) return {h:8,m:0}; const h=Math.min(23,Math.max(0,parseInt(m[1],10))); const mi=Math.min(59,Math.max(0,parseInt(m[2],10))); return {h:h, m:mi}; }
  function clampHour(x){ return Math.max(0, Math.min(23, x|0)); }
  function hoursFromSettings(){ const wf=parseHHMM(C.workHours&&C.workHours.from); const wt=parseHHMM(C.workHours&&C.workHours.to); let start=clampHour(wf.h), endRow=clampHour(wt.h); if(wt.m>0 && endRow<23) endRow+=1; if(endRow<start){ start=6; endRow=20;} const len=Math.max(1, Math.min(24, endRow-start+1)); return Array.from({length: len}, (_,i)=> start+i); }
  function build(){ if(!grid) return; grid.innerHTML=''; grid.classList.add('msc-sched-grid-built'); const hours=hoursFromSettings(); const days=viewMode==='week'?[...Array(7)].map((_,i)=>addDays(currentWeekStart,i)):[currentDay];
    const head=document.createElement('div'); head.className='msc-sched-row msc-sched-head'+(viewMode==='day'?' msc-single-day':''); head.appendChild(cell('', 'msc-sched-cell msc-sched-timehead'));
    days.forEach(d=>{ const isToday=iso(d)===iso(new Date()); const h=cell(fmtDayFull.format(d),'msc-sched-cell msc-sched-dayhead'+(isToday&&viewMode==='week'?' msc-today':'')); head.appendChild(h); }); grid.appendChild(head);
    hours.forEach(h=>{ const row=document.createElement('div'); row.className='msc-sched-row'+(viewMode==='day'?' msc-single-day':''); row.appendChild(cell(String(h).padStart(2,'0')+':00','msc-sched-cell msc-sched-hour')); days.forEach(d=>{ const slot=cell('', 'msc-sched-cell msc-sched-slot'); slot.dataset.day=iso(d); slot.dataset.hour=h; row.appendChild(slot); }); grid.appendChild(row); });
    if(rangeEl){ if(viewMode==='week'){ const end=addDays(currentWeekStart,6); rangeEl.textContent=fmtDayFull.format(currentWeekStart)+' — '+fmtDayFull.format(end);} else { rangeEl.textContent=fmtDayFull.format(currentDay);} }
  }
  async function load(){ setStatus('Ładowanie...'); build(); let from,to; if(viewMode==='week'){ from=iso(currentWeekStart); to=iso(addDays(currentWeekStart,6)); } else { from=iso(currentDay); to=iso(currentDay);} try{ const rows= await api(`mysessions?from=${from}&to=${to}&limit=500`); place(rows||[]); if(rows&&rows.length) setStatus(`Zajęcia: ${rows.length}`); else setStatus(viewMode==='week'?'Brak zajęć w tym tygodniu.':'Brak zajęć w tym dniu.'); }catch(e){ setStatus('Plan tymczasowo niedostępny.',false); } }
  async function api(p){ const url=ROOT+p; const r=await fetch(url,{credentials:'same-origin', headers:{'X-WP-Nonce':NONCE,'Accept':'application/json'}}); if(!r.ok) throw new Error(r.status); try{return await r.json();}catch{return[];} }
  function place(rows){ if(!Array.isArray(rows)||!grid) return; rows.forEach(r=>{ if(!r.starts_at) return; const s=new Date(r.starts_at.replace(' ','T')); const e=r.ends_at?new Date(r.ends_at.replace(' ','T')):null; const dayISO=iso(s); if(viewMode==='week'){ const startRange=currentWeekStart.getTime(); const endRange=addDays(currentWeekStart,7).getTime(); if(s.getTime()<startRange||s.getTime()>=endRange) return; } else { if(dayISO!==iso(currentDay)) return; } const slot=grid.querySelector(`.msc-sched-slot[data-day="${dayISO}"][data-hour="${s.getHours()}"]`); if(!slot) return; const box=document.createElement('div'); box.className='msc-sched-event'; const timeRange=`${fmtTime.format(s)}${e?'–'+fmtTime.format(e):''}`; box.innerHTML=`<div class="msc-sched-event-inner"><strong>${(r.title||'Zajęcia')}</strong><br><span>${timeRange}${r.coach?(' • '+r.coach):''}</span></div>`; if(r.color){ box.dataset.hasColor='1'; box.style.background=r.color; const c=r.color.replace('#',''); if(c.length===6){ const R=parseInt(c.slice(0,2),16),G=parseInt(c.slice(2,4),16),B=parseInt(c.slice(4,6),16); const lum=0.299*R+0.587*G+0.114*B; box.style.color = lum>150?'#000':'#fff'; } } slot.appendChild(box); }); }
  document.addEventListener('click', e=>{
    // read-only: blokuj tworzenie zajęć po kliknięciu w slot
    if(e.target.closest('.msc-sched-slot')){ e.stopPropagation(); e.stopImmediatePropagation(); }
    // Nawigacja po datach (prev/next)
    const navBtn = e.target.closest('[data-nav]');
    if(navBtn){
      e.preventDefault();
      const act = navBtn.getAttribute('data-nav');
      if(viewMode==='week'){
        if(act==='prev') currentWeekStart = weekStart(addDays(currentWeekStart,-7));
        else if(act==='next') currentWeekStart = weekStart(addDays(currentWeekStart,7));
        else if(act==='today'){ currentWeekStart = weekStart(new Date()); currentDay=new Date(); currentDay.setHours(0,0,0,0); }
      } else { // day mode
        if(act==='prev'){ currentDay = addDays(currentDay,-1); currentWeekStart = weekStart(currentDay); }
        else if(act==='next'){ currentDay = addDays(currentDay,1); currentWeekStart = weekStart(currentDay); }
        else if(act==='today'){ currentDay=new Date(); currentDay.setHours(0,0,0,0); currentWeekStart = weekStart(currentDay); }
      }
      load();
      return;
    }
    // Przełącznik trybu (dzień/tydzień)
    const modeBtn = e.target.closest('[data-mode]');
    if(modeBtn){
      e.preventDefault();
      const newMode = modeBtn.getAttribute('data-mode');
      if(newMode && newMode!==viewMode){
        viewMode = newMode;
        modeButtons.forEach(b=> b.classList.toggle('msc-active', b.getAttribute('data-mode')===viewMode));
        if(grid){ grid.setAttribute('aria-label', viewMode==='week' ? 'Plan tygodnia' : 'Plan dnia'); }
        load();
      }
      return;
    }
  }, true);
  document.addEventListener('msc:sessions:changed', ()=> load());
  try{ load(); }catch(e){ setStatus('Plan tymczasowo niedostępny.',false); }
  // Signal active view for background tuning
  try{ document.dispatchEvent(new CustomEvent('msc:view:schedule')); }catch(_e){}
})();