import { SELECTORS } from '../config/selectors.js';
import { $ } from '../utils/dom.js';

let header;
let navToggle;
let navMenu;
let navOverlay;

const SCROLL_GLASS = 30;
const SCROLL_SOLID = 120;
let ticking = false;

export function updateStickyHeader() {
    if (!header) return;
    const scroll = window.scrollY;

    if (scroll < SCROLL_GLASS) {
        header.classList.remove('is-scrolled', 'is-solid');
        return;
    }

    if (scroll >= SCROLL_GLASS && scroll < SCROLL_SOLID) {
        header.classList.add('is-scrolled');
        header.classList.remove('is-solid');
        return;
    }

    header.classList.add('is-scrolled', 'is-solid');
}

function handleScroll() {
    if (ticking) return;
    requestAnimationFrame(() => {
        updateStickyHeader();
        ticking = false;
    });
    ticking = true;
}

function setMenuState(isOpen) {
    if (!header || !navMenu) return;
    header.classList.toggle('is-open', isOpen);
    navMenu.classList.toggle('is-open', isOpen);
    navToggle?.setAttribute('aria-expanded', String(isOpen));
    document.body.style.overflow = isOpen ? 'hidden' : '';
}

function toggleMenu() {
    if (!header) return;
    const nextState = !header.classList.contains('is-open');
    setMenuState(nextState);
}

export function closeMenu() {
    setMenuState(false);
}

function handleResize() {
    if (window.innerWidth > 992) {
        closeMenu();
    }
}

export function initNavbar() {
    header = $(SELECTORS.header);
    navToggle = $(SELECTORS.navToggle);
    navMenu = $(SELECTORS.navMenu);
    navOverlay = header?.querySelector('.header__overlay');

    if (!header) return;

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleResize);
    navToggle?.addEventListener('click', toggleMenu);
    navOverlay?.addEventListener('click', closeMenu);

    document.querySelectorAll('.header__link, .header__drawer a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && header.classList.contains('is-open')) {
            closeMenu();
        }
    });

    updateStickyHeader();
}
