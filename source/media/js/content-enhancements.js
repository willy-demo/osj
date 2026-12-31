(() => {
  'use strict';

  const initialiseFinderClear = (form) => {
    if (!(form instanceof HTMLFormElement) || form.dataset.osClearReady === 'true') return;

    const input = form.querySelector('input[type="search"], input.js-finder-search-query, input[name="q"]');
    if (!(input instanceof HTMLInputElement) || input.type === 'hidden') return;

    const clear = document.createElement('button');
    clear.type = 'button';
    clear.className = 'os-finder-clear';
    clear.textContent = '×';
    clear.setAttribute('aria-label', document.documentElement.dataset.osSearchClear || 'Clear search');
    clear.title = clear.getAttribute('aria-label');
    clear.hidden = input.value.trim() === '';

    input.insertAdjacentElement('afterend', clear);
    form.dataset.osClearReady = 'true';

    const sync = () => { clear.hidden = input.value.trim() === ''; };
    input.addEventListener('input', sync);
    input.addEventListener('change', sync);
    form.addEventListener('reset', () => window.setTimeout(sync, 0));
    clear.addEventListener('click', () => {
      input.value = '';
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.focus();
    });
  };

  const start = () => {
    document.querySelectorAll('.com-finder-search form, form.com-finder__form').forEach(initialiseFinderClear);
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start, { once: true });
  } else {
    start();
  }
})();
