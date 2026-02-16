(function(){
  const C = window.MSC_CLASS_TYPES || {}; 
  if(!C.root) {
    console.warn('[MSC GROUPS] Missing MSC_CLASS_TYPES config');
  }
  const ROOT = (C.root || '/api/').replace(/\/?$/, '/');
  const NONCE = C.nonce || '';
  const listBox = document.getElementById('msc-ct-list');
  const form = document.getElementById('msc-ct-new');
  const formStatus = document.getElementById('msc-ct-new-status');
  const tpl = document.getElementById('msc-ct-row-tpl');
  const typeSelect = document.getElementById('ct-type');

  const userCache = {coach: null, participant: null, timestamp: {}};
  const CACHE_TTL = 30000;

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

  async function loadClassTypes(){
    if(!typeSelect) return;
    try {
      const types = await api('class-types');
      typeSelect.innerHTML = '<option value="">— Wybierz typ zajęć —</option>';
      if(Array.isArray(types) && types.length) {
        types.forEach(t => {
          const opt = document.createElement('option');
          opt.value = t.id;
          opt.textContent = t.name;
          typeSelect.appendChild(opt);
        });
      } else {
        typeSelect.innerHTML = '<option value="">Brak typów - dodaj najpierw typ</option>';
      }
    } catch(e) {
      typeSelect.innerHTML = '<option value="">Błąd ładowania typów</option>';
    }
  }

  async function load(){
    if(!listBox) return;
    listBox.innerHTML='<p style="color: #888;">Ładowanie...</p>';
    try{
      const rows = await api('groups');
      if(!Array.isArray(rows) || !rows.length){ listBox.innerHTML='<p style="color: #888;">Brak grup. Dodaj pierwszą grupę powyżej.</p>'; return; }
      listBox.innerHTML='';
      rows.forEach(r=> listBox.appendChild(renderRow(r)));
      userCache.coach = null;
      userCache.participant = null;
    }catch(e){ listBox.innerHTML='<p class="msc-error">'+(e.message||'Błąd ładowania')+'</p>'; }
  }

  function renderRow(r){
    const node = tpl.content.firstElementChild.cloneNode(true);
    node.dataset.id = r.id;
    node.dataset.name = r.name || '';
    node.dataset.code = r.code || '';
    node.dataset.color = r.color || '#f59e0b';
    node.dataset.capacity = r.capacity || 15;
    node.dataset.description = r.description || '';
    node.dataset.classTypeId = r.class_type_id || '';
    
    const nameEl = node.querySelector('[data-name]');
    if(nameEl) nameEl.textContent = r.name;
    
    const codeEl = node.querySelector('[data-code]');
    if(codeEl) codeEl.textContent = r.code || '';
    
    const typeEl = node.querySelector('[data-type]');
    if(typeEl) typeEl.textContent = r.class_type_name || 'brak typu';
    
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
    
    // Permission check
    if (C.canDelete === false) {
        const delBtn = node.querySelector('[data-act="delete"]');
        if(delBtn) delBtn.display = 'none'; // Or remove(), but keeping simple
        if(delBtn) delBtn.remove();
    }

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
    const cap = form.querySelector('input[name="capacity"]');
    const capOut = document.getElementById('ct-cap-out');
    if(cap && capOut){
      const sync=()=> { capOut.textContent = cap.value; };
      cap.addEventListener('input', sync);
    }
    
    form.addEventListener('submit', async e=>{
      e.preventDefault();
      const fd = new FormData(form);
      const class_type_id = fd.get('class_type_id');
      const code = (fd.get('code')||'').toString().trim();
      const name = (fd.get('name')||'').toString().trim();
      const color = fd.get('color');
      const capacityRaw = fd.get('capacity');
      const capacity = capacityRaw? parseInt(capacityRaw,10): 15;
      const description = (fd.get('description')||'').toString().trim();
      
      if(!class_type_id){ setStatus(formStatus,'Wybierz typ zajęć', true); return; }
      if(!code || !name){ setStatus(formStatus,'Wypełnij kod i nazwę', true); return; }
      setStatus(formStatus,'Zapisywanie...');
      try{
        await api('groups',{method:'POST', body: JSON.stringify({class_type_id: parseInt(class_type_id), code, name, color, capacity, description})});
        setStatus(formStatus,'✓ Dodano', false);
        form.reset();
        if(cap && capOut){ cap.value = '15'; capOut.textContent='15'; }
        loadClassTypes();
        load();
      }catch(err){ setStatus(formStatus, err.message||'Błąd', true); }
    });
  }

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
      const uid=e.target.dataset.uid; if(uid && confirm('Usunąć trenera?')){
        api('groups/'+id+'/coaches/'+uid,{method:'DELETE'})
          .then(()=> load())
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(e.target.matches('.msc-ct-members .msc-rem')){
      const aid=e.target.dataset.aid; if(aid && confirm('Usunąć uczestnika?')){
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
  
  async function injectEditForm(row, groupId){
    row.querySelector('.msc-ct-edit-form')?.remove();
    const editNode = editTpl.content.firstElementChild.cloneNode(true);
    
    const editTypeSelect = editNode.querySelector('select[name="class_type_id"]');
    try {
      const types = await api('class-types');
      editTypeSelect.innerHTML = '';
      if(Array.isArray(types) && types.length) {
        types.forEach(t => {
          const opt = document.createElement('option');
          opt.value = t.id;
          opt.textContent = t.name;
          if(t.id == row.dataset.classTypeId) opt.selected = true;
          editTypeSelect.appendChild(opt);
        });
      }
    } catch(e) {
      editTypeSelect.innerHTML = '<option value="">Błąd ładowania</option>';
    }
    
    editNode.querySelector('[name="code"]').value = row.dataset.code || '';
    editNode.querySelector('[name="name"]').value = row.dataset.name || '';
    editNode.querySelector('[name="color"]').value = row.dataset.color || '#f59e0b';
    const capInput = editNode.querySelector('[name="capacity"]');
    capInput.value = row.dataset.capacity || 15;
    const capOutput = editNode.querySelector('.edit-cap-out');
    if(capOutput) capOutput.textContent = capInput.value;
    capInput.addEventListener('input', ()=> { if(capOutput) capOutput.textContent = capInput.value; });
    
    editNode.querySelector('[name="description"]').value = row.dataset.description || '';
    row.appendChild(editNode);
  }

  async function saveEdit(row, groupId){
    const form = row.querySelector('.msc-ct-edit-form');
    if(!form) return;
    const fd = new FormData(form);
    const data = {
      class_type_id: parseInt(fd.get('class_type_id')),
      name: fd.get('name'),
      color: fd.get('color'),
      capacity: parseInt(fd.get('capacity')),
      description: fd.get('description')
    };
    try {
      await api('groups/'+groupId, {method:'PUT', body:JSON.stringify(data)});
      load();
    } catch(err) {
      alert(err.message||'Błąd zapisu');
    }
  }

  async function injectInlineForm(row, groupId, type){
    const existing = row.querySelector('.msc-inline-add-form');
    if(existing) { existing.remove(); return; }
    
    const now = Date.now();
    const cacheKey = type === 'coach' ? 'coach' : 'participant';
    
    if(!userCache[cacheKey] || (now - (userCache.timestamp[cacheKey]||0)) > CACHE_TTL){
      try {
        const users = await api('users?type='+(type==='coach'?'coach':'participant'));
        userCache[cacheKey] = Array.isArray(users) ? users : [];
        userCache.timestamp[cacheKey] = now;
      } catch {
        userCache[cacheKey] = [];
      }
    }
    
    const users = userCache[cacheKey] || [];
    const label = type === 'coach' ? 'Dodaj trenerów' : 'Dodaj uczestników';
    const div = document.createElement('div');
    div.className = 'msc-inline-add-form';
    div.innerHTML = `
      <label style="display:block;margin:10px 0 5px;color:#aaa;font-size:0.9rem;">${label}:</label>
      <div style="display:flex;gap:8px;align-items:flex-start;">
        <div style="flex:1;position:relative;">
          <input type="text" class="msc-inline-search" placeholder="Wpisz imię, nazwisko lub email..." 
                 style="width:100%;background:#1a1a1a;border:1px solid #333;color:#fff;padding:8px;border-radius:4px;font-size:0.9rem;">
          <div class="msc-search-results" style="display:none;position:absolute;top:100%;left:0;right:0;background:#1a1a1a;border:1px solid #333;border-top:none;border-radius:0 0 4px 4px;max-height:200px;overflow-y:auto;z-index:100;"></div>
          <div class="msc-selected-users" style="margin-top:8px;display:none;flex-wrap:wrap;gap:6px;"></div>
        </div>
        <button type="button" class="msc-btn-small msc-btn-gold" data-act="save-inline" style="background:var(--msc-gold);color:#000;padding:6px 12px;border:none;border-radius:4px;cursor:pointer;">Dodaj zaznaczonych</button>
        <button type="button" class="msc-btn-small msc-btn-outline" data-act="cancel-inline">Anuluj</button>
      </div>
    `;
    row.appendChild(div);
    
    const input = div.querySelector('.msc-inline-search');
    const resultsBox = div.querySelector('.msc-search-results');
    const selectedBox = div.querySelector('.msc-selected-users');
    const selectedUsers = new Set();
    
    function updateSelectedDisplay() {
      if(selectedUsers.size === 0) {
        selectedBox.style.display = 'none';
        selectedBox.innerHTML = '';
        return;
      }
      selectedBox.style.display = 'flex';
      selectedBox.innerHTML = Array.from(selectedUsers).map(userId => {
        const user = users.find(u => u.id == userId);
        const name = user ? (user.display_name || user.email) : userId;
        return `<span style="background:#2a2a2a;padding:4px 8px;border-radius:4px;color:#fff;font-size:0.85rem;display:flex;align-items:center;gap:4px;">${name}<button type="button" class="remove-user" data-user-id="${userId}" style="background:none;border:none;color:#f59e0b;cursor:pointer;font-size:1rem;line-height:1;padding:0;">×</button></span>`;
      }).join('');
      
      selectedBox.querySelectorAll('.remove-user').forEach(btn => {
        btn.addEventListener('click', () => {
          selectedUsers.delete(btn.dataset.userId);
          updateSelectedDisplay();
        });
      });
    }
    
    input.addEventListener('input', ()=>{
      const query = input.value.trim().toLowerCase();
      if(!query) {
        resultsBox.style.display = 'none';
        resultsBox.innerHTML = '';
        return;
      }
      
      const filtered = users.filter(u => {
        const name = (u.display_name || u.first_name || u.last_name || u.email || '').toLowerCase();
        return name.includes(query);
      });
      
      if(filtered.length === 0) {
        resultsBox.innerHTML = '<div style="padding:8px;color:#888;">Brak wyników</div>';
        resultsBox.style.display = 'block';
        return;
      }
      
      resultsBox.innerHTML = filtered.map(u => {
        const name = u.display_name || u.first_name || u.last_name || u.email || u.id;
        const isSelected = selectedUsers.has(u.id.toString());
        return `<div class="search-result-item" data-user-id="${u.id}" style="padding:8px;cursor:pointer;color:#fff;border-bottom:1px solid #2a2a2a;display:flex;align-items:center;gap:8px;"><input type="checkbox" ${isSelected?'checked':''} style="cursor:pointer;"><span>${name}</span></div>`;
      }).join('');
      resultsBox.style.display = 'block';
      
      resultsBox.querySelectorAll('.search-result-item').forEach(item => {
        item.addEventListener('mouseenter', () => item.style.background = '#2a2a2a');
        item.addEventListener('mouseleave', () => item.style.background = 'transparent');
        item.addEventListener('click', ()=>{
          const userId = item.dataset.userId;
          const checkbox = item.querySelector('input[type="checkbox"]');
          if(selectedUsers.has(userId)) {
            selectedUsers.delete(userId);
            checkbox.checked = false;
          } else {
            selectedUsers.add(userId);
            checkbox.checked = true;
          }
          updateSelectedDisplay();
        });
      });
    });
    
    document.addEventListener('click', (e) => {
      if(!div.contains(e.target)) {
        resultsBox.style.display = 'none';
      }
    }, {once: false});
    
    div.querySelector('[data-act="save-inline"]').addEventListener('click', async ()=>{
      if(selectedUsers.size === 0) {
        alert('Zaznacz przynajmniej jednego użytkownika');
        return;
      }
      
      try {
        for(const userId of selectedUsers) {
          if(type === 'coach'){
            await api('groups/'+groupId+'/coaches', {method:'POST', body:JSON.stringify({user_id:parseInt(userId)})});
          } else {
            await api('groups/'+groupId+'/members', {method:'POST', body:JSON.stringify({athlete_id:parseInt(userId)})});
          }
        }
        div.remove();
        load();
      } catch(err) {
        alert(err.message||'Błąd');
      }
    });
    
    div.querySelector('[data-act="cancel-inline"]').addEventListener('click', ()=> div.remove());
  }

  loadClassTypes();
  load();
})();
