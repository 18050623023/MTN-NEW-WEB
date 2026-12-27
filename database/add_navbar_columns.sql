-- Tambah kolom nav_order dan is_navbar di akhir table
ALTER TABLE categories ADD COLUMN nav_order INT DEFAULT 0;
ALTER TABLE categories ADD COLUMN is_navbar TINYINT(1) DEFAULT 1;

-- Set piwulang-guru tidak tampil di navbar
UPDATE categories SET is_navbar = 0 WHERE slug = 'piwulang-guru';
