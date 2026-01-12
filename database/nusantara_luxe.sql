-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Des 2025 pada 04.34
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nusantara_luxe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `umur` int(50) NOT NULL,
  `jabatan` enum('koki','waiters','ceo','manager') NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `nama`, `umur`, `jabatan`, `alamat`) VALUES
(1, 'hades', 45, 'koki', 'Sungai Styx'),
(2, 'Jarot', 28, 'koki', 'Medan'),
(3, 'yatno', 56, 'koki', 'Jogja'),
(4, 'Sicil', 28, 'koki', 'Hamparan perak'),
(5, 'Siswoyo', 28, 'koki', 'Brastagi'),
(6, ' Nafa Long', 21, 'koki', 'Bekasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar`
--

CREATE TABLE `komentar` (
  `komentar_id` int(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `komentar`
--

INSERT INTO `komentar` (`komentar_id`, `nama`, `email`, `pesan`, `date`) VALUES
(0, 'Muhammad prakoso', 'Prakoso@gamil.com', ' tempat nyaman dan bersih\r\n', '2025-12-22 07:44:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `harga` int(50) NOT NULL,
  `stock` enum('Tersedia','Tidak tersedia') NOT NULL,
  `jenis` enum('Pembuka','Utama','Penutup') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `nama`, `harga`, `stock`, `jenis`) VALUES
(1, 'gado gado roll', 115000, 'Tersedia', 'Pembuka'),
(2, 'Lumpia Udang Semarang Deluxe', 98000, 'Tersedia', 'Pembuka'),
(3, 'Sate Lilit Ikan Dori', 130000, 'Tidak tersedia', 'Pembuka'),
(4, 'Sari Laut Asinan Jakarta', 145000, 'Tersedia', 'Pembuka'),
(5, 'Rendang Daging Sapi Wagyu', 450000, 'Tersedia', 'Utama'),
(6, 'Es Krim Ketan Hitam Nangka', 110000, 'Tidak tersedia', 'Penutup'),
(7, 'Soto Lamongan Premium', 255000, 'Tersedia', 'Utama'),
(8, 'Klepon Cake Delight', 95000, 'Tidak tersedia', 'Penutup'),
(9, 'Pasta', 265000, 'Tidak tersedia', 'Utama'),
(10, 'Creme Brulee Saffron', 140000, 'Tidak tersedia', 'Penutup'),
(14, 'mie gomak', 80000, 'Tidak tersedia', 'Utama');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `nomor` int(50) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` varchar(50) NOT NULL,
  `pesan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `nama`, `email`, `jenis`, `nomor`, `tanggal`, `jam`, `pesan`) VALUES
(1, 'Lin Xi', 'Linxi001@gmail.com', 'Privasi', 1, '2025-12-05', '21:11', 'Saya alergi dengan udang.\r\n'),
(2, 'Qinxi huang', 'Qinxo1@gmail.com', 'Main room', 1, '2025-12-05', '21:12', 'Buat seromantis mungkin agar pasangan saya terkesan'),
(3, 'Alexander', 'Alexander@gamil.com', 'Main room', 10, '2025-12-25', '19:40', '--'),
(4, 'Muhammad prakoso', 'Prakoso@gamil.com', 'Accessibility room', 17, '2025-12-18', '14:53', ' Saya pengguna kursi roda');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(254) NOT NULL,
  `email` varchar(50) NOT NULL,
  `token` char(128) DEFAULT NULL,
  `status` char(1) DEFAULT NULL,
  `foto` varchar(50) NOT NULL,
  `last_login` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `email`, `token`, `status`, `foto`, `last_login`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'roberto.kakaban@yahoo.com', 'c0e024d9200b5705bc4804722636378a', '1', '', '2025-12-22 23:19:07'),
(2, 'ihsan', 'f9c8074d5a013e0729373f8f74cd0648', 'ihsan00juanda@gmail.com', '9e52bdb2be7b07efbacd3b49d9fca4fc', '1', '2025-12-23-4-31-58.jpeg', '2025-12-23 10:31:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
