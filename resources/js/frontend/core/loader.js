/**
 * ============================================================
 * NAKA HOME DEKOR
 * Loader Manager
 * ============================================================
 *
 * File       : loader.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Handles application loading state,
 * loading screen, page ready state,
 * and scroll locking.
 *
 * ============================================================
 */

let isLoading = false;

/* ============================================================
 * SHOW LOADER
 * ============================================================ */

export function showLoader() {

    isLoading = true;

    document.body.classList.add('is-loading');

}

/* ============================================================
 * HIDE LOADER
 * ============================================================ */

export function hideLoader() {

    isLoading = false;

    document.body.classList.remove('is-loading');

}

/* ============================================================
 * TOGGLE LOADER
 * ============================================================ */

export function toggleLoader(state = true) {

    state ? showLoader() : hideLoader();

}

/* ============================================================
 * CHECK LOADING STATE
 * ============================================================ */

export function loadingState() {

    return isLoading;

}

/* ============================================================
 * PAGE READY
 * ============================================================ */

export function onPageReady(callback) {

    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', callback);

        return;
    }

    callback();

}

/* ============================================================
 * WINDOW LOADED
 * ============================================================ */

export function onWindowLoaded(callback) {

    window.addEventListener('load', callback);

}