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
