# Sistem Antrian Petshop

## Penjelasan Project

Sistem Antrian Petshop adalah REST API (JSON) untuk mengelola antrian layanan di sebuah petshop. Aplikasi ini dipakai oleh petugas petshop untuk mendaftarkan pelanggan beserta hewannya, memberi nomor antrian, memanggil antrian berikutnya, dan mencatat perkembangan layanan sampai selesai.

Masalah yang diselesaikan: antrian manual membuat urutan tidak teratur dan kasus darurat bisa tertunda. Dengan aplikasi ini:

- nomor antrian dibuat otomatis per layanan (contoh `GRM-001` untuk grooming, `EMG-001` untuk darurat),
- layanan darurat didahulukan lewat strategi `priority` (bisa diganti `fifo` di `.env`),
- status antrian berpindah dengan aturan yang jelas: `menunggu` -> `dipanggil` -> `dilayani` -> `selesai` (atau `batal`).

Dibuat dengan Laravel 13 dan MySQL. Alur arsitektur: Route -> Controller -> Service (lewat Interface) -> Model -> Database.

## Instalasi

Kebutuhan: Git, PHP 8.4 atau lebih baru, Composer 2, dan MySQL (contoh: XAMPP). Ekstensi PHP yang dibutuhkan (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`) sudah aktif di XAMPP.

1. Clone repository lalu masuk ke foldernya.
   ```bash
   git clone https://github.com/<username>/<nama-repository>.git
   cd <nama-repository>
   ```
2. Install dependensi.
   ```bash
   composer install
   ```
3. Salin file environment lalu buat application key.
   ```bash
   copy .env.example .env        # Linux/Mac: cp .env.example .env
   php artisan key:generate
   ```
4. Nyalakan **Apache** dan **MySQL** di XAMPP, buka phpMyAdmin (`http://localhost/phpmyadmin`), lalu buat database kosong bernama `petshop` (collation `utf8mb4_unicode_ci`).
5. Pastikan bagian database di `.env` seperti berikut (ubah `DB_USERNAME` / `DB_PASSWORD` jika MySQL Anda berbeda).
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=petshop
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Buat tabel dan isi data contoh (layanan, status, pelanggan, hewan, antrian).
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Jalankan server.
   ```bash
   php artisan serve
   ```
8. Cek berhasil: buka `http://localhost:8000/api/layanan/get-all` di browser atau Postman. Harus muncul 4 layanan (grooming, cek_dokter, vaksinasi, darurat).

Strategi antrian diatur di `.env`: `PETSHOP_QUEUE_STRATEGY=priority` (darurat didahulukan) atau `fifo` (siapa datang duluan). Setelah mengubahnya, jalankan ulang `php artisan serve`.

## Alur Penggunaan

Semua URL diawali `http://localhost:8000/api`. Untuk request `POST` dan `PUT`, pilih Body bertipe JSON.

1. **Lihat data master** (opsional): `GET /layanan/get-all` dan `GET /status/get-all` untuk mengetahui kode layanan dan status yang sah.
2. **Daftarkan pelanggan dan hewannya**: `POST /pelanggan/create`. Catat `id` hewan dari response, karena dibutuhkan pada langkah berikutnya. Jika pelanggan sudah terdaftar, tambah hewan lewat `POST /pelanggan/{id}/hewan`.
3. **Ambil nomor antrian**: `POST /antrian/create` dengan `hewan_id` dan `layanan`. Nomor dibuat otomatis dan statusnya `menunggu`.
4. **Pantau antrian**: `GET /antrian/get-all`, boleh disaring dengan `?status=menunggu` atau `?layanan=darurat`.
5. **Panggil antrian berikutnya**: `POST /antrian/panggil`. Antrian terpilih berubah menjadi `dipanggil`. Catat `id` antrian dari response.
6. **Mulai layanan**: `PUT /antrian/{id}/mulai` (menjadi `dilayani`).
7. **Selesaikan layanan**: `PUT /antrian/{id}/selesai` (menjadi `selesai`).
8. **Batalkan** (jika perlu): `PUT /antrian/{id}/batal`. Hanya bisa dari status `menunggu` atau `dipanggil`.
9. **Pengelolaan data** (opsional): `PUT /layanan/{id}` untuk mengubah tarif atau prioritas layanan, serta `DELETE` untuk menghapus antrian atau pelanggan.

Perpindahan status di luar urutan di atas ditolak dengan kode 409.

## Endpoint

Catatan: hasil di bawah adalah response JSON asli setelah `php artisan migrate:fresh --seed`. Untuk response berupa daftar, hanya satu data yang ditampilkan. Nilai `id` dan waktu (`created_at`, `updated_at`) pada percobaan Anda bisa berbeda.

| Method | URL | Deskripsi | Hasil |
| --- | --- | --- | --- |
| GET | http://localhost:8000/api/layanan/get-all | Menampilkan semua layanan beserta tarif dan prioritas (data master) | `{"status": true, "data": [{"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}]}` |
| PUT | http://localhost:8000/api/layanan/3 | Mengubah data layanan (id 3 = Vaksinasi). Body JSON: `nama_layanan`, `tarif`, `prioritas` (boleh salah satu atau semuanya) | `{"status": true, "message": "Data layanan berhasil diperbarui", "data": {"id": 3, "kode": "vaksinasi", "nama_layanan": "Vaksinasi", "awalan": "VAC", "tarif": 120000, "prioritas": 4, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:05.000000Z"}}` |
| GET | http://localhost:8000/api/status/get-all | Menampilkan semua status antrian (data master) | `{"status": true, "data": [{"id": 1, "status": "menunggu", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}]}` |
| GET | http://localhost:8000/api/pelanggan/get-all | Menampilkan semua pelanggan beserta hewannya | `{"status": true, "data": [{"id": 1, "nama": "Budi Santoso", "telepon": "081234560001", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "hewan": [{"id": 1, "pelanggan_id": 1, "nama": "Bruno", "jenis": "anjing", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, {"id": 2, "pelanggan_id": 1, "nama": "Mimi", "jenis": "kucing", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}]}]}` |
| POST | http://localhost:8000/api/pelanggan/create | Mendaftarkan pelanggan baru beserta hewannya. Body JSON: `nama`, `telepon`, `hewan` (array berisi `nama` dan `jenis`) | `{"status": true, "message": "Pelanggan dan hewan berhasil didaftarkan", "data": {"nama": "Rudi Hartono", "telepon": "081234560005", "updated_at": "2026-12-08T23:19:04.000000Z", "created_at": "2026-12-08T23:19:04.000000Z", "id": 5, "hewan": [{"id": 6, "pelanggan_id": 5, "nama": "Max", "jenis": "anjing", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}]}}` |
| GET | http://localhost:8000/api/pelanggan/5 | Menampilkan detail satu pelanggan beserta hewannya (5 = id pelanggan) | `{"status": true, "data": {"id": 5, "nama": "Rudi Hartono", "telepon": "081234560005", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "hewan": [{"id": 6, "pelanggan_id": 5, "nama": "Max", "jenis": "anjing", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}]}}` |
| POST | http://localhost:8000/api/pelanggan/5/hewan | Menambah satu hewan ke pelanggan yang sudah terdaftar. Body JSON: `nama`, `jenis` | `{"status": true, "message": "Hewan berhasil ditambahkan ke pelanggan", "data": {"nama": "Kiki", "jenis": "kucing", "pelanggan_id": 5, "updated_at": "2026-12-08T23:19:04.000000Z", "created_at": "2026-12-08T23:19:04.000000Z", "id": 7, "pelanggan": {"id": 5, "nama": "Rudi Hartono", "telepon": "081234560005", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}}}` |
| DELETE | http://localhost:8000/api/pelanggan/5 | Menghapus pelanggan beserta hewan dan antriannya | `{"status": true, "message": "Pelanggan beserta hewan dan antriannya berhasil dihapus"}` |
| GET | http://localhost:8000/api/hewan/get-all | Menampilkan semua hewan beserta pemiliknya | `{"status": true, "data": [{"id": 1, "pelanggan_id": 1, "nama": "Bruno", "jenis": "anjing", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 1, "nama": "Budi Santoso", "telepon": "081234560001", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}]}` |
| GET | http://localhost:8000/api/antrian/get-all | Menampilkan semua antrian | `{"status": true, "data": [{"id": 1, "nomor": "GRM-001", "hewan_id": 1, "layanan_id": 1, "status_id": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "hewan": {"id": 1, "pelanggan_id": 1, "nama": "Bruno", "jenis": "anjing", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 1, "nama": "Budi Santoso", "telepon": "081234560001", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}, "layanan": {"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "status": {"id": 1, "status": "menunggu", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}]}` |
| GET | http://localhost:8000/api/antrian/get-all?status=menunggu&layanan=grooming | Menampilkan antrian dengan filter (opsional) `status` dan `layanan` | `{"status": true, "data": [{"id": 1, "nomor": "GRM-001", "hewan_id": 1, "layanan_id": 1, "status_id": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "hewan": {"id": 1, "pelanggan_id": 1, "nama": "Bruno", "jenis": "anjing", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 1, "nama": "Budi Santoso", "telepon": "081234560001", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}, "layanan": {"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "status": {"id": 1, "status": "menunggu", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}]}` |
| POST | http://localhost:8000/api/antrian/create | Mengambil nomor antrian. Body JSON: `hewan_id` dan `layanan` (`grooming`, `cek_dokter`, `vaksinasi`, atau `darurat`) | `{"status": true, "message": "Nomor antrian berhasil dibuat", "data": {"nomor": "GRM-003", "hewan_id": 6, "layanan_id": 1, "status_id": 1, "updated_at": "2026-12-08T23:19:04.000000Z", "created_at": "2026-12-08T23:19:04.000000Z", "id": 6, "hewan": {"id": 6, "pelanggan_id": 5, "nama": "Max", "jenis": "anjing", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "pelanggan": {"id": 5, "nama": "Rudi Hartono", "telepon": "081234560005", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}}, "layanan": {"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "status": {"id": 1, "status": "menunggu", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| GET | http://localhost:8000/api/antrian/6 | Menampilkan detail satu antrian (6 = id antrian) | `{"status": true, "data": {"id": 6, "nomor": "GRM-003", "hewan_id": 6, "layanan_id": 1, "status_id": 1, "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "hewan": {"id": 6, "pelanggan_id": 5, "nama": "Max", "jenis": "anjing", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "pelanggan": {"id": 5, "nama": "Rudi Hartono", "telepon": "081234560005", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}}, "layanan": {"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "status": {"id": 1, "status": "menunggu", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| POST | http://localhost:8000/api/antrian/panggil | Petugas memanggil antrian berikutnya (menunggu menjadi dipanggil). Urutan mengikuti strategi priority atau fifo. Opsional: `?layanan=grooming` | `{"status": true, "message": "Antrian berikutnya dipanggil", "data": {"id": 2, "nomor": "VET-001", "hewan_id": 3, "layanan_id": 2, "status_id": 2, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "layanan": {"id": 2, "kode": "cek_dokter", "nama_layanan": "Pemeriksaan Dokter Hewan", "awalan": "VET", "tarif": 80000, "prioritas": 2, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "hewan": {"id": 3, "pelanggan_id": 2, "nama": "Cotton", "jenis": "kelinci", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 2, "nama": "Sari Wulandari", "telepon": "081234560002", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}, "status": {"id": 2, "status": "dipanggil", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| PUT | http://localhost:8000/api/antrian/2/mulai | Memulai layanan (dipanggil menjadi dilayani) | `{"status": true, "message": "Layanan dimulai", "data": {"id": 2, "nomor": "VET-001", "hewan_id": 3, "layanan_id": 2, "status_id": 3, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "status": {"id": 3, "status": "dilayani", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "hewan": {"id": 3, "pelanggan_id": 2, "nama": "Cotton", "jenis": "kelinci", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 2, "nama": "Sari Wulandari", "telepon": "081234560002", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}, "layanan": {"id": 2, "kode": "cek_dokter", "nama_layanan": "Pemeriksaan Dokter Hewan", "awalan": "VET", "tarif": 80000, "prioritas": 2, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| PUT | http://localhost:8000/api/antrian/2/selesai | Menyelesaikan layanan (dilayani menjadi selesai) | `{"status": true, "message": "Layanan selesai", "data": {"id": 2, "nomor": "VET-001", "hewan_id": 3, "layanan_id": 2, "status_id": 4, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "status": {"id": 4, "status": "selesai", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "hewan": {"id": 3, "pelanggan_id": 2, "nama": "Cotton", "jenis": "kelinci", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z", "pelanggan": {"id": 2, "nama": "Sari Wulandari", "telepon": "081234560002", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}, "layanan": {"id": 2, "kode": "cek_dokter", "nama_layanan": "Pemeriksaan Dokter Hewan", "awalan": "VET", "tarif": 80000, "prioritas": 2, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| PUT | http://localhost:8000/api/antrian/6/batal | Membatalkan antrian (hanya dari status menunggu atau dipanggil) | `{"status": true, "message": "Antrian dibatalkan", "data": {"id": 6, "nomor": "GRM-003", "hewan_id": 6, "layanan_id": 1, "status_id": 5, "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "status": {"id": 5, "status": "batal", "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}, "hewan": {"id": 6, "pelanggan_id": 5, "nama": "Max", "jenis": "anjing", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z", "pelanggan": {"id": 5, "nama": "Rudi Hartono", "telepon": "081234560005", "created_at": "2026-12-08T23:19:04.000000Z", "updated_at": "2026-12-08T23:19:04.000000Z"}}, "layanan": {"id": 1, "kode": "grooming", "nama_layanan": "Grooming", "awalan": "GRM", "tarif": 60000, "prioritas": 1, "created_at": "2026-12-08T23:19:00.000000Z", "updated_at": "2026-12-08T23:19:00.000000Z"}}}` |
| DELETE | http://localhost:8000/api/antrian/6 | Menghapus satu antrian | `{"status": true, "message": "Antrian berhasil dihapus"}` |

Kode response: `200` berhasil, `201` data dibuat, `404` data tidak ditemukan atau antrian kosong, `409` perpindahan status tidak valid, `422` validasi gagal.

## ERD

![ERD](docs/diagram/ERD.png)

## Class Diagram controller

![Class Diagram](docs/diagram/controller-service.png)

## Class Diagram enum
![Class Diagram](docs/diagram/enum.png)

## Tim Pengembang

| Nama | NPM | Kontribusi |
| --- | --- | --- |
| Khaira Rahma Aprilliani | 4525210108 | Membuat Controller dan routing, membuat ERD dan class diagram, menguji seluruh endpoint di Postman (termasuk skenario validasi 422 dan konflik status 409) beserta collection-nya, dan menulis README (instalasi, alur penggunaan, tabel endpoint) |
| Ardhelia Salsabila Al-Bahri | 4525210092 | Membuat migrasi dan seeder, Model dan relasi, Service dan Interface, validasi dengan Enum, serta unit test dan feature test |
