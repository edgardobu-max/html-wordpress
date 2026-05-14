/**
 * Noticias Al Día v3 — main.js
 * Header, Ticker, Search, Mobile Menu, Lazy Load override
 */
(function ($) {
  'use strict';

  /* ─────────────────────────────────────────
     FORZAR IMÁGENES VISIBLES
     Combate LiteSpeed Cache / Elementor lazy load
  ───────────────────────────────────────── */
  function forceImagesVisible() {
    var imgs = document.querySelectorAll('img');
    imgs.forEach(function (img) {
      img.style.setProperty('opacity', '1', 'important');
      img.style.setProperty('visibility', 'visible', 'important');

      // Si tiene data-src (lazy), mover a src
      if (img.dataset.src && !img.src) {
        img.src = img.dataset.src;
      }
      if (img.dataset.lazySrc) {
        img.src = img.dataset.lazySrc;
      }
    });
  }

  // Ejecutar al cargar y tras DOMContentLoaded
  forceImagesVisible();
  document.addEventListener('DOMContentLoaded', forceImagesVisible);
  window.addEventListener('load', forceImagesVisible);

  /* ─────────────────────────────────────────
     MOBILE MENU TOGGLE
  ───────────────────────────────────────── */
  document.addEventListener('DOMContentLoaded', function () {
    var menuToggle = document.getElementById('menu-toggle');
    var mainNav    = document.getElementById('main-nav');
    var overlay    = null;

    if (menuToggle && mainNav) {
      // Crear overlay
      overlay = document.createElement('div');
      overlay.className = 'nav-overlay';
      overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:998;display:none;';
      document.body.appendChild(overlay);

      menuToggle.addEventListener('click', function () {
        var isOpen = mainNav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        overlay.style.display = isOpen ? 'block' : 'none';
        document.body.style.overflow = isOpen ? 'hidden' : '';
      });

      overlay.addEventListener('click', function () {
        mainNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        overlay.style.display = 'none';
        document.body.style.overflow = '';
      });

      // Cerrar con Escape
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
          mainNav.classList.remove('is-open');
          menuToggle.setAttribute('aria-expanded', 'false');
          overlay.style.display = 'none';
          document.body.style.overflow = '';
        }
      });
    }

    /* ─────────────────────────────────────────
       SEARCH PANEL TOGGLE
    ───────────────────────────────────────── */
    var searchToggle = document.getElementById('search-toggle');
    var searchPanel  = document.getElementById('search-panel');

    if (searchToggle && searchPanel) {
      searchToggle.addEventListener('click', function () {
        var isHidden = searchPanel.hidden;
        searchPanel.hidden = !isHidden;
        searchToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');

        if (isHidden) {
          var searchField = searchPanel.querySelector('.search-field');
          if (searchField) {
            setTimeout(function () { searchField.focus(); }, 100);
          }
        }
      });

      // Cerrar search con Escape
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !searchPanel.hidden) {
          searchPanel.hidden = true;
          searchToggle.setAttribute('aria-expanded', 'false');
          searchToggle.focus();
        }
      });
    }

    /* ─────────────────────────────────────────
       STICKY HEADER — añadir clase al hacer scroll
    ───────────────────────────────────────── */
    var siteHeader = document.getElementById('site-header');
    if (siteHeader) {
      window.addEventListener('scroll', function () {
        if (window.scrollY > 50) {
          siteHeader.classList.add('header--scrolled');
        } else {
          siteHeader.classList.remove('header--scrolled');
        }
      }, { passive: true });
    }

    /* ─────────────────────────────────────────
       TICKER — reiniciar animación si viewport change
    ───────────────────────────────────────── */
    var tickerTrack = document.querySelector('.ticker-track');
    if (tickerTrack) {
      // Pausar al hover (CSS lo maneja, pero por si acaso)
      tickerTrack.addEventListener('mouseenter', function () {
        tickerTrack.style.animationPlayState = 'paused';
      });
      tickerTrack.addEventListener('mouseleave', function () {
        tickerTrack.style.animationPlayState = 'running';
      });
    }

    /* ─────────────────────────────────────────
       SMOOTH SCROLL para anclas internas
    ───────────────────────────────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          var headerH = siteHeader ? siteHeader.offsetHeight : 0;
          var top = target.getBoundingClientRect().top + window.scrollY - headerH - 10;
          window.scrollTo({ top: top, behavior: 'smooth' });
        }
      });
    });

    /* ─────────────────────────────────────────
       BACK TO TOP (crear dinámicamente)
    ───────────────────────────────────────── */
    var backTop = document.createElement('button');
    backTop.id = 'back-to-top';
    backTop.innerHTML = '↑';
    backTop.setAttribute('aria-label', 'Volver al inicio');
    backTop.style.cssText = [
      'position:fixed',
      'bottom:24px',
      'right:24px',
      'width:44px',
      'height:44px',
      'background:' + getComputedStyle(document.documentElement).getPropertyValue('--color-accent') || '#cc0000',
      'color:#fff',
      'border:none',
      'border-radius:0',
      'font-size:1.2rem',
      'cursor:pointer',
      'z-index:800',
      'display:none',
      'align-items:center',
      'justify-content:center',
      'box-shadow:0 2px 8px rgba(0,0,0,0.2)',
      'transition:opacity 0.3s',
    ].join(';');

    document.body.appendChild(backTop);

    window.addEventListener('scroll', function () {
      backTop.style.display = window.scrollY > 400 ? 'flex' : 'none';
    }, { passive: true });

    backTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ─────────────────────────────────────────
       READING PROGRESS BAR
    ───────────────────────────────────────── */
    if (document.body.classList.contains('single-post') || document.querySelector('.single-article')) {
      var progressBar = document.createElement('div');
      progressBar.id = 'reading-progress';
      progressBar.style.cssText = [
        'position:fixed',
        'top:0',
        'left:0',
        'height:3px',
        'background:#cc0000',
        'width:0%',
        'z-index:1001',
        'transition:width 0.1s linear',
      ].join(';');
      document.body.appendChild(progressBar);

      window.addEventListener('scroll', function () {
        var scrollTop  = window.scrollY || document.documentElement.scrollTop;
        var docHeight  = document.documentElement.scrollHeight - window.innerHeight;
        var progress   = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        progressBar.style.width = Math.min(100, progress) + '%';
      }, { passive: true });
    }

    /* ─────────────────────────────────────────
       ADSBYGOOGLE — push si window.adsbygoogle existe
    ───────────────────────────────────────── */
    if (typeof window.adsbygoogle !== 'undefined') {
      try {
        document.querySelectorAll('.adsbygoogle').forEach(function (ad) {
          if (!ad.dataset.adsbygoogleStatus) {
            (window.adsbygoogle = window.adsbygoogle || []).push({});
          }
        });
      } catch (e) {
        console.warn('AdSense push error:', e);
      }
    }

  }); // DOMContentLoaded

})(window.jQuery || { fn: {} });

