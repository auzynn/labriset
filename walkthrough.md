# Walkthrough Kemajuan Pembangunan SIM Lab Riset Informatika

Dokumen ini melacak seluruh tindakan pembaruan, perbaikan, dan pembangunan infrastruktur yang telah dilakukan pada repositori proyek ini.

---

## 1. Pembaruan Framework ke Laravel 13 & PHPUnit 12 [SELESAI]

Pembaruan framework Laravel ke versi 13 dan pembaruan dependensi proyek berhasil diselesaikan untuk mendukung spesifikasi PHP terbaru.

### Perubahan yang Dilakukan:
1. **Pembaruan Dependensi ([composer.json](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/composer.json)):**
   * Mengupdate versi minimal PHP ke `^8.3`.
   * Mengupdate `laravel/framework` ke `^13.0`.
   * Mengupdate `laravel/tinker` ke `^3.0`.
   * Mengupdate `phpunit/phpunit` ke `^12.0`.
2. **Pembersihan Cache:**
   * Konfigurasi cache, route, dan view telah dibersihkan sepenuhnya.

### Hasil Pengujian & Verifikasi:
* **Versi Laravel:** `Laravel Framework 13.14.0` (Berhasil di-upgrade).
* **Automated Tests:** `Tests\Unit\ExampleTest` dan `Tests\Feature\ExampleTest` Lulus (**PASS**).

---

## 2. Pembangunan Model, Seeder, dan Relasi Database (Fase 1) [SELESAI]

Langkah ini menyusun fondasi database agar siap memproses operasi CRUD dan melayani API untuk frontend Vue.js.

### Perubahan yang Dilakukan:
1. **Pembuatan 12 Model Eloquent Baru:**
   Model baru di [app/Models](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/app/Models) telah ditambahkan:
   * `Dosen`, `Mahasiswa`, `Perangkat`, `StatusPerangkat`, `StatusRuangan`, `Jadwal`, `Presensi`, `Sertifikasi`, `PendaftarSertifikasi`, `Admin`, `Supervisor`, `Portofolio`.
2. **Pembaruan Seeder Database:**
   * [RoleSeeder.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/database/seeders/RoleSeeder.php) dan [UserSeeder.php](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/database/seeders/UserSeeder.php) diaktifkan kembali.
3. **Penyusunan Relasi User-Role:**
   * Relasi `belongsTo` / `hasMany` dikonfigurasi di model `User` dan `Role`.

---

## 3. Poin 2: Setup & Revisi Landing Page [SEDANG BERJALAN / MENUNGGU REVIEW]

Kami telah menyelesaikan revisi konten teks pada Halaman Landing Page untuk menghilangkan teks placeholder (*Lorem Ipsum*).

### Perubahan yang Dilakukan:
1. **Pembaruan Teks Jumbotron ([jumbotron-default.vue](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/resources/js/components/jumbotron-default.vue)):**
   * Mengganti paragraf *Lorem Ipsum* dengan penjelasan resmi mengenai platform SIM Lab Riset Informatika UNSIL.
2. **Pembaruan Teks & Image Seksi Roadmap ([home-page.vue](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/resources/js/views/home-page.vue)):**
   * Mengganti paragraf *Lorem Ipsum* dengan deskripsi peta jalan riset Informatika (AI, RPL, Jaringan).
   * Menghubungkan tag gambar roadmap ke aset `roadmap-lab.png` yang baru.
3. **Pembuatan Aset Gambar Roadmap:**
   * Kami telah menghasilkan gambar diagram alir infografis riset yang representatif.

### ⚠️ Tindakan Manual yang Perlu Anda Lakukan (Kendala Memori Sistem):
Sistem Anda saat ini mendeteksi memori halaman (*pagefile*) yang sangat rendah, sehingga perintah terminal otomatis untuk menyalin berkas mengalami kegagalan. 

Harap salin secara manual berkas gambar roadmap yang telah kami buat:
* **Berkas Sumber:** `C:\Users\lenovo\.gemini\antigravity-ide\brain\1e7e0427-3cce-4929-ab58-57dd6fdbb15e\roadmap_lab_image_1781023849411.png`
* **Salin ke (rename menjadi):** `d:\Kuliah\Kerja Praktek\Lab. Riset\Test SIM\labtest - Update 1\resources\css\assets\roadmap-lab.png`

---

## Langkah Verifikasi Selanjutnya (Manual di Server Laragon Anda)

Jalankan perintah berikut di Terminal Laragon Anda untuk menerapkan seluruh perubahan:
```powershell
# Jalankan server frontend Vite
npm run dev
```
Buka browser dan buka `http://labtest.test` untuk memverifikasi tampilan baru Landing Page (Jumbotron & Roadmap).
