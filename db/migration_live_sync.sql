-- ============================================================
-- FINAL MIGRATION: Local + Live -> Testing Server
-- Generated: 2026-07-17
-- SAFE TO RUN: Uses IF NOT EXISTS / ON DUPLICATE KEY / 
--              conditional checks to avoid errors
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- STEP 1: Add missing INDEX on `uploads` table
-- ============================================================

-- Check if index exists before adding
SET @index_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'uploads' 
    AND INDEX_NAME = 'idx_class_category'
);

SET @sql = IF(@index_exists = 0, 
    'ALTER TABLE `uploads` ADD INDEX `idx_class_category` (`class`, `category`)', 
    'SELECT "Index idx_class_category already exists on uploads"'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================================
-- STEP 2: Add UNIQUE KEY on `config.name` (after cleaning dupes)
-- ============================================================

-- First, remove duplicate config entries (keep the one with highest id)
DELETE c1 FROM `config` c1
INNER JOIN `config` c2 
WHERE c1.name = c2.name AND c1.id < c2.id;

-- Now check if UNIQUE KEY exists before adding
SET @uq_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'config' 
    AND INDEX_NAME = 'name' 
    AND NON_UNIQUE = 0
);

SET @sql2 = IF(@uq_exists = 0, 
    'ALTER TABLE `config` ADD UNIQUE KEY `name` (`name`)', 
    'SELECT "UNIQUE KEY name already exists on config"'
);
PREPARE stmt2 FROM @sql2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

-- ============================================================
-- STEP 3: Add new CONFIG entries (popup feature)
-- ============================================================

INSERT INTO `config` (`name`, `value`) VALUES 
('popup_active', '0'),
('popup_image', '')
ON DUPLICATE KEY UPDATE `value` = `value`;

-- ============================================================
-- STEP 4: Add NEW MODULES (missing in live)
-- ============================================================

-- Module 20: Success Story
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (20, 8, 'Success Story', 'Success Story', 'admin_success_story', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2021-12-15', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 25: Post / Recent Activity
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (25, 8, 'Post', 'Recent Activity', 'admin_post', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2021-12-16', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 33: Awards
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (33, 8, 'Awards', 'Awards', 'admin_awards', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2022-06-03', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 39: IQAC
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (39, 8, 'IQAC', 'IQAC', 'admin_iqac', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2024-01-23', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 40: Department
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (40, 8, 'Department', 'Department', 'admin_department', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2024-01-23', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 42: Top Faculty
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (42, 8, 'Top Faculty', 'Top Faculty', 'admin_top_faculty', 'glyphicon glyphicon-th', 0, 1, 0, '2024-04-25', '2024-01-24', 1, 7)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 48: Events
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (48, 8, 'MODULE_EVENTS', 'MODULE_EVENTS', 'MODULE_EVENTS', 'glyphicon glyphicon-th', 0, 0, 0, '2025-12-27', '2025-12-27', 7, NULL)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- Module 49: Current Openings
INSERT INTO `modules` (`id`, `group_id`, `title`, `display_name`, `url`, `icon`, `status`, `menu_visible`, `dashboard_visible`, `edited_date`, `created_date`, `created_by`, `edited_by`)
VALUES (49, 8, 'Current Openings', 'Current Openings', 'admin_current_openings', 'glyphicon glyphicon-th', 1, 1, 1, '2025-12-29', '2025-12-29', 7, NULL)
ON DUPLICATE KEY UPDATE `title` = `title`;

-- ============================================================
-- STEP 5: UPDATE existing modules (sync settings from local)
-- ============================================================

-- Custom: hide from menu, disable
UPDATE `modules` SET `status` = 0, `menu_visible` = 1 WHERE `id` = 2;

-- PDF Uploads: hide from dashboard
UPDATE `modules` SET `dashboard_visible` = 0 WHERE `id` = 16;

-- Gallery: hide from dashboard
UPDATE `modules` SET `dashboard_visible` = 0 WHERE `id` = 31;

-- Announcement: enable
UPDATE `modules` SET `status` = 1 WHERE `id` = 37;

-- TC: enable, hide from dashboard
UPDATE `modules` SET `status` = 1, `dashboard_visible` = 0 WHERE `id` = 44;

-- Achievements: hide from dashboard
UPDATE `modules` SET `dashboard_visible` = 0 WHERE `id` = 46;

-- Facilities: hide from dashboard
UPDATE `modules` SET `dashboard_visible` = 0 WHERE `id` = 47;

-- ============================================================
-- STEP 6: Verify - show final module list
-- ============================================================

SELECT id, title, display_name, status, menu_visible, dashboard_visible 
FROM `modules` ORDER BY id;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- MIGRATION COMPLETE
-- ============================================================
