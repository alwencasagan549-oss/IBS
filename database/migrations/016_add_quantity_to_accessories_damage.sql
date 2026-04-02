-- Add quantity field to accessories_damage_list table
ALTER TABLE `accessories_damage_list`
  ADD COLUMN `quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Number of items damaged';
