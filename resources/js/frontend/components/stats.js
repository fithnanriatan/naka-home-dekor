/**
 * ==========================================================
 * NAKA HOME DEKOR
 * Statistics Section Animation
 * Version : 2.0.0
 * ==========================================================
 */

import { onReady } from '../utils/dom.js';

class StatsSection {

    constructor() {

        this.section = document.querySelector('#statistics');

        if (!this.section) return;

        this.heading = this.section.querySelector('.stats__heading');

        this.cards = this.section.querySelectorAll('.stat-card');

        this.counters = this.section.querySelectorAll('.stat-card__number');

        this.duration = 2000;

        this.started = false;

        this.init();

    }

    init() {

        this.prepare();

        this.observe();

    }

    prepare() {

        if (this.heading) {

            this.heading.style.opacity = "0";

            this.heading.style.transform =
                "translateY(50px)";

            this.heading.style.transition =
                "all .8s cubic-bezier(.22,.61,.36,1)";
        }

        this.cards.forEach((card) => {

            card.style.opacity = "0";

            card.style.transform =
                "translateY(50px) scale(.96)";

            card.style.transition =
                "all .75s cubic-bezier(.22,.61,.36,1)";

        });

        this.counters.forEach((counter) => {

            const rawText = counter.textContent.trim();

            const target = Number(counter.dataset.counter || rawText.replace(/[^0-9]/g, ""));

            const suffix = counter.dataset.suffix ?? rawText.replace(/[0-9]/g, "");

            counter.dataset.target = target;

            counter.dataset.suffix = suffix;

            counter.textContent = "0" + suffix;

        });

    }

    observe() {

        const observer = new IntersectionObserver((entries) => {

            entries.forEach((entry) => {

                if (!entry.isIntersecting) {
                    return;
                }

                if (this.started) {
                    return;
                }

                this.started = true;

                this.reveal();

                observer.unobserve(entry.target);

            });

        }, {

            threshold: .25

        });

        observer.observe(this.section);

    }

    reveal() {

        if (this.heading) {

            this.heading.style.opacity = "1";

            this.heading.style.transform =
                "translateY(0)";

        }

        this.cards.forEach((card, index) => {

            setTimeout(() => {

                card.style.opacity = "1";

                card.style.transform =
                    "translateY(0) scale(1)";

                const counter =
                    card.querySelector(".stat-card__number");

                if (counter) {

                    this.animateCounter(counter);

                }

            }, 250 + (index * 180));

        });

        this.floatingCards();

    }

    animateCounter(element) {

        const target =
            Number(element.dataset.target);

        const suffix =
            element.dataset.suffix || '';

        if (isNaN(target)) return;

        const start =
            performance.now();

        const animate = (time) => {

            const progress =
                Math.min((time - start) / this.duration, 1);

            const easing =
                1 - Math.pow(1 - progress, 3);

            const value =
                Math.floor(target * easing);

            element.textContent =
                value + suffix;

            if (progress < 1) {

                requestAnimationFrame(animate);

            } else {

                element.textContent =
                    target + suffix;

            }

        };

        requestAnimationFrame(animate);

    }

    floatingCards() {

        this.cards.forEach((card, index) => {

            let angle = index * 1.5;

            const animate = () => {

                angle += 0.012;

                const y =
                    Math.sin(angle) * 3;

                card.style.translate =
                    `0 ${y}px`;

                requestAnimationFrame(animate);

            };

            animate();

        });

    }

}

onReady(() => {
    new StatsSection();
});
