# ADR-001: Pemilihan Laravel 13 dan Blade SSR sebagai Core Stack Website PT SEYRA

- **Status:** Accepted
- **Date:** 2026-12-15
- **Deciders:** Engineering Lead & Founder PT SEYRA

## Konteks
PT SEYRA membutuhkan website Company Profile bilingual (Indonesia & Inggris) yang berfungsi ganda:
1. Mendukung verifikasi legalitas dan KYC perbankan di Indonesia.
2. Menarik *buyer* impor internasional untuk komoditas kayu manis (*Cinnamomum burmannii*) melalui pencarian organik (SEO) dan formulir RFQ yang andal.

Selain itu, kompetensi teknis tim utama berada di ekosistem **Laravel** dan **Odoo**, serta dukungan jangka panjang (*long-term security support*) menjadi syarat mutlak untuk aplikasi korporat.

## Keputusan
Menggunakan **Laravel 13 (`^13.17`)** pada runtime **PHP 8.3+** dengan arsitektur **Server-Side Rendering (SSR) menggunakan Blade, Tailwind CSS v4, dan Alpine.js** (tanpa SPA terpisah seperti React/Vue client-side).

## Pertimbangan & Alternatif
1. **Siklus Dukungan Framework (2026):** Laravel 11 telah mencapai *End-of-Life* (Maret 2026) dan Laravel 12 hanya menerima *security fixes* hingga Februari 2027. Laravel 13 mendapat *bug fixes* hingga Q3 2027 dan *security fixes* hingga Maret 2028.
2. **SEO & Performa:** Blade SSR menghasilkan HTML utuh langsung dari server sehingga mesin pencari dapat mengindeks halaman `/id` dan `/en`, tag `hreflang`, dan *structured data* JSON-LD secara deterministik dengan *Time to First Byte* rendah.
3. **Kompleksitas Operasional:** Satu *codebase* monolit terstruktur mengurangi biaya *deployment*, *CI/CD*, dan pemeliharaan dibanding memisahkan API backend dan frontend SPA.

## Konsekuensi
- **Positif:** Performa tinggi, SEO optimal, *onboarding* developer Laravel cepat, dan zero overhead sinkronisasi API internal untuk halaman konten publik.
- **Negatif / Mitigasi:** Jika di masa depan dibutuhkan portal B2B interaktif kompleks (mis. pelacakan kontainer *real-time*), modul interaktif dapat ditambahkan secara bertahap menggunakan Livewire atau komponen terisolasi tanpa menulis ulang situs publik.
