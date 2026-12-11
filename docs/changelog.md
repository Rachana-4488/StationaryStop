# Changelog

All notable changes to this project are recorded here. Format based on [Keep a Changelog](https://keepachangelog.com/).

## [Unreleased]

## 2026-12-12

### Added

- Kadence theme (free) installed and activated; Shopire kept installed and inactive as a fallback.
- Top-level product categories **Stationery** and **Sports**; existing stationery categories moved under Stationery (names and slugs unchanged).
- Sports sub-categories **Cricket**, **Football** and **Fitness**.
- Eight fictional, clearly labelled DEMO products (five stationery, three sports) with INR prices and illustrated images.
- Homepage built on the existing Home page with Gutenberg core blocks: hero, trust strip, department cards, product rows and call to action.
- Header (demo notice bar, logo, "Main Navigation" menu, search, My Account, cart) and four-column footer built with core blocks.
- Consistent colour palette, typography, buttons and WooCommerce shop layout (4 / 3 / 2 columns, visible Add to cart).
- Git repository connected to the LocalWP site folder (`app/public`) and the GitHub `main` branch.

### Changed

- Site title corrected from "StaionaryStop" to **StationeryStop**.
- README and documentation updated to reflect the completed storefront foundation.

### Deactivated (not deleted, settings kept)

- Reddit for WooCommerce and Snapchat for WooCommerce (JavaScript errors on every page, no active campaigns needed for the demo).
- Fable Extra (Shopire companion; only needed by Shopire's compare and wishlist features).

## 2026-12-11

### Added

- Allowlist `.gitignore` that tracks only project documentation and our own custom theme, plugin and mu-plugins.
- `README.md` and `docs/` (project brief, roadmap, changelog, setup instructions).
- Public GitHub repository `StationaryStop` with `main` pushed.
