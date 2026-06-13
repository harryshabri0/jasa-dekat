# Tahap 1 - Arsitektur Project JasaDekat

## Ringkasan Project

JasaDekat adalah aplikasi marketplace jasa lokal berbasis web. Aplikasi ini membantu customer menemukan provider jasa berdasarkan kategori dan lokasi, melakukan booking, memberi review setelah pekerjaan selesai, dan menggunakan CS AI Chat untuk pertanyaan umum platform.

Nama lengkap project:

```text
JasaDekat - Marketplace Jasa Lokal dengan AI Customer Service Multi-Provider Fallback
```

## Tujuan MVP

MVP difokuskan pada fitur yang bisa didemokan secara rapi:

- Customer dapat mencari jasa lokal.
- Customer dapat melihat detail layanan dan provider.
- Customer dapat membuat booking.
- Provider dapat mengelola profil dan layanan.
- Provider dapat mengelola status booking.
- Customer dapat memberi review setelah booking completed.
- Admin dapat mengelola kategori, provider, booking, review, dan user.
- Customer dapat bertanya ke CS AI Chat.
- AI Chat menggunakan arsitektur multi-provider fallback.

Fitur yang tidak masuk versi 1:

- Pembayaran online.
- Chat antar user.
- Maps.
- Komisi platform.
- Sistem refund otomatis.

## Tech Stack

- Laravel versi terbaru
- MySQL
- Blade
- Tailwind CSS
- Laravel Breeze
- Laravel Eloquent ORM
- Laravel Migration dan Seeder
- Docker
- Nginx
- AI API integration via service layer

## Role User

### Customer

Customer adalah pengguna yang mencari jasa dan membuat booking.

Akses utama:

- Marketplace jasa.
- Detail jasa.
- Booking jasa.
- Riwayat booking.
- Review booking completed.
- CS AI Chat.

### Provider

Provider adalah penyedia jasa lokal.

Akses utama:

- Profil provider.
- Kelola layanan jasa.
- Upload gambar layanan atau portofolio.
- Kelola booking masuk.
- Ubah status booking.
- Lihat review.
- Lihat statistik sederhana.

### Admin

Admin mengelola platform.

Akses utama:

- Dashboard statistik.
- Kelola kategori jasa.
- Verifikasi provider.
- Blokir atau unblokir provider.
- Lihat booking.
- Lihat review.
- Lihat riwayat AI chat jika diperlukan.

## Layer Arsitektur

Struktur alur request:

```text
Browser
  -> Route
    -> Middleware
      -> Controller
        -> Form Request
        -> Service Layer
        -> Eloquent Model
          -> MySQL
```

Untuk AI Chat:

```text
ChatController
  -> AIChatService
    -> AIProviderManager
      -> AIProviderInterface
        -> OpenRouterProvider
        -> GroqProvider
        -> GeminiProvider
        -> NvidiaProvider
```

## Prinsip Desain Backend

- Controller dibuat tipis.
- Validasi request ditempatkan di Form Request jika logic mulai kompleks.
- Business logic AI ditempatkan di service layer.
- Akses role dijaga melalui middleware.
- Akses data spesifik user dijaga dengan authorization check atau policy.
- Relasi data memakai Eloquent relationship.
- Status booking dan role sebaiknya memakai enum atau constant.
- API key AI hanya disimpan di `.env`.
- Frontend tidak pernah memanggil provider AI secara langsung.

## Modul Utama

### Authentication

Menggunakan Laravel Breeze sebagai fondasi:

- Register.
- Login.
- Logout.
- Redirect dashboard berdasarkan role.

Role disimpan pada tabel `users.role`.

### Marketplace Public

Halaman public:

- Landing page.
- Daftar jasa.
- Detail jasa.
- Profil provider.

Fitur pencarian:

- Search berdasarkan nama layanan.
- Filter kategori.
- Filter kota atau lokasi.

### Customer Dashboard

Fitur customer:

- Ringkasan booking.
- Riwayat booking.
- Detail booking.
- Booking jasa.
- Cancel booking jika status masih memungkinkan.
- Review booking completed.
- AI CS Chat.

### Provider Dashboard

Fitur provider:

- Statistik sederhana.
- Kelola profil.
- Kelola layanan.
- Upload gambar layanan.
- Lihat booking masuk.
- Terima atau tolak booking.
- Ubah status booking menjadi in_progress.
- Ubah status booking menjadi completed.
- Lihat review.

### Admin Dashboard

Fitur admin:

- Statistik platform.
- Kelola kategori.
- Verifikasi provider.
- Blokir atau unblokir provider.
- Kelola user atau provider.
- Lihat booking.
- Lihat review.
- Lihat riwayat AI chat jika diperlukan.

### AI CS Chat

AI Chat bertugas menjawab pertanyaan umum tentang platform.

Batasan AI:

- Tidak menentukan harga pasti.
- Tidak menjamin provider pasti datang.
- Tidak membuat janji palsu.
- Tidak mengambil keputusan refund.
- Tidak mengakses data user lain.
- Tidak mengubah status booking.

Jika semua provider AI gagal, sistem membalas dengan fallback manual.

Contoh fallback:

```text
Maaf, CS AI sedang tidak tersedia. Anda tetap bisa mencari jasa, membuat booking, atau menghubungi admin untuk bantuan lebih lanjut.
```

## Alur Booking

```text
Customer membuat booking
  -> pending

Provider menerima booking
  -> accepted

Provider memulai pekerjaan
  -> in_progress

Provider menyelesaikan pekerjaan
  -> completed

Customer memberi review
```

Status tambahan:

```text
Provider menolak booking
  -> rejected

Customer membatalkan booking
  -> cancelled
```

## Aturan Review

- Review terhubung dengan booking.
- Satu booking hanya boleh memiliki satu review.
- Customer hanya boleh review booking miliknya.
- Booking harus berstatus completed.
- Provider tidak boleh review dirinya sendiri.
- Rating bernilai 1 sampai 5.
- Rating rata-rata provider dihitung dari semua review provider tersebut.

## Environment AI

Contoh konfigurasi `.env`:

```env
AI_PROVIDERS=openrouter,groq,gemini
AI_TIMEOUT=20

OPENROUTER_API_KEY=
OPENROUTER_MODEL=deepseek/deepseek-chat

GROQ_API_KEY=
GROQ_MODEL=llama-3.1-8b-instant

GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash

NVIDIA_API_KEY=
NVIDIA_MODEL=
```

## Urutan Tahap Implementasi

1. Tahap 1: Arsitektur project, database design, route, struktur folder, rencana implementasi.
2. Tahap 2: Migration, model, seeder, middleware role.
3. Tahap 3: Authentication dan dashboard role.
4. Tahap 4: Marketplace jasa.
5. Tahap 5: Booking workflow.
6. Tahap 6: Review system.
7. Tahap 7: AI CS Chat multi-provider fallback.
8. Tahap 8: UI polishing.
9. Tahap 9: Docker setup.
10. Tahap 10: README dan dokumentasi deploy.

