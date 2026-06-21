CREATE DATABASE IF NOT EXISTS sibk;
USE sibk;

-- =========================
-- TABEL GURU BK
-- =========================
CREATE TABLE guru_bk (
    id_gurubk INT(10) AUTO_INCREMENT PRIMARY KEY,
    nidn CHAR(32) NOT NULL UNIQUE,
    username VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(50) NOT NULL,
    no_telp CHAR(32),
    alamat VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =========================
-- TABEL SISWA
-- =========================
CREATE TABLE siswa (
    id_siswa INT(10) AUTO_INCREMENT PRIMARY KEY,
    gurubk_id INT(10) NOT NULL,
    nisn CHAR(32) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    jenis_kelamin VARCHAR(50) NOT NULL,
    no_telp_ortu CHAR(32),
    alamat VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_siswa_gurubk
        FOREIGN KEY (gurubk_id)
        REFERENCES guru_bk(id_gurubk)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- =========================
-- TABEL MASTER PELANGGARAN
-- =========================
CREATE TABLE pelanggaran (
    id_pelanggaran INT(10) AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggaran VARCHAR(100) NOT NULL,
    poin INT(10) NOT NULL,
    sanksi VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =========================
-- TABEL POIN PELANGGARAN / RIWAYAT PELANGGARAN SISWA
-- =========================
CREATE TABLE poin_pelanggaran (
    id_poin INT(10) AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT(10) NOT NULL,
    pelanggaran_id INT(10) NOT NULL,
    tanggal_pelanggaran DATE NOT NULL,
    keterangan VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_poin_siswa
        FOREIGN KEY (siswa_id)
        REFERENCES siswa(id_siswa)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_poin_pelanggaran
        FOREIGN KEY (pelanggaran_id)
        REFERENCES pelanggaran(id_pelanggaran)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- =========================
-- TABEL KONSELING
-- =========================
CREATE TABLE konseling (
    id_konseling INT(10) AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT(10) NOT NULL,
    tanggal_konseling DATE NOT NULL,
    kasus VARCHAR(255) NOT NULL,
    teknik_yang_digunakan VARCHAR(255),
    hasil_kesimpulan VARCHAR(255),
    rencana_tindak_lanjut VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_konseling_siswa
        FOREIGN KEY (siswa_id)
        REFERENCES siswa(id_siswa)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- =========================
-- TABEL PERKEMBANGAN SISWA
-- =========================
CREATE TABLE perkembangan_siswa (
    id_perkembangan INT(10) AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT(10) NOT NULL,
    kelas_akhir VARCHAR(50) NOT NULL,
    nilai_kerapihan INT(10) DEFAULT 0,
    nilai_kejujuran INT(10) DEFAULT 0,
    nilai_disiplin INT(10) DEFAULT 0,
    nilai_tanggung_jawab INT(10) DEFAULT 0,
    nilai_toleransi INT(10) DEFAULT 0,
    nilai_kerjasama INT(10) DEFAULT 0,
    nilai_sopansantun INT(10) DEFAULT 0,
    nilai_percayadiri INT(10) DEFAULT 0,
    keterangan VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_perkembangan_siswa
        FOREIGN KEY (siswa_id)
        REFERENCES siswa(id_siswa)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-------------------------- UPDATE ERD -----------------------

DROP TABLE IF EXISTS konseling_siswa;
DROP TABLE IF EXISTS konseling;

CREATE TABLE konseling (
    id_konseling INT(10) AUTO_INCREMENT PRIMARY KEY,
    tanggal_konseling DATE NOT NULL,
    jenis_konseling ENUM('individu', 'kelompok') NOT NULL DEFAULT 'individu',
    kasus VARCHAR(255) NOT NULL,
    teknik_yang_digunakan VARCHAR(255),
    hasil_kesimpulan VARCHAR(255),
    rencana_tindak_lanjut VARCHAR(255),
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE konseling_siswa (
    id_konseling_siswa INT(10) AUTO_INCREMENT PRIMARY KEY,
    konseling_id INT(10) NOT NULL,
    siswa_id INT(10) NOT NULL,

    CONSTRAINT fk_detail_konseling
        FOREIGN KEY (konseling_id)
        REFERENCES konseling(id_konseling)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_detail_siswa
        FOREIGN KEY (siswa_id)
        REFERENCES siswa(id_siswa)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

------------------------------- DATA DUMMY -------------------------------------------

-- DATA DUMMY SISWA

INSERT INTO siswa (
    gurubk_id,
    nisn,
    nama,
    kelas,
    jenis_kelamin,
    no_telp_ortu,
    alamat
)
VALUES

(1,'202600001','Muhammad Rizky','X - A','Laki-laki','081111111111','Cianjur'),
(1,'202600002','Siti Nurhaliza','X - A','Perempuan','081111111112','Cianjur'),
(1,'202600003','Ahmad Fauzan','X - B','Laki-laki','081111111113','Cianjur'),
(1,'202600004','Dewi Lestari','X - B','Perempuan','081111111114','Cianjur'),
(1,'202600005','Rizki Maulana','X - C','Laki-laki','081111111115','Cianjur'),

(1,'202600006','Nur Aisyah','X - C','Perempuan','081111111116','Cianjur'),
(1,'202600007','Fajar Ramadhan','X - D','Laki-laki','081111111117','Cianjur'),
(1,'202600008','Intan Permata','X - D','Perempuan','081111111118','Cianjur'),
(1,'202600009','Mochammad Iqbal','XI - A','Laki-laki','081111111119','Cianjur'),
(1,'202600010','Putri Maharani','XI - A','Perempuan','081111111120','Cianjur'),

(1,'202600011','Aldi Saputra','XI - B','Laki-laki','081111111121','Cianjur'),
(1,'202600012','Nabila Zahra','XI - B','Perempuan','081111111122','Cianjur'),
(1,'202600013','Raka Pratama','XI - C','Laki-laki','081111111123','Cianjur'),
(1,'202600014','Salsa Bilqis','XI - C','Perempuan','081111111124','Cianjur'),
(1,'202600015','Bagas Nugraha','XI - D','Laki-laki','081111111125','Cianjur'),

(1,'202600016','Aulia Rahman','XI - D','Perempuan','081111111126','Cianjur'),
(1,'202600017','Dimas Saputra','XII - A','Laki-laki','081111111127','Cianjur'),
(1,'202600018','Tiara Anjani','XII - A','Perempuan','081111111128','Cianjur'),
(1,'202600019','Farhan Akbar','XII - B','Laki-laki','081111111129','Cianjur'),
(1,'202600020','Syifa Nuraini','XII - C','Perempuan','081111111130','Cianjur');

-- RESET DATA KONSELING

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM konseling_siswa;
DELETE FROM konseling;

ALTER TABLE konseling_siswa AUTO_INCREMENT = 1;
ALTER TABLE konseling AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- DATA DUMMY KONSELING_SISWA

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 1, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 2, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 1;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 3, id_siswa FROM siswa ORDER BY id_siswa LIMIT 3 OFFSET 2;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 4, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 5;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 5, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 6;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 6, id_siswa FROM siswa ORDER BY id_siswa LIMIT 3 OFFSET 7;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 7, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 10;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 8, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 11;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 9, id_siswa FROM siswa ORDER BY id_siswa LIMIT 4 OFFSET 12;

INSERT INTO konseling_siswa (konseling_id, siswa_id)
SELECT 10, id_siswa FROM siswa ORDER BY id_siswa LIMIT 1 OFFSET 16;

-- DATA DUMMY KONSELING

INSERT INTO konseling
(
    tanggal_konseling,
    jenis_konseling,
    kasus,
    teknik_yang_digunakan,
    hasil_kesimpulan,
    rencana_tindak_lanjut
)
VALUES

('2026-06-01','individu',
'Sering terlambat masuk sekolah',
'Wawancara Individu',
'Siswa menyadari pentingnya disiplin waktu',
'Monitoring kehadiran selama 2 minggu'),

('2026-06-02','individu',
'Motivasi belajar menurun',
'Behavioral Counseling',
'Siswa memiliki target belajar yang lebih jelas',
'Evaluasi perkembangan akademik'),

('2026-06-03','kelompok',
'Konflik antar teman sekelas',
'Diskusi Kelompok',
'Peserta memahami pentingnya komunikasi yang baik',
'Observasi hubungan sosial siswa'),

('2026-06-04','individu',
'Kurang percaya diri saat presentasi',
'REBT',
'Siswa mampu mengidentifikasi pikiran negatif',
'Latihan presentasi bertahap'),

('2026-06-05','individu',
'Kesulitan mengatur waktu belajar',
'Problem Solving Counseling',
'Siswa membuat jadwal belajar yang teratur',
'Monitoring pelaksanaan jadwal'),

('2026-06-06','kelompok',
'Bullying verbal di kelas',
'Konseling Kelompok',
'Peserta memahami dampak bullying',
'Sosialisasi anti bullying'),

('2026-06-07','individu',
'Penggunaan gadget berlebihan',
'Behavior Modification',
'Siswa bersedia mengurangi penggunaan gadget',
'Kontrol bersama orang tua'),

('2026-06-08','individu',
'Kesulitan beradaptasi di sekolah',
'Person Centered Counseling',
'Siswa mulai aktif berinteraksi dengan teman',
'Pemantauan perkembangan sosial'),

('2026-06-09','kelompok',
'Perencanaan karier dan studi lanjut',
'Bimbingan Kelompok',
'Peserta memahami pilihan studi lanjutan',
'Tes minat dan bakat'),

('2026-06-10','individu',
'Masalah komunikasi dengan orang tua',
'Konseling Keluarga',
'Siswa mampu mengungkapkan pendapat dengan baik',
'Pertemuan lanjutan dengan orang tua');