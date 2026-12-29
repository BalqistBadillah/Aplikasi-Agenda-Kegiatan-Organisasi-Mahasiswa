<?php
if (!defined('STATUS_AGENDA')) exit;
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';
$nama = trim($_GET['nama'] ?? '');
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$awal = $dari ?: '1000-01-01';
$akhir = $sampai ?: '9999-12-31';

$pic = trim($_GET['pic'] ?? '');
$valid = tanggalValid($awal) && tanggalValid($akhir) && $awal <= $akhir;
if (!$valid) { $awal='9999-12-31'; $akhir='1000-01-01'; }
$daftar = query("SELECT a.*, COALESCE(m.nama,a.pj) AS pic, k.nama AS kategori FROM agenda a LEFT JOIN anggota m ON a.id_pic=m.id JOIN kategori k ON a.kategori_id = k.id
                 WHERE COALESCE(m.nama,a.pj) LIKE ? AND a.nama LIKE ? AND tanggal BETWEEN ? AND ?
                 AND (? = '' OR kategori_id = ?) AND (? = '' OR status = ?)
                 ORDER BY tanggal, mulai",
                 ["%$pic%", "%$nama%", $awal, $akhir, $kategori, $kategori, $status, $status]);
?>
<form action="<?= $tujuan ?>" method="get" style="margin-top:14px">
        <div class="grid-3">
          <div class="field">
            <label for="cari-nama">Nama Kegiatan</label>
            <input type="text" id="cari-nama" name="nama" value="<?= teks($nama) ?>" placeholder="Cari nama kegiatan">
          </div>
          <div class="field">
            <label for="pic">Penanggung Jawab</label>
            <input id="pic" name="pic" value="<?= teks($pic) ?>" placeholder="Cari nama PIC">
          </div>
          <div class="field">
            <label for="cari-kategori">Kategori</label>
            <select id="cari-kategori" name="kategori">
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
            <label for="cari-status">Status</label>
            <select id="cari-status" name="status"><option value="">Semua status</option>
              <?php foreach (STATUS_AGENDA as $s) { ?>
                <option <?= ($_GET['status'] ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit">Cari dan Filter</button>
          <a class="btn" href="<?= $tujuan ?>">Reset</a>
        </div>
      </form>
<?php if (!$valid) echo '<p role="alert">Periksa urutan tanggal.</p>'; ?>