/**
 * ============================================================
 * NAKA HOME DEKOR
 * DOM Utilities
 * ============================================================
 *
 * File       : dom.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Utility helpers for DOM manipulation.
 *
 * ============================================================
 */

/* ============================================================
 * QUERY SELECTOR
 * ============================================================ */

export const $ = (selector, parent = document) =>
    parent.querySelector(selector);

/* ============================================================
 * QUERY SELECTOR ALL
 * ============================================================ */

export const $$ = (selector, parent = document) =>
    [...parent.querySelectorAll(selector)];

/* ============================================================
 * CREATE ELEMENT
 * ============================================================ */

export const createElement = (tag) =>
    document.createElement(tag);

/* ============================================================
 * ADD CLASS
 * ============================================================ */

export const addClass = (element, className) => {

    if (!element) return;

    element.classList.add(className);

};

/* ============================================================
 * REMOVE CLASS
 * ============================================================ */

export const removeClass = (element, className) => {

    if (!element) return;

    element.classList.remove(className);

};

/* ============================================================
 * TOGGLE CLASS
 * ============================================================ */

export const toggleClass = (element, className) => {

    if (!element) return;

    element.classList.toggle(className);

};

/* ============================================================
 * HAS CLASS
 * ============================================================ */

export const hasClass = (element, className) => {

    if (!element) return false;

    return element.classList.contains(className);

};

/* ============================================================
 * SET ATTRIBUTE
 * ============================================================ */

export const setAttr = (element, attribute, value) => {

    if (!element) return;

    element.setAttribute(attribute, value);

};

/* ============================================================
 * GET ATTRIBUTE
 * ============================================================ */

export const getAttr = (element, attribute) => {

    if (!element) return null;

    return element.getAttribute(attribute);

};

/* ============================================================
 * REMOVE ATTRIBUTE
 * ============================================================ */

export const removeAttr = (element, attribute) => {

    if (!element) return;

    element.removeAttribute(attribute);

};

/* ============================================================
 * SHOW ELEMENT
 * ============================================================ */

export const show = (element) => {

    if (!element) return;

    element.style.display = '';

};

/* ============================================================
 * HIDE ELEMENT
 * ============================================================ */

export const hide = (element) => {

    if (!element) return;

    element.style.display = 'none';

};

/* ============================================================
 * EVENT LISTENER
 * ============================================================ */

export const on = (element, event, callback, options = {}) => {

    if (!element) return;

    element.addEventListener(event, callback, options);

};

/* ============================================================
 * REMOVE EVENT LISTENER
 * ============================================================ */

export const off = (element, event, callback) => {

    if (!element) return;

    element.removeEventListener(event, callback);

};

/* ============================================================
 * READY & LOAD HELPERS
 * ============================================================ */

export const onReady = (callback) => {
    if (document.readyState === 'interactive' || document.readyState === 'complete') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

export const onLoad = (callback) => {
    if (document.readyState === 'complete') {
        callback();
    } else {
        window.addEventListener('load', callback);
    }
};