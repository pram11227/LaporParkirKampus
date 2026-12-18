# LaporParkirKampus - Sistem Informasi Pengaduan Parkir Sembarangan di Lingkungan Kampus

Pengambilan studi kasus ini didasari oleh banyaknya kendaraan yang parkir sembarangan di lingkungan kampus, sehingga mengganggu akses jalan, menghalangi kendaraan lain, dan mengurangi kenyamanan civitas akademika. Selama ini belum ada wadah yang jelas untuk melaporkan kejadian tersebut, dan tindak lanjutnya pun sulit dipantau.\
Mulai dari yang bingung harus melapor ke siapa, laporan yang tidak jelas lokasi dan waktunya, sampai tidak adanya kepastian apakah kendaraan yang parkir sembarangan sudah dipindahkan atau belum.
Oleh karena itu saya membuat web berbasis PHP untuk mengelola pengaduan parkir sembarangan di lingkungan kampus. Proyek ini hadir untuk mengatasi kendala tersebut, khususnya terkait:

- Kemudahan mahasiswa melapor parkir sembarangan lengkap dengan foto, lokasi, dan waktu kejadian.
- Kejelasan status tindak lanjut setiap laporan (Proses atau Sudah Dipindahkan).
- Pengelolaan data pengaduan oleh petugas dan admin agar penanganan lebih tertata.

## Struktur pada web ini

- config.php - untuk menghubungkan ke database (class Database berbasis PDO: show, get, getWhere, countWhere, insert, save, del, sql)
- index.php - Login page
- logout.php - Menghapus sesi dan mengembalikan user ke halaman login
- mahasiswa/ - Folder untuk role mahasiswa yang memiliki isi (index.php, route.php, beranda.php, pengaduan.php, lapor_parkir.php, ubahpw.php)
- petugas/ - Folder untuk role petugas yang memiliki isi (index.php, route.php, beranda.php, pengaduan.php, status.php)
- admin/ - Folder untuk role admin yang memiliki isi (index.php, route.php, beranda.php, pengaduan.php, status.php, del-pengaduan.php)
- database/ - Menyimpan file SQL database (pengaduan_parkir.sql)
- assets/ - Menyimpan aset pada web (css/, js/, libs/, img/, images/, img2/)
  - css/ - Stylesheet (AdminLTE, main.css, dsbrd.css, pengaduan.css)
  - js/ - Script (AdminLTE, auth.js, dashboard.js)
  - libs/ - Library lokal (Bootstrap, Bootstrap Icons, ApexCharts, Flatpickr)
  - img2/ - Tempat penyimpanan foto bukti pengaduan yang diunggah mahasiswa

Setiap folder role memakai route.php sebagai router sederhana berbasis parameter ?page=, dan index.php di dalamnya akan menolak akses (redirect ke halaman login) jika sesi role belum ada.

## Fitur pada web ini antara lain

- Login
- Role : mahasiswa, petugas, admin
- Pengaduan (tambah laporan dengan foto, lihat data pengaduan, ubah status, hapus), dan ganti sandi

## Cara menjalankan WEB LaporParkirKampus

1. Pindahkan folder proyek parkir/ ke htdocs (XAMPP) atau www (Laragon/WAMP)
2. Jalankan Apache dan MySQL/MariaDB, lalu buka phpMyAdmin
3. Buat database baru dengan nama pengaduan_parkir, kemudian import file database/pengaduan_parkir.sql
4. Sesuaikan koneksi di config.php bila perlu (default: host localhost, user root, port 3306, database pengaduan_parkir)
5. Pastikan folder assets/img2/ dapat ditulis oleh server agar unggah foto pengaduan berjalan
6. Akses http://localhost/parkir/
7. Login dengan akun mahasiswa menggunakan NIM sebagai username\
   misal :\
   254110601093 (mahasiswa)\
   254110601125 (mahasiswa)\
   Akun petugas dan admin menggunakan username ptg dan admin
8. Sandi default sama dengan NIM masing-masing (dapat diganti di menu Ubah Password)
9. Akan di arahkan sesuai Role\
   mahasiswa dapat melihat data pengaduan, menambah laporan parkir sembarangan (foto, lokasi, waktu kejadian, keterangan), dan mengganti sandi,\
   petugas dapat melihat seluruh pengaduan dan mengubah status tindak lanjut (Proses / Sudah Dipindahkan),\
   admin dapat melihat seluruh pengaduan, dan dapat menghapus pengaduan beserta foto buktinya

## Struktur Database

1. Nama database = pengaduan_parkir
2. Daftar tabel/\
   users = id (int 11) PK AUTO_INCREMENT, user (VARCHAR 50), pass (VARCHAR 255), role (enum: 'admin', 'petugas', 'mahasiswa')\
   pengaduan = id (int 11) PK AUTO_INCREMENT, gambar (VARCHAR 255), lokasi (VARCHAR 255), waktu_kejadian (datetime), keterangan (text), status (VARCHAR 30, default 'Proses'), waktu_laporan (timestamp, default current_timestamp)
