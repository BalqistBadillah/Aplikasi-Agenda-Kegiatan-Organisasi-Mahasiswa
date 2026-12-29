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

// Contoh tampilan tanggal: 3 Okt 2026
function tanggalIndo($tanggal) {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
              'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $waktu = strtotime($tanggal);
    return date('j', $waktu) . ' ' . $bulan[date('n', $waktu)] . ' ' . date('Y', $waktu);
}

// Jam pada dashboard dan jadwal ditulis seperti 09.30.
function jam($waktu) {
    return date('H.i', strtotime($waktu));
}
const STATUS_AGENDA = ['Direncanakan','Berlangsung','Selesai','Batal'];
const KEHADIRAN = ['Belum','Hadir','Tidak Hadir'];
function tanggalValid($nilai) {
    $t = DateTime::createFromFormat('!Y-m-d', $nilai);
    return $t && $t->format('Y-m-d') === $nilai && $nilai >= '1000-01-01';
}
function sukses($halaman) {
    $_SESSION['info'] = isset($_POST['hapus']) ? 'Data berhasil dihapus.' : 'Data berhasil disimpan.';
    pindah($halaman);
}
function info() {
    if (isset($_SESSION['info'])) {
        echo '<p class="count" role="status">'.teks($_SESSION['info']).'</p>';
        unset($_SESSION['info']);
    }
}
