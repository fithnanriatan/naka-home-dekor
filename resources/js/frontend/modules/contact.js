/**
 * ============================================================
 * NAKA HOME DEKOR
 * Contact Module
 * ============================================================
 *
 * File       : contact.js
 * Version    : 2.0.0
 * Description:
 * Handles contact form interactions
 * and frontend validation.
 *
 * ============================================================
 */

import { SELECTORS } from '../config/selectors.js';

import { $ } from '../utils/dom.js';

import {

    isRequired,

    isEmail

} from '../utils/validator.js';

/* ============================================================
 * ELEMENTS
 * ============================================================
 */

let contactForm;

let submitButton;

/* ============================================================
 * CACHE ELEMENTS
 * ============================================================
 */

function cacheElements() {

    contactForm = $(SELECTORS.contactForm);

    submitButton = $(SELECTORS.contactSubmit);

}

/* ============================================================
 * VALIDATE FORM
 * ============================================================
 */

function validateForm(formData) {

    if (!isRequired(formData.get('name'))) {

        alert('Please enter your name.');

        return false;

    }

    if (!isEmail(formData.get('email'))) {

        alert('Please enter a valid email.');

        return false;

    }

    if (!isRequired(formData.get('message'))) {

        alert('Please enter your message.');

        return false;

    }

    return true;

}

/* ============================================================
 * SUBMIT FORM
 * ============================================================
 */

function handleSubmit(event) {

    event.preventDefault();

    const formData = new FormData(contactForm);

    if (!validateForm(formData)) {

        return;

    }

    submitButton.disabled = true;

    submitButton.textContent = 'Sending...';

    setTimeout(() => {

        alert('Thank you. Your message has been received.');

        contactForm.reset();

        submitButton.disabled = false;

        submitButton.textContent = 'Send Message';

    }, 1000);

}

/* ============================================================
 * EVENTS
 * ============================================================
 */

function bindEvents() {

    if (!contactForm) return;

    contactForm.addEventListener(

        'submit',

        handleSubmit

    );

}

/* ============================================================
 * INITIALIZE
 * ============================================================
 */

export function initContact() {

    cacheElements();

    bindEvents();

}