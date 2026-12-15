# ADR-003: Standardisasi Database PostgreSQL dengan Kompatibilitas Lokal Fleksibel

- **Status:** Accepted
- **Date:** 2026-12-15
- **Deciders:** Engineering Lead & Founder PT SEYRA

## Konteks
PT SEYRA berencana mengintegrasikan website Laravel dengan ekosistem ERP **Odoo** (yang secara natif berjalan di atas PostgreSQL). Di sisi lain, lingkungan pengembangan lokal (Laragon di Windows) sering memakai SQLite atau MySQL sebelum *deployment* ke server produksi.

## Keputusan
1. Menetapkan **PostgreSQL (16/17)** sebagai target database standar untuk lingkungan *staging* dan *production*.
2. Menulis seluruh *migration*, *query builder*, dan *Eloquent model* agar bersifat *database-agnostic* (standar ANSI/Laravel Schema Builder) sehingga tetap berjalan mulus di **SQLite** (untuk *automated test suite* dan pengembangan cepat) maupun **MySQL/PostgreSQL**.

## Pertimbangan & Alternatif
- Menggunakan fungsi SQL spesifik MySQL (seperti `ENUM` native MySQL atau `JSON_EXTRACT` non-standar) dihindari karena menyulitkan migrasi lintas *driver*.
- Menggunakan *PHP Backed Enums* yang dipetakan ke kolom `string` terindeks di database memberikan *type safety* di kode PHP tanpa mengunci skema pada satu mesin database tertentu.

## Konsekuensi
- **Positif:** Tim DevOps cukup mengelola satu jenis RDBMS (*PostgreSQL*) untuk Odoo dan Laravel di produksi; *test suite* dapat berjalan sangat cepat di SQLite `:memory:` pada CI/CD.
- **Negatif / Mitigasi:** Pengembang wajib menguji migrasi terhadap PostgreSQL sebelum rilis *staging* untuk memastikan kesesuaian tipe indeks dan *case-sensitivity* pada pencarian (`ILIKE` vs `LIKE` ditangani lewat scope model).
