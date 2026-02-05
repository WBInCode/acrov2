// Shared background net (Canvas) — matches the AcroClinic example logic
// Usage: window.MSC_BG_NET.start({ id, tone, density, speed, opacity, force })
(function(){
  const API = {
    start(opts){ try{ return init(opts||{}); }catch(_e){ /* ignore */ } },
    update(opts){ /* replaced at runtime by init */ try{ /* no-op until initialized */ }catch(_e){} }
  };
  function init(options){
    const id = options.id || 'msc-bg-net';
    let root = document.getElementById(id);
    if(!root){ root = document.createElement('div'); root.id = id; root.className = 'msc-bg-net'; document.body.appendChild(root); }
    try{ document.body.classList.add('msc-has-net'); }catch(_e){}
  const force = !!options.force; // force animation despite reduced motion
  if(!force && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches){ return; }
  // Ensure CSS won't hide the canvas layer under reduced motion
  if(force && !root.classList.contains('msc-animate-force')){ root.classList.add('msc-animate-force'); }
    if(root.dataset._inited) return; root.dataset._inited = '1';

  const tone = String((options.tone || root.dataset.tone || 'gold')).toLowerCase();
  let density = Math.max(0.02, parseFloat(options.density ?? root.dataset.density ?? '0.08'));
  let speed = Math.max(0.05, parseFloat(options.speed ?? root.dataset.speed ?? '0.35'));
  let baseOpacity = Math.max(0.05, Math.min(1, parseFloat(options.opacity ?? root.dataset.opacity ?? '0.22')));
    const COLORS = {
      gold:  { node:'#D4AF37', line:'rgba(212,175,55,0.45)', glow:'#D4AF37', core:'#F2D16B' },
      white: { node:'#FFFFFF', line:'rgba(255,255,255,0.35)', glow:'#FFFFFF', core:'#FFFFFF' }
    };
    const C = COLORS[tone] || COLORS.gold;

    const cvs = document.createElement('canvas');
    const ctx = cvs.getContext('2d', { alpha:true });
    root.appendChild(cvs);

    let W=1, H=1, DPR=Math.min(2, window.devicePixelRatio||1);
    let NODES=[], LINK_DIST=0, NODE_SIZE=0;

    function rnd(a,b){ return a + Math.random()*(b-a); }
    function spawn(){
      const ang = Math.random()*Math.PI*2; const s = speed * rnd(0.5,1.5);
      return { x:Math.random()*W, y:Math.random()*H, vx:Math.cos(ang)*s, vy:Math.sin(ang)*s, r:Math.random()*Math.PI, rv:rnd(-0.002,0.002), a:rnd(0.5,1), av:rnd(-0.005,0.005) };
    }
    function resize(){
      // Cover full scrollable page height to avoid white gutters below the viewport
      W = window.innerWidth; H = Math.max(window.innerHeight, document.documentElement.scrollHeight);
      DPR = Math.min(2, window.devicePixelRatio||1);
      cvs.width = (W*DPR)|0; cvs.height = (H*DPR)|0;
      cvs.style.width = W+'px'; cvs.style.height = H+'px';
      root.style.width = W+'px'; root.style.height = H+'px';
      LINK_DIST = Math.max(80, Math.min(180, Math.sqrt(W*H)*0.08));
      NODE_SIZE = Math.max(1, Math.min(2.2, Math.sqrt(W*H)/1200));
      const target = Math.max(30, (W*H/10000)*density)|0;
      if (NODES.length > target) NODES.length = target; else while (NODES.length < target) NODES.push(spawn());
    }
    function tick(){
      ctx.clearRect(0,0,cvs.width,cvs.height);
      ctx.save(); ctx.scale(DPR,DPR);
      // motion
      for (let i=0;i<NODES.length;i++){
        const a=NODES[i]; a.x+=a.vx; a.y+=a.vy; a.r+=a.rv; a.a+=a.av;
        if (a.a<0.4||a.a>1) a.av*=-1;
        if (a.x<-20) a.x=W+20; if (a.x>W+20) a.x=-20;
        if (a.y<-20) a.y=H+20; if (a.y>H+20) a.y=-20;
      }
      // links
      ctx.lineWidth=1;
      for (let i=0;i<NODES.length;i++){
        const a=NODES[i]; let links=0;
        for (let j=i+1;j<NODES.length && links<4;j++){
          const b=NODES[j]; const dx=a.x-b.x, dy=a.y-b.y; const d=Math.hypot(dx,dy);
          if (d<LINK_DIST){ const alpha = baseOpacity*(1-d/LINK_DIST)*0.9; ctx.strokeStyle = C.line; ctx.globalAlpha = alpha; ctx.beginPath(); ctx.moveTo(a.x,a.y); ctx.lineTo(b.x,b.y); ctx.stroke(); links++; }
        }
      }
      // nodes
      for (let i=0;i<NODES.length;i++){
        const n=NODES[i]; const s = NODE_SIZE*3*(0.8+(i%7)/35);
        ctx.save(); ctx.translate(n.x,n.y); ctx.rotate(n.r);
        ctx.globalAlpha = Math.min(1, baseOpacity*1.6*n.a);
        ctx.shadowBlur = 12; ctx.shadowColor = C.glow; ctx.fillStyle = C.node; ctx.fillRect(-s/2, -s/2, s, s);
        ctx.globalAlpha = Math.min(1, baseOpacity*2*n.a);
        ctx.shadowBlur = 0; ctx.fillStyle = C.core; ctx.fillRect(-s*0.3, -s*0.3, s*0.6, s*0.6);
        ctx.restore();
      }
      ctx.restore(); requestAnimationFrame(tick);
    }
    window.addEventListener('resize', resize);
    // Expose live update hook for auto starter
    API.update = function(newOpts){
      try{
        if(typeof newOpts !== 'object' || !newOpts) return;
        if('density' in newOpts){
          const d = parseFloat(newOpts.density);
          if(!Number.isNaN(d)) density = Math.max(0.02, d);
        }
        if('speed' in newOpts){
          const s = parseFloat(newOpts.speed);
          if(!Number.isNaN(s)) speed = Math.max(0.05, s);
        }
        if('opacity' in newOpts){
          const o = parseFloat(newOpts.opacity);
          if(!Number.isNaN(o)) baseOpacity = Math.max(0.05, Math.min(1, o));
        }
        resize();
      }catch(_e){ /* ignore */ }
    };
    // Resize when layout or safe-area changes can affect viewport box (mobile toolbars)
    try{
      if('ResizeObserver' in window){
        const ro = new ResizeObserver(()=>resize());
        ro.observe(document.documentElement);
      }
    }catch(_e){}
    resize(); requestAnimationFrame(tick);
  }
  if(!window.MSC_BG_NET){ window.MSC_BG_NET = API; }
})();
