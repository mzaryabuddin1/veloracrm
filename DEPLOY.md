# Deploying Velora CRM

## crm.360applications.com

Point the domain's document root at the checkout containing `index.php` and `.htaccess`.
Use PHP 8.1–8.3 for both the website and terminal. Run as the site owner.

```bash
git pull --ff-only origin main
bash application/setup-crm.sh
```

The setup command prompts privately for the database password on first use.
It creates a private credentials file, generates an encryption key and checks the migration version and landing page.
PHP must be able to read the file as the site owner. Existing credentials are preserved.
If an old file exists, check its database settings, encryption key and destructive command flag before running setup.
Use the example file as a reference for optional integrations. Mail starts disabled on a new install.

The application defaults to production and uses http://crm.360applications.com/ for CLI and HTTP links.
HTTPS requests use https://crm.360applications.com/. Use HTTPS for sign-in.
For local development set `CI_ENV=development` in the local web server environment.
For future schema updates, review pending migrations and back up the database before step 5.
See case B below for first administrator creation.

Two cases: **A. upgrading the existing Asan CRM server** (keeps all clients, leads and files), or **B. a fresh server** (empty database). Read the whole list once before starting.

## 0. Before you touch the server

1. **Cancel the Stripe subscriptions.** The app no longer talks to Stripe, so any subscription still active in the Stripe dashboard will keep charging clients. Cancel them (or let them run out) and record those clients' plans in Admin > Customers > Plan after the upgrade.
2. **Revoke the old Stripe API keys** in Stripe (Developers > API keys). They were in the old source code.
3. **Rotate the Twilio auth token and the SendGrid API key** for the same reason, and put the new values in `credentials.php` (step 4).
4. Verify the sender domain in SendGrid (Settings > Sender Authentication).

## 1. Requirements

- PHP 8.1 to 8.3 with `mysqli`, `curl`, `mbstring`, `openssl`; CLI access to `php` (cPanel: Terminal; or SSH)
- MySQL 8 / MariaDB 10.4+
- Apache with `mod_rewrite`, and `AllowOverride All` for the site folder
- HTTPS certificate for the domain (Twilio and Facebook callbacks need it)

## 2. Back up (case A)

```bash
mysqldump -u <user> -p --single-transaction --routines <database> > backup-$(date +%F).sql
tar -czf files-$(date +%F).tar.gz /path/to/current/site
```

Keep both until the new version has run for a few days.

## 3. Get the code

```bash
cd /path/to/site-root            # the folder the domain points at
git clone https://github.com/mzaryabuddin1/veloracrm.git .
# later updates: git pull origin main
```

**Case A:** copy these from the old site into the new checkout. They are not in git because they hold client data:

- `uploads/profile_picture/`, `uploads/project/`, `uploads/property/` (client files)
- every `xml_response_*.php` file in the old site root (Twilio voice handlers for numbers clients already bought)

## 4. Configure

```bash
cp application/config/credentials.example.php application/config/credentials.php
```

Edit `application/config/credentials.php`:

- `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`: the live database (case A: the existing Asan database)
- `ENCRYPTION_KEY`: a new long random string (for example `openssl rand -hex 32`)
- `API_KEY_SENDGRID`, `EMAIL_SENDGRID`
- `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN`, `TWILIO_APP_SID`
- `FB_APP_ID`, `FB_APP_SECRET`, `FB_REDIRECT_URI` (must also be listed under Valid OAuth Redirect URIs in the Facebook app)
- `MAIL_ENABLED`: **true** on the live server
- `ALLOW_DESTRUCTIVE_DB_COMMANDS`: **false** on the live server

Also check `ADMIN_NOTIFY_EMAIL` and `SUPPORT_EMAIL` in `application/config/constants.php`.

Production mode is the default. Remove any server override setting `CI_ENV` to development.

Writable folders:

```bash
chmod -R 775 uploads application/logs application/cache
```

## 5. Migrate the database

```bash
php index.php migrate status   # shows what will change
php index.php migrate
php index.php migrate status   # Current version should equal Latest available
```

What the migrations do on the existing Asan database (case A):

- Leave existing tables and rows in place; create any missing table.
- Add `projects.plan_expires_at`, payment fields on `packages_sell_logs`, `email_template.agent_id` (only if missing).
- Remove the Stripe columns, the website slug/template columns and `property_listing.published`.
- Switch off the old "Demo" package (id 4).

Existing accounts afterwards: clients who were not on a demo keep full access (as paid, no end date); expired demos see the "trial ended" page; active demos stay on trial until their date.

**Case B (fresh server):** after migrating, create the first admin (pick your own email and password):

```sql
INSERT INTO admin_users (username, fullname, email, password, status, created_at)
VALUES ('admin', 'Administrator', 'you@yourdomain.com', MD5('choose-a-strong-password'), 1, NOW());
```

Then create your packages in Admin > Packages. Do **not** run `migrate seed` on a live server; it creates test accounts with a published password.

## 6. Point the integrations at the new domain (if the domain changed)

- **Twilio:** for each purchased number, set the Voice URL to `https://<domain>/xml_response_<number>.php` (Twilio console > Phone Numbers). Also open the TwiML app used for browser calling (`TWILIO_APP_SID`, Twilio console > TwiML Apps) and change its Voice URL from the old `asancrm.com` address to the same path on the new domain (the scripts `call.php` and `newcall.php` are in the site root).
- **Facebook:** add `https://<domain>/customer-connect-facebook` to the app's Valid OAuth Redirect URIs, and set the lead webhook to `https://<domain>/facebook/webhook`.
- **Cron** (Facebook lead import, if you used it before): `*/15 * * * * curl -s https://<domain>/facebook/dump > /dev/null`

## 7. Check it

1. `https://<domain>/` shows the landing page; `Start free trial` and `Sign in` work.
2. Sign up with a test email: you land on Getting Started, signed in, on a 15-day trial; the welcome email arrives.
3. Admin > Customers shows the new client as **Free trial**; open **Plan**, assign a package; the client sees **Active plan** and the phone/SMS menu unlocks.
4. An existing client and one of their agents can sign in.
5. These return **403**: `https://<domain>/application/config/credentials.php`, `https://<domain>/.git/config`, `https://<domain>/DEPLOY.md`.
6. `application/logs/` has no new error files after clicking around.

## Rolling back

```bash
# code: go back to the previous release
git checkout <previous-commit>
# database: restore the backup from step 2
mysql -u <user> -p <database> < backup-YYYY-MM-DD.sql
```

## Updating later

```bash
git pull origin main
php index.php migrate
```
