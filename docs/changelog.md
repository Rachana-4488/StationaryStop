# Changelog

All notable changes to this project are recorded here. Format based on [Keep a Changelog](https://keepachangelog.com/).

## [Unreleased]

## 2026-12-17 (Day 1: approved cosmetic fixes D1 and D2)

A database backup was taken first (kept locally, outside Git).

### Fixed

- **D1, header cart count on the block Cart page:** the Kadence header count only updated after a page reload. The new must-use plugin `wp-content/mu-plugins/stationerystop-header-cart-count.php` adds a small script that loads on the Cart page only. It reads the item count from WooCommerce's cart data store and updates the header number. It changes no cart data, makes no extra requests and does not reload the page.
- **D2, mobile checkout "Edit" link:** the link wrapped onto two lines ("Edi" / "t") at 390 px. One CSS rule was added to the Customizer's Additional CSS, which is stored in the database rather than in Git:
  `.wc-block-components-address-card__edit{white-space:nowrap;flex-shrink:0;}`

### Verified

- **Header count:** follows quantity +/− and item removal on desktop and mobile, including down to 0 when the cart is emptied. It also matches after a reload.
- **Totals:** unchanged and correct.
- **Checkout:** Edit shows on one line at 390 px and 1440 px; shipping, totals and the demo payment options are unchanged.
- **Errors:** no console errors.
- **Orders:** none placed.

## 2026-12-17 (Day 1, Session 2: local HTTPS certificate and checkout verification, complete)

- **Problem:** LocalWP's certificate for `stationarystop.local` had no macOS trust setting and is a CA-type certificate, so Chrome blocked the HTTPS Checkout and My Account pages (`ERR_CERT_AUTHORITY_INVALID`).
- **Fix:** it was replaced with a website-only certificate (CA:FALSE, valid until 20 March 2029). The owner trusted it for SSL in the System keychain. LocalWP's original certificate is backed up locally in `backups/ssl-2026-12-16-localwp-original/`, outside Git.
- **Verified in normal Chrome (no bypass flags), desktop and mobile:**
  - Cart to Checkout, Checkout and My Account load over HTTPS (TLS 1.3).
  - No certificate warnings, no mixed content, no console errors.
  - No order was placed.
- **Unchanged:** no WordPress or WooCommerce settings. Force secure checkout stays on. See "Local HTTPS certificate" in `docs/setup-instructions.md`, including the warning about LocalWP's Trust button.

## 2026-12-16 (Day 1, Session 1: final content and branding audit, complete)

The audit covered 32 pages: home, shop, all category pages, all 8 products, About, Contact, FAQ, the policy and terms pages, and cart. Result: **pass**. There are no old brand references, misspellings or placeholder text, and the demo notices are consistent. A database backup was taken before the corrections (kept locally, not in Git).

### Changed (approved corrections)

- **Homepage hero line:** "Stationery & Sports · Delivered across India" is now "Stationery & Sports · Demo store for India".
- **Main navigation:** the empty **Office** item was removed from the Stationery submenu. The Office category itself and its slug are unchanged.
- **Category name:** "Art And Craft" is now "Art and Craft". The slug `art_craft` and the parent (Stationery) are unchanged.
- **Shipping Policy address:** `/sample-page/` is now `/shipping-policy/`. Every internal link was updated: the Contact, FAQ and Terms pages, the footer block, the footer menu (follows automatically) and an unused block-navigation entry. No internal link points to the old address.
- **Site tagline (homepage browser title):** "Stationery Destination" is now "Stationery & Sports, Demo Store".

### Verified

- All internal links return 200, except "My account". That link redirects to https, which has the known LocalWP certificate issue and is left for Session 2.
- Homepage checked at 1440 px (desktop) and 390 px (mobile), including the mobile menu, which now shows School, Books and Art and Craft under Stationery.
- Products, orders, stock, coupon usage, shipping zones, payment methods, tax and secure-checkout settings are unchanged.

## 2026-12-16 (Session 13 follow-up: homepage trust strip)

A database backup was taken before the change (kept locally, not in Git).

### Changed

- The homepage trust-strip headings now read **"Demo shipping rates displayed"**, **"Demo refund policy"** and **"Demo payment options"**. The existing icons, styling, spacing and column layout are unchanged.
- The second-line claims under each heading were removed, because they implied real delivery, returns and online payments: "Across major Indian cities", "7-day hassle-free returns" and "UPI, cards and wallets".

### Verified

- Desktop, 1440 px wide: three columns, each heading on one line, no horizontal scrolling.
- Mobile, 390 px wide: headings stack and stay centred, no horizontal scrolling.
- The removed phrases no longer appear on the homepage.

### Portfolio screenshots (stored locally outside the repository, not in Git)

- Retaken: `portfolio-assets/screenshots/01-storefront-desktop/01-homepage-desktop.png` and `02-storefront-mobile/02-homepage-mobile.png`.
- The previous versions are kept in `portfolio-assets/screenshots/_backup-2026-12-16-before-trust-strip/`.

## 2026-12-14 (Session 13: checkout audit and content fixes)

A database backup was taken before these changes (kept locally, not in Git). No order was placed, and orders #44, #111, #112, #186 and #202 were not modified. Stock, shipping, tax, coupon settings and live gateways are unchanged.

### Changed

- New page **Terms and Conditions (Demo)** (`/terms-and-conditions/`), set as WooCommerce's terms page. Previously, the terms setting pointed at the Privacy Policy.
- **Shipping Policy** rewritten for StationeryStop. It states the current demo rates (Gujarat ₹49, Rest of India ₹99, free from ₹999 before coupon discounts) and that nothing is delivered. It no longer mentions the old brand name. The page address is unchanged.
- **Refund and Returns Policy**: WooCommerce sample text replaced with a short demo statement (no payment is taken, nothing is delivered, so nothing is refunded or returned).
- **Privacy Policy**: WordPress default draft and "Suggested text" placeholders replaced with a concise demo privacy notice.
- **FAQ**: eight demo FAQs added (demo status, test orders, payments, shipping, DEMO10, guest checkout, tax, returns).
- **Cash on delivery** wording only: the title is now "Cash on delivery (Demo only — no real delivery)", and the description and order instructions say "Demo only — no real delivery". The method stays enabled with the same settings.

- **About Us** rewritten for StationeryStop as a fictional portfolio demo store. It no longer mentions the old brand name, and no business details are invented.

- **Contact** page replaced with a short demo contact notice. It explains that StationeryStop is a fictional portfolio demonstration, not an operating store, and that no real orders, deliveries or customer support requests are accepted. It links to the FAQ and the policy pages. The old brand name, the old support email address and the phone-number placeholders were removed, and no contact details were invented.
- **Old brand name check after this change:** no published content, settings, product data, orders or theme files mention it. Only five old page revisions still contain it (About Us, Contact and Shipping Policy). These are not public and were kept.

### Checkout certificate investigation

The browser used for the audit still refuses `https://stationarystop.local` with `ERR_CERT_AUTHORITY_INVALID`.

- The served certificate matches LocalWP's file `stationarystop.local.crt` (SHA-256 `467EAC…21C8`).
- That certificate is self-signed, valid from 1 July 2026 to 1 July 2036, and includes SAN `stationarystop.local`.
- It is present in the login keychain.
- macOS has **no trust settings** for it, in either the user or the admin domain.
- `security verify-cert` therefore reports `CSSMERR_TP_NOT_TRUSTED`, and curl reports "self-signed certificate".

No SSL or WooCommerce security settings were changed.

### Not changed

- **Footer links.** The site address is `http://stationarystop.local`; only checkout and order pages are forced onto https by WooCommerce. Changing the footer links to https would send every visitor to the self-signed https address, so they were left as they are.

### Audit notes

- **Cart (desktop and mobile):** totals, discount labels and the DEMO10 minimum-spend error ("The minimum spend for coupon "demo10" is ₹499.00.") display clearly. There is no horizontal scrolling at 375 px.
- **Keyboard:** keyboard focus is visible on cart controls, buttons and footer links.
- **Checkout visual review:** blocked. WooCommerce forces checkout onto https, and the browser used for the audit does not trust LocalWP's self-signed certificate. The checkout data (terms link, payment wording, available methods COD and bank transfer) was verified from the page source instead.

## 2026-12-14 (Session 12: guest checkout test)

A database backup was taken before the test (kept locally, not in Git).

### Changed

- Stock management turned on for **two products only**, each set to 50 units: DEMO – Watercolour Paint Set and DEMO – Gel Pen Set. All other products still do not track stock.

### Test order #202 (fictional portfolio test order, kept on purpose)

**Order details**

- **Customer:** a signed-out guest using fictional details only: "Test Customer", guest.test@example.com, 1 Demo Street, Ahmedabad, Gujarat 380001.
- **How it was placed:** through WooCommerce's Store API checkout, the same route the storefront checkout uses.
- **Order note:** "Fictional portfolio test order (Session 12). Not a real customer."
- **Cart:** Watercolour Set ₹449 + Gel Pen Set ₹169 = ₹618, minus DEMO10 ₹61.80, plus Gujarat flat-rate shipping ₹49, tax ₹0. **Total ₹605.20**, as expected.

**Results**

| Check | Result |
|---|---|
| Guest checkout | Succeeded; no user account was created (customer ID 0, user count unchanged) |
| Confirmation page | "Thank you. Your order has been received." It shows order #202, the items, subtotal, discount, shipping, total ₹605.20, Cash on delivery and the addresses |
| Order record | Status Processing, payment Cash on delivery, coupon demo10 |
| Coupon | DEMO10 usage count 0 → 1, recorded against the guest email |
| Stock | Watercolour Set 50 → 49; Gel Pen Set 50 → 49 (logged in the order notes) |
| Emails (LocalWP Mailpit) | Admin "New order: #202" and customer "Your StationeryStop order has been received!" both delivered |
| Repeat coupon (no second order) | The Store API accepts DEMO10 into the cart again. WooCommerce's checkout-stage check then refuses it for the same email: "Usage limit for coupon "demo10" has been reached." Once-per-customer is therefore enforced at checkout, not when the code is applied |

Orders #44, #111, #112 and #186 were not modified. Live payment gateways remain disabled.

## 2026-12-14 (follow-up after Session 11)

A database backup was taken before this change (kept locally, not in Git).

### Changed

- WordPress time zone changed from UTC to **Asia/Kolkata** (IST, UTC+5:30). Date and time formats were not changed.
- The `DEMO10` expiry was re-saved, so it ends at **31 March 2027, 23:59:59 IST**. Before, it ended at 23:59:59 UTC, which is 05:29 on 1 April in India.
- Checked after the change: the coupon still works at 23:59 IST on 31 March 2027 and is expired just after midnight IST on 1 April.

### Observed (no changes made)

- There are four existing test orders: #44, #111, #112 and #186. All are left untouched.
- #44, #111 and #112 date from June–July 2026 and include products from before the StationeryStop catalogue.
- **#186**: placed through the storefront checkout on 12 December 2026, 13:57 IST, while signed in as the site administrator, from the local machine.
  - Status Processing, Cash on delivery, ₹598.
  - Items: DEMO Geometry Box and DEMO A5 Notebooks.
  - Free shipping (under the old shipping rules), no coupon.
  - It appears to be an earlier manual test order.
- Free shipping stays calculated **before** coupon discounts (approved behaviour).

## 2026-12-14 (Session 11: shipping, payments and coupon)

A database backup was taken before these changes (kept locally, not in Git).

### Shipping

| Zone (matching order) | Region | Methods |
|---|---|---|
| 1. Gujarat (new) | India › Gujarat | Flat rate ₹49; Free shipping for orders of ₹999 or more |
| 2. Rest of India (renamed from "India") | India | Flat rate ₹99; Free shipping for orders of ₹999 or more |
| Locations not covered | Everywhere else | No methods (store sells and ships to India only) |

- The previous unconditional free shipping in the India zone now requires a ₹999 minimum.
- The free-shipping minimum is measured before coupon discounts.

### Payments (offline demo methods only)

- Cash on delivery: kept enabled.
- Direct bank transfer: enabled, titled "Direct bank transfer (DEMO ONLY — DO NOT SEND MONEY)". No bank account details are entered.
- Cheque and PayPal: kept disabled. PayPal is not connected to any account, and no live gateway is enabled.

### Coupon

- `DEMO10`: 10% off the cart, minimum spend ₹499, once per customer, 100 uses in total, expires 31 March 2027.
- It is individual use only and does not grant free shipping.

### Checkout and tax

- Guest checkout turned on; account creation during checkout remains available.
- Tax calculation stays off; selling and shipping stay limited to India.

### Tested (cart only, no orders placed)

- Gujarat ₹249 cart: ₹49 shipping. Maharashtra ₹249 cart: ₹99 shipping.
- ₹969 cart: flat rate only. ₹1,018 and ₹1,899 carts: free shipping offered in both zones.
- DEMO10 is refused below ₹499 and gives 10% off above it.
- A second coupon is rejected while DEMO10 is applied.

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
