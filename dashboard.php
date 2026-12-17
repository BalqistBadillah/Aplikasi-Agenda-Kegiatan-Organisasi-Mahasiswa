<?php
require 'koneksi.php';
cekPeran('pengurus');
$jumlah = ['Terjadwal'=>0, 'Selesai'=>0, 'Berlangsung'=>0];
foreach (query("SELECT status, COUNT(*) AS total FROM agenda GROUP BY status") as $data) {
    $jumlah[$data['status']] = $data['total'];
}
$dekat = query("SELECT * FROM agenda WHERE status = 'Terjadwal' ORDER BY tanggal, mulai LIMIT 3");
$baru = query("SELECT a.*, k.nama AS kategori FROM agenda a JOIN kategori k ON a.kategori_id = k.id ORDER BY tanggal DESC, mulai DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="dashboard">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab active" href="dashboard.php">Dashboard</a>
    <a class="tab" href="kategori.php">Data Master</a>
    <a class="tab" href="agenda.php">Transaksi</a>
    <a class="tab" href="laporan.php">Laporan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page">
    <h2>Dashboard</h2>
    <p class="sub">Ringkasan agenda kegiatan organisasi.</p>

    <div class="stats">
      <div class="stat"><div class="label">Total Kegiatan</div><div class="num"><?= array_sum($jumlah) ?></div><div class="desc">Seluruh kegiatan pada periode aktif</div></div>
      <div class="stat"><div class="label">Kegiatan Terjadwal</div><div class="num"><?= $jumlah['Terjadwal'] ?></div><div class="desc">Agenda yang belum dimulai</div></div>
      <div class="stat"><div class="label">Kegiatan Selesai</div><div class="num"><?= $jumlah['Selesai'] ?></div><div class="desc">Agenda yang telah dilaksanakan</div></div>
      <div class="stat"><div class="label">Kegiatan Berlangsung</div><div class="num"><?= $jumlah['Berlangsung'] ?></div><div class="desc">Sedang dilaksanakan saat ini</div></div>
    </div>

    <section class="card">
      <h3>Agenda terdekat</h3>
      <p class="sub">Tiga kegiatan terjadwal berikutnya dalam periode aktif.</p>
      <div class="nearest">
        <?php foreach ($dekat as $a) { ?>
          <div class="mini">
            <div class="when"><?= tanggalIndo($a['tanggal']) ?> / <?= jam($a['mulai']) ?>–<?= jam($a['selesai']) ?> WIB</div>
            <div class="name"><?= teks($a['nama']) ?></div>
            <div class="meta"><?= teks($a['lokasi']) ?> • <?= teks($a['status']) ?></div>
          </div>
        <?php } ?>
        <?php if (!mysqli_num_rows($dekat)) echo 'Belum ada kegiatan terjadwal.'; ?>
      </div>
    </section>

    <section class="card">
      <h3>Kegiatan terbaru</h3>
      <p class="sub">Tiga kegiatan dengan tanggal terakhir pada periode aktif.</p>
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr><th>Tanggal / Waktu</th><th>Nama Kegiatan</th><th>Kategori</th><th>Lokasi</th><th>Status</th></tr>
          </thead>
          <tbody>
          <?php foreach ($baru as $baris) { ?>
            <tr>
              <td><?= tanggalIndo($baris['tanggal']) ?> / <?= jam($baris['mulai']) ?>–<?= jam($baris['selesai']) ?></td>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= teks($baris['kategori']) ?></td>
              <td><?= teks($baris['lokasi']) ?></td>
              <td><?= teks($baris['status']) ?></td>

            </tr>
          <?php } ?>
          <?php if (mysqli_num_rows($baru) == 0) { ?>
            <tr><td colspan="5">Belum ada agenda.</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>