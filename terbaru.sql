-- Database: itbi_monitoring
CREATE DATABASE IF NOT EXISTS itbi_monitoring;
USE itbi_monitoring;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `itbi_monitoring`
--

-- --------------------------------------------------------

--
-- Table structure for table `bimbingan`
--

CREATE TABLE `bimbingan` (
  `id` int(11) NOT NULL,
  `proposal_skripsi_id` int(11) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  `tanggal_bimbingan` date DEFAULT NULL,
  `materi` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `progress` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bimbingan`
--

INSERT INTO `bimbingan` (`id`, `proposal_skripsi_id`, `dosen_id`, `tanggal_bimbingan`, `materi`, `catatan`, `progress`) VALUES
(2, 1, 1, '2026-01-31', 'pengajuan peroposal', 'okee ah', 35),
(3, 1, 1, '2026-01-31', 'oke ', 'selsai', 100),
(4, 1, 1, '2026-01-31', 'oke', 'oke', 100),
(5, 2, 1, '2026-01-31', ' OPTIMASI RUTE TRANSPORTASI PERKOTAAN MENGGUNAKAN ALGORITMA GENETIKA DENGAN MATLAB', 'bguss', 90);

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int(11) NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `gelar` varchar(50) DEFAULT NULL,
  `bidang_keahlian` varchar(100) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `no_induk_pegawai` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `nidn`, `nama`, `gelar`, `bidang_keahlian`, `user_id`, `foto_profil`, `no_telepon`, `email`, `alamat`, `tgl_lahir`, `no_induk_pegawai`) VALUES
(1, '1234567890', 'Dr. Roberto Kaban, M.Kom.', 'Dr. M.kom', 'Web developmen', 4, 'uploads/profil/dosen/1234567890_1769790046.png', '', '', '', '0000-00-00', '');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` char(8) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `program_studi` varchar(50) NOT NULL,
  `semester` int(11) DEFAULT NULL,
  `tahun_masuk` year(4) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `program_studi`, `semester`, `tahun_masuk`, `user_id`, `foto_profil`, `no_telepon`, `email`, `alamat`, `tgl_lahir`) VALUES
