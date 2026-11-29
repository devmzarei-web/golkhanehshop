# Implementation Plan: Out-of-Stock Indicators & Mobile Product Gallery Containment

**Branch**: `001-stock-badge-gallery-fix` | **Date**: 2026-09-18 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `/specs/001-stock-badge-gallery-fix/spec.md`

## Summary

This feature resolves two critical customer-facing UX issues on `Golkhanehshop.ir`:
1. **Immediate Out-of-Stock Visibility**: When a product or variation is out of stock, catalog cards, search results, homepage carousels, and single-product buy boxes will immediately display a distinct Persian "ناموجود" badge, hide the numerical price (replacing it with "ناموجود"), and disable direct purchase triggers. On variable products, out-of-stock swatches will be visually dimmed with a diagonal strike indicator upfront.
2. **Mobile Gallery Containment**: Fixes horizontal layout blowout on mobile screens for products with numerous gallery photos (e.g. 7+ thumbnails) by applying strict CSS width constraints (`min-width: 0; max-width: 100%; overflow: hidden;`) and enabling smooth touch-scrolling on the thumbnail strip so images remain perfectly framed without clipping off-screen to the left in RTL.

Technical Approach:
- Intercept price generation via `woocommerce_get_price_html` filter in `functions.php` to centrally replace numerical prices with "ناموجود" for out-of-stock items.
- Hook into shop loop badges via `woocommerce_before_shop_loop_item_title` and update `front-page.php` product card templates.
- Update `golkhane_swatches_script` in `functions.php` to mark out-of-stock variations and synchronize the mobile sticky buy bar (`#mobileStickyBuyBar`) and main submit buttons in real-time.
- Enforce strict width and flex containment on `.product-gallery-custom`, `.product-main-grid`, and `.thumbnail-row` in `style.css`.

## Technical Context

**Language/Version**: PHP 8.x, Vanilla JavaScript (ES6+), CSS3
**Primary Dependencies**: WordPress 6.x Core, WooCommerce 8.x Core, jQuery (WP bundled), GSAP 3.12 (locally hosted)
**Storage**: WordPress MySQL / MariaDB (WooCommerce standard `_stock_status` postmeta: `instock`, `outofstock`)
**Testing**: Multi-viewport responsive testing (320px–420px mobile up to 1440px desktop), PHP syntax checks, browser console inspection
**Target Platform**: Live Production Linux VPS (Nginx / PHP-FPM) running Golkhanehshop.ir via real-time folder sync
**Project Type**: Custom WordPress/WooCommerce Theme (`luxury-decor`)
**Performance Goals**: 0ms added external network latency, 0 layout shifts (CLS), instantaneous variation state switching (<50ms)
**Constraints**:
- Real-time VPS live-sync guard: Changes MUST be syntax-clean and atomic to prevent site crashes.
- Zero external CDNs: All styles, scripts, and fonts remain 100% self-hosted in `assets/`.
- 100% Persian (Farsi) localization: RTL alignment, Persian terminology ("ناموجود", etc.).
- Japandi aesthetic compliance: Muted luxury palette using `:root` CSS variables.
- WooCommerce checkout & hook preservation: Cart fragments and payment pipelines untouched.
**Scale/Scope**: Impacts all product loop views, homepage carousels, and single product views across mobile and desktop.

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle / Gate | Compliance Status | Assessment / Safeguards |
|------------------|-------------------|-------------------------|
| **I. Production Precision & Live-Sync Guard** | **PASS** | Modifications are contained to `style.css`, `functions.php`, and `front-page.php`. Code will be verified for syntax and balanced closures prior to saving. |
| **II. 100% Persian-First Localization** | **PASS** | Uses standard Persian text "ناموجود" for all badges, prices, and button replacements. Respects RTL flow. |
| **III. Strict Self-Hosting & Zero-CDN** | **PASS** | No external assets, CDN libraries, or remote scripts introduced. Uses pure CSS and existing local jQuery/GSAP scripts. |
| **IV. Theme Aesthetic Integrity (Japandi)** | **PASS** | Badges and indicators use existing palette variables (`--color-panel`, `--color-border`, `--radius-sm`) and typography (`IranYekanX`). |
| **V. E-Commerce Preservation** | **PASS** | Standard WooCommerce hooks (`woocommerce_before_shop_loop_item_title`, `woocommerce_get_price_html`) are utilized without stripping template actions or breaking AJAX cart handling. |

## Project Structure

### Documentation (this feature)

```text
specs/001-stock-badge-gallery-fix/
├── plan.md              # This file
├── research.md          # Phase 0 architectural analysis
├── data-model.md        # Phase 1 stock & layout state specifications
├── quickstart.md        # Phase 1 end-to-end verification guide
├── contracts/
│   └── ui-contracts.md  # Phase 1 UI class & markup specifications
└── checklists/
    └── requirements.md  # Specification quality checklist
```

### Source Code (repository root)

```text
# Theme Root Directory (H:/Work/Website/golkhane-store/theme)
├── style.css            # [MODIFY] Gallery containment CSS & .product-badge--outofstock, .swatch-outofstock styles
├── functions.php        # [MODIFY] Add woocommerce_get_price_html filter, shop loop badge hook, swatch bridge out-of-stock handler
└── front-page.php       # [MODIFY] Update homepage product carousel loops (Suggested & New Arrivals) for out-of-stock badge & price
```

**Structure Decision**: Monolithic WordPress theme architecture. Changes are localized to the active stylesheet (`style.css`), theme logic (`functions.php`), and homepage template (`front-page.php`).

## Complexity Tracking

*No constitution violations or unwarranted architectural complexity introduced.*

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| *None*    | *N/A*      | *N/A*                               |
