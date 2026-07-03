-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Jun 2026 pada 15.19
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gajiptmanu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `gaji_pokok`
--

CREATE TABLE `gaji_pokok` (
  `pendidikan` varchar(10) NOT NULL,
  `gaji_pokok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gaji_pokok`
--

INSERT INTO `gaji_pokok` (`pendidikan`, `gaji_pokok`) VALUES
('S1', 4000000),
('SLTA', 2700000),
('SLTP', 2500000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `pendidikan` varchar(10) DEFAULT NULL,
  `jekel` enum('LK','PR') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`nik`, `nama`, `pendidikan`, `jekel`) VALUES
('20011', 'Q. Syifa', 'S1', 'PR'),
('20012', 'Gophar', 'SLTA', 'LK'),
('203', 'Rina', 'S1', 'PR'),
('204', 'Ahmad', 'SLTP', 'LK'),
('205', 'Budi Santoso', 'SLTA', 'LK'),
('206', 'Siti Aminah', 'S1', 'PR'),
('207', 'Dedi Wijaya', 'SLTP', 'LK'),
('208', 'Dewi Lestari', 'SLTA', 'PR'),
('209', 'Hendra', 'S1', 'LK'),
('210', 'Fitriani', 'SLTA', 'PR');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penggajian`
--

CREATE TABLE `penggajian` (
  `id_penggajian` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `periode` varchar(20) NOT NULL,
  `gaji_pokok_trans` int(11) NOT NULL,
  `tunjangan_keluarga` int(11) NOT NULL,
  `gaji_bersih` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penggajian`
--

INSERT INTO `penggajian` (`id_penggajian`, `nik`, `periode`, `gaji_pokok_trans`, `tunjangan_keluarga`, `gaji_bersih`) VALUES
(1, '20011', 'Mei-2026', 4000000, 400000, 4400000),
(3, '203', 'Mei-2026', 4000000, 400000, 4400000),
(5, '205', 'Mei-2026', 2700000, 540000, 3240000),
(7, '207', 'Mei-2026', 2500000, 500000, 3000000),
(8, '208', 'Mei-2026', 2700000, 270000, 2970000),
(9, '209', 'Mei-2026', 4000000, 800000, 4800000),
(10, '210', 'Mei-2026', 2700000, 270000, 2970000),
(11, '20011', 'Juni-2026', 4000000, 400000, 4400000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_user` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_user`) VALUES
(1, 'admin', 'admin123', 'Admin Payroll');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_laporan_gaji`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_laporan_gaji` (
`nik` varchar(20)
,`nama_karyawan` varchar(100)
,`pendidikan` varchar(10)
,`jenis_kelamin` enum('LK','PR')
,`periode` varchar(20)
,`gaji_pokok` int(11)
,`tunjangan_keluarga` int(11)
,`gaji_bersih` int(11)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_laporan_gaji`
--
DROP TABLE IF EXISTS `v_laporan_gaji`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_laporan_gaji`  AS SELECT `k`.`nik` AS `nik`, `k`.`nama` AS `nama_karyawan`, `k`.`pendidikan` AS `pendidikan`, `k`.`jekel` AS `jenis_kelamin`, `p`.`periode` AS `periode`, `p`.`gaji_pokok_trans` AS `gaji_pokok`, `p`.`tunjangan_keluarga` AS `tunjangan_keluarga`, `p`.`gaji_bersih` AS `gaji_bersih` FROM (`penggajian` `p` join `karyawan` `k` on(`p`.`nik` = `k`.`nik`))  ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `gaji_pokok`
--
ALTER TABLE `gaji_pokok`
  ADD PRIMARY KEY (`pendidikan`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `pendidikan` (`pendidikan`);

--
-- Indeks untuk tabel `penggajian`
--
ALTER TABLE `penggajian`
  ADD PRIMARY KEY (`id_penggajian`),
  ADD KEY `nik` (`nik`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `penggajian`
--
ALTER TABLE `penggajian`
  MODIFY `id_penggajian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`pendidikan`) REFERENCES `gaji_pokok` (`pendidikan`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penggajian`
--
ALTER TABLE `penggajian`
  ADD CONSTRAINT `penggajian_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `karyawan` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
