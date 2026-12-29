<?php
require 'koneksi.php';
cekPeran('pengurus');
$jumlah = ['Direncanakan'=>0, 'Selesai'=>0, 'Berlangsung'=>0];
foreach (query("SELECT status, COUNT(*) AS total FROM agenda GROUP BY status") as $data) {
    $jumlah[$data['status']] = $data['total'];
}
$dekat = query("SELECT * FROM agenda WHERE status = 'Direncanakan' AND TIMESTAMP(tanggal,mulai) >= NOW() ORDER BY tanggal, mulai LIMIT 3");
$baru = query("SELECT a.*, k.nama AS kategori FROM agenda a JOIN kategori k ON a.kategori_id = k.id ORDER BY tanggal DESC, mulai DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="dashboard">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="dashboard.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></svg><span>Dashboard</span></a>
    <a href="kategori.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6c0-5 18-5 18 0s-18 5-18 0v12c0 5 18 5 18 0V6 M3 12c0 5 18 5 18 0"/></svg><span>Data Master</span></a>
    <a href="agenda.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Transaksi</span></a>
    <a href="laporan.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 3v17h17 M9 15v-4m5 4V5m5 10V8"/></svg><span>Laporan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>

  <main class="page">
    <h2>Dashboard</h2>
    <p class="sub">Ringkasan agenda kegiatan organisasi.</p>

    <div class="stats">
      <div class="stat"><div class="label">Total Kegiatan</div><div class="num"><?= array_sum($jumlah) ?></div><div class="desc"><?= query("SELECT COUNT(*) FROM agenda WHERE EXTRACT(YEAR_MONTH FROM tanggal)=EXTRACT(YEAR_MONTH FROM CURRENT_DATE)")->fetch_row()[0] ?> kegiatan bulan ini</div></div>
      <div class="stat"><div class="label">Kegiatan Direncanakan</div><div class="num"><?= $jumlah['Direncanakan'] ?></div><div class="desc">Agenda yang belum dimulai</div></div>
      <div class="stat"><div class="label">Kegiatan Selesai</div><div class="num"><?= $jumlah['Selesai'] ?></div><div class="desc">Agenda yang telah dilaksanakan</div></div>
      <div class="stat"><div class="label">Kegiatan Berlangsung</div><div class="num"><?= $jumlah['Berlangsung'] ?></div><div class="desc">Sedang dilaksanakan saat ini</div></div>
    </div>

    <section class="card">
      <h3>Agenda Terdekat</h3>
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
      <h3>Kegiatan Terbaru</h3>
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