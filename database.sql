-- ============================================================
-- EduBengal Science Fair Platform - Database Setup
-- Database: science_fair_edu
-- Import via phpMyAdmin on XAMPP localhost
-- ============================================================

CREATE DATABASE IF NOT EXISTS `science_fair_edu`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `science_fair_edu`;

-- ------------------------------------------------------------
-- Classes Table (Class 6 to 10)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `classes`;

CREATE TABLE `classes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `class_name` VARCHAR(50) NOT NULL,
    `class_name_bn` VARCHAR(100) NOT NULL,
    `class_number` TINYINT UNSIGNED NOT NULL,
    `description` TEXT NULL,
    `icon` VARCHAR(50) DEFAULT 'bi-mortarboard',
    `color_theme` VARCHAR(20) DEFAULT '#0d6e4f',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_class_number` (`class_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subjects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `class_id` INT UNSIGNED NOT NULL,
    `subject_name` VARCHAR(150) NOT NULL,
    `subject_name_bn` VARCHAR(150) NOT NULL,
    `icon` VARCHAR(50) DEFAULT 'bi-book',
    `sort_order` TINYINT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_class_id` (`class_id`),
    CONSTRAINT `fk_subjects_class` FOREIGN KEY (`class_id`)
        REFERENCES `classes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Insert Classes (6-10)
-- ------------------------------------------------------------
INSERT INTO `classes` (`class_name`, `class_name_bn`, `class_number`, `description`, `icon`, `color_theme`) VALUES
('Class 6', '৬ষ্ঠ শ্রেণী', 6, 'NCTB Class 6 curriculum - Foundation year of secondary education', 'bi-6-circle', '#0d6e4f'),
('Class 7', '৭ম শ্রেণী', 7, 'NCTB Class 7 curriculum - Building core academic skills', 'bi-7-circle', '#1565c0'),
('Class 8', '৮ম শ্রেণী', 8, 'NCTB Class 8 curriculum - Junior Certificate preparation', 'bi-8-circle', '#00838f'),
('Class 9', '৯ম শ্রেণী', 9, 'NCTB Class 9 curriculum - SSC preparation begins', 'bi-9-circle', '#6a1b9a'),
('Class 10', '১০ম শ্রেণী', 10, 'NCTB Class 10 curriculum - SSC examination year', 'bi-10-circle', '#c62828');

-- ------------------------------------------------------------
-- NCTB Standard Subjects per Class
-- ------------------------------------------------------------

-- Class 6 Subjects
INSERT INTO `subjects` (`class_id`, `subject_name`, `subject_name_bn`, `icon`, `sort_order`) VALUES
(1, 'Bangla', 'বাংলা', 'bi-translate', 1),
(1, 'English For Today', 'ইংরেজি', 'bi-globe2', 2),
(1, 'Mathematics', 'গণিত', 'bi-calculator', 3),
(1, 'Science', 'বিজ্ঞান', 'bi-flask', 4),
(1, 'Bangladesh and Global Studies', 'বাংলাদেশ ও বিশ্বপরিচয়', 'bi-map', 5),
(1, 'Islam and Moral Education', 'ইসলাম ও নৈতিক শিক্ষা', 'bi-heart', 6),
(1, 'Information and Communication Technology', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'bi-laptop', 7),
(1, 'Physical Education and Health', 'শারীরিক শিক্ষা ও স্বাস্থ্য', 'bi-person-arms-up', 8);

-- Class 7 Subjects
INSERT INTO `subjects` (`class_id`, `subject_name`, `subject_name_bn`, `icon`, `sort_order`) VALUES
(2, 'Bangla', 'বাংলা', 'bi-translate', 1),
(2, 'English For Today', 'ইংরেজি', 'bi-globe2', 2),
(2, 'Mathematics', 'গণিত', 'bi-calculator', 3),
(2, 'Science', 'বিজ্ঞান', 'bi-flask', 4),
(2, 'Bangladesh and Global Studies', 'বাংলাদেশ ও বিশ্বপরিচয়', 'bi-map', 5),
(2, 'Islam and Moral Education', 'ইসলাম ও নৈতিক শিক্ষা', 'bi-heart', 6),
(2, 'Information and Communication Technology', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'bi-laptop', 7),
(2, 'Physical Education and Health', 'শারীরিক শিক্ষা ও স্বাস্থ্য', 'bi-person-arms-up', 8),
(2, 'Agriculture Studies', 'কৃষি শিক্ষা', 'bi-flower1', 9);

-- Class 8 Subjects
INSERT INTO `subjects` (`class_id`, `subject_name`, `subject_name_bn`, `icon`, `sort_order`) VALUES
(3, 'Bangla', 'বাংলা', 'bi-translate', 1),
(3, 'English For Today', 'ইংরেজি', 'bi-globe2', 2),
(3, 'Mathematics', 'গণিত', 'bi-calculator', 3),
(3, 'Science', 'বিজ্ঞান', 'bi-flask', 4),
(3, 'Bangladesh and Global Studies', 'বাংলাদেশ ও বিশ্বপরিচয়', 'bi-map', 5),
(3, 'Islam and Moral Education', 'ইসলাম ও নৈতিক শিক্ষা', 'bi-heart', 6),
(3, 'Information and Communication Technology', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'bi-laptop', 7),
(3, 'Physical Education and Health', 'শারীরিক শিক্ষা ও স্বাস্থ্য', 'bi-person-arms-up', 8),
(3, 'Work and Life Oriented Education', 'কর্ম ও জীবনমুখী শিক্ষা', 'bi-tools', 9);

-- Class 9 Subjects (Science Group focus + common)
INSERT INTO `subjects` (`class_id`, `subject_name`, `subject_name_bn`, `icon`, `sort_order`) VALUES
(4, 'Bangla', 'বাংলা', 'bi-translate', 1),
(4, 'English For Today', 'ইংরেজি', 'bi-globe2', 2),
(4, 'Mathematics', 'উচ্চতর গণিত', 'bi-calculator', 3),
(4, 'Physics', 'পদার্থবিজ্ঞান', 'bi-lightning', 4),
(4, 'Chemistry', 'রসায়ন', 'bi-droplet', 5),
(4, 'Biology', 'জীববিজ্ঞান', 'bi-heart-pulse', 6),
(4, 'Bangladesh and Global Studies', 'বাংলাদেশ ও বিশ্বপরিচয়', 'bi-map', 7),
(4, 'Information and Communication Technology', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'bi-laptop', 8);

-- Class 10 Subjects (SSC Science Group)
INSERT INTO `subjects` (`class_id`, `subject_name`, `subject_name_bn`, `icon`, `sort_order`) VALUES
(5, 'Bangla', 'বাংলা', 'bi-translate', 1),
(5, 'English For Today', 'ইংরেজি', 'bi-globe2', 2),
(5, 'Mathematics', 'উচ্চতর গণিত', 'bi-calculator', 3),
(5, 'Physics', 'পদার্থবিজ্ঞান', 'bi-lightning', 4),
(5, 'Chemistry', 'রসায়ন', 'bi-droplet', 5),
(5, 'Biology', 'জীববিজ্ঞান', 'bi-heart-pulse', 6),
(5, 'Bangladesh and Global Studies', 'বাংলাদেশ ও বিশ্বপরিচয়', 'bi-map', 7),
(5, 'Information and Communication Technology', 'তথ্য ও যোগাযোগ প্রযুক্তি', 'bi-laptop', 8);
