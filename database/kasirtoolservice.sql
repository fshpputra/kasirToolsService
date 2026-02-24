-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Feb 2026 pada 21.37
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portofolio`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail_transaksi` int(10) UNSIGNED NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `harga_modal` decimal(15,2) UNSIGNED NOT NULL,
  `harga_jual` decimal(15,2) UNSIGNED NOT NULL,
  `total_harga` decimal(15,2) UNSIGNED NOT NULL,
  `id_transaksi` varchar(50) NOT NULL,
  `id_produk` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail_transaksi`, `qty`, `harga_modal`, `harga_jual`, `total_harga`, `id_transaksi`, `id_produk`) VALUES
(31, 2, '5000.00', '100000.00', '200000.00', 'TRX-20250219194600', 3),
(32, 1, '165000.00', '230000.00', '230000.00', 'TRX-20250219194600', 2),
(37, 1, '165000.00', '230000.00', '230000.00', 'TRX-20250219210742', 2),
(38, 2, '5000.00', '100000.00', '200000.00', 'TRX-20250219210742', 3),
(39, 1, '165000.00', '230000.00', '230000.00', 'TRX-20250219212758', 2),
(40, 1, '5000.00', '100000.00', '100000.00', 'TRX-20250219212758', 3),
(47, 1, '2000000.00', '3000000.00', '3000000.00', 'TRX-20250220132051', 5),
(48, 2, '5000.00', '100000.00', '200000.00', 'TRX-20250220132051', 3),
(49, 1, '165000.00', '230000.00', '230000.00', 'TRX-20250220132051', 2),
(50, 1, '5000.00', '100000.00', '100000.00', 'TRX-20250220134430', 3),
(51, 3, '20000.00', '40000.00', '120000.00', 'TRX-20250220134430', 1),
(65, 2, '20000.00', '40000.00', '80000.00', 'TRX-20260223223138', 1),
(66, 1, '5000.00', '100000.00', '100000.00', 'TRX-20260223223138', 3),
(67, 2, '10000.00', '20000.00', '40000.00', 'TRX-20260223223138', 639),
(68, 1, '165000.00', '230000.00', '230000.00', 'TRX-20260224082703', 2),
(69, 2, '20000.00', '40000.00', '80000.00', 'TRX-20260224082703', 1),
(70, 1, '110000.00', '20000.00', '20000.00', 'TRX-20260224213024', 639),
(71, 1, '3000000.00', '3000000.00', '3000000.00', 'TRX-20260224213024', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `garansi`
--

CREATE TABLE `garansi` (
  `id_garansi` int(10) UNSIGNED NOT NULL,
  `masa_berlaku` varchar(20) NOT NULL,
  `tanggal_awal` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_akhir` datetime DEFAULT NULL,
  `status_garansi` tinyint(1) NOT NULL,
  `id_transaksi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `garansi`
--

INSERT INTO `garansi` (`id_garansi`, `masa_berlaku`, `tanggal_awal`, `tanggal_akhir`, `status_garansi`, `id_transaksi`) VALUES
(14, 'Tanpa Garansi', '2025-02-20 01:46:12', NULL, 0, 'TRX-20250219194600'),
(17, '2 Hari', '2025-02-20 03:08:07', '2025-02-21 21:08:07', 1, 'TRX-20250219210742'),
(18, '2 Hari', '2025-02-20 03:28:18', '2025-02-21 21:28:18', 1, 'TRX-20250219212758'),
(21, '3 Hari', '2025-02-20 19:22:44', '2025-02-23 13:22:44', 1, 'TRX-20250220132051'),
(22, '3 Hari', '2025-02-20 19:44:53', '2025-02-23 13:44:53', 1, 'TRX-20250220134430'),
(29, '2 Hari', '2026-02-24 08:05:57', '2026-02-26 08:05:57', 1, 'TRX-20260223223138'),
(30, '2 Hari', '2026-02-24 08:28:08', '2026-02-26 08:28:08', 1, 'TRX-20260224082703'),
(31, 'Tanpa Garansi', '2026-02-24 21:31:05', NULL, 0, 'TRX-20260224213024');

--
-- Trigger `garansi`
--
DELIMITER $$
CREATE TRIGGER `update_garansi_status` BEFORE UPDATE ON `garansi` FOR EACH ROW BEGIN
  IF NEW.tanggal_akhir < NOW() THEN
    SET NEW.status_garansi = 2;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsumen`
--

