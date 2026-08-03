/**
 * ============================================================
 * NAKA HOME DEKOR
 * Application Initializer
 * ============================================================
 *
 * File       : init.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Initializes the frontend application.
 * Acts as the central startup manager.
 *
 * ============================================================
 */

import { APP } from '../config/constants.js';

/* ============================================================
 * APPLICATION INITIALIZER
 * ============================================================ */

export function init() {

    console.group(`${APP.NAME} v${APP.VERSION}`);

    console.info('Initializing application...');

    console.info('Environment:', APP.ENVIRONMENT);

    console.groupEnd();

}