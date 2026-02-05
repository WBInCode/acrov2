(function(){
  // Start shared background net (gold) on register view without global body/html mutations
  function startNet(){
    try{
      if(window.MSC_BG_NET){ window.MSC_BG_NET.start({ id:'msc-bg-net', tone:'gold', density:0.08, speed:0.35, opacity:0.22, force:true }); }
    }catch(_e){}
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', startNet); else startNet();
  window.addEventListener('load', startNet);
  window.addEventListener('pageshow', startNet);
  const Cfg=window.MSC_REG||{}; const root=(Cfg.root||'').replace(/\/?$/,'/');
  const $=(q,c=document)=>c.querySelector(q);
  function fb(el,msg,type){ if(!el) return; el.textContent=msg||''; el.className='msc-feedback'+(type?(' msc-'+type):''); el.setAttribute('role','status'); el.setAttribute('aria-live','polite'); }
  async function post(url,body){ const r=await fetch(url+'register',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)}); let j=null; try{ j=await r.json(); }catch{} if(!r.ok){ throw new Error((j&&j.message)||'Błąd rejestracji.'); } return j; }
  function initPassToggle(){ document.addEventListener('click',e=>{ const b=e.target.closest('.msc-pass-toggle'); if(!b) return; const id=b.getAttribute('data-target'); const inp=document.getElementById(id); if(!inp) return; const is=inp.type==='password'; inp.type=is?'text':'password'; b.setAttribute('aria-pressed',is?'true':'false'); }); }
  function init(){ const f=$('#msc-reg-form'); if(!f) return; initPassToggle(); const out=$('#msc-reg-status'); setTimeout(()=>{ $('#msc-reg-email')?.focus(); },120); f.addEventListener('submit',e=>{ e.preventDefault(); fb(out,''); const email=$('#msc-reg-email')?.value.trim(); const pass=$('#msc-reg-pass')?.value||''; const first=$('#msc-reg-first')?.value.trim(); const last=$('#msc-reg-last')?.value.trim(); if(!email||!pass||!first||!last){ fb(out,'Wypełnij wszystkie pola.','error'); return; } if(pass.length<6){ fb(out,'Hasło za krótkie (min 6).','error'); return; } post(root,{email,password:pass,first_name:first,last_name:last}).then(()=>{ fb(out,'Rejestracja przyjęta. Poczekaj na akceptację.','ok'); f.reset(); $('#msc-reg-email')?.focus(); }).catch(err=>fb(out,err.message,'error')); }); }

  // Strength meter for standalone register view
  function score(p){ if(!p) return 0; let s=0; if(p.length>=6) s++; if(p.length>=10) s++; if(/[a-z]/.test(p)&&/[A-Z]/.test(p)) s++; if(/\d/.test(p)) s++; if(/[^\w\s]/.test(p)) s++; return Math.min(4, s); }
  function describe(s){ switch(s){ case 0: return 'Bardzo słabe'; case 1: return 'Słabe'; case 2: return 'Średnie'; case 3: return 'Dobre'; case 4: return 'Silne'; default: return '-'; } }
  function initStrength(){ const meter=$('#msc-pass-strength'); const inp=$('#msc-reg-pass'); if(!meter||!inp) return; const label=meter.querySelector('.msc-ps-label'); const bar=meter.querySelector('.msc-ps-bar span'); function update(){ const sc=score(inp.value); meter.setAttribute('data-score', String(sc)); const scales=[0.14,0.34,0.60,0.80,1]; if(bar){ bar.style.transform='scaleX('+scales[sc]+')'; } meter.style.setProperty('--msc-ps-scale', String(scales[sc])); if(label) label.textContent='Siła hasła: '+describe(sc); } inp.addEventListener('input', update); update(); }
  document.addEventListener('DOMContentLoaded', initStrength);
  document.addEventListener('DOMContentLoaded', init);
})();
