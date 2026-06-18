CREATE DATABASE IF NOT EXISTS `chowdown` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `chowdown`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(180) NOT NULL UNIQUE,
  `whatsapp` VARCHAR(40) NOT NULL,
  `password` CHAR(64) NOT NULL,
  `role` ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `staff` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `staff_id` VARCHAR(64) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `password` CHAR(64) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `item_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(180) NOT NULL,
  `category` ENUM('PROTEINS','FROZEN','CONDIMENTS','STAPLES') NOT NULL DEFAULT 'PROTEINS',
  `price` DECIMAL(8,2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `staff` (`staff_id`, `name`, `password`) VALUES
('CHOW_STAFF_ID', 'Admin Operator', 'd6f414682e3cbab84ad0f10b5a7eae503d9552b02f26bc70b83078e44c82da0d');

INSERT INTO `users` (`name`, `email`, `whatsapp`, `password`, `role`) VALUES
('Zinhle', 'zinhle@chowdown.co.za', '+27821234567', '50308972141c40b8f3f3c98ae5bf5950191523258727915d539c61f0c7441dbc', 'customer');

INSERT INTO `inventory` (`item_code`, `name`, `category`, `price`, `stock`) VALUES
('CD-0012', 'Boerewors Rolls (Bulk)', 'PROTEINS', 122.50, 46),
('CD-0018', 'Pre-Pack Frozen Wingz', 'FROZEN', 89.00, 22),
('CD-0024', 'Rooibos Infusion', 'CONDIMENTS', 34.50, 14),
('CD-0031', 'Samp & Beans Pack', 'STAPLES', 58.00, 68),
('CD-0038', 'Cheesy Russians', 'FROZEN', 68.50, 34),
('CD-0045', 'Beef Samosas', 'STAPLES', 54.00, 28);
