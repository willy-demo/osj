'use strict';
const fs = require('fs');
const vm = require('vm');
const assert = require('assert');

class FakeButton {
  constructor() { this.listeners = {}; this.attributes = {}; this.hidden = false; this.dataset = {}; }
  addEventListener(name, fn) { this.listeners[name] = fn; }
  setAttribute(name, value) { this.attributes[name] = value; }
  getAttribute(name) { return this.attributes[name] || ''; }
  click() { if (this.listeners.click) this.listeners.click(); }
}
class FakeInput {
  constructor() { this.value = ''; this.type = 'search'; this.listeners = {}; this.focused = false; }
  addEventListener(name, fn) { this.listeners[name] = fn; }
  dispatchEvent() { if (this.listeners.input) this.listeners.input(); }
  focus() { this.focused = true; }
  insertAdjacentElement(position, element) { assert.strictEqual(position, 'afterend'); form.clear = element; }
}
class FakeForm {
  constructor(input) { this.input = input; this.dataset = {}; this.listeners = {}; }
  querySelector() { return this.input; }
  addEventListener(name, fn) { this.listeners[name] = fn; }
}
const input = new FakeInput();
const form = new FakeForm(input);
const document = {
  readyState: 'complete',
  documentElement: { dataset: { osSearchClear: '清除搜索' } },
  querySelectorAll: () => [form],
  createElement: (tag) => { assert.strictEqual(tag, 'button'); return new FakeButton(); }
};
const context = {
  document,
  window: { setTimeout: (fn) => fn() },
  HTMLFormElement: FakeForm,
  HTMLInputElement: FakeInput,
  Event: class { constructor(type, options) { this.type = type; this.options = options; } },
  console
};
vm.runInNewContext(fs.readFileSync(__dirname + '/../media/js/content-enhancements.js', 'utf8'), context);
assert.ok(form.clear, 'clear control is inserted for a Finder search input');
assert.strictEqual(form.clear.hidden, true, 'clear control is hidden for an empty query');
assert.strictEqual(form.clear.getAttribute('aria-label'), '清除搜索', 'clear control uses localized accessible label');
input.value = 'markets';
input.dispatchEvent();
assert.strictEqual(form.clear.hidden, false, 'clear control appears for a populated query');
form.clear.click();
assert.strictEqual(input.value, '', 'clear action empties the search query');
assert.strictEqual(form.clear.hidden, true, 'clear control hides after clearing');
assert.strictEqual(input.focused, true, 'focus returns to the search input');
console.log('Content enhancement: 6 assertions passed.');
