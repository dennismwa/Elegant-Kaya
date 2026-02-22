-- Elegant Kaya Database Schema
-- Database: elegpzls_kaya
-- User: elegpzls_kaya

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Settings Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) DEFAULT 'Elegant Kaya',
  `site_tagline` varchar(255) DEFAULT 'Where Coastal Luxury Meets Fine Wine Culture',
  `primary_color` varchar(7) DEFAULT '#5C2C35',
  `secondary_color` varchar(7) DEFAULT '#C9A86A',
  `accent_color` varchar(7) DEFAULT '#00333E',
  `phone` varchar(50) DEFAULT '+1 (649) 347-9242',
  `email` varchar(255) DEFAULT 'info@elegantkaya.com',
  `address` text,
  `whatsapp_number` varchar(50) DEFAULT '+16493479242',
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `currency` varchar(3) DEFAULT 'USD',
  `timezone` varchar(50) DEFAULT 'Africa/Nairobi',
  `meta_title` varchar(70) DEFAULT 'Elegant Kaya - Luxury Villa & Wine Tours in Diani, Kenya',
  `meta_description` varchar(160) DEFAULT 'Experience coastal luxury at Elegant Kaya. Private villa rentals, curated wine tours, and intimate wine dinners in Diani Beach, Kenya.',
  `meta_keywords` text,
  `google_analytics_id` varchar(50) DEFAULT NULL,
  `maintenance_mode` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO `settings` (`id`, `site_name`, `site_tagline`, `address`) VALUES 
(1, 'Elegant Kaya', 'Where Coastal Luxury Meets Fine Wine Culture', 'Elegant Kaya, Diani, Kenya');

-- --------------------------------------------------------
-- Admins Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `email` varchar(255) NOT NULL UNIQUE,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','editor') DEFAULT 'admin',
  `permissions` text,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: Admin@123)
