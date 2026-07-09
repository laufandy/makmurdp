-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2026 at 04:06 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `makmur`
--

-- --------------------------------------------------------

--
-- Table structure for table `a3_bahans`
--

CREATE TABLE `a3_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `a3_bahans`
--

INSERT INTO `a3_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'AP120', 1, '2026-06-13 07:51:35', '2026-06-13 07:51:35'),
(2, 'AP150', 1, '2026-06-13 07:51:49', '2026-06-13 07:51:49'),
(4, 'AP210', 1, '2026-06-13 07:52:10', '2026-06-13 07:52:10'),
(5, 'AP230', 1, '2026-06-13 07:52:40', '2026-06-13 07:52:40'),
(6, 'LINEN', 1, '2026-06-13 07:52:51', '2026-06-13 07:52:51'),
(7, 'IVORY', 1, '2026-06-13 07:53:01', '2026-06-13 07:53:01'),
(8, 'CONCORDE', 1, '2026-06-13 07:53:12', '2026-06-13 07:53:12'),
(9, 'BC', 1, '2026-06-13 07:53:20', '2026-06-13 07:53:20'),
(10, 'AP310', 1, '2026-06-13 07:53:30', '2026-06-13 07:53:30'),
(11, 'HVS A3+', 1, '2026-06-13 07:54:19', '2026-06-13 07:54:19'),
(12, 'HVS BW', 1, '2026-06-13 07:54:43', '2026-06-13 07:54:43'),
(14, 'BONTAX', 1, '2026-06-13 07:55:28', '2026-06-13 07:55:28'),
(15, 'BONTAX HVS', 1, '2026-06-13 07:55:34', '2026-06-13 07:55:34'),
(16, 'VINYL SUSU', 1, '2026-06-13 07:55:42', '2026-06-13 07:55:42'),
(17, 'VINYL TRANSPARAN', 1, '2026-06-13 07:55:57', '2026-06-13 07:55:57'),
(18, 'PVC A4', 1, '2026-06-13 07:56:16', '2026-06-13 07:56:16'),
(19, 'BAHAN SENDIRI (LINEN/IVORY/CONCORDE/BC)', 1, '2026-06-13 07:58:04', '2026-06-13 07:58:04'),
(20, 'BAHAN SENDIRI (HVS)', 1, '2026-06-13 07:58:21', '2026-06-13 07:58:21'),
(21, 'BAHAN SENDIRI (BONTAX/BONTAX HVS)', 1, '2026-06-13 07:58:55', '2026-06-13 07:58:55'),
(22, 'BAHAN SENDIRI (VINYL/TRANSPARAN)', 1, '2026-06-13 07:59:33', '2026-06-13 07:59:33'),
(23, 'BAHAN SENDIRI (PVC A4)', 1, '2026-06-13 07:59:47', '2026-06-13 07:59:47');

-- --------------------------------------------------------

--
-- Table structure for table `a3_finishings`
--

CREATE TABLE `a3_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `a3_finishings`
--

INSERT INTO `a3_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'LAMIINASI GLOSSY', 1, '2026-06-13 08:12:03', '2026-06-13 08:12:03'),
(2, 'LAMINASI DOFF', 1, '2026-06-13 08:12:11', '2026-06-13 08:12:11'),
(3, 'POTONG BIASA', 1, '2026-06-13 08:12:27', '2026-06-13 08:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `a3_finishing_hargas`
--

CREATE TABLE `a3_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `a3_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `qty_min` int(11) NOT NULL,
  `qty_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `a3_finishing_hargas`
--

INSERT INTO `a3_finishing_hargas` (`id`, `a3_finishing_id`, `qty_min`, `qty_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 100, 2000, 1, '2026-06-13 08:43:49', '2026-06-13 08:43:49'),
(2, 1, 101, 200, 1800, 1, '2026-06-13 08:44:08', '2026-06-13 08:44:08'),
(3, 1, 201, 9999, 1500, 1, '2026-06-13 08:44:20', '2026-06-13 08:44:20'),
(4, 2, 1, 100, 2000, 1, '2026-06-13 08:44:57', '2026-06-13 08:44:57'),
(5, 2, 101, 200, 1800, 1, '2026-06-13 08:45:08', '2026-06-13 08:45:08'),
(6, 1, 201, 9999, 1500, 1, '2026-06-13 08:45:19', '2026-06-13 08:45:19');

-- --------------------------------------------------------

--
-- Table structure for table `a3_hargas`
--

CREATE TABLE `a3_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `a3_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sisi` varchar(20) DEFAULT NULL,
  `qty_min` int(11) DEFAULT NULL,
  `qty_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `a3_hargas`
--

INSERT INTO `a3_hargas` (`id`, `a3_bahan_id`, `sisi`, `qty_min`, `qty_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, '1 Sisi', 1, 4, 5000, 1, '2026-06-13 08:15:58', '2026-06-13 08:15:58'),
(9, 1, '1 Sisi', 5, 25, 3000, 1, '2026-06-13 08:19:54', '2026-06-13 08:19:54'),
(10, 1, '1 Sisi', 26, 50, 2700, 1, '2026-06-13 08:20:33', '2026-06-13 08:20:33'),
(11, 1, '1 Sisi', 51, 200, 2500, 1, '2026-06-13 08:20:47', '2026-06-13 08:20:47'),
(13, 1, '2 Sisi', 1, 4, 8000, 1, '2026-06-13 08:21:29', '2026-06-13 08:21:29'),
(15, 1, '2 Sisi', 5, 25, 5500, 1, '2026-06-13 08:22:32', '2026-06-13 08:22:32'),
(16, 1, '2 Sisi', 26, 50, 4900, 1, '2026-06-13 08:23:22', '2026-06-13 08:23:22'),
(17, 1, '2 Sisi', 51, 200, 4500, 1, '2026-06-13 08:23:42', '2026-06-13 08:23:42'),
(18, 1, '2 Sisi', 201, 9999, 4000, 1, '2026-06-13 08:24:25', '2026-06-13 08:24:25'),
(19, 1, '1 Sisi', 201, 9999, 2200, 1, '2026-06-13 08:24:46', '2026-06-13 08:24:46');

-- --------------------------------------------------------

--
-- Table structure for table `bahans`
--

CREATE TABLE `bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banner_bahans`
--

CREATE TABLE `banner_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner_bahans`
--

INSERT INTO `banner_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Flexy China 280 gr', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(2, 'Flexy Korea 440 gr', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(3, 'Frontlit', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(4, 'Backlit', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(5, 'Blackout', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(6, 'Vinyl Glossy', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(7, 'Vinyl Matte', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(8, 'Albatros', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(9, 'Stiker Outdoor', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14');

-- --------------------------------------------------------

--
-- Table structure for table `banner_finishings`
--

CREATE TABLE `banner_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner_finishings`
--

