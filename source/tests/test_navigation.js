'use strict';
const fs = require('fs');
const vm = require('vm');
const source = fs.readFileSync(require('path').join(__dirname, '../media/js/navigation.js'), 'utf8');

class Classes {
  constructor() { this.values = new Set(); }
  add(value) { this.values.add(value); }
  remove(value) { this.values.delete(value); }
  contains(value) { return this.values.has(value); }
}
class FakeElement {
  constructor(parent = null) { this.classList = new Classes(); this.attributes = {}; this.listeners = {}; this.focusCount = 0; this.parent = parent; }
  addEventListener(name, callback) { this.listeners[name] = callback; }
  setAttribute(name, value) { this.attributes[name] = value; }
  getAttribute(name) { return this.attributes[name] ?? null; }
  contains(target) { for (let node = target; node; node = node.parent) if (node === this) return true; return false; }
  closest(selector) { return selector === 'a' && this.isAnchor ? this : null; }
  focus() { this.focusCount += 1; }
}
function setup({ withNavigation = true } = {}) {
  const header = new FakeElement();
  const nav = withNavigation ? new FakeElement(header) : null;
  const toggle = withNavigation ? new FakeElement(header) : null;
  const documentListeners = {};
  const headerListeners = {};
  header.addEventListener = (name, callback) => { headerListeners[name] = callback; };
  const mediaListeners = {};
  const document = {
    documentElement: { classList: new Classes() },
    querySelector(selector) {
      return ({ '[data-os-header]': header, '[data-os-navigation]': nav, '[data-os-menu-toggle]': toggle })[selector] || null;
    },
    addEventListener(name, callback) { documentListeners[name] = callback; }
  };
  const media = { matches: false, addEventListener(name, callback) { mediaListeners[name] = callback; } };
  const window = { matchMedia() { return media; } };
  vm.runInNewContext(source, { document, window, Element: FakeElement });
  return { header, nav, toggle, document, documentListeners, headerListeners, media, mediaListeners };
}

const env = setup();
if (!env.document.documentElement.classList.contains('os-js')) throw new Error('JS enhancement class not applied');
env.toggle.listeners.click();
if (!env.nav.classList.contains('is-open') || env.toggle.getAttribute('aria-expanded') !== 'true') throw new Error('Menu did not open with correct ARIA state');
env.documentListeners.keydown({ key: 'Escape' });
if (env.nav.classList.contains('is-open') || env.toggle.getAttribute('aria-expanded') !== 'false' || env.toggle.focusCount !== 1) throw new Error('Escape did not close menu and restore focus');
env.toggle.listeners.click();
const outside = new FakeElement();
env.documentListeners.click({ target: outside });
if (env.nav.classList.contains('is-open')) throw new Error('Outside click did not close menu');
env.toggle.listeners.click();
const anchor = new FakeElement(); anchor.isAnchor = true;
env.nav.listeners.click({ target: anchor });
if (env.nav.classList.contains('is-open')) throw new Error('Navigation link click did not close menu');
env.toggle.listeners.click();
const insideHeader = new FakeElement(env.header);
env.headerListeners.focusout({ relatedTarget: insideHeader });
if (!env.nav.classList.contains('is-open')) throw new Error('Focus moving within header should keep menu open');
const outsideHeader = new FakeElement();
env.headerListeners.focusout({ relatedTarget: outsideHeader });
if (env.nav.classList.contains('is-open')) throw new Error('Tab focus leaving header did not close menu');
env.toggle.listeners.click();
env.media.matches = true;
env.mediaListeners.change(env.media);
if (env.nav.classList.contains('is-open')) throw new Error('Desktop breakpoint did not reset mobile menu');
const empty = setup({ withNavigation: false });
if (empty.document.documentElement.classList.contains('os-js')) throw new Error('JS class should not be applied without a menu');
console.log('PASS: navigation open/close, ARIA state, Escape focus restore, outside click, link click, focus-leave close, breakpoint reset, no-menu fallback.');
