-- Tambah kolom nav_order jika belum ada
ALTER TABLE categories ADD COLUMN nav_order INT DEFAULT 0;

-- Set piwulang-guru tidak tampil di navbar
UPDATE categories SET is_navbar = 0 WHERE slug = 'piwulang-guru';
