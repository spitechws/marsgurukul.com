ALTER TABLE marsgurukul.contact CHANGE category title varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL;
ALTER TABLE marsgurukul.contact ADD message TEXT NULL;
ALTER TABLE marsgurukul.contact ADD subject varchar(100) NULL;
ALTER TABLE `category` ADD `category_master` VARCHAR(50) NOT NULL AFTER `id`; 
ALTER TABLE `modules` ADD `menu_visible` INT NOT NULL DEFAULT '1' AFTER `status`, ADD `dashboard_visible` INT NOT NULL DEFAULT '0' AFTER `menu_visible`; 