INSERT INTO `admins` (`username`, `email`, `full_name`, `password`, `role`) VALUES 
('admin', 'admin@elegantkaya.com', 'Admin User', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- --------------------------------------------------------
-- Bookings Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_type` enum('villa','wine_tour','wine_dinner') NOT NULL,
  `reference_id` varchar(20) NOT NULL UNIQUE,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `check_in_date` date DEFAULT NULL,
  `check_out_date` date DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `number_of_guests` int(11) DEFAULT 1,
  `special_requests` text,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `deposit_amount` decimal(10,2) DEFAULT 0.00,
  `paid_amount` decimal(10,2) DEFAULT 0.00,
  `balance_amount` decimal(10,2) DEFAULT 0.00,
  `currency` varchar(3) DEFAULT 'USD',
  `booking_status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `payment_status` enum('pending','deposit_paid','fully_paid','refunded') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reference` (`reference_id`),
  KEY `idx_status` (`booking_status`),
  KEY `idx_dates` (`check_in_date`, `check_out_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Leads Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `source` varchar(50) DEFAULT 'website',
  `lead_type` varchar(50) DEFAULT 'general',
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text,
  `status` enum('new','contacted','qualified','converted','closed') DEFAULT 'new',
  `assigned_to` int(11) DEFAULT NULL,
  `notes` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Newsletter Subscribers Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL UNIQUE,
  `source` varchar(50) DEFAULT 'website',
  `status` enum('active','unsubscribed') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `unsubscribed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Blog Posts Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `content` longtext,
  `excerpt` text,
  `category` varchar(50) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(70) DEFAULT NULL,
  `meta_description` varchar(160) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `views` int(11) DEFAULT 0,
  `author_id` int(11) DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Page Views Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `page_views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_url` varchar(255) NOT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `visit_date` date NOT NULL,
  `visit_count` int(11) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_page_date` (`page_url`, `visit_date`),
  KEY `idx_date` (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Activity Log Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin` (`admin_id`),
  KEY `idx_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Payment Credentials Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `payment_credentials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `payment_gateway` varchar(50) NOT NULL UNIQUE,
  `is_active` tinyint(1) DEFAULT 0,
  `is_test_mode` tinyint(1) DEFAULT 1,
  `credentials` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default payment gateways
INSERT INTO `payment_credentials` (`payment_gateway`, `is_active`, `is_test_mode`, `credentials`) VALUES 
('mpesa', 0, 1, '{}'),
('stripe', 0, 1, '{}'),
('paypal', 0, 1, '{}');

-- --------------------------------------------------------
-- Testimonials Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `title` varchar(100) DEFAULT 'Guest',
  `content` text NOT NULL,
  `rating` int(1) DEFAULT 5,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default testimonials
INSERT INTO `testimonials` (`name`, `title`, `content`, `rating`, `is_featured`) VALUES 
('Kevin T', 'Traveller', 'Stayed here for a short weekend trip and it was just what we needed. The rooms were comfortable, the place was easy to get around, and the staff were friendly. Definitely made our trip more relaxing.', 5, 1),
('Aisha K', 'Guest', 'We stayed here for three nights and honestly had a really good time. The place looks even better in person, very comfortable and well kept. Communication was smooth and we felt taken care of the whole time.', 5, 1),
('James M.', 'Guest', 'Booked a room while in Diani and ended up extending our stay. Everything worked as it should, the space was quiet, and the service was reliable. No stress at all, which is exactly what we wanted.', 5, 1),
('Fatima W', 'Guest', 'The villa was clean, spacious, and matched the photos. Staff were friendly and respectful of privacy. It felt like a good balance between comfort and calm, especially after long days out.', 5, 1),
('Daniel O', 'Traveller', 'We came as a group and stayed in one of the villas. Plenty of space, good setup, and no issues during our stay. Any small requests we had were handled quickly. Would stay again.', 5, 1),
('Sophia L', 'Guest', 'Simple, comfortable, and well run. The room was nice, the location worked well for us, and everything felt organized. It''s the kind of place you''re happy you booked.', 5, 1);

-- --------------------------------------------------------
-- Gallery Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(50) DEFAULT 'general',
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Payments Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'completed',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_booking` (`booking_id`),
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Villas Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `villas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `season_type` enum('low','high','peak') DEFAULT 'low',
  `description` text,
  `features` text,
  `bedrooms` int(11) DEFAULT 1,
  `bathrooms` int(11) DEFAULT 1,
  `max_guests` int(11) DEFAULT 2,
  `price_per_night` decimal(10,2) DEFAULT 0.00,
  `deposit_percentage` decimal(5,2) DEFAULT 30.00,
  `images` text,
  `amenities` text,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Villa Packages
INSERT INTO `villas` (`name`, `slug`, `season_type`, `description`, `features`, `bedrooms`, `bathrooms`, `max_guests`, `price_per_night`, `deposit_percentage`, `amenities`, `status`, `sort_order`) VALUES
('High Season Package', 'high-season', 'high', 'Experience the best of Diani during peak travel season. Perfect weather, pristine beaches, and our premium hospitality await you.', 'Most Popular - Premium Experience', 3, 3, 6, 350.00, 30.00, 'Private Pool\nWelcome Wine\nDaily Housekeeping\nConcierge Service\nFree WiFi\nFully Equipped Kitchen\nFree Parking\n24/7 Security', 'active', 1),
('Peak Season Package', 'peak-season', 'peak', 'Celebrate the holidays in ultimate luxury. Our most exclusive package includes everything you need for an unforgettable festive escape.', 'Ultimate Luxury - VIP Service', 3, 3, 6, 500.00, 30.00, 'VIP Service\nAirport Transfer\nPremium Wine Selection\nFestive Dining Experience\nPrivate Pool\nDaily Housekeeping\n24/7 Concierge\nFree WiFi', 'active', 2),
('Low Season Package', 'low-season', 'low', 'Discover the serene beauty of Diani at our most accessible rates. Fewer crowds, peaceful beaches, and the same exceptional experience.', 'Best Value - Serene Escape', 3, 3, 6, 250.00, 30.00, 'Private Pool\nDaily Housekeeping\nBeach Access\nFree WiFi\nFully Equipped Kitchen\nFree Parking\n24/7 Security\nFresh Linens', 'active', 3)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- --------------------------------------------------------
-- Wine Tours Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `wine_tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `description` text,
  `duration` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `deposit_percentage` decimal(5,2) DEFAULT 30.00,
  `max_participants` int(11) DEFAULT 10,
  `includes` text,
  `itinerary` text,
  `images` text,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Wine Dinners Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `wine_dinners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `description` text,
  `event_date` date DEFAULT NULL,
  `price_per_person` decimal(10,2) DEFAULT 0.00,
  `deposit_percentage` decimal(5,2) DEFAULT 30.00,
  `max_guests` int(11) DEFAULT 20,
  `menu` text,
  `wine_pairings` text,
  `images` text,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
