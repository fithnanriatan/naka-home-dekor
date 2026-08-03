/**
 * ============================================================
 * NAKA HOME DEKOR
 * Formatter Utilities
 * ============================================================
 *
 * File       : formatter.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Utility helpers for formatting numbers,
 * currency, dates and strings.
 *
 * ============================================================
 */

/* ============================================================
 * FORMAT NUMBER
 * ============================================================ */

export function formatNumber(number) {

    return new Intl.NumberFormat('id-ID').format(number);

}

/* ============================================================
 * FORMAT CURRENCY (RUPIAH)
 * ============================================================ */

export function formatCurrency(number) {

    return new Intl.NumberFormat('id-ID', {

        style: 'currency',

        currency: 'IDR',

        minimumFractionDigits: 0

    }).format(number);

}

/* ============================================================
 * FORMAT DATE
 * ============================================================ */

export function formatDate(date) {

    return new Intl.DateTimeFormat('id-ID', {

        day: 'numeric',

        month: 'long',

        year: 'numeric'

    }).format(new Date(date));

}

/* ============================================================
 * CAPITALIZE FIRST LETTER
 * ============================================================ */

export function capitalize(text) {

    if (!text) return '';

    return text.charAt(0).toUpperCase() + text.slice(1);

}

/* ============================================================
 * TITLE CASE
 * ============================================================ */

export function titleCase(text) {

    if (!text) return '';

    return text
        .toLowerCase()
        .split(' ')
        .map(word => capitalize(word))
        .join(' ');

}

/* ============================================================
 * SLUG TO TEXT
 * ============================================================ */

export function slugToText(slug) {

    if (!slug) return '';

    return slug
        .replace(/-/g, ' ')
        .replace(/\b\w/g, char => char.toUpperCase());

}

/* ============================================================
 * TEXT TO SLUG
 * ============================================================ */

export function textToSlug(text) {

    if (!text) return '';

    return text
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-')
        .replace(/[^\w-]+/g, '');

}