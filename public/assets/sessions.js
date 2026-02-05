// Simplified Sessions panel JS (title + date + time)
(function(){
  const C = window.MSC_SESSIONS || {};
  const flatRoot = C.root || (C.rest && C.rest.root) || '';
  if(!flatRoot) return;
  const ROOT = flatRoot.replace(/\/?$/, '/').replace(/\/wp-json\/?$/,'/wp-json/msc/v1/');
  const NONCE = C.nonce || (C.rest && C.rest.nonce) || '';
  const $=(q,c=document)=>c.querySelector(q);

  // Elements
  const body=$('#msc-ses-body');
  const stat=$('#msc-ses-status');
  const formWrap=$('#msc-ses-form-wrap');
  const form=$('#msc-ses-form');
  const formStat=$('#msc-ses-form-status');
  const idEl=$('#msc-ses-id');
  const titleEl=$('#msc-ses-title');
  const dateEl=$('#msc-ses-date');
  const timeFromEl=$('#msc-ses-time-from');
  const timeToEl=$('#msc-ses-time-to');
  const coachEl=$('#msc-ses-coach');
  const stEl=$('#msc-ses-stat');
  const fromEl=$('#msc-ses-from');
  const toEl=$('#msc-ses-to');
  const filterStatusEl=$('#msc-ses-filter-status');
  const btnFilter=$('#msc-ses-filter');
  const btnNew=$('#msc-ses-new');
  const btnExport=$('#msc-ses-export');
  const btnCancelForm=$('#msc-ses-cancel-form');
  // Attendance
  const attWrap=$('#msc-ses-attendance');
  const attBody=$('#msc-ses-attendance-body');
  const attStatus=$('#msc-ses-attendance-status');
  const attClose=$('#msc-ses-attendance-close');
  const attMeta=$('#msc-ses-attendance-meta');
  let attSessionId=null;

  const I=(k)=> (C.i18n && C.i18n[k]) ? C.i18n[k] : k;
  document.querySelectorAll('[data-i18n]').forEach(el=>{ const key=el.getAttribute('data-i18n'); if(key && C.i18n && C.i18n[key]) el.textContent=C.i18n[key]; });

  function isoDate(d){ return d.toISOString().slice(0,10); }
  const today=new Date();
  if(fromEl && !fromEl.value) fromEl.value=isoDate(today);
  if(toEl && !toEl.value){ const x=new Date(today); x.setDate(x.getDate()+7); toEl.value=isoDate(x); }

  function setStatus(m,err=false){ if(!stat) return; stat.textContent=m||''; stat.className=err?'msc-error':'msc-status'; }
  function setFormStatus(m,err=false){ if(!formStat) return; formStat.textContent=m||''; formStat.className=err?'msc-error':'msc-status'; }
  function setAttStatus(m,err=false){ if(!attStatus) return; attStatus.textContent=m||''; attStatus.className=err?'msc-error':'msc-status'; }

  async function api(path, method='GET', data){
    const opt={method, headers:{'Accept':'application/json','X-WP-Nonce':NONCE}};
    if(data){ opt.headers['Content-Type']='application/json'; opt.body=JSON.stringify(data); }
    const res=await fetch(ROOT+path,opt); if(!res.ok){ let msg=res.statusText; try{const j=await res.json(); if(j.message) msg=j.message;}catch{} throw new Error(msg); }
    if(res.status===204) return null; try{return await res.json();}catch{return null;}
  }

  function openForm(edit=false,row=null){
    if(!formWrap) return; formWrap.style.display='block'; setFormStatus('');
    if(edit && row){
      $('#msc-ses-form-wrap h3').textContent=I('edit')+' '+I('title').toLowerCase();
      idEl.value=row.id; titleEl.value=row.title||'';
      try{ if(row.starts_at){ dateEl.value=row.starts_at.slice(0,10); timeFromEl.value=row.starts_at.slice(11,16);} if(row.ends_at){ timeToEl.value=row.ends_at.slice(11,16);} }catch{}
      coachEl.value=row.coach||''; stEl.value=row.status||'scheduled';
    } else {
      $('#msc-ses-form-wrap h3').textContent=I('newTitle');
      idEl.value=''; titleEl.value=''; dateEl.value=''; timeFromEl.value=''; timeToEl.value=''; coachEl.value=''; stEl.value='scheduled';
      // Domyślne wartości: dziś + najbliższa pełna godzina i +1h
      try {
        const now=new Date();
        const startH = now.getMinutes()>30? now.getHours()+1 : now.getHours();
        now.setHours(startH,0,0,0);
        const end=new Date(now); end.setHours(now.getHours()+1);
        const pad=n=>String(n).padStart(2,'0');
        dateEl.value=`${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}`;
        timeFromEl.value=`${pad(now.getHours())}:00`;
        timeToEl.value=`${pad(end.getHours())}:00`;
      }catch{}
    }
  }
  function closeForm(){ if(formWrap) formWrap.style.display='none'; }

  async function loadList(){
    setStatus(I('loading')+'...');
    if(body) body.innerHTML='<tr><td colspan="7">'+I('loading')+'...</td></tr>';
    const params=[];
    if(fromEl && fromEl.value) params.push('from='+encodeURIComponent(fromEl.value));
    if(toEl && toEl.value) params.push('to='+encodeURIComponent(toEl.value));
    if(filterStatusEl && filterStatusEl.value) params.push('status='+encodeURIComponent(filterStatusEl.value));
    try{
      const rows=await api('sessions'+(params.length?('?'+params.join('&')):''));
      renderList(rows||[]);
      setStatus(rows && rows.length? I('sessionsCount').replace('%d', rows.length) : I('none'));
    }catch(e){ setStatus(e.message||I('error'),true); }
  }

  function renderList(rows){
    if(!body) return; body.innerHTML='';
    if(!rows.length){ body.innerHTML='<tr><td colspan="7">'+I('noneShort')+'</td></tr>'; return; }
    const frag=document.createDocumentFragment();
    rows.forEach(r=>{
      const tr=document.createElement('tr');
      const statusTag = `<span class="msc-tag msc-tag-${r.status}">${r.status}</span>`;
      tr.innerHTML=`<td>${r.id}</td><td>${r.title||''}</td><td>${r.starts_at}</td><td>${r.ends_at}</td><td>${statusTag}</td><td>${r.coach||''}</td><td>
        <button class="button" data-edit="${r.id}">${I('edit')}</button> <button class="button" data-copy="${r.id}">${I('copySession')}</button> <button class="button" data-attend="${r.id}">${I('attendance')}</button> <button class="button" data-cancel="${r.id}">${I('cancel')}</button> <button class="button" data-del="${r.id}">${I('delete')}</button>
      </td>`;
      tr.dataset.row=JSON.stringify(r);
      frag.appendChild(tr);
    });
    body.appendChild(frag);
  }

  async function submitForm(ev){
    ev.preventDefault(); setFormStatus(I('saving')+'...');
    const date=dateEl.value.trim(); const tf=timeFromEl.value.trim(); const tt=timeToEl.value.trim(); const title=titleEl.value.trim();
    if(!date||!tf||!tt||!title){ setFormStatus(I('requiredFields'),true); return; }
    const starts_at=`${date} ${tf}:00`; const ends_at=`${date} ${tt}:00`;
    const payload={ title, starts_at, ends_at, coach: coachEl.value.trim()||null, status: stEl.value };
    const id=idEl.value? parseInt(idEl.value,10):0;
    try{
      if(id){ await api('sessions/'+id,'PUT',payload); setFormStatus(I('updated')); }
      else { await api('sessions','POST',payload); setFormStatus(I('created')); }
      document.dispatchEvent(new CustomEvent('msc:sessions:changed'));
      loadList(); setTimeout(()=>closeForm(),600);
    }catch(e){ setFormStatus(e.message||I('error'),true); }
  }

  async function cancelSession(id){ if(!confirm(I('confirmCancel'))) return; try{ await api('sessions/'+id+'/cancel','POST'); document.dispatchEvent(new CustomEvent('msc:sessions:changed')); loadList(); }catch(e){ alert(e.message||I('error')); } }
  async function deleteSession(id){ if(!confirm(I('confirmDelete'))) return; try{ await api('sessions/'+id,'DELETE'); document.dispatchEvent(new CustomEvent('msc:sessions:changed')); loadList(); }catch(e){ alert(e.message||I('error')); } }

  function openAttendance(row){ if(!attWrap) return; attSessionId=row.id; attMeta.textContent=`${row.title||I('title')} | ${row.starts_at}`; attWrap.style.display='block'; loadAttendance(); }
  function closeAttendance(){ if(attWrap){ attWrap.style.display='none'; attBody&&(attBody.innerHTML=''); attSessionId=null; } }
  async function loadAttendance(){ if(!attSessionId) return; setAttStatus(I('loading')); attBody.innerHTML='<tr><td colspan="3">'+I('loading')+'...</td></tr>'; try{ const rows=await api('sessions/'+attSessionId+'/participants'); renderAttendance(rows||[]); setAttStatus(rows&&rows.length? I('participants')+': '+rows.length : I('noParticipants')); }catch(e){ setAttStatus(e.message||I('errorAttendance'),true);} }
  function renderAttendance(rows){ if(!attBody) return; attBody.innerHTML=''; if(!rows.length){ attBody.innerHTML='<tr><td colspan="3">'+I('noParticipants')+'</td></tr>'; return; } const frag=document.createDocumentFragment(); rows.forEach(r=>{ const tr=document.createElement('tr'); const badge=`<span class="msc-presence-badge ${r.checked?'msc-present':'msc-absent'}">${r.checked?I('present'):I('absent')}</span>`; tr.innerHTML=`<td>${(r.last_name||'')+' '+(r.first_name||'')}</td><td>${badge}</td><td><button class="button" data-toggle-att="${r.athlete_id}" data-present="${r.checked?1:0}">${r.checked?I('markAbsent'):I('markPresent')}</button></td>`; frag.appendChild(tr); }); attBody.appendChild(frag); }

  function copySession(row){ openForm(false,null); if(!row) return; titleEl.value=row.title||''; coachEl.value=row.coach||''; stEl.value='scheduled'; try{ const start=new Date(row.starts_at.replace(' ','T')); const end=new Date(row.ends_at.replace(' ','T')); start.setDate(start.getDate()+1); end.setDate(end.getDate()+1); const pad=n=>String(n).padStart(2,'0'); const dF=d=>`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`; const tF=d=>`${pad(d.getHours())}:${pad(d.getMinutes())}`; dateEl.value=dF(start); timeFromEl.value=tF(start); timeToEl.value=tF(end);}catch{} setFormStatus(I('copyPrefill')); }
  function exportCsv(){ if(!body) return; setStatus(I('exporting')); const rows=[...body.querySelectorAll('tr')].map(tr=>{ try{return JSON.parse(tr.dataset.row||'');}catch{return null;} }).filter(Boolean); if(!rows.length){ setStatus(I('none')); return; } const headers=['id','title','starts_at','ends_at','status','coach']; const csv=[headers.join(',')]; rows.forEach(r=>{ const line=[r.id,r.title||'',r.starts_at,r.ends_at,r.status,r.coach||'']; csv.push(line.map(v=>`"${String(v).replace(/"/g,'""')}"`).join(',')); }); const blob=new Blob([csv.join('\n')],{type:'text/csv;charset=utf-8;'}); const a=document.createElement('a'); a.href=URL.createObjectURL(blob); a.download='sessions.csv'; document.body.appendChild(a); a.click(); setTimeout(()=>{ URL.revokeObjectURL(a.href); a.remove(); setStatus(''); },400); }

  function markAll(present){ if(!attBody) return; const buttons=[...attBody.querySelectorAll('[data-toggle-att]')]; if(!buttons.length) return; setAttStatus(I('batchUpdating')); (async()=>{ for(const b of buttons){ const cur=parseInt(b.getAttribute('data-present'),10)===1; if(cur!==present){ await toggleAttendance(parseInt(b.dataset.toggleAtt,10), !cur); } } loadAttendance(); })(); }
  async function toggleAttendance(aid,present){ if(!attSessionId) return; setAttStatus(I('updating')); try{ await api('checkins/toggle','POST',{session_id:attSessionId, athlete_id:aid, present:!present}); loadAttendance(); }catch(e){ setAttStatus(e.message||I('errorAttendance'),true);} }

  document.addEventListener('click', e=>{
    if(e.target===btnFilter){ e.preventDefault(); loadList(); }
    if(e.target===btnNew){ e.preventDefault(); openForm(false,null); }
    if(e.target===btnCancelForm){ e.preventDefault(); closeForm(); }
    const editBtn=e.target.closest('[data-edit]'); if(editBtn){ const tr=editBtn.closest('tr'); let row=null; try{ row=JSON.parse(tr.dataset.row||'{}'); }catch{} openForm(true,row); }
    const cancelBtn=e.target.closest('[data-cancel]'); if(cancelBtn){ cancelSession(parseInt(cancelBtn.dataset.cancel,10)); }
    const delBtn=e.target.closest('[data-del]'); if(delBtn){ deleteSession(parseInt(delBtn.dataset.del,10)); }
    const attBtn=e.target.closest('[data-attend]'); if(attBtn){ const tr=attBtn.closest('tr'); let row=null; try{ row=JSON.parse(tr.dataset.row||'{}'); }catch{} if(row) openAttendance(row); }
    const copyBtn=e.target.closest('[data-copy]'); if(copyBtn){ const tr=copyBtn.closest('tr'); let row=null; try{ row=JSON.parse(tr.dataset.row||'{}'); }catch{} copySession(row); }
    const toggleAtt=e.target.closest('[data-toggle-att]'); if(toggleAtt){ toggleAttendance(parseInt(toggleAtt.dataset.toggleAtt,10), parseInt(toggleAtt.dataset.present,10)===1); }
  });
  btnExport && btnExport.addEventListener('click', e=>{ e.preventDefault(); exportCsv(); });
  if(attWrap){ const tools=document.createElement('div'); tools.style.margin='8px 0'; tools.innerHTML=`<button class="msc-btn-outline" data-att-all="1">${I('markAllPresent')}</button> <button class="msc-btn-outline" data-att-all="0">${I('clearAll')}</button>`; attWrap.insertBefore(tools, attWrap.querySelector('table')); tools.addEventListener('click', ev=>{ const allBtn=ev.target.closest('[data-att-all]'); if(allBtn){ markAll(allBtn.getAttribute('data-att-all')==='1'); } }); }
  attClose && attClose.addEventListener('click', e=>{ e.preventDefault(); closeAttendance(); });
  form && form.addEventListener('submit', submitForm);

  loadList();
})();
