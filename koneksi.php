<?php
session_start();

// Pengaturan MySQL lokal di Laragon
$db = mysqli_connect('127.0.0.1', 'root', '', 'PBLIF1-MA08.2');
mysqli_set_charset($db, 'utf8mb4');

// Tanda ? pada SQL diganti dengan nilai yang dikirim secara terpisah.
function query($sql, $nilai = []) {
    global $db;
    $perintah = mysqli_prepare($db, $sql);
    mysqli_stmt_execute($perintah, $nilai);
    return mysqli_stmt_get_result($perintah);
}

// Amankan teks sebelum ditampilkan di halaman.
function teks($isi) {
    return htmlspecialchars($isi ?? '', ENT_QUOTES, 'UTF-8');
}

function pindah($halaman) {
    header("Location: $halaman.php");
    exit;
}

function cekPeran($peran) {
    if (($_SESSION['peran'] ?? '') != $peran) {
        pindah('login');
    }
}

// Token memastikan formulir berasal dari sesi yang sama.
$_SESSION['token'] ??= bin2hex(random_bytes(24));
$token = $_SESSION['token'];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['token'] ?? '') !== $token) {
    exit('Formulir kedaluwarsa. Muat ulang halaman.');
}
