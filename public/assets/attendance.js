(function(){
  const S = window.MSC_ATTENDANCE||{};
  const ROOT=(S.root||'').replace(/\/?$/,'/');
  const NONCE=S.nonce||'';
  if(!ROOT) return;
  const $=(q,c=document)=>c.querySelector(q);
  const dateEl=$('#att-date');
  const statusEl=$('#att-status');
  const sessionsEl=$('#att-sessions');
  let current=new Date(); current.setHours(0,0,0,0);
  const fmtDate=new Intl.DateTimeFormat('pl-PL',{weekday:'long',day:'numeric',month:'long'});
  function iso(d){ const y=d.getFullYear(); const m=String(d.getMonth()+1).padStart(2,'0'); const day=String(d.getDate()).padStart(2,'0'); return `${y}-${m}-${day}`; }
  function setStatus(m,err=false){ if(!statusEl) return; statusEl.textContent=m||''; statusEl.className=err?'att-status is-error':'att-status'; }
  async function api(path,method='GET',data){
    const res=await fetch(ROOT+path,{method,headers:{'Accept':'application/json','X-CSRF-TOKEN':NONCE,'Content-Type':'application/json'},body:data?JSON.stringify(data):undefined});
    if(!res.ok){let msg=res.statusText;try{const j=await res.json(); if(j.message) msg=j.message;}catch{} throw new Error(msg);} return res.status===204?{}:await res.json(); }
  function renderDate(){ if(dateEl) dateEl.textContent=fmtDate.format(current).replace(/^\p{Ll}/u,c=>c.toUpperCase()); }
  async function load(){
    renderDate();
    setStatus(S.i18n? S.i18n.loading : 'Ładowanie...');
    if(sessionsEl) sessionsEl.innerHTML='';
    try{
  const sessions=await api('attendance/sessions?date='+iso(current));
      if(!sessions.length){ setStatus(S.i18n? S.i18n.noSessions : 'Brak sesji w tym dniu.'); return; }
      setStatus('');
      const frag=document.createDocumentFragment();
      sessions.forEach(s=>{ frag.appendChild(renderSession(s)); });
      sessionsEl.appendChild(frag);
    }catch(e){ setStatus(e.message||'Błąd',true); }
  }
  function renderSession(s){
    const wrap=document.createElement('div'); wrap.className='att-session';
    const head=document.createElement('div'); head.className='att-session-head';
    let tlabel = '';
    try{ if(s.starts_at){ const d=new Date(s.starts_at.replace(' ','T')); tlabel = d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});} }catch(_e){}
    head.innerHTML='<strong class="att-session-title">'+(s.group_code||s.group_name||('G#'+s.group_id))+'</strong>'+(tlabel? ' <span class="att-session-time">'+tlabel+'</span>':'' )+
      '<div class="att-chips">'+
      '<span class="att-chip att-chip-present" title="Obecni">P: <b data-c-present>0</b></span>'+
      '<span class="att-chip att-chip-absent" title="Nieobecni">N: <b data-c-absent>0</b></span>'+
      '<span class="att-chip att-chip-excused" title="Usprawiedliwieni">U: <b data-c-excused>0</b></span>'+
      '<span class="att-chip att-chip-none" title="Brak statusu">—: <b data-c-none>0</b></span>'+
      '</div>';
  const body=document.createElement('div'); body.className='att-session-body'; body.innerHTML='<div style="padding:14px 16px;color:#555;font-size:12px;">'+(S.i18n? S.i18n.loadingParticipants : 'Ładowanie uczestników...')+'</div>';
    wrap.appendChild(head); wrap.appendChild(body);
    (async()=>{
      try{
  const list=await api('attendance/sessions/'+s.id+'/participants');
        body.innerHTML='';
  if(!list.length){ body.innerHTML='<div style="padding:14px 16px;color:#555;font-size:12px;">'+(S.i18n? S.i18n.noParticipants : 'Brak uczestników.')+'</div>'; return; }
    const tbl=document.createElement('table'); tbl.className='att-table';
  tbl.innerHTML='<thead><tr><th style="width:50px">#</th><th>Uczestnik</th><th style="width:130px">Status</th></tr></thead>';
        const tb=document.createElement('tbody');
        let cPresent=0,cAbsent=0,cExcused=0,cNone=0;
        list.forEach(p=>{
          const tr=document.createElement('tr');
          const cur = p.status || '';
          if(cur) tr.classList.add('att-row-'+cur);
          const select = document.createElement('select');
          select.setAttribute('data-att-status','1');
          select.className='att-select';
          select.dataset.session = s.id;
          select.dataset.athlete = p.athlete_id || '';
          select.dataset.childId = p.child_id || '';
          select.dataset.prev = cur;
          select.innerHTML = '<option value="">—</option>'+
            '<option value="present"'+(cur==='present'?' selected':'')+'>Obecny</option>'+
            '<option value="absent"'+(cur==='absent'?' selected':'')+'>Nieobecny</option>'+
            '<option value="excused"'+(cur==='excused'?' selected':'')+'>Uspraw.</option>';
          applySelectClass(select);
          const isChild = p.type === 'child';
          const idLabel = isChild ? '<span class="att-child-badge">J</span>' : (p.athlete_id || '');
          const nameLabel = (p.display_name||'') + (isChild && p.parent_name ? ' <span class="att-parent-label">('+p.parent_name+')</span>' : '');
          const nameLink = isChild && p.child_id ? '<a href="/admin/children/'+p.child_id+'" class="att-name-link">'+nameLabel+'</a>' : nameLabel;
          tr.innerHTML=`<td>${idLabel}</td><td>${nameLink}</td>`;
          const td=document.createElement('td'); td.appendChild(select); tr.appendChild(td);
          tb.appendChild(tr);
          if(cur==='present') cPresent++; else if(cur==='absent') cAbsent++; else if(cur==='excused') cExcused++; else cNone++;
        });
        tbl.appendChild(tb); body.appendChild(tbl);
        head.querySelector('[data-c-present]').textContent=cPresent;
        head.querySelector('[data-c-absent]').textContent=cAbsent;
        head.querySelector('[data-c-excused]').textContent=cExcused;
        head.querySelector('[data-c-none]').textContent=cNone;
      }catch(e){ body.innerHTML='<div style="padding:14px 16px;color:#ef4444;font-size:12px;">'+(e.message||'Błąd')+'</div>'; }
    })();
    return wrap;
  }
  function applySelectClass(sel){ sel.classList.remove('is-present','is-absent','is-excused','is-none'); const v=sel.value||''; if(v==='present') sel.classList.add('is-present'); else if(v==='absent') sel.classList.add('is-absent'); else if(v==='excused') sel.classList.add('is-excused'); else sel.classList.add('is-none'); }
  document.addEventListener('change', e=>{
    const sel=e.target.closest('[data-att-status]');
    if(!sel) return;
    const sid=Number(sel.dataset.session); const aid=sel.dataset.athlete?Number(sel.dataset.athlete):null; const cid=sel.dataset.childId?Number(sel.dataset.childId):null; const val=sel.value;
    const prev = sel.dataset.prev || '';
    setStatus('Zapisywanie...');
    const payload={session_id:sid,status:val}; if(cid) payload.child_id=cid; else payload.athlete_id=aid;
    api('attendance/checkins/set','POST',payload)
      .then(()=> { 
        setStatus('Zapisano.');
        try{
          sel.dataset.prev = val;
          applySelectClass(sel);
          const tr = sel.closest('tr'); if(tr){ tr.classList.remove('att-row-present','att-row-absent','att-row-excused'); if(val) tr.classList.add('att-row-'+val); }
          const root = sel.closest('.att-session'); const head = root ? root.querySelector('.att-session-head') : null;
          if(head){
            const adj=(k,d)=>{ const b=head.querySelector('[data-c-'+k+']'); if(b){ const n=parseInt(b.textContent||'0',10)+d; b.textContent = String(Math.max(0,n)); } };
            if(prev==='present') adj('present',-1); else if(prev==='absent') adj('absent',-1); else if(prev==='excused') adj('excused',-1); else adj('none',-1);
            if(val==='present') adj('present',+1); else if(val==='absent') adj('absent',+1); else if(val==='excused') adj('excused',+1); else adj('none',+1);
          }
          document.dispatchEvent(new CustomEvent('msc:attendance:changed',{detail:{sessionId:sid,athleteId:aid,status:val}}));
        }catch(_e){}
      })
      .catch(err=>{ setStatus(err.message||'Błąd',true); load(); });
  });
  document.addEventListener('click', e=>{
    const b=e.target.closest('[data-att-nav]'); if(!b) return; e.preventDefault();
    const act=b.getAttribute('data-att-nav');
    if(act==='prev'){ current.setDate(current.getDate()-1); }
    else if(act==='next'){ current.setDate(current.getDate()+1); }
    else if(act==='today'){ current=new Date(); current.setHours(0,0,0,0); }
    load();
  });
  try{ document.dispatchEvent(new CustomEvent('msc:view:attendance')); }catch(_e){}
  load();
})();