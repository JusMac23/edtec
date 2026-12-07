-- ============================================================================
-- Migration: Create `login_attempts` Table
-- Purpose:   Track all login attempts for brute-force detection & rate limiting
-- Run this:  Import via phpMyAdmin, MySQL CLI, or your migration runner
-- ============================================================================

CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `ip_address`    VARCHAR(45)     NOT NULL COMMENT 'IPv4 or IPv6 address of the client',
    `email`         VARCHAR(255)    NOT NULL COMMENT 'The email address attempted',
    `is_successful` TINYINT(1)      NOT NULL DEFAULT 0 COMMENT '0 = failed, 1 = successful',
    `user_agent`    VARCHAR(512)    DEFAULT NULL COMMENT 'Browser user-agent string for forensics',
    `attempted_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_ip_attempted` (`ip_address`, `attempted_at`),
    INDEX `idx_email_attempted` (`email`, `attempted_at`),
    INDEX `idx_attempted_at` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores login attempts for brute-force protection and security auditing';

-- ============================================================================
-- Optional: MySQL Event to auto-purge records older than 30 days
-- Requires the Event Scheduler to be enabled: SET GLOBAL event_scheduler = ON;
-- ============================================================================
-- CREATE EVENT IF NOT EXISTS `purge_old_login_attempts`
-- ON SCHEDULE EVERY 1 DAY
-- DO DELETE FROM `login_attempts` WHERE `attempted_at` < NOW() - INTERVAL 30 DAY;
