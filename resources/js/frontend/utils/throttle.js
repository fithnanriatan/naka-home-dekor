/**
 * ============================================================
 * NAKA HOME DEKOR
 * Throttle Utility
 * ============================================================
 *
 * File       : throttle.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Limits how often a function can execute
 * during continuous events.
 *
 * ============================================================
 */

/**
 * Throttle Function
 *
 * @param {Function} callback
 * @param {number} delay
 * @returns {Function}
 */

export function throttle(callback, delay = 100) {

    let waiting = false;

    return (...args) => {

        if (waiting) return;

        callback(...args);

        waiting = true;

        setTimeout(() => {

            waiting = false;

        }, delay);

    };

}