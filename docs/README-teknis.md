# Sistem Antrian Petshop (Laravel 13)

REST API (JSON) dengan alur: Route -> Controller -> **Service (Interface)** -> Model (Eloquent) -> Database.

- **Controller**: hanya menerima request, validasi, memanggil Service, mengembalikan JSON.
- **Service**: tempat semua pengolahan data Model dan insert/update ke database. Setiap Service punya Interface (`app/Services/Interfaces`).
- **Dependency Injection**: Controller meminta *interface* lewat constructor; pasangan interface -> class dipasang di `AppServiceProvider::register()`.
- **Exception**: `AntrianKosongException` (404) dan `StatusTidakValidException` (409) dilempar Service dan otomatis menjadi JSON lewat method `render()`.

## Database MySQL (phpMyAdmin / XAMPP)
1. Nyalakan **Apache** dan **MySQL** di XAMPP.
2. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database kosong bernama `petshop` (collation `utf8mb4_unicode_ci`).
3. Pastikan `.env` berisi (default dari `.env.example`; ubah `DB_USERNAME`/`DB_PASSWORD` jika MySQL kamu berbeda):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petshop
DB_USERNAME=root
DB_PASSWORD=
```
4. `php artisan migrate:fresh --seed` -> tabel `layanan`, `status`, `pelanggan`, `hewan`, `antrian` muncul di phpMyAdmin.

`php artisan test` tetap memakai SQLite in-memory (diatur di `phpunit.xml`), jadi data MySQL kamu tidak terhapus saat test dijalankan.

> Proyek ini murni API: tidak ada JS/CSS, Vite, Tailwind, ataupun Node.js. Cukup PHP, Composer, dan MySQL. Halaman `/` hanya mengembalikan JSON status.

## Menjalankan
```bash
composer install
copy .env.example .env        # (Linux/Mac: cp)
php artisan key:generate
php artisan migrate:fresh --seed     # DatabaseSeeder: master + pelanggan + hewan + antrian contoh
php artisan serve             # http://127.0.0.1:8000/api
php artisan test
```
Strategi antrian di `.env`: `PETSHOP_QUEUE_STRATEGY=priority` atau `fifo`.

## Tabel
`layanan` (master: kode, nama_layanan, awalan, tarif, prioritas) - `status` (master) - `pelanggan` - `hewan` - `antrian` (hewan_id, layanan_id, status_id).
Prioritas hanya disimpan di tabel `layanan`.
Enum `JenisLayanan` dan `StatusAntrian` berisi kode yang sah; nilainya sama dengan kolom `layanan.kode` dan `status.status`, dan di-cast otomatis oleh Model.

## Endpoint (prefix /api)
| Method | URL | Fungsi |
|---|---|---|
| GET | /layanan/get-all | Daftar layanan + prioritas |
| PUT | /layanan/{id} | Ubah nama/tarif/prioritas layanan |
| GET | /status/get-all | Daftar status |
| GET | /pelanggan/get-all | Semua pelanggan + hewan |
| POST | /pelanggan/create | Daftar pelanggan + hewan |
| GET | /pelanggan/{id} | Detail pelanggan |
| POST | /pelanggan/{id}/hewan | Tambah hewan ke pelanggan yang sudah ada |
| GET | /hewan/get-all | Semua hewan + pemilik |
| GET | /antrian/get-all?status=menunggu&layanan=darurat | Daftar antrian |
| POST | /antrian/create | Ambil nomor (hewan_id, layanan = kode, mis. darurat) |
| POST | /antrian/panggil?layanan=grooming | Panggil antrian berikutnya |
| GET | /antrian/{id} | Detail antrian |
| PUT | /antrian/{id}/mulai | dipanggil -> dilayani |
| PUT | /antrian/{id}/selesai | dilayani -> selesai |
| PUT | /antrian/{id}/batal | menunggu/dipanggil -> batal |

## Struktur app/
```
app/Http/Controllers/   Pelanggan, Hewan, Layanan, Status, Antrian (constructor DI)
app/Services/Interfaces/  *ServiceInterface (kontrak)
app/Services/           *Service (implementasi)
app/Exceptions/         AntrianKosongException, StatusTidakValidException
app/Models/  app/Enums/  app/Providers/AppServiceProvider.php (bind)
```

## Seeder (`database/seeders`)
| Seeder | Isi |
|---|---|
| `LayananSeeder` | 4 layanan (kode dari Enum, tarif, prioritas) |
| `StatusSeeder` | 5 status (satu per case Enum) |
| `PelangganSeeder` | 4 pelanggan + 5 hewan |
| `AntrianSeeder` | 5 antrian contoh (menunggu, dipanggil, selesai) |
| `MasterSeeder` | LayananSeeder + StatusSeeder saja (dipakai test supaya antrian kosong) |
| `DatabaseSeeder` | memanggil semuanya sesuai urutan |

Seeder tunggal: `php artisan db:seed --class=LayananSeeder`.

Catatan belajar (enum, unit test, cara menjalankan, inheritance): lihat `CATATAN-BELAJAR.md`.

Diagram ERD dan UML: lihat `ERD-UML.md` (file sumber di `diagram/`).
