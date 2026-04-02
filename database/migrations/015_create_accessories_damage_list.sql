-- Create accessories_damage_list table
CREATE TABLE `accessories_damage_list` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `accessory_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=damage, 1=fixed',
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Add primary key
ALTER TABLE `accessories_damage_list`
  ADD PRIMARY KEY (`id`);

-- Add auto increment
ALTER TABLE `accessories_damage_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
