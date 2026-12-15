# ERD & Data Dictionary — PT SEYRA Web Platform

**Document ID:** `DATA-001`  
**Status:** Blueprint Approved (Implementasi Schema pada Milestone 4)

---

## 1. Entity Relationship Diagram

```mermaid
erDiagram
    COMPANY_SETTINGS {
        bigint id PK
        string legal_name
        string brand_name
        string kbli_code
        string kbli_description_id
        string kbli_description_en
        string akta_status
        string nib_status
        string npwp_status
        text address
        string city
        string email
        string phone
        timestamp updated_at
    }

    PRODUCTS {
        bigint id PK
        string slug UK
        string botanical_name
        string hs_code
        string title_id
        string title_en
        text summary_id
        text summary_en
        boolean is_active
        integer sort_order
    }

    PRODUCT_GRADES {
        bigint id PK
        bigint product_id FK
        string grade_code
        string name_id
        string name_en
        string moisture_max
        string volatile_oil_min
        string dimensions_or_mesh
        string packaging_spec
        string moq
        boolean is_active
    }

    CERTIFICATIONS {
        bigint id PK
        string code
        string name_id
        string name_en
        string issuer
        string status
        text scope_en
        text scope_id
    }

    RFQ_INQUIRIES {
        bigint id PK
        string reference_code UK
        string locale
        string company_name
        string contact_name
        string email
        string phone
        string country
        bigint product_grade_id FK
        string incoterm
        string estimated_quantity
        string destination_port
        text message
        string odoo_sync_status
        bigint odoo_lead_id
        integer sync_attempts
        text last_sync_error
        timestamp synced_at
        timestamp created_at
    }

    PRODUCTS ||--o{ PRODUCT_GRADES : "has grades"
    PRODUCT_GRADES ||--o{ RFQ_INQUIRIES : "referenced by"
```

---

## 2. Prinsip Desain Skema
1. **Bilingual Eksplisit (`_id`, `_en`):** Menghindari overhead query EAV (*Entity-Attribute-Value*) pada konten katalog yang strukturnya stabil.
2. **Auditability pada `rfq_inquiries`:** Menyimpan `reference_code` unik (mis. `SEYRA-RFQ-202612-0001`), `locale` saat pengiriman, serta status sinkronisasi Odoo (`pending`, `synced`, `skipped`, `failed`).
3. **Database Portability:** Seluruh *enum* (`LegalStatus`, `Incoterm`, `OdooSyncStatus`) disimpan sebagai `string` terindeks agar kompatibel lintas PostgreSQL, MySQL, dan SQLite.
