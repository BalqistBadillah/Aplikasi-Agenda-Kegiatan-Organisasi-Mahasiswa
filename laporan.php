<?php
require 'koneksi.php';
cekPeran('pengurus');
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';
// LEFT JOIN tetap menampilkan kategori yang belum punya kegiatan.
$laporan = query("SELECT k.nama, COUNT(a.id) AS total,
                  COUNT(CASE WHEN status = 'Terjadwal' THEN 1 END) AS jadwal,
                  COUNT(CASE WHEN status = 'Berlangsung' THEN 1 END) AS aktif,
                  COUNT(CASE WHEN status = 'Selesai' THEN 1 END) AS selesai
                  FROM kategori k LEFT JOIN agenda a
                  ON k.id = a.kategori_id AND (? = '' OR a.status = ?)
                  WHERE ? = '' OR k.id = ?
                  GROUP BY k.id, k.nama ORDER BY k.id", [$status, $status, $kategori, $kategori]);
$total = [0, 0, 0, 0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="laporan">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab" href="dashboard.php">Dashboard</a>
    <a class="tab" href="kategori.php">Data Master</a>
    <a class="tab" href="agenda.php">Transaksi</a>
    <a class="tab active" href="laporan.php">Laporan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page">
    <h2>Laporan</h2>
    <p class="sub">Lihat rekap jumlah kegiatan organisasi berdasarkan kategori dan status pelaksanaan.</p>

    <section class="card">
      <h3>Rekap kategori dan status</h3>
      <p class="sub">Jumlah kegiatan tersimpan pada periode aktif. Satu kegiatan dihitung dalam satu kategori dan satu status.</p>
      <form class="grid-2" id="report-filter" onchange="this.submit()">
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
              <?php foreach (['Terjadwal','Berlangsung','Selesai'] as $s) { ?>
                <option <?= ($_GET['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
        </div>
        <noscript><button class="btn primary">Tampilkan</button></noscript>
      </form>
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr>
              <th>Kategori Kegiatan</th>
              <th class="c">Terjadwal</th>
              <th class="c">Berlangsung</th>
              <th class="c">Selesai</th>
              <th class="c">Total Jumlah</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($laporan as $baris) {
              $total[0] += $baris['jadwal'];
              $total[1] += $baris['aktif'];
              $total[2] += $baris['selesai'];
              $total[3] += $baris['total'];
          ?>
            <tr>
              <td><?= teks($baris['nama']) ?></td>
              <td class="c"><?= teks($baris['jadwal']) ?></td>
              <td class="c"><?= teks($baris['aktif']) ?></td>
              <td class="c"><?= teks($baris['selesai']) ?></td>
              <td class="c"><?= teks($baris['total']) ?></td>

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
  </main>
</body>
</html>