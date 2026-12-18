-- ============================================================================
-- DATABASE SQL: Catatan Real Tambun (Biaya Buka Toko Tambun)
-- Berisi Struktur Tabel + Data Aktual Lokal (8 Kategori, 1 Modal, 65 Pengeluaran, 1 Pelunasan)
-- Engine: MySQL / MariaDB (utf8mb4_unicode_ci) | Framework: Laravel 12
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `catatan_real_tambun`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `catatan_real_tambun`;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `budget_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(64) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `budget` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `description` TEXT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `budget_categories_code_unique` (`code`),
  UNIQUE KEY `budget_categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `incomes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(64) NOT NULL,
  `tanggal` DATE NOT NULL,
  `sumber` VARCHAR(191) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `jumlah` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `metode` VARCHAR(100) NULL DEFAULT NULL,
  `ref` VARCHAR(120) NULL DEFAULT NULL,
  `ket` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `incomes_code_unique` (`code`),
  KEY `incomes_tanggal_index` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `expenses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(64) NOT NULL,
  `category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `tanggal` DATE NOT NULL,
  `kategori` VARCHAR(150) NOT NULL,
  `item` VARCHAR(191) NOT NULL,
  `qty` DECIMAL(12,2) NOT NULL DEFAULT 1.00,
  `satuan` VARCHAR(50) NOT NULL DEFAULT 'Unit',
  `harga` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `total` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `metode` VARCHAR(100) NULL DEFAULT NULL,
  `nota` VARCHAR(150) NULL DEFAULT NULL,
  `ket` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_code_unique` (`code`),
  KEY `expenses_tanggal_index` (`tanggal`),
  KEY `expenses_kategori_index` (`kategori`),
  KEY `expenses_category_id_foreign` (`category_id`),
  CONSTRAINT `expenses_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `budget_categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_plans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(64) NOT NULL,
  `category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `vendor` VARCHAR(191) NOT NULL,
  `item` VARCHAR(191) NOT NULL,
  `kategori` VARCHAR(150) NOT NULL,
  `total` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `sudah_bayar` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `jatuh_tempo` DATE NULL DEFAULT NULL,
  `syarat` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_plans_code_unique` (`code`),
  KEY `payment_plans_jatuh_tempo_index` (`jatuh_tempo`),
  KEY `payment_plans_kategori_index` (`kategori`),
  KEY `payment_plans_category_id_foreign` (`category_id`),
  CONSTRAINT `payment_plans_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `budget_categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

TRUNCATE TABLE `expenses`;
TRUNCATE TABLE `payment_plans`;
TRUNCATE TABLE `incomes`;
TRUNCATE TABLE `budget_categories`;

