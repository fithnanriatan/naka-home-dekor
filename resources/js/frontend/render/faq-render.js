/**
 * ============================================================
 * NAKA HOME DEKOR
 * FAQ Renderer
 * ============================================================
 *
 * File       : faq-render.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Responsible only for rendering
 * FAQ HTML components.
 *
 * ============================================================
 */

/* ============================================================
 * RENDER SINGLE FAQ
 * ============================================================
 */

export function renderFaqItem(faq) {

    return `
        <article
            class="faq-item"
            data-id="${faq.id}"
        >

            <button
                class="faq-question"
                type="button"
                aria-expanded="false"
            >

                <span>

                    ${faq.question}

                </span>

                <span class="faq-icon">

                    +

                </span>

            </button>

            <div class="faq-answer">

                <p>

                    ${faq.answer}

                </p>

            </div>

        </article>
    `;

}

/* ============================================================
 * RENDER FAQ LIST
 * ============================================================
 */

export function renderFaqs(faqs = []) {

    if (!faqs.length) {

        return renderEmptyState();

    }

    return faqs
        .map(renderFaqItem)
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

                No FAQs available.

            </p>

        </div>
    `;

}

/* ============================================================
 * ERROR STATE
 * ============================================================
 */

export function renderErrorState(message = 'Failed to load FAQs.') {

    return `
        <div class="error-state">

            <p>

                ${message}

            </p>

        </div>
    `;

}