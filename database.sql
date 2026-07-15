-- PHP Boilerplate Database Schema
-- Simple, 3NF compliant

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

-- Table structure for table `roles`
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `name`) VALUES (1, 'admin'), (2, 'user');

-- --------------------------------------------------------

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `user_roles`
CREATE TABLE `user_roles` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  PRIMARY KEY (`user_id`, `role_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `activity_logs`
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `settings`
CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `sample_items` (Real Estate Properties)
CREATE TABLE `sample_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) DEFAULT 0.00,
  `location` varchar(100) DEFAULT NULL,
  `property_type` varchar(50) DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seeds for Properties
INSERT INTO `sample_items` (`name`, `description`, `price`, `location`, `property_type`, `image_url`) VALUES
('Modern Coastal Villa', 'A stunning villa with ocean views and modern amenities.', 18500000.00, 'Dar es Salaam', 'House', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'),
('Urban Sky Apartment', 'Contemporary living in the heart of Arusha.', 45000000.00, 'Arusha', 'Apartment', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&q=80&w=800'),
('Lakeside Retreat', 'Serene lakeside living with private dock access.', 62000000.00, 'Mwanza', 'House', 'https://images.unsplash.com/photo-1600585154340-be6199f3e2bf?auto=format&fit=crop&q=80&w=800'),
('Tropical White Villa', 'Exotic white villa surrounded by palm trees.', 75500000.00, 'Zanzibar', 'Villa', 'https://images.unsplash.com/photo-1600602886252-bc54c000c1e8?auto=format&fit=crop&q=80&w=800'),
('Dodoma Family Haven', 'Perfect family home with spacious backyard.', 32000000.00, 'Dodoma', 'House', 'https://images.unsplash.com/photo-1600566753331-52718919639c?auto=format&fit=crop&q=80&w=800'),
('Kilimanjaro Peak View', 'Luxury home with breathtaking views of the mountain.', 58000000.00, 'Kilimanjaro', 'House', 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&q=80&w=800');

-- --------------------------------------------------------

-- Default Seeding
-- Admin: admin / admin123
INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@cbe.ac.tz', '$2y$10$8kS2G0.3WbREvN7D1hHjD.8o9lFzN1Z5oYp3oG1k2jL5J5Q1rG7uG');

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (1, 1);

COMMIT;
