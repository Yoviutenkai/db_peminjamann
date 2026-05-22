-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `sewa_alat_camping`;
USE `sewa_alat_camping`;

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table: alat
-- --------------------------------------------------------

DROP TABLE IF EXISTS `alat`;
CREATE TABLE `alat` (
  `id_alat` int NOT NULL AUTO_INCREMENT,
  `nama_alat` varchar(100),
  `id_kategori` int,
  `stok` int,
  `harga_sewa` int,
  `foto` varchar(255),
  PRIMARY KEY (`id_alat`),
  KEY `id_kategori` (`id_kategori`)
) ENGINE=InnoDB;

INSERT INTO `alat` VALUES
(1, 'Bantal Tiup', 2, 5, 5000, 'https://static.jakmall.id/2023/08/images/products/168575/detail/pillow-kepala-bantal-angin-tiup-travel-camping-portable-wmo-bc55.jpg'),
(2, 'Tas Ray', 1, 0, 45000, 'https://images.tokopedia.net/img/cache/700/VqbcmM/2021/12/6/0bb82bb7-42d5-4b19-9c33-d056c939efc2.png'),
(3, 'Tas', 1, 1, 50000, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//100/MTA-42418908/arei_outdoorgear_tas_carrier_matterhorn_60_liter_arei_outdoorgear_full01_pavdzrjz.jpg'),
(6, 'Sleeping Bag', 2, 12, 15000, '');

-- --------------------------------------------------------
-- Table: kategori
-- --------------------------------------------------------

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100),
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB;

INSERT INTO `kategori` VALUES
(1, 'Tas'),
(2, 'Alat tidur');

-- --------------------------------------------------------
-- Table: pelanggan
-- --------------------------------------------------------

DROP TABLE IF EXISTS `pelanggan`;
CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100),
  `no_hp` varchar(20),
  `alamat` text,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB;

INSERT INTO `pelanggan` VALUES
(1, 'Naya', '081234', 'Jakarta'),
(5, 'Manda', '087878', 'Magelang');

-- --------------------------------------------------------
-- Table: user
-- --------------------------------------------------------

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100),
  `username` varchar(50) UNIQUE,
  `password` varchar(100),
  `role` enum('admin','petugas'),
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB;

INSERT INTO `user` VALUES
(1, NULL, 'Galas', 'galas', 'admin'),
(3, NULL, 'Iklima', 'iklima', 'petugas');

-- --------------------------------------------------------
-- Table: peminjaman
-- --------------------------------------------------------

DROP TABLE IF EXISTS `peminjaman`;
CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int,
  `id_user` int,
  `tanggal_pinjam` date,
  `tanggal_kembali` date,
  `status` enum('menunggu','disetujui','dipinjam','selesai','menunggu pengecekan','proses denda'),
  `catatan_kondisi` text,
  `denda` int DEFAULT 0,
  `total_harga` int,
  PRIMARY KEY (`id_peminjaman`),
  KEY `id_pelanggan` (`id_pelanggan`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB;

INSERT INTO `peminjaman` VALUES
(1, 1, NULL, '2026-04-08', '2026-01-01', 'selesai', NULL, 0, 485000),
(4, 5, NULL, '2026-04-16', '2026-04-17', '', 'Rusak: Lapisan luar sobek', 0, 45000),
(5, 5, NULL, '2026-04-16', '2026-04-17', 'proses denda', 'Rusak: Lapisan luar sobek', 0, 5000);

-- --------------------------------------------------------
-- Table: detail_peminjaman
-- --------------------------------------------------------

DROP TABLE IF EXISTS `detail_peminjaman`;
CREATE TABLE `detail_peminjaman` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int,
  `id_alat` int,
  `jumlah` int,
  PRIMARY KEY (`id_detail`),
  KEY `id_peminjaman` (`id_peminjaman`),
  KEY `id_alat` (`id_alat`)
) ENGINE=InnoDB;

INSERT INTO `detail_peminjaman` VALUES
(3, 4, 2, 1),
(4, 5, 1, 1);

-- --------------------------------------------------------
-- Table: pengembalian
-- --------------------------------------------------------

DROP TABLE IF EXISTS `pengembalian`;
CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int,
  `tanggal_kembali_real` date,
  `denda` int,
  `keterangan` varchar(255),
  PRIMARY KEY (`id_pengembalian`),
  KEY `id_peminjaman` (`id_peminjaman`)
) ENGINE=InnoDB;

INSERT INTO `pengembalian` VALUES
(1, 1, '2026-04-08', 2000, 'Keterlambatan');

-- --------------------------------------------------------
-- Table: log_aktivitas
-- --------------------------------------------------------

DROP TABLE IF EXISTS `log_aktivitas`;
CREATE TABLE `log_aktivitas` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `aktivitas` varchar(255),
  `tanggal` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- RELATIONS (FOREIGN KEY)
-- --------------------------------------------------------

ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1`
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`);

ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1`
  FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id_pelanggan`),
  ADD CONSTRAINT `peminjaman_ibfk_2`
  FOREIGN KEY (`id_user`) REFERENCES `user`(`id_user`);

ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1`
  FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman`(`id_peminjaman`),
  ADD CONSTRAINT `detail_peminjaman_ibfk_2`
  FOREIGN KEY (`id_alat`) REFERENCES `alat`(`id_alat`);

ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1`
  FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman`(`id_peminjaman`);

COMMIT;
