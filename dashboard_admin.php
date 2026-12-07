<?php
require 'auth.php';
require 'config.php';
wajib_login(['admin']);
$judul = 'Dashboard Admin';

$jumlah = [];
foreach (['siswa', 'guru_piket', 'guru_bk', 'keterlambatan', 'orang_tua'] as $t) {
    $jumlah[$t] = $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
}
$terbaru = $pdo->query(
    'SELECT k.Tanggal, k.Jam, s.Nama AS siswa, s.Kelas, g.Nama AS guru, k.Alasan
     FROM keterlambatan k
     JOIN siswa s ON s.NISN = k.NISN
     JOIN guru_piket g ON g.id_guru = k.id_guru
     ORDER BY k.Tanggal DESC, k.Jam DESC LIMIT 10'
)->fetchAll();

$kartu = [
    'siswa' => 'siswa', 'guru_piket' => 'guru piket', 'guru_bk' => 'guru BK',
    'orang_tua' => 'orang tua', 'keterlambatan' => 'catatan terlambat',
];

include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Dashboard Admin</h1>
  <div class="d-flex gap-2">
    <a href="siswa_form.php" class="btn btn-primary">Tambah siswa</a>
    <a href="siswa.php" class="btn btn-outline-primary">Kelola data siswa</a>
  </div>
</div>

<div class="row row-cols-2 row-cols-md-5 g-3 mb-4">
  <?php foreach ($kartu as $kunci => $label): ?>
  <div class="col">
    <div class="card h-100"><div class="card-body">
      <div class="angka"><?= e((string)$jumlah[$kunci]) ?></div>
      <div class="text-secondary small"><?= e($label) ?></div>
    </div></div>
  </div>
  <?php endforeach; ?>
</div>

<h2 class="h5">10 keterlambatan terbaru</h2>
<?php if (!$terbaru): ?>
  <p class="text-secondary">Belum ada data keterlambatan.</p>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle bg-white border">
    <thead class="table-light">
      <tr><th>Tanggal</th><th>Jam</th><th>Siswa</th><th>Kelas</th><th>Dicatat oleh</th><th>Alasan</th></tr>
    </thead>
    <tbody>
    <?php foreach ($terbaru as $r): ?>
      <tr><td><?= e($r['Tanggal']) ?></td><td><?= e($r['Jam']) ?></td><td><?= e($r['siswa']) ?></td>
          <td><?= e($r['Kelas']) ?></td><td><?= e($r['guru']) ?></td><td><?= e($r['Alasan']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>
