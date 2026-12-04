-- FIRDAUS-SNEAKERS
-- Schema dan seed data untuk MySQL 8.
-- Import lewat HeidiSQL/phpMyAdmin, atau dari terminal:
--   mysql -u root < database.sql
--
-- Untuk reset total, jalankan manual:
--   DROP DATABASE firdaus_sneakers;
-- lalu import file ini kembali.

CREATE DATABASE IF NOT EXISTS `firdaus_sneakers`
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci;

USE `firdaus_sneakers`;

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `admins` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(100) NOT NULL,
	`email` VARCHAR(150) NOT NULL,
	`password_hash` VARCHAR(255) NOT NULL,
	`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(100) NOT NULL,
	`slug` VARCHAR(120) NOT NULL,
	`description` TEXT NULL,
	`is_active` TINYINT(1) NOT NULL DEFAULT 1,
	`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`category_id` INT UNSIGNED NULL,
	`name` VARCHAR(150) NOT NULL,
	`slug` VARCHAR(170) NOT NULL,
	`brand` VARCHAR(100) NULL,
	`description` TEXT NULL,
	`price` INT UNSIGNED NOT NULL DEFAULT 0,
	`image` VARCHAR(255) NULL,
	`is_active` TINYINT(1) NOT NULL DEFAULT 1,
	`is_featured` TINYINT(1) NOT NULL DEFAULT 0,
	`created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	UNIQUE KEY `uq_products_slug` (`slug`),
	KEY `idx_products_category` (`category_id`),
	KEY `idx_products_active_featured` (`is_active`, `is_featured`),
	CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_variants` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`product_id` INT UNSIGNED NOT NULL,
	`size` VARCHAR(20) NOT NULL,
	`stock` INT UNSIGNED NOT NULL DEFAULT 0,
	PRIMARY KEY (`id`),
	UNIQUE KEY `uq_product_size` (`product_id`, `size`),
	KEY `idx_variants_product` (`product_id`),
	CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `store_settings` (
	`id` TINYINT UNSIGNED NOT NULL,
	`store_name` VARCHAR(150) NOT NULL,
	`tagline` VARCHAR(200) NULL,
	`whatsapp_number` VARCHAR(20) NOT NULL,
	`email` VARCHAR(150) NULL,
	`address` TEXT NULL,
	`instagram` VARCHAR(100) NULL,
	`about_text` TEXT NULL,
	`updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_views` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`page` VARCHAR(30) NOT NULL,
	`entity_id` INT UNSIGNED NULL,
	`visitor_key` CHAR(64) NOT NULL,
	`viewed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	KEY `idx_views_viewed_at` (`viewed_at`),
	KEY `idx_views_page_entity` (`page`, `entity_id`),
	KEY `idx_views_visitor` (`visitor_key`, `viewed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_attempts` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`ip_address` VARCHAR(45) NOT NULL,
	`email` VARCHAR(150) NULL,
	`was_successful` TINYINT(1) NOT NULL DEFAULT 0,
	`attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	KEY `idx_attempt_ip` (`ip_address`, `attempted_at`),
	KEY `idx_attempt_email` (`email`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin awal: admin@firdaussneakers.test / Firdaus#2026
-- Ganti hash ini sebelum dipakai di lingkungan nyata.
INSERT IGNORE INTO `admins` (`id`, `name`, `email`, `password_hash`) VALUES
(1, 'Administrator', 'admin@firdaussneakers.test', '$2y$10$09UGzfEMBsto0EOOH0.pEemzmym8My0lDMZOPdnOYbnX9otQfXwZa');

INSERT IGNORE INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`) VALUES
(1, 'Running', 'running', 'Sepatu lari dengan bantalan nyaman untuk pemakaian harian.', 1),
(2, 'Casual', 'casual', 'Sneakers santai yang mudah dipadukan dengan outfit harian.', 1),
(3, 'Basket', 'basket', 'Silhouette basket klasik dengan gaya streetwear.', 1),
(4, 'Skate', 'skate', 'Sepatu skate dengan sol kuat dan tampilan kasual.', 1);

INSERT IGNORE INTO `products` (`id`, `category_id`, `name`, `slug`, `brand`, `description`, `price`, `image`, `is_active`, `is_featured`) VALUES
(1, 1, 'Air Zoom Pegasus 40', 'air-zoom-pegasus-40', 'Nike', 'Sepatu lari ringan dengan bantalan responsif dan upper breathable. Cocok untuk latihan harian maupun lari jarak jauh.', 1899000, NULL, 1, 1),
(2, 1, 'Ultraboost Light', 'ultraboost-light', 'Adidas', 'Bantalan Light BOOST yang empuk dengan upper Primeknit. Nyaman untuk berjalan dan berlari sepanjang hari.', 2899000, NULL, 1, 1),
(3, 2, '574 Core', '574-core', 'New Balance', 'Silhouette klasik dengan suede dan mesh. Pilihan aman untuk gaya kasual sehari-hari.', 1399000, NULL, 1, 1),
(4, 2, 'Chuck 70 High', 'chuck-70-high', 'Converse', 'High-top ikonik dengan kanvas tebal dan sol karet vulkanisir. Tampil simpel dan timeless.', 1099000, NULL, 1, 0),
(5, 3, 'Air Jordan 1 Low', 'air-jordan-1-low', 'Nike', 'Low-top basket klasik dengan kombinasi warna netral. Mudah dipakai untuk gaya casual maupun sporty.', 2299000, NULL, 1, 1),
(6, 4, 'SB Dunk Low', 'sb-dunk-low', 'Nike', 'Sepatu skate dengan konstruksi kokoh, bantalan empuk, dan grip yang baik untuk aktivitas harian.', 1999000, NULL, 1, 0),
(7, 2, 'Suede Classic', 'suede-classic', 'Puma', 'Sepatu suede klasik dengan bentuk rendah. Ringan, simpel, dan nyaman untuk pemakaian harian.', 999000, NULL, 1, 0),
(8, 1, 'Gel-Kayano 30', 'gel-kayano-30', 'Asics', 'Sepatu lari dengan dukungan stabilitas dan bantalan maksimal. Cocok untuk lari jarak jauh.', 2499000, NULL, 1, 0);

INSERT IGNORE INTO `product_variants` (`product_id`, `size`, `stock`) VALUES
(1, '40', 4), (1, '41', 6), (1, '42', 5), (1, '43', 3), (1, '44', 2),
(2, '40', 2), (2, '41', 4), (2, '42', 5), (2, '43', 4), (2, '44', 1),
(3, '40', 5), (3, '41', 5), (3, '42', 6), (3, '43', 4), (3, '44', 2),
(4, '40', 3), (4, '41', 6), (4, '42', 6), (4, '43', 3), (4, '44', 2),
(5, '40', 2), (5, '41', 3), (5, '42', 4), (5, '43', 3), (5, '44', 1),
(6, '40', 0), (6, '41', 2), (6, '42', 3), (6, '43', 2), (6, '44', 1),
(7, '40', 4), (7, '41', 5), (7, '42', 4), (7, '43', 3), (7, '44', 2),
(8, '40', 1), (8, '41', 2), (8, '42', 3), (8, '43', 2), (8, '44', 1);

INSERT INTO `store_settings` (`id`, `store_name`, `tagline`, `whatsapp_number`, `email`, `address`, `instagram`, `about_text`) VALUES
(1, 'FIRDAUS-SNEAKERS', 'Sepatu pria pilihan untuk gaya sehari-hari.', '6281234567890', 'hello@firdaussneakers.test', 'Jl. Contoh No. 123, Jakarta', '@firdaussneakers', 'FIRDAUS-SNEAKERS adalah toko sepatu pria yang menyediakan pilihan sneakers untuk lari, basket, skate, dan aktivitas kasual. Kami memilih produk yang nyaman, original, dan sesuai dengan gaya sehari-hari.\n\nSemua pesanan dikonfirmasi melalui WhatsApp sebelum diproses.')
ON DUPLICATE KEY UPDATE
	`store_name` = VALUES(`store_name`),
	`tagline` = VALUES(`tagline`),
	`whatsapp_number` = VALUES(`whatsapp_number`),
	`email` = VALUES(`email`),
	`address` = VALUES(`address`),
	`instagram` = VALUES(`instagram`),
	`about_text` = VALUES(`about_text`);
