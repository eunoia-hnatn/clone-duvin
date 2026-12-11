'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const script = fs.readFileSync(path.join(__dirname, '../public/assets/js/home.js'), 'utf8');

function element(attributes = {}) {
  const active = new Set();
  const listeners = {};
  return {
    attributes, listeners,
    classList: {add: name => active.add(name), remove: name => active.delete(name), contains: name => active.has(name)},
    addEventListener(type, handler) { listeners[type] = handler; },
    getAttribute(name) { return this.attributes[name] ?? null; },
    closest() { return null; }
  };
}

function run({slideCount = null, dotCount = 0, flickity = false, searchInput = false, anchors = [], observer = false} = {}) {
  const handlers = {};
  const windowHandlers = {};
  const timers = new Map();
  let timerId = 0;
  const slides = Array.from({length: slideCount ?? 0}, () => element());
  const dots = Array.from({length: dotCount}, () => element());
  const slider = slideCount === null ? null : element();
  if (slider) {
    if (flickity) slider.classList.add('flickity-enabled');
    slider.querySelectorAll = selector => selector === '.slide' ? slides : selector === '.dot' ? dots : [];
  }
  const search = searchInput ? element() : null;
  if (search) search.querySelector = () => null;
  let observed = 0;
  const context = {
    document: {
      body: null,
      addEventListener(type, fn) { (handlers[type] ??= []).push(fn); },
      querySelector(selector) { return selector === '.hero-slider' ? slider : selector === '.search-form' ? search : null; },
      querySelectorAll(selector) { return selector === 'a[href^="#"]' ? anchors : []; },
      getElementById() { return null; }
    },
    window: {
      addEventListener(type, fn) { windowHandlers[type] = fn; }
    },
    setInterval(fn) { timers.set(++timerId, fn); return timerId; },
    clearInterval(id) { timers.delete(id); },
    setTimeout() {},
    clearTimeout() {}
  };
  if (observer) context.window.IntersectionObserver = class { constructor() { observed++; } };
  vm.runInNewContext(script, context);
  for (const fn of handlers.DOMContentLoaded ?? []) fn();
  return {context, handlers, windowHandlers, timers, slider, slides, dots, search, observed};
}

let checks = 0;
function check(action) { action(); checks++; }

check(() => {
  const page = run();
  assert.equal(page.timers.size, 0);
  page.windowHandlers.load();
  assert.equal(page.context.isInViewport(null), false);
});
check(() => assert.equal(run({slideCount: 0}).timers.size, 0));
check(() => assert.equal(run({slideCount: 1}).timers.size, 0));
check(() => assert.equal(run({slideCount: 2, flickity: true}).timers.size, 0));
check(() => {
  const page = run({slideCount: 2});
  assert.equal(page.timers.size, 1);
  page.timers.values().next().value();
  assert.equal(page.slides[1].classList.contains('slide-active'), true);
});
check(() => {
  const page = run({slideCount: 2, dotCount: 1});
  page.timers.values().next().value();
  assert.equal(page.slides[1].classList.contains('slide-active'), true);
});
check(() => {
  const page = run({slideCount: 2, dotCount: 3});
  page.dots[2].listeners.click(); // Extra dots must not access a missing slide.
  assert.equal(page.timers.size, 1);
});
check(() => {
  const page = run({searchInput: true});
  page.search.listeners.submit.call(page.search, {});
});
check(() => {
  const anchor = element({href: '#a.b[1]'});
  run({anchors: [anchor]});
  anchor.listeners.click.call(anchor, {});
});
check(() => {
  const anchor = element({href: '#%E0%A4'});
  run({anchors: [anchor]});
  anchor.listeners.click.call(anchor, {});
});
check(() => {
  const page = run({observer: true});
  assert.equal(page.observed, 0); // No images: no observer work.
});
check(() => {
  const page = run({slideCount: 2});
  for (const callback of page.handlers.keydown) callback({key: 'ArrowRight', target: {closest: () => ({})}});
  assert.equal(page.slides.some(slide => slide.classList.contains('slide-active')), false);
});
check(() => {
  // Mobile sidebar tabs: clicking a tab shows exactly its own list (data-tab-target ↔ data-tab)
  // and stops the event so the theme's tab handler cannot invert the hidden state.
  const node = (attrs, classes = []) => {
    const set = new Set(classes);
    return {
      attrs,
      classList: {toggle: (name, on) => (on ? set.add(name) : set.delete(name)), contains: name => set.has(name)},
      getAttribute(name) { return this.attrs[name] ?? null; },
      setAttribute(name, value) { this.attrs[name] = value; }
    };
  };
  const tabs = [node({'data-tab-target': '1'}, ['active']), node({'data-tab-target': '2'})];
  const lists = [node({'data-tab': '1'}), node({'data-tab': '2'}, ['hidden'])];
  const menu = {querySelectorAll: selector => selector.startsWith('.sidebar-menu-tabs__tab') ? tabs : lists};
  tabs.forEach(tab => { tab.closest = selector => (selector === '.sidebar-menu' ? menu : null); });
  const page = run();
  const click = page.handlers.click.at(-1);
  let prevented = false;
  let stopped = false;
  const event = target => ({target: {closest: () => target}, preventDefault() { prevented = true; }, stopPropagation() { stopped = true; }});
  click(event(tabs[1]));
  assert.ok(prevented && stopped);
  assert.equal(tabs[1].classList.contains('active'), true);
  assert.equal(tabs[0].classList.contains('active'), false);
  assert.equal(lists[0].classList.contains('hidden'), true);
  assert.equal(lists[1].classList.contains('hidden'), false);
  click(event(tabs[0]));
  assert.equal(lists[0].classList.contains('hidden'), false);
  assert.equal(lists[1].classList.contains('hidden'), true);
  stopped = false;
  click({target: {closest: () => null}, preventDefault() {}, stopPropagation() { stopped = true; }});
  assert.equal(stopped, false); // Clicks outside the tabs are untouched.
});
console.log('PASS: ' + checks + ' home.js regression checks');
