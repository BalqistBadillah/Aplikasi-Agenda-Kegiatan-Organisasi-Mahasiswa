<?php
require 'koneksi.php';
cekPeran('anggota');
$id = (int) ($_GET['id'] ?? 0);
$a = mysqli_fetch_assoc(query("SELECT a.*, COALESCE(m.nama,a.pj) AS pic, k.nama AS kategori FROM agenda a LEFT JOIN anggota m ON a.id_pic=m.id JOIN kategori k ON a.kategori_id = k.id WHERE a.id = ?", [$id]));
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
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="detail">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="jadwal.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Jadwal Kegiatan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Anggota • Fakultas Teknik</span></div>

  <main class="page">
    <div class="back"><a class="btn" href="jadwal.php">Kembali ke Jadwal</a></div>

    <h2>Detail Kegiatan</h2>
    <p class="sub">Lihat rincian kegiatan yang dipilih.</p>

    <section class="card">
      <h3 id="nama-kegiatan"><?= teks($a['nama']) ?></h3>
      <div class="kv-grid">
        <div class="kv"><div class="k">Tanggal</div><div class="v"><?= tanggalIndo($a['tanggal']) ?></div></div>
        <div class="kv"><div class="k">Jam Mulai</div><div class="v"><?= jam($a['mulai']) ?> WIB</div></div>
        <div class="kv"><div class="k">Jam Selesai</div><div class="v"><?= jam($a['selesai']) ?> WIB</div></div>
        <div class="kv"><div class="k">Kategori</div><div class="v"><?= teks($a['kategori']) ?></div></div>
        <div class="kv"><div class="k">Lokasi</div><div class="v"><?= teks($a['lokasi']) ?></div></div>
        <div class="kv"><div class="k">Status Kegiatan</div><div class="v"><?= teks($a['status']) ?></div></div>
        <div class="kv wide"><div class="k">Penanggung Jawab</div><div class="v"><?= teks($a['pic'] ?: 'Belum tersedia') ?></div></div>
        <div class="kv wide"><div class="k">Keterangan</div><div class="v"><?= teks($a['ket'] ?: 'Belum tersedia') ?></div></div>
      </div>
    </section>
  </main>
</body>
</html>