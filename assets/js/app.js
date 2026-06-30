(function () {
  'use strict';

  const htmlEl = document.documentElement;
  const pageLoader = document.getElementById('pageLoader');
  const minLoaderMs = 900;

  function hideLoader() {
    if (!pageLoader) {
      htmlEl.classList.remove('is-loading');
      return;
    }

    pageLoader.classList.add('is-hidden');
    htmlEl.classList.remove('is-loading');

    setTimeout(function () {
      pageLoader.remove();
    }, 600);
  }

  const loaderStarted = Date.now();

  window.addEventListener('load', function () {
    const elapsed = Date.now() - loaderStarted;
    const delay = Math.max(0, minLoaderMs - elapsed);
    setTimeout(hideLoader, delay);
  });

  setTimeout(hideLoader, 4500);

  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
  const themeBtn = document.getElementById('themeBtn');
  const themeIcon = document.getElementById('themeIcon');

  function applyTheme(theme) {
    htmlEl.classList.toggle('light', theme === 'light');
    if (themeIcon) {
      themeIcon.setAttribute('data-lucide', theme === 'light' ? 'moon' : 'sun');
    }
    localStorage.setItem('ash-theme', theme);
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  }

  applyTheme(localStorage.getItem('ash-theme') || 'dark');

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      applyTheme(htmlEl.classList.contains('light') ? 'dark' : 'light');
    });
  }

  const progress = document.getElementById('progress');
  if (progress) {
    window.addEventListener('scroll', function () {
      const h = document.documentElement;
      const pct = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
      progress.style.width = pct + '%';
    });
  }

  const menuBtn = document.getElementById('menuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  let menuOpen = false;

  function toggleMenu(force) {
    menuOpen = force !== undefined ? force : !menuOpen;
    if (mobileMenu) {
      mobileMenu.classList.toggle('open', menuOpen);
    }
    if (menuBtn) {
      menuBtn.innerHTML = menuOpen
        ? '<i data-lucide="x" class="w-7 h-7"></i>'
        : '<i data-lucide="menu" class="w-7 h-7"></i>';
    }
    document.body.style.overflow = menuOpen ? 'hidden' : '';
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  }

  if (menuBtn) {
    menuBtn.addEventListener('click', function () {
      toggleMenu();
    });
  }

  document.querySelectorAll('.mlink-a').forEach(function (link) {
    link.addEventListener('click', function () {
      toggleMenu(false);
    });
  });

  const navbar = document.getElementById('navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('shadow-2xl', window.scrollY > 20);
    });
  }

  function observeReveal(selector) {
    const els = document.querySelectorAll(selector);
    if (!els.length) return;

    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    els.forEach(function (el) {
      if (!el.classList.contains('show')) {
        io.observe(el);
      }
    });
  }

  observeReveal('.reveal, .reveal-l, .reveal-r, .reveal-scale');

  const counters = document.querySelectorAll('.counter');
  if (counters.length) {
    const counterIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;

        const el = entry.target;
        const target = parseInt(el.dataset.target, 10);
        let cur = 0;
        const step = Math.max(1, Math.round(target / 40));

        function tick() {
          cur += step;
          if (cur >= target) {
            el.textContent = target;
          } else {
            el.textContent = cur;
            requestAnimationFrame(tick);
          }
        }

        tick();
        counterIO.unobserve(el);
      });
    }, { threshold: 0.5 });

    counters.forEach(function (c) {
      counterIO.observe(c);
    });
  }

  function bindSpotlight() {
    document.querySelectorAll('.card').forEach(function (card) {
      if (card.dataset.spotlightBound) return;
      card.dataset.spotlightBound = '1';
      card.addEventListener('mousemove', function (e) {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--x', (e.clientX - r.left) + 'px');
        card.style.setProperty('--y', (e.clientY - r.top) + 'px');
      });
    });
  }

  bindSpotlight();

  const tabBar = document.getElementById('tabBar');
  const tabContent = document.getElementById('tabContent');
  const competencyDataEl = document.getElementById('competencyData');

  if (tabBar && tabContent && competencyDataEl) {
    let competencies = {};
    try {
      competencies = JSON.parse(competencyDataEl.textContent || '{}');
    } catch (e) {
      competencies = {};
    }

    tabBar.querySelectorAll('.tab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const key = btn.dataset.key;
        if (!key || !competencies[key]) return;

        tabBar.querySelectorAll('.tab-btn').forEach(function (b) {
          b.classList.remove('bg-brass-500', 'text-ink-950', 'border-brass-500');
          b.classList.add('tab-btn-inactive');
        });

        btn.classList.add('bg-brass-500', 'text-ink-950', 'border-brass-500');
        btn.classList.remove('tab-btn-inactive');

        tabContent.style.opacity = '0';
        setTimeout(function () {
          tabContent.innerHTML =
            '<h3 class="font-display font-semibold text-2xl text-mist mb-4">' + key + '</h3>' +
            '<p class="text-mist/55 leading-relaxed">' + competencies[key] + '</p>';
          tabContent.style.opacity = '1';
          bindSpotlight();
        }, 150);
      });
    });
  }
})();
