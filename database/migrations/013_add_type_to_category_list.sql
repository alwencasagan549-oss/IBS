-- Add type column to category_list table
ALTER TABLE `category_list` ADD COLUMN `type` enum('item','accessory') NOT NULL DEFAULT 'item' AFTER `description`;
