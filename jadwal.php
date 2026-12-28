<?php
require 'koneksi.php';
cekPeran('anggota');
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';
$nama = trim($_GET['nama'] ?? '');
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$awal = $dari ?: '1000-01-01';
$akhir = $sampai ?: '9999-12-31';

$jadwal = query("SELECT a.*, k.nama AS kategori FROM agenda a JOIN kategori k ON a.kategori_id = k.id
                 WHERE a.nama LIKE ? AND tanggal BETWEEN ? AND ?
                 AND (? = '' OR kategori_id = ?) AND (? = '' OR status = ?)
                 ORDER BY tanggal, mulai",
                 ["%$nama%", $awal, $akhir, $kategori, $kategori, $status, $status]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal Kegiatan • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="jadwal">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab active" href="jadwal.php">Jadwal Kegiatan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page">
    <h2>Jadwal Kegiatan</h2>
    <p class="sub">Pilih Lihat Detail untuk melihat informasi kegiatan.</p>

    <section class="card">
      <h3>Cari kegiatan</h3>
      <form action="jadwal.php" method="get" style="margin-top:14px">
        <div class="grid-2">
          <div class="field">
            <label for="nama">Nama Kegiatan</label>
            <input type="text" id="nama" name="nama" value="<?= teks($nama) ?>" placeholder="Cari nama kegiatan">
          </div>
          <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
              <option value="">Semua kategori</option>
              <?php foreach (query("SELECT * FROM kategori ORDER BY id") as $k) { ?>
                <option value="<?= $k['id'] ?>" <?= ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                  <?= teks($k['nama']) ?>
                </option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="grid-3">
          <div class="field">
            <label for="dari">Tanggal Mulai</label>
            <input type="date" id="dari" name="dari" value="<?= teks($dari) ?>">
          </div>
          <div class="field">
            <label for="sampai">Tanggal Selesai</label>
            <input type="date" id="sampai" name="sampai" value="<?= teks($sampai) ?>">
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status"><option value="">Semua status</option>
              <?php foreach (['Terjadwal','Berlangsung','Selesai'] as $s) { ?>
                <option <?= ($_GET['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit">Cari/Filter</button>
          <a class="btn" href="jadwal.php">Reset</a>
        </div>
      </form>
    </section>

    <section class="card">
      <h3>Daftar kegiatan</h3>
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