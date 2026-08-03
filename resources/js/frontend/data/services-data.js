/**
 * ============================================================
 * NAKA HOME DEKOR
 * Services Mock Data
 * ============================================================
 *
 * File       : services-data.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Temporary services data.
 * This file mimics a future Laravel API response.
 *
 * ============================================================
 */

const servicesData = {

    success: true,

    message: 'Services loaded successfully.',

    total: 0,

    data: []

};

/* ============================================================
 * SERVICE DATA SCHEMA
 * ============================================================
 *
 * {
 *      id: Number,
 *      slug: String,
 *      title: String,
 *      shortDescription: String,
 *      description: String,
 *      icon: String,
 *      thumbnail: String,
 *      coverImage: String,
 *      category: String,
 *      order: Number,
 *      isFeatured: Boolean,
 *      isActive: Boolean
 * }
 *
 * ============================================================
 */

export default servicesData;