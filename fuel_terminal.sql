-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Nov 2025 pada 06.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fuel_terminal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL,
  `date_in` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('bagus','rusak') DEFAULT 'bagus'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `items`
--

INSERT INTO `items` (`id`, `name`, `category`, `quantity`, `unit`, `date_in`, `created_at`, `photo`, `status`) VALUES
(3, 'Pelumas Mesin', 'Pelumas', 250, 'Drum', '2025-09-10', '2025-09-29 02:50:29', NULL, 'bagus'),
(6, 'Pertamax', 'BBM', 394, 'Liter', '2025-09-29', '2025-09-29 06:06:49', NULL, 'bagus'),
(7, 'Pertamax Racing', 'BBM', 500, 'Liter', '2025-09-29', '2025-09-29 06:54:24', NULL, 'bagus'),
(8, 'Gas Lubricant', 'Pelumas', 5, 'Drum', '2025-09-29', '2025-09-29 07:25:06', NULL, 'bagus'),
(9, 'Liqiud Lubricant', 'Pelumas', 3, 'Drum', '2025-09-29', '2025-09-29 07:25:49', NULL, 'bagus'),
(10, 'Solar Racing', 'BBM', 450, 'Liter', '2025-09-29', '2025-09-29 07:33:31', NULL, 'bagus'),
(12, 'Premium', 'BBM', 5, 'Liter', '2025-09-30', '2025-09-30 16:10:41', NULL, 'bagus'),
(26, 'Pulpen', 'ATK', 12, 'PCS', '2025-10-15', '2025-10-15 00:33:43', '1760488423_KAMI SIAP (1).jpg', 'bagus'),
(29, 'Plat Besi', 'Scrap', 66, 'PCS', '2025-10-24', '2025-10-24 05:57:27', '1762221859_platbesi.jpeg', 'bagus'),
(30, 'Besi Baja', 'Scrap', 66, 'PCS', '2025-10-24', '2025-10-24 05:58:50', '1762221705_besi.jpg', 'rusak'),
(31, 'Tempat Sampah', 'Sarana', 5, 'Unit', '2025-11-04', '2025-11-04 01:57:39', '1762221717_tempat sampah.jpg', 'rusak'),
(32, 'Printer', 'Sarana', 2, 'Unit', '2025-11-04', '2025-11-04 02:02:37', '1762221757_scanberkas.jpg', 'bagus');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(150) DEFAULT 'Administrator',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `created_at`, `role`) VALUES
(1, 'admin', '$2y$10$wWuildsBPQfEAkrcpn0FAOf.20I.pxUXfCdDJEJAIFo9aSWRlMpnK', 'Administrator', '2025-10-01 01:52:38', 'admin'),
(2, 'bobi', 'bobi123', 'Administrator', '2025-09-29 02:53:01', 'user'),
(3, 'user', 'userbaik', 'Administrator', '2025-10-01 02:27:59', 'user'),
(4, 'admin2', '$2y$10$t8Jzk7qiYt0h6B2/Oh6RR.K7Du50uC.SZXR.iRUgxL455acHEXQgO', 'Administrator', '2025-10-02 01:06:28', 'admin'),
(5, 'admin3', 'admintiga', 'Administrator', '2025-11-04 05:52:10', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
