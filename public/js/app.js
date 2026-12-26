(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  // ── 1. Scroll Progress & Scrolled Island ──────────────────────────────────
  let scrollQueued = false;
  const updateScroll = () => {
    const doc = document.documentElement;
    const max = doc.scrollHeight - window.innerHeight;
    doc.style.setProperty('--scroll-progress', max > 0 ? Math.min(1, window.scrollY / max) : 0);
    document.body.classList.toggle('is-scrolled', window.scrollY > 40);
    scrollQueued = false;
  };
  window.addEventListener('scroll', () => {
    if (!scrollQueued) {
      scrollQueued = true;
      requestAnimationFrame(updateScroll);
    }
  }, { passive: true });
  updateScroll();

  // ── 2. Mega Menu & Mobile Drawer ──────────────────────────────────────────
  let activeMenu = null;
  let activeTrigger = null;
  const servicesMenu = document.getElementById('services-menu');
  const workMenu = document.getElementById('work-menu');
  const mobileMenu = document.getElementById('mobile-menu');
  const headerWrap = document.querySelector('.island-wrap');

  const closeMenus = (restoreFocus = false) => {
    [servicesMenu, workMenu, mobileMenu].forEach(el => { if (el) el.hidden = true; });
    document.querySelectorAll('[data-menu-toggle]').forEach(btn => btn.setAttribute('aria-expanded', 'false'));
    if (restoreFocus && activeTrigger) activeTrigger.focus();
    activeMenu = null;
  };

  document.querySelectorAll('[data-menu-toggle]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const targetName = btn.dataset.menuToggle;
      const targetEl = document.getElementById(`${targetName}-menu`);
      if (!targetEl) return;
      const isSame = activeMenu === targetName && !targetEl.hidden;
      closeMenus(false);
      if (!isSame) {
        targetEl.hidden = false;
        btn.setAttribute('aria-expanded', 'true');
        activeMenu = targetName;
        activeTrigger = btn;
      }
    });
  });

  document.addEventListener('click', e => {
    if (activeMenu && headerWrap && !headerWrap.contains(e.target)) closeMenus(false);
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && activeMenu) closeMenus(true);
  });
  if (mobileMenu) {
    mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => closeMenus(false)));
  }

  // ── 3. Interactive 3-Mode Hero Stage & Subtle 3D Tilt ─────────────────────
  const heroStageWrap = document.querySelector('[data-hero-stage]');
  const heroCaption = document.getElementById('hero-stage-caption');
  const modeCaptions = {
    design: 'Editorial UI systems built to convert.',
    build: 'Full-stack Laravel, Next.js & SaaS engineering.',
    intelligence: 'Python bots, scrapers & AI workflows.'
  };

  if (heroStageWrap) {
    heroStageWrap.querySelectorAll('[data-hero-mode]').forEach(btn => {
      btn.addEventListener('click', () => {
        const mode = btn.dataset.heroMode;
        heroStageWrap.setAttribute('data-mode', mode);
        heroStageWrap.querySelectorAll('[data-hero-mode]').forEach(b => b.setAttribute('aria-pressed', String(b === btn)));
        if (heroCaption && modeCaptions[mode]) heroCaption.textContent = modeCaptions[mode];
      });
    });
  }

  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  document.querySelectorAll('[data-tilt]').forEach(el => {
    el.addEventListener('pointermove', e => {
      if (reducedMotion.matches || !finePointer.matches) return;
      const r = el.getBoundingClientRect();
      const rx = -((e.clientY - r.top - r.height / 2) / r.height) * 5;
      const ry = ((e.clientX - r.left - r.width / 2) / r.width) * 5;
      el.style.setProperty('--tilt-x', `${rx.toFixed(2)}deg`);
      el.style.setProperty('--tilt-y', `${ry.toFixed(2)}deg`);
    });
    el.addEventListener('pointerleave', () => {
      el.style.setProperty('--tilt-x', '0deg');
      el.style.setProperty('--tilt-y', '0deg');
    });
  });

  // ── 4. Portfolio Category Filter Tabs ─────────────────────────────────────
  document.querySelectorAll('[data-filter-group]').forEach(group => {
    const scope = group.closest('section') || document;
    const cards = [...scope.querySelectorAll('[data-project-category]')];
    const buttons = [...group.querySelectorAll('[data-filter]')];
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const cat = btn.dataset.filter;
        buttons.forEach(b => b.setAttribute('aria-pressed', String(b === btn)));
        cards.forEach(card => {
          card.hidden = cat !== 'all' && card.dataset.projectCategory !== cat;
        });
      });
    });
  });

  // ── 5. Interactive Process Tabs ───────────────────────────────────────────
  document.querySelectorAll('[data-process-story]').forEach(story => {
    const tabs = [...story.querySelectorAll('[data-step]')];
    const panels = [...story.querySelectorAll('[data-panel]')];
    tabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        tabs.forEach((t, i) => {
          t.classList.toggle('is-active', i === idx);
          t.setAttribute('aria-pressed', String(i === idx));
        });
        panels.forEach((p, i) => { p.hidden = i !== idx; });
      });
    });
  });

  // ── 6. Safe Below-the-Fold Reveal Animation ───────────────────────────────
  if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('motion-ready');
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.remove('pending');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.05 });

    document.querySelectorAll('.reveal').forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top > window.innerHeight * 0.96) {
        el.classList.add('pending');
        io.observe(el);
      }
    });
  }

  // ── 7. AJAX Contact Form Handler (Progressive Enhancement) ────────────────
  const form = document.getElementById('contactForm');
  const statusEl = document.getElementById('formStatus');
  if (form && statusEl) {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending brief...';
      }
      statusEl.className = 'form-status';
      statusEl.textContent = '';

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: new FormData(form),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.status === 'success') {
          statusEl.className = 'form-status is-visible is-success';
          statusEl.textContent = data.message || 'Brief received! We will respond within 4 hours.';
          form.reset();
        } else {
          statusEl.className = 'form-status is-visible is-error';
          statusEl.textContent = data.message || 'Please check your details and try again.';
        }
      } catch {
        statusEl.className = 'form-status is-visible is-error';
        statusEl.textContent = 'Network error. Please email hello@neuracraftagency.online or message us on WhatsApp.';
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  }
})();
