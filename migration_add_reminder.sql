-- Migration: Add reminder_time and reminder_duration to amalans table
-- File: database/migrations/2026_12_15_145812_add_reminder_time_to_amalans_table.php
-- 
-- Jalankan query ini di cPanel > phpMyAdmin atau terminal MySQL:
-- mysql -u namauser_mtn -p namauser_mtn < migration_add_reminder.sql

ALTER TABLE `amalans` 
ADD COLUMN `reminder_time` VARCHAR(5) NULL AFTER `subtitle`,
ADD COLUMN `reminder_duration` INT UNSIGNED NULL AFTER `reminder_time`;

-- Verifikasi kolom berhasil ditambah:
-- DESCRIBE amalans;

-- Set data untuk Wirid Asma'ul Husna Anti Dajjal (ID: 2):
UPDATE `amalans` 
SET `reminder_time` = '18:00', `reminder_duration` = 30 
WHERE `slug` = 'wirid-asmaul-husna';
