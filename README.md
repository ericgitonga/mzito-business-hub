# Mzito Business Hub

Businesses owned by BCom Entrepreneurship students affiliated with the Mzito Case Study (`https://mbh.ericgitonga.com`, migrating to `https://www.mzitobusinesshub.com`).

## Features

- **EnAdin Brand Colour System**: Branded in the EnAdin 4-colour palette (**Black** `#111111`, **Green** `#067A3D` / `#055A2D` / `#0AAB56`, **Red** `#DC1214`, **Blue** `#0570BC`, and **White** `#FFFFFF`) across stylesheets, views, map markers, emails, custom MBH crest icons, OpenGraph card, and PWA manifests (`src/Config/BrandTheme.php`).
- **Mzito Case Study Alignment**: Grounded in the EnAdin Mzito Case Study (*"JM's SME and JW's company embark on a global Sustainability journey with Mzito"*), highlighting Sustainability, the 17 Sustainable Development Goals (SDGs), Creating Shared Value (CSV), and SME supply-chain capacity building (`/charter.php#mzito-case-study`).
- **Discovery & Proximity Map**: Full-text & specialty search, BCom Entrepreneurship / Mzito Case Study cohort filters (`Mzito Case Study`, `BCom Yr 1`–`Yr 4`, `Graduate / Alumni`), operating hours (`Open Now`), global phone normalization, B2B/LPO shortlist CSV/vCard export, direct appointment booking, and privacy-gated OpenStreetMap proximity pins.
- **Flexible Student & Cohort Vetting (Kenya DPA 2019 Zero-Retention)**:
  - Prototype mode (`MBH_VETTING_MODE=prototype`, default): Cohort / Expected Graduation Year (`1990` to current year `+ 6` for active students) + Mzito Case Study Group / Class Stream or Referee Name, with optional BCom Cohort Level, Venture Track, and Student/Admission Number.
  - Strict mode (`MBH_VETTING_MODE=strict`): Requires specific BCom Entrepreneurship cohort level + Cohort/Graduation Year + Student/Admission Number without schema changes.
  - Ephemeral vetting rows live strictly in `business_vetting_queue` while pending and are permanently deleted upon approval or rejection.
- **Strict Preview vs. Production Isolation**: Fictional BCom Entrepreneurship (Mzito Case Study) demo listings are available exclusively in `/admin/preprod` sandbox and preview/testing environments — never seeded into or deployed to production.

## Local Development & Testing

```bash
# Run local PHP server (SQLite auto-initializes in development/testing)
php -S 127.0.0.1:8080 -t public

# Run PHP & Python unit tests
conda activate ds
pytest -v

# Run Playwright E2E suite
BASE_URL=http://127.0.0.1:8080 python e2e/run.py
```

See [docs/DOMAIN_MIGRATION.md](docs/DOMAIN_MIGRATION.md) for the zero-code-change cutover guide from `mbh.ericgitonga.com` to `mzitobusinesshub.com`.
