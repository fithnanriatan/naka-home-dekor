/**
 * ==========================================================
 * NAKA HOME DEKOR
 * Trusted Marquee Engine
 * Version : 1.0.0
 * ==========================================================
 */

class TrustedMarquee {

    constructor(element) {

        this.wrapper = element;
        this.track = element.querySelector('.trusted__track');

        if (!this.track) return;

        this.direction =
            this.wrapper.dataset.direction === 'right'
                ? 1
                : -1;

        this.position = 0;

        this.targetSpeed = 45;
        this.currentSpeed = 45;

        this.isPaused = false;

        this.lastTime = performance.now();

        this.trackWidth = 0;

        this.initialize();

    }

    initialize() {

        this.calculateWidth();

        if (this.direction > 0) {

            this.position = -this.trackWidth;

        }

        this.bindEvents();

        requestAnimationFrame(this.animate.bind(this));

    }

    calculateWidth() {

        this.trackWidth = this.track.scrollWidth / 2;

    }

    bindEvents() {

        window.addEventListener('resize', () => {

            this.calculateWidth();

        });

        this.wrapper.addEventListener('mouseenter', () => {

            this.isPaused = true;

        });

        this.wrapper.addEventListener('mouseleave', () => {

            this.isPaused = false;

        });

    }

    animate(now) {

        const delta = (now - this.lastTime) / 1000;

        this.lastTime = now;

        /* Smooth speed */

        if (this.isPaused) {

            this.targetSpeed = 0;

        } else {

            this.targetSpeed = 45;

        }

        this.currentSpeed +=
            (this.targetSpeed - this.currentSpeed) * 0.08;

        this.position +=
            this.direction *
            this.currentSpeed *
            delta;

        if (this.direction < 0) {

            if (Math.abs(this.position) >= this.trackWidth) {

                this.position = 0;

            }

        } else {

            if (this.position >= 0) {

                this.position = -this.trackWidth;

            }

        }

        this.track.style.transform =
            `translate3d(${this.position}px,0,0)`;

        requestAnimationFrame(this.animate.bind(this));

    }

}

/* ==========================================================
   INIT
========================================================== */

import { onLoad } from '../utils/dom.js';

onLoad(() => {
    document
        .querySelectorAll('.trusted__marquee')
        .forEach((marquee) => {
            new TrustedMarquee(marquee);
        });
});