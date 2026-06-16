# Upgrade Laravel ke Versi 13 dan Pembaruan Dependensi

Dokumen ini menjelaskan langkah-langkah untuk memperbarui framework Laravel dari versi saat ini (v11.x) ke Laravel 13, serta memperbarui seluruh dependensi terkait agar kompatibel.

## User Review Required

> [!IMPORTANT]
> **Persyaratan Versi PHP dan Node.js:**
> 1. **PHP:** Laravel 13 mewajibkan versi **PHP 8.3 ke atas**. Lingkungan lokal Anda saat ini menggunakan **PHP 8.3.11**, yang sudah memenuhi syarat. Harap pastikan server production Anda juga sudah mendukung minimal PHP 8.3.
> 2. **Node.js (Vite 8):** Dependensi frontend Anda menggunakan Vite v8, yang memerlukan Node.js versi **20.19+** atau **22.12+**. Versi Node.js lokal Anda saat ini adalah **20.11.0**, sehingga proses build (`npm run build`) saat ini gagal dengan error `SyntaxError: The requested module 'node:util' does not provide an export named 'styleText'`. Anda perlu memperbarui Node.js di komputer lokal Anda ke versi terbaru (disarankan LTS Node 22) untuk dapat melakukan build frontend dan menjalankan pengujian (test suite) dengan sukses.

> [!WARNING]
> **Perubahan Signifikan pada Laravel 13:**
> * **Request Forgery Protection (CSRF):** Middleware `VerifyCsrfToken` telah diubah namanya menjadi `PreventRequestForgery` dan menyertakan validasi header `Sec-Fetch-Site`. Meskipun alias lama masih dipertahankan secara deprecated, disarankan untuk memperbarui referensi jika ada penyesuaian khusus.
> * **Database Upsert:** Perilaku metode `upsert` pada database MySQL/MariaDB sekarang secara ketat memvalidasi parameter `uniqueBy` agar tidak kosong. (Proyek ini saat ini tidak mendeteksi adanya penggunaan metode `upsert`).
> * **Serializable Classes:** Sistem cache Laravel 13 mewajibkan konfigurasi daftar kelas yang diizinkan (`serializable_classes`) untuk mencegah celah keamanan objek cache sembarangan.

---

## Proposed Changes

### Composer & Dependencies

#### [MODIFY] [composer.json](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/composer.json)
Memperbarui versi batasan (version constraints) beberapa library utama untuk mendukung Laravel 13 dan PHPUnit 12:

* Mengubah `"php": "^8.2"` menjadi `"php": "^8.3"`
* Mengubah `"laravel/framework": "^11.9"` menjadi `"laravel/framework": "^13.0"`
* Mengubah `"laravel/tinker": "^2.9"` menjadi `"laravel/tinker": "^3.0"`
* Mengubah `"phpunit/phpunit": "^11.0.1"` menjadi `"phpunit/phpunit": "^12.0"`

Langkah-langkah eksekusi pembaruan dependensi:
1. Cadangkan (backup) file `composer.json` dan `composer.lock`.
2. Lakukan perubahan pada `composer.json`.
3. Jalankan perintah composer untuk memperbarui:
   ```powershell
   composer update --with-all-dependencies
   ```

---

## Verification Plan

### Automated Tests
* Menjalankan test suite Laravel untuk memastikan aplikasi berjalan dengan baik:
  ```powershell
  php artisan test
  ```
  *(Catatan: Pengujian ini memerlukan build Vite berhasil terlebih dahulu, yang mensyaratkan pembaruan Node.js lokal ke versi 20.19+ atau 22.12+)*

### Manual Verification
* Verifikasi versi Laravel yang terinstal:
  ```powershell
  php artisan --version
  ```
* Membersihkan cache konfigurasi setelah update selesai:
  ```powershell
  php artisan config:clear
  php artisan cache:clear
  php artisan route:clear
  php artisan view:clear
  ```
