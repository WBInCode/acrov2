/**
 * MSC Notifications & Animations System
 * Global notification toasts, loading screens, and animations
 */
(function() {
  'use strict';

  // ============ NOTIFICATION TOAST SYSTEM ============
  const MSC_NOTIFY = {
    container: null,
    
    init() {
      if (this.container) return;
      this.container = document.createElement('div');
      this.container.className = 'msc-notify-container';
      this.container.setAttribute('aria-live', 'polite');
      document.body.appendChild(this.container);
    },
    
    show(message, type = 'info', duration = 4000) {
      this.init();
      
      const toast = document.createElement('div');
      toast.className = `msc-toast msc-toast-${type}`;
      
      const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
      };
      
      toast.innerHTML = `
        <span class="msc-toast-icon">${icons[type] || icons.info}</span>
        <span class="msc-toast-message">${message}</span>
        <button class="msc-toast-close" aria-label="Zamknij">×</button>
      `;
      
      this.container.appendChild(toast);
      
      // Trigger animation
      requestAnimationFrame(() => {
        toast.classList.add('msc-toast-show');
      });
      
      // Close button
      toast.querySelector('.msc-toast-close').addEventListener('click', () => {
        this.dismiss(toast);
      });
      
      // Auto dismiss
      if (duration > 0) {
        setTimeout(() => this.dismiss(toast), duration);
      }
      
      return toast;
    },
    
    dismiss(toast) {
      toast.classList.remove('msc-toast-show');
      toast.classList.add('msc-toast-hide');
      setTimeout(() => toast.remove(), 300);
    },
    
    success(msg, duration) { return this.show(msg, 'success', duration); },
    error(msg, duration) { return this.show(msg, 'error', duration); },
    warning(msg, duration) { return this.show(msg, 'warning', duration); },
    info(msg, duration) { return this.show(msg, 'info', duration); }
  };

  // ============ LOADING OVERLAY SYSTEM ============
  const MSC_LOADER = {
    overlay: null,
    count: 0,
    
    show(text = 'Ładowanie...') {
      this.count++;
      if (this.overlay) {
        this.overlay.querySelector('.msc-loader-text').textContent = text;
        return;
      }
      
      this.overlay = document.createElement('div');
      this.overlay.className = 'msc-loader-overlay';
      this.overlay.innerHTML = `
        <div class="msc-loader-content">
          <div class="msc-loader-logo">
            <img src="/assets/logo.png" alt="Acro Clinic" class="msc-loader-logo-img" onerror="this.style.display='none'">
            <div class="msc-loader-brand">Acro Clinic</div>
          </div>
          <div class="msc-loader-spinner">
            <svg class="msc-spinner-svg" viewBox="0 0 50 50">
              <circle class="msc-spinner-circle" cx="25" cy="25" r="20" fill="none" stroke-width="4"></circle>
            </svg>
          </div>
          <div class="msc-loader-text">${text}</div>
        </div>
      `;
      document.body.appendChild(this.overlay);
      requestAnimationFrame(() => this.overlay.classList.add('msc-loader-show'));
    },
    
    hide() {
      this.count = Math.max(0, this.count - 1);
      if (this.count > 0 || !this.overlay) return;
      
      this.overlay.classList.remove('msc-loader-show');
      setTimeout(() => {
        if (this.overlay) {
          this.overlay.remove();
          this.overlay = null;
        }
      }, 300);
    },
    
    forceHide() {
      this.count = 0;
      this.hide();
    }
  };

  // ============ PAGE TRANSITION SYSTEM ============
  const MSC_TRANSITION = {
    init() {
      // Add page load animation
      document.body.classList.add('msc-page-loading');
      
      window.addEventListener('load', () => {
        setTimeout(() => {
          document.body.classList.remove('msc-page-loading');
          document.body.classList.add('msc-page-loaded');
        }, 100);
      });
      
      // Animate internal links
      document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;
        
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || 
            link.target === '_blank' || e.ctrlKey || e.metaKey) return;
        
        // Check if same origin
        try {
          const url = new URL(href, window.location.origin);
          if (url.origin !== window.location.origin) return;
        } catch { return; }
        
        e.preventDefault();
        document.body.classList.add('msc-page-exit');
        
        setTimeout(() => {
          window.location.href = href;
        }, 200);
      });
    }
  };

  // ============ SCROLL ANIMATIONS ============
  const MSC_SCROLL = {
    observer: null,
    
    init() {
      if (!('IntersectionObserver' in window)) return;
      
      this.observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('msc-animate-in');
            this.observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      });
      
      // Observe elements
      this.observeElements();
      
      // Re-observe on dynamic content
      const mo = new MutationObserver(() => this.observeElements());
      mo.observe(document.body, { childList: true, subtree: true });
    },
    
    observeElements() {
      const selectors = [
        '.msc-widget',
        '.msc-card',
        '.msc-msg-item',
        '.msc-class-card',
        '.msc-sched-event',
        '.msc-table-row',
        '[data-animate]'
      ];
      
      document.querySelectorAll(selectors.join(',')).forEach(el => {
        if (!el.classList.contains('msc-animate-ready') && !el.classList.contains('msc-animate-in')) {
          el.classList.add('msc-animate-ready');
          this.observer.observe(el);
        }
      });
    }
  };

  // ============ BUTTON RIPPLE EFFECT ============
  const MSC_RIPPLE = {
    init() {
      document.addEventListener('click', (e) => {
        const btn = e.target.closest('button, .msc-btn-primary, .msc-btn-outline, .msc-widget, [role="button"]');
        if (!btn) return;
        
        const rect = btn.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'msc-ripple';
        ripple.style.left = (e.clientX - rect.left) + 'px';
        ripple.style.top = (e.clientY - rect.top) + 'px';
        
        btn.style.position = btn.style.position || 'relative';
        btn.style.overflow = 'hidden';
        btn.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
      });
    }
  };

  // ============ SMOOTH SCROLL FOR NAV ============
  const MSC_SMOOTH_NAV = {
    init() {
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          const targetId = this.getAttribute('href');
          if (targetId === '#') return;
          
          const target = document.querySelector(targetId);
          if (target) {
            e.preventDefault();
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });
    }
  };

  // ============ CONFIRM MODAL (GLOBAL) ============
  window.mscConfirm = function(options = {}) {
    return new Promise((resolve) => {
      const {
        title = 'Potwierdzenie',
        message = 'Czy na pewno?',
        okLabel = 'Potwierdź',
        cancelLabel = 'Anuluj',
        danger = false,
        icon = danger ? '⚠️' : '❓'
      } = options;
      
      // Remove existing
      document.querySelectorAll('.msc-confirm-overlay').forEach(n => n.remove());
      
      const overlay = document.createElement('div');
      overlay.className = 'msc-confirm-overlay';
      overlay.innerHTML = `
        <div class="msc-confirm-modal">
          <div class="msc-confirm-icon">${icon}</div>
          <h3 class="msc-confirm-title">${title}</h3>
          <p class="msc-confirm-message">${message}</p>
          <div class="msc-confirm-buttons">
            <button type="button" class="msc-confirm-btn msc-confirm-cancel">${cancelLabel}</button>
            <button type="button" class="msc-confirm-btn msc-confirm-ok ${danger ? 'msc-confirm-danger' : ''}">${okLabel}</button>
          </div>
        </div>
      `;
      
      document.body.appendChild(overlay);
      requestAnimationFrame(() => overlay.classList.add('msc-confirm-show'));
      
      const cleanup = (result) => {
        overlay.classList.remove('msc-confirm-show');
        setTimeout(() => overlay.remove(), 200);
        resolve(result);
      };
      
      overlay.querySelector('.msc-confirm-cancel').onclick = () => cleanup(false);
      overlay.querySelector('.msc-confirm-ok').onclick = () => cleanup(true);
      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) cleanup(false);
      });
      
      document.addEventListener('keydown', function esc(e) {
        if (e.key === 'Escape') {
          document.removeEventListener('keydown', esc);
          cleanup(false);
        }
      });
      
      overlay.querySelector('.msc-confirm-ok').focus();
    });
  };

  // ============ INITIALIZE ============
  function init() {
    MSC_TRANSITION.init();
    MSC_SCROLL.init();
    MSC_RIPPLE.init();
    MSC_SMOOTH_NAV.init();
    
    // Expose globally
    window.mscNotify = MSC_NOTIFY;
    window.mscLoader = MSC_LOADER;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
