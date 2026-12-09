# Sistem Pencatatan Keterlambatan Siswa

Aplikasi web berbasis PHP dan MySQL untuk mencatat, mengelola, dan memantau keterlambatan siswa di sekolah. Setiap pengguna masuk lewat login dan hanya bisa membuka halaman sesuai perannya (admin, guru piket, atau guru BK). Guru piket dapat mencatat siswa terlambat dengan **scan barcode** atau **input manual**.

> Proyek Ujian Akhir Semester (UAS) mata kuliah **Administrasi Digital**
> Program Studi S-1 Pendidikan Teknologi Informasi, Universitas Lampung

| | |
|---|---|
| Nama | `[ISI NAMA LENGKAP]` |
| NPM | `[ISI NPM]` |
| Dosen pengampu | `[ISI NAMA DOSEN]` |
| Link demo | `[ISI LINK DEMO PUBLIK]` |

## Latar belakang singkat

Pencatatan keterlambatan siswa yang dilakukan secara manual di buku mudah salah, sulit direkap, dan menyulitkan guru BK menemukan siswa yang sering terlambat. Sistem ini memindahkan proses tersebut ke aplikasi web agar pencatatan lebih cepat, data tersimpan rapi, dan rekap tersedia kapan saja.

## Tujuan

- Mempercepat pencatatan siswa terlambat oleh guru piket.
- Menyimpan data siswa dan keterlambatan dalam satu database yang terpusat.
- Membantu guru BK mengetahui siswa dengan 3 keterlambatan atau lebih untuk dibina.

## Pengguna dan hak akses

| Peran | Yang bisa dilakukan |
|---|---|
| **Admin** | Melihat ringkasan data, mengelola data siswa (tambah, ubah, hapus), mencetak kartu barcode siswa, mengelola semua catatan keterlambatan |
| **Guru Piket** | Mencatat siswa terlambat (scan barcode atau manual), mengubah dan menghapus catatan miliknya sendiri |
| **Guru BK** | Melihat daftar siswa dengan 3 keterlambatan atau lebih |

Akses halaman dibatasi per peran. Pengguna yang tidak berhak akan ditolak.

## Fitur

- **Login dan logout** dengan password yang disimpan terenkripsi (`password_hash`).
- **Dashboard per peran** dengan navigasi menyesuaikan hak akses.
- **CRUD data siswa** (admin): tambah, tampil, cari, ubah, dan hapus.
- **Pencatatan keterlambatan** (guru piket) dengan dua cara:
  - **Scan barcode**: arahkan kamera atau alat scanner ke barcode siswa, lalu isi alasan.
  - **Input manual**: ketik NISN dan nama siswa, lalu isi alasan.
- **Kelola catatan keterlambatan**: ubah dan hapus catatan (guru piket hanya miliknya sendiri, admin semuanya).
- **Kartu barcode siswa** (admin): QR code berisi `NISN|Nama` yang bisa dicetak.
- **Rekap siswa rawan** (guru BK): siswa dengan 3 keterlambatan atau lebih.
- **Validasi input** di browser dan di server, pesan sukses/gagal setelah tiap aksi.
- **Tampilan responsif** dengan Bootstrap.

## Teknologi

- PHP 8 (PDO)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Bootstrap 5.3.3

### Pustaka dan sumber yang digunakan

| Pustaka | Versi | Kegunaan | Sumber |
|---|---|---|---|
| Bootstrap | 5.3.3 | Tampilan dan tata letak responsif | https://getbootstrap.com |
| html5-qrcode | 2.3.8 | Membaca barcode/QR lewat kamera | https://github.com/mebjas/html5-qrcode |
| qrcodejs | 1.0.0 | Membuat QR code kartu siswa | https://github.com/davidshimjs/qrcodejs |

Semua pustaka dimuat lewat CDN, jadi perangkat perlu terhubung ke internet.

## Struktur file

```
├── database/                  # file SQL database
├── auth.php                   # session, pengecekan peran, CSRF, pesan notifikasi
├── config.php                 # koneksi database
├── index.php                  # pengarah ke halaman sesuai peran
├── login.php / logout.php
├── header.php / footer.php    # kerangka halaman (navbar Bootstrap)
├── style.css                  # gaya tambahan
├── dashboard_admin.php
├── dashboard_piket.php        # scan barcode dan input manual
├── dashboard_bk.php
├── siswa.php / siswa_form.php # data siswa (admin)
├── kartu_siswa.php            # kartu barcode siswa (admin)
├── keterlambatan.php          # daftar dan hapus catatan
└── keterlambatan_edit.php     # ubah catatan
```

