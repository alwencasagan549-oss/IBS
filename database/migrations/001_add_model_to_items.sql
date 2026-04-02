-- Migration: Add model column to item_list table
-- Date: 2024
-- Description: Adds a 'model' varchar field to store item model information

-- Add model column to item_list table
ALTER TABLE `item_list` 
ADD COLUMN `model` VARCHAR(100) DEFAULT NULL AFTER `brand`;

-- Update existing records (optional - set default value or leave NULL)
-- UPDATE `item_list` SET `model` = 'N/A' WHERE `model` IS NULL;

-- Rollback query (if needed):
-- ALTER TABLE `item_list` DROP COLUMN `model`;
