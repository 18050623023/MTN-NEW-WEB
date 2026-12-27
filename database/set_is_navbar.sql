-- Set semua categories tampil di navbar (kecuali piwulang-guru)
UPDATE categories SET is_navbar = 1;
UPDATE categories SET is_navbar = 0 WHERE slug = 'piwulang-guru';
