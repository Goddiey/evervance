CREATE TABLE IF NOT EXISTS `legal_pages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(60) NOT NULL,
    `title` VARCHAR(191) NOT NULL,
    `summary` TEXT DEFAULT NULL,
    `content` LONGTEXT NOT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `updated_by` VARCHAR(191) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_legal_pages_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `legal_page_activity` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `legal_page_id` INT UNSIGNED NOT NULL,
    `action` VARCHAR(40) NOT NULL,
    `field_changes` LONGTEXT DEFAULT NULL,
    `performed_by` VARCHAR(191) NOT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_legal_activity_page_created` (`legal_page_id`, `created_at`),
    CONSTRAINT `fk_legal_activity_page` FOREIGN KEY (`legal_page_id`) REFERENCES `legal_pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `legal_pages` (`slug`, `title`, `summary`, `content`, `updated_by`) VALUES
('privacy-policy', 'Privacy Policy', 'How Evervance Company Limited collects, uses and protects information provided through this website and our logistics operations.', '1. Information we collect\nWe collect information you provide when requesting a quotation or contacting our operations team, including your name, company, telephone number, email address, cargo information, origin, destination and requested dates. We may also collect basic technical records needed to secure and operate this website.\n\n2. How we use information\nWe use this information to assess transport requirements, prepare quotations, coordinate logistics services, communicate operational updates, maintain business records, comply with legal obligations and improve our services.\n\n3. Information sharing\nWe may share relevant information with authorised employees, vetted transport partners, customs or regulatory authorities, technology providers and professional advisers where necessary to deliver services or comply with law. We do not sell personal information.\n\n4. Data security and retention\nWe apply reasonable organisational and technical controls to protect information. Records are retained only for operational, contractual, legal and accounting requirements. No internet service can guarantee absolute security.\n\n5. Your choices and rights\nYou may request access to, correction of or deletion of personal information, subject to applicable law and legitimate record-retention obligations.\n\n6. Cookies and external services\nThe website may use essential session cookies. Interactive maps may load resources from HERE map and routing services, which operate under their own terms and privacy policies.\n\n7. Contact\nQuestions or requests concerning this policy should be directed to Evervance Company Limited using the contact details published on this website.\n\n8. Policy updates\nWe may revise this policy when our services, systems or legal obligations change. The latest version and revision date will be published on this page.', 'system'),
('terms-of-service', 'Terms of Service', 'The conditions governing use of the Evervance website, quotation requests and transport service enquiries.', '1. Website purpose\nThis website provides general information about Evervance Company Limited and allows prospective customers to submit transport quotation requests. Website content is informational and does not by itself create a transport contract.\n\n2. Quotation requests\nA submitted request is an invitation for Evervance to assess an assignment. Prices, schedules, routes and vehicle availability remain subject to written confirmation. A reference number confirms receipt only.\n\n3. Service acceptance\nFinal acceptance depends on cargo type, lawful status, dimensions and weight, equipment availability, route and border conditions, documentation, insurance requirements, credit approval and commercial agreement.\n\n4. Customer responsibilities\nCustomers must provide accurate cargo, packaging, weight, dimension, origin, destination and documentation information. Customers remain responsible for lawful cargo ownership, accurate declarations and timely provision of required documents unless otherwise agreed in writing.\n\n5. Indicative routes and timing\nMaps, transit estimates and corridor descriptions are indicative planning information. Actual routes and delivery times may change because of road conditions, border processes, weather, safety restrictions, regulatory directions or other operational circumstances.\n\n6. Intellectual property\nThe Evervance name, logo, website design and original content may not be reproduced or used commercially without written permission. Third-party map data and services remain subject to their respective licences.\n\n7. Availability and liability\nWe aim to keep the website accurate and available but do not guarantee uninterrupted access. To the extent permitted by law, Evervance is not liable for decisions made solely from general website information or temporary website unavailability. Contractual liability for confirmed transport services is governed by the applicable written agreement.\n\n8. Acceptable use\nYou must not misuse the website, submit unlawful or misleading information, attempt unauthorised access, interfere with operation or introduce harmful code.\n\n9. Governing terms\nConfirmed transport assignments may include additional quotations, service orders and conditions. Where they conflict with this website, the signed or formally accepted commercial documents take precedence.\n\n10. Changes and contact\nWe may update these terms periodically. Questions should be directed to Evervance Company Limited through the contact details published on this website.', 'system')
ON DUPLICATE KEY UPDATE `slug` = VALUES(`slug`);
