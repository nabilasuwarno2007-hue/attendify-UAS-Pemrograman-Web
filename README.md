
# ATTENDIFY
### Student Academic Portal

Attendify merupakan aplikasi akademik berbasis web yang dirancang untuk membantu pengelolaan aktivitas perkuliahan mahasiswa, khususnya dalam pengelolaan jadwal kuliah dan kehadiran mahasiswa.

Aplikasi ini dikembangkan sebagai project Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web dengan menerapkan konsep Object Oriented Programming (OOP), Modular Programming, dan Routing Application.

---

## 1. Deskripsi Aplikasi

Attendify memiliki dua jenis pengguna, yaitu Administrator dan Mahasiswa. Setiap pengguna memiliki hak akses dan fitur yang berbeda sesuai dengan perannya.

Administrator dapat mengelola data akademik, sedangkan mahasiswa dapat melihat informasi perkuliahan dan melakukan absensi secara mandiri.

## 2. Fitur Aplikasi

### A. Administrator
- Login dan logout administrator.
- Dashboard administrator.
- Mengelola data mahasiswa.
- Mengelola data kelas.
- Mengelola data mata kuliah.
- Mengelola jadwal kuliah.
- Melihat dan mengelola data absensi.
- Fitur pencarian dan filter data.
- Pagination pada halaman pengelolaan data.

### B. Mahasiswa
- Login dan logout mahasiswa.
- Dashboard mahasiswa.
- Melihat jadwal kuliah.
- Melihat informasi ruang kelas.
- Melakukan absensi perkuliahan.
- Melihat riwayat absensi.
- Melihat ringkasan kehadiran.
- Melihat profil mahasiswa.

## 3. Teknologi yang Digunakan

- PHP
- MySQL / MariaDB
- HTML5
- CSS
- JavaScript
- Apache Web Server
- XAMPP
- Visual Studio Code
- Google OAuth 2.0 
- InfinityFree 
- Composer 


## 4. Instalasi dan Menjalankan Aplikasi

1. Install XAMPP pada komputer.
2. Aktifkan Apache dan MySQL.
3. Salin folder Attendify ke direktori:

   `C:\xampp\htdocs\attendify`

4. Buat database MySQL dengan nama:

   `attendify`

5. Import file database project ke database tersebut.
6. Sesuaikan konfigurasi database pada folder `app/config/`.
7. Buka browser dan akses aplikasi:
   - Lokal: `http://localhost/attendify/login`
   - Hosting: `[https://myattendify.great-site.net/attendify/]`
## 5. Sistem Login

Attendify memiliki dua role pengguna:

| Role | Hak Akses |
|---|---|
| Administrator | Mengelola data akademik dan absensi |
| Mahasiswa | Melihat jadwal, ruang kelas, profil, dan melakukan absensi |

Akun pengujian:

- Username Admin: [admin]
- Password Admin: [Admin123!]
- Username Mahasiswa: [mahasiswa]
- Password Mahasiswa: [Student 123!]

**Catatan:** Ganti informasi akun di atas dengan akun demo yang memang disiapkan untuk pengujian. Jangan cantumkan password pribadi.

## 6. Konsep Pemrograman

Pengembangan Attendify menerapkan:

- **Object Oriented Programming (OOP):** Menggunakan class dan object untuk mengatur komponen aplikasi.
- **Modular Programming:** Memisahkan kode ke dalam controller, model, view, dan konfigurasi.
- **Routing Application:** Menggunakan routing untuk mengatur navigasi halaman melalui file `routes/web.php` dan `.htaccess`.
- **Database Management:** Menggunakan MySQL/MariaDB untuk menyimpan dan mengelola data aplikasi.

## 7. Laporan Dokumentasi Project

Link Drive : https://drive.google.com/file/d/1kIbJaAM0m0iIbUkR_BxBeJuOHALFsL3r/view?usp=sharing


