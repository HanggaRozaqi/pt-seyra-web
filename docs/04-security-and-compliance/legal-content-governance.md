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
2. Perbarui nilai status di `company_settings` (atau seeder/config hingga panel admin aktif).
3. Catat perubahan pada `CHANGELOG.md` jika memengaruhi halaman publik.
