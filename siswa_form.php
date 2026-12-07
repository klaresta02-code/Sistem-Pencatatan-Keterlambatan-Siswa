<?php
// Form Tambah (INSERT) dan Edit (UPDATE) data siswa - admin
require 'auth.php';
require 'config.php';
wajib_login(['admin']);

$nisn_lama = trim($_GET['nisn'] ?? $_POST['nisn_lama'] ?? '');
$edit   = $nisn_lama !== '';
$judul  = $edit ? 'Edit Siswa' : 'Tambah Siswa';
$errors = [];
$data   = ['NISN' => '', 'Nama' => '', 'Kelas' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $data = [
        'NISN'  => $edit ? $nisn_lama : trim($_POST['NISN'] ?? ''),
        'Nama'  => trim($_POST['Nama'] ?? ''),
        'Kelas' => trim($_POST['Kelas'] ?? ''),
    ];
    if (!preg_match('/^\d{1,10}$/', $data['NISN'])) $errors[] = 'NISN harus berupa angka (maksimal 10 digit).';
    if ($data['Nama'] === '' || mb_strlen($data['Nama']) > 100) $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    if ($data['Kelas'] === '' || mb_strlen($data['Kelas']) > 20) $errors[] = 'Kelas wajib diisi (maksimal 20 karakter).';

    if (!$errors) {
        try {
            if ($edit) {
                $pdo->prepare('UPDATE siswa SET Nama = ?, Kelas = ? WHERE NISN = ?')
                    ->execute([$data['Nama'], $data['Kelas'], $data['NISN']]);
                flash('success', 'Data siswa berhasil diperbarui.');
            } else {
                $pdo->prepare('INSERT INTO siswa (NISN, Nama, Kelas) VALUES (?, ?, ?)')
                    ->execute([$data['NISN'], $data['Nama'], $data['Kelas']]);
                flash('success', 'Siswa baru berhasil ditambahkan.');
            }
            header('Location: siswa.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = (($ex->errorInfo[1] ?? 0) === 1062)
                ? 'NISN sudah terdaftar.'
                : 'Data gagal disimpan. Periksa kembali isian Anda.';
        }
    }
} elseif ($edit) {
    $st = $pdo->prepare('SELECT NISN, Nama, Kelas FROM siswa WHERE NISN = ?');
    $st->execute([$nisn_lama]);
    $data = $st->fetch();
    if (!$data) {
        flash('danger', 'Data siswa tidak ditemukan.');
        header('Location: siswa.php');
        exit;
    }
}

include 'header.php';
?>
<h1 class="h3 mb-3"><?= e($judul) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger py-2" role="alert"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" class="card" style="max-width:520px">
  <div class="card-body">
    <?= csrf_field() ?>
    <?php if ($edit): ?><input type="hidden" name="nisn_lama" value="<?= e($nisn_lama) ?>"><?php endif; ?>
    <div class="mb-3">
      <label for="NISN" class="form-label">NISN</label>
      <input id="NISN" name="NISN" class="form-control" inputmode="numeric" maxlength="10"
             value="<?= e($data['NISN']) ?>" <?= $edit ? 'readonly' : 'required autofocus' ?>>
      <?php if ($edit): ?><div class="form-text">NISN tidak bisa diubah.</div><?php endif; ?>
    </div>
    <div class="mb-3">
      <label for="Nama" class="form-label">Nama siswa</label>
      <input id="Nama" name="Nama" class="form-control" maxlength="100" required value="<?= e($data['Nama']) ?>" <?= $edit ? 'autofocus' : '' ?>>
    </div>
    <div class="mb-3">
      <label for="Kelas" class="form-label">Kelas</label>
      <input id="Kelas" name="Kelas" class="form-control" maxlength="20" required placeholder="Contoh: XII RPL 1" value="<?= e($data['Kelas']) ?>">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Tambah siswa' ?></button>
      <a href="siswa.php" class="btn btn-outline-secondary">Batal</a>
    </div>
  </div>
</form>
<?php include 'footer.php'; ?>
