# Tasks: Out-of-Stock Indicators & Mobile Product Gallery Containment

**Input**: Design artifacts from `specs/001-stock-badge-gallery-fix/` (`spec.md`, `plan.md`, `research.md`, `data-model.md`, `contracts/ui-contracts.md`, `quickstart.md`)
**Branch**: `001-stock-badge-gallery-fix`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Verification and environment safety setup prior to live production edits

- [X] T001 Verify git working directory status and create clean backup restore points in style.css, functions.php, and front-page.php

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core CSS classes and central PHP price filtering required across all user stories

**⚠️ CRITICAL**: Must be completed before User Story implementation to ensure consistent styling and pricing behavior

- [X] T002 Add out-of-stock CSS definitions (.product-badge--outofstock, .is-out-of-stock, .price-outofstock, and .swatch-outofstock) to style.css
- [X] T003 Implement universal out-of-stock price filter via woocommerce_get_price_html filter hook in functions.php

**Checkpoint**: Core badge styles and central price filter ready; user story implementation can now begin.

---

## Phase 3: User Story 1 - Immediate Out-of-Stock Status on Product Listings (Priority: P1) 🎯 MVP

**Goal**: Display clear "ناموجود" badge, hide numerical price (replacing with "ناموجود"), and disable direct cart buttons on all out-of-stock items in catalog archives, search results, and homepage carousels.

**Independent Test**: Navigate to `/shop` and homepage `/`; verify out-of-stock cards visibly display the "ناموجود" badge, hide numerical price in Tomans, and disable direct add-to-cart actions.

### Implementation for User Story 1

- [X] T004 [US1] Add catalog archive badge hook woocommerce_before_shop_loop_item_title for out-of-stock products in functions.php
- [X] T005 [US1] Update Suggested Products carousel loop in front-page.php to display out-of-stock badge and disable direct cart action
- [X] T006 [US1] Update New Arrivals and Sale carousel loops in front-page.php to display out-of-stock badge and disable direct cart action

**Checkpoint**: User Story 1 is fully functional and independently testable across the shop archive and homepage.

---

## Phase 4: User Story 2 - Mobile Product Gallery Strict Frame Containment (Priority: P1)

**Goal**: Ensure product gallery and thumbnail row stay strictly within the mobile viewport without overflowing or clipping off-screen to the left in RTL, regardless of thumbnail count (e.g. 7+ thumbnails).

**Independent Test**: Open product page of the 8-image carpet product (*پادری ماکارونی پرز کوتاه ۴۰*۶۰ در ۵ رنگ*) on mobile (360px–414px); verify 0 horizontal scroll, main image fully inside frame, zoom badge visible at left: 12px, and thumbnail strip swipeable horizontally.

### Implementation for User Story 2

- [X] T007 [US2] Apply strict mobile width containment (min-width: 0, max-width: 100%, overflow: hidden) to .product-gallery-custom in style.css
- [X] T008 [US2] Configure touch-scrolling containment and flex-shrink: 0 on .thumbnail-row and .gallery-thumb in style.css
- [X] T009 [US2] Verify and adjust mobile container .product-main-grid containment and padding in style.css

**Checkpoint**: User Story 2 is fully functional; mobile single product pages never experience horizontal blowout.

---

## Phase 5: User Story 3 - Synchronized Stock State on Single Product & Sticky Buy Bar (Priority: P2)

**Goal**: Synchronize single product buy box and mobile sticky purchase bar to reflect out-of-stock state ("ناموجود" and disabled), and visually indicate out-of-stock variations on swatches.

**Independent Test**: Open an out-of-stock product or choose an out-of-stock variation on mobile; verify sticky buy bar shows "ناموجود" and is disabled, and swatches show dimmed opacity with diagonal strike line.

### Implementation for User Story 3

- [X] T010 [US3] Update renderSwatches() in functions.php to detect out-of-stock variations from product data and apply .swatch-outofstock class
- [X] T011 [US3] Update found_variation and reset_data event handlers in functions.php to synchronize #mobileStickyBuyBar and main submit button
- [X] T012 [US3] Add out-of-stock initial state handler in single-product.php to disable mobile sticky bar for out-of-stock simple products

**Checkpoint**: All three user stories are complete and operational.

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: End-to-end verification, responsive QA, and live production stability checks

- [X] T013 Execute full verification scenarios from quickstart.md across mobile and desktop
- [X] T014 Perform final static syntax review and browser console inspection to guarantee VPS live-sync stability
- [X] T015 Clean sale price output: remove verbose screen-reader labels ("قیمت اصلی... / قیمت فعلی...") and maintain clean strikethrough del and accent ins price display in functions.php and style.css

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: Completed.
- **Foundational (Phase 2)**: Completed.
- **User Story 1 (Phase 3)**: Completed.
- **User Story 2 (Phase 4)**: Completed.
- **User Story 3 (Phase 5)**: Completed.
- **Polish (Phase 6)**: Completed.

### User Story Dependencies

- **US1 (P1)**: Independent of US2 and US3.
- **US2 (P1)**: Independent of US1 and US3 (CSS layout focus).
- **US3 (P2)**: Builds upon stock conventions established in Foundational and US1.

### Parallel Opportunities

- T005 and T006 were executed in `front-page.php`.
- T007, T008, and T009 were applied in `style.css`.
- US1 and US2 were developed cleanly without conflicts.

---

## Implementation Strategy

### MVP First (User Story 1 Only)
1. Complete Phase 1 (Setup) and Phase 2 (Foundational CSS + Price filter).
2. Complete Phase 3 (User Story 1: Catalog & Homepage Badges).
3. Validate User Story 1 in browser.

### Incremental Delivery
1. Added User Story 2: Mobile gallery flexbox containment fix. Instantly resolves the 8-image carpet product layout issue.
2. Added User Story 3: Swatch bridge & mobile sticky bar synchronization.
3. Completed Phase 6: Full verification per `quickstart.md`.
