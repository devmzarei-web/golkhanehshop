# Quickstart & Verification Guide: Out-of-Stock UX & Mobile Gallery

**Feature**: `001-stock-badge-gallery-fix` | **Date**: 2026-09-18

This document outlines end-to-end validation scenarios for verifying the out-of-stock indicators and mobile gallery responsiveness.

---

## Scenario 1: Out-of-Stock Product Card Verification (Catalog & Home)

### Prerequisites
At least one product in the WooCommerce catalog has stock status set to "Out of stock" (`outofstock`).

### Steps
1. Navigate to `/shop` or any category archive containing the out-of-stock product.
2. Observe the product card.

### Expected Results
- A distinct "ناموجود" badge is visible at the top-right corner of the product image card.
- The numerical price in Tomans is hidden and replaced with the text "ناموجود".
- The image has a subtle grayscale/dimmed aesthetic.
- The product card remains clickable to view product details and images, but direct add-to-cart actions are disabled.

---

## Scenario 2: Homepage Carousel Out-of-Stock Verification

### Steps
1. Navigate to the homepage `/`.
2. Inspect product cards in "پیشنهاد گلخانه" (Suggested Products) or "جدیدترین کالکشن‌ها" (New Arrivals) that contain an out-of-stock product.

### Expected Results
- The card displays the "ناموجود" badge.
- The price area displays "ناموجود" instead of a numeric figure.
- The cart button icon is disabled / non-functional.

---

## Scenario 3: Single Product Page & Mobile Sticky Bar Synchronization

### Steps
1. Open the product page of an out-of-stock product on mobile (or mobile responsive view in browser dev tools: 375px width).
2. Scroll down until the `#mobileStickyBuyBar` appears at the bottom.

### Expected Results
- The main price box in the buy box shows "ناموجود".
- The `#mobileStickyBuyBar` sticky price shows "ناموجود".
- The desktop add to cart button shows "ناموجود" and is disabled.
- The mobile sticky buy button (`#triggerMobileBuy`) shows "ناموجود" and is disabled (`disabled` attribute and `pointer-events: none`).

---

## Scenario 4: Variable Product Swatch Availability Feedback

### Steps
1. Open a variable product that has at least one in-stock variation and one out-of-stock variation.
2. Inspect the swatches before clicking.
3. Tap on the out-of-stock swatch.
4. Tap back on the in-stock swatch.

### Expected Results
- Before tapping: The out-of-stock swatch is clearly marked (0.4 opacity and diagonal strike line).
- When tapped: The variation image updates, but the price box and sticky bar display "ناموجود", and the buy button is disabled.
- When in-stock swatch is tapped: The price updates to the variation price, and the buy buttons become active ("افزودن به سبد خرید").

---

## Scenario 5: Mobile Gallery Viewport Containment (8-Image Product)

### Steps
1. Open the product page for the carpet product (*پادری ماکارونی پرز کوتاه ۴۰*۶۰ در ۵ رنگ*) or any product with 7+ gallery thumbnails on mobile (360px–414px width).
2. Inspect the horizontal boundary of the page.

### Expected Results
- No horizontal scroll on the document body. The viewport width is strictly bounded.
- The main product image is centered with even margins on both sides; the zoom icon is fully visible at `left: 12px` inside the visible frame.
- The thumbnail strip below the image scrolls smoothly horizontally via swipe touch, with no thumbnails clipping the parent layout.
