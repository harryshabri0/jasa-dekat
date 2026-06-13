# Database Design

## Entity Relationship Overview

```text
User
  hasOne ProviderProfile
  hasMany Booking as customer
  hasMany AIChatSession

ProviderProfile
  belongsTo User
  hasMany Service
  hasMany Booking
  hasMany Review

ServiceCategory
  hasMany Service

Service
  belongsTo ProviderProfile
  belongsTo ServiceCategory
  hasMany ServiceImage
  hasMany Booking

Booking
  belongsTo Customer/User
  belongsTo ProviderProfile
  belongsTo Service
  hasOne Review

Review
  belongsTo Booking
  belongsTo Customer/User
  belongsTo ProviderProfile

AIChatSession
  belongsTo User
  hasMany AIChatMessage

AIChatMessage
  belongsTo AIChatSession
```

## users

Menyimpan akun semua role.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| name | string | required |
| email | string | unique, required |
| email_verified_at | timestamp | nullable |
| password | string | required |
| role | string | default customer |
| phone | string | nullable |
| address | text | nullable |
| city | string | nullable |
| remember_token | string | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Nilai `role`:

```text
customer
provider
admin
```

## service_categories

Menyimpan kategori layanan.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| name | string | required |
| slug | string | unique, required |
| description | text | nullable |
| icon | string | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Kategori awal:

- Servis Elektronik
- Otomotif
- Rumah Tangga
- Kebersihan
- Pendidikan
- Event & Dokumentasi
- Desain & Digital
- Pertukangan

## provider_profiles

Menyimpan profil bisnis provider.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| user_id | bigint | foreign key users.id, unique |
| business_name | string | required |
| description | text | nullable |
| city | string | nullable |
| address | text | nullable |
| phone | string | nullable |
| photo | string | nullable |
| is_verified | boolean | default false |
| is_blocked | boolean | default false |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Catatan:

- Satu user provider hanya memiliki satu provider profile.
- Provider yang `is_blocked = true` tidak boleh menerima booking baru.

## services

Menyimpan layanan jasa yang ditawarkan provider.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| provider_id | bigint | foreign key provider_profiles.id |
| category_id | bigint | foreign key service_categories.id |
| title | string | required |
| slug | string | unique, required |
| description | text | required |
| price_start | decimal | nullable |
| price_type | string | nullable |
| location_area | string | nullable |
| status | string | default active |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Nilai `price_type`:

```text
fixed
start_from
per_hour
per_day
negotiable
```

Nilai `status`:

```text
active
inactive
```

## service_images

Menyimpan foto layanan atau portofolio.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| service_id | bigint | foreign key services.id |
| image_path | string | required |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

## bookings

Menyimpan transaksi booking jasa.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| customer_id | bigint | foreign key users.id |
| provider_id | bigint | foreign key provider_profiles.id |
| service_id | bigint | foreign key services.id |
| booking_date | datetime | required |
| address | text | required |
| note | text | nullable |
| status | string | default pending |
| estimated_price | decimal | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Nilai `status`:

```text
pending
accepted
rejected
in_progress
completed
cancelled
```

Index yang disarankan:

- `customer_id`
- `provider_id`
- `service_id`
- `status`
- `booking_date`

## reviews

Menyimpan review customer terhadap provider.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| booking_id | bigint | foreign key bookings.id, unique |
| customer_id | bigint | foreign key users.id |
| provider_id | bigint | foreign key provider_profiles.id |
| rating | unsigned tiny integer | 1 sampai 5 |
| comment | text | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Aturan:

- `booking_id` harus unique agar satu booking hanya punya satu review.
- Booking harus berstatus `completed`.
- `customer_id` harus sama dengan customer pemilik booking.
- `provider_id` harus sama dengan provider pada booking.

## ai_chat_sessions

Menyimpan sesi percakapan AI.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| user_id | bigint | foreign key users.id |
| title | string | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

## ai_chat_messages

Menyimpan pesan chat AI.

| Column | Type | Constraint |
| --- | --- | --- |
| id | bigint | primary key |
| session_id | bigint | foreign key ai_chat_sessions.id |
| role | string | required |
| content | text | required |
| provider | string | nullable |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

Nilai `role`:

```text
user
assistant
system
```

Catatan:

- Field `provider` diisi pada response assistant, misalnya `openrouter`, `groq`, atau `gemini`.
- Jika semua provider gagal dan menggunakan fallback manual, field `provider` dapat diisi `manual_fallback`.

