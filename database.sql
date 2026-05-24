-- AMSAD Travel Agency And Tours Ltd - Database Schema
-- Compatible with MySQL 5.7+
-- Import this file via phpMyAdmin or mysql command

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Create database (uncomment if needed)
-- CREATE DATABASE IF NOT EXISTS amsad_travel DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE amsad_travel;

-- ============================================
-- TABLE: admin_users
-- ============================================
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account (password: Admin@123)
-- Change this password after first login
INSERT INTO `admin_users` (`username`, `password`, `email`, `full_name`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@amsadtravel.com', 'AMSAD Administrator');

-- ============================================
-- TABLE: airlines
-- ============================================
DROP TABLE IF EXISTS `airlines`;
CREATE TABLE `airlines` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: Local Airlines
INSERT INTO `airlines` (`name`, `code`) VALUES
('Umza Air', 'UMZ'),
('Rano Air', 'RAN'),
('Max Air', 'MXA'),
('Binani Air', 'BIN'),
('ValueJet', 'VJT'),
('United Nigeria Airlines', 'UNA'),
('Ibom Air', 'IBO'),
('Green Africa Airways', 'GAW'),
('Arik Air', 'ARA'),
('Aero Contractors', 'AER'),
('Air Peace', 'APC'),
('NG Eagle', 'NGE');

-- ============================================
-- TABLE: local_routes
-- ============================================
DROP TABLE IF EXISTS `local_routes`;
CREATE TABLE `local_routes` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_code` varchar(20) NOT NULL,
  `origin` varchar(50) NOT NULL,
  `destination` varchar(50) NOT NULL,
  `price_economy` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price_business` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `route_code` (`route_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: Local Flight Routes
INSERT INTO `local_routes` (`route_code`, `origin`, `destination`, `price_economy`, `price_business`, `duration`) VALUES
('ABV-YOL', 'Abuja', 'Yola', 45000.00, 85000.00, '1h 15m'),
('YOL-ABV', 'Yola', 'Abuja', 45000.00, 85000.00, '1h 15m'),
('ABV-LOS', 'Abuja', 'Lagos', 55000.00, 105000.00, '1h 10m'),
('LOS-ABV', 'Lagos', 'Abuja', 55000.00, 105000.00, '1h 10m'),
('ABV-ILR', 'Abuja', 'Ilorin', 42000.00, 78000.00, '55m'),
('ILR-ABV', 'Ilorin', 'Abuja', 42000.00, 78000.00, '55m'),
('ABV-KAN', 'Abuja', 'Kano', 48000.00, 92000.00, '1h 05m'),
('KAN-ABV', 'Kano', 'Abuja', 48000.00, 92000.00, '1h 05m'),
('SKO-ABV', 'Sokoto', 'Abuja', 52000.00, 98000.00, '1h 20m'),
('SKO-KAN', 'Sokoto', 'Kano', 38000.00, 72000.00, '50m'),
('KAN-SKO', 'Kano', 'Sokoto', 38000.00, 72000.00, '50m'),
('KAD-LOS', 'Kaduna', 'Lagos', 58000.00, 110000.00, '1h 15m'),
('LOS-KAD', 'Lagos', 'Kaduna', 58000.00, 110000.00, '1h 15m'),
('KAN-LOS', 'Kano', 'Lagos', 62000.00, 115000.00, '1h 25m'),
('LOS-KAN', 'Lagos', 'Kano', 62000.00, 115000.00, '1h 25m'),
('ABV-BAUCHI', 'Abuja', 'Bauchi', 40000.00, 75000.00, '50m'),
('BAUCHI-ABV', 'Bauchi', 'Abuja', 40000.00, 75000.00, '50m'),
('ABV-KAT', 'Abuja', 'Katsina', 50000.00, 95000.00, '1h 10m'),
('KAT-ABV', 'Katsina', 'Abuja', 50000.00, 95000.00, '1h 10m'),
('NBK-ABV', 'New Bussa', 'Abuja', 55000.00, 102000.00, '1h 20m'),
('ABV-NBK', 'Abuja', 'New Bussa', 55000.00, 102000.00, '1h 20m');

-- ============================================
-- TABLE: local_bookings
-- ============================================
DROP TABLE IF EXISTS `local_bookings`;
CREATE TABLE `local_bookings` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `route_id` int(11) UNSIGNED NOT NULL,
  `airline_id` int(11) UNSIGNED NOT NULL,
  `travel_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `passengers` int(11) NOT NULL DEFAULT 1,
  `class_type` enum('economy','business') NOT NULL DEFAULT 'economy',
  `total_amount` decimal(10,2) NOT NULL,
  `special_requests` text,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`),
  KEY `route_id` (`route_id`),
  KEY `airline_id` (`airline_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: international_bookings
-- ============================================
DROP TABLE IF EXISTS `international_bookings`;
CREATE TABLE `international_bookings` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `from_city` varchar(50) NOT NULL,
  `to_city` varchar(50) NOT NULL,
  `departure_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `passengers` int(11) NOT NULL DEFAULT 1,
  `class_type` enum('economy','business','first') NOT NULL DEFAULT 'economy',
  `airline_preference` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: visa_applications
-- ============================================
DROP TABLE IF EXISTS `visa_applications`;
CREATE TABLE `visa_applications` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_ref` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `passport_number` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `visa_type` varchar(50) NOT NULL,
  `travel_date` date NOT NULL,
  `status` enum('pending','processing','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_ref` (`application_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: hajj_umrah_applications
-- ============================================
DROP TABLE IF EXISTS `hajj_umrah_applications`;
CREATE TABLE `hajj_umrah_applications` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_ref` varchar(20) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `othername` varchar(50) DEFAULT NULL,
  `gender` enum('male','female') NOT NULL,
  `state_of_origin` varchar(50) NOT NULL,
  `departure_state` varchar(50) NOT NULL,
  `passport_number` varchar(50) NOT NULL,
  `nin_number` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `package_type` enum('hajj','umrah','ramadan') NOT NULL,
  `departure_date` date NOT NULL,
  `return_date` date NOT NULL,
  `airline` varchar(100) DEFAULT NULL,
  `passport_photo` varchar(255) DEFAULT NULL,
  `passport_id` varchar(255) DEFAULT NULL,
  `nin_slip` varchar(255) DEFAULT NULL,
  `status` enum('pending','processing','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_ref` (`application_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: contact_messages
-- ============================================
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: visa_types
-- ============================================
DROP TABLE IF EXISTS `visa_types`;
CREATE TABLE `visa_types` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `processing_time` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `requirements` text,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: Visa Types
INSERT INTO `visa_types` (`name`, `processing_time`, `price`, `requirements`) VALUES
('Egypt Visa', '5-7 working days', 45000.00, 'Valid passport, Passport photo, Hotel booking, Return flight ticket'),
('Dubai Visa', '3-5 working days', 65000.00, 'Valid passport, Passport photo, UAE application form'),
('China Visa', '4-6 working days', 55000.00, 'Valid passport, Passport photo, Invitation letter, Bank statement'),
('Saudi Visa', '5-7 working days', 75000.00, 'Valid passport, Passport photo, Vaccination certificate'),
('India Visa', '3-5 working days', 40000.00, 'Valid passport, Passport photo, Online application form'),
('Oman Visa', '4-6 working days', 60000.00, 'Valid passport, Passport photo, Hotel reservation'),
('Qatar Visa', '3-5 working days', 50000.00, 'Valid passport, Passport photo, Sponsor ID');

SET FOREIGN_KEY_CHECKS = 1;
