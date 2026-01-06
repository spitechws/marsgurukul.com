ALTER TABLE `uploads` ADD `class` VARCHAR(50) NULL AFTER `category`;
ALTER TABLE `uploads` ADD INDEX `idx_class_category` (`class`, `category`);

