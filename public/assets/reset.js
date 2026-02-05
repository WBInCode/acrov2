(function(){
  const Cfg=window.MSC_RESET||{}; const root=(Cfg.root||'').replace(/\/?$/,'/');
  const $=(q,c=document)=>c.querySelector(q);
  function fb(el,msg,type){ if(!el) return; el.textContent=msg||''; el.className='msc-feedback'+(type?(' msc-'+type):''); el.setAttribute('role','status'); el.setAttribute('aria-live','polite'); }
  async function post(email){ const r=await fetch(root+'password/forgot',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email})}); let j=null; try{ j=await r.json(); }catch{} if(!r.ok){ throw new Error((j&&j.message)||''); } return j; }
  function init(){ const f=$('#msc-reset-form'); if(!f) return; const out=$('#msc-reset-status'); setTimeout(()=>$('#msc-reset-email')?.focus(),120); f.addEventListener('submit',e=>{ e.preventDefault(); fb(out,''); const email=$('#msc-reset-email')?.value.trim(); if(!email){ fb(out, Cfg.i18n?.enterEmail||'Podaj e-mail.','error'); return; } post(email).then(r=>{ fb(out,(r&&r.message)||Cfg.i18n?.sent||'Jeśli adres istnieje – wysłano link.','ok'); f.reset(); }).catch(()=>{ fb(out, Cfg.i18n?.sent||'Jeśli adres istnieje – wysłano link.','ok'); }); }); }
  document.addEventListener('DOMContentLoaded', init);
})();
