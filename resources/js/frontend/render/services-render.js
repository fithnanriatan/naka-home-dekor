/**
 * ============================================================
 * NAKA HOME DEKOR
 * Services Renderer
 * ============================================================
 *
 * File       : services-render.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Responsible only for rendering services
 * HTML components.
 *
 * ============================================================
 */

/* ============================================================
 * RENDER SINGLE SERVICE CARD
 * ============================================================
 */

export function renderServiceCard(service) {

    return `
        <article class="service-card" data-id="${service.id}">

            <div class="service-icon">

                <img
                    src="${service.icon}"
                    alt="${service.title}"
                    loading="lazy"
                >

            </div>

            <div class="service-content">

                <h3 class="service-title">

                    ${service.title}

                </h3>

                <p class="service-description">

                    ${service.shortDescription}

                </p>

            </div>

        </article>
    `;

}

/* ============================================================
 * RENDER SERVICES LIST
 * ============================================================
 */

export function renderServices(services = []) {

    if (!services.length) {

        return renderEmptyState();

    }

    return services
        .map(renderServiceCard)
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

                No services available.

            </p>

        </div>
    `;

}

/* ============================================================
 * ERROR STATE
 * ============================================================
 */

export function renderErrorState(message = 'Failed to load services.') {

    return `
        <div class="error-state">

            <p>

                ${message}

            </p>

        </div>
    `;

}