<?php
require 'koneksi.php';
cekPeran('pengurus');
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$awal = $dari ?: '1000-01-01';
$akhir = $sampai ?: '9999-12-31';
$valid = tanggalValid($awal) && tanggalValid($akhir) && $awal <= $akhir;
if (!$valid) { $awal='9999-12-31'; $akhir='1000-01-01'; }
// LEFT JOIN tetap menampilkan kategori yang belum punya kegiatan.
$laporan = query("SELECT k.nama, COUNT(a.id) AS total,
                  COUNT(CASE WHEN status='Batal' THEN 1 END) AS batal,
                  COUNT(CASE WHEN status = 'Direncanakan' THEN 1 END) AS jadwal,
                  COUNT(CASE WHEN status = 'Berlangsung' THEN 1 END) AS aktif,
                  COUNT(CASE WHEN status = 'Selesai' THEN 1 END) AS selesai
                  FROM kategori k LEFT JOIN agenda a
                  ON k.id = a.kategori_id AND tanggal BETWEEN ? AND ? AND (? = '' OR a.status = ?)
                  WHERE ? = '' OR k.id = ?
                  GROUP BY k.id, k.nama ORDER BY k.id", [$awal,$akhir,$status, $status, $kategori, $kategori]);
$total = [0, 0, 0, 0, 0];
$rincian = query("SELECT a.id,a.nama,a.tanggal,a.status,COUNT(p.id) peserta,
    COUNT(CASE WHEN kehadiran='Hadir' THEN 1 END) hadir,
    COUNT(CASE WHEN kehadiran='Tidak Hadir' THEN 1 END) absen,
    COUNT(CASE WHEN kehadiran='Belum' THEN 1 END) belum
    FROM agenda a LEFT JOIN peserta_kegiatan p ON p.agenda_id=a.id
    WHERE tanggal BETWEEN ? AND ? AND (?='' OR kategori_id=?) AND (?='' OR status=?)
    GROUP BY a.id ORDER BY tanggal,mulai",[$awal,$akhir,$kategori,$kategori,$status,$status]);
$bulan = [];
$sum = array_fill_keys(['peserta','hadir','absen','belum'],0);
foreach ($rincian as $r) {
    $b = substr($r['tanggal'],0,7);
    $bulan[$b] = ($bulan[$b] ?? 0)+1;
    foreach ($sum as $key=>$nilai) $sum[$key]+=$r[$key];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="laporan">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="dashboard.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></svg><span>Dashboard</span></a>
    <a href="kategori.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6c0-5 18-5 18 0s-18 5-18 0v12c0 5 18 5 18 0V6 M3 12c0 5 18 5 18 0"/></svg><span>Data Master</span></a>
    <a href="agenda.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Transaksi</span></a>
    <a href="laporan.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 3v17h17 M9 15v-4m5 4V5m5 10V8"/></svg><span>Laporan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>

  <main class="page">
    <h2>Laporan</h2>
    <p class="sub">Lihat rekap jumlah kegiatan organisasi berdasarkan kategori dan status pelaksanaan.</p>

    <section class="card">
      <h3>Rekap Kategori dan Status</h3>
      <p class="sub">Jumlah kegiatan tersimpan pada periode aktif. Satu kegiatan dihitung dalam satu kategori dan satu status.</p>
      <form class="grid-2" id="report-filter">
        <div class="field">
          <label for="kategori">Kategori Kegiatan</label>
          <select id="kategori" name="kategori">
              <option value="">Semua kategori</option>
              <?php foreach (query("SELECT * FROM kategori ORDER BY id") as $k) { ?>
                <option value="<?= $k['id'] ?>" <?= ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                  <?= teks($k['nama']) ?>
                </option>
              <?php } ?>
            </select>
        </div>
        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status"><option value="">Semua status</option>
              <?php foreach (STATUS_AGENDA as $s) { ?>
                <option <?= ($_GET['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
        </div>
        <div class="field"><label for="dari">Tanggal Mulai</label><input type="date" id="dari" name="dari" value="<?= teks($dari) ?>"></div>
        <div class="field"><label for="sampai">Tanggal Selesai</label><input type="date" id="sampai" name="sampai" value="<?= teks($sampai) ?>"></div>
        <div class="actions"><button class="btn primary">Tampilkan</button><a class="btn" href="laporan.php">Reset</a></div>
        <?php if (!$valid) echo '<p role="alert">Periksa urutan tanggal.</p>'; ?>
      </form>
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr>
              <th>Kategori Kegiatan</th>
              <th class="c">Direncanakan</th>
              <th class="c">Berlangsung</th>
              <th class="c">Selesai</th>
              <th class="c">Batal</th><th class="c">Total</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($laporan as $baris) {
              $total[0] += $baris['jadwal'];
              $total[1] += $baris['aktif'];
              $total[2] += $baris['selesai'];
              $total[3] += $baris['batal'];
              $total[4] += $baris['total'];
          ?>
            <tr>
              <td><?= teks($baris['nama']) ?></td>
              <td class="c"><?= teks($baris['jadwal']) ?></td>
              <td class="c"><?= teks($baris['aktif']) ?></td>
              <td class="c"><?= teks($baris['selesai']) ?></td>
              <td class="c"><?= $baris['batal'] ?></td><td class="c"><?= teks($baris['total']) ?></td>

            </tr>
          <?php } ?>
            <tr class="total">
              <td>Total</td>
              <?php foreach ($total as $angka) { ?>
                <td class="c"><?= $angka ?></td>
              <?php } ?>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  <section class="card">
      <h3>Jumlah Kegiatan per Bulan</h3>
      <div class="table-wrap"><table class="data">
        <thead><tr><th>Bulan</th><th>Kegiatan</th></tr></thead>
        <tbody>
        <?php foreach ($bulan as $b=>$n) { ?>
          <tr><td><?= substr(tanggalIndo($b.'-01'),2) ?></td><td><?= $n ?></td></tr>
        <?php } ?>
          <tr class="total"><td>Total</td><td><?= array_sum($bulan) ?></td></tr>
        </tbody>
      </table></div>
    </section>
    <section class="card">
      <h3>Peserta dan Kehadiran per Kegiatan</h3>
      <p class="sub">Peserta dihitung sekali untuk setiap kegiatan yang diikuti.</p>
      <div class="table-wrap"><table class="data">
        <thead><tr><th>Tanggal</th><th>Kegiatan</th><th>Status</th><th>Peserta</th><th>Hadir</th><th>Tidak Hadir</th><th>Belum</th></tr></thead>
        <tbody>
        <?php foreach ($rincian as $r) { ?>
          <tr><td><?= tanggalIndo($r['tanggal']) ?></td>
            <td><a href="peserta.php?agenda=<?= $r['id'] ?>"><?= teks($r['nama']) ?></a></td>
            <td><?= teks($r['status']) ?></td>
            <?php foreach ($sum as $key=>$n) { ?><td><?= $r[$key] ?></td><?php } ?>
          </tr>
        <?php } if (!$rincian->num_rows) { ?><tr><td colspan="7">Data tidak ditemukan.</td></tr><?php } ?>
          <tr class="total"><td colspan="3">Total</td><?php foreach ($sum as $n) { ?><td><?= $n ?></td><?php } ?></tr>
        </tbody>
      </table></div>
    </section>
  </main>
</body>
</html>