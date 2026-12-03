import { SELECTORS } from '../config/selectors.js';
import { $, $$ } from '../utils/dom.js';
import { setPortfolioData, openPortfolioPopup } from './portfolio-popup.js';

let portfolioContainer;
let filterContainer;
let currentFilter = 'all';

function cacheElements() {
    portfolioContainer = $(SELECTORS.portfolioGrid);
    filterContainer = $(SELECTORS.portfolioFilter);
}

function parseGallery(raw, fallbackUrl) {
    try {
        const parsed = JSON.parse(raw || '[]');
        if (Array.isArray(parsed) && parsed.length > 0) {
            return parsed;
        }
    } catch (_) {
        // fallback below
    }
    return fallbackUrl ? [{ url: fallbackUrl, type: null }] : [];
}

function collectPortfolioData() {
    if (!portfolioContainer) return [];

    return $$(SELECTORS.portfolioCard, portfolioContainer).map((card) => {
        const heroImage = card.querySelector('.portfolio-card__image img')?.getAttribute('src') ?? '';
        return {
            id: Number(card.dataset.id),
            category: card.dataset.category ?? '',
            featured: card.dataset.featured === 'true',
            client: card.dataset.client || 'Privat / NAKA',
            location: card.dataset.location || 'Jabodetabek',
            completed: card.dataset.completed || 'Project Selesai',
            title: card.querySelector('.portfolio-card__title')?.textContent.trim() ?? '',
            description: card.querySelector('.portfolio-card__description')?.textContent.trim() ?? '',
            heroImage,
            gallery: parseGallery(card.dataset.gallery, heroImage),
        };
    });
}

function applyFilter() {
    if (!portfolioContainer) return;

    const cards = $$(SELECTORS.portfolioCard, portfolioContainer);
    portfolioContainer.classList.toggle('is-filtered', currentFilter !== 'all');

    cards.forEach((card) => {
        let match = true;
        if (currentFilter === '__featured__') {
            match = card.dataset.featured === 'true';
        } else if (currentFilter !== 'all') {
            match = card.dataset.category === currentFilter;
        }
        card.hidden = !match;
    });
}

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

export function initPortfolio() {
    cacheElements();
    setPortfolioData(collectPortfolioData());
    bindEvents();
    applyFilter();
}
