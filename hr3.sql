-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2025 at 10:12 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hr3`
--

-- --------------------------------------------------------
-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- Packages table
CREATE TABLE packages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    location VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    available_from DATE NOT NULL,
    available_to DATE NOT NULL
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    payment_method ENUM('on_site', 'online') DEFAULT 'on_site',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- Sample admin user (password: admin123)
INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin@travel.com', 
        '$2y$10$6zqJfY4lM0SgQlPjpbz0OeZVRZVQHZuqL9UjZC1kMNCQYXWxhndIa', 
        'admin');

-- Sample packages
INSERT INTO packages (title, description, price, location, image, available_from, available_to)
VALUES
('Paris Getaway', '3 nights in Paris with breakfast', 450.00, 'Paris, France', 'paris.jpg', '2025-09-01', '2025-09-30'),
('Cairo Adventure', 'Explore the pyramids and museums', 300.00, 'Cairo, Egypt', 'cairo.jpg', '2025-08-15', '2025-09-15'),
('Tokyo Tour', '7-day guided tour in Tokyo', 1200.00, 'Tokyo, Japan', 'tokyo.jpg', '2025-10-01', '2025-10-15');

-- Sample booking
INSERT INTO bookings (user_id, package_id, status, payment_method)
VALUES (1, 1, 'pending', 'on_site');
