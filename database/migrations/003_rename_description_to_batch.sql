-- Migration: Rename description column to batch in item_list table
-- Date: 2024
-- Description: Renames 'description' column to 'batch' in item_list table

-- Rename description column to batch
ALTER TABLE `item_list` 
CHANGE COLUMN `description` `batch` TEXT NOT NULL;

-- Rollback query (if needed):
-- ALTER TABLE `item_list` 
-- CHANGE COLUMN `batch` `description` TEXT NOT NULL;
