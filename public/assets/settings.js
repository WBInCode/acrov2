(()=>{
  const cfg = window.MSC_SETTINGS || {}; // { root, nonce, i18n }
  const root = (cfg.root || '').replace(/\/?$/, '/');
  const statusEl = document.getElementById('msc-settings-status');
  const saveBtn = document.querySelector('[data-settings-save]');
  const inputs = Array.from(document.querySelectorAll('[data-key]'));
  const toggleWraps = Array.from(document.querySelectorAll('.msc-settings-toggle'));

  // Tiny toast helper
  function toast(msg, type='ok'){
    let host = document.querySelector('.msc-settings-shell') || document.body;
    let t = document.createElement('div');
    t.className = 'msc-toast msc-toast-'+type;
    t.textContent = msg;
    host.appendChild(t);
    requestAnimationFrame(()=>{ t.classList.add('on'); });
    setTimeout(()=>{ t.classList.remove('on'); t.addEventListener('transitionend',()=>t.remove(),{once:true}); }, 2200);
  }

  function setStatus(msg, cls='info'){
    if(!statusEl) return; statusEl.textContent = msg; statusEl.className = 'msc-settings-status msc-status-'+cls;
  }

  async function load(){
    try{
      const r = await fetch(root+'settings', {
        credentials:'same-origin',
        headers: cfg.nonce ? { 'X-CSRF-TOKEN': cfg.nonce } : undefined
      });
      if(!r.ok) throw new Error('HTTP '+r.status);
      const data = await r.json();
      inputs.forEach(el=>{
        const k = el.getAttribute('data-key'); if(!(k in data)) return;
        if(el.type==='checkbox') el.checked = !!data[k];
        else el.value = data[k];
      });
      applyAutoLogout();
      setStatus(cfg.i18n?.loaded || 'Załadowano ustawienia','ok');
    }catch(e){
      setStatus((cfg.i18n?.loadError || 'Błąd ładowania ustawień')+ (e && e.message? ' ('+e.message+')':''),'err');
    }
  }

  async function save(){
    const body = {};
    inputs.forEach(el=>{
      const k = el.getAttribute('data-key');
      if(el.type==='checkbox') body[k] = el.checked;
      else if(el.type==='number') body[k] = parseInt(el.value,10);
      else body[k] = el.value;
    });
    setStatus(cfg.i18n?.saving || 'Zapisywanie...','info');
    if(saveBtn){ saveBtn.disabled = true; saveBtn.classList.add('is-busy'); }
    try{
      const r = await fetch(root+'settings', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN': cfg.nonce||''},
        credentials:'same-origin',
        body: JSON.stringify(body)
      });
      if(!r.ok) throw new Error('HTTP '+r.status);
      setStatus(cfg.i18n?.saved || 'Zapisano.','ok');
      toast(cfg.i18n?.saved || 'Zapisano.','ok');
      applyAutoLogout();
      syncSwitchPositions();
      // Live update organization name without reload
      try{
        if(typeof window!=='undefined'){
          window.MSC_ORG = window.MSC_ORG || {};
          if(typeof body.org_name!=='undefined'){
            window.MSC_ORG.name = String(body.org_name||'');
          }
          const brandEl = document.querySelector('.msc-d-brand');
          if(brandEl){
            const val = (window.MSC_ORG && window.MSC_ORG.name) ? window.MSC_ORG.name : (brandEl.getAttribute('data-brand-default')||'Panel Klubu');
            brandEl.textContent = val;
          }
        }
      }catch(_e){}
    }catch(e){
      setStatus(cfg.i18n?.saveError || 'Błąd zapisu','err');
      toast(cfg.i18n?.saveError || 'Błąd zapisu','err');
    } finally {
      if(saveBtn){ saveBtn.disabled = false; saveBtn.classList.remove('is-busy'); }
    }
  }

  // Auto logout: simple inactivity timer using minutes from settings
  let inactivityTimer=null; let lastActivity=Date.now();
  function resetActivity(){ lastActivity = Date.now(); }
  ['mousemove','keydown','click','scroll','touchstart'].forEach(ev=>{
    window.addEventListener(ev, resetActivity, {passive:true});
  });

  function applyAutoLogout(){
    if(inactivityTimer){ clearInterval(inactivityTimer); inactivityTimer=null; }
    const enabledEl = document.getElementById('msc-set-auto');
    const minutesEl = document.getElementById('msc-set-auto-min');
    if(!enabledEl || !minutesEl) return;
    if(!enabledEl.checked) return; // disabled
    const mins = parseInt(minutesEl.value,10) || 30;
    inactivityTimer = setInterval(()=>{
      const diffMin = (Date.now()-lastActivity)/60000;
      if(diffMin >= mins){
        clearInterval(inactivityTimer);
        // Redirect to WP logout
        window.location.href = (cfg.logoutUrl || (window.mscLogoutUrl || '/wp-login.php?action=logout'));
      }
    }, 30000); // check every 30s
  }

  // Make the on/off switches draggable like real sliders
  function setupSwitchDrag(){
    const TRAVEL = 24; // px travel distance of the knob
    function attach(wrap){
      const cb = wrap.querySelector('.msc-settings-checkbox');
      const sw = wrap.querySelector('.msc-settings-switch');
      if(!cb || !sw) return;
      const setPos = (checked)=>{
        sw.style.setProperty('--msc-switch-x', checked? TRAVEL+'px' : '0px');
        sw.style.setProperty('--msc-switch-fill', checked? '100%':'0%');
        wrap.classList.toggle('is-on', !!checked);
      };
      // sync on init and when checkbox changes via click/keyboard
  setPos(cb.checked);
  cb.addEventListener('change', ()=> setPos(cb.checked));

      // Make the whole toggle area clickable (including around the track)
      wrap.addEventListener('click', (e)=>{
        // If the click originated on the track/knob (label), skip here,
        // because the native label click will handle toggling or drag handler will set it.
        if(e.target === sw) return;
        // Flip state
        cb.checked = !cb.checked;
        cb.dispatchEvent(new Event('change', { bubbles:true }));
      });

      let dragging=false, pid=null;
      function calcRatio(clientX){
        const rect = sw.getBoundingClientRect();
        const r = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        return r;
      }
      function onDown(e){ dragging=true; pid=e.pointerId; if(sw.setPointerCapture) sw.setPointerCapture(pid); update(e); e.preventDefault(); }
  function update(e){ if(!dragging) return; const ratio = calcRatio(e.clientX); sw.style.setProperty('--msc-switch-x', (ratio*TRAVEL)+'px'); sw.style.setProperty('--msc-switch-fill', Math.round(ratio*100)+'%'); }
  function onUp(e){ if(!dragging) return; dragging=false; if(sw.releasePointerCapture && pid!=null) sw.releasePointerCapture(pid); const ratio = calcRatio(e.clientX); const checked = ratio >= 0.5; if(cb.checked!==checked){ cb.checked = checked; cb.dispatchEvent(new Event('change',{bubbles:true})); } setPos(checked); }
      sw.addEventListener('pointerdown', onDown);
      sw.addEventListener('pointermove', update);
      sw.addEventListener('pointerup', onUp);
      sw.addEventListener('pointercancel', onUp);
    }
    toggleWraps.forEach(attach);
  }

  function syncSwitchPositions(){
    const TRAVEL = 24;
    toggleWraps.forEach(w=>{
      const cb=w.querySelector('.msc-settings-checkbox');
      const sw=w.querySelector('.msc-settings-switch');
      if(!cb||!sw) return; sw.style.setProperty('--msc-switch-x', cb.checked? TRAVEL+'px':'0px');
    });
  }

  if(saveBtn){ saveBtn.addEventListener('click', save); }
  // Signal active view for background tuning
  try{ document.dispatchEvent(new CustomEvent('msc:view:settings')); }catch(_e){}
  setupSwitchDrag();
  load();
})();
