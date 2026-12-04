-- ============================================================================
-- InvenATK - Sistem Informasi Persediaan Barang & ATK Berbasis Web (RBAC)
-- Database Schema & Initial Seed Data (MySQL / MariaDB)
-- ============================================================================
-- Petunjuk Import (phpMyAdmin / Hosting):
-- 1. Buat database baru terlebih dahulu (contoh nama: inven_atk).
-- 2. Pilih database tersebut, lalu jalankan / import file database.sql ini.
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel lama jika melakukan re-import (urutan terbalik dari ketergantungan FK)
DROP TABLE IF EXISTS `stock_transactions`;
DROP TABLE IF EXISTS `items`;
DROP TABLE IF EXISTS `suppliers`;
DROP TABLE IF EXISTS `units`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `role_permissions`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `roles`;

-- ----------------------------------------------------------------------------
-- 1. Tabel roles: Menyimpan daftar peran (role) pengguna
-- ----------------------------------------------------------------------------
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(60) NOT NULL,
  `slug` VARCHAR(60) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel permissions: Menyimpan daftar izin akses granular per modul
-- ----------------------------------------------------------------------------
CREATE TABLE `permissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `module` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_slug` (`slug`),
  KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel role_permissions: Matriks penghubung Role <-> Permission (RBAC)
-- ----------------------------------------------------------------------------
CREATE TABLE `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `permission_id`),
  KEY `idx_rp_permission` (`permission_id`),
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel users: Menyimpan akun pengguna sistem
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel categories: Menyimpan kategori barang ATK
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel units: Menyimpan satuan barang (Rim, Pcs, Box, Pack, Unit)
-- ----------------------------------------------------------------------------
CREATE TABLE `units` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `symbol` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_units_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel suppliers: Menyimpan data pemasok barang
-- ----------------------------------------------------------------------------
CREATE TABLE `suppliers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `contact_person` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel items: Master data barang persediaan ATK
-- ----------------------------------------------------------------------------
CREATE TABLE `items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(30) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `unit_id` INT UNSIGNED NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `min_stock` INT NOT NULL DEFAULT 5,
  `location` VARCHAR(80) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_items_code` (`code`),
  KEY `idx_items_category` (`category_id`),
  KEY `idx_items_unit` (`unit_id`),
  CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_items_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel stock_transactions: Riwayat transaksi barang masuk & keluar
-- ----------------------------------------------------------------------------
CREATE TABLE `stock_transactions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_code` VARCHAR(40) NOT NULL,
  `item_id` INT UNSIGNED NOT NULL,
  `supplier_id` INT UNSIGNED DEFAULT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `approved_by` INT UNSIGNED DEFAULT NULL,
  `type` ENUM('in', 'out') NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `note` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  `transaction_date` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_transactions_code` (`transaction_code`),
  KEY `idx_tx_item` (`item_id`),
  KEY `idx_tx_supplier` (`supplier_id`),
  KEY `idx_tx_user` (`user_id`),
  KEY `idx_tx_approver` (`approved_by`),
  KEY `idx_tx_date` (`transaction_date`),
  CONSTRAINT `fk_tx_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_tx_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_tx_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_tx_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEED DATA AWAL
-- ============================================================================

-- 1. Roles (Minimal 3 Role)
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Admin', 'admin', 'Administrator sistem dengan akses penuh termasuk pengelolaan user dan matriks RBAC.'),
(2, 'Staff Gudang', 'staff-gudang', 'Petugas gudang yang mengelola master barang, supplier, dan mencatat transaksi masuk/keluar.'),
(3, 'Manager', 'manager', 'Kepala gudang yang menyetujui transaksi stok, memantau stok minimum, dan mencetak laporan.');

