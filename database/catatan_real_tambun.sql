-- ============================================================================
-- DATABASE SQL: Catatan Real Tambun (Biaya Buka Toko Tambun)
-- Engine: MySQL / MariaDB (utf8mb4_unicode_ci)
-- Framework: Laravel 12
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `catatan_real_tambun`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `catatan_real_tambun`;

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

INSERT INTO `budget_categories` (`code`, `name`, `budget`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
('cat_1', 'Sewa & Tempat', 40000000, 'Sewa ruko/kios tahunan & deposit', 1, NOW(), NOW()),
('cat_2', 'Renovasi & Konstruksi', 25000000, 'Pengecatan, partisi, listrik & neon box', 2, NOW(), NOW()),
('cat_3', 'Peralatan & Mesin Toko', 20000000, 'Rak gondola, POS kasir, AC & CCTV', 3, NOW(), NOW()),
('cat_4', 'Perizinan & Legalitas', 3500000, 'NIB OSS & perizinan lingkungan', 4, NOW(), NOW()),
('cat_5', 'Stok Barang Dagangan Awal', 35000000, 'Pembelian barang stok awal & ekspedisi', 5, NOW(), NOW()),
('cat_6', 'Pemasaran & Grand Opening', 5000000, 'Spanduk, brosur, seragam & syukuran', 6, NOW(), NOW()),
('cat_7', 'Operasional Awal & Kas Kecil', 6500000, 'WiFi, kantong sablon, ATK & petty cash', 7, NOW(), NOW()),
('cat_8', 'Biaya Tak Terduga (Cadangan)', 5000000, 'Dana darurat kontinjensi lapangan', 8, NOW(), NOW())
ON DUPLICATE KEY UPDATE `budget` = VALUES(`budget`), `description` = VALUES(`description`);

INSERT INTO `incomes` (`code`, `tanggal`, `sumber`, `kategori`, `jumlah`, `metode`, `ref`, `ket`, `created_at`, `updated_at`) VALUES
('in_1', '2026-09-25', 'Modal Pribadi Pemilik', 'Modal Awal', 100000000, 'Transfer Bank BCA', 'TRF-BCA-001', 'Setoran Modal Awal Rekening Toko', NOW(), NOW()),
('in_2', '2026-10-10', 'Mitra Usaha / Partner', 'Tambahan Modal', 35000000, 'Transfer Mandiri', 'TRF-MND-044', 'Penyertaan Modal Mitra Kerja Tambun', NOW(), NOW()),
('in_3', '2026-11-05', 'Kas Operasional Cadangan', 'Dana Talangan', 5000000, 'Tunai / Kasir', 'KAS-IN-01', 'Dana Cadangan Tunai Kas Toko', NOW(), NOW())
ON DUPLICATE KEY UPDATE `jumlah` = VALUES(`jumlah`);
