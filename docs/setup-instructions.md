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
4. Install the parent theme and required plugins from WordPress.org through the dashboard.

## Accessing the site

- Frontend: http://stationarystop.local
- Dashboard: http://stationarystop.local/wp-admin

## What is tracked

- `README.md`, `.gitignore`, `docs/`
- `wp-content/themes/stationerystop-child/` (when created)
- `wp-content/plugins/stationerystop-core/` (if required)
- `wp-content/mu-plugins/stationerystop-*.php` (if required)

Everything else (WordPress core, third-party plugins and themes, uploads, database, backups, logs, credentials) is ignored.

## Backups

Use LocalWP's **Export** (right-click the site) and save the `.zip` outside this repository. Restore by importing that zip into LocalWP. Backups are never committed.
