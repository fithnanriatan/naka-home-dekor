/**
 * ============================================================
 * NAKA HOME DEKOR
 * Gallery Module
 * ============================================================
 *
 * File       : gallery.js
 * Version    : 2.0.0
 * Description:
 * Handles portfolio gallery interactions
 * using GLightbox.
 *
 * ============================================================
 */

let galleryInstance = null;

function initializeGallery() {

    if (typeof window.GLightbox === 'undefined') return;

    if (galleryInstance) {

        galleryInstance.destroy();

    }

    galleryInstance = window.GLightbox({

        selector: '.portfolio-gallery-item, .glightbox',

        touchNavigation: true,

        keyboardNavigation: true,

        loop: true,

        autoplayVideos: true,

        openEffect: 'zoom',

        closeEffect: 'fade'

    });

}

/* ============================================================
 * REFRESH GALLERY
 * ============================================================
 */

export function refreshGallery() {

    initializeGallery();

}

/* ============================================================
 * DESTROY GALLERY
 * ============================================================
 */

export function destroyGallery() {

    if (!galleryInstance) return;

    galleryInstance.destroy();

    galleryInstance = null;

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initGallery() {

    initializeGallery();

}