# Setup instructions (macOS, LocalWP)

## Requirements

- [LocalWP](https://localwp.com/) (free)
- Git (`git --version` to check)
- Optional: GitHub CLI (`brew install gh`)

## Recommended LocalWP environment

| Setting | Value |
|---|---|
| Site name | stationarystop |
| Domain | `stationarystop.local` |
| Web server | nginx |
| PHP | 8.2.x |
| Database | MySQL 8.4 |

Choose your own WordPress admin username and password in LocalWP. Never commit them or share them.

## Option A: fresh LocalWP site

1. Create the site in LocalWP with the settings above and start it.
2. Open a terminal in the site's public folder, for example:
   `cd "$HOME/Local Sites/stationarystop/app/public"`
3. Connect the folder to this repository without touching WordPress files:
   ```bash
   git init -b main
   git remote add origin https://github.com/Rachana-4488/StationaryStop.git
   git fetch origin
   git checkout -f -t origin/main
   ```
   Because the `.gitignore` is an allowlist, WordPress core and `wp-config.php` stay untracked.
4. Install the theme and required plugins from WordPress.org through the dashboard (see below).

## Theme and plugins used (installed via WordPress, not stored in Git)

| Item | Status |
|---|---|
| Kadence theme (free) | Active |
| WooCommerce | Active (currency INR, store country India) |
| WooCommerce PayPal Payments | Active, not connected to any PayPal account (PayPal stays disabled; only offline demo methods are enabled: Cash on delivery and Direct bank transfer marked DEMO ONLY) |
| Jetpack, Google Listings & Ads | Active |
| Shopire theme | Inactive fallback |
| Reddit for WooCommerce, Snapchat for WooCommerce, Fable Extra, MailPoet | Inactive |

Store configuration done in the dashboard (stored in the database, not Git): Kadence Customizer settings, menus "Main Navigation" and "Footer Links", footer widgets, the Home page, product categories and the eight DEMO products. Use a LocalWP export or a database backup to move these between machines.

## Existing StationeryStop site (this machine)

The Git repository already lives in `~/Local Sites/stationarystop/app/public`. Day-to-day:

```bash
cd "$HOME/Local Sites/stationarystop/app/public"
git status
git add -A
git commit -m "Describe the change"
git push
```

Only allowlisted files (docs, README, our own child theme / plugin) can be committed.

## Accessing the site

- Frontend: http://stationarystop.local
- Dashboard: http://stationarystop.local/wp-admin

## Local HTTPS certificate (checkout and My Account)

WooCommerce **Force secure checkout** is on, so Checkout, My Account and order confirmation always open on `https://stationarystop.local`. The rest of the site uses http.

- **Original problem:** LocalWP's own certificate was stored in the macOS System keychain with no trust setting, so Chrome showed `NET::ERR_CERT_AUTHORITY_INVALID`, even though LocalWP reported it as "Trusted". The certificate is also marked as a CA (able to sign other certificates). Trusting it without restrictions would be a security risk, and a trust entry limited to one hostname is ignored by Chrome.
- **Fix (17 December 2026):** a website-only certificate was created with openssl and placed in LocalWP's certificate folder (`~/Library/Application Support/Local/run/router/nginx/certs/stationarystop.local.crt` / `.key`). It cannot sign other certificates (CA:FALSE, server authentication only) and covers `stationarystop.local` and `*.stationarystop.local`. It is valid until 20 March 2029. The owner trusted it for SSL in the System keychain with `security add-trusted-cert`. Chrome now opens Checkout and My Account without warnings. No WordPress or WooCommerce setting was changed.
- **Original certificate backup:** `../../backups/ssl-2026-12-16-localwp-original/`, i.e. `~/Local Sites/stationarystop/backups/…`, outside Git.
- **Warning:** clicking **Trust** next to SSL in LocalWP, or changing this site's SSL or domain settings there, may regenerate LocalWP's old CA-type certificate. If that happens, the browser warning returns. Ask before doing it.
- **How to recognise the working setup:**
  - `https://stationarystop.local/checkout/` opens in Chrome with no "Your connection is not private" page.
  - The certificate's SHA-256 fingerprint starts `D9:10:B8` and ends `E0:DD:96`, and it has no CA flag.
  - `security verify-cert -c <crt> -p ssl -s stationarystop.local` reports "certificate verification successful".
  - `security dump-trust-settings -d` lists one entry, `stationarystop.local`, with the SSL policy.
- **Undo:**
  1. Remove the trust entry: `sudo security remove-trusted-cert -d <crt>`.
  2. Copy the two backup files back into LocalWP's certificate folder.
  3. Restart the site in LocalWP.

## What is tracked

- `README.md`, `.gitignore`, `docs/`
- `wp-content/themes/stationerystop-child/` (when created)
- `wp-content/plugins/stationerystop-core/` (if required)
- `wp-content/mu-plugins/stationerystop-*.php` (if required)

Everything else (WordPress core, third-party plugins and themes, uploads, database, backups, logs, credentials) is ignored.

## Backups

Use LocalWP's **Export** (right-click the site) and save the `.zip` outside this repository. Restore by importing that zip into LocalWP. Backups are never committed.
