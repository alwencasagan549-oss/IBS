-- Migration: Remove created_at and updated_at columns from item_list table
-- Date: 2024
-- Description: Removes timestamp columns from item_list table

-- Remove created_at and updated_at columns
ALTER TABLE `item_list` 
DROP COLUMN `created_at`,
DROP COLUMN `updated_at`;

-- Rollback query (if needed):
-- ALTER TABLE `item_list` 
-- ADD COLUMN `created_at` datetime NOT NULL DEFAULT current_timestamp(),
-- ADD COLUMN `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp();
