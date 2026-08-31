CREATE TABLE IF NOT EXISTS `site_settings_activity` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `old_value` TEXT DEFAULT NULL,
    `new_value` TEXT DEFAULT NULL,
    `performed_by` VARCHAR(191) NOT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_settings_activity_created` (`created_at`),
    KEY `idx_settings_activity_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quote_activity` (`quote_id`, `action`, `field_changes`, `performed_by`, `created_at`)
SELECT q.id, 'imported', '{"source":{"old":null,"new":"pre-audit record"}}', 'system', q.created_at
FROM `quotes` q
WHERE NOT EXISTS (SELECT 1 FROM `quote_activity` a WHERE a.quote_id = q.id);
