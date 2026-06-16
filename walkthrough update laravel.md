# Walkthrough Pembaruan Laravel 13

Upgrade framework Laravel ke versi 13 dan pembaruan dependensi proyek berhasil diselesaikan. Berikut adalah ringkasan tindakan dan hasil verifikasinya:

## Perubahan yang Dilakukan
1. **Pembaruan Dependensi (`composer.json`):**
   * Mengupdate versi minimal PHP ke `^8.3`.
   * Mengupdate `laravel/framework` ke `^13.0`.
   * Mengupdate `laravel/tinker` ke `^3.0`.
   * Mengupdate `phpunit/phpunit` ke `^12.0`.
2. **Instalasi:**
   * Menjalankan `composer update --with-all-dependencies` untuk memproses seluruh dependency resolution.
3. **Pembersihan Cache:**
   * Berhasil membersihkan cache konfigurasi, route, dan view.

## Hasil Pengujian & Verifikasi
* **Verifikasi Versi Laravel:**
  ```powershell
  php artisan --version
  # Output: Laravel Framework 13.14.0
  ```
  Aplikasi berhasil diupgrade ke **Laravel 13.14.0**.
* **Automated Tests (`php artisan test`):**
  * `Tests\Unit\ExampleTest` **Lolos (Pass)**.
  * `Tests\Feature\ExampleTest` **Gagal (Fail)** karena Vite build manifest (`public/build/manifest.json`) tidak ditemukan. Hal ini sejalan dengan temuan awal di mana Node.js lokal versi `20.11.0` tidak didukung oleh Vite v8 (memerlukan Node.js `20.19+` atau `22.12+`).

## Rekomendasi Langkah Selanjutnya
* Perbarui versi Node.js di mesin lokal Anda ke versi LTS terbaru (Node.js 22.x).
* Setelah memperbarui Node.js, jalankan `npm run build` untuk mengompilasi aset frontend.
* Jalankan kembali `php artisan test` untuk memastikan semua pengujian lolos.
