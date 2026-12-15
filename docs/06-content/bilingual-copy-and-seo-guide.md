# Bilingual Copy & SEO Guide — PT SEYRA

**Document ID:** `CONTENT-001`  
**Status:** Active for Milestones 2–3  
**Audience:** Founders, copy editors, marketing/export staff, and engineers updating public content.

This guide is the operational reference for English (`en`) and Bahasa Indonesia (`id`) copy on the PT SEYRA corporate and export website. It complements `GOV-001` (legal content governance), `IA-001` (sitemap and information architecture), and `ARCH-001` (system overview).

---

## 1. Editorial Principles & Tone of Voice

PT SEYRA speaks as an **authoritative Indonesian B2B export and import partner**. The voice is precise, calm, verifiable, and commercial — not promotional or exaggerated.

### 1.1 Shared Rules

1. **State facts, not superlatives.** Prefer "graded to published references" over "world's best cinnamon".
2. **Name the grade and parameter.** Say "KA / Vera AA-AAA, moisture target ≤ 12.0% pre-stuffing" rather than "premium quality".
3. **Separate standards from certifications.** A reference standard describes a specification framework. It is not a certificate held by PT SEYRA.
4. **Use official terms consistently.** Keep KBLI `46319`, the legal entity name, and the botanical species identical in both languages.
5. **Write for two readers at once.** Indonesian pages must satisfy notaries, banks, and local partners; English pages must satisfy international spice buyers, their laboratories, and import compliance teams.
6. **No placeholder copy.** Lorem ipsum, bracketed placeholders, and unreviewed claims must never reach the stakeholder demo.
7. **No shipping promise without a qualifier.** Specifications, availability, and prices are "confirmed in writing at quotation stage" unless a signed contract exists.

### 1.2 English Voice

- Short, direct sentences with international trade vocabulary: *grade, lot, shipment, pre-stuffing, COA, Incoterm, destination port, letter of credit*.
- Use "we" for PT SEYRA's operating commitments and "the buyer" for counterparties.
- Use Indonesian terms only where they are official or unavoidable in context (KBLI title, Akta Pendirian, PEB, Barantin), and provide the English equivalent where it helps the reader.
- Prefer "Indonesian Cassia (Korintje / Cassia Vera)" after first introducing *Cinnamomum burmannii*.

### 1.3 Bahasa Indonesia Voice

- Use standard Indonesian business language: *sumber daya, pasokan, pengiriman, kadar air, minyak atsiri, dokumen kepabeanan*.
- Keep established trade and finance abbreviations unchanged: *T/T, L/C, FOB, CFR, CIF, COA, PEB, COO*.
- Translate status labels clearly: `active` → **Aktif**, `in_progress` → **Sedang Diproses**, `planned` → **Direncanakan**.
- Avoid literal translation of English marketing phrases if the result sounds unnatural; prioritise accuracy and clarity.

---

## 2. Botanical, Origin & Quality Naming Rules

### 2.1 Species Naming (Non-Negotiable)

The product is ***Cinnamomum burmannii*** — Indonesian Cassia, Korintje cinnamon, or Cassia Vera.

**Always use:**

- *Cinnamomum burmannii*
- Indonesian Cassia
- Korintje cinnamon
- Cassia Vera

**Never use as a species description:**

- Ceylon cinnamon
- *Cinnamomum verum*
- "true cinnamon" (unless explaining what the product is *not*)

Correct transparency sentence:

> "Cinnamomum burmannii is Indonesian Cassia (Korintje / Cassia Vera). It is not Ceylon cinnamon (Cinnamomum verum)."

This distinction is material for EU/EFSA coumarin assessments and importer food-safety filings. Technical accuracy outranks marketing convenience.

### 2.2 Origin

- **English:** Kerinci (Jambi) – West Sumatra, Indonesia
- **Bahasa Indonesia:** Kerinci (Jambi) – Sumatera Barat, Indonesia

Use "highland corridor" / "koridor dataran tinggi" only when describing the sourcing area. Do not imply certified organic origin or a named farm collective unless that arrangement is documented.

### 2.3 Grade Naming

Keep the commercial grade names unchanged in both languages:

