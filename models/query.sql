-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: sibk
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `guru_bk`
--

DROP TABLE IF EXISTS `guru_bk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guru_bk` (
  `id_gurubk` int(10) NOT NULL AUTO_INCREMENT,
  `nidn` char(32) NOT NULL,
  `username` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `jenis_kelamin` varchar(50) NOT NULL,
  `no_telp` char(32) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_gurubk`),
  UNIQUE KEY `nidn` (`nidn`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru_bk`
--

LOCK TABLES `guru_bk` WRITE;
/*!40000 ALTER TABLE `guru_bk` DISABLE KEYS */;
INSERT INTO `guru_bk` VALUES (1,'5520123057','mhdhsbyy','Muhammad Hasby','Ash Shiddiqie','mhdhsbyy@gmail.com','$2y$12$259MZBStJY2oPXKHU8.kMOPyrLbf.EItqyEyVHaivUb9CTJpyWO2m',NULL,'Laki - Laki','085294644147','Warungkondang, Cianjur','2026-06-18 01:47:25','2026-06-18 01:58:14'),(2,'123456789','admin','Guru','BK','admin@gmail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC3HmXbr5C6GyBqS56W',NULL,'Laki-laki','08123456789','Cianjur','2026-06-18 01:55:04','2026-06-18 01:55:04');
/*!40000 ALTER TABLE `guru_bk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `konseling`
--

DROP TABLE IF EXISTS `konseling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `konseling` (
  `id_konseling` int(10) NOT NULL AUTO_INCREMENT,
  `tanggal_konseling` date NOT NULL,
  `jenis_konseling` enum('individu','kelompok') NOT NULL DEFAULT 'individu',
  `kasus` varchar(255) NOT NULL,
  `teknik_yang_digunakan` varchar(255) DEFAULT NULL,
  `hasil_kesimpulan` varchar(255) DEFAULT NULL,
  `rencana_tindak_lanjut` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_konseling`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `konseling`
--

LOCK TABLES `konseling` WRITE;
/*!40000 ALTER TABLE `konseling` DISABLE KEYS */;
INSERT INTO `konseling` VALUES (1,'2026-06-01','individu','Sering terlambat masuk sekolah','Wawancara Individu','Siswa menyadari pentingnya disiplin waktu','Monitoring kehadiran selama 2 minggu','2026-06-18 16:38:45','2026-06-18 16:38:45'),(2,'2026-06-02','individu','Motivasi belajar menurun','Behavioral Counseling','Siswa memiliki target belajar yang lebih jelas','Evaluasi perkembangan akademik','2026-06-18 16:38:45','2026-06-18 16:38:45'),(3,'2026-06-03','kelompok','Konflik antar teman sekelas','Diskusi Kelompok','Peserta memahami pentingnya komunikasi yang baik','Observasi hubungan sosial siswa','2026-06-18 16:38:45','2026-06-18 16:38:45'),(4,'2026-06-04','individu','Kurang percaya diri saat presentasi','REBT','Siswa mampu mengidentifikasi pikiran negatif','Latihan presentasi bertahap','2026-06-18 16:38:45','2026-06-18 16:38:45'),(5,'2026-06-05','individu','Kesulitan mengatur waktu belajar','Problem Solving Counseling','Siswa membuat jadwal belajar yang teratur','Monitoring pelaksanaan jadwal','2026-06-18 16:38:45','2026-06-18 16:38:45'),(6,'2026-06-06','kelompok','Bullying verbal di kelas','Konseling Kelompok','Peserta memahami dampak bullying','Sosialisasi anti bullying','2026-06-18 16:38:45','2026-06-18 16:38:45'),(7,'2026-06-07','individu','Penggunaan gadget berlebihan','Behavior Modification','Siswa bersedia mengurangi penggunaan gadget','Kontrol bersama orang tua','2026-06-18 16:38:45','2026-06-18 16:38:45'),(8,'2026-06-08','individu','Kesulitan beradaptasi di sekolah','Person Centered Counseling','Siswa mulai aktif berinteraksi dengan teman','Pemantauan perkembangan sosial','2026-06-18 16:38:45','2026-06-18 16:38:45'),(9,'2026-06-09','kelompok','Perencanaan karier dan studi lanjut','Bimbingan Kelompok','Peserta memahami pilihan studi lanjutan','Tes minat dan bakat','2026-06-18 16:38:45','2026-06-18 16:38:45'),(10,'2026-06-10','individu','Masalah komunikasi dengan orang tua','Konseling Keluarga','Siswa mampu mengungkapkan pendapat dengan baik','Pertemuan lanjutan dengan orang tua','2026-06-18 16:38:45','2026-06-18 16:38:45'),(11,'2026-06-11','individu','Kurang aktif dalam kegiatan kelas','Wawancara Individu','Siswa mulai memahami pentingnya partisipasi','Pemantauan keaktifan di kelas','2026-06-18 16:41:48','2026-06-18 16:41:48'),(12,'2026-06-12','kelompok','Kesulitan kerja sama dalam kelompok','Diskusi Kelompok','Peserta memahami pentingnya kolaborasi','Praktik kerja kelompok','2026-06-18 16:41:48','2026-06-18 16:41:48'),(13,'2026-06-13','individu','Sering tidak mengerjakan PR','Behavioral Counseling','Siswa berkomitmen menyelesaikan tugas tepat waktu','Evaluasi tugas mingguan','2026-06-18 16:41:48','2026-06-18 16:41:48'),(14,'2026-06-14','individu','Kesulitan memahami mata pelajaran tertentu','Problem Solving Counseling','Siswa menemukan strategi belajar yang sesuai','Pendampingan belajar','2026-06-18 16:41:48','2026-06-18 16:41:48'),(15,'2026-06-15','kelompok','Kurangnya motivasi belajar menjelang ujian','Bimbingan Kelompok','Peserta lebih siap menghadapi ujian','Monitoring hasil belajar','2026-06-18 16:41:48','2026-06-18 16:41:48'),(16,'2026-06-16','individu','Konflik dengan teman dekat','Person Centered Counseling','Siswa mampu mengelola emosi dengan lebih baik','Observasi hubungan sosial','2026-06-18 16:41:48','2026-06-18 16:41:48'),(17,'2026-06-17','individu','Kecemasan saat berbicara di depan umum','REBT','Siswa lebih percaya diri untuk tampil','Latihan public speaking','2026-06-18 16:41:48','2026-06-18 16:41:48'),(18,'2026-06-18','kelompok','Kurang disiplin dalam menjaga kebersihan kelas','Konseling Kelompok','Peserta memahami tanggung jawab bersama','Program piket kelas','2026-06-18 16:41:48','2026-06-18 16:41:48'),(19,'2026-06-19','individu','Sering bermain game hingga larut malam','Behavior Modification','Siswa bersedia mengurangi waktu bermain','Pemantauan bersama orang tua','2026-06-18 16:41:48','2026-06-18 16:41:48'),(20,'2026-06-20','individu','Kesulitan menentukan jurusan kuliah','Konseling Karier','Siswa memahami minat dan bakatnya','Tes minat bakat lanjutan','2026-06-18 16:41:48','2026-06-18 16:41:48'),(21,'2026-06-21','kelompok','Sering keluar pelajaran','Konseling Kelompok','Mengakui kesalahan','Monitoring bertahap','2026-06-21 10:39:42','2026-06-21 10:39:42');
/*!40000 ALTER TABLE `konseling` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `konseling_siswa`
--

DROP TABLE IF EXISTS `konseling_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `konseling_siswa` (
  `id_konseling_siswa` int(10) NOT NULL AUTO_INCREMENT,
  `konseling_id` int(10) NOT NULL,
  `siswa_id` int(10) NOT NULL,
  PRIMARY KEY (`id_konseling_siswa`),
  KEY `fk_detail_konseling` (`konseling_id`),
  KEY `fk_detail_siswa` (`siswa_id`),
  CONSTRAINT `fk_detail_konseling` FOREIGN KEY (`konseling_id`) REFERENCES `konseling` (`id_konseling`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `konseling_siswa`
--

LOCK TABLES `konseling_siswa` WRITE;
/*!40000 ALTER TABLE `konseling_siswa` DISABLE KEYS */;
INSERT INTO `konseling_siswa` VALUES (18,1,2),(19,2,3),(20,3,4),(21,3,5),(22,3,6),(23,4,7),(24,5,8),(25,6,9),(26,6,10),(27,6,11),(28,7,12),(29,8,13),(30,9,14),(31,9,15),(32,9,16),(33,9,17),(37,10,18),(38,11,2),(39,12,3),(40,12,4),(42,13,5),(43,14,6),(44,15,7),(45,15,8),(46,15,9),(47,16,10),(48,17,11),(49,18,12),(50,18,13),(52,19,14),(53,20,15),(54,21,5),(55,21,13),(56,21,18),(57,21,17),(58,21,6);
/*!40000 ALTER TABLE `konseling_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggaran`
--

DROP TABLE IF EXISTS `pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pelanggaran` (
  `id_pelanggaran` int(10) NOT NULL AUTO_INCREMENT,
  `nama_pelanggaran` varchar(100) NOT NULL,
  `poin` int(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_pelanggaran`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggaran`
--

LOCK TABLES `pelanggaran` WRITE;
/*!40000 ALTER TABLE `pelanggaran` DISABLE KEYS */;
INSERT INTO `pelanggaran` VALUES (1,'Terlambat Masuk Sekolah',5,'2026-06-21 11:00:41','2026-06-21 11:58:53'),(2,'Tidak Memakai Seragam Lengkap',5,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(3,'Tidak Memakai Atribut Sekolah',5,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(4,'Tidak Mengikuti Upacara Tanpa Alasan',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(5,'Tidak Mengerjakan Tugas',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(6,'Keluar Kelas Tanpa Izin',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(7,'Membolos Saat Jam Pelajaran',15,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(8,'Membuat Kegaduhan di Kelas',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(9,'Mengganggu Proses Pembelajaran',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(10,'Tidur Saat Pelajaran',5,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(11,'Berkata Kasar kepada Teman',15,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(12,'Berkata Kasar kepada Guru',25,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(13,'Membully Teman Secara Verbal',25,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(14,'Membully Teman Secara Fisik',35,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(15,'Membully Teman Melalui Media Sosial',35,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(16,'Merusak Fasilitas Sekolah',30,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(17,'Mencoret Meja atau Dinding Sekolah',15,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(18,'Membawa Handphone Saat Pelajaran',10,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(19,'Menggunakan Handphone Saat Pelajaran',15,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(20,'Menyontek Saat Ujian',25,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(21,'Berkelahi dengan Teman',30,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(22,'Merokok di Lingkungan Sekolah',35,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(23,'Tidak Menjaga Kebersihan Lingkungan Sekolah',5,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(24,'Tidak Mengikuti Kegiatan Sekolah Tanpa Izin',15,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(25,'Membawa Barang Terlarang',50,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(26,'Memalsukan Tanda Tangan Orang Tua',40,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(27,'Membawa Minuman Keras',75,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(28,'Membawa Senjata Tajam',75,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(29,'Membawa atau Menggunakan Narkoba',100,'2026-06-21 11:00:41','2026-06-21 11:00:41'),(30,'Tindakan Tidak Sopan kepada Guru atau Karyawan',30,'2026-06-21 11:00:41','2026-06-21 11:00:41');
/*!40000 ALTER TABLE `pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perkembangan_siswa`
--

DROP TABLE IF EXISTS `perkembangan_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `perkembangan_siswa` (
  `id_perkembangan` int(10) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(10) NOT NULL,
  `kelas_akhir` varchar(50) NOT NULL,
  `nilai_kerapihan` int(10) DEFAULT 0,
  `nilai_kejujuran` int(10) DEFAULT 0,
  `nilai_disiplin` int(10) DEFAULT 0,
  `nilai_tanggung_jawab` int(10) DEFAULT 0,
  `nilai_toleransi` int(10) DEFAULT 0,
  `nilai_kerjasama` int(10) DEFAULT 0,
  `nilai_sopansantun` int(10) DEFAULT 0,
  `nilai_percayadiri` int(10) DEFAULT 0,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_perkembangan`),
  KEY `fk_perkembangan_siswa` (`siswa_id`),
  CONSTRAINT `fk_perkembangan_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perkembangan_siswa`
--

LOCK TABLES `perkembangan_siswa` WRITE;
/*!40000 ALTER TABLE `perkembangan_siswa` DISABLE KEYS */;
INSERT INTO `perkembangan_siswa` VALUES (12,3,'X - A',85,90,1,85,88,82,95,78,'Siswa rajin dan sopan.','2026-06-21 13:09:46','2026-06-21 13:21:24'),(13,4,'X - A',75,85,1,80,82,78,90,75,'Mulai menunjukkan peningkatan kedisiplinan.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(14,7,'X - C',90,95,1,90,92,88,98,85,'Siswa teladan.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(15,11,'XI - A',80,85,1,82,80,78,88,72,'Perlu bimbingan dalam percaya diri.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(16,14,'XI - B',70,80,1,75,78,72,85,70,'Cukup baik, perlu ditingkatkan disiplinnya.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(17,19,'XII - A',88,90,1,85,86,84,92,80,'Siswa berprestasi dan berkarakter baik.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(18,5,'X - B',78,82,1,80,85,76,88,70,'Cukup baik, rajin mengerjakan tugas.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(19,8,'X - C',65,78,1,72,75,70,82,68,'Perlu motivasi dalam kedisiplinan.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(20,12,'XI - A',92,90,1,86,90,85,95,82,'Siswa aktif dan berprestasi.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(21,16,'XI - C',72,80,1,75,78,74,85,65,'Mulai berkembang, tingkatkan kepercayaan diri.','2026-06-21 13:09:46','2026-06-21 13:22:10'),(22,22,'XII - C',85,82,1,84,82,80,90,78,'Siswa baik dan bertanggung jawab.','2026-06-21 13:09:46','2026-06-21 13:22:10');
/*!40000 ALTER TABLE `perkembangan_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `poin_pelanggaran`
--

DROP TABLE IF EXISTS `poin_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `poin_pelanggaran` (
  `id_poin` int(10) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(10) NOT NULL,
  `pelanggaran_id` int(10) NOT NULL,
  `tanggal_pelanggaran` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_poin`),
  KEY `fk_poin_siswa` (`siswa_id`),
  KEY `fk_poin_pelanggaran` (`pelanggaran_id`),
  CONSTRAINT `fk_poin_pelanggaran` FOREIGN KEY (`pelanggaran_id`) REFERENCES `pelanggaran` (`id_pelanggaran`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_poin_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `poin_pelanggaran`
--

LOCK TABLES `poin_pelanggaran` WRITE;
/*!40000 ALTER TABLE `poin_pelanggaran` DISABLE KEYS */;
INSERT INTO `poin_pelanggaran` VALUES (3,2,10,'2026-06-15','Tugas MTK tidak dikerjakan','2026-06-21 11:25:52','2026-06-21 11:58:09'),(4,2,10,'2026-06-18','Ketiduran saat pelajaran','2026-06-21 11:25:52','2026-06-21 11:25:52'),(6,3,7,'2026-06-08','Bolos jam pelajaran','2026-06-21 11:25:52','2026-06-21 11:25:52'),(7,3,20,'2026-06-14','Terlihat menyontek','2026-06-21 11:25:52','2026-06-21 11:25:52'),(8,4,13,'2026-06-02','Mengejek teman sekelas','2026-06-21 11:25:52','2026-06-21 11:25:52'),(9,4,16,'2026-06-07','Merusak kursi di kelas','2026-06-21 11:25:52','2026-06-21 11:25:52'),(10,4,21,'2026-06-12','Terlibat perkelahian','2026-06-21 11:25:52','2026-06-21 11:25:52'),(11,5,27,'2026-06-01','Kedapatan bawa miras','2026-06-21 11:25:52','2026-06-21 11:25:52'),(12,5,25,'2026-06-10','Kedapatan bawa barang terlarang','2026-06-21 11:25:52','2026-06-21 11:25:52'),(13,2,1,'2026-06-21','Ketahuan terlambat masuk sekolah','2026-06-21 11:53:29','2026-06-21 11:53:29'),(14,2,27,'2026-06-21','','2026-06-21 12:08:55','2026-06-21 12:08:55');
/*!40000 ALTER TABLE `poin_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `siswa` (
  `id_siswa` int(10) NOT NULL AUTO_INCREMENT,
  `gurubk_id` int(10) NOT NULL,
  `nisn` char(32) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jenis_kelamin` varchar(50) NOT NULL,
  `no_telp_ortu` char(32) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `nisn` (`nisn`),
  KEY `fk_siswa_gurubk` (`gurubk_id`),
  CONSTRAINT `fk_siswa_gurubk` FOREIGN KEY (`gurubk_id`) REFERENCES `guru_bk` (`id_gurubk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (2,1,'5520123055','Muhammad Hasby Ash Shiddiqie','X - A','Laki-laki','85294644147','Bandung','2026-06-18 02:07:57','2026-06-21 12:19:25'),(3,1,'202600001','Muhammad Rizky','X - A','Laki-laki','081111111111','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(4,1,'202600002','Siti Nurhaliza','X - A','Perempuan','081111111112','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(5,1,'202600003','Ahmad Fauzan','X - B','Laki-laki','081111111113','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(6,1,'202600004','Dewi Lestari','X - B','Perempuan','081111111114','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(7,1,'202600005','Rizki Maulana','X - C','Laki-laki','081111111115','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(8,1,'202600006','Nur Aisyah','X - C','Perempuan','081111111116','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(9,1,'202600007','Fajar Ramadhan','X - D','Laki-laki','081111111117','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(10,1,'202600008','Intan Permata','X - D','Perempuan','081111111118','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(11,1,'202600009','Mochammad Iqbal','XI - A','Laki-laki','081111111119','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(12,1,'202600010','Putri Maharani','XI - A','Perempuan','081111111120','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(13,1,'202600011','Aldi Saputra','XI - B','Laki-laki','081111111121','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(14,1,'202600012','Nabila Zahra','XI - B','Perempuan','081111111122','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(15,1,'202600013','Raka Pratama','XI - C','Laki-laki','081111111123','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(16,1,'202600014','Salsa Bilqis','XI - C','Perempuan','081111111124','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(17,1,'202600015','Bagas Nugraha','XI - D','Laki-laki','081111111125','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(18,1,'202600016','Aulia Rahman','XI - D','Perempuan','081111111126','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(19,1,'202600017','Dimas Saputra','XII - A','Laki-laki','081111111127','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(20,1,'202600018','Tiara Anjani','XII - A','Perempuan','081111111128','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38'),(22,1,'202600020','Syifa Nuraini','XII - C','Perempuan','081111111130','Cianjur','2026-06-18 02:09:38','2026-06-18 02:09:38');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sibk'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-21 20:22:23

-- Add foto column to guru_bk for profile picture
ALTER TABLE `guru_bk` ADD COLUMN `foto` varchar(255) DEFAULT NULL AFTER `password`;
