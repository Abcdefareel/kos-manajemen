# huni — Sistem Manajemen Kos

Aplikasi Laravel untuk pemilik kos, Admin, dan Superadmin dalam mengelola beberapa properti kos beserta kamar, penghuni, dan bookingnya. Pemilik dapat mendaftar, menambahkan kos, dan berpindah kos aktif; data operasional dipisahkan per kos. MVP menyediakan aplikasi web Blade berbasis sesi dan REST API berbasis token; belum mencakup pembayaran selain DP booking, kuitansi, ekspor laporan, check-in/out, dashboard, atau administrasi akun.

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_pgsql`
- Composer
- PostgreSQL
- Node.js/npm untuk membangun asset Tailwind/Vite

## Menyiapkan proyek

1. Salin `.env.example` menjadi `.env`, lalu isi konfigurasi PostgreSQL dan `APP_KEY`:

   ```sh
   cp .env.example .env
   composer install
   php artisan key:generate
   npm install
   npm run build
   ```

2. Buat database PostgreSQL `kos_manajemen`. Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
3. Tetapkan `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder. Seeder tidak menyediakan kredensial default untuk superadmin; gunakan password kuat dan jangan menyimpan `.env` ke repository. Akun superadmin dibuat melalui seeder, bukan registrasi publik.
4. Jalankan migrasi dan seeder:

   ```sh
   php artisan migrate --seed
   ```

5. Jalankan aplikasi:

   ```sh
   php artisan serve
   ```

Selama pengembangan front-end, jalankan `npm run dev` di terminal terpisah agar Vite memuat ulang asset.

Buka `http://127.0.0.1:8000/login` untuk masuk atau pilih tautan daftar pemilik kos. KTP disimpan pada disk privat Laravel, bukan folder publik, dan hanya dapat diunduh setelah login.

## Fitur MVP

- Registrasi pemilik dengan kos pertama, tambah/pilih kos aktif, dan login/logout berbasis sesi.
- Data kamar, penghuni, dan booking terisolasi per kos; Superadmin dapat memilih kos.
- REST API versi 1 untuk autentikasi token, kamar, tenant, foto KTP privat, booking, serta administrasi superadmin. Lihat [dokumentasi API dan Postman](API.md).
- CRUD kamar, dengan status kamar yang diubah hanya oleh proses booking.
- CRUD penghuni dan unggah foto KTP privat.
- Buat, ubah, cari, filter, pagination, dan batalkan booking. Pembuatan, perubahan kamar, dan pembatalan menjaga konsistensi status kamar dalam transaksi database.
- Kamar dan penghuni yang memiliki riwayat booking tidak dapat dihapus.

## Pengujian

Suite pengujian memakai SQLite in-memory agar tidak mengubah database pengembangan:

```sh
php artisan test
```
