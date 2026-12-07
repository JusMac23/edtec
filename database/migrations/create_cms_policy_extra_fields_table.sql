-- ============================================================================
-- Migration: Create `cms_policy_extra_fields` Table
-- Purpose:   Store optional extra administrative rule descriptions beyond the
--            fixed `policy_desc1`..`policy_desc4` columns on `cms_policy_page`.
-- Run this:  Import via phpMyAdmin, MySQL CLI, or your migration runner
-- ============================================================================

CREATE TABLE IF NOT EXISTS `cms_policy_extra_fields` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `section_key` VARCHAR(32)  NOT NULL COMMENT 'policy_desc',
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    `content`     TEXT         NOT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_section_sort` (`section_key`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores optional extra repeating descriptions for the Administrative Rules CMS page';
