/* Apex Ridge: service page behaviour (vanilla JS, no libraries).
   Loaded after main.js / fx.js. Everything is progressive: the page reads fine without it. */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js-sv');
  const OFFSET = 124; // header (64) + sticky in-page nav (~52) + breathing room

  /* ---------- analytics hooks ----------
     Every [data-track] element fires trackEvent(name, {label, href}) on click.
     Wire window.trackEvent to GA4 / GTM / Meta by listening for the "ar:track" event or reading window.dataLayer. */
  window.trackEvent = window.trackEvent || function (name, data) {
    const detail = Object.assign({ event: name, page: location.pathname }, data || {});
    (window.dataLayer = window.dataLayer || []).push(detail);
    if (typeof window.gtag === 'function') window.gtag('event', name, data || {});
    document.dispatchEvent(new CustomEvent('ar:track', { detail }));
  };
  document.addEventListener('click', e => {
    const t = e.target.closest('[data-track]');
    if (t) window.trackEvent(t.dataset.track, { label: t.dataset.trackLabel || '', href: t.getAttribute('href') || '' });
  });

  /* ---------- scrolling to sections (offset for the sticky bars) ---------- */
  const scrollToEl = el => {
    const y = el.getBoundingClientRect().top + scrollY - OFFSET + 1;
    if (window.__lenis && !reduce) window.__lenis.scrollTo(y, { immediate: false });
    else scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
  };
  document.addEventListener('click', e => {
    const a = e.target.closest('a[href^="#"]');
    if (!a || a.getAttribute('href').length < 2) return;
    const t = $(a.getAttribute('href'));
    if (!t) return;
    e.preventDefault(); e.stopImmediatePropagation(); // beat main.js's generic anchor handler
    a.dispatchEvent(new CustomEvent('anchor-go')); // elements can still react (e.g. the estimator hand-off)
    scrollToEl(t);
    history.replaceState(null, '', a.getAttribute('href'));
  }, true);

  /* ---------- scroll-spy for the sticky nav ---------- */
  const spy = $$('[data-spy]').map(a => ({ a, el: $('#' + a.dataset.spy) })).filter(o => o.el);
  const snav = $('#snav');
  let ticking = false;
  const spyTick = () => {
    ticking = false;
    let cur = null;
    spy.forEach(o => { if (o.el.getBoundingClientRect().top <= OFFSET + 40) cur = o; });
    // bottom of page counts as the last section
    if (innerHeight + scrollY >= document.documentElement.scrollHeight - 4 && spy.length) cur = spy[spy.length - 1];
    spy.forEach(o => { const on = o === cur; o.a.classList.toggle('on', on); on ? o.a.setAttribute('aria-current', 'true') : o.a.removeAttribute('aria-current'); });
    if (cur && snav) { const ul = cur.a.closest('ul'); const l = cur.a.offsetLeft - ul.clientWidth / 2 + cur.a.offsetWidth / 2; if (ul.scrollWidth > ul.clientWidth) ul.scrollTo({ left: l, behavior: reduce ? 'auto' : 'smooth' }); }
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(spyTick); } }, { passive: true });
  addEventListener('resize', spyTick); spyTick();

  /* ---------- option tabs (arrow keys, Home/End) ---------- */
  $$('[data-tabs]').forEach(box => {
    const tabs = $$('[role=tab]', box), panels = tabs.map(t => document.getElementById(t.getAttribute('aria-controls')));
    const pick = (i, focus) => {
      tabs.forEach((t, k) => { const on = k === i; t.classList.toggle('on', on); t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; panels[k].hidden = !on; });
      if (focus) tabs[i].focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => pick(i));
      t.addEventListener('keydown', e => {
        const k = { ArrowRight: i + 1, ArrowDown: i + 1, ArrowLeft: i - 1, ArrowUp: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (k === undefined) return; e.preventDefault(); pick((k + tabs.length) % tabs.length, true);
      });
    });
  });

  /* ---------- before / after slider (mouse, touch, keyboard) ---------- */
  $$('[data-ba]').forEach(ba => {
    const h = $('.ba__handle', ba); let drag = false;
    const set = p => {
      p = Math.max(0, Math.min(100, p));
      ba.style.setProperty('--pos', p + '%');
      h.setAttribute('aria-valuenow', Math.round(p));
      h.setAttribute('aria-valuetext', Math.round(p) + '% before');
    };
    const move = x => { const r = ba.getBoundingClientRect(); set((x - r.left) / r.width * 100); };
    ba.addEventListener('pointerdown', e => { drag = true; ba.setPointerCapture(e.pointerId); move(e.clientX); h.focus({ preventScroll: true }); });
    ba.addEventListener('pointermove', e => { if (drag) move(e.clientX); });
    ['pointerup', 'pointercancel'].forEach(ev => ba.addEventListener(ev, () => { drag = false; }));
    h.addEventListener('keydown', e => {
      const v = +h.getAttribute('aria-valuenow'), step = e.shiftKey ? 10 : 3;
      const n = { ArrowLeft: v - step, ArrowDown: v - step, ArrowRight: v + step, ArrowUp: v + step, Home: 0, End: 100, PageDown: v - 10, PageUp: v + 10 }[e.key];
      if (n === undefined) return; e.preventDefault(); set(n);
    });
    // a short hint animation the first time it scrolls into view
    if (!reduce && 'IntersectionObserver' in window) {
      new IntersectionObserver((es, o) => { if (es[0].isIntersecting) { o.disconnect(); let t = 0; const id = setInterval(() => { t += 1; set(50 + Math.sin(t / 6) * 14 * (1 - t / 40)); if (t >= 40) { clearInterval(id); set(50); } }, 30); } }, { threshold: .6 }).observe(ba);
    }
  });

  /* ---------- "is it time?" quiz ---------- */
  $$('[data-quiz]').forEach(q => {
    const cfg = JSON.parse(q.dataset.config), out = $('[data-quiz-out]', q), boxes = $$('input[type=checkbox]', q);
    $('[data-quiz-go]', q).addEventListener('click', () => {
      const score = boxes.reduce((n, b) => n + (b.checked ? cfg.items[+b.value][1] : 0), 0);
      const r = cfg.results.filter(x => score >= x[0]).pop() || cfg.results[0];
      $('[data-quiz-h]', q).textContent = r[1]; $('[data-quiz-p]', q).textContent = r[2];
      $('[data-quiz-cta] span', q).textContent = r[3];
      out.hidden = false;
      window.trackEvent('quiz_complete', { label: r[1], score });
      if (!reduce) out.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    });
  });

  /* ---------- service estimator (same maths as the home page: size x rate x height) + quote hand-off ---------- */
  const fmt = n => '$' + (Math.round(n / (n < 5000 ? 50 : 100)) * (n < 5000 ? 50 : 100)).toLocaleString('en-US');
  $$('[data-est]').forEach(box => {
    const cfg = JSON.parse(box.dataset.config), out = $('[data-out]', box), sz = $('input[type=range]', box), szOut = $('[data-sz-out]', box);
    const sel = g => { const on = $('.on', $(g, box)); return +on.dataset.i; };
    let label = '';
    const calc = () => {
      const o = cfg.options[sel('[data-opts]')], m = cfg.mods[sel('[data-mods]')][1];
      let lo, hi, size = '';
      if (cfg.mode === 'sqft') {
        const s = +sz.value; size = s.toLocaleString('en-US') + ' ' + cfg.size.unit;
        lo = s * o[1] * m; hi = s * o[2] * m;
        sz.style.setProperty('--p', ((s - sz.min) / (sz.max - sz.min) * 100) + '%'); szOut.textContent = s.toLocaleString('en-US');
      } else { lo = o[1] * m; hi = o[2] * m; }
      const txt = hi === 0 ? 'Free' : fmt(lo) + ' – ' + fmt(hi);
      out.textContent = txt;
      label = o[0] + (size ? ', ' + size : '') + ', ' + cfg.mods[sel('[data-mods]')][0] + ': ' + txt + ' (typical ballpark)';
      box.dataset.result = label;
    };
    if (sz) sz.addEventListener('input', calc);
    ['[data-opts]', '[data-mods]'].forEach(g => {
      const grp = $(g, box), btns = $$('button', grp);
      btns.forEach((b, i) => {
        b.addEventListener('click', () => { btns.forEach(o => { o.classList.toggle('on', o === b); o.setAttribute('aria-checked', o === b); o.tabIndex = o === b ? 0 : -1; }); calc(); });
        b.tabIndex = b.classList.contains('on') ? 0 : -1;
        b.addEventListener('keydown', e => {
          const k = { ArrowRight: i + 1, ArrowDown: i + 1, ArrowLeft: i - 1, ArrowUp: i - 1 }[e.key]; if (k === undefined) return;
          e.preventDefault(); const n = btns[(k + btns.length) % btns.length]; n.click(); n.focus();
        });
      });
    });
    calc();
    // hand the ballpark to every quote form on the page, then jump to the quote section
    $('[data-est-go]', box).addEventListener('anchor-go', () => {
      $$('[data-est-field]').forEach(f => { f.value = label; });
      $$('[data-est-note]').forEach(n => { n.hidden = false; n.textContent = 'Included with your request: ' + label; });
      const target = $('#quote .sform input[name=name]');
      setTimeout(() => target && target.focus({ preventScroll: true }), 700);
    });
  });

  /* ---------- quote forms: ZIP check runs before main.js sends the request ---------- */
  document.addEventListener('submit', e => {
    const f = e.target.closest('[data-svc-form]'); if (!f) return;
    const zip = f.zip.value.trim(), msg = $('.form__msg', f);
    if (zip && !/^\d{5}$/.test(zip)) {
      e.preventDefault(); e.stopImmediatePropagation();
      msg.className = 'form__msg err'; msg.textContent = 'Please enter a 5-digit ZIP code.'; f.zip.focus();
    }
  }, true);

  /* ---------- process timeline: reveal + animated line ---------- */
  const stl = $('[data-stl]');
  if (stl) {
    const items = $$('.stl__i', stl);
    if ('IntersectionObserver' in window && !reduce) {
      const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } }), { rootMargin: '0px 0px -12% 0px' });
      items.forEach(i => io.observe(i));
      const fill = () => { const r = stl.getBoundingClientRect(); stl.style.setProperty('--fill', Math.max(0, Math.min(1, (innerHeight * .7 - r.top) / r.height)).toFixed(3)); };
      addEventListener('scroll', fill, { passive: true }); fill();
    } else { items.forEach(i => i.classList.add('in')); }
  }

  /* ---------- gallery lightbox (click, keyboard, swipe) ---------- */
  const shots = $$('[data-gallery] .sg__b');
  if (shots.length) {
    const lb = document.createElement('div');
    lb.className = 'slb'; lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'Project photo viewer'); lb.setAttribute('aria-hidden', 'true');
    lb.innerHTML = '<button type="button" class="slb__x" aria-label="Close">×</button><button type="button" class="slb__p" aria-label="Previous photo">‹</button><img class="slb__img" alt=""><button type="button" class="slb__n" aria-label="Next photo">›</button><div class="slb__cap"></div>';
    document.body.appendChild(lb);
    const img = $('.slb__img', lb), cap = $('.slb__cap', lb); let i = 0, opener = null;
    const show = n => {
      i = (n + shots.length) % shots.length; const b = shots[i], im = $('img', b);
      img.src = b.dataset.full; img.alt = im.alt;
      cap.innerHTML = ''; cap.append(b.dataset.cap); const c = document.createElement('small'); c.textContent = (i + 1) + ' / ' + shots.length; cap.appendChild(c);
    };
    const open = n => { opener = document.activeElement; show(n); lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; $('.slb__x', lb).focus(); };
    const close = () => { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; opener && opener.focus(); };
    shots.forEach((b, n) => b.addEventListener('click', () => open(n)));
    $('.slb__x', lb).addEventListener('click', close);
    $('.slb__p', lb).addEventListener('click', () => show(i - 1));
    $('.slb__n', lb).addEventListener('click', () => show(i + 1));
    lb.addEventListener('click', e => { if (e.target === lb) close(); });
    addEventListener('keydown', e => {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') close();
      else if (e.key === 'ArrowLeft') show(i - 1);
      else if (e.key === 'ArrowRight') show(i + 1);
      else if (e.key === 'Tab') { // keep focus inside the dialog
        const f = $$('button', lb), first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    // swipe
    let sx = null;
    lb.addEventListener('pointerdown', e => { sx = e.clientX; });
    lb.addEventListener('pointerup', e => { if (sx === null) return; const dx = e.clientX - sx; sx = null; if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1)); });
  }

  /* ---------- print / save summary ---------- */
  $$('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));
})();
