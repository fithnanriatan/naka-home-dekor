/**
 * ============================================================
 * NAKA HOME DEKOR
 * Scroll Manager
 * ============================================================
 *
 * File       : scroll-manager.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Centralized scroll management utilities.
 * Handles scroll position, smooth scrolling,
 * body scroll lock and helper methods.
 *
 * ============================================================
 */

let scrollPosition = 0;

/* ============================================================
 * GET CURRENT SCROLL POSITION
 * ============================================================ */

export function getScrollPosition() {

    return window.scrollY || window.pageYOffset;

}

/* ============================================================
 * SCROLL TO TOP
 * ============================================================ */

export function scrollToTop(behavior = 'smooth') {

    window.scrollTo({

        top: 0,

        behavior

    });

}

/* ============================================================
 * SCROLL TO ELEMENT
 * ============================================================ */

export function scrollToElement(element, behavior = 'smooth') {

    if (!element) return;

    element.scrollIntoView({

        behavior,

        block: 'start'

    });

}

/* ============================================================
 * LOCK BODY SCROLL
 * ============================================================ */

export function lockScroll() {

    scrollPosition = window.scrollY;

    document.body.style.position = 'fixed';

    document.body.style.top = `-${scrollPosition}px`;

    document.body.style.left = '0';

    document.body.style.right = '0';

    document.body.style.width = '100%';

}

/* ============================================================
 * UNLOCK BODY SCROLL
 * ============================================================ */

export function unlockScroll() {

    document.body.style.position = '';

    document.body.style.top = '';

    document.body.style.left = '';

    document.body.style.right = '';

    document.body.style.width = '';

    window.scrollTo(0, scrollPosition);

}

/* ============================================================
 * WINDOW SCROLL LISTENER
 * ============================================================ */

export function onScroll(callback) {

    window.addEventListener('scroll', callback);

}