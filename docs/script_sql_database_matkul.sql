-- ============================================================================
-- SCRIPT SQL LENGKAP PROYEK AKHIR MANAJEMEN DATABASE CLIENT SERVER (PLMKB502)
-- Database : if0_43529027_matkul
-- Kelompok : Kelompok 3 (API Mata Kuliah Prodi TRPL - Politeknik Negeri Medan)
-- Mencakup : Tabel Utama + SKS, 35 Data Kurikulum TRPL, Index, View,
--            Tabel Audit Log + Trigger, dan Stored Procedure ACID Rollback
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

-- ----------------------------------------------------------------------------
-- 1. STRUKTUR TABEL UTAMA: mata_kuliah
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `mata_kuliah`;
CREATE TABLE `mata_kuliah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_matkul` varchar(20) NOT NULL,
  `nama_matkul` varchar(150) NOT NULL,
  `sks` tinyint(2) NOT NULL DEFAULT 2,
  `semester` int(11) NOT NULL,
  `tahun_akademik` varchar(20) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kode_matkul` (`kode_matkul`),
  KEY `idx_semester_matkul` (`semester`),
  KEY `idx_nama_matkul` (`nama_matkul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 2. DATA 35 MATA KULIAH RESMI KURIKULUM TRPL (TA 2026/2027)
-- ----------------------------------------------------------------------------
INSERT INTO `mata_kuliah` (`id`, `kode_matkul`, `nama_matkul`, `sks`, `semester`, `tahun_akademik`) VALUES
(1, 'TRPL101', 'Algoritma dan Pemrograman', 3, 1, '2026/2027'),
(2, 'TRPL102', 'Praktikum Algoritma dan Pemrograman', 2, 1, '2026/2027'),
(3, 'TRPL103', 'Sistem Operasi', 2, 1, '2026/2027'),
(4, 'TRPL104', 'Praktikum Sistem Operasi', 2, 1, '2026/2027'),
(5, 'TRPL105', 'Matematika Diskrit', 3, 1, '2026/2027'),
(6, 'TRPL106', 'Pengantar Teknologi Informasi', 2, 1, '2026/2027'),
(7, 'TRPL107', 'Bahasa Inggris Teknik 1', 2, 1, '2026/2027'),
(8, 'TRPL108', 'Pendidikan Pancasila dan Kewarganegaraan', 2, 1, '2026/2027'),
(9, 'TRPL109', 'Agama dan Etika Profesi', 2, 1, '2026/2027'),
(10, 'TRPL301', 'Pemrograman Web', 3, 3, '2026/2027'),
(11, 'TRPL302', 'Praktikum Pemrograman Web', 2, 3, '2026/2027'),
(12, 'TRPL303', 'Basis Data Lanjut', 3, 3, '2026/2027'),
(13, 'TRPL304', 'Praktikum Basis Data Lanjut', 2, 3, '2026/2027'),
(14, 'TRPL305', 'Pemrograman Berorientasi Objek', 3, 3, '2026/2027'),
(15, 'TRPL306', 'Praktikum Pemrograman Berorientasi Objek', 2, 3, '2026/2027'),
(16, 'TRPL307', 'Analisis dan Desain Perangkat Lunak', 3, 3, '2026/2027'),
(17, 'TRPL308', 'Jaringan Komputer', 2, 3, '2026/2027'),
(18, 'TRPL309', 'Praktikum Jaringan Komputer', 2, 3, '2026/2027'),
(19, 'TRPL501', 'Manajemen Database Client Server', 3, 5, '2026/2027'),
(20, 'TRPL502', 'Pemrograman Perangkat Bergerak', 3, 5, '2026/2027'),
(21, 'TRPL503', 'Praktikum Pemrograman Perangkat Bergerak', 2, 5, '2026/2027'),
(22, 'TRPL504', 'Rekayasa Kebutuhan Perangkat Lunak', 3, 5, '2026/2027'),
(23, 'TRPL505', 'Pengujian dan Penjaminan Mutu Perangkat Lunak', 3, 5, '2026/2027'),
(24, 'TRPL506', 'Keamanan Perangkat Lunak', 3, 5, '2026/2027'),
(25, 'TRPL507', 'Manajemen Proyek Perangkat Lunak', 2, 5, '2026/2027'),
(26, 'TRPL508', 'Interaksi Manusia dan Komputer', 2, 5, '2026/2027'),
(27, 'TRPL701', 'Arsitektur Enterprise dan Microservices', 3, 7, '2026/2027'),
(28, 'TRPL702', 'Komputasi Awan dan DevOps', 3, 7, '2026/2027'),
(29, 'TRPL703', 'Kecerdasan Buatan Terapan', 3, 7, '2026/2027'),
(30, 'TRPL704', 'Metodologi Penelitian Terapan', 2, 7, '2026/2027'),
(31, 'TRPL705', 'Kewirausahaan Teknologi Digital', 2, 7, '2026/2027'),
(32, 'TRPL706', 'Kapita Selekta Rekayasa Perangkat Lunak', 2, 7, '2026/2027'),
(33, 'TRPL707', 'Pra-Tugas Akhir', 2, 7, '2026/2027'),
(34, 'TRPL708', 'Etika dan Hukum Siber', 2, 7, '2026/2027'),
(35, 'TRPL710', 'Sistem Terdistribusi', 3, 7, '2026/2027');

