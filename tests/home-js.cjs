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

function run({slideCount = null, dotCount = 0, flickity = false, searchInput = false, anchors = [], observer = false, revealNodes = [], reduced = false, menu = null, jquery = null} = {}) {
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
      body: Object.assign(element(), {style: {top: '', position: '', width: ''}}),
      documentElement: element(),
      addEventListener(type, fn) { (handlers[type] ??= []).push(fn); },
      querySelector(selector) { return selector === '.hero-slider' ? slider : selector === '.search-form' ? search : null; },
      querySelectorAll(selector) { return selector === 'a[href^="#"]' ? anchors : selector === '#main [data-animate], #main .product-small.box' ? revealNodes : []; },
      getElementById(id) { return id === 'main-menu' ? menu : null; }
    },
    window: {
      addEventListener(type, fn) { windowHandlers[type] = fn; },
      matchMedia() { return {matches: reduced}; },
      innerHeight: 800,
      scrollY: 120,
      scrollTo() {},
      jQuery: jquery
    },
    setInterval(fn) { timers.set(++timerId, fn); return timerId; },
    clearInterval(id) { timers.delete(id); },
    setTimeout() {},
    clearTimeout() {}
  };
  if (observer) context.window.IntersectionObserver = class { constructor(callback) { observed++; this.callback = callback; context.revealObserver = this; } observe(node) { this.node = node; } unobserve(node) { this.unobserved = node; } };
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
  const node = element();
  let removed = false;
  node.removeAttribute = name => { removed = name === 'data-animate'; };
  node.getBoundingClientRect = () => ({top: 1000});
  const page = run({observer: true, revealNodes: [node]});
  assert.equal(removed, true);
  assert.equal(node.classList.contains('duvin-reveal'), true);
  page.context.revealObserver.callback([{target: node, isIntersecting: true}]);
  assert.equal(node.classList.contains('is-visible'), true);
  assert.equal(page.context.revealObserver.unobserved, node);
});
check(() => {
  const node = element();
  node.removeAttribute = () => {};
  node.getBoundingClientRect = () => ({top: 1000});
  run({observer: true, revealNodes: [node], reduced: true});
  assert.equal(node.classList.contains('duvin-reveal'), false);
});
check(() => {
  const page = run({slideCount: 2});
  for (const callback of page.handlers.keydown) callback({key: 'ArrowRight', target: {closest: () => ({})}});
  assert.equal(page.slides.some(slide => slide.classList.contains('slide-active')), false);
});
check(() => {
  const makeNode = attrs => {
    const node = element(attrs);
    node.classList.toggle = (name, active) => active ? node.classList.add(name) : node.classList.remove(name);
    node.setAttribute = (name, value) => { node.attributes[name] = value; };
    node.focus = () => { node.focused = true; };
    node.matches = () => false;
    node.getClientRects = () => [{}];
    return node;
  };
  const tabs = [makeNode({'data-tab-target': '1', 'aria-controls': 'panel-1'}), makeNode({'data-tab-target': '2', 'aria-controls': 'panel-2'})];
  const panels = [makeNode({'data-tab': '1'}), makeNode({'data-tab': '2'})];
  panels.forEach((panel, i) => { panel.id = `panel-${i + 1}`; });
  const close = makeNode();
  const wrap = makeNode();
  const menu = makeNode();
  menu.querySelectorAll = selector => selector.startsWith('[role="tab"]') ? tabs : selector.startsWith('[role="tabpanel"]') ? panels : [close, tabs[0]];
  menu.contains = node => tabs.includes(node);
  menu.closest = selector => selector === '.mfp-wrap' ? wrap : null;
  menu.querySelector = selector => selector === '.mobile-menu-close' ? close : null;
  const events = {};
  const jquery = () => ({on(name, fn) { events[name] = fn; }});
  let closed = 0;
  jquery.magnificPopup = {close() { closed++; }};
  const page = run({menu, jquery});
  let prevented = false, stopped = false;
  menu.listeners.click({target: {closest: () => tabs[1]}, preventDefault() { prevented = true; }, stopPropagation() { stopped = true; }});
  assert.equal(prevented && stopped, true);
  assert.equal(tabs[1].attributes['aria-selected'], 'true');
  assert.equal(tabs[0].attributes['aria-selected'], 'false');
  assert.equal(panels[0].hidden, true);
  assert.equal(panels[1].hidden, false);
  menu.listeners.keydown({target: {closest: () => tabs[1]}, key: 'ArrowLeft', preventDefault() {}});
  assert.equal(tabs[0].focused, true);
  assert.equal(panels[0].hidden, false);
  const opener = makeNode();
  page.handlers.click.at(-1)({target: {closest: () => opener}});
  events.mfpOpen();
  assert.equal(close.focused, true);
  assert.equal(opener.attributes['aria-expanded'], 'true');
  assert.equal(page.context.document.body.style.position, 'fixed');
  assert.equal(wrap.classList.contains('duvin-menu-wrap'), true);
  page.context.document.activeElement = close;
  let trapped = false;
  page.handlers.keydown.at(-1)({key: 'Tab', shiftKey: true, preventDefault() { trapped = true; }});
  assert.equal(trapped && tabs[0].focused, true);
  close.listeners.click();
  assert.equal(closed, 1);
  page.handlers.keydown.at(-1)({key: 'Escape', preventDefault() {}});
  assert.equal(closed, 2);
  events.mfpAfterClose();
  assert.equal(opener.attributes['aria-expanded'], 'false');
  assert.equal(opener.focused, true);
  assert.equal(page.context.document.body.style.position, '');
});
check(() => {
  const script = fs.readFileSync(path.join(__dirname, '../public/assets/js/pusher.js'), 'utf8');
  const nodes = Object.fromEntries(['scrollToTop', 'pusher-widget', 'pusherToggle', 'pusherOptions'].map(id => [id, element()]));
  for (const node of Object.values(nodes)) {
    node.setAttribute = (key, value) => { node.attributes[key] = value; };
    node.removeAttribute = key => { delete node.attributes[key]; };
    node.contains = () => false;
  }
  let ready;
  let scrollBehavior;
  const context = {
    document: {addEventListener(type, fn) { if (type === 'DOMContentLoaded') ready = fn; }, getElementById(id) { return nodes[id]; }},
    window: {pageYOffset: 400, addEventListener() {}, matchMedia() { return {matches: true}; }, scrollTo(options) { scrollBehavior = options.behavior; }}
  };
  vm.runInNewContext(script, context);
  ready();
  nodes.pusherToggle.listeners.click({stopPropagation() {}});
  assert.equal(nodes.pusherOptions.attributes['aria-hidden'], 'false');
  assert.equal(nodes.pusherOptions.attributes.inert, undefined);
  assert.equal(nodes.pusherToggle.attributes['aria-label'], 'Đóng liên hệ nhanh');
  nodes.pusherToggle.listeners.click({stopPropagation() {}});
  assert.equal(nodes.pusherOptions.attributes.inert, '');
  nodes.scrollToTop.listeners.click();
  assert.equal(scrollBehavior, 'auto');
});
check(() => {
  const script = fs.readFileSync(path.join(__dirname, '../public/assets/js/catalog-filter.js'), 'utf8');
  const form = element();
  const sidebar = element();
  const backdrop = {hidden: true};
  let submits = 0;
  let toastMessage = '';
  const checkboxes = [
    {type: 'checkbox', checked: true},
    {type: 'checkbox', checked: true},
    {type: 'checkbox', checked: true},
    {type: 'checkbox', checked: true}
  ];
  form.dataset = {maxFilters: '3'};
  form.requestSubmit = () => { submits++; };
  form.querySelectorAll = () => checkboxes.filter(cb => cb.checked);
  sidebar.querySelector = () => null;
  const context = {
    document: {
      getElementById(id) { return id === 'catalog-filter-form' ? form : id === 'shop-sidebar' ? sidebar : null; },
      querySelector(selector) { return selector === '.catalog-filter-backdrop' ? backdrop : null; },
      querySelectorAll() { return []; }, addEventListener() {}
    },
    window: {
      matchMedia() { return {matches: true}; },
      DuvinToast: { warning(msg) { toastMessage = msg; } }
    }
  };
  vm.runInNewContext(script, context);
  form.listeners.change({target: checkboxes[3]});
  assert.equal(submits, 0);
  assert.equal(checkboxes[3].checked, false);
  assert.equal(toastMessage, 'Chỉ lọc tối đa 3 tiêu chí');
});
console.log('PASS: ' + checks + ' home.js regression checks');
