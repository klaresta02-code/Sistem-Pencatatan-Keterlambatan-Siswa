# Sistem Keterlambatan Siswa - Login Berdasarkan Role

Aplikasi web PHP (bukan HTML statis) dengan login dan 3 role:

| Role | Username | Password | Halaman |
|------|----------|----------|---------|
| Admin | admin | admin123 | dashboard_admin.php |
| Guru Piket | piket | piket123 | dashboard_piket.php |
| Guru BK | bk | bk123 | dashboard_bk.php |

## Cara menjalankan
1. Install XAMPP, nyalakan Apache dan MySQL.
2. Salin folder ini ke `C:\xampp\htdocs\login-keterlambatan`.
3. Di phpMyAdmin, buat database `keterlambatan_siswa`, lalu import `database/keterlabatan_siswa.sql`.
4. Buka `http://localhost/login-keterlambatan/setup.php` sekali untuk membuat tabel `users` dan akun contoh. Setelah itu hapus `setup.php`.
5. Buka `http://localhost/login-keterlambatan/` dan masuk.

## Keamanan yang dipakai
- Password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- Query memakai prepared statement (PDO).
- Setiap halaman dicek rolenya lewat `wajib_login()` di `auth.php`.
- Output dibersihkan dengan `htmlspecialchars()`.
