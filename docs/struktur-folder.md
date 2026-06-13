# Struktur Folder

Struktur folder target mengikuti standar Laravel dan memisahkan area public, customer, provider, admin, serta AI service layer.

```text
app/
  Enums/
    BookingStatus.php
    ServiceStatus.php
    UserRole.php
  Http/
    Controllers/
      Public/
        HomeController.php
        ServiceController.php
        ProviderController.php
      Customer/
        DashboardController.php
        BookingController.php
        ReviewController.php
        AIChatController.php
      Provider/
        DashboardController.php
        ProfileController.php
        ServiceController.php
        BookingController.php
        ReviewController.php
      Admin/
        DashboardController.php
        CategoryController.php
        ProviderController.php
        UserController.php
        BookingController.php
        ReviewController.php
        AIChatLogController.php
      DashboardRedirectController.php
    Middleware/
      EnsureUserHasRole.php
    Requests/
      Customer/
        StoreBookingRequest.php
        StoreReviewRequest.php
        StoreAIChatMessageRequest.php
      Provider/
        UpdateProviderProfileRequest.php
        StoreServiceRequest.php
        UpdateServiceRequest.php
      Admin/
        StoreCategoryRequest.php
        UpdateCategoryRequest.php
  Models/
    AIChatMessage.php
    AIChatSession.php
    Booking.php
    ProviderProfile.php
    Review.php
    Service.php
    ServiceCategory.php
    ServiceImage.php
    User.php
  Services/
    AI/
      AIChatService.php
      AIProviderManager.php
      Contracts/
        AIProviderInterface.php
      Providers/
        OpenRouterProvider.php
        GroqProvider.php
        GeminiProvider.php
        NvidiaProvider.php
      Exceptions/
        AIProviderException.php

config/
  ai.php

database/
  migrations/
  seeders/
    AdminUserSeeder.php
    CustomerSeeder.php
    ProviderSeeder.php
    ServiceCategorySeeder.php
    ServiceSeeder.php
    BookingSeeder.php
    ReviewSeeder.php
    DatabaseSeeder.php

resources/
  views/
    layouts/
      app.blade.php
      guest.blade.php
      public.blade.php
      dashboard.blade.php
    components/
      service-card.blade.php
      rating-stars.blade.php
      status-badge.blade.php
      ai-chat-widget.blade.php
    public/
      home.blade.php
      services/
        index.blade.php
        show.blade.php
      providers/
        show.blade.php
    customer/
      dashboard.blade.php
      bookings/
        index.blade.php
        show.blade.php
      reviews/
        create.blade.php
      ai-chat/
        index.blade.php
    provider/
      dashboard.blade.php
      profile/
        edit.blade.php
      services/
        index.blade.php
        create.blade.php
        edit.blade.php
      bookings/
        index.blade.php
        show.blade.php
      reviews/
        index.blade.php
    admin/
      dashboard.blade.php
      categories/
        index.blade.php
      providers/
        index.blade.php
      users/
        index.blade.php
      bookings/
        index.blade.php
      reviews/
        index.blade.php
      ai-chats/
        index.blade.php

routes/
  web.php

docker/
  nginx/
    default.conf

Dockerfile
docker-compose.yml
README.md
```

## Catatan Struktur

### Enums

Folder `app/Enums` dipakai agar status dan role tidak tersebar sebagai string bebas.

Contoh:

```text
BookingStatus::Pending
BookingStatus::Accepted
BookingStatus::Rejected
BookingStatus::InProgress
BookingStatus::Completed
BookingStatus::Cancelled
```

### Controllers

Controller dipisah berdasarkan area:

- `Public` untuk halaman tanpa login.
- `Customer` untuk customer.
- `Provider` untuk provider.
- `Admin` untuk admin.

### Requests

Form Request dipakai untuk validasi input penting:

- Booking.
- Review.
- Profil provider.
- Layanan provider.
- Kategori admin.
- Pesan AI.

### Services AI

AI dipisah dari controller supaya:

- Controller tidak tahu provider API yang dipakai.
- Fallback provider mudah ditambah.
- Testing lebih mudah.
- API key tidak bocor ke frontend.

### Views

Blade view dipisah mengikuti role agar mudah dirawat.

Komponen umum ditempatkan di `resources/views/components`.

