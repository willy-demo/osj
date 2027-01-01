(() => {
  'use strict';
  const header = document.querySelector('[data-os-header]');
  const nav = document.querySelector('[data-os-navigation]');
  const toggle = document.querySelector('[data-os-menu-toggle]');
  if (!header || !nav || !toggle) return;

  const desktopQuery = window.matchMedia('(min-width: 901px)');
  document.documentElement.classList.add('os-js');

  const close = ({ restoreFocus = false } = {}) => {
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (restoreFocus) toggle.focus();
  };
  const open = () => {
    nav.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
  };

  toggle.addEventListener('click', () => {
    if (toggle.getAttribute('aria-expanded') === 'true') close();
    else open();
  });

  nav.addEventListener('click', (event) => {
    if (event.target instanceof Element && event.target.closest('a')) close();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
      close({ restoreFocus: true });
    }
  });

  document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) close();
  });

  // Keyboard users can leave the expanded navigation with Tab without
  // generating a click. Close it once focus moves beyond the whole header,
  // but keep it open while focus moves between the toggle, menu and search.
  header.addEventListener('focusout', (event) => {
    if (!header.contains(event.relatedTarget)) close();
  });

  const syncViewport = (event) => {
    if (event.matches) close();
  };
  if (typeof desktopQuery.addEventListener === 'function') {
    desktopQuery.addEventListener('change', syncViewport);
  } else if (typeof desktopQuery.addListener === 'function') {
    desktopQuery.addListener(syncViewport);
  }
})();
