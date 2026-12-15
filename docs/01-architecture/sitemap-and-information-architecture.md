# Final Sitemap & Information Architecture — PT SEYRA Website

**Document ID:** `IA-001`  
**Status:** Approved for Milestone 1; bilingual routes, SEO metadata, corporate design system, Home, About Us, and preview pages implemented in Milestones 2–3. Database-backed product/legal content remains planned for Milestone 4.  
**URL Strategy:** Explicit Locale Prefix (`/id` dan `/en`) dengan root `/` melakukan *302/canonical redirect* ke locale preferensi pengguna (default `/en` untuk *browser* internasional, `/id` untuk `Accept-Language: id`).

---

## 1. Peta Sitemap Bilingual (`/id` & `/en`)

| Route Name | URL Bahasa Indonesia (`/id`) | URL Bahasa Inggris (`/en`) | Tujuan Utama & Audiens |
| :--- | :--- | :--- | :--- |
| `home` | `/id` | `/en` | Kesan pertama korporat, *value proposition* PT SEYRA, ringkasan komoditas kayu manis, pilar mutu, dan CTA RFQ. |
| `about` | `/id/tentang-kami` | `/en/about-us` | **Fokus KYC Bank & Legalitas:** Profil perusahaan, Visi-Misi, KBLI (`46319`), struktur tata kelola, status legalitas transparan, & lokasi. |
| `products.index` | `/id/produk` | `/en/products` | Katalog produk *Cinnamomum burmannii* (Korintje / Cassia Vera): Stick KA/AA, KB/A, Broken KABC/KBBC, dan Powder. |
| `products.show` | `/id/produk/{slug}` | `/en/products/{slug}` | Spesifikasi teknis per grade (kadar air, minyak atsiri, ukuran/mesh, HS Code, MOQ, kemasan ekspor, dan CTA RFQ terisi otomatis). |
| `quality` | `/id/kualitas-dan-ekspor` | `/en/quality-and-export` | **Trust Engine Buyer:** Rantai pasok Kerinci–Sumbar, SNI 01-3395-1994 vs ISO 6538 vs ASTA, pengujian lab ISO 17025, serta alur dokumen ekspor (PEB, COO, COA, Phytosanitary) & Incoterms. |
| `rfq.create` | `/id/minta-penawaran` | `/en/request-quotation` | Formulir **RFQ Terstruktur** (nama perusahaan, negara tujuan, grade produk, estimasi volume/tonase, Incoterm FOB/CIF, pelabuhan tujuan) + kontak resmi PT SEYRA. |
| `legal.privacy` | `/id/kebijakan-privasi` | `/en/privacy-policy` | Kepatuhan perlindungan data (UU PDP Indonesia & prinsip GDPR) terkait pemrosesan data kontak *buyer*. |
| `legal.terms` | `/id/syarat-ketentuan` | `/en/terms-and-conditions` | Ketentuan penggunaan situs, *disclaimer* indikasi harga/spesifikasi komoditas agrikultur. |

> **Catatan Teknis SEO:** Setiap halaman di tabel atas wajib memancarkan pasangan tag `<link rel="alternate" hreflang="id" ...>`, `<link rel="alternate" hreflang="en" ...>`, dan `<link rel="canonical" ...>`, serta tercantum di `/sitemap.xml`.

---

## 2. Pemetaan Bagian (*Sections*) per Halaman Inti

### A. Home (`/id` & `/en`)
1. **Hero Section:** Headline korporat ("Trusted Indonesian Cinnamon Export & Import Partner"), sub-headline kualitas *Korintje / Cassia Vera*, dua CTA (*Request Quotation* & *Explore Specifications*).
2. **Trust Strip / Key Metrics:** Sumber Kerinci & Sumatera Barat, target kadar air `≤ 12%`, acuan SNI/ISO 6538/ASTA, dukungan pengiriman FCL/LCL & pembayaran L/C atau T/T.
3. **Product Portfolio Overview:** Kartu 4 kategori produk utama (Premium Quills KA/AA, Standard Quills KB/A, Industrial Broken KABC/KBBC, Cinnamon Powder).
4. **Quality & Supply Chain Flow:** Ringkasan 4 langkah: *Origin Sourcing → Precision Grading → ISO 17025 Lab Testing → Export Packaging & Documentation*.
5. **Corporate & Legal Readiness Highlight:** Ringkasan entitas PT SEYRA sebagai mitra terverifikasi (tautan ke halaman *About & Legal Governance* untuk KYC Bank/mitra).
6. **Direct RFQ Banner:** Ajakan permintaan sampel atau penawaran FOB/CIF.

### B. Tentang Kami & Tata Kelola Legal (`/id/tentang-kami` & `/en/about-us`)
1. **Company Overview:** Identitas PT SEYRA sebagai perusahaan perdagangan internasional komoditas rempah unggulan Indonesia.
2. **Visi, Misi & Nilai Inti:** Integritas, Kepatuhan Regulasi, Konsistensi Mutu, Ketepatan Logistik.
3. **Corporate & Legal Governance Card (Dinamis dari `company_settings`; sementara dari `config/seyra.php`):**
   - Nama Resmi Badan Usaha
   - Bidang Usaha Utama (KBLI `46319` — Perdagangan Besar Bahan Makanan & Minuman Hasil Pertanian Lainnya)
   - Status Dokumen Legal (Akta Pendirian, SK Kemenkumham, NIB OSS RBA, NPWP — ditampilkan sesuai status aktual: *Active / In Progress*)
   - Alamat Kantor Domisili & Kontak Resmi Perusahaan
4. **Trade & Banking Compliance Statement:** Komitmen transaksi melalui jalur perbankan resmi (T/T, L/C) dan kepatuhan bea cukai & karantina Indonesia.

### C. Kualitas & Kepatuhan Ekspor (`/id/kualitas-dan-ekspor` & `/en/quality-and-export`)
1. **Matriks Standar Mutu:** Tabel perbandingan SNI 01-3395-1994, ISO 6538, dan standar kerja PT SEYRA.
2. **Keunggulan Sumber (*Single-Origin Discipline*):** Penjelasan *Cinnamomum burmannii* dari koridor Kerinci–Sumatera Barat dan kontrol umur panen.
3. **Protokol Lab & Pengendalian Risiko:** Pengujian kadar air (ISO 939), minyak atsiri (ISO 6571), logam berat (Timbal/Pb, Kadmium/Cd), Aflatoksin, dan *Salmonella* di lab terakreditasi KAN / ISO 17025.
4. **Kesiapan Dokumen Ekspor & Logistik:** Daftar dokumen standar (*Commercial Invoice, Packing List, PEB, Certificate of Origin / COO, COA, Phytosanitary Certificate, B/L*) dan opsi Incoterms (`FOB`, `CIF`, `CFR`).

---

## 3. Status Implementasi Teknis (Milestone 2 & 3)

- Seluruh 16 URL pada tabel di atas sudah terdaftar di `routes/web.php` dengan nama route `id.*` dan `en.*`; root `/` melakukan 302 ke locale terpilih (`LocaleRedirectController` + `ResolveUserLocaleAction`).
- Prefix locale divalidasi oleh `SetLocaleMiddleware`. Prefix tidak didukung dan slug yang tertukar antarbahasa mengembalikan `404`.
- `App\Support\LocalizedRoute` memetakan nama route logis ke URL lokal, termasuk parameter `{slug}` dan pembuatan tautan pengalih bahasa.
- `App\Services\SeoService` dan `App\View\Components\SeoHead` memancarkan canonical, `hreflang` `id`/`en`/`x-default`, Open Graph, dan JSON-LD `Organization`.
- Halaman About membaca `config('seyra.legal_governance')` dan merender label status melalui `App\Enums\LegalStatus` serta komponen `x-legal-status-badge`. Nilai default seluruh dokumen adalah `in_progress` (`GOV-001`).
- Sumber data produk dan legal masih berupa konfigurasi/terjemahan statis; Milestone 4 akan menggantinya dengan tabel database dan panel admin tanpa mengubah kontrak route, `hreflang`, atau komponen badge.
- Halaman preview Products, Product Detail, Quality & Export, RFQ, Privacy, dan Terms sudah tersedia sehingga tidak ada tautan mati pada demo pemangku kepentingan.
