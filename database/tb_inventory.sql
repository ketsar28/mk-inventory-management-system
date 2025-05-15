-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 15 Bulan Mei 2025 pada 02.47
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventory`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_inventory`
--

CREATE TABLE `tb_inventory` (
  `id_barang` int NOT NULL,
  `kode_barang` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_barang` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `jumlah_barang` int NOT NULL DEFAULT '0',
  `satuan_barang` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `harga_beli` double(20,2) NOT NULL,
  `status_barang` tinyint(1) NOT NULL DEFAULT '1',
  `min_stock` int DEFAULT '5'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_inventory`
--

INSERT INTO `tb_inventory` (`id_barang`, `kode_barang`, `nama_barang`, `jumlah_barang`, `satuan_barang`, `harga_beli`, `status_barang`, `min_stock`) VALUES
(31, 'APL001', 'Apple MacBook Pro M2 14-inch', 5, 'unit', 28000000.00, 2, 5),
(32, 'APL002', 'iPhone 14 Pro Max 256GB', 10, 'unit', 23000000.00, 2, 5),
(33, 'APL003', 'AirPods Pro 2nd Gen', 20, 'box', 4200000.00, 2, 5),
(34, 'APL004', 'iPad Air 5 Wi-Fi 64GB', 7, 'unit', 12500000.00, 2, 5),
(35, 'APL005', 'Apple Magic Keyboard for iPad', 15, 'pcs', 2100000.00, 2, 5),
(36, 'APL006', 'Apple Watch Series 9', 12, 'unit', 8500000.00, 2, 5),
(37, 'APL007', 'Apple 20W USB-C Power Adapter', 50, 'pcs', 390000.00, 2, 5),
(38, 'APL008', 'Apple USB-C to Lightning Cable (1m)', 30, 'roll', 299000.00, 2, 5),
(39, 'APL009', 'Apple Studio Display 27-inch', 3, 'unit', 25000000.00, 2, 5),
(40, 'APL010', 'Apple Leather Wallet with MagSafe', 25, 'pcs', 1200000.00, 2, 5),
(41, 'BRG011', 'Ethernet Cable', 100, 'meter', 15000.00, 1, 5),
(42, 'BRG012', 'HDMI Cable', 30, 'pcs', 75000.00, 1, 5),
(43, 'BRG013', 'USB Hub 4 Port', 25, 'pcs', 120000.00, 1, 5),
(44, 'BRG014', 'Power Bank 20000mAh', 20, 'pcs', 350000.00, 1, 5),
(45, 'BRG015', 'Wireless Router', 8, 'pcs', 650000.00, 1, 5);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_inventory`
--
ALTER TABLE `tb_inventory`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_inventory`
--
ALTER TABLE `tb_inventory`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
