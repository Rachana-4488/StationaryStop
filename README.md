# StationaryStop

A WooCommerce demo store selling **stationery** and **sports** products, built as a portfolio project to show professional WordPress and WooCommerce development work.

> All products, prices and customer data in this project are fictional demo content.

## 1. Project description

StationaryStop is a WordPress + WooCommerce online store developed locally with LocalWP. This repository holds only the project's own work (documentation, and later a custom child theme and plugin), not the full WordPress installation.

## 2. Project objectives

- Build a clean, fast, accessible WooCommerce store with two departments.
- Use the Gutenberg block editor as the main editing tool.
- Rely on free themes and plugins wherever possible.
- Follow a professional Git workflow with clear documentation.

## 3. Technology stack

| Area | Choice |
|---|---|
| CMS | WordPress 7.0 |
| eCommerce | WooCommerce (setup is a later milestone) |
| Local environment | LocalWP (nginx, PHP 8.2.29, MySQL 8.4.0) |
| Editor | Gutenberg (Elementor only if necessary) |
| Theme | Kadence Free under evaluation, with a custom child theme |
| Version control | Git, GitHub (`main` branch) |

## 4. Main product departments

- **Stationery**: notebooks, pens, art supplies, office essentials.
- **Sports**: equipment, accessories, fitness gear.

## 5. Local development setup

See [docs/setup-instructions.md](docs/setup-instructions.md). In short:

1. Create a LocalWP site (domain `stationarystop.local`).
2. Clone this repository into the site's `app/public` folder (see the setup guide for an existing site).
3. Install the parent theme and plugins from WordPress.org; they are not stored in Git.

## 6. Accessing the local website

- Frontend: http://stationarystop.local
- Dashboard: http://stationarystop.local/wp-admin

Login details are chosen locally and are never stored in this repository.

## 7. Git workflow

- `main` always holds working, reviewed code.
- New work happens on short-lived branches (`feature/...`, `fix/...`, `docs/...`) and is merged into `main`.
- The `.gitignore` uses an **allowlist**: everything is ignored except this README, `docs/`, our own child theme (`wp-content/themes/stationerystop-child/`), our own plugin (`wp-content/plugins/stationerystop-core/`) and our own mu-plugins (`wp-content/mu-plugins/stationerystop-*.php`).
- WordPress core, third-party plugins and themes, uploads, `wp-config.php`, databases, backups, logs and credentials are never committed.
- Remote: https://github.com/Rachana-4488/StationaryStop (public).

## 8. Development roadmap

See [docs/development-roadmap.md](docs/development-roadmap.md).

- [x] LocalWP site running
- [x] Git repository with allowlist `.gitignore` and documentation
- [x] Public GitHub repository created and `main` pushed
- [ ] WooCommerce setup
- [ ] Theme evaluation (Kadence Free) and child theme
- [ ] Store structure and demo products
- [ ] Testing, performance and launch checklist

## 9. Current project status

**Foundation stage.** The local environment and the repository are ready. Store development (WooCommerce configuration, theme, products) is pending.
