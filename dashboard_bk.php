<?php
require 'auth.php';
require 'config.php';
wajib_login(['guru_bk']);
$judul = 'Dashboard Guru BK';

// Siswa dengan 3 kali terlambat atau lebih perlu dibina guru BK
$rawan = $pdo->query(
    'SELECT s.NISN, s.Nama, s.Kelas, COUNT(*) AS total, MAX(k.Tanggal) AS terakhir
     FROM keterlambatan k JOIN siswa s ON s.NISN = k.NISN
     GROUP BY s.NISN, s.Nama, s.Kelas
     HAVING COUNT(*) >= 3
     ORDER BY total DESC'
)->fetchAll();

include 'header.php';
?>
<h1 class="h3 mb-3">Dashboard Guru BK</h1>
<h2 class="h5">Siswa dengan 3 keterlambatan atau lebih</h2>
<?php if (!$rawan): ?>
  <p class="text-secondary">Belum ada siswa yang terlambat 3 kali atau lebih.</p>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle bg-white border">
    <thead class="table-light">
      <tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Total terlambat</th><th>Terakhir</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rawan as $r): ?>
      <tr><td><?= e($r['NISN']) ?></td><td><?= e($r['Nama']) ?></td><td><?= e($r['Kelas']) ?></td>
          <td><span class="badge text-bg-danger"><?= e((string)$r['total']) ?>x</span></td>
          <td><?= e($r['terakhir']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>
