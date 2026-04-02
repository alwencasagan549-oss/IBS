-- Add serial_id column to item_list table
ALTER TABLE `item_list` ADD COLUMN `serial_id` VARCHAR(32) DEFAULT NULL;

-- Backfill existing rows with stable values (SR + padded id)
UPDATE `item_list` SET `serial_id` = CONCAT('SR', LPAD(`id`, 10, '0')) WHERE `serial_id` IS NULL;

-- Make column NOT NULL and add UNIQUE index
ALTER TABLE `item_list` MODIFY COLUMN `serial_id` VARCHAR(32) NOT NULL;
ALTER TABLE `item_list` ADD UNIQUE KEY `serial_id` (`serial_id`);
