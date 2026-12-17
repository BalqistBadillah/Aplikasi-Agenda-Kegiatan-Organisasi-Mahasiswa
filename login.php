<?php
require 'koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $akun = mysqli_fetch_assoc(query("SELECT * FROM akun WHERE username = ?", [$username]));
    if ($akun && $akun['peran'] == $_POST['peran'] && password_verify($password, $akun['sandi'])) {
        session_regenerate_id(true);
        $_SESSION['nama'] = $akun['nama'];
        $_SESSION['peran'] = $akun['peran'];
        pindah('index');
    }
    $pesan = 'Periksa kembali peran, username dan password.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login • Aplikasi Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body data-module="login">
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="brand">Aplikasi Agenda Kegiatan Organisasi Mahasiswa</div>
      <h2>Login</h2>
      <p class="sub">Masuk untuk melihat dan mengelola agenda kegiatan.</p>

      <form method="post">
        <input type="hidden" name="token" value="<?= $token ?>">
        <div class="field">
          <label for="peran">Masuk sebagai</label>
          <select id="peran" name="peran">
            <option value="anggota" selected>Anggota</option>
            <option value="pengurus">Pengurus</option>
          </select>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="60" autocomplete="username" required placeholder="Masukkan username">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required placeholder="Masukkan password">
        </div>
        <button class="btn primary" type="submit">Masuk</button>
        <p class="count" role="status" id="pesan-akun"><?= teks($pesan) ?></p>
      </form>

      <p class="switch"> <strong></strong> <strong></strong></p>
      <p class="switch">Belum punya akun? <a href="register.php">Registrasi</a></p>
    </div>
  </div>
</body>
</html>