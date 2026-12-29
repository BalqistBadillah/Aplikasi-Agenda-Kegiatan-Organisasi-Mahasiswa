<?php
require 'koneksi.php';
cekPeran('pengurus');
$agenda = (int) ($_GET['agenda'] ?? 0);
$acara = query("SELECT * FROM agenda WHERE id=?",[$agenda])->fetch_assoc();
if (!$acara) pindah('agenda');
$url = "peserta.php?agenda=$agenda";
$id = (int) ($_POST['id'] ?? $_GET['edit'] ?? 0);
$edit = query("SELECT * FROM peserta_kegiatan WHERE id=? AND agenda_id=?",[$id,$agenda])->fetch_assoc();
$pesan = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $anggota = (int) ($_POST['anggota'] ?? 0);
    $hadir = $_POST['hadir'] ?? '';
    try {
        if ($id && !$edit) {
            $pesan = 'Peserta tidak ditemukan.';
        } elseif ($edit && isset($_POST['hapus'])) {
            query("DELETE FROM peserta_kegiatan WHERE id=? AND agenda_id=?",[$id,$agenda]);
        } elseif (!$anggota || !in_array($hadir,KEHADIRAN,true)) {
            $pesan = 'Pilih anggota dan status kehadiran.';
        } elseif ($edit) {
            query("UPDATE peserta_kegiatan SET anggota_id=?, kehadiran=? WHERE id=? AND agenda_id=?",[$anggota,$hadir,$id,$agenda]);
        } else {
            query("INSERT INTO peserta_kegiatan (anggota_id,kehadiran,agenda_id) VALUES (?,?,?)",[$anggota,$hadir,$agenda]);
        }
        if (!$pesan) {
            $_SESSION['info'] = isset($_POST['hapus']) ? 'Peserta berhasil dihapus.' : 'Peserta berhasil disimpan.';
            header("Location: $url");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $pesan = 'Periksa data anggota. Peserta hanya boleh terdaftar sekali per kegiatan.';
    }
}
$q = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';
$list = query("SELECT p.*, m.nim, m.nama FROM peserta_kegiatan p JOIN anggota m ON m.id=p.anggota_id
               WHERE agenda_id=? AND (m.nim LIKE ? OR m.nama LIKE ?) AND (?='' OR kehadiran=?) ORDER BY m.nama",
               [$agenda,"%$q%","%$q%",$filter,$filter]);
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
    <?php info(); ?><h2>Peserta dan Kehadiran</h2>
    <p class="sub"><?= teks($acara['nama']) ?> • <?= tanggalIndo($acara['tanggal']) ?></p>
    <section class="card">
      <h3><?= $edit?'Edit':'Tambah' ?> Peserta</h3>
      <form method="post" class="editor">
        <input type="hidden" name="token" value="<?= $token ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="grid-2">
          <div class="field"><label for="anggota">Anggota</label>
            <select name="anggota" id="anggota" required>
              <option value="">Pilih anggota dari Data Master</option>
              <?php foreach(query("SELECT * FROM anggota ORDER BY nama") as $m) { ?>
                <option value="<?= $m['id'] ?>" <?= ($edit['anggota_id']??0)==$m['id']?'selected':'' ?>><?= teks($m['nama'].' • '.$m['nim']) ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="field"><label for="hadir">Kehadiran</label>
            <select name="hadir" id="hadir">
              <?php foreach(KEHADIRAN as $h) { ?>
                <option <?= ($edit['kehadiran']??'')==$h?'selected':'' ?>><?= $h ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="actions"><button class="btn primary">Simpan</button>
          <a class="btn" href="<?= $url ?>">Batal</a>
          <a class="btn" href="agenda.php#daftar">Kembali ke Agenda</a>
        </div>
      </form>
      <p role="alert"><?= teks($pesan) ?></p>
      <h3>Daftar Peserta</h3>
      <form class="actions">
        <input type="hidden" name="agenda" value="<?= $agenda ?>">
        <input name="q" class="grow" aria-label="Cari peserta" placeholder="Nama atau NIM" value="<?= teks($q) ?>">
        <select name="filter" aria-label="Filter kehadiran">
          <option value="">Semua kehadiran</option>
          <?php foreach(KEHADIRAN as $h) { ?><option <?= $filter==$h?'selected':'' ?>><?= $h ?></option><?php } ?>
        </select>
        <button class="btn">Cari</button><a class="btn" href="<?= $url ?>">Reset</a>
      </form>
      <div class="table-wrap"><table class="data">
        <thead><tr><th>NIM</th><th>Nama</th><th>Kehadiran</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach($list as $p) { ?>
          <tr><td><?= teks($p['nim']) ?></td><td><?= teks($p['nama']) ?></td><td><?= teks($p['kehadiran']) ?></td>
            <td class="aksi"><a class="btn" href="<?= $url ?>&amp;edit=<?= $p['id'] ?>">Edit</a>
              <form method="post" style="display:inline" onsubmit="return confirm('Hapus peserta dari kegiatan ini?')">
                <input type="hidden" name="token" value="<?= $token ?>">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button class="btn del" name="hapus">Hapus</button>
              </form>
            </td>
          </tr>
        <?php } if (!$list->num_rows) { ?><tr><td colspan="4">Data tidak ditemukan.</td></tr><?php } ?>
        </tbody>
      </table></div>
    </section>
  </main>
</body>
</html>
