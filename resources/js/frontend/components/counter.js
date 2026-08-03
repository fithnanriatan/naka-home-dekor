/**
 * ==========================================================
 * Counter Animation
 * NAKA Home Dekor
 * File: public/assets/js/components/counter.js
 * ==========================================================
 */

class Counter {

    constructor(selector = '.stat-card__number') {

        this.selector = selector;
        this.elements = document.querySelectorAll(this.selector);

        this.observer = null;

        this.duration = 2000;

        this.started = false;

    }

    /**
     * Initialize Counter
     */
    init() {

        if (!this.elements.length) {
            return;
        }

        this.prepare();

        this.observe();

    }

    /**
     * Prepare Counter Elements
     */
    prepare() {

        this.elements.forEach((element) => {

            const target = Number(element.dataset.counter);

            const originalText = element.textContent.trim();

            const suffix = originalText.replace(/[0-9]/g, '');

            element.dataset.target = target;
            element.dataset.suffix = suffix;

            element.textContent = '0' + suffix;

        });

    }

    /**
     * Observe Statistics Section
     */
    observe() {

        const section = document.querySelector('.stats');

        if (!section) {
            return;
        }

        this.observer = new IntersectionObserver((entries) => {

            entries.forEach((entry) => {

                if (!entry.isIntersecting || this.started) {
                    return;
                }

                this.started = true;

                this.start();

                this.observer.disconnect();

            });

        }, {

            threshold: 0.35

        });

        this.observer.observe(section);

    }

    /**
     * Start Animation
     */
    start() {

        this.elements.forEach((element) => {

            this.animate(element);

        });

    }

    /**
     * Animate Single Counter
     */
    animate(element) {

        const target = Number(element.dataset.target);

        const suffix = element.dataset.suffix;

        const startTime = performance.now();

        const update = (currentTime) => {

            const elapsed = currentTime - startTime;

            const progress = Math.min(elapsed / this.duration, 1);

            /**
             * Ease Out Cubic
             */
            const easing = 1 - Math.pow(1 - progress, 3);

            const value = Math.floor(target * easing);

            element.textContent = value + suffix;

            if (progress < 1) {

                requestAnimationFrame(update);

            } else {

                element.textContent = target + suffix;

            }

        };

        requestAnimationFrame(update);

    }

}

/* ==========================================================
   Initialize Counter
========================================================== */

document.addEventListener('DOMContentLoaded', () => {

    const counter = new Counter();

    counter.init();

});