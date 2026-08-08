/**
 * ============================================================
 * NAKA HOME DEKOR
 * Main JavaScript
 * ------------------------------------------------------------
 * Author  : Ahmad Sulistiyo
 * Version : 1.0.0
 * ============================================================
 */

'use strict';

/* ============================================================
 * Import Modules
 * ============================================================
 */

// Jika menggunakan Vite / ES Module
 import { initNavbar } from './navbar.js';
 import { initCounter } from './counter.js';
import { initPortfolio } from './portfolio.js';
// import { initTestimonial } from './testimonial.js';
// import { initFAQ } from './faq.js';
// import { initScroll } from './scroll.js';
 import { initMarquee } from './marquee.js';

/* ============================================================
 * Website Object
 * ============================================================
 */

const NAKA = {

    initialized: false,

    init() {

        if (this.initialized) return;

        console.log("======================================");
        console.log(" NAKA HOME DEKOR");
        console.log(" Website Initialized");
        console.log("======================================");

        this.initializeModules();

        this.registerEvents();

        this.initialized = true;
    },

    /* ==========================================
       Initialize All Modules
    ========================================== */

    initializeModules() {

        console.log("Initializing modules...");

        if (typeof initNavbar === "function")
            initNavbar();

        if (typeof initCounter === "function")
            initCounter();

        if (typeof initPortfolio === "function")
            initPortfolio();

        if (typeof initTestimonial === "function")
            initTestimonial();

        if (typeof initFAQ === "function")
            initFAQ();

        if (typeof initScroll === "function")
            initScroll();

        if (typeof initMarquee === "function")
            initMarquee();

    },

    /* ==========================================
       Register Global Events
    ========================================== */

    registerEvents() {

        window.addEventListener("resize", () => {

            console.log("Resize :", window.innerWidth);

        });

        window.addEventListener("load", () => {

            document.body.classList.add("loaded");

        });

    }

};

/* ============================================================
 * DOM Ready
 * ============================================================
 */

document.addEventListener("DOMContentLoaded", () => {

    NAKA.init();

});

/* ============================================================
 * Window Load
 * ============================================================
 */

window.addEventListener("load", () => {

    console.log("All assets loaded.");

});

/* ============================================================
 * Export (Optional)
 * ============================================================
 */

window.NAKA = NAKA;