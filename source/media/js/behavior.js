(() => {
  'use strict';
  const header = document.querySelector('[data-os-header].os-header--overlay');
  const backToTop = document.querySelector('[data-os-back-to-top]');
  const topbar = document.querySelector('.os-topbar');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const update = () => {
    const y = window.scrollY || document.documentElement.scrollTop;
    if (header) header.classList.toggle('is-scrolled', y > 40);
    if (backToTop) {
      const visible = y > 320;
      backToTop.hidden = !visible;
      backToTop.setAttribute('aria-hidden', String(!visible));
      backToTop.tabIndex = visible ? 0 : -1;
    }
  };
  const setOverlayOffset = () => {
    if (!header) return;
    const offset = topbar && getComputedStyle(topbar).display !== 'none' ? topbar.getBoundingClientRect().height : 0;
    header.style.setProperty('--os-overlay-top', `${Math.max(0, offset)}px`);
  };
  if (header || backToTop) {
    update();
    window.addEventListener('scroll', update, { passive: true });
  }
  if (header) {
    setOverlayOffset();
    window.addEventListener('resize', setOverlayOffset, { passive: true });
    window.addEventListener('load', setOverlayOffset, { once: true });

    // A topbar can change height after initial layout (responsive wrapping,
    // translated text, or a dynamically updated notice). Keep the overlay
    // header offset in sync without polling on every animation frame.
    if (topbar && typeof window.ResizeObserver === 'function') {
      const topbarObserver = new window.ResizeObserver(setOverlayOffset);
      topbarObserver.observe(topbar);
    }
  }
  if (backToTop) {
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' }));
  }
})();
