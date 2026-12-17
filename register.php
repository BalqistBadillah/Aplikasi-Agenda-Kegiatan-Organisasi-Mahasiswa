<?php
require 'koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $akun = mysqli_fetch_assoc(query("SELECT * FROM akun WHERE username = ?", [$username]));
    $nama = trim($_POST['nama']);
    if ($nama == '' || $username == '' || strlen(trim($password)) < 8 || strlen($password) > 72) {
        $pesan = 'Lengkapi data dan gunakan password 8 sampai 72 byte.';
    } elseif ($password !== $_POST['password2']) {
        $pesan = 'Konfirmasi password tidak sama.';
    } elseif ($akun) {
        $pesan = 'Username sudah digunakan.';
    } else {
        $sandi = password_hash($password, PASSWORD_DEFAULT);
        query("INSERT INTO akun (nama, username, sandi) VALUES (?, ?, ?)", [$nama, $username, $sandi]);
        pindah('login');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="register">
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="brand">Aplikasi Agenda Kegiatan Organisasi Mahasiswa</div>
      <h2>Registrasi</h2>
      <p class="sub">Buat akun anggota untuk melihat jadwal dan detail kegiatan.</p>

      <form method="post">
        <input type="hidden" name="token" value="<?= $token ?>">
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" maxlength="100" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="60" placeholder="Masukkan username" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" placeholder="Masukkan password" required>
        </div>
        <div class="field">
          <label for="password2">Konfirmasi Password</label>
          <input type="password" id="password2" name="password2" autocomplete="new-password" placeholder="Ulangi password" required>
        </div>
        <button class="btn primary" type="submit">Daftar</button>
        <p class="count" role="status" id="pesan-akun"><?= teks($pesan) ?></p>
      </form>

      <p class="switch">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
  </div>
</body>
</html>