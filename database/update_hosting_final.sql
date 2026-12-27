-- Update hosting database: tambah table piwulangs dan category piwulang-guru
-- Run this via phpMyAdmin or MySQL CLI

-- 1. Create table piwulangs (pastikan tidak ada error jika sudah ada)
CREATE TABLE IF NOT EXISTS `piwulangs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `audio_url` varchar(500) DEFAULT NULL,
  `audio_file` varchar(255) DEFAULT NULL,
  `narrator` varchar(100) DEFAULT NULL,
  `duration` int(10) UNSIGNED DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `piwulangs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Insert category piwulang-guru jika belum ada
INSERT INTO `categories` (`name`, `slug`, `description`, `icon`, `type`, `ordered`, `is_published`, `created_at`, `updated_at`)
VALUES (
    'Piwulang Guru',
    'piwulang-guru',
    'Kumpulan ceramah dan nasihat dari Guru kita',
    'headphones',
    'audio',
    8,
    1,
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `icon` = VALUES(`icon`),
    `type` = VALUES(`type`),
    `ordered` = VALUES(`ordered`),
    `is_published` = VALUES(`is_published`);

-- 3. Verify categories (harus muncul piwulang-guru dengan icon headphones, type audio)
SELECT id, name, slug, icon, type, ordered, is_published FROM categories ORDER BY ordered;
