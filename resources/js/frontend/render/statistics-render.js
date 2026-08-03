/**
 * ============================================================
 * NAKA HOME DEKOR
 * Statistics Renderer
 * ============================================================
 *
 * File       : statistics-render.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Responsible only for rendering
 * statistics HTML components.
 *
 * ============================================================
 */

/* ============================================================
 * RENDER SINGLE STATISTIC
 * ============================================================
 */

export function renderStatisticCard(statistic) {

    return `
        <article class="statistic-card" data-id="${statistic.id}">

            <div class="statistic-icon">

                <img
                    src="${statistic.icon}"
                    alt="${statistic.label}"
                    loading="lazy"
                >

            </div>

            <div class="statistic-content">

                <h3 class="statistic-value">

                    <span
                        class="counter"
                        data-target="${statistic.value}"
                    >
                        0
                    </span>

                    <span class="statistic-suffix">

                        ${statistic.suffix}

                    </span>

                </h3>

                <p class="statistic-label">

                    ${statistic.label}

                </p>

            </div>

        </article>
    `;

}

/* ============================================================
 * RENDER STATISTICS LIST
 * ============================================================
 */

export function renderStatistics(statistics = []) {

    if (!statistics.length) {

        return renderEmptyState();

    }

    return statistics
        .map(renderStatisticCard)
        .join('');

}

/* ============================================================
 * EMPTY STATE
 * ============================================================
 */

export function renderEmptyState() {

    return `
        <div class="empty-state">

            <p>

                No statistics available.

            </p>

        </div>
    `;

}

/* ============================================================
 * ERROR STATE
 * ============================================================
 */

export function renderErrorState(message = 'Failed to load statistics.') {

    return `
        <div class="error-state">

            <p>

                ${message}

            </p>

        </div>
    `;

}