-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 25 Sep 2025 pada 14.02
-- Versi server: 8.0.30
-- Versi PHP: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_bansos1`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `arsip_penetap_bantuan`
--

CREATE TABLE `arsip_penetap_bantuan` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_periode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_korong` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_wali_nagari` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_wali_korong` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_surat` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `arsip_penetap_bantuan`
--

INSERT INTO `arsip_penetap_bantuan` (`id`, `id_periode`, `id_korong`, `id_wali_nagari`, `id_wali_korong`, `no_surat`, `created_at`, `updated_at`) VALUES
('1', 'per-250801-0001', '3', '2', 'usr-250705-0004', 'coba', NULL, '2025-08-03 05:40:00'),
('2', 'per-250801-0001', '1', '1', 'usr-250705-0002', 'coba', NULL, '2025-08-03 05:40:00'),
('ars-250803-0001', 'per-250801-0001', '2', '2', 'usr-250731-0001', 'coba', '2025-08-03 05:40:58', '2025-08-03 06:20:36'),
('ars-250803-0002', 'per-250801-0001', '4', '2', 'usr-250731-0002', 'coba', '2025-08-03 06:29:15', '2025-08-03 06:32:15'),
('ars-250803-0003', 'per-250803-0001', '3', '2', 'usr-250705-0004', '20/WN/2025', '2025-08-03 06:39:46', '2025-08-10 01:29:03'),
('ars-250813-0001', 'per-250813-0001', '1', '2', 'usr-250705-0002', '-', '2025-08-13 13:38:06', '2025-08-17 07:37:36'),
('ars-250817-0002', 'per-250817-0001', '3', '2', 'usr-250705-0004', NULL, '2025-08-17 08:39:38', '2025-08-17 08:39:56'),
('ars-250817-0003', 'per-250817-0001', '2', '2', 'usr-250731-0001', NULL, '2025-08-17 08:52:20', '2025-08-17 08:52:49'),
('ars-250817-0004', 'per-250817-0001', '5', '2', 'usr-250731-0003', NULL, '2025-08-17 12:00:15', '2025-08-17 15:22:19'),
('ars-250817-0005', 'per-250817-0002', '3', '2', 'usr-250705-0004', NULL, '2025-08-17 15:30:18', '2025-08-17 21:04:44'),
('ars-250817-0006', 'per-250813-0001', '2', '2', 'usr-250731-0001', NULL, '2025-08-17 06:48:14', '2025-08-17 07:49:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bantuan`
--

CREATE TABLE `bantuan` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bantuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `besar_bantuan` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bantuan`
--

INSERT INTO `bantuan` (`id`, `nama_bantuan`, `besar_bantuan`, `satuan`, `keterangan`, `created_at`, `updated_at`) VALUES
('BAN-001', 'Sembako', '1', 'Kilogram (Kg)', NULL, '2025-08-01 09:38:57', '2025-08-01 09:38:57'),
('BAN-002', 'Pakaian Sekolah', '1', 'Pasang', NULL, '2025-08-03 06:37:20', '2025-08-03 06:37:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_maut`
--

CREATE TABLE `hasil_maut` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `rank` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_maut`
--

INSERT INTO `hasil_maut` (`id`, `id_kandidat`, `nilai_akhir`, `rank`, `created_at`, `updated_at`) VALUES
('hmt-250803-0001', 'kan-250801-0005', 0.5417, '1', '2025-08-03 04:09:33', '2025-08-03 04:09:33'),
('hmt-250803-0002', 'kan-250801-0004', 0.4667, '2', '2025-08-03 04:09:33', '2025-08-03 04:09:33'),
('hmt-250803-0003', 'kan-250801-0003', 0.4583, '3', '2025-08-03 04:09:33', '2025-08-03 04:09:33'),
('hmt-250803-0004', 'kan-250801-0001', 0.1667, '4', '2025-08-03 04:09:33', '2025-08-03 04:09:33'),
('hmt-250803-0005', 'kan-250801-0002', 0.0750, '5', '2025-08-03 04:09:33', '2025-08-03 04:09:33'),
('hmt-250803-0006', 'kan-250803-0002', 0.8000, '1', '2025-08-03 04:53:14', '2025-08-03 04:53:14'),
('hmt-250803-0007', 'kan-250803-0005', 0.3833, '2', '2025-08-03 04:53:14', '2025-08-03 04:53:14'),
('hmt-250803-0008', 'kan-250803-0001', 0.0833, '3', '2025-08-03 04:53:14', '2025-08-03 04:53:14'),
('hmt-250803-0009', 'kan-250803-0004', 0.0833, '4', '2025-08-03 04:53:14', '2025-08-03 04:53:14'),
('hmt-250803-0010', 'kan-250803-0003', 0.0500, '5', '2025-08-03 04:53:14', '2025-08-03 04:53:14'),
('hmt-250803-0011', 'kan-250803-0008', 0.7750, '1', '2025-08-03 05:42:54', '2025-08-03 05:42:54'),
('hmt-250803-0012', 'kan-250803-0007', 0.7333, '2', '2025-08-03 05:42:54', '2025-08-03 05:42:54'),
('hmt-250803-0013', 'kan-250803-0009', 0.6667, '3', '2025-08-03 05:42:54', '2025-08-03 05:42:54'),
('hmt-250803-0014', 'kan-250803-0010', 0.2583, '4', '2025-08-03 05:42:54', '2025-08-03 05:42:54'),
('hmt-250803-0015', 'kan-250803-0006', 0.1000, '5', '2025-08-03 05:42:54', '2025-08-03 05:42:54'),
('hmt-250803-0016', 'kan-250803-0011', 0.7833, '1', '2025-08-03 06:31:37', '2025-08-03 06:31:37'),
('hmt-250803-0017', 'kan-250803-0013', 0.4000, '2', '2025-08-03 06:31:37', '2025-08-03 06:31:37'),
('hmt-250803-0018', 'kan-250803-0012', 0.2667, '3', '2025-08-03 06:31:37', '2025-08-03 06:31:37'),
('hmt-250803-0019', 'kan-250803-0014', 0.2000, '4', '2025-08-03 06:31:37', '2025-08-03 06:31:37'),
('hmt-250803-0020', 'kan-250803-0016', 0.5500, '1', '2025-08-03 06:56:19', '2025-08-03 06:56:19'),
('hmt-250803-0021', 'kan-250803-0017', 0.4500, '2', '2025-08-03 06:56:19', '2025-08-03 06:56:19'),
('hmt-250803-0022', 'kan-250803-0015', 0.4250, '3', '2025-08-03 06:56:19', '2025-08-03 06:56:19'),
('hmt-250803-0023', 'kan-250803-0018', 0.4167, '4', '2025-08-03 06:56:19', '2025-08-03 06:56:19'),
('hmt-250803-0024', 'kan-250803-0019', 0.3500, '5', '2025-08-03 06:56:19', '2025-08-03 06:56:19'),
('hmt-250817-0006', 'kan-250817-0031', 0.6583, '1', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0007', 'kan-250817-0037', 0.5917, '2', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0008', 'kan-250817-0039', 0.5500, '3', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0009', 'kan-250817-0033', 0.5250, '4', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0010', 'kan-250817-0035', 0.4667, '5', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0011', 'kan-250817-0036', 0.4583, '6', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0012', 'kan-250817-0040', 0.4500, '7', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0013', 'kan-250817-0032', 0.3833, '8', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0014', 'kan-250817-0038', 0.3167, '9', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0015', 'kan-250817-0034', 0.2667, '10', '2025-08-17 07:44:35', '2025-08-17 07:44:35'),
('hmt-250817-0016', 'kan-250817-0016', 0.4000, '1', '2025-08-17 08:51:18', '2025-08-17 08:51:18'),
('hmt-250817-0017', 'kan-250817-0017', 0.4000, '2', '2025-08-17 08:51:18', '2025-08-17 08:51:18'),
('hmt-250817-0018', 'kan-250817-0018', 0.2000, '3', '2025-08-17 08:51:18', '2025-08-17 08:51:18'),
('hmt-250817-0019', 'kan-250817-0022', 0.7333, '1', '2025-08-17 08:54:50', '2025-08-17 08:54:50'),
('hmt-250817-0020', 'kan-250817-0020', 0.4667, '2', '2025-08-17 08:54:50', '2025-08-17 08:54:50'),
('hmt-250817-0021', 'kan-250817-0019', 0.4000, '3', '2025-08-17 08:54:50', '2025-08-17 08:54:50'),
('hmt-250817-0022', 'kan-250817-0021', 0.4000, '4', '2025-08-17 08:54:50', '2025-08-17 08:54:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_saw`
--

CREATE TABLE `hasil_saw` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `rank` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_saw`
--

INSERT INTO `hasil_saw` (`id`, `id_kandidat`, `nilai_akhir`, `rank`, `created_at`, `updated_at`) VALUES
('hsaw-250803-0001', 'kan-250801-0005', 0.9500, '1', '2025-08-03 04:09:11', '2025-08-03 04:09:11'),
('hsaw-250803-0002', 'kan-250801-0004', 0.9042, '2', '2025-08-03 04:09:11', '2025-08-03 04:09:11'),
('hsaw-250803-0003', 'kan-250801-0003', 0.8875, '3', '2025-08-03 04:09:11', '2025-08-03 04:09:11'),
('hsaw-250803-0004', 'kan-250801-0001', 0.8000, '4', '2025-08-03 04:09:11', '2025-08-03 04:09:11'),
('hsaw-250803-0005', 'kan-250801-0002', 0.7250, '5', '2025-08-03 04:09:11', '2025-08-03 04:09:11'),
('hsaw-250803-0006', 'kan-250803-0002', 0.9333, '1', '2025-08-03 04:52:59', '2025-08-03 04:52:59'),
('hsaw-250803-0007', 'kan-250803-0005', 0.7650, '2', '2025-08-03 04:52:59', '2025-08-03 04:52:59'),
('hsaw-250803-0008', 'kan-250803-0001', 0.6550, '3', '2025-08-03 04:52:59', '2025-08-03 04:52:59'),
('hsaw-250803-0009', 'kan-250803-0004', 0.6550, '4', '2025-08-03 04:52:59', '2025-08-03 04:52:59'),
('hsaw-250803-0010', 'kan-250803-0003', 0.6425, '5', '2025-08-03 04:52:59', '2025-08-03 04:52:59'),
('hsaw-250803-0011', 'kan-250803-0007', 0.8833, '1', '2025-08-03 05:42:31', '2025-08-03 05:42:31'),
('hsaw-250803-0012', 'kan-250803-0008', 0.8750, '2', '2025-08-03 05:42:31', '2025-08-03 05:42:31'),
('hsaw-250803-0013', 'kan-250803-0009', 0.8167, '3', '2025-08-03 05:42:31', '2025-08-03 05:42:31'),
('hsaw-250803-0014', 'kan-250803-0010', 0.6125, '4', '2025-08-03 05:42:31', '2025-08-03 05:42:31'),
('hsaw-250803-0015', 'kan-250803-0006', 0.5167, '5', '2025-08-03 05:42:31', '2025-08-03 05:42:31'),
('hsaw-250803-0016', 'kan-250803-0011', 0.9167, '1', '2025-08-03 06:30:41', '2025-08-03 06:30:41'),
('hsaw-250803-0017', 'kan-250803-0013', 0.7333, '2', '2025-08-03 06:30:41', '2025-08-03 06:30:41'),
('hsaw-250803-0018', 'kan-250803-0012', 0.7083, '3', '2025-08-03 06:30:41', '2025-08-03 06:30:41'),
('hsaw-250803-0019', 'kan-250803-0014', 0.6533, '4', '2025-08-03 06:30:41', '2025-08-03 06:30:41'),
('hsaw-250803-0020', 'kan-250803-0017', 0.7383, '1', '2025-08-03 06:56:04', '2025-08-03 06:56:04'),
('hsaw-250803-0021', 'kan-250803-0015', 0.6883, '2', '2025-08-03 06:56:04', '2025-08-03 06:56:04'),
('hsaw-250803-0022', 'kan-250803-0018', 0.6783, '3', '2025-08-03 06:56:04', '2025-08-03 06:56:04'),
('hsaw-250803-0023', 'kan-250803-0016', 0.6750, '4', '2025-08-03 06:56:04', '2025-08-03 06:56:04'),
('hsaw-250803-0024', 'kan-250803-0019', 0.6383, '5', '2025-08-03 06:56:04', '2025-08-03 06:56:04'),
('hsaw-250817-0006', 'kan-250817-0031', 0.7133, '1', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0007', 'kan-250817-0039', 0.6800, '2', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0008', 'kan-250817-0037', 0.6733, '3', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0009', 'kan-250817-0033', 0.6600, '4', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0010', 'kan-250817-0036', 0.6000, '5', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0011', 'kan-250817-0035', 0.5733, '6', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0012', 'kan-250817-0040', 0.5733, '7', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0013', 'kan-250817-0032', 0.5333, '8', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0014', 'kan-250817-0038', 0.5000, '9', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0015', 'kan-250817-0034', 0.4800, '10', '2025-08-17 07:44:25', '2025-08-17 07:44:25'),
('hsaw-250817-0016', 'kan-250817-0016', 0.8000, '1', '2025-08-17 08:50:02', '2025-08-17 08:50:02'),
('hsaw-250817-0017', 'kan-250817-0017', 0.8000, '2', '2025-08-17 08:50:02', '2025-08-17 08:50:02'),
('hsaw-250817-0018', 'kan-250817-0018', 0.6667, '3', '2025-08-17 08:50:02', '2025-08-17 08:50:02'),
('hsaw-250817-0019', 'kan-250817-0022', 0.8833, '1', '2025-08-17 08:54:37', '2025-08-17 08:54:37'),
('hsaw-250817-0020', 'kan-250817-0020', 0.7667, '2', '2025-08-17 08:54:37', '2025-08-17 08:54:37'),
('hsaw-250817-0021', 'kan-250817-0019', 0.7667, '3', '2025-08-17 08:54:37', '2025-08-17 08:54:37'),
('hsaw-250817-0022', 'kan-250817-0021', 0.7167, '4', '2025-08-17 08:54:37', '2025-08-17 08:54:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_topsis`
--

