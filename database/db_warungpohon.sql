-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 08:32 AM
-- Server version: 9.4.0
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_warungpohon`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 2, 24000),
(2, 2, 1, 1, 12000),
(3, 3, 1, 1, 12000),
(4, 4, 1, 2, 24000),
(5, 5, 1, 2, 24000),
(6, 6, 1, 2, 24000),
(7, 6, 2, 2, 30000),
(8, 7, 2, 2, 30000),
(9, 8, 5, 2, 34000),
(10, 9, 2, 1, 12000),
(11, 10, 3, 1, 17000),
(12, 11, 3, 1, 17000),
(13, 12, 5, 1, 17000),
(14, 12, 3, 1, 17000),
(15, 13, 3, 1, 17000),
(16, 14, 3, 1, 17000),
(17, 15, 3, 1, 17000),
(18, 16, 4, 1, 12000),
(19, 17, 4, 1, 12000),
(20, 18, 3, 1, 17000),
(21, 19, 3, 1, 17000),
(22, 20, 3, 1, 17000),
(23, 21, 3, 1, 17000),
(24, 22, 15, 1, 20000),
(25, 22, 28, 1, 5000),
(26, 22, 26, 1, 6000),
(27, 22, 25, 1, 6000),
(28, 23, 3, 1, 17000),
(29, 24, 2, 1, 12000),
(30, 25, 13, 1, 20000),
(31, 26, 20, 1, 12000),
(32, 27, 13, 1, 20000),
(33, 28, 3, 1, 17000),
(34, 29, 3, 1, 17000),
(35, 30, 18, 1, 20000),
(36, 31, 9, 1, 15000);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman'),
(3, 'Cemilan');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `id_kategori` int DEFAULT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) DEFAULT NULL,
  `status_tersedia` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_kategori`, `nama_menu`, `harga`, `stok`, `gambar`, `status_tersedia`) VALUES
