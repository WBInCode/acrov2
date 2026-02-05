(function(){
  const cfg = window.MSC_PW_COMPLETE || {};
  const api = (cfg.root||'').replace(/\/?$/,'/');
  const qs = new URLSearchParams(window.location.search);
  const login = qs.get('login');
  const key = qs.get('key');
  const $ = (q,c=document)=>c.querySelector(q);
  function feedback(msg,type){ const el=$('#msc-reset-complete-status'); if(!el) return; el.textContent=msg||''; el.className='msc-feedback'+(type?(' msc-'+type):''); }
  async function post(u,b){ const r=await fetch(u,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(b)}); let j=null; try{ j=await r.json(); }catch{}; if(!r.ok){ throw new Error((j&&j.message)||'Błąd'); } return j; }
  async function validate(){ if(!login||!key){ feedback('Brak parametrów linku.','error'); return false; } try{ const r=await post(api+'password/validate',{login,key}); if(!r.success){ feedback(r.message,'error'); return false; } feedback('Link poprawny. Ustaw nowe hasło.','ok'); return true; } catch(e){ feedback(e.message||'Link nieważny.','error'); return false; } }
  function mount(){ const f=$('#msc-reset-complete-form'); if(!f) return; validate(); f.addEventListener('submit', e=>{ e.preventDefault(); feedback(''); const a=$('#msc-new-pass-a').value||''; const b=$('#msc-new-pass-b').value||''; if(a.length<6){ feedback('Hasło za krótkie (min 6).','error'); return; } if(a!==b){ feedback('Hasła nie są identyczne.','error'); return; } post(api+'password/complete',{login,key,password:a}).then(r=>{ if(r.success){ feedback('Hasło zaktualizowane. Możesz się zalogować.','ok'); f.reset(); } else { feedback(r.message||'Błąd.','error'); } }).catch(err=>{ feedback(err.message||'Błąd zapisu.','error'); }); }); }
  document.addEventListener('DOMContentLoaded', mount);
  // Strength meter live update
  function score(p){ if(!p) return 0; let s=0; if(p.length>=6) s++; if(p.length>=10) s++; if(/[a-z]/.test(p)&&/[A-Z]/.test(p)) s++; if(/\d/.test(p)) s++; if(/[^\w\s]/.test(p)) s++; return Math.min(4, s); }
  function describe(s){ switch(s){ case 0: return 'Bardzo słabe'; case 1: return 'Słabe'; case 2: return 'Średnie'; case 3: return 'Dobre'; case 4: return 'Silne'; default: return '-'; } }
  document.addEventListener('DOMContentLoaded', ()=>{ const meter=document.getElementById('msc-pass-strength'); const inp=document.getElementById('msc-new-pass-a'); if(!meter||!inp) return; const label=meter.querySelector('.msc-ps-label'); const bar=meter.querySelector('.msc-ps-bar span'); function upd(){ const sc=score(inp.value); meter.setAttribute('data-score', String(sc)); const scales=[0.14,0.34,0.60,0.80,1]; if(bar){ bar.style.transform='scaleX('+scales[sc]+')'; } meter.style.setProperty('--msc-ps-scale', String(scales[sc])); if(label) label.textContent='Siła hasła: '+describe(sc); } inp.addEventListener('input', upd); upd(); });
})();