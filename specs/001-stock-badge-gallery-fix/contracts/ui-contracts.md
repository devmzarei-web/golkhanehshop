# UI & Component Contracts: Out-of-Stock UX & Mobile Gallery

**Feature**: `001-stock-badge-gallery-fix` | **Date**: 2026-09-18

## 1. Product Card Badge Contract

### Class Name: `.product-badge--outofstock`
- **Selector**: `.product-badge.product-badge--outofstock`
- **Location**: Pinned to top-right of product card in RTL: `top: 0.5rem; right: 0.5rem;`
- **Visuals**:
  - `background`: `#7f8c8d` (Slate Neutral, adhering to Japandi muted aesthetic)
  - `color`: `#ffffff`
  - `font-family`: `IranYekanX`, sans-serif
  - `font-size`: `0.75rem`
  - `font-weight`: `700`
  - `padding`: `0.25rem 0.65rem`
  - `border-radius`: `var(--radius-sm)`
  - `z-index`: `3`
- **Markup**:
  ```html
  <span class="product-badge product-badge--outofstock">ناموجود</span>
  ```

### Card State Modifier: `.is-out-of-stock`
- **Selector**: `.product-card.is-out-of-stock`, `li.product.outofstock`
- **Effects**:
  - Main product image: `filter: grayscale(35%); opacity: 0.85;`
  - Price text: replaced with `<span class="price-outofstock">ناموجود</span>`
  - Cart action button:
    ```html
    <span class="product-card-cart-btn disabled" aria-disabled="true" title="این کالا ناموجود است">
      <svg ...></svg>
    </span>
    ```

---

## 2. Single Product Stock Contract

### Price Area: `.product-price-box` & `.sticky-price`
- When item or selected variation is out of stock:
  ```html
  <span class="price-outofstock">ناموجود</span>
  ```
- CSS:
  - `color`: `#888888`
  - `font-size`: `1.05rem`
  - `font-weight`: `700`

### Swatch Out-of-Stock Indicator: `.swatch-outofstock`
- Selector: `.swatch-color-circle.swatch-outofstock`, `.swatch-text-pill.swatch-outofstock`
- CSS Properties:
  - `opacity`: `0.4`
  - `cursor`: `pointer`
  - Strike pseudo-element:
    ```css
    .swatch-color-circle.swatch-outofstock::after {
      content: "";
      position: absolute;
      top: 50%;
      left: -2px;
      right: -2px;
      height: 2px;
      background: #d35400;
      transform: rotate(-45deg);
      pointer-events: none;
    }
    ```

### Buttons: `#triggerMobileBuy` & `.single_add_to_cart_button`
- When out of stock:
  - Text: `ناموجود`
  - Attributes: `disabled="disabled"`, `aria-disabled="true"`
  - CSS: `opacity: 0.6 !important; cursor: not-allowed !important; background: #888888 !important; pointer-events: none;`

---

## 3. Mobile Product Gallery Viewport Contract

### Viewport: `@media (max-width: 992px)`

#### Container: `.product-gallery-custom`
```css
.product-gallery-custom {
  width: 100% !important;
  max-width: 100% !important;
  min-width: 0 !important;
  overflow: hidden !important;
  box-sizing: border-box !important;
}
```

#### Strip: `.thumbnail-row`
```css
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
.thumbnail-row::-webkit-scrollbar {
  display: none !important;
}
```

#### Thumbnails: `.gallery-thumb`
```css
.gallery-thumb {
  width: 60px !important;
  height: 60px !important;
  flex-shrink: 0 !important;
  box-sizing: border-box !important;
}
```
