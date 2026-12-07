<?php
// Form Edit (UPDATE) catatan keterlambatan - admin (semua) dan guru piket (milik sendiri)
require 'auth.php';
require 'config.php';
wajib_login(['admin', 'guru_piket']);
$judul   = 'Edit Keterlambatan';
$role    = $_SESSION['user']['role'];
$id_guru = $_SESSION['user']['id_guru'];

function format_valid(string $nilai, string $format): bool {
    $d = DateTime::createFromFormat($format, $nilai);
    return $d && $d->format($format) === $nilai;
}

$src       = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$nisn      = trim($src['nisn'] ?? '');
$tgl_lama  = trim($src['tanggal_lama'] ?? '');
$jam_lama  = trim($src['jam_lama'] ?? '');

// Ambil catatan yang mau diedit (guru piket hanya boleh miliknya sendiri)
$sql = 'SELECT k.Tanggal, k.Jam, k.Alasan, s.Nama, s.Kelas
        FROM keterlambatan k JOIN siswa s ON s.NISN = k.NISN
        WHERE k.NISN = ? AND k.Tanggal = ? AND k.Jam = ?';
$par = [$nisn, $tgl_lama, $jam_lama];
if ($role === 'guru_piket') {
    $sql .= ' AND k.id_guru = ?';
    $par[] = $id_guru;
}
$st = $pdo->prepare($sql . ' LIMIT 1');
$st->execute($par);
$catatan = $st->fetch();
if (!$catatan) {
    flash('danger', 'Catatan tidak ditemukan atau bukan milik Anda.');
    header('Location: keterlambatan.php');
    exit;
}

$errors = [];
$form = ['Tanggal' => $catatan['Tanggal'], 'Jam' => $catatan['Jam'], 'Alasan' => $catatan['Alasan']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $form['Tanggal'] = trim($_POST['Tanggal'] ?? '');
    $form['Jam']     = trim($_POST['Jam'] ?? '');
    $form['Alasan']  = trim($_POST['Alasan'] ?? '');
    if (strlen($form['Jam']) === 5) $form['Jam'] .= ':00';   // input time kirim HH:MM

    if (!format_valid($form['Tanggal'], 'Y-m-d')) $errors[] = 'Tanggal tidak valid.';
    if (!format_valid($form['Jam'], 'H:i:s'))     $errors[] = 'Jam tidak valid.';
    if (mb_strlen($form['Alasan']) > 50)          $errors[] = 'Alasan maksimal 50 karakter.';

    if (!$errors) {
        $sql = 'UPDATE keterlambatan SET Tanggal = ?, Jam = ?, Alasan = ? WHERE NISN = ? AND Tanggal = ? AND Jam = ?';
        $par = [$form['Tanggal'], $form['Jam'], $form['Alasan'], $nisn, $tgl_lama, $jam_lama];
        if ($role === 'guru_piket') {
            $sql .= ' AND id_guru = ?';
            $par[] = $id_guru;
        }
        try {
            $pdo->prepare($sql . ' LIMIT 1')->execute($par);
            flash('success', 'Catatan keterlambatan berhasil diperbarui.');
            header('Location: keterlambatan.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'Perubahan gagal disimpan. Periksa kembali isian Anda.';
        }
    }
}

include 'header.php';
?>
<h1 class="h3 mb-1">Edit keterlambatan</h1>
<p class="text-secondary"><?= e($catatan['Nama']) ?> - <?= e($catatan['Kelas']) ?> (NISN <?= e($nisn) ?>)</p>
<?php foreach ($errors as $err): ?><div class="alert alert-danger py-2" role="alert"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card" style="max-width:520px">
  <div class="card-body">
    <?= csrf_field() ?>
    <input type="hidden" name="nisn" value="<?= e($nisn) ?>">
    <input type="hidden" name="tanggal_lama" value="<?= e($tgl_lama) ?>">
    <input type="hidden" name="jam_lama" value="<?= e($jam_lama) ?>">
    <div class="row g-3 mb-3">
      <div class="col-sm-6">
        <label for="Tanggal" class="form-label">Tanggal</label>
        <input id="Tanggal" name="Tanggal" type="date" class="form-control" required value="<?= e($form['Tanggal']) ?>">
      </div>
      <div class="col-sm-6">
        <label for="Jam" class="form-label">Jam</label>
        <input id="Jam" name="Jam" type="time" step="1" class="form-control" required value="<?= e($form['Jam']) ?>">
      </div>
    </div>
    <div class="mb-3">
      <label for="Alasan" class="form-label">Alasan</label>
      <input id="Alasan" name="Alasan" class="form-control" maxlength="50" value="<?= e($form['Alasan']) ?>">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Simpan perubahan</button>
      <a href="keterlambatan.php" class="btn btn-outline-secondary">Batal</a>
    </div>
  </div>
</form>
<?php include 'footer.php'; ?>
