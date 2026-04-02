-- Add supplier_id column to item_list table
ALTER TABLE `item_list` ADD COLUMN `supplier_id` INT DEFAULT NULL;

-- Add foreign key constraint
ALTER TABLE `item_list`
  ADD CONSTRAINT `item_supplier_id_fk` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION;
