/**
 * ============================================================
 * NAKA HOME DEKOR
 * FAQ Module
 * ============================================================
 *
 * File       : faq.js
 * Version    : 2.0.0
 * Description:
 * Handles FAQ accordion interactions.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';

import { $$ } from '../utils/dom.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

let faqItems = [];

/* ============================================================
 * CACHE ELEMENTS
 * ============================================================
 */

function cacheElements() {

    faqItems = $$(SELECTORS.faqItem);

}

/* ============================================================
 * CLOSE ALL FAQ
 * ============================================================
 */

function closeAllFaq() {

    faqItems.forEach(item => {

        item.classList.remove('is-open');

        const button = item.querySelector(SELECTORS.faqQuestion);

        if (button) {

            button.setAttribute(

                'aria-expanded',

                'false'

            );

        }

    });

}

/* ============================================================
 * TOGGLE FAQ
 * ============================================================
 */

function toggleFaq(item) {

    const isOpen = item.classList.contains('is-open');

    closeAllFaq();

    if (!isOpen) {

        item.classList.add('is-open');

        const button = item.querySelector(

            SELECTORS.faqQuestion

        );

        if (button) {

            button.setAttribute(

                'aria-expanded',

                'true'

            );

        }

    }

}

/* ============================================================
 * EVENTS
 * ============================================================
 */

function bindEvents() {

    faqItems.forEach(item => {

        const button = item.querySelector(

            SELECTORS.faqQuestion

        );

        if (!button) return;

        button.addEventListener('click', () => {

            toggleFaq(item);

        });

    });

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initFaq() {

    cacheElements();

    if (!faqItems.length) return;

    bindEvents();

}