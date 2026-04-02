-- Migration: Rename code column to LabID in item_list table
-- Date: 2024
-- Description: Renames 'code' column to 'LabID' in item_list table

-- Rename code column to LabID
ALTER TABLE `item_list`
CHANGE COLUMN `code` `LabID` VARCHAR(15) NOT NULL;

-- Rollback query (if needed):
-- ALTER TABLE `item_list`
-- CHANGE COLUMN `LabID` `code` VARCHAR(15) NOT NULL;