-- 2. Permissions (Hak Akses per Modul)
INSERT INTO `permissions` (`id`, `module`, `name`, `slug`, `description`) VALUES
(1, 'Dashboard', 'Lihat Dashboard', 'dashboard.view', 'Melihat ringkasan statistik dan peringatan stok minimum'),
(2, 'Barang', 'Lihat Data Barang', 'items.view', 'Melihat daftar barang persediaan'),
(3, 'Barang', 'Tambah Data Barang', 'items.create', 'Menambahkan data barang baru'),
(4, 'Barang', 'Ubah Data Barang', 'items.edit', 'Mengubah informasi barang'),
(5, 'Barang', 'Hapus Data Barang', 'items.delete', 'Menghapus data barang'),
(6, 'Kategori & Satuan', 'Lihat Kategori & Satuan', 'categories.view', 'Melihat daftar kategori dan satuan barang'),
(7, 'Kategori & Satuan', 'Tambah Kategori & Satuan', 'categories.create', 'Menambah kategori atau satuan baru'),
(8, 'Kategori & Satuan', 'Ubah Kategori & Satuan', 'categories.edit', 'Mengubah kategori atau satuan'),
(9, 'Kategori & Satuan', 'Hapus Kategori & Satuan', 'categories.delete', 'Menghapus kategori atau satuan'),
(10, 'Supplier', 'Lihat Supplier', 'suppliers.view', 'Melihat daftar pemasok barang'),
(11, 'Supplier', 'Tambah Supplier', 'suppliers.create', 'Menambahkan data pemasok baru'),
(12, 'Supplier', 'Ubah Supplier', 'suppliers.edit', 'Mengubah data pemasok'),
(13, 'Supplier', 'Hapus Supplier', 'suppliers.delete', 'Menghapus data pemasok'),
(14, 'Transaksi', 'Lihat Transaksi Stok', 'transactions.view', 'Melihat riwayat barang masuk dan keluar'),
(15, 'Transaksi', 'Buat Transaksi Stok', 'transactions.create', 'Mencatat transaksi barang masuk atau keluar'),
(16, 'Transaksi', 'Ubah Transaksi Pending', 'transactions.edit', 'Mengubah transaksi yang masih berstatus pending'),
(17, 'Transaksi', 'Hapus Transaksi', 'transactions.delete', 'Menghapus catatan transaksi'),
(18, 'Transaksi', 'Approve / Reject Transaksi', 'transactions.approve', 'Menyetujui atau menolak transaksi stok sehingga mempengaruhi stok'),
(19, 'Laporan', 'Lihat Laporan Persediaan', 'reports.view', 'Melihat halaman laporan stok dan transaksi'),
(20, 'Laporan', 'Cetak / Export Laporan', 'reports.export', 'Mencetak laporan atau mengunduh file CSV'),
(21, 'User', 'Lihat Pengguna', 'users.view', 'Melihat daftar akun pengguna'),
(22, 'User', 'Tambah Pengguna', 'users.create', 'Membuat akun pengguna baru'),
(23, 'User', 'Ubah Pengguna', 'users.edit', 'Mengubah profil, role, atau status aktif pengguna'),
(24, 'User', 'Hapus Pengguna', 'users.delete', 'Menghapus akun pengguna'),
(25, 'RBAC', 'Lihat Role & RBAC', 'rbac.view', 'Melihat daftar role dan matriks hak akses'),
(26, 'RBAC', 'Kelola Role & Matriks RBAC', 'rbac.manage', 'Membuat/ubah/hapus role dan mengatur hak akses per role');

-- 3. Role Permissions (Pemetaan Awal Matriks RBAC)
-- Admin: Semua permission (1..26)
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),
(1,14),(1,15),(1,16),(1,17),(1,18),(1,19),(1,20),(1,21),(1,22),(1,23),(1,24),(1,25),(1,26);

-- Staff Gudang: Dashboard, Full Master Data (kecuali hapus barang), Transaksi (Create/Edit), Laporan View
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2,1),
(2,2),(2,3),(2,4),
(2,6),(2,7),(2,8),(2,9),
(2,10),(2,11),(2,12),(2,13),
(2,14),(2,15),(2,16),
(2,19);

-- Manager: Dashboard, View Master Data, View + Approve/Reject Transaksi, Full Laporan
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(3,1),
(3,2),(3,6),(3,10),
(3,14),(3,18),
(3,19),(3,20);

