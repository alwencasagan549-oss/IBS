-- Drop suppliers table
DROP TABLE IF EXISTS `suppliers`;

-- Drop supplier_name column from item_list
ALTER TABLE `item_list` DROP COLUMN `supplier_name`;
