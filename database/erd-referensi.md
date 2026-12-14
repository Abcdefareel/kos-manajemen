# Referensi Skema Database Sistem Manajemen Kos

Dokumen ini merangkum skema database yang saat ini didefinisikan oleh migration aplikasi. Gunakan bagian **Tabel inti** dan **ERD inti** untuk menggambar ERD domain kos. Tabel pendukung Laravel dijelaskan terpisah.

## 1. ERD inti

```mermaid
erDiagram
    USERS ||--o{ KOS : "memiliki"
    KOS ||--o{ ROOMS : "memiliki"
    KOS ||--o{ TENANTS : "mengelola"
    KOS ||--o{ BOOKINGS : "mencatat"
    ROOMS ||--o{ BOOKINGS : "memiliki riwayat pemesanan"
    TENANTS ||--o{ BOOKINGS : "terkait dengan pemesanan"

    KOS {
        bigint_unsigned id PK
        bigint_unsigned user_id FK
        string name
        timestamp created_at
        timestamp updated_at
    }

    ROOMS {
        bigint_unsigned id PK
        bigint_unsigned kos_id FK
        string room_number "unik per kos"
        string type
        bigint_unsigned price_per_month
        text facilities "nullable"
        string status
        timestamp created_at
        timestamp updated_at
    }

    TENANTS {
        bigint_unsigned id PK
        bigint_unsigned kos_id FK
        string name
        string phone
        string id_number UK
        string id_photo_path "nullable"
        date entry_date "nullable"
        date exit_date "nullable"
        timestamp created_at
        timestamp updated_at
    }

    BOOKINGS {
        bigint_unsigned id PK
        bigint_unsigned kos_id FK
        bigint_unsigned room_id FK
        bigint_unsigned tenant_id FK
        date start_date
        smallint_unsigned duration_months
        bigint_unsigned down_payment
        string status
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint_unsigned id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        string role
        timestamp created_at
        timestamp updated_at
    }
```

Satu `USER` dapat memiliki beberapa `KOS`. Kamar, penghuni, dan booking selalu terhubung ke satu kos sehingga data operasional terpisah per properti.

## 2. Rincian tabel inti

### `rooms`

| Kolom               | Tipe / batasan                      | Keterangan                |
| ------------------- | ----------------------------------- | ------------------------- |
| `id`              | BIGINT UNSIGNED, PK, auto-increment | ID kamar                  |
| `kos_id`          | BIGINT UNSIGNED, FK → `kos.id`   | Kos pemilik kamar         |
| `room_number`     | VARCHAR, unik bersama `kos_id`    | Nomor kamar               |
| `type`            | VARCHAR                             | Tipe kamar                |
| `price_per_month` | BIGINT UNSIGNED                     | Harga per bulan           |
| `facilities`      | TEXT, nullable                      | Fasilitas                 |
| `status`          | VARCHAR, default `kosong`         | Status kamar              |
| `created_at`      | TIMESTAMP, nullable                 | Waktu dibuat              |
| `updated_at`      | TIMESTAMP, nullable                 | Waktu terakhir diperbarui |

Nilai status yang didefinisikan model: `kosong`, `dipesan`, `terisi`, `perbaikan`. Kolom database tetap berupa string; migration tidak memasang enum atau constraint untuk membatasi nilai tersebut.

### `tenants`

| Kolom             | Tipe / batasan                      | Keterangan                 |
| ----------------- | ----------------------------------- | -------------------------- |
| `id`            | BIGINT UNSIGNED, PK, auto-increment | ID tenant                  |
| `name`          | VARCHAR                             | Nama tenant                |
| `phone`         | VARCHAR                             | Nomor telepon              |
| `kos_id`        | BIGINT UNSIGNED, FK → `kos.id`   | Kos yang mengelola tenant  |
| `id_number`     | VARCHAR, unik bersama `kos_id`    | Nomor identitas            |
| `id_photo_path` | VARCHAR, nullable                   | Lokasi file foto identitas |
| `entry_date`    | DATE, nullable                      | Tanggal masuk              |
| `exit_date`     | DATE, nullable                      | Tanggal keluar             |
| `created_at`    | TIMESTAMP, nullable                 | Waktu dibuat               |
| `updated_at`    | TIMESTAMP, nullable                 | Waktu terakhir diperbarui  |

