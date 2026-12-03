import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { runInNewContext } from 'node:vm';

const source = name => readFileSync(new URL('../../resources/js/'+name+'.js', import.meta.url), 'utf8').replace(/^export /gm, '');

function element(dataset = {}) {
    const classes = new Set();
    const attributes = new Map();
    const listeners = new Map();
    return {
        dataset, classes, attributes, listeners,
        classList: {
            add: (...values) => values.forEach(value => classes.add(value)),
            remove: (...values) => values.forEach(value => classes.delete(value)),
            toggle: (value, enabled) => enabled ? classes.add(value) : classes.delete(value),
        },
        setAttribute: (key, value) => attributes.set(key, value),
        removeAttribute: key => attributes.delete(key),
        addEventListener: (type, callback) => listeners.set(type, callback),
    };
}

test('discovery filtering changes visibility and pressed state without duplicate setup', () => {
    const all = element({ asahFilter: 'all' });
    const create = element({ asahFilter: 'create' });
    const finance = element({ asahCategory: 'work' });
    const games = element({ asahCategory: 'create build' });
    const root = element();
    root.querySelector = () => ({ querySelectorAll: () => [all, create] });
    root.querySelectorAll = () => [finance, games];
    runInNewContext(source('asah-discovery') + '\ninitialiseDiscovery(); initialiseDiscovery();', {
        document: { querySelector: () => root },
    });
    create.listeners.get('click')();
    assert.equal(finance.hidden, true);
    assert.equal(games.hidden, false);
    assert.equal(create.attributes.get('aria-pressed'), 'true');
    assert.equal(all.attributes.get('aria-pressed'), 'false');
    assert.equal(games.classes.has('is-visible'), true);
    all.listeners.get('click')();
    assert.equal(finance.hidden, false);
    assert.equal(games.hidden, false);
});

test('idea studio switches copy, artwork, destination and accessible selection', () => {
    const root = element({ asahImgData: '/finance.jpg', asahUrlTraining: '/courses' });
    const teach = element({ asahIdeaChoice: 'teach' });
    const numbers = element({ asahIdeaChoice: 'numbers' });
    const result = element();
    const title = element();
    const description = element();
    const image = element();
    const label = element();
    const action = element();
    const actionLabel = element();
    action.querySelector = () => actionLabel;
    const elements = new Map(Object.entries({
        '[data-asah-idea-result]': result,
        '[data-asah-idea-title]': title,
        '[data-asah-idea-description]': description,
        '[data-asah-idea-image]': image,
        '[data-asah-idea-label]': label,
        '[data-asah-idea-link]': action,
    }));
    root.querySelector = selector => elements.get(selector);
    root.querySelectorAll = () => [teach, numbers];
    numbers.closest = () => root;
    let click;
    let bindings = 0;
    runInNewContext(source('asah-experiences') + '\ninitialiseIdeaStudios(); initialiseIdeaStudios();', {
        document: { addEventListener: (type, callback) => { click = callback; bindings++; } },
        window: { matchMedia: () => ({ matches: true }) },
    });
    click({ target: { closest: () => numbers } });
    assert.equal(bindings, 1);
    assert.equal(teach.attributes.get('aria-pressed'), 'false');
    assert.equal(numbers.attributes.get('aria-pressed'), 'true');
    assert.equal(result.dataset.asahMode, 'numbers');
    assert.equal(title.textContent, 'Your next report told a clearer story?');
    assert.equal(image.src, '/finance.jpg');
    assert.equal(action.href, '/courses');
    assert.equal(actionLabel.textContent, 'Explore data training');
});

test('agent demo completes and cancellation resets interrupted state', () => {
    const root = element();
    const button = element();
    const status = element();
    const states = Array.from({ length: 3 }, () => element());
    const steps = states.map(state => ({ ...element(), querySelector: () => state }));
    root.querySelector = selector => selector === '[data-asah-agent-start]' ? button : status;
    root.querySelectorAll = () => steps;
    const timers = new Map();
    let next = 0;
    const stop = runInNewContext(source('asah-agent-demo') + '\ninitialiseAgentDemos(); unmountAgentDemos;', {
        document: { querySelectorAll: () => [root] },
        window: {
            matchMedia: () => ({ matches: true }),
            setTimeout: (callback, delay) => { timers.set(++next, { callback, delay }); return next; },
        },
        clearTimeout: id => timers.delete(id),
    });
    button.listeners.get('click')();
    assert.equal(button.disabled, true);
    assert.equal(timers.size, 6);
    for (const { callback } of [...timers.values()].sort((a,b) => a.delay-b.delay)) callback();
    assert.equal(button.disabled, false);
    assert.equal(states.every(state => state.textContent === 'Illustrated ✓'), true);
    timers.clear();
    button.listeners.get('click')();
    stop();
    assert.equal(timers.size, 0);
    assert.equal(button.disabled, false);
    assert.equal(button.attributes.has('aria-busy'), false);
    assert.equal(states.every(state => state.textContent === 'Ready'), true);
});
