/**
 * ============================================================
 * NAKA HOME DEKOR
 * FAQ Mock Data
 * ============================================================
 *
 * File       : faq-data.js
 * Version    : 2.0.0
 * Author     : NAKA Home Dekor
 * Description:
 * Temporary FAQ data.
 * This file mimics a future Laravel API response.
 *
 * ============================================================
 */

const faqData = {

    success: true,

    message: 'FAQ loaded successfully.',

    total: 0,

    data: []

};

/* ============================================================
 * FAQ DATA SCHEMA
 * ============================================================
 *
 * {
 *      id: Number,
 *      question: String,
 *      answer: String,
 *      category: String,
 *      order: Number,
 *      isFeatured: Boolean,
 *      isActive: Boolean,
 *      createdAt: String,
 *      updatedAt: String
 * }
 *
 * ============================================================
 */

export default faqData;