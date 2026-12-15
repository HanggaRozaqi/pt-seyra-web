# ADR-004: Integrasi Asinkron ke Odoo CRM via Queue & Pola `OdooClientInterface` (`NullOdooClient`)

- **Status:** Accepted
- **Date:** 2026-12-15
- **Deciders:** Engineering Lead & Founder PT SEYRA

## Konteks
Formulir *Request for Quotation (RFQ)* adalah titik konversi paling kritis bagi bisnis ekspor PT SEYRA. Pada fase peluncuran awal website (untuk mendukung legalitas PT dan *company profile*), server **Odoo** mungkin belum aktif atau sedang dalam tahap *provisioning*, dan di produksi jaringan antar-server bisa mengalami latensi atau *downtime* sementara.

## Keputusan
1. Mendefinisikan kontrak `App\Contracts\OdooClientInterface` untuk seluruh operasi sinkronisasi ke Odoo (dimulai dari pembuatan `crm.lead`).
2. Menyediakan dua implementasi:
   - `NullOdooClient` (aktif saat `ODOO_ENABLED=false`) yang mencatat audit log lokal dan menandai status sinkronisasi sebagai `skipped` tanpa error.
   - `OdooJsonRpcClient` (aktif saat `ODOO_ENABLED=true`) yang berkomunikasi dengan endpoint JSON-RPC Odoo.
3. Seluruh pengiriman ke Odoo dijalankan secara asinkron melalui `PushRfqToOdooJob` pada Laravel Queue dengan mekanisme *retry* (*exponential backoff*) dan pengecekan *idempotency* agar tidak menciptakan *lead* ganda.

## Pertimbangan & Alternatif
- Pemanggilan HTTP sinkron di dalam `RfqController` ditolak karena akan memperlambat respons ke *buyer* dan menyebabkan hilangnya data RFQ jika Odoo sedang *maintenance*.

## Konsekuensi
- **Positif:** Website dapat langsung masuk *production* hari ini tanpa menunggu kesiapan instance Odoo; data RFQ selalu tersimpan aman di database lokal (`rfq_inquiries`) sebagai *source of truth* cadangan; aktivasi Odoo cukup melalui perubahan variabel lingkungan (`.env`).
- **Negatif / Mitigasi:** Produksi wajib menjalankan *Queue Worker* (mis. via Supervisor) serta pemantauan `failed_jobs` agar kegagalan sinkronisasi setelah batas *retry* dapat segera ditindaklanjuti atau dijalankan ulang.