-- 4. Users / Akun Demo (Password di-hash menggunakan password_hash PHP BCRYPT)
-- admin   / admin123
-- staff   / staff123
-- manager / manager123
INSERT INTO `users` (`id`, `role_id`, `full_name`, `username`, `email`, `password_hash`, `is_active`) VALUES
(1, 1, 'Budi Santoso', 'admin', 'admin@invenatk.local', '$2y$10$5ypT8TcVXZfA9i1VsgtnkO7KKfOBE/pIjUr.O65V0eoh7LfE0cWq2', 1),
(2, 2, 'Siti Rahmawati', 'staff', 'staff@invenatk.local', '$2y$10$Wpxb/ApKyYpG/pZmJaezxumhHPZnEgzQcirHO8b14KFJjGdHfVI1O', 1),
(3, 3, 'Hendra Wijaya', 'manager', 'manager@invenatk.local', '$2y$10$M/mZ/N/wGPDb7XcfjQZZ5uO1unXme7Vmfjutih8eAvtixJiz71t6m', 1);

-- 5. Categories
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Kertas & Media Cetak', 'Berbagai jenis kertas HVS, amplop, dan stiker cetak'),
(2, 'Alat Tulis', 'Pulpen, pensil, spidol, penghapus, dan penggaris'),
(3, 'Tinta & Toner', 'Tinta botol printer, cartridge, dan toner laser'),
(4, 'Perlengkapan Arsip', 'Map folder, ordner, binder clip, dan staples'),
(5, 'Perangkat Pendukung IT', 'Flashdisk, baterai AA/AAA, dan kabel pendukung');

-- 6. Units
INSERT INTO `units` (`id`, `name`, `symbol`) VALUES
(1, 'Rim', 'rim'),
(2, 'Pieces', 'pcs'),
(3, 'Box', 'box'),
(4, 'Pack', 'pack'),
(5, 'Unit', 'unit');

-- 7. Suppliers
INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `phone`, `email`, `address`) VALUES
(1, 'PT Mitra Kertas Nusantara', 'Andi Pratama', '021-5551234', 'sales@mitrakertas.co.id', 'Jl. Industri Raya No. 45, Jakarta Pusat'),
(2, 'CV Sumber Alat Tulis', 'Dewi Lestari', '021-7789012', 'order@sumberatk.com', 'Jl. Fatmawati No. 18, Jakarta Selatan'),
(3, 'PT Solusi Printer Mandiri', 'Rizky Hidayat', '022-4203344', 'cs@solusiprinter.id', 'Jl. Asia Afrika No. 92, Bandung'),
(4, 'PT Graha Arsip Sejahtera', 'Nadia Putri', '021-8894510', 'halo@grahaarsip.co.id', 'Jl. Kalimalang Raya No. 12, Bekasi'),
(5, 'CV Sentosa Tech Supply', 'Fajar Nugroho', '024-7602198', 'sales@sentosatech.id', 'Jl. Pandanaran No. 77, Semarang');

