Nama: Kezia Livina
NRP: 5025251207

# 📝 MY TODO LIST

---
## 📌 Deskripsi Proyek
Website Todo List yang berbasis **PHP** dan **database MySQL** yang telah di-deploy dengan **HTTPS** dan pengelolaan kredensial aman melalui *environment variables* (`.env`).

---
## 🖼️ Tampilan Aplikasi
| Mode Gelap (Dark Mode) |
<img width="1440" height="900" alt="Screenshot 2026-12-02 at 1 16 09 AM" src="https://github.com/user-attachments/assets/1a2b30e4-43e2-4d72-87fc-d76417a7f947" />

| Mode Terang (Light Mode) |
<img width="1440" height="900" alt="Screenshot 2026-12-02 at 1 15 34 AM" src="https://github.com/user-attachments/assets/95d99e12-4bda-4016-b184-33cbcab7d78c" />


---
## ✨ Fitur Utama
- **MENU CATEGORY** : Memilih kategori tugas antara **Personal** atau **Shared** melalui sidebar menu.
- **ADD NEW** : Menambahkan daftar tugas baru yang disertai dengan judul, deskripsi, due date, gambar/foto, serta notifikasi waktu
- **EDIT** : Mengubah judul, deskripsi, due date, waktu notifikasi, serta mengganti/menambahkan foto pada daftar tugas yang sudah tersimpan sebelumnya
- **API Key Authentication**: Proteksi seluruh endpoint menggunakan header `X-API-Key`.
- **DELETE** : Menghapus daftar tugas yang sudah tidak diperlukan lagi 
- **COMPLETE/ INCOMPLETE** : Menandai tugas yang sudah selesai atau mengembalikannya ke status belum selesai
- **UPLOAD IMAGE** : Insert gambar yang disimpan di foler `uploads/` dan disimpan di database MySQL 
- **SCHEDULED NOTIFICATIONS** : Pengiriman notifikasi pengingat secara otomatis melalui (`sw.js`)
- **MODE** : Fitur untuk memilih mode mana yang ingin digunakan (dark mode/ light mode)
- **TODO DETAIL** : Melihat detail suatu TODO yang ingin kita tinjau
- **DATABASE INTEGRATION (MySQL)** : Seluruh data tugas disimpan secara permanen di database MySQL melalui koneksi PHP (`config.php`), sehingga data tersimpan aman dan tidak hilang saat halaman di-refresh.
- **PROGRESSIVE WEB APP (PWA)** : 
  - **Web App Manifest (`manifest.json`)**: Mengonfigurasi identitas aplikasi, ikon, tema, dan mode *standalone*.
  - **Service Worker (`sw.js`)**: Mengatur caching aset dan penanganan background task.
  - **Custom Install Button**: Tombol untuk menginstall aplikasi ke desktop maupun mobile.

---
## 📁 Struktur File

```
todolist/
├── index.php         # Halaman utama aplikasi, CRUD, dan tampilan
├── API.php           # REST API (backend CRUD)
├── api-app.js        # memanggil API.php dan menampilkan data
├── config.php        # Loader konfigurasi .env dan koneksi database MySQL
├── menu-bar.php      # Sidebar kategori tugas (Personal, Shared)
├── cantik.css        # Modifikasi tampilan web (warna, tema gelap/terang, layout)
├── interaction.js    # Logika JavaScript interaktif dan Service Worker
├── sw.js             # Service Worker untuk menangani pendaftaran & penjadwalan notifikasi
├── data.sql          # Skrip struktur tabel database dan data dummy
├── uploads/          # Folder penyimpanan berkas foto yang di-upload
├── E05.png           # Ikon app untuk PWA
├── manifest.json     # Konfigurasi PWA
├── .env.example      # Contoh template environment variables (aman di-commit)
├── .gitignore        # Daftar file yang diabaikan Git (termasuk .env)
└── hateemel.html     # Referensi antarmuka HTML awal

```

---
## 🌐 Live URL
- **URL Status:** Live
- **Public Link:** https://todo-kezia.infinityfreeapp.com

---
## 📡 Hosting Type
- **Platform:** InfinityFree (Shared Cloud Web Hosting)
- **Web Server:** Apache (PHP)
- **Database Server:** MySQL Server (`sql201.infinityfree.com`)
- **SSL/TLS:** Free SSL Certificate (HTTPS)

---
## ⚙️ Langkah-langkah

1. Membuat file `.env.example` untuk di-push kemudian mendaftarkan `.env` ke dalam file `.gitignore`
2. Pembuatan & Import Database 
- Meng-export struktur tabel dan data dari database MySQL lokal (`todo_db`) ke dalam file `data.sql`.
- Membuat database MySQL baru pada dashboard InfinityFree (`if0_43585888_todo_db`).
- Meng-import skema dan data dari `data.sql` ke database server melalui **phpMyAdmin** .
3. Deploy Source Code & Konfigurasi Server
- Mengunggah seluruh file aplikasi (`index.php`, `API.php`, `config.php`, aset frontend, PWA Service Worker, dan folder `uploads/`) ke direktori web root server (`/htdocs`) melalui **File Manager**.
- Membuat dan mengonfigurasi file `.env` secara langsung di `/htdocs/.env` menggunakan kredensial MySQL produksi InfinityFree.
- Mengaktifkan sertifikat SSL untuk domain `todo-kezia.infinityfreeapp.com` agar aplikasi dapat diakses secara aman melalui protokol **HTTPS**.

---
## 🛠️ Menjalankan Proyek Secara Lokal (XAMPP)
1. Clone repository ini ke dalam folder `htdocs` XAMPP.
2. Salin `.env.example` menjadi `.env` dan sesuaikan dengan konfigurasi lokal (`DB_HOST=localhost`, `DB_USER=root`, `DB_PASS=`, `DB_NAME=todo_db`).
3. Import `data.sql` ke database `todo_db` melalui `http://localhost/phpmyadmin`.
4. Buka `http://localhost/todolist/index.php` di browser.
   
---