| Slug | Grade presentation | English category | Bahasa Indonesia category |
| :--- | :--- | :--- | :--- |
| `korintje-ka-aa` | KA / Vera AA-AAA | Premium Stick / Quills | Batang Premium / Quills |
| `korintje-kb-a` | KB / Vera A | Standard Commercial Quills | Batang Komersial Standar |
| `korintje-broken-kabc` | Broken KABC / KBBC | Industrial Extraction & Grinding | Ekstraksi & Penggilingan Industrial |
| `korintje-powder` | Cinnamon Powder | Ground Cassia | Cassia Giling |

Grade names are commercial identifiers; do not invent a fifth grade or rename a slug without updating routes, translation keys, and tests.

### 2.4 Reference Standards vs. Per-Shipment Evidence

Use this distinction throughout both language files:

- **Reference standard:** "processed and graded in accordance with SNI 01-3395-1994, ISO 6538:1997, and ASTA cleanliness guidelines."
- **Per-shipment evidence:** "Certificate of Analysis (COA) issued per shipment via KAN / ISO/IEC 17025 accredited third-party laboratories."
- **Never claim:** PT SEYRA holds Organic, HACCP, or ISO company certificates that have not been issued.

Acceptable quality facts:

- SNI 01-3395-1994 reference: moisture max 14.0%, total ash max 5.0%, foreign matter max 0.50%, volatile oil min 1.75% (AA/A), 1.50% (B), 1.25% (C).
- ISO 6538:1997 methods: moisture via toluene distillation (ISO 939), volatile oil via Clevenger hydrodistillation (ISO 6571), acid-insoluble ash max 1.0% (ISO 930).
- PT SEYRA export target: moisture ≤ 12.0% pre-stuffing, zero visual mould/excreta tolerance, COA covering heavy metals (Pb/Cd), aflatoxins, and microbiology (Salmonella negative/25 g).

---

## 3. Legal & KYC Content Rules

Follow `GOV-001` for every public legal claim.

### 3.1 Legal Entity and KBLI

- Legal entity display name: **PT SEYRA** (configured through `SEYRA_LEGAL_NAME`; default `PT SEYRA`).
- Primary KBLI: **46319**.
- Official Indonesian title: *Perdagangan Besar Bahan Makanan dan Minuman Hasil Pertanian Lainnya*.
- English translation: *Wholesale of Other Agricultural Food and Beverage Products*.

Always show both the Indonesian official title and the English translation in the legal governance matrix. KBLI is an Indonesian classification, so the official title remains Indonesian even on English pages.

### 3.2 Document Status

Never write "active", "issued", "approved", or "registered" for a document unless the status has been verified and set accordingly. The default content state for all four documents is **`in_progress`**:

- Akta Pendirian / Deed of Establishment
- SK Kemenkumham / Ministry of Law and Human Rights Decree
- NIB OSS RBA / Business Identification Number
- NPWP Badan / Corporate Tax Identification Number

Document numbers and dates are not public until issued and verified. They are shared through the official corporate verification channel.

---

## 4. Translation File Architecture (`lang/{locale}/*.php`)

All public copy lives in Laravel PHP translation files. The two locales must stay structurally identical.

| File | Purpose | Typical keys |
| :--- | :--- | :--- |
| `nav.php` | Navigation, top compliance strip, footer | `links.*`, `actions.*`, `footer.*` |
| `seo.php` | Page titles, meta descriptions, Organization description | `home.*`, `about.*`, `products.index.*`, `organization.*` |
| `common.php` | Shared labels, legal statuses, legal document names, KBLI | `legal_status.*`, `legal_documents.*`, `labels.*`, `kbli.*` |
| `home.php` | Six Home sections | `hero.*`, `trust.*`, `products.*`, `process.*`, `governance.*`, `cta.*` |
| `about.php` | Four About sections | `hero.*`, `overview.*`, `principles.*`, `governance.*`, `compliance.*` |
| `pages.php` | Product, Quality, RFQ, Privacy, Terms copy | `products.*`, `quality.*`, `rfq.*`, `legal.*` |

### 4.1 Structural Rules

