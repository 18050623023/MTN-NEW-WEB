-- Export dari SQLite ke MySQL
-- Database: majelis_tasbih -> MySQL: u484467957_newmtn
-- Export date: 2026-12-27

-- Table: piwulangs
DROP TABLE IF EXISTS `piwulangs`;
CREATE TABLE `piwulangs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `audio_url` varchar(255) DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `narrator` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `piwulangs_slug_unique` (`slug`),
  KEY `piwulangs_is_published_index` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: categories (with Piwulang Guru)
INSERT INTO `categories` (`name`, `slug`, `icon`, `type`, `display_order`, `created_at`, `updated_at`)
VALUES ('Piwulang Guru', 'piwulang-guru', 'headphones', 'audio', 99, NOW(), NOW())
ON DUPLICATE KEY UPDATE 
  `name` = 'Piwulang Guru',
  `icon` = 'headphones',
  `type` = 'audio',
  `display_order` = 99,
  `updated_at` = NOW();

-- Copy data from SQLite piwulangs (jika ada)
-- SELECT * FROM piwulangs;
-- Copy data manually if needed
