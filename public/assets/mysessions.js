(function(){
  const C = window.MSC_MYSESS || {}; if(!C.root) return;
  const ROOT = (C.root.replace(/\/?$/,'/'));
  const NONCE= C.nonce || '';
  const box = document.getElementById('msc-myatt-list');
  const stat= document.getElementById('msc-myatt-status');
  function setStatus(m,err){ if(stat){ stat.textContent=m||''; stat.className= err?'msc-error':'msc-status'; } }
  function iso(d){ const y=d.getFullYear(); const m=String(d.getMonth()+1).padStart(2,'0'); const da=String(d.getDate()).padStart(2,'0'); return `${y}-${m}-${da}`; }
  async function fetchSessions(){
    const today=new Date(); const from=iso(today); const to=iso(new Date(today.getTime()+1000*60*60*24*30));
    setStatus('Ładowanie...');
    try{
      // Add cache-busting timestamp and enforce no-store to avoid stale results on proxies/caches
      const url = ROOT+`mysessions?from=${from}&to=${to}&limit=200&_t=${Date.now()}`;
      const res = await fetch(url,{headers:{'X-WP-Nonce':NONCE,'Accept':'application/json'}, cache:'no-store'});
      if(!res.ok){ let m=res.status+' '+res.statusText; try{const j=await res.json(); if(j.message) m=j.message;}catch{} throw new Error(m); }
      const rows = await res.json();
      render(rows||[]);
      if(rows && rows.length) setStatus(`Zajęcia: ${rows.length}`); else setStatus('Brak nadchodzących zajęć.');
    }catch(e){ setStatus(e.message||'Błąd',true); }
  }
  function fmtTime(dt){ return dt.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}); }
  function badge(status){ if(!status) return '<span class="msc-badge msc-badge-none" title="Brak statusu">—</span>'; const map={present:'Obecny',absent:'Nieobecny',excused:'Uspraw.'}; const cls='msc-badge-'+status; return `<span class="msc-badge ${cls}" title="${map[status]||status}">${map[status]||status}</span>`; }
  function render(rows){ if(!box) return; box.innerHTML='';
    if(!rows.length){ box.innerHTML='<p style="margin:4px 0;">Brak.</p>'; return; }
    const ul=document.createElement('ul'); ul.className='msc-myatt-ul';
    rows.forEach(r=>{ if(!r.starts_at) return; const s=new Date(r.starts_at.replace(' ','T')); const e=r.ends_at? new Date(r.ends_at.replace(' ','T')):null; const li=document.createElement('li'); li.className='msc-myatt-item';
      li.innerHTML=`<span class="msc-myatt-time">${fmtTime(s)}${e?'–'+fmtTime(e):''}</span> <span class="msc-myatt-title">${r.group_name||r.title||'Zajęcia'}</span>${r.coach?` <span class="msc-myatt-coach">• ${r.coach}</span>`:''} <span class="msc-myatt-badge">${badge(r.attendance_status)}</span>`;
      if(r.color){ li.style.borderLeft='6px solid '+r.color; }
      ul.appendChild(li);
    });
    box.appendChild(ul);
  }
  // React to attendance changes made elsewhere in the app (e.g., admin panel)
  document.addEventListener('msc:attendance:changed', ()=>{ try{ fetchSessions(); }catch(_){} });
  // Signal active view (user my attendance) for background tuning
  try{ document.dispatchEvent(new CustomEvent('msc:view:myatt')); }catch(_e){}
  fetchSessions();
})();