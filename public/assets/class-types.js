(function(){
  const C = window.MSC_CLASS_TYPES || {}; if(!C.root) return;
  const ROOT = C.root.replace(/\/?$/, '/');
  const NONCE = C.nonce;
  const listBox = document.getElementById('msc-ct-list');
  const form = document.getElementById('msc-ct-new');
  const formStatus = document.getElementById('msc-ct-new-status');
  const tpl = document.getElementById('msc-ct-row-tpl');

  // Cache użytkowników aby uniknąć wielokrotnych requestów
  const userCache = {
    coach: null,
    participant: null,
    timestamp: {}
  };
  const CACHE_TTL = 30000; // 30 sekund

  function setStatus(el,msg,err){ if(!el) return; el.textContent=msg||''; el.className='msc-status'+(err?' msc-error':''); }
  
  async function api(path, opts={}){
    const o = Object.assign({headers:{'X-CSRF-TOKEN':NONCE,'Accept':'application/json'}}, opts);
    if(o.body && !(o.body instanceof FormData)){
      o.headers['Content-Type']='application/json';
    }
    const res = await fetch(ROOT+path, o);
    if(!res.ok){ let m=res.status+" "+res.statusText; try{ const j=await res.json(); if(j.message) m=j.message; }catch{} throw new Error(m); }
    try { return await res.json(); } catch { return null; }
  }

  async function load(){
    if(!listBox) return;
    listBox.innerHTML='<p style="color: #888;">Ładowanie...</p>';
    try{
      const rows = await api('groups');
      if(!Array.isArray(rows) || !rows.length){ listBox.innerHTML='<p style="color: #888;">Brak grup. Dodaj pierwszą grupę powyżej.</p>'; return; }
      listBox.innerHTML='';
      rows.forEach(r=> listBox.appendChild(renderRow(r)));
      // Wyczyść cache użytkowników po odświeżeniu list
      userCache.coach = null;
      userCache.participant = null;
    }catch(e){ listBox.innerHTML='<p class="msc-error">'+(e.message||'Błąd ładowania')+'</p>'; }
  }

  function renderRow(r){
    if(!tpl) {
      // Fallback jeśli template nie istnieje
      const div = document.createElement('div');
      div.className = 'msc-ct-row';
      div.dataset.id = r.id;
      div.innerHTML = `
        <div class="msc-ct-row-header">
          <span class="msc-ct-color" style="background: ${r.color || '#888'}"></span>
          <span class="msc-ct-name">${r.name}</span>
          <span class="msc-ct-code">${r.code || ''}</span>
          <span class="msc-ct-cap">max: ${r.capacity || 15}</span>
        </div>
        <div class="msc-ct-description">${r.description || ''}</div>
        <div class="msc-ct-details">
          <div class="msc-ct-coaches" data-coaches>Trenerzy: ...</div>
          <div class="msc-ct-members" data-members>Uczestnicy: ...</div>
        </div>
        <div class="msc-ct-row-actions">
          <button type="button" class="msc-btn-small msc-btn-gold-outline" data-act="edit">✏️ Edytuj</button>
          <button type="button" class="msc-btn-small msc-btn-outline" data-act="add-coach">+ Trener</button>
          <button type="button" class="msc-btn-small msc-btn-outline" data-act="add-member">+ Uczestnik</button>
          <button type="button" class="msc-btn-small msc-btn-danger" data-act="delete">Usuń</button>
        </div>
      `;
      loadCoaches(r.id, div.querySelector('[data-coaches]'));
      loadMembers(r.id, div.querySelector('[data-members]'));
      return div;
    }
    
    const node = tpl.content.firstElementChild.cloneNode(true);
    node.dataset.id = r.id;
    // Store full data for editing
    node.dataset.name = r.name || '';
    node.dataset.color = r.color || '#f59e0b';
    node.dataset.capacity = r.capacity || 15;
    node.dataset.description = r.description || '';
    
    const nameEl = node.querySelector('[data-name]');
    if(nameEl) nameEl.textContent = r.name;
    
    const codeEl = node.querySelector('[data-code]');
    if(codeEl) codeEl.textContent = r.code || '';
    
    const capEl = node.querySelector('[data-capacity]');
    if(capEl) capEl.textContent = 'max: ' + (r.capacity || 15);
    
    const colorEl = node.querySelector('[data-color]');
    if(colorEl) colorEl.style.background = r.color || '#888';
    
    const descEl = node.querySelector('[data-description]');
    if(descEl) descEl.textContent = r.description || '';
    
    const coachesEl = node.querySelector('[data-coaches]');
    const membersEl = node.querySelector('[data-members]');
    
    if(coachesEl) loadCoaches(r.id, coachesEl);
    if(membersEl) loadMembers(r.id, membersEl);
    
    return node;
  }

  async function loadCoaches(groupId, host){
    if(!host) return;
    try{ 
      const arr = await api('groups/'+groupId+'/coaches');
      if(!Array.isArray(arr) || !arr.length){ host.textContent='Trenerzy: brak'; return; }
      host.innerHTML = 'Trenerzy: '+arr.map(c=>'<button type="button" class="msc-badge msc-rem" title="Usuń" data-uid="'+c.user_id+'">'+(c.display_name||c.user_login||c.user_id)+'</button>').join(' ');
    }catch{ host.textContent='Trenerzy: —'; }
  }

  async function loadMembers(groupId, host){
    if(!host) return;
    try{ 
      const arr = await api('groups/'+groupId+'/members');
      if(!Array.isArray(arr) || !arr.length){ host.textContent='Uczestnicy: brak'; return; }
      host.innerHTML = 'Uczestnicy: '+arr.map(m=>{
        const label = (m.display_name || m.user_login || m.athlete_id);
        return '<button type="button" class="msc-badge msc-rem" title="Usuń" data-aid="'+m.athlete_id+'">'+label+'</button>';
      }).join(' ');
    }catch{ host.textContent='Uczestnicy: —'; }
  }

  if(form){
    // Sync capacity slider with output
    const cap = form.querySelector('input[name="capacity"]');
    const capOut = document.getElementById('ct-cap-out');
    if(cap && capOut){
      const sync=()=> { capOut.textContent = cap.value; };
      cap.addEventListener('input', sync);
    }
    
    form.addEventListener('submit', async e=>{
      e.preventDefault();
      const fd = new FormData(form);
      const code = (fd.get('code')||'').toString().trim();
      const name = (fd.get('name')||'').toString().trim();
      const color = fd.get('color');
      const capacityRaw = fd.get('capacity');
      const capacity = capacityRaw? parseInt(capacityRaw,10): 15;
      const description = (fd.get('description')||'').toString().trim();
      
      if(!code || !name){ setStatus(formStatus,'Wypełnij kod i nazwę', true); return; }
      setStatus(formStatus,'Zapisywanie...');
      try{
        await api('groups',{method:'POST', body: JSON.stringify({code, name, color, capacity, description})});
        setStatus(formStatus,'✓ Dodano', false);
        form.reset();
        if(cap && capOut){ cap.value = '15'; capOut.textContent='15'; }
        load();
      }catch(err){ setStatus(formStatus, err.message||'Błąd', true); }
    });
  }

  // Delegacja akcji (tylko lista)
  listBox && listBox.addEventListener('click', e=>{
    const row = e.target.closest('.msc-ct-row'); if(!row) return; const id=row.dataset.id;
    if(e.target.matches('[data-act="delete"]')){
      if(confirm('Usunąć grupę wraz z trenerami, uczestnikami i sesjami?')){
        api('groups/'+id,{method:'DELETE'})
          .then(()=> load())
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(e.target.matches('[data-act="edit"]')){
      injectEditForm(row, id);
    } else if(e.target.matches('[data-act="add-coach"]')){
      injectInlineForm(row, id, 'coach');
    } else if(e.target.matches('[data-act="add-member"]')){
      injectInlineForm(row, id, 'member');
    } else if(e.target.matches('.msc-ct-coaches .msc-rem')){
      const uid=e.target.dataset.uid; if(uid && confirm('Usunąć trenera '+uid+'?')){
        api('groups/'+id+'/coaches/'+uid,{method:'DELETE'})
          .then(()=> load())
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(e.target.matches('.msc-ct-members .msc-rem')){
      const aid=e.target.dataset.aid; if(aid && confirm('Usunąć uczestnika '+aid+'?')){
        api('groups/'+id+'/members/'+aid,{method:'DELETE'})
          .then(()=> load())
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(e.target.matches('[data-act="save-edit"]')){
      saveEdit(row, id);
    } else if(e.target.matches('[data-act="cancel-edit"]')){
      row.querySelector('.msc-ct-edit-form')?.remove();
    }
  });

  const editTpl = document.getElementById('msc-ct-edit-tpl');
  
  function injectEditForm(row, groupId){
    // Remove existing edit form if any
    row.querySelector('.msc-ct-edit-form')?.remove();
    
    let editNode;
    if(editTpl) {
      editNode = editTpl.content.firstElementChild.cloneNode(true);
    } else {
      editNode = document.createElement('div');
      editNode.className = 'msc-ct-edit-form';
      editNode.innerHTML = `
        <h4 style="margin: 0 0 15px; color: var(--msc-gold);">Edytuj grupę</h4>
        <div class="msc-ct-form-grid">
          <div class="msc-ct-field">
            <label>Nazwa</label>
            <input type="text" name="name" maxlength="160">
          </div>
          <div class="msc-ct-field">
            <label>Kolor</label>
            <input type="color" name="color">
          </div>
          <div class="msc-ct-field">
            <label>Pojemność: <output class="edit-cap-out">15</output></label>
            <input type="range" name="capacity" min="1" max="60" class="msc-range">
          </div>
          <div class="msc-ct-field msc-ct-desc-field">
            <label>Opis</label>
            <textarea name="description" maxlength="1000" rows="2" placeholder="Opis grupy..."></textarea>
          </div>
        </div>
        <div class="msc-ct-edit-actions">
          <button type="button" class="msc-btn-gold" data-act="save-edit">Zapisz</button>
          <button type="button" class="msc-btn-outline" data-act="cancel-edit">Anuluj</button>
        </div>
      `;
    }
    
    // Fill in current values
    const nameInput = editNode.querySelector('input[name="name"]');
    const colorInput = editNode.querySelector('input[name="color"]');
    const capacityInput = editNode.querySelector('input[name="capacity"]');
    const descInput = editNode.querySelector('textarea[name="description"]');
    const capOut = editNode.querySelector('.edit-cap-out');
    
    if(nameInput) nameInput.value = row.dataset.name || '';
    if(colorInput) colorInput.value = row.dataset.color || '#f59e0b';
    if(capacityInput) {
      capacityInput.value = row.dataset.capacity || 15;
      if(capOut) capOut.textContent = capacityInput.value;
      capacityInput.addEventListener('input', ()=> capOut && (capOut.textContent = capacityInput.value));
    }
    if(descInput) descInput.value = row.dataset.description || '';
    
    row.appendChild(editNode);
  }
  
  async function saveEdit(row, groupId){
    const editForm = row.querySelector('.msc-ct-edit-form');
    if(!editForm) return;
    
    const nameInput = editForm.querySelector('input[name="name"]');
    const colorInput = editForm.querySelector('input[name="color"]');
    const capacityInput = editForm.querySelector('input[name="capacity"]');
    const descInput = editForm.querySelector('textarea[name="description"]');
    
    const data = {};
    if(nameInput) data.name = nameInput.value.trim();
    if(colorInput) data.color = colorInput.value;
    if(capacityInput) data.capacity = parseInt(capacityInput.value, 10);
    if(descInput) data.description = descInput.value.trim();
    
    try{
      await api('groups/'+groupId, {method:'PUT', body: JSON.stringify(data)});
      load();
    }catch(err){
      alert(err.message || 'Błąd zapisu');
    }
  }

  function openCoachDialog(groupId){} // obsolete

  function openMemberDialog(groupId){} // obsolete

  function injectInlineForm(row, groupId, kind){
    // kind: 'coach' | 'member'
    if(row.querySelector('.msc-inline-add-'+kind)){
      row.querySelector('.msc-inline-add-'+kind).remove(); return;
    }
    const wrap=document.createElement('div'); wrap.className='msc-inline-add-'+kind; wrap.style.marginTop='6px';
    wrap.innerHTML='<form class="msc-inline-add-form" style="display:flex;flex-wrap:wrap;align-items:center;gap:4px;">'
      +'<input type="text" placeholder="Szukaj..." style="padding:4px 6px;flex:1 1 160px;" data-search>'
      +'<select data-user style="padding:4px 6px;flex:1 1 200px; min-width:200px;"><option value="">Lista...</option></select>'
      +'<button type="submit" style="padding:4px 10px;">Dodaj</button>'
      +'<button type="button" data-close style="padding:4px 8px;">×</button>'
      +'<span class="msc-status" data-st style="min-width:70px;"></span>'
      +'</form>';
    row.appendChild(wrap);
    const f=wrap.querySelector('form'); const search=f.querySelector('[data-search]'); const sel=f.querySelector('[data-user]'); const st=f.querySelector('[data-st]');
    const typeParam = kind==='coach' ? 'coach' : 'participant';
    let timer=null;
    
    function loadUsers(q){
      // Sprawdź cache jeśli brak wyszukiwania
      if(!q && userCache[typeParam] && (Date.now() - (userCache.timestamp[typeParam]||0)) < CACHE_TTL){
        populateSelect(userCache[typeParam]);
        return;
      }
      
      st.textContent='...';
      const qs = new URLSearchParams(); qs.set('type', typeParam); if(q) qs.set('s', q); qs.set('limit','40');
        fetch(ROOT+'users?'+qs.toString(), {headers:{'X-CSRF-TOKEN':NONCE,'Accept':'application/json'}})
          .then(r=>r.ok?r.json():Promise.reject(new Error('HTTP '+r.status)))
          .then(list=>{
            // Zapisz do cache tylko gdy brak filtra
            if(!q){
              userCache[typeParam] = list;
              userCache.timestamp[typeParam] = Date.now();
            }
            populateSelect(list);
          })
        .catch(e=>{ st.textContent=e.message||'Błąd'; });
    }
    
    function populateSelect(list){
      sel.innerHTML='<option value="">Wybierz...</option>';
      const filtered = list.filter(u=> typeParam==='participant'? !u.is_admin : u.is_admin );
      filtered.forEach(u=> sel.innerHTML += '<option value="'+u.id+'">'+(u.display_name||u.user_login)+'</option>');
      if(!filtered.length){ st.textContent='Brak'; }
      else st.textContent='';
    }
    
    loadUsers('');
    search.addEventListener('input', ()=>{ clearTimeout(timer); timer=setTimeout(()=> loadUsers(search.value.trim()), 500); });
    f.addEventListener('submit', ev=>{
      ev.preventDefault();
      const idVal = parseInt(sel.value,10); if(!idVal){ st.textContent='Wybierz'; return; }
      st.textContent='Zapisywanie...';
      const endpoint = kind==='coach' ? 'coaches' : 'members';
      const fieldName = kind==='coach' ? 'user_id' : 'athlete_id';
      api('groups/'+groupId+'/'+endpoint,{method:'POST', body: JSON.stringify({[fieldName]: idVal})})
        .then(()=>{ st.textContent='OK'; setTimeout(()=>{ load(); }, 300); })
        .catch(err=> st.textContent=err.message||'Błąd');
    });
    f.querySelector('[data-close]').addEventListener('click', ()=> wrap.remove());
  }

  // Initial signal in case load is delayed
  try{ document.dispatchEvent(new CustomEvent('msc:view:class-types')); }catch(_e){}
  load();
})();