-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 03:34 PM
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
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `nomor_hp` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `nama`, `nomor_hp`, `email`, `password`, `created_at`, `updated_at`) VALUES
(2, 'angga', '085851746020', 'anggalaufandy@gmail.com', '$2y$12$tC8Indkr6ItGuu6srMArIeMMoCM.Fm79.qWK9rzILbxtL0UCTjITe', '2026-06-12 08:20:09', '2026-06-12 08:20:09');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanans`
--

CREATE TABLE `detail_pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `ukuran` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `estimasi_selesai` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Menunggu Produksi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `a3_bahan_id` bigint(20) DEFAULT NULL,
  `sisi` varchar(20) DEFAULT NULL,
  `a3_finishing_id` bigint(20) DEFAULT NULL,
  `file_desain` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanans`
--

INSERT INTO `detail_pesanans` (`id`, `pesanan_id`, `produk_id`, `qty`, `ukuran`, `harga`, `estimasi_selesai`, `status`, `created_at`, `updated_at`, `a3_bahan_id`, `sisi`, `a3_finishing_id`, `file_desain`, `catatan`) VALUES
(1, 1, 17, 1, NULL, 20000, NULL, 'Menunggu Produksi', '2026-06-13 03:50:59', '2026-06-13 03:50:59', NULL, NULL, NULL, NULL, NULL);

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
(4, '2026_05_30_163334_tambah_divisi_ke_users_table', 2),
(5, '2026_05_31_134902_create_bahans_table', 3),
(6, '2026_05_31_143042_create_produks_table', 4),
(7, '2026_05_31_144013_tambah_kolom_produk_ke_produks_table', 5),
(8, '2026_05_31_144221_create_produk_hargas_table', 6),
(9, '2026_06_04_150907_create_pesanans_table', 6),
(10, '2026_06_04_151658_create_detail_pesanans_table', 7),
(11, '2026_06_05_131618_create_sub_produks_table', 8),
(12, '2026_06_07_044210_create_customers_table', 9),
(13, '2026_06_11_105844_create_banners_table', 10),
(14, '2026_06_13_153624_create_a3_finishing_hargas_table', 11);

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
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_unik` varchar(255) NOT NULL,
  `nama_customer` varchar(255) NOT NULL,
  `nomor_hp` varchar(255) NOT NULL,
  `status` enum('Menunggu Verifikasi','Terverifikasi','Menunggu Pembayaran','DP','Lunas','Bayar Saat Ambil','Produksi','Done','Diambil','Maintenance') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanans`
--

INSERT INTO `pesanans` (`id`, `kode_unik`, `nama_customer`, `nomor_hp`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ORD-1781347859', 'angga', '085851746020', 'Menunggu Verifikasi', '2026-06-13 03:50:59', '2026-06-13 03:50:59');

-- --------------------------------------------------------

--
-- Table structure for table `produks`
--

CREATE TABLE `produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `bahan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis_perhitungan` varchar(255) NOT NULL,
  `harga_dasar` bigint(20) DEFAULT NULL,
  `produk_sistem` varchar(50) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `gambar` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produks`
--

INSERT INTO `produks` (`id`, `kategori`, `nama_produk`, `bahan_id`, `jenis_perhitungan`, `harga_dasar`, `produk_sistem`, `aktif`, `gambar`, `keterangan`, `created_at`, `updated_at`, `unggulan`) VALUES
(17, 'Outdoor', 'BANNER', NULL, 'm2', 20000, '1', 1, 'produk/1u7XzosXln4fkgjatTu9HbhwjdWnmKSPLk8Usqsh.jpg', 'Banner Biasa', '2026-06-12 08:17:42', '2026-06-12 08:44:49', 1),
(18, 'Paket A3', 'FLYER A4 1 SISI (@500 pcs)', NULL, 'Paket', 515000, NULL, 1, 'produk/zvftK4x9zBGoHekRDZb7RNyglNXSDxZixUPLvfOE.jpg', 'Menggunakan Kertas AP120 dengan, sudah terpotong ukuran A4', '2026-06-13 20:07:21', '2026-06-13 20:07:21', 0),
(19, 'Paket A3', 'CETAK A3', NULL, 'PCS', 0, 'A3', 1, 'produk/2lMA6kMRTai9BR4HePP2DLEyyifdlrLRasgE2H2v.jpg', 'Tersedia AP120, AP150, AP210, AP230,  AP260, AP 310, IVORY, LINEN, CONCORDE, BC, HVS, BONTAX, BONTAX HVS, VINYL SUSU, VINYL TRANSPARAN, PVC A4', '2026-06-13 20:30:29', '2026-06-13 20:30:29', 1);

-- --------------------------------------------------------

--
-- Table structure for table `produk_hargas`
--

CREATE TABLE `produk_hargas` (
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
('OwQYzQ1LlicyrFMa8HrvS5ozdRzSSTuWOoLzBXGi', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo5OntzOjY6Il90b2tlbiI7czo0MDoiWFdXUzZVc213Y050RFE4MjlWQ3F0anZ2SXBtZU1XbE8waVk0RHBQeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjExOiJjdXN0b21lcl9pZCI7aToyO3M6MTM6ImN1c3RvbWVyX25hbWEiO3M6NToiYW5nZ2EiO3M6MTE6ImN1c3RvbWVyX2hwIjtzOjEyOiIwODU4NTE3NDYwMjAiO3M6MTQ6ImN1c3RvbWVyX2VtYWlsIjtzOjIzOiJhbmdnYWxhdWZhbmR5QGdtYWlsLmNvbSI7czo5OiJrZXJhbmphbmciO2E6MTp7aToxNztpOjE7fX0=', 1781443592);

-- --------------------------------------------------------

--
-- Table structure for table `sub_produks`
--

CREATE TABLE `sub_produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `nama_sub_produk` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `divisi` varchar(255) NOT NULL DEFAULT 'Head Produksi',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `divisi`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'princess', 'princess@makmur.local', 'Head Produksi', NULL, '$2y$12$.n6TtZlTM4JmPJjNmw4VW.yOvRWjFzo./.5QWekwKy3mqIyKnVW.O', NULL, NULL, '2026-05-30 09:53:43');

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
-- Indexes for table `banners`
--
ALTER TABLE `banners`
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_pesanans_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `detail_pesanans_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanans_kode_unik_unique` (`kode_unik`);

--
-- Indexes for table `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produks_bahan_id_foreign` (`bahan_id`);

--
-- Indexes for table `produk_hargas`
--
ALTER TABLE `produk_hargas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produk_hargas_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_produks`
--
ALTER TABLE `sub_produks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_produks_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `produk_hargas`
--
ALTER TABLE `produk_hargas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `sub_produks`
--
ALTER TABLE `sub_produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD CONSTRAINT `detail_pesanans_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produks`
--
ALTER TABLE `produks`
  ADD CONSTRAINT `produks_bahan_id_foreign` FOREIGN KEY (`bahan_id`) REFERENCES `bahans` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `produk_hargas`
--
ALTER TABLE `produk_hargas`
  ADD CONSTRAINT `produk_hargas_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_produks`
--
ALTER TABLE `sub_produks`
  ADD CONSTRAINT `sub_produks_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
