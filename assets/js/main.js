(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasGsap = !!(window.gsap && window.ScrollTrigger);
  const loader = $('#loader');
  const hideLoader = () => loader && loader.classList.add('done');

  /* ---------- header, menu, nav ---------- */
  const header = $('#header');
  const onScroll = () => header.classList.toggle('scrolled', scrollY > 40);
  addEventListener('scroll', onScroll, { passive: true }); onScroll();

  const burger = $('#burger'), mmenu = $('#mmenu');
  const toggleMenu = (open) => {
    burger.setAttribute('aria-expanded', open);
    mmenu.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  };
  burger.addEventListener('click', () => toggleMenu(burger.getAttribute('aria-expanded') !== 'true'));
  $$('a', mmenu).forEach(a => a.addEventListener('click', () => toggleMenu(false)));

  const links = $$('.nav a').filter(a => a.getAttribute('href').startsWith('#'));
  const secs = links.map(a => $(a.getAttribute('href'))).filter(Boolean);
  const spy = new IntersectionObserver(es => es.forEach(en => {
    if (en.isIntersecting) links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id));
  }), { rootMargin: '-45% 0px -50% 0px' });
  secs.forEach(s => spy.observe(s));

  /* ---------- smooth scroll ---------- */
  let lenis = null;
  if (window.Lenis && !reduce) {
    lenis = window.__lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)) });
    if (hasGsap) { lenis.on('scroll', ScrollTrigger.update); gsap.ticker.add(t => lenis.raf(t * 1000)); gsap.ticker.lagSmoothing(0); }
    else { const raf = t => { lenis.raf(t); requestAnimationFrame(raf); }; requestAnimationFrame(raf); }
    $$('a[href^="#"]').forEach(a => a.addEventListener('click', ev => {
      const id = a.getAttribute('href'); if (id.length < 2) return;
      const t = $(id); if (!t) return; ev.preventDefault();
      lenis.scrollTo(t, { offset: -70 });
    }));
  }
  const top = $('#totop'); top && top.addEventListener('click', e => { if (lenis) { e.preventDefault(); lenis.scrollTo(0); } });

  /* ---------- FAQ ---------- */
  $$('.acc__item').forEach(it => $('.acc__q', it).addEventListener('click', () => {
    const open = !it.classList.contains('open');
    $$('.acc__item').forEach(o => { o.classList.remove('open'); $('.acc__q', o).setAttribute('aria-expanded', 'false'); });
    if (open) { it.classList.add('open'); $('.acc__q', it).setAttribute('aria-expanded', 'true'); }
    setTimeout(() => hasGsap && ScrollTrigger.refresh(), 600);
  }));

  /* ---------- reviews slider ---------- */
  const track = $('#rvTrack'); let ri = 0;
  const perView = () => innerWidth <= 860 ? 1 : 2;
  const go = d => {
    const max = track.children.length - perView();
    ri = (ri + d + max + 1) % (max + 1);
    const w = track.children[0].getBoundingClientRect().width + 24;
    track.style.transform = `translateX(${-ri * w}px)`;
  };
  if (track) {
    $('#rvPrev').addEventListener('click', () => go(-1));
    $('#rvNext').addEventListener('click', () => go(1));
    let auto = setInterval(() => go(1), 6500);
    track.parentElement.addEventListener('mouseenter', () => clearInterval(auto));
    track.parentElement.addEventListener('mouseleave', () => { auto = setInterval(() => go(1), 6500); });
    addEventListener('resize', () => { ri = 0; track.style.transform = ''; });
  }

  /* ---------- forms ---------- */
  $$('.js-form').forEach(f => f.addEventListener('submit', async e => {
    e.preventDefault();
    const msg = $('.form__msg', f), btn = $('button[type=submit]', f);
    msg.className = 'form__msg';
    const name = f.name.value.trim(), phone = f.phone.value.replace(/\D/g, '');
    if (!name || phone.length < 7) { msg.classList.add('err'); msg.textContent = 'Please enter your name and a valid phone number.'; return; }
    btn.disabled = true; msg.textContent = 'Sending…';
    try {
      const r = await fetch(f.action, { method: 'POST', body: new FormData(f) });
      const j = await r.json();
      if (!j.ok) throw new Error(j.error || 'fail');
      msg.classList.add('ok'); msg.textContent = 'Thank you! We will call you back within one business hour.'; f.reset();
    } catch (err) {
      msg.classList.add('err'); msg.textContent = err.message && err.message !== 'fail' ? err.message : 'Something went wrong. Please call us instead.';
    } finally { btn.disabled = false; }
  }));

  /* 3D tilt is for buttons only (fx.js); cards stay flat */

  /* ---------- gallery lightbox ---------- */
  const lb = $('#lb'), lbi = $('#lbi');
  $$('.gallery figure').forEach(f => f.addEventListener('click', () => {
    lbi.src = $('img', f).src; lbi.alt = $('img', f).alt; lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false');
  }));
  const closeLb = () => { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); };
  lb.addEventListener('click', e => { if (e.target !== lbi) closeLb(); });
  addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });

  /* ---------- scroll progress + cursor glow ---------- */
  const prog = $('#progress');
  const onProg = () => { prog.style.transform = 'scaleX(' + (scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight)) + ')'; };
  addEventListener('scroll', onProg, { passive: true }); onProg();

  const glow = $('#glow');
  if (glow && matchMedia('(hover:hover)').matches && !reduce) {
    let gx = 0, gy = 0, tx = 0, ty = 0;
    addEventListener('pointermove', e => { tx = e.clientX; ty = e.clientY; glow.classList.add('on'); });
    document.addEventListener('pointerleave', () => glow.classList.remove('on'));
    (function loop() { gx += (tx - gx) * .12; gy += (ty - gy) * .12; glow.style.transform = `translate(${gx}px,${gy}px)`; requestAnimationFrame(loop); })();
  }

  /* ---------- materials tabs ---------- */
  const MATS = [
    { t: 'Asphalt Shingle', img: 'houses', x: 'The most popular roof in the country. Great looks, fast install and the best value for most homes.', l: [45, '20–30 yrs'], d: [65, 'Good'], c: [92, '$'] },
    { t: 'Metal Roofing', img: 'metal-roof', x: 'Standing-seam or panel metal sheds snow, rain and hail, reflects heat and keeps its looks for decades.', l: [92, '40–70 yrs'], d: [92, 'Excellent'], c: [48, '$$$'] },
    { t: 'Clay & Tile', img: 'tile-crew', x: 'A classic, fire-resistant roof with unmatched curb appeal. Installed by specialists for a lifetime of service.', l: [100, '50+ yrs'], d: [85, 'Excellent'], c: [32, '$$$$'] },
  ];
  const mimg = $('#matImg');
  $$('[data-mat]').forEach(b => b.addEventListener('click', () => {
    const m = MATS[+b.dataset.mat];
    $$('[data-mat]').forEach(o => o.classList.toggle('on', o === b));
    mimg.classList.add('swap');
    setTimeout(() => { mimg.onload = () => mimg.classList.remove('swap'); mimg.src = 'assets/img/' + m.img + '.jpg'; mimg.alt = m.t; }, 300);
    $('#matTitle').textContent = m.t; $('#matText').textContent = m.x;
    [['bLife', 'tLife', m.l], ['bDur', 'tDur', m.d], ['bCost', 'tCost', m.c]].forEach(([b2, t2, v]) => { $('#' + b2).style.setProperty('--v', v[0] + '%'); $('#' + t2).textContent = v[1]; });
  }));

  /* ---------- estimator ---------- */
  const sz = $('#sz');
  if (sz) {
    const fmt = n => '$' + (Math.round(n / 100) * 100).toLocaleString();
    const calc = () => {
      const m = $('#estMat .on').dataset.r.split(',').map(Number), k = +$('#estSt .on').dataset.m, s = +sz.value;
      sz.style.setProperty('--p', ((s - sz.min) / (sz.max - sz.min) * 100) + '%');
      $('#szOut').textContent = s.toLocaleString();
      $('#estOut').textContent = fmt(s * m[0] * k) + ' – ' + fmt(s * m[1] * k);
    };
    sz.addEventListener('input', calc);
    ['#estMat', '#estSt'].forEach(g => $$('button', $(g)).forEach(b => b.addEventListener('click', () => { $$('button', $(g)).forEach(o => o.classList.toggle('on', o === b)); calc(); })));
    calc();
  }

  /* ---------- hero word rotator + rain ---------- */
  const rotor = $('#rotor');
  if (rotor && hasGsap && !reduce) {
    const words = ['roof replacement', 'storm repairs', 'metal roofing', 'tile & shingle', 'free inspections']; let wi = 0;
    setInterval(() => {
      gsap.to(rotor, { yPercent: -110, duration: .45, ease: 'power2.in', onComplete: () => {
        wi = (wi + 1) % words.length; rotor.textContent = words[wi];
        gsap.fromTo(rotor, { yPercent: 110 }, { yPercent: 0, duration: .5, ease: 'power3.out' });
      } });
    }, 2600);
  }

  const rain = $('#rain');
  if (rain && !reduce) {
    const cx = rain.getContext('2d'); let W, H, drops = [], run = true;
    const size = () => {
      W = rain.width = rain.offsetWidth; H = rain.height = rain.offsetHeight;
      drops = Array.from({ length: Math.round(W / 22) }, () => ({ x: Math.random() * W, y: Math.random() * H, l: 10 + Math.random() * 16, v: 9 + Math.random() * 9 }));
    };
    size(); addEventListener('resize', size);
    new IntersectionObserver(es => run = es[0].isIntersecting).observe(rain);
    (function draw() {
      if (run) {
        cx.clearRect(0, 0, W, H); cx.strokeStyle = 'rgba(200,220,240,.35)'; cx.lineWidth = 1; cx.beginPath();
        drops.forEach(d => { cx.moveTo(d.x, d.y); cx.lineTo(d.x - 2, d.y + d.l); d.y += d.v; d.x -= .6; if (d.y > H) { d.y = -20; d.x = Math.random() * W + 20; } });
        cx.stroke();
      }
      requestAnimationFrame(draw);
    })();
  }

  /* ---------- GSAP animation ---------- */
  const counters = () => $$('[data-count]').forEach(el => {
    const end = +el.dataset.count, suf = el.dataset.suffix || '';
    if (!hasGsap || reduce) { el.textContent = end.toLocaleString() + suf; return; }
    const o = { v: 0 };
    ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: () =>
      gsap.to(o, { v: end, duration: 2.2, ease: 'power2.out', onUpdate: () => el.textContent = Math.round(o.v).toLocaleString() + suf }) });
  });

  if (!hasGsap || reduce) { counters(); hideLoader(); return; }

  document.documentElement.classList.add('js-anim');
  gsap.registerPlugin(ScrollTrigger);

  const intro = () => {
    hideLoader();
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' }, delay: .35 });
    tl.to('[data-hero=up]', { opacity: 1, y: 0, duration: .9, stagger: .12, startAt: { y: 28 } }, .2)
      .to('[data-hero=line]', { y: 0, rotationX: 0, duration: 1.2, stagger: .14, ease: 'power4.out', startAt: { rotationX: -80, transformOrigin: '0 100% -40px', transformPerspective: 700 } }, 0)
      .to('[data-hero=card]', { opacity: 1, x: 0, duration: 1.1, startAt: { x: 80 } }, .5);
    gsap.fromTo('.hero__bg img', { scale: 1.18 }, { scale: 1, duration: 2.6, ease: 'power2.out' });
  };
  if (document.readyState === 'complete') setTimeout(intro, 500); else addEventListener('load', () => setTimeout(intro, 500));
  setTimeout(() => { if (!loader.classList.contains('done')) intro(); }, 4500); // safety

  // scroll reveals
  $$('[data-reveal]').filter(el => !el.closest('.cards,.gallery,.chips,.steps')).forEach(el => {
    gsap.to(el, { opacity: 1, x: 0, y: 0, duration: 1, ease: 'power3.out',
      scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
  });
  // card stagger inside grids
  ['.cards', '.gallery', '.chips', '.steps'].forEach(sel => {
    const g = $(sel); if (!g) return;
    ScrollTrigger.batch($$('[data-reveal]', g), { start: 'top 90%', once: true,
      onEnter: b => gsap.to(b, { opacity: 1, y: 0, duration: .9, stagger: .12, ease: 'power3.out', overwrite: true }) });
  });
  // parallax
  $$('[data-parallax]').forEach(el => {
    const k = parseFloat(el.dataset.parallax);
    gsap.fromTo(el, { yPercent: -k * 40 }, { yPercent: k * 40, ease: 'none',
      scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
  gsap.fromTo('.about__img2', { y: 50 }, { y: -40, ease: 'none', scrollTrigger: { trigger: '.about', start: 'top bottom', end: 'bottom top', scrub: true } });
  gsap.fromTo('.why__img img', { scale: 1.25 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: '.why__img', start: 'top bottom', end: 'bottom 30%', scrub: true } });
  gsap.fromTo('.mat__img img', { scale: 1.2 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: '.mat__img', start: 'top bottom', end: 'bottom 40%', scrub: true } });
  // process line draws as you scroll
  const fill = $('#stepsFill');
  if (fill) gsap.to(fill, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '#steps', start: 'top 70%', end: 'bottom 60%', scrub: .6 } });

  // split headings into masked words
  $$('.h2').forEach(h => {
    const words = h.textContent.trim().split(/\s+/);
    h.setAttribute('aria-label', h.textContent.trim());
    h.innerHTML = words.map(w => '<span class="w" aria-hidden="true"><span>' + w + '</span></span>').join(' ');
    gsap.to($$('.w>span', h), { y: 0, duration: .9, stagger: .06, ease: 'power4.out', scrollTrigger: { trigger: h, start: 'top 92%', once: true } });
  });

  // safety net: never leave content hidden if a trigger was missed
  setTimeout(() => $$('[data-reveal]').forEach(el => {
    if (+getComputedStyle(el).opacity < .05 && el.getBoundingClientRect().top < innerHeight * .9) gsap.to(el, { opacity: 1, x: 0, y: 0, duration: .8 });
  }), 3500);

  counters();
  addEventListener('load', () => ScrollTrigger.refresh());
})();
