/* Apex Ridge: GSAP effects layer (3D buttons, glass highlights, hero depth, glass cursor, iPhone mirror) */
(() => {
  if (!window.gsap) return;
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(hover:hover) and (pointer:fine)').matches;
  const hasST = !!window.ScrollTrigger;
  if (hasST) gsap.registerPlugin(ScrollTrigger);

  /* ---------- live clock in the phone ---------- */
  const clock = $('#phTime');
  if (clock) {
    const tick = () => { const d = new Date(); clock.textContent = ((d.getHours() % 12) || 12) + ':' + String(d.getMinutes()).padStart(2, '0'); };
    tick(); setInterval(tick, 20000);
  }
  if (reduce) return;

  /* ---------- glass: specular highlight follows the pointer ---------- */
  if (fine) {
    $$('.glass').forEach(el => el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
      el.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
    }));
  }

  /* ---------- 3D buttons: tilt toward the pointer, elastic return ---------- */
  if (fine) {
    $$('.btn').forEach(b => {
      gsap.set(b, { transformPerspective: 700 });
      b.addEventListener('pointermove', e => {
        const r = b.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
        gsap.to(b, { rotationY: px * 18, rotationX: -py * 26, x: px * 8, y: py * 6, duration: .35, ease: 'power3.out', overwrite: 'auto' });
        b.style.setProperty('--mx', ((px + .5) * 100).toFixed(1) + '%');
        b.style.setProperty('--my', ((py + .5) * 100).toFixed(1) + '%');
      });
      b.addEventListener('pointerleave', () => gsap.to(b, { rotationY: 0, rotationX: 0, x: 0, y: 0, duration: 1, ease: 'elastic.out(1,.4)', overwrite: 'auto' }));
    });
  }

  /* ---------- cursor: exact dot + light ring (no blur, never covers text) ---------- */
  if (fine) {
    const dot = document.createElement('div'), ring = document.createElement('div');
    dot.className = 'cur-dot'; ring.className = 'cur-ring';
    dot.setAttribute('aria-hidden', 'true'); ring.setAttribute('aria-hidden', 'true');
    document.body.append(ring, dot);
    const rx = gsap.quickTo(ring, 'x', { duration: .28, ease: 'power3' }), ry = gsap.quickTo(ring, 'y', { duration: .28, ease: 'power3' });
    addEventListener('pointermove', e => {
      dot.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)';
      rx(e.clientX); ry(e.clientY);
      dot.classList.add('on'); ring.classList.add('on');
    }, { passive: true });
    document.addEventListener('pointerleave', () => { dot.classList.remove('on'); ring.classList.remove('on'); });
    document.addEventListener('pointerover', e => {
      const t = e.target.closest ? e.target : e.target.parentElement;
      ring.classList.toggle('hot', !!t.closest('a,button,.card,.gallery figure,.chip,.acc__q'));
      ring.classList.toggle('hide', !!t.closest('input,textarea,select'));
    });
    addEventListener('pointerdown', () => ring.classList.add('press')); addEventListener('pointerup', () => ring.classList.remove('press'));
  }

  /* ---------- hero depth: mouse parallax, floating glass chips ---------- */
  const hero = $('#hero');
  if (hero) {
    const img = $('.hero__bg img', hero), chips = $$('.hero__chip', hero);
    chips.forEach((c, i) => gsap.fromTo(c, { opacity: 0, y: 40, scale: .9 }, { opacity: 1, y: 0, scale: 1, duration: 1, delay: 1.6 + i * .2, ease: 'power3.out',
      onComplete: () => gsap.to(c, { y: i ? 10 : -10, duration: 2.6 + i * .5, ease: 'sine.inOut', repeat: -1, yoyo: true }) }));
    if (fine) hero.addEventListener('pointermove', e => {
      const r = hero.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
      if (img) gsap.to(img, { x: -px * 28, y: -py * 18, duration: 1.4, ease: 'power3.out', overwrite: 'auto' });
      chips.forEach((c, i) => gsap.to(c, { x: px * (i ? -36 : 36), duration: 1.2, ease: 'power3.out', overwrite: 'auto' }));
    });
    if (fine) hero.addEventListener('pointerleave', () => {
      if (img) gsap.to(img, { x: 0, y: 0, duration: 1.2, ease: 'power3.out', overwrite: 'auto' });
      chips.forEach(c => gsap.to(c, { x: 0, duration: 1, ease: 'power3.out', overwrite: 'auto' }));
    });
  }

  /* ---------- iPhone mirror ---------- */
  const stage = $('#phoneStage');
  if (stage) {
    const rot = $('#iphoneRot'), tilt = $('#iphoneTilt'), track = $('#appTrack'), app = $('#app'), phone = $('.iphone', stage);
    const chipsP = $$('.pchip', stage);
    const price = $('#appPrice');

    // floating glass chips
    chipsP.forEach((c, i) => {
      gsap.fromTo(c, { opacity: 0, scale: .7 }, { opacity: 1, scale: 1, duration: .9, delay: .2 + i * .25, ease: 'back.out(1.6)',
        scrollTrigger: hasST ? { trigger: stage, start: 'top 80%', once: true } : null });
      gsap.to(c, { y: i % 2 ? 14 : -14, duration: 2.4 + i * .6, ease: 'sine.inOut', repeat: -1, yoyo: true });
    });

    // pointer tilt of the whole phone (glass shine slides with it)
    if (fine) {
      stage.addEventListener('pointermove', e => {
        const r = stage.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
        gsap.to(tilt, { rotationY: px * 16, rotationX: -py * 10, duration: .8, ease: 'power3.out', overwrite: 'auto' });
        phone.style.setProperty('--sx', (50 + px * 80) + '%');
      });
      stage.addEventListener('pointerleave', () => { gsap.to(tilt, { rotationY: 0, rotationX: 0, duration: 1.2, ease: 'elastic.out(1,.5)', overwrite: 'auto' }); phone.style.setProperty('--sx', '0%'); });
    }

    // scroll-driven screen: the phone turns toward you while the app scrolls, bars fill, the quote counts up and gets approved
    if (hasST) {
      const tl = gsap.timeline({ defaults: { ease: 'none' },
        scrollTrigger: { trigger: '#phone', start: 'top 72%', end: 'bottom 38%', scrub: .8, invalidateOnRefresh: true } });
      tl.fromTo(rot, { rotationY: -28, rotationX: 10, y: 70, scale: .92, transformPerspective: 1400 },
                     { rotationY: 9, rotationX: 0, y: -10, scale: 1, duration: 10 }, 0)
        .to(track, { y: () => -Math.max(0, track.scrollHeight - app.clientHeight), duration: 8.4 }, .6)
        .from('.pin', { scale: 0, duration: .5, stagger: .35, ease: 'back.out(2)' }, .5)
        .from('.bar b', { scaleX: 0, duration: .9, stagger: .45 }, 2.1);
      const o = { v: 0 };
      tl.to(o, { v: 9400, duration: 1.6, onUpdate: () => { price.textContent = '$' + (Math.round(o.v / 100) * 100).toLocaleString('en-US'); } }, 5);
      tl.fromTo('.tap', { opacity: 0, scale: 1.7 }, { opacity: 1, scale: 1, duration: .4, ease: 'power2.out' }, 8.2)
        .to('.app__btn', { y: 3, duration: .2 }, 8.7)
        .to('.app__btn', { background: 'linear-gradient(#34d27b,#16a34a)', borderBottomColor: '#0d6b30', y: 0, duration: .3 }, 8.9)
        .to('.app__btn .a', { opacity: 0, duration: .2 }, 8.9)
        .to('.app__btn .b', { opacity: 1, duration: .25 }, 9)
        .to('.tap', { opacity: 0, duration: .3 }, 9.2);
    }
  }

})();
