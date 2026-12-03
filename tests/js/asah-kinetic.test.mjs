import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { runInNewContext } from 'node:vm';

const source = readFileSync(new URL('../../resources/js/asah-kinetic.js', import.meta.url), 'utf8');

function setup() {
    const frames = [];
    const listeners = new Map();
    const values = new Map();
    let reads = 0;
    const node = {
        dataset: {},
        isConnected: true,
        style: { setProperty: (key, value) => values.set(key, value) },
        getBoundingClientRect() {
            reads++;
            return { left: 0, top: 0, width: 100, height: 100 };
        },
        addEventListener: (type, callback) => listeners.set(type, callback),
    };
    runInNewContext(source, {
        document: {
            readyState: 'complete',
            querySelectorAll: selector => selector === '[data-asah-tilt]' ? [node] : [],
            addEventListener() {},
        },
        window: { matchMedia: query => ({ matches: query.includes('pointer: fine') }) },
        requestAnimationFrame: callback => frames.push(callback),
    });
    return { frames, listeners, values, node, reads: () => reads };
}

test('tilt batches pointer geometry into one read per animation frame', () => {
    const { frames, listeners, values, reads } = setup();
    listeners.get('pointermove')({ clientX: 20, clientY: 20 });
    listeners.get('pointermove')({ clientX: 75, clientY: 100 });
    assert.equal(reads(), 0);
    assert.equal(frames.length, 1);
    frames.shift()();
    assert.equal(reads(), 1);
    assert.equal(values.get('--asah-pointer-x'), '0.500');
    assert.equal(values.get('--asah-pointer-y'), '1.000');
});

test('pointer leave cancels pending tilt without a geometry read', () => {
    const { frames, listeners, values, reads } = setup();
    listeners.get('pointermove')({ clientX: 100, clientY: 100 });
    listeners.get('pointerleave')();
    frames.shift()();
    assert.equal(reads(), 0);
    assert.equal(values.get('--asah-pointer-x'), '0.000');
    assert.equal(values.get('--asah-pointer-y'), '0.000');
});

test('a detached node is not measured or mutated', () => {
    const { frames, listeners, values, node, reads } = setup();
    listeners.get('pointermove')({ clientX: 100, clientY: 100 });
    node.isConnected = false;
    frames.shift()();
    assert.equal(reads(), 0);
    assert.equal(values.size, 0);
});

const moduleSource = name => readFileSync(new URL('../../resources/js/'+name+'.js', import.meta.url), 'utf8')
    .replace(/^export /gm, '');

const appSource = ['asah-experiences', 'asah-agent-demo', 'asah-discovery'].map(moduleSource).join('\n')
    + '\n' + readFileSync(new URL('../../resources/js/app.js', import.meta.url), 'utf8')
        .replace(/^import .*;$/gm, '');

function setupSite({ reduced = false, hasMotion = false, readyState = 'loading' } = {}) {
    const listeners = new Map();
    const classes = new Set();
    const motionListeners = new Map();
    let root = {};
    let reads = 0;
    let motionChecks = 0;
    let observers = 0;
    let disconnects = 0;
    const element = {
        dataset: {},
        classList: {
            add: value => classes.add(value),
            remove: value => classes.delete(value),
            contains: value => classes.has(value),
        },
        style: { setProperty() {} },
        getBoundingClientRect() {
            reads++;
            return { top: 1000 };
        },
    };
    const preference = {
        matches: reduced,
        addEventListener: (type, callback) => motionListeners.set(type, callback),
    };
    class IntersectionObserver {
        constructor() { observers++; }
        observe() {}
        disconnect() { disconnects++; }
    }
    runInNewContext(appSource, {
        document: {
            readyState,
            getElementById: () => root,
            querySelector: selector => {
                if (selector.includes('data-asah-motion')) {
                    motionChecks++;
                    return hasMotion ? {} : null;
                }
                return null;
            },
            querySelectorAll: selector => selector === '[data-reveal]' ? [element] : [],
            documentElement: { classList: { add() {} } },
            addEventListener: (type, callback) => listeners.set(type, callback),
        },
        window: { matchMedia: () => preference, innerHeight: 800, IntersectionObserver },
        IntersectionObserver,
    });
    return {
        listeners, classes, preference, motionListeners,
        replaceRoot: () => { root = {}; },
        counts: () => ({ reads, observers, disconnects, motionChecks }),
    };
}

test('site initialisation runs once per navigation even when both startup events fire', () => {
    const site = setupSite();
    site.listeners.get('DOMContentLoaded')();
    site.listeners.get('livewire:navigated')();
    assert.equal(site.counts().reads, 1);
    assert.equal(site.counts().observers, 1);
    site.listeners.get('livewire:navigating')();
    site.replaceRoot();
    site.listeners.get('livewire:navigated')();
    assert.equal(site.counts().reads, 2);
    assert.equal(site.counts().observers, 2);
    assert.equal(site.counts().disconnects, 1);
});

test('reduced motion avoids importing the optional animation chunk', () => {
    const site = setupSite({ reduced: true, hasMotion: true, readyState: 'complete' });
    assert.equal(site.counts().motionChecks, 0);
    assert.equal(site.counts().observers, 0);
    assert.equal(site.counts().reads, 0);
    assert.equal(site.classes.has('is-visible'), true);
});

test('changing to reduced motion disconnects the reveal observer and clears pending styles', () => {
    const site = setupSite({ readyState: 'complete' });
    assert.equal(site.classes.has('is-reveal-pending'), true);
    site.preference.matches = true;
    site.motionListeners.get('change')();
    assert.equal(site.counts().disconnects, 1);
    assert.equal(site.classes.has('is-reveal-pending'), false);
    assert.equal(site.classes.has('is-visible'), true);
});

test('navigating while the mobile menu is open resets its scroll lock and accessibility state', () => {
    const listeners = new Map();
    const toggleListeners = new Map();
    const bodyClasses = new Set();
    const attributes = new Map([['aria-expanded', 'false']]);
    const label = { textContent: 'Open menu' };
    const toggle = {
        getAttribute: key => attributes.get(key),
        setAttribute: (key, value) => attributes.set(key, value),
        querySelector: () => label,
        addEventListener: (type, callback) => toggleListeners.set(type, callback),
    };
    const panel = {
        hidden: true,
        querySelector: () => ({ focus() {} }),
        querySelectorAll: () => [],
        addEventListener() {},
    };
    runInNewContext(appSource, {
        document: {
            readyState: 'complete',
            getElementById: () => ({}),
            querySelector: selector => selector === '[data-menu-toggle]' ? toggle
                : selector === '[data-menu-panel]' ? panel : null,
            querySelectorAll: () => [],
            documentElement: { classList: { add() {} } },
            body: {
                classList: {
                    toggle: (name, enabled) => enabled ? bodyClasses.add(name) : bodyClasses.delete(name),
                    remove: name => bodyClasses.delete(name),
                },
            },
            addEventListener: (type, callback) => listeners.set(type, callback),
        },
        window: {
            matchMedia: () => ({ matches: true, addEventListener() {} }),
            addEventListener() {},
        },
        AbortController,
    });

    toggleListeners.get('click')();
    assert.equal(bodyClasses.has('as-menu-open'), true);
    assert.equal(panel.hidden, false);
    assert.equal(attributes.get('aria-expanded'), 'true');
    listeners.get('livewire:navigating')();
    assert.equal(bodyClasses.has('as-menu-open'), false);
    assert.equal(panel.hidden, true);
    assert.equal(attributes.get('aria-expanded'), 'false');
    assert.equal(label.textContent, 'Open menu');
});
