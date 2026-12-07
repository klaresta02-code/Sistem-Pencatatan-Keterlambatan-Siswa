<?php
// Data Keterlambatan: daftar + DELETE.
// Admin melihat semua catatan, guru piket hanya catatannya sendiri.
require 'auth.php';
require 'config.php';
wajib_login(['admin', 'guru_piket']);
$judul   = 'Data Keterlambatan';
$role    = $_SESSION['user']['role'];
$id_guru = $_SESSION['user']['id_guru'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $sql = 'DELETE FROM keterlambatan WHERE NISN = ? AND Tanggal = ? AND Jam = ?';
    $par = [trim($_POST['nisn'] ?? ''), trim($_POST['tanggal'] ?? ''), trim($_POST['jam'] ?? '')];
    if ($role === 'guru_piket') {
        $sql .= ' AND id_guru = ?';
        $par[] = $id_guru;
    }
    $hapus = $pdo->prepare($sql . ' LIMIT 1');
    $hapus->execute($par);
    if ($hapus->rowCount() > 0) {
        flash('success', 'Catatan keterlambatan berhasil dihapus.');
    } else {
        flash('danger', 'Catatan tidak ditemukan atau bukan milik Anda.');
    }
    header('Location: keterlambatan.php');
    exit;
}

$sql = 'SELECT k.NISN, k.Tanggal, k.Jam, k.Alasan, s.Nama AS siswa, s.Kelas, g.Nama AS guru
        FROM keterlambatan k
        JOIN siswa s ON s.NISN = k.NISN
        JOIN guru_piket g ON g.id_guru = k.id_guru';
$par = [];
if ($role === 'guru_piket') {
    $sql .= ' WHERE k.id_guru = ?';
    $par[] = $id_guru;
}
$st = $pdo->prepare($sql . ' ORDER BY k.Tanggal DESC, k.Jam DESC LIMIT 200');
$st->execute($par);
$data = $st->fetchAll();

include 'header.php';
?>
<h1 class="h3 mb-1">Data Keterlambatan</h1>
<p class="text-secondary"><?= $role === 'admin' ? 'Semua catatan keterlambatan (200 terbaru).' : 'Catatan yang Anda buat (200 terbaru).' ?></p>

<?php if (!$data): ?>
  <p class="text-secondary">Belum ada catatan keterlambatan.</p>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle bg-white border">
    <thead class="table-light">
      <tr><th>Tanggal</th><th>Jam</th><th>Siswa</th><th>Kelas</th><?php if ($role === 'admin'): ?><th>Dicatat oleh</th><?php endif; ?><th>Alasan</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($data as $r): ?>
      <tr>
        <td><?= e($r['Tanggal']) ?></td><td><?= e($r['Jam']) ?></td>
        <td><?= e($r['siswa']) ?></td><td><?= e($r['Kelas']) ?></td>
        <?php if ($role === 'admin'): ?><td><?= e($r['guru']) ?></td><?php endif; ?>
        <td><?= e($r['Alasan']) ?></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary"
             href="keterlambatan_edit.php?<?= e(http_build_query(['nisn' => $r['NISN'], 'tanggal_lama' => $r['Tanggal'], 'jam_lama' => $r['Jam']])) ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus catatan keterlambatan ini?');">
            <?= csrf_field() ?>
            <input type="hidden" name="nisn" value="<?= e($r['NISN']) ?>">
            <input type="hidden" name="tanggal" value="<?= e($r['Tanggal']) ?>">
            <input type="hidden" name="jam" value="<?= e($r['Jam']) ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>
