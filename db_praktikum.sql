CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

DROP TABLE IF EXISTS matakuliah;

CREATE TABLE matakuliah (
    kode_mk         VARCHAR(10)  PRIMARY KEY,
    nama_mk         VARCHAR(100) NOT NULL,
    sks             INT          NOT NULL CHECK (sks BETWEEN 1 AND 4),
    semester        INT          NOT NULL CHECK (semester BETWEEN 1 AND 8),
    jenis           ENUM('Wajib','Pilihan') NOT NULL DEFAULT 'Wajib',
    dosen_pengampu  VARCHAR(50)  NOT NULL
);

INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu) VALUES
('IF101', 'Pengantar Informatika',        3, 1, 'Wajib',   'Dr. Budi Santoso, M.Kom.'),
('IF102', 'Matematika Dasar',             3, 1, 'Wajib',   'Siti Aminah, M.Si.'),
('IF103', 'Algoritma dan Pemrograman',   4, 1, 'Wajib',   'Ahmad Fauzi, M.T.'),
('IF301', 'Struktur Data',                4, 3, 'Wajib',   'Rina Marlina, M.Kom.'),
('IF302', 'Basis Data',                    3, 3, 'Wajib',   'Hendra Wijaya, M.T.'),
('IF303', 'Statistika dan Probabilitas',  3, 3, 'Pilihan', 'Dewi Lestari, M.Si.'),
('IF501', 'Pemrograman Web',              3, 5, 'Wajib',   'M. Rizki Pratama, M.Kom.'),
('IF502', 'Pemrograman Mobile',           3, 5, 'Pilihan', 'Lina Kartika, M.T.');

SELECT * FROM matakuliah ;
SELECT SUM(sks) AS total_sks FROM matakuliah;

DROP TABLE IF EXISTS matakuliah;