### `bookings`

| Kolom               | Tipe / batasan                                  | Keterangan                |
| ------------------- | ----------------------------------------------- | ------------------------- |
| `id`              | BIGINT UNSIGNED, PK, auto-increment             | ID booking                |
| `kos_id`          | BIGINT UNSIGNED, FK → `kos.id`, NOT NULL     | Kos yang mencatat booking |
| `room_id`         | BIGINT UNSIGNED, FK → `rooms.id`, NOT NULL   | Kamar yang dipesan        |
| `tenant_id`       | BIGINT UNSIGNED, FK → `tenants.id`, NOT NULL | Tenant terkait            |
| `start_date`      | DATE                                            | Tanggal mulai             |
| `duration_months` | SMALLINT UNSIGNED                               | Durasi sewa dalam bulan   |
| `down_payment`    | BIGINT UNSIGNED                                 | Uang muka                 |
| `status`          | VARCHAR, default `dipesan`                    | Status booking            |
| `created_at`      | TIMESTAMP, nullable                             | Waktu dibuat              |
| `updated_at`      | TIMESTAMP, nullable                             | Waktu terakhir diperbarui |

Nilai status yang didefinisikan model: `dipesan` dan `dibatalkan`. Kolom database berupa string, bukan enum. Tabel memiliki index gabungan pada `status` dan `start_date`. Foreign key memakai aturan `RESTRICT` saat kamar atau tenant yang dirujuk hendak dihapus.

### `users`

| Kolom                 | Tipe / batasan                      | Keterangan                                      |
| --------------------- | ----------------------------------- | ----------------------------------------------- |
| `id`                | BIGINT UNSIGNED, PK, auto-increment | ID akun                                         |
| `name`              | VARCHAR                             | Nama pengguna                                   |
| `email`             | VARCHAR, UNIQUE                     | Email                                           |
| `email_verified_at` | TIMESTAMP, nullable                 | Waktu verifikasi email                          |
| `password`          | VARCHAR                             | Password tersimpan dalam bentuk hash oleh model |
| `remember_token`    | VARCHAR, nullable                   | Token "remember me"                             |
| `role`              | VARCHAR, default `admin`          | Peran akun                                      |
| `created_at`        | TIMESTAMP, nullable                 | Waktu dibuat                                    |
| `updated_at`        | TIMESTAMP, nullable                 | Waktu terakhir diperbarui                       |

### `kos`

| Kolom          | Tipe / batasan                                | Keterangan                              |
| -------------- | --------------------------------------------- | --------------------------------------- |
| `id`         | BIGINT UNSIGNED, PK, auto-increment           | ID kos                                  |
| `user_id`    | BIGINT UNSIGNED, FK → `users.id`, NOT NULL | Pemilik kos (penghapusan akun dibatasi) |
| `name`       | VARCHAR                                       | Nama kos                                |
| `created_at` | TIMESTAMP, nullable                           | Waktu dibuat                            |
| `updated_at` | TIMESTAMP, nullable                           | Waktu terakhir diperbarui               |

Foreign key `kos_id` pada tabel domain menggunakan `RESTRICT` saat kos dihapus. Nomor kamar dan nomor identitas tenant unik dalam satu kos, tetapi dapat digunakan kembali pada kos yang berbeda.

## 3. Relasi dan kardinalitas

