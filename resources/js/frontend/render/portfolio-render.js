/**
 * ============================================================
 * NAKA HOME DEKOR
 * Portfolio Renderer
 * ============================================================
 *
 * File       : portfolio-render.js
 * Version    : 2.1.0
 * Author     : NAKA Home Dekor
 * Description:
 * Responsible only for rendering portfolio
 * HTML components.
 *
 * ============================================================
 */

/* ============================================================
 * RENDER SINGLE PORTFOLIO CARD
 * ============================================================
 */

export function renderPortfolioCard(portfolio) {

    const category = portfolio.category ?? 'Umum';

    const description = portfolio.description ?? '';

    return `
        <article class="portfolio-card" data-id="${portfolio.id}" data-category="${category}">

            <div class="portfolio-card__image">

                <img
                    src="${portfolio.thumbnail ?? ''}"
                    alt="${portfolio.title}"
                    loading="lazy"
                >

            </div>

            <div class="portfolio-card__overlay">

                <span class="portfolio-card__category badge badge--soft badge--primary">

                    ${category}

                </span>

                <h3 class="portfolio-card__title">

                    ${portfolio.title}

                </h3>

                <p class="portfolio-card__description">

                    ${description}

                </p>

                <button type="button" class="portfolio-card__button" aria-label="Lihat detail ${portfolio.title}">
                    Lihat Detail
                </button>

            </div>

        </article>
    `;

}

/* ============================================================
 * RENDER PORTFOLIO GRID
 * ============================================================
 */

export function renderPortfolioGrid(portfolios = []) {

    return portfolios
        .map(renderPortfolioCard)
        .join('');

}

/* ============================================================
 * RENDER FILTER BUTTONS
 * ============================================================
 */

export function renderPortfolioFilters(categories = []) {

    const buttons = [
        { label: 'Semua', value: 'all' },
        ...categories.map((category) => ({ label: category, value: category })),
    ];

    return buttons
        .map((button, index) => `
            <button
                type="button"
                class="btn btn--outline btn--sm portfolio-filter-btn${index === 0 ? ' is-active' : ''}"
                data-filter="${button.value}"
            >
                ${button.label}
            </button>
        `)
        .join('');

}

/* ============================================================
 * RENDER EMPTY STATE
 * ============================================================
 */

export function renderEmptyState() {

    return `
        <div class="empty-state">

            <div class="empty-icon"></div>

            <h3>Belum Ada Portfolio</h3>

            <p>Portfolio akan segera tersedia. Silakan cek kembali nanti.</p>

        </div>
    `;

}

/* ============================================================
 * RENDER ERROR STATE
 * ============================================================
 */

export function renderErrorState(message) {

    return `
        <div class="empty-state">

            <div class="empty-icon"></div>

            <h3>Gagal Memuat Portfolio</h3>

            <p>${message ?? 'Terjadi kesalahan saat mengambil data portfolio.'}</p>

        </div>
    `;

}