-- 8. Items (Beberapa item sengaja diset <= min_stock untuk simulasi alert stok menipis)
INSERT INTO `items` (`id`, `code`, `name`, `category_id`, `unit_id`, `stock`, `min_stock`, `location`, `description`) VALUES
(1, 'ATK-001', 'Kertas HVS A4 80gsm PaperOne', 1, 1, 35, 10, 'Rak A-01', 'Kertas HVS ukuran A4 80 gram isi 500 lembar per rim'),
(2, 'ATK-002', 'Kertas HVS F4 70gsm Sinar Dunia', 1, 1, 8, 10, 'Rak A-02', 'Kertas ukuran folio untuk dokumen administrasi'),
(3, 'ATK-003', 'Pulpen Gel Hitam Kenko 0.5mm', 2, 3, 24, 8, 'Rak B-01', '1 box berisi 12 batang pulpen gel tinta hitam'),
(4, 'ATK-004', 'Spidol Whiteboard Snowman Hitam', 2, 3, 12, 5, 'Rak B-02', 'Spidol papan tulis mudah dihapus, 1 box isi 12 pcs'),
(5, 'ATK-005', 'Tinta Epson 003 Black Original', 3, 2, 4, 6, 'Rak C-01', 'Tinta botol hitam original untuk printer EcoTank'),
(6, 'ATK-006', 'Ordner Bantex Folio 7cm Biru', 4, 2, 30, 10, 'Rak D-01', 'Ordner penyimpan arsip ukuran folio punggung 7 cm'),
(7, 'ATK-007', 'Binder Clip No. 200 Joyko', 4, 3, 18, 6, 'Rak D-02', 'Penjepit kertas ukuran sedang 41mm, 1 box isi 12 pcs'),
(8, 'ATK-008', 'Baterai Alkaline AA Energizer', 5, 4, 15, 5, 'Rak E-01', 'Baterai AA isi 4 pcs per pack untuk mouse/remote'),
(9, 'ATK-009', 'Amplop Putih Jaya 90gsm 100s', 1, 3, 20, 6, 'Rak A-03', 'Amplop dinas berlem perekat isi 100 lembar per box'),
(10, 'ATK-010', 'Tinta Epson 003 Cyan Original', 3, 2, 3, 5, 'Rak C-02', 'Tinta botol warna biru (cyan) original untuk printer EcoTank'),
(11, 'ATK-011', 'Stapler HD-50 Max Japan', 4, 2, 14, 4, 'Rak D-03', 'Stapler ukuran sedang untuk isi staples No. 3'),
(12, 'ATK-012', 'Flashdisk SanDisk 32GB USB 3.0', 5, 5, 9, 4, 'Rak E-02', 'Media penyimpanan eksternal untuk arsip digital divisi');

-- 9. Stock Transactions (Contoh riwayat transaksi masuk/keluar & status approval)
INSERT INTO `stock_transactions` (`id`, `transaction_code`, `item_id`, `supplier_id`, `user_id`, `approved_by`, `type`, `quantity`, `note`, `status`, `transaction_date`) VALUES
(1, 'TRX-IN-20261120-001', 1, 1, 2, 3, 'in', 20, 'Pengadaan rutin kertas HVS A4 bulan November', 'approved', '2026-11-20'),
(2, 'TRX-IN-20261122-002', 3, 2, 2, 3, 'in', 15, 'Restock pulpen gel untuk ruang rapat & admin', 'approved', '2026-11-22'),
(3, 'TRX-OUT-20261124-003', 5, NULL, 2, 3, 'out', 4, 'Permintaan Divisi Keuangan & Sekretariat', 'approved', '2026-11-24'),
(4, 'TRX-OUT-20261127-004', 2, NULL, 2, NULL, 'out', 5, 'Permintaan Divisi Operasional (menunggu approval Manager)', 'pending', '2026-11-27'),
(5, 'TRX-OUT-20261126-005', 6, NULL, 2, 3, 'out', 10, 'Permintaan berlebih dibatalkan karena revisi divisi', 'rejected', '2026-11-26'),
(6, 'TRX-IN-20261201-001', 9, 1, 2, 3, 'in', 12, 'Pengadaan amplop dinas awal bulan Desember', 'approved', '2026-12-01'),
(7, 'TRX-IN-20261202-002', 11, 4, 2, 3, 'in', 8, 'Penambahan stok stapler arsip dari PT Graha Arsip', 'approved', '2026-12-02'),
(8, 'TRX-OUT-20261203-003', 4, NULL, 2, 3, 'out', 3, 'Kebutuhan spidol whiteboard ruang kelas & rapat', 'approved', '2026-12-03'),
(9, 'TRX-OUT-20261203-004', 12, NULL, 2, 3, 'out', 2, 'Distribusi flashdisk untuk tim IT & administrasi', 'approved', '2026-12-03'),
(10, 'TRX-IN-20261204-005', 10, 3, 2, NULL, 'in', 10, 'Pengajuan restock tinta Cyan (menunggu approval Manager)', 'pending', '2026-12-04');
