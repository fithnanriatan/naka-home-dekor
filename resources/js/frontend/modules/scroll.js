/**
 * ============================================================
 * NAKA HOME DEKOR
 * Scroll Module
 * ============================================================
 *
 * File       : scroll.js
 * Version    : 2.0.0
 * Description:
 * Handles scroll interactions throughout
 * the landing page.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';

import { $, $$ } from '../utils/dom.js';

import {

    scrollToTop,

    scrollToElement

} from '../core/scroll-manager.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

const backToTopButton = $(SELECTORS.backToTop);

const navLinks = $$(SELECTORS.navLinks);

/* ============================================================
 * BACK TO TOP
 * ============================================================
 */

function handleBackToTop() {

    if (!backToTopButton) return;

    backToTopButton.addEventListener('click', (event) => {

        event.preventDefault();

        scrollToTop();

    });

    const toggleVisibility = () => {
        backToTopButton.classList.toggle('active', window.scrollY > 500);
    };

    window.addEventListener('scroll', toggleVisibility, { passive: true });
    toggleVisibility();

}

/* ============================================================
 * SMOOTH SCROLL NAVIGATION
 * ============================================================
 */

function handleNavigationScroll() {

    navLinks.forEach(link => {

        link.addEventListener('click', (event) => {

            const href = link.getAttribute('href');

            if (!href) return;

            const hashIndex = href.indexOf('#');

            if (hashIndex === -1) return;

            const targetHash = href.substring(hashIndex);

            if (!targetHash || targetHash === '#') return;

            const section = document.querySelector(targetHash);

            if (!section) return;

            event.preventDefault();

            scrollToElement(section);

            if (window.history && window.history.pushState) {

                window.history.pushState(null, null, targetHash);

            }

        });

    });

}

/* ============================================================
 * EVENTS
 * ============================================================
 */

function bindEvents() {

    handleBackToTop();

    handleNavigationScroll();

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initScroll() {

    bindEvents();

}
