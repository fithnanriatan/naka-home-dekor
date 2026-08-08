/**
 * ============================================================
 * NAKA HOME DEKOR
 * Frontend Configuration Constants
 * ============================================================
 *
 * File       : constants.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Global configuration values used throughout the frontend.
 * This file serves as the Single Source of Truth (SSOT)
 * for application-wide constants.
 *
 * ============================================================
 */

/* ============================================================
 * APPLICATION
 * ============================================================ */

export const APP = Object.freeze({
    NAME: 'NAKA HOME DEKOR',
    VERSION: '2.0.0',
    AUTHOR: 'NAKA Home Dekor',
    ENVIRONMENT: 'development'
});

/* ============================================================
 * ANIMATION
 * ============================================================ */

export const ANIMATION = Object.freeze({

    DURATION: 800,

    DELAY: 100,

    STAGGER: 120,

    OFFSET: 120,

    EASING: 'ease'

});

/* ============================================================
 * SCROLL
 * ============================================================ */

export const SCROLL = Object.freeze({

    HEADER_OFFSET: 100,

    SCROLL_DURATION: 1000,

    BACK_TO_TOP_SHOW: 600

});

/* ============================================================
 * PORTFOLIO
 * ============================================================ */

export const PORTFOLIO = Object.freeze({

    DEFAULT_CATEGORY: 'all',

    ITEMS_PER_PAGE: 6,

    GALLERY_PREVIEW: 8

});

/* ============================================================
 * SLIDER
 * ============================================================ */

export const SLIDER = Object.freeze({

    AUTOPLAY_DELAY: 5000,

    SPEED: 800,

    LOOP: true

});

/* ============================================================
 * COUNTER
 * ============================================================ */

export const COUNTER = Object.freeze({

    START: 0,

    DECIMAL_PLACES: 0,

    DURATION: 2.5

});

/* ============================================================
 * MODAL
 * ============================================================ */

export const MODAL = Object.freeze({

    CLOSE_ON_ESCAPE: true,

    CLOSE_ON_BACKDROP: true,

    LOCK_SCROLL: true

});

/* ============================================================
 * BREAKPOINT FALLBACK
 * (Main breakpoints are defined in breakpoints.js)
 * ============================================================ */

export const DEVICE = Object.freeze({

    MOBILE: 576,

    TABLET: 768,

    LAPTOP: 1024,

    DESKTOP: 1280,

    WIDE: 1440

});

/* ============================================================
 * API PLACEHOLDER
 * (Prepared for Laravel Integration)
 * ============================================================ */

export const API = Object.freeze({

    PORTFOLIO: '/api/portfolio',

    SERVICES: '/api/services',

    TESTIMONIALS: '/api/testimonials',

    FAQS: '/api/faqs',

    STATISTICS: '/api/statistics'

});