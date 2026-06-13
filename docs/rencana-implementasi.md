# Rencana Implementasi

Project dibangun bertahap agar setiap bagian bisa dites dan didemokan.

## Tahap 1 - Arsitektur dan Perencanaan

Output:

- Arsitektur project.
- Database design.
- Daftar route.
- Struktur folder.
- Rencana implementasi.

Status:

```text
Selesai
```

## Tahap 2 - Migration, Model, Seeder, Middleware Role

Output:

- Migration semua tabel utama.
- Model dan relasi Eloquent.
- Enum atau constant untuk role dan status.
- Seeder data demo.
- Middleware role.

Urutan kerja:

1. Install Laravel dan Breeze.
2. Konfigurasi database.
3. Buat migration:
   - users update fields.
   - service_categories.
   - provider_profiles.
   - services.
   - service_images.
   - bookings.
   - reviews.
   - ai_chat_sessions.
   - ai_chat_messages.
4. Buat model:
   - ProviderProfile.
   - ServiceCategory.
   - Service.
   - ServiceImage.
   - Booking.
   - Review.
   - AIChatSession.
   - AIChatMessage.
5. Lengkapi relasi model.
6. Buat enum atau constant.
7. Buat middleware role.
8. Buat seeder data demo.
9. Jalankan migrate seed.

## Tahap 3 - Authentication dan Dashboard Role

Output:

- Register, login, logout.
- Redirect dashboard sesuai role.
- Dashboard customer.
- Dashboard provider.
- Dashboard admin.

Urutan kerja:

1. Install Laravel Breeze.
2. Tambah field role pada proses register.
3. Buat redirect dashboard berdasarkan role.
4. Buat middleware role di route.
5. Buat layout dashboard.
6. Buat halaman ringkasan tiap role.

## Tahap 4 - Marketplace Jasa

Output:

- Landing page.
- Daftar jasa.
- Search jasa.
- Filter kategori.
- Filter kota.
- Detail layanan.
- Profil provider.

Urutan kerja:

1. Buat public controller.
2. Buat query listing layanan aktif.
3. Tambah filter search, kategori, kota.
4. Buat card layanan.
5. Buat detail layanan.
6. Tampilkan provider, rating, dan review.
7. Tambah tombol booking untuk customer.

## Tahap 5 - Booking Workflow

Output:

- Customer membuat booking.
- Provider menerima atau menolak booking.
- Provider memulai pekerjaan.
- Provider menyelesaikan pekerjaan.
- Customer melihat riwayat dan status.

Urutan kerja:

1. Buat Form Request booking.
2. Buat store booking.
3. Validasi customer tidak booking layanan miliknya sendiri.
4. Buat halaman booking customer.
5. Buat halaman booking provider.
6. Tambahkan aksi status:
   - accept.
   - reject.
   - in_progress.
   - complete.
   - cancel.
7. Pastikan transisi status valid.

## Tahap 6 - Review System

Output:

- Customer review booking completed.
- Satu booking satu review.
- Rating rata-rata provider.

Urutan kerja:

1. Buat Form Request review.
2. Buat halaman form review.
3. Validasi booking milik customer.
4. Validasi booking status completed.
5. Validasi booking belum punya review.
6. Simpan rating dan komentar.
7. Tampilkan review di detail layanan dan provider.
8. Hitung average rating provider.

## Tahap 7 - AI CS Chat Multi-Provider Fallback

Output:

- Halaman CS AI Chat.
- Penyimpanan sesi chat.
- Penyimpanan message user dan assistant.
- Service layer AI.
- Multi-provider fallback.

Urutan kerja:

1. Buat config `config/ai.php`.
2. Buat `AIProviderInterface`.
3. Buat `AIProviderException`.
4. Buat provider:
   - OpenRouterProvider.
   - GroqProvider.
   - GeminiProvider.
   - NvidiaProvider.
5. Buat `AIProviderManager`.
6. Buat `AIChatService`.
7. Buat prompt system CS AI.
8. Buat controller chat.
9. Simpan provider yang berhasil digunakan.
10. Log error provider yang gagal.
11. Tambah fallback manual jika semua provider gagal.

## Tahap 8 - UI Polishing

Output:

- UI modern, bersih, responsive.
- Landing page siap demo.
- Dashboard nyaman digunakan.
- Komponen reusable.

Urutan kerja:

1. Rapikan layout public.
2. Rapikan layout dashboard.
3. Buat komponen:
   - Service card.
   - Status badge.
   - Rating stars.
   - Empty state.
   - AI chat widget.
4. Pastikan mobile responsive.
5. Pastikan warna konsisten.
6. Uji halaman utama dengan beberapa ukuran layar.

## Tahap 9 - Docker Setup

Output:

- Dockerfile.
- docker-compose.yml.
- Nginx config.
- MySQL service.

Urutan kerja:

1. Buat Dockerfile PHP Laravel.
2. Buat Nginx config.
3. Buat docker-compose:
   - app.
   - nginx.
   - mysql.
4. Konfigurasi volume.
5. Pastikan command ini bisa berjalan:

```text
docker compose up -d --build
```

6. Dokumentasikan command setup:

```text
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

## Tahap 10 - README dan Dokumentasi Deploy

Output:

- README profesional.
- Instruksi lokal.
- Instruksi Docker.
- Environment AI.
- Akun demo.
- Rencana pengembangan.
- Placeholder live demo dan repository.

Urutan kerja:

1. Lengkapi README.
2. Tambah screenshot placeholder.
3. Tambah akun demo:
   - admin.
   - customer.
   - provider.
4. Tambah instruksi deploy Docker.
5. Tambah catatan Koyeb, Render, Railway, dan VPS.

