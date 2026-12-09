# ERD dan UML - Sistem Antrian Petshop

Semua diagram dibuat dari kode project (migrasi, model, controller, service). File sumber ada di `docs/diagram/`:
ekstensi `.mmd` (kode Mermaid, bisa diedit), `.png` (untuk laporan Word/PowerPoint), dan `.svg` (vektor).

## 1. ERD
![ERD](diagram/erd.png)

## 2. Class diagram: Controller - Interface - Service
Controller mewarisi `Controller` (inheritance): `sukses()` diwarisi, `pesanHapus()` ditimpa (override). Controller meminta interface lewat constructor (Dependency Injection), dan Service mengimplementasikan interface.

![UML Controller Service](diagram/uml-controller-service.png)

## 3. Class diagram: Model - Enum - Exception
![UML Model Enum Exception](diagram/uml-model-enum-exception.png)

Catatan: semua Model sebenarnya `extends Model` (Eloquent); garisnya tidak digambar agar diagram tetap terbaca.

## Kode Mermaid
Bisa ditempel ke https://mermaid.live untuk diubah dan diunduh ulang. Isinya sama dengan file `.mmd`.

### erd
```mermaid
erDiagram
  pelanggan ||--o{ hewan : "memiliki"
  hewan ||--o{ antrian : "mengambil"
  layanan ||--o{ antrian : "dipakai di"
  status ||--o{ antrian : "dipakai di"
  pelanggan {
    bigint id PK
    string nama
    string telepon "max 20"
    timestamp created_at
    timestamp updated_at
  }
  hewan {
    bigint id PK
    bigint pelanggan_id FK "cascade delete"
    string nama
    string jenis "max 20"
    timestamp created_at
    timestamp updated_at
  }
  antrian {
    bigint id PK
    string nomor UK "contoh GRM-001"
    bigint hewan_id FK "cascade delete"
    bigint layanan_id FK
    bigint status_id FK
    timestamp created_at
    timestamp updated_at
  }
  layanan {
    bigint id PK
    string kode UK "enum JenisLayanan"
    string nama_layanan
    string awalan "max 5"
    int tarif
    tinyint prioritas "1 sampai 9"
    timestamp created_at
    timestamp updated_at
  }
  status {
    bigint id PK
    string status UK "enum StatusAntrian"
    timestamp created_at
    timestamp updated_at
  }
```

### uml-controller-service
```mermaid
classDiagram
  direction LR
  class Controller {
    <<abstract>>
    #sukses(data, pesan, kode) JsonResponse
    #pesanHapus() string
  }
  class AntrianController {
    +index(request) JsonResponse
    +store(request) JsonResponse
    +show(id) JsonResponse
    +panggil(request) JsonResponse
    +mulai(id) JsonResponse
    +selesai(id) JsonResponse
    +batal(id) JsonResponse
    +destroy(id) JsonResponse
    #pesanHapus() string
  }
  class PelangganController {
    +index() JsonResponse
    +store(request) JsonResponse
    +show(id) JsonResponse
    +destroy(id) JsonResponse
    #pesanHapus() string
  }
  class HewanController {
    +index() JsonResponse
    +store(request, pelangganId) JsonResponse
  }
  class LayananController {
    +index() JsonResponse
    +update(request, id) JsonResponse
  }
  class StatusController {
    +index() JsonResponse
  }
  class AntrianServiceInterface {
    <<interface>>
    +daftar(status, layanan) Collection
    +ambilNomor(hewanId, kodeLayanan) Antrian
    +cari(id) Antrian
    +panggil(layanan) Antrian
    +mulai(id) Antrian
    +selesai(id) Antrian
    +batal(id) Antrian
    +hapus(id) void
  }
  class PelangganServiceInterface {
    <<interface>>
    +semua() Collection
    +buat(data) Pelanggan
    +cari(id) Pelanggan
    +hapus(id) void
  }
  class HewanServiceInterface {
    <<interface>>
    +semua() Collection
    +tambahUntukPelanggan(pelangganId, data) Hewan
  }
  class LayananServiceInterface {
    <<interface>>
    +semua() Collection
    +ubah(id, data) Layanan
  }
  class StatusServiceInterface {
    <<interface>>
    +semua() Collection
  }
  class AntrianService {
    -idStatus(status) int
    -ubahStatus(id, statusBoleh, statusBaru) Antrian
  }
  class PelangganService
  class HewanService
  class LayananService
  class StatusService
  Controller <|-- AntrianController
  Controller <|-- PelangganController
  Controller <|-- HewanController
  Controller <|-- LayananController
  Controller <|-- StatusController
  AntrianController ..> AntrianServiceInterface : DI
  PelangganController ..> PelangganServiceInterface : DI
  HewanController ..> HewanServiceInterface : DI
  LayananController ..> LayananServiceInterface : DI
  StatusController ..> StatusServiceInterface : DI
  AntrianServiceInterface <|.. AntrianService
  PelangganServiceInterface <|.. PelangganService
  HewanServiceInterface <|.. HewanService
  LayananServiceInterface <|.. LayananService
  StatusServiceInterface <|.. StatusService
```

### uml-model-enum-exception
```mermaid
classDiagram
  class Pelanggan {
    +id
    +nama
    +telepon
    +hewan() HasMany
  }
  class Hewan {
    +id
    +pelanggan_id
    +nama
    +jenis
    +pelanggan() BelongsTo
    +antrian() HasMany
  }
  class Antrian {
    +id
    +nomor
    +hewan_id
    +layanan_id
    +status_id
    +hewan() BelongsTo
    +layanan() BelongsTo
    +status() BelongsTo
  }
  class Layanan {
    +id
    +kode : JenisLayanan
    +nama_layanan
    +awalan
    +tarif
    +prioritas
    +antrian() HasMany
  }
  class Status {
    +id
    +status : StatusAntrian
    +antrian() HasMany
  }
  class JenisLayanan {
    <<enumeration>>
    Grooming
    CekDokter
    Vaksinasi
    Darurat
  }
  class StatusAntrian {
    <<enumeration>>
    Menunggu
    Dipanggil
    Dilayani
    Selesai
    Batal
  }
  class AntrianService
  class AntrianKosongException {
    +render() JsonResponse 404
  }
  class StatusTidakValidException {
    +dari : StatusAntrian
    +ke : StatusAntrian
    +render() JsonResponse 409
  }
  Pelanggan "1" --> "*" Hewan
  Hewan "1" --> "*" Antrian
  Layanan "1" --> "*" Antrian
  Status "1" --> "*" Antrian
  Layanan ..> JenisLayanan : cast
  Status ..> StatusAntrian : cast
  AntrianService ..> AntrianKosongException : throws
  AntrianService ..> StatusTidakValidException : throws
  StatusTidakValidException ..> StatusAntrian
  AntrianService ..> Antrian : mengolah
```
