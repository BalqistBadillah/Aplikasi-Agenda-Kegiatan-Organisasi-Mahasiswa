<?php
require 'koneksi.php';
cekPeran('pengurus');
$pesan = '';
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$jenis = $_POST['jenis'] ?? $_GET['jenis'] ?? '';

// Simpan perubahan data kategori.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $jenis == 'kategori') {
    try {
        if (isset($_POST['hapus'])) {
            query("DELETE FROM kategori WHERE id = ?", [$id]);
            pindah('kategori');
        }

        $nama = trim($_POST['nama'] ?? '');
        $ket = trim($_POST['ket'] ?? '');
        if (in_array('', [$nama], true)) {
            $pesan = 'Lengkapi semua kolom wajib.';
        } elseif ($id > 0) {
            query("UPDATE kategori SET nama = ?, ket = ? WHERE id = ?",
                  [$nama, $ket, $id]);
        } else {
            query("INSERT INTO kategori (nama, ket)
                   VALUES (?, ?)",
                  [$nama, $ket]);
        }
        if ($pesan == '') {
            pindah('kategori');
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa data ganda atau format isian. Kategori yang dipakai agenda tidak bisa dihapus.';
    }
}

$editkategori = [];
if ($jenis == 'kategori' && $id > 0) {
    $editkategori = mysqli_fetch_assoc(query("SELECT * FROM kategori WHERE id = ?", [$id]));
}
$cari = trim($_GET['cari'] ?? '');
$pola = "%$cari%";
$jumlahKategori = mysqli_fetch_row(query("SELECT COUNT(*) FROM kategori"))[0];
$kategoriList = query("SELECT * FROM kategori WHERE nama LIKE ? OR ket LIKE ?", [$pola, $pola]);

// Simpan perubahan data anggota.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $jenis == 'anggota') {
    try {
        if (isset($_POST['hapus'])) {
            query("DELETE FROM anggota WHERE id = ?", [$id]);
            pindah('kategori');
        }

        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if (in_array('', [$nim, $nama, $prodi, $telepon, $email], true)) {
            $pesan = 'Lengkapi semua kolom wajib.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Email tidak valid.';
        } elseif ($id > 0) {
            query("UPDATE anggota SET nim = ?, nama = ?, prodi = ?, telepon = ?, email = ? WHERE id = ?",
                  [$nim, $nama, $prodi, $telepon, $email, $id]);
        } else {
            query("INSERT INTO anggota (nim, nama, prodi, telepon, email)
                   VALUES (?, ?, ?, ?, ?)",
                  [$nim, $nama, $prodi, $telepon, $email]);
        }
        if ($pesan == '') {
            pindah('kategori');
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa data ganda atau format isian. Kategori yang dipakai agenda tidak bisa dihapus.';
    }
}

