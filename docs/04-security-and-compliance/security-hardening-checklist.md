# Security Hardening & Data Protection Checklist

**Document ID:** `SEC-001`  
**Scope:** PT SEYRA Corporate Web Platform (Laravel 13)

---

## 1. HTTP Security Headers (`SecurityHeadersMiddleware`)
Setiap respons non-asset wajib menyertakan header berikut:
- `X-Frame-Options: SAMEORIGIN` (mencegah *clickjacking*)
- `X-Content-Type-Options: nosniff` (mencegah *MIME sniffing*)
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=()`
- `Strict-Transport-Security: max-age=31536000; includeSubDomains` (aktif saat HTTPS/production)
- `Content-Security-Policy`: membatasi sumber skrip, gaya, font, dan frame hanya ke origin tepercaya (`'self'` + domain aset resmi bila ada).

## 2. Proteksi Input, Formulir & Anti-Abuse
- **CSRF Protection:** Aktif di seluruh endpoint `POST/PUT/PATCH/DELETE` via middleware web Laravel.
- **Strict Validation (`StoreRfqRequest`):** Validasi panjang karakter, format email DNS/RFC, sanitasi *plain text*, dan *whitelist* nilai Enum (`Incoterm`).
- **Rate Limiting:** Pembatasan permintaan RFQ per IP (mis. maks. 5 kali per 10 menit) + Cloudflare Turnstile / Honeypot untuk mencegah *spam* ke Odoo CRM.

## 3. Keamanan Rahasia & Konfigurasi
- `APP_DEBUG=false` wajib di *staging* dan *production*.
- File `.env` tidak pernah di-commit ke Git (`.gitignore` diverifikasi).
- Kredensial Odoo (`ODOO_API_KEY`) dan SMTP hanya dibaca melalui `config/*.php`, tidak pernah via `env()` langsung di controller/service.

## 4. Perlindungan Data Pribadi (UU PDP & GDPR)
- Formulir RFQ menampilkan persetujuan ringkas dan tautan ke Kebijakan Privasi (`/id/kebijakan-privasi` & `/en/privacy-policy`).
- Data RFQ hanya digunakan untuk menindaklanjuti penawaran dagang resmi PT SEYRA.
