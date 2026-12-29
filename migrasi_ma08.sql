-- Jalankan sekali pada database lama setelah pencadangan.
ALTER TABLE anggota ADD jabatan VARCHAR(50) NOT NULL DEFAULT 'Anggota';
ALTER TABLE agenda ADD id_pic INT NULL, ADD FOREIGN KEY (id_pic) REFERENCES anggota(id),
 MODIFY status ENUM('Terjadwal','Berlangsung','Selesai','Direncanakan','Batal') NOT NULL;
UPDATE agenda SET status='Direncanakan' WHERE status='Terjadwal';
ALTER TABLE agenda MODIFY status ENUM('Direncanakan','Berlangsung','Selesai','Batal') NOT NULL;
CREATE TABLE IF NOT EXISTS peserta_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agenda_id INT NOT NULL,
    anggota_id INT NOT NULL,
    kehadiran ENUM('Belum','Hadir','Tidak Hadir') NOT NULL DEFAULT 'Belum',
    UNIQUE (agenda_id, anggota_id),
    FOREIGN KEY (agenda_id) REFERENCES agenda(id) ON DELETE RESTRICT,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE RESTRICT
);
