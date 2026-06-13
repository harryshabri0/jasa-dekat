# Daftar Route

Route dibagi berdasarkan area: public, customer, provider, dan admin.

## Public Routes

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| GET | / | home | Public\\HomeController | Landing page |
| GET | /services | services.index | Public\\ServiceController@index | Daftar jasa |
| GET | /services/{service:slug} | services.show | Public\\ServiceController@show | Detail jasa |
| GET | /providers/{providerProfile} | providers.show | Public\\ProviderController@show | Profil provider |
| GET | /login | login | Breeze | Login |
| GET | /register | register | Breeze | Register |

Query yang didukung pada `/services`:

```text
search=
category=
city=
```

## Auth Redirect

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| GET | /dashboard | dashboard | DashboardRedirectController | Redirect sesuai role |

Redirect:

```text
customer -> /customer/dashboard
provider -> /provider/dashboard
admin    -> /admin/dashboard
```

## Customer Routes

Prefix:

```text
/customer
```

Middleware:

```text
auth
role:customer
```

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| GET | /customer/dashboard | customer.dashboard | Customer\\DashboardController | Dashboard customer |
| GET | /customer/bookings | customer.bookings.index | Customer\\BookingController@index | Riwayat booking |
| GET | /customer/bookings/{booking} | customer.bookings.show | Customer\\BookingController@show | Detail booking |
| POST | /services/{service}/bookings | customer.bookings.store | Customer\\BookingController@store | Buat booking |
| PATCH | /customer/bookings/{booking}/cancel | customer.bookings.cancel | Customer\\BookingController@cancel | Batalkan booking |
| GET | /customer/bookings/{booking}/reviews/create | customer.reviews.create | Customer\\ReviewController@create | Form review |
| POST | /customer/bookings/{booking}/reviews | customer.reviews.store | Customer\\ReviewController@store | Simpan review |
| GET | /customer/ai-chat | customer.ai-chat.index | Customer\\AIChatController@index | Halaman AI chat |
| POST | /customer/ai-chat | customer.ai-chat.store | Customer\\AIChatController@store | Kirim pesan AI |

## Provider Routes

Prefix:

```text
/provider
```

Middleware:

```text
auth
role:provider
```

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| GET | /provider/dashboard | provider.dashboard | Provider\\DashboardController | Dashboard provider |
| GET | /provider/profile | provider.profile.edit | Provider\\ProfileController@edit | Edit profil provider |
| PUT | /provider/profile | provider.profile.update | Provider\\ProfileController@update | Update profil provider |
| GET | /provider/services | provider.services.index | Provider\\ServiceController@index | Daftar layanan provider |
| GET | /provider/services/create | provider.services.create | Provider\\ServiceController@create | Form tambah layanan |
| POST | /provider/services | provider.services.store | Provider\\ServiceController@store | Simpan layanan |
| GET | /provider/services/{service}/edit | provider.services.edit | Provider\\ServiceController@edit | Form edit layanan |
| PUT | /provider/services/{service} | provider.services.update | Provider\\ServiceController@update | Update layanan |
| DELETE | /provider/services/{service} | provider.services.destroy | Provider\\ServiceController@destroy | Hapus atau nonaktifkan layanan |
| GET | /provider/bookings | provider.bookings.index | Provider\\BookingController@index | Booking masuk |
| GET | /provider/bookings/{booking} | provider.bookings.show | Provider\\BookingController@show | Detail booking |
| PATCH | /provider/bookings/{booking}/accept | provider.bookings.accept | Provider\\BookingController@accept | Terima booking |
| PATCH | /provider/bookings/{booking}/reject | provider.bookings.reject | Provider\\BookingController@reject | Tolak booking |
| PATCH | /provider/bookings/{booking}/in-progress | provider.bookings.in-progress | Provider\\BookingController@markInProgress | Mulai pekerjaan |
| PATCH | /provider/bookings/{booking}/complete | provider.bookings.complete | Provider\\BookingController@markCompleted | Selesaikan pekerjaan |
| GET | /provider/reviews | provider.reviews.index | Provider\\ReviewController@index | Review provider |

## Admin Routes

Prefix:

```text
/admin
```

Middleware:

```text
auth
role:admin
```

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| GET | /admin/dashboard | admin.dashboard | Admin\\DashboardController | Dashboard admin |
| GET | /admin/categories | admin.categories.index | Admin\\CategoryController@index | Kelola kategori |
| POST | /admin/categories | admin.categories.store | Admin\\CategoryController@store | Tambah kategori |
| PUT | /admin/categories/{category} | admin.categories.update | Admin\\CategoryController@update | Update kategori |
| DELETE | /admin/categories/{category} | admin.categories.destroy | Admin\\CategoryController@destroy | Hapus kategori |
| GET | /admin/providers | admin.providers.index | Admin\\ProviderController@index | Daftar provider |
| PATCH | /admin/providers/{provider}/verify | admin.providers.verify | Admin\\ProviderController@verify | Verifikasi provider |
| PATCH | /admin/providers/{provider}/block | admin.providers.block | Admin\\ProviderController@block | Blokir provider |
| PATCH | /admin/providers/{provider}/unblock | admin.providers.unblock | Admin\\ProviderController@unblock | Unblokir provider |
| GET | /admin/users | admin.users.index | Admin\\UserController@index | Daftar user |
| GET | /admin/bookings | admin.bookings.index | Admin\\BookingController@index | Daftar booking |
| GET | /admin/reviews | admin.reviews.index | Admin\\ReviewController@index | Daftar review |
| GET | /admin/ai-chats | admin.ai-chats.index | Admin\\AIChatLogController@index | Riwayat chat AI |

## API Internal AI

Untuk MVP berbasis Blade, endpoint AI cukup dibuat pada web route yang dilindungi auth.

Jika nanti frontend chat dibuat lebih interaktif, bisa ditambah endpoint JSON:

| Method | URI | Name | Controller | Deskripsi |
| --- | --- | --- | --- | --- |
| POST | /api/customer/ai-chat/messages | api.customer.ai-chat.messages.store | Api\\Customer\\AIChatMessageController@store | Kirim pesan AI via JSON |

