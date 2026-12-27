-- Debug: cek categories yang tampil di navbar
SELECT id, name, slug, is_navbar, nav_order FROM categories ORDER BY nav_order, sort_order;
