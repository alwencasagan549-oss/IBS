-- Drop foreign key constraint
ALTER TABLE `item_list` DROP FOREIGN KEY `item_supplier_id_fk`;

-- Drop supplier_id column
ALTER TABLE `item_list` DROP COLUMN `supplier_id`;

-- Add supplier_name column
ALTER TABLE `item_list` ADD COLUMN `supplier_name` VARCHAR(255) DEFAULT NULL;
