/**
 * SPRPTA — home page behaviour
 * Plain JavaScript, no dependencies.
 *
 *  1. Mobile menu toggle
 *  2. Header shadow once the page is scrolled
 *  3. Highlight the nav link of the section currently in view
 *  4. Back-to-top button
 */
(function () {
  'use strict';

  var header = document.querySelector('.hp-header');
  var nav    = document.getElementById('hpNav');
  var burger = document.getElementById('hpBurger');
  var topBtn = document.getElementById('hpTop');

  /* ---------- 1. Mobile menu ---------- */
  function setMenu(open) {
    if (!nav || !burger) return;
    nav.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  if (burger && nav) {
    burger.addEventListener('click', function () {
      setMenu(burger.getAttribute('aria-expanded') !== 'true');
    });

    // Close after choosing a link
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) setMenu(false);
    });

    // Close with Escape and return focus to the button
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        setMenu(false);
        burger.focus();
      }
    });

    // Reset when the viewport grows back to desktop width
    window.addEventListener('resize', function () {
      if (window.innerWidth > 900) setMenu(false);
    });
  }

  /* ---------- 2 + 4. Scroll-driven UI (throttled with rAF) ---------- */
  var ticking = false;

  function onScroll() {
    var y = window.pageYOffset || document.documentElement.scrollTop;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (topBtn) topBtn.classList.toggle('is-visible', y > 600);
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      window.requestAnimationFrame(onScroll);
      ticking = true;
    }
  }, { passive: true });
  onScroll();

  if (topBtn) {
    topBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- 3. Active section in the nav ---------- */
  var links = Array.prototype.slice.call(document.querySelectorAll('.hp-nav a[data-spy]'));

  function setActive(id) {
    links.forEach(function (a) {
      a.classList.toggle('is-active', a.getAttribute('data-spy') === id);
    });
  }

  if ('IntersectionObserver' in window && links.length) {
    // "top" covers the hero; the other ids are real section elements.
    var targets = [];
    links.forEach(function (a) {
      var id = a.getAttribute('data-spy');
      var el = id === 'top' ? document.querySelector('.hp-hero') : document.getElementById(id);
      if (el) targets.push({ id: id, el: el });
    });

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        for (var i = 0; i < targets.length; i++) {
          if (targets[i].el === entry.target) { setActive(targets[i].id); break; }
        }
      });
    }, {
      // A section counts as "current" when it crosses a band near the top of the viewport
      rootMargin: '-35% 0px -60% 0px',
      threshold: 0
    });

    targets.forEach(function (t) { observer.observe(t.el); });
  }
})();
