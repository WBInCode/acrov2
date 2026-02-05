// Clean redesigned standalone login + forgot password script
(function(){
  // Avoid global body/html mutations; visuals are contained in plugin wrappers
  function $(id){ return document.getElementById(id); }
  function feedback(el,msg,type){
    if(!el) return;
    el.textContent = msg || '';
    el.className = 'msc-feedback' + (type?(' msc-'+type):'');
    el.setAttribute('role','status');
    el.setAttribute('aria-live','polite');
  }
  function root(){
    var r = (window.MSC_LOGIN && window.MSC_LOGIN.root) || '';
    return r.replace(/\/?$/,'/');
  }
  function post(path,data){
    return fetch(root()+path,{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify(data||{})
    }).then(function(res){
      return res.json().catch(function(){ return {}; }).then(function(j){
        if(!res.ok) throw new Error(j && j.message ? j.message : 'Błąd');
        return j;
      });
    });
  }

  var statusEl = $('msc-login-status');
  var loginForm = $('msc-login-form');
  var forgotForm = $('msc-forgot-form');
  var showForgot = $('msc-show-forgot');
  var forgotCancel = $('msc-forgot-cancel');
  var forgotStatus = $('msc-forgot-status');

  if(showForgot && loginForm && forgotForm){
    showForgot.addEventListener('click', function(e){
      e.preventDefault();
      loginForm.classList.add('hidden');
      forgotForm.classList.remove('hidden');
      var fe = $('msc-forgot-email'); if(fe) fe.focus();
      feedback(statusEl,'');
    });
  }
  if(forgotCancel && loginForm && forgotForm){
    forgotCancel.addEventListener('click', function(e){
      e.preventDefault();
      forgotForm.classList.add('hidden');
      loginForm.classList.remove('hidden');
      var le=$('msc-login-email'); if(le) le.focus();
    });
  }

  if(loginForm){
    loginForm.addEventListener('submit', function(e){
      e.preventDefault();
      feedback(statusEl,'');
      var emailEl=$('msc-login-email');
      var passEl=$('msc-login-pass');
      var email = emailEl && emailEl.value ? emailEl.value.trim() : '';
      var pass  = passEl && passEl.value ? passEl.value : '';
      if(!email || !pass){
        feedback(statusEl,'Wypełnij wszystkie pola.','error');
        if(emailEl) emailEl.focus();
        return;
      }
      var optEl = $('msc-login-optin');
      var optIn = !!(optEl && optEl.checked);
      // Use plugin login endpoint so auth cookie is set and opt_in can be stored
      post('login',{email:email,password:pass, opt_in: optIn}).then(function(){
        feedback(statusEl,'Zalogowano. Trwa odświeżanie…','ok');
        setTimeout(function(){ window.location.reload(); },700);
      }).catch(function(err){
        feedback(statusEl,(err && err.message)||'Błąd logowania','error');
      });
    });
  }

  if(forgotForm){
    forgotForm.addEventListener('submit', function(e){
      e.preventDefault();
      var emEl=$('msc-forgot-email');
      var em = emEl && emEl.value ? emEl.value.trim() : '';
      if(!em){ feedback(forgotStatus,'Podaj e-mail.','error'); if(emEl) emEl.focus(); return; }
      feedback(forgotStatus,'Wysyłanie...');
      post('msc/v1/password/forgot',{email:em}).then(function(r){
        feedback(forgotStatus,(r && r.message) || 'Jeśli adres istnieje – wysłano link.','ok');
        if(emEl) emEl.value='';
      }).catch(function(){
        feedback(forgotStatus,'Jeśli adres istnieje – wysłano link.','ok');
      });
    });
  }

  setTimeout(function(){ var le=$('msc-login-email'); if(le) le.focus(); },120);
})();

