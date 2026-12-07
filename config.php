<?php
// Koneksi database (XAMPP default: user root, tanpa password)
$host = '127.0.0.1';
$db   = 'keterlabatan_siswa';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal. Cek config.php dan pastikan MySQL sudah menyala.');
}
