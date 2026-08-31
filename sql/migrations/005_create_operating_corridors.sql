CREATE TABLE IF NOT EXISTS `operating_corridors` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `route_key` VARCHAR(50) NOT NULL,
    `route_name` VARCHAR(100) NOT NULL,
    `coverage_description` TEXT NOT NULL,
    `origin_name` VARCHAR(100) NOT NULL DEFAULT 'Dar es Salaam',
    `destination_name` VARCHAR(100) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_operating_corridors_route_key` (`route_key`),
    KEY `idx_operating_corridors_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `operating_corridors` (`route_key`, `route_name`, `coverage_description`, `destination_name`, `display_order`) VALUES
('tz-drc', 'Tanzania–DRC Corridor', 'Transit freight through major border routes to agreed destinations in the Democratic Republic of Congo, including mining and commercial centres where operationally feasible.', 'Democratic Republic of Congo', 10),
('tz-zambia', 'Tanzania–Zambia Corridor', 'Cargo movement to Zambia and onward regional connections, subject to border and destination requirements.', 'Zambia', 20),
('tz-rwanda', 'Tanzania–Rwanda Corridor', 'Transport services to Rwanda through approved transit routes and border posts.', 'Rwanda', 30),
('tz-malawi', 'Tanzania–Malawi Corridor', 'Road-freight services from Tanzania to agreed destinations in Malawi.', 'Malawi', 40),
('domestic-tz', 'Domestic Tanzania', 'Port, inland depot, warehouse, factory, project-site and customer-premises movements across agreed locations.', 'Tanzania', 50)
ON DUPLICATE KEY UPDATE
    `route_name` = VALUES(`route_name`),
    `coverage_description` = VALUES(`coverage_description`),
    `destination_name` = VALUES(`destination_name`),
    `display_order` = VALUES(`display_order`);
