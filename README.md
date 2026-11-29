Nama: Kezia Livina
NRP: 5025251207

# 📝 MY TODO LIST

---
## 📌 Deskripsi Proyek
Website Todo List yang berbasis **PHP** dan **database MySQL** dan telah dikembangkan menggunakan arsitektur RESTful API untuk pengelolaan data secara asinkron tanpa reload page. Website ini memungkinkan user untuk mengatur daftar kegiatan harian (Personal & Shared), menambahkan lampiran foto, menetapkan due date, serta mengatur notifikasi pengingat.
Seluruh operasi CRUD ditangani melalui satu endpoint terpusat (api.php) menggunakan metode HTTP yang sesuai (GET, POST, PUT, PATCH, DELETE), dilengkapi validasi input, kode status HTTP yang tepat untuk respons sukses maupun error, serta autentikasi berbasis API Key

---
## 🖼️ Tampilan Aplikasi
| Mode Gelap (Dark Mode) |
<img width="1440" height="856" alt="Screenshot 2026-11-02 at 5 39 56 PM" src="https://github.com/user-attachments/assets/9f3364eb-0414-4743-b16a-bdb961e4c337" />

| Mode Terang (Light Mode) |
<img width="1440" height="856" alt="Screenshot 2026-11-02 at 5 40 29 PM" src="https://github.com/user-attachments/assets/dfd37f73-1f81-47a1-9e3b-bdbb8bd7a4a2" />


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
├── config.php        # Konfigurasi koneksi database MySQL
├── menu-bar.php      # Sidebar kategori tugas (Personal, Shared)
├── cantik.css        # Modifikasi tampilan web (warna, tema gelap/terang, layout)
├── interaction.js    # Logika JavaScript interaktif dan Service Worker
├── sw.js             # Service Worker untuk menangani pendaftaran & penjadwalan notifikasi
├── data.sql          # Skrip struktur tabel database dan data dummy
├── uploads/          # Folder penyimpanan berkas foto yang di-upload
├── E05.png           # Ikon app untuk PWA
├── manifest.json     # Konfigurasi PWA
└── hateemel.html     # Referensi antarmuka HTML awal

```

---
## ⚙️ Langkah-langkah

1. Siapkan web server (seperti XAMPP) yang mendukung **PHP** dan **MySQL/MariaDB**.
2. Impor `data.sql` melalui **phpMyAdmin** (`http://localhost/phpmyadmin`):
   - Buat database baru dengan nama `todo_db`.
     <img width="1440" height="331" alt="Screenshot 2026-10-19 at 7 43 32 PM" src="https://github.com/user-attachments/assets/1e749bd7-0afd-434e-a2b9-27ac3b3bc95f" />
   - Pilih database `todo_db`, lalu buka tab **Import** dan pilih file **`data.sql`**.
     <img width="1440" height="820" alt="Screenshot 2026-10-19 at 7 44 17 PM" src="https://github.com/user-attachments/assets/185328b0-d0cf-47da-a7e4-d6c0e15a5fe3" />
   - Klik **Go** untuk membuat tabel `todos` beserta data dummy.
3. Sesuaikan koneksi di `config.php` bila perlu:
   - **Host**: `localhost` 
   - **Database Name**: `todo_db`
   - **User**: `root`
4. Jalankan folder ini melalui Apache/XAMPP (misalnya `http://localhost/todolist/index.php`)
5. Uji API langsung (contoh via curl):
   ```
    curl -i -H "X-API-Key: rahasia" "http://localhost/todolist/api.php?type=personal"
   ```
   
---
## 🔌 API

### Autentikasi
Semua request ke API wajib mengirim header:
```
X-API-Key: rahasia
```
### Endpoint
| Metode | Endpoint | Fungsi | Respons Sukses |
| :--- | :--- | :--- | :--- |
| `GET` | `/api.php` | Membaca seluruh daftar tugas (Personal & Shared) | `200 OK` |
| `GET` | `/api.php?type=personal` | Membaca daftar tugas kategori Personal | `200 OK` |
| `GET` | `/api.php?type=shared` | Membaca daftar tugas kategori Shared | `200 OK` |
| `GET` | `/api.php?id={id}` | Membaca detail satu tugas berdasarkan ID | `200 OK` |
| `POST` | `/api.php` | Membuat tugas baru (JSON atau `multipart/form-data` dengan gambar) | `201 Created` |
| `PUT` | `/api.php?id={id}` | Memperbarui seluruh data tugas berdasarkan ID | `200 OK` |
| `PATCH` | `/api.php?id={id}` | Memperbarui sebagian field tugas (contoh: status `is_completed`) | `200 OK` |
| `DELETE` | `/api.php?id={id}` | Menghapus tugas beserta file gambarnya dari server | `200 OK` |

### Kode Respons
| Kode | Arti | Kapan |
| :--- | :--- | :--- |
| `200` | OK | `GET`, `PUT`, `PATCH`, atau `DELETE` berhasil |
| `201` | Created | `POST` berhasil membuat todo baru |
| `204` | No Content | Respons kosong tanpa body (jika diterapkan pada endpoint tertentu) |
| `400` | Bad Request | `id` atau `type` tidak valid, body JSON rusak, data tidak lengkap, atau validasi gagal (`title` kosong, format tanggal/jam/gambar salah) |
| `401` | Unauthorized | API key (`X-API-Key`) salah atau tidak ada |
| `404` | Not Found | Todo dengan `id` tersebut tidak ditemukan |
| `405` | Method Not Allowed | Method HTTP tidak didukung |
| `422` | Unprocessable Entity | Validasi payload/entitas gagal (bila dipisahkan dari `400`) |
| `500` | Internal Server Error | Error di server atau kegagalan query/koneksi database |

### Contoh Error 
```
 {
  "status": "error",
  "message": "Data tidak valid",
  "errors": { "title": "Title wajib diisi" }
}
```
