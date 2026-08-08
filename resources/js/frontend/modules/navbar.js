/**
 * ============================================================================
 * NAKA HOME DEKOR
 * ----------------------------------------------------------------------------
 * File        : navbar.js
 * Folder      : assets/js/components
 * Version     : 3.0.0
 * Description : Premium Navbar Controller
 * ============================================================================
 */

import { SELECTORS } from '../config/selectors.js';
import { $ } from '../utils/dom.js';

/* ============================================================================
 * ELEMENTS
 * ============================================================================
 */

const header = $(SELECTORS.header);

const navToggle = $(SELECTORS.navToggle);

const navMenu = $(SELECTORS.navMenu);

const navLinks = document.querySelectorAll(SELECTORS.navLinks);

/* ============================================================================
 * SCROLL CONFIGURATION
 * ============================================================================
 */

const SCROLL_GLASS = 30;

const SCROLL_SOLID = 120;

let ticking = false;

/* ============================================================================
 * HEADER STATE
 * ============================================================================
 */

function updateStickyHeader() {

    if (!header) return;

    const scroll = window.scrollY;

    /* --------------------------------------------------------
     * DEFAULT
     * ------------------------------------------------------ */

    if (scroll < SCROLL_GLASS) {

        header.classList.remove(

            'is-scrolled',

            'is-solid'

        );

        return;

    }

    /* --------------------------------------------------------
     * GLASS
     * ------------------------------------------------------ */

    if (

        scroll >= SCROLL_GLASS &&

        scroll < SCROLL_SOLID

    ) {

        header.classList.add(

            'is-scrolled'

        );

        header.classList.remove(

            'is-solid'

        );

        return;

    }

    /* --------------------------------------------------------
     * SOLID
     * ------------------------------------------------------ */

    header.classList.add(

        'is-scrolled',

        'is-solid'

    );

}

/* ============================================================================
 * REQUEST ANIMATION FRAME
 * ============================================================================
 */

function handleScroll() {

    if (ticking) return;

    requestAnimationFrame(() => {

        updateStickyHeader();

        ticking = false;

    });

    ticking = true;

}

/* ============================================================================
 * MOBILE MENU
 * ============================================================================
 */

function toggleMenu() {

    if (!header || !navMenu) return;

    const isOpen = header.classList.toggle(

        'is-open'

    );

    navMenu.classList.toggle(

        'is-open',

        isOpen

    );

}

/* ============================================================================
 * CLOSE MENU
 * ============================================================================
 */

function closeMenu() {

    if (!header || !navMenu) return;

    header.classList.remove(

        'is-open'

    );

    navMenu.classList.remove(

        'is-open'

    );

}

/* ============================================================================
 * RESIZE
 * ============================================================================
 */

function handleResize() {

    if (window.innerWidth > 992) {

        closeMenu();

    }

}

/* ============================================================================
 * LINK CLICK
 * ============================================================================
 */

function bindNavigationLinks() {

    navLinks.forEach(link => {

        link.addEventListener(

            'click',

            closeMenu

        );

    });

}

/* ============================================================================
 * EVENTS
 * ============================================================================
 */

function bindEvents() {

    window.addEventListener(

        'scroll',

        handleScroll,

        { passive: true }

    );

    window.addEventListener(

        'resize',

        handleResize

    );

    navToggle?.addEventListener(

        'click',

        toggleMenu

    );

    bindNavigationLinks();

}

/* ============================================================================
 * INITIALIZE
 * ============================================================================
 */

export function initNavbar() {

    bindEvents();

    updateStickyHeader();

}

/* ============================================================================
 * PUBLIC API
 * ============================================================================
 */

export {

    closeMenu,

    updateStickyHeader

};