// Animated background net (gold tone) for login page only
(function(){
  try{
    function start(){
      var loginShell = document.querySelector('#msc-login');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!loginShell){
    // Retry later – builder may inject the view slightly after DOMContentLoaded
    setTimeout(start, 250);
    return;
  }

  // Do not add global black background classes

    // Prefer shared module if present
    if(window.MSC_BG_NET){ window.MSC_BG_NET.start({ id:'msc-bg-net', tone:'gold', density:0.08, speed:0.35, opacity:0.22, force:true }); return; }
    // Fallback: inline implementation (kept for robustness)
    var root = document.getElementById('msc-bg-net');
    if(!root){ root = document.createElement('div'); root.id = 'msc-bg-net'; root.className = 'msc-bg-net'; document.body.appendChild(root); }
    try{ document.body.classList.add('msc-has-net'); }catch(_e){}
    if(!root.classList.contains('msc-animate-force')) root.classList.add('msc-animate-force');
    if(root.dataset._inited) return; root.dataset._inited='1';

    // Canvas setup
    var cvs = document.createElement('canvas');
    var ctx = cvs.getContext('2d', { alpha:true });
    root.appendChild(cvs);

    var W=1, H=1, DPR=1;
    var NODES=[]; var LINK_DIST=0; var NODE_SIZE=0;
    var density = 0.08; // nodes per area factor
    var speed = 0.35;   // base velocity factor
    var baseOpacity = 0.22; // overall alpha multiplier
    var COLORS = { node:'#D4AF37', line:'rgba(212,175,55,0.45)', glow:'#D4AF37', core:'#F2D16B' };

    function rnd(a,b){ return a + Math.random()*(b-a); }
    function spawn(){
      var ang = Math.random()*Math.PI*2;
      var s = speed * rnd(0.5,1.5);
      return { x:Math.random()*W, y:Math.random()*H, vx:Math.cos(ang)*s, vy:Math.sin(ang)*s, r:Math.random()*Math.PI, rv:rnd(-0.002,0.002), a:rnd(0.5,1), av:rnd(-0.005,0.005) };
    }

    function resize(){
      // Full page coverage (viewport or scroll height)
      W = window.innerWidth;
  H = window.innerHeight;
      DPR = Math.min(2, window.devicePixelRatio||1);
      cvs.width = (W*DPR)|0; cvs.height = (H*DPR)|0;
      cvs.style.width = W+'px'; cvs.style.height = H+'px';
      root.style.width = W+'px'; root.style.height = H+'px';
      LINK_DIST = Math.max(80, Math.min(180, Math.sqrt(W*H)*0.08));
      NODE_SIZE = Math.max(1, Math.min(2.2, Math.sqrt(W*H)/1200));
      var target = Math.max(30, (W*H/10000)*density)|0;
      if (NODES.length > target) NODES.length = target;
      else while (NODES.length < target) NODES.push(spawn());
    }

    function tick(){
      ctx.clearRect(0,0,cvs.width,cvs.height);
      ctx.save(); ctx.scale(DPR,DPR);
      // Move nodes
      for (var i=0;i<NODES.length;i++){
        var a=NODES[i];
        a.x+=a.vx; a.y+=a.vy; a.r+=a.rv; a.a+=a.av;
        if (a.a<0.4||a.a>1) a.av*=-1;
        if (a.x<-20) a.x=W+20; if (a.x>W+20) a.x=-20;
        if (a.y<-20) a.y=H+20; if (a.y>H+20) a.y=-20;
      }
      // Links
      ctx.lineWidth=1;
      for (var i2=0;i2<NODES.length;i2++){
        var aa=NODES[i2]; var links=0;
        for (var j=i2+1;j<NODES.length && links<4;j++){
          var bb=NODES[j]; var dx=aa.x-bb.x, dy=aa.y-bb.y; var d=Math.hypot(dx,dy);
          if (d<LINK_DIST){
            var alpha = baseOpacity*(1-d/LINK_DIST)*0.9;
            ctx.strokeStyle = COLORS.line;
            ctx.globalAlpha = alpha;
            ctx.beginPath(); ctx.moveTo(aa.x,aa.y); ctx.lineTo(bb.x,bb.y); ctx.stroke();
            links++;
          }
        }
      }
      // Nodes (rotated squares with glow)
      for (var k=0;k<NODES.length;k++){
        var n=NODES[k]; var s = NODE_SIZE*3*(0.8+(k%7)/35);
        ctx.save(); ctx.translate(n.x,n.y); ctx.rotate(n.r);
        ctx.globalAlpha = Math.min(1, baseOpacity*1.6*n.a);
        ctx.shadowBlur = 12; ctx.shadowColor = COLORS.glow; ctx.fillStyle = COLORS.node;
        ctx.fillRect(-s/2, -s/2, s, s);
        ctx.globalAlpha = Math.min(1, baseOpacity*2*n.a);
        ctx.shadowBlur = 0; ctx.fillStyle = COLORS.core;
        ctx.fillRect(-s*0.3, -s*0.3, s*0.6, s*0.6);
        ctx.restore();
      }

      ctx.restore();
      requestAnimationFrame(tick);
    }

      window.addEventListener('resize', resize);
      resize(); requestAnimationFrame(tick);

      // Cleanup/resize on bfcache return
      window.addEventListener('pageshow', function(e){ if(e.persisted) resize(); });
    }
    if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', start); else start();
    window.addEventListener('load', start);
    window.addEventListener('pageshow', start);
    // Retry a few times if missing due to timing
    (function retryInit(attempt){ if(attempt>3) return; if(!document.querySelector('#msc-bg-net canvas')){ start(); setTimeout(()=>retryInit(attempt+1), 350); } })(1);
  }catch(_e){ /* ignore */ }
})();
