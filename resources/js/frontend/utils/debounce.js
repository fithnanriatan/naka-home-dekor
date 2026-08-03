/**
 * ============================================================
 * NAKA HOME DEKOR
 * Debounce Utility
 * ============================================================
 *
 * File       : debounce.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Limits how often a function can execute by waiting
 * until the user stops triggering an event.
 *
 * ============================================================
 */

/**
 * Debounce Function
 *
 * @param {Function} callback
 * @param {number} delay
 * @returns {Function}
 */

export function debounce(callback, delay = 250) {

    let timeoutId;

    return (...args) => {

        clearTimeout(timeoutId);

        timeoutId = setTimeout(() => {

            callback(...args);

        }, delay);

    };

}