1. **`rooms` 1 — 0..N `bookings`**Satu kamar dapat tidak memiliki atau memiliki banyak booking. Setiap booking wajib merujuk ke tepat satu kamar melalui `bookings.room_id`.
2. **`tenants` 1 — 0..N `bookings`**Satu tenant dapat tidak memiliki atau memiliki banyak booking. Setiap booking wajib merujuk ke tepat satu tenant melalui `bookings.tenant_id`.
3. **`rooms` dan `tenants`** memiliki relasi banyak-ke-banyak secara tidak langsung melalui `bookings`.
4. **`users` 1 — 0..N `kos`** Satu akun dapat memiliki beberapa kos. Setiap kos wajib memiliki tepat satu pemilik.
5. **`kos` 1 — 0..N `rooms`, `tenants`, dan `bookings`** Setiap data operasional dimiliki satu kos.
6. Pemilik admin hanya dapat memilih kos miliknya. Superadmin dapat memilih kos mana pun.

## 4. Tabel pendukung Laravel

Tabel berikut merupakan penyimpanan framework/infrastruktur, bukan entitas domain kos. Sertakan hanya jika diagram yang dibuat memang mencakup seluruh database.

| Tabel                     | Kolom dan batasan utama                                                                                                                                                                                                                                                   |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `password_reset_tokens` | `email` VARCHAR PK, `token` VARCHAR, `created_at` TIMESTAMP nullable                                                                                                                                                                                                |
| `sessions`              | `id` VARCHAR PK, `user_id` BIGINT nullable dan ber-index, `ip_address` VARCHAR(45) nullable, `user_agent` TEXT nullable, `payload` LONGTEXT, `last_activity` INTEGER ber-index                                                                                |
| `cache`                 | `key` VARCHAR PK, `value` MEDIUMTEXT, `expiration` INTEGER ber-index                                                                                                                                                                                                |
| `cache_locks`           | `key` VARCHAR PK, `owner` VARCHAR, `expiration` INTEGER ber-index                                                                                                                                                                                                   |
| `jobs`                  | `id` BIGINT UNSIGNED PK auto-increment, `queue` VARCHAR ber-index, `payload` LONGTEXT, `attempts` TINYINT UNSIGNED, `reserved_at` INTEGER UNSIGNED nullable, `available_at` INTEGER UNSIGNED, `created_at` INTEGER UNSIGNED                                 |
| `job_batches`           | `id` VARCHAR PK, `name` VARCHAR, `total_jobs` INTEGER, `pending_jobs` INTEGER, `failed_jobs` INTEGER, `failed_job_ids` LONGTEXT, `options` MEDIUMTEXT nullable, `cancelled_at` INTEGER nullable, `created_at` INTEGER, `finished_at` INTEGER nullable |
| `failed_jobs`           | `id` BIGINT UNSIGNED PK auto-increment, `uuid` VARCHAR UNIQUE, `connection` TEXT, `queue` TEXT, `payload` LONGTEXT, `exception` LONGTEXT, `failed_at` TIMESTAMP default waktu saat ini                                                                      |

Catatan: `sessions.user_id` hanya didefinisikan sebagai kolom nullable dengan index; migration tidak menetapkan foreign key ke `users.id`.

## 5. Hal yang perlu diperhatikan saat menggambar ulang

- `PK` berarti primary key, `FK` berarti foreign key, dan `UK` berarti unique key.
- Kolom `created_at` dan `updated_at` dibuat oleh Laravel melalui `timestamps()`.
- `down_payment` adalah satu-satunya kolom pembayaran pada skema ini; belum ada tabel transaksi atau pembayaran terpisah.
- Skema tidak menetapkan constraint unik untuk kombinasi kamar dan rentang tanggal booking. Aturan bentrok jadwal, bila diperlukan, perlu dimodelkan atau divalidasi terpisah.
- Tipe `VARCHAR` mengikuti `string()` Laravel; panjang pastinya bergantung pada konfigurasi database.

## 6. Sumber skema

- `database/migrations/2026_11_01_000001_create_rooms_table.php`
- `database/migrations/2026_11_01_000002_create_tenants_table.php`
- `database/migrations/2026_11_01_000003_create_bookings_table.php`
- `database/migrations/2026_12_05_000000_create_kos_table.php`
- `database/migrations/2026_12_05_000001_scope_operational_data_to_kos.php`
- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/migrations/2026_11_01_000000_add_role_to_users_table.php`
- Migration Laravel untuk cache dan queue di `database/migrations/`
