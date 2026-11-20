-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Jun 2026 pada 05.37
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
-- Database: `ziwan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `games`
--

CREATE TABLE `games` (
  `id_game` int(11) NOT NULL,
  `nama_game` varchar(100) NOT NULL,
  `developer` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `label_input` varchar(100) DEFAULT 'Masukkan Target ID',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `games`
--

INSERT INTO `games` (`id_game`, `nama_game`, `developer`, `kategori`, `label_input`, `status`) VALUES
(1, 'Mobile Legends', 'Moonton', 'Game', 'Masukkan Target ID', 'aktif'),
(2, 'Free Fire', 'Garena', 'Game', 'Masukkan Target ID', 'aktif'),
(3, 'PUBG Mobile', 'Tencent', 'Game', 'Masukkan Target ID', 'aktif'),
(8, 'Netflix Premium', 'Netflix', 'Streaming', 'Masukkan Gmail', 'aktif'),
(10, 'jasa vugvu', 'alfandi', 'Lainnya', 'biar enak', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Game'),
(2, 'Pulsa / Data'),
(3, 'Streaming App'),
(4, 'Lainnya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL,
  `nama_metode` varchar(50) NOT NULL,
  `no_rekening` varchar(50) NOT NULL,
  `atas_nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `nama_metode`, `no_rekening`, `atas_nama`) VALUES
(1, 'QRIS', 'Tampil Barcode', 'ZIWAN STORE'),
(2, 'DANA', '081234567890', 'Zidan'),
(3, 'BCA', '1234567890', 'Zidan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_game` int(11) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `status_produk` varchar(20) DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `id_game`, `nama_item`, `harga`, `status_produk`) VALUES
(1, 1, '86 Diamonds', 20000, 'Aktif'),
(2, 1, '172 Diamonds', 40000, 'Aktif'),
(3, 1, '257 Diamonds', 60000, 'Aktif'),
(4, 2, '70 Diamonds', 10000, 'Aktif'),
(5, 2, '140 Diamonds', 20000, 'Aktif'),
(7, 3, '60 UC', 15000, 'Aktif'),
(8, 3, '325 UC', 75000, 'Aktif'),
(9, 3, '660 UC', 150000, 'Aktif'),
(14, 8, 'Semi Private', 30000, 'Aktif'),
(15, 8, 'private', 100000, 'Aktif'),
(16, 10, '30 menit', 100000, 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `invoice` varchar(20) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `id_metode` int(11) NOT NULL,
  `target_id` varchar(100) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `status_pesanan` enum('Pending','Proses','Sukses','Batal') DEFAULT 'Pending',
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `invoice`, `id_user`, `id_produk`, `id_metode`, `target_id`, `total_bayar`, `status_pesanan`, `tanggal_transaksi`) VALUES
(16, 'ZWN-982001', NULL, 4, 1, 'yosafat', 10000, 'Sukses', '2026-06-07 04:02:49'),
(22, 'ZWN-980652', 10, 4, 1, '2352326', 10000, 'Sukses', '2026-06-21 06:43:39'),
(23, 'ZWN-103562', 11, 1, 1, '1', 20000, 'Sukses', '2026-06-21 07:39:49'),
(24, 'ZWN-641907', 12, 1, 1, '1', 20000, 'Sukses', '2026-06-21 07:50:42'),
(25, 'ZWN-313204', 14, 1, 1, 'yosafat', 20000, 'Sukses', '2026-06-21 14:26:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_akun` enum('Aktif','Terhapus') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `created_at`, `status_akun`) VALUES
(10, '1', '$2y$10$shv0lIXkokb4SpUbzT/O3.Xyv1464BpGNJCh8z1bvZ9xGfj58Mpei', 'member', '2026-06-21 06:43:04', 'Terhapus'),
(11, 'ziwan', '$2y$10$IVJHL1H6iyEoH3M1SST9fuHtVmKvPkLTRd.5d4KmHmADuUYeHCmjy', 'member', '2026-06-21 07:39:28', 'Terhapus'),
(12, '3', '$2y$10$LzuI.7Xjj7sGiyB/VBWlEOw5JBWNa.pPZxaqoxiVgwWjbJo.ecdOK', 'member', '2026-06-21 07:50:20', 'Terhapus'),
(13, '4', '$2y$10$BvJmZaGoDbmQpMzVcd41duxzMZvtiJJV2oRnOsKJA0nldd7NbmKp.', 'member', '2026-06-21 08:09:08', 'Terhapus'),
(14, 'alfandi', '$2y$10$8K7TO3/jXg1iCOxavx0BleX1LMM1RB9Y6MSK9qOX7envBOdXy8GeO', 'member', '2026-06-21 14:24:17', 'Terhapus');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id_game`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_game` (`id_game`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_metode` (`id_metode`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `games`
--
ALTER TABLE `games`
  MODIFY `id_game` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_game`) REFERENCES `games` (`id_game`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
