<?php
require 'auth.php';
require 'config.php';
wajib_login(['guru_piket']);
$judul   = 'Catat Terlambat';
$id_guru = $_SESSION['user']['id_guru'];
$mode    = (($_GET['mode'] ?? 'scan') === 'manual') ? 'manual' : 'scan';

function rapikan(string $teks): string {
    return mb_strtolower(trim(preg_replace('/\s+/', ' ', $teks)));
}

// INSERT: guru piket mencatat siswa yang terlambat (lewat scan barcode atau input manual)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $mode   = (($_POST['mode'] ?? '') === 'manual') ? 'manual' : 'scan';
    $nisn   = trim($_POST['nisn'] ?? '');
    $nama   = trim($_POST['nama'] ?? '');
    $alasan = mb_substr(trim($_POST['alasan'] ?? ''), 0, 50);

    if (!preg_match('/^\d{1,10}$/', $nisn)) {
        flash('danger', $mode === 'scan'
            ? 'Barcode belum terbaca. Scan ulang barcode siswa.'
            : 'NISN harus berupa angka (maksimal 10 digit).');
    } else {
        $cek = $pdo->prepare('SELECT Nama FROM siswa WHERE NISN = ?');
        $cek->execute([$nisn]);
        $siswa = $cek->fetch();
        if (!$siswa) {
            flash('danger', 'NISN tidak ditemukan di data siswa.');
        } elseif ($mode === 'manual' && rapikan($nama) !== rapikan($siswa['Nama'])) {
            flash('danger', 'Nama tidak sesuai dengan NISN tersebut. Periksa kembali.');
        } else {
            $pdo->prepare('INSERT INTO keterlambatan (NISN, id_guru, Tanggal, Jam, Alasan) VALUES (?, ?, CURDATE(), CURTIME(), ?)')
                ->execute([$nisn, $id_guru, $alasan]);
            flash('success', 'Keterlambatan ' . $siswa['Nama'] . ' (NISN ' . $nisn . ') berhasil dicatat.');
        }
    }
    header('Location: dashboard_piket.php?mode=' . $mode);
    exit;
}

$riwayat = $pdo->prepare(
    'SELECT k.Tanggal, k.Jam, s.NISN, s.Nama, s.Kelas, k.Alasan
     FROM keterlambatan k JOIN siswa s ON s.NISN = k.NISN
     WHERE k.id_guru = ? ORDER BY k.Tanggal DESC, k.Jam DESC LIMIT 10'
);
$riwayat->execute([$id_guru]);
$riwayat = $riwayat->fetchAll();

include 'header.php';
?>
<h1 class="h3 mb-3">Catat siswa terlambat</h1>

<ul class="nav nav-pills mb-3" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link<?= $mode === 'scan' ? ' active' : '' ?>" id="tab-scan" data-bs-toggle="pill" data-bs-target="#pane-scan"
            type="button" role="tab" aria-controls="pane-scan" aria-selected="<?= $mode === 'scan' ? 'true' : 'false' ?>">Scan barcode</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link<?= $mode === 'manual' ? ' active' : '' ?>" id="tab-manual" data-bs-toggle="pill" data-bs-target="#pane-manual"
            type="button" role="tab" aria-controls="pane-manual" aria-selected="<?= $mode === 'manual' ? 'true' : 'false' ?>">Input manual</button>
  </li>
</ul>

<div class="tab-content mb-4">
  <!-- Pilihan 1: scan barcode, guru tinggal mengisi alasan -->
  <div class="tab-pane fade<?= $mode === 'scan' ? ' show active' : '' ?>" id="pane-scan" role="tabpanel" aria-labelledby="tab-scan">
    <div class="card"><div class="card-body">
      <div id="area-scan" class="mx-auto mb-2" style="max-width:420px"></div>
      <div id="pesan-kamera" class="alert alert-warning d-none" role="alert"></div>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" id="btn-mulai" class="btn btn-outline-primary">Buka kamera</button>
        <button type="button" id="btn-stop" class="btn btn-outline-secondary d-none">Tutup kamera</button>
      </div>
      <div class="mb-3">
        <label for="kode-scanner" class="form-label">Atau pakai alat scanner barcode</label>
        <input id="kode-scanner" class="form-control" autocomplete="off" placeholder="Klik kolom ini, lalu scan barcode siswa">
      </div>
      <form method="post" id="form-scan">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="scan">
        <input type="hidden" name="nisn" id="nisn-scan">
        <div id="hasil-scan" class="alert alert-secondary" role="status">Belum ada barcode yang dibaca.</div>
        <div class="row g-2">
          <div class="col-md-9">
            <label for="alasan-scan" class="visually-hidden">Alasan terlambat</label>
            <input id="alasan-scan" name="alasan" class="form-control" maxlength="50" placeholder="Alasan terlambat (opsional)">
          </div>
          <div class="col-md-3 d-grid">
            <button type="submit" id="btn-simpan-scan" class="btn btn-primary" disabled>Simpan catatan</button>
          </div>
        </div>
      </form>
    </div></div>
  </div>

  <!-- Pilihan 2: input manual -->
  <div class="tab-pane fade<?= $mode === 'manual' ? ' show active' : '' ?>" id="pane-manual" role="tabpanel" aria-labelledby="tab-manual">
    <div class="card"><div class="card-body">
      <form method="post" class="row g-2">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="manual">
        <div class="col-md-3">
          <label for="nisn" class="form-label">NISN</label>
          <input id="nisn" name="nisn" class="form-control" inputmode="numeric" pattern="\d{1,10}" required>
        </div>
        <div class="col-md-4">
          <label for="nama" class="form-label">Nama siswa</label>
          <input id="nama" name="nama" class="form-control" maxlength="100" required>
        </div>
        <div class="col-md-5">
          <label for="alasan" class="form-label">Alasan terlambat</label>
          <input id="alasan" name="alasan" class="form-control" maxlength="50" placeholder="Opsional">
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary">Simpan catatan</button>
        </div>
      </form>
    </div></div>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
  <h2 class="h5 mb-0">10 catatan terakhir Anda</h2>
  <a href="keterlambatan.php">Edit atau hapus catatan</a>
