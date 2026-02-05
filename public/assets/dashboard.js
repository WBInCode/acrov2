(function(){
  // Ensure the dashboard always has the net container; start via shared module when possible.
  function ensureContainer(){
    let root = document.getElementById('msc-bg-net');
    if(!root){ root = document.createElement('div'); root.id='msc-bg-net'; root.className='msc-bg-net'; document.body.appendChild(root); }
    try{ document.body.classList.add('msc-has-net', 'msc-abs-black'); }catch(_e){}
    return root;
  }
  function tryStart(){
    try{
      const root = ensureContainer();
      // Prefer shared API; force=true to bypass reduced-motion on showcase machines
      if(window.MSC_BG_NET && typeof window.MSC_BG_NET.start==='function'){
        window.MSC_BG_NET.start({ id:'msc-bg-net', tone:'gold', density:0.055, speed:0.28, opacity:0.16, force:true });
        return true;
      }
      // Fallback lightweight animation if shared module isn’t loaded yet
      if(root && !root.querySelector('canvas')){
        const cvs=document.createElement('canvas'); const ctx=cvs.getContext('2d',{alpha:true}); root.appendChild(cvs);
        let W=1,H=1,DPR=1; let N=[]; let L=0; let S=0; const COL={ node:'#D4AF37', line:'rgba(212,175,55,0.32)', glow:'#D4AF37', core:'#F2D16B' };
        const density=0.04, speed=0.24, op=0.12;
        function rnd(a,b){ return a + Math.random()*(b-a); }
        function spawn(){ const ang=Math.random()*Math.PI*2; const s=speed*rnd(0.5,1.5); return { x:Math.random()*W, y:Math.random()*H, vx:Math.cos(ang)*s, vy:Math.sin(ang)*s }; }
        function resize(){ W=window.innerWidth; H=Math.max(window.innerHeight, document.documentElement.scrollHeight); DPR=Math.min(2, window.devicePixelRatio||1); cvs.width=(W*DPR)|0; cvs.height=(H*DPR)|0; cvs.style.width=W+'px'; cvs.style.height=H+'px'; root.style.width=W+'px'; root.style.height=H+'px'; L=Math.max(80, Math.min(180, Math.sqrt(W*H)*0.08)); S=Math.max(1, Math.min(2.0, Math.sqrt(W*H)/1250)); const target=Math.max(22, (W*H/10000)*density)|0; if(N.length>target) N.length=target; else while(N.length<target) N.push(spawn()); }
        function tick(){ ctx.clearRect(0,0,cvs.width,cvs.height); ctx.save(); ctx.scale(DPR,DPR); ctx.lineWidth=1; for(let i=0;i<N.length;i++){ const a=N[i]; a.x+=a.vx; a.y+=a.vy; if(a.x<-20) a.x=W+20; if(a.x>W+20) a.x=-20; if(a.y<-20) a.y=H+20; if(a.y>H+20) a.y=-20; }
          for(let i=0;i<N.length;i++){ const a=N[i]; let links=0; for(let j=i+1;j<N.length && links<3;j++){ const b=N[j]; const dx=a.x-b.x, dy=a.y-b.y; const d=Math.hypot(dx,dy); if(d<L){ const alpha=op*(1-d/L)*0.9; ctx.strokeStyle=COL.line; ctx.globalAlpha=alpha; ctx.beginPath(); ctx.moveTo(a.x,a.y); ctx.lineTo(b.x,b.y); ctx.stroke(); links++; } } }
          for(let i=0;i<N.length;i++){ const n=N[i]; const s=S*3*(0.8+(i%7)/35); ctx.globalAlpha=op; ctx.shadowBlur=8; ctx.shadowColor=COL.glow; ctx.fillStyle=COL.node; ctx.fillRect(n.x-s/2,n.y-s/2,s,s); }
          ctx.restore(); requestAnimationFrame(tick);
        }
        window.addEventListener('resize', resize); resize(); requestAnimationFrame(tick);
      }
      return true;
    }catch(_e){ return false; }
  }
  function start(){ if(!tryStart()){ setTimeout(start, 250); } }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', start); else start();
  window.addEventListener('load', start);
  // Friendly retries for late theme builders
  (function retry(i){ if(i>6) return; setTimeout(start, 350*i); })(1);
})();