$editanggota = [];
if ($jenis == 'anggota' && $id > 0) {
    $editanggota = mysqli_fetch_assoc(query("SELECT * FROM anggota WHERE id = ?", [$id]));
}
$anggotaList = query("SELECT * FROM anggota ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Master • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="kategori">
  <header class="topbar">
    <h1>Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
  </header>

  <nav class="tabs">
    <a class="tab" href="dashboard.php">Dashboard</a>
    <a class="tab active" href="kategori.php">Data Master</a>
    <a class="tab" href="agenda.php">Transaksi</a>
    <a class="tab" href="laporan.php">Laporan</a>
    <a class="tab" href="keluar.php">Keluar</a>
  </nav>

  <main class="page" data-page="master">
    <h2>Data Master</h2>
    <p class="sub">Kelola kategori kegiatan dan data anggota.</p>
    <section class="card" data-collection="kategori">
      <h3>Kategori Kegiatan</h3>
      <form class="search" role="search">
        <div class="field">
          <label for="cari">Cari Kategori</label>
          <div class="row">
            <input class="grow" type="text" id="cari" name="cari" value="<?= teks($cari) ?>" placeholder="Nama atau keterangan kategori">
            <button class="btn" type="submit">Cari</button>
            <a class="btn" href="kategori.php">Reset</a>
          </div>
        </div>
      </form>
      <p class="count results" aria-live="polite">Menampilkan <?= mysqli_num_rows($kategoriList) ?> dari <?= $jumlahKategori ?> kategori.</p>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th scope="col">Nama Kategori</th><th scope="col">Keterangan</th><th scope="col">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($kategoriList as $baris) { ?>
            <tr>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= teks($baris['ket'] ?: '—') ?></td>
              <td class="aksi">
                <form method="get" action="#form-kategori" style="display:inline">
                  <input type="hidden" name="jenis" value="kategori">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn" aria-label="Edit <?= teks($baris['nama']) ?>">Edit</button>
                </form><form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                  <input type="hidden" name="token" value="<?= $token ?>">
                  <input type="hidden" name="jenis" value="kategori">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn del" name="hapus" aria-label="Hapus <?= teks($baris['nama']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          <?php if (mysqli_num_rows($kategoriList) == 0) { ?>
            <tr><td colspan="3"><?= $cari ? 'Kategori tidak ditemukan.' : 'Belum ada data kategori.' ?></td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
      <h4><?= $editkategori ? 'Edit' : 'Tambah' ?> Kategori</h4>
      <form class="editor" method="post" id="form-kategori">
        <input type="hidden" name="token" value="<?= $token ?>">
        <input type="hidden" name="jenis" value="kategori">
        <input type="hidden" name="id" value="<?= $editkategori['id'] ?? 0 ?>">
        <div class="grid-2 wide-right">
          <div class="field">
            <label for="nama">Nama Kategori</label>
            <input type="text" id="nama" name="nama" required value="<?= teks($editkategori['nama'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="ket">Keterangan</label>
            <textarea id="ket" name="ket"><?= teks($editkategori['ket'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit">Simpan</button>
          <a class="btn" href="kategori.php">Batal</a>
        </div>
      </form>
      <p class="count feedback" role="status"><?= $jenis == 'kategori' ? teks($pesan) : '' ?></p>
    </section>

    <section class="card" data-collection="anggota">
      <h3>Data Anggota</h3>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th scope="col">NIM</th><th scope="col">Nama</th><th scope="col">Prodi</th><th scope="col">Nomor Telepon</th><th scope="col">Email</th><th scope="col">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($anggotaList as $baris) { ?>
            <tr>
              <td><?= teks($baris['nim']) ?></td>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= teks($baris['prodi']) ?></td>
              <td><?= teks($baris['telepon']) ?></td>
              <td><?= teks($baris['email']) ?></td>
              <td class="aksi">
                <form method="get" action="#form-anggota" style="display:inline">
                  <input type="hidden" name="jenis" value="anggota">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn" aria-label="Edit <?= teks($baris['nama']) ?>">Edit</button>
                </form><form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                  <input type="hidden" name="token" value="<?= $token ?>">
                  <input type="hidden" name="jenis" value="anggota">
                  <input type="hidden" name="id" value="<?= $baris['id'] ?>">
                  <button class="btn del" name="hapus" aria-label="Hapus <?= teks($baris['nama']) ?>">Hapus</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          <?php if (mysqli_num_rows($anggotaList) == 0) { ?>
            <tr><td colspan="6">Belum ada data anggota.</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
      <h4><?= $editanggota ? 'Edit' : 'Tambah' ?> Anggota</h4>
      <form class="editor" method="post" id="form-anggota">
        <input type="hidden" name="token" value="<?= $token ?>">
        <input type="hidden" name="jenis" value="anggota">
        <input type="hidden" name="id" value="<?= $editanggota['id'] ?? 0 ?>">
        <div class="grid-3">
          <div class="field">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" required value="<?= teks($editanggota['nim'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="nama-anggota">Nama</label>
            <input type="text" id="nama-anggota" name="nama" required value="<?= teks($editanggota['nama'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="prodi">Prodi</label>
            <input type="text" id="prodi" name="prodi" required value="<?= teks($editanggota['prodi'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="telepon">Nomor Telepon</label>
            <input type="tel" id="telepon" name="telepon" required value="<?= teks($editanggota['telepon'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= teks($editanggota['email'] ?? '') ?>">
          </div>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit">Simpan</button>
          <a class="btn" href="kategori.php">Batal</a>
        </div>
      </form>
      <p class="count feedback" role="status"><?= $jenis == 'anggota' ? teks($pesan) : '' ?></p>
    </section>
  </main>
</body>
</html>