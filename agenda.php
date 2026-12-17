<?php
require 'koneksi.php';
cekPeran('pengurus');
$pesan = '';
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$jenis = $_POST['jenis'] ?? $_GET['jenis'] ?? '';

// Simpan perubahan data agenda.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $jenis == 'agenda') {
    try {
        if (isset($_POST['hapus'])) {
            query("DELETE FROM agenda WHERE id = ?", [$id]);
            pindah('agenda');
        }

        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $tanggal = trim($_POST['tanggal'] ?? '');
        $mulai = trim($_POST['mulai'] ?? '');
        $selesai = trim($_POST['selesai'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $pj = trim($_POST['pj'] ?? '');
        $status = trim($_POST['status'] ?? '');
        $peserta = trim($_POST['peserta'] ?? '');
        $ket = trim($_POST['ket'] ?? '');
        if (in_array('', [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $status], true)) {
            $pesan = 'Lengkapi semua kolom wajib.';
        } elseif ($selesai <= $mulai) {
            $pesan = 'Waktu selesai harus setelah waktu mulai.';
        } elseif (!in_array($status, ['Terjadwal','Berlangsung','Selesai'])) {
            $pesan = 'Status tidak valid.';
        } elseif ($id > 0) {
            query("UPDATE agenda SET nama = ?, kategori_id = ?, tanggal = ?, mulai = ?, selesai = ?, lokasi = ?, pj = ?, status = ?, peserta = ?, ket = ? WHERE id = ?",
                  [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $status, $peserta, $ket, $id]);
        } else {
            query("INSERT INTO agenda (nama, kategori_id, tanggal, mulai, selesai, lokasi, pj, status, peserta, ket)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                  [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $status, $peserta, $ket]);
        }
        if ($pesan == '') {
            pindah('agenda');
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa data ganda atau format isian. Kategori yang dipakai agenda tidak bisa dihapus.';
    }
}

$editagenda = [];
if ($jenis == 'agenda' && $id > 0) {
    $editagenda = mysqli_fetch_assoc(query("SELECT * FROM agenda WHERE id = ?", [$id]));
}
$agendaList = query("SELECT a.*, k.nama AS kategori FROM agenda a JOIN kategori k ON a.kategori_id = k.id ORDER BY tanggal, mulai");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Transaksi • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="agenda">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab" href="dashboard.php">Dashboard</a>
    <a class="tab" href="kategori.php">Data Master</a>
    <a class="tab active" href="agenda.php">Transaksi</a>
    <a class="tab" href="laporan.php">Laporan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page" data-page="transaksi">
    <h2>Transaksi</h2>
    <p class="sub">Masukkan jadwal kegiatan dan kelola agenda yang sudah tersimpan.</p>
    <section class="card" data-collection="agenda">
      <h3>Input Agenda Kegiatan</h3>
      <h4><?= $editagenda ? 'Edit' : 'Tambah' ?> Agenda</h4>
      <form class="editor" method="post" id="form-agenda">
        <input type="hidden" name="token" value="<?= $token ?>">
        <input type="hidden" name="jenis" value="agenda">
        <input type="hidden" name="id" value="<?= $editagenda['id'] ?? 0 ?>">
        <div class="grid-2">
          <div class="field">
            <label for="nama">Nama Kegiatan</label>
            <input type="text" id="nama" name="nama" required value="<?= teks($editagenda['nama'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
              <option value="">Pilih kategori</option>
              <?php foreach (query("SELECT * FROM kategori ORDER BY id") as $k) { ?>
                <option value="<?= $k['id'] ?>" <?= ($editagenda['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                  <?= teks($k['nama']) ?>
                </option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="grid-3">
          <div class="field">
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required value="<?= teks($editagenda['tanggal'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="mulai">Waktu Mulai <span class="hint">(WIB)</span></label>
            <input type="time" id="mulai" name="mulai" required value="<?= teks(substr($editagenda['mulai'] ?? '', 0, 5)) ?>">
          </div>
          <div class="field">
            <label for="selesai">Waktu Selesai <span class="hint">(WIB)</span></label>
            <input type="time" id="selesai" name="selesai" required value="<?= teks(substr($editagenda['selesai'] ?? '', 0, 5)) ?>">
          </div>
        </div>

        <div class="grid-3">
          <div class="field">
            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" required value="<?= teks($editagenda['lokasi'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="pj">Penanggung Jawab</label>
            <input type="text" id="pj" name="pj" required value="<?= teks($editagenda['pj'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
              <?php foreach (['Terjadwal','Berlangsung','Selesai'] as $s) { ?>
                <option <?= ($editagenda['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="peserta">Peserta</label>
          <input type="text" id="peserta" name="peserta" placeholder="Nama atau kelompok peserta" value="<?= teks($editagenda['peserta'] ?? '') ?>">
        </div>
        <div class="field">
          <label for="ket">Keterangan</label>
          <textarea id="ket" name="ket"><?= teks($editagenda['ket'] ?? '') ?></textarea>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit">Simpan</button>
          <a class="btn" href="agenda.php">Batal</a>
        </div>
      </form>
      <p class="count feedback" role="status"><?= $jenis == 'agenda' ? teks($pesan) : '' ?></p>
      <h3>Daftar Kegiatan</h3>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th scope="col">Tanggal / Waktu</th><th scope="col">Nama Kegiatan</th><th scope="col">Kategori</th><th scope="col">Lokasi</th><th scope="col">Peserta</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($agendaList as $baris) { ?>
            <tr>
              <td><?= tanggalIndo($baris['tanggal']) ?> / <?= date('H:i', strtotime($baris['mulai'])) ?>–<?= date('H:i', strtotime($baris['selesai'])) ?></td>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= teks($baris['kategori']) ?></td>
              <td><?= teks($baris['lokasi']) ?></td>
              <td><?= teks($baris['peserta'] ?: '—') ?></td>
              <td><?= teks($baris['status']) ?></td>
              <td class="aksi">
                <form method="get" action="#form-agenda" style="display:inline">
                  <input type="hidden" name="jenis" value="agenda">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn" aria-label="Edit <?= teks($baris['nama']) ?>">Edit</button>
                </form><form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                  <input type="hidden" name="token" value="<?= $token ?>">
                  <input type="hidden" name="jenis" value="agenda">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn del" name="hapus" aria-label="Hapus <?= teks($baris['nama']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          <?php if (mysqli_num_rows($agendaList) == 0) { ?>
            <tr><td colspan="7">Belum ada data agenda.</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>