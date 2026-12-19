# Changelog

All notable changes to the **PT SEYRA Corporate & Export Platform** will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added (Milestone 1 — Foundation & Enterprise Docs)
- Initialized Laravel 13 project structure in `C:\laragon\www\pt-seyra-web`.
- Added enterprise architecture documentation (`ARCH-001`), Final Bilingual Sitemap (`IA-001`), and ADRs (`ADR-001` through `ADR-004`).
- Added database ERD blueprint, Odoo CRM integration specification, security hardening checklist, and legal content governance SOP.
- Configured security headers middleware, locale configuration, and Odoo integration config scaffolding.

### Added (Milestone 2 — Bilingual SEO Engine)
- Replaced the Laravel welcome route with a locale-aware root redirect controller using `ResolveUserLocaleAction`, cookie preference, and `Accept-Language` negotiation (safe fallback to English).
- Added `SetLocaleMiddleware` with strict `id`/`en` validation, content-language response headers, and a 365-day `seyra_locale` cookie.
- Registered the complete bilingual sitemap under `/id` and `/en`, including localized static slugs and product detail routes.
- Added `LocalizedRoute`, `SeoMetaData`, and `SeoService` for canonical URLs, `hreflang` alternates, Open Graph metadata, and Organization JSON-LD.
- Added the class-based `SeoHead` Blade component and safe JSON-LD rendering.
- Added `config/seyra.php` contact and legal-governance configuration, plus the `LegalStatus` enum and public legal document translations.

### Added (Milestone 3 — Corporate Design System, Home & About Us)
- Added the corporate Blade layout, sticky bilingual navbar, compliance top strip, four-column navy footer, section headers, trust strip, and legal status badge components.
- Implemented the full six-section Home page and four-section About Us / corporate legal governance page with PT SEYRA branding, KBLI 46319, Cinnamomum burmannii positioning, product portfolio, quality process, and RFQ conversion paths.
- Added clean corporate preview pages for Products, Product Detail, Quality & Export, Request Quotation, Privacy Policy, and Terms & Conditions so the stakeholder demo has no dead links.
- Added complete English and Indonesian translation files for navigation, SEO, common UI, Home, About, Products, Quality, RFQ, and legal content.
- Added automated unit and feature coverage for locale resolution, localized routes, all 16 bilingual pages, 404 behavior, SEO metadata, Home/About content, legal status transparency, and security headers.
- Updated enterprise architecture, sitemap, legal governance, and bilingual copy/SEO documentation; added `.env.example` entries for the new configuration overrides.

### Fixed & Polished (Milestone 3 Visual & Audit Refinement)
- Fixed `LocalizedRoute::url()` to default to the active `app()->getLocale()` when no locale argument is passed, ensuring Indonesian navigation and CTA links stay within `/id/...` while `hreflang="x-default"` continues pointing to `/en/...`.
- Removed internal technical references (`config/seyra.php`, `Milestone 4`, `GOV-001`) from public About Us governance copy.
- Generated and integrated four local editorial photographs in `public/images/content/` (`hero-korintje-cinnamon.jpg`, `cinnamon-grades-assortment.jpg`, `kerinci-highland-origin.jpg`, `export-quality-inspection.jpg`) with explicit dimensions and lazy loading.
- Streamlined Home, About Us, and Trust Strip layouts for cleaner visual hierarchy, lower text density, and smoother hover transitions.
- Updated Hero copywriting (`lang/id/home.php` and `lang/en/home.php`) and expanded `C. burmannii` to the full botanical name `Cinnamomum burmannii (Korintje / Cassia Vera)`.
- Redesigned `/id/minta-penawaran` and `/en/request-quotation` into an asset-light two-tab interactive inquiry composer (`Calon Buyer` / `Mitra Pemasok`) with full Blade SSR default rendering and a CSP-safe Vite Vanilla JS module (zero `'unsafe-eval'`), formatted email, copy-to-clipboard, conditional WhatsApp button, minimalist contact sidebar, and zero internal jargon.
- Streamlined Home Section 4 (`lang/id/home.php` and `lang/en/home.php` `process` block) from four technical/plant-heavy steps into a balanced three-pillar asset-light partnership sourcing model (`Kemitraan pemasok lokal`, `Kurasi mutu & uji independen`, `Koordinasi sampel & kepatuhan dagang`).
