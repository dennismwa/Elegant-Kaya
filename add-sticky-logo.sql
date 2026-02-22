-- Add sticky_logo column to settings table
-- Run this in phpMyAdmin

ALTER TABLE `settings` ADD COLUMN `sticky_logo` VARCHAR(255) DEFAULT NULL;

