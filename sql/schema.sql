

CREATE TABLE IF NOT EXISTS `quotes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_name` VARCHAR(191) NOT NULL,
    `contact_person` VARCHAR(191) NOT NULL,
    `telephone` VARCHAR(80) NOT NULL,
    `email` VARCHAR(191) NOT NULL,
    `cargo_description` TEXT NOT NULL,
    `cargo_weight` VARCHAR(80) DEFAULT '',
    `cargo_dimensions` VARCHAR(80) DEFAULT '',
    `packaging` VARCHAR(80) DEFAULT '',
    `loading_location` VARCHAR(191) NOT NULL,
    `delivery_destination` VARCHAR(191) NOT NULL,
    `preferred_loading_date` DATE DEFAULT NULL,
    `required_delivery_date` DATE DEFAULT NULL,
    `customs_status` VARCHAR(120) DEFAULT '',
    `special_handling` TEXT DEFAULT NULL,
    `status` VARCHAR(40) NOT NULL DEFAULT 'new',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status_created` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
