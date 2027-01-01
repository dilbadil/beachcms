# Project Brief: beachCMS

## Nama Proyek (Draft)

**BeachCMS** (Laravel Dynamic Entity & Themeable CMS)

## Latar Belakang & Tujuan

Membangun sistem manajemen konten (CMS) berbasis **Laravel** yang ringan, modular, dan mudah dikustomisasi untuk berbagai kebutuhan website (profil perusahaan, portal berita, hingga website kampus/instansi). Berbeda dengan CMS konvensional yang kaku hanya pada `Posts` dan `Pages`, CMS ini memungkinkan Admin membuat **Modul/Entitas dinamis** (misalnya: *Article*, *Teacher/Dosen*, *Event*, *Program Studi*) lengkap dengan *Custom Fields* dan pengaturan URL *frontend* sendiri.

## Target Pengguna

1. **Admin (Super Admin):** Mengelola struktur sistem, modul/entitas, custom fields, tema, menu, pengaturan situs, SEO, serta manajemen pengguna.

2. **Editor:** Mengelola konten harian (membuat/mengedit konten pada modul yang tersedia, mengelola halaman statis, kategori, tag, dan media).

## Ruang Lingkup Utama (Key Highlights)

* **Dynamic Content Engine:** Mengganti konsep tabel `posts` menjadi entitas generik (`entries` / `contents`) yang terikat pada tabel `modules`.

* **Custom Fields Builder:** Tambah field dinamis (text, textarea, image, select, dll.) per modul tanpa perlu migrasi database manual.

* **WordPress-like Media Manager:** Pengelolaan aset terpusat dengan upload, preview, metadata, dan pemilihan gambar langsung ke editor/form.

* **Multi-Theme System:** Folder `themes/` terpisah agar tampilan *frontend* bisa diganti atau ditambah tema baru dengan mudah.

* **Flexible Routing & SEO:** Pengaturan *slug* URL frontend per modul (`/articles`, `/teachers`, `/tags`), pengaturan menu Header/Footer, dan konfigurasi SEO global maupun per konten.

* **Free Rich Text Editor:** Menggunakan editor *open-source* gratis tanpa batasan lisensi komersial (rekomendasi: **Tiptap**, **Quill**, atau **Editor.js**).