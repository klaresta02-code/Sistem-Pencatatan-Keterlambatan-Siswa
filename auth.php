<?php
session_start();

const HALAMAN_ROLE = [
    'admin'      => 'dashboard_admin.php',
    'guru_piket' => 'dashboard_piket.php',
    'guru_bk'    => 'dashboard_bk.php',
];

// Dipanggil di atas tiap halaman terlindungi: hanya role yang diizinkan boleh masuk
function wajib_login(array $role_boleh): void {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if (!in_array($_SESSION['user']['role'], $role_boleh, true)) {
        http_response_code(403);
        die('Akses ditolak. Role Anda tidak boleh membuka halaman ini. <a href="index.php">Kembali</a>');
    }
}

function e(?string $teks): string {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// ---- Token CSRF: dipakai di semua form insert/update/delete ----
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_cek(): void {
    $kirim = $_POST['csrf'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $kirim)) {
        http_response_code(400);
        die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ---- Pesan sekali tampil (berhasil / gagal) setelah insert, update, delete ----
function flash(string $tipe, string $teks): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'teks' => $teks];
}

function tampil_flash(): void {
    if (empty($_SESSION['flash'])) {
        return;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="alert alert-' . e($f['tipe']) . ' alert-dismissible fade show" role="alert">'
       . e($f['teks'])
       . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
}
