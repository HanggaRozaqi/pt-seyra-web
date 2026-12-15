# PT SEYRA — Corporate & Export Partner Web Platform

Official bilingual (`id` / `en`) corporate website and international *Request for Quotation (RFQ)* platform for **PT SEYRA (Export & Import Partner)**, built with **Laravel 13**, **Blade SSR**, **Tailwind CSS v4**, **Alpine.js**, and asynchronous **Odoo CRM** integration readiness.

---

## Key Capabilities

- **Bilingual Enterprise Web (`/id` & `/en`):** Localized routes, `hreflang` alternates, canonical links, and JSON-LD `Organization` schema.
- **KYC & Legal Governance Ready:** Transparent legal entity profile (`KBLI 46319`), status tracking (Akta, SK Kemenkumham, NIB OSS RBA, NPWP), and corporate compliance statements.
- **Indonesian Cinnamon (*Cinnamomum burmannii*) Specification Catalog:** Technical breakdown for Korintje / Cassia Vera grades (`KA/AA`, `KB/A`, `KABC/KBBC`, `Powder`), SNI 01-3395-1994, ISO 6538, ASTA, and ISO 17025 COA readiness.
- **Odoo-Ready RFQ Pipeline:** Resilient `OdooClientInterface` abstraction (`NullOdooClient` fallback / `OdooJsonRpcClient` production) executed asynchronously via Laravel Queues (`PushRfqToOdooJob`).
- **Security By Default:** HTTP security headers (`CSP`, `HSTS`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`), strict `FormRequest` validation, and rate limiting.

---

## Requirements

- **PHP:** `>= 8.3` (`8.4` recommended for production)
- **Composer:** `>= 2.7`
- **Node.js & npm:** `>= 20 LTS`
- **Database:** PostgreSQL 16/17 (recommended to align with Odoo) or MySQL 8.4 / SQLite (local dev & tests)
- **Cache/Queue:** Redis (production) or `database` driver (local dev)

---

## Local Setup (Laragon / Windows)

```bash
cd C:\laragon\www\pt-seyra-web

# 1. Install dependencies
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Database migration & seeders (once Milestone 4 migrations are added)
php artisan migrate --seed

# 4. Build assets & run dev server
npm run dev
php artisan serve
```

---

## Quality & Verification Commands

```bash
# Code style formatting (Laravel Pint)
./vendor/bin/pint --test

# Static analysis (Larastan / PHPStan) - once installed
./vendor/bin/phpstan analyse

# Automated test suite
php artisan test
```

---

## Architecture & Documentation

All enterprise engineering and compliance documentation lives under `/docs`:

- [System Architecture Overview](docs/01-architecture/system-overview.md)
- [Final Sitemap & Information Architecture](docs/01-architecture/sitemap-and-information-architecture.md)
- [Architecture Decision Records (ADRs)](docs/01-architecture/adr/)
- [ERD & Data Dictionary](docs/02-database/erd-and-data-dictionary.md)
- [Odoo CRM Integration Specification](docs/03-integration/odoo-crm-integration-spec.md)
- [Security Hardening Checklist](docs/04-security-and-compliance/security-hardening-checklist.md)
- [Legal Content Governance (Anti-Overclaim SOP)](docs/04-security-and-compliance/legal-content-governance.md)