## Struktur database

Database `keterlabatan_siswa` (sesuai yang tertulis di `config.php`) memiliki tabel:

| Tabel | Isi |
|---|---|
| `siswa` | Data siswa (NISN, nama, kelas) |
| `guru_piket` | Data guru piket |
| `guru_bk` | Data guru BK |
| `orang_tua` | Data orang tua siswa |
| `keterlambatan` | Catatan keterlambatan (NISN, guru piket, tanggal, jam, alasan) |
| `users` | Akun login (username, password hash, nama, peran) |

## Cara menjalankan di komputer sendiri (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org), lalu nyalakan **Apache** dan **MySQL**.
2. Unduh repositori ini, lalu salin foldernya ke `C:\xampp\htdocs\login-keterlambatan`.
3. Buka `http://localhost/phpmyadmin`, buat database `keterlabatan_siswa`, lalu **Import** file `.sql` dari folder `database/`.
4. Jika tabel `users` belum ada, import juga file SQL untuk tabel `users`, lalu buat akun (lihat bagian di bawah).
5. Cek `config.php` dan sesuaikan kalau pengaturan MySQL-mu berbeda (bawaan XAMPP: user `root`, tanpa password).
6. Buka `http://localhost/login-keterlambatan/` lalu masuk.

### Membuat akun login

Password disimpan dalam bentuk hash, jadi buat hash dulu. Di Command Prompt:

```
C:\xampp\php\php.exe -r "echo password_hash('PASSWORD_PILIHANMU', PASSWORD_DEFAULT);"
```

Lalu jalankan di tab **SQL** phpMyAdmin (ganti `HASH_...` dengan hasil di atas, dan sesuaikan `id_guru` dengan data di tabel `guru_piket`):

```sql
INSERT INTO users (username, password, nama, role, id_guru) VALUES
('admin', 'HASH_ADMIN', 'Administrator', 'admin',      NULL),
('piket', 'HASH_PIKET', 'Guru Piket',    'guru_piket', 1),
('bk',    'HASH_BK',    'Guru BK',       'guru_bk',    NULL);
```

> Akun dan password demo tidak ditulis di repositori ini demi keamanan.

## Cara menggunakan

**Admin**
1. Masuk, lalu buka menu **Data Siswa** untuk menambah, mengubah, atau menghapus siswa.
2. Buka menu **Kartu Barcode** untuk menampilkan atau mencetak QR code tiap siswa.

**Guru Piket**
1. Masuk, lalu pilih tab **Scan barcode** atau **Input manual**.
2. Scan barcode siswa (atau ketik NISN dan nama), isi alasan, lalu klik **Simpan catatan**.
3. Buka **Data Keterlambatan** untuk mengubah atau menghapus catatan.

**Guru BK**
1. Masuk, lalu lihat daftar siswa dengan 3 keterlambatan atau lebih di dashboard.

### Catatan scan barcode

- Isi barcode berformat `NISN|Nama`. Hanya NISN yang dipakai untuk menyimpan data, nama hanya untuk tampilan.
- Kamera hanya bisa dipakai lewat `localhost` atau alamat **HTTPS**.
- Alat scanner barcode USB/Bluetooth juga didukung lewat kolom "alat scanner".

## Tangkapan layar

| Halaman | Gambar |
|---|---|
| Login | ![Login](screenshots/login.png) |
| Dashboard admin | ![Dashboard admin](screenshots/dashboard-admin.png) |
| Data siswa | ![Data siswa](screenshots/data-siswa.png) |
| Form tambah/edit siswa | ![Form siswa](screenshots/form-siswa.png) |
| Kartu barcode | ![Kartu barcode](screenshots/kartu-barcode.png) |
| Guru piket: scan barcode | ![Scan barcode](screenshots/piket-scan.png) |
| Guru piket: input manual | ![Input manual](screenshots/piket-manual.png) |
| Data keterlambatan | ![Data keterlambatan](screenshots/data-keterlambatan.png) |
| Dashboard guru BK | ![Dashboard BK](screenshots/dashboard-bk.png) |

## Keamanan

- Password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- Semua query memakai prepared statement (PDO) untuk mencegah SQL injection.
- Setiap halaman dilindungi pengecekan peran lewat `wajib_login()`.
- Form insert, ubah, dan hapus dilindungi token CSRF.
- Output dibersihkan dengan `htmlspecialchars()` untuk mencegah XSS.
- Tidak ada password atau kredensial rahasia di repositori ini. Saat dipasang di hosting, ubah `config.php` langsung di server.
