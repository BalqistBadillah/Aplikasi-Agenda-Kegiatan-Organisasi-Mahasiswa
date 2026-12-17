<?php
require 'koneksi.php';
cekPeran('anggota');
$id = (int) ($_GET['id'] ?? 0);
$a = mysqli_fetch_assoc(query("SELECT a.*, k.nama AS kategori FROM agenda a JOIN kategori k ON a.kategori_id = k.id WHERE a.id = ?", [$id]));
if (!$a) {
    pindah('jadwal');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Kegiatan • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="detail">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab active" href="jadwal.php">Jadwal Kegiatan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page">
    <div class="back"><a class="btn" href="jadwal.php">Kembali ke Jadwal</a></div>

    <h2>Detail Kegiatan</h2>
    <p class="sub">Lihat rincian kegiatan yang dipilih.</p>

    <section class="card">
      <h3 id="nama-kegiatan"><?= teks($a['nama']) ?></h3>
      <div class="kv-grid">
        <div class="kv"><div class="k">Tanggal</div><div class="v"><?= teks($a['tanggal']) ?></div></div>
        <div class="kv"><div class="k">Jam Mulai</div><div class="v"><?= teks($a['mulai']) ?></div></div>
        <div class="kv"><div class="k">Jam Selesai</div><div class="v"><?= teks($a['selesai']) ?></div></div>
        <div class="kv"><div class="k">Kategori</div><div class="v"><?= teks($a['kategori']) ?></div></div>
        <div class="kv"><div class="k">Lokasi</div><div class="v"><?= teks($a['lokasi']) ?></div></div>
        <div class="kv"><div class="k">Status Kegiatan</div><div class="v"><?= teks($a['status']) ?></div></div>
        <div class="kv wide"><div class="k">Penanggung Jawab</div><div class="v"><?= teks($a['pj']) ?></div></div>
        <div class="kv wide"><div class="k">Peserta</div><div class="v"><?= teks($a['peserta']) ?></div></div>
        <div class="kv wide"><div class="k">Keterangan</div><div class="v"><?= teks($a['ket']) ?></div></div>
      </div>
    </section>
  </main>
</body>
</html>