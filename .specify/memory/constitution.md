<!--
SYNC IMPACT REPORT
==================
Version Change: 0.0.0 (Template) -> 1.0.0 (Initial Ratification)

Modified Principles:
- [PRINCIPLE_1_NAME] -> I. Production Precision & Live-Sync Guard (NON-NEGOTIABLE)
- [PRINCIPLE_2_NAME] -> II. 100% Persian-First Localization & Iranian E-Commerce Standards
- [PRINCIPLE_3_NAME] -> III. Strict Self-Hosting & Zero-CDN Policy
- [PRINCIPLE_4_NAME] -> IV. Theme Aesthetic Integrity (Japandi Luxury & Minimalist Warmth)
- [PRINCIPLE_5_NAME] -> V. E-Commerce & Transactional Flow Preservation

Added Sections:
- Technical Architecture & Performance Constraints (formerly [SECTION_2_NAME])
- Development Workflow & Live-Sync Quality Gates (formerly [SECTION_3_NAME])

Removed Sections:
- None

Follow-up TODOs:
- None
-->

# Golkhane Luxury Decor Constitution

## Core Principles

### I. Production Precision & Live-Sync Guard (NON-NEGOTIABLE)
The local theme workspace automatically synchronizes directly with the live VPS directory of
`Golkhanehshop.ir`. Every file change is instantly deployed to the active production website.
- All code modifications MUST be surgically precise, atomic, and thoroughly checked before saving.
- Developers and agents MUST NEVER perform speculative edits or unvalidated syntax tests directly on
  synced files.
- Syntax errors (such as unclosed PHP brackets, missing semicolons, or invalid function calls) causing
  PHP fatal errors or White Screen of Death (WSOD) are strictly unacceptable.
- Multi-step or high-risk refactoring MUST be tested in isolated environments or behind strict feature
  guards before touching active template files (`functions.php`, `header.php`, `single-product.php`).
*Rationale: Live synchronization leaves no margin for runtime failures. Site uptime and visual stability
are the top operational requirements.*

### II. 100% Persian-First Localization & Iranian E-Commerce Standards
Golkhanehshop.ir is dedicated exclusively to the Iranian market and Persian-speaking clientele.
- All user-facing text, button labels, notifications, modals, error messages, and meta descriptions
  MUST be in fluent, grammatically correct Persian (Farsi).
- Layouts and typography MUST strictly adhere to Right-to-Left (RTL) reading flow and alignment.
- Pricing MUST display in standard Iranian e-commerce currency units (تومان / Tomans or ریال / Rials)
  with localized Persian numerals (`۰-۹`) formatted consistently.
- All dynamic and template text in PHP MUST use standard WordPress internationalization functions
  (`__()`, `_e()`, `esc_html__()`, `esc_attr__()`) using the text domain `luxury-decor`.
- Hardcoded English copy in customer-facing templates is strictly prohibited.
*Rationale: Preserving full Persian cultural and linguistic integrity builds customer trust and maintains
a seamless luxury shopping experience.*

### III. Strict Self-Hosting & Zero-CDN Policy
External third-party CDNs are vulnerable to national intranet disruptions, international sanctions,
and ISP-level DNS filtering across Iran.
- Theme assets MUST NOT depend on external CDNs (such as Google Fonts, CDNJS, jsDelivr, unpkg, or
  Cloudflare CDN).
- All fonts (IranYekanX, Morabba), CSS stylesheets, JavaScript libraries (GSAP, ScrollTrigger,
  Swiper), and SVG icons MUST be hosted locally within `assets/fonts/`, `assets/css/`, `assets/js/`,
  and `assets/images/`.
- External `<link>` or `<script>` tags pointing to remote domains, as well as CSS `@import` rules
  referencing external CDNs, are strictly forbidden.
*Rationale: Local self-hosting ensures 100% asset availability, immunity to foreign network outages,
and predictable loading speeds for domestic users.*

### IV. Theme Aesthetic Integrity (Japandi Luxury & Minimalist Warmth)
The visual identity of Golkhane Luxury Decor embodies Japandi elegance—combining Japanese minimalism
with Scandinavian warmth and functional craftsmanship.
- All interface components, banners, product cards, and editorial layouts MUST conform to the
  established theme design language and color palette.
- Styling MUST strictly utilize CSS custom properties defined in `:root` (including `--color-bg`,
  `--color-panel`, `--color-panel-dark`, `--color-accent`, `--color-accent-hover`, and `--color-gold`).
  Arbitrary off-palette color values are prohibited.
- Font pairings MUST remain consistent: `Morabba` for prominent headlines and luxury callouts, and
  `IranYekanX` for body copy, UI navigation, and product metadata.
- Layouts MUST maintain balanced density, generous whitespace, fluid responsiveness, and subtle
  micro-interactions without visual noise.
*Rationale: Golkhaneh is positioned as a high-end luxury brand. Design inconsistencies or generic styling
erode brand prestige and conversion.*

### V. E-Commerce & Transactional Flow Preservation
Golkhanehshop.ir is a commercial retail business powered by WooCommerce.
- The transactional purchasing funnel (catalog browsing, single-product attribute selection,
  add-to-cart, mini-cart updates, checkout processing, payment gateway redirection, order confirmation,
  and user account dashboards) MUST remain intact and fully functional.
- Standard WooCommerce hooks (`woocommerce_before_main_content`, `woocommerce_single_product_summary`,
  `woocommerce_after_shop_loop_item`, etc.) and filters MUST be preserved in custom templates.
- Custom templates and scripts MUST NOT break WooCommerce AJAX fragments (`wc-cart-fragments`) or
  interfere with Iranian payment gateway postbacks (ZarinPal, Mellat, etc.).
- Performance optimizations MUST prioritize reducing checkout friction and improving mobile purchasing
  flows.
*Rationale: Any disruption in the shopping and payment pipeline directly causes lost revenue and customer
dissatisfaction.*

## Technical Architecture & Performance Constraints

- **Platform & Stack**: WordPress 6+, WooCommerce 8+, PHP 8.x, clean modular CSS, and modern Vanilla
  JavaScript / GSAP.
- **Asset Registration**: All styles and scripts MUST be registered via `inc/enqueue.php` hooked to
  `wp_enqueue_scripts` with accurate version numbers for browser cache invalidation.
- **Database & Query Hygiene**: Database queries in templates MUST use `WP_Query` or `wc_get_products()`
  with explicit pagination and field constraints. Unindexed meta queries and raw SQL in templates are
  prohibited.
- **Security & Sanitization**: All user inputs and AJAX actions MUST use WordPress security nonces,
  appropriate capability checks (`current_user_can`), and standard sanitization functions
  (`sanitize_text_field`, `esc_html`, `esc_attr`, `wp_unslash`).

## Development Workflow & Live-Sync Quality Gates

- **Pre-Save Static Inspection**: Every PHP, CSS, or JS file MUST undergo static code review prior to
  saving to ensure syntax validity, matching braces, valid quotes, and proper tag closures.
- **Atomic Modifications**: Edits MUST be small, cohesive, and targeted to one feature or fix at a time.
  Monolithic multi-file changes across critical paths are forbidden.
- **Immediate Rollback Readiness**: Before modifying sensitive files (`functions.php`, `header.php`,
  `footer.php`), maintain clean git state or verified backup points for instantaneous rollback.
- **Verification Checklist**: After applying changes, verify:
  1. Site renders without PHP errors, warnings, or broken markup.
  2. Responsive design holds across mobile (320px+), tablet, and desktop viewports.
  3. Farsi typography and RTL layout render accurately.
  4. Developer console is clean (0 network 404s, 0 JavaScript errors).
  5. WooCommerce shopping flow and navigation operate smoothly.

## Governance

This Constitution serves as the supreme architectural and operational standard for Golkhane Luxury
Decor (`Golkhanehshop.ir`).
- **Supremacy**: All feature specifications, design plans, and code implementations MUST comply with the
  core principles and technical constraints outlined herein.
- **Amendment Procedure**: Amendments require explicit justification, testing evaluation, and consensus.
  Proposed changes must be documented in a dedicated revision review.
- **Versioning Policy**: Follows semantic versioning (`MAJOR.MINOR.PATCH`):
  - *MAJOR*: Incompatible governance shifts, architectural overhauls, or removal of core principles.
  - *MINOR*: Addition of new principles, new quality gates, or materially expanded guidelines.
  - *PATCH*: Non-semantic wording adjustments, clarifications, and typographical corrections.
- **Compliance Review**: All Pull Requests, agent workflows, and Spec Kit tasks MUST be evaluated
  against this constitution prior to code execution.

**Version**: 1.0.0 | **Ratified**: 2026-09-18 | **Last Amended**: 2026-09-18