-- DATA KATEGORI BUDGET
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'cat_1', 'Sewa & Tempat', 75000000, '', 1, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'cat_2', 'Renovasi & Konstruksi', 59000000, '', 2, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'cat_3', 'Peralatan & Mesin Toko', 244800000, '', 3, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 'cat_4', 'Perizinan & Legalitas', 85500000, '', 4, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 'cat_5', 'Stok Barang Dagangan Awal', 15000000, '', 5, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 'cat_6', 'Pemasaran & Grand Opening', 18800000, '', 6, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 'cat_8', 'Biaya Tak Terduga (Cadangan)', 0, '', 7, NOW(), NOW());
INSERT INTO `budget_categories` (`id`, `code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 'cat_1795652712066', 'Pekerjaan Tambahan lain', 47500000, '', 8, NOW(), NOW());

-- DATA UANG MASUK (MODAL)
INSERT INTO `incomes` (`id`, `code`, `tanggal`, `sumber`, `kategori`, `jumlah`, `metode`, `ref`, `ket`, `created_at`, `updated_at`) VALUES (1, 'in_1795653418105', '2026-11-26', 'Total Uang Masuk dari Investor', 'Modal Awal', 545000000, 'Transfer Mandiri', '', 'Total di terima', NOW(), NOW());

-- DATA UANG KELUAR (REALISASI PENGELUARAN)
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (1, 'out_1797586973403', 8, '2026-11-16', 'Pekerjaan Tambahan lain', 'Beli Karpet untuk Sholat di ruang pak Gunawan', 1, 'Unit', 675000, 675000, 'Transfer BCA', 'Informa', 'Informa', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (2, 'out_1797586923644', 3, '2026-11-16', 'Peralatan & Mesin Toko', 'Beli Tempat tidur Lipet + bantal ( Untuk Pak Gunawan )', 1, 'Unit', 1700000, 1700000, 'Transfer BCA', '', 'Informa', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (3, 'out_1797058086156', 8, '2026-12-03', 'Pekerjaan Tambahan lain', 'Beli Rak bahan 2 unit ( Putih )', 1, 'Unit', 975000, 975000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (4, 'out_1797057952589', 8, '2026-12-02', 'Pekerjaan Tambahan lain', 'Pelunasan: Uang Makan dan Transport Karyawan selama Training ( sebelum Gaji Normal ) (Rengga)', 1, 'Paket', 4000000, 4000000, 'Transfer BCA', 'LUNAS-RENGG', 'Pembayaran angsuran/pelunasan tagihan vendor Rengga', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (5, 'out_1797057842076', 8, '2026-12-03', 'Pekerjaan Tambahan lain', 'Konsumsi tukang listrik', 1, 'Unit', 180000, 180000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (6, 'out_1797057812460', 8, '2026-12-01', 'Pekerjaan Tambahan lain', 'Bunga Rias Plastik 2 pcs', 1, 'Unit', 287500, 287500, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (7, 'out_1797057777124', 8, '2026-12-04', 'Pekerjaan Tambahan lain', 'Penutup Kabel LAN ( Kekurangan )', 1, 'Unit', 180000, 180000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (8, 'out_1797057738469', 2, '2026-12-05', 'Renovasi & Konstruksi', 'Beli Penyambung kabel CCTV 10 m', 1, 'Unit', 72500, 72500, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (9, 'out_1797057690860', 8, '2026-12-04', 'Pekerjaan Tambahan lain', 'sekrup aluminium dan konsumsi kerja', 1, 'Unit', 130000, 130000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (10, 'out_1797057601845', 2, '2026-11-29', 'Renovasi & Konstruksi', 'Pelunasan pekerjaan Partisi + Mejja kerja dan lain lain', 1, 'Unit', 32546000, 32546000, 'Transfer BCA', '', 'Mang Agus', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (11, 'out_1797057519332', 8, '2026-12-04', 'Pekerjaan Tambahan lain', 'Terminal Listrik Broco + Kabel', 1, 'Unit', 590000, 590000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (12, 'out_1797057467134', 8, '2026-12-03', 'Pekerjaan Tambahan lain', 'Penutup Kabel 15 Pcs', 1, 'Unit', 432500, 432500, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (13, 'out_1797057417725', 8, '2026-11-04', 'Pekerjaan Tambahan lain', 'Grounding 2 titik', 2, 'Unit', 2500000, 5000000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (14, 'out_1797057376212', 8, '2026-12-03', 'Pekerjaan Tambahan lain', 'Rapikan Box Meteran Listrik', 1, 'Unit', 3000000, 3000000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (15, 'out_1797057341587', 8, '2026-11-29', 'Pekerjaan Tambahan lain', 'Order Jarangan Bunga', 2, 'Unit', 650000, 1300000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (16, 'out_1797057307796', 8, '2026-12-04', 'Pekerjaan Tambahan lain', 'Beli Rak Display ', 2, 'Unit', 650000, 1300000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (17, 'out_1797057266869', 8, '2026-12-06', 'Pekerjaan Tambahan lain', 'Kursi Tamu storage biru', 2, 'Unit', 950000, 1900000, 'Transfer BCA', '', 'online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (18, 'out_1797057190100', 8, '2026-12-03', 'Pekerjaan Tambahan lain', 'Kursi direktur', 1, 'Unit', 1599000, 1599000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (19, 'out_1797057094579', 8, '2026-11-03', 'Pekerjaan Tambahan lain', 'Meja direktur Lantai 2', 1, 'Unit', 6899000, 6899000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (20, 'out_1797057029909', 6, '2026-11-25', 'Pemasaran & Grand Opening', 'List Plank Untuk Dasar Neon sign ( 2 x 8 m )', 1, 'Unit', 8750000, 8750000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (21, 'out_1797056969492', 5, '2026-11-30', 'Stok Barang Dagangan Awal', 'Barang dagangan ( Stok Awal )', 1, 'Unit', 16500000, 16500000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (22, 'out_1797056910525', 8, '2026-11-27', 'Pekerjaan Tambahan lain', 'Alat bersih bersih lantai, sapu dll ', 1, 'Unit', 525000, 525000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (23, 'out_1797056839924', 3, '2026-11-30', 'Peralatan & Mesin Toko', 'Upah kerja Setting LAN', 1, 'Unit', 1250000, 1250000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (24, 'out_1797056807564', 3, '2026-11-30', 'Peralatan & Mesin Toko', 'Kabel LAN+ HUB + Rj45', 1, 'Unit', 2120000, 2120000, 'Transfer BCA', '', 'Ashabil', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (25, 'out_1797056729556', 8, '2026-11-29', 'Pekerjaan Tambahan lain', 'Makan dan Minum Team', 1, 'Unit', 195000, 195000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (26, 'out_1797056695004', 2, '2026-11-29', 'Renovasi & Konstruksi', 'Pemindahan Mesin KM dari GWisata dan setting Ulang ( Transport & Upah )', 1, 'Unit', 850000, 850000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (27, 'out_1797056633635', 6, '2026-11-23', 'Pemasaran & Grand Opening', 'Penunasan Neon Sign', 1, 'Unit', 3400000, 3400000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (28, 'out_1797056594844', 3, '2026-11-27', 'Peralatan & Mesin Toko', 'Meja Komputer Produksi', 1, 'Unit', 210000, 210000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (29, 'out_1797056542035', 8, '2026-11-27', 'Pekerjaan Tambahan lain', 'Lakban Bening', 1, 'Unit', 15000, 15000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (30, 'out_1797056518051', 8, '2026-11-27', 'Pekerjaan Tambahan lain', 'Paralon Sabungan untuk buangan AC', 1, 'Unit', 110000, 110000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (31, 'out_1797056480132', 8, '2026-11-27', 'Pekerjaan Tambahan lain', 'KUnci Gembok 2 Pcs', 1, 'Unit', 90000, 90000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (32, 'out_1797056440932', 2, '2026-11-26', 'Renovasi & Konstruksi', 'Kersi Kantor 3 Unit', 3, 'Unit', 375000, 1125000, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (33, 'out_1797056352284', 2, '2026-11-27', 'Renovasi & Konstruksi', 'Meja deskprint untuk front desk', 2, 'Unit', 1450000, 2900000, 'Transfer BCA', '', 'Online PreOrder', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (34, 'out_1797056280508', 3, '2026-11-26', 'Peralatan & Mesin Toko', 'Kursi baso 4 Pc2', 4, 'Unit', 22000, 88000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (35, 'out_1797056239420', 3, '2026-11-25', 'Peralatan & Mesin Toko', 'Kursi bulat untuk Customer', 3, 'Unit', 155000, 465000, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (36, 'out_1797056191411', 6, '2026-11-25', 'Pemasaran & Grand Opening', 'Pakaian seragam 10 pcs', 1, 'Unit', 750000, 750000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (37, 'out_1797055102984', 2, '2026-11-23', 'Renovasi & Konstruksi', 'DP Ke 3 mang Agus', 1, 'Unit', 3000000, 3000000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (38, 'out_1797055063201', 2, '2026-11-25', 'Renovasi & Konstruksi', 'Isi Token ', 1, 'Unit', 205000, 205000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (39, 'out_1797055020025', 2, '2026-11-21', 'Renovasi & Konstruksi', 'DP ke 2 Mang Agus', 1, 'Unit', 5000000, 5000000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (40, 'out_1797054974401', 1, '2026-11-25', 'Sewa & Tempat', 'Kabel untuk arus AC', 1, 'Unit', 708000, 708000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (41, 'out_1797054924729', 2, '2026-11-25', 'Renovasi & Konstruksi', 'Colokan untuk AC', 1, 'Unit', 280000, 280000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (42, 'out_1797054887098', 1, '2026-11-25', 'Sewa & Tempat', 'Pembayaran AC 4 Unit ', 1, 'Unit', 28550000, 28550000, 'Transfer BCA', '', 'Pak Apriyandi', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (43, 'out_1797054806616', 2, '2026-11-23', 'Renovasi & Konstruksi', 'Buang Puing', 1, 'Unit', 300000, 300000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (44, 'out_1797054775617', 2, '2026-11-23', 'Renovasi & Konstruksi', 'Kekurangan alat Cash Drawer', 1, 'Unit', 340000, 340000, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (45, 'out_1797054702785', 2, '2026-11-23', 'Renovasi & Konstruksi', 'CCTV 5 Unit dan pemasangan serta bahan kabel sambung', 1, 'Set', 3150000, 3150000, 'Transfer BCA', '', 'Rengga', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (46, 'out_1797054599240', 2, '2026-11-23', 'Renovasi & Konstruksi', 'Meja Untuk Kasir tinggi 120 cm L', 1, 'Unit', 5950000, 5950000, 'Transfer BCA', '', 'PreOrder', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (47, 'out_1797054537296', 3, '2026-11-12', 'Peralatan & Mesin Toko', 'Stabilizer Mesin indoor', 1, 'Unit', 3174500, 3174500, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (48, 'out_1797054463304', 3, '2026-11-17', 'Peralatan & Mesin Toko', 'Pelunasan Mesin indoor ', 1, 'Unit', 84500000, 84500000, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (49, 'out_1797054412122', 2, '2026-11-16', 'Renovasi & Konstruksi', 'Exhaust Fan untuk indoor, Bahan Pipa dan Pemasangan', 1, 'Unit', 1970000, 1970000, 'Transfer BCA', '', 'Jebol Cor lantai untuk lubang pipa', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (50, 'out_1797054310120', 3, '2026-11-16', 'Peralatan & Mesin Toko', 'Cash Drawer ', 1, 'Unit', 750000, 750000, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (51, 'out_1797054268289', 3, '2026-11-16', 'Peralatan & Mesin Toko', 'Tablet untuk Kasir', 1, 'Unit', 2686270, 2686270, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (52, 'out_1797054197273', 1, '2026-11-13', 'Sewa & Tempat', 'NIB dan OSS KLBI', 1, 'Set', 3500000, 3500000, 'Transfer BCA', '', 'Notaris', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (53, 'out_1797054133649', 2, '2026-11-12', 'Renovasi & Konstruksi', 'Pemasangan Gypsump dan Lampu ( Bahan dan ongkos )', 1, 'Unit', 2785500, 2785500, 'Transfer BCA', '', '', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (54, 'out_1797054047689', 3, '2026-11-16', 'Peralatan & Mesin Toko', 'Mesin Jilid Two in One spiral', 1, 'Unit', 2844300, 2844300, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (55, 'out_1797053958673', 4, '2026-11-18', 'Perizinan & Legalitas', 'Initial fee Franchisee', 1, 'Unit', 75000000, 75000000, 'Transfer Mandiri', '', 'Principal', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (56, 'out_1797053890937', 3, '2026-11-15', 'Peralatan & Mesin Toko', 'Mesin Cutting stiker', 1, 'Unit', 8641880, 8641880, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (57, 'out_1797053830040', 3, '2026-11-15', 'Peralatan & Mesin Toko', 'Mesin ID Card ', 1, 'Unit', 6878500, 6878500, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (58, 'out_1797053754792', 3, '2026-11-15', 'Peralatan & Mesin Toko', 'Mesin Laminating double roll', 1, 'Unit', 2831767, 2831767, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (59, 'out_1797053652616', 3, '2026-11-15', 'Peralatan & Mesin Toko', 'Mesin sealer Spanduk', 1, 'Unit', 2641500, 2641500, 'Transfer BCA', '', 'Online', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (60, 'out_1797052943729', 3, '2026-11-15', 'Peralatan & Mesin Toko', 'Mesin Printer Epson L16106', 1, 'Unit', 18876500, 18876500, 'Transfer BCA', '', 'Swanto', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (61, 'out_1797052840256', 3, '2026-11-12', 'Peralatan & Mesin Toko', 'DP dan Tandajadi Mesin Indoor', 1, 'Unit', 25000000, 25000000, 'Transfer BCA', '', 'Rengga', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (62, 'out_1797052788169', 2, '2026-11-14', 'Renovasi & Konstruksi', 'Pembayaran Pertama Mang Agus ( DP Pekerjaan Interior )', 1, 'lumpsump', 28582800, 28582800, 'Transfer BCA', '', 'Mang Agus ', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (63, 'out_1797052663033', 6, '2026-11-11', 'Pemasaran & Grand Opening', 'DP Pemesanan Neon sign', 1, 'Unit', 5000000, 5000000, 'Transfer BCA', '', 'Rengga ( Harga 8.400.000 ) sampai terpasang', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (64, 'out_1797052551312', 3, '2026-11-11', 'Peralatan & Mesin Toko', 'Pembelian 4 set PC Komputer Lengkap', 4, 'Unit', 11425000, 45700000, 'Transfer BCA', 'Toko Komputer BCP', 'Ashabil', NOW(), NOW());
INSERT INTO `expenses` (`id`, `code`, `category_id`, `tanggal`, `kategori`, `item`, `qty`, `satuan`, `harga`, `total`, `metode`, `nota`, `ket`, `created_at`, `updated_at`) VALUES (65, 'out_1797052437577', 1, '2026-10-31', 'Sewa & Tempat', 'Pembayaran Sewa Ruko untuk setahun', 1, 'Unit', 75000000, 75000000, 'Tunai / Kas', '', 'Diterima Pemilik Ruko Bp Apriyandi', NOW(), NOW());

-- DATA RENCANA / SISA PELUNASAN
INSERT INTO `payment_plans` (`id`, `code`, `category_id`, `vendor`, `item`, `kategori`, `total`, `sudah_bayar`, `jatuh_tempo`, `syarat`, `created_at`, `updated_at`) VALUES (1, 'pel_1795659686378', 7, 'Rengga', 'Uang Makan dan Transport Karyawan selama Training ( sebelum Gaji Normal )', 'Biaya Tak Terduga (Cadangan)', 4000000, 4000000, NULL, 'Belum dihitung Dalam Slip Gaji/', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
