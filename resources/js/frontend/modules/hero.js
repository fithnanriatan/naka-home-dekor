/**
 * ============================================================
 * NAKA HOME DEKOR
 * Hero Module
 * ============================================================
 *
 * File       : hero.js
 * Version    : 2.0.0
 * Description:
 * Handles Hero section interactions.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';

import { $, $$ } from '../utils/dom.js';

import {

    scrollToElement

} from '../core/scroll-manager.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

let heroButtons = [];

let scrollIndicator;

/* ============================================================
 * CACHE ELEMENTS
 * ============================================================
 */

function cacheElements() {

    heroButtons = $$(SELECTORS.heroButton);

    scrollIndicator = $(SELECTORS.scrollIndicator);

}

/* ============================================================
 * HERO CTA
 * ============================================================
 */

function handleHeroButtons() {

    heroButtons.forEach(button => {

        button.addEventListener('click', (event) => {

            const target = button.dataset.target || button.getAttribute('href');

            if (!target || !target.startsWith('#')) return;

            event.preventDefault();

            const section = document.querySelector(target);

            if (!section) return;

            scrollToElement(section);

        });

    });

}

/* ============================================================
 * SCROLL INDICATOR
 * ============================================================
 */

function handleScrollIndicator() {

    if (!scrollIndicator) return;

    scrollIndicator.addEventListener('click', (event) => {

        const target = scrollIndicator.dataset.target || scrollIndicator.getAttribute('href');

        if (!target || !target.startsWith('#')) return;

        event.preventDefault();

        const nextSection = document.querySelector(target);

        if (!nextSection) return;

        scrollToElement(nextSection);

    });

}

/* ============================================================
 * EVENTS
 * ============================================================
 */

function bindEvents() {

    handleHeroButtons();

    handleScrollIndicator();

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initHero() {

    cacheElements();

    bindEvents();

}