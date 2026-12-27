-- Set semua categories tampil di navbar, kecuali piwulang-guru dan yasin-tahlil
UPDATE categories SET is_navbar = 1 WHERE slug NOT IN ('piwulang-guru', 'yasin-tahlil');