(2, '23040089', 'Fathur Rizky', 'Teknik Informatika', 5, '2023', 3, 'uploads/profil/mahasiswa/23040089_1769789452.png', '085763460674', 'fathurrizki@gmail.com', 'medan labuhan', '2004-10-27'),
(3, '22040170', 'silviaz fani pasaribu', 'Teknik Informatika', 7, '2022', 5, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_bimbingan`
--

CREATE TABLE `pengajuan_bimbingan` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  `judul_proposal` varchar(255) NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `catatan_dosen` text DEFAULT NULL,
  `tanggal_ajukan` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_respon` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_bimbingan`
--

INSERT INTO `pengajuan_bimbingan` (`id`, `mahasiswa_id`, `dosen_id`, `judul_proposal`, `alasan`, `status`, `catatan_dosen`, `tanggal_ajukan`, `tanggal_respon`) VALUES
(1, 2, 1, 'PROPOSAL PENGAJUAN KEGIATAN', 'punya keahlian yang sesuai', 'pending', NULL, '2026-01-30 16:55:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `proposal_skripsi`
--

CREATE TABLE `proposal_skripsi` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `dosen_pembimbing_id` int(11) DEFAULT NULL,
  `judul` text NOT NULL,
  `abstrak` text DEFAULT NULL,
  `jenis` enum('proposal','skripsi') NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `tanggal_upload` date DEFAULT NULL,
  `tanggal_acc` date DEFAULT NULL,
  `status` enum('pending','revisi','acc') DEFAULT 'pending',
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proposal_skripsi`
--

INSERT INTO `proposal_skripsi` (`id`, `mahasiswa_id`, `dosen_pembimbing_id`, `judul`, `abstrak`, `jenis`, `file_path`, `tanggal_upload`, `tanggal_acc`, `status`, `catatan`) VALUES
(1, 2, 1, 'PROPOSAL PENGAJUAN KEGIATAN', 'Perkembangan teknologi informasi telah membawa perubahan besar dalam cara manusia bekerja, belajar, dan berinovasi. Di lingkungan perguruan tinggi, kemampuan dalam bidang pemrograman dan desain web menjadi salah satu kompetensi penting yang wajib dimiliki mahasiswa, terutama bagi mereka yang berfokus pada dunia teknologi.', 'proposal', '1769791248_PROPOSAL_PENGAJUAN_KEGIATAN.docx', '2026-01-30', '2026-01-31', 'acc', NULL),
(2, 2, 1, 'OPTIMASI RUTE TRANSPORTASI PERKOTAAN MENGGUNAKAN ALGORITMA GENETIKA DENGAN MATLAB', 'Permasalahan transportasi perkotaan seperti kemacetan, polusi udara, dan inefisiensi waktu tempuh menjadi tantangan utama di berbagai kota besar di dunia. Salah satu solusi untuk mengatasi masalah ini adalah dengan menerapkan optimasi rute transportasi menggunakan pendekatan komputasi cerdas. Penelitian ini bertujuan untuk mengoptimalkan rute transportasi perkotaan dengan memanfaatkan Algoritma Genetika (GA) yang diimplementasikan melalui perangkat lunak MATLAB. Algoritma Genetika dipilih karena kemampuannya dalam menyelesaikan masalah optimasi kompleks dengan pendekatan evolusi yang meniru seleksi alam. Dalam penelitian ini, dilakukan simulasi terhadap beberapa skenario rute transportasi dengan mempertimbangkan variabel jarak, waktu tempuh, dan kepadatan lalu lintas. Hasil penelitian menunjukkan bahwa Algoritma Genetika mampu menghasilkan solusi rute optimal dengan pengurangan jarak tempuh rata-rata sebesar 25% dibandingkan dengan rute konvensional. Selain itu, implementasi menggunakan MATLAB memberikan fleksibilitas dalam pengolahan data dan visualisasi hasil yang interaktif.  \r\n', 'skripsi', '1769835592_OPTIMASI_RUTE_TRANSPORTASI_PERKOTAAN_MENGGUNAKAN_ALGORITMA_GENETIKA_DENGAN_MATLAB.docx', '2026-01-31', '2026-01-31', 'acc', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `status_acc`
--

CREATE TABLE `status_acc` (
  `id` int(11) NOT NULL,
  `proposal_skripsi_id` int(11) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  `status` enum('acc','revisi','pending') NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `komentar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status_acc`
--

INSERT INTO `status_acc` (`id`, `proposal_skripsi_id`, `dosen_id`, `status`, `tanggal`, `komentar`) VALUES
(1, 1, 1, 'acc', '2026-01-31 04:34:30', ''),
(2, 1, 1, 'acc', '2026-01-31 04:56:38', ''),
(3, 1, 1, 'acc', '2026-01-31 04:56:58', 'oke bagus '),
(4, 2, 1, 'acc', '2026-01-31 05:01:37', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-01-30 11:39:00', '2026-01-30 11:39:00'),
(3, '23040089', '$2y$10$S5ToBDv11/teHBxyEFVbouSJnr5DjIZpfqNg3J4T4m2HjN.mocMeW', 'mahasiswa', '2026-01-30 11:42:35', '2026-01-30 11:42:35'),
(4, '1234567890', '$2y$10$OvcpXDFITB6S62MxHd8qievJEOAM.r9xLHwfHrRxFrueDBFGeJ5Y2', 'dosen', '2026-01-30 11:42:58', '2026-01-30 11:42:58'),
(5, '22040170', '$2y$10$5Moerbz4ozcjH.8iIn8oXeyE7qbGxuvB/WfWRQikWnonXqh8vxONO', 'mahasiswa', '2026-01-30 15:59:54', '2026-01-30 15:59:54');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_bimbingan_dosen`
-- (See below for the actual view)
--
CREATE TABLE `vw_bimbingan_dosen` (
`dosen_id` int(11)
,`nama_dosen` varchar(100)
,`total_bimbingan` bigint(21)
,`proposal_dibimbing` bigint(21)
,`skripsi_dibimbing` bigint(21)
,`sudah_acc` bigint(21)
,`perlu_revisi` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_statistik_proposal`
-- (See below for the actual view)
--
CREATE TABLE `vw_statistik_proposal` (
`total_proposal` bigint(21)
,`total_skripsi` bigint(21)
,`total_acc` bigint(21)
,`total_belum_acc` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `vw_bimbingan_dosen`
--
DROP TABLE IF EXISTS `vw_bimbingan_dosen`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_bimbingan_dosen`  AS SELECT `d`.`id` AS `dosen_id`, `d`.`nama` AS `nama_dosen`, count(distinct `ps`.`id`) AS `total_bimbingan`, count(distinct case when `ps`.`jenis` = 'proposal' then `ps`.`id` end) AS `proposal_dibimbing`, count(distinct case when `ps`.`jenis` = 'skripsi' then `ps`.`id` end) AS `skripsi_dibimbing`, count(distinct case when `ps`.`status` = 'acc' then `ps`.`id` end) AS `sudah_acc`, count(distinct case when `ps`.`status` = 'revisi' then `ps`.`id` end) AS `perlu_revisi` FROM (`dosen` `d` left join `proposal_skripsi` `ps` on(`d`.`id` = `ps`.`dosen_pembimbing_id`)) GROUP BY `d`.`id` ;

-- --------------------------------------------------------

--
-- Structure for view `vw_statistik_proposal`
--
DROP TABLE IF EXISTS `vw_statistik_proposal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_statistik_proposal`  AS SELECT count(case when `proposal_skripsi`.`jenis` = 'proposal' then 1 end) AS `total_proposal`, count(case when `proposal_skripsi`.`jenis` = 'skripsi' then 1 end) AS `total_skripsi`, count(case when `proposal_skripsi`.`status` = 'acc' then 1 end) AS `total_acc`, count(case when `proposal_skripsi`.`status` in ('pending','revisi') then 1 end) AS `total_belum_acc` FROM `proposal_skripsi` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bimbingan`
--
ALTER TABLE `bimbingan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_skripsi_id` (`proposal_skripsi_id`),
  ADD KEY `dosen_id` (`dosen_id`),
  ADD KEY `idx_tanggal` (`tanggal_bimbingan`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nidn` (`nidn`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_nidn` (`nidn`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_nim` (`nim`);

--
-- Indexes for table `pengajuan_bimbingan`
--
ALTER TABLE `pengajuan_bimbingan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_mahasiswa` (`mahasiswa_id`),
  ADD KEY `idx_dosen` (`dosen_id`);

--
-- Indexes for table `proposal_skripsi`
--
ALTER TABLE `proposal_skripsi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`),
  ADD KEY `dosen_pembimbing_id` (`dosen_pembimbing_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_jenis` (`jenis`);
ALTER TABLE `proposal_skripsi` ADD FULLTEXT KEY `idx_judul` (`judul`);

--
-- Indexes for table `status_acc`
--
ALTER TABLE `status_acc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_skripsi_id` (`proposal_skripsi_id`),
  ADD KEY `dosen_id` (`dosen_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bimbingan`
--
ALTER TABLE `bimbingan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengajuan_bimbingan`
--
ALTER TABLE `pengajuan_bimbingan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `proposal_skripsi`
--
ALTER TABLE `proposal_skripsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `status_acc`
--
ALTER TABLE `status_acc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bimbingan`
--
ALTER TABLE `bimbingan`
  ADD CONSTRAINT `bimbingan_ibfk_1` FOREIGN KEY (`proposal_skripsi_id`) REFERENCES `proposal_skripsi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bimbingan_ibfk_2` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengajuan_bimbingan`
--
ALTER TABLE `pengajuan_bimbingan`
  ADD CONSTRAINT `pengajuan_bimbingan_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_bimbingan_ibfk_2` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `proposal_skripsi`
--
ALTER TABLE `proposal_skripsi`
  ADD CONSTRAINT `proposal_skripsi_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proposal_skripsi_ibfk_2` FOREIGN KEY (`dosen_pembimbing_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `status_acc`
--
ALTER TABLE `status_acc`
  ADD CONSTRAINT `status_acc_ibfk_1` FOREIGN KEY (`proposal_skripsi_id`) REFERENCES `proposal_skripsi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `status_acc_ibfk_2` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
