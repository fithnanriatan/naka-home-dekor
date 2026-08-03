/**
 * ============================================================
 * NAKA HOME DEKOR
 * Portfolio Popup Module
 * ============================================================
 *
 * File       : portfolio-popup.js
 * Version    : 2.1.0
 * Description:
 * Handles portfolio detail popup interactions. Portfolio data
 * is supplied by modules/portfolio.js via setPortfolioData()
 * after it is fetched from the backend.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';
import { $ } from '../utils/dom.js';
import { lockScroll, unlockScroll } from '../core/scroll-manager.js';

let popup;
let popupContent;
let closeButton;
let portfolioData = [];

export function setPortfolioData(data = []) {
    portfolioData = data;
}

function cacheElements() {
    popup = $(SELECTORS.portfolioModal);
    popupContent = popup?.querySelector('.modal__body') || $(SELECTORS.modalContent);
    closeButton = $(SELECTORS.modalClose);
}

function renderPopup(project) {
    if (!popupContent) return;

    const categoryText = (project.category || 'INTERIOR').toUpperCase();
    const clientText = project.client || 'Privat / NAKA';
    const locationText = project.location || 'Jabodetabek';
    const completedText = project.completed || 'Selesai';
    const descText = project.description || 'Project interior yang dirancang khusus dengan estetika premium, presisi tinggi, dan material terpilih.';

    const waMsg = encodeURIComponent(`Halo NAKA Home Dekor, saya tertarik dengan portofolio "${project.title}" dan ingin konsultasi project serupa.`);
    const waUrl = `https://wa.me/6281234567890?text=${waMsg}`;

    popupContent.innerHTML = `
        <div class="portfolio-popup-body">
            <div class="portfolio-popup-image-wrapper">
                <img
                    class="portfolio-popup-image"
                    src="${project.heroImage ?? ''}"
                    alt="${project.title}"
                >
                <span class="portfolio-popup-badge">${categoryText}</span>
            </div>
            <div class="portfolio-popup-info">
                <h2 class="portfolio-popup-title">${project.title}</h2>
                
                <div class="portfolio-popup-grid">
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">KLIEN</span>
                        <strong class="grid-val">${clientText}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">LOKASI</span>
                        <strong class="grid-val">${locationText}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">SELESAI</span>
                        <strong class="grid-val">${completedText}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">KATEGORI</span>
                        <strong class="grid-val">${categoryText}</strong>
                    </div>
                </div>

                <p class="portfolio-popup-desc">${descText}</p>

                <div class="portfolio-popup-actions">
                    <a href="${waUrl}" target="_blank" class="btn btn-gold portfolio-popup-cta d-inline-flex align-items-center justify-content-center gap-2">
                        <span>Mulai Project Serupa</span>
                        <i class="bi bi-arrow-right fs-5"></i>
                    </a>
                </div>
            </div>
        </div>
    `;
}

export function openPortfolioPopup(id) {
    const project = portfolioData.find(item => item.id === id);
    if (!project || !popup) return;

    renderPopup(project);
    popup.classList.add('modal--show');
    lockScroll();
}

export function closePortfolioPopup() {
    if (!popup) return;

    popup.classList.remove('modal--show');
    unlockScroll();
}

function bindEvents() {
    closeButton?.addEventListener('click', closePortfolioPopup);

    popup?.addEventListener('click', (event) => {
        if (event.target === popup) {
            closePortfolioPopup();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && popup?.classList.contains('modal--show')) {
            closePortfolioPopup();
        }
    });
}

export function initPortfolioPopup() {
    cacheElements();
    bindEvents();
}
