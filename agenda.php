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
            sukses('agenda');
        }

        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $tanggal = trim($_POST['tanggal'] ?? '');
        $mulai = trim($_POST['mulai'] ?? '');
        $selesai = trim($_POST['selesai'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $picId = (int) ($_POST['id_pic'] ?? 0);
        $pj = query("SELECT nama FROM anggota WHERE id=?", [$picId])->fetch_assoc()['nama'] ?? '';
        // Agenda lama tetap dapat diedit sebelum PIC dipasangkan ke anggota.
        if (!$picId && $id && ($_POST['id_pic'] ?? '') === 'lama') {
            $pj = query("SELECT pj FROM agenda WHERE id=? AND id_pic IS NULL",[$id])->fetch_assoc()['pj'] ?? '';
            $picId = null;
        }
        $status = trim($_POST['status'] ?? '');
        $peserta = trim($_POST['peserta'] ?? '');
        $ket = trim($_POST['ket'] ?? '');
        if (in_array('', [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $status], true)) {
            $pesan = 'Lengkapi semua kolom wajib.';
        } elseif (!tanggalValid($tanggal) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D',$mulai) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D',$selesai)) {
            $pesan = 'Tanggal atau jam tidak valid.';
        } elseif ($selesai <= $mulai) {
            $pesan = 'Waktu selesai harus setelah waktu mulai.';
        } elseif (!in_array($status, STATUS_AGENDA)) {
            $pesan = 'Status tidak valid.';
        } elseif ($id > 0) {
            query("UPDATE agenda SET nama = ?, kategori_id = ?, tanggal = ?, mulai = ?, selesai = ?, lokasi = ?, pj = ?, id_pic = ?, status = ?, peserta = ?, ket = ? WHERE id = ?",
                  [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $picId, $status, $peserta, $ket, $id]);
        } else {
            query("INSERT INTO agenda (nama, kategori_id, tanggal, mulai, selesai, lokasi, pj, id_pic, status, peserta, ket)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                  [$nama, $kategori, $tanggal, $mulai, $selesai, $lokasi, $pj, $picId, $status, $peserta, $ket]);
        }
        if ($pesan == '') {
            sukses('agenda');
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa data ganda atau format isian. Agenda dengan peserta tidak bisa dihapus.';
    }
}

$editagenda = [];
if ($jenis == 'agenda' && $id > 0) {
    $editagenda = mysqli_fetch_assoc(query("SELECT * FROM agenda WHERE id = ?", [$id]));
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Transaksi • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="agenda">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="dashboard.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></svg><span>Dashboard</span></a>
    <a href="kategori.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6c0-5 18-5 18 0s-18 5-18 0v12c0 5 18 5 18 0V6 M3 12c0 5 18 5 18 0"/></svg><span>Data Master</span></a>
    <a href="agenda.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Transaksi</span></a>
    <a href="laporan.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 3v17h17 M9 15v-4m5 4V5m5 10V8"/></svg><span>Laporan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>

  <main class="page" data-page="transaksi">
    <?php info(); ?><h2>Transaksi</h2>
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
            <select id="pj" name="id_pic" required>
              <?php if ($editagenda && !$editagenda['id_pic']) { ?>
                <option value="lama"><?= teks($editagenda['pj']) ?></option>
              <?php } else { ?>
                <option value="">Pilih anggota dari Data Master</option>
              <?php } ?>
              <?php foreach (query("SELECT id,nama,nim FROM anggota ORDER BY nama") as $m) { ?>
                <option value="<?= $m['id'] ?>" <?= ($editagenda['id_pic'] ?? 0)==$m['id']?'selected':'' ?>><?= teks($m['nama'].' • '.$m['nim']) ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
              <?php foreach (STATUS_AGENDA as $s) { ?>
                <option <?= ($editagenda['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="peserta">Catatan Peserta (opsional)</label>
          <input type="text" id="peserta" name="peserta" placeholder="Kelola kehadiran lewat tombol Peserta di daftar kegiatan" value="<?= teks($editagenda['peserta'] ?? '') ?>">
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
      <h3 id="daftar">Daftar Kegiatan</h3>
      <?php $tujuan='agenda.php#daftar'; require 'filter_agenda.php'; $agendaList=$daftar; ?>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th scope="col">Tanggal / Waktu</th><th scope="col">Nama Kegiatan</th><th scope="col">Kategori</th><th scope="col">Lokasi</th><th scope="col">Peserta</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($agendaList as $baris) { ?>
            <tr>
              <td><?= tanggalIndo($baris['tanggal']) ?> / <?= date('H:i', strtotime($baris['mulai'])) ?>–<?= date('H:i', strtotime($baris['selesai'])) ?></td>
              <td><?= teks($baris['nama']) ?><br><small>PIC: <?= teks($baris['pic']) ?></small></td>
              <td><?= teks($baris['kategori']) ?></td>
              <td><?= teks($baris['lokasi']) ?></td>
              <td><a class="btn" href="peserta.php?agenda=<?= $baris['id'] ?>">Peserta</a> <?= teks($baris['peserta']) ?></td>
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
            <tr><td colspan="7">Data tidak ditemukan.</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>