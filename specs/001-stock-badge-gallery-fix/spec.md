# Feature Specification: Out-of-Stock Indicators & Mobile Product Gallery Containment

**Feature Branch**: `001-stock-badge-gallery-fix`

**Created**: 2026-09-18

**Status**: Draft

**Input**: User description: "when an item is selected as out of stock, the front end does not show it of the bat and the user has to enter the product page that already shows price then inside see out of stock this is bad ux check the code base and see what is the best way to implement such feature also for the refrence image this is the only product that in mobile view the image box becomes like that and goes out of frame"

## Clarifications

### Session 2026-09-18
- Q: When a product is marked as out of stock, how should its price be displayed on catalog cards, carousels, and the single-product buy box? → A: Option B: Hide the numerical price entirely and display only "ناموجود" in the price area.
- Q: On the single-product page, how should out-of-stock variation swatches (e.g., unavailable colors or sizes) appear to the customer before being tapped? → A: Option A: Keep out-of-stock swatches selectable with dimmed opacity (0.4) and a subtle diagonal strike indicator; tapping them updates the preview image and shows "ناموجود" in the buy box.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Immediate Out-of-Stock Status on Product Listings (Priority: P1)

As a shopper browsing the catalog, category pages, search results, or home page curated carousels, I want to immediately see whether an item is out of stock before clicking it, so that I do not waste time opening product pages only to discover that the item cannot be purchased.

**Why this priority**: Displaying out-of-stock items without badges creates friction and frustration. Shoppers expect instant visual cues (such as a clear "ناموجود" label, hidden price, and disabled add-to-cart buttons) in accordance with standard Iranian e-commerce expectations.

**Independent Test**: Can be verified by viewing any out-of-stock product on the shop archive, category page, and homepage carousels; the item card must visibly display the Persian "ناموجود" badge, hide the numerical price, dim non-active actions, and prevent erroneous add-to-cart attempts directly from the card.

**Acceptance Scenarios**:

1. **Given** a product whose inventory status is marked as out of stock, **When** a shopper views the shop catalog, category archive, search results, or homepage product carousel, **Then** an unambiguous "ناموجود" (Out of Stock) badge is visibly displayed over the product card.
2. **Given** an out-of-stock product displayed in a product grid or carousel, **When** the shopper inspects the card's pricing and action area, **Then** the numerical price is hidden and replaced by "ناموجود", and any direct "افزودن به سبد خرید" (Add to Cart) action is disabled, while still allowing the user to click into the product page to view full details and images.
3. **Given** an in-stock product, **When** viewed on the catalog or carousels, **Then** it continues to show standard promotional badges ("جدید", "تخفیف", "پیشنهادی"), numerical price in Tomans, and normal purchasing options without disruption.

---

### User Story 2 - Mobile Product Gallery Strict Frame Containment (Priority: P1)

As a mobile shopper viewing a product with extensive gallery photos (such as products with 7 or more images), I want the image gallery and thumbnails to fit neatly within the mobile viewport without overflowing or pushing the layout off-screen, so that I can comfortably inspect product photos without distorted, horizontal-breaking views.

**Why this priority**: When a product has numerous gallery thumbnails, the mobile layout currently extends beyond the screen boundary and overflows to the left in RTL, clipping the main image and zoom controls off-screen. This severely degrades mobile shopping and breaks the luxury visual presentation.

**Independent Test**: Can be verified by opening the single product page of any product with 5 to 10 gallery photos on a mobile screen (320px to 420px width); the main image, zoom icon, and thumbnail row must remain strictly within screen margins without any horizontal page shaking or content clipping.

**Acceptance Scenarios**:

1. **Given** a product with a large number of gallery images (7+ thumbnails), **When** loaded on any mobile viewport (320px to 480px), **Then** the main image box and zoom control stay completely within screen boundaries without clipping off the left or right edges.
2. **Given** a mobile screen viewing the product gallery, **When** examining the thumbnail row below the main image, **Then** thumbnails remain scrollable horizontally within the screen container without stretching the outer page width or causing horizontal window overflow.
3. **Given** a shopper tapping on any thumbnail in the gallery row, **When** tapped, **Then** the main preview image updates cleanly with active indicator highlights while maintaining its responsive aspect ratio.

---

### User Story 3 - Synchronized Stock State on Single Product & Sticky Buy Bar (Priority: P2)

As a shopper on a product page (especially on mobile), I want the primary purchase section, variation options, and bottom sticky purchase bar to immediately reflect stock availability, so that I never see contradictory or misleading "افزودن به سبد خرید" buttons or prices for unavailable items.

**Why this priority**: Currently, the mobile sticky bar can show an active purchase button even when a product or chosen variation is unavailable. Synchronizing stock states guarantees reliable user communication.

**Independent Test**: Can be verified by opening an out-of-stock single product or selecting an out-of-stock variation on mobile; the sticky purchase button must switch to a disabled "ناموجود" state and prevent checkout initiation, and the price area should reflect the out-of-stock status.

**Acceptance Scenarios**:

