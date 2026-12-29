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
            sukses('kategori');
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
            sukses('kategori');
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
            sukses('kategori');
        }

        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if (in_array('', [$nim, $nama, $prodi, $telepon, $jabatan, $email], true)) {
            $pesan = 'Lengkapi semua kolom wajib.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Email tidak valid.';
        } elseif ($id > 0) {
            query("UPDATE anggota SET nim = ?, nama = ?, prodi = ?, telepon = ?, jabatan = ?, email = ? WHERE id = ?",
                  [$nim, $nama, $prodi, $telepon, $jabatan, $email, $id]);
        } else {
            query("INSERT INTO anggota (nim, nama, prodi, telepon, jabatan, email)
                   VALUES (?, ?, ?, ?, ?, ?)",
                  [$nim, $nama, $prodi, $telepon, $jabatan, $email]);
        }
        if ($pesan == '') {
            sukses('kategori');
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa NIM dan isian. Anggota yang menjadi PIC atau peserta tidak bisa dihapus.';
    }
}

$editanggota = [];
if ($jenis == 'anggota' && $id > 0) {
    $editanggota = mysqli_fetch_assoc(query("SELECT * FROM anggota WHERE id = ?", [$id]));
}
$kata = trim($_GET['anggota'] ?? '');
$like = "%$kata%";
$anggotaList = query("SELECT * FROM anggota WHERE nim LIKE ? OR nama LIKE ? OR jabatan LIKE ? OR prodi LIKE ? ORDER BY nama", [$like,$like,$like,$like]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Master • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css?v=ma08-rail1">
</head>
<body class="workspace" data-module="kategori">
  <nav class="rail" aria-label="Menu utama">
    <h1><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Agenda<small>Organisasi Mahasiswa</small></span></h1>
    <a href="dashboard.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></svg><span>Dashboard</span></a>
    <a href="kategori.php" aria-current="page"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6c0-5 18-5 18 0s-18 5-18 0v12c0 5 18 5 18 0V6 M3 12c0 5 18 5 18 0"/></svg><span>Data Master</span></a>
    <a href="agenda.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z M7 3v4m10-4v4M3 10h18M8 15l3 3 5-5"/></svg><span>Transaksi</span></a>
    <a href="laporan.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 3v17h17 M9 15v-4m5 4V5m5 10V8"/></svg><span>Laporan</span></a>
    <div class="user"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>
    <a href="keluar.php"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M9 12h12m-5-5 5 5-5 5"/></svg><span>Keluar</span></a>
  </nav>
  <div class="user mobile-account"><strong><?= teks($_SESSION["nama"]) ?></strong><span>Pengurus • BEM Fakultas Teknik</span></div>

  <main class="page" data-page="master">
    <?php info(); ?><h2>Data Master</h2>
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
      <h3 id="anggota">Data Anggota</h3>
      <form action="kategori.php#anggota" class="actions">
        <input class="grow" name="anggota" aria-label="Cari anggota" placeholder="NIM, nama, prodi, atau jabatan" value="<?= teks($kata) ?>">
        <button class="btn">Cari</button><a class="btn" href="kategori.php#anggota">Reset</a>
      </form>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th scope="col">NIM</th><th scope="col">Nama</th><th scope="col">Prodi</th><th scope="col">Nomor Telepon</th><th>Jabatan</th><th scope="col">Email</th><th scope="col">Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($anggotaList as $baris) { ?>
            <tr>
              <td><?= teks($baris['nim']) ?></td>
              <td><?= teks($baris['nama']) ?></td>
              <td><?= teks($baris['prodi']) ?></td>
              <td><?= teks($baris['telepon']) ?></td>
              <td><?= teks($baris['jabatan']) ?></td><td><?= teks($baris['email']) ?></td>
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
            <tr><td colspan="7">Data tidak ditemukan.</td></tr>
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
            <label for="jabatan">Jabatan</label>
            <input id="jabatan" name="jabatan" maxlength="50" required value="<?= teks($editanggota['jabatan'] ?? 'Anggota') ?>">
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