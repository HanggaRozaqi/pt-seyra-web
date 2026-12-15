# Legal Content Governance (Anti-Overclaim SOP)

**Document ID:** `GOV-001`  
**Tujuan:** Menjaga akurasi hukum seluruh klaim perusahaan di website PT SEYRA agar lolos verifikasi Notaris, Bank (KYC Giro/Valas), Bea Cukai, dan *buyer* internasional tanpa risiko temuan kepatuhan.

---

## 1. Aturan Emas Penyajian Status Legalitas
1. **Jangan Mengklaim Dokumen yang Belum Terbit sebagai "Active/Issued":**
   - Gunakan status eksplisit: `Active` (sudah terbit & terverifikasi), `In Progress` (sedang proses di notaris/instansi), atau `Planned` (tahap persiapan).
2. **Konsistensi Ejaan Badan Usaha:**
   - Nama PT, kode KBLI (`46319` — Perdagangan Besar Bahan Makanan dan Minuman Hasil Pertanian Lainnya), alamat domisili, dan nama pengurus wajib identik 100% dengan Akta Pendirian / SK Kemenkumham / NIB.
3. **Klaim Kualitas & Sertifikasi:**
   - Bedakan antara **Acuan Standar** (*"Processed and graded in accordance with SNI 01-3395-1994 & ISO 6538"*) dengan **Sertifikat Dimiliki** (*"ISO 17025 Lab COA provided per shipment via accredited third-party laboratories"*). Jangan mengklaim kepemilikan sertifikat (mis. Organik/HACCP/Halal) jika belum resmi terbit atas nama PT SEYRA.
4. **Klaim Spesies Botanikal:**
   - Selalu nyatakan secara jujur spesies komoditas Indonesia sebagai ***Cinnamomum burmannii*** (*Korintje / Cassia Vera / Indonesian Cinnamon*), bukan *Cinnamomum verum* (Ceylon).

---

## 2. Alur Pembaruan Data Legal di Website
Setiap ada dokumen baru terbit (mis. SK Kemenkumham terbit → NIB terbit → Rekening Giro aktif):
1. Verifikasi nomor & tanggal dokumen resmi.
2. Perbarui nilai status di `company_settings` (atau `config/seyra.php` hingga panel admin aktif).
3. Catat perubahan pada `CHANGELOG.md` jika memengaruhi halaman publik.

---

## 3. Implementasi Config-Driven Sementara (Milestone 2–3)

Sampai migrasi database dan panel admin Milestone 4 tersedia, status dokumen legal dibaca dari `config/seyra.php` pada key `legal_governance`:

```php
'legal_governance' => [
    'akta_pendirian' => ['status' => env('SEYRA_LEGAL_AKTA_PENDIRIAN_STATUS', 'in_progress')],
    'sk_kemenkumham' => ['status' => env('SEYRA_LEGAL_SK_KEMENKUMHAM_STATUS', 'in_progress')],
    'nib_oss' => ['status' => env('SEYRA_LEGAL_NIB_OSS_STATUS', 'in_progress')],
    'npwp_badan' => ['status' => env('SEYRA_LEGAL_NPWP_BADAN_STATUS', 'in_progress')],
],
```

- Nilai status dipetakan ke `App\Enums\LegalStatus`: `active`, `in_progress`, atau `planned`.
- Halaman `/id/tentang-kami` dan `/en/about-us` membaca konfigurasi tersebut dan merender badge melalui komponen `x-legal-status-badge`. Nilai default adalah `in_progress` agar demo dan review KYC tidak pernah mengklaim dokumen yang belum terbit sebagai aktif.
- Label lokal tersedia di `lang/{id,en}/common.php` pada `legal_documents.*` dan `legal_status.*`; nomor serta tanggal dokumen tidak dipublikasikan sampai terverifikasi.
- Perubahan status di environment produksi harus diikuti pembersihan/refresh config cache (`php artisan config:clear` atau `php artisan config:cache` sesuai prosedur deployment) dan pembaruan `CHANGELOG.md`.
- Milestone 4 akan memindahkan sumber status ke `company_settings`/database. Antarmuka halaman dan enum tetap menjadi kontrak tampilan; hanya sumber datanya yang berubah.
- **Larangan klaim:** dokumen hanya boleh berstatus `active` setelah diverifikasi. Referensi SNI/ISO/ASTA tetap ditulis sebagai acuan spesifikasi, dan COA laboratorium ditulis sebagai bukti pihak ketiga per pengiriman, bukan sertifikasi perusahaan.
