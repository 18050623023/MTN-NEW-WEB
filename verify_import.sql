-- Verify table exists
SHOW TABLES LIKE 'piwulangs';

-- Count records
SELECT COUNT(*) as total FROM piwulangs;

-- Check categories
SELECT * FROM categories WHERE slug = 'piwulang-guru';
