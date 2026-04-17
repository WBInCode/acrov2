(function(){
  const C = window.MSC_MESSAGES || {}; if(!C.root) return;
  const ROOT = C.root.replace(/\/?$/, '/');
  const NONCE = C.nonce;
  const isAdmin = (C.isAdmin === 1 || C.isAdmin === '1' || C.isAdmin === true);
  const list = document.getElementById('msc-msg-list');
  const status = document.getElementById('msc-msg-status');
  const itemTpl = document.getElementById('msc-msg-item-tpl');
  function setStatus(msg, err){ if(!status) return; status.textContent = msg||''; status.className='msc-status'+(err?' msc-error':''); }
  function api(path, opts){
    opts = opts||{}; opts.headers = Object.assign({'Accept':'application/json'}, opts.headers||{});
    // Send nonce for ALL methods to enable cookie auth for GET as well
    if(NONCE){ opts.headers['X-CSRF-TOKEN'] = NONCE; }
    if(/POST|PATCH|DELETE/.test(opts.method||'')){
      if(!(opts.body instanceof FormData)){ opts.headers['Content-Type']='application/json'; }
    }
    // Ensure cookies are sent for same-origin
    if(!opts.credentials) opts.credentials = 'same-origin';
    return fetch(ROOT+path, opts).then(r=> r.json().catch(()=>({})).then(j=>{ if(!r.ok) throw new Error(j && j.message || (r.status+" "+r.statusText)); return j; }));
  }
  let box='inbox';
  function load(){
    setStatus('Ładowanie...');
    removeCompose();
    api('messages?box='+encodeURIComponent(box))
      .then(rows=>{ 
        list.innerHTML=''; 
        if(!rows || !rows.length) {
          list.innerHTML = '<div class="msc-msg-empty"><div class="msc-msg-empty-icon"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#444" stroke-width="1.5" stroke-linecap="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/></svg></div><p>' + (box==='inbox' ? 'Brak wiadomości w skrzynce odbiorczej' : 'Nie wysłałeś jeszcze żadnych wiadomości') + '</p></div>';
          setStatus('');
          return;
        }
        rows.forEach(r=> list.appendChild(render(r))); 
        setStatus(''); 
      })
      .catch(e=>{
        // Nie pokazuj surowych błędów uprawnień – daj łagodny komunikat
        const msg = (e && /forbidden|403/i.test(e.message||'')) ? 'Brak danych do wyświetlenia.' : (e.message||'Błąd');
        setStatus(msg, true);
      });
  }
  function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    const now = new Date();
    const diff = now - d;
    if (diff < 60000) return 'przed chwilą';
    if (diff < 3600000) return Math.floor(diff/60000) + ' min temu';
    if (diff < 86400000) return Math.floor(diff/3600000) + ' godz. temu';
    return d.toLocaleDateString('pl-PL', {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'});
  }
  function render(r){
    const n = itemTpl.content.firstElementChild.cloneNode(true);
    n.dataset.id = r.id;
    
    // Dodaj klasę dla przeczytanych wiadomości
    if(r.read_at && box === 'inbox') {
      n.classList.add('msc-msg-read');
    }
    
    const subjectEl = n.querySelector('[data-subject]');
    subjectEl.textContent = r.subject || '(bez tematu)';
    
    // Dodaj znacznik przeczytane
    if(r.read_at && box === 'inbox') {
      const badge = document.createElement('span');
      badge.className = 'msc-msg-read-badge';
      badge.textContent = '✓ Przeczytane';
      subjectEl.appendChild(badge);
    }
    
    n.querySelector('[data-body]').textContent = r.body || '';
    const from = r.sender_name || ('Użytkownik #'+r.sender_id);
    const to   = r.recipient_name || ('Użytkownik #'+r.recipient_id);
    n.querySelector('[data-meta]').textContent = (box==='inbox'?'Od: '+from:'Do: '+to)+' • '+formatDate(r.created_at);
    if(box==='sent'){
      const btn = n.querySelector('[data-act="read"]');
      if(btn) btn.style.display = 'none';
      // Ukryj odpowiedz dla wysłanych - nie możemy odpowiadać sami sobie
      const replyBtn = n.querySelector('[data-act="reply"]');
      if(replyBtn) replyBtn.style.display = 'none';
    }
    
    // Ukryj przycisk "Oznacz jako przeczytane" jeśli już przeczytane
    if(r.read_at && box === 'inbox') {
      const readBtn = n.querySelector('[data-act="read"]');
      if(readBtn) readBtn.style.display = 'none';
    }
    
    return n;
  }
  function showConfirmModal(message, onConfirm) {
    const modal = document.createElement('div');
    modal.className = 'msc-confirm-modal';
    
    const box = document.createElement('div');
    box.className = 'msc-confirm-box';
    box.innerHTML = `
      <div class="msc-confirm-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="1.5" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></div>
      <h3 class="msc-confirm-title">Potwierdź usunięcie</h3>
      <p class="msc-confirm-message"></p>
      <div class="msc-confirm-actions">
        <button type="button" class="msc-confirm-btn msc-confirm-btn-cancel" data-action="cancel">Anuluj</button>
        <button type="button" class="msc-confirm-btn msc-confirm-btn-confirm" data-action="confirm">Usuń wiadomość</button>
      </div>
    `;
    
    // Safely set message content (prevents XSS)
    box.querySelector('.msc-confirm-message').textContent = message;
    modal.appendChild(box);
    
    document.body.appendChild(modal);
    
    modal.addEventListener('click', (e) => {
      if (e.target === modal || e.target.matches('[data-action="cancel"]')) {
        modal.remove();
      } else if (e.target.matches('[data-action="confirm"]')) {
        modal.remove();
        onConfirm();
      }
    });
    
    // Zamknij na ESC
    const escHandler = (e) => {
      if (e.key === 'Escape') {
        modal.remove();
        document.removeEventListener('keydown', escHandler);
      }
    };
    document.addEventListener('keydown', escHandler);
  }
  
  // Reply functionality - open compose with prefilled data
  function openReply(originalMessage) {
    box = 'compose';
    syncTabs();
    removeCompose();
    openCompose({
      recipientId: originalMessage.senderId,
      recipientName: originalMessage.senderName,
      subject: 'Re: ' + (originalMessage.subject || '(bez tematu)'),
      quoteBody: originalMessage.body
    });
    setStatus('');
  }
  
  document.addEventListener('click', e=>{
    const it = e.target.closest('.msc-msg-item');
    if(!it) return;
    const id = it.dataset.id;
    if(e.target.matches('[data-act="reply"]')){
      // Get message data for reply
      const subjectEl = it.querySelector('[data-subject]');
      const bodyEl = it.querySelector('[data-body]');
      const metaEl = it.querySelector('[data-meta]');
      const subject = subjectEl ? subjectEl.textContent.replace('✓ Przeczytane', '').trim() : '';
      const body = bodyEl ? bodyEl.textContent : '';
      // Extract sender from meta "Od: Name • date"
      let senderName = '';
      if(metaEl) {
        const metaText = metaEl.textContent;
        const match = metaText.match(/Od:\s*([^•]+)/);
        if(match) senderName = match[1].trim();
      }
      // We need to fetch the message to get sender_id
      if (window.mscLoader && typeof window.mscLoader.show === 'function') window.mscLoader.show('Przygotowywanie odpowiedzi...');
      api('messages/'+id)
        .then(msg => {
          if (window.mscLoader && typeof window.mscLoader.hide === 'function') window.mscLoader.hide();
          if (!msg.sender_id) {
            if (window.mscNotify) window.mscNotify.error('Nie można pobrać danych nadawcy');
            return;
          }
          openReply({
            senderId: msg.sender_id,
            senderName: msg.sender_name || senderName,
            subject: msg.subject || subject,
            body: msg.body || body
          });
        })
        .catch((err) => {
          if (window.mscLoader && typeof window.mscLoader.hide === 'function') window.mscLoader.hide();
          if (window.mscNotify) window.mscNotify.error('Błąd pobierania wiadomości');
          console.error('Reply fetch error:', err);
        });
    } else if(e.target.matches('[data-act="read"]')){
      api('messages/'+id+'/read',{method:'PATCH'})
        .then(()=> load())
        .catch(function(err){
          const emsg = (err && err.message) || '';
          const msg = (/forbidden|403/i.test(emsg)) ? 'Tę czynność może wykonać tylko odbiorca.' : (emsg || 'Błąd');
          setStatus(msg, true);
        });
    } else if(e.target.matches('[data-act="delete"]')){
      e.preventDefault();
      showConfirmModal(
        'Czy na pewno chcesz usunąć tę wiadomość? Ta operacja jest nieodwracalna.',
        () => {
          setStatus('Usuwanie...');
          api('messages/'+id,{method:'DELETE'})
            .then(()=> { 
              setStatus('✓ Wiadomość usunięta');
              load(); 
            })
            .catch(function(err){
              const emsg = (err && err.message) || '';
              const msg = (/forbidden|403/i.test(emsg)) ? 'Brak uprawnień do usunięcia.' : (emsg || 'Błąd');
              setStatus(msg, true);
            });
        }
      );
    }
  });
  const tabInbox = document.querySelector('[data-tab="inbox"]');
  const tabSent  = document.querySelector('[data-tab="sent"]');
  const tabCompose = document.querySelector('[data-tab="compose"]');
  const tabBroadcast = document.querySelector('[data-tab="broadcast"]');
  function syncTabs(){
    document.querySelectorAll('.msc-msg-tab').forEach(t => t.classList.remove('active'));
    if(box==='inbox' && tabInbox) tabInbox.classList.add('active');
    if(box==='sent' && tabSent) tabSent.classList.add('active');
    if(box==='compose' && tabCompose) tabCompose.classList.add('active');
    if(box==='broadcast' && tabBroadcast) tabBroadcast.classList.add('active');
  }
  function removeCompose(){ const ex = document.querySelector('.msc-msg-compose'); if(ex) ex.remove(); }
  if(tabInbox) tabInbox.addEventListener('click', ()=>{ box='inbox'; syncTabs(); removeCompose(); load(); });
  if(tabSent)  tabSent.addEventListener('click',  ()=>{ box='sent';  syncTabs(); removeCompose(); load(); });
  const bcBtn = document.querySelector('[data-broadcast]');
  if(bcBtn){ if(!isAdmin){ bcBtn.remove(); } }
  // Compose / Broadcast tabs
  if(tabCompose) tabCompose.addEventListener('click', ()=>{ box='compose'; syncTabs(); removeCompose(); openCompose(); setStatus(''); });
  if(tabBroadcast && isAdmin) tabBroadcast.addEventListener('click', ()=>{ box='broadcast'; syncTabs(); removeCompose(); openBroadcast(); setStatus(''); });

  function openCompose(prefill){
    prefill = prefill || {};
    const isReply = !!(prefill.recipientId && prefill.recipientName);
    
    // Prevent duplicates
    if(document.querySelector('.msc-msg-compose')){ document.querySelector('.msc-msg-compose').remove(); }
    list.innerHTML = '';
    
    // Build quote block if replying
    let quoteHtml = '';
    if(prefill.quoteBody) {
      quoteHtml = `<div class="msc-msg-quote">
        <div class="msc-msg-quote-header">Oryginalna wiadomość od: ${prefill.recipientName || 'użytkownika'}</div>
        <div class="msc-msg-quote-body">${prefill.quoteBody.replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
      </div>`;
    }
    
    // Build recipient field - readonly if replying
    let recipientHtml;
    if (isReply) {
      recipientHtml = `
        <div class="msc-form-group">
          <label>Odbiorca</label>
          <div class="msc-recipient-locked">
            <span class="msc-recipient-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
            <span class="msc-recipient-name">${prefill.recipientName}</span>
            <span class="msc-recipient-badge">Odpowiedź</span>
          </div>
          <input type="hidden" class="msc-msg-recipient-id" value="${prefill.recipientId}">
        </div>`;
    } else {
      recipientHtml = `
        <div class="msc-form-group">
          <label>Odbiorca</label>
          <div class="msc-recipient-search-wrap">
            <input type="text" class="msc-recipient-search" placeholder="Wpisz imię lub nazwisko..." autocomplete="off">
            <div class="msc-recipient-dropdown"></div>
          </div>
          <input type="hidden" class="msc-msg-recipient-id">
        </div>`;
    }
    
    const wrap = document.createElement('div');
    wrap.className = 'msc-msg-compose';
    wrap.innerHTML = `
      <form class="msc-msg-form" autocomplete="off">
        ${quoteHtml}
        ${recipientHtml}
        <div class="msc-form-group">
          <label>Temat</label>
          <input type="text" class="msc-msg-subject" placeholder="Temat wiadomości (opcjonalnie)" value="${(prefill.subject || '').replace(/"/g, '&quot;')}">
        </div>
        <div class="msc-form-group">
          <label>Treść wiadomości</label>
          <textarea class="msc-msg-body" placeholder="Napisz swoją wiadomość..." required></textarea>
        </div>
        <div class="msc-form-actions">
          <button type="button" class="msc-btn-cancel" data-cancel>Anuluj</button>
          <button type="submit" class="msc-btn-send"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Wyślij wiadomość</button>
        </div>
      </form>`;
    const host = document.querySelector('.msc-msg-content') || document.querySelector('.msc-msg-shell') || document.body;
    host.appendChild(wrap);
    const form = wrap.querySelector('.msc-msg-form');
    const recipientIdInput = wrap.querySelector('.msc-msg-recipient-id');
    const subject = wrap.querySelector('.msc-msg-subject');
    const body = wrap.querySelector('.msc-msg-body');
    const cancel = wrap.querySelector('[data-cancel]');
    
    // New search-based recipient selector (only for non-reply)
    if (!isReply) {
      const searchInput = wrap.querySelector('.msc-recipient-search');
      const dropdown = wrap.querySelector('.msc-recipient-dropdown');
      let allUsers = [];
      let searchTimer = null;
      
      // Load all users initially
      setStatus('Ładowanie użytkowników...');
      api('messages/recipients')
        .then(rows => {
          allUsers = rows || [];
          setStatus('');
        })
        .catch(e => setStatus((e && e.message) || 'Błąd', true));
      
      searchInput.addEventListener('focus', () => {
        if (allUsers.length > 0) showDropdown(allUsers.slice(0, 10));
      });
      
      searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
          const q = searchInput.value.trim().toLowerCase();
          if (!q) {
            showDropdown(allUsers.slice(0, 10));
            return;
          }
          const filtered = allUsers.filter(u => {
            const name = (u.display_name || u.user_login || '').toLowerCase();
            const email = (u.email || '').toLowerCase();
            return name.includes(q) || email.includes(q);
          });
          showDropdown(filtered);
        }, 150);
      });
      
      function showDropdown(users) {
        if (!users.length) {
          dropdown.innerHTML = '<div class="msc-dropdown-empty">Brak wyników</div>';
          dropdown.classList.add('msc-dropdown-show');
          return;
        }
        dropdown.innerHTML = users.map(u => {
          const role = u.role_label ? `<span class="msc-user-role">${u.role_label}</span>` : '';
          return `<div class="msc-dropdown-item" data-id="${u.id}" data-name="${u.display_name || u.user_login}">
            <span class="msc-user-avatar">${(u.display_name || u.user_login || '?').charAt(0).toUpperCase()}</span>
            <div class="msc-user-info">
              <span class="msc-user-name">${u.display_name || u.user_login}</span>
              ${role}
            </div>
          </div>`;
        }).join('');
        dropdown.classList.add('msc-dropdown-show');
        
        dropdown.querySelectorAll('.msc-dropdown-item').forEach(item => {
          item.addEventListener('click', () => {
            searchInput.value = item.dataset.name;
            recipientIdInput.value = item.dataset.id;
            dropdown.classList.remove('msc-dropdown-show');
            searchInput.classList.add('msc-recipient-selected');
          });
        });
      }
      
      document.addEventListener('click', function hideDropdown(e) {
        if (!wrap.contains(e.target)) {
          dropdown.classList.remove('msc-dropdown-show');
        }
      });
    }
    
    cancel && cancel.addEventListener('click', () => { wrap.remove(); box='inbox'; syncTabs(); load(); });
    form.addEventListener('submit', (e)=>{
      e.preventDefault();
      const rid = parseInt(recipientIdInput && recipientIdInput.value || '0', 10);
      if(!rid){ 
        setStatus('Wybierz odbiorcę', true); 
        if (window.mscNotify) window.mscNotify.warning('Wybierz odbiorcę wiadomości');
        return; 
      }
      const payload = { recipient_id: rid, subject: (subject && subject.value || '').trim(), body: (body && body.value || '').trim() };
      if(!payload.body){ 
        setStatus('Podaj treść', true); 
        if (window.mscNotify) window.mscNotify.warning('Wpisz treść wiadomości');
        return; 
      }
      setStatus('Wysyłanie...');
      if (window.mscLoader && typeof window.mscLoader.show === 'function') window.mscLoader.show('Wysyłanie wiadomości...');
      api('messages',{method:'POST', body: JSON.stringify(payload)})
        .then(()=>{ 
          if (window.mscLoader && typeof window.mscLoader.hide === 'function') window.mscLoader.hide();
          if (window.mscNotify) window.mscNotify.success('Wiadomość wysłana pomyślnie!');
          wrap.remove(); 
          box = 'sent'; 
          syncTabs(); 
          load(); 
          setStatus('✓ Wiadomość wysłana pomyślnie!'); 
        })
        .catch(err=> setStatus(err.message||'Błąd', true));
    });
  }
  function openBroadcast(){
    if(document.querySelector('.msc-msg-compose')){ document.querySelector('.msc-msg-compose').remove(); }
    list.innerHTML = '';
    const wrap = document.createElement('div'); wrap.className='msc-msg-compose';
    wrap.innerHTML = ''+
      '<form class="msc-msg-form" autocomplete="off">'
      + '<div class="msc-grid-2 msc-bc-layout">'
      +   '<div class="msc-box msc-bc-box">'
      +     '<div class="msc-box-head">Odbiorcy</div>'
      +     '<div class="msc-row msc-bc-group-row" style="margin-bottom:4px">'
      +       '<select class="msc-bc-group-select" style="width:100%;padding:8px 12px;border-radius:var(--r-sm);border:1px solid var(--border);background:var(--bg);color:var(--text);font-size:12px;font-family:inherit;cursor:pointer"><option value="">— Wybierz grupę aby zaznaczyć —</option></select>'
      +     '</div>'
      +     '<div class="msc-row"><input type="text" placeholder="Szukaj uczestników..." class="msc-bc-search" aria-label="Szukaj uczestników"></div>'
      +     '<div class="msc-row msc-bc-toolbar"><div><span class="msc-bc-count">0 zaznaczonych</span></div><div><a href="#" class="msc-link msc-bc-all">Zaznacz wszystkich</a> • <a href="#" class="msc-link msc-bc-none">Odznacz wszystkich</a></div></div>'
      +     '<div class="msc-row"><div class="msc-bc-recipients"></div></div>'
      +   '</div>'
      +   '<div class="msc-box msc-bc-box">'
      +     '<div class="msc-box-head">Wiadomość</div>'
      +     '<div class="msc-row"><label style="display:flex;align-items:center;gap:8px"><input type="checkbox" class="msc-bc-email" checked> <span>Wyślij też e‑mail (tylko zgody)</span></label></div>'
      +     '<div class="msc-row"><input type="text" class="msc-bc-subject" placeholder="Temat (opcjonalnie)"></div>'
      +     '<div class="msc-row"><textarea class="msc-bc-body" rows="7" placeholder="Treść wiadomości" required></textarea></div>'
      +   '</div>'
      + '</div>'
      + '<div class="msc-form-actions"><button type="button" class="msc-btn-cancel" data-cancel>Anuluj</button><button type="submit" class="msc-btn-send"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Wyślij do wszystkich</button></div>'
      + '</form>';
    const host = document.querySelector('.msc-msg-shell') || document.body; host.appendChild(wrap);
    const form = wrap.querySelector('form'); const search = wrap.querySelector('.msc-bc-search'); const listbox = wrap.querySelector('.msc-bc-recipients'); const subj = wrap.querySelector('.msc-bc-subject'); const body = wrap.querySelector('.msc-bc-body'); const email = wrap.querySelector('.msc-bc-email'); const cancel = wrap.querySelector('[data-cancel]'); const countEl = wrap.querySelector('.msc-bc-count'); const selAll = wrap.querySelector('.msc-bc-all'); const noneAll = wrap.querySelector('.msc-bc-none');
    const groupSelect = wrap.querySelector('.msc-bc-group-select');
    let t=null;
    let groupsData = [];
    function updateCount(){ const n = listbox.querySelectorAll('input[type="checkbox"]:checked').length; if(countEl) countEl.textContent = n+ (n===1?' zaznaczony':' zaznaczonych'); }

    // Load groups for the dropdown
    api('messages/groups')
      .then(function(groups){
        groupsData = groups || [];
        groups.forEach(function(g){
          const opt = document.createElement('option');
          opt.value = g.id;
          opt.textContent = (g.class_type_name ? g.class_type_name + ' · ' : '') + g.name + ' (' + g.member_count + ' os.)';
          groupSelect.appendChild(opt);
        });
      })
      .catch(function(){});

    // When group is selected, check its members in the list
    groupSelect.addEventListener('change', function(){
      const gid = parseInt(groupSelect.value, 10);
      if(!gid){ return; }
      const group = groupsData.find(function(g){ return g.id === gid; });
      if(!group || !group.members) return;
      const memberIds = group.members.map(function(m){ return String(m.id); });
      // First uncheck all
      listbox.querySelectorAll('input[type="checkbox"]').forEach(function(cb){
        cb.checked = false;
        var row = cb.closest('.msc-bc-item');
        if(row) row.classList.remove('checked');
      });
      // Check matching
      listbox.querySelectorAll('input[type="checkbox"]').forEach(function(cb){
        if(memberIds.indexOf(cb.value) !== -1){
          cb.checked = true;
          var row = cb.closest('.msc-bc-item');
          if(row) row.classList.add('checked');
        }
      });
      updateCount();
    });

    function loadParticipants(q){
      setStatus('Ładowanie uczestników...');
      const qs=new URLSearchParams(); qs.set('type','participant'); if(q) qs.set('s',q); qs.set('limit','80');
      api('users?'+qs.toString())
        .then(function(rows){
          listbox.innerHTML='';
          (rows||[]).forEach(function(u){
            const item = document.createElement('label');
            item.className = 'msc-bc-item';
            item.style.cssText = 'display:flex;align-items:center;justify-content:space-between;padding:6px 8px;gap:8px;';
            const name = document.createElement('span');
            name.className = 'msc-bc-name';
            name.textContent = (u.display_name||u.user_login)+' ('+u.id+')';
            const cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.value = String(u.id);
            cb.addEventListener('change', function(){ item.classList.toggle('checked', cb.checked); updateCount(); });
            item.appendChild(name);
            item.appendChild(cb);
            listbox.appendChild(item);
          });
          setStatus('');
          updateCount();
        })
        .catch(function(e){ setStatus((e && e.message) || 'Błąd', true); });
    }
    loadParticipants('');
    search.addEventListener('input', ()=>{ clearTimeout(t); t=setTimeout(()=> loadParticipants(search.value.trim()), 300); });
  selAll && selAll.addEventListener('click', function(ev){ ev.preventDefault(); listbox.querySelectorAll('input[type="checkbox"]').forEach(function(cb){ cb.checked=true; const row = cb.closest('.msc-bc-item'); if(row) row.classList.add('checked'); }); updateCount(); });
  noneAll && noneAll.addEventListener('click', function(ev){ ev.preventDefault(); listbox.querySelectorAll('input[type="checkbox"]').forEach(function(cb){ cb.checked=false; const row = cb.closest('.msc-bc-item'); if(row) row.classList.remove('checked'); }); updateCount(); });
    cancel && cancel.addEventListener('click', ()=> wrap.remove());
    form.addEventListener('submit', (e)=>{
      e.preventDefault();
      const ids = Array.prototype.slice.call(listbox.querySelectorAll('input[type="checkbox"]:checked')).map(function(cb){ return parseInt(cb.value,10); }).filter(function(n){ return n>0; });
      if(!ids.length){ setStatus('Wybierz co najmniej jednego odbiorcę', true); return; }
      const payload={ recipient_ids: ids, subject: (subj.value||'').trim(), body: (body.value||'').trim(), email: !!email.checked };
      if(!payload.body){ setStatus('Podaj treść', true); return; }
      setStatus('Wysyłanie...'); api('messages/broadcast',{method:'POST', body: JSON.stringify(payload)})
        .then(()=>{ wrap.remove(); load(); setStatus('Wysłano'); })
        .catch(err=> setStatus(err.message||'Błąd', true));
    });
  }
  bcBtn && bcBtn.addEventListener('click', ()=>{ if(isAdmin) openBroadcast(); });
  try{ document.dispatchEvent(new CustomEvent('msc:view:messages')); }catch(_e){}
  
  // Check URL params for compose presets
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('compose') === '1') {
    const toId = urlParams.get('to');
    const subject = urlParams.get('subject') || '';
    
    // Fetch recipient name if ID provided
    if (toId) {
      api('messages/recipients?s=')
        .then(recipients => {
          const recipient = recipients.find(r => String(r.id) === String(toId));
          if (recipient) {
            box = 'compose';
            syncTabs();
            removeCompose();
            openCompose({
              recipientId: parseInt(toId, 10),
              recipientName: recipient.display_name,
              subject: decodeURIComponent(subject)
            });
            setStatus('');
          } else {
            // Recipient not found, open compose anyway
            box = 'compose';
            syncTabs();
            removeCompose();
            openCompose({ subject: decodeURIComponent(subject) });
          }
          // Clean URL
          window.history.replaceState({}, '', window.location.pathname);
        })
        .catch(() => {
          box = 'compose';
          syncTabs();
          removeCompose();
          openCompose({ subject: decodeURIComponent(subject) });
          window.history.replaceState({}, '', window.location.pathname);
        });
    } else {
      box = 'compose';
      syncTabs();
      removeCompose();
      openCompose({ subject: decodeURIComponent(subject) });
      window.history.replaceState({}, '', window.location.pathname);
    }
  } else {
    box='inbox'; syncTabs(); load();
  }
})();
