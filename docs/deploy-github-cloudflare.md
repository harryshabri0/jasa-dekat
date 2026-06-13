# Deploy JasaDekat ke GitHub + Cloudflare

Checklist ini untuk menaruh source code di GitHub dan menjalankan aplikasi di hosting/VPS yang berada di balik Cloudflare.

## Sebelum push ke GitHub

- Pastikan file `.env` tidak ikut commit. Project ini sudah mengabaikan `.env` lewat `.gitignore`.
- Commit `.env.example`, bukan `.env`.
- Jangan commit folder `vendor`, `node_modules`, `storage/logs`, atau file cache.
- Jalankan test:

```bash
composer test
```

atau di Laragon:

```bat
laragon-composer.bat test
```

## Environment production

Gunakan contoh ini di server production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-kamu.com
FORCE_HTTPS=true

SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_ENCRYPT=true
SESSION_SAME_SITE=lax

SECURITY_HEADERS_ENABLED=true
SECURITY_CSP_ENABLED=true
SECURITY_HSTS_ENABLED=true

GOOGLE_ANALYTICS_ENABLED=true
GOOGLE_ANALYTICS_ID=G-5VYL2565HT
```

Jika origin server hanya bisa diakses lewat Cloudflare, aktifkan:

```env
TRUSTED_PROXIES=*
```

Kalau origin masih bisa diakses publik langsung, lebih aman isi `TRUSTED_PROXIES` dengan IP proxy yang memang kamu percaya.

## Cloudflare

Rekomendasi pengaturan Cloudflare:

- SSL/TLS encryption mode: `Full (strict)`.
- Always Use HTTPS: aktif.
- Automatic HTTPS Rewrites: aktif.
- Brotli: aktif.
- HTTP/2 dan HTTP/3: aktif jika tersedia.
- Cache static assets: aktif untuk `/assets/*`, `/build/*`, gambar, CSS, dan JS.
- Jangan cache halaman HTML dashboard, login, register, booking, admin, provider, dan customer.
- WAF Managed Rules: aktif.
- Rate limiting tambahan untuk login/chat bisa ditambahkan di Cloudflare jika traffic sudah ramai.
- Origin server sebaiknya hanya menerima traffic dari Cloudflare.

## Cache rule contoh

Cache aman:

```text
/assets/*
/build/*
*.png
*.jpg
*.jpeg
*.webp
*.css
*.js
```

Bypass cache:

```text
/login*
/register*
/dashboard*
/customer/*
/provider/*
/admin/*
/notifications*
/services/*/bookings*
```

## Deploy command umum

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jika memakai frontend build:

```bash
npm ci
npm run build
```

## Google Analytics

Google Analytics aktif dari layout utama jika:

```env
GOOGLE_ANALYTICS_ENABLED=true
GOOGLE_ANALYTICS_ID=G-5VYL2565HT
```

Event yang sudah dikirim:

- Klik CTA hero.
- Submit pencarian hero.
- Klik kategori.
- Submit filter marketplace.
- Klik detail layanan.
- Submit diagnosa AI.
- Klik detail hasil diagnosa.
- Submit booking.

Dashboard provider dan admin memakai data internal aplikasi, bukan Google Analytics API, sehingga tetap berjalan tanpa kredensial tambahan.