1. Add or remove a key in **both** `lang/en` and `lang/id` in the same change.
2. Use nested arrays for repeated content (cards, steps, rows, legal sections) so Blade can loop over them.
3. Use Laravel placeholders for dynamic values: `:brand`, `:kbli`, `:year`, `:kbli_title`. Never hard-code a brand, KBLI code, year, or email inside a translation string.
4. Do not include HTML in translation strings. Keep markup in Blade components.
5. Avoid dotted literal keys such as `'products.index' => [...]`. Use nested arrays (`'products' => ['index' => [...] ]`) so `__('seo.products.index.title')` resolves correctly.
6. Use plain text for prices, grades, percentages, and standards. Do not use typographic lookalikes where a numeric comparison matters; `≤ 12.0%` is the canonical moisture target.
7. Keep English and Indonesian key parity covered by tests: every route must render 200, and Home/About content assertions guard the critical claims.

### 4.2 Adding a Page or Section

1. Add the route in `routes/web.php` under both `/id` and `/en` groups with the same logical name.
2. Add the logical name to `LocalizedRoute::LOGICAL_ROUTES`.
3. Add SEO title/description in both `lang/*/seo.php` files.
4. Add page copy in `lang/*/pages.php` or the relevant page file.
5. Create/extend the Blade view and pass `SeoService::forPage()` metadata from the controller.
6. Add the route to `LocaleRoutingTest` and SEO assertions to `SeoMetadataTest`.

---

## 5. Routing & URL Conventions

- Every public page uses an explicit locale prefix: `/id/...` or `/en/...`.
- Root `/` never renders a page. It returns a 302 to `/en` or `/id` based on cookie, then `Accept-Language`, then default English.
- Route names are `{locale}.{logical}` (for example `id.about`, `en.products.show`).
- Use `App\Support\LocalizedRoute` for links, language switching, and alternates. Do not hand-build `/id/...` or `/en/...` paths in Blade.
- Localized static slugs:

  | Logical route | `/id` | `/en` |
  | :--- | :--- | :--- |
  | `home` | `/id` | `/en` |
  | `about` | `/id/tentang-kami` | `/en/about-us` |
  | `products.index` | `/id/produk` | `/en/products` |
  | `products.show` | `/id/produk/{slug}` | `/en/products/{slug}` |
  | `quality` | `/id/kualitas-dan-ekspor` | `/en/quality-and-export` |
  | `rfq.create` | `/id/minta-penawaran` | `/en/request-quotation` |
  | `legal.privacy` | `/id/kebijakan-privasi` | `/en/privacy-policy` |
  | `legal.terms` | `/id/syarat-ketentuan` | `/en/terms-and-conditions` |

- Product slugs are language-neutral and identical in both locales.
- The language switcher maps the current route and parameters to the other locale. On `/id/tentang-kami` it must link to `/en/about-us`; on `/id/produk/korintje-ka-aa` it must link to `/en/products/korintje-ka-aa`.

---

## 6. SEO Conventions

`App\Services\SeoService` builds `SeoMetaData`; `resources/views/components/seo-head.blade.php` renders the `<head>` tags. Every page using the corporate layout passes `seo` metadata.

### 6.1 Title & Description

- `seo.{page}.title`: concise, brand-anchored, and specific (aim for 50–65 characters where practical).
- `seo.{page}.description`: one clear sentence of 140–160 characters covering the buyer or governance intent.
- Do not duplicate the same generic title across every product detail page. The current product-detail title is intentionally generic until Milestone 4 supplies per-grade SEO fields from the database.

### 6.2 Canonical URL

- Canonical is generated from `$request->url()` and automatically excludes query strings.
- UTM and other tracking parameters must not appear in `<link rel="canonical">`.
- Never point a localized page's canonical to the other language. Each language version is self-canonical.

### 6.3 `hreflang`

Every page emits:

- `<link rel="alternate" hreflang="id" ...>`
- `<link rel="alternate" hreflang="en" ...>`
- `<link rel="alternate" hreflang="x-default" ...>` (English)

`LocalizedRoute::alternates()` derives these values from the active route and its parameters. Do not hard-code them.

### 6.4 JSON-LD

The site publishes a Schema.org `Organization` block with:

- `@context`: `https://schema.org`
- `@type`: `Organization`
- `name`: PT SEYRA
- `url`, `logo`, `description`, `email`
- `areaServed`: Worldwide
- `knowsAbout`: `Cinnamomum burmannii`, `Indonesian Korintje Cinnamon`, `Cassia Vera Export`

