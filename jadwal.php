<?php
require 'koneksi.php';
cekPeran('anggota');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal Kegiatan • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="jadwal">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="jadwal.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Jadwal Kegiatan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>

  <main class="page">
    <h2>Jadwal Kegiatan</h2>
    <p class="sub">Pilih Lihat Detail untuk melihat informasi kegiatan.</p>

    <section class="card">
      <h3>Cari Kegiatan</h3>
      <?php $tujuan='jadwal.php'; require 'filter_agenda.php'; $jadwal=$daftar; ?>
    </section>

    <section class="card">
      <h3>Daftar Kegiatan</h3>
      <?php if ($akhir < $awal) echo 'Tanggal akhir harus sama atau setelah tanggal awal.'; ?>
      <div class="table-wrap" style="margin-top:12px">
        <table class="data">
          <thead>
            <tr><th>Nama Kegiatan</th><th>Tanggal</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
          <?php foreach ($jadwal as $baris) { ?>
            <tr>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= tanggalIndo($baris['tanggal']) ?></td>
              <td><?= jam($baris['mulai']) ?></td>
              <td><?= jam($baris['selesai']) ?></td>
              <td><?= teks($baris['kategori']) ?></td>
              <td><?= teks($baris['lokasi']) ?></td>
              <td><?= teks($baris['status']) ?></td>
              <td class="aksi"><a aria-label="Lihat Detail <?= teks($baris['nama']) ?>" href="detail.php?id=<?= $baris['id'] ?>">Lihat Detail</a></td>
            </tr>
          <?php } ?>
          <?php if (mysqli_num_rows($jadwal) == 0) { ?>
            <tr><td colspan="8">Tidak ada kegiatan yang sesuai.</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>