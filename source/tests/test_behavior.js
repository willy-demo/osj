'use strict';
const fs = require('fs');
const vm = require('vm');
const source = fs.readFileSync(require('path').join(__dirname, '../media/js/behavior.js'), 'utf8');

class Classes {
  constructor() { this.values = new Set(); }
  add(value) { this.values.add(value); }
  remove(value) { this.values.delete(value); }
  contains(value) { return this.values.has(value); }
  toggle(value, force) {
    const shouldAdd = force === undefined ? !this.values.has(value) : Boolean(force);
    if (shouldAdd) this.values.add(value); else this.values.delete(value);
    return shouldAdd;
  }
}
class Element {
  constructor(height = 0) {
    this.height = height;
    this.display = 'block';
    this.classList = new Classes();
    this.attributes = {};
    this.listeners = {};
    this.style = { values: {}, setProperty: (key, value) => { this.style.values[key] = value; } };
    this.hidden = true;
    this.tabIndex = -1;
  }
  addEventListener(name, callback) { this.listeners[name] = callback; }
  setAttribute(name, value) { this.attributes[name] = value; }
  getBoundingClientRect() { return { height: this.height }; }
  click() { if (this.listeners.click) this.listeners.click(); }
}
function setup({ reducedMotion = false, hasTopbar = true } = {}) {
  const header = new Element();
  const topbar = hasTopbar ? new Element(24) : null;
  const backToTop = new Element();
  const windowListeners = {};
  let observer = null;
  let scrollCall = null;
  const window = {
    scrollY: 0,
    matchMedia: () => ({ matches: reducedMotion }),
    addEventListener(name, callback) { windowListeners[name] = callback; },
    scrollTo(options) { scrollCall = options; },
    ResizeObserver: class {
      constructor(callback) { this.callback = callback; observer = this; }
      observe(target) { this.target = target; }
    }
  };
  const document = {
    documentElement: { scrollTop: 0 },
    querySelector(selector) {
      return ({
        '[data-os-header].os-header--overlay': header,
        '[data-os-back-to-top]': backToTop,
        '.os-topbar': topbar
      })[selector] || null;
    }
  };
  const context = {
    document, window,
    getComputedStyle(element) { return { display: element.display }; }
  };
  vm.runInNewContext(source, context);
  return { header, topbar, backToTop, window, windowListeners, get observer() { return observer; }, get scrollCall() { return scrollCall; } };
}

const env = setup();
if (env.header.style.values['--os-overlay-top'] !== '24px') throw new Error('Initial overlay offset did not use visible topbar height');
if (!env.observer || env.observer.target !== env.topbar) throw new Error('ResizeObserver did not observe the topbar');
env.topbar.height = 37;
env.observer.callback();
if (env.header.style.values['--os-overlay-top'] !== '37px') throw new Error('Dynamic topbar height change was not reflected in overlay offset');
env.topbar.display = 'none';
env.observer.callback();
if (env.header.style.values['--os-overlay-top'] !== '0px') throw new Error('Hidden topbar must produce a zero overlay offset');

env.window.scrollY = 400;
env.windowListeners.scroll();
if (!env.header.classList.contains('is-scrolled')) throw new Error('Overlay header did not enter scrolled state');
if (env.backToTop.hidden || env.backToTop.attributes['aria-hidden'] !== 'false' || env.backToTop.tabIndex !== 0) throw new Error('Back-to-top control did not become available after scrolling');
env.window.scrollY = 0;
env.windowListeners.scroll();
if (env.header.classList.contains('is-scrolled')) throw new Error('Overlay header did not leave scrolled state');
if (!env.backToTop.hidden || env.backToTop.attributes['aria-hidden'] !== 'true' || env.backToTop.tabIndex !== -1) throw new Error('Hidden back-to-top control remained exposed to keyboard users');
env.backToTop.click();
if (!env.scrollCall || env.scrollCall.top !== 0 || env.scrollCall.behavior !== 'smooth') throw new Error('Back-to-top click did not request smooth scroll');

const reduced = setup({ reducedMotion: true, hasTopbar: false });
reduced.backToTop.click();
if (!reduced.scrollCall || reduced.scrollCall.behavior !== 'auto') throw new Error('Reduced-motion preference was not respected');
if (reduced.header.style.values['--os-overlay-top'] !== '0px') throw new Error('Missing topbar must produce a zero overlay offset');

console.log('PASS: topbar offset initialization, ResizeObserver updates, hidden/missing topbar handling, overlay scroll state, back-to-top visibility/keyboard state, smooth scrolling, and reduced-motion behavior.');
