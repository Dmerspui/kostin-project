DROP DATABASE IF EXISTS kostin_db;
CREATE DATABASE IF NOT EXISTS `kostin_db`;
USE `kostin_db`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `informasi` (
  `id` char(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi` text NOT NULL,
  `tipe` enum('Penting','Pemeliharaan','Pengingat','Umum') DEFAULT 'Umum',
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `informasi` (`id`, `judul`, `isi`, `tipe`, `waktu_mulai`, `waktu_selesai`) VALUES
('IN001', 'Perbaikan pompa air lantai 2', 'Air mati sementara 10.00 - 14.00 WIB. Pompa air lantai 2 sedang diperbaiki teknisi. Mohon simpan air secukupnya.', 'Penting', '2026-12-15 09:00:00', '2026-12-15 12:00:00'),
('IN002', 'Pemeliharaan listrik terjadwal', 'Listrik padam 13.00 - 15.00 WIB untuk pemeriksaan MCB. Simpan pekerjaan di laptop sebelum pukul 13.00.', 'Pemeliharaan', '2026-12-15 13:00:00', '2026-12-15 15:00:00'),
('IN003', 'Iuran kebersihan bulan Desember', 'Pembayaran paling lambat 20 Desember lewat aplikasi KOST IN di menu Tagihan.', 'Pengingat', '2026-12-16 08:00:00', '2026-12-20 23:59:59'),
('IN004', 'Selamat datang penghuni baru', 'Selamat bergabung di Kost Bahagia!', 'Umum', '2026-12-10 08:00:00', '2026-12-10 17:00:00'),
('IN005', 'Pembersihan toren air', 'Toren air dibersihkan pukul 10.00 - 12.00 WIB. Air kembali normal setelahnya.', 'Pemeliharaan', '2026-12-14 10:00:00', '2026-12-14 12:00:00');

CREATE TABLE `laundry` (
  `id` char(5) NOT NULL,
  `user_id` char(5) NOT NULL,
  `paket` enum('Cuci Lipat','Cuci Setrika','Bedcover') NOT NULL,
  `berat` int(11) NOT NULL,
  `jadwal_jemput` varchar(50) NOT NULL,
  `total_biaya` int(11) NOT NULL,
  `tanggal_pesan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `laundry` (`id`, `user_id`, `paket`, `berat`, `jadwal_jemput`, `total_biaya`, `tanggal_pesan`) VALUES
('LD001', 'US002', 'Cuci Setrika', 4, 'Hari ini, 16:00', 32000, '2026-11-12 10:00:00'),
('LD002', 'US002', 'Bedcover', 1, 'Besok pagi, 08:30', 25000, '2026-11-02 09:00:00');

CREATE TABLE `lost_found` (
  `id` char(5) NOT NULL,
  `user_id` char(5) NOT NULL,
  `jenis` enum('Ditemukan','Dicari') NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `detail_barang` text NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `kontak` varchar(20) NOT NULL,
  `tanggal_lapor` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `lost_found` (`id`, `user_id`, `jenis`, `nama_barang`, `detail_barang`, `lokasi`, `kontak`, `tanggal_lapor`) VALUES
('LF001', 'US002', 'Ditemukan', 'Dompet Cokelat', 'Ada kartu identitas atas nama Budi.', 'Dapur Lantai 1', '08123456789', '2026-12-14 12:00:00'),
('LF002', 'US003', 'Dicari', 'Kunci Kamar', 'Kunci kamar dengan gantungan warna biru.', 'Parkiran Motor', '08129876543', '2026-12-14 15:30:00'),
('LF003', 'US002', 'Ditemukan', 'Botol Minum', 'Botol minum warna hitam merk Tupperware.', 'Ruang Santai', '08123456789', '2026-12-15 07:30:00');

CREATE TABLE `perbaikan` (
  `id` char(5) NOT NULL,
  `user_id` char(5) NOT NULL,
  `masalah` varchar(100) NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `detail` text NOT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Ditolak') DEFAULT 'Menunggu',
  `tanggal_lapor` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `perbaikan` (`id`, `user_id`, `masalah`, `lokasi`, `detail`, `status`, `tanggal_lapor`) VALUES
('PB001', 'US002', 'Kran kamar mandi bocor', 'Kamar 102', 'Kran air di wastafel menetes deras meski sudah ditutup.', 'Menunggu', '2026-12-14 08:30:00'),
('PB002', 'US002', 'AC kurang dingin', 'Kamar 102', 'Sudah disetel 16 derajat tapi tetap kurang dingin.', 'Diproses', '2026-12-14 19:00:00');

CREATE TABLE `tagihan` (
  `id` char(5) NOT NULL,
  `user_id` char(5) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `status` enum('Belum Dibayar','Lunas') DEFAULT 'Belum Dibayar',
  `jatuh_tempo` date NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tagihan` (`id`, `user_id`, `jumlah`, `status`, `jatuh_tempo`, `tanggal_bayar`, `metode_bayar`) VALUES
('TG001', 'US002', 1300000, 'Belum Dibayar', '2026-12-30', NULL, NULL),
('TG002', 'US003', 1200000, 'Lunas', '2026-11-30', '2026-11-25 10:00:00', 'Virtual Account BCA'),
('TG003', 'US002', 1300000, 'Lunas', '2026-11-30', '2026-11-25 09:15:00', 'Virtual Account BCA');

CREATE TABLE `token_listrik` (
  `id` char(5) NOT NULL,
  `user_id` char(5) NOT NULL,
  `nominal` int(11) NOT NULL,
  `kwh_didapat` decimal(5,1) NOT NULL,
  `kode_token` varchar(30) NOT NULL,
  `tanggal_beli` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `token_listrik` (`id`, `user_id`, `nominal`, `kwh_didapat`, `kode_token`, `tanggal_beli`) VALUES
('TK001', 'US002', 50000, 34.2, '1920-4481-0029-7741-8392', '2026-11-24 14:20:00'),
('TK002', 'US002', 100000, 68.5, '4829-1039-8841-2910-5532', '2026-12-01 09:15:00');

CREATE TABLE `users` (
  `id` char(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nokamar` varchar(10) NOT NULL,
  `sisa_kwh` decimal(5,1) NOT NULL DEFAULT 25.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `password`, `nokamar`, `sisa_kwh`) VALUES
('US001', 'admin', 'admin123', 'Admin', 25.0),
('US002', 'thomas', '12345', '102', 25.0),
('US003', 'budi', '12345', '105', 40.0);

ALTER TABLE `informasi` ADD PRIMARY KEY (`id`);
ALTER TABLE `laundry` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `lost_found` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `perbaikan` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `tagihan` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `token_listrik` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `users` ADD PRIMARY KEY (`id`);

ALTER TABLE `laundry`
  ADD CONSTRAINT `laundry_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `lost_found`
  ADD CONSTRAINT `lost_found_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `perbaikan`
  ADD CONSTRAINT `perbaikan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `token_listrik`
  ADD CONSTRAINT `token_listrik_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

COMMIT;