/**
 * ============================================================
 * NAKA HOME DEKOR
 * Portfolio Module
 * ============================================================
 *
 * File       : portfolio.js
 * Version    : 3.0.0
 * Description:
 * Grid & filter portofolio sudah dirender langsung dari
 * database lewat Blade (server-side), jadi modul ini TIDAK
 * lagi fetch ke /api/portfolio. Tugasnya hanya:
 * 1. Filter kartu yang sudah ada di DOM berdasarkan kategori.
 * 2. Kumpulkan data kartu untuk ditampilkan di popup detail.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';

import { $, $$ } from '../utils/dom.js';

import { setPortfolioData, openPortfolioPopup } from './portfolio-popup.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

let portfolioContainer;

let filterContainer;

/* ============================================================
 * STATE
 * ============================================================
 */

let currentFilter = 'all';

/* ============================================================
 * CACHE ELEMENTS
 * ============================================================
 */

function cacheElements() {

    portfolioContainer = $(SELECTORS.portfolioGrid);

    filterContainer = $(SELECTORS.portfolioFilter);

}

/* ============================================================
 * KUMPULKAN DATA DARI KARTU YANG SUDAH DI-RENDER SERVER
 * ============================================================
 */

function collectPortfolioData() {

    if (!portfolioContainer) return [];

    return $$(SELECTORS.portfolioCard, portfolioContainer).map((card) => ({

        id: Number(card.dataset.id),

        category: card.dataset.category ?? '',

        client: card.dataset.client || 'Klien Internal NAKA',

        location: card.dataset.location || 'Jabodetabek',

        completed: card.dataset.completed || 'Project Selesai',

        title: card.querySelector('.portfolio-card__title')?.textContent.trim() ?? '',

        description: card.querySelector('.portfolio-card__description')?.textContent.trim() ?? '',

        heroImage: card.querySelector('.portfolio-card__image img')?.getAttribute('src') ?? ''

    }));

}

/* ============================================================
 * TERAPKAN FILTER (SHOW/HIDE KARTU YANG SUDAH ADA)
 * ============================================================
 */

function applyFilter() {

    if (!portfolioContainer) return;

    const cards = $$(SELECTORS.portfolioCard, portfolioContainer);

    cards.forEach((card) => {

        const match = currentFilter === 'all'
            ? card.dataset.featured === 'true'
            : card.dataset.category === currentFilter;

        card.hidden = !match;

    });

}

/* ============================================================
 * EVENTS
 * ============================================================
 */

function bindEvents() {

    if (portfolioContainer) {

        portfolioContainer.addEventListener('click', (event) => {

            const card = event.target.closest(SELECTORS.portfolioCard);

            if (!card) return;

            openPortfolioPopup(Number(card.dataset.id));

        });

    }

    if (filterContainer) {

        filterContainer.addEventListener('click', (event) => {

            const button = event.target.closest(SELECTORS.portfolioButton);

            if (!button) return;

            currentFilter = button.dataset.filter;

            $$(SELECTORS.portfolioButton, filterContainer).forEach((btn) => {

                btn.classList.toggle('is-active', btn === button);

            });

            applyFilter();

        });

    }

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initPortfolio() {

    cacheElements();

    setPortfolioData(collectPortfolioData());

    bindEvents();

    applyFilter();

}
