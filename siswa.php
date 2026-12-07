<?php
// Halaman Data Siswa (admin): daftar, cari, dan DELETE
require 'auth.php';
require 'config.php';
wajib_login(['admin']);
$judul = 'Data Siswa';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nisn = trim($_POST['nisn'] ?? '');
    try {
        $hapus = $pdo->prepare('DELETE FROM siswa WHERE NISN = ?');
        $hapus->execute([$nisn]);
        flash('success', 'Data siswa berhasil dihapus.');
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? 0) === 1451) {
            flash('danger', 'Siswa tidak bisa dihapus karena masih punya catatan keterlambatan. Hapus catatannya dulu.');
        } else {
            flash('danger', 'Data siswa gagal dihapus.');
        }
    }
    header('Location: siswa.php');
    exit;
}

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
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Data Siswa</h1>
  <a href="siswa_form.php" class="btn btn-primary">Tambah siswa</a>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-sm-8 col-md-6">
    <label for="q" class="visually-hidden">Cari siswa</label>
    <input id="q" name="q" class="form-control" placeholder="Cari nama, kelas, atau NISN" value="<?= e($q) ?>">
  </div>
  <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
  <?php if ($q !== ''): ?><div class="col-auto"><a class="btn btn-link" href="siswa.php">Hapus pencarian</a></div><?php endif; ?>
</form>

<?php if (!$siswa): ?>
  <p class="text-secondary"><?= $q !== '' ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Belum ada data siswa. Klik "Tambah siswa" untuk mulai.' ?></p>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle bg-white border">
    <thead class="table-light">
      <tr><th>NISN</th><th>Nama</th><th>Kelas</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($siswa as $s): ?>
      <tr>
        <td><?= e($s['NISN']) ?></td><td><?= e($s['Nama']) ?></td><td><?= e($s['Kelas']) ?></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="siswa_form.php?nisn=<?= urlencode($s['NISN']) ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus siswa <?= e(addslashes($s['Nama'])) ?>?');">
            <?= csrf_field() ?>
            <input type="hidden" name="nisn" value="<?= e($s['NISN']) ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<p class="text-secondary small"><?= count($siswa) ?> siswa</p>
<?php endif; ?>
<?php include 'footer.php'; ?>
