# Odoo CRM Integration Specification (`crm.lead`)

**Document ID:** `INT-001`  
**Status:** Blueprint Approved (Implementasi Adapter pada Milestone 5)

---

## 1. Tujuan
Menghubungkan setiap permintaan penawaran (*Request for Quotation / RFQ*) dari website Laravel PT SEYRA langsung ke modul **Odoo CRM (`crm.lead`)** secara **asinkron, aman, dan idempoten**.

---

## 2. Konfigurasi Lingkungan (`.env`)

```env
ODOO_ENABLED=false
ODOO_URL=https://erp.ptseyra.com
ODOO_DB=seyra_prod
ODOO_USERNAME=api_integration@ptseyra.com
ODOO_API_KEY=
ODOO_DEFAULT_TEAM_ID=1
ODOO_TIMEOUT_SECONDS=10
```

- Ketika `ODOO_ENABLED=false`, container IoC Laravel mengikat `OdooClientInterface` ke `NullOdooClient`.
- Ketika `ODOO_ENABLED=true`, container mengikat `OdooClientInterface` ke `OdooJsonRpcClient`.

---

## 3. Mapping Field (`rfq_inquiries` → Odoo `crm.lead`)

| Kolom Website (`rfq_inquiries`) | Field Odoo (`crm.lead`) | Catatan Transformasi |
| :--- | :--- | :--- |
| `reference_code` + `company_name` | `name` | Format: `[RFQ SEYRA-RFQ-...] {company_name} - {grade_code}` |
| `company_name` | `partner_name` | Nama perusahaan calon *buyer* |
| `contact_name` | `contact_name` | Nama PIC *buyer* |
| `email` | `email_from` | Email kontak *buyer* |
| `phone` | `phone` | Nomor telepon/WhatsApp internasional |
| `country` | `country_id` (opsional lookup) / `description` | Dicatat eksplisit di deskripsi dan dipetakan ke kode negara ISO jika tersedia |
| `incoterm`, `estimated_quantity`, `destination_port`, `message` | `description` | Ringkasan terstruktur (HTML/Plain) untuk tim sales ekspor |
| Constant `'opportunity'` | `type` | Langsung masuk pipeline penjualan sebagai Opportunity atau Lead sesuai konfigurasi Odoo |
| `reference_code` | `x_web_rfq_ref` *(atau di description jika custom field belum ada)* | Kunci *idempotency* untuk mencegah duplikasi lead saat *retry* |

---

## 4. Resiliensi, Retry, dan Error Handling
1. **Queue Job (`PushRfqToOdooJob`):**
   - `$tries = 5`
   - `$backoff = [30, 120, 600, 1800, 3600]` (detik)
2. **Idempotency:** Sebelum memanggil `create` pada `crm.lead`, client memeriksa apakah `reference_code` sudah tercatat memiliki `odoo_lead_id` di database lokal atau sudah ada di Odoo.
3. **Logging & Alerting:** Error autentikasi atau jaringan dicatat tanpa membocorkan `ODOO_API_KEY` ke log. Kegagalan permanen setelah 5 percobaan memindahkan status ke `failed` agar dapat di-replay via command artisan setelah masalah Odoo teratasi.
