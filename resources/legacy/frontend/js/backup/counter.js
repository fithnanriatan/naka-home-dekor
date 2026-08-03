/**
 * ============================================================
 * NAKA HOME DEKOR
 * Counter Module
 * ============================================================
 *
 * File       : counter.js
 * Version    : 2.0.0
 * Description:
 * Handles animated statistics counter.
 *
 * ============================================================
 */

import { CountUp } from '../vendor/countup/countUp.min.js';

import { SELECTORS } from '../config/selectors.js';

import { $$ } from '../utils/dom.js';

import {

    createObserver,

    observeElements

} from '../core/observer.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

let counters = [];

/* ============================================================
 * CACHE ELEMENTS
 * ============================================================
 */

function cacheElements() {

    counters = $$(SELECTORS.counter);

}

/* ============================================================
 * START COUNTER
 * ============================================================
 */

function startCounter(element) {

    if (element.dataset.animated === 'true') return;

    const target = Number(element.dataset.target);

    const counter = new CountUp(

        element,

        target

    );

    if (!counter.error) {

        counter.start();

        element.dataset.animated = 'true';

    }

}

/* ============================================================
 * OBSERVER
 * ============================================================
 */

function createCounterObserver() {

    const observer = createObserver((entries) => {

        entries.forEach(entry => {

            if (!entry.isIntersecting) return;

            startCounter(entry.target);

        });

    });

    observeElements(observer, counters);

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initCounter() {

    cacheElements();

    if (!counters.length) return;

    createCounterObserver();

}