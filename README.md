<p align="center">
  <img src="public/assets/images/jasadekat-hero.png" alt="JasaDekat marketplace jasa lokal" width="100%">
</p>

<h1 align="center">JasaDekat</h1>

<p align="center">
  Marketplace jasa lokal dengan Smart Match, CS AI berbasis RAG, booking, review, analytics, dan dashboard multi-role.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-ff2d20?style=flat-square&logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777bb4?style=flat-square&logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8-4479a1?style=flat-square&logo=mysql&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind-CSS-06b6d4?style=flat-square&logo=tailwindcss&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-111827?style=flat-square">
</p>

JasaDekat adalah marketplace jasa lokal berbasis Laravel. Aplikasi ini membantu customer mencari layanan yang tersedia berdasarkan kategori dan kota, membuat booking, melihat reputasi provider, memakai CS AI berbasis RAG, dan mengelola proses pekerjaan sampai review.

Project ini dibuat untuk alur marketplace jasa lokal seperti servis AC, montir panggilan, tukang listrik, cleaning service, guru les, fotografer, desain digital, pertukangan, dan layanan lokal lain.

## Repo

```text
https://github.com/harryshabri0/jasa-dekat.git
```

## Daftar Isi

- [Ringkasan](#ringkasan)
- [Fitur Utama](#fitur-utama)
- [Akun Demo](#akun-demo)
- [Instalasi dengan Laragon](#instalasi-dengan-laragon)
- [Instalasi dengan Docker Desktop](#instalasi-dengan-docker-desktop)
- [Environment Penting](#environment-penting)
- [Testing](#testing)
- [Deploy ke GitHub dan Cloudflare](#deploy-ke-github-dan-cloudflare)

## Quick Start

```bash
git clone https://github.com/harryshabri0/jasa-dekat.git
cd jasa-dekat
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Lalu buka:

```text
http://127.0.0.1:8000
```

## Ringkasan

- Marketplace jasa lokal multi-role: customer, provider, admin.
- Smart Match / Diagnosa AI untuk mencocokkan kebutuhan dengan layanan aktif.
- Detail paket pekerjaan per layanan, misalnya pengecekan, cuci AC, isi freon, paket les, dokumentasi event, dan lainnya.
- Booking, reschedule, chat booking, komplain, review, dan notifikasi internal.
- CS AI dengan RAG knowledge base dan fallback manual/API.
- Dashboard analytics untuk provider dan admin.
- Google Analytics 4 event tracking.
- Security hardening: CSP, security headers, rate limit, validasi upload, session encryption.
- Siap jalan dengan Laragon atau Docker Desktop.

## Tech Stack

- Laravel 13
- PHP 8.3+
- MySQL 8
- Blade
- Tailwind CSS
- Vite
- PHPUnit
- Docker + Nginx

## Fitur Utama

### Public Marketplace

- Landing page dengan aset visual lokal.
- Daftar layanan dengan search, autocomplete, filter kategori, kota, harga, rating, verified, darurat, garansi, dan sorting.
- SEO route kategori + kota, misalnya layanan tertentu di kota tersedia.
- Detail layanan dengan harga transparan, trust score, garansi, paket pekerjaan, profil provider, review, dan form booking.
- Halaman provider publik.

### Smart Match dan Paket Pekerjaan

- User bisa menulis masalah seperti `AC kurang dingin` atau `pipa bocor`.
- Sistem mencocokkan kategori, kota, budget, urgensi, trust score, garansi, dan paket layanan.
- Smart Match bisa menyarankan paket seperti `Isi Freon`, `Pengecekan AC`, `Perbaikan Kebocoran`, atau paket lain yang tersedia.
- Jika masalah belum pasti, customer bisa memilih paket pengecekan berbayar.

### Customer

- Dashboard customer.
- Booking layanan.
- Riwayat booking.
- Cancel booking saat masih pending.
- Reschedule booking.
- Chat dengan provider di detail booking.
- Komplain booking.
- Review setelah pekerjaan selesai.
- CS AI chat.
- Hapus satu sesi atau semua riwayat CS AI.

### Provider

- Dashboard provider dengan analytics internal.
- Kelola profil dan area layanan.
- Jadwal ketersediaan mingguan.
- Kelola layanan, foto layanan, harga, garansi, paket pekerjaan, dan paket darurat.
- Terima/tolak booking.
- Ubah status pekerjaan.
- Setujui/tolak reschedule.
- Chat booking.
- Lihat review.

### Admin

- Dashboard statistik platform.
- Kelola kategori.
- Verifikasi, block, dan unblock provider.
- Lihat user, booking, review, komplain, dan riwayat AI chat.
- Update status komplain.
- Lihat kategori paling terisi, kota paling ramai, layanan paling dilihat, provider performa terbaik, tren booking, dan status booking.

### CS AI dan RAG

CS AI memakai knowledge base internal dari tabel:

```text
ai_knowledge_documents
```

RAG dipakai agar jawaban AI tetap mengikuti aturan aplikasi, seperti:

- cara booking
- aturan review
- kategori layanan
- batasan AI
- eskalasi ke admin
- data layanan yang tersedia

Jika API provider AI gagal atau API key kosong, sistem tetap memberi jawaban fallback manual.

### Analytics

Google Analytics 4 aktif lewat environment:

```env
GOOGLE_ANALYTICS_ENABLED=true
GOOGLE_ANALYTICS_ID=G-5VYL2565HT
```

Event yang dilacak:

- Klik CTA hero.
- Submit pencarian.
- Klik kategori.
- Submit filter marketplace.
- Klik detail layanan.
- Submit diagnosa AI.
- Klik detail hasil diagnosa.
- Submit booking.

Dashboard provider dan admin menggunakan data internal aplikasi, sehingga tetap berjalan tanpa Google Analytics API.

## Akun Demo

Semua akun demo menggunakan password:

```text
password
```

| Role | Email |
| --- | --- |
| Admin | admin@jasadekat.test |
| Customer | customer@jasadekat.test |
| Provider | provider@jasadekat.test |

## Instalasi dengan Laragon

Pastikan Laragon dan MySQL berjalan. Project ini sudah disiapkan dengan helper untuk PHP Laragon.

Setup awal:

```powershell
powershell -ExecutionPolicy Bypass -File scripts\laragon-setup.ps1
```

Atau jalankan manual:

```bat
laragon-composer.bat install
laragon-artisan.bat key:generate
laragon-artisan.bat migrate --seed
laragon-artisan.bat storage:link
```

Jalankan server:

```bat
laragon-serve.bat
```

Buka aplikasi:

```text
http://127.0.0.1:8000
```

Perintah Artisan:

```bat
laragon-artisan.bat route:list
laragon-artisan.bat migrate
laragon-artisan.bat db:seed
```

Perintah test:

```bat
laragon-composer.bat test
```

Stop server port 8000:

```bat
laragon-stop-8000.bat
```

## Instalasi dengan Docker Desktop

Jalankan container:

```bash
docker compose up -d --build
```

Masuk ke container app:

```bash
docker compose exec app bash
```

Setup Laravel:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Buka aplikasi:

```text
http://localhost:8080
```

Database MySQL container bisa diakses dari host melalui:

```text
127.0.0.1:3307
```

## Instalasi Lokal Tanpa Laragon/Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Build asset jika dibutuhkan:

```bash
npm install
npm run build
```

## Environment Penting

Database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jasadekat
DB_USERNAME=root
DB_PASSWORD=
```

Session dan security:

```env
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=false
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

SECURITY_HEADERS_ENABLED=true
SECURITY_CSP_ENABLED=true
SECURITY_HSTS_ENABLED=false
```

AI provider:

```env
AI_PROVIDERS=openrouter,groq,gemini,nvidia
AI_TIMEOUT=20

OPENROUTER_API_KEY=
OPENROUTER_MODEL=deepseek/deepseek-chat

GROQ_API_KEY=
GROQ_MODEL=llama-3.1-8b-instant

GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash

NVIDIA_API_KEY=
NVIDIA_MODEL=meta/llama-3.1-8b-instruct
```

Production behind Cloudflare:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-kamu.com
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true
SECURITY_HSTS_ENABLED=true
TRUSTED_PROXIES=*
```

Catatan: gunakan `TRUSTED_PROXIES=*` hanya jika origin server memang berada di balik proxy yang kamu percaya, misalnya Cloudflare.

## Testing

Jalankan semua test:

```bat
laragon-composer.bat test
```

Atau:

```bash
composer test
```

Saat README ini dibuat, test terakhir yang berjalan:

```text
47 tests, 197 assertions
```

## Struktur Folder

```text
app/Http/Controllers      Controller aplikasi
app/Http/Requests         Form request dan validasi
app/Models                Model Eloquent
app/Enums                 Enum status dan role
app/Services              AI, Smart Match, notification
app/Support               Helper domain aplikasi
config                    Konfigurasi aplikasi
database/migrations       Struktur database
database/seeders          Data awal dan akun demo
resources/views           Blade views
public/assets             CSS, JS, dan gambar lokal
routes/web.php            Route utama aplikasi
tests/Feature             Test fitur
docker/nginx              Konfigurasi Nginx Docker
docs                      Dokumentasi tambahan
```

## Dokumentasi Tambahan

- [Arsitektur Project](docs/tahap-1-arsitektur.md)
- [Database Design](docs/database-design.md)
- [Daftar Route](docs/routes.md)
- [Struktur Folder](docs/struktur-folder.md)
- [Rencana Implementasi](docs/rencana-implementasi.md)
- [Deploy GitHub + Cloudflare](docs/deploy-github-cloudflare.md)

## Troubleshooting

### Error OpenSSL di Laragon

Jika muncul error:

```text
Call to undefined function Illuminate\Encryption\openssl_cipher_iv_length()
```

Pastikan aplikasi dijalankan lewat:

```bat
laragon-serve.bat
```

Script ini memakai `php.local.ini` yang sudah mengaktifkan extension penting seperti OpenSSL.

Jika masih error, hentikan server lama lalu jalankan ulang:

```bat
laragon-stop-8000.bat
laragon-serve.bat
```

### Asset 404 di Server Lokal

Project ini memakai `server.php` agar file dari `public/assets` bisa diakses saat memakai PHP built-in server. Jalankan server dari root project:

```bat
laragon-serve.bat
```

### CS AI Tidak Menjawab dari Provider API

Periksa API key di `.env`. Jika API key kosong atau provider gagal, aplikasi tetap memakai fallback manual berbasis RAG.

## Deploy ke GitHub dan Cloudflare

Checklist lengkap ada di:

[docs/deploy-github-cloudflare.md](docs/deploy-github-cloudflare.md)

Ringkasnya:

- Jangan commit `.env`.
- Jalankan test sebelum push.
- Gunakan `APP_DEBUG=false` di production.
- Gunakan HTTPS dan secure cookie di production.
- Aktifkan Cloudflare SSL mode `Full (strict)`.
- Cache hanya static assets, jangan cache halaman dashboard/login/booking.

## Roadmap

- Payment gateway.
- Maps dan radius pencarian.
- Kalender provider yang lebih interaktif.
- Moderasi review lebih lengkap.
- Notifikasi email/WhatsApp.
- Export laporan admin.

## License

MIT.
