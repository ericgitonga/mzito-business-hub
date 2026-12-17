# Changelog

All notable changes to Mzito Business Hub will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
