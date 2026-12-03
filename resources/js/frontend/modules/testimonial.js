import { SELECTORS } from '../config/selectors.js';
import { $ } from '../utils/dom.js';

let testimonialCarousel;

export function initTestimonial() {
    const slider = $(SELECTORS.testimonialSlider);
    if (!slider || testimonialCarousel) return;

    const section = slider.closest(SELECTORS.testimonial);
    const slides = [...slider.querySelectorAll('.swiper-slide')];
    const pickers = [...section.querySelectorAll('.testimonial__avatar-picker')];
    const paginationItems = [...section.querySelectorAll('.testimonial__pagination span')];
    const previousButton = section.querySelector('.testimonial__button--prev');
    const nextButton = section.querySelector('.testimonial__button--next');

    if (!slides.length) return;

    let activeIndex = 0;
    slider.classList.add('testimonial-slider--ready');

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle('is-active', slideIndex === activeIndex);
            slide.setAttribute('aria-hidden', String(slideIndex !== activeIndex));
        });

        pickers.forEach((picker) => {
            const isActive = Number(picker.dataset.index) === activeIndex;
            picker.classList.toggle('is-active', isActive);
            picker.setAttribute('aria-pressed', String(isActive));
        });

        paginationItems.forEach((item, itemIndex) => {
            item.classList.toggle('is-active', itemIndex === activeIndex);
        });
    };

    previousButton?.addEventListener('click', () => showSlide(activeIndex - 1));
    nextButton?.addEventListener('click', () => showSlide(activeIndex + 1));
    pickers.forEach((picker) => picker.addEventListener('click', () => showSlide(Number(picker.dataset.index))));

    let startX = 0;
    slider.addEventListener('touchstart', (e) => {
        startX = e.changedTouches[0]?.screenX ?? 0;
    }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        const diff = (e.changedTouches[0]?.screenX ?? 0) - startX;
        if (Math.abs(diff) > 45 && slides.length > 1) {
            showSlide(diff < 0 ? activeIndex + 1 : activeIndex - 1);
        }
    }, { passive: true });

    testimonialCarousel = { showSlide };
    showSlide(0);
}
