-- Migration: Add class field to uploads table
-- Date: 2024
-- Description: Add class column to filter student zone content by class

ALTER TABLE `uploads` ADD `class` VARCHAR(50) NULL AFTER `category`;

-- Add index for better query performance
ALTER TABLE `uploads` ADD INDEX `idx_class_category` (`class`, `category`);

