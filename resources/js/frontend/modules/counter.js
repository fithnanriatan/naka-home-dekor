/**
 * ============================================================
 * NAKA HOME DEKOR
 * Counter Module
 * ============================================================
 *
 * File       : counter.js
 * Version    : 2.0.0
 * Description:
 * Animates numbers (counters) on scroll into view.
 * Works for both .counter and .stat-card__number elements.
 *
 * ============================================================
 */

export function initCounter() {
    const counterElements = document.querySelectorAll('.counter, .stat-card__number, .about__experience-number, [data-counter]');

    if (!counterElements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const el = entry.target;

                // Prevent re-animating
                if (el.dataset.animated === 'true') return;
                el.dataset.animated = 'true';

                const rawText = el.textContent.trim();
                const targetVal = Number(el.dataset.counter || rawText.replace(/[^0-9]/g, ''));
                if (isNaN(targetVal)) return;

                const suffix = el.dataset.suffix !== undefined
                    ? el.dataset.suffix
                    : rawText.replace(/[0-9.]/g, '');

                const duration = 2000;
                const startTime = performance.now();

                const updateCounter = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const easing = 1 - Math.pow(1 - progress, 3);
                    const value = Math.floor(targetVal * easing);

                    el.textContent = value + suffix;

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        el.textContent = targetVal + suffix;
                    }
                };

                requestAnimationFrame(updateCounter);
            }
        });
    }, {
        threshold: 0.2
    });

    counterElements.forEach((el) => observer.observe(el));
}