CREATE TABLE `konsumen` (
  `id_konsumen` int(10) UNSIGNED NOT NULL,
  `nama_konsumen` varchar(30) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `konsumen`
--

INSERT INTO `konsumen` (`id_konsumen`, `nama_konsumen`, `no_telepon`, `alamat`) VALUES
(1, 'Fiqri', '879983982112', 'Purwakarta'),
(2, 'Fajar', '89876374323', 'Bandung'),
(4, 'Amelia', '879983982113', 'sdsda'),
(605, 'Bintang', '897645328111', 'Pwk'),
(607, 'Rifqi', '9898343221', 'Jakarta'),
(608, 'Yusss', '897657321222', 'Bandung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` int(10) UNSIGNED NOT NULL,
  `nama_pegawai` varchar(30) NOT NULL,
  `email_pegawai` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama_pegawai`, `email_pegawai`, `password`, `role`) VALUES
(1, 'Root', 'root@gmail.com', '$2y$10$HNkylNvGjs48HF8ShLxCZ.O8ZTVResf.dxEbLXhUOynoUDD.F/QRO', 1),
(3, 'Amelia Gita Rahayu', 'amel@gmail.com', '$2y$10$l17qYcSFcNcDkuyItTHA.ennnHixkAZwgxujSZ5CVzlSbLW6ubSti', 2),
(4, 'agus', 'agus@gmail.com', '$2y$10$7x/WJ.mJ7jUETrAjJq3i1OsFtmd2o.rYaBbCumHa3mQ.C9iTX3xUC', 3),
(5, 'Fiqri Putra', 'fiqriputra789@gmail.com', '$2y$10$qAZ3As8qYmSTEEpuV8Q/8eeS.S/PN7HPlu5l7gsadM1dTcoXf2CZe', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(10) UNSIGNED NOT NULL,
  `kode_produk` varchar(50) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `hrg_modal` decimal(15,2) UNSIGNED NOT NULL,
  `hrg_jual` decimal(15,2) UNSIGNED NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `kode_produk`, `nama_produk`, `hrg_modal`, `hrg_jual`, `stok`, `gambar`) VALUES
(1, 'PRD-001', 'PEMBERSIH DEBU', '20000.00', '40000.00', 2, '63514c3207351078b8a647453f7f6597.jpg'),
(2, 'PRD-002', 'OBENG SET IPHONE SW-8143 CN', '165000.00', '230000.00', 0, NULL),
(3, 'PRD-003', 'LEM SUXUN 15 ML', '5000.00', '100000.00', 3, NULL),
(5, 'PRD-004', 'MICROSCOP SPACE X', '2000000.00', '3000000.00', 1, NULL),
(639, 'PRD-005', 'LEM SUXUN', '10000.00', '20000.00', 6, NULL),
(640, 'PRD-006', 'Solder', '100000.00', '120000.00', 2, '27ceaaa12727789ccdee64abe25d911c.png'),
(641, 'PRD-007', 'Mata Solder', '110000.00', '200000.00', 5, NULL),
(642, 'PRD-008', 'OLIKE', '110000.00', '150000.00', 2, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_masuk`
--

CREATE TABLE `stok_masuk` (
  `id_stok_masuk` int(11) NOT NULL,
  `id_produk` int(10) UNSIGNED NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `qty_masuk` int(11) NOT NULL DEFAULT 0,
  `qty_sisa` int(11) NOT NULL DEFAULT 0,
  `hrg_modal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `stok_masuk`
--

INSERT INTO `stok_masuk` (`id_stok_masuk`, `id_produk`, `tanggal_masuk`, `qty_masuk`, `qty_sisa`, `hrg_modal`, `keterangan`, `created_at`) VALUES
(1, 639, '2026-02-24', 5, 4, '10000.00', 'Tessss', '2026-02-25 03:07:24'),
(2, 639, '2026-02-25', 2, 2, '10000.00', 'Tessss', '2026-02-25 03:12:12'),
(3, 5, '2026-02-24', 2, 1, '2000000.00', 'Tessss', '2026-02-25 03:30:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` varchar(50) NOT NULL,
  `tanggal_masuk` datetime NOT NULL DEFAULT current_timestamp(),
  `total_biaya` decimal(15,2) NOT NULL,
  `jenis_pembayaran` tinyint(1) NOT NULL,
  `id_pegawai` int(10) UNSIGNED NOT NULL,
  `id_konsumen` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `tanggal_masuk`, `total_biaya`, `jenis_pembayaran`, `id_pegawai`, `id_konsumen`) VALUES
('TRX-20250219194600', '2025-02-20 01:46:12', '430000.00', 1, 1, 4),
('TRX-20250219210742', '2025-02-20 03:08:07', '430000.00', 2, 3, 1),
('TRX-20250219212758', '2025-02-11 03:28:18', '330000.00', 2, 1, 2),
('TRX-20250220132051', '2025-02-20 19:22:44', '3430000.00', 1, 1, 1),
('TRX-20250220134430', '2025-02-20 19:44:53', '220000.00', 1, 1, 2),
('TRX-20260223223138', '2026-02-23 22:32:20', '220000.00', 1, 1, 607),
('TRX-20260224082703', '2026-02-24 08:28:08', '310000.00', 1, 1, 2),
('TRX-20260224213024', '2026-02-24 21:31:05', '3020000.00', 1, 1, 605);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail_transaksi`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `garansi`
--
ALTER TABLE `garansi`
  ADD PRIMARY KEY (`id_garansi`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `konsumen`
--
ALTER TABLE `konsumen`
  ADD PRIMARY KEY (`id_konsumen`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD UNIQUE KEY `email_pegawai` (`email_pegawai`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `stok_masuk`
--
ALTER TABLE `stok_masuk`
  ADD PRIMARY KEY (`id_stok_masuk`),
  ADD KEY `fk_stok_produk` (`id_produk`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pegawai` (`id_pegawai`),
  ADD KEY `id_konsumen` (`id_konsumen`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail_transaksi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT untuk tabel `garansi`
--
ALTER TABLE `garansi`
  MODIFY `id_garansi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `konsumen`
--
ALTER TABLE `konsumen`
  MODIFY `id_konsumen` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=609;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=643;

--
-- AUTO_INCREMENT untuk tabel `stok_masuk`
--
ALTER TABLE `stok_masuk`
  MODIFY `id_stok_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `garansi`
--
ALTER TABLE `garansi`
  ADD CONSTRAINT `garansi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_masuk`
--
ALTER TABLE `stok_masuk`
  ADD CONSTRAINT `fk_stok_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_konsumen`) REFERENCES `konsumen` (`id_konsumen`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
