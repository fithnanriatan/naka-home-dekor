/**
 * ============================================================
 * NAKA HOME DEKOR
 * Validator Utilities
 * ============================================================
 *
 * File       : validator.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Collection of reusable validation helpers.
 *
 * ============================================================
 */

/* ============================================================
 * REQUIRED
 * ============================================================ */

export function isRequired(value) {

    return value !== null &&
        value !== undefined &&
        String(value).trim() !== '';

}

/* ============================================================
 * EMAIL
 * ============================================================ */

export function isEmail(email) {

    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return regex.test(email);

}

/* ============================================================
 * PHONE NUMBER
 * ============================================================ */

export function isPhone(phone) {

    const regex = /^[0-9+\-\s()]{8,20}$/;

    return regex.test(phone);

}

/* ============================================================
 * MIN LENGTH
 * ============================================================ */

export function minLength(value, length) {

    return String(value).trim().length >= length;

}

/* ============================================================
 * MAX LENGTH
 * ============================================================ */

export function maxLength(value, length) {

    return String(value).trim().length <= length;

}

/* ============================================================
 * NUMBER
 * ============================================================ */

export function isNumber(value) {

    return !isNaN(value);

}

/* ============================================================
 * URL
 * ============================================================ */

export function isUrl(url) {

    try {

        new URL(url);

        return true;

    } catch {

        return false;

    }

}

/* ============================================================
 * FILE EXTENSION
 * ============================================================ */

export function hasExtension(filename, extensions = []) {

    const extension = filename
        .split('.')
        .pop()
        .toLowerCase();

    return extensions.includes(extension);

}