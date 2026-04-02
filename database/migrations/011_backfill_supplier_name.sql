-- Backfill existing rows with 'Unknown Supplier'
UPDATE `item_list` SET `supplier_name` = 'Unknown Supplier' WHERE `supplier_name` IS NULL;
