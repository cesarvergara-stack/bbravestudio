/**
 * BBRAVE.STUDIO — Main JS
 * Cursor · Curtain transitions · Floating image · Scroll reveal
 */
(function () {
  'use strict';

  /* ── CURSOR ────────────────────────────────────── */
  const cur  = document.getElementById('bbrave-cur');
  const ring = document.getElementById('bbrave-cur-ring');

  if (cur && ring) {
    let mx = 0, my = 0, rx = 0, ry = 0;

    document.addEventListener('mousemove', e => {
      mx = e.clientX; my = e.clientY;
      cur.style.left = mx + 'px';
      cur.style.top  = my + 'px';
    });

    (function animRing() {
      rx += (mx - rx) * .12;
      ry += (my - ry) * .12;
      ring.style.left = rx + 'px';
      ring.style.top  = ry + 'px';
      requestAnimationFrame(animRing);
    })();

    document.querySelectorAll('a, button').forEach(el => {
      el.addEventListener('mouseenter', () => document.body.classList.add('bbrave-hov'));
      el.addEventListener('mouseleave', () => document.body.classList.remove('bbrave-hov'));
    });
  }

  /* ── CURTAIN PAGE TRANSITION ───────────────────── */
  const curtain = document.getElementById('bbrave-curtain');

  function curtainReveal() {
    if (!curtain) return;
    curtain.classList.add('curtain-open');
  }

  function curtainNavigate(url) {
    if (!curtain) { window.location.href = url; return; }
    curtain.classList.remove('curtain-open');
    curtain.classList.add('curtain-close');
    curtain.style.transition = 'transform .6s cubic-bezier(0.76,0,0.24,1)';
    setTimeout(() => { window.location.href = url; }, 620);
  }

  // Intercept all internal links
  document.querySelectorAll('a[href]').forEach(link => {
    const href = link.getAttribute('href');
    if (!href) return;
    if (href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
    if (link.target === '_blank') return;
    try {
      const url = new URL(href, window.location.origin);
      if (url.origin !== window.location.origin) return;
    } catch (e) { return; }

    link.addEventListener('click', e => {
      e.preventDefault();
      curtainNavigate(href);
    });
  });

  // Reveal on load
  window.addEventListener('load', curtainReveal);
  // Fallback: reveal after 100ms if load already fired
  setTimeout(curtainReveal, 100);

  // Reveal on browser back/forward
  window.addEventListener('pageshow', e => {
    if (e.persisted) curtainReveal();
  });

  /* ── FLOATING IMAGE (Works list) ───────────────── */
  const floatBox = document.getElementById('bbrave-float');
  const floatImg = floatBox ? floatBox.querySelector('img') : null;

  if (floatBox && floatImg) {
    let floatX = 0, floatY = 0, tfx = 0, tfy = 0;

    document.querySelectorAll('[data-hover-img]').forEach(row => {
      row.addEventListener('mouseenter', () => {
        floatImg.src = row.dataset.hoverImg;
        floatBox.classList.add('float-on');
      });
      row.addEventListener('mouseleave', () => {
        floatBox.classList.remove('float-on');
      });
      row.addEventListener('mousemove', e => {
        floatX = e.clientX + 30;
        floatY = e.clientY - 80;
      });
    });

    (function animFloat() {
      tfx += (floatX - tfx) * .1;
      tfy += (floatY - tfy) * .1;
      floatBox.style.left = tfx + 'px';
      floatBox.style.top  = tfy + 'px';
      requestAnimationFrame(animFloat);
    })();
  }

  /* ── SCROLL REVEAL ─────────────────────────────── */
  const fadeEls = document.querySelectorAll('.fade-in');
  if (fadeEls.length) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('is-vis');
      });
    }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    fadeEls.forEach(el => observer.observe(el));
  }

  /* ── ACTIVE NAV ────────────────────────────────── */
  const currentUrl = window.location.href;
  document.querySelectorAll('.bbrave-nav__links a').forEach(link => {
    if (link.href === currentUrl) link.classList.add('is-active');
  });

  /* ── BACK TO TOP ───────────────────────────────── */
  const backBtn = document.querySelector('.bbrave-footer__back');
  if (backBtn) {
    backBtn.addEventListener('click', e => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

})();
