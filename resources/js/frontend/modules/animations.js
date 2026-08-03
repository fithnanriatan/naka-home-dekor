/**
 * ============================================================
 * NAKA HOME DEKOR
 * Animation Module
 * ============================================================
 *
 * File       : animations.js
 * Version    : 2.0.0
 * Description:
 * Initializes animation libraries used
 * throughout the landing page.
 *
 * ============================================================
 */

/* ============================================================
 * REGISTER GSAP PLUGIN
 * ============================================================
 */

function registerPlugins() {

    if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {

        window.gsap.registerPlugin(window.ScrollTrigger);

    }

}

/* ============================================================
 * INITIALIZE AOS
 * ============================================================
 */

function initializeAOS() {
    let aosLib = window.AOS || (typeof AOS !== 'undefined' ? AOS : null);
    if (aosLib && aosLib.default) {
        aosLib = aosLib.default;
    }

    if (aosLib && typeof aosLib.init === 'function') {
        try {
            aosLib.init({
                duration: 800,
                easing: 'ease-out',
                once: true,
                offset: 30
            });
            aosLib.refresh();
        } catch (e) {
            console.warn("AOS init failed:", e);
        }
    }

    const ensureVisibility = () => {
        document.querySelectorAll('[data-aos]').forEach(el => {
            if (!el.classList.contains('aos-animate')) {
                el.classList.add('aos-animate');
            }
        });
    };

    setTimeout(ensureVisibility, 300);

    if (typeof window !== 'undefined') {
        window.addEventListener('load', () => {
            if (aosLib && typeof aosLib.refresh === 'function') {
                aosLib.refresh();
            }
            setTimeout(ensureVisibility, 500);
        });
    }
}

/* ============================================================
 * INITIALIZE GSAP
 * ============================================================
 */

function initializeGSAP() {

    if (typeof window.ScrollTrigger !== 'undefined') {

        window.ScrollTrigger.refresh();

    }

}

/* ============================================================
 * REFRESH ANIMATIONS
 * ============================================================
 */

export function refreshAnimations() {

    const aosLib = window.AOS || (typeof AOS !== 'undefined' ? AOS : null);

    if (aosLib && typeof aosLib.refresh === 'function') {

        aosLib.refresh();

    }

    if (typeof window.ScrollTrigger !== 'undefined') {

        window.ScrollTrigger.refresh();

    }

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initAnimations() {

    registerPlugins();

    initializeAOS();

    initializeGSAP();

}