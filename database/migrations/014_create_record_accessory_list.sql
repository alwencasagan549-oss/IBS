-- Create record_accessory_list table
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
