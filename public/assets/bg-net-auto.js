(function(){
  function start(){
    try{
  // Do not add global black background classes; keep visuals scoped
      // Pre-create the container early to allow CSS :has() selectors to react
      if(!document.getElementById('msc-bg-net')){
        const root = document.createElement('div'); root.id = 'msc-bg-net'; root.className='msc-bg-net'; document.body.appendChild(root);
      }
      if(!window.MSC_BG_NET) return; // wait for module
      window.MSC_BG_NET.start({ id:'msc-bg-net', tone:'gold', density:0.08, speed:0.35, opacity:0.22, force:true });
      // Per-view tuning: adjust intensity based on known shells/containers
      try{
        const b = document.body;
        const isAuth = b.querySelector('#msc-login, #msc-reset, #msc-register, .msc-auth-shell');
        const isDash = b.querySelector('.msc-dashboard, .msc-d-main, #msc-d-content');
        if(isAuth){
          // Auth/Register: slightly stronger for a hero feel
          window.MSC_BG_NET.update({ density:0.09, speed:0.36, opacity:0.24 });
        }else if(isDash){
          // Dashboard: calmer but present
          window.MSC_BG_NET.update({ density:0.055, speed:0.28, opacity:0.16 });
        }else{
          // Generic pages: subtle
          window.MSC_BG_NET.update({ density:0.045, speed:0.24, opacity:0.12 });
        }
      }catch(_e){}
    }catch(_e){ /* ignore */ }
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', start); else start();
  window.addEventListener('load', start);
  window.addEventListener('pageshow', start);
  // light retry in case theme injects late
  (function retry(i){ if(i>4) return; setTimeout(function(){ start(); retry(i+1); }, 350); })(1);
  // Observe DOM mutations (builders, SPA-like tab switches) and ensure the net exists
  try{
    const mo = new MutationObserver(function(){ start(); });
    mo.observe(document.documentElement, { childList:true, subtree:true, attributes:false });
  }catch(_e){}
  // Attendance-specific hook
  try{
    document.addEventListener('msc:view:attendance', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.06, speed:0.28, opacity:0.16 }); } }catch(_e){}
    });
  }catch(_e){}
  // Schedule view
  try{
    document.addEventListener('msc:view:schedule', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.055, speed:0.28, opacity:0.15 }); } }catch(_e){}
    });
  }catch(_e){}
  // Approvals view
  try{
    document.addEventListener('msc:view:approvals', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.05, speed:0.26, opacity:0.14 }); } }catch(_e){}
    });
  }catch(_e){}
  // Class types view
  try{
    document.addEventListener('msc:view:class-types', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.05, speed:0.26, opacity:0.14 }); } }catch(_e){}
    });
  }catch(_e){}
  // My attendance (user) view
  try{
    document.addEventListener('msc:view:myatt', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.045, speed:0.24, opacity:0.12 }); } }catch(_e){}
    });
  }catch(_e){}
  // Settings view
  try{
    document.addEventListener('msc:view:settings', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.042, speed:0.24, opacity:0.11 }); } }catch(_e){}
    });
  }catch(_e){}
  // Payments view
  try{
    document.addEventListener('msc:view:payments', function(){
      try{ start(); if(window.MSC_BG_NET && window.MSC_BG_NET.update){ window.MSC_BG_NET.update({ density:0.05, speed:0.26, opacity:0.14 }); } }catch(_e){}
    });
  }catch(_e){}
})();
