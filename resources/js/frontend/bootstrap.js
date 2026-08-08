/**
 * ============================================================
 * NAKA HOME DEKOR
 * Bootstrap
 * ============================================================
 *
 * File       : bootstrap.js
 * Version    : 2.0.0
 * Description:
 * Initializes the entire frontend application.
 *
 * ============================================================
 */

/* ============================================================
 * CORE
 * ============================================================
 */

import { init } from './core/init.js';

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
 * INITIALIZE CORE
 * ============================================================
 */

function initializeCore() {

    init();

}

/* ============================================================
 * INITIALIZE MODULES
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
 * INITIALIZE ANIMATIONS
 * ============================================================
 */

function initializeAnimations() {

    initAnimations();

}

/* ============================================================
 * BOOTSTRAP APPLICATION
 * ============================================================
 */

export function bootstrapApplication() {

    initializeCore();

    initializeModules();

    initializeAnimations();

}