# Domain Migration Runbook: `mbh.ericgitonga.com` → `mzitobusinesshub.com`

Mzito Business Hub is architected so migrating from the prototype subdomain (`https://mbh.ericgitonga.com`) to the dedicated alumni domain (`https://www.mzitobusinesshub.com`) requires **zero application code changes**.

## Pre-Built Migration Support Already in Code

- **Dynamic Canonical URLs & Emails**: All canonical tags, OpenGraph URLs, magic links, admin triage links, and Google OAuth callback URLs derive from `APP_URL` in `.env`.
- **Automatic Cookie Domain Handling**: `OwnerAuth::cookieDomain()` keeps cookies strictly host-scoped on `mbh.ericgitonga.com` (preventing bleed onto `ericgitonga.com`) and automatically switches to `.mzitobusinesshub.com` once served on `mzitobusinesshub.com` / `www.mzitobusinesshub.com`.
- **Dynamic UTM & Share URLs**: Frontend referral UTM tags and WhatsApp share links read `window.location.hostname` / `window.location.origin` dynamically.
- **Upgradeable Vetting Mode**: Flip `MBH_VETTING_MODE=strict` in `.env` whenever the Strathmore alumni administrators want to require a specific Strathmore School/Institute and Student/Admission Number on submissions (the database columns are already in place).

## Cutover Checklist

1. **Provision `mzitobusinesshub.com` on Hosting (e.g. Angryhosting)**
   - Point `mzitobusinesshub.com` and `www.mzitobusinesshub.com` document root to `/mzitobusinesshub.com/www/public`.
   - Provision a dedicated MySQL 8.0 / MariaDB database (e.g. `egimba_mbh`) and dedicated SMTP mailbox (`noreply@mzitobusinesshub.com`).
2. **Migrate Data & Uploads**
   - Export real approved listings/owners from `/ericgitonga.com/mbh/storage/mzito_business_hub.sqlite` (or MySQL) into the new `mzitobusinesshub.com` MySQL database.
   - Copy client-uploaded media from `/ericgitonga.com/mbh/public/uploads/` to `/mzitobusinesshub.com/www/public/uploads/` (never copy preview/sample assets).
3. **Configure `/mzitobusinesshub.com/www/.env`**
   - Set `APP_URL=https://www.mzitobusinesshub.com`
   - Set `DB_DRIVER=mysql` with the new MySQL credentials (`DB_NAME`, `DB_USER`, `DB_PASS`)
   - Set `SMTP_USER=noreply@mzitobusinesshub.com` and `SMTP_FROM_EMAIL=noreply@mzitobusinesshub.com`
   - Keep fresh 64-char hex `APP_HMAC_SECRET`, `IP_HASH_SECRET`, `CSRF_SECRET`, `CRON_SECRET`
4. **Update GitHub Repository Variables & Secrets**
   - Set repo variable `FTP_APP_ROOT=/mzitobusinesshub.com/www` (or update `FTP_SERVER_DIR` secret)
   - Set repo variable `APP_URL=https://www.mzitobusinesshub.com`
   - Optionally set `PREVIEW_APP_ROOT=/mzitobusinesshub.com/preview` for `preview.mzitobusinesshub.com`
   - If Google SSO is enabled, add `https://www.mzitobusinesshub.com/owner/google-callback.php` to Google Cloud OAuth Authorized Redirect URIs.
5. **Deploy & Verify**
   - Trigger `Deploy to Angryhosting via FTPS` (`workflow_dispatch` with `sync_all=true`).
   - Confirm `https://www.mzitobusinesshub.com/api/health.php?verify_schema=1` returns `"status": "ok"` and `"schema_ready": true`.
6. **Set 301 Redirect on `mbh.ericgitonga.com`**
   - Add a `301` permanent redirect from `https://mbh.ericgitonga.com/*` to `https://www.mzitobusinesshub.com/$1`.
