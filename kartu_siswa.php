<?php
// Kartu barcode siswa (admin): QR berisi "NISN|Nama" untuk dicetak dan di-scan guru piket
require 'auth.php';
require 'config.php';
wajib_login(['admin']);
$judul = 'Kartu Barcode Siswa';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $st = $pdo->prepare('SELECT NISN, Nama, Kelas FROM siswa WHERE Nama LIKE ? OR Kelas LIKE ? OR NISN LIKE ? ORDER BY Kelas, Nama');
    $like = '%' . $q . '%';
    $st->execute([$like, $like, $like]);
} else {
    $st = $pdo->query('SELECT NISN, Nama, Kelas FROM siswa ORDER BY Kelas, Nama');
}
$siswa = $st->fetchAll();

include 'header.php';
?>
<style>@media print{.card{break-inside:avoid}body{background:#fff}}</style>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
  <h1 class="h3 mb-0">Kartu Barcode Siswa</h1>
  <button type="button" class="btn btn-primary" onclick="window.print()">Cetak kartu</button>
</div>
<form method="get" class="row g-2 mb-3 d-print-none">
  <div class="col-sm-8 col-md-6">
    <label for="q" class="visually-hidden">Cari siswa</label>
    <input id="q" name="q" class="form-control" placeholder="Cari nama, kelas, atau NISN" value="<?= e($q) ?>">
  </div>
  <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
  <?php if ($q !== ''): ?><div class="col-auto"><a class="btn btn-link" href="kartu_siswa.php">Hapus pencarian</a></div><?php endif; ?>
</form>

<?php if (!$siswa): ?>
  <p class="text-secondary">Tidak ada siswa. Tambahkan siswa di menu Data Siswa.</p>
<?php else: ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
  <?php foreach ($siswa as $s): ?>
  <div class="col">
    <div class="card text-center h-100">
      <div class="card-body">
        <div class="qr d-flex justify-content-center mb-2" data-kode="<?= e($s['NISN'] . '|' . $s['Nama']) ?>"></div>
        <div class="fw-semibold"><?= e($s['Nama']) ?></div>
        <div class="small text-secondary">NISN <?= e($s['NISN']) ?></div>
        <div class="small text-secondary">Kelas <?= e($s['Kelas']) ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.querySelectorAll('.qr').forEach(function (el) {
  new QRCode(el, { text: el.dataset.kode, width: 140, height: 140, correctLevel: QRCode.CorrectLevel.M });
});
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>
