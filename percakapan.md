# Catatan Percakapan - Pengembangan SIM Lab Riset Informatika

**Tanggal/Waktu:** 9 Juni 2026, 13:33 WIB

---

## 1. Pesan Pengguna
> **User:** Saya ingin membuat Sistem Informasi Manajemen Lab. Riset Prodi Informatika. Tampilan Landing Page nya seperti pada file Projek ini yang menggunakan Vue.js. Jelaskan yang anda ketahui tentang projek ini.

## 2. Tanggapan Asisten

> **Antigravity:**
>
> ### Ringkasan Proyek
>
> Proyek ini adalah **SIM Lab Riset Informatika Universitas Siliwangi** — sebuah **SPA (Single Page Application)** dengan arsitektur:
>
> - **Backend**: Laravel 11 + MySQL + Sanctum + Socialite (Google SSO)
> - **Frontend**: Vue.js 3 + Vue Router 4 + Vite 5
> - **Styling**: Vanilla CSS custom (770 baris) dengan palet warna navy/kuning/abu-abu
>
> ---
>
> ### 1. Arsitektur & Stack Teknologi
>
> | Komponen | Teknologi | Versi |
> |---|---|---|
> | **Backend Framework** | Laravel | ^11.9 |
> | **Frontend Framework** | Vue.js | ^3.5.8 |
> | **Routing (Frontend)** | Vue Router | ^4.4.5 |
> | **Build Tool** | Vite | ^5.0 |
> | **HTTP Client** | Axios | ^1.7.4 |
> | **API Auth** | Laravel Sanctum | ^4.0 |
> | **SSO Auth** | Laravel Socialite | ^5.16 (Google OAuth) |
> | **Database** | MySQL | - |
> | **PHP** | PHP | ^8.2 |
> | **Font** | Source Sans Pro + Poppins | Google Fonts |
>
> ---
>
> ### 2. Entry Points
>
> | File | Fungsi |
> |---|---|
> | `resources/views/welcome.blade.php` | Template Blade utama, me-mount Vue app di `<div id="app">` |
> | `resources/js/app.js` | Entry point JavaScript, inisialisasi Vue + Router |
> | `resources/js/components/app.vue` | Root component, berisi HeaderComponent + `<router-view>` |
> | `vite.config.js` | Konfigurasi Vite dengan plugin Laravel & Vue |
>
> ---
>
> ### 3. Landing Page — Struktur Komponen
>
> Landing Page (`home-page.vue`) terdiri dari 5 bagian utama:
>
> 1. **Header / Navbar** — `header-component.vue`
>    - Sticky di atas halaman
>    - Logo Unsil + teks "LAB RISET"
>    - Menu navigasi: Beranda (`/`), Profil (`/kepalalab`), Jadwal Lab (`/jadwallab`), Login (`/login`)
>    - Active state dengan underline kuning (`--bs-yellow: #ffb057`)
>
> 2. **Jumbotron / Hero** — `jumbotron-default.vue`
>    - Full-width banner (80vh) dengan background image (`bg-pic.jpg`)
>    - Judul besar: "Sistem Informasi Lab Riset Informatika"
>    - Teks deskripsi placeholder (lorem ipsum)
>
> 3. **Seksi Roadmap** — inline di `home-page.vue`
>    - Layout 2 kolom (flex-h): teks kiri + gambar placeholder kanan
>    - Tombol "Lihat" → mengarah ke `/roadmaplab`
>    - Gambar roadmap masih kosong (`<img src="" />`)
>
> 4. **Seksi Lokasi** — inline di `home-page.vue`
>    - Background abu-abu (`bg-grey`)
>    - Embed Google Maps iframe → Laboratorium Informatika Unsil, Tasikmalaya
>    - Ukuran peta: 1310×500px
>
> 5. **Partner** — `partner.vue`
>    - Menampilkan 5 logo mitra: Microsoft, Oracle, Mikrotik, Pearson Vue, Red Hat
>    - Layout flex horizontal (`flex-h evenly`)
>
> 6. **Footer** — `footer-component.vue`
>    - Background navy (`--bs-navy: #183861`)
>    - 3 kolom: Tentang Lab (alamat Unsil), Kerja Sama (daftar mitra), Kontak Kami (telepon & email)
>    - Copyright bar di bawah
>
> ---
>
> ### 4. Seluruh Halaman (Vue Router)
>
> Semua route didefinisikan di `router/index.js` menggunakan lazy loading (`import()`):
>
> | Route | Komponen | Deskripsi |
> |---|---|---|
> | `/` | `home-page.vue` | Landing Page utama |
> | `/login` | `login-page.vue` | Login (email/password + Google SSO) |
> | `/kepalalab` | `kepala-lab.vue` | Profil Kepala Lab |
> | `/visimisi` | `visi-misi.vue` | Visi & Misi |
> | `/listdosen` | `list-dosen.vue` | Daftar Dosen |
> | `/detaildosen` | `detail-dosen.vue` | Detail Profil Dosen |
> | `/roadmaplab` | `roadmap-lab.vue` | Roadmap Lab Riset |
> | `/roadmapdosen` | `roadmap-dosen.vue` | Roadmap Dosen |
> | `/jadwallab` | `jadwal-lab.vue` | Jadwal Lab |
> | `/credential` | `credential-info.vue` | Informasi Credential |
> | `/publikasi` | `penelitian-publikasi.vue` | Penelitian & Publikasi |
> | `/buku` | `buku-info.vue` | Informasi Buku |
>
> ---
>
> ### 5. Sistem Autentikasi
>
> **a. Login Standard (Email/Password)**
> - Endpoint API: `POST /api/auth/login` → `AuthController.php`
> - Menggunakan Laravel Sanctum untuk token-based authentication
> - Mengembalikan `plainTextToken` setelah login berhasil
>
> **b. SSO Google OAuth (UNSIL Mail)**
> - Menggunakan Laravel Socialite → `GoogleController.php`
> - Redirect ke Google → Callback handler → `updateOrCreate` user
> - Konfigurasi OAuth tersimpan di `.env`
>
> ---
>
> ### 6. Skema Database (24 Migrasi)
>
> Database menggunakan MySQL dengan nama `labtest`.
>
> | Kategori | Tabel |
> |---|---|
> | **Pengguna & Hak Akses** | `users`, `roles`, `user_role`, `permissions`, `role_has_permissions` |
> | **Data Akademik** | `dosen`, `mahasiswa`, `portofolio` |
> | **Laboratorium** | `ruangan_lab`, `perangkat`, `status_perangkat`, `status_ruangan_lab` |
> | **Operasional Lab** | `peminjaman_lab`, `peminjaman_perangkat`, `perpanjangan`, `jadwal`, `presensi` |
> | **Sertifikasi** | `sertifikasi`, `pendaftar_sertifikasi` |
> | **Admin/Supervisor** | `admin`, `supervisor` |
> | **Sistem Laravel** | `cache`, `jobs`, `personal_access_tokens` |
>
> ---
>
> ### 7. Design System (CSS)
>
> **Color Palette:**
> | Variabel | Warna | Penggunaan |
> |---|---|---|
> | `--bs-black` | `#141e27` | Teks utama |
> | `--bs-navy` | `#183861` | Aksen utama, navbar, footer, tombol |
> | `--bs-yellow` | `#ffb057` | Aksen sekunder, border aktif, hover |
> | `--bs-grey1` | `#fafafa` | Background seksi alternatif |
> | `--bs-grey2` | `#ededed` | Border, input, separator |
> | `--bs-grey3` | `#f1f1f1` | Background alternatif |
>
> **Tipografi:** Source Sans Pro (body) + Poppins (heading)
>
> ---
>
> ### 8. Issue yang Ditemukan
>
> 1. **Router duplikat**: Route didefinisikan 2x di `index.js` — variabel `routes` (L5-83) tidak digunakan, definisi ulang langsung di `createRouter()` (L87-181)
> 2. **Typo di GoogleController**: `updatedOrCreate` → seharusnya `updateOrCreate`
> 3. **Konten placeholder**: Banyak teks masih lorem ipsum
> 4. **Gambar kosong**: Roadmap image `<img src="" />` belum diisi
> 5. **Tidak ada responsive design**: CSS tidak memiliki `@media` queries untuk mobile
> 6. **Model belum lengkap**: Hanya ada model `User` dan `Role`, belum ada model lain sesuai migrasi
> 7. **Hardcoded URL**: Login SSO menggunakan `http://localhost:8000/auth/google`
>
> ### Status Pengembangan
> Proyek ini masih dalam tahap **pengembangan awal**. Frontend (Landing Page + beberapa halaman profil) sudah memiliki kerangka dasar, namun backend (controller, model, relasi) belum lengkap untuk mendukung semua fitur SIM yang direncanakan dalam skema database.

---

## 3. Pesan Pengguna
> **User:** simpan chat ini

## 4. Tanggapan Asisten
> **Antigravity:** Percakapan telah disimpan ke file `percakapan.md` di direktori proyek.
