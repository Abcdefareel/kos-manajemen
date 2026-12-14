# REST API Sistem Manajemen Kos

API menggunakan JSON dan prefix versi `/api/v1`. Endpoint operasional memerlukan token Bearer akun `admin` atau `superadmin` dan dibatasi ke kos aktif. Endpoint administrasi di `/api/v1/superadmin` hanya dapat dipakai superadmin dengan token yang memiliki ability khusus. Data kamar, tenant, dan booking terpisah per kos.

## Menjalankan API

Di folder project:

```powershell
php artisan migrate --seed
php artisan serve
```

Server lokal biasanya tersedia di `http://127.0.0.1:8000`. Ganti alamat tersebut dengan alamat server yang dapat dijangkau perangkat Anda bila menguji dari ponsel.

## Mencoba dengan Postman

1. Pemilik baru dapat membuat akun dan kos pertama melalui `http://127.0.0.1:8000/register`.
2. Buat environment Postman dengan variable `base_url` bernilai `http://127.0.0.1:8000/api/v1` dan variable `token` yang awalnya kosong.
3. Buat request `POST {{base_url}}/auth/login`.
4. Pada tab **Body → raw → JSON**, isi kredensial akun admin:

   ```json
   {
     "email": "admin@example.test",
     "password": "GANTI_DENGAN_PASSWORD_ADMIN",
     "device_name": "postman"
   }
   ```

   Gunakan nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`, atau `SUPERADMIN_EMAIL` dan `SUPERADMIN_PASSWORD` untuk akun superadmin. Seeder mensyaratkan kredensial superadmin tersebut diatur dan tidak menyediakan password bawaan.
5. Pasang header `Accept: application/json` pada request. Untuk request JSON, gunakan `Content-Type: application/json`.
6. Jika login berhasil, response memuat `data.token` dan daftar kos pada `data.kos`. Salin token ke variable `token`, atau simpan otomatis dengan menambahkan skrip pada tab **Scripts → Post-response**:

   ```javascript
   pm.environment.set("token", pm.response.json().data.token);
   ```
7. Untuk endpoint selain login, pilih **Authorization → Bearer Token** dan masukkan `{{token}}`. Sertakan header `X-Kos-Id` dengan ID kos yang akan dikelola, misalnya ID yang terdapat pada `data.kos[0].id`. Jika akun hanya memiliki satu kos, header ini opsional; jika memiliki beberapa kos, header wajib. Admin hanya dapat memilih kos miliknya, sedangkan Superadmin dapat memilih kos mana pun.
8. Untuk mencabut token: `POST {{base_url}}/auth/logout` dengan Bearer Token yang sama. Token berlaku 30 hari sejak login; logout mencabut token tersebut.

Contoh response login:

```json
{
  "data": {
    "token": "<token>",
    "token_type": "Bearer",
    "expires_at": "<waktu-kedaluwarsa>",
    "user": {
      "id": 1,
      "name": "Admin",
      "email": "admin@example.com",
      "role": "admin"
    },
    "kos": [
      { "id": 1, "name": "Kos Melati" }
    ]
  }
}
```

## Endpoint

| Method              | Path                              | Keterangan                                                                           |
| ------------------- | --------------------------------- | ------------------------------------------------------------------------------------ |
| `POST`            | `/api/v1/auth/login`            | Login dan membuat token; tidak memerlukan token                                      |
| `POST`            | `/api/v1/auth/logout`           | Mencabut token aktif                                                                 |
| `GET`             | `/api/v1/rooms`                 | Daftar kamar; filter opsional `status`, `per_page`                               |
| `POST`            | `/api/v1/rooms`                 | Membuat kamar                                                                        |
| `GET`             | `/api/v1/rooms/{id}`            | Detail kamar                                                                         |
| `PUT` / `PATCH` | `/api/v1/rooms/{id}`            | Memperbarui kamar                                                                    |
| `DELETE`          | `/api/v1/rooms/{id}`            | Menghapus kamar jika tidak mempunyai booking                                         |
| `GET`             | `/api/v1/tenants`               | Daftar tenant; filter opsional `search`, `per_page`                              |
| `POST`            | `/api/v1/tenants`               | Membuat tenant                                                                       |
| `GET`             | `/api/v1/tenants/{id}`          | Detail tenant                                                                        |
| `PUT` / `PATCH` | `/api/v1/tenants/{id}`          | Memperbarui tenant                                                                   |
| `DELETE`          | `/api/v1/tenants/{id}`          | Menghapus tenant jika tidak mempunyai booking                                        |
| `GET`             | `/api/v1/tenants/{id}/id-photo` | Mengambil foto identitas tenant (jika tersedia)                                      |
| `POST`            | `/api/v1/tenants/{id}/id-photo` | Mengunggah atau mengganti foto identitas (multipart)                                 |
| `GET`             | `/api/v1/bookings`              | Daftar booking; filter opsional `status`, `date_from`, `date_to`, `per_page` |
| `POST`            | `/api/v1/bookings`              | Membuat booking dan menandai kamar `dipesan`                                       |
| `GET`             | `/api/v1/bookings/{id}`         | Detail booking                                                                       |
| `PUT` / `PATCH` | `/api/v1/bookings/{id}`         | Memperbarui booking yang belum dibatalkan                                            |
| `PATCH`           | `/api/v1/bookings/{id}/cancel`  | Membatalkan booking dan mengosongkan kamar terkait                                   |
| `GET`             | `/api/v1/superadmin/admins`     | Daftar akun admin, jumlah kos, pencarian `search`, pagination                        |
| `GET`             | `/api/v1/superadmin/kos`        | Daftar semua kos beserta pemilik, pagination                                         |
| `PATCH`           | `/api/v1/superadmin/admins/{id}/status` | Mengaktifkan atau menonaktifkan akun admin (`is_active`)                       |

Respons daftar memakai bentuk `data`, `links`, dan `meta`. `per_page` menerima angka 1–100 dan default-nya 15. Untuk endpoint operasional, admin yang mengirim `X-Kos-Id` milik admin lain menerima `403`; ID penghuni/foto yang tidak berada di kos aktif menerima `404`. Token tidak ada/tidak valid menghasilkan `401`, validasi gagal `422`, dan penghapusan data yang masih memiliki booking `409`. Batas ukuran request upload yang terlampaui menghasilkan `413`.

### Administrasi superadmin

Semua endpoint pada `/superadmin` memerlukan token Bearer superadmin. Token hasil login superadmin memiliki ability `superadmin:manage`; token admin tidak memiliki ability ini. Akun admin biasa menerima `403`, sedangkan request tanpa token menerima `401`.

`GET /superadmin/admins?search=nama&per_page=15` mencari nama/email dan menyertakan `kos_count` serta status `is_active`. `GET /superadmin/kos` memuat nama dan email pemilik. Untuk mengubah status, kirim `PATCH /api/v1/superadmin/admins/12/status` dengan JSON:

```json
{"is_active": false}
```

Nonaktifkan akun mencabut semua token Sanctum akun tersebut. Akun nonaktif tidak dapat login. Endpoint status hanya mengelola akun dengan role `admin`; akun superadmin tidak dapat dinonaktifkan lewat API/web.

## Contoh request data

### Membuat kamar

`POST /api/v1/rooms`

```json
{
  "room_number": "A-01",
  "type": "Standard",
  "price_per_month": 750000,
  "facilities": "AC, kamar mandi dalam"
}
```

Status kamar ditentukan aplikasi; status tidak dapat diubah lewat endpoint kamar. Status yang digunakan: `kosong`, `dipesan`, `terisi`, `perbaikan`.

### Membuat tenant

`POST /api/v1/tenants`

```json
{
  "name": "Siti Aminah",
  "phone": "08123456789",
  "id_number": "1234567890123456",
  "entry_date": "2026-12-01",
  "exit_date": null
}
```

Untuk mengunggah foto identitas penghuni yang sudah dibuat, gunakan endpoint `POST /api/v1/tenants/{id}/id-photo` di bawah. Nama field berkas **harus** `id_photo`. Ukuran maksimal 2048 KB; format yang diterima JPG/JPEG, PNG, atau WEBP. Nilai opsional `sumber_foto` boleh `kamera` atau `galeri`. Nilai ini dilaporkan klien dan hanya metadata, bukan bukti atau dasar keputusan keamanan.

`name`, `phone`, dan `id_number` wajib diisi; `id_number` harus unik. `entry_date` dan `exit_date` opsional, tetapi tanggal keluar tidak boleh lebih awal daripada tanggal masuk. Saat mengubah tenant, validasi tetap memerlukan semua field wajib. Foto tidak diunggah lewat `PUT`/`PATCH`; gunakan endpoint POST khusus di bawah. Respons tenant dengan foto berisi `has_id_photo: true` dan `id_photo_url`, yaitu URL endpoint terautentikasi (bukan URL/path storage publik).

Contoh unggah foto:

```sh
BASE_URL="http://127.0.0.1:8000/api/v1"
curl -X POST "$BASE_URL/tenants/12/id-photo" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -H "X-Kos-Id: 3" \
  -F "id_photo=@ktp.jpg;type=image/jpeg" \
  -F "sumber_foto=kamera"
