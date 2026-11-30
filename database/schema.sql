-- ========================================================
-- مؤسسة مدار الأرض للتخليص الجمركي والخدمات اللوجستية
-- Database Schema for Hostinger MySQL / MariaDB
-- UTF-8 Unicode (utf8mb4) & InnoDB Engine
-- ========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Table: users (Staff & Administrators)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'staff',
  `permissions` TEXT DEFAULT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_role` (`role`),
  INDEX `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: clients (Shippers / Importers / Consignees)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clients` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `company_name` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL UNIQUE,
  `email` VARCHAR(100) DEFAULT NULL,
  `cr_number` VARCHAR(50) DEFAULT NULL,
  `tax_number` VARCHAR(50) DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_clients_phone` (`phone`),
  INDEX `idx_clients_cr` (`cr_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: quotes (Price Inquiries / RFQs)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quotes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `reference_no` VARCHAR(30) NOT NULL UNIQUE,
  `client_name` VARCHAR(150) NOT NULL,
  `company_name` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `service_type` VARCHAR(50) NOT NULL,
  `port_name` VARCHAR(100) DEFAULT NULL,
  `shipment_details` TEXT NOT NULL,
  `status` ENUM('new', 'under_review', 'quoted', 'converted', 'rejected') NOT NULL DEFAULT 'new',
  `converted_shipment_id` INT UNSIGNED DEFAULT NULL,
  `attachment_path` VARCHAR(255) DEFAULT NULL,
  `attachment_name` VARCHAR(255) DEFAULT NULL,
  `admin_notes` TEXT DEFAULT NULL,
  `admin_reply` TEXT DEFAULT NULL,
  `reply_date` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_quotes_ref` (`reference_no`),
  INDEX `idx_quotes_phone` (`phone`),
  INDEX `idx_quotes_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: shipments (Customs Declarations & Shipments)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `shipments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `tracking_no` VARCHAR(30) NOT NULL UNIQUE,
  `client_id` INT UNSIGNED NOT NULL,
  `quote_id` INT UNSIGNED DEFAULT NULL,
  `service_type` VARCHAR(50) NOT NULL,
  `service_label` VARCHAR(100) NOT NULL,
  `origin` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `port_id` VARCHAR(100) NOT NULL,
  `port_name` VARCHAR(150) NOT NULL,
  `bl_number` VARCHAR(50) DEFAULT NULL,
  `customs_declaration_no` VARCHAR(50) DEFAULT NULL,
  `customs_track` ENUM('green', 'yellow', 'red') NOT NULL DEFAULT 'green',
  `status` ENUM('registered', 'docs_review', 'customs_inspection', 'fees_payment', 'final_clearance', 'delivered', 'on_hold') NOT NULL DEFAULT 'registered',
  `status_label` VARCHAR(100) NOT NULL DEFAULT 'تحت الإجراء',
  `current_stage_label` VARCHAR(150) NOT NULL,
  `current_stage_note` VARCHAR(255) DEFAULT NULL,
  `action_required_for_client` TINYINT(1) NOT NULL DEFAULT 0,
  `action_required_title` VARCHAR(255) DEFAULT NULL,
  `action_required_desc` TEXT DEFAULT NULL,
  `assigned_staff_id` INT UNSIGNED DEFAULT NULL,
  `assigned_agent_name` VARCHAR(100) DEFAULT NULL,
  `assigned_agent_location` VARCHAR(100) DEFAULT NULL,
  `containers_count` INT UNSIGNED NOT NULL DEFAULT 1,
  `packages_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `weight_kg` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_shipments_tracking` (`tracking_no`),
  INDEX `idx_shipments_client` (`client_id`),
  INDEX `idx_shipments_bl` (`bl_number`),
  INDEX `idx_shipments_declaration` (`customs_declaration_no`),
  INDEX `idx_shipments_status` (`status`),
  INDEX `idx_shipments_track` (`customs_track`),
  CONSTRAINT `fk_shipments_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_shipments_quote` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_shipments_staff` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add foreign key back to quotes for converted_shipment_id
ALTER TABLE `quotes`
  ADD CONSTRAINT `fk_quotes_shipment` FOREIGN KEY (`converted_shipment_id`) REFERENCES `shipments` (`id`) ON DELETE SET NULL;

-- --------------------------------------------------------
-- Table: shipment_timeline (Audit trail & Client Updates)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `shipment_timeline` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `shipment_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `status_code` VARCHAR(50) DEFAULT NULL,
  `is_client_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `is_internal_note` TINYINT(1) NOT NULL DEFAULT 0,
  `created_by_user_id` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_timeline_shipment` (`shipment_id`),
  INDEX `idx_timeline_visible` (`is_client_visible`),
  CONSTRAINT `fk_timeline_shipment` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_timeline_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: shipment_documents (Required & Attached Files)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `shipment_documents` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `shipment_id` INT UNSIGNED NOT NULL,
  `document_name` VARCHAR(150) NOT NULL,
  `document_type` VARCHAR(50) NOT NULL,
  `is_required` TINYINT(1) NOT NULL DEFAULT 1,
  `status` ENUM('missing', 'submitted', 'approved', 'rejected') NOT NULL DEFAULT 'missing',
  `rejection_reason` TEXT DEFAULT NULL,
  `file_path` VARCHAR(255) DEFAULT NULL,
  `file_name` VARCHAR(255) DEFAULT NULL,
  `file_size` INT UNSIGNED DEFAULT NULL,
  `mime_type` VARCHAR(100) DEFAULT NULL,
  `uploaded_at` DATETIME DEFAULT NULL,
  `uploaded_by_type` ENUM('client', 'staff') DEFAULT 'client',
  `reviewed_by_user_id` INT UNSIGNED DEFAULT NULL,
  `reviewed_at` DATETIME DEFAULT NULL,
  `version` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_documents_shipment` (`shipment_id`),
  INDEX `idx_documents_status` (`status`),
  CONSTRAINT `fk_documents_shipment` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_documents_reviewer` FOREIGN KEY (`reviewed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: document_history (Version control for uploaded docs)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `document_history` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `shipment_document_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL,
  `mime_type` VARCHAR(100) NOT NULL,
  `version` INT UNSIGNED NOT NULL,
  `uploaded_by_type` ENUM('client', 'staff') NOT NULL DEFAULT 'client',
  `uploaded_by_id` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_dochist_doc` (`shipment_document_id`),
  CONSTRAINT `fk_dochist_doc` FOREIGN KEY (`shipment_document_id`) REFERENCES `shipment_documents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: otp_codes (Phone verification & 2FA)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `otp_codes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `phone` VARCHAR(20) NOT NULL,
  `code` VARCHAR(10) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `is_used` TINYINT(1) NOT NULL DEFAULT 0,
  `attempts` INT UNSIGNED NOT NULL DEFAULT 0,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_otp_phone` (`phone`),
  INDEX `idx_otp_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: articles (Blog & Customs Knowledge Base)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `category` VARCHAR(100) NOT NULL DEFAULT 'إرشادات جمركية',
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `author_name` VARCHAR(100) NOT NULL DEFAULT 'فريق خبراء مدار الأرض',
  `read_time_minutes` INT UNSIGNED NOT NULL DEFAULT 5,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT DEFAULT NULL,
  `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_articles_slug` (`slug`),
  INDEX `idx_articles_published` (`is_published`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: site_settings (Institutional Info & Config)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` LONGTEXT DEFAULT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: audit_logs (Operational Activity & Security Log)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(50) NOT NULL,
  `entity_id` INT UNSIGNED DEFAULT NULL,
  `details` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_audit_user` (`user_id`),
  INDEX `idx_audit_action` (`action`),
  INDEX `idx_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- جدول الخدمات اللوجستية والجمركية (Services)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `title_ar` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) NULL,
    `tag_ar` VARCHAR(100) NULL,
    `tag_en` VARCHAR(100) NULL,
    `short_desc_ar` TEXT NULL,
    `short_desc_en` TEXT NULL,
    `full_desc_ar` LONGTEXT NULL,
    `full_desc_en` LONGTEXT NULL,
    `image_url` VARCHAR(255) NULL,
    `icon` VARCHAR(100) DEFAULT 'local_shipping',
    `badge_text` VARCHAR(100) NULL,
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_services_active` (`is_active`),
    INDEX `idx_services_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Seed Initial Services
-- -------------------------------------------------------------
INSERT INTO `services` (`id`, `slug`, `title_ar`, `title_en`, `tag_ar`, `tag_en`, `short_desc_ar`, `short_desc_en`, `image_url`, `icon`, `badge_text`, `sort_order`, `is_active`) VALUES
(1, 'sea-air-imports', 'تخليص الواردات البحرية والجوية', 'Sea & Air Import Clearance', 'موانئ ومطارات', 'Ports & Airports', 'إنهاء الفسح الجمركي السريع للحاويات الكاملة (FCL) والشحنات المجزأة (LCL) عبر كافة موانئ المملكة خلال 24-48 ساعة كحد أقصى مع الربط المسبق بمنصة فسح.', 'Rapid customs clearance for FCL and LCL shipments across all major Saudi ports within 24-48 hours with direct FASAH integration.', 'images/services/sea_air_imports.jpg', 'directions_boat', '24-48 ساعة', 1, 1),
(2, 'exports-cargo', 'تخليص الصادرات الوطنية', 'National Export Clearance', 'دعم الصادرات', 'Saudi Exports', 'دعم المصانع والشركات السعودية في تجهيز مستندات التصدير، وتوثيق شهادات المنشأ، وتيسير خروج الشحنات دون معوقات لوجستية.', 'Dedicated support for Saudi manufacturers and exporters handling Certificates of Origin, export documentation, and smooth cross-border departure.', 'images/services/exports_cargo.jpg', 'flight_takeoff', 'مسار تصدير سريع', 2, 1),
(3, 'saber-sfda', 'مطابقة منصة سابر وهيئة الغذاء والدواء', 'SABER & SFDA Compliance', 'شهادات ومطابقة', 'Certificates & SABER', 'إصدار شهادات المطابقة للمنتجات (PCoC / SCoC) عبر منصة سابر، وتسجيل المستحضرات والأغذية والمستلزمات الطبية بهيئة الغذاء والدواء (SFDA).', 'Issuing Product & Shipment Conformity Certificates via SABER, and registering food, cosmetics, and medical supplies with SFDA.', 'images/services/saber_sfda.jpg', 'verified', 'امتثال معتمد 100%', 3, 1),
(4, 'transit-freezones', 'خدمات الترانزيت والمناطق الحرة', 'Transit & Free Zones Services', 'إيداع وترانزيت', 'Transit & Bonded', 'تنظيم عبور البضائع (الترانزيت) عبر المنافذ الحدودية، وتخزين الشحنات بمستودعات الإيداع الجمركي مع تعليق الرسوم الجمركية نظامياً.', 'Seamless transit management between regional borders, duty suspension, and bonded warehouse storage across bonded zones.', 'images/services/transit_freezones.jpg', 'swap_horiz', 'ترانزيت حدودي موثوق', 4, 1),
(5, 'hs_code_consulting', 'الاستشارات الجمركية وبنود التعريفة (HS Code)', 'Customs Tariff & HS Code Consulting', 'استشارات متقدمة', 'Advisory & HS Code', 'تحديد البند الجمركي الصحيح بدقة بالغة لتفادي فروقات الرسوم والغرامات، وتطبيق الإعفاءات الصناعية واتفاقيات التجارة الحرة بحرفية.', 'Accurate HS code tariff classification to avoid penalty disputes, maximizing industrial exemptions and GCC free-trade advantages.', 'images/services/hs_code_consulting.jpg', 'policy', 'حماية من الغرامات', 5, 1)
ON DUPLICATE KEY UPDATE `title_ar` = VALUES(`title_ar`);

SET FOREIGN_KEY_CHECKS = 1;
