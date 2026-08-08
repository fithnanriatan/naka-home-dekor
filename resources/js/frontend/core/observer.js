/**
 * ============================================================
 * NAKA HOME DEKOR
 * Observer Manager
 * ============================================================
 *
 * File       : observer.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Centralized IntersectionObserver manager used
 * throughout the frontend application.
 *
 * ============================================================
 */

/* ============================================================
 * DEFAULT OBSERVER OPTIONS
 * ============================================================ */

const DEFAULT_OPTIONS = Object.freeze({

    root: null,

    rootMargin: '0px',

    threshold: 0.15

});

/* ============================================================
 * CREATE OBSERVER
 * ============================================================ */

export function createObserver(callback, options = {}) {

    return new IntersectionObserver(

        callback,

        {

            ...DEFAULT_OPTIONS,

            ...options

        }

    );

}

/* ============================================================
 * OBSERVE ELEMENT
 * ============================================================ */

export function observeElement(observer, element) {

    if (!observer || !element) return;

    observer.observe(element);

}

/* ============================================================
 * OBSERVE MULTIPLE ELEMENTS
 * ============================================================ */

export function observeElements(observer, elements = []) {

    elements.forEach(element => {

        observer.observe(element);

    });

}

/* ============================================================
 * UNOBSERVE ELEMENT
 * ============================================================ */

export function unobserveElement(observer, element) {

    if (!observer || !element) return;

    observer.unobserve(element);

}

/* ============================================================
 * DISCONNECT OBSERVER
 * ============================================================ */

export function disconnectObserver(observer) {

    if (!observer) return;

    observer.disconnect();

}