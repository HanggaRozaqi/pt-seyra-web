# ADR-002: Strategi Lokalisasi URL Prefix (`/id` dan `/en`) serta Pemisahan Konten Bilingual

- **Status:** Accepted
- **Date:** 2026-12-15
- **Deciders:** Engineering Lead & Founder PT SEYRA

## Konteks
Website PT SEYRA harus melayani dua segmen bahasa dengan kebutuhan berbeda: Bahasa Indonesia (Notaris, Bank KYC, instansi, pemasok lokal) dan Bahasa Inggris (*buyer* ekspor internasional). Diperlukan strategi *routing* dan penyimpanan terjemahan yang ramah SEO dan mudah dipelihara.

## Keputusan
1. Menggunakan **URL prefix eksplisit** (`/id/...` dan `/en/...`) untuk seluruh halaman publik, dengan *named routes* yang konsisten dan *slug* terlokalisasi untuk halaman statis utama.
2. Root URL (`/`) melakukan *redirect* ke locale terpilih berdasarkan *cookie/session* atau header `Accept-Language` (fallback ke `en`).
3. Memisahkan konten menjadi dua mekanisme:
   - **UI & teks statis:** File PHP standar Laravel di `lang/id/*.php` dan `lang/en/*.php`.
   - **Data dinamis (produk, grade, legalitas, sertifikasi):** Kolom terstruktur di database dengan akhiran `_id` dan `_en` (atau *accessor* berbasis `app()->getLocale()`).

## Pertimbangan & Alternatif
- *Session-only switching* (URL sama `/about` untuk dua bahasa) ditolak karena menyulitkan Google mengindeks versi bahasa secara terpisah dan memutus akurasi tag `hreflang`.
- *Subdomain* (`id.seyra.com`, `en.seyra.com`) ditolak karena memecah otoritas domain dan menambah kompleksitas SSL/konfigurasi DNS di fase awal.

## Konsekuensi
- **Positif:** URL bersih dan dapat dibagikan langsung (*shareable*) sesuai bahasa lawan bicara (mis. kirim tautan `/id/tentang-kami` ke Bank, kirim `/en/products` ke *buyer* Eropa), serta mendukung penuh `<link rel="alternate" hreflang="...">` dan `sitemap.xml` multibahasa.
- **Negatif / Mitigasi:** Setiap rute baru harus didaftarkan pada grup prefix locale dan diuji oleh `SetLocaleMiddleware` agar hanya menerima `id` atau `en` (mengembalikan `404` untuk prefix tak valid).
