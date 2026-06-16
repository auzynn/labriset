# Rencana Implementasi: Poin 2 - Setup & Revisi Landing Page

Rencana ini bertujuan untuk merevisi halaman depan (landing page) aplikasi agar bebas dari konten teks placeholder (*Lorem Ipsum*) dan menyematkan aset gambar roadmap penelitian laboratorium yang representatif.

## User Review Required

> [!IMPORTANT]
> **Revisi Konten Tekstual:**
> Kami akan mengganti teks *Lorem Ipsum* pada komponen Jumbotron dan seksi Roadmap dengan penjelasan riil mengenai fungsi SIM Lab Riset Informatika UNSIL dan peta jalan penelitian laboratorium.

> [!TIP]
> **Pembuatan Aset Gambar Roadmap:**
> Di halaman utama (`home-page.vue`), elemen gambar roadmap saat ini kosong (`<img src="" />`). Kami berencana membuat berkas gambar baru bernama `roadmap-lab.png` yang menggambarkan infografis alur riset Informatika (AI, RPL, Jaringan) dengan palet warna navy dan kuning, kemudian menyematkannya ke halaman utama.

---

## Proposed Changes

### Frontend Components

#### [MODIFY] [jumbotron-default.vue](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/resources/js/components/jumbotron-default.vue)
* Mengganti teks penjelasan *Lorem Ipsum* di bawah judul utama dengan deskripsi fungsional platform SIM Lab Riset.

#### [MODIFY] [home-page.vue](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/resources/js/views/home-page.vue)
* Mengganti teks paragraf *Lorem Ipsum* pada seksi Roadmap dengan deskripsi peta jalan riset program studi Informatika.
* Mengubah tag gambar `<img src="" />` menjadi `<img src="/resources/css/assets/roadmap-lab.png" alt="Roadmap Lab Riset" />` (atau menggunakan import jalur aset Vite yang sesuai).

### New Assets

#### [NEW] [roadmap-lab.png](file:///d:/Kuliah/Kerja%20Praktek/Lab.%20Riset/Test%20SIM/labtest%20-%20Update%201/resources/css/assets/roadmap-lab.png)
* Aset gambar diagram infografis roadmap riset informatika yang dihasilkan AI.

---

## Verification Plan

### Manual Verification
* Menjalankan server lokal Vite (`npm run dev`) dan memverifikasi bahwa:
  1. Jumbotron menampilkan deskripsi SIM Lab Riset secara penuh.
  2. Seksi Roadmap menampilkan teks deskripsi riset bahasa Indonesia dan menampilkan gambar diagram alir riset dengan benar.