CREATE TABLE `hasil_topsis` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `rank` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `solusi_ideal_positif` decimal(10,4) NOT NULL,
  `solusi_ideal_negatif` decimal(10,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_topsis`
--

INSERT INTO `hasil_topsis` (`id`, `id_kandidat`, `nilai_akhir`, `rank`, `solusi_ideal_positif`, `solusi_ideal_negatif`, `created_at`, `updated_at`) VALUES
('htop-250803-0001', 'kan-250801-0005', 0.8574, '1', 0.0182, 0.1094, '2025-08-03 04:09:22', '2025-08-03 04:09:22'),
('htop-250803-0002', 'kan-250801-0004', 0.6794, '2', 0.0392, 0.0830, '2025-08-03 04:09:22', '2025-08-03 04:09:22'),
('htop-250803-0003', 'kan-250801-0003', 0.6712, '3', 0.0404, 0.0824, '2025-08-03 04:09:22', '2025-08-03 04:09:22'),
('htop-250803-0004', 'kan-250801-0001', 0.3520, '4', 0.0817, 0.0444, '2025-08-03 04:09:22', '2025-08-03 04:09:22'),
('htop-250803-0005', 'kan-250801-0002', 0.1836, '5', 0.1092, 0.0246, '2025-08-03 04:09:22', '2025-08-03 04:09:22'),
('htop-250803-0006', 'kan-250803-0002', 0.7368, '1', 0.0400, 0.1119, '2025-08-03 04:53:07', '2025-08-03 04:53:07'),
('htop-250803-0007', 'kan-250803-0005', 0.3919, '2', 0.0887, 0.0572, '2025-08-03 04:53:07', '2025-08-03 04:53:07'),
('htop-250803-0008', 'kan-250803-0001', 0.1486, '3', 0.1157, 0.0202, '2025-08-03 04:53:07', '2025-08-03 04:53:07'),
('htop-250803-0009', 'kan-250803-0004', 0.1486, '4', 0.1157, 0.0202, '2025-08-03 04:53:07', '2025-08-03 04:53:07'),
('htop-250803-0010', 'kan-250803-0003', 0.0625, '5', 0.1186, 0.0079, '2025-08-03 04:53:07', '2025-08-03 04:53:07'),
('htop-250803-0011', 'kan-250803-0007', 0.8128, '1', 0.0399, 0.1733, '2025-08-03 05:42:39', '2025-08-03 05:42:39'),
('htop-250803-0012', 'kan-250803-0008', 0.7336, '2', 0.0560, 0.1543, '2025-08-03 05:42:39', '2025-08-03 05:42:39'),
('htop-250803-0013', 'kan-250803-0009', 0.5948, '3', 0.1001, 0.1469, '2025-08-03 05:42:39', '2025-08-03 05:42:39'),
('htop-250803-0014', 'kan-250803-0010', 0.3649, '4', 0.1272, 0.0731, '2025-08-03 05:42:39', '2025-08-03 05:42:39'),
('htop-250803-0015', 'kan-250803-0006', 0.1417, '5', 0.1762, 0.0291, '2025-08-03 05:42:39', '2025-08-03 05:42:39'),
('htop-250803-0016', 'kan-250803-0011', 0.7749, '1', 0.0442, 0.1521, '2025-08-03 06:31:31', '2025-08-03 06:31:31'),
('htop-250803-0017', 'kan-250803-0012', 0.4089, '2', 0.1020, 0.0705, '2025-08-03 06:31:31', '2025-08-03 06:31:31'),
('htop-250803-0018', 'kan-250803-0013', 0.3013, '3', 0.1459, 0.0629, '2025-08-03 06:31:31', '2025-08-03 06:31:31'),
('htop-250803-0019', 'kan-250803-0014', 0.2222, '4', 0.1528, 0.0436, '2025-08-03 06:31:31', '2025-08-03 06:31:31'),
('htop-250803-0020', 'kan-250803-0017', 0.5806, '1', 0.1065, 0.1475, '2025-08-03 06:56:11', '2025-08-03 06:56:11'),
('htop-250803-0021', 'kan-250803-0018', 0.5257, '2', 0.0918, 0.1018, '2025-08-03 06:56:11', '2025-08-03 06:56:11'),
('htop-250803-0022', 'kan-250803-0015', 0.5005, '3', 0.1093, 0.1095, '2025-08-03 06:56:11', '2025-08-03 06:56:11'),
('htop-250803-0023', 'kan-250803-0019', 0.4523, '4', 0.1217, 0.1005, '2025-08-03 06:56:11', '2025-08-03 06:56:11'),
('htop-250803-0024', 'kan-250803-0016', 0.4246, '5', 0.1404, 0.1036, '2025-08-03 06:56:11', '2025-08-03 06:56:11'),
('htop-250817-0006', 'kan-250817-0037', 0.6041, '1', 0.0765, 0.1167, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0007', 'kan-250817-0039', 0.5867, '2', 0.1024, 0.1453, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0008', 'kan-250817-0031', 0.5737, '3', 0.0805, 0.1083, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0009', 'kan-250817-0033', 0.5030, '4', 0.0985, 0.0997, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0010', 'kan-250817-0040', 0.4502, '5', 0.1017, 0.0833, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0011', 'kan-250817-0036', 0.4147, '6', 0.1155, 0.0818, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0012', 'kan-250817-0035', 0.3751, '7', 0.1201, 0.0721, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0013', 'kan-250817-0032', 0.3579, '8', 0.1247, 0.0695, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0014', 'kan-250817-0034', 0.3527, '9', 0.1535, 0.0837, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0015', 'kan-250817-0038', 0.3222, '10', 0.1517, 0.0721, '2025-08-17 07:44:30', '2025-08-17 07:44:30'),
('htop-250817-0016', 'kan-250817-0017', 0.5330, '1', 0.1012, 0.1155, '2025-08-17 08:51:12', '2025-08-17 08:51:12'),
('htop-250817-0017', 'kan-250817-0016', 0.4670, '2', 0.1155, 0.1012, '2025-08-17 08:51:12', '2025-08-17 08:51:12'),
('htop-250817-0018', 'kan-250817-0018', 0.2243, '3', 0.1475, 0.0426, '2025-08-17 08:51:12', '2025-08-17 08:51:12'),
('htop-250817-0019', 'kan-250817-0022', 0.6602, '1', 0.0569, 0.1105, '2025-08-17 08:54:43', '2025-08-17 08:54:43'),
('htop-250817-0020', 'kan-250817-0019', 0.5869, '2', 0.0830, 0.1179, '2025-08-17 08:54:43', '2025-08-17 08:54:43'),
('htop-250817-0021', 'kan-250817-0020', 0.4539, '3', 0.0956, 0.0795, '2025-08-17 08:54:43', '2025-08-17 08:54:43'),
('htop-250817-0022', 'kan-250817-0021', 0.3595, '4', 0.1257, 0.0706, '2025-08-17 08:54:43', '2025-08-17 08:54:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kandidat_penerima`
--

CREATE TABLE `kandidat_penerima` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_periode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kandidat_penerima`
--

INSERT INTO `kandidat_penerima` (`id`, `nik`, `id_periode`, `status`, `created_at`, `updated_at`) VALUES
('kan-250801-0001', '123456789017', 'per-250801-0001', '2', '2025-08-01 09:42:00', '2025-08-01 10:35:27'),
('kan-250801-0002', '123456789018', 'per-250801-0001', '2', '2025-08-01 09:42:00', '2025-08-01 10:35:27'),
('kan-250801-0003', '123456789027', 'per-250801-0001', '2', '2025-08-01 09:42:00', '2025-08-01 10:35:27'),
('kan-250801-0004', '123456789028', 'per-250801-0001', '2', '2025-08-01 09:42:00', '2025-08-01 10:35:27'),
('kan-250801-0005', '123456789046', 'per-250801-0001', '2', '2025-08-01 09:42:00', '2025-08-01 10:35:27'),
('kan-250803-0001', '123456789001', 'per-250801-0001', '2', '2025-08-03 04:50:29', '2025-08-03 04:51:19'),
('kan-250803-0002', '123456789002', 'per-250801-0001', '2', '2025-08-03 04:50:29', '2025-08-03 04:51:19'),
('kan-250803-0003', '123456789003', 'per-250801-0001', '2', '2025-08-03 04:50:29', '2025-08-03 04:51:19'),
('kan-250803-0004', '123456789004', 'per-250801-0001', '2', '2025-08-03 04:50:29', '2025-08-03 04:51:19'),
('kan-250803-0005', '123456789005', 'per-250801-0001', '2', '2025-08-03 04:50:29', '2025-08-03 04:51:19'),
('kan-250803-0006', '123456789019', 'per-250801-0001', '2', '2025-08-03 05:40:58', '2025-08-03 05:41:20'),
('kan-250803-0007', '123456789021', 'per-250801-0001', '2', '2025-08-03 05:40:58', '2025-08-03 05:41:20'),
('kan-250803-0008', '123456789031', 'per-250801-0001', '2', '2025-08-03 05:40:58', '2025-08-03 05:41:20'),
('kan-250803-0009', '123456789037', 'per-250801-0001', '2', '2025-08-03 05:40:58', '2025-08-03 05:41:20'),
('kan-250803-0010', '123456789048', 'per-250801-0001', '2', '2025-08-03 05:40:58', '2025-08-03 05:41:20'),
('kan-250803-0011', '123456789016', 'per-250801-0001', '2', '2025-08-03 06:29:15', '2025-08-03 06:29:50'),
('kan-250803-0012', '123456789024', 'per-250801-0001', '2', '2025-08-03 06:29:15', '2025-08-03 06:29:50'),
('kan-250803-0013', '123456789029', 'per-250801-0001', '2', '2025-08-03 06:29:15', '2025-08-03 06:29:50'),
('kan-250803-0014', '123456789050', 'per-250801-0001', '2', '2025-08-03 06:29:15', '2025-08-03 06:29:50'),
('kan-250803-0015', '123456789017', 'per-250803-0001', '2', '2025-08-03 06:39:46', '2025-08-03 06:41:10'),
('kan-250803-0016', '123456789018', 'per-250803-0001', '2', '2025-08-03 06:39:46', '2025-08-03 06:41:10'),
('kan-250803-0017', '123456789027', 'per-250803-0001', '2', '2025-08-03 06:39:46', '2025-08-03 06:41:10'),
('kan-250803-0018', '123456789028', 'per-250803-0001', '2', '2025-08-03 06:39:46', '2025-08-03 06:41:10'),
('kan-250803-0019', '123456789046', 'per-250803-0001', '2', '2025-08-03 06:39:46', '2025-08-03 06:41:10'),
('kan-250817-0015', '123456789017', 'per-250817-0001', '0', '2025-08-17 08:39:38', '2025-08-17 08:39:56'),
('kan-250817-0016', '123456789018', 'per-250817-0001', '2', '2025-08-17 08:39:38', '2025-08-17 08:39:56'),
('kan-250817-0017', '123456789027', 'per-250817-0001', '2', '2025-08-17 08:39:38', '2025-08-17 08:39:56'),
('kan-250817-0018', '123456789028', 'per-250817-0001', '2', '2025-08-17 08:39:38', '2025-08-17 08:39:56'),
('kan-250817-0019', '123456789019', 'per-250817-0001', '2', '2025-08-17 08:52:20', '2025-08-17 08:52:49'),
('kan-250817-0020', '123456789021', 'per-250817-0001', '2', '2025-08-17 08:52:20', '2025-08-17 08:52:49'),
('kan-250817-0021', '123456789031', 'per-250817-0001', '2', '2025-08-17 08:52:20', '2025-08-17 08:52:49'),
('kan-250817-0022', '123456789037', 'per-250817-0001', '2', '2025-08-17 08:52:20', '2025-08-17 08:52:49'),
('kan-250817-0023', '123456789022', 'per-250817-0001', '2', '2025-08-17 12:00:15', '2025-08-17 15:22:19'),
('kan-250817-0024', '123456789023', 'per-250817-0001', '2', '2025-08-17 12:00:15', '2025-08-17 15:22:19'),
('kan-250817-0025', '123456789025', 'per-250817-0001', '2', '2025-08-17 12:00:15', '2025-08-17 15:22:19'),
('kan-250817-0026', '123456789026', 'per-250817-0001', '2', '2025-08-17 12:00:15', '2025-08-17 15:22:19'),
('kan-250817-0027', '123456789017', 'per-250817-0002', '2', '2025-08-17 15:30:18', '2025-08-17 21:04:44'),
('kan-250817-0028', '123456789018', 'per-250817-0002', '0', '2025-08-17 15:30:18', '2025-08-17 21:04:44'),
('kan-250817-0029', '123456789027', 'per-250817-0002', '2', '2025-08-17 15:30:18', '2025-08-17 21:04:44'),
('kan-250817-0030', '123456789028', 'per-250817-0002', '2', '2025-08-17 15:30:18', '2025-08-17 21:04:44'),
('kan-250817-0031', '123456789001', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0032', '123456789002', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0033', '123456789003', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0034', '123456789004', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0035', '123456789005', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0036', '123456789006', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0037', '123456789007', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0038', '123456789008', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0039', '123456789009', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0040', '123456789010', 'per-250813-0001', '2', '2025-08-17 07:36:41', '2025-08-17 07:37:36'),
('kan-250817-0041', '123456789019', 'per-250813-0001', '1', '2025-08-17 07:49:00', '2025-08-17 07:49:00'),
('kan-250817-0042', '123456789021', 'per-250813-0001', '1', '2025-08-17 07:49:00', '2025-08-17 07:49:00'),
('kan-250817-0043', '123456789031', 'per-250813-0001', '1', '2025-08-17 07:49:00', '2025-08-17 07:49:00'),
('kan-250817-0044', '123456789037', 'per-250813-0001', '1', '2025-08-17 07:49:00', '2025-08-17 07:49:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `korong`
--

CREATE TABLE `korong` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_korong` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `korong`
--

INSERT INTO `korong` (`id`, `nama_korong`, `keterangan`, `created_at`, `updated_at`) VALUES
('1', 'Palapa Saiyo I', NULL, NULL, NULL),
('2', 'Palapa Saiyo II', NULL, NULL, NULL),
('3', 'Kabun', NULL, NULL, NULL),
('4', 'Gunuang Kanter', NULL, NULL, NULL),
('5', 'Kayu Kapua', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kriteria` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('benefit','cost') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `jenis`, `created_at`, `updated_at`) VALUES
('Kri-001', 'Jumlah Tanggungan', 'benefit', '2025-06-12 11:20:18', '2025-06-12 11:20:18'),
('Kri-002', 'Status Pekerjaan', 'benefit', '2025-06-12 11:20:45', '2025-06-12 11:20:45'),
('Kri-003', 'Kondisi Rumah', 'benefit', '2025-06-12 11:20:52', '2025-06-12 11:20:52'),
('Kri-004', 'Pendapatan Keluarga', 'cost', '2025-06-12 11:20:59', '2025-06-12 11:20:59'),
('Kri-005', 'Usia', 'benefit', '2025-06-12 11:21:10', '2025-06-12 11:21:10'),
('Kri-006', 'Testing', 'benefit', '2025-08-23 11:53:27', '2025-08-23 11:53:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kuota_korong`
--

CREATE TABLE `kuota_korong` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_periode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_korong` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_kuota` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kuota_korong`
--

INSERT INTO `kuota_korong` (`id`, `id_periode`, `id_korong`, `jumlah_kuota`, `created_at`, `updated_at`) VALUES
('KTA-250804', 'per-250810-0001', '1', '5', '2025-08-10 02:15:07', '2025-08-10 02:15:07'),
('KTA-250805', 'per-250810-0001', '2', '5', '2025-08-10 02:15:07', '2025-08-10 02:15:07'),
('KTA-250806', 'per-250810-0001', '3', '5', '2025-08-10 02:15:07', '2025-08-10 02:15:07'),
('KTA-250807', 'per-250810-0001', '4', '5', '2025-08-10 02:15:07', '2025-08-10 02:15:07'),
('KTA-250808', 'per-250810-0001', '5', '5', '2025-08-10 02:15:07', '2025-08-10 02:15:07'),
('kuk-250801-0001', 'per-250801-0001', '1', '4', '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('kuk-250801-0002', 'per-250801-0001', '2', '4', '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('kuk-250801-0003', 'per-250801-0001', '3', '4', '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('kuk-250801-0004', 'per-250801-0001', '4', '4', '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('kuk-250801-0005', 'per-250801-0001', '5', '4', '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('kuk-250803-0001', 'per-250803-0001', '1', '4', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('kuk-250803-0002', 'per-250803-0001', '2', '4', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('kuk-250803-0003', 'per-250803-0001', '3', '4', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('kuk-250803-0004', 'per-250803-0001', '4', '4', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('kuk-250803-0005', 'per-250803-0001', '5', '4', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('kuk-250813-0001', 'per-250813-0001', '1', '7', '2025-08-13 13:37:42', '2025-08-13 13:37:42'),
('kuk-250813-0002', 'per-250813-0001', '2', '3', '2025-08-13 13:37:42', '2025-08-13 13:37:42'),
('kuk-250817-0001', 'per-250817-0001', '1', '3', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('kuk-250817-0002', 'per-250817-0001', '2', '3', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('kuk-250817-0003', 'per-250817-0001', '3', '3', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('kuk-250817-0004', 'per-250817-0001', '4', '3', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('kuk-250817-0005', 'per-250817-0001', '5', '3', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('kuk-250817-0006', 'per-250817-0002', '1', '3', '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('kuk-250817-0007', 'per-250817-0002', '2', '3', '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('kuk-250817-0008', 'per-250817-0002', '3', '3', '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('kuk-250817-0009', 'per-250817-0002', '4', '3', '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('kuk-250817-0010', 'per-250817-0002', '5', '3', '2025-08-17 15:29:19', '2025-08-17 15:29:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_03_21_151028_create_korong_table', 1),
(4, '2025_03_21_152028_create_users_table', 1),
(5, '2025_03_21_152248_create_warga_table', 1),
(6, '2025_03_21_156250_create_bantuan_table', 1),
(7, '2025_03_21_159458_create_periode_table', 1),
(8, '2025_03_21_162825_create_kuota_korong_table', 1),
(9, '2025_03_21_164650_create_kandidat_penerima_table', 1),
(10, '2025_03_21_164705_create_kriteria_table', 1),
(11, '2025_03_21_164706_create_periode_kriteria_table', 1),
(12, '2025_03_21_164924_create_sub_kriteria_table', 1),
(13, '2025_03_21_165759_create_penilaian_table', 1),
(14, '2025_03_21_165947_create_hasil_saw_table', 1),
(15, '2025_03_21_170521_create_hasil_topsis_table', 1),
(16, '2025_03_21_171502_create_hasil_wp_table', 1),
(17, '2025_03_21_171742_create_penerima_bantuan_table', 1),
(18, '2025_07_18_213411_create_notifications_table', 2),
(23, '2025_07_21_202656_create_arsip_penetap_bantuan_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('00bd44fe-b7d4-4db8-b376-9623c92f59fe', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 09:42:00', '2025-08-01 09:42:00'),
('0135b285-2d21-4c89-b0be-29df3a8edbba', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 04:51:19', '2025-08-03 04:51:19'),
('01f46e26-4745-4fc7-96d6-3b81389f7ccf', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-17 01:06:36', '2025-08-17 05:50:37'),
('02d4b4ff-a47a-4094-a903-49e1bde1b936', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('03471fc3-7423-4468-b5ff-25a6ab4d91b5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('04263105-804e-4104-8a23-2d2d9ec45cd3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:38:06', '2025-08-03 08:31:03'),
('044c04fc-67de-4c81-911c-16354a828936', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:49:00', '2025-08-17 07:49:00'),
('05dbaefc-64c5-427b-afd2-6a16152e1b02', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('05ec6c3c-89da-4de1-b444-cde6b63b8f88', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:52:10', '2025-08-13 13:52:10'),
('08289a9a-8c9d-4f53-a0e5-42601f62fdd2', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:59:24', '2025-08-03 08:44:03'),
('085c83b1-490b-4b4c-9552-aa26453a37c7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:34:53', '2025-08-03 08:45:24'),
('091b95f8-2530-4a88-be3c-dbdd4e62c992', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:53:26', '2025-08-03 08:31:03'),
('0abae7be-85ae-4b34-ad15-b2c43317dc90', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('0b5db704-f860-42bf-8d31-66a3af7a186a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:31', '2025-08-03 06:01:31'),
('0b648979-2f08-458b-99ec-c25d2505ea46', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('0c04e86c-076d-47e4-98ff-a4a669862c25', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Juli Desember 2025 berhasil dibuat. Menunggu pengaturan kriteria oleh Kaur Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250801-0001\",\"icon\":\"solar:calendar-add-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kaur Kesejahteraan\"]}', NULL, '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('0c6cc668-feb6-4eae-80b1-f706488a00f7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:59:24', '2025-08-03 08:45:24'),
('0c7205f9-5708-4d7d-aceb-10247efd617f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 05:41:20', '2025-08-03 05:41:20'),
('0e63ec88-d75d-48b0-a5c1-788a30752c62', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:43', '2025-08-03 05:53:43'),
('0e8ca907-f5e2-4c26-8f01-73fe1f3de73f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:43', '2025-08-03 05:53:43'),
('1039aeeb-f5cf-4805-a7e7-e001dffba603', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Percobaan 3. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('11605d3b-196d-4cf7-93b8-0d3913f33e31', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:08:58', '2025-08-03 08:44:03'),
('1166c777-aded-4b14-9b5e-372ab9536810', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:43', '2025-08-03 05:53:43'),
('12021f7a-b34c-416c-853f-c024f77af2ee', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:08:58', '2025-08-03 08:45:24'),
('126a51f1-0723-46f1-b96f-0cf3597d1519', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:38:06', '2025-08-03 08:44:03'),
('128d6148-631a-4d40-ad5c-edcf7ce5462d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:07:44', '2025-08-03 05:07:44'),
('12da2389-b44f-41f8-b66f-0dda1cf81578', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:29:27', '2025-08-03 05:29:27'),
('12e17f77-8c06-410d-b9b7-eb7cd2398fb8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:53:26', '2025-08-03 08:44:03'),
('148738a9-c7b5-492b-b8c8-cab4562a9397', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:43:16', '2025-08-03 05:43:16'),
('148fbf66-b9aa-4e9c-8b94-95c167ec8363', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:20:36', '2025-08-03 08:44:03'),
('1540cdcb-77c3-4d07-825a-f51ab4d8f8b7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:38:06', '2025-08-03 05:38:06'),
('16361c99-d558-46b2-8c8a-2e52202f54ec', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Bug S2. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:30:18', '2025-08-17 15:30:18'),
('189b9082-ba86-4bb2-a810-fc41a7ccafe5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:53:45', '2025-08-17 05:53:45'),
('1c1575eb-f5d8-4e75-8b2e-5518b83ab4de', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:53:43', '2025-08-03 08:45:24'),
('1c29e566-6a9f-448b-bade-8efc94a52edf', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:08:58', '2025-08-03 05:08:58'),
('1efc5abd-3aab-499c-a4bf-b71532665c23', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Cari bug. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:08:46', '2025-08-17 08:08:46'),
('1f28349d-84b8-49fe-941a-6140efd889d7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:29:27', '2025-08-03 05:29:27'),
('2018dabd-1be7-465a-a820-58abf0773d43', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('20449785-1ffa-4db2-8b17-9e62224fd631', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('208e5965-6d8a-4396-97b7-4bb5662dcba2', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 10:35:28', '2025-08-01 10:35:28'),
('2222588a-742d-41f8-b4b4-3ba328250909', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:27:14', '2025-08-03 05:27:14'),
('230fb30a-bcd6-43a3-90fa-c43a6ef71373', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Cari bug berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('23c898d8-57a7-4c4b-bc4b-2a155891ed0d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Gunuang Kanter telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:22:54', '2025-08-17 01:22:54'),
('24652e68-cf2b-4adb-bd84-a2938dca1d71', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('26484197-fcbc-4656-9945-0ab14fd65c49', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:08:58', '2025-08-03 05:08:58'),
('277a3143-11c9-45a0-9070-dd50f75d0fdc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('2786aed2-a3dd-433f-b011-ef0c728faa82', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('28db2df4-68c5-4ec3-b620-c0b6517efa32', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:21', '2025-08-17 05:54:21'),
('28fdbb04-c113-4e24-9bd0-5d6dad607440', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:10:56', '2025-08-03 04:10:56'),
('299ae0d1-c6e0-4da7-b274-0da584fc42cb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:59:24', '2025-08-03 05:59:24'),
('2ad6316a-6047-46ed-8647-5ae30657b4f9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:27:14', '2025-08-03 05:27:14'),
('2c745221-ecbf-439d-967f-029d90d56eb1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:07:44', '2025-08-03 08:45:24'),
('2cf336a9-6422-470a-943f-dabc539b89b2', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kayu Kapua telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 02:06:55', '2025-08-17 02:06:55'),
('2df0725e-e288-4543-99d9-cc1852d72ed1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:22:48', '2025-08-03 05:22:48'),
('2dfe5482-d04e-413d-a437-195f51f7c5a1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-17 05:50:37', '2025-08-14 01:50:14', '2025-08-17 05:50:37'),
('2e79d283-2f52-4247-8ea6-1672f3e1001a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('2f1bd777-ef56-4794-99bd-d34eea152fdc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('3128b6db-9dac-476d-8e5b-d05415187844', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:07:44', '2025-08-03 08:31:03'),
('313f807f-6fe7-4926-9f73-2e4f3451cb1b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:43:16', '2025-08-03 05:43:16'),
('318a4a22-69a3-4ab5-92f8-127fd14dd1d3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli Desember 2025. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 05:42:19', '2025-08-03 08:31:03'),
('31e0ad1b-6e33-4901-a272-b037748d3f4a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('32163aac-e809-4805-87e4-61f5d6cb7ef4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:10:56', '2025-08-03 04:10:56'),
('339dcb06-f932-43ad-9995-928f5733f756', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:07', '2025-08-17 05:54:07'),
('35746bf4-3652-496f-ba66-0a697eb12e33', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:26', '2025-08-03 05:53:26'),
('3681037d-8c07-4700-bf5f-6f5c6124bf88', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 04:10:56', '2025-08-03 08:44:03'),
('376a57af-66ab-4e6e-aefd-24209c4cbfa1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('3948bce8-76d6-4d13-b777-4b73a59f58cb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:29:51', '2025-08-03 06:29:51'),
('39ad98b2-029a-4122-8d03-12a4719ffd8f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:58:43', '2025-08-03 08:44:03'),
('3b92841c-729a-4fd4-a51a-6b66ab1ceed4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:38:06', '2025-08-03 08:45:24'),
('3c2bf041-283f-4a73-aabb-157695dcf869', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('3c9abff6-9aa4-43db-a666-b5ea4fb246cb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:30:43', '2025-08-17 15:30:43'),
('3d22e34c-e5e3-4d7a-8136-f2fd545ab440', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:38', '2025-08-17 08:39:38'),
('3e023317-6c94-4f88-a7e7-a21998e91735', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode tes berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250810-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-10 02:14:42', '2025-08-10 02:14:42'),
('3e044081-2d89-411b-b005-060d30aa81a0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Bug S2. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:30:18', '2025-08-17 15:30:18'),
('3f27584d-3c59-48bf-b32e-7d23d9a8c869', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('3fab00e2-e5b3-4a91-978d-c34bd465e1f4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:59:24', '2025-08-03 05:59:24'),
('4295ba05-b8e2-424b-ad0c-0c735d7e52d3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:27:14', '2025-08-03 05:27:14'),
('42ed4802-74b4-433c-a13c-075fc409c61f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:27:14', '2025-08-03 08:45:24'),
('4791b0fa-92c5-45ad-8321-bf4b9d0ea1a4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli-Desember. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250803-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:44:03', '2025-08-03 06:41:10', '2025-08-03 08:44:03'),
('48b8eb0a-d706-4a5a-8a50-4781bc5f3e9d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:53:43', '2025-08-03 08:31:03'),
('4b11d9fa-cd82-44d7-bf9c-772874284b86', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:30:32', '2025-08-17 07:30:32'),
('4d1ae936-9190-434b-b7b7-108809437c17', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:01:31', '2025-08-03 08:44:03'),
('4d393873-427b-4c48-bfb1-861be084a2bc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:01:44', '2025-08-03 08:45:24'),
('4d9c4a24-d06e-4939-89ce-b2c9e27f996b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:06:36', '2025-08-17 01:06:36'),
('4db2c7c9-2b00-4ceb-b388-384eebfb6b4e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:59:24', '2025-08-03 05:59:24'),
('4e472ed3-a404-4bf7-8ff2-d810fc206780', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('4e6015e1-5db6-4ef9-840b-c690140b883e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli Desember 2025. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-01 10:28:24', '2025-08-03 08:31:03'),
('4ee3ace3-dece-4321-afc5-c2a8e3268b9f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:56', '2025-08-17 08:39:56'),
('4f90829d-3c18-4e21-af5d-67a4305d0c99', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:05:07', '2025-08-17 01:05:07'),
('4fd719b7-4968-415e-91c7-1df925fb3901', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:52:49', '2025-08-17 08:52:49'),
('50af02b3-0904-420f-93fe-9377b4457cfd', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:44:03', '2025-08-01 10:35:28', '2025-08-03 08:44:03'),
('523d11cf-3470-41b8-9757-9af54a963c9d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:45:24', '2025-08-03 05:41:20', '2025-08-03 08:45:24'),
('529cae30-c1e5-4903-b9da-fdb484c56e08', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('5348c281-ddb9-47e1-b68d-9ea5d881bbdc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:26', '2025-08-03 05:53:26'),
('543bbaac-fdcb-48d9-8067-7b66b55b691d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:39', '2025-08-03 06:01:39'),
('54fe099f-5ba2-4b1a-b34d-9a6edad0b97d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:22:48', '2025-08-03 05:22:48'),
('56f6964d-5c8b-48bd-a587-3f58f77bd729', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:43:16', '2025-08-03 08:44:03'),
('570048fa-ceeb-4d68-9f3f-d61f665a9534', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Cari bug. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('57248ab3-9db7-4e4c-b323-bfd78555dc32', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 04:53:54', '2025-08-03 08:45:24');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('5734bb35-57c5-4cf8-a689-a16491a8c22d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('5784fe89-9451-4168-ad96-2e1e310bbb57', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:31', '2025-08-03 06:01:31'),
('57e1743f-22a1-43ae-9275-4b6ada5b57da', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:20:36', '2025-08-03 08:31:03'),
('58087507-bad7-4be5-a3f7-a3fbe83d920c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:01:39', '2025-08-03 08:44:03'),
('583429ce-f1fc-44e1-ac36-7875b6959973', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:44', '2025-08-03 06:01:44'),
('584f8df9-5458-4647-9205-c4e6a11497db', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:32:15', '2025-08-03 08:45:24'),
('586c76f7-33bb-4162-a2f1-34f99c92219f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:45:24', '2025-08-03 06:39:04', '2025-08-03 08:45:24'),
('5880ed27-f009-45d2-879d-c423c1f8797c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:53:43', '2025-08-03 08:44:03'),
('58d70d07-9cbe-4179-9ce8-1ce95e4f3c09', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('5928026b-a0c5-4167-85b4-ab3d696a3fa1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:08:58', '2025-08-03 05:08:58'),
('596978d5-59de-4f9a-b9ad-a06b3cb1f390', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:29:27', '2025-08-03 08:45:24'),
('5993bf56-cef5-40a6-a04c-fb0bb7336720', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:06:03', '2025-08-17 01:06:03'),
('5a404567-b99c-4551-a29a-1bd3f3251e29', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('5b5766cc-9535-4203-9f08-93fe4d6ed07c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('5bc8138d-8e70-4a9f-9895-e5c991f812a4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('5cdce2d8-3f97-45bb-8cbf-2f1ddbc66723', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:29:27', '2025-08-03 08:44:03'),
('5cff930e-9ca1-41e6-a9f7-61fda0f54ff3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:10:56', '2025-08-03 04:10:56'),
('5d2aba38-5f87-48b6-9f05-6cd89441d1ec', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('5d85888d-5e2f-4f6c-a9d1-f74b720e05ff', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:44', '2025-08-03 06:01:44'),
('5d9a8f3a-d9a5-4691-a3c1-2ef446dfff30', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:59:24', '2025-08-03 05:59:24'),
('5edbc42e-229f-4c33-88ce-fe9dec059482', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Juli-Desember berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250803-0001\",\"icon\":\"solar:calendar-add-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('5fc577b2-baa2-4dd1-89a1-e784eb1ba975', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kayu Kapua telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 12:00:15', '2025-08-17 12:00:15'),
('5fefb20d-c33a-47ee-8a38-a20c09dffad9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 06:06:49', '2025-08-17 06:06:49'),
('60517129-7eda-4eca-9149-2efced3ffcd3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('611f5846-c27b-4d3f-8054-1f79f1643863', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 04:53:54', '2025-08-03 08:44:03'),
('63b4381a-03c0-467d-a477-58e8cfc4719d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('665664b0-c5f6-4eb1-aa8e-31a893427902', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:22:48', '2025-08-03 08:45:24'),
('66e99899-6918-480f-bf28-30981ccca181', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('675a883c-fa8a-4113-999a-18d82a87894c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:38:06', '2025-08-03 05:38:06'),
('67bc3b9d-8558-4250-a189-cf612832db7e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:38:06', '2025-08-03 05:38:06'),
('67f1fc4f-e931-4cb7-b6a8-f57fb0ca2bac', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:43:16', '2025-08-03 05:43:16'),
('6811f7eb-a6e9-4f98-9ad7-bdbe6c3924e9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:22:48', '2025-08-03 08:44:03'),
('6a8d0d34-98df-4ea2-9fc3-6027a35a279e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('6ac8a5ea-1a6c-47a9-abfd-2858e22fadc2', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:22:19', '2025-08-17 15:22:19'),
('6b693dff-d0c8-48de-a0be-951c208b8624', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-17 01:05:07', '2025-08-17 05:50:37'),
('6b834b99-b2ae-4922-8081-d4f40107c201', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('6c62a2b0-0878-45fd-b4fc-6f568fbd7e54', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Juli-Desember. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250803-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:39:46', '2025-08-03 06:39:46'),
('6c9db0f4-68ce-4c87-9e26-4b89ec5acc41', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:53:54', '2025-08-03 04:53:54'),
('6db2105f-bec2-45fc-bbf5-a45458cbe383', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Percobaan 3 berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-13 13:30:10', '2025-08-13 13:30:10'),
('6dc4caac-6082-4f2c-8f97-9e670c858e42', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:59:24', '2025-08-03 08:31:03'),
('6f24926c-5409-4db7-b9c2-24b9b175b7b0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-01 09:44:33', '2025-08-01 09:42:00', '2025-08-01 09:44:33'),
('6f93f295-5abd-4270-a951-b227cbb55132', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:44', '2025-08-03 06:01:44'),
('712adea2-3269-459b-bbfa-f78ef2412485', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:34:28', '2025-08-03 08:31:03'),
('715a8ace-e758-4433-8270-8d885e4eb837', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode tes berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250810-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-10 02:14:42', '2025-08-10 02:14:42'),
('7240718d-cccc-4715-ae97-f36c72a06dac', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('72801b1e-8fc8-4c80-b936-6b0eecf0cc1b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('735e24e8-e4ee-45c5-a586-c33fa9fd1fbe', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli-Desember. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 06:55:52', '2025-08-03 08:31:03'),
('739f99e2-1ccb-4724-9218-4feff6b18033', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli-Desember. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250803-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:41:10', '2025-08-03 06:41:10'),
('745a1163-4e8f-4ffb-b04c-53261d85f8e0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('76a191f1-4321-46f2-bb80-32da54d34f2f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('76acc107-ee40-4a68-8bd6-0644febf1153', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:52:20', '2025-08-17 08:52:20'),
('78d0660b-19c9-4445-9d47-d4185d7021f0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:34:53', '2025-08-03 08:44:03'),
('78f8746c-1213-4e27-9032-300196576b06', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:01:39', '2025-08-03 08:31:03'),
('79360f48-9678-4edc-a687-908711f7d420', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:29:27', '2025-08-03 05:29:27'),
('79c680ff-dc6f-4e6b-8433-eac0ed718468', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('79f23ad4-6a37-4ee5-b2fa-472e67133c6b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:32:15', '2025-08-03 08:31:03'),
('7a5cec3c-bc33-4faf-9217-05691b06965f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('7a68661c-b389-4aa0-a4b9-e4de688a9cae', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('7b60ab1f-0478-432e-8db9-4bbfe11ea13e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('7c3131e1-44ed-4e00-8067-8a7957eae566', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:39', '2025-08-03 06:01:39'),
('7c413e38-9dd0-4efe-9fbc-4907728be451', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli Desember 2025. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-01 10:36:33', '2025-08-03 08:31:03'),
('7c4757b7-3d4f-44ed-8877-b4851ff59124', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 06:48:14', '2025-08-17 06:48:14'),
('7e226ee9-0514-45c3-9ff8-7dc32e2aefa3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 06:06:48', '2025-08-17 06:06:48'),
('7e33fc2e-747b-4a01-aa97-420fe6106db6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-01 09:43:40', '2025-08-01 09:43:22', '2025-08-01 09:43:40'),
('7f9e509c-bb42-4386-9071-b7beac40b474', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('80ad6d77-c226-44c9-ad62-08997abe2361', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('80c07474-b38c-4cb4-8763-9799adf2f468', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:07:44', '2025-08-03 05:07:44'),
('811c3754-dc55-4314-ac55-b110dcfd51f9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:26', '2025-08-03 05:53:26'),
('82249a1e-4774-470d-a211-bd710ad3929a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:43:16', '2025-08-03 05:43:16'),
('822b75f7-0b1b-4425-b0f0-4795e0778f19', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:30:43', '2025-08-17 15:30:43'),
('83ea1a0c-4b10-4dec-aa5d-f5ed3f0e4bd3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 04:50:29', '2025-08-03 04:50:29'),
('8423c628-1037-4bee-b5a7-4ee5c5e18e2e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:29:27', '2025-08-03 05:29:27'),
('85df4c0a-1406-40df-a026-0a2aefb9d6e8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:43', '2025-08-03 05:53:43'),
('862e9169-00d9-4a26-8d43-2cda1af3e00c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:39', '2025-08-03 06:01:39'),
('86668241-78be-4b52-9fb2-1369e6319ca9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:49:00', '2025-08-17 07:49:00'),
('86b0ba6f-575f-4568-bae0-d014fd55056b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('86b6116b-a045-4265-b120-fe88a1d800d5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('87392bbe-c3ad-4287-9bda-6d6f275321b5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('8cc4b921-63cd-4ba2-87b7-ed19480e309b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('8d2eb780-10e6-4d1f-99fc-878f87823fe7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:32:15', '2025-08-03 08:44:03'),
('8d41e273-33fb-4ead-9445-bdb4ac2e4d16', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Juli-Desember. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250803-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 06:39:46', '2025-08-03 08:31:03'),
('8e051a3a-8f25-48b8-8bf3-58b19443aea7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:53:54', '2025-08-03 04:53:54'),
('8e757c72-7f5f-4574-a949-b8fbbc53a600', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:29:27', '2025-08-03 05:29:27'),
('8f3075fd-2abf-4493-ae0e-dc668445fc54', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:31', '2025-08-03 06:01:31'),
('8fd67745-ca2c-4490-8bb2-a7ca10437470', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:26', '2025-08-03 05:53:26'),
('90bda325-e291-4aaf-a4fd-dc3436beccf9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('90d1387a-8411-45d9-b765-1d7a161a8702', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:27:35', '2025-08-17 07:27:35'),
('91454713-2840-4194-9648-057b4951e496', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('92e776f8-5e93-4551-8655-ce6326d52de7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('9484d01d-cd78-4430-9269-ca0ba0e856b9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('95bc088b-19a4-4908-ae28-01dbacd03f60', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Juli-Desember berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250803-0001\",\"icon\":\"solar:calendar-add-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('96039113-c8cf-4f78-846d-5f5502c56ac4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:27:35', '2025-08-17 07:27:35'),
('96667f0c-432d-45e0-986f-76f6ce6f445c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('9791a0eb-3cca-4a70-9c6b-2c5ff34316a1', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:38:06', '2025-08-13 13:38:06'),
('97aae379-75c8-4d58-9da6-5798d0f3bb77', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:39', '2025-08-03 06:01:39'),
('97d38bcb-9693-4d78-bf4b-45803ec08d5e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:10:56', '2025-08-03 04:10:56'),
('98db4eb2-9164-4335-a1c0-5946621a08f5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:07:44', '2025-08-03 08:44:03'),
('9904c308-e7d8-470b-9b41-7aa89ffa4c9a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('991238db-b610-4291-97fe-ce8d495e1627', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:56', '2025-08-17 08:39:56');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('9926f3d9-b113-401d-8a2f-df3a01d79c46', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('9a05fc7a-87fc-46d3-aa3f-1b628ad509e9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:59:24', '2025-08-03 05:59:24'),
('9a4bbb9b-402d-4497-80ed-dcfa08ecd1b3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:40', '2025-08-17 21:04:40'),
('9a77b1b6-b38f-488e-8a27-0eff2048b411', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 05:27:14', '2025-08-03 08:44:03'),
('9ada5f35-c7b1-48ff-8514-05dee199ee8d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:26', '2025-08-03 05:53:26'),
('9b1668f6-4776-4db7-b9f8-7dce7925ef1f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:31', '2025-08-03 06:01:31'),
('9b1eea72-3d65-4a52-8bdd-7b153267a4c8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('9bea9060-759a-4047-b4f9-3ae6bfb85c5c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kayu Kapua telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-17 02:06:55', '2025-08-17 05:50:37'),
('9d24387d-3c0a-46c5-ab93-ccf2d84f5182', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('9db2e1e8-6a8a-411e-91f3-cf181e27e3e7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('9e652b15-124e-47ef-bbd2-81bc03ff49f7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:36:42', '2025-08-17 07:36:42'),
('9ed19c61-8677-4279-93d2-58561d348b6a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('a00f6a69-a4e5-4980-a088-1808fcb49e2a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 05:40:58', '2025-08-03 08:31:03'),
('a056d657-d011-4581-8c75-7616e3a731aa', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('a0e52a36-3c6f-4c17-8f9e-92543272ce01', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:08:58', '2025-08-03 05:08:58'),
('a14fefd1-5b5e-4b50-aa54-1c482d5c2f6e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:27', '2025-08-17 21:04:27'),
('a1b10bc6-3c16-4c8c-a219-061e988a8e07', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:52:20', '2025-08-17 08:52:20'),
('a3a4d2b2-1925-427c-878a-023552ef6ee3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:27:14', '2025-08-03 05:27:14'),
('a4bbc718-d9f4-476a-a654-e9b23edbbcba', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('a51c832b-d3c7-4934-a4ca-a90ab81f29b9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('a683fec7-fbc7-4a68-891a-1d84fa608589', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 04:10:56', '2025-08-03 08:31:03'),
('a6dee1ee-4ef9-4e6c-b68d-1198ed7aa85c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:32', '2025-08-17 21:04:32'),
('a733eb5e-5767-4de7-a70c-a6b8550077c5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:53:54', '2025-08-03 04:53:54'),
('a75bcc95-afbf-4cae-83ea-e6ead1acfeb5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:29:51', '2025-08-03 06:29:51'),
('a9b36de7-f404-4524-af7e-74bb22244004', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:27', '2025-08-17 21:04:27'),
('ab5f1a5b-e191-4311-8b79-e1601e1a2697', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Cari bug. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 06:25:42', '2025-08-17 06:25:42'),
('ab971268-a9d0-47ef-aeec-bbc4f59dfeed', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:08:58', '2025-08-03 08:31:03'),
('abbdfbe1-679c-4fbd-8b8e-a4870a76ea4d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:52:10', '2025-08-13 13:52:10'),
('acb3f228-536e-4fa9-9290-a65595df84ac', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('ad7dc087-e4da-41e5-8069-f82a4131d5c3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kayu Kapua telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 12:00:15', '2025-08-17 12:00:15'),
('adc6f97b-9026-458f-adc9-312f5ede4822', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:34:28', '2025-08-03 08:44:03'),
('b1ac2b9d-2c37-49be-9bd8-cc39774dc9b7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:53:26', '2025-08-03 08:45:24'),
('b2b24fee-15ca-4112-99d8-173378017437', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:38:06', '2025-08-03 05:38:06'),
('b38c9c42-aad9-4a17-a6e6-11aeb6459091', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:40', '2025-08-17 05:54:40'),
('b44cee7b-d81a-4446-8e11-93f74b699af3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:01:44', '2025-08-03 08:31:03'),
('b56382ae-de1a-47d8-98ad-d20eb147b1bb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 04:53:54', '2025-08-03 08:31:03'),
('b81e4d53-2cee-4511-8bdc-e4145c68c23d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Gunuang Kanter telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:29:15', '2025-08-03 06:29:15'),
('b97245f0-047a-4943-baca-a4d7362855d4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Cari bug berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('bad4e678-8706-4e3e-b868-86440d3ed869', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:53:45', '2025-08-17 05:53:45'),
('badc7593-2f44-445e-92b6-d7a8196e7a71', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:44:03', '2025-08-03 06:39:04', '2025-08-03 08:44:03'),
('bb62992c-5119-4dea-82cb-b0938ec7b675', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:31', '2025-08-03 06:01:31'),
('bbe0a05c-b86a-4455-86f1-1d7cc1d508f6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Gunuang Kanter telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 06:29:15', '2025-08-03 08:31:03'),
('bc7574a5-980c-435f-b627-762fe8c0068b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('bc8e9584-8741-4858-a61c-8b4beb6d9346', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('bd3aa0c7-9774-4d54-8f57-4c136cb9faa8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('bde5d0a2-e1cc-4c34-a730-90b7608def32', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('be89d6ee-9e70-447c-b89c-3408c43ce5ec', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 04:51:19', '2025-08-03 04:51:19'),
('bea2a38e-16f9-450e-a411-62d3aaadd2e7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('bfb2b9a9-ce34-478b-90ae-ad10ceefa3af', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:52:49', '2025-08-17 08:52:49'),
('c05d132a-f79b-418b-921c-b1fffb2981e4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-01 10:25:45', '2025-08-01 10:25:45'),
('c084406d-cd88-442c-a600-3f6b087ed882', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:32', '2025-08-17 21:04:32'),
('c09dd8d5-4818-446d-a2db-b50c7696c3ac', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:30:32', '2025-08-17 07:30:32'),
('c0a167bc-fef9-4d2d-bcbf-786c70b197eb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('c0a213da-cc1d-4229-ab8b-ccbde20ff670', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:38:06', '2025-08-03 05:38:06'),
('c2324a42-0df6-42f7-a8ab-f9bf6c2cfebd', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Juli Desember 2025 berhasil dibuat. Menunggu pengaturan kriteria oleh Kaur Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250801-0001\",\"icon\":\"solar:calendar-add-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kaur Kesejahteraan\"]}', NULL, '2025-08-01 09:40:54', '2025-08-01 09:40:54'),
('c244c8b1-73a7-4005-983c-5b55bb6f74eb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:26:10', '2025-08-03 06:58:43', '2025-08-03 08:26:10'),
('c24539f8-e977-4a70-8a9b-55739e8d2a02', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('c295df0a-dba6-453e-9a4b-0fc8d2c1021b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli Desember 2025. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 06:30:30', '2025-08-03 08:31:03'),
('c38312b2-1b24-4269-8c93-bcf6dfafef13', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:20:36', '2025-08-03 08:45:24'),
('c4074712-c219-424e-aa5b-e5a0f2bb0968', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:53:54', '2025-08-03 04:53:54'),
('c4b5e44c-dd14-499b-a026-21a5ae9819ac', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:01:31', '2025-08-03 08:45:24'),
('c4dfc7d5-86da-4c3e-8bd2-bdd1cc3eed1a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:39', '2025-08-03 06:01:39'),
('c4ebc035-b253-4e26-8758-864abae9bfd3', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Percobaan 3 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('c57280ca-4e98-4371-82a4-849686a44d42', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:44', '2025-08-17 21:04:44'),
('c695124b-cfe8-4eed-a77f-09c6bf15dc30', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:22:48', '2025-08-03 05:22:48'),
('c8bcee26-9e49-474f-bfc2-4f07a98a0939', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:08:58', '2025-08-03 05:08:58'),
('c924439f-6a61-4207-b66a-f49520b2bb9c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('c9bdd0ec-0a05-4065-84a8-61c282c3cdf5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('ca9b2cc2-50c4-4b3f-a77a-4fee990c1525', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:53:43', '2025-08-03 05:53:43'),
('cd424f30-f3ce-4d8c-a2b3-06b39c31d8d0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:36:42', '2025-08-17 07:36:42'),
('cef3fccd-3ae9-4050-8d97-cb00b6962426', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('cf27a93f-1a2c-4c1a-be03-f34b8ac61818', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:44:03', '2025-08-03 06:01:44', '2025-08-03 08:44:03'),
('d00e734d-13e5-4035-9310-5f67190228c7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('d0352263-6ea4-40ce-9116-bd5339845fe6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('d1296633-b97e-42be-bced-d70a6887adab', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('d23d265e-8413-4aa8-8961-e17313712096', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:34:53', '2025-08-03 08:31:03'),
('d27523f6-a074-42b6-a882-a8918e5e9b31', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:34:28', '2025-08-03 08:45:24'),
('d2dc20c1-f087-4047-b072-4da2221d5a0a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('d3deb3c7-bf43-4b9f-b810-52d2d3f2008f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:07:44', '2025-08-03 05:07:44'),
('d4434d05-5db6-4e72-95e6-6b87b91d550f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:44', '2025-08-17 21:04:44'),
('d4c01ca1-b851-4ca4-9792-0e7e00f06a8a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 04:50:29', '2025-08-03 08:31:03'),
('d4f8f1b0-e9f1-4936-8d30-bb526c35d7e4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli-Desember telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250803-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('d5598d20-6a7c-4e6c-8652-781df5f040f8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:37:36', '2025-08-17 07:37:36'),
('d69827e7-275b-4543-936f-f1b227f7be27', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:27:14', '2025-08-03 05:27:14'),
('d7440165-3ecc-4a2a-a82a-12a3a7e5dd7a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:22:19', '2025-08-17 15:22:19'),
('d7aa2430-57c7-4901-810c-ba1b10990d91', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Bug S2 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('d95b6265-5f42-47c0-965b-21f4dc7f848d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:07', '2025-08-17 05:54:07'),
('d9b344ea-9f49-4a82-9bfe-a5b88438dc1b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 06:01:31', '2025-08-03 08:31:03'),
('d9cb214c-80d7-4fdf-af35-57e06b9bd251', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('daae627c-07ca-4f7b-b77a-9e79daa71f1b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:43:16', '2025-08-03 08:31:03'),
('db295c45-bce3-4670-9444-16a150ac3d29', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:44', '2025-08-03 06:01:44'),
('db74cb87-d100-44e4-b442-0991e448b663', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Juli Desember 2025. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250801-0001\",\"icon\":\"solar:user-check-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:44:03', '2025-08-01 10:25:45', '2025-08-03 08:44:03'),
('dc05268a-b215-42d8-8cec-95788b08349a', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('de53579c-ce95-4437-8196-548969c358e6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 04:10:56', '2025-08-03 08:45:24'),
('e0a6643e-7c9b-4f75-adee-88b6fbce55f0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:01:44', '2025-08-03 06:01:44'),
('e0d44242-20c5-424d-bf3d-bc96b61a0ed4', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 05:43:16', '2025-08-03 08:45:24'),
('e12b9755-4dfb-4822-a674-a1dbdaf5de10', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Kabun telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:38', '2025-08-17 08:39:38'),
('e2c9425e-4c0f-431a-82b5-d8c68a0e7d1c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Percobaan 3. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 07:37:36', '2025-08-17 07:37:36'),
('e2cca034-d9b7-4a70-bd39-977828a8b763', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('e52ea40e-539e-49eb-803e-a59bb36528a6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Percobaan 3. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-13 13:58:13', '2025-08-17 05:50:37'),
('e6cfdaac-ac62-4d34-b43c-5e817eae2a9e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Gunuang Kanter telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-17 01:22:54', '2025-08-17 05:50:37'),
('e7d3bee7-9708-4de5-b6b1-554354971a36', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Percobaan 3 berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-13 13:30:10', '2025-08-13 13:30:10'),
('e875892e-7566-4941-b297-4b75080ec6a7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Percobaan 3 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-14 01:50:14', '2025-08-14 01:50:14'),
('e8baf08e-0065-47df-8724-db3754d0bf20', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('e9ea95cf-d81a-49cd-9ad6-2cf479751ffc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:21', '2025-08-17 05:54:21'),
('eadc9f64-c396-47fd-a6e5-2aee9fe62bbc', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Cari bug berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', '2025-08-16 16:33:47', '2025-08-16 16:32:45', '2025-08-16 16:33:47'),
('eb35f7ce-3468-4a1f-aa99-0626cf59c99e', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Juli Desember 2025. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250801-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-03 05:40:58', '2025-08-03 05:40:58'),
('eb6bc350-acb7-460a-84dc-3fd4ec01fc5c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:07:44', '2025-08-03 05:07:44'),
('eb8cba87-5f03-4cf7-92ae-309c0d8cb93b', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Bug S2 berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('ebaecf43-5491-4e61-bcdc-f62ae7f3d138', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Cari bug berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-16 16:32:45', '2025-08-16 16:32:45'),
('ed80b3b4-8508-4777-8a87-94b401e023eb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Juli Desember 2025 telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250801-0001\",\"icon\":\"solar:checklist-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', '2025-08-03 08:45:24', '2025-08-01 09:43:22', '2025-08-03 08:45:24'),
('eda6cfa5-b605-4f7c-8cf8-91be2ceb60f9', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('edb442bc-aca8-45e2-bfe9-e5bb656de94f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Bug S2. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 21:04:40', '2025-08-17 21:04:40'),
('ee6d274a-18e1-402a-afe8-dd83abe41beb', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:07:44', '2025-08-03 05:07:44'),
('eea556b3-574a-4baa-803a-68174be179ad', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Periode Baru Dibuat\",\"message\":\"Periode Bug S2 berhasil dibuat. Menunggu pengaturan kriteria oleh Kasi Kesejahteraan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/periode-kriteria\\/per-250817-0002\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Sekretaris Nagari\",\"Kasi Kesejahteraan\"]}', NULL, '2025-08-17 15:29:19', '2025-08-17 15:29:19'),
('eee71134-da04-475c-a06b-ed5c172016d7', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('efbfd154-55a5-430a-9545-956c6a226bd8', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:22:48', '2025-08-03 05:22:48'),
('f0aff88e-6c90-40e2-bc1e-cf105c5c9e01', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:29:27', '2025-08-03 08:31:03'),
('f150b1d1-d680-44c3-96d6-89b1e8d7c2a0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:53:54', '2025-08-03 04:53:54'),
('f273997c-cc21-4141-adbd-6b711dd957af', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('f4e8c372-df9c-4161-8f27-848a5074225c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:22:48', '2025-08-03 05:22:48'),
('f64d36b8-f34f-42bf-987d-3942bbf663ba', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0003', '{\"title\":\"Kandidat Disetujui\",\"message\":\"Wali Nagari telah menanggapi kandidat untuk periode Cari bug. Menunggu penilaian oleh Wali Korong.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penilaian-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 05:54:40', '2025-08-17 05:54:40'),
('f6da68e7-b219-463f-a841-12ecc86a4ab0', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:01:39', '2025-08-03 08:45:24'),
('f790a792-2ecc-481e-b66d-41e81f39a269', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Cari bug. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('f89c137c-0ced-47cf-8bc9-b9640b8b5d58', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 04:10:56', '2025-08-03 04:10:56'),
('f8e6d00a-e094-43b3-9767-38d18e9330f5', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250706-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('f99e3118-ab2d-4e74-85e8-80af7b74e56f', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penilaian Selesai\",\"message\":\"Penilaian telah selesai untuk periode Juli Desember 2025. Menunggu penetapan penerima oleh Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:chart-line-up-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-03 08:31:03', '2025-08-03 04:52:22', '2025-08-03 08:31:03'),
('f9c432cd-3865-4404-bcc9-80c56063c277', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:27:14', '2025-08-03 08:31:03'),
('fa7a54af-17c4-4267-a3b3-f20ddae2fe57', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('fa81b3f4-7da3-4be4-98c7-8020f98b8c22', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0002', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('fbe52a57-4be3-4cdb-85fb-f45744757589', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250705-0004', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Cari bug telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250817-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('fbf7b360-0113-4eff-b209-efc4d85f8714', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Kriteria Telah Diatur\",\"message\":\"Kriteria untuk periode Cari bug telah selesai diatur. Menunggu pengajuan kandidat oleh Wali Korong \",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-show\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Korong\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 01:16:46', '2025-08-17 01:16:46'),
('fc8b7863-b8bc-4711-ad2c-a5f32c86711c', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', 'usr-250731-0001', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli-Desember telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250803-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:45:24', '2025-08-03 06:58:43', '2025-08-03 08:45:24'),
('fce59ca2-8198-4d07-a4bb-4f3bc70dbfee', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo II telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', NULL, '2025-08-17 06:48:14', '2025-08-17 06:48:14'),
('fd096822-811d-41cd-8bca-67251a6297c6', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', '2025-08-03 08:31:03', '2025-08-03 05:22:48', '2025-08-03 08:31:03'),
('fd995c18-1eda-43bb-9da3-3734f164bedf', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Percobaan 3. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250813-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-13 13:38:44', '2025-08-13 13:38:06', '2025-08-13 13:38:44'),
('fe6570f4-b49f-4869-8c60-20b4118b9b7d', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '2', '{\"title\":\"Pengajuan Kandidat\",\"message\":\"Wali Korong Palapa Saiyo I telah mengajukan kandidat untuk periode Cari bug. Menunggu tanggapan dari Wali Nagari.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/kandidat-detail\\/per-250816-0001\",\"icon\":\"solar:bell-bing-line-duotone\",\"role\":[\"Wali Nagari\",\"Sekretaris Nagari\"]}', '2025-08-17 05:50:37', '2025-08-17 01:06:03', '2025-08-17 05:50:37'),
('fe7129cf-6f58-4214-a0c6-95defd993c39', 'App\\Notifications\\PeriodeStatusNotification', 'App\\Models\\User', '1', '{\"title\":\"Penerima Ditetapkan\",\"message\":\"Penerima bantuan untuk periode Juli Desember 2025 telah ditetapkan.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/penerima-bantuan\\/per-250801-0001\",\"icon\":\"solar:gift-line-duotone\",\"role\":[\"Kasi Kesejahteraan\",\"Sekretaris Nagari\",\"Wali Nagari\",\"Wali Korong\"]}', NULL, '2025-08-03 05:43:16', '2025-08-03 05:43:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerima_bantuan`
--

CREATE TABLE `penerima_bantuan` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_saw` decimal(10,4) NOT NULL,
  `nilai_topsis` decimal(10,4) NOT NULL,
  `nilai_maut` decimal(10,4) NOT NULL,
  `nilai_gabungan` decimal(10,4) NOT NULL,
  `ranking` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_rekomendasi` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penerima_bantuan`
--

INSERT INTO `penerima_bantuan` (`id`, `id_kandidat`, `nilai_saw`, `nilai_topsis`, `nilai_maut`, `nilai_gabungan`, `ranking`, `status_rekomendasi`, `created_at`, `updated_at`) VALUES
('PB1754202036403', 'kan-250803-0010', 0.6125, 0.3649, 0.2583, 0.4119, '4', 'Direkomendasikan', '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('PB1754202036661', 'kan-250803-0006', 0.5167, 0.1417, 0.1000, 0.2528, '5', 'Tidak Direkomendasikan', '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('PB1754202036663', 'kan-250803-0009', 0.8167, 0.5948, 0.6667, 0.6927, '3', 'Direkomendasikan', '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('PB1754202036860', 'kan-250803-0007', 0.8833, 0.8128, 0.7333, 0.8098, '1', 'Direkomendasikan', '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('PB1754202036868', 'kan-250803-0008', 0.8750, 0.7336, 0.7750, 0.7945, '2', 'Direkomendasikan', '2025-08-03 06:20:36', '2025-08-03 06:20:36'),
('PB1754202735172', 'kan-250803-0012', 0.7083, 0.4089, 0.2667, 0.4613, '3', 'Direkomendasikan', '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('PB1754202735298', 'kan-250803-0013', 0.7333, 0.3013, 0.4000, 0.4782, '2', 'Direkomendasikan', '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('PB1754202735508', 'kan-250803-0014', 0.6533, 0.2222, 0.2000, 0.3585, '4', 'Direkomendasikan', '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('PB1754202735890', 'kan-250803-0011', 0.9167, 0.7749, 0.7833, 0.8250, '1', 'Direkomendasikan', '2025-08-03 06:32:15', '2025-08-03 06:32:15'),
('PB1754202868394', 'kan-250803-0004', 0.6550, 0.1486, 0.0833, 0.2956, '4', 'Direkomendasikan', '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('PB1754202868483', 'kan-250803-0005', 0.7650, 0.3919, 0.3833, 0.5134, '2', 'Direkomendasikan', '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('PB1754202868616', 'kan-250803-0001', 0.6550, 0.1486, 0.0833, 0.2956, '3', 'Direkomendasikan', '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('PB1754202868733', 'kan-250803-0002', 0.9333, 0.7368, 0.8000, 0.8234, '1', 'Direkomendasikan', '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('PB1754202868841', 'kan-250803-0003', 0.6425, 0.0625, 0.0500, 0.2517, '5', 'Tidak Direkomendasikan', '2025-08-03 06:34:28', '2025-08-03 06:34:28'),
('PB1754202893252', 'kan-250801-0001', 0.8000, 0.3520, 0.1667, 0.4396, '4', 'Direkomendasikan', '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('PB1754202893294', 'kan-250801-0002', 0.7250, 0.1836, 0.0750, 0.3279, '5', 'Tidak Direkomendasikan', '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('PB1754202893543', 'kan-250801-0003', 0.8875, 0.6712, 0.4583, 0.6723, '3', 'Direkomendasikan', '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('PB1754202893685', 'kan-250801-0005', 0.9500, 0.8574, 0.5417, 0.7830, '1', 'Direkomendasikan', '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('PB1754202893786', 'kan-250801-0004', 0.9042, 0.6794, 0.4667, 0.6834, '2', 'Direkomendasikan', '2025-08-03 06:34:53', '2025-08-03 06:34:53'),
('PB1754204323424', 'kan-250803-0017', 0.7383, 0.5806, 0.4500, 0.5896, '1', 'Direkomendasikan', '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('PB1754204323491', 'kan-250803-0019', 0.6383, 0.4523, 0.3500, 0.4802, '5', 'Tidak Direkomendasikan', '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('PB1754204323588', 'kan-250803-0016', 0.6750, 0.4246, 0.5500, 0.5499, '2', 'Direkomendasikan', '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('PB1754204323594', 'kan-250803-0015', 0.6883, 0.5005, 0.4250, 0.5379, '4', 'Direkomendasikan', '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('PB1754204323733', 'kan-250803-0018', 0.6783, 0.5257, 0.4167, 0.5402, '3', 'Direkomendasikan', '2025-08-03 06:58:43', '2025-08-03 06:58:43'),
('PB1755420957238', 'kan-250817-0019', 0.7667, 0.5869, 0.4000, 0.5845, '2', 'Direkomendasikan', '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('PB1755420957694', 'kan-250817-0021', 0.7167, 0.3595, 0.4000, 0.4921, '4', 'Tidak Direkomendasikan', '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('PB1755420957816', 'kan-250817-0020', 0.7667, 0.4539, 0.4667, 0.5624, '3', 'Direkomendasikan', '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('PB1755420957955', 'kan-250817-0022', 0.8833, 0.6602, 0.7333, 0.7589, '1', 'Direkomendasikan', '2025-08-17 08:55:57', '2025-08-17 08:55:57'),
('PB1755430167613', 'kan-250817-0015', 0.0000, 0.0000, 0.0000, 0.0000, '4', 'Tidak Direkomendasikan', '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('PB1755430167666', 'kan-250817-0018', 0.6667, 0.2243, 0.2000, 0.3637, '3', 'Direkomendasikan', '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('PB1755430167714', 'kan-250817-0017', 0.8000, 0.5330, 0.4000, 0.5777, '1', 'Direkomendasikan', '2025-08-17 11:29:27', '2025-08-17 11:29:27'),
('PB1755430167830', 'kan-250817-0016', 0.8000, 0.4670, 0.4000, 0.5557, '2', 'Direkomendasikan', '2025-08-17 11:29:27', '2025-08-17 11:29:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penilaian`
--

CREATE TABLE `penilaian` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kandidat` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_periode_kriteria` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_subkriteria` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penilaian`
--

INSERT INTO `penilaian` (`id`, `id_kandidat`, `id_periode_kriteria`, `id_subkriteria`, `keterangan`, `created_at`, `updated_at`) VALUES
('peni-250801-0001', 'kan-250801-0001', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0002', 'kan-250801-0001', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0003', 'kan-250801-0001', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0004', 'kan-250801-0001', 'pekr-250801-0004', 'sub-Kri-004-0001', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0005', 'kan-250801-0001', 'pekr-250801-0005', 'sub-Kri-005-0004', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0006', 'kan-250801-0002', 'pekr-250801-0001', 'sub-Kri-001-0001', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0007', 'kan-250801-0002', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0008', 'kan-250801-0002', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0009', 'kan-250801-0002', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0010', 'kan-250801-0002', 'pekr-250801-0005', 'sub-Kri-005-0004', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0011', 'kan-250801-0003', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0012', 'kan-250801-0003', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0013', 'kan-250801-0003', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0014', 'kan-250801-0003', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0015', 'kan-250801-0003', 'pekr-250801-0005', 'sub-Kri-005-0001', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0016', 'kan-250801-0004', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0017', 'kan-250801-0004', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0018', 'kan-250801-0004', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0019', 'kan-250801-0004', 'pekr-250801-0004', 'sub-Kri-004-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0020', 'kan-250801-0004', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0021', 'kan-250801-0005', 'pekr-250801-0001', 'sub-Kri-001-0004', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0022', 'kan-250801-0005', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0023', 'kan-250801-0005', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0024', 'kan-250801-0005', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250801-0025', 'kan-250801-0005', 'pekr-250801-0005', 'sub-Kri-005-0002', NULL, '2025-08-01 10:36:33', '2025-08-01 10:36:33'),
('peni-250803-0001', 'kan-250803-0001', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0002', 'kan-250803-0001', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0003', 'kan-250803-0001', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0004', 'kan-250803-0001', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0005', 'kan-250803-0001', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0006', 'kan-250803-0002', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0007', 'kan-250803-0002', 'pekr-250801-0002', 'sub-Kri-002-0005', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0008', 'kan-250803-0002', 'pekr-250801-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0009', 'kan-250803-0002', 'pekr-250801-0004', 'sub-Kri-004-0001', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0010', 'kan-250803-0002', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0011', 'kan-250803-0003', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0012', 'kan-250803-0003', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0013', 'kan-250803-0003', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0014', 'kan-250803-0003', 'pekr-250801-0004', 'sub-Kri-004-0004', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0015', 'kan-250803-0003', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0016', 'kan-250803-0004', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0017', 'kan-250803-0004', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0018', 'kan-250803-0004', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0019', 'kan-250803-0004', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0020', 'kan-250803-0004', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0021', 'kan-250803-0005', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0022', 'kan-250803-0005', 'pekr-250801-0002', 'sub-Kri-002-0004', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0023', 'kan-250803-0005', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0024', 'kan-250803-0005', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0025', 'kan-250803-0005', 'pekr-250801-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 04:52:22', '2025-08-03 04:52:22'),
('peni-250803-0026', 'kan-250803-0006', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0027', 'kan-250803-0006', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0028', 'kan-250803-0006', 'pekr-250801-0003', 'sub-Kri-003-0001', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0029', 'kan-250803-0006', 'pekr-250801-0004', 'sub-Kri-004-0001', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0030', 'kan-250803-0006', 'pekr-250801-0005', 'sub-Kri-005-0004', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0031', 'kan-250803-0007', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0032', 'kan-250803-0007', 'pekr-250801-0002', 'sub-Kri-002-0004', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0033', 'kan-250803-0007', 'pekr-250801-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0034', 'kan-250803-0007', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0035', 'kan-250803-0007', 'pekr-250801-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0036', 'kan-250803-0008', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0037', 'kan-250803-0008', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0038', 'kan-250803-0008', 'pekr-250801-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0039', 'kan-250803-0008', 'pekr-250801-0004', 'sub-Kri-004-0004', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0040', 'kan-250803-0008', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0041', 'kan-250803-0009', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0042', 'kan-250803-0009', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0043', 'kan-250803-0009', 'pekr-250801-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0044', 'kan-250803-0009', 'pekr-250801-0004', 'sub-Kri-004-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0045', 'kan-250803-0009', 'pekr-250801-0005', 'sub-Kri-005-0004', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0046', 'kan-250803-0010', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0047', 'kan-250803-0010', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0048', 'kan-250803-0010', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0049', 'kan-250803-0010', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0050', 'kan-250803-0010', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 05:42:19', '2025-08-03 05:42:19'),
('peni-250803-0051', 'kan-250803-0011', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0052', 'kan-250803-0011', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0053', 'kan-250803-0011', 'pekr-250801-0003', 'sub-Kri-003-0004', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0054', 'kan-250803-0011', 'pekr-250801-0004', 'sub-Kri-004-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0055', 'kan-250803-0011', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0056', 'kan-250803-0012', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0057', 'kan-250803-0012', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0058', 'kan-250803-0012', 'pekr-250801-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0059', 'kan-250803-0012', 'pekr-250801-0004', 'sub-Kri-004-0004', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0060', 'kan-250803-0012', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0061', 'kan-250803-0013', 'pekr-250801-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0062', 'kan-250803-0013', 'pekr-250801-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0063', 'kan-250803-0013', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0064', 'kan-250803-0013', 'pekr-250801-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0065', 'kan-250803-0013', 'pekr-250801-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0066', 'kan-250803-0014', 'pekr-250801-0001', 'sub-Kri-001-0003', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0067', 'kan-250803-0014', 'pekr-250801-0002', 'sub-Kri-002-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0068', 'kan-250803-0014', 'pekr-250801-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0069', 'kan-250803-0014', 'pekr-250801-0004', 'sub-Kri-004-0005', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0070', 'kan-250803-0014', 'pekr-250801-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 06:30:30', '2025-08-03 06:30:30'),
('peni-250803-0071', 'kan-250803-0015', 'pekr-250803-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0072', 'kan-250803-0015', 'pekr-250803-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0073', 'kan-250803-0015', 'pekr-250803-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0074', 'kan-250803-0015', 'pekr-250803-0004', 'sub-Kri-004-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0075', 'kan-250803-0015', 'pekr-250803-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0076', 'kan-250803-0016', 'pekr-250803-0001', 'sub-Kri-001-0005', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0077', 'kan-250803-0016', 'pekr-250803-0002', 'sub-Kri-002-0001', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0078', 'kan-250803-0016', 'pekr-250803-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0079', 'kan-250803-0016', 'pekr-250803-0004', 'sub-Kri-004-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0080', 'kan-250803-0016', 'pekr-250803-0005', 'sub-Kri-005-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0081', 'kan-250803-0017', 'pekr-250803-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0082', 'kan-250803-0017', 'pekr-250803-0002', 'sub-Kri-002-0004', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0083', 'kan-250803-0017', 'pekr-250803-0003', 'sub-Kri-003-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0084', 'kan-250803-0017', 'pekr-250803-0004', 'sub-Kri-004-0004', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0085', 'kan-250803-0017', 'pekr-250803-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0086', 'kan-250803-0018', 'pekr-250803-0001', 'sub-Kri-001-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0087', 'kan-250803-0018', 'pekr-250803-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0088', 'kan-250803-0018', 'pekr-250803-0003', 'sub-Kri-003-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0089', 'kan-250803-0018', 'pekr-250803-0004', 'sub-Kri-004-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0090', 'kan-250803-0018', 'pekr-250803-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0091', 'kan-250803-0019', 'pekr-250803-0001', 'sub-Kri-001-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0092', 'kan-250803-0019', 'pekr-250803-0002', 'sub-Kri-002-0003', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0093', 'kan-250803-0019', 'pekr-250803-0003', 'sub-Kri-003-0001', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0094', 'kan-250803-0019', 'pekr-250803-0004', 'sub-Kri-004-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250803-0095', 'kan-250803-0019', 'pekr-250803-0005', 'sub-Kri-005-0002', NULL, '2025-08-03 06:55:52', '2025-08-03 06:55:52'),
('peni-250817-0031', 'kan-250817-0031', 'pekr-250813-0001', 'sub-Kri-001-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0032', 'kan-250817-0031', 'pekr-250813-0002', 'sub-Kri-002-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0033', 'kan-250817-0031', 'pekr-250813-0003', 'sub-Kri-003-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0034', 'kan-250817-0031', 'pekr-250813-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0035', 'kan-250817-0031', 'pekr-250813-0005', 'sub-Kri-005-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0036', 'kan-250817-0032', 'pekr-250813-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0037', 'kan-250817-0032', 'pekr-250813-0002', 'sub-Kri-002-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0038', 'kan-250817-0032', 'pekr-250813-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0039', 'kan-250817-0032', 'pekr-250813-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0040', 'kan-250817-0032', 'pekr-250813-0005', 'sub-Kri-005-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0041', 'kan-250817-0033', 'pekr-250813-0001', 'sub-Kri-001-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0042', 'kan-250817-0033', 'pekr-250813-0002', 'sub-Kri-002-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0043', 'kan-250817-0033', 'pekr-250813-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0044', 'kan-250817-0033', 'pekr-250813-0004', 'sub-Kri-004-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0045', 'kan-250817-0033', 'pekr-250813-0005', 'sub-Kri-005-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0046', 'kan-250817-0034', 'pekr-250813-0001', 'sub-Kri-001-0001', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0047', 'kan-250817-0034', 'pekr-250813-0002', 'sub-Kri-002-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0048', 'kan-250817-0034', 'pekr-250813-0003', 'sub-Kri-003-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0049', 'kan-250817-0034', 'pekr-250813-0004', 'sub-Kri-004-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0050', 'kan-250817-0034', 'pekr-250813-0005', 'sub-Kri-005-0001', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0051', 'kan-250817-0035', 'pekr-250813-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0052', 'kan-250817-0035', 'pekr-250813-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0053', 'kan-250817-0035', 'pekr-250813-0003', 'sub-Kri-003-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0054', 'kan-250817-0035', 'pekr-250813-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0055', 'kan-250817-0035', 'pekr-250813-0005', 'sub-Kri-005-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0056', 'kan-250817-0036', 'pekr-250813-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0057', 'kan-250817-0036', 'pekr-250813-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0058', 'kan-250817-0036', 'pekr-250813-0003', 'sub-Kri-003-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0059', 'kan-250817-0036', 'pekr-250813-0004', 'sub-Kri-004-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0060', 'kan-250817-0036', 'pekr-250813-0005', 'sub-Kri-005-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0061', 'kan-250817-0037', 'pekr-250813-0001', 'sub-Kri-001-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0062', 'kan-250817-0037', 'pekr-250813-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0063', 'kan-250817-0037', 'pekr-250813-0003', 'sub-Kri-003-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0064', 'kan-250817-0037', 'pekr-250813-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0065', 'kan-250817-0037', 'pekr-250813-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0066', 'kan-250817-0038', 'pekr-250813-0001', 'sub-Kri-001-0001', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0067', 'kan-250817-0038', 'pekr-250813-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0068', 'kan-250817-0038', 'pekr-250813-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0069', 'kan-250817-0038', 'pekr-250813-0004', 'sub-Kri-004-0004', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0070', 'kan-250817-0038', 'pekr-250813-0005', 'sub-Kri-005-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0071', 'kan-250817-0039', 'pekr-250813-0001', 'sub-Kri-001-0005', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0072', 'kan-250817-0039', 'pekr-250813-0002', 'sub-Kri-002-0001', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0073', 'kan-250817-0039', 'pekr-250813-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0074', 'kan-250817-0039', 'pekr-250813-0004', 'sub-Kri-004-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0075', 'kan-250817-0039', 'pekr-250813-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0076', 'kan-250817-0040', 'pekr-250813-0001', 'sub-Kri-001-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0077', 'kan-250817-0040', 'pekr-250813-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0078', 'kan-250817-0040', 'pekr-250813-0003', 'sub-Kri-003-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0079', 'kan-250817-0040', 'pekr-250813-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0080', 'kan-250817-0040', 'pekr-250813-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 07:44:09', '2025-08-17 07:44:09'),
('peni-250817-0081', 'kan-250817-0016', 'pekr-250817-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0082', 'kan-250817-0016', 'pekr-250817-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0083', 'kan-250817-0016', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0084', 'kan-250817-0016', 'pekr-250817-0004', 'sub-Kri-004-0001', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0085', 'kan-250817-0016', 'pekr-250817-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0086', 'kan-250817-0017', 'pekr-250817-0001', 'sub-Kri-001-0004', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0087', 'kan-250817-0017', 'pekr-250817-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0088', 'kan-250817-0017', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0089', 'kan-250817-0017', 'pekr-250817-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0090', 'kan-250817-0017', 'pekr-250817-0005', 'sub-Kri-005-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0091', 'kan-250817-0018', 'pekr-250817-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0092', 'kan-250817-0018', 'pekr-250817-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0093', 'kan-250817-0018', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0094', 'kan-250817-0018', 'pekr-250817-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0095', 'kan-250817-0018', 'pekr-250817-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 08:47:41', '2025-08-17 08:47:41'),
('peni-250817-0096', 'kan-250817-0019', 'pekr-250817-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0097', 'kan-250817-0019', 'pekr-250817-0002', 'sub-Kri-002-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0098', 'kan-250817-0019', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0099', 'kan-250817-0019', 'pekr-250817-0004', 'sub-Kri-004-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0100', 'kan-250817-0019', 'pekr-250817-0005', 'sub-Kri-005-0004', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0101', 'kan-250817-0020', 'pekr-250817-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0102', 'kan-250817-0020', 'pekr-250817-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0103', 'kan-250817-0020', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0104', 'kan-250817-0020', 'pekr-250817-0004', 'sub-Kri-004-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0105', 'kan-250817-0020', 'pekr-250817-0005', 'sub-Kri-005-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0106', 'kan-250817-0021', 'pekr-250817-0001', 'sub-Kri-001-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0107', 'kan-250817-0021', 'pekr-250817-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0108', 'kan-250817-0021', 'pekr-250817-0003', 'sub-Kri-003-0003', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0109', 'kan-250817-0021', 'pekr-250817-0004', 'sub-Kri-004-0003', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0110', 'kan-250817-0021', 'pekr-250817-0005', 'sub-Kri-005-0001', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0111', 'kan-250817-0022', 'pekr-250817-0001', 'sub-Kri-001-0003', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0112', 'kan-250817-0022', 'pekr-250817-0002', 'sub-Kri-002-0004', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0113', 'kan-250817-0022', 'pekr-250817-0003', 'sub-Kri-003-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0114', 'kan-250817-0022', 'pekr-250817-0004', 'sub-Kri-004-0002', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25'),
('peni-250817-0115', 'kan-250817-0022', 'pekr-250817-0005', 'sub-Kri-005-0003', NULL, '2025-08-17 08:54:25', '2025-08-17 08:54:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `periode`
--

CREATE TABLE `periode` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_periode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `kuota` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_bantuan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `periode`
--

INSERT INTO `periode` (`id`, `nama_periode`, `tgl_mulai`, `tgl_selesai`, `kuota`, `status`, `id_bantuan`, `created_at`, `updated_at`) VALUES
('per-250801-0001', 'Juli Desember 2025', '2025-08-02', '2025-12-31', '20', 'aktif', 'BAN-001', '2025-08-01 09:40:52', '2025-08-01 09:40:52'),
('per-250803-0001', 'Juli-Desember', '2025-08-04', '2025-12-31', '20', 'aktif', 'BAN-002', '2025-08-03 06:38:39', '2025-08-03 06:38:39'),
('per-250810-0001', 'tes', '2025-08-21', '2025-10-08', '25', 'aktif', 'BAN-001', '2025-08-10 02:14:40', '2025-08-10 02:15:07'),
('per-250813-0001', 'Percobaan 3', '2025-09-01', '2025-09-30', '10', 'aktif', 'BAN-002', '2025-08-13 13:30:09', '2025-08-13 13:30:09'),
('per-250817-0001', 'Cari bug', '2025-08-27', '2025-08-28', '15', 'selesai', 'BAN-002', '2025-08-17 08:38:12', '2025-08-17 08:38:12'),
('per-250817-0002', 'Bug S2', '2025-08-30', '2025-08-31', '15', 'selesai', 'BAN-001', '2025-08-17 15:29:19', '2025-08-17 15:29:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `periode_kriteria`
--

CREATE TABLE `periode_kriteria` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_periode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kriteria` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bobot` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_kriteria` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `periode_kriteria`
--

INSERT INTO `periode_kriteria` (`id`, `id_periode`, `id_kriteria`, `bobot`, `kode_kriteria`, `created_at`, `updated_at`) VALUES
('pekr-250801-0001', 'per-250801-0001', 'Kri-001', '20', '1', '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('pekr-250801-0002', 'per-250801-0001', 'Kri-002', '30', '2', '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('pekr-250801-0003', 'per-250801-0001', 'Kri-003', '40', '3', '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('pekr-250801-0004', 'per-250801-0001', 'Kri-004', '5', '4', '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('pekr-250801-0005', 'per-250801-0001', 'Kri-005', '5', '5', '2025-08-01 09:43:22', '2025-08-01 09:43:22'),
('pekr-250803-0001', 'per-250803-0001', 'Kri-001', '20', '1', '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('pekr-250803-0002', 'per-250803-0001', 'Kri-002', '30', '2', '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('pekr-250803-0003', 'per-250803-0001', 'Kri-003', '15', '3', '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('pekr-250803-0004', 'per-250803-0001', 'Kri-004', '15', '4', '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('pekr-250803-0005', 'per-250803-0001', 'Kri-005', '20', '5', '2025-08-03 06:39:04', '2025-08-03 06:39:04'),
('pekr-250813-0001', 'per-250813-0001', 'Kri-001', '30', '1', '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('pekr-250813-0002', 'per-250813-0001', 'Kri-002', '20', '2', '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('pekr-250813-0003', 'per-250813-0001', 'Kri-003', '20', '3', '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('pekr-250813-0004', 'per-250813-0001', 'Kri-004', '20', '4', '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('pekr-250813-0005', 'per-250813-0001', 'Kri-005', '10', '5', '2025-08-13 13:31:24', '2025-08-13 13:31:24'),
('pekr-250817-0001', 'per-250817-0001', 'Kri-001', '20', '1', '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('pekr-250817-0002', 'per-250817-0001', 'Kri-002', '20', '2', '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('pekr-250817-0003', 'per-250817-0001', 'Kri-003', '20', '3', '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('pekr-250817-0004', 'per-250817-0001', 'Kri-004', '20', '4', '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('pekr-250817-0005', 'per-250817-0001', 'Kri-005', '20', '5', '2025-08-17 08:39:29', '2025-08-17 08:39:29'),
('pekr-250817-0006', 'per-250817-0002', 'Kri-001', '20', '1', '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('pekr-250817-0007', 'per-250817-0002', 'Kri-002', '20', '2', '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('pekr-250817-0008', 'per-250817-0002', 'Kri-003', '20', '3', '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('pekr-250817-0009', 'per-250817-0002', 'Kri-004', '20', '4', '2025-08-17 15:29:50', '2025-08-17 15:29:50'),
('pekr-250817-0010', 'per-250817-0002', 'Kri-005', '20', '5', '2025-08-17 15:29:50', '2025-08-17 15:29:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Cuk9u45Wk1rMaVgGASXV3ESslDh37st8u5JMX43b', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib0dkWm1ubkZuRlJpNmJ6NXZKTWN5aWNmRklmdVpkMndSQVozTmlVQSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAxL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjUzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDEvYXNzZXRzL2ltYWdlcy9sb2dvcy9mYXZpY29uLnBuZyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1751727532);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_kriteria`
--

CREATE TABLE `sub_kriteria` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kriteria` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_sub` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sub_kriteria`
--

INSERT INTO `sub_kriteria` (`id`, `id_kriteria`, `nama_sub`, `nilai`, `created_at`, `updated_at`) VALUES
('sub-Kri-001-0001', 'Kri-001', '0-1 Tanggungan', '1', '2025-06-12 11:28:01', '2025-06-12 11:28:01'),
('sub-Kri-001-0002', 'Kri-001', '2-3 Tanggungan', '2', '2025-06-12 11:28:06', '2025-06-12 11:28:06'),
('sub-Kri-001-0003', 'Kri-001', '4 Tanggungan', '3', '2025-06-12 11:28:12', '2025-06-12 11:28:12'),
('sub-Kri-001-0004', 'Kri-001', '5-6 Tanggungan', '4', '2025-06-12 11:28:22', '2025-06-12 11:28:22'),
('sub-Kri-001-0005', 'Kri-001', '>6 Tanggungan', '5', '2025-06-12 11:28:44', '2025-06-12 11:28:44'),
('sub-Kri-002-0001', 'Kri-002', 'Pegawai Tetap', '1', '2025-06-12 11:29:06', '2025-06-12 11:29:06'),
('sub-Kri-002-0002', 'Kri-002', 'Pegawai Kontrak', '2', '2025-06-12 11:29:19', '2025-06-12 11:29:19'),
('sub-Kri-002-0003', 'Kri-002', 'Buruh Harian', '3', '2025-06-12 11:29:30', '2025-06-12 11:29:30'),
('sub-Kri-002-0004', 'Kri-002', 'Pedagang Kecil', '4', '2025-06-12 11:29:39', '2025-06-12 11:29:39'),
('sub-Kri-002-0005', 'Kri-002', 'Tidak Bekerja', '5', '2025-06-12 11:29:45', '2025-06-12 11:29:45'),
('sub-Kri-003-0001', 'Kri-003', 'Layak Huni (Permanen)', '1', '2025-06-12 11:30:04', '2025-06-12 11:30:04'),
('sub-Kri-003-0002', 'Kri-003', 'Semi Permanen Baik', '2', '2025-06-12 11:30:47', '2025-06-12 11:30:47'),
('sub-Kri-003-0003', 'Kri-003', 'Semi Permanen Buruk', '3', '2025-06-12 11:30:54', '2025-06-12 11:30:54'),
('sub-Kri-003-0004', 'Kri-003', 'Tidak Layak', '4', '2025-06-12 11:31:02', '2025-06-12 11:31:02'),
('sub-Kri-003-0005', 'Kri-003', 'Sangat Tidak Layak', '5', '2025-06-12 11:31:12', '2025-06-12 11:31:12'),
('sub-Kri-004-0001', 'Kri-004', 'Penghasilan > Rp 3.000.000', '1', '2025-06-12 11:32:09', '2025-06-12 11:32:09'),
('sub-Kri-004-0002', 'Kri-004', 'Penghasilan Rp 2.000.000 - Rp 3.000.000', '2', '2025-06-12 11:32:21', '2025-06-12 11:32:21'),
('sub-Kri-004-0003', 'Kri-004', 'Penghasilan Rp 1.000.000 - Rp 2.000.000', '3', '2025-06-12 11:32:29', '2025-06-12 11:32:29'),
('sub-Kri-004-0004', 'Kri-004', 'Penghasilan Rp 500.000 - Rp 1.000.000', '4', '2025-06-12 11:32:36', '2025-06-12 11:32:36'),
('sub-Kri-004-0005', 'Kri-004', 'Penghasilan < Rp 500.000', '5', '2025-06-12 11:32:46', '2025-06-12 11:32:46'),
('sub-Kri-005-0001', 'Kri-005', '< 31 Tahun', '1', '2025-06-12 11:33:48', '2025-06-12 11:33:48'),
('sub-Kri-005-0002', 'Kri-005', '30-40 Tahun', '2', '2025-06-12 11:34:07', '2025-06-12 11:34:07'),
('sub-Kri-005-0003', 'Kri-005', '41-50 Tahun', '3', '2025-06-12 11:34:21', '2025-06-12 11:34:21'),
('sub-Kri-005-0004', 'Kri-005', '50-60 Tahun', '4', '2025-06-12 11:34:32', '2025-06-12 11:34:32'),
('sub-Kri-005-0005', 'Kri-005', '> 60 Tahun', '5', '2025-06-12 11:34:44', '2025-06-12 11:34:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_korong` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ttd` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `id_korong`, `ttd`, `telepon`, `alamat`, `theme`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
('1', 'Sekretaris Nagari', 'sekre@contoh.com', '$2y$12$0tSzUmf1m/d8S9hAiuDnIeWwnxeVruhyN2GZ89fplFogpAvDuOyK6', 'Sekretaris Nagari', NULL, 'content.png', '085214980760', 'Padang', 'light', '2', NULL, NULL, '2025-08-03 06:27:20'),
('2', 'Wali Nagari', 'walinagari@contoh.com', '$2y$12$uXlOUtPp.AV7UyHRfZ1LTOYiqtCCD2Qa.7jAIo2zyUMo/7cEqiZ7a', 'Wali Nagari', NULL, 'xYIJZt0pe9eost4fCoVpTYtuFFhaq8gJQTRQcZxB.png', '085214980761', 'Padang', 'light', '2', NULL, NULL, '2025-08-14 05:37:23'),
('usr-250705-0002', 'Wali Korong Palapa Saiyo I', 'palapa1@contoh.com', '$2y$12$HvLWERlXB67uavof4eUiIOatfKC1mY9AASEJu.TBCP386qEfUWRYK', 'Wali Korong', '1', 'pSkS3w3bwCJKtmTzOLRUV2wcFcdo4oiNj4MYrjHz.png', '123456789', 'Palapa Saiyo 1', 'light', '2', NULL, '2025-07-05 13:54:59', '2025-08-03 06:27:49'),
('usr-250705-0004', 'Wali Korong', 'kabun@contoh.com', '$2y$12$P.eO5xIndxOhk6KOdqTaguOKoagG4edxSEFFIOKPh5va8yRjIYTfS', 'Wali Korong', '3', 'CTz7e30H6Gf0H1hUGFAEgw4GgRY67PfkJwH88OTK.png', '123456789', 'Kabun', 'light', '2', NULL, '2025-07-05 09:58:10', '2025-08-10 11:10:02'),
('usr-250706-0001', 'Kasi Kesejahteraan', 'kesra@contoh.com', '$2y$12$tuAddT1XZVmpkrWVCkm60.2LN6v9NGejM/N882H9959em80pt3hJe', 'Kasi Kesejahteraan', NULL, 'bTG9Geh5BghZr5s8KrWG8RbM1JllA9PrCzax88yB.png', '0987654', 'Sungai Buluah Selatan', 'light', '2', NULL, '2025-07-06 10:33:53', '2025-08-16 16:56:20'),
('usr-250731-0001', 'Wali Korong Palapa Saiyo II', 'palapa2@contoh.com', '$2y$12$Q71m.099UWiYnS6w02o4eu9BiTqvyGtWVE7tbusV9F5HUM.hyIq2W', 'Wali Korong', '2', 'GvDUvXpJoWOjxQcq4lvozSdRXDXrzuNAK5k9cwei.png', '123456789', 'Palapa Saiyo 2', 'light', '2', NULL, '2025-07-31 15:43:57', '2025-08-03 08:47:45'),
('usr-250731-0002', 'Wali Korong Gunuang Kanter', 'kanter@contoh.com', '$2y$12$Ku9x2m3eCms/KRWuTCFFROzkz3DaoYhP83DawBRda19tDdo7EB8PS', 'Wali Korong', '4', 'vsUfI4bFzEmq5c3eTHApkYSZp3pGQ1AWKKCaDPch.png', '123456789', 'Gunuang Kanter', 'light', '2', NULL, '2025-07-31 16:03:39', '2025-08-03 06:28:40'),
('usr-250731-0003', 'Wali Korong Kayu Kapua', 'kapua@contoh.com', '$2y$12$QpX3/C/vKerSlvzGv6MaceZrnMGSLskNdBkStg2SF1cLnYyXChOee', 'Wali Korong', '5', 'CCYimmbNaKOpiIxbPXofjPpWKX0LNkbU5XLAIm4G.png', '123456789', 'Kayu Kapua', 'light', '2', NULL, '2025-07-31 16:06:09', '2025-07-31 16:13:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `warga`
--

CREATE TABLE `warga` (
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kk` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_korong` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jekel` enum('laki-laki','perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `tmp_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('perwakilan','bukan perwakilan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `warga`
--

INSERT INTO `warga` (`nik`, `no_kk`, `nama`, `alamat`, `id_korong`, `foto`, `jekel`, `tgl_lahir`, `tmp_lahir`, `telepon`, `status`, `created_at`, `updated_at`) VALUES
('123456789001', '987654321001', 'Warga 1', 'Alamat 1', '1', NULL, 'laki-laki', '1995-06-12', 'Kota 1', '081234567001', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789002', '987654321002', 'Warga 2', 'Alamat 2', '1', NULL, 'perempuan', '1973-06-12', 'Kota 2', '081234567002', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789003', '987654321003', 'Warga 3', 'Alamat 3', '1', NULL, 'laki-laki', '1980-06-12', 'Kota 3', '081234567003', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789004', '987654321004', 'Warga 4', 'Alamat 4', '1', NULL, 'perempuan', '1993-06-12', 'Kota 4', '081234567004', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789005', '987654321005', 'Warga 5', 'Alamat 5', '1', NULL, 'laki-laki', '1995-06-12', 'Kota 5', '081234567005', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789006', '987654321006', 'Warga 6', 'Alamat 6', '1', NULL, 'perempuan', '1991-06-12', 'Kota 6', '081234567006', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789007', '987654321007', 'Warga 7', 'Alamat 7', '1', NULL, 'laki-laki', '1976-06-12', 'Kota 7', '081234567007', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789008', '987654321008', 'Warga 8', 'Alamat 8', '1', NULL, 'perempuan', '1968-06-12', 'Kota 8', '081234567008', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789009', '987654321009', 'Warga 9', 'Alamat 9', '1', NULL, 'laki-laki', '1996-06-12', 'Kota 9', '081234567009', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789010', '987654321010', 'Warga 10', 'Alamat 10', '1', NULL, 'perempuan', '1992-06-12', 'Kota 10', '081234567010', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789011', '987654321011', 'Warga 11', 'Alamat 11', '1', NULL, 'laki-laki', '2002-06-12', 'Kota 11', '081234567011', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789012', '987654321012', 'Warga 12', 'Alamat 12', '1', NULL, 'perempuan', '1973-06-12', 'Kota 12', '081234567012', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789013', '987654321013', 'Warga 13', 'Alamat 13', '1', NULL, 'laki-laki', '1972-06-12', 'Kota 13', '081234567013', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789014', '987654321014', 'Warga 14', 'Alamat 14', '1', NULL, 'perempuan', '1989-06-12', 'Kota 14', '081234567014', 'perwakilan', '2025-06-12 11:17:16', '0000-00-00 00:00:00'),
('123456789015', '987654321015', 'Warga 15', 'Alamat 15', '1', NULL, 'laki-laki', '2000-06-12', 'Kota 15', '081234567015', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789016', '987654321016', 'Warga 16', 'Alamat 16', '4', NULL, 'perempuan', '1995-06-12', 'Kota 16', '081234567016', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789017', '987654321017', 'Warga 17', 'Alamat 17', '3', NULL, 'laki-laki', '1979-06-12', 'Kota 17', '081234567017', 'perwakilan', '2025-06-12 11:17:16', '2025-08-10 06:28:50'),
('123456789018', '987654321018', 'Warga 18', 'Alamat 18', '3', NULL, 'perempuan', '1976-06-12', 'Kota 18', '081234567018', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789019', '987654321019', 'Warga 19', 'Alamat 19', '2', NULL, 'laki-laki', '1974-06-12', 'Kota 19', '081234567019', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789020', '987654321020', 'Warga 20', 'Alamat 20', '1', NULL, 'perempuan', '1988-06-12', 'Kota 20', '081234567020', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789021', '987654321021', 'Warga 21', 'Alamat 21', '2', NULL, 'laki-laki', '1968-06-12', 'Kota 21', '081234567021', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789022', '987654321022', 'Warga 22', 'Alamat 22', '5', NULL, 'perempuan', '1995-06-12', 'Kota 22', '081234567022', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789023', '987654321023', 'Warga 23', 'Alamat 23', '5', NULL, 'laki-laki', '1968-06-12', 'Kota 23', '081234567023', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789024', '987654321024', 'Warga 24', 'Alamat 24', '4', NULL, 'perempuan', '1973-06-12', 'Kota 24', '081234567024', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789025', '987654321025', 'Warga 25', 'Alamat 25', '5', NULL, 'laki-laki', '2007-06-12', 'Kota 25', '081234567025', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789026', '987654321026', 'Warga 26', 'Alamat 26', '5', NULL, 'perempuan', '2007-06-12', 'Kota 26', '081234567026', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789027', '987654321027', 'Warga 27', 'Alamat 27', '3', NULL, 'laki-laki', '1973-06-12', 'Kota 27', '081234567027', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789028', '987654321028', 'Warga 28', 'Alamat 28', '3', NULL, 'perempuan', '1972-06-12', 'Kota 28', '081234567028', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789029', '987654321029', 'Warga 29', 'Alamat 29', '4', NULL, 'laki-laki', '1983-06-12', 'Kota 29', '081234567029', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789030', '987654321030', 'Warga 30', 'Alamat 30', '5', NULL, 'perempuan', '1983-06-12', 'Kota 30', '081234567030', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789031', '987654321031', 'Warga 31', 'Alamat 31', '2', NULL, 'laki-laki', '1983-06-12', 'Kota 31', '081234567031', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789032', '987654321032', 'Warga 32', 'Alamat 32', '1', NULL, 'perempuan', '1979-06-12', 'Kota 32', '081234567032', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789033', '987654321033', 'Warga 33', 'Alamat 33', '1', NULL, 'laki-laki', '1973-06-12', 'Kota 33', '081234567033', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789034', '987654321034', 'Warga 34', 'Alamat 34', '1', NULL, 'perempuan', '1978-06-12', 'Kota 34', '081234567034', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789035', '987654321035', 'Warga 35', 'Alamat 35', '5', NULL, 'laki-laki', '2002-06-12', 'Kota 35', '081234567035', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789036', '987654321036', 'Warga 36', 'Alamat 36', '1', NULL, 'perempuan', '1969-06-12', 'Kota 36', '081234567036', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789037', '987654321037', 'Warga 37', 'Alamat 37', '2', NULL, 'laki-laki', '1979-06-12', 'Kota 37', '081234567037', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789038', '987654321038', 'Warga 38', 'Alamat 38', '4', NULL, 'perempuan', '1977-06-12', 'Kota 38', '081234567038', 'perwakilan', '2025-06-12 11:17:16', '2025-08-17 01:11:36'),
('123456789039', '987654321039', 'Warga 39', 'Alamat 39', '5', NULL, 'laki-laki', '1984-06-12', 'Kota 39', '081234567039', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789040', '987654321040', 'Warga 40', 'Alamat 40', '5', NULL, 'perempuan', '1995-06-12', 'Kota 40', '081234567040', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789041', '987654321041', 'Warga 41', 'Alamat 41', '5', NULL, 'laki-laki', '2006-06-12', 'Kota 41', '081234567041', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789042', '987654321042', 'Warga 42', 'Alamat 42', '5', NULL, 'perempuan', '2002-06-12', 'Kota 42', '081234567042', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789043', '987654321043', 'Warga 43', 'Alamat 43', '5', NULL, 'laki-laki', '1981-06-12', 'Kota 43', '081234567043', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789044', '987654321044', 'Warga 44', 'Alamat 44', '4', NULL, 'perempuan', '1980-06-12', 'Kota 44', '081234567044', 'perwakilan', '2025-06-12 11:17:16', '2025-08-17 01:15:11'),
('123456789045', '987654321045', 'Warga 45', 'Alamat 45', '5', NULL, 'laki-laki', '2002-06-12', 'Kota 45', '081234567045', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789046', '987654321046', 'Warga 46', 'Alamat 46', '3', NULL, 'perempuan', '2006-06-12', 'Kota 46', '081234567046', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789047', '987654321047', 'Warga 47', 'Alamat 47', '5', NULL, 'laki-laki', '1983-06-12', 'Kota 47', '081234567047', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789048', '987654321048', 'Warga 48', 'Alamat 48', '2', NULL, 'perempuan', '2005-06-12', 'Kota 48', '081234567048', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789049', '987654321049', 'Warga 49', 'Alamat 49', '2', NULL, 'laki-laki', '1982-06-12', 'Kota 49', '081234567049', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789050', '987654321050', 'Warga 50', 'Alamat 50', '4', NULL, 'perempuan', '1989-06-12', 'Kota 50', '081234567050', 'perwakilan', '2025-06-12 11:17:16', '2025-06-12 11:17:16'),
('123456789121', '1234567542', 'Eh', 'padang', '3', NULL, 'laki-laki', '2001-10-09', 'Padang', '085214980760', 'perwakilan', '2025-08-10 02:55:18', '2025-08-10 02:55:18'),
('78345876', '987654321017', 'ada', '-', '3', NULL, 'laki-laki', '2000-02-12', 'Padang', '0987654', 'bukan perwakilan', '2025-08-10 03:37:17', '2025-08-10 06:28:50');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `arsip_penetap_bantuan`
--
ALTER TABLE `arsip_penetap_bantuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `arsip_penetap_bantuan_id_periode_foreign` (`id_periode`),
  ADD KEY `arsip_penetap_bantuan_id_korong_foreign` (`id_korong`),
  ADD KEY `arsip_penetap_bantuan_id_wali_nagari_foreign` (`id_wali_nagari`),
  ADD KEY `arsip_penetap_bantuan_id_wali_korong_foreign` (`id_wali_korong`);

--
-- Indeks untuk tabel `bantuan`
--
ALTER TABLE `bantuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `hasil_maut`
--
ALTER TABLE `hasil_maut`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_wp_id_kandidat_foreign` (`id_kandidat`);

--
-- Indeks untuk tabel `hasil_saw`
--
ALTER TABLE `hasil_saw`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_saw_id_kandidat_foreign` (`id_kandidat`);

--
-- Indeks untuk tabel `hasil_topsis`
--
ALTER TABLE `hasil_topsis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_topsis_id_kandidat_foreign` (`id_kandidat`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kandidat_penerima`
--
ALTER TABLE `kandidat_penerima`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kandidat_penerima_nik_foreign` (`nik`),
  ADD KEY `kandidat_penerima_id_periode_foreign` (`id_periode`);

--
-- Indeks untuk tabel `korong`
--
ALTER TABLE `korong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `korong_nama_korong_unique` (`nama_korong`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kuota_korong`
--
ALTER TABLE `kuota_korong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kuota_korong_id_periode_id_korong_unique` (`id_periode`,`id_korong`),
  ADD KEY `kuota_korong_id_korong_foreign` (`id_korong`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penerima_bantuan`
--
ALTER TABLE `penerima_bantuan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penerima_bantuan_id_kandidat_unique` (`id_kandidat`);

--
-- Indeks untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penilaian_id_kandidat_id_periode_kriteria_unique` (`id_kandidat`,`id_periode_kriteria`),
  ADD KEY `penilaian_id_periode_kriteria_foreign` (`id_periode_kriteria`),
  ADD KEY `penilaian_id_subkriteria_foreign` (`id_subkriteria`);

--
-- Indeks untuk tabel `periode`
--
ALTER TABLE `periode`
  ADD PRIMARY KEY (`id`),
  ADD KEY `periode_id_bantuan_foreign` (`id_bantuan`);

--
-- Indeks untuk tabel `periode_kriteria`
--
ALTER TABLE `periode_kriteria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `periode_kriteria_id_periode_foreign` (`id_periode`),
  ADD KEY `periode_kriteria_id_kriteria_foreign` (`id_kriteria`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_kriteria_id_kriteria_foreign` (`id_kriteria`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_id_korong_foreign` (`id_korong`);

--
-- Indeks untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `warga_id_korong_foreign` (`id_korong`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `arsip_penetap_bantuan`
--
ALTER TABLE `arsip_penetap_bantuan`
  ADD CONSTRAINT `arsip_penetap_bantuan_id_korong_foreign` FOREIGN KEY (`id_korong`) REFERENCES `korong` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `arsip_penetap_bantuan_id_periode_foreign` FOREIGN KEY (`id_periode`) REFERENCES `periode` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `arsip_penetap_bantuan_id_wali_korong_foreign` FOREIGN KEY (`id_wali_korong`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `arsip_penetap_bantuan_id_wali_nagari_foreign` FOREIGN KEY (`id_wali_nagari`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `hasil_maut`
--
ALTER TABLE `hasil_maut`
  ADD CONSTRAINT `hasil_wp_id_kandidat_foreign` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat_penerima` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_saw`
--
ALTER TABLE `hasil_saw`
  ADD CONSTRAINT `hasil_saw_id_kandidat_foreign` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat_penerima` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_topsis`
--
ALTER TABLE `hasil_topsis`
  ADD CONSTRAINT `hasil_topsis_id_kandidat_foreign` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat_penerima` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kandidat_penerima`
--
ALTER TABLE `kandidat_penerima`
  ADD CONSTRAINT `kandidat_penerima_id_periode_foreign` FOREIGN KEY (`id_periode`) REFERENCES `periode` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kandidat_penerima_nik_foreign` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `kuota_korong`
--
ALTER TABLE `kuota_korong`
  ADD CONSTRAINT `kuota_korong_id_korong_foreign` FOREIGN KEY (`id_korong`) REFERENCES `korong` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kuota_korong_id_periode_foreign` FOREIGN KEY (`id_periode`) REFERENCES `periode` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penerima_bantuan`
--
ALTER TABLE `penerima_bantuan`
  ADD CONSTRAINT `penerima_bantuan_id_kandidat_foreign` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat_penerima` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  ADD CONSTRAINT `penilaian_id_kandidat_foreign` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat_penerima` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `penilaian_id_periode_kriteria_foreign` FOREIGN KEY (`id_periode_kriteria`) REFERENCES `periode_kriteria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `penilaian_id_subkriteria_foreign` FOREIGN KEY (`id_subkriteria`) REFERENCES `sub_kriteria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `periode`
--
ALTER TABLE `periode`
  ADD CONSTRAINT `periode_id_bantuan_foreign` FOREIGN KEY (`id_bantuan`) REFERENCES `bantuan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `periode_kriteria`
--
ALTER TABLE `periode_kriteria`
  ADD CONSTRAINT `periode_kriteria_id_kriteria_foreign` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `periode_kriteria_id_periode_foreign` FOREIGN KEY (`id_periode`) REFERENCES `periode` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD CONSTRAINT `sub_kriteria_id_kriteria_foreign` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_id_korong_foreign` FOREIGN KEY (`id_korong`) REFERENCES `korong` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `warga`
--
ALTER TABLE `warga`
  ADD CONSTRAINT `warga_id_korong_foreign` FOREIGN KEY (`id_korong`) REFERENCES `korong` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
