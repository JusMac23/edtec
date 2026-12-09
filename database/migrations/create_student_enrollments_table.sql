-- ============================================================================
-- Migration: Create `student_enrollments` Table
-- Purpose:   Store student enrollment applications, registrar fee assessments
--            & payment receipts upon approval, and missing-requirements notices
--            upon deferral.
-- Run this:  Import via phpMyAdmin, MySQL CLI, or auto-provisioned by helper
-- ============================================================================

CREATE TABLE IF NOT EXISTS `student_enrollments` (
    `id`                    INT UNSIGNED    NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `reference_no`          VARCHAR(32)     NOT NULL,
    `receipt_no`            VARCHAR(32)     DEFAULT NULL,

    -- Program & Track
    `program_category`      VARCHAR(100)    NOT NULL,
    `course_name`           VARCHAR(255)    NOT NULL,
    `applicant_type`        ENUM('freshman', 'transferee', 're_admission') NOT NULL DEFAULT 'freshman',
    `preferred_schedule`    VARCHAR(80)     NOT NULL DEFAULT 'Weekday (Morning)',

    -- Personal Information
    `first_name`            VARCHAR(100)    NOT NULL,
    `middle_name`           VARCHAR(100)    DEFAULT NULL,
    `last_name`             VARCHAR(100)    NOT NULL,
    `suffix`                VARCHAR(20)     DEFAULT NULL,
    `date_of_birth`         DATE            NOT NULL,
    `sex`                   VARCHAR(24)     NOT NULL,
    `civil_status`          VARCHAR(32)     NOT NULL,
    `nationality`           VARCHAR(64)     NOT NULL DEFAULT 'Filipino',
    `place_of_birth`        VARCHAR(180)    NOT NULL,

    -- Contact & Residential Address
    `email`                 VARCHAR(255)    NOT NULL,
    `contact_number`        VARCHAR(32)     NOT NULL,
    `facebook_profile`      VARCHAR(255)    DEFAULT NULL,
    `street_address`        VARCHAR(255)    NOT NULL,
    `barangay`              VARCHAR(120)    NOT NULL,
    `city_municipality`     VARCHAR(120)    NOT NULL,
    `province`              VARCHAR(120)    NOT NULL,
    `zip_code`              VARCHAR(16)     DEFAULT NULL,

    -- Parent / Guardian / Emergency Contact
    `guardian_name`         VARCHAR(180)    NOT NULL,
    `guardian_relationship` VARCHAR(60)     NOT NULL,
    `guardian_contact`      VARCHAR(32)     NOT NULL,

    -- Educational Background
    `last_school_attended`  VARCHAR(255)    NOT NULL,
    `school_address`        VARCHAR(255)    DEFAULT NULL,
    `highest_attainment`    VARCHAR(120)    NOT NULL,
    `year_graduated`        VARCHAR(24)     NOT NULL,
    `general_average`       VARCHAR(24)     DEFAULT NULL,
    `lrn`                   VARCHAR(32)     DEFAULT NULL,

    -- Requirements & Supporting Documents
    `submitted_requirements` TEXT           DEFAULT NULL,
    `student_notes`          TEXT           DEFAULT NULL,
    `supporting_document`    VARCHAR(255)   DEFAULT NULL,

    -- Admin Review, Approval Receipt & Deferral Details
    `status`                ENUM('pending', 'approved', 'deferred') NOT NULL DEFAULT 'pending',
    `reviewed_by`           INT UNSIGNED    DEFAULT NULL,
    `reviewed_at`           DATETIME        DEFAULT NULL,

    `total_units`           DECIMAL(6,2)    NOT NULL DEFAULT 0.00,
    `tuition_per_unit`      DECIMAL(10,2)   NOT NULL DEFAULT 150.00,
    `misc_fee`              DECIMAL(10,2)   NOT NULL DEFAULT 1200.00,
    `total_amount`          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `payment_instructions`  TEXT            DEFAULT NULL,
    `approved_at`           DATETIME        DEFAULT NULL,

    `missing_requirements`  TEXT            DEFAULT NULL,
    `deferral_reason`       TEXT            DEFAULT NULL,
    `deferred_at`           DATETIME        DEFAULT NULL,

    `created_at`            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY `uniq_reference_no` (`reference_no`),
    UNIQUE KEY `uniq_receipt_no` (`receipt_no`),
    INDEX `idx_status_created` (`status`, `created_at`),
    INDEX `idx_email_ref` (`email`, `reference_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores prospective student enrollment applications, registrar receipts, and deferral details';
