(function(){
  const C = window.MSC_PAYMENTS||{}; if(!C.root) return;
  const ROOT=(C.root||'').replace(/\/?$/,'/'); const NONCE=C.nonce||''; const IS_ADMIN=(Number(C.isAdmin)===1);
  const body=document.getElementById('msc-pay-body'); const statusEl=document.getElementById('msc-pay-status');
  const setStatus=(m,err)=>{ if(statusEl){ statusEl.textContent=m||''; statusEl.className= err?'msc-error':'msc-status'; } };
  async function api(path,method='GET',data,headers){
    const res=await fetch(ROOT+path,{method,headers:Object.assign({'Accept':'application/json','X-WP-Nonce':NONCE,'Content-Type':'application/json'},headers||{}),body:data?JSON.stringify(data):undefined});
    if(!res.ok){ let t=res.statusText; try{const j=await res.json(); if(j.message) t=j.message;}catch{} throw new Error(t);} return res.status===204?{}:await res.json();
  }
  function renderForm(){
    const wrap=document.createElement('div');
    wrap.innerHTML=`<form id="msc-pay-form" class="msc-form">
      <label class="msc-field">Wiadomość (opcjonalnie)
        <textarea id="msc-pay-msg" rows="3" placeholder="Np. za zajęcia w październiku"></textarea>
      </label>
      <label class="msc-field">Załącznik (PDF/JPG/PNG)
        <input type="file" id="msc-pay-file" accept="application/pdf,image/*" />
      </label>
      <button type="submit" id="msc-pay-send" class="msc-btn msc-btn-primary">Wyślij potwierdzenie</button>
    </form>`;
    // basic uploader: use WP media endpoint to create attachment, then POST confirmation with attachment_id
    wrap.addEventListener('submit', async (e)=>{
      e.preventDefault(); setStatus('Wysyłanie...');
      const btn=document.getElementById('msc-pay-send'); if(btn){ btn.disabled=true; }
      const fileEl=document.getElementById('msc-pay-file'); const f=fileEl && fileEl.files && fileEl.files[0];
      let attachmentId=null;
      try{
        if(f){
          const fd=new FormData(); fd.append('file', f, f.name);
          const core = (C.wpRoot||'').replace(/\/?$/,'/');
          const up = await fetch(core+'media', {method:'POST', headers:{'X-WP-Nonce':NONCE}, body:fd});
          if(!up.ok){ let m=up.statusText; try{const j=await up.json(); if(j.message) m=j.message;}catch{};
            if(up.status===401||up.status===403){ m='Brak uprawnień do wgrywania plików. Zaloguj się ponownie lub skontaktuj się z administratorem.'; }
            throw new Error(m);
          }
          const j = await up.json(); attachmentId = j.id;
        }
        const msg=(document.getElementById('msc-pay-msg')||{}).value||'';
        await api('payments/confirmations','POST',{message:msg||null, attachment_id:attachmentId||null});
        setStatus('Wysłano.'); (document.getElementById('msc-pay-form')).reset();
      }catch(err){ setStatus(err.message||'Błąd',true); }
      finally{ if(btn){ btn.disabled=false; } }
    });
    return wrap;
  }
  function row(c){ const a = c.attachment_id? `<a href="${(window.wp||{}).media? '#' : ''}" data-att-id="${c.attachment_id}">Załącznik #${c.attachment_id}</a>` : '<span style="opacity:.7">(brak)</span>'; return `<tr><td>${c.id}</td><td>${c.user_id}</td><td>${c.status}</td><td>${c.created_at}</td><td>${a}</td><td><button class="msc-btn msc-btn-ghost" data-act="approve" data-id="${c.id}">Akceptuj</button> <button class="msc-btn msc-btn-ghost" data-act="reject" data-id="${c.id}">Odrzuć</button> <button class="msc-btn msc-btn-danger" data-act="delete" data-id="${c.id}">Usuń</button></td></tr>`; }
  async function renderAdmin(){
    setStatus('Ładowanie...');
    try{
      const list = await api('payments/confirmations?limit=200');
      const tbl=document.createElement('table'); tbl.className='msc-table';
      tbl.innerHTML='<thead><tr><th>ID</th><th>User</th><th>Status</th><th>Data</th><th>Plik</th><th>Akcje</th></tr></thead><tbody></tbody>';
      const tb=tbl.querySelector('tbody');
      (list||[]).forEach(c=>{ const tr=document.createElement('tr'); tr.innerHTML=row(c); tb.appendChild(tr); });
      body.innerHTML=''; body.appendChild(tbl); setStatus(list&&list.length? `Zgłoszeń: ${list.length}` : 'Brak zgłoszeń.');
    }catch(err){ setStatus(err.message||'Błąd',true); }
  }
  document.addEventListener('click', async (e)=>{
    const b=e.target.closest('[data-act]'); if(!b || !IS_ADMIN) return; e.preventDefault();
    const id=Number(b.getAttribute('data-id')); const act=b.getAttribute('data-act');
    try{ 
      if(act==='delete'){
        setStatus('Usuwanie...'); await fetch((ROOT+'payments/confirmations/'+id),{method:'DELETE', headers:{'X-WP-Nonce':NONCE}});
        setStatus('Usunięto.'); renderAdmin();
      } else {
        setStatus('Aktualizowanie...'); await api('payments/confirmations/'+id,'PATCH',{status: act==='approve'?'approved':'rejected'}); setStatus('Zmieniono.'); renderAdmin();
      }
    }catch(err){ setStatus(err.message||'Błąd',true); }
  });
  // init
  // Signal active view for background tuning
  try{ document.dispatchEvent(new CustomEvent('msc:view:payments')); }catch(_e){}
  if(IS_ADMIN){ renderAdmin(); } else { body.innerHTML=''; body.appendChild(renderForm()); }
})();