

(() => {
  'use strict';

  const header      = document.querySelector('.site-header');
  const burger      = document.querySelector('.burger');
  const mainNav     = document.querySelector('.main-nav');
  const navLinks    = document.querySelectorAll('.nav-link');

  const overlay     = document.getElementById('modal-overlay');
  const modal       = document.getElementById('modal');
  const modalClose  = document.getElementById('modal-close');
  const modalTitle  = document.getElementById('modal-title');
  const modalDate   = document.getElementById('modal-date');
  const modalImage  = document.getElementById('modal-image');
  const modalExcerpt = document.getElementById('modal-excerpt');
  const modalLink   = document.getElementById('modal-link');

  const notesGrid   = document.querySelector('.notes-grid');
  const contactForm = document.querySelector('.contact-form');

  let lastFocusedCard = null;

  /* ============================================================
     1. STICKY HEADER — add shadow on scroll
  ============================================================ */
  const onScroll = () => {
    if (window.scrollY > 10) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });

  /* ============================================================
     2. MOBILE HAMBURGER MENU
  ============================================================ */
  burger.addEventListener('click', () => {
    const isOpen = burger.classList.toggle('is-open');
    mainNav.classList.toggle('is-open', isOpen);
    burger.setAttribute('aria-expanded', String(isOpen));
    // Prevent body scroll when mobile menu is open
    document.body.style.overflow = isOpen ? 'hidden' : '';
  });

  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      burger.classList.remove('is-open');
      mainNav.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
      burger.classList.remove('is-open');
      mainNav.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });

  /* ============================================================
     3. MODAL
  ============================================================ */
  const collectFocusable = (container) =>
    Array.from(
      container.querySelectorAll(
        'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])'
      )
    ).filter(el => !el.closest('[aria-hidden="true"]'));

  const openModal = (card) => {
    lastFocusedCard = card.querySelector('.card-btn') || card;

    const title   = card.dataset.title   || '';
    const date    = card.dataset.date    || '';
    const image   = card.dataset.image   || '';
    const excerpt = card.dataset.excerpt || '';
    const link    = card.dataset.link    || '#';

    const regionEl = card.querySelector('.card-region');
    const region   = regionEl ? regionEl.textContent : '';

    modalTitle.textContent  = title;
    modalDate.textContent   = date;
    modalExcerpt.textContent = excerpt;
    modalLink.href          = link;

// image now is a file path like "images/1.png"
    modalImage.style.backgroundImage = `url("${image}")`;
    modalImage.style.backgroundSize = 'cover';
    modalImage.style.backgroundPosition = 'center';
    modalImage.style.backgroundRepeat = 'no-repeat';
    
    const modalRegion = document.getElementById('modal-region');
    if (modalRegion) modalRegion.textContent = region;

    overlay.classList.add('is-open');
    overlay.setAttribute('aria-hidden', 'false');

    document.body.classList.add('modal-open');

    requestAnimationFrame(() => {
      modal.focus();
    });
  };

  const closeModal = () => {
    overlay.classList.remove('is-open');
    overlay.setAttribute('aria-hidden', 'true');

    document.body.classList.remove('modal-open');

    if (lastFocusedCard) {
      lastFocusedCard.focus();
      lastFocusedCard = null;
    }
  };

  /* ── Focus Trap ──────────────────────────────────────────── */

  const trapFocus = (e) => {
    if (!overlay.classList.contains('is-open')) return;
    if (e.key !== 'Tab') return;

    const focusable = collectFocusable(modal);
    if (focusable.length === 0) return;

    const first = focusable[0];
    const last  = focusable[focusable.length - 1];

    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if (document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  };

  if (notesGrid) {
    notesGrid.addEventListener('click', (e) => {
      const card = e.target.closest('.note-card');
      if (card) {
        openModal(card);
      }
    });

    notesGrid.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        const card = e.target.closest('.note-card');
        if (card && e.target.classList.contains('card-btn')) {
          e.preventDefault();
          openModal(card);
        }
      }
    });
  }

  /* ── Close triggers ─────────────────────────────────────── */
  modalClose.addEventListener('click', closeModal);

  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
      closeModal();
    }
    trapFocus(e);
  });

  /* ============================================================
     4. INTERSECTION OBSERVER
  ============================================================ */
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -40px 0px'
  };

  const cardObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animationPlayState = 'running';
        cardObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  const cards = document.querySelectorAll('.note-card');
  if (cards.length) {
    cards.forEach(card => {
      card.style.animationPlayState = 'paused';
      cardObserver.observe(card);
    });
  }

  /* ============================================================
     5. CONTACT FORM — simple feedback on submit
  ============================================================ */
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const btn = contactForm.querySelector('button[type="submit"]');
      const originalText = btn.textContent;

      const inputs = contactForm.querySelectorAll('input, textarea');
      let valid = true;
      inputs.forEach(input => {
        if (!input.value.trim()) valid = false;
      });

      if (!valid) {
        contactForm.style.animation = 'none';
        requestAnimationFrame(() => {
          contactForm.style.animation = '';
          btn.textContent = 'Заполните все поля';
          btn.style.backgroundColor = '#888';
          setTimeout(() => {
            btn.textContent = originalText;
            btn.style.backgroundColor = '';
          }, 2500);
        });
        return;
      }

      btn.disabled = true;
      btn.textContent = 'Отправка…';
      btn.style.opacity = '0.7';

      setTimeout(() => {
        btn.textContent = '✓ Сообщение отправлено';
        btn.style.opacity = '1';
        btn.style.backgroundColor = '#4a7c59';
        contactForm.reset();

        setTimeout(() => {
          btn.disabled = false;
          btn.textContent = originalText;
          btn.style.backgroundColor = '';
        }, 3500);
      }, 1200);
    });
  }

  /* ============================================================
     6. SMOOTH SCROLL — scroll CTA button to notes section
  ============================================================ */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

})();
