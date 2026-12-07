-- ============================================================================
-- Migration: Create `cms_course_extra_fields` Table
-- Purpose:   Store optional extra course descriptions beyond the fixed columns
--            on `cms_course_2yr_bundled`, `cms_course_nominal_duration`, and
--            `cms_course_special_training`.
-- Run this:  Import via phpMyAdmin, MySQL CLI, or your migration runner
-- ============================================================================

CREATE TABLE IF NOT EXISTS `cms_course_extra_fields` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `section_key` VARCHAR(32)  NOT NULL COMMENT 'bundled, nominal, or special',
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `content`     TEXT         NOT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_section_sort` (`section_key`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores optional extra repeating descriptions for the Courses CMS page';
