-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 04:53 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_alumni_kemakom_fpmipa_upi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_prodi`
--

CREATE TABLE `admin_prodi` (
  `id_admin` int NOT NULL,
  `id_user` int NOT NULL,
  `id_prodi` int NOT NULL,
  `nip_nidn` varchar(30) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `jabatan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_prodi`
--

INSERT INTO `admin_prodi` (`id_admin`, `id_user`, `id_prodi`, `nip_nidn`, `nama_admin`, `jabatan`) VALUES
(1, 1, 1, '198501012010121001', 'Dr. Bayu Gunawan, M.Kom.', 'Kaprodi Pendidikan Ilmu Komputer S1'),
(2, 2, 2, '198602022011011002', 'Dr. Melia Yardani, M.T.', 'Kaprodi Ilmu Komputer S1'),
(3, 3, 3, '198003032008011003', 'Dr. Rara Suryani, M.Kom.', 'Kaprodi Pendidikan Ilmu Komputer S2'),
(4, 4, 4, '198204042009122004', 'Prof. Dr. Sahdan Nawara, M.Si.', 'Kaprodi Ilmu Komputer S2'),
(5, 5, 5, '197805052005011005', 'Prof. Dr. Rahmat Gunawan, M.Pd. ', 'Kaprodi Pendidikan Ilmu Komputer S3');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id_alumni` int NOT NULL,
  `id_user` int NOT NULL,
  `id_prodi` int NOT NULL,
  `id_akt` int NOT NULL,
  `nim` varchar(7) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tahun_lulus` year NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat_domisili` text,
  `status_verif` enum('pending','verified','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id_alumni`, `id_user`, `id_prodi`, `id_akt`, `nim`, `nama_lengkap`, `tahun_lulus`, `no_hp`, `alamat_domisili`, `status_verif`) VALUES
(1, 6, 1, 6, '1801233', 'Nahida Mutiara', 2022, '081aaa765bbb', 'Cimahi Utara, Jawa Barat', 'verified'),
(2, 7, 2, 7, '1802115', 'Jeanice Viranita', 2022, '083ccc931ddd', 'Bandung, Jawa Barat', 'verified'),
(3, 8, 3, 8, '1905143', 'Marva Matheo', 2021, '081eee349fff', 'Jakarta Selatan, DKI Jakarta', 'verified'),
(4, 9, 4, 9, '2010132', 'Karsa Raharja', 2023, '085ggg124hhh', 'Depok, Jawa Barat', 'verified'),
(5, 10, 1, 6, '1807326', 'Bella Utami ', 2022, '089iii152jjj', 'Bogor, Jawa Barat', 'verified'),
(6, 11, 2, 7, '1806723', 'Jekala Pratama', 2022, '087kkk583lll', 'Bekasi, Jawa Barat', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_keahlian`
--

CREATE TABLE `alumni_keahlian` (
  `id_alumni` int NOT NULL,
  `id_keahlian` int NOT NULL,
  `tingkat_mahir` enum('pemula','menengah','mahir','ahli') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `alumni_keahlian`
--

INSERT INTO `alumni_keahlian` (`id_alumni`, `id_keahlian`, `tingkat_mahir`) VALUES
(1, 1, 'mahir'),
(1, 4, 'ahli'),
(2, 1, 'ahli'),
(3, 4, 'mahir'),
(4, 2, 'ahli'),
(5, 3, 'mahir');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_sertifikasi`
--

CREATE TABLE `alumni_sertifikasi` (
  `id_alumni_sertif` int NOT NULL,
  `id_alumni` int NOT NULL,
  `id_sertif` int NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `kode_kredensial` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `alumni_sertifikasi`
--

INSERT INTO `alumni_sertifikasi` (`id_alumni_sertif`, `id_alumni`, `id_sertif`, `tanggal_terbit`, `tanggal_kadaluarsa`, `kode_kredensial`) VALUES
(1, 1, 3, '2023-11-01', NULL, 'SERDIK-2023-88912'),
(2, 2, 1, '2023-05-15', '2028-05-15', 'ORA-OCA-99231'),
(3, 3, 4, '2024-01-10', NULL, 'GDA-2024-77412'),
(4, 4, 2, '2024-06-12', '2027-06-12', 'AWS-SAA-55109'),
(5, 5, 5, '2024-07-01', '2027-07-01', 'ECC-CEH-33490');

-- --------------------------------------------------------

--
-- Table structure for table `angkatan`
--

CREATE TABLE `angkatan` (
  `id_akt` int NOT NULL,
  `id_prodi` int NOT NULL,
  `tahun_akt` year NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `angkatan`
--

INSERT INTO `angkatan` (`id_akt`, `id_prodi`, `tahun_akt`) VALUES
(6, 1, 2018),
(7, 2, 2018),
(8, 1, 2019),
(9, 2, 2020),
(10, 1, 2022);

-- --------------------------------------------------------

--
-- Table structure for table `instansi`
--

CREATE TABLE `instansi` (
  `id_instansi` int NOT NULL,
  `nama_instansi` varchar(100) NOT NULL,
  `sektor` varchar(50) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `situs_web` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instansi`
--

INSERT INTO `instansi` (`id_instansi`, `nama_instansi`, `sektor`, `kota`, `provinsi`, `situs_web`) VALUES
(1, 'PT Telkom Indonesia (Persero) Tbk', 'Telekomunikasi & IT', 'Bandung', 'Jawa Barat', 'https://telkom.co.id'),
(2, 'PT GoTo Gojek Tokopedia Tbk', 'Teknologi Digital', 'Jakarta', 'DKI Jakarta', 'https://gotocompany.com'),
(3, 'SMAN 3 Bandung', 'Pendidikan Menengah', 'Bandung', 'Jawa Barat', 'https://sman3bdg.sch.id'),
(4, 'PT Bank Rakyat Indonesia (Persero) Tbk', 'Perbankan & Fintech', 'Jakarta', 'DKI Jakarta', 'https://bri.co.id'),
(5, 'Dinas Pendidikan Provinsi Jawa Barat', 'Pemerintahan', 'Bandung', 'Jawa Barat', 'https://disdik.jabarprov.go.id'),
(6, 'PT Bukalapak.com Tbk', 'E-Commerce', 'Jakarta', 'DKI Jakarta', 'https://bukalapak.com');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_tracer_study`
--

CREATE TABLE `jawaban_tracer_study` (
  `id_jwb` int NOT NULL,
  `id_isi` int NOT NULL,
  `id_tanya` int NOT NULL,
  `nilai_jwb` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jawaban_tracer_study`
--

INSERT INTO `jawaban_tracer_study` (`id_jwb`, `id_isi`, `id_tanya`, `nilai_jwb`) VALUES
(1301, 13, 1, 'Bekerja & Melanjutkan Studi'),
(1401, 14, 1, 'Bekerja (Full-Time)'),
(1501, 15, 1, 'Bekerja & Melanjutkan Studi'),
(1601, 16, 1, 'Bekerja (Full-Time)'),
(1701, 17, 1, 'Bekerja (Full-Time)'),
(1801, 18, 1, 'Bekerja (Full-Time)'),
(1802, 18, 2, '0'),
(1803, 18, 3, '5 - Sangat Erat'),
(1804, 18, 4, 'Sistem Basis Data & Perencanaan Pembelajaran'),
(1805, 18, 5, 'Perbanyak praktik integrasi AI dalam pembelajaran.'),
(1901, 19, 1, 'Bekerja (Full-Time)'),
(1902, 19, 2, '0'),
(1903, 19, 3, '5 - Sangat Erat'),
(1904, 19, 4, 'Sistem Basis Data & Rekayasa Perangkat Lunak'),
(1905, 19, 5, 'Tambahkan studi kasus cloud database skala besar.'),
(2001, 20, 1, 'Bekerja (Full-Time)'),
(2002, 20, 2, '0'),
(2003, 20, 3, '5 - Sangat Erat'),
(2004, 20, 4, 'Algoritma Pemrograman & Struktur Data'),
(2005, 20, 5, 'Tingkatkan kolaborasi proyek dengan industri.');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id_keahlian` int NOT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `kategori_keahlian` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id_keahlian`, `nama_keahlian`, `kategori_keahlian`) VALUES
(1, 'Database Administration', 'Data & Infrastruktur'),
(2, 'Full-Stack Web Development', 'Rekayasa Perangkat Lunak'),
(3, 'Machine Learning & AI', 'Kecerdasan Buatan'),
(4, 'Pedagogi & Kurikulum Informatika', 'Pendidikan'),
(5, 'UI/UX Product Design', 'Desain Produk'),
(6, 'Cyber Security & Network', 'Keamanan Informasi');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id_keg` int NOT NULL,
  `id_admin` int NOT NULL,
  `judul_keg` varchar(150) NOT NULL,
  `jenis_keg` enum('seminar','workshop','reuni','webinar','lainnya') NOT NULL,
  `tanggal_pelaksanaan` datetime NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kuota` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id_keg`, `id_admin`, `judul_keg`, `jenis_keg`, `tanggal_pelaksanaan`, `lokasi`, `kuota`) VALUES
(1, 1, 'Seminar Karir Alumni PILKOM & ILKOM 2026', 'seminar', '2026-10-15 09:00:00', 'Auditorium FPMIPA UPI', 200),
(2, 2, 'Workshop Optimasi Query & Database Scaling', 'workshop', '2026-10-22 13:00:00', 'Lab Komputer FPMIPA', 60),
(3, 1, 'Temu Kangen & Reuni Akbar Alumni Ilkom UPI', 'reuni', '2026-11-10 08:30:00', 'Gedung Ahmad Sanusi UPI', 300),
(4, 3, 'Webinar Persiapan Studi Lanjut S2/S3 & Beasiswa', 'webinar', '2026-11-25 19:30:00', 'Zoom Meeting', 250),
(5, 2, 'Bootcamp Persiapan Wawancara Teknis IT', 'workshop', '2026-12-05 09:00:00', 'Lab Rekayasa Perangkat Lunak', 50);

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_instansi`
--

CREATE TABLE `kegiatan_instansi` (
  `id_keg` int NOT NULL,
  `id_instansi` int NOT NULL,
  `peran_instansi` enum('sponsor','mitra_pelaksana','narasumber') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kegiatan_instansi`
--

INSERT INTO `kegiatan_instansi` (`id_keg`, `id_instansi`, `peran_instansi`) VALUES
(1, 1, 'sponsor'),
(1, 3, 'narasumber'),
(2, 1, 'mitra_pelaksana'),
(3, 4, 'sponsor'),
(5, 2, 'narasumber');

-- --------------------------------------------------------

--
-- Table structure for table `kontribusi_alumni`
--

CREATE TABLE `kontribusi_alumni` (
  `id_kontribusi` int NOT NULL,
  `id_alumni` int NOT NULL,
  `jenis_kontribusi` enum('donasi_dana','hibah_barang','tenaga_ahli','beasiswa') NOT NULL,
  `nominal` decimal(15,2) DEFAULT '0.00',
  `tanggal_kontribusi` date NOT NULL,
  `keterangan_kontribusi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kontribusi_alumni`
--

INSERT INTO `kontribusi_alumni` (`id_kontribusi`, `id_alumni`, `jenis_kontribusi`, `nominal`, `tanggal_kontribusi`, `keterangan_kontribusi`) VALUES
(1, 1, 'donasi_dana', '1500000.00', '2026-10-10', 'Donasi pendukung acara Seminar Karir Alumni 2026'),
(2, 2, 'tenaga_ahli', '0.00', '2026-10-22', 'Narasumber Workshop Optimasi Query Database'),
(3, 3, 'beasiswa', '3000000.00', '2026-11-01', 'Bantuan dana tugas akhir mahasiswa berprestasi'),
(4, 4, 'hibah_barang', '2500000.00', '2026-11-05', 'Hibah 2 unit router mikrotik untuk lab jaringan'),
(5, 5, 'donasi_dana', '1000000.00', '2026-11-08', 'Kontribusi dana Reuni Akbar Alumni Ilkom UPI');

-- --------------------------------------------------------

--
-- Table structure for table `lamaran_lowongan`
--

CREATE TABLE `lamaran_lowongan` (
  `id_lamaran` int NOT NULL,
  `id_lowongan` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal_daftar` datetime NOT NULL,
  `note_pelamar` text,
  `status_lamaran` enum('terkirim','diproses','diterima','ditolak') DEFAULT 'terkirim'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lamaran_lowongan`
--

INSERT INTO `lamaran_lowongan` (`id_lamaran`, `id_lowongan`, `id_user`, `tanggal_daftar`, `note_pelamar`, `status_lamaran`) VALUES
(605, 5, 6, '2026-11-15 15:30:00', 'Berpengalaman membuat LMS interaktif.', 'diterima'),
(704, 4, 7, '2026-11-11 11:30:00', 'Berpengalaman mengolah big data.', 'diproses'),
(805, 5, 8, '2026-11-16 16:30:00', 'Siap berkontribusi sebagai konsultan.', 'diproses'),
(901, 1, 9, '2026-11-20 12:15:00', 'Tertarik pindah ke Bandung.', 'terkirim'),
(904, 4, 9, '2026-11-12 12:30:00', 'Menguasai Python dan SQL.', 'terkirim'),
(1003, 3, 10, '2026-11-08 08:30:00', 'Alumni Pilkom UPI.', 'diterima'),
(1005, 5, 10, '2026-11-17 09:15:00', 'Terbiasa merancang modul ajar digital.', 'terkirim'),
(1101, 1, 11, '2026-11-01 09:00:00', 'Lulusan Ilkom UPI dengan pengalaman MySQL.', 'diproses'),
(1104, 4, 11, '2026-11-13 13:30:00', 'Siap ditempatkan di Jakarta.', 'terkirim'),
(1202, 2, 12, '2026-11-03 11:00:00', 'Tertarik posisi magang backend.', 'diproses'),
(1203, 3, 12, '2026-11-09 09:30:00', 'Pengalaman PPL di SMA Bandung.', 'diproses'),
(1205, 5, 12, '2026-11-18 10:15:00', 'Menguasai UI/UX Figma.', 'terkirim'),
(1302, 2, 13, '2026-11-04 12:00:00', 'Menguasai PHP dan REST API.', 'diterima'),
(1303, 3, 13, '2026-11-10 10:30:00', 'Minat mengajar kurikulum merdeka.', 'terkirim'),
(1401, 1, 14, '2026-11-02 10:00:00', 'Mahasiswa tingkat akhir siap bekerja.', 'terkirim'),
(1402, 2, 14, '2026-12-09 12:52:13', 'Menguasai PHP dan REST API.', 'diproses'),
(1404, 4, 14, '2026-11-14 14:30:00', 'Skripsi topik Machine Learning.', 'terkirim'),
(1502, 2, 15, '2026-11-06 14:00:00', 'Siap magang semester genap.', 'terkirim'),
(1505, 5, 15, '2026-11-19 11:15:00', 'Tertarik proyek pengembangan media.', 'terkirim'),
(1602, 2, 16, '2026-11-07 15:00:00', 'Berpengalaman dengan Laravel.', 'terkirim');

-- --------------------------------------------------------

--
-- Table structure for table `log_verifikasi_data`
--

CREATE TABLE `log_verifikasi_data` (
  `id_log` int NOT NULL,
  `id_admin` int NOT NULL,
  `id_alumni` int NOT NULL,
  `jenis_data_verif` varchar(50) NOT NULL,
  `status_hasil` enum('disetujui','ditolak','direvisi') NOT NULL,
  `catatan` text,
  `waktu_proses` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_verifikasi_data`
--

INSERT INTO `log_verifikasi_data` (`id_log`, `id_admin`, `id_alumni`, `jenis_data_verif`, `status_hasil`, `catatan`, `waktu_proses`) VALUES
(1, 1, 1, 'Registrasi Akun Alumni', 'disetujui', 'Data kelulusan S1 PILKOM valid.', '2022-08-20 10:00:00'),
(2, 2, 2, 'Registrasi Akun Alumni', 'disetujui', 'Data kelulusan S1 ILKOM valid.', '2022-08-21 11:00:00'),
(3, 1, 3, 'Registrasi Akun Alumni', 'disetujui', 'NIM dan tahun lulus sesuai arsip.', '2023-08-15 09:30:00'),
(4, 2, 4, 'Registrasi Akun Alumni', 'disetujui', 'Terverifikasi oleh admin prodi.', '2024-02-20 14:00:00'),
(5, 1, 5, 'Registrasi Akun Alumni', 'disetujui', 'Data ijazah sesuai.', '2023-08-18 13:15:00'),
(6, 2, 6, 'Registrasi Akun Alumni', 'direvisi', 'Mohon unggah ulang bukti nomor ijazah.', '2024-05-10 15:00:00'),
(7, 1, 1, 'Riwayat Pendidikan Lanjut', 'disetujui', 'SK kelulusan S2 terlampir.', '2025-09-01 08:45:00'),
(8, 2, 2, 'Riwayat Pekerjaan', 'disetujui', 'Surat keterangan kerja PT Telkom valid.', '2022-09-05 10:20:00'),
(9, 1, 3, 'Riwayat Pekerjaan', 'disetujui', 'Data instansi sesuai.', '2023-08-10 11:10:00'),
(10, 2, 4, 'Riwayat Pekerjaan', 'disetujui', 'Terverifikasi', '2024-03-05 16:00:00'),
(11, 1, 5, 'Riwayat Pekerjaan', 'disetujui', 'Terverifikasi', '2023-10-05 09:40:00'),
(12, 1, 1, 'Sertifikasi Kompetensi', 'disetujui', 'Kode kredensial serdik valid.', '2023-11-12 10:00:00'),
(13, 2, 2, 'Sertifikasi Kompetensi', 'disetujui', 'Kredensial Oracle OCA aktif.', '2023-05-20 14:30:00'),
(14, 1, 3, 'Sertifikasi Kompetensi', 'disetujui', 'Sertifikat Google Data Analytics valid.', '2024-01-15 11:20:00'),
(15, 2, 4, 'Sertifikasi Kompetensi', 'disetujui', 'Sertifikat AWS valid.', '2024-06-18 15:45:00'),
(16, 1, 5, 'Sertifikasi Kompetensi', 'ditolak', 'Tanggal terbit tidak terbaca jelas.', '2024-07-02 09:10:00'),
(17, 1, 5, 'Sertifikasi Kompetensi', 'disetujui', 'Dokumen revisi sudah jelas dan valid.', '2024-07-04 10:05:00'),
(18, 2, 6, 'Riwayat Pekerjaan', 'disetujui', 'Sertifikat magang terverifikasi.\'', '2024-12-05 13:20:00'),
(19, 1, 1, 'Pembaruan Alamat Domisili', 'disetujui', 'Pembaruan data profil disetujui.', '2026-01-10 08:30:00'),
(20, 2, 2, 'Pembaruan Nomor Kontak', 'disetujui', 'Nomor aktif terverifikasi.', '2026-02-14 11:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `lowongan`
--

CREATE TABLE `lowongan` (
  `id_lowongan` int NOT NULL,
  `id_mitra` int NOT NULL,
  `judul_posisi` varchar(150) NOT NULL,
  `jenis_lowongan` enum('full_time','part_time','magang','proyek') NOT NULL,
  `lokasi_kerja` varchar(100) NOT NULL,
  `tenggat_daftar` date NOT NULL,
  `status_lowongan` enum('buka','tutup') DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lowongan`
--

INSERT INTO `lowongan` (`id_lowongan`, `id_mitra`, `judul_posisi`, `jenis_lowongan`, `lokasi_kerja`, `tenggat_daftar`, `status_lowongan`) VALUES
(1, 1, 'Database Administrator Junior', 'full_time', 'Bandung', '2026-12-31', 'buka'),
(2, 2, 'Backend Engineer Intern', 'magang', 'Jakarta (Hybrid)', '2026-12-25', 'buka'),
(3, 3, 'Guru Mapel Informatika & Koding', 'full_time', 'Bandung', '2026-12-02', 'buka'),
(4, 4, 'Data Scientist Trainee', 'full_time', 'Jakarta', '2026-12-28', 'buka'),
(5, 5, 'Pengembang Media Pembelajaran Digital', 'proyek', 'Bandung', '2026-12-18', 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `lowongan_keahlian`
--

CREATE TABLE `lowongan_keahlian` (
  `id_lowongan` int NOT NULL,
  `id_keahlian` int NOT NULL,
  `wajib` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lowongan_keahlian`
--

INSERT INTO `lowongan_keahlian` (`id_lowongan`, `id_keahlian`, `wajib`) VALUES
(1, 1, 0),
(1, 6, 1),
(2, 2, 0),
(3, 4, 0),
(4, 3, 0),
(5, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mhs` int NOT NULL,
  `id_user` int NOT NULL,
  `id_prodi` int NOT NULL,
  `id_akt` int NOT NULL,
  `nim` varchar(7) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `semester_aktif` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mhs`, `id_user`, `id_prodi`, `id_akt`, `nim`, `nama_lengkap`, `semester_aktif`) VALUES
(1, 12, 5, 10, '2203456', 'Ara Naratama', 3),
(2, 13, 5, 10, '2209128', 'Raya Mahesa', 3),
(3, 14, 1, 10, '2208417', 'Kevin Prawira', 5),
(4, 15, 2, 10, '2205743', 'Mina Kanamiya', 7),
(5, 16, 3, 10, '2202359', 'Maharani Wijaya', 3);

-- --------------------------------------------------------

--
-- Table structure for table `mentoring_keahlian`
--

CREATE TABLE `mentoring_keahlian` (
  `id_mentoring` int NOT NULL,
  `id_keahlian` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mentoring_keahlian`
--

INSERT INTO `mentoring_keahlian` (`id_mentoring`, `id_keahlian`) VALUES
(2, 1),
(4, 2),
(5, 3),
(1, 4),
(3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id_mitra` int NOT NULL,
  `id_instansi` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `nama_narahubung` varchar(100) NOT NULL,
  `email_kontak` varchar(100) NOT NULL,
  `telpon_kontak` varchar(20) NOT NULL,
  `status_kemitraan` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id_mitra`, `id_instansi`, `id_user`, `nama_narahubung`, `email_kontak`, `telpon_kontak`, `status_kemitraan`) VALUES
(1, 1, 17, 'Reno Trianda', 'hrd@telkom.co.id', '022-4521100', 'aktif'),
(2, 2, 18, 'Clara Kirani ', 'talent@gotocompany.com', '021-5088900', 'aktif'),
(3, 3, NULL, 'Drs. Wahyu Budiman', 'humas@sman3bdg.sch.id', '022-4235154', 'aktif'),
(4, 4, NULL, 'Wawan Darmawan', 'rekrutmen@bri.co.id', '021-5751234', 'aktif'),
(5, 5, NULL, 'Hj. Naima Dewi ', 'sekretariat@disdik.jabarprov.go.id', '022-4264813', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_kegiatan`
--

CREATE TABLE `pendaftaran_kegiatan` (
  `id_daftar` int NOT NULL,
  `id_keg` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal_daftar` datetime NOT NULL,
  `status_kehadiran` enum('terdaftar','hadir','tidak_hadir') DEFAULT 'terdaftar',
  `no_sertif` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran_kegiatan`
--

INSERT INTO `pendaftaran_kegiatan` (`id_daftar`, `id_keg`, `id_user`, `tanggal_daftar`, `status_kehadiran`, `no_sertif`) VALUES
(1, 1, 6, '2026-10-01 08:00:00', 'hadir', 'SERT-SEM-001'),
(2, 1, 7, '2026-10-01 08:15:00', 'hadir', 'SERT-SEM-002'),
(3, 1, 8, '2026-10-02 09:00:00', 'hadir', 'SERT-SEM-003'),
(4, 1, 12, '2026-10-03 10:00:00', 'hadir', 'SERT-SEM-004'),
(5, 1, 13, '2026-10-03 10:30:00', 'hadir', 'SERT-SEM-005'),
(6, 1, 14, '2026-10-04 11:00:00', 'tidak_hadir', NULL),
(7, 2, 9, '2026-10-10 09:00:00', 'hadir', 'SERT-WRK-001'),
(8, 2, 11, '2026-10-11 10:00:00', 'hadir', 'SERT-WRK-002'),
(9, 2, 12, '2026-10-12 11:00:00', 'hadir', 'SERT-WRK-003'),
(10, 2, 14, '2026-10-13 12:00:00', 'hadir', 'SERT-WRK-004'),
(11, 2, 16, '2026-10-14 13:00:00', 'hadir', 'SERT-WRK-005'),
(12, 3, 6, '2026-11-01 08:00:00', 'hadir', NULL),
(13, 3, 7, '2026-11-01 08:30:00', 'hadir', NULL),
(14, 3, 8, '2026-11-02 09:00:00', 'hadir', NULL),
(15, 3, 9, '2026-11-02 09:30:00', 'hadir', NULL),
(16, 3, 10, '2026-11-03 10:00:00', 'hadir', NULL),
(17, 4, 12, '2026-11-20 14:00:00', 'hadir', 'SERT-WEB-001'),
(18, 4, 13, '2026-11-20 14:15:00', 'hadir', 'SERT-WEB-002'),
(19, 5, 14, '2026-12-01 09:00:00', 'hadir', 'SERT-BTC-001'),
(20, 5, 14, '2026-12-01 09:30:00', 'terdaftar', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan_lanjut`
--

CREATE TABLE `pendidikan_lanjut` (
  `id_pend` int NOT NULL,
  `id_alumni` int NOT NULL,
  `jenjang_lanjut` varchar(20) NOT NULL,
  `nama_institusi` varchar(150) NOT NULL,
  `bidang_studi` varchar(100) NOT NULL,
  `tahun_masuk` year NOT NULL,
  `tahun_lulus` year DEFAULT NULL,
  `status_studi` enum('aktif','lulus','cuti') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendidikan_lanjut`
--

INSERT INTO `pendidikan_lanjut` (`id_pend`, `id_alumni`, `jenjang_lanjut`, `nama_institusi`, `bidang_studi`, `tahun_masuk`, `tahun_lulus`, `status_studi`) VALUES
(1, 1, 'S2', 'Universitas Pendidikan Indonesia', 'Pendidikan Ilmu Komputer', 2023, 2025, 'lulus'),
(2, 2, 'S2', 'Institut Teknologi Bandung', 'Informatika', 2023, 2026, 'lulus'),
(3, 5, 'S2', 'Universitas Indonesia', 'Ilmu Komputer', 2024, NULL, 'aktif'),
(4, 6, '', 'Universitas Gadjah Mada', 'Ilmu Komputer', 2024, NULL, 'aktif'),
(5, 3, 'S3', 'Universitas Pendidikan Indonesia', 'Pendidikan Ilmu Komputer', 2025, NULL, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_user` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `pw_hash` varchar(255) NOT NULL,
  `peran` enum('alumni','mahasiswa','admin','mitra') NOT NULL,
  `status_aktif` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_user`, `email`, `pw_hash`, `peran`, `status_aktif`) VALUES
(1, 'admin.cse.s1@upi.edu', '$2y$10$hashadmin01', 'admin', 1),
(2, 'admin.cs.s1@upi.edu', '$2y$10$hashadmin02', 'admin', 1),
(3, 'admin.cse.s2@upi.edu', '$2y$10$hashadmin03', 'admin', 1),
(4, 'admin.cs.s2@upi.edu', '$2y$10$hashadmin04', 'admin', 1),
(5, 'admin.cse.s3@upi.edu', '$2y$10$hashadmin05', 'admin', 1),
(6, 'nahidamutia@gmail.com', '$2y$10$hashalumni01', 'alumni', 1),
(7, 'jeanicevira@gmail.com', '$2y$10$hashalumni02', 'alumni', 1),
(8, 'marvatheo@gmail.com', '$2y$10$hashalumni03', 'alumni', 1),
(9, 'karsaharja@gmail.com', '$2y$10$hashalumni04', 'alumni', 1),
(10, 'bellatami@gmail.com', '$2y$10$hashalumni05', 'alumni', 1),
(11, 'jekalatama@gmail.com', '$2y$10$hashalumni06', 'alumni', 1),
(12, 'aranara@student.upi', '$2y$10$hashmhs01', 'mahasiswa', 1),
(13, 'rayamahen@student.upi', '$2y$10$hashmhs02', 'mahasiswa', 1),
(14, 'kevinwira@stundent.upi', '$2y$10$hashmhs03', 'mahasiswa', 1),
(15, 'minamiya@student.upi', '$2y$10$hashmhs04', 'mahasiswa', 1),
(16, 'raniwijaya@student.upi', '$2y$10$hashmhs05', 'mahasiswa', 1),
(17, 'hrd@telkom.co.id', '$2y$10$hashmitra01', 'mitra', 1),
(18, 'talent@gotocompany.com', '$2y$10$hashmitra02', 'mitra', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pengisian_tracer_study`
--

CREATE TABLE `pengisian_tracer_study` (
  `id_isi` int NOT NULL,
  `id_alumni` int NOT NULL,
  `id_periode` int NOT NULL,
  `waktu_tunggu_bulan` int NOT NULL,
  `kesesuaian_bidang` enum('sangat_sesuai','sesuai','kurang_sesuai','tidak_sesuai') DEFAULT NULL,
  `pendapatan_rentang` varchar(50) DEFAULT NULL,
  `tanggal_submit` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengisian_tracer_study`
--

INSERT INTO `pengisian_tracer_study` (`id_isi`, `id_alumni`, `id_periode`, `waktu_tunggu_bulan`, `kesesuaian_bidang`, `pendapatan_rentang`, `tanggal_submit`) VALUES
(1, 1, 1, 1, 'sangat_sesuai', '5 - 10 Juta', '2022-09-10 09:00:00'),
(2, 2, 1, 2, 'sangat_sesuai', '5 - 10 Juta', '2022-09-12 10:15:00'),
(3, 1, 2, 0, 'sangat_sesuai', '5 - 10 Juta', '2023-09-05 11:20:00'),
(4, 2, 2, 0, 'sangat_sesuai', '10 - 15 Juta', '2023-09-08 14:30:00'),
(5, 3, 2, 2, 'sangat_sesuai', '5 - 10 Juta', '2023-09-15 08:45:00'),
(6, 5, 2, 3, 'sesuai', '5 - 10 Juta', '2023-09-20 16:00:00'),
(7, 1, 3, 0, 'sangat_sesuai', '10 - 15 Juta', '2024-09-03 09:10:00'),
(8, 2, 3, 0, 'sangat_sesuai', '10 - 15 Juta', '2024-09-04 10:25:00'),
(9, 3, 3, 0, 'sangat_sesuai', '5 - 10 Juta', '2024-09-07 13:40:00'),
(10, 4, 3, 1, 'sangat_sesuai', '10 - 15 Juta', '2024-09-11 15:50:00'),
(11, 5, 3, 0, 'sangat_sesuai', '5 - 10 Juta', '2024-09-14 17:05:00'),
(12, 6, 3, 2, 'sesuai', '3 - 5 Juta', '2024-09-19 19:20:00'),
(13, 1, 4, 0, 'sangat_sesuai', '10 - 15 Juta', '2025-09-02 08:30:00'),
(14, 2, 4, 0, 'sangat_sesuai', '> 15 Juta', '2025-09-05 11:15:00'),
(15, 3, 4, 0, 'sangat_sesuai', '10 - 15 Juta', '2025-09-09 14:00:00'),
(16, 4, 4, 0, 'sangat_sesuai', '10 - 15 Juta', '2025-09-12 16:45:00'),
(17, 5, 4, 0, 'sangat_sesuai', '10 - 15 Juta', '2025-09-18 09:50:00'),
(18, 1, 5, 0, 'sangat_sesuai', '> 15 Juta', '2026-09-02 10:00:00'),
(19, 2, 5, 0, 'sangat_sesuai', '> 15 Juta', '2026-09-03 11:30:00'),
(20, 4, 5, 0, 'sangat_sesuai', '> 15 Juta', '2026-09-04 14:15:00');

-- --------------------------------------------------------

--
-- Table structure for table `periode_tracer_study`
--

CREATE TABLE `periode_tracer_study` (
  `id_periode` int NOT NULL,
  `nama_periode` varchar(100) NOT NULL,
  `tahun_survei` year NOT NULL,
  `tanggal_buka` date NOT NULL,
  `tanggal_tutup` date NOT NULL,
  `status_periode` enum('draft','aktif','tutup') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `periode_tracer_study`
--

INSERT INTO `periode_tracer_study` (`id_periode`, `nama_periode`, `tahun_survei`, `tanggal_buka`, `tanggal_tutup`, `status_periode`) VALUES
(1, 'Tracer Study Alumni 2022', 2022, '2022-09-01', '2022-11-30', 'tutup'),
(2, 'Tracer Study Alumni 2023', 2023, '2023-09-01', '2023-11-30', 'tutup'),
(3, 'Tracer Study Alumni 2024', 2024, '2024-09-01', '2024-11-30', 'tutup'),
(4, 'Tracer Study Alumni 2025', 2025, '2025-09-01', '2025-11-30', 'tutup'),
(5, 'Tracer Study Alumni 2026', 2026, '2026-09-01', '2026-11-30', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pertanyaan_tracer_study`
--

CREATE TABLE `pertanyaan_tracer_study` (
  `id_tanya` int NOT NULL,
  `id_periode` int NOT NULL,
  `kode_tanya` varchar(20) NOT NULL,
  `teks_tanya` text NOT NULL,
  `tipe_jwb` enum('teks','pilihan_ganda','angka','skala') NOT NULL,
  `urutan` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pertanyaan_tracer_study`
--

INSERT INTO `pertanyaan_tracer_study` (`id_tanya`, `id_periode`, `kode_tanya`, `teks_tanya`, `tipe_jwb`, `urutan`) VALUES
(1, 5, 'TS01', 'Apa status aktivitas utama Anda saat ini?', 'pilihan_ganda', 1),
(2, 5, 'TS02', 'Berapa bulan waktu tunggu Anda mendapatkan pekerjaan pertama setelah lulus?', 'angka', 2),
(3, 5, 'TS03', 'Seberapa erat hubungan bidang studi PILKOM/ILKOM dengan pekerjaan Anda?', 'skala', 3),
(4, 5, 'TS04', 'Mata kuliah apa yang paling bermanfaat di dunia kerja saat ini?', 'teks', 4),
(5, 5, 'TS05', 'Saran pengembangan kurikulum untuk Prodi FPMIPA UPI:', 'teks', 5);

-- --------------------------------------------------------

--
-- Table structure for table `peserta_mentoring`
--

CREATE TABLE `peserta_mentoring` (
  `id_mentoring` int NOT NULL,
  `id_mhs` int NOT NULL,
  `tanggal_gabung` date NOT NULL,
  `status_peserta` enum('aktif','lulus','mundur') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peserta_mentoring`
--

INSERT INTO `peserta_mentoring` (`id_mentoring`, `id_mhs`, `tanggal_gabung`, `status_peserta`) VALUES
(1, 1, '2026-09-01', 'aktif'),
(1, 2, '2026-09-01', 'aktif'),
(2, 3, '2026-09-10', 'aktif'),
(2, 5, '2026-09-10', 'aktif'),
(3, 4, '2026-10-01', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` int NOT NULL,
  `kode_prodi` varchar(15) NOT NULL,
  `nama_prodi` varchar(100) NOT NULL,
  `jenjang` varchar(10) NOT NULL,
  `fakultas` varchar(50) NOT NULL,
  `akreditasi` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `kode_prodi`, `nama_prodi`, `jenjang`, `fakultas`, `akreditasi`) VALUES
(1, 'CSE-S1', 'Pendidikan Ilmu Komputer', 'Sarjana', 'FPMIPA', 'Unggul'),
(2, 'CS-S1', 'Ilmu Komputer', 'Sarjana', 'FPMIPA', 'Unggul'),
(3, 'CSE-S2', 'Pendidikan Ilmu Komputer', 'Magister', 'FPMIPA', 'Unggul'),
(4, 'CS-S2', 'Ilmu Komputer', 'Magister', 'FPMIPA', 'Unggul'),
(5, 'CSE-S3', 'Pendidikan Ilmu Komputer', 'Doktor', 'FPMIPA', 'Baik');

-- --------------------------------------------------------

--
-- Table structure for table `program_mentoring`
--

CREATE TABLE `program_mentoring` (
  `id_mentoring` int NOT NULL,
  `id_alumni_mentor` int NOT NULL,
  `topik_mentoring` varchar(150) NOT NULL,
  `deskripsi` text,
  `kuota_mentee` int NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `status_program` enum('buka','berjalan','selesai') DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `program_mentoring`
--

INSERT INTO `program_mentoring` (`id_mentoring`, `id_alumni_mentor`, `topik_mentoring`, `deskripsi`, `kuota_mentee`, `tanggal_mulai`, `status_program`) VALUES
(1, 1, 'Persiapan Karir Pendidik Informatika & EdTech', 'Bimbingan penyusunan perangkat ajar dan portofolio EdTech.', 10, '2026-09-01', 'berjalan'),
(2, 2, 'Database Architecture & Backend Engineering', 'Pendalaman desain skema relasional dan optimasi SQL.', 8, '2026-09-10', 'berjalan'),
(3, 3, 'Riset Pendidikan Komputer & Publikasi Jurnal', 'Pendampingan penulisan artikel ilmiah untuk skripsi.', 6, '2026-10-01', 'buka'),
(4, 4, 'Software Engineering di Startup Teknologi', 'Praktik Git workflow, CI/CD, dan code review.', 10, '2026-10-15', 'buka'),
(5, 5, 'Data Analytics untuk Pengambilan Keputusan', 'Pengolahan data menggunakan SQL dan Python.', 8, '2026-11-01', 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi_alumni`
--

CREATE TABLE `rekomendasi_alumni` (
  `id_rekom` int NOT NULL,
  `id_alumni_pemberi` int NOT NULL,
  `id_lamaran` int NOT NULL,
  `isi_rekom` text NOT NULL,
  `tanggal_dibuat` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rekomendasi_alumni`
--

INSERT INTO `rekomendasi_alumni` (`id_rekom`, `id_alumni_pemberi`, `id_lamaran`, `isi_rekom`, `tanggal_dibuat`) VALUES
(1, 2, 1101, 'Memiliki pemahaman kuat pada perancangan basis data relasional.', '2026-11-02 08:00:00'),
(2, 4, 1302, 'Sangat cekatan dalam pengembangan API saat proyek bersama.', '2026-11-05 09:00:00'),
(3, 1, 1003, 'Memiliki kompetensi pedagogik dan penguasaan materi informatika yang baik.', '2026-11-09 10:00:00'),
(4, 1, 1203, 'Menunjukkan performa sangat baik saat praktik mengajar.', '2026-11-10 11:00:00'),
(5, 3, 605, 'Sangat kompeten dalam merancang media pembelajaran berbasis web.', '2026-11-16 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_pekerjaan`
--

CREATE TABLE `riwayat_pekerjaan` (
  `id_kerja` int NOT NULL,
  `id_alumni` int NOT NULL,
  `id_instansi` int NOT NULL,
  `posisi_jabatan` varchar(100) NOT NULL,
  `jenis_pekerjaan` varchar(50) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `masih_bekerja` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `riwayat_pekerjaan`
--

INSERT INTO `riwayat_pekerjaan` (`id_kerja`, `id_alumni`, `id_instansi`, `posisi_jabatan`, `jenis_pekerjaan`, `tanggal_mulai`, `tanggal_selesai`, `masih_bekerja`) VALUES
(1, 1, 3, 'Guru Informatika', 'Tetap', '2022-07-15', NULL, 0),
(2, 2, 1, 'Database Engineer', 'Tetap', '2022-09-01', NULL, 0),
(3, 3, 5, 'Analis Kurikulum Digital', 'Kontrak', '2023-08-01', NULL, 0),
(4, 4, 2, 'Backend Software Engineer', 'Tetap', '2024-03-01', NULL, 0),
(5, 5, 4, 'IT Data Analyst', 'Tetap', '2023-10-01', NULL, 0),
(6, 6, 6, 'Junior QA Engineer', 'Magang', '2024-06-01', '2024-12-01', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sertifikasi`
--

CREATE TABLE `sertifikasi` (
  `id_sertif` int NOT NULL,
  `nama_sertif` varchar(150) NOT NULL,
  `lembaga_penerbit` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sertifikasi`
--

INSERT INTO `sertifikasi` (`id_sertif`, `nama_sertif`, `lembaga_penerbit`) VALUES
(1, 'Oracle Certified Associate (OCA) Database', 'Oracle'),
(2, 'AWS Certified Solutions Architect', 'Amazon Web Services'),
(3, 'Sertifikat Pendidik Profesional Informatika', 'Kemendikbudristek'),
(4, 'Google Data Analytics Professional', 'Google'),
(5, 'Certified Ethical Hacker (CEH)', 'EC-Council');

-- --------------------------------------------------------

--
-- Table structure for table `sesi_mentoring`
--

CREATE TABLE `sesi_mentoring` (
  `id_sesi` int NOT NULL,
  `id_mentoring` int NOT NULL,
  `tanggal_sesi` datetime NOT NULL,
  `ringkasan_materi` text NOT NULL,
  `note_tindak_lanjut` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sesi_mentoring`
--

INSERT INTO `sesi_mentoring` (`id_sesi`, `id_mentoring`, `tanggal_sesi`, `ringkasan_materi`, `note_tindak_lanjut`) VALUES
(1, 1, '2026-09-07 19:00:00', 'Pemetaan kompetensi guru informatika kurikulum nasional.', 'Peserta membuat contoh modul ajar.'),
(2, 1, '2026-09-14 19:00:00', 'Review modul ajar interaktif berbasis web.', 'Revisi alur evaluasi siswa.'),
(3, 2, '2026-09-17 20:00:00', 'Normalisasi 1NF hingga 3NF dan indexing pada MySQL.', 'Latihan studi kasus database alumni.'),
(4, 2, '2026-09-24 20:00:00', 'Analisis EXPLAIN query dan penanganan deadlock.', 'Optimasi 3 query laporan.'),
(5, 3, '2026-10-08 19:30:00', 'Teknik pencarian literatur dan perumusan masalah riset.', 'Draft bab 1 dikumpulkan pekan depan.');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_profil_alumni_lengkap`
-- (See below for the actual view)
--
CREATE TABLE `v_profil_alumni_lengkap` (
`id_alumni` int
,`nim` varchar(7)
,`nama_lengkap` varchar(100)
,`tahun_lulus` year
,`status_verif` enum('pending','verified','rejected')
,`kode_prodi` varchar(15)
,`nama_prodi` varchar(100)
,`email` varchar(100)
,`posisi_jabatan` varchar(100)
,`nama_instansi` varchar(100)
,`sektor` varchar(50)
);

-- --------------------------------------------------------

--
-- Structure for view `v_profil_alumni_lengkap`
--
DROP TABLE IF EXISTS `v_profil_alumni_lengkap`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_profil_alumni_lengkap`  AS SELECT `a`.`id_alumni` AS `id_alumni`, `a`.`nim` AS `nim`, `a`.`nama_lengkap` AS `nama_lengkap`, `a`.`tahun_lulus` AS `tahun_lulus`, `a`.`status_verif` AS `status_verif`, `p`.`kode_prodi` AS `kode_prodi`, `p`.`nama_prodi` AS `nama_prodi`, `u`.`email` AS `email`, `rp`.`posisi_jabatan` AS `posisi_jabatan`, `i`.`nama_instansi` AS `nama_instansi`, `i`.`sektor` AS `sektor` FROM ((((`alumni` `a` join `prodi` `p` on((`a`.`id_prodi` = `p`.`id_prodi`))) join `pengguna` `u` on((`a`.`id_user` = `u`.`id_user`))) left join `riwayat_pekerjaan` `rp` on(((`a`.`id_alumni` = `rp`.`id_alumni`) and (`rp`.`tanggal_selesai` is null)))) left join `instansi` `i` on((`rp`.`id_instansi` = `i`.`id_instansi`)))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_prodi`
--
ALTER TABLE `admin_prodi`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `nip_nidn` (`nip_nidn`),
  ADD KEY `fk_admin_prodi` (`id_prodi`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id_alumni`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `fk_alumni_prodi` (`id_prodi`),
  ADD KEY `fk_alumni_akt` (`id_akt`);

--
-- Indexes for table `alumni_keahlian`
--
ALTER TABLE `alumni_keahlian`
  ADD PRIMARY KEY (`id_alumni`,`id_keahlian`),
  ADD KEY `fk_alkeahlian_keahlian` (`id_keahlian`);

--
-- Indexes for table `alumni_sertifikasi`
--
ALTER TABLE `alumni_sertifikasi`
  ADD PRIMARY KEY (`id_alumni_sertif`),
  ADD UNIQUE KEY `kode_kredensial` (`kode_kredensial`),
  ADD KEY `fk_alsertif_alumni` (`id_alumni`),
  ADD KEY `fk_alsertif_sertif` (`id_sertif`);

--
-- Indexes for table `angkatan`
--
ALTER TABLE `angkatan`
  ADD PRIMARY KEY (`id_akt`),
  ADD KEY `fk_akt_prodi` (`id_prodi`);

--
-- Indexes for table `instansi`
--
ALTER TABLE `instansi`
  ADD PRIMARY KEY (`id_instansi`);

--
-- Indexes for table `jawaban_tracer_study`
--
ALTER TABLE `jawaban_tracer_study`
  ADD PRIMARY KEY (`id_jwb`),
  ADD KEY `fk_jwb_isi` (`id_isi`),
  ADD KEY `fk_jwb_tanya` (`id_tanya`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id_keahlian`),
  ADD UNIQUE KEY `nama_keahlian` (`nama_keahlian`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id_keg`),
  ADD KEY `fk_keg_admin` (`id_admin`);

--
-- Indexes for table `kegiatan_instansi`
--
ALTER TABLE `kegiatan_instansi`
  ADD PRIMARY KEY (`id_keg`,`id_instansi`),
  ADD KEY `fk_kegins_instansi` (`id_instansi`);

--
-- Indexes for table `kontribusi_alumni`
--
ALTER TABLE `kontribusi_alumni`
  ADD PRIMARY KEY (`id_kontribusi`),
  ADD KEY `fk_kontribusi_alumni` (`id_alumni`);

--
-- Indexes for table `lamaran_lowongan`
--
ALTER TABLE `lamaran_lowongan`
  ADD PRIMARY KEY (`id_lamaran`),
  ADD KEY `fk_lamaran_lowongan` (`id_lowongan`),
  ADD KEY `fk_lamaran_user` (`id_user`);

--
-- Indexes for table `log_verifikasi_data`
--
ALTER TABLE `log_verifikasi_data`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `fk_log_admin` (`id_admin`),
  ADD KEY `fk_log_alumni` (`id_alumni`);

--
-- Indexes for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD PRIMARY KEY (`id_lowongan`),
  ADD KEY `fk_lowongan_mitra` (`id_mitra`);

--
-- Indexes for table `lowongan_keahlian`
--
ALTER TABLE `lowongan_keahlian`
  ADD PRIMARY KEY (`id_lowongan`,`id_keahlian`),
  ADD KEY `fk_lowkeahlian_keahlian` (`id_keahlian`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mhs`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `fk_mhs_prodi` (`id_prodi`),
  ADD KEY `fk_mhs_akt` (`id_akt`);

--
-- Indexes for table `mentoring_keahlian`
--
ALTER TABLE `mentoring_keahlian`
  ADD PRIMARY KEY (`id_mentoring`,`id_keahlian`),
  ADD KEY `fk_menkeahlian_keahlian` (`id_keahlian`);

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id_mitra`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD KEY `fk_mitra_instansi` (`id_instansi`);

--
-- Indexes for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  ADD PRIMARY KEY (`id_daftar`),
  ADD UNIQUE KEY `no_sertif` (`no_sertif`),
  ADD KEY `fk_daftar_keg` (`id_keg`),
  ADD KEY `fk_daftar_user` (`id_user`);

--
-- Indexes for table `pendidikan_lanjut`
--
ALTER TABLE `pendidikan_lanjut`
  ADD PRIMARY KEY (`id_pend`),
  ADD KEY `fk_pend_alumni` (`id_alumni`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pengisian_tracer_study`
--
ALTER TABLE `pengisian_tracer_study`
  ADD PRIMARY KEY (`id_isi`),
  ADD KEY `fk_isi_alumni` (`id_alumni`),
  ADD KEY `fk_isi_periode` (`id_periode`);

--
-- Indexes for table `periode_tracer_study`
--
ALTER TABLE `periode_tracer_study`
  ADD PRIMARY KEY (`id_periode`);

--
-- Indexes for table `pertanyaan_tracer_study`
--
ALTER TABLE `pertanyaan_tracer_study`
  ADD PRIMARY KEY (`id_tanya`),
  ADD KEY `fk_tanya_periode` (`id_periode`);

--
-- Indexes for table `peserta_mentoring`
--
ALTER TABLE `peserta_mentoring`
  ADD PRIMARY KEY (`id_mentoring`,`id_mhs`),
  ADD KEY `fk_peserta_mhs` (`id_mhs`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`),
  ADD UNIQUE KEY `kode_prodi` (`kode_prodi`);

--
-- Indexes for table `program_mentoring`
--
ALTER TABLE `program_mentoring`
  ADD PRIMARY KEY (`id_mentoring`),
  ADD KEY `fk_mentoring_alumni` (`id_alumni_mentor`);

--
-- Indexes for table `rekomendasi_alumni`
--
ALTER TABLE `rekomendasi_alumni`
  ADD PRIMARY KEY (`id_rekom`),
  ADD KEY `fk_rekom_alumni` (`id_alumni_pemberi`),
  ADD KEY `fk_rekom_lamaran` (`id_lamaran`);

--
-- Indexes for table `riwayat_pekerjaan`
--
ALTER TABLE `riwayat_pekerjaan`
  ADD PRIMARY KEY (`id_kerja`),
  ADD KEY `fk_kerja_alumni` (`id_alumni`),
  ADD KEY `fk_kerja_instansi` (`id_instansi`);

--
-- Indexes for table `sertifikasi`
--
ALTER TABLE `sertifikasi`
  ADD PRIMARY KEY (`id_sertif`);

--
-- Indexes for table `sesi_mentoring`
--
ALTER TABLE `sesi_mentoring`
  ADD PRIMARY KEY (`id_sesi`),
  ADD KEY `fk_sesi_mentoring` (`id_mentoring`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_prodi`
--
ALTER TABLE `admin_prodi`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id_alumni` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `alumni_sertifikasi`
--
ALTER TABLE `alumni_sertifikasi`
  MODIFY `id_alumni_sertif` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `angkatan`
--
ALTER TABLE `angkatan`
  MODIFY `id_akt` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `instansi`
--
ALTER TABLE `instansi`
  MODIFY `id_instansi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jawaban_tracer_study`
--
ALTER TABLE `jawaban_tracer_study`
  MODIFY `id_jwb` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2006;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id_keahlian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id_keg` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kontribusi_alumni`
--
ALTER TABLE `kontribusi_alumni`
  MODIFY `id_kontribusi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lamaran_lowongan`
--
ALTER TABLE `lamaran_lowongan`
  MODIFY `id_lamaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1603;

--
-- AUTO_INCREMENT for table `log_verifikasi_data`
--
ALTER TABLE `log_verifikasi_data`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `lowongan`
--
ALTER TABLE `lowongan`
  MODIFY `id_lowongan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mhs` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  MODIFY `id_daftar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pendidikan_lanjut`
--
ALTER TABLE `pendidikan_lanjut`
  MODIFY `id_pend` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pengisian_tracer_study`
--
ALTER TABLE `pengisian_tracer_study`
  MODIFY `id_isi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `periode_tracer_study`
--
ALTER TABLE `periode_tracer_study`
  MODIFY `id_periode` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pertanyaan_tracer_study`
--
ALTER TABLE `pertanyaan_tracer_study`
  MODIFY `id_tanya` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `program_mentoring`
--
ALTER TABLE `program_mentoring`
  MODIFY `id_mentoring` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rekomendasi_alumni`
--
ALTER TABLE `rekomendasi_alumni`
  MODIFY `id_rekom` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `riwayat_pekerjaan`
--
ALTER TABLE `riwayat_pekerjaan`
  MODIFY `id_kerja` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sertifikasi`
--
ALTER TABLE `sertifikasi`
  MODIFY `id_sertif` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sesi_mentoring`
--
ALTER TABLE `sesi_mentoring`
  MODIFY `id_sesi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_prodi`
--
ALTER TABLE `admin_prodi`
  ADD CONSTRAINT `fk_admin_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_admin_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `alumni`
--
ALTER TABLE `alumni`
  ADD CONSTRAINT `fk_alumni_akt` FOREIGN KEY (`id_akt`) REFERENCES `angkatan` (`id_akt`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alumni_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alumni_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `alumni_keahlian`
--
ALTER TABLE `alumni_keahlian`
  ADD CONSTRAINT `fk_alkeahlian_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alkeahlian_keahlian` FOREIGN KEY (`id_keahlian`) REFERENCES `keahlian` (`id_keahlian`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `alumni_sertifikasi`
--
ALTER TABLE `alumni_sertifikasi`
  ADD CONSTRAINT `fk_alsertif_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alsertif_sertif` FOREIGN KEY (`id_sertif`) REFERENCES `sertifikasi` (`id_sertif`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `angkatan`
--
ALTER TABLE `angkatan`
  ADD CONSTRAINT `fk_akt_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `jawaban_tracer_study`
--
ALTER TABLE `jawaban_tracer_study`
  ADD CONSTRAINT `fk_jwb_isi` FOREIGN KEY (`id_isi`) REFERENCES `pengisian_tracer_study` (`id_isi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jwb_tanya` FOREIGN KEY (`id_tanya`) REFERENCES `pertanyaan_tracer_study` (`id_tanya`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `fk_keg_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin_prodi` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `kegiatan_instansi`
--
ALTER TABLE `kegiatan_instansi`
  ADD CONSTRAINT `fk_kegins_instansi` FOREIGN KEY (`id_instansi`) REFERENCES `instansi` (`id_instansi`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kegins_keg` FOREIGN KEY (`id_keg`) REFERENCES `kegiatan` (`id_keg`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kontribusi_alumni`
--
ALTER TABLE `kontribusi_alumni`
  ADD CONSTRAINT `fk_kontribusi_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lamaran_lowongan`
--
ALTER TABLE `lamaran_lowongan`
  ADD CONSTRAINT `fk_lamaran_lowongan` FOREIGN KEY (`id_lowongan`) REFERENCES `lowongan` (`id_lowongan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lamaran_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `log_verifikasi_data`
--
ALTER TABLE `log_verifikasi_data`
  ADD CONSTRAINT `fk_log_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin_prodi` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_log_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD CONSTRAINT `fk_lowongan_mitra` FOREIGN KEY (`id_mitra`) REFERENCES `mitra` (`id_mitra`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lowongan_keahlian`
--
ALTER TABLE `lowongan_keahlian`
  ADD CONSTRAINT `fk_lowkeahlian_keahlian` FOREIGN KEY (`id_keahlian`) REFERENCES `keahlian` (`id_keahlian`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lowkeahlian_lowongan` FOREIGN KEY (`id_lowongan`) REFERENCES `lowongan` (`id_lowongan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `fk_mhs_akt` FOREIGN KEY (`id_akt`) REFERENCES `angkatan` (`id_akt`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mhs_prodi` FOREIGN KEY (`id_prodi`) REFERENCES `prodi` (`id_prodi`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mhs_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mentoring_keahlian`
--
ALTER TABLE `mentoring_keahlian`
  ADD CONSTRAINT `fk_menkeahlian_keahlian` FOREIGN KEY (`id_keahlian`) REFERENCES `keahlian` (`id_keahlian`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menkeahlian_mentoring` FOREIGN KEY (`id_mentoring`) REFERENCES `program_mentoring` (`id_mentoring`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mitra`
--
ALTER TABLE `mitra`
  ADD CONSTRAINT `fk_mitra_instansi` FOREIGN KEY (`id_instansi`) REFERENCES `instansi` (`id_instansi`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mitra_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  ADD CONSTRAINT `fk_daftar_keg` FOREIGN KEY (`id_keg`) REFERENCES `kegiatan` (`id_keg`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_daftar_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendidikan_lanjut`
--
ALTER TABLE `pendidikan_lanjut`
  ADD CONSTRAINT `fk_pend_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengisian_tracer_study`
--
ALTER TABLE `pengisian_tracer_study`
  ADD CONSTRAINT `fk_isi_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_isi_periode` FOREIGN KEY (`id_periode`) REFERENCES `periode_tracer_study` (`id_periode`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `pertanyaan_tracer_study`
--
ALTER TABLE `pertanyaan_tracer_study`
  ADD CONSTRAINT `fk_tanya_periode` FOREIGN KEY (`id_periode`) REFERENCES `periode_tracer_study` (`id_periode`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peserta_mentoring`
--
ALTER TABLE `peserta_mentoring`
  ADD CONSTRAINT `fk_peserta_mentoring` FOREIGN KEY (`id_mentoring`) REFERENCES `program_mentoring` (`id_mentoring`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_peserta_mhs` FOREIGN KEY (`id_mhs`) REFERENCES `mahasiswa` (`id_mhs`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `program_mentoring`
--
ALTER TABLE `program_mentoring`
  ADD CONSTRAINT `fk_mentoring_alumni` FOREIGN KEY (`id_alumni_mentor`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rekomendasi_alumni`
--
ALTER TABLE `rekomendasi_alumni`
  ADD CONSTRAINT `fk_rekom_alumni` FOREIGN KEY (`id_alumni_pemberi`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rekom_lamaran` FOREIGN KEY (`id_lamaran`) REFERENCES `lamaran_lowongan` (`id_lamaran`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `riwayat_pekerjaan`
--
ALTER TABLE `riwayat_pekerjaan`
  ADD CONSTRAINT `fk_kerja_alumni` FOREIGN KEY (`id_alumni`) REFERENCES `alumni` (`id_alumni`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kerja_instansi` FOREIGN KEY (`id_instansi`) REFERENCES `instansi` (`id_instansi`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `sesi_mentoring`
--
ALTER TABLE `sesi_mentoring`
  ADD CONSTRAINT `fk_sesi_mentoring` FOREIGN KEY (`id_mentoring`) REFERENCES `program_mentoring` (`id_mentoring`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
