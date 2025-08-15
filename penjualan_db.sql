-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Okt 2024 pada 09.16
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penjualan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(50) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `diskon` decimal(5,2) DEFAULT NULL,
  `bayar` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `harga`, `jumlah`, `total`, `diskon`, `bayar`) VALUES
(1, 'monitor', 1500000.00, 5, 7500000.00, 0.10, 6750000.00),
(2, 'keyboard', 600000.00, 2, 1200000.00, 0.05, 1140000.00),
(3, 'keyboard', 600000.00, 2, 1200000.00, 0.05, 1140000.00),
(4, 'keyboard', 600000.00, 2, 1200000.00, 0.05, 1140000.00),
(5, 'keyboard', 600000.00, 2, 1200000.00, 0.05, 1140000.00),
(6, 'keyboard', 600000.00, 2, 1200000.00, 0.05, 1140000.00),
(7, '1 set', 9600000.00, 10, 96000000.00, 0.10, 86400000.00),
(8, 'monitor', 1500000.00, 4, 6000000.00, 0.10, 5400000.00),
(9, '1 set', 9600000.00, 5, 48000000.00, 0.05, 45600000.00),
(10, '1 set', 9600000.00, 5, 48000000.00, 0.05, 45600000.00),
(11, '1 set', 9600000.00, 5, 48000000.00, 0.05, 45600000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_elektronik`
--

CREATE TABLE `barang_elektronik` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga_barang` decimal(10,2) NOT NULL,
  `jumlah_barang` int(11) NOT NULL,
  `aksesoris` text DEFAULT NULL,
  `total_barang` decimal(10,2) NOT NULL,
  `bayar_barang` decimal(10,2) NOT NULL,
  `tanggal_penjualan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `motor`
--

CREATE TABLE `motor` (
  `id` int(11) NOT NULL,
  `merk_motor` varchar(50) NOT NULL,
  `harga_motor` decimal(10,2) NOT NULL,
  `aksesoris` text DEFAULT NULL,
  `total_motor` decimal(10,2) NOT NULL,
  `cara_pembayaran` varchar(20) NOT NULL,
  `bayar_motor` decimal(10,2) NOT NULL,
  `tanggal_penjualan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `motor`
--

INSERT INTO `motor` (`id`, `merk_motor`, `harga_motor`, `aksesoris`, `total_motor`, `cara_pembayaran`, `bayar_motor`, `tanggal_penjualan`) VALUES
(1, 'honda', 15000000.00, 'Helm (Rp. 200.000)', 15200000.00, 'tunai', 17480000.00, '2024-10-19 05:38:03'),
(2, 'honda', 15000000.00, 'Helm (Rp. 200.000)', 15200000.00, 'tunai', 17480000.00, '2024-10-19 05:38:29'),
(3, 'honda', 15000000.00, 'Helm (Rp. 200.000)', 15200000.00, 'tunai', 17480000.00, '2024-10-19 05:50:11');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `barang_elektronik`
--
ALTER TABLE `barang_elektronik`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `motor`
--
ALTER TABLE `motor`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `barang_elektronik`
--
ALTER TABLE `barang_elektronik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `motor`
--
ALTER TABLE `motor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