```

Untuk pilihan galeri, kirim `sumber_foto=galeri`. Form upload dapat dipakai untuk foto dari kamera maupun galeri; backend memvalidasi isi dan tipe file, membuat nama file acak, menyimpan di disk privat, dan menghapus foto sebelumnya setelah foto baru tersimpan. Foto hanya dapat dibaca lewat `GET /api/v1/tenants/{id}/id-photo` menggunakan Bearer token dan kos aktif yang sesuai. Respons memiliki `Cache-Control: private, no-store`.

Pastikan konfigurasi `php.ini` server minimal `upload_max_filesize=4M` dan `post_max_size=4M`. Nilai `post_max_size` harus lebih besar dari batas gambar 2 MB untuk memberi ruang bagi data multipart. Foto yang melampaui batas aplikasi dan request yang melebihi batas PHP menerima HTTP `413` dengan pesan ukuran yang jelas.

### Membuat booking

`POST /api/v1/bookings`

```json
{
  "room_id": 1,
  "tenant_id": 1,
  "start_date": "2026-12-01",
  "duration_months": 3,
  "down_payment": 250000
}
```

Booking ditolak dengan HTTP `422` bila kamar tidak tersedia. Status awal booking adalah `dipesan`; status `dibatalkan` ditetapkan melalui endpoint cancel.

Semua field pada contoh wajib diisi untuk membuat maupun mengubah booking. `room_id` dan `tenant_id` harus ada, `duration_months` berupa bilangan bulat 1–120, dan `down_payment` berupa bilangan bulat minimal 0. Booking yang sudah dibatalkan tidak dapat diubah.

## Memperbarui dan menghapus data

Untuk semua request berikut, gunakan **Authorization → Bearer Token** dengan `{{token}}` dan header `Accept: application/json`. Request JSON menggunakan **Body → raw → JSON** serta `Content-Type: application/json`. Ganti `{id}` dengan ID data yang diperoleh dari response atau daftar.

`PUT` dan `PATCH` memakai validasi update yang sama. Pada implementasi saat ini, keduanya tetap mewajibkan semua field wajib; `PATCH` tidak menerima perubahan sebagian.

### Memperbarui kamar

Kirim `PUT` atau `PATCH` ke `{{base_url}}/rooms/{id}`:

```json
{
  "room_number": "A-01",
  "type": "Deluxe",
  "price_per_month": 950000,
  "facilities": "AC, kamar mandi dalam, Wi-Fi"
}
```

Field `room_number`, `type`, dan `price_per_month` wajib diisi. `facilities` boleh `null` atau tidak dikirim.

### Memperbarui tenant

Kirim `PUT` atau `PATCH` ke `{{base_url}}/tenants/{id}` dengan semua field wajib:

```json
{
  "name": "Siti Aminah",
  "phone": "08123456789",
  "id_number": "1234567890123456",
  "entry_date": "2026-12-01",
  "exit_date": null
}
```

Foto identitas hanya dapat diunggah/diganti melalui `POST {{base_url}}/tenants/{id}/id-photo` (lihat contoh upload di atas), bukan melalui `PUT`/`PATCH`.

### Memperbarui booking

Kirim `PUT` atau `PATCH` ke `{{base_url}}/bookings/{id}`. Semua field berikut wajib:

```json
{
  "room_id": 1,
  "tenant_id": 1,
  "start_date": "2026-12-01",
  "duration_months": 3,
  "down_payment": 250000
}
```

Booking yang sudah dibatalkan tidak dapat diperbarui. Perubahan kamar hanya berhasil jika kamar tujuan masih kosong.

### Menghapus kamar atau tenant

Pilih method `DELETE` dan kirim request ke salah satu URL berikut tanpa body:

```text
{{base_url}}/rooms/{id}
{{base_url}}/tenants/{id}
```

Jika berhasil, API mengembalikan HTTP `204 No Content` tanpa response body. Jika kamar atau tenant mempunyai riwayat booking, penghapusan ditolak dengan HTTP `409 Conflict`.

### Membatalkan booking

Booking tidak menyediakan method `DELETE`. Untuk membatalkannya, kirim `PATCH` ke `{{base_url}}/bookings/{id}/cancel` tanpa body. API mengubah status booking menjadi `dibatalkan` dan mengosongkan kamar terkait jika status kamar masih `dipesan`.

## Filter dan status

- Kamar: filter `status` menerima `kosong`, `dipesan`, `terisi`, atau `perbaikan`.
- Tenant: `search` mencocokkan nama, nomor telepon, atau nomor identitas.
- Booking: `status` menerima `dipesan` atau `dibatalkan`; `date_from` dan `date_to` memfilter `start_date`. Jika keduanya diisi, `date_to` harus sama atau setelah `date_from`.
- Semua daftar menerima `per_page` antara 1–100 (default 15) dan memakai pagination Laravel dalam `data`, `links`, dan `meta`.

| HTTP | Makna |
| --- | --- |
| `401` | Token tidak ada/tidak valid atau kredensial login salah |
| `403` | Role/ability tidak berwenang, akun nonaktif, atau admin memilih kos milik admin lain |
| `404` | Penghuni/foto tidak ditemukan di kos aktif |
| `409` | Kamar/penghuni masih memiliki riwayat booking |
| `413` | Ukuran foto melebihi 2 MB atau request melebihi batas PHP/server |
| `422` | Field tidak valid, foto hilang/tidak sesuai format, atau kos aktif belum dipilih |

Penghapusan berhasil merespons `204` tanpa body. Kirim header `Accept: application/json` agar error dikembalikan dalam format JSON.

## Android Emulator

Jika Laravel server berjalan di komputer yang sama dengan Android Emulator, gunakan `http://10.0.2.2:8000/api/v1/` sebagai base URL di emulator, bukan `127.0.0.1`. Untuk perangkat fisik, gunakan alamat IP LAN laptop/komputer (misalnya `http://192.168.1.10:8000/api/v1/`) dan pastikan keduanya berada di jaringan yang dapat saling menjangkau. Untuk deployment sungguhan, gunakan HTTPS.
