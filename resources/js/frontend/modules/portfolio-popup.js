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

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function formatTypeBadge(type) {
    if (type === 'before') return 'BEFORE';
    if (type === 'after') return 'AFTER';
    return '';
}

function renderPopup(project) {
    if (!popupContent) return;

    const categoryText = (project.category || 'INTERIOR').toUpperCase();
    const clientText = project.client || 'Privat / NAKA';
    const locationText = project.location || 'Jabodetabek';
    const completedText = project.completed || 'Selesai';
    const descText = project.description || 'Project interior yang dirancang khusus dengan estetika premium, presisi tinggi, dan material terpilih.';
    const gallery = Array.isArray(project.gallery) && project.gallery.length > 0
        ? project.gallery
        : [{ url: project.heroImage ?? '', type: null }];

    const firstImg = gallery[0];
    const firstType = formatTypeBadge(firstImg?.type);

    const waMsg = encodeURIComponent(`Halo NAKA Home Dekor, saya tertarik dengan portofolio "${project.title}" dan ingin konsultasi project serupa.`);
    const waUrl = `https://wa.me/6281234567890?text=${waMsg}`;

    const thumbsHtml = gallery.length > 1
        ? `<div class="portfolio-popup-thumbs" role="tablist" aria-label="Galeri foto portofolio">
            ${gallery.map((img, idx) => {
                const tLabel = formatTypeBadge(img.type);
                return `
                    <button type="button" class="portfolio-popup-thumb ${idx === 0 ? 'is-active' : ''}" data-idx="${idx}" aria-label="Foto ${idx + 1}">
                        <img src="${escapeHtml(img.url)}" alt="${escapeHtml(project.title)} ${idx + 1}" loading="lazy">
                        ${tLabel ? `<span class="portfolio-popup-thumb-tag">${tLabel}</span>` : ''}
                    </button>
                `;
            }).join('')}
           </div>`
        : '';

    popupContent.innerHTML = `
        <div class="portfolio-popup-body">
            <div class="portfolio-popup-image-wrapper" id="popupStage">
                <img
                    class="portfolio-popup-image"
                    id="popupMainImage"
                    src="${escapeHtml(firstImg?.url ?? '')}"
                    alt="${escapeHtml(project.title)}"
                >
                <span class="portfolio-popup-badge">${escapeHtml(categoryText)}</span>
                <span class="portfolio-popup-type-badge ${firstType ? '' : 'd-none'}" id="popupTypeBadge">${firstType}</span>
            </div>
            ${thumbsHtml}
            <div class="portfolio-popup-info">
                <h2 class="portfolio-popup-title">${escapeHtml(project.title)}</h2>

                <div class="portfolio-popup-grid">
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">KLIEN</span>
                        <strong class="grid-val">${escapeHtml(clientText)}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">LOKASI</span>
                        <strong class="grid-val">${escapeHtml(locationText)}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">SELESAI</span>
                        <strong class="grid-val">${escapeHtml(completedText)}</strong>
                    </div>
                    <div class="portfolio-popup-grid-item">
                        <span class="grid-label">KATEGORI</span>
                        <strong class="grid-val">${escapeHtml(categoryText)}</strong>
                    </div>
                </div>

                <p class="portfolio-popup-desc">${escapeHtml(descText)}</p>

                <div class="portfolio-popup-actions">
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn btn-gold portfolio-popup-cta d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-whatsapp fs-5"></i>
                        <span>Mulai Project Serupa</span>
                    </a>
                </div>
            </div>
        </div>
    `;

    if (gallery.length > 1) {
        let activeIdx = 0;
        const mainImg = popupContent.querySelector('#popupMainImage');
        const typeBadge = popupContent.querySelector('#popupTypeBadge');
        const thumbBtns = [...popupContent.querySelectorAll('.portfolio-popup-thumb')];
        const stage = popupContent.querySelector('#popupStage');

        const selectPhoto = (idx) => {
            activeIdx = (idx + gallery.length) % gallery.length;
            const item = gallery[activeIdx];
            if (mainImg && item) {
                mainImg.src = item.url;
            }
            if (typeBadge) {
                const badgeText = formatTypeBadge(item?.type);
                typeBadge.textContent = badgeText;
                typeBadge.classList.toggle('d-none', !badgeText);
            }
            thumbBtns.forEach((btn, i) => btn.classList.toggle('is-active', i === activeIdx));
        };

        thumbBtns.forEach((btn) => {
            btn.addEventListener('click', () => selectPhoto(Number(btn.dataset.idx)));
        });

        let touchStartX = 0;
        stage?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0]?.screenX ?? 0;
        }, { passive: true });

        stage?.addEventListener('touchend', (e) => {
            const diff = (e.changedTouches[0]?.screenX ?? 0) - touchStartX;
            if (Math.abs(diff) > 40) {
                selectPhoto(diff < 0 ? activeIdx + 1 : activeIdx - 1);
            }
        }, { passive: true });
    }
}

export function openPortfolioPopup(id) {
    const project = portfolioData.find((item) => item.id === id);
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
