/**
 * ============================================================
 * NAKA HOME DEKOR
 * Responsive Breakpoints
 * ============================================================
 *
 * File       : breakpoints.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Centralized responsive breakpoints used across
 * all JavaScript modules.
 *
 * ============================================================
 */

/* ============================================================
 * BREAKPOINT VALUES (PX)
 * ============================================================ */

export const BREAKPOINTS = Object.freeze({

    MOBILE: 576,

    TABLET: 768,

    LAPTOP: 1024,

    DESKTOP: 1280,

    WIDE: 1440

});

/* ============================================================
 * MEDIA QUERY HELPERS
 * ============================================================ */

export const MEDIA_QUERY = Object.freeze({

    MOBILE: `(max-width: ${BREAKPOINTS.MOBILE}px)`,

    TABLET: `(max-width: ${BREAKPOINTS.TABLET}px)`,

    LAPTOP: `(max-width: ${BREAKPOINTS.LAPTOP}px)`,

    DESKTOP: `(max-width: ${BREAKPOINTS.DESKTOP}px)`,

    WIDE: `(min-width: ${BREAKPOINTS.WIDE}px)`

});

/* ============================================================
 * DEVICE CHECK
 * ============================================================ */

export const DEVICE = {

    isMobile() {
        return window.innerWidth <= BREAKPOINTS.MOBILE;
    },

    isTablet() {
        return window.innerWidth <= BREAKPOINTS.TABLET;
    },

    isLaptop() {
        return window.innerWidth <= BREAKPOINTS.LAPTOP;
    },

    isDesktop() {
        return window.innerWidth >= BREAKPOINTS.DESKTOP;
    },

    isWide() {
        return window.innerWidth >= BREAKPOINTS.WIDE;
    }

};

/* ============================================================
 * MATCH MEDIA
 * ============================================================ */

export const MATCH_MEDIA = {

    mobile: () => window.matchMedia(MEDIA_QUERY.MOBILE),

    tablet: () => window.matchMedia(MEDIA_QUERY.TABLET),

    laptop: () => window.matchMedia(MEDIA_QUERY.LAPTOP),

    desktop: () => window.matchMedia(MEDIA_QUERY.DESKTOP),

    wide: () => window.matchMedia(MEDIA_QUERY.WIDE)

};