</div>
<?php if (!$riwayat): ?>
  <p class="text-secondary">Belum ada catatan. Scan barcode atau isi form di atas untuk mencatat siswa terlambat.</p>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle bg-white border">
    <thead class="table-light">
      <tr><th>Tanggal</th><th>Jam</th><th>NISN</th><th>Nama</th><th>Kelas</th><th>Alasan</th></tr>
    </thead>
    <tbody>
    <?php foreach ($riwayat as $r): ?>
      <tr><td><?= e($r['Tanggal']) ?></td><td><?= e($r['Jam']) ?></td><td><?= e($r['NISN']) ?></td>
          <td><?= e($r['Nama']) ?></td><td><?= e($r['Kelas']) ?></td><td><?= e($r['Alasan']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
  const el = (id) => document.getElementById(id);
  let scanner = null, jalan = false;

  // Isi barcode: "NISN|Nama" (urutan boleh terbalik). Hanya NISN yang dipakai server, nama hanya untuk tampilan.
  function parseKode(teks) {
    const bagian = teks.split(/[|;,\n]/).map((s) => s.trim()).filter(Boolean);
    let nisn = bagian.find((p) => /^\d{5,10}$/.test(p)) || '';
    let nama = bagian.filter((p) => p !== nisn).join(' ');
    if (!nisn) {
      const m = teks.match(/\d{5,10}/);
      if (m) { nisn = m[0]; nama = teks.replace(m[0], ' ').replace(/\s+/g, ' ').trim(); }
    }
    return { nisn: nisn, nama: nama };
  }

  function isiHasil(teks) {
    const k = parseKode(teks);
    const h = el('hasil-scan');
    if (!k.nisn) {
      h.className = 'alert alert-danger';
      h.textContent = 'Barcode tidak dikenali. Pastikan isinya NISN dan nama siswa, lalu scan ulang.';
      el('nisn-scan').value = '';
      el('btn-simpan-scan').disabled = true;
      return false;
    }
    el('nisn-scan').value = k.nisn;
    h.className = 'alert alert-success';
    h.textContent = 'Terbaca: ' + (k.nama ? k.nama + ', ' : '') + 'NISN ' + k.nisn;
    el('btn-simpan-scan').disabled = false;
    el('alasan-scan').focus();
    return true;
  }

  function pesanKamera(teks) {
    const p = el('pesan-kamera');
    p.textContent = teks;
    p.classList.toggle('d-none', !teks);
  }

  function aturTombol(aktif) {
    el('btn-mulai').classList.toggle('d-none', aktif);
    el('btn-stop').classList.toggle('d-none', !aktif);
  }

  async function stop() {
    if (scanner && jalan) {
      try { await scanner.stop(); scanner.clear(); } catch (e) {}
    }
    jalan = false;
    aturTombol(false);
  }

  async function mulai() {
    pesanKamera('');
    if (typeof Html5Qrcode === 'undefined') {
      pesanKamera('Pustaka scanner gagal dimuat. Pastikan komputer terhubung internet, atau pakai alat scanner / input manual.');
      return;
    }
    const F = Html5QrcodeSupportedFormats;
    for (const sisi of ['environment', 'user']) {
      scanner = new Html5Qrcode('area-scan', {
        formatsToSupport: [F.QR_CODE, F.CODE_128, F.CODE_39, F.EAN_13, F.EAN_8],
        experimentalFeatures: { useBarCodeDetectorIfSupported: true },
        verbose: false
      });
      try {
        await scanner.start({ facingMode: sisi }, { fps: 10 }, function (teks) {
          if (isiHasil(teks)) stop();
        }, function () {});
        jalan = true;
        aturTombol(true);
        return;
      } catch (err) { /* coba kamera berikutnya */ }
    }
    pesanKamera('Kamera tidak bisa dibuka. Izinkan akses kamera di browser, atau pakai alat scanner / input manual.');
  }

  el('btn-mulai').addEventListener('click', mulai);
  el('btn-stop').addEventListener('click', stop);
  el('tab-manual').addEventListener('click', stop);

  // Alat scanner barcode (USB/Bluetooth) mengetik isi barcode lalu menekan Enter
  el('kode-scanner').addEventListener('keydown', function (ev) {
    if (ev.key !== 'Enter') return;
    ev.preventDefault();
    if (this.value.trim()) isiHasil(this.value);
    this.value = '';
  });
})();
</script>
<?php include 'footer.php'; ?>
