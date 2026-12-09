# Catatan Belajar - Sistem Antrian Petshop

## 1. Enum di controller itu untuk apa?
Lokasi: `AntrianController::store()`

```php
'layanan' => ['required', Rule::enum(JenisLayanan::class)],
```

- **Fungsinya: validasi.** Nilai `layanan` yang dikirim client harus salah satu kode di Enum
  `JenisLayanan` (`grooming`, `cek_dokter`, `vaksinasi`, `darurat`). Kalau tidak, langsung ditolak **422**
  sebelum menyentuh Service/database.
- **Satu sumber kebenaran:** daftar kode cukup ditulis sekali di Enum, lalu dipakai bersama oleh
  validasi (controller), cast Model (`Layanan::$casts`), `LayananSeeder`, dan `StatusSeeder`.
  Tidak perlu menulis `in:grooming,cek_dokter,...` manual di banyak tempat.
- Buktinya ada di test: `test_kode_layanan_di_luar_enum_ditolak_422` (kirim `spa` -> 422).
- `StatusAntrian` dipakai di Service (`idStatus()`, `ubahStatus()`), bukan di controller.

## 2. Unit test itu untuk apa?
- **Menguji bagian terkecil (satu class / satu method) secara terpisah.** Cepat, tanpa HTTP, tanpa database.
  Kalau gagal, langsung kelihatan bagian mana yang rusak.
- **Beda dengan Feature test:** Feature test menguji alur utuh lewat HTTP
  (route -> controller -> service -> database), contohnya `AntrianTest`.
- Folder: `tests/Unit` (unit) dan `tests/Feature` (feature). Keduanya dijalankan `php artisan test`.
- Teknik penting di `ControllerTest`: **mock** - Service diganti objek palsu supaya yang diuji
  hanya Controller. Ini bisa karena Controller bergantung pada *interface* (Dependency Injection).

## 3. Isi test (angka yang harus hafal)
| File | Jumlah test | Jenis |
|---|---|---|
| `Feature/AntrianTest` | **18** | Feature (HTTP + database) |
| `Unit/*` (EnumTest 3, ExceptionTest 2, ControllerTest 3) | **8** | Unit |
| `Feature/ServiceTest` | 6 | Menguji Service + DI |
| `Feature/SeederTest` | 2 | Seeder |
| `Feature/HewanTest` | 3 | Feature (hewan) |
| `Feature/ExampleTest` | 1 | Bawaan Laravel |

Cek angka 8: `php artisan test --testsuite=Unit`

## 4. Cara menjalankan (hafalkan urutannya)
```bash
composer install                       # sekali di awal
copy .env.example .env                 # Linux/Mac: cp .env.example .env
php artisan key:generate               # sekali di awal

# nyalakan Apache + MySQL di XAMPP, buat database kosong "petshop"

php artisan migrate:fresh --seed       # MIGRASI: hapus semua tabel, buat ulang, isi data contoh
php artisan serve                      # SERVER: http://127.0.0.1:8000/api
php artisan test                       # TEST: semua test (pakai SQLite in-memory, MySQL aman)
```
Variasi yang sering ditanya:
```bash
php artisan migrate                    # migrasi saja, tanpa hapus data
php artisan db:seed                    # seeder saja
php artisan db:seed --class=LayananSeeder
php artisan test --testsuite=Unit      # hanya unit test
php artisan test --filter=AntrianTest  # hanya satu class
php artisan route:list                 # lihat semua endpoint
```
Urutan migrasi penting: `layanan`, `status`, `pelanggan`, `hewan`, `antrian`
(antrian terakhir karena punya foreign key ke hewan, layanan, status).

## 5. Pelanggan dan hewan
- Hewan **tidak** berupa kolom di tabel `pelanggan`. Hewan punya tabel sendiri (`hewan`) dengan kolom
  `pelanggan_id` (foreign key). Satu pelanggan bisa punya banyak hewan (**one-to-many**):
  `Pelanggan::hewan()` = `hasMany`, `Hewan::pelanggan()` = `belongsTo`.
- Pelanggan + hewan didaftarkan sekaligus lewat `POST /api/pelanggan/create`
  (di dalam `DB::transaction`).
- `GET /api/pelanggan/get-all` dan `GET /api/pelanggan/{id}` menampilkan pelanggan **beserta hewannya**.
- Ditambahkan: `POST /api/pelanggan/{id}/hewan` (tambah hewan ke pelanggan yang sudah ada)
  dan `GET /api/hewan/get-all` (semua hewan + pemiliknya).

## 6. Inheritance (pewarisan) di Controller
Kode: `app/Http/Controllers/Controller.php` (induk) dan semua `*Controller.php` (anak).

- **Class induk** `Controller` adalah **abstract class** (tidak bisa dibuat objek langsung, hanya untuk diwarisi).
  Isinya dua method:
  - `sukses($data, $pesan, $kode)` - membuat response JSON sukses `{status, message, data}`.
    Ditulis **sekali** di induk, lalu **diwarisi** dan dipakai lewat `$this->sukses(...)` oleh kelima controller anak.
  - `pesanHapus()` - pesan bawaan "Data berhasil dihapus".
- **Class anak**: `AntrianController`, `PelangganController`, `HewanController`, `LayananController`,
  `StatusController`, semuanya `extends Controller`.
- **Override (menimpa method induk)**: `AntrianController` dan `PelangganController` menulis ulang
  `pesanHapus()` dengan pesan mereka sendiri ("Antrian berhasil dihapus", dst.). Anak yang tidak menimpanya
  akan memakai isi dari induk.
- **protected**: `sukses()` dan `pesanHapus()` bisa dipakai di class induk dan anaknya, tapi tidak bisa
  dipanggil dari luar (tidak bisa lewat URL/objek lain).
- Manfaat: format response tidak ditulis ulang di tiap method (hemat kode, seragam, satu tempat untuk mengubah).
- Dibuktikan oleh unit test `ControllerTest` (3 test): semua controller mewarisi `Controller`; `sukses()`
  dideklarasikan di induk bukan di anak; `pesanHapus()` ditimpa oleh dua anak.
- Contoh inheritance lain: Model `extends Model` (Eloquent), exception `extends Exception`.
- Bukan inheritance: Service memakai **interface** (`implements`), bukan `extends`.

## 7. Alur arsitektur
`Route -> Controller (validasi) -> Service (lewat Interface) -> Model -> Database`
Interface dipasangkan ke class di `AppServiceProvider::register()` (Dependency Injection).
