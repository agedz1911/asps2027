import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { runInNewContext } from "node:vm";
import test from "node:test";

const script = readFileSync(
    new URL("../resources/views/pages/⚡homepage/homepage.js", import.meta.url),
    "utf8",
);

function setup(reducedMotion = false) {
    const counters = [150, 4, 10, 50].map((target) => ({
        dataset: { target: String(target) },
        textContent: "0 +",
    }));
    const frames = new Map();
    let nextFrame = 0;
    let observer;
    let navigate;

    class FakeDate extends Date {
        constructor(value) {
            super(value ?? "2026-01-01T00:00:00Z");
        }
    }

    class FakeObserver {
        constructor(callback) {
            this.callback = callback;
            this.observed = new Set();
            observer = this;
        }
        observe(element) { this.observed.add(element); }
        unobserve(element) { this.observed.delete(element); }
        disconnect() { this.observed.clear(); }
    }

    runInNewContext(script, {
        $wire: { $el: { querySelectorAll: () => counters } },
        window: { matchMedia: () => ({ matches: reducedMotion }) },
        document: {
            addEventListener: (event, callback) => { navigate = callback; },
            getElementById: () => ({ textContent: "", classList: { add() {}, remove() {} } }),
        },
        IntersectionObserver: FakeObserver,
        requestAnimationFrame: (callback) => {
            frames.set(++nextFrame, callback);
            return nextFrame;
        },
        cancelAnimationFrame: (frame) => frames.delete(frame),
        performance: { now: () => 0 },
        setInterval() {},
        setTimeout() {},
        Date: FakeDate,
        console,
    });

    return {
        counters,
        frames,
        observer,
        navigate: () => navigate(),
        tick(time) {
            const callbacks = [...frames.values()];
            frames.clear();
            callbacks.forEach((callback) => callback(time));
        },
    };
}

test("counts visible statistics to their targets once", () => {
    const page = setup();
    page.observer.callback(page.counters.map((target) => ({ target, isIntersecting: false })));
    assert.equal(page.frames.size, 0);

    page.observer.callback(page.counters.map((target) => ({ target, isIntersecting: true })));
    page.tick(750);
    assert.deepEqual(page.counters.map((counter) => counter.textContent), ["75 +", "2 +", "5 +", "25 +"]);
    page.tick(1500);
    assert.deepEqual(page.counters.map((counter) => counter.textContent), ["150 +", "4 +", "10 +", "50 +"]);
    assert.equal(page.frames.size, 0);
    assert.equal(page.observer.observed.size, 0);
});

test("respects reduced motion and cleans up on navigation", () => {
    const reduced = setup(true);
    reduced.observer.callback([{ target: reduced.counters[0], isIntersecting: true }]);
    assert.equal(reduced.counters[0].textContent, "150 +");
    assert.equal(reduced.frames.size, 0);

    const page = setup();
    page.observer.callback([{ target: page.counters[0], isIntersecting: true }]);
    page.navigate();
    assert.equal(page.frames.size, 0);
    assert.equal(page.observer.observed.size, 0);
});
