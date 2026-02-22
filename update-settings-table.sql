-- Update settings table to add logo size columns
-- Run each line separately in phpMyAdmin
-- Ignore "Duplicate column name" errors - it just means the column already exists

ALTER TABLE `settings` ADD COLUMN `logo_height_mobile` int(11) DEFAULT 50;

ALTER TABLE `settings` ADD COLUMN `logo_height_desktop` int(11) DEFAULT 60;

ALTER TABLE `settings` ADD COLUMN `logo_width_mobile` int(11) DEFAULT 150;

ALTER TABLE `settings` ADD COLUMN `logo_width_desktop` int(11) DEFAULT 200;