-- ----------------------------------------------------------------------------
-- 3. OBJEK DATABASE 1: VIEW REKAPITULASI MATA KULIAH & TOTAL SKS PER SEMESTER
-- ----------------------------------------------------------------------------
DROP VIEW IF EXISTS `v_rekap_matkul_semester`;
CREATE VIEW `v_rekap_matkul_semester` AS
SELECT 
    `semester`,
    `tahun_akademik`,
    COUNT(*) AS `jumlah_matkul`,
    SUM(`sks`) AS `total_sks`
FROM `mata_kuliah`
GROUP BY `semester`, `tahun_akademik`
ORDER BY `semester` ASC;

-- ----------------------------------------------------------------------------
-- 4. OBJEK DATABASE 2: TABEL AUDIT LOG & TRIGGER OTOMATIS
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `log_aktivitas_matkul`;
CREATE TABLE `log_aktivitas_matkul` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `aksi` varchar(20) NOT NULL,
  `kode_matkul` varchar(20) NOT NULL,
  `nama_matkul` varchar(150) NOT NULL,
  `sks` tinyint(2) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DELIMITER $$

DROP TRIGGER IF EXISTS `trg_after_insert_matkul`$$
CREATE TRIGGER `trg_after_insert_matkul`
AFTER INSERT ON `mata_kuliah`
FOR EACH ROW
BEGIN
    INSERT INTO `log_aktivitas_matkul` (`aksi`, `kode_matkul`, `nama_matkul`, `sks`)
    VALUES ('INSERT', NEW.`kode_matkul`, NEW.`nama_matkul`, NEW.`sks`);
END$$

DROP TRIGGER IF EXISTS `trg_after_update_matkul`$$
CREATE TRIGGER `trg_after_update_matkul`
AFTER UPDATE ON `mata_kuliah`
FOR EACH ROW
BEGIN
    INSERT INTO `log_aktivitas_matkul` (`aksi`, `kode_matkul`, `nama_matkul`, `sks`)
    VALUES ('UPDATE', NEW.`kode_matkul`, NEW.`nama_matkul`, NEW.`sks`);
END$$

DROP TRIGGER IF EXISTS `trg_after_delete_matkul`$$
CREATE TRIGGER `trg_after_delete_matkul`
AFTER DELETE ON `mata_kuliah`
FOR EACH ROW
BEGIN
    INSERT INTO `log_aktivitas_matkul` (`aksi`, `kode_matkul`, `nama_matkul`, `sks`)
    VALUES ('DELETE', OLD.`kode_matkul`, OLD.`nama_matkul`, OLD.`sks`);
END$$

-- ----------------------------------------------------------------------------
-- 5. OBJEK DATABASE 3: STORED PROCEDURE DENGAN TRANSAKSI ACID & ROLLBACK
-- ----------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_tambah_matkul_aman`$$
CREATE PROCEDURE `sp_tambah_matkul_aman`(
    IN `p_kode` VARCHAR(20),
    IN `p_nama` VARCHAR(150),
    IN `p_sks` TINYINT,
    IN `p_semester` INT,
    IN `p_tahun` VARCHAR(20)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi gagal dan otomatis di-ROLLBACK oleh server';
    END;

    START TRANSACTION;
        INSERT INTO `mata_kuliah` (`kode_matkul`, `nama_matkul`, `sks`, `semester`, `tahun_akademik`, `created_at`, `updated_at`)
        VALUES (UPPER(`p_kode`), `p_nama`, `p_sks`, `p_semester`, `p_tahun`, NOW(), NOW());
    COMMIT;
END$$

DELIMITER ;

COMMIT;