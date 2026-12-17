<?php
require 'koneksi.php';
if (empty($_SESSION['peran'])) {
    pindah('login');
}
pindah($_SESSION['peran'] == 'pengurus' ? 'dashboard' : 'jadwal');
