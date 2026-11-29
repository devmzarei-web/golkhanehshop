# Data Model & State Specifications: Out-of-Stock UX & Mobile Gallery

**Feature**: `001-stock-badge-gallery-fix` | **Date**: 2026-09-18

## 1. Product Stock State Model

The stock status representation relies on WooCommerce core data structures extended with frontend state properties.

### Entity: Product Stock Representation
- **ID**: `product_id` (Integer)
- **Type**: `simple` | `variable` | `variation`
- **Stock Status**: `instock` | `outofstock` | `onbackorder` (Derived from WooCommerce postmeta `_stock_status`)
- **Stock Quantity**: Integer or Null (Derived from `_stock`)
- **Is Purchasable**: Boolean (`$product->is_purchasable() && $product->is_in_stock()`)

### State Transitions (Frontend Display)

| Initial State | Event / Trigger | Target Display State | UI Representation |
|---------------|-----------------|----------------------|-------------------|
| Simple Product: `outofstock` | Page/Loop Render | Out of Stock Card | Badge: "ناموجود", Price: "ناموجود", Image dimmed, Cart action disabled |
| Variable Product: All variations `outofstock` | Page/Loop Render | Out of Stock Card | Badge: "ناموجود", Price: "ناموجود", Image dimmed, Direct cart button disabled |
| Variable Product: Mixed stock | Page/Loop Render | In Stock Card | Normal promotion badge, Normal starting price, Card links to product page |
| Variable Product: On Single Page | Variation Swatch Render | Swatch Visual State | If all variations for attribute value are `outofstock`: `.swatch-outofstock` (opacity 0.4, strike line) |
| Variable Product: Single Page | Swatch Clicked (Out-of-Stock Variation) | Selected Out-of-Stock State | Main price: "ناموجود", Sticky price: "ناموجود", Desktop/Sticky buy buttons: "ناموجود" & disabled |
| Variable Product: Single Page | Swatch Clicked (In-Stock Variation) | Selected In-Stock State | Main price: Variation price, Sticky price: Variation price, Buy buttons: "افزودن به سبد خرید" & enabled |
| Variable Product: Single Page | Variation Deselected / Reset | Neutral State | Base price restored, Buy buttons enabled with variation prompt warning |

---

## 2. Product Gallery Layout State Model

### Entity: Single Product Gallery Container
- **Main Viewport Image**:
  - `aspect-ratio`: `1 / 1`
  - `object-fit`: `cover`
  - `width`: `100%`
  - `max-width`: `100%`
  - `min-width`: `0`
- **Gallery Thumbnails Strip**:
  - `overflow-x`: `auto`
  - `overflow-y`: `hidden`
  - `flex-direction`: `row`
  - `width`: `100%`
  - `max-width`: `100%`
  - `min-width`: `0`
- **Thumbnail Item**:
  - `width`: `60px`
  - `height`: `60px`
  - `flex-shrink`: `0` (Prevents thumbnail distortion while maintaining horizontal swipe)
