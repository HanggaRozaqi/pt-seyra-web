# System Architecture Overview — PT SEYRA Corporate & Export Platform

**Document ID:** `ARCH-001`  
**Status:** Approved for Milestone 1  
**Target Stack:** Laravel 13 (`^13.17`), PHP 8.3+, Blade SSR + Tailwind CSS v4 + Alpine.js, PostgreSQL (primary) / MySQL / SQLite (local dev), Redis Queue, Odoo CRM (JSON-RPC).

---

## 1. Tujuan Sistem
Website Company Profile **PT SEYRA (Export & Import Partner)** memiliki dua fungsi strategis utama:
1. **Kredibilitas Legal & Perbankan (KYC Readiness):** Menyajikan profil korporat, struktur tata kelola, ruang lingkup KBLI (termasuk KBLI `46319`), dan status legalitas perusahaan secara akurat (*anti-overclaim*) bagi Notaris, Bank (pembukaan rekening Giro/Valas), Instansi Pemerintah, dan mitra pemasok di Indonesia.
2. **Akuisisi Buyer Ekspor Global (*International Trade Lead Engine*):** Menyajikan katalog *Indonesian Cassia / Korintje Cinnamon* (`Cinnamomum burmannii`), standar mutu (SNI 01-3395-1994, ISO 6538, ASTA, COA Lab ISO 17025), serta form *Request for Quotation (RFQ)* yang terintegrasi secara asinkron ke **Odoo CRM (`crm.lead`)**.

---

## 2. Arsitektur Tingkat Tinggi (*High-Level Architecture*)

```mermaid
flowchart LR
    Buyer["International Buyer / Bank KYC / Regulator"] -->|HTTPS| CF["Reverse Proxy / Cloudflare / Nginx"]
    CF -->|TLS + Security Headers| Web["Laravel 13 App (Blade SSR)"]

    subgraph App["Laravel 13 Modular Layers"]
        MW["SetLocaleMiddleware (/id, /en)\nSecurityHeadersMiddleware"]
        CTRL["Thin Controllers"]
        ACT["Actions (e.g. SubmitRfqAction)"]
        DTO["Readonly DTOs & Enums"]
        ODOO_IF["OdooClientInterface"]
    end

    Web --> MW --> CTRL --> ACT
    ACT --> DB[("Database\nPostgreSQL / MySQL")]
    ACT --> MAIL["Transactional Mailer\n(Internal Alert + Buyer Auto-Reply)"]
    ACT -->|Dispatch| QUEUE["Queue Worker\n(PushRfqToOdooJob)"]
    QUEUE --> ODOO_IF
    ODOO_IF -->|ODOO_ENABLED=true| ODOO["Odoo CRM\n(JSON-RPC -> crm.lead)"]
    ODOO_IF -->|ODOO_ENABLED=false| NULL_CLIENT["NullOdooClient\n(Log & Safe Skip)"]
```

---

## 3. Prinsip Desain Arsitektur
1. **Server-Side Rendering (SSR) Pertama:** Halaman publik dirender penuh di server oleh Laravel Blade agar *crawler* mesin pencari (Google, Bing) mengindeks seluruh konten `/id` dan `/en` beserta tag `hreflang` dan `JSON-LD` tanpa ketergantungan eksekusi JavaScript sisi klien.
2. **Pemisahan Tanggung Jawab (*Clean Layered Monolith*):**
   - `Http/Controllers` hanya menerima *request* tervalidasi (`FormRequest`) dan mengembalikan `View` atau `RedirectResponse`.
   - `Actions` mengorkestrasi proses bisnis (mis. `SubmitRfqAction`: simpan ke DB -> kirim notifikasi -> antrekan sinkronisasi Odoo).
   - `Contracts/OdooClientInterface` memisahkan aplikasi web dari implementasi protokol Odoo (`OdooJsonRpcClient` vs `NullOdooClient`).
3. **Resiliensi & *Zero Data Loss* pada RFQ:** Kegagalan atau ketidaktersediaan server Odoo **tidak pernah** menggagalkan pengiriman formulir RFQ dari *buyer*. Setiap RFQ disimpan di tabel `rfq_inquiries` terlebih dahulu, lalu dikirim ke Odoo via *Queue Job* dengan *exponential backoff* dan `idempotency` berbasis ID lokal.
4. **Keamanan & Privasi *By Default*:** Seluruh respons HTTP membawa *security headers* ketat (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, dan `Content-Security-Policy`), validasi input terpusat, serta proteksi *rate-limiting* pada endpoint formulir.

---

## 4. Alur Data *Request for Quotation (RFQ)*

```mermaid
sequenceDiagram
    actor B as International Buyer
    participant C as RfqController
    participant R as StoreRfqRequest
    participant A as SubmitRfqAction
    participant DB as Database (rfq_inquiries)
    participant Q as Queue (PushRfqToOdooJob)
    participant O as Odoo CRM (crm.lead)

    B->>C: POST /{locale}/rfq
    C->>R: Validate & sanitize payload + Turnstile/rate-limit
    R-->>C: Validated RfqData DTO
    C->>A: execute(RfqData)
    A->>DB: Insert rfq_inquiries (odoo_sync_status = pending)
    A->>Q: Dispatch PushRfqToOdooJob(rfqId)
    A-->>C: Return RfqInquiry
    C-->>B: Redirect back with confirmation reference
    Q->>O: JSON-RPC create crm.lead (idempotent check)
    alt Odoo Enabled & Success
        O-->>Q: Return odoo_lead_id
        Q->>DB: Update odoo_sync_status = synced, odoo_lead_id
    else Odoo Disabled (NullOdooClient)
        Q->>DB: Update odoo_sync_status = skipped
    else Transient Error
        Q->>DB: Increment attempts, retry with backoff (or failed)
    end
```