(1, 1, 'Nasi Ayam Penyet', 12000, 17, 'menu_1796716173.jpeg', 1),
(2, 1, 'Nasi Ayam Bakar', 12000, 0, 'menu_1795598303.jpeg', 1),
(3, 1, 'Nasi Ayam Penyet + Telur', 17000, 41, 'menu_1796711431.jpeg', 1),
(4, 1, 'Nasi Ayam Geprek', 12000, 49, 'menu_1796711681.jpg', 1),
(5, 1, 'Nasi Ayam Geprek + Telur', 17000, 47, 'menu_1796711702.jpeg', 1),
(6, 1, 'Nasi Ayam Hot Lava', 12000, 50, 'menu_1796711724.jpg', 1),
(7, 1, 'Nasi Ayam Hot Lava + Telur', 17000, 50, 'menu_1796711734.jpeg', 1),
(8, 1, 'Nasi Goreng', 12000, 50, 'menu_1796711744.jpg', 1),
(9, 1, 'Nasi Goreng Sosis', 15000, 49, 'menu_1796711757.jpg', 1),
(10, 1, 'Nasi Goreng Nuget', 15000, 50, 'menu_1796712115.jpg', 1),
(11, 1, 'Nasi Goreng Kampung', 12000, 49, 'menu_1796712128.jpg', 1),
(12, 1, 'Indomie Goreng', 12000, 50, 'menu_1796712253.jpg', 1),
(13, 1, 'Indomie Goreng + Ayam', 20000, 48, 'menu_1796713170.jpeg', 1),
(14, 1, 'Indomie Kuah', 12000, 50, 'menu_1796712546.jpeg', 1),
(15, 1, 'Indomie Kuah + Ayam', 20000, 49, 'menu_1796713192.jpeg', 1),
(16, 1, 'Ifumie Kuah', 12000, 50, 'menu_1796712967.jpg', 1),
(17, 1, 'Ifumie Goreng', 12000, 50, 'menu_1796712982.jpeg', 1),
(18, 1, 'Ifumie + Ayam', 20000, 49, 'menu_1796713215.jpeg', 1),
(19, 1, 'Kwetiau', 12000, 50, 'menu_1796713234.jpg', 1),
(20, 1, 'Nasi Ayam Cabe Ijo', 12000, 49, 'menu_1796713250.jpeg', 1),
(21, 1, 'Nasi', 5000, 50, 'menu_1796713273.jpeg', 1),
(22, 1, 'Sambal', 1000, 50, 'menu_1796713431.jpeg', 1),
(23, 2, 'Teh Manis Dingin', 5000, 50, 'menu_1796713457.jpg', 1),
(24, 2, 'Teh Manis Panas', 5000, 50, 'menu_1796713475.jpeg', 1),
(25, 2, 'Nutrisari', 6000, 49, 'menu_1796713492.jpg', 1),
(26, 2, 'Lemon Tea', 6000, 49, 'menu_1796715458.jpeg', 1),
(27, 2, 'White Coffe Panas/Dingin', 5000, 50, 'menu_1796715473.jpeg', 1),
(28, 2, 'Kopi Gula Aren Panas/Dingin', 5000, 49, 'menu_1796715487.jpeg', 1),
(29, 2, 'Koffeemix Panas/Dingin', 5000, 50, 'menu_1796715786.jpeg', 1),
(30, 2, 'Cappucino', 8000, 50, 'menu_1796715695.jpeg', 1),
(31, 2, 'Kopi', 8000, 50, NULL, 1),
(32, 2, 'Teh Tarik', 8000, 50, 'menu_1796715722.jpg', 1),
(33, 2, 'Sosro', 6000, 50, 'menu_1796715809.jpeg', 1),
(35, 2, 'Badak Susu', 12000, 50, 'menu_1796715902.jpeg', 1),
(36, 2, 'Kopi', 6000, 50, 'menu_1796715921.jpeg', 1),
(37, 2, 'Kopi Susu', 10000, 50, 'menu_1796715946.jpeg', 1),
(38, 2, 'Extra Joss', 6000, 50, 'menu_1796715959.jpeg', 1),
(39, 2, 'Extra Joss Susu', 8000, 50, 'menu_1796715972.jpeg', 1),
(40, 2, 'Kuku Bima', 6000, 50, 'menu_1796715986.jpg', 1),
(41, 2, 'Kuku Bima Susu', 8000, 50, 'menu_1796716032.jpg', 1),
(42, 3, 'Kentang Goreng', 10000, 50, 'menu_1796716048.jpg', 1),
(43, 3, 'Nugel', 10000, 50, NULL, 1),
(44, 3, 'Tempe Goreng', 8000, 50, 'menu_1796716073.jpg', 1),
(45, 3, 'Sempol', 1000, 50, 'menu_1796716089.jpg', 1),
(46, 3, 'Bakso Goreng', 1000, 50, 'menu_1796716137.jpeg', 1),
(47, 3, 'Sosis', 1000, 50, 'menu_1796716232.jpeg', 1),
(48, 3, 'Nugget', 1000, 50, 'menu_1796716186.jpg', 1),
(49, 3, 'Otak-otak', 1000, 50, 'menu_1796716196.jpeg', 1),
(50, 3, 'Tempura', 1000, 0, 'menu_1796716212.jpeg', 1),
(51, 2, 'Badak', 7000, 26, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `nomor_meja` varchar(10) NOT NULL,
  `tipe_pesanan` enum('Dine In','Takeaway') NOT NULL DEFAULT 'Dine In',
  `nama_pelanggan` varchar(50) DEFAULT NULL,
  `total_harga` int NOT NULL,
  `sumber_pesanan` enum('Online','Manual') DEFAULT 'Online',
  `metode_pembayaran` enum('Tunai','QRIS') NOT NULL,
  `status_pesanan` enum('Menunggu','Diproses','Selesai','Dibatalkan') DEFAULT 'Menunggu',
  `status_pembayaran` enum('Pending','Lunas','Expired') DEFAULT 'Pending',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `alasan_penolakan` text,
  `waktu_pesanan` datetime DEFAULT CURRENT_TIMESTAMP,
  `payment_expired_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `nomor_meja`, `tipe_pesanan`, `nama_pelanggan`, `total_harga`, `sumber_pesanan`, `metode_pembayaran`, `status_pesanan`, `status_pembayaran`, `bukti_bayar`, `alasan_penolakan`, `waktu_pesanan`, `payment_expired_at`) VALUES
(1, '3', 'Dine In', 'DEA JELEK', 24000, 'Online', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-11-25 15:37:41', NULL),
(2, '4', 'Dine In', 'JAYA', 12000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_2_1795597371.jpeg', NULL, '2026-11-25 16:02:35', NULL),
(3, '4', 'Dine In', 'JAYA', 12000, 'Online', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-11-25 17:13:26', NULL),
(4, '2', 'Dine In', NULL, 24000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_4_1795660842.jpeg', NULL, '2026-11-26 09:40:26', NULL),
(5, '2', 'Dine In', NULL, 24000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_5_1795661110.jpeg', NULL, '2026-11-26 09:44:46', NULL),
(6, '-', 'Takeaway', NULL, 54000, 'Manual', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-12-03 09:28:08', NULL),
(7, '-', 'Takeaway', NULL, 30000, 'Manual', 'QRIS', 'Selesai', 'Lunas', NULL, NULL, '2026-12-03 09:41:19', NULL),
(8, '-', 'Takeaway', NULL, 34000, 'Manual', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-12-03 09:58:50', NULL),
(9, '-', 'Takeaway', 'jaya', 12000, 'Online', 'QRIS', 'Dibatalkan', 'Pending', NULL, 'Bukti tidak valid', '2026-12-03 10:01:21', NULL),
(10, '4', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_10_1796703361.jpeg', NULL, '2026-12-08 11:12:18', NULL),
(11, '2', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_11_1796703638.jpeg', NULL, '2026-12-08 11:20:28', NULL),
(12, '2', 'Dine In', NULL, 34000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_12_1796705041.jpeg', NULL, '2026-12-08 11:25:30', NULL),
(13, '-', 'Takeaway', 'udin', 17000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_13_1796709036.jpeg', NULL, '2026-12-08 12:50:27', NULL),
(14, '-', 'Takeaway', 'aisha', 17000, 'Online', 'QRIS', 'Dibatalkan', 'Pending', 'bukti_14_1796709326.jpeg', 'palsu', '2026-12-08 12:55:16', NULL),
(15, '-', 'Takeaway', 'yanto', 17000, 'Online', 'QRIS', 'Dibatalkan', 'Pending', 'bukti_15_1796709419.jpeg', 'tidak valid', '2026-12-08 12:56:49', NULL),
(16, '12', 'Dine In', NULL, 12000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_16_f0fdd758a2.jpeg', NULL, '2026-12-08 15:39:36', '2026-12-08 15:59:36'),
(17, '12', 'Dine In', NULL, 12000, 'Online', 'QRIS', 'Selesai', 'Lunas', NULL, NULL, '2026-12-08 15:51:25', '2026-12-08 16:11:25'),
(18, '4', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Dibatalkan', 'Pending', NULL, 'Bukti tidak valid', '2026-12-09 12:37:32', NULL),
(19, '4', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Dibatalkan', 'Pending', NULL, 'gak sesuai', '2026-12-09 12:38:16', NULL),
(20, '4', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Menunggu', 'Expired', NULL, NULL, '2026-12-09 12:50:20', '2026-12-09 13:10:20'),
(21, '4', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_21_06029ff052.png', NULL, '2026-12-09 13:12:05', '2026-12-09 13:32:05'),
(22, '4', 'Dine In', NULL, 37000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_22_d1e67e0353.jpeg', NULL, '2026-12-09 13:30:25', '2026-12-09 13:50:25'),
(23, '4', 'Dine In', NULL, 17000, 'Online', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-12-09 13:52:06', NULL),
(24, '3', 'Dine In', NULL, 12000, 'Online', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-12-09 13:55:44', NULL),
(25, '3', 'Dine In', NULL, 20000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_25_cc8d24600e.jpeg', NULL, '2026-12-09 14:23:28', '2026-12-09 14:43:28'),
(26, '20', 'Dine In', NULL, 12000, 'Online', 'QRIS', 'Selesai', 'Lunas', 'bukti_26_a02a40b968.png', NULL, '2026-12-09 14:40:15', '2026-12-09 15:00:15'),
(27, '20', 'Dine In', NULL, 20000, 'Online', 'Tunai', 'Selesai', 'Lunas', NULL, NULL, '2026-12-09 14:42:15', NULL),
(28, '1', 'Dine In', NULL, 17000, 'Online', 'QRIS', 'Menunggu', 'Pending', 'bukti_28_5ccba66aff.png', NULL, '2026-12-09 14:43:31', '2026-12-09 15:03:31'),
(29, '1', 'Dine In', NULL, 17000, 'Online', 'Tunai', 'Menunggu', 'Pending', NULL, NULL, '2026-12-09 14:43:52', NULL),
(30, '18', 'Dine In', NULL, 20000, 'Online', 'QRIS', 'Diproses', 'Lunas', 'bukti_30_81c2755e4c.png', NULL, '2026-12-09 14:51:48', '2026-12-09 15:11:48'),
(31, '21', 'Dine In', NULL, 15000, 'Online', 'Tunai', 'Diproses', 'Lunas', NULL, NULL, '2026-12-09 14:51:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `rating` int NOT NULL,
  `komentar` text,
  `waktu_ulasan` datetime DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pesanan`, `rating`, `komentar`, `waktu_ulasan`) VALUES
(1, 3, 1, 'GAK ENAK', '2026-11-25 17:15:16'),
(2, 10, 4, '', '2026-12-08 11:18:43'),
(3, 22, 2, '', '2026-12-09 13:32:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Owner','Kasir') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'bobby', '$2y$10$xdkxJ4ULVbSGZC7uxHKaLuyAlzeNAJfV3E8hqbML9u92wwNZuOYo6', 'Owner'),
(3, 'jaya', '$2y$10$MQZ3T3ZRWiHqoJyCi.vbgeY9.NWDvn1/MlZh5UBTpVjxE4fpBOBLW', 'Kasir');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD UNIQUE KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