/* ─────────────────────────────────────────────
   LEGAL PAGE TABS
───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {

  var tabNav = document.querySelector('.legal-tabs-nav');
  if (!tabNav) return;

  var tabBtns   = document.querySelectorAll('.legal-tab-btn');
  var tabPanels = document.querySelectorAll('.legal-tab-panel');

  function activateTab(slug) {
    tabBtns.forEach(function (btn) {
      var isActive = btn.dataset.tab === slug;
      btn.classList.toggle('legal-tab-btn--active', isActive);
      btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    tabPanels.forEach(function (panel) {
      var isActive = panel.id === 'panel-' + slug;
      panel.classList.toggle('legal-tab-panel--active', isActive);
      if (isActive) {
        panel.removeAttribute('hidden');
      } else {
        panel.setAttribute('hidden', '');
      }
    });

    // Actualizar URL sin recargar
    var url = new URL(window.location.href);
    url.searchParams.set('tab', slug);
    window.history.replaceState({}, '', url.toString());
  }

  // Click en tabs nav
  tabBtns.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      activateTab(btn.dataset.tab);
      // Scroll suave al inicio de los tabs
      tabNav.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Click en links internos del contenido que tienen data-tab
  document.querySelectorAll('.legal-tab-link[data-tab]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      var targetTab = link.dataset.tab;
      activateTab(targetTab);
      tabNav.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Leer tab desde URL al cargar
  var urlParams = new URLSearchParams(window.location.search);
  var urlTab = urlParams.get('tab');
  if (urlTab) {
    var validTabBtn = document.querySelector('.legal-tab-btn[data-tab="' + urlTab + '"]');
    if (validTabBtn) {
      activateTab(urlTab);
    }
  }

  // Leer tab desde hash (#privacidad) — compatibilidad con links del footer
  var hash = window.location.hash.replace('#', '');
  if (hash) {
    var hashTabBtn = document.querySelector('.legal-tab-btn[data-tab="' + hash + '"]');
    if (hashTabBtn) {
      activateTab(hash);
    }
  }

});
