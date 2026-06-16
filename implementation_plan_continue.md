# Rencana Implementasi: Fase 1 - Pembangunan Model, Seeder, dan Relasi Database SIM Lab Riset

Rencana ini bertujuan untuk menyusun fondasi backend proyek SIM Lab Riset Informatika dengan melengkapi seluruh Eloquent Model yang belum dibuat, mengaktifkan seeders untuk peran (roles) dan pengguna default, serta memetakan relasi antar-tabel agar backend siap melayani API untuk frontend Vue.js.

## User Review Required

> [!IMPORTANT]
> **Tabel Database & Model Eloquent:**
> Proyek ini memiliki 24 tabel migrasi database, tetapi baru memiliki 4 model Eloquent (`User`, `Role`, `Ruangan`, `Peminjaman`). Pada fase ini, kita akan membuat seluruh model Eloquent yang tersisa agar Laravel dapat melakukan query data ke seluruh tabel tersebut.

> [!WARNING]
> **Pembaruan Seeder Database:**
> Kami akan mengaktifkan kembali seeder peran (`RoleSeeder`) dan pengguna (`UserSeeder`) yang saat ini dinonaktifkan (di-comment), kemudian menambahkan relasi peran ke user agar saat database di-migrate dan di-seed (`php artisan migrate:fresh --seed`), sistem langsung memiliki data peran dan user admin yang valid.

---

## Proposed Changes

### 1. Database Seeders

#### [MODIFY] [RoleSeeder.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/database/seeders/RoleSeeder.php)
* Mengaktifkan kembali logika seeding untuk data peran default (`admin`, `mahasiswa`, `supervisor`, `dosen`).

#### [MODIFY] [UserSeeder.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/database/seeders/UserSeeder.php)
* Mengaktifkan kembali logika seeding untuk pengguna admin default (`admin@gmail.com`) dan menghubungkannya dengan peran `admin`.

#### [MODIFY] [DatabaseSeeder.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/database/seeders/DatabaseSeeder.php)
* Memanggil `RoleSeeder::class` and `UserSeeder::class` di dalam metode `run()`.

### 2. Eloquent Models (Baru)

#### [NEW] [Dosen.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Dosen.php)
* Model untuk tabel `dosen`.

#### [NEW] [Mahasiswa.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Mahasiswa.php)
* Model untuk tabel `mahasiswa`.

#### [NEW] [Perangkat.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Perangkat.php)
* Model untuk tabel `perangkat`.

#### [NEW] [StatusPerangkat.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/StatusPerangkat.php)
* Model untuk tabel `status_perangkat`.

#### [NEW] [StatusRuangan.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/StatusRuangan.php)
* Model untuk tabel `status_ruangan_lab`.

#### [NEW] [Jadwal.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Jadwal.php)
* Model untuk tabel `jadwal`.

#### [NEW] [Presensi.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Presensi.php)
* Model untuk tabel `presensi`.

#### [NEW] [Sertifikasi.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Sertifikasi.php)
* Model untuk tabel `sertifikasi`.

#### [NEW] [PendaftarSertifikasi.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/PendaftarSertifikasi.php)
* Model untuk tabel `pendaftar_sertifikasi`.

#### [NEW] [Admin.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Admin.php)
* Model untuk tabel `admin`.

#### [NEW] [Supervisor.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Supervisor.php)
* Model untuk tabel `supervisor`.

#### [NEW] [Portofolio.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Portofolio.php)
* Model untuk tabel `portofolio`.

### 3. Database Relationships (Modifikasi Model)

#### [MODIFY] [User.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/User.php)
* Menambahkan relasi `belongsTo` ke `Role`.

#### [MODIFY] [Role.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models/Role.php)
* Menambahkan relasi `hasMany` ke `User`.

---

## Verification Plan

### Automated Tests
* Menjalankan unit tests untuk memverifikasi bahwa seluruh model baru dapat di-instantiate tanpa error PHP:
  ```powershell
  php artisan test
  ```

### Manual Verification
* Menjalankan command migrate fresh dengan seed untuk memastikan semua migrasi dan seeder berjalan tanpa masalah integrity constraint:
  ```powershell
  php artisan migrate:fresh --seed
  ```
