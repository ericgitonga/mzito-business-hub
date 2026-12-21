# Changelog

All notable changes to Mzito Business Hub will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.5.0] - 2026-12-21

### Changed
- Branded the entire site in the official **EnAdin** 4-colour system (**Black** `#111111`, **Green** `#067A3D` / `#055A2D` / `#0AAB56`, **Red** `#DC1214`, **Blue** `#0570BC`, and **White** `#FFFFFF`) across `src/Config/BrandTheme.php`, `public/assets/css/app.css`, all public/owner/admin PHP views, Leaflet map pins (`#067A3D` current student ventures, `#0570BC` graduate/alumni ventures), transactional emails, PWA manifests, bespoke MBH crest icons (`favicon.svg`, `favicon.ico`, `mbh-icon-512.png`, `mbh-icon-maskable-512.png`), and the `og-preview.png` social share card.
- Integrated the referenced EnAdin Mzito Case Study (*"JM's SME and JW's company embark on a global Sustainability journey with Mzito"*) into `/charter.php#mzito-case-study`, `CohortConfig`, `NeedGraph::ECOSYSTEM_CLUSTERS['mzito_sustainability_csv']`, Hub Advisor starter prompts, and non-production sandbox descriptions — highlighting Sustainability, the 17 Sustainable Development Goals (SDGs), Creating Shared Value (CSV), and supply-chain/SME capacity building with zero external institutional references.
- Updated Service Worker cache key to `mbh-pwa-v0.5.0`.

## [0.4.0] - 2026-12-17

### Security & Kenya DPA 2019 Hardening (Wave 1 Scrutiny)
- Replaced hardcoded unroutable `admin@mbh.ericgitonga.com` and `contact@mbh.ericgitonga.com` addresses across `public/privacy.php`, `public/takedown.php`, and `public/index.php` with env-backed `mbh_public_dpo_email()` / `mbh_public_contact_email()` (`PUBLIC_DPO_EMAIL`, `PUBLIC_CONTACT_EMAIL`, falling back to `ADMIN_EMAIL`) (#7).
- Refreshed Privacy Notice to `2026-12-v5`, removed duplicated text and style labels, accurately reflected SQLite/MySQL storage, and cleaned up `docs/DPA_TRANSFER_REGISTER.md` (`2026-12-v7`) (#8).
- Added explicit under-18 Year 1 BCom student-founder coordinator & written parental consent guidance beside the `18+` attestation on `/submit.php` (`Kenya DPA s. 33`, `Children Act, 2022`) (#9).
- Moved outbound Google Gemini API authentication from URL query parameter (`?key=`) to the `x-goog-api-key` HTTP request header (#10).
- Added portable `ESCAPE '!'` clauses to SQL `LIKE` search queries in `public/api/businesses.php` for consistent wildcard escaping across SQLite and MySQL 8.0 (#11).
- Added fail-closed `Database::requireCryptoSecret()` so `APP_HMAC_SECRET`, `CSRF_SECRET`, and `IP_HASH_SECRET` enforce production secret validation immediately even prior to `Database::getConnection()` (#12).
- Defaulted `REQUIRE_DEDICATED_CRON_SECRET=yes` in production on `/api/cron.php` and exposed `cron_heartbeat_utc` and `retention_cron_stale` in `/api/health.php` (#13).

### Research & Product Enhancements
- Expanded `ConciergeService::verifyAttributeFaithfulness()` to cover booking, service mode, city/location, and top-level `conversational_response` (`verifyConversationalFaithfulness()`), added Kiswahili sensitive health/legal terms to `QueryScrubber`, and wrapped candidate JSON in `<candidate_listings_json>` XML data delimiters (`arXiv:2609.11878v1`, `2609.11758v1`) (#14).
- Added centralized `src/Config/BrandTheme.php` token registry (ready for single-file EnAdin logo & colour swap), tuned Concierge & `NeedGraph` with 3 student-venture ecosystem clusters, and surfaced deterministic `ListingReadinessScorer` (`0–100`) cards in `/owner/index.php` (#15).
- Updated Service Worker cache key to `mbh-pwa-v0.4.0`.

## [0.3.0] - 2026-12-17

### Changed
- Removed all external institutional references (text, links, school codes, demo addresses, metadata, and asset labels) across the application, documentation, and test suites (#5).
- Renamed `src/Config/StrathmoreSchools.php` to `src/Config/CohortConfig.php` (`MzitoBusinessHub\Config\CohortConfig`), streamlined cohort options to the 6 BCom Entrepreneurship / Mzito Case Study cohorts (`MZITO`, `BCOM-Y1`–`BCOM-Y4`, `BCOM-ALUM`), and updated the cohort founding year floor to `1990`.
- Applied a clean temporary **Blue & White** theme (`#1E3A8A` Deep Navy, `#1D4ED8` Royal Blue, `#2563EB` Accent Blue, `#FFFFFF` Pure White, `#EFF6FF` Ice Blue) across all stylesheets, inline templates, map pins, web manifests, PWA icons (`favicon.svg`, `favicon.ico`, `mbh-icon-512.png`, `mbh-icon-maskable-512.png`), and social share card (`og-preview.png`) while awaiting the official **EnAdin** logo and brand colours (#5).
- Updated `SCHEMA_INIT_VERSION` (`2026-12-mbh-v3-blue-white`) and Service Worker cache key (`mbh-pwa-v0.3.0`).

## [0.2.0] - 2026-12-17

### Changed
- Refactored Mzito Business Hub scope, cohort model, and branding specifically for **BCom Entrepreneurship students affiliated with the Mzito Case Study** at Strathmore Business School (#3).
- Set official site, meta, PWA manifest, and OpenGraph description to: *"Businesses owned by BCom Entrepreneurship students affiliated with the Mzito Case Study."*
- Updated `StrathmoreSchools` cohort options to BCom Entrepreneurship / Mzito Case Study levels (`MZITO`, `BCOM-Y1`–`BCOM-Y4`, `BCOM-ALUM`, `SBS`) and expanded valid cohort/expected graduation years up to current year + 6 so active undergraduate student founders can register seamlessly.
- Updated homepage quick/sidebar filters, submission form, owner portal, charter, privacy notice, preview/sandbox demo listings, OpenGraph preview graphic, and service worker cache (`mbh-pwa-v0.2.0`).

## [0.1.0] - 2026-12-17

### Added
- Initial Mzito Business Hub release for Strathmore University alumni (#1), adapted from the hardened PHP 8 / MySQL / SQLite alumni business directory architecture.
- Official Strathmore University brand palette across all CSS, inline views, map markers, and bespoke MBH crest/PWA/OpenGraph assets (Strathmore Blue `#00338D`, Strathmore Red `#C8102E`, Strathmore Gold `#CBA052`).
- Flexible Strathmore alumni vetting (`src/Config/StrathmoreSchools.php`) defaulting to prototype mode (Graduation Year + Alumni Chapter/Cohort or Referee Name) with full schema and validation structures ready for `MBH_VETTING_MODE=strict` (Strathmore School/Institute + Programme + Student/Admission Number), preserving Kenya DPA 2019 zero-retention hard-deletion upon approval or rejection.
- Fictional Strathmore-themed demo listings strictly isolated to `/admin/preprod` sandbox and preview/testing environments so preview listings and assets never move to production.
- Hardened Explicit FTPS deployment workflow targeting `mbh.ericgitonga.com` (`/ericgitonga.com/mbh`) and zero-code-change domain migration runbook (`docs/DOMAIN_MIGRATION.md`) for future cutover to `mzitobusinesshub.com`.