1. **Given** a single product page for an out-of-stock item, **When** viewed on mobile or desktop, **Then** the main price and mobile sticky buy bar hide the numerical price, display "ناموجود", and present a disabled action instead of the active "افزودن به سبد خرید" button.
2. **Given** a variable product where specific options or color swatches are out of stock, **When** the shopper selects an unavailable option, **Then** the purchase button and sticky bar immediately update to reflect the "ناموجود" state, and the numerical price is replaced by the "ناموجود" notice.
3. **Given** a variable product with multiple swatches, **When** options are rendered, **Then** out-of-stock swatches are visibly distinguished with dimmed opacity and a diagonal strike indicator, while remaining selectable so tapping them updates the preview photo and presents the disabled "ناموجود" state in the buy box.

---

### Edge Cases

- **Products with Mixed Variation Stock**: A variable product where some colors/sizes are in stock and others are out of stock: The catalog card must remain browsable as in-stock (displaying starting price or "موجود"), but individual option selections inside the product page must clearly reflect their distinct stock status and replace the price with "ناموجود" when an out-of-stock option is chosen.
- **Products Entirely Out of Stock**: A variable product where all variations are out of stock: The catalog card must display the "ناموجود" badge and hide the price identically to simple out-of-stock products.
- **Extremely Narrow Mobile Devices (320px - 360px)**: The gallery and thumbnails must adapt gracefully with touch-friendly swipe scrolling without any visual cutoffs or layout overflow.
- **Persian Text Alignment (RTL)**: In Right-to-Left orientation, badges must pin correctly to the top-right corner of cards, and thumbnail lists must scroll naturally from right to left without shifting parent elements outside the viewport.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST evaluate the real-time inventory status of every product displayed in catalog archives, category pages, search results, and homepage product loops.
- **FR-002**: The system MUST display a distinct Persian "ناموجود" (Out of Stock) badge on product cards whenever a product is not purchasable due to zero stock.
- **FR-003**: The system MUST prevent direct "افزودن به سبد خرید" actions on product cards for out-of-stock items, replacing or disabling the cart action with an informational out-of-stock notice while preserving the product link for reading details.
- **FR-004**: The system MUST apply consistent visual styling (such as subtle desaturation or lowered card opacity) to out-of-stock cards to provide instant visual distinction without breaking aesthetic uniformity.
- **FR-005**: On mobile viewports, the single-product gallery container MUST enforce strict width containment so that any quantity of gallery thumbnails (from 1 to 20+) never causes horizontal layout stretching or parent overflow.
- **FR-006**: On mobile viewports, the main product image and overlay controls (e.g. zoom button) MUST remain fully visible within the screen frame with consistent padding on both sides.
- **FR-007**: The single-product mobile sticky purchase bar MUST observe product and variation stock state, disabling the button and displaying "ناموجود" when the item cannot be purchased.
- **FR-008**: For variable products, the interface MUST visually distinguish out-of-stock swatches upfront (via dimmed opacity and a diagonal strike indicator) while allowing selection to view the variation image and confirming the "ناموجود" state.
- **FR-009**: All customer-facing messages and labels relating to stock and availability MUST be in Persian (Farsi) conforming to project localization principles.
- **FR-010**: The system MUST hide the numerical price for out-of-stock products across product cards, carousels, and single-product buy areas, displaying only "ناموجود" in the pricing/status position.

### Key Entities

- **Product Card**: The reusable UI representation of a product across catalog loops, search results, and carousels; includes thumbnail gallery, title, category meta, price, stock badge, and action trigger.
- **Stock State**: The inventory condition of a product or product variation, categorized as in-stock (`instock`), out-of-stock (`outofstock`), or on-backorder (`onbackorder`).
- **Product Gallery**: The single product visual showcase comprising the primary responsive viewport image, interactive zoom overlay, and the horizontal thumbnail navigation strip.
- **Mobile Sticky Purchase Bar**: The fixed bottom action bar on mobile viewports providing quick access to product title, price, and cart submission.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of out-of-stock products display a visible "ناموجود" badge on catalog listings, search pages, and homepage carousels without requiring the user to navigate to the single product page.
- **SC-002**: 0 horizontal overflow or layout breakage across all single product pages on mobile viewports (tested from 320px to 480px width), regardless of thumbnail count (e.g. 7+ photos).
- **SC-003**: 100% of out-of-stock single product pages and out-of-stock variation selections display a disabled "ناموجود" action and hidden numerical price on both desktop and the mobile sticky buy bar.
- **SC-004**: Zero unintended additions of out-of-stock items to the cart from product cards or single product triggers.
- **SC-005**: Zero external network requests or third-party CDN dependencies introduced by the indicators or gallery styling.

## Assumptions

- Standard WooCommerce inventory management (`_stock_status`) is used by the store administrator to mark products as in-stock or out-of-stock.
- Out-of-stock products should remain visible on the site (not hidden completely by WooCommerce catalog settings), allowing shoppers to view specifications and request restocks.
- The existing Japandi color palette and Persian typography (`IranYekanX`, `Morabba`) will be used for all new badges and indicators.
- Live synchronization to the VPS is active, requiring all code additions to be syntax-verified and fully backwards-compatible prior to deployment.
