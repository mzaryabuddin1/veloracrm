# Velora CRM

A lead and sales CRM for teams: leads, projects, agents, tasks, calendar, email templates, and (on paid plans) calls, SMS and phone numbers through Twilio.

A product of [360 applications](https://360applications.com/).

## How accounts and plans work

- **Public signup** at `/customer-register` creates a free **15-day trial** (no card). Trials get emails and up to 2 agents; calls, SMS and phone numbers are locked.
- When the trial ends, the client and their agents see a "contact us" page instead of the CRM.
- Payment is arranged **offline**. An admin then opens **Admin > Customers > Plan** for that client, picks a package, records the amount and an optional "valid until" date. That unlocks the CRM and the Twilio features. Every assignment is logged under **Sales**.
- Trial length and limits live in `application/config/constants.php` (`TRIAL_DAYS`, `TRIAL_EMAIL_BALANCE`, `TRIAL_AGENTS`).

## Stack

- PHP 8.1 to 8.3 (tested on 8.3) with `mysqli`, `curl`, `mbstring`, `openssl`
- MySQL 8 (or MariaDB 10.4+)
- Apache with `mod_rewrite` and `AllowOverride All`
- CodeIgniter 3.1.10 with HMVC modules (`application/modules/admin|customer|agent`)

## Run it locally (Laragon / XAMPP)

```bash
git clone https://github.com/mzaryabuddin1/veloracrm.git
cd veloracrm
cp application/config/credentials.example.php application/config/credentials.php
# edit credentials.php: DB_*, and for a dev machine set MAIL_ENABLED false and ALLOW_DESTRUCTIVE_DB_COMMANDS true
mysql -u root -e "CREATE DATABASE veloracrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php index.php migrate        # create the tables
php index.php migrate seed   # demo data and test logins (see the top of application/database/seeds/DatabaseSeeder.php)
```

Point a virtual host at the project folder (Laragon does this automatically as `http://<folder>.test`).

## Database commands

| Command | What it does |
|---|---|
| `php index.php migrate` | Run pending migrations |
| `php index.php migrate status` | Show current and latest version |
| `php index.php migrate to <version>` | Move to a version (going down needs `ALLOW_DESTRUCTIVE_DB_COMMANDS`) |
| `php index.php migrate seed` | Insert demo data (needs `ALLOW_DESTRUCTIVE_DB_COMMANDS`) |
| `php index.php migrate fresh` | Drop everything, migrate, seed (needs `ALLOW_DESTRUCTIVE_DB_COMMANDS`) |

Migrations are in `application/migrations/`. Each step checks before it changes anything, so they are safe on an existing database and safe to run twice.

## Secrets

All keys and passwords live in `application/config/credentials.php`, which is **not** in the repository. Start from `credentials.example.php`.

## Brand assets

- Logos and favicon: `assets/img/brand/` (rebuild with `bash assets/img/brand/render_logos.sh`)
- Illustrations and icons: `assets/img/velora/` (rebuild with `python assets/img/velora/build_art.py`)

Deployment steps: see [DEPLOY.md](DEPLOY.md).