JSON-LD is encoded with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG`. Keep it valid JSON and do not insert user-controlled content into it.

### 6.5 Open Graph

- `og:title`, `og:description`, `og:url`, `og:type`, and `og:locale` are derived from the page metadata.
- The default image is `/images/brand/pt-seyra-logo.jpg`.
- `og:locale` uses `en_US` for English and `id_ID` for Indonesian.

### 6.6 Local Editorial Photography (`public/images/content/`)

All content photography is hosted locally under `public/images/content/` to comply with strict `Content-Security-Policy` (`img-src 'self'`) and prevent CLS with explicit `width` and `height` attributes:

- `hero-korintje-cinnamon.jpg` (`1152x864`): Home Hero visual anchor (*Cinnamomum burmannii* clean-scraped sticks).
- `cinnamon-grades-assortment.jpg` (`1344x756`): Four-grade visual showcase (KA, KB, Broken KABC, Powder) for Home and Products.
- `kerinci-highland-origin.jpg` (`1344x756`): Kerinci–West Sumatra highland agroforestry origin visual for Home and About Us.
- `export-quality-inspection.jpg` (`1344x756`): Hygienic export sorting and inspection visual for About Us trade compliance.

---

## 7. Safely Updating Legal Document Status

### 7.1 Configuration Location

Status is currently read from `config/seyra.php` under `legal_governance`:

```php
'legal_governance' => [
    'akta_pendirian' => ['status' => env('SEYRA_LEGAL_AKTA_PENDIRIAN_STATUS', 'in_progress')],
    'sk_kemenkumham' => ['status' => env('SEYRA_LEGAL_SK_KEMENKUMHAM_STATUS', 'in_progress')],
    'nib_oss' => ['status' => env('SEYRA_LEGAL_NIB_OSS_STATUS', 'in_progress')],
    'npwp_badan' => ['status' => env('SEYRA_LEGAL_NPWP_BADAN_STATUS', 'in_progress')],
],
```

Allowed values map to `App\Enums\LegalStatus`:

| Stored value | English label | Indonesian label | Use when |
| :--- | :--- | :--- | :--- |
| `active` | Active | Aktif | Document is issued and verified |
| `in_progress` | In Progress | Sedang Diproses | Process is underway, not yet verified |
| `planned` | Planned | Direncanakan | Preparation stage only |

### 7.2 Update Procedure

1. Obtain the verified document reference and date.
2. Set the matching environment variable in the target environment (or the config default for a controlled deployment).
3. Deploy and refresh configuration cache.
4. Confirm both `/id/tentang-kami` and `/en/about-us` render the new badge and label.
5. Record the public-facing change in `CHANGELOG.md`.
6. Run the quality gate before release.

Do **not** set `active` merely to make the company appear more established. A wrong KYC badge is a compliance defect, not a design tweak.

### 7.3 Milestone 4 Migration

The database-backed `company_settings` workflow will replace `config/seyra.php` as the source of truth. Keep the same enum values, labels, and anti-overclaim rules so the About page and tests continue to behave consistently.

---

## 8. Review Checklist

### Copy & Compliance

- [ ] *Cinnamomum burmannii* is named correctly; no CEYLON/*C. verum* claim is made.
- [ ] KBLI `46319` and its official/English titles are correct.
- [ ] Moisture target is written as ≤ 12.0% pre-stuffing.
- [ ] Reference standards are described as references, not company certifications.
- [ ] Laboratory COA is described as per-shipment third-party evidence.
- [ ] Legal statuses match the verified source and are not overstated.
- [ ] T/T, L/C, PEB, COO, and Barantin are spelled consistently.
- [ ] English and Indonesian files contain the same key structure.

### Technical

- [ ] `LocalizedRoute` is used for internal links and language switching.
- [ ] New pages have route names under both locale groups and a logical route entry.
- [ ] `SeoService` is used for title, description, canonical, alternates, and JSON-LD.
- [ ] `./vendor/bin/pint --test`, `./vendor/bin/phpstan analyse --no-progress`, `php artisan test`, and `npm run build` pass.

---

## 9. Documentation & Change Log

Any change that affects public routes, legal claims, certification language, or document status must update at least one of:

- `CHANGELOG.md`
- `docs/01-architecture/sitemap-and-information-architecture.md`
- `docs/04-security-and-compliance/legal-content-governance.md`
- this guide (`docs/06-content/bilingual-copy-and-seo-guide.md`)

The goal is a website that a notary, bank compliance officer, and international buyer can all evaluate without finding a gap between the copy, the documents, and the code.
