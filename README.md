# StationeryStop

A WooCommerce demo store selling **stationery** and **sports** products, built as a portfolio project to show professional WordPress and WooCommerce development work.

> All products, prices and customer data in this project are fictional demo content. No real orders are processed.

## 1. Project description

StationeryStop is a WordPress + WooCommerce online store developed locally with LocalWP and styled with the free Kadence theme. This repository (`StationaryStop` on GitHub) holds only the project's own work: documentation, and later a custom child theme and plugin. It does not contain the WordPress installation.

## 2. Project objectives

- Build a clean, fast, accessible WooCommerce store with two departments.
- Use the Gutenberg block editor as the main editing tool.
- Rely on free themes and plugins wherever possible.
- Follow a professional Git workflow with clear documentation.

## 3. Technology stack

| Area | Choice |
|---|---|
| CMS | WordPress 7.0 |
| eCommerce | WooCommerce 10.8.1 (currency INR, store country India) |
| Theme | Kadence 1.6 (free); Shopire kept installed, inactive, as a fallback |
| Local environment | LocalWP (nginx, PHP 8.2.29, MySQL 8.4.0) |
| Editor | Gutenberg core blocks (no page builder) |
| Version control | Git, GitHub (`main` branch) |

## 4. Main product departments

| Department | Sub-categories |
|---|---|
| **Stationery** | School (Compass, Erasers, Geometry Boxes, Pencils, Pens, Scale), Books (Notebooks, Registers), Art And Craft, Office |
| **Sports** | Cricket, Football, Fitness |

Eight clearly labelled, fictional **DEMO** products (five stationery, three sports) are used for layout and checkout testing.

## 5. Local development setup

See [docs/setup-instructions.md](docs/setup-instructions.md). In short:

1. LocalWP site `stationarystop` (domain `stationarystop.local`).
2. The Git repository lives in the site's `app/public` folder, alongside WordPress.
3. WordPress core, the Kadence theme and plugins are installed through WordPress, not stored in Git.

## 6. Accessing the local website

- Frontend: http://stationarystop.local
- Dashboard: http://stationarystop.local/wp-admin
- Checkout and My Account use HTTPS (WooCommerce "Force secure checkout"). Trust LocalWP's certificate via the site's SSL setting in LocalWP.

Login details are chosen locally and are never stored in this repository.

## 7. Git workflow

- Repository folder: `~/Local Sites/stationarystop/app/public`
- Remote: https://github.com/Rachana-4488/StationaryStop (public), branch `main`.
- Simple workflow: edit files, then `git add -A`, `git commit -m "Describe the change"`, `git push`.
- The `.gitignore` uses an **allowlist**: only this README, `docs/`, our own child theme (`wp-content/themes/stationerystop-child/`), our own plugin (`wp-content/plugins/stationerystop-core/`) and our own mu-plugins (`wp-content/mu-plugins/stationerystop-*.php`) can be tracked.
- WordPress core, third-party plugins and themes, uploads, `wp-config.php`, databases, backups, logs and credentials are never committed.
- No force-pushes to `main`.

## 8. Development roadmap

See [docs/development-roadmap.md](docs/development-roadmap.md).

- [x] LocalWP site running (WordPress 7.0)
- [x] WooCommerce installed and active (INR)
- [x] Git repository with allowlist `.gitignore` and documentation
- [x] Public GitHub repository created and connected to the LocalWP site folder
- [x] Kadence theme active with StationeryStop branding
- [x] Stationery and Sports category structure
- [x] Eight fictional demo products
- [x] Homepage, header, footer and shop layout
- [ ] Child theme (`stationerystop-child`) for custom code
- [ ] Real product content and photography
- [x] Payment, shipping and tax configuration (offline demo methods only, tax off)
- [ ] Performance, SEO and accessibility review
- [ ] Portfolio write-up and demo deployment

## 9. Current project status

**Storefront foundation complete.** The store runs locally on Kadence with a branded header and footer, a block-built homepage, Stationery and Sports departments and eight demo products. Next: child theme, content, and a checkout/payment review in test mode.
