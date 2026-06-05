-- ============================================
-- TechHub Admin Panel - Database Setup
-- ============================================
-- Run this SQL in phpMyAdmin or MySQL CLI:
--   mysql -u root -p < database.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS techhub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techhub_db;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blogs Table
CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    summary TEXT,
    content LONGTEXT NOT NULL,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- E-Library Table
CREATE TABLE IF NOT EXISTS elibrary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    cover_image VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    duration VARCHAR(100),
    course_type ENUM('free', 'paid') DEFAULT 'free',
    price DECIMAL(10, 2) DEFAULT 0.00,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Applications Table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_name VARCHAR(150) NOT NULL,
    father_name VARCHAR(150) NOT NULL,
    cnic VARCHAR(20) NOT NULL,
    branch VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    domicile VARCHAR(100),
    qualification VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    first_preference VARCHAR(150) NOT NULL,
    second_preference VARCHAR(150) NOT NULL,
    passport_photo VARCHAR(500),
    cnic_photo VARCHAR(500),
    last_degree VARCHAR(500),
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default Admin User (Password: admin123)
-- IMPORTANT: Change this password after first login!
INSERT INTO admin_users (name, email, password) VALUES
('Admin', 'admin@techhub.com', '$2y$10$yltGlQPeUISPHUI9V2KCVu7XVuZE9saWkaDG.ms6iLoI6PoX6Fv9C');
