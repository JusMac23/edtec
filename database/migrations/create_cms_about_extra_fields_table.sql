-- ============================================================================
-- Migration: Create `cms_about_extra_fields` Table
-- Purpose:   Store optional additional About Us paragraphs, goals, and taglines
--            beyond the fixed columns on `cms_about_page`.
-- Run this:  Import via phpMyAdmin, MySQL CLI, or your migration runner
-- ============================================================================

CREATE TABLE IF NOT EXISTS `cms_about_extra_fields` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `section_key` VARCHAR(32)  NOT NULL COMMENT 'hero_desc, goals_p, or tagline_p',
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `content`     TEXT         NOT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_section_sort` (`section_key`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores optional extra repeating fields for the About Us CMS page';
