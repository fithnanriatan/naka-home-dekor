/**
 * ============================================================
 * NAKA HOME DEKOR
 * Testimonial Renderer
 * ============================================================
 *
 * File       : testimonial-render.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Responsible only for rendering
 * testimonial HTML components.
 *
 * ============================================================
 */

/* ============================================================
 * RENDER STAR RATING
 * ============================================================
 */

function renderRating(rating = 5) {

    return '★'.repeat(rating) + '☆'.repeat(5 - rating);

}

/* ============================================================
 * RENDER SINGLE TESTIMONIAL
 * ============================================================
 */

export function renderTestimonialCard(testimonial) {

    return `
        <div
            class="swiper-slide testimonial-card"
            data-id="${testimonial.id}"
        >

            <div class="testimonial-header">

                <img
                    class="testimonial-avatar"
                    src="${testimonial.avatar}"
                    alt="${testimonial.name}"
                    loading="lazy"
                >

                <div class="testimonial-info">

                    <h3 class="testimonial-name">

                        ${testimonial.name}

                    </h3>

                    <p class="testimonial-position">

                        ${testimonial.position}

                    </p>

                </div>

            </div>

            <div class="testimonial-rating">

                ${renderRating(testimonial.rating)}

            </div>

            <blockquote class="testimonial-review">

                ${testimonial.review}

            </blockquote>

        </div>
    `;

}

/* ============================================================
 * RENDER TESTIMONIAL LIST
 * ============================================================
 */

export function renderTestimonials(testimonials = []) {

    if (!testimonials.length) {

        return renderEmptyState();

    }

    return testimonials
        .map(renderTestimonialCard)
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

                No testimonials available.

            </p>

        </div>
    `;

}

/* ============================================================
 * ERROR STATE
 * ============================================================
 */

export function renderErrorState(message = 'Failed to load testimonials.') {

    return `
        <div class="error-state">

            <p>

                ${message}

            </p>

        </div>
    `;

}