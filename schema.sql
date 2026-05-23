-- Just Indore Database Schema
-- Run this file to create the database and tables

CREATE DATABASE IF NOT EXISTS just_indore;
USE just_indore;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('customer', 'owner', 'admin', 'explorer') NOT NULL DEFAULT 'customer',
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(50) DEFAULT 'store'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Businesses table
CREATE TABLE IF NOT EXISTS businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    phone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    area VARCHAR(100),
    description TEXT,
    logo VARCHAR(255),
    cover VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Business images table
CREATE TABLE IF NOT EXISTS business_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inquiries table
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Just Indore'),
('site_description', 'Discover Local Businesses in Indore'),
('site_email', 'hello@justindore.com'),
('site_phone', '+91 99999 99999'),
('hero_title', 'Find Local Businesses in'),
('hero_subtitle', 'Discover trusted restaurants, services, shops, professionals, and local businesses across Indore.');

-- Insert default admin
-- Password: admin123 (bcrypt hash)
INSERT INTO users (role, name, email, phone, password) VALUES
('admin', 'Admin', 'admin@justindore.com', '9999999999', '$2y$12$NMIyTA0YADszrrVv27R/r.qwJO4u0Jg8S98QWANJkrXprp.NHXjI2');

-- Insert default categories
INSERT INTO categories (name, slug, icon) VALUES
('Restaurants', 'restaurants', 'restaurant'),
('Hospitals', 'hospitals', 'local_hospital'),
('Plumbers', 'plumbers', 'plumbing'),
('Electricians', 'electricians', 'electrical'),
('Grocery Stores', 'grocery-stores', 'grocery'),
('Schools', 'schools', 'school'),
('Gyms', 'gyms', 'fitness'),
('Salons', 'salons', 'salon'),
('Hotels', 'hotels', 'hotel'),
('Lawyers', 'lawyers', 'law'),
('Builders', 'builders', 'construction'),
('Auto Repair', 'auto-repair', 'auto_repair');
