# Research & Architectural Decisions: Out-of-Stock UX & Mobile Gallery Containment

**Feature**: `001-stock-badge-gallery-fix` | **Date**: 2026-09-18

## 1. Out-of-Stock Badge & Price Display Architecture

### Problem
Out-of-stock products currently appear identical to in-stock items on catalog archives (`archive-product.php`), search results, and homepage product carousels (`front-page.php`), displaying the standard numerical price and active cart buttons. Shoppers only discover non-availability after opening the product page.

### Decisions & Implementation Approach
1. **Universal Price Filter via `woocommerce_get_price_html`**:
   - **Decision**: Filter `woocommerce_get_price_html` in `functions.php`. When a product's inventory status is `outofstock` (or for a variable product when all variations are out of stock), return `<span class="price-outofstock">ناموجود</span>`.
   - **Rationale**: Intercepting at the WooCommerce core price filter guarantees that all loops, archive cards, widgets, related products, and single product initial states automatically display "ناموجود" in place of the numerical price without having to rewrite every template query.
   - **Alternatives Considered**: Modifying individual template files only. Rejected because it risks missing custom widgets, search loops, or related products.

2. **Catalog Card Badge Hook & Carousel Badges**:
   - **Decision**:
     - Hook into `woocommerce_before_shop_loop_item_title` in `functions.php` to render `<span class="product-badge product-badge--outofstock">ناموجود</span>` for archive grids.
     - In `front-page.php` product loops (Suggested Products, New Arrivals, Sale Products), check `! $product->is_in_stock()` and output `<span class="product-badge product-badge--outofstock">ناموجود</span>`.
     - When out of stock, add class `is-out-of-stock` to the card container to subtly lower opacity (0.75) and desaturate the image.
     - Replace the direct add-to-cart link on out-of-stock carousel cards with a disabled informational element to prevent checkout errors.
   - **Alternatives Considered**: Hiding out-of-stock items completely. Rejected because customers still want to view specifications, request restocks, or bookmark products.

3. **Single Product Buy Box & Mobile Sticky Bar Synchronization**:
   - **Decision**:
     - When a product is out of stock, disable `#triggerMobileBuy` and `.single_add_to_cart_button`, updating the button text to "ناموجود".
     - In `functions.php` swatch event handlers (`found_variation.golkhane`), check `variation.is_in_stock`. If false, set price box to "ناموجود", update sticky bar price to "ناموجود", and set button text to "ناموجود" with disabled attributes. When in stock, restore standard pricing and active button text.
   - **Rationale**: Completely eliminates UX contradictions between desktop/mobile buttons and actual inventory state.

---

## 2. Out-of-Stock Swatches Visual Feedback

### Problem
Customers cannot tell which color or size variation is in stock until they tap every swatch one by one.

### Decisions & Implementation Approach
- **Decision**:
  - In `renderSwatches()` in `functions.php`, parse `$form.data('product_variations')`.
  - For each attribute value option, cross-reference available variations. If all variations associated with that attribute value are `is_in_stock === false`, add class `.swatch-outofstock` to the swatch element.
  - In `style.css`, style `.swatch-outofstock` with opacity `0.4` and a diagonal strike line (`::after` pseudo-element with `transform: rotate(-45deg)`).
  - Keep the swatch clickable so customers can still view the photo and confirmed out-of-stock status.
- **Alternatives Considered**: Disabling the swatch (`pointer-events: none`). Rejected per user clarification (Option A was chosen to let users view the associated variation image).

---

## 3. Mobile Product Gallery Viewport Overflow Fix

### Problem
In `single-product.php`, products with many thumbnails (such as the 8-image carpet product in the reference image) blow out the mobile screen horizontally, clipping images and zoom controls to the left in RTL.

### Root Cause
1. On `@media (max-width: 992px)`, `.product-main-grid` is a flex container (`flex-direction: column`).
2. Flex children default to `min-width: auto`.
3. `.product-gallery-custom` lacks `min-width: 0; max-width: 100%; overflow: hidden;`.
4. `.thumbnail-row` has 7 thumbnails totaling ~490px in content width.
5. The unconstrained flex item forces the container width to 490px, causing the entire layout to overflow the 375px mobile screen to the left in RTL.

### Decisions & Implementation Approach
- **Decision**:
  - Update `style.css`:
    ```css
    .product-gallery-custom {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      overflow: hidden !important;
      box-sizing: border-box !important;
    }
    .thumbnail-row {
      display: flex !important;
      gap: 0.6rem !important;
      overflow-x: auto !important;
      overflow-y: hidden !important;
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      box-sizing: border-box !important;
      -webkit-overflow-scrolling: touch !important;
      scrollbar-width: none !important;
    }
    .gallery-thumb {
      flex-shrink: 0 !important;
    }
    ```
- **Rationale**: Resolves the flexbox content blowout cleanly in CSS without breaking existing gallery swap scripts or lightbox handlers. Works across all mobile viewports from 320px to 480px+.
