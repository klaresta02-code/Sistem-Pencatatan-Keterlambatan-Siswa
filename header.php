<?php
$role = $_SESSION['user']['role'];
$menu = [
    'admin'      => [['dashboard_admin.php', 'Dashboard'], ['siswa.php', 'Data Siswa'], ['kartu_siswa.php', 'Kartu Barcode'], ['keterlambatan.php', 'Data Keterlambatan']],
    'guru_piket' => [['dashboard_piket.php', 'Catat Terlambat'], ['keterlambatan.php', 'Data Keterlambatan']],
    'guru_bk'    => [['dashboard_bk.php', 'Dashboard']],
][$role] ?? [];
$halaman = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Dashboard') ?> - Keterlambatan Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-primary d-print-none">
  <div class="container">
    <a class="navbar-brand" href="index.php">Keterlambatan Siswa</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
            aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav me-auto">
        <?php foreach ($menu as [$url, $label]):
            $aktif = strpos($halaman, pathinfo($url, PATHINFO_FILENAME)) === 0; ?>
        <li class="nav-item">
          <a class="nav-link<?= $aktif ? ' active' : '' ?>" href="<?= e($url) ?>"><?= e($label) ?></a>
        </li>
        <?php endforeach; ?>
      </ul>
      <span class="navbar-text text-white me-md-3">
        <?= e($_SESSION['user']['nama']) ?> (<?= e(str_replace('_', ' ', $role)) ?>)
      </span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Keluar</a>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php tampil_flash(); ?>
