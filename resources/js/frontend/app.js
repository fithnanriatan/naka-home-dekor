/**
 * ============================================================
 * NAKA HOME DEKOR
 * Frontend Application
 * ============================================================
 *
 * File       : app.js
 * Version    : 2.0.0
 * Description:
 * Main application bootstrap.
 *
 * Architecture:
 * Config
 * → Utils
 * → Core
 * → Data
 * → Render
 * → Modules
 *
 * ============================================================
 */

/* ============================================================
 * CORE
 * ============================================================
 */

import { init } from './core/init.js';

/* ============================================================
 * components
 * ============================================================
 */
import './sections/trusted.js';
/* ============================================================
 * MODULES
 * ============================================================
 */

import { initNavbar } from './modules/navbar.js';
import { initHero } from './modules/hero.js';
import { initScroll } from './modules/scroll.js';
import { initCounter } from './modules/counter.js';
import { initPortfolio } from './modules/portfolio.js';
import { initPortfolioPopup } from './modules/portfolio-popup.js';
import { initGallery } from './modules/gallery.js';
import { initFaq } from './modules/faq.js';
import { initTestimonial } from './modules/testimonial.js';
import { initContact } from './modules/contact.js';
import { initAnimations } from './modules/animations.js';

/* ============================================================
 * CORE INITIALIZATION
 * ============================================================
 */

function initializeCore() {

    init();

}

/* ============================================================
 * MODULE INITIALIZATION
 * ============================================================
 */

function initializeModules() {

    initNavbar();

    initHero();

    initScroll();

    initCounter();

    initPortfolio();

    initPortfolioPopup();

    initGallery();

    initFaq();

    initTestimonial();

    initContact();

}

/* ============================================================
 * ANIMATION INITIALIZATION
 * ============================================================
 */

function initializeAnimations() {

    initAnimations();

}

/* ============================================================
 * START APPLICATION
 * ============================================================
 */

export function startApplication() {

    initializeCore();

    initializeModules();

    initializeAnimations();

}

/* ============================================================
 * AUTO START
 * ============================================================
 */

import { onReady } from './utils/dom.js';

onReady(() => {

    console.log("START APPLICATION");

    try {
        initializeCore();
    } catch (e) {
        console.error("Core init error:", e);
    }

    try {
        initializeAnimations();
    } catch (e) {
        console.error("Animations init error:", e);
    }

    const safeInit = (fn, name) => {
        try {
            fn();
            console.log(`${name} OK`);
        } catch (err) {
            console.warn(`${name} skipped/error:`, err);
        }
    };

    safeInit(initNavbar, 'Navbar');
    safeInit(initHero, 'Hero');
    safeInit(initScroll, 'Scroll');
    safeInit(initCounter, 'Counter');
    safeInit(initPortfolio, 'Portfolio');
    safeInit(initPortfolioPopup, 'Popup');
    safeInit(initGallery, 'Gallery');
    safeInit(initFaq, 'FAQ');
    safeInit(initTestimonial, 'Testimonial');
    safeInit(initContact, 'Contact');

});