INSERT INTO `banner_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Piping / Welding', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(2, 'Mata Ayam (Grommet)', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(3, 'Laminasi Glossy', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(4, 'Laminasi Doff', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(5, 'Potong', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(6, 'Jahit', 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14');

-- --------------------------------------------------------

--
-- Table structure for table `banner_finishing_hargas`
--

CREATE TABLE `banner_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `banner_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `luas_min` int(11) NOT NULL,
  `luas_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner_finishing_hargas`
--

INSERT INTO `banner_finishing_hargas` (`id`, `banner_finishing_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:10:12'),
(2, 2, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:10:19'),
(3, 3, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:10:25'),
(4, 4, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:10:29'),
(5, 5, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(6, 6, 1, 999, 0, 1, '2026-06-15 22:05:15', '2026-06-15 22:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `banner_hargas`
--

CREATE TABLE `banner_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `banner_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `luas_min` int(11) DEFAULT NULL,
  `luas_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banner_hargas`
--

INSERT INTO `banner_hargas` (`id`, `banner_bahan_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 35000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(2, 1, 6, 20, 30000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(3, 1, 21, 999, 25000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(4, 2, 1, 5, 45000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(5, 2, 6, 20, 40000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(6, 2, 21, 999, 35000, 1, '2026-06-15 22:05:14', '2026-06-15 22:05:14'),
(7, 3, 1, 5, 45000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(8, 3, 6, 20, 40000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(9, 3, 21, 999, 35000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(10, 4, 1, 5, 60000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(11, 4, 6, 20, 55000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(12, 4, 21, 999, 50000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(13, 5, 1, 5, 50000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(14, 5, 6, 20, 45000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(15, 5, 21, 999, 40000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(16, 6, 1, 5, 40000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(17, 6, 6, 20, 35000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(18, 6, 21, 999, 30000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(19, 7, 1, 5, 42000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(20, 7, 6, 20, 37000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(21, 7, 21, 999, 32000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(22, 8, 1, 5, 55000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(23, 8, 6, 20, 50000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(24, 8, 21, 999, 45000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(25, 9, 1, 5, 38000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(26, 9, 6, 20, 33000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15'),
(27, 9, 21, 999, 28000, 1, '2026-06-15 22:05:15', '2026-06-15 22:05:15');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nomor_hp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `nama`, `nomor_hp`, `email`, `password`, `created_at`, `updated_at`) VALUES
(2, 'angga', '085851746020', 'anggalaufandy@gmail.com', '$2y$12$tC8Indkr6ItGuu6srMArIeMMoCM.Fm79.qWK9rzILbxtL0UCTjITe', '2026-06-12 08:20:09', '2026-06-12 08:20:09'),
(3, 'adit', '6285731268396', 'adit@gmail.com', '$2y$12$M/FCd8QB8jgtVoVNd28a.OhyDh5i3Hza//aamGKhE30vgohggo0a6', '2026-06-15 23:03:17', '2026-06-15 23:03:17');

-- --------------------------------------------------------

--
-- Table structure for table `cutting_bahans`
--

CREATE TABLE `cutting_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cutting_bahans`
--

INSERT INTO `cutting_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Size A3+ — Vinyl', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(2, 'Size A3+ — Bontax', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(3, 'Size A3+ — Transparan', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(4, 'Size A3+ — Art Paper 230 GSM', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(5, 'Size A3+ — Art Paper 260 GSM', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(6, 'Size A3+ — Art Paper 310 GSM', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(7, 'Mesin UV 35x50 — Transparan (Tanpa Tinta Putih)', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(8, 'Mesin UV 35x50 — Transparan (Tinta Putih)', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(9, 'Mesin UV 35x50 — Ritrama', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `cutting_finishings`
--

CREATE TABLE `cutting_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cutting_finishings`
--

INSERT INTO `cutting_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Kiss Cut', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(2, 'Die Cut', 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `cutting_finishing_hargas`
--

CREATE TABLE `cutting_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cutting_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `luas_min` int(11) NOT NULL,
  `luas_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cutting_finishing_hargas`
--

INSERT INTO `cutting_finishing_hargas` (`id`, `cutting_finishing_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(2, 2, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `cutting_hargas`
--

CREATE TABLE `cutting_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cutting_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `luas_min` int(11) DEFAULT NULL,
  `luas_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cutting_hargas`
--

INSERT INTO `cutting_hargas` (`id`, `cutting_bahan_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(2, 2, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(3, 3, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(4, 4, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(5, 5, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(6, 6, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(7, 7, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(8, 8, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23'),
(9, 9, 0, 999, 0, 1, '2026-06-16 00:25:23', '2026-06-16 00:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualans`
--

CREATE TABLE `detail_penjualans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penjualan_id` bigint(20) UNSIGNED NOT NULL,
  `nama_item` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `harga` int(10) UNSIGNED NOT NULL,
  `jenis_produksi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_penjualans`
--

INSERT INTO `detail_penjualans` (`id`, `penjualan_id`, `nama_item`, `qty`, `harga`, `jenis_produksi`, `created_at`, `updated_at`) VALUES
(5, 3, 'Cetak A3 — AP120 (2 Sisi)', 10, 75000, 'a3', '2026-06-16 08:06:42', '2026-06-16 08:06:42'),
(6, 3, 'Banner — Albatros', 1, 165000, 'banner', '2026-06-16 08:06:42', '2026-06-16 08:06:42'),
(7, 4, 'Kalender Dinding (@50 pcs)', 2, 1100000, 'a3', '2026-06-16 21:26:03', '2026-06-16 21:26:03'),
(8, 4, 'Indoor — Art Paper 150gr', 1, 110000, 'indoor', '2026-06-16 21:26:03', '2026-06-16 21:26:03'),
(9, 4, 'Banner — Albatros', 1, 110000, 'banner', '2026-06-16 21:26:03', '2026-06-16 21:26:03'),
(10, 4, 'Banner — Blackout', 1, 50000, 'banner', '2026-06-16 21:26:03', '2026-06-16 21:26:03'),
(11, 5, 'FLYER A4 1 SISI (@500 pcs)', 1, 750000, 'a3', '2026-06-18 06:00:38', '2026-06-18 06:00:38'),
(12, 6, 'Banner — Albatros', 1, 165000, 'banner', '2026-06-27 00:23:58', '2026-06-27 00:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanans`
--

CREATE TABLE `detail_pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipe` varchar(255) NOT NULL DEFAULT 'paket',
  `jenis_produksi` varchar(255) DEFAULT NULL,
  `nama_item` varchar(255) DEFAULT NULL,
  `bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `ukuran` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `estimasi_selesai` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Menunggu Produksi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `a3_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sisi` varchar(20) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `luas_m2` decimal(10,4) DEFAULT NULL,
  `finishing_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`finishing_ids`)),
  `finishing_labels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`finishing_labels`)),
  `divisi_tugas` varchar(255) DEFAULT NULL,
  `status_produksi` varchar(255) NOT NULL DEFAULT 'Proses Produksi',
  `keterangan_produksi` text DEFAULT NULL,
  `dalam_maintenance` tinyint(1) NOT NULL DEFAULT 0,
  `keterangan_maintenance` text DEFAULT NULL,
  `keranjang_item_id` varchar(255) DEFAULT NULL,
  `a3_finishing_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_desain` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanans`
--

INSERT INTO `detail_pesanans` (`id`, `pesanan_id`, `produk_id`, `tipe`, `jenis_produksi`, `nama_item`, `bahan_id`, `qty`, `ukuran`, `harga`, `estimasi_selesai`, `status`, `created_at`, `updated_at`, `a3_bahan_id`, `sisi`, `keterangan`, `luas_m2`, `finishing_ids`, `finishing_labels`, `divisi_tugas`, `status_produksi`, `keterangan_produksi`, `dalam_maintenance`, `keterangan_maintenance`, `keranjang_item_id`, `a3_finishing_id`, `file_desain`, `catatan`) VALUES
(6, 4, NULL, 'custom', 'a3', 'Cetak A3 — AP120 (2 Sisi)', 1, 10, NULL, 75000, NULL, 'Menunggu Produksi', '2026-06-16 07:55:44', '2026-06-16 08:15:51', NULL, '2 Sisi', NULL, NULL, '[\"1\"]', '[\"LAMIINASI GLOSSY\"]', 'A3', 'Selesai Finishing', 'sedang di proses', 0, NULL, '8bcf83e0-1033-488e-b737-c1aceccabcff', NULL, NULL, NULL),
(7, 4, NULL, 'custom', 'banner', 'Banner — Albatros', 8, 1, '100 x 300 cm', 165000, NULL, 'Menunggu Produksi', '2026-06-16 07:55:44', '2026-06-16 08:24:13', NULL, NULL, NULL, 3.0000, '[\"2\"]', '[\"Mata Ayam (Grommet)\"]', 'Finishing Banner', 'Selesai Finishing', NULL, 0, NULL, 'cb4c7f6c-d8b8-47ad-9c56-9626055d5a69', NULL, NULL, NULL),
(8, 5, 24, 'paket', 'a3', 'Kalender Dinding (@50 pcs)', NULL, 2, NULL, 1100000, NULL, 'Menunggu Produksi', '2026-06-16 18:46:29', '2026-06-16 21:40:30', NULL, NULL, NULL, NULL, NULL, NULL, 'A3', 'Selesai Finishing', NULL, 0, NULL, 'db597359-3562-435d-9d39-d169052db034', NULL, NULL, NULL),
(9, 5, NULL, 'custom', 'indoor', 'Indoor — Art Paper 150gr', 4, 1, '100 x 200 cm', 110000, NULL, 'Menunggu Produksi', '2026-06-16 18:46:29', '2026-06-16 21:42:04', NULL, NULL, NULL, 2.0000, '[\"5\"]', '[\"Jahit Kawat (Spiral)\"]', 'Indoor', 'Selesai Finishing', NULL, 0, NULL, 'a6561b06-c617-4758-93e7-b8a123f7a87a', NULL, NULL, NULL),
(10, 5, NULL, 'custom', 'banner', 'Banner — Albatros', 8, 1, '100 x 120 cm', 110000, NULL, 'Menunggu Produksi', '2026-06-16 18:46:29', '2026-06-16 21:27:48', NULL, NULL, NULL, 1.2000, '[\"2\"]', '[\"Mata Ayam (Grommet)\"]', 'Finishing Banner', 'Selesai Finishing', NULL, 0, NULL, '6a3500e0-6bec-4bbf-a10d-7612a3c08088', NULL, NULL, NULL),
(11, 5, NULL, 'custom', 'banner', 'Banner — Blackout', 5, 1, '100 x 50 cm', 50000, NULL, 'Menunggu Produksi', '2026-06-16 18:46:29', '2026-06-16 21:41:33', NULL, NULL, NULL, 0.5000, '[\"2\"]', '[\"Mata Ayam (Grommet)\"]', 'Finishing Banner', 'Selesai Finishing', NULL, 0, NULL, '723bb7e8-2fb9-4b80-941c-bce4acf9a5e1', NULL, NULL, NULL),
(12, 6, 18, 'paket', 'a3', 'FLYER A4 1 SISI (@500 pcs)', NULL, 1, NULL, 750000, NULL, 'Menunggu Produksi', '2026-06-18 05:35:56', '2026-06-18 06:14:35', NULL, NULL, NULL, NULL, NULL, NULL, 'A3', 'Selesai Finishing', NULL, 0, NULL, '9fc7bd03-616f-44d8-8080-2b7ef81c22be', NULL, NULL, NULL),
(13, 7, 24, 'paket', 'a3', 'Kalender Dinding (@50 pcs)', NULL, 1, NULL, 550000, NULL, 'Menunggu Produksi', '2026-06-20 07:34:19', '2026-06-20 07:34:19', NULL, NULL, NULL, NULL, NULL, NULL, 'A3', 'Proses Produksi', NULL, 0, NULL, '201784bf-43d8-40eb-8da0-2fff475c8532', NULL, NULL, NULL),
(14, 8, NULL, 'custom', 'banner', 'Banner — Albatros', 8, 1, '300 x 100 cm', 165000, NULL, 'Menunggu Produksi', '2026-06-27 00:10:01', '2026-06-27 00:27:54', NULL, NULL, 'plong atas 3 bawah 3', 3.0000, '[\"2\"]', '[\"Mata Ayam (Grommet)\"]', 'Finishing Banner', 'Selesai Finishing', NULL, 0, NULL, 'a884fc58-1cd7-4177-9146-b6c6ed44fa45', NULL, NULL, NULL),
(15, 9, 23, 'paket', 'a3', 'Undangan Pernikahan (@100 pcs)', NULL, 1, NULL, 450000, NULL, 'Menunggu Produksi', '2026-06-27 06:23:39', '2026-06-27 06:23:39', NULL, NULL, NULL, NULL, NULL, NULL, 'A3', 'Proses Produksi', NULL, 0, NULL, 'afef16ce-a0a6-483a-9563-ce78f2e1d194', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dtf_bahans`
--

CREATE TABLE `dtf_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtf_bahans`
--

INSERT INTO `dtf_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'DTF Film 30cm', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(2, 'DTF Film 60cm', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(3, 'DTF Film Cold Peel', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(4, 'DTF Film Hot Peel', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(5, 'DTF Film Premium 75 micron', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(6, 'DTF PET Transfer A4', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `dtf_finishings`
--

CREATE TABLE `dtf_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtf_finishings`
--

INSERT INTO `dtf_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Press / Setrika', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(2, 'Weeding', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(3, 'Potong Pola', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(4, 'Double Hit (White + Color)', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(5, 'Laminasi TPU', 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `dtf_finishing_hargas`
--

CREATE TABLE `dtf_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dtf_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `luas_min` int(11) NOT NULL,
  `luas_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtf_finishing_hargas`
--

INSERT INTO `dtf_finishing_hargas` (`id`, `dtf_finishing_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 999, 15000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(2, 2, 1, 999, 10000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(3, 3, 1, 999, 0, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(4, 4, 1, 999, 25000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(5, 5, 1, 999, 12000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `dtf_hargas`
--

CREATE TABLE `dtf_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dtf_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `luas_min` int(11) DEFAULT NULL,
  `luas_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtf_hargas`
--

INSERT INTO `dtf_hargas` (`id`, `dtf_bahan_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 90000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(2, 1, 6, 20, 80000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(3, 1, 21, 999, 70000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(4, 2, 1, 5, 95000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(5, 2, 6, 20, 85000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(6, 2, 21, 999, 75000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(7, 3, 1, 5, 100000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(8, 3, 6, 20, 90000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(9, 3, 21, 999, 80000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(10, 4, 1, 5, 100000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(11, 4, 6, 20, 90000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(12, 4, 21, 999, 80000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(13, 5, 1, 5, 120000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(14, 5, 6, 20, 105000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(15, 5, 21, 999, 90000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(16, 6, 1, 5, 85000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(17, 6, 6, 20, 75000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49'),
(18, 6, 21, 999, 65000, 1, '2026-06-15 22:40:49', '2026-06-15 22:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `indoor_bahans`
--

CREATE TABLE `indoor_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indoor_bahans`
--

INSERT INTO `indoor_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'HVS 80gr A3+', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(2, 'HVS 100gr A3+', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(3, 'Ivory 230gr', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(4, 'Art Paper 150gr', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(5, 'BC (Board Carton)', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(6, 'Linen', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(7, 'Concorde', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(8, 'Photo Paper Glossy', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(9, 'Vinyl Stiker Indoor', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30');

-- --------------------------------------------------------

--
-- Table structure for table `indoor_finishings`
--

CREATE TABLE `indoor_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indoor_finishings`
--

INSERT INTO `indoor_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Laminasi Glossy', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(2, 'Laminasi Doff', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(3, 'Potong Biasa', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(4, 'Lipat', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(5, 'Jahit Kawat (Spiral)', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(6, 'Cutting Stiker', 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30');

-- --------------------------------------------------------

--
-- Table structure for table `indoor_finishing_hargas`
--

CREATE TABLE `indoor_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `indoor_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `luas_min` int(11) NOT NULL,
  `luas_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indoor_finishing_hargas`
--

INSERT INTO `indoor_finishing_hargas` (`id`, `indoor_finishing_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 999, 12000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(2, 2, 1, 999, 10000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(3, 3, 1, 999, 0, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(4, 4, 1, 999, 5000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(5, 5, 1, 999, 15000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(6, 6, 1, 999, 8000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30');

-- --------------------------------------------------------

--
-- Table structure for table `indoor_hargas`
--

CREATE TABLE `indoor_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `indoor_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `luas_min` int(11) DEFAULT NULL,
  `luas_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indoor_hargas`
--

INSERT INTO `indoor_hargas` (`id`, `indoor_bahan_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 25000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(2, 1, 6, 20, 22000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(3, 1, 21, 999, 20000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(4, 2, 1, 5, 28000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(5, 2, 6, 20, 25000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(6, 2, 21, 999, 23000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(7, 3, 1, 5, 35000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(8, 3, 6, 20, 32000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(9, 3, 21, 999, 30000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(10, 4, 1, 5, 40000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(11, 4, 6, 20, 37000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(12, 4, 21, 999, 35000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(13, 5, 1, 5, 45000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(14, 5, 6, 20, 42000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(15, 5, 21, 999, 40000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(16, 6, 1, 5, 50000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(17, 6, 6, 20, 47000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(18, 6, 21, 999, 45000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(19, 7, 1, 5, 48000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(20, 7, 6, 20, 45000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(21, 7, 21, 999, 43000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(22, 8, 1, 5, 55000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(23, 8, 6, 20, 52000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(24, 8, 21, 999, 50000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(25, 9, 1, 5, 60000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(26, 9, 6, 20, 55000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30'),
(27, 9, 21, 999, 50000, 1, '2026-06-15 22:58:30', '2026-06-15 22:58:30');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keranjang_lampirans`
--

CREATE TABLE `keranjang_lampirans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `keranjang_item_id` char(36) NOT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `nama_asli` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `mime` varchar(100) DEFAULT NULL,
  `ukuran_byte` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keranjang_lampirans`
--

INSERT INTO `keranjang_lampirans` (`id`, `keranjang_item_id`, `session_id`, `nama_asli`, `path`, `mime`, `ukuran_byte`, `created_at`, `updated_at`) VALUES
(6, '8673eaf1-4e32-4252-b4fb-15938a87b5c1', 'puWVywoxXLVA4ejr422QKeXaVU4TfwFzfRpA1AUd', 'LNK Rev.jpg.jpeg', 'keranjang-lampiran/8673eaf1-4e32-4252-b4fb-15938a87b5c1/fVPkXcAgZgGab9qtXixktOmzqUfJJhcLip89o3VQ.jpg', 'image/jpeg', 2394854, '2026-06-16 09:16:31', '2026-06-16 09:16:31');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_30_163334_tambah_divisi_ke_users_table', 1),
(5, '2026_05_31_134902_create_bahans_table', 1),
(6, '2026_05_31_143042_create_produks_table', 1),
(7, '2026_05_31_144013_tambah_kolom_produk_ke_produks_table', 1),
(8, '2026_05_31_144221_create_produk_hargas_table', 1),
(9, '2026_06_04_150907_create_pesanans_table', 1),
(10, '2026_06_04_151658_create_detail_pesanans_table', 1),
(11, '2026_06_05_131618_create_sub_produks_table', 1),
(12, '2026_06_05_140000_tambah_harga_dasar_unggulan_ke_produks_table', 1),
(13, '2026_06_07_044210_create_customers_table', 1),
(14, '2026_06_11_105844_create_banners_table', 1),
(15, '2026_06_13_120000_create_a3_bahans_table', 1),
(16, '2026_06_13_130000_create_a3_finishings_table', 1),
(17, '2026_06_13_140000_create_a3_hargas_table', 1),
(18, '2026_06_13_153624_create_a3_finishing_hargas_table', 1),
(19, '2026_06_13_160000_tambah_kolom_a3_ke_detail_pesanans_table', 1),
(20, '2026_06_16_000000_tambah_username_dan_whatsapp_ke_users_table', 1),
(21, '2026_06_16_100000_rename_banners_to_slider_banners', 2),
(22, '2026_06_16_110000_create_banner_bahans_table', 2),
(23, '2026_06_16_120000_create_banner_finishings_table', 2),
(24, '2026_06_16_130000_create_banner_hargas_table', 2),
(25, '2026_06_16_140000_create_banner_finishing_hargas_table', 2),
(26, '2026_06_16_150000_create_dtf_bahans_table', 3),
(27, '2026_06_16_160000_create_dtf_finishings_table', 3),
(28, '2026_06_16_170000_create_dtf_hargas_table', 3),
(29, '2026_06_16_180000_create_dtf_finishing_hargas_table', 3),
(30, '2026_06_16_190000_create_indoor_bahans_table', 4),
(31, '2026_06_16_200000_create_indoor_finishings_table', 4),
(32, '2026_06_16_210000_create_indoor_hargas_table', 4),
(33, '2026_06_16_220000_create_indoor_finishing_hargas_table', 4),
(34, '2026_06_16_230000_create_textile_bahans_table', 5),
(35, '2026_06_16_240000_create_textile_finishings_table', 5),
(36, '2026_06_16_250000_create_textile_hargas_table', 5),
(37, '2026_06_16_260000_create_textile_finishing_hargas_table', 5),
(38, '2026_06_16_270000_rename_produks_ke_paket_produks_table', 6),
(39, '2026_06_17_100000_create_cutting_bahans_table', 7),
(40, '2026_06_17_110000_create_cutting_finishings_table', 7),
(41, '2026_06_17_120000_create_cutting_hargas_table', 7),
(42, '2026_06_17_130000_create_cutting_finishing_hargas_table', 7),
(43, '2026_06_17_140000_create_keranjang_lampirans_table', 8),
(44, '2026_06_18_100000_order_lifecycle_schema', 9),
(45, '2026_06_19_100000_rename_prefix_produksi_ke_departemen_produksi', 10),
(46, '2026_06_19_110000_hapus_prefix_bahan_dari_paket_produks_table', 11),
(47, '2026_06_16_100000_tambah_pelunasan_dan_diambil_ke_pesanan', 12),
(48, '2026_06_16_280000_tambah_dibuat_oleh_ke_pesanans_table', 13),
(49, '2026_06_17_300000_tambah_maintenance_per_item_ke_detail_pesanans', 14);

-- --------------------------------------------------------

--
-- Table structure for table `paket_produks`
--

CREATE TABLE `paket_produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jenis_perhitungan` varchar(255) NOT NULL,
  `harga_dasar` bigint(20) DEFAULT NULL,
  `departemen_produksi` varchar(50) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `gambar` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paket_produks`
--

INSERT INTO `paket_produks` (`id`, `kategori`, `nama_produk`, `jenis_perhitungan`, `harga_dasar`, `departemen_produksi`, `aktif`, `gambar`, `keterangan`, `created_at`, `updated_at`, `unggulan`) VALUES
(18, 'Paket A3', 'FLYER A4 1 SISI (@500 pcs)', 'Paket', 750000, 'a3', 1, 'produk/vj5ftprzT2GNBsAvoP4ci9OUqS3UCX4esjjnYRIB.png', 'Menggunakan Kertas AP120 dengan, sudah terpotong ukuran A4', '2026-06-13 20:07:21', '2026-06-16 07:50:52', 1),
(23, 'Foto & Frame', 'Undangan Pernikahan (@100 pcs)', 'Paket', 450000, 'a3', 1, 'produk/IeRMqCKFItvWScrO2nBgXq2kgKMCyAJfNAkx0DmQ.png', 'Ivory 260gr, sudah lipat', '2026-06-16 00:25:21', '2026-06-16 07:46:24', 1),
(24, 'Plotter', 'Kalender Dinding (@50 pcs)', 'Paket', 550000, 'a3', 1, 'produk/94v34TKhXDLJnpy6TLsxPsjhBI1tNUkoCgWgAaC1.png', 'Art paper, spiral atas', '2026-06-16 00:25:21', '2026-06-16 07:50:19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `paket_produk_hargas`
--

CREATE TABLE `paket_produk_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `nama_varian` varchar(255) NOT NULL,
  `minimal_qty` int(11) NOT NULL DEFAULT 1,
  `harga` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_pesanans`
--

CREATE TABLE `pembayaran_pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `metode` varchar(255) DEFAULT NULL,
  `bukti_path` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran_pesanans`
--

INSERT INTO `pembayaran_pesanans` (`id`, `pesanan_id`, `jumlah`, `metode`, `bukti_path`, `keterangan`, `user_id`, `created_at`, `updated_at`) VALUES
(2, 4, 240000, 'QRIS', NULL, NULL, NULL, '2026-06-16 08:57:18', '2026-06-16 08:57:18'),
(3, 5, 500000, 'Tunai', NULL, NULL, NULL, '2026-06-16 18:49:32', '2026-06-16 18:49:32'),
(4, 5, 250000, 'Tunai', NULL, NULL, NULL, '2026-06-16 21:25:50', '2026-06-16 21:25:50'),
(5, 5, 620000, 'Tunai', NULL, NULL, NULL, '2026-06-16 21:44:08', '2026-06-16 21:44:08'),
(6, 6, 750000, 'Tunai', NULL, NULL, NULL, '2026-06-18 06:18:41', '2026-06-18 06:18:41'),
(7, 8, 165000, 'Tunai', NULL, NULL, 16, '2026-06-27 00:33:16', '2026-06-27 00:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `penjualans`
--

CREATE TABLE `penjualans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `kode_unik` varchar(255) NOT NULL,
  `customer_nama` varchar(255) NOT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `jenis_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` varchar(255) DEFAULT NULL,
  `kasir_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penjualans`
--

INSERT INTO `penjualans` (`id`, `pesanan_id`, `kode_unik`, `customer_nama`, `total`, `jenis_pembayaran`, `status_pembayaran`, `kasir_id`, `created_at`, `updated_at`) VALUES
(3, 4, 'JQEGJFKOCV', 'adit', 240000, 'Bayar Saat Ambil', 'Lunas', NULL, '2026-06-16 08:06:42', '2026-06-16 08:57:18'),
(4, 5, 'HD41DEW0CK', 'adit', 1370000, 'DP', 'Lunas', NULL, '2026-06-16 21:26:03', '2026-06-16 21:44:08'),
(5, 6, 'NMSMBL8ADH', 'angga', 750000, 'Bayar Saat Ambil', 'Lunas', NULL, '2026-06-18 06:00:38', '2026-06-18 06:18:41'),
(6, 8, 'FCFHFNY9RC', 'angga', 165000, 'Bayar Saat Ambil', 'Lunas', 16, '2026-06-27 00:23:58', '2026-06-27 00:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `kode_unik` varchar(255) NOT NULL,
  `nama_customer` varchar(255) NOT NULL,
  `nomor_hp` varchar(255) NOT NULL,
  `total_harga` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(50) NOT NULL DEFAULT 'Review Admin',
  `estimasi_selesai` timestamp NULL DEFAULT NULL,
  `folder_cetak` varchar(255) DEFAULT NULL,
  `jenis_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` varchar(255) NOT NULL DEFAULT 'Belum Lunas',
  `divisi_aktif` varchar(255) DEFAULT NULL,
  `bukti_transfer_path` varchar(255) DEFAULT NULL,
  `keterangan_admin` text DEFAULT NULL,
  `diambil_at` timestamp NULL DEFAULT NULL,
  `diambil_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanans`
--

INSERT INTO `pesanans` (`id`, `customer_id`, `dibuat_oleh`, `kode_unik`, `nama_customer`, `nomor_hp`, `total_harga`, `status`, `estimasi_selesai`, `folder_cetak`, `jenis_pembayaran`, `status_pembayaran`, `divisi_aktif`, `bukti_transfer_path`, `keterangan_admin`, `diambil_at`, `diambil_oleh`, `created_at`, `updated_at`) VALUES
(4, 3, NULL, 'JQEGJFKOCV', 'adit', '6285731268396', 240000, 'Order Sudah Diambil', '2026-06-17 19:00:00', 'Ashanty', 'Bayar Saat Ambil', 'Lunas', NULL, NULL, 'Oke sudha bisa naik cetak', '2026-06-16 09:06:36', NULL, '2026-06-16 07:55:44', '2026-06-16 09:06:36'),
(5, 3, NULL, 'HD41DEW0CK', 'adit', '6285731268396', 1370000, 'Order Sudah Diambil', '2026-06-17 04:47:00', 'Salsabila', 'DP', 'Lunas', NULL, 'bukti-transfer/bXIt6HPqW2UtjEkeFsgyg7JnyGX644sFIJcWC99F.png', NULL, '2026-06-16 23:40:39', NULL, '2026-06-16 18:46:29', '2026-06-16 23:40:39'),
(6, 2, NULL, 'NMSMBL8ADH', 'angga', '085851746020', 750000, 'Order Sudah Diambil', '2026-06-18 13:45:00', 'ANGGA (ADMFBR)', 'Bayar Saat Ambil', 'Lunas', NULL, NULL, 'Cetak Flyer 1 sisi', '2026-06-19 20:40:43', NULL, '2026-06-18 05:35:56', '2026-06-19 20:40:43'),
(7, 2, NULL, 'QKBT6PXLYH', 'angga', '085851746020', 550000, 'Review Admin', NULL, NULL, NULL, 'Belum Lunas', NULL, NULL, NULL, NULL, NULL, '2026-06-20 07:34:19', '2026-06-20 07:34:19'),
(8, 2, NULL, 'FCFHFNY9RC', 'angga', '085851746020', 165000, 'Order Sudah Diambil', '2026-06-27 08:13:00', 'ANGGA (ADMBRO)', 'Bayar Saat Ambil', 'Lunas', NULL, NULL, NULL, '2026-06-27 00:37:55', 16, '2026-06-27 00:10:01', '2026-06-27 00:37:55'),
(9, 2, NULL, 'V9QYOG7WRO', 'angga', '085851746020', 450000, 'Review Kasir', '2026-06-27 13:50:00', 'ANGGA (ADMBRO)', 'Bayar Saat Ambil', 'Bayar Saat Ambil', NULL, NULL, NULL, NULL, NULL, '2026-06-27 06:23:39', '2026-06-27 06:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_lampirans`
--

CREATE TABLE `pesanan_lampirans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detail_pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `nama_asli` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `mime` varchar(255) DEFAULT NULL,
  `ukuran_byte` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan_lampirans`
--

INSERT INTO `pesanan_lampirans` (`id`, `detail_pesanan_id`, `nama_asli`, `path`, `mime`, `ukuran_byte`, `created_at`, `updated_at`) VALUES
(4, 6, 'Pokphand.jpg.jpeg', 'keranjang-lampiran/8bcf83e0-1033-488e-b737-c1aceccabcff/SXdM4Cdg6fkUTDy4eursLdj1xKOFEAIwVdlc8FG3.jpg', 'image/jpeg', 3297130, '2026-06-16 07:55:44', '2026-06-16 07:55:44'),
(5, 7, 'ChatGPT Image Jun 11, 2026, 11_44_58 AM.png', 'keranjang-lampiran/cb4c7f6c-d8b8-47ad-9c56-9626055d5a69/ZFrKCUiDd5jjrN8ziOlG6ahtz1cmaREtCt7sEMos.png', 'image/png', 2988508, '2026-06-16 07:55:44', '2026-06-16 07:55:44'),
(6, 9, 'Aneka coffee.jpg.jpeg', 'keranjang-lampiran/a6561b06-c617-4758-93e7-b8a123f7a87a/IyxXJq07XOoYWdDuDnMtIM4uLSlQi28h38FPv0NO.jpg', 'image/jpeg', 3116954, '2026-06-16 18:46:29', '2026-06-16 18:46:29'),
(7, 10, 'IMCP.jpg.jpeg', 'keranjang-lampiran/6a3500e0-6bec-4bbf-a10d-7612a3c08088/CQb0rCwkubdMLoaIyjOi6zyAvimpX8TIDY2daa9X.jpg', 'image/jpeg', 2596403, '2026-06-16 18:46:29', '2026-06-16 18:46:29'),
(8, 11, 'Copy of GCBC 2024.png', 'keranjang-lampiran/723bb7e8-2fb9-4b80-941c-bce4acf9a5e1/w5xdaYj7jwMNbbz4iSui5ZggJK1xnnE5wsCHFmod.png', 'image/png', 1452355, '2026-06-16 18:46:29', '2026-06-16 18:46:29'),
(9, 14, 'nyohh.png', 'keranjang-lampiran/a884fc58-1cd7-4177-9146-b6c6ed44fa45/HmlbpY0UqY1ikSEvXKADrbV2TuPKQKrgyh2lenks.png', 'image/png', 2205100, '2026-06-27 00:10:01', '2026-06-27 00:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_status_histories`
--

CREATE TABLE `pesanan_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `detail_pesanan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_dari` varchar(255) DEFAULT NULL,
  `status_ke` varchar(255) NOT NULL,
  `divisi` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan_status_histories`
--

INSERT INTO `pesanan_status_histories` (`id`, `pesanan_id`, `detail_pesanan_id`, `status_dari`, `status_ke`, `divisi`, `user_id`, `keterangan`, `created_at`) VALUES
(10, 4, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-16 07:55:44'),
(11, 4, NULL, 'Review Admin', 'Menunggu Pembayaran', 'Admin', NULL, 'Disetujui admin, menunggu pembayaran pelanggan', '2026-06-16 08:02:05'),
(12, 4, NULL, 'Menunggu Pembayaran', 'Review Kasir', NULL, NULL, 'Pelanggan mengirim pembayaran: Bayar Saat Ambil', '2026-06-16 08:03:40'),
(13, 4, NULL, 'Review Kasir', 'Produksi', 'A3', NULL, 'Diteruskan ke produksi oleh kasir', '2026-06-16 08:06:42'),
(14, 4, NULL, 'Produksi', 'Review Head Produksi', 'Finishing Banner', NULL, 'Semua item selesai finishing, menunggu review Head Produksi', '2026-06-16 08:24:13'),
(15, 4, NULL, 'Review Head Produksi', 'Order Selesai', 'Head Produksi', 1, 'Order selesai, siap diambil', '2026-06-16 08:24:55'),
(16, 4, NULL, 'Order Selesai', 'Order Sudah Diambil', 'Admin', NULL, 'Pesanan sudah diambil pelanggan', '2026-06-16 09:06:36'),
(17, 5, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-16 18:46:29'),
(18, 5, NULL, 'Review Admin', 'Menunggu Pembayaran', 'Admin', NULL, 'Disetujui admin, menunggu pembayaran pelanggan', '2026-06-16 18:48:14'),
(19, 5, NULL, 'Menunggu Pembayaran', 'Review Kasir', NULL, NULL, 'Pelanggan mengirim pembayaran: DP', '2026-06-16 18:49:05'),
(20, 5, NULL, 'Review Kasir', 'Produksi', 'A3', NULL, 'Diteruskan ke produksi oleh kasir', '2026-06-16 21:26:02'),
(21, 5, NULL, 'Produksi', 'Maintenance item', 'Head Produksi', 1, 'Item maintenance: Kalender Dinding (@50 pcs) — Mesin Xerox rusak', '2026-06-16 21:34:58'),
(22, 5, 8, 'Produksi', 'Lanjut produksi item', 'Head Produksi', 1, 'Kalender Dinding (@50 pcs) dikembalikan ke antrian divisi A3', '2026-06-16 21:39:31'),
(23, 5, NULL, 'Produksi', 'Review Head Produksi', 'Indoor', NULL, 'Semua item selesai finishing, menunggu review Head Produksi', '2026-06-16 21:42:04'),
(24, 5, NULL, 'Review Head Produksi', 'Pelunasan Order', 'Head Produksi', 1, 'Order selesai produksi, menunggu pelunasan di kasir', '2026-06-16 21:42:45'),
(25, 5, NULL, 'Pelunasan Order', 'Order Selesai', 'Kasir', NULL, 'Pelunasan selesai, order siap diambil', '2026-06-16 23:36:03'),
(26, 5, NULL, 'Order Selesai', 'Order Sudah Diambil', 'Admin', NULL, 'Pesanan sudah diambil pelanggan', '2026-06-16 23:40:39'),
(27, 6, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-18 05:35:56'),
(28, 6, NULL, 'Review Admin', 'Menunggu Pembayaran', 'Admin', NULL, 'Disetujui admin, menunggu pembayaran pelanggan', '2026-06-18 05:45:16'),
(29, 6, NULL, 'Menunggu Pembayaran', 'Review Kasir', 'Head Produksi', 1, 'Pelanggan mengirim pembayaran: Bayar Saat Ambil', '2026-06-18 05:56:30'),
(30, 6, NULL, 'Review Kasir', 'Produksi', 'A3', NULL, 'Diteruskan ke produksi oleh kasir', '2026-06-18 06:00:37'),
(31, 6, NULL, 'Produksi', 'Review Head Produksi', 'A3', NULL, 'Semua item selesai finishing, menunggu review Head Produksi', '2026-06-18 06:14:35'),
(32, 6, NULL, 'Review Head Produksi', 'Pelunasan Order', 'Head Produksi', 1, 'Order selesai produksi, menunggu pelunasan di kasir', '2026-06-18 06:17:05'),
(33, 6, NULL, 'Pelunasan Order', 'Order Selesai', 'Kasir', NULL, 'Pelunasan selesai, order siap diambil', '2026-06-18 06:18:41'),
(34, 6, NULL, 'Order Selesai', 'Order Sudah Diambil', 'Admin', NULL, 'Pesanan sudah diambil pelanggan', '2026-06-19 20:40:43'),
(35, 7, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-20 07:34:19'),
(36, 8, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-27 00:10:01'),
(37, 8, NULL, 'Review Admin', 'Menunggu Pembayaran', 'Admin', 14, 'Disetujui admin, menunggu pembayaran pelanggan', '2026-06-27 00:14:23'),
(38, 8, NULL, 'Menunggu Pembayaran', 'Review Kasir', NULL, NULL, 'Pelanggan mengirim pembayaran: Bayar Saat Ambil', '2026-06-27 00:21:13'),
(39, 8, NULL, 'Review Kasir', 'Produksi', 'Banner', 16, 'Diteruskan ke produksi oleh kasir', '2026-06-27 00:23:58'),
(40, 8, NULL, 'Produksi', 'Review Head Produksi', 'Finishing Banner', 17, 'Semua item selesai finishing, menunggu review Head Produksi', '2026-06-27 00:27:54'),
(41, 8, NULL, 'Review Head Produksi', 'Pelunasan Order', 'Head Produksi', 1, 'Order selesai produksi, menunggu pelunasan di kasir', '2026-06-27 00:29:00'),
(42, 8, NULL, 'Pelunasan Order', 'Order Selesai', 'Kasir', 16, 'Pelunasan selesai, order siap diambil', '2026-06-27 00:33:16'),
(43, 8, NULL, 'Order Selesai', 'Order Sudah Diambil', 'Kasir', 16, 'Pesanan sudah diambil pelanggan', '2026-06-27 00:37:55'),
(44, 9, NULL, 'Review Admin', 'Review Admin', NULL, NULL, 'Pesanan dibuat dari checkout', '2026-06-27 06:23:39'),
(45, 9, NULL, 'Review Admin', 'Menunggu Pembayaran', 'Admin', 14, 'Disetujui admin, menunggu pembayaran pelanggan', '2026-06-27 06:45:04'),
(46, 9, NULL, 'Menunggu Pembayaran', 'Review Kasir', NULL, NULL, 'Pelanggan mengirim pembayaran: Bayar Saat Ambil', '2026-06-27 06:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `rekening_banks`
--

CREATE TABLE `rekening_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bank` varchar(255) NOT NULL,
  `nomor_rekening` varchar(255) NOT NULL,
  `atas_nama` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rekening_banks`
--

INSERT INTO `rekening_banks` (`id`, `nama_bank`, `nomor_rekening`, `atas_nama`, `aktif`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'BCA', '1990890320', 'Ahmad Dzikrulloh', 1, 0, '2026-06-16 08:00:19', '2026-06-16 08:00:19'),
(2, 'BRI', '200101010579506', 'Ahmad Dzikrulloh Ash Shofi', 1, 0, '2026-06-16 08:00:19', '2026-06-16 08:00:19'),
(3, 'MANDIRI', '1440022841685', 'Akhmad Dzikrulloh', 1, 0, '2026-06-16 08:00:19', '2026-06-16 08:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('gYHLvb6ULa0qfr5YTsnw0w7L1MwKQuzTA6DE6cdf', 14, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiUlhScVRMS2lrSkNBUHhzbG9sMmdXeE9VaWc2WkJuaG9qa1Y3ZUR6RCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ub3RhLXBlc2FuYW4vNy9jZXRhayI7czo1OiJyb3V0ZSI7czoxMDoibm90YS5jZXRhayI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MTE6ImN1c3RvbWVyX2lkIjtpOjI7czoxMzoiY3VzdG9tZXJfbmFtYSI7czo1OiJhbmdnYSI7czoxMToiY3VzdG9tZXJfaHAiO3M6MTI6IjA4NTg1MTc0NjAyMCI7czoxNDoiY3VzdG9tZXJfZW1haWwiO3M6MjM6ImFuZ2dhbGF1ZmFuZHlAZ21haWwuY29tIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNDt9', 1782611077),
('MVRzJK1KgNFZq5VUyGbZA8dK96EoKryUJMPtUrXs', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQVQwNlBjc3NEMjdxV3h2VFAxWGtkZVlnOGYxRkg1cTJ6UDBXYVNEdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1783084138);

-- --------------------------------------------------------

--
-- Table structure for table `slider_banners`
--

CREATE TABLE `slider_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slider_banners`
--

INSERT INTO `slider_banners` (`id`, `judul`, `gambar`, `aktif`, `urutan`, `created_at`, `updated_at`) VALUES
(1, '1', 'slider-banner/Zxmw2FzCzyONQpDQM1bZjshUYQ9qrVuBvGcKlhLi.jpg', 1, 1, '2026-06-16 07:54:13', '2026-06-16 07:54:13'),
(2, '2', 'slider-banner/HtmTgjyexpCdYJLLAfKjfLCyxlpWxYzJ6HHhXLmc.jpg', 1, 2, '2026-06-16 07:54:26', '2026-06-16 07:54:26');

-- --------------------------------------------------------

--
-- Table structure for table `sub_paket_produks`
--

CREATE TABLE `sub_paket_produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `nama_sub_produk` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `textile_bahans`
--

CREATE TABLE `textile_bahans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `textile_bahans`
--

INSERT INTO `textile_bahans` (`id`, `nama_bahan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Cotton Combed 24s', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(2, 'Cotton Combed 30s', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(3, 'Polyester', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(4, 'Dri-Fit', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(5, 'Fleece', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(6, 'TC (Teteron Cotton)', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(7, 'Rib Cotton', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `textile_finishings`
--

CREATE TABLE `textile_finishings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_finishing` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `textile_finishings`
--

INSERT INTO `textile_finishings` (`id`, `nama_finishing`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Sablon Plastisol', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(2, 'Sablon DTF Transfer', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(3, 'Bordir', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(4, 'Jahit', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(5, 'Potong Pola', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(6, 'Press', 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `textile_finishing_hargas`
--

CREATE TABLE `textile_finishing_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `textile_finishing_id` bigint(20) UNSIGNED NOT NULL,
  `luas_min` int(11) NOT NULL,
  `luas_max` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `textile_finishing_hargas`
--

INSERT INTO `textile_finishing_hargas` (`id`, `textile_finishing_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 999, 20000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(2, 2, 1, 999, 18000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(3, 3, 1, 999, 35000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(4, 4, 1, 999, 15000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(5, 5, 1, 999, 0, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(6, 6, 1, 999, 12000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `textile_hargas`
--

CREATE TABLE `textile_hargas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `textile_bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `luas_min` int(11) DEFAULT NULL,
  `luas_max` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `textile_hargas`
--

INSERT INTO `textile_hargas` (`id`, `textile_bahan_id`, `luas_min`, `luas_max`, `harga`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 75000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(2, 1, 6, 20, 68000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(3, 1, 21, 999, 60000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(4, 2, 1, 5, 80000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(5, 2, 6, 20, 72000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(6, 2, 21, 999, 65000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(7, 3, 1, 5, 65000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(8, 3, 6, 20, 58000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(9, 3, 21, 999, 52000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(10, 4, 1, 5, 95000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(11, 4, 6, 20, 85000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(12, 4, 21, 999, 75000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(13, 5, 1, 5, 110000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(14, 5, 6, 20, 98000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(15, 5, 21, 999, 88000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(16, 6, 1, 5, 70000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(17, 6, 6, 20, 63000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(18, 6, 21, 999, 56000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(19, 7, 1, 5, 85000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(20, 7, 6, 20, 76000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12'),
(21, 7, 21, 999, 68000, 1, '2026-06-15 23:05:12', '2026-06-15 23:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `divisi` varchar(255) NOT NULL DEFAULT 'Head Produksi',
  `nomor_whatsapp` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `divisi`, `nomor_whatsapp`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'princess', 'princess', 'princess@makmur.local', 'Head Produksi', '620000000001', NULL, '$2y$12$.n6TtZlTM4JmPJjNmw4VW.yOvRWjFzo./.5QWekwKy3mqIyKnVW.O', NULL, NULL, '2026-05-30 09:53:43'),
(14, 'sibro', 'sibro', 'sibro@yahoo.com', 'Admin', '6212345678901', NULL, '$2y$12$0SrWFskz1XAc/KIClQ/kEejy2566HS3qk2AugQ5aAN48lFc2Goll.', NULL, '2026-06-27 00:05:01', '2026-06-27 00:05:01'),
(15, 'khoir', 'khoir', 'khoir666@gmail.com', 'Banner', '6212345678902', NULL, '$2y$12$1QlwWWY3uEQnvDrXwseRuuZzi5gRVKjT/xLQ3MjFTqEd1x16uxrxS', NULL, '2026-06-27 00:05:43', '2026-06-27 00:05:43'),
(16, 'yayuk', 'yayuk', 'yayuk@gmail.com', 'Kasir', '6212345678903', NULL, '$2y$12$ICx2gSp85bBcwO8QzqACm.4n39r9BXUEgDgkjJwrrvmOF2MI5.pN6', NULL, '2026-06-27 00:06:17', '2026-06-27 00:06:17'),
(17, 'soleh', 'soleh', 'solehaja@gmail.com', 'Finishing Banner', '6212345678904', NULL, '$2y$12$zX/EcCMufErq2AebD5gNlO2V8HN/WDODKVEYV8c7o9AFrUwx.f/mW', NULL, '2026-06-27 00:26:37', '2026-06-27 00:26:37'),
(18, 'lana', 'lana', 'lana123@gmail.com', 'Cutting', '6212345678905', NULL, '$2y$12$vzusrDVqYt4jGVLhyyvTMOCO11aTFskyqwIRZNY4ZGBeE9G1UI/5K', NULL, '2026-06-27 04:37:19', '2026-06-27 04:37:19'),
(19, 'rapek', 'rapek', 'rapek666@gmail.com', 'Indoor', '6212345678906', NULL, '$2y$12$YuVZWWMMU8.sggyqdyMWpesKhb7Pmobz/D8VhsJQCn7Gnvrar4KYq', NULL, '2026-06-27 04:38:32', '2026-06-27 04:38:32'),
(20, 'hapit', 'hapit', 'hapit123@gmail.com', 'DTF', '6212345678907', NULL, '$2y$12$eIj9Mvwx7UWe0pkB2eKB6OvzyJaRRcRpH0QcVsWciP/AK2Ls3cmwC', NULL, '2026-06-27 04:39:37', '2026-06-27 04:39:37'),
(21, 'paul', 'paul', 'paul123@gmailcom', 'Textile', '6212345678908', NULL, '$2y$12$Xzf3PONo2mKXqUEOOPdk5u7cjfI8.HAShB5f6Oe6bQpAu9K1LnyHC', NULL, '2026-06-27 04:40:25', '2026-06-27 04:40:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a3_bahans`
--
ALTER TABLE `a3_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `a3_finishings`
--
ALTER TABLE `a3_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `a3_finishing_hargas`
--
ALTER TABLE `a3_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `a3_hargas`
--
ALTER TABLE `a3_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bahans`
--
ALTER TABLE `bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_bahans`
--
ALTER TABLE `banner_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_finishings`
--
ALTER TABLE `banner_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_finishing_hargas`
--
ALTER TABLE `banner_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_hargas`
--
ALTER TABLE `banner_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_nomor_hp_unique` (`nomor_hp`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `cutting_bahans`
--
ALTER TABLE `cutting_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cutting_finishings`
--
ALTER TABLE `cutting_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cutting_finishing_hargas`
--
ALTER TABLE `cutting_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cutting_hargas`
--
ALTER TABLE `cutting_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_penjualans_penjualan_id_foreign` (`penjualan_id`);

--
-- Indexes for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_pesanans_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `detail_pesanans_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `dtf_bahans`
--
ALTER TABLE `dtf_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dtf_finishings`
--
ALTER TABLE `dtf_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dtf_finishing_hargas`
--
ALTER TABLE `dtf_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dtf_hargas`
--
ALTER TABLE `dtf_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `indoor_bahans`
--
ALTER TABLE `indoor_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indoor_finishings`
--
ALTER TABLE `indoor_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indoor_finishing_hargas`
--
ALTER TABLE `indoor_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indoor_hargas`
--
ALTER TABLE `indoor_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keranjang_lampirans`
--
ALTER TABLE `keranjang_lampirans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `keranjang_lampirans_keranjang_item_id_index` (`keranjang_item_id`),
  ADD KEY `keranjang_lampirans_session_id_index` (`session_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_produks`
--
ALTER TABLE `paket_produks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_produk_hargas`
--
ALTER TABLE `paket_produk_hargas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paket_produk_hargas_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pembayaran_pesanans`
--
ALTER TABLE `pembayaran_pesanans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_pesanans_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `pembayaran_pesanans_user_id_foreign` (`user_id`);

--
-- Indexes for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualans_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `penjualans_kasir_id_foreign` (`kasir_id`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanans_kode_unik_unique` (`kode_unik`),
  ADD KEY `pesanans_customer_id_foreign` (`customer_id`),
  ADD KEY `pesanans_diambil_oleh_foreign` (`diambil_oleh`),
  ADD KEY `pesanans_dibuat_oleh_foreign` (`dibuat_oleh`);

--
-- Indexes for table `pesanan_lampirans`
--
ALTER TABLE `pesanan_lampirans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_lampirans_detail_pesanan_id_foreign` (`detail_pesanan_id`);

--
-- Indexes for table `pesanan_status_histories`
--
ALTER TABLE `pesanan_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_status_histories_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `pesanan_status_histories_detail_pesanan_id_foreign` (`detail_pesanan_id`),
  ADD KEY `pesanan_status_histories_user_id_foreign` (`user_id`);

--
-- Indexes for table `rekening_banks`
--
ALTER TABLE `rekening_banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `slider_banners`
--
ALTER TABLE `slider_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_paket_produks`
--
ALTER TABLE `sub_paket_produks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_paket_produks_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `textile_bahans`
--
ALTER TABLE `textile_bahans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `textile_finishings`
--
ALTER TABLE `textile_finishings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `textile_finishing_hargas`
--
ALTER TABLE `textile_finishing_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `textile_hargas`
--
ALTER TABLE `textile_hargas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_nomor_whatsapp_unique` (`nomor_whatsapp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a3_bahans`
--
ALTER TABLE `a3_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `a3_finishings`
--
ALTER TABLE `a3_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `a3_finishing_hargas`
--
ALTER TABLE `a3_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `a3_hargas`
--
ALTER TABLE `a3_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `bahans`
--
ALTER TABLE `bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banner_bahans`
--
ALTER TABLE `banner_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `banner_finishings`
--
ALTER TABLE `banner_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `banner_finishing_hargas`
--
ALTER TABLE `banner_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `banner_hargas`
--
ALTER TABLE `banner_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cutting_bahans`
--
ALTER TABLE `cutting_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cutting_finishings`
--
ALTER TABLE `cutting_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cutting_finishing_hargas`
--
ALTER TABLE `cutting_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cutting_hargas`
--
ALTER TABLE `cutting_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `dtf_bahans`
--
ALTER TABLE `dtf_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dtf_finishings`
--
ALTER TABLE `dtf_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dtf_finishing_hargas`
--
ALTER TABLE `dtf_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dtf_hargas`
--
ALTER TABLE `dtf_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `indoor_bahans`
--
ALTER TABLE `indoor_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `indoor_finishings`
--
ALTER TABLE `indoor_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `indoor_finishing_hargas`
--
ALTER TABLE `indoor_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `indoor_hargas`
--
ALTER TABLE `indoor_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keranjang_lampirans`
--
ALTER TABLE `keranjang_lampirans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `paket_produks`
--
ALTER TABLE `paket_produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `paket_produk_hargas`
--
ALTER TABLE `paket_produk_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran_pesanans`
--
ALTER TABLE `pembayaran_pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `penjualans`
--
ALTER TABLE `penjualans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesanan_lampirans`
--
ALTER TABLE `pesanan_lampirans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesanan_status_histories`
--
ALTER TABLE `pesanan_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `rekening_banks`
--
ALTER TABLE `rekening_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `slider_banners`
--
ALTER TABLE `slider_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_paket_produks`
--
ALTER TABLE `sub_paket_produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `textile_bahans`
--
ALTER TABLE `textile_bahans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `textile_finishings`
--
ALTER TABLE `textile_finishings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `textile_finishing_hargas`
--
ALTER TABLE `textile_finishing_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `textile_hargas`
--
ALTER TABLE `textile_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_penjualans`
--
ALTER TABLE `detail_penjualans`
  ADD CONSTRAINT `detail_penjualans_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD CONSTRAINT `detail_pesanans_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `paket_produks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `paket_produk_hargas`
--
ALTER TABLE `paket_produk_hargas`
  ADD CONSTRAINT `paket_produk_hargas_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `paket_produks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran_pesanans`
--
ALTER TABLE `pembayaran_pesanans`
  ADD CONSTRAINT `pembayaran_pesanans_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_pesanans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD CONSTRAINT `penjualans_kasir_id_foreign` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penjualans_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD CONSTRAINT `pesanans_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pesanans_diambil_oleh_foreign` FOREIGN KEY (`diambil_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pesanans_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pesanan_lampirans`
--
ALTER TABLE `pesanan_lampirans`
  ADD CONSTRAINT `pesanan_lampirans_detail_pesanan_id_foreign` FOREIGN KEY (`detail_pesanan_id`) REFERENCES `detail_pesanans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan_status_histories`
--
ALTER TABLE `pesanan_status_histories`
  ADD CONSTRAINT `pesanan_status_histories_detail_pesanan_id_foreign` FOREIGN KEY (`detail_pesanan_id`) REFERENCES `detail_pesanans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pesanan_status_histories_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesanan_status_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sub_paket_produks`
--
ALTER TABLE `sub_paket_produks`
  ADD CONSTRAINT `sub_paket_produks_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `paket_produks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
