-- Combined SQL script for LMS database
-- Includes base schema from lms_db.sql, all migrations, and accessory tables
-- Run this on a fresh database to set up everything

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create database
CREATE DATABASE IF NOT EXISTS `lms_db`;
USE `lms_db`;

-- ============================================================
-- Part 1: Base schema and data from lms_db.sql
-- ============================================================

-- Table structure for table `category_list`
CREATE TABLE `category_list` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `image_path` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='2';

-- Table structure for table `system_info`
CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `students`
CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `lrn` char(12) NOT NULL,
  `grade_level` enum('7','8','9','10','11','12') NOT NULL,
  `strand` enum('ICT','TECHPRO','HUMMS','ACADEMIC','AFA') NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('pending','approved') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `faculty`
CREATE TABLE `faculty` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `teacher_level` enum('Teacher I','Teacher II','Teacher III','Master Teacher I','Master Teacher II','Master Teacher III') NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('pending','approved') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `reservations`
CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_type` tinyint(1) NOT NULL COMMENT '1=student, 2=faculty',
  `user_id` int(11) NOT NULL,
  `date_time` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Borrowed, 3=Returned',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `reservation_items`
CREATE TABLE `reservation_items` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `item_list` (includes columns from migrations 001,003,004,005)
CREATE TABLE `item_list` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `LabID` varchar(15) NOT NULL,
  `batch` text NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `serial_id` varchar(32) NOT NULL,
  `available` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `damage_list`
CREATE TABLE `damage_list` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `item_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=damage, 1=fixed',
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `record_list`
CREATE TABLE `record_list` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `type` tinyint(5) NOT NULL COMMENT '1=Borrowed, 2=Damaged',
  `availability` tinyint(1) NOT NULL COMMENT '1=available, 0=unavailable',
  `user_id` int(11) NOT NULL,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=not deleted, 1=deleted',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `record_meta`
CREATE TABLE `record_meta` (
  `id` bigint(30) NOT NULL,
  `record_id` int(11) NOT NULL,
  `meta_name` text NOT NULL,
  `meta_value` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `record_item_list`
CREATE TABLE `record_item_list` (
  `id` bigint(30) NOT NULL,
  `record_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Data insertion
-- --------------------------------------------------------

INSERT INTO `category_list` (`id`, `name`, `description`, `image_path`, `status`, `delete_flag`, `created_at`, `updated_at`) VALUES
(1, 'Mouse', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer molestie ipsum ornare nunc pellentesque, ut iaculis diam facilisis.', 'uploads/category_images/1.png?v=1711442416', 1, 0, '2024-03-26 16:40:16', '2024-03-26 16:40:16'),
(2, 'Projector', 'Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Duis sed suscipit nulla, ac aliquam metus.', 'uploads/category_images/2.png?v=1711442909', 1, 0, '2024-03-26 16:48:27', '2024-03-26 16:52:17');

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', '', 'Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/avatars/1.png?v=1649834664', NULL, 1, '2021-01-20 14:02:37', '2022-05-16 14:17:49'),
(6, 'Mike', '', 'Williams', 'mwilliams', '3cc93e9a6741d8b40460457139cf8ced', 'uploads/avatars/6.png?v=1653980749', NULL, 2, '2022-05-31 15:05:49', '2022-05-31 15:05:49');

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Simple Laboratory Management System'),
(6, 'short_name', 'LMS - PHP'),
(11, 'logo', 'uploads/logo.png?v=1711440657'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover.png?v=1711440657'),
(17, 'phone', '456-987-1231'),
(18, 'mobile', '09123456987 / 094563212222'),
(19, 'email', 'info@musicschool.com'),
(20, 'address', 'Here St, Down There City, Anywhere Here, 2306 -updated');

INSERT INTO `item_list` (`id`, `category_id`, `LabID`, `batch`, `status`, `delete_flag`, `created_at`) VALUES
(1, 1, 'M-1001', 'Duis sed suscipit nulla, ac aliquam metus.', 1, 0, '2024-03-26 16:40:16'),
(2, 1, 'M-1002', 'nteger hendrerit nibh eu est cursus mollis. In aliquam lobortis ipsum.', 1, 0, '2024-03-26 16:40:16'),
(3, 1, 'M-1003', 'N/A', 1, 0, '2024-03-26 16:40:16'),
(4, 2, 'P-1001', 'N/A', 1, 0, '2024-03-26 16:40:16'),
(5, 2, 'P-1002', 'N/A', 1, 0, '2024-03-26 16:40:16'),
(6, 2, 'P-1003', 'N/A', 1, 0, '2024-03-26 16:40:16');

INSERT INTO `damage_list` (`id`, `code`, `item_id`, `description`, `status`, `delete_flag`, `created_at`, `updated_at`) VALUES
(1, 'D-0000000002', 6, 'test 123', 0, 0, '2024-03-27 15:47:25', '2024-03-27 15:49:06');

INSERT INTO `record_list` (`id`, `code`, `type`, `availability`, `user_id`, `delete_flag`, `created_at`, `updated_at`) VALUES
(1, 'REC-0000000001', 1, 1, 1, 0, '2024-03-27 14:25:02', '2024-03-27 16:23:03');

INSERT INTO `record_meta` (`id`, `record_id`, `meta_name`, `meta_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'borrower', 'Student', '2024-03-27 14:25:03', NULL),
(2, 1, 'borrower_name', 'John Smith', '2024-03-27 14:25:03', NULL),
(3, 1, 'faculty_department', '', '2024-03-27 14:25:03', NULL),
(4, 1, 'student_year_sec', 'BSIS 4A', '2024-03-27 14:25:03', NULL),
(5, 1, 'staff_department', '', '2024-03-27 14:25:03', NULL),
(6, 1, 'borrowed_date', '2024-03-27', '2024-03-27 14:25:03', NULL),
(7, 1, 'remarks', 'test', '2024-03-27 14:25:03', NULL),
(8, 1, 'returned_date', '2024-03-27', '2024-03-27 14:45:24', '2024-03-27 16:23:03');

INSERT INTO `record_item_list` (`id`, `record_id`, `item_id`, `created_at`, `updated_at`) VALUES
(3, 1, 1, '2024-03-27 14:45:24', NULL);

-- --------------------------------------------------------
-- Add primary keys, auto-increment, and foreign keys (from lms_db.sql)
-- --------------------------------------------------------

ALTER TABLE `category_list`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `category_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `system_info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lrn` (`lrn`);
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `faculty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `reservation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `item_id` (`item_id`);
ALTER TABLE `reservation_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `item_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_category_id_fk` (`category_id`);
ALTER TABLE `item_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `damage_list`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `damage_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `record_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_user_id_fk` (`user_id`);
ALTER TABLE `record_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `record_meta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_id_fk` (`record_id`);
ALTER TABLE `record_meta`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `record_item_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_item_rid_fk` (`record_id`),
  ADD KEY `item_list_id_fk` (`item_id`);
ALTER TABLE `record_item_list`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- Foreign key constraints
ALTER TABLE `item_list`
  ADD CONSTRAINT `item_category_id_fk` FOREIGN KEY (`category_id`) REFERENCES `category_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

ALTER TABLE `record_list`
  ADD CONSTRAINT `record_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

ALTER TABLE `record_meta`
  ADD CONSTRAINT `record_id_fk` FOREIGN KEY (`record_id`) REFERENCES `record_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

ALTER TABLE `record_item_list`
  ADD CONSTRAINT `item_list_id_fk` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `record_item_rid_fk` FOREIGN KEY (`record_id`) REFERENCES `record_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

ALTER TABLE `reservation_items`
  ADD CONSTRAINT `reservation_items_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`) ON DELETE CASCADE;

-- ============================================================
-- Part 2: Migration files applied in order
-- ============================================================

-- -----------------------------------------------------------------
-- 001_add_model_to_items.sql (already in item_list, so skipped)
-- -----------------------------------------------------------------
-- ALTER TABLE `item_list` ADD COLUMN `model` VARCHAR(100) DEFAULT NULL AFTER `brand`;

-- -----------------------------------------------------------------
-- 002_remove_timestamps_from_items.sql
-- -----------------------------------------------------------------
ALTER TABLE `item_list` 
DROP COLUMN `created_at`,
DROP COLUMN `updated_at`;

-- -----------------------------------------------------------------
-- 003_rename_description_to_batch.sql (already in item_list, skipped)
-- -----------------------------------------------------------------
-- ALTER TABLE `item_list` CHANGE COLUMN `description` `batch` TEXT NOT NULL;

-- -----------------------------------------------------------------
-- 004_rename_code_to_labid.sql (already in item_list, skipped)
-- -----------------------------------------------------------------
-- ALTER TABLE `item_list` CHANGE COLUMN `code` `LabID` VARCHAR(15) NOT NULL;

-- -----------------------------------------------------------------
-- 005_add_serial_id_to_items.sql (add UNIQUE constraint)
-- -----------------------------------------------------------------
-- Backfill existing rows with stable values (just in case)
UPDATE `item_list` SET `serial_id` = CONCAT('SR', LPAD(`id`, 10, '0')) WHERE `serial_id` IS NULL;
-- Make column NOT NULL (already) and add UNIQUE index
ALTER TABLE `item_list` ADD UNIQUE KEY `serial_id` (`serial_id`);

-- -----------------------------------------------------------------
-- 006_create_suppliers_table.sql
-- -----------------------------------------------------------------
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- -----------------------------------------------------------------
-- 007_add_supplier_id_to_items.sql
-- -----------------------------------------------------------------
ALTER TABLE `item_list` ADD COLUMN `supplier_id` INT DEFAULT NULL;
ALTER TABLE `item_list`
  ADD CONSTRAINT `item_supplier_id_fk` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION;

-- -----------------------------------------------------------------
-- 008_alter_items_change_supplier_to_name.sql
-- -----------------------------------------------------------------
ALTER TABLE `item_list` DROP FOREIGN KEY `item_supplier_id_fk`;
ALTER TABLE `item_list` DROP COLUMN `supplier_id`;
ALTER TABLE `item_list` ADD COLUMN `supplier_name` VARCHAR(255) DEFAULT NULL;

-- -----------------------------------------------------------------
-- 009_drop_suppliers_table_and_supplier_name_column.sql
-- -----------------------------------------------------------------
DROP TABLE IF EXISTS `suppliers`;
ALTER TABLE `item_list` DROP COLUMN `supplier_name`;

-- -----------------------------------------------------------------
-- 010_add_supplier_name_to_items.sql
-- -----------------------------------------------------------------
ALTER TABLE `item_list` ADD COLUMN `supplier_name` VARCHAR(255) DEFAULT NULL;
ALTER TABLE `item_list` ADD INDEX `idx_supplier_name` (`supplier_name`);

-- -----------------------------------------------------------------
-- 011_backfill_supplier_name.sql
-- -----------------------------------------------------------------
UPDATE `item_list` SET `supplier_name` = 'Unknown Supplier' WHERE `supplier_name` IS NULL;

-- -----------------------------------------------------------------
-- 012_create_reservation_tables.sql (only the items table, others exist)
-- -----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `items` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    serial_id VARCHAR(255) UNIQUE NULL,
    quantity INT NOT NULL DEFAULT 0,
    available INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------
-- 013_add_type_to_category_list.sql
-- -----------------------------------------------------------------
ALTER TABLE `category_list` ADD COLUMN `type` enum('item','accessory') NOT NULL DEFAULT 'item' AFTER `description`;

-- -----------------------------------------------------------------
-- create_accessory_list.sql
-- -----------------------------------------------------------------
CREATE TABLE `accessory_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `category_id` int(30) NOT NULL,
  `batch` text NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `supplier_name` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Working, 0=Not Working',
  `total_item` int(11) NOT NULL DEFAULT 1,
  `available` int(11) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `accessory_list_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------
-- 014_create_record_accessory_list.sql
-- -----------------------------------------------------------------
CREATE TABLE `record_accessory_list` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `record_id` int(30) NOT NULL,
  `accessory_id` int(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `record_id` (`record_id`),
  KEY `accessory_id` (`accessory_id`),
  CONSTRAINT `record_accessory_list_ibfk_1` FOREIGN KEY (`record_id`) REFERENCES `record_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `record_accessory_list_ibfk_2` FOREIGN KEY (`accessory_id`) REFERENCES `accessory_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;