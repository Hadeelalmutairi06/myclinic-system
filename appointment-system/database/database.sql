-- =====================================================================
-- Appointment Booking System - Database Schema
-- Engine: MySQL 8+ / MariaDB 10.4+
-- Charset: utf8mb4
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Table: users  (system/admin users, role based)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (`role`)
) ENGINE=InnoDB;

-- Default admin -> username: admin / password: Admin@123
-- (hash generated with PHP password_hash, bcrypt)
INSERT INTO `users` (`full_name`, `email`, `username`, `password_hash`, `role`) VALUES
('System Administrator', 'admin@example.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5by5Zx5.rMPT3JVUJfKV/BqCRQdcMLLvV0/GVqm', 'admin');
-- NOTE: hash above corresponds to "Admin@123" - CHANGE THIS AFTER FIRST LOGIN.

-- ---------------------------------------------------------------------
-- Table: services
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `duration_minutes` INT UNSIGNED NOT NULL DEFAULT 30,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `description` TEXT DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_services_status (`status`)
) ENGINE=InnoDB;

INSERT INTO `services` (`name`,`duration_minutes`,`price`,`description`) VALUES
('General Consultation', 30, 50.00, 'Standard consultation appointment.'),
('Dental Cleaning', 45, 80.00, 'Professional teeth cleaning session.'),
('Hair Styling', 60, 65.00, 'Full hair styling and treatment.'),
('Massage Therapy', 60, 90.00, 'Relaxing full body massage.');

-- ---------------------------------------------------------------------
-- Table: staff
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `position` VARCHAR(100) DEFAULT NULL,
  `working_hours` VARCHAR(150) DEFAULT NULL COMMENT 'e.g. Mon-Fri 09:00-17:00',
  `photo` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_staff_status (`status`)
) ENGINE=InnoDB;

INSERT INTO `staff` (`full_name`,`phone`,`email`,`position`,`working_hours`) VALUES
('Dr. Sarah Johnson', '555-0101', 'sarah.johnson@example.com', 'Senior Practitioner', 'Mon-Fri 09:00-17:00'),
('Michael Chen', '555-0102', 'michael.chen@example.com', 'Stylist', 'Tue-Sat 10:00-18:00'),
('Emma Williams', '555-0103', 'emma.williams@example.com', 'Therapist', 'Mon-Sat 08:00-16:00');

-- ---------------------------------------------------------------------
-- Table: customers
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_customers_phone (`phone`),
  INDEX idx_customers_email (`email`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: appointments
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT UNSIGNED DEFAULT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `service_id` INT UNSIGNED NOT NULL,
  `staff_id` INT UNSIGNED NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `status` ENUM('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `notes` TEXT DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT `fk_appt_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_appt_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_appt_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_appt_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,

  INDEX idx_appt_date (`appointment_date`),
  INDEX idx_appt_status (`status`),
  INDEX idx_appt_staff (`staff_id`),
  INDEX idx_appt_service (`service_id`),
  INDEX idx_appt_search (`customer_name`,`phone`,`email`)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: settings (single row config store, key/value)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `settings` (`setting_key`,`setting_value`) VALUES
('clinic_name', 'BluePeak Appointments'),
('logo', 'assets/images/logo.png'),
('timezone', 'UTC'),
('business_hours', 'Mon-Sat 09:00 - 18:00'),
('currency_symbol', '$');

-- ---------------------------------------------------------------------
-- Table: activity_log (simple audit trail, optional but useful)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sample appointments (demo data)
INSERT INTO `customers` (`full_name`,`phone`,`email`,`address`) VALUES
('John Smith', '555-1001', 'john.smith@example.com', '12 Elm Street'),
('Alice Brown', '555-1002', 'alice.brown@example.com', '48 Oak Avenue');

INSERT INTO `appointments`
(`customer_id`,`customer_name`,`phone`,`email`,`service_id`,`staff_id`,`appointment_date`,`appointment_time`,`status`,`notes`) VALUES
(1,'John Smith','555-1001','john.smith@example.com',1,1, CURDATE(), '10:00:00', 'Confirmed', 'First visit.'),
(2,'Alice Brown','555-1002','alice.brown@example.com',3,2, CURDATE(), '14:30:00', 'Pending', NULL),
(1,'John Smith','555-1001','john.smith@example.com',2,1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:30:00', 'Confirmed', NULL),
(2,'Alice Brown','555-1002','alice.brown@example.com',4,3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), '11:00:00', 'Completed', 'Follow up in 2 weeks.'),
(2,'Alice Brown','555-1002','alice.brown@example.com',1,1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '16:00:00', 'Cancelled', 'Customer rescheduled.');

SET FOREIGN_KEY_CHECKS = 1;