-- Add supplier_name column to item_list
ALTER TABLE `item_list` ADD COLUMN `supplier_name` VARCHAR(255) DEFAULT NULL;


ALTER TABLE `item_list` ADD INDEX `idx_supplier_name` (`supplier_name`);
