-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Nov 2026 pada 06.19
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbtokocom`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `id_kategori`, `harga`, `stok`) VALUES
(14, 'Laptop ASUS VivoBook 14', 12, 7500000, 9),
(15, 'Laptop Acer Aspire 5', 12, 8200000, 5),
(16, 'PC Rakitan Office i3', 12, 6000000, 3),
(17, 'PC Rakitan Gaming i5', 12, 11500000, 4),
(18, 'Mini PC Intel NUC', 12, 5800000, 2),
(19, 'Intel Core i3 10100', 13, 1800000, 7),
(20, 'Intel Core i5 10400F', 13, 2900000, 5),
(21, 'AMD Ryzen 3 3200G', 13, 1700000, 10),
(22, 'AMD Ryzen 5 3600', 13, 3200000, 6),
(23, 'AMD Ryzen 7 3700X', 13, 4800000, 12),
(24, 'ASUS Prime H410M', 3, 1200000, 3),
(25, 'MSI B450M Pro', 3, 1350000, 5),
(26, 'Gigabyte B550M', 3, 1800000, 8),
(27, 'ASRock A320M', 3, 900000, 12),
(28, 'RAM DDR4 8GB 2666MHz', 4, 350000, 10),
(29, 'RAM DDR4 8GB 3200MHz', 4, 420000, 14),
(30, 'RAM DDR4 16GB 3200MHz', 4, 800000, 7),
(31, 'RAM DDR4 32GB 3200MHz', 4, 1500000, 10),
(32, 'NVIDIA GTX 1650', 14, 2800000, 5),
(33, 'NVIDIA RTX 2060', 14, 5500000, 4),
(34, 'NVIDIA RTX 3060', 14, 6800000, 11),
(35, 'AMD RX 560', 14, 1900000, 8),
(36, 'RAM DDR5 16GB 6000MHz', 4, 3250000, 5),
(37, 'RAM DDR5 8GB 5600MHz', 4, 1800000, 8),
(38, 'SSD SATA 240GB', 1, 320000, 4),
(39, 'SSD NVMe 512GB', 1, 750000, 15),
(40, 'HDD 1TB Seagate', 1, 600000, 5),
(41, 'HDD 2TB WD Blue', 1, 950000, 8),
(42, 'SSD NVMe 1TB', 1, 1350000, 13),
(43, 'Flashdisk 32GB', 16, 75000, 3),
(44, 'Cooling Pad Laptop', 16, 150000, 3),
(45, 'Kabel HDMI', 16, 50000, 17),
(46, 'Keyboard Gaming RGB', 15, 250000, 8),
(47, 'Mouse Gaming', 15, 180000, 13),
(48, 'Monitor 24 Inch LED', 15, 1600000, 5),
(49, 'Printer Canon PIXMA', 15, 1200000, 3),
(50, 'Headset Gaming', 15, 300000, 25);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) DEFAULT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_barang`, `qty`, `harga`, `subtotal`) VALUES
(68, 60, 43, 1, 75000, 75000),
(69, 61, 45, 1, 50000, 50000),
(70, 62, 14, 1, 7500000, 7500000),
(71, 63, 43, 1, 75000, 75000),
(73, 65, 45, 1, 50000, 50000),
(74, 66, 45, 1, 50000, 50000),
(75, 67, 43, 1, 75000, 75000),
(76, 68, 44, 1, 150000, 150000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Storage'),
(3, 'Motherboard'),
(4, 'RAM'),
(12, 'Komputer & Laptop'),
(13, 'Processor'),
(14, 'VGA / Graphic Card'),
(15, 'Periferal'),
(16, 'Aksesoris');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id_role` int(11) NOT NULL,
  `nama_role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id_role`, `nama_role`) VALUES
(1, 'admin'),
(2, 'kasir'),
(3, 'owner');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `total` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `order_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `tanggal`, `id_user`, `nama_pembeli`, `total`, `status`, `order_id`) VALUES
(60, '2026-05-12 00:24:31', 2, 'kasir', 75000, 'pending', 'ORDER-60'),
(61, '2026-05-12 00:27:12', 2, 'kasir', 50000, 'pending', 'ORDER-61'),
(62, '2026-05-12 00:39:22', 2, 'kasir', 7500000, 'selesai', 'ORDER-62'),
(63, '2026-05-12 00:39:58', 2, 'kasir', 75000, 'dibatalkan', 'ORDER-63'),
(65, '2026-05-12 02:58:43', 7, 'Ahmad', 50000, 'pending', 'ORDER-65'),
(66, '2026-05-12 02:59:31', 7, 'Ahmad', 50000, 'pending', 'ORDER-66'),
(67, '2026-05-12 03:00:32', 7, 'Ahmad', 75000, 'selesai', 'ORDER-67'),
(68, '2026-05-12 03:07:01', 7, 'Ahmad', 150000, 'selesai', 'ORDER-68');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `id_role`) VALUES
(2, 'kasir', 'kasir123', 2),
(4, 'owner', 'owner123', 3),
(6, 'faiz', '$2y$10$pspmQTHiR2VzmPIgfYB2xunlm9AHXaKkpxwt0AYKQDGU/lXQx4ibe', 1),
(7, 'Ahmad', 'Ahmad123', 2),
(10, 'Budi', 'Budi123', 2),
(11, 'Rian', 'Rian123', 2);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
