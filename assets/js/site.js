/* Mediterraneo — scripturile temei. Fără biblioteci externe. */
(() => {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Meniul pe telefon --------------------------------------------------- */
  const toggle = $('.menu-toggle');
  if (toggle) {
    const setOpen = (open) => {
      document.documentElement.classList.toggle('menu-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    // Închide meniul după ce apeși un link (înainte rămânea deschis).
    $$('.site-nav a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
  }

  /* Butonul plutitor „Rezervă” se ascunde când formularul e deja pe ecran. */
  const bookingArea = $('#rezerva');
  if (bookingArea && 'IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      document.documentElement.classList.toggle('booking-visible', entry.isIntersecting);
    }, { threshold: 0 }).observe(bookingArea);
  }

  /* Apariția secțiunilor, o singură dată -------------------------------- */
  const revealTargets = $$('[data-reveal]');
  if (!('IntersectionObserver' in window)) {
    revealTargets.forEach((el) => el.classList.add('is-in'));
  } else {
    const io = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      }
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.08 });
    revealTargets.forEach((el) => io.observe(el));
    // Plasă de siguranță: nimic nu rămâne ascuns dacă observatorul nu pornește.
    window.addEventListener('load', () => setTimeout(() => {
      revealTargets.forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.top < innerHeight && r.bottom > 0) el.classList.add('is-in');
      });
    }, 2500));
  }

  /* Prima secțiune: fotografiile se schimbă la derulare ----------------- */
  const hero = $('[data-hero]');
  if (hero) {
    const frames = $$('.hero__frame', hero);
    const label = $('[data-hero-label]', hero);
    let current = 0;
    let ticking = false;

    const show = (index) => {
      if (index === current) return;
      current = index;
      frames.forEach((f, i) => f.classList.toggle('is-shown', i <= index));
      hero.style.setProperty('--ground', frames[index].dataset.ground || '');
      if (label) {
        label.classList.add('is-swapping');
        setTimeout(() => {
          label.textContent = frames[index].dataset.label || '';
          label.classList.remove('is-swapping');
        }, reduceMotion ? 0 : 200);
      }
    };

    const update = () => {
      ticking = false;
      const rect = hero.getBoundingClientRect();
      const travel = hero.offsetHeight - window.innerHeight;
      const progress = Math.min(1, Math.max(0, -rect.top / Math.max(1, travel)));
      show(Math.min(frames.length - 1, Math.floor(progress * frames.length * 0.999)));
    };

    window.addEventListener('scroll', () => {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* Camere: o singură bară deschisă, fotografia din dreapta se schimbă -- */
  const preview = $('[data-room-preview]');
  const bars = $$('.bar');
  bars.forEach((bar) => {
    bar.addEventListener('toggle', () => {
      if (!bar.open) return;
      bars.forEach((other) => { if (other !== bar) other.open = false; });
      if (preview && preview.getAttribute('src') !== bar.dataset.roomImage) {
        preview.classList.add('is-swapping');
        const next = new Image();
        next.src = bar.dataset.roomImage;
        const swap = () => {
          preview.src = bar.dataset.roomImage;
          preview.removeAttribute('width');
          preview.removeAttribute('height');
          requestAnimationFrame(() => preview.classList.remove('is-swapping'));
        };
        next.decode ? next.decode().then(swap, swap) : (next.onload = swap);
      }
    });
  });

  // „Rezervă camera” preselectează camera în formular.
  $$('[data-pick-room]').forEach((link) => link.addEventListener('click', () => {
    const select = $('[data-room-select]');
    if (select) {
      select.value = link.dataset.pickRoom;
      select.dispatchEvent(new Event('change'));
    }
  }));

  /* Formular: nopți și total calculate pe loc --------------------------- */
  const iso = (d) => {
    const tz = d.getTimezoneOffset() * 60000;
    return new Date(d.getTime() - tz).toISOString().slice(0, 10);
  };
  const lei = (n) => n.toLocaleString('ro-RO') + ' lei';

  $$('[data-booking]').forEach((form) => {
    const checkin = $('[data-checkin]', form);
    const checkout = $('[data-checkout]', form);
    const select = $('[data-room-select]', form);
    const fixed = $('[data-room-fixed]', form);
    const tally = $('[data-tally]', form);
    const nightsEl = $('[data-nights]', form);
    const totalEl = $('[data-total]', form);
    if (!checkin || !checkout) return;

    const today = new Date();
    const plus = (days) => { const d = new Date(today); d.setDate(d.getDate() + days); return d; };
    checkin.min = iso(today);
    checkout.min = iso(plus(1));
    // Date propuse (mâine, trei nopți), ca totalul să se vadă imediat.
    if (!checkin.value) checkin.value = iso(plus(1));
    if (!checkout.value) checkout.value = iso(plus(4));

    const price = () => {
      if (fixed) return Number(fixed.dataset.price) || 0;
      const opt = select && select.selectedOptions[0];
      return opt ? Number(opt.dataset.price) || 0 : 0;
    };

    const update = () => {
      if (checkin.value) {
        const min = new Date(checkin.value);
        min.setDate(min.getDate() + 1);
        checkout.min = iso(min);
        if (checkout.value && checkout.value <= checkin.value) checkout.value = iso(min);
      }
      if (!checkin.value || !checkout.value) {
        nightsEl.textContent = 'Alegeți datele';
        totalEl.textContent = '—';
        return;
      }
      const nights = Math.round((new Date(checkout.value) - new Date(checkin.value)) / 86400000);
      if (nights < 1) return;
      nightsEl.textContent = `${nights} ${nights === 1 ? 'noapte' : 'nopți'} × ${lei(price())}`;
      totalEl.textContent = lei(nights * price());
      if (!reduceMotion) {
        tally.classList.remove('is-bumped');
        void tally.offsetWidth;
        tally.classList.add('is-bumped');
      }
    };

    [checkin, checkout, select].forEach((el) => el && el.addEventListener('change', update));
    update();
  });

  /* Servicii: descrierea apare în coloana liberă ------------------------ */
  $$('[data-services]').forEach((wrap) => {
    const desc = $('[data-services-desc]', wrap);
    if (!desc) return;
    const fallback = desc.textContent;
    let timer;
    const set = (text, item) => {
      $$('li.is-current', wrap).forEach((li) => li.classList.remove('is-current'));
      if (item) item.classList.add('is-current');
      clearTimeout(timer);
      desc.classList.add('is-swapping');
      timer = setTimeout(() => { desc.textContent = text; desc.classList.remove('is-swapping'); }, 120);
    };
    $$('li[data-desc]', wrap).forEach((li) => {
      const on = () => set(`${li.textContent}: ${li.dataset.desc}`, li);
      li.addEventListener('mouseenter', on);
      li.addEventListener('focus', on);
    });
    wrap.addEventListener('mouseleave', () => set(fallback, null));
  });

  /* Galerie: tragere cu mouse-ul și fotografie mărită ------------------- */
  $$('[data-gallery]').forEach((row) => {
    let startX = 0;
    let startScroll = 0;
    let moved = false;
    let down = false;
    row.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse') return;
      down = true; moved = false; startX = e.clientX; startScroll = row.scrollLeft;
    });
    row.addEventListener('pointermove', (e) => {
      if (!down) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 4) { moved = true; row.classList.add('is-dragging'); }
      row.scrollLeft = startScroll - dx;
    });
    const end = () => { down = false; row.classList.remove('is-dragging'); };
    row.addEventListener('pointerup', end);
    row.addEventListener('pointerleave', end);
    row.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);

    const section = row.closest('section');
    const dialog = section && $('[data-lightbox]', section);
    if (!dialog || typeof dialog.showModal !== 'function') return;
    const img = $('[data-lightbox-img]', dialog);
    const cap = $('[data-lightbox-caption]', dialog);
    $$('.gallery__frame', row).forEach((btn) => btn.addEventListener('click', () => {
      img.src = btn.dataset.full;
      img.alt = $('img', btn).alt;
      cap.textContent = btn.dataset.caption || '';
      dialog.showModal();
    }));
    $('[data-lightbox-close]', dialog).addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
  });
})();
