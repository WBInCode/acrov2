(function(){
  const C = window.MSC_CLASS_TYPES || {};
  if(!C.root) { console.warn('[MSC GROUPS] Missing config'); }
  const ROOT = (C.root || '/api/').replace(/\/?$/, '/');
  const NONCE = C.nonce || '';
  const listBox = document.getElementById('msc-ct-list');
  const form = document.getElementById('msc-ct-new');
  const formStatus = document.getElementById('msc-ct-new-status');
  const tpl = document.getElementById('msc-ct-row-tpl');
  const typeSelect = document.getElementById('ct-type');
  const editTpl = document.getElementById('msc-ct-edit-tpl');
  const filterTypeSelect = document.getElementById('grp-filter-type');

  const userCache = {coach: null, participant: null, timestamp: {}};
  const CACHE_TTL = 30000;

  // Stats elements
  const statTotal = document.getElementById('grp-stat-total');
  const statCoaches = document.getElementById('grp-stat-coaches');
  const statMembers = document.getElementById('grp-stat-members');
  let totalCoaches = 0;
  let totalMembers = 0;

  function setStatus(el,msg,err){
    if(!el) return;
    el.textContent = msg || '';
    el.className = 'grp-status' + (err ? ' is-error' : msg ? ' is-ok' : '');
  }

  async function api(path, opts={}){
    const o = Object.assign({headers:{'X-CSRF-TOKEN':NONCE,'Accept':'application/json'}}, opts);
    if(o.body && !(o.body instanceof FormData)){
      o.headers['Content-Type']='application/json';
    }
    const res = await fetch(ROOT+path, o);
    if(!res.ok){
      let m = res.status + ' ' + res.statusText;
      try{ const j = await res.json(); if(j.message) m = j.message; }catch{}
      throw new Error(m);
    }
    try { return await res.json(); } catch { return null; }
  }

  async function loadClassTypes(){
    try {
      const types = await api('class-types');
      if(typeSelect) {
        typeSelect.innerHTML = '<option value="">— Wybierz typ zajęć —</option>';
        if(Array.isArray(types) && types.length){
          types.forEach(t => {
            const opt = document.createElement('option');
            opt.value = t.id;
            opt.textContent = t.name;
            typeSelect.appendChild(opt);
          });
        } else {
          typeSelect.innerHTML = '<option value="">Brak typów - dodaj najpierw typ</option>';
        }
      }
      // Populate filter dropdown
      if(filterTypeSelect && Array.isArray(types)){
        filterTypeSelect.innerHTML = '<option value="">Wszystkie typy</option>';
        types.forEach(t => {
          const opt = document.createElement('option');
          opt.value = t.id;
          opt.textContent = t.name;
          filterTypeSelect.appendChild(opt);
        });
      }
    } catch(e) {
      if(typeSelect) typeSelect.innerHTML = '<option value="">Błąd ładowania typów</option>';
    }
  }

  async function load(){
    if(!listBox) return;
    listBox.innerHTML = '<p class="grp-empty">Ładowanie...</p>';
    var countEl = document.getElementById('grp-count');
    totalCoaches = 0;
    totalMembers = 0;
    try{
      const rows = await api('groups');
      if(countEl) countEl.textContent = Array.isArray(rows) ? rows.length : 0;
      if(statTotal) statTotal.textContent = Array.isArray(rows) ? rows.length : 0;
      if(!Array.isArray(rows) || !rows.length){
        listBox.innerHTML = '<p class="grp-empty">Brak grup. Dodaj pierwszą grupę powyżej.</p>';
        if(statTotal) statTotal.textContent = '0';
        if(statCoaches) statCoaches.textContent = '0';
        if(statMembers) statMembers.textContent = '0';
        return;
      }
      listBox.innerHTML = '';
      rows.forEach(r => listBox.appendChild(renderRow(r)));
      userCache.coach = null;
      userCache.participant = null;
    }catch(e){
      listBox.innerHTML = '<p class="grp-empty" style="color:#f87171">'+(e.message||'Błąd ładowania')+'</p>';
    }
  }

  function renderRow(r){
    const node = tpl.content.firstElementChild.cloneNode(true);
    node.dataset.id = r.id;
    node.dataset.name = r.name || '';
    node.dataset.color = r.color || '#f59e0b';
    node.dataset.capacity = r.capacity || 15;
    node.dataset.description = r.description || '';
    node.dataset.classTypeId = r.class_type_id || '';
    node.dataset.typeName = r.class_type_name || '';
    node.dataset.coachNames = '';

    const nameEl = node.querySelector('[data-name]');
    if(nameEl) nameEl.textContent = r.name;

    const typeEl = node.querySelector('[data-type]');
    if(typeEl) typeEl.textContent = r.class_type_name || 'brak typu';

    const capEl = node.querySelector('[data-capacity]');
    if(capEl) capEl.textContent = 'max ' + (r.capacity || 15);

    const colorEl = node.querySelector('[data-color]');
    if(colorEl) colorEl.style.background = r.color || '#888';

    const descEl = node.querySelector('[data-description]');
    if(descEl) {
      descEl.textContent = r.description || '';
      if(!r.description) descEl.style.display = 'none';
    }

    // Toggle expand/collapse
    const mainRow = node.querySelector('.grp-row-main');
    if(mainRow) {
      mainRow.addEventListener('click', (e) => {
        if(e.target.closest('button')) return;
        node.classList.toggle('expanded');
        // Load coaches/members on first expand
        if(node.classList.contains('expanded') && !node.dataset.loaded) {
          node.dataset.loaded = 'true';
          const coachesEl = node.querySelector('[data-coaches]');
          const membersEl = node.querySelector('[data-members]');
          if(coachesEl) loadCoaches(r.id, coachesEl, node);
          if(membersEl) loadMembers(r.id, membersEl, node);
        }
      });
    }

    if(C.canDelete === false){
      const delBtn = node.querySelector('[data-act="delete"]');
      if(delBtn) delBtn.remove();
    }

    // Load coach/member counts for badges
    loadCounts(r.id, node);

    return node;
  }

  async function loadCounts(groupId, node){
    try {
      const [coaches, members] = await Promise.all([
        api('groups/'+groupId+'/coaches'),
        api('groups/'+groupId+'/members')
      ]);
      const cc = Array.isArray(coaches) ? coaches.length : 0;
      const mc = Array.isArray(members) ? members.length : 0;

      const coachPill = node.querySelector('[data-coach-count] span');
      if(coachPill) coachPill.textContent = cc;
      const memberPill = node.querySelector('[data-member-count] span');
      if(memberPill) memberPill.textContent = mc;

      // Store coach names for search
      if(Array.isArray(coaches)){
        node.dataset.coachNames = coaches.map(c => c.display_name || c.user_login || '').join(' ');
      }

      totalCoaches += cc;
      totalMembers += mc;
      if(statCoaches) statCoaches.textContent = totalCoaches;
      if(statMembers) statMembers.textContent = totalMembers;
    } catch {}
  }

  async function loadCoaches(groupId, host, rowNode){
    if(!host) return;
    try{
      const arr = await api('groups/'+groupId+'/coaches');
      if(!Array.isArray(arr) || !arr.length){
        host.innerHTML = '<span class="grp-people-empty">Brak przypisanych trenerów</span>';
        return;
      }
      host.innerHTML = arr.map(c =>
        '<button type="button" class="grp-badge grp-badge-coach" title="Kliknij aby usunąć" data-uid="'+c.user_id+'">' +
        '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>' +
        (c.display_name||c.user_login||c.user_id) + ' ×</button>'
      ).join('');
    }catch{ host.innerHTML = '<span class="grp-people-empty">Błąd ładowania</span>'; }
  }

  async function loadMembers(groupId, host, rowNode){
    if(!host) return;
    try{
      const arr = await api('groups/'+groupId+'/members');
      if(!Array.isArray(arr) || !arr.length){
        host.innerHTML = '<span class="grp-people-empty">Brak przypisanych zawodników</span>';
        return;
      }
      host.innerHTML = arr.map(m => {
        const label = (m.display_name || m.user_login || m.athlete_id);
        const childAttr = m.child_id ? ' data-child-id="'+m.child_id+'"' : '';
        return '<button type="button" class="grp-badge grp-badge-member" title="Kliknij aby usunąć" data-aid="'+m.athlete_id+'"'+childAttr+'>' +
        '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>' +
        label + ' ×</button>';
      }).join('');
    }catch{ host.innerHTML = '<span class="grp-people-empty">Błąd ładowania</span>'; }
  }

  // Form submit — add new group
  if(form){
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const fd = new FormData(form);
      const class_type_id = fd.get('class_type_id');
      const name = (fd.get('name')||'').toString().trim();
      const color = fd.get('color');
      const capacityRaw = fd.get('capacity');
      const capacity = capacityRaw ? parseInt(capacityRaw,10) : 15;
      const description = (fd.get('description')||'').toString().trim();

      if(!class_type_id){ setStatus(formStatus,'Wybierz typ zajęć', true); return; }
      if(!name){ setStatus(formStatus,'Wypełnij nazwę grupy', true); return; }
      setStatus(formStatus,'Zapisywanie...');
      try{
        await api('groups',{method:'POST', body: JSON.stringify({class_type_id: parseInt(class_type_id), name, color, capacity, description})});
        setStatus(formStatus,'✓ Dodano', false);
        form.reset();
        form.querySelector('[name="capacity"]').value = '15';
        loadClassTypes();
        load();
      }catch(err){ setStatus(formStatus, err.message||'Błąd', true); }
    });
  }

  // Delegated click handler for all list actions
  listBox && listBox.addEventListener('click', e => {
    const row = e.target.closest('.grp-row');
    if(!row) return;
    const id = row.dataset.id;
    const btn = e.target.closest('button');
    if(!btn) return;
    const act = btn.dataset.act;

    if(act === 'delete'){
      if(confirm('Usunąć grupę wraz z trenerami, uczestnikami i sesjami?')){
        api('groups/'+id,{method:'DELETE'})
          .then(()=> load())
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(act === 'edit'){
      injectEditForm(row, id);
    } else if(act === 'add-coach'){
      injectInlineForm(row, id, 'coach');
    } else if(act === 'add-member'){
      injectInlineForm(row, id, 'member');
    } else if(act === 'save-edit'){
      saveEdit(row, id);
    } else if(act === 'cancel-edit'){
      row.querySelector('.grp-edit-form')?.remove();
    } else if(btn.matches('.grp-badge-coach')){
      const uid = btn.dataset.uid;
      if(uid && confirm('Usunąć trenera z grupy?')){
        api('groups/'+id+'/coaches/'+uid,{method:'DELETE'})
          .then(()=> {
            const host = row.querySelector('[data-coaches]');
            if(host) loadCoaches(id, host, row);
            loadCounts(id, row);
          })
          .catch(err=> alert(err.message||'Błąd'));
      }
    } else if(btn.matches('.grp-badge-member')){
      const aid = btn.dataset.aid;
      const childId = btn.dataset.childId;
      if(aid && confirm('Usunąć zawodnika z grupy?')){
        let url = 'groups/'+id+'/members/'+aid;
        if(childId) url += '?child_id='+childId;
        api(url,{method:'DELETE'})
          .then(()=> {
            const host = row.querySelector('[data-members]');
            if(host) loadMembers(id, host, row);
            loadCounts(id, row);
          })
          .catch(err=> alert(err.message||'Błąd'));
      }
    }
  });

  async function injectEditForm(row, groupId){
    const detail = row.querySelector('.grp-detail-inner');
    if(!detail) return;
    detail.querySelector('.grp-edit-form')?.remove();
    const editNode = editTpl.content.firstElementChild.cloneNode(true);

    const editTypeSelect = editNode.querySelector('select[name="class_type_id"]');
    try {
      const types = await api('class-types');
      editTypeSelect.innerHTML = '';
      if(Array.isArray(types) && types.length){
        types.forEach(t => {
          const opt = document.createElement('option');
          opt.value = t.id;
          opt.textContent = t.name;
          if(t.id == row.dataset.classTypeId) opt.selected = true;
          editTypeSelect.appendChild(opt);
        });
      }
    } catch(e){
      editTypeSelect.innerHTML = '<option value="">Błąd ładowania</option>';
    }

    editNode.querySelector('[name="name"]').value = row.dataset.name || '';
    editNode.querySelector('[name="color"]').value = row.dataset.color || '#f59e0b';
    editNode.querySelector('[name="capacity"]').value = row.dataset.capacity || 15;
    editNode.querySelector('[name="description"]').value = row.dataset.description || '';

    // Expand row if not already
    if(!row.classList.contains('expanded')) row.classList.add('expanded');
    detail.appendChild(editNode);
  }

  async function saveEdit(row, groupId){
    const editForm = row.querySelector('.grp-edit-form');
    if(!editForm) return;
    const data = {
      class_type_id: parseInt(editForm.querySelector('[name="class_type_id"]').value),
      name: editForm.querySelector('[name="name"]').value,
      color: editForm.querySelector('[name="color"]').value,
      capacity: parseInt(editForm.querySelector('[name="capacity"]').value),
      description: editForm.querySelector('[name="description"]').value,
    };
    try {
      const updated = await api('groups/'+groupId, {method:'PUT', body:JSON.stringify(data)});
      editForm.remove();
      if(updated){
        row.dataset.name = updated.name || data.name;
        row.dataset.color = updated.color || data.color;
        row.dataset.capacity = updated.capacity || data.capacity;
        row.dataset.description = updated.description || data.description || '';
        row.dataset.classTypeId = updated.class_type_id || data.class_type_id;
        const nameEl = row.querySelector('[data-name]');
        if(nameEl) nameEl.textContent = updated.name || data.name;
        const typeEl = row.querySelector('[data-type]');
        if(typeEl) typeEl.textContent = updated.class_type_name || '';
        const capEl = row.querySelector('[data-capacity]');
        if(capEl) capEl.textContent = 'max ' + (updated.capacity || data.capacity);
        const colorEl = row.querySelector('[data-color]');
        if(colorEl) colorEl.style.background = updated.color || data.color;
        const descEl = row.querySelector('[data-description]');
        if(descEl) {
          descEl.textContent = updated.description || data.description || '';
          descEl.style.display = (updated.description || data.description) ? '' : 'none';
        }
      }
    } catch(err){
      alert(err.message||'Błąd zapisu');
    }
  }

  async function injectInlineForm(row, groupId, type){
    const detail = row.querySelector('.grp-detail-inner');
    if(!detail) return;
    const existing = detail.querySelector('.grp-inline-add');
    if(existing){ existing.remove(); return; }

    // Expand row if not already
    if(!row.classList.contains('expanded')) row.classList.add('expanded');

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
    const label = type === 'coach' ? 'Dodaj trenerów' : 'Dodaj zawodników';
    const div = document.createElement('div');
    div.className = 'grp-inline-add';
    div.innerHTML = `
      <label>${label}:</label>
      <div class="grp-inline-row">
        <div>
          <input type="text" class="grp-inline-search" placeholder="Wpisz imię, nazwisko lub email...">
          <div class="grp-search-results"></div>
          <div class="grp-selected-users"></div>
        </div>
        <button type="button" class="grp-btn-primary" style="padding:9px 14px;font-size:0.85rem;" data-act="save-inline">Dodaj</button>
        <button type="button" class="grp-btn grp-btn-cancel" data-act="cancel-inline">Anuluj</button>
      </div>
    `;
    detail.appendChild(div);

    const input = div.querySelector('.grp-inline-search');
    const resultsBox = div.querySelector('.grp-search-results');
    const selectedBox = div.querySelector('.grp-selected-users');
    const selectedUsers = new Set();

    function userKey(u) {
      return u.child_id ? u.id + ':' + u.child_id : u.id.toString();
    }

    function updateSelectedDisplay(){
      if(selectedUsers.size === 0){ selectedBox.innerHTML = ''; return; }
      selectedBox.innerHTML = Array.from(selectedUsers).map(key => {
        const user = users.find(u => userKey(u) === key);
        const name = user ? (user.display_name || user.email) : key;
        const parentInfo = user && user.is_child && user.parent_name ? ' (rodzic: ' + user.parent_name + ')' : (user && user.email ? ' (' + user.email + ')' : '');
        return `<span class="grp-selected-tag">${name}${parentInfo}<button type="button" data-user-key="${key}">×</button></span>`;
      }).join('');
      selectedBox.querySelectorAll('.grp-selected-tag button').forEach(btn => {
        btn.addEventListener('click', () => {
          selectedUsers.delete(btn.dataset.userKey);
          updateSelectedDisplay();
        });
      });
    }

    input.addEventListener('input', () => {
      const query = input.value.trim().toLowerCase();
      if(!query){ resultsBox.style.display = 'none'; resultsBox.innerHTML = ''; return; }

      const filtered = users.filter(u => {
        const name = (u.display_name || u.first_name || u.last_name || '').toLowerCase();
        const email = (u.email || '').toLowerCase();
        const parent = (u.parent_name || '').toLowerCase();
        return name.includes(query) || email.includes(query) || parent.includes(query);
      });

      if(filtered.length === 0){
        resultsBox.innerHTML = '<div class="grp-search-item" style="cursor:default;color:#555;">Brak wyników</div>';
        resultsBox.style.display = 'block';
        return;
      }

      resultsBox.innerHTML = filtered.map(u => {
        const key = userKey(u);
        const name = u.display_name || u.first_name || u.last_name || u.email || u.id;
        const parentInfo = u.is_child && u.parent_name ? ' <span style="color:#888;font-size:0.85em;">(rodzic: ' + u.parent_name + ')</span>' : (u.email ? ' <span style="color:#888;font-size:0.85em;">(' + u.email + ')</span>' : '');
        const isSelected = selectedUsers.has(key);
        return `<div class="grp-search-item" data-user-key="${key}"><input type="checkbox" ${isSelected?'checked':''}><span>${name}${parentInfo}</span></div>`;
      }).join('');
      resultsBox.style.display = 'block';

      resultsBox.querySelectorAll('.grp-search-item[data-user-key]').forEach(item => {
        item.addEventListener('click', () => {
          const key = item.dataset.userKey;
          const checkbox = item.querySelector('input[type="checkbox"]');
          if(selectedUsers.has(key)){
            selectedUsers.delete(key);
            checkbox.checked = false;
          } else {
            selectedUsers.add(key);
            checkbox.checked = true;
          }
          updateSelectedDisplay();
        });
      });
    });

    document.addEventListener('click', (e) => {
      if(!div.contains(e.target)) resultsBox.style.display = 'none';
    }, {once: false});

    div.querySelector('[data-act="save-inline"]').addEventListener('click', async () => {
      if(selectedUsers.size === 0){ alert('Zaznacz przynajmniej jednego użytkownika'); return; }
      try {
        for(const key of selectedUsers){
          if(type === 'coach'){
            await api('groups/'+groupId+'/coaches', {method:'POST', body:JSON.stringify({user_id:parseInt(key)})});
          } else {
            const parts = key.split(':');
            const athleteId = parseInt(parts[0]);
            const childId = parts[1] ? parseInt(parts[1]) : null;
            const body = { athlete_id: athleteId };
            if (childId) body.child_id = childId;
            await api('groups/'+groupId+'/members', {method:'POST', body:JSON.stringify(body)});
          }
        }
        div.remove();
        const coachesHost = row.querySelector('[data-coaches]');
        const membersHost = row.querySelector('[data-members]');
        if(type === 'coach' && coachesHost) loadCoaches(groupId, coachesHost, row);
        else if(membersHost) loadMembers(groupId, membersHost, row);
        loadCounts(groupId, row);
      } catch(err){ alert(err.message||'Błąd'); }
    });

    div.querySelector('[data-act="cancel-inline"]').addEventListener('click', () => div.remove());
  }

  loadClassTypes();
  load();
})();
