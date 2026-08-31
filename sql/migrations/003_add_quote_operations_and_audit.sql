ALTER TABLE `quotes`
    ADD COLUMN `priority` VARCHAR(20) NOT NULL DEFAULT 'normal' AFTER `status`,
    ADD COLUMN `assigned_to` VARCHAR(191) DEFAULT NULL AFTER `priority`,
    ADD COLUMN `quoted_amount` DECIMAL(15,2) DEFAULT NULL AFTER `assigned_to`,
    ADD COLUMN `quoted_currency` CHAR(3) NOT NULL DEFAULT 'TZS' AFTER `quoted_amount`,
    ADD COLUMN `internal_notes` TEXT DEFAULT NULL AFTER `quoted_currency`,
    ADD COLUMN `status_changed_at` DATETIME DEFAULT NULL AFTER `internal_notes`,
    ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
    ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`,
    ADD KEY `idx_quotes_priority` (`priority`),
    ADD KEY `idx_quotes_assigned_to` (`assigned_to`),
    ADD KEY `idx_quotes_deleted_created` (`deleted_at`, `created_at`);

CREATE TABLE IF NOT EXISTS `quote_activity` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `quote_id` INT UNSIGNED NOT NULL,
    `action` VARCHAR(60) NOT NULL,
    `field_changes` LONGTEXT DEFAULT NULL,
    `performed_by` VARCHAR(191) NOT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_quote_created` (`quote_id`, `created_at`),
    CONSTRAINT `fk_quote_activity_quote` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
