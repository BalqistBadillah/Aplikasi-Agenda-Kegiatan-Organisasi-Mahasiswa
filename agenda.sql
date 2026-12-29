CREATE DATABASE IF NOT EXISTS `PBLIF1-MA08.2` CHARACTER SET utf8mb4;
USE `PBLIF1-MA08.2`;

CREATE TABLE IF NOT EXISTS akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(60) UNIQUE NOT NULL,
    sandi VARCHAR(255) NOT NULL,
    peran ENUM('anggota','pengurus') NOT NULL DEFAULT 'anggota'
);

CREATE TABLE IF NOT EXISTS anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL DEFAULT 'Anggota',
    prodi VARCHAR(100) NOT NULL,
    telepon VARCHAR(25) NOT NULL,
    email VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) UNIQUE NOT NULL,
    ket TEXT
);

CREATE TABLE IF NOT EXISTS agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kategori_id INT NOT NULL,
    tanggal DATE NOT NULL,
    mulai TIME NOT NULL,
    selesai TIME NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    id_pic INT,
    FOREIGN KEY (id_pic) REFERENCES anggota(id),
    pj VARCHAR(100) NOT NULL,
    peserta TEXT,
    status ENUM('Direncanakan','Berlangsung','Selesai','Batal') NOT NULL,
    ket TEXT,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id),
    CHECK (selesai > mulai)
);

CREATE TABLE IF NOT EXISTS peserta_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agenda_id INT NOT NULL,
    anggota_id INT NOT NULL,
    kehadiran ENUM('Belum','Hadir','Tidak Hadir') NOT NULL DEFAULT 'Belum',
    UNIQUE (agenda_id, anggota_id),
    FOREIGN KEY (agenda_id) REFERENCES agenda(id) ON DELETE RESTRICT,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE RESTRICT
);

-- Contoh untuk latihan lokal. Impor pertama kali saja.
INSERT INTO akun (nama, username, sandi, peran)
VALUES ('Balqist Badillah','pengurus','$2y$10$vGu2fzJr7mZh/mH5dbbn5ueUK924AJ4ogNd.5Ly3uQv56B7E/UV5.','pengurus');

INSERT INTO kategori (id,nama,ket) VALUES
(1,'Rapat','Koordinasi, perencanaan, dan evaluasi pengurus.'),
(2,'Seminar','Diskusi dan pemaparan materi bersama narasumber.'),
(3,'Pelatihan','Pengembangan keterampilan anggota organisasi.'),
(4,'Pengabdian','Kegiatan sosial dan pelayanan kepada masyarakat.');

INSERT INTO agenda (nama,kategori_id,tanggal,mulai,selesai,lokasi,pj,status) VALUES
('Rapat kerja pengurus',1,'2026-10-03','09:00','11:00','Ruang BEM','Pengurus','Selesai'),
('Seminar kepemimpinan',2,'2026-10-10','09:00','12:00','Aula Fakultas','Pengurus','Selesai'),
('Pelatihan desain publikasi',3,'2026-10-18','08:00','12:00','Laboratorium Komputer','Pengurus','Berlangsung'),
('Rapat evaluasi program',1,'2026-10-21','15:00','16:30','Ruang BEM','Pengurus','Direncanakan'),
('Bakti sosial kampus',4,'2026-10-24','08:00','11:00','Belakang Padang','Pengurus','Direncanakan'),
('Seminar persiapan karier',2,'2026-10-28','09:00','12:00','Aula Fakultas','Pengurus','Direncanakan');
