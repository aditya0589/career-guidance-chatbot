-- TiDB Migration Script
-- This script creates the schema for 'alumni', 'updates', and 'users' tables
-- Compatible with TiDB and MySQL 8.0

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS careersdb;
USE careersdb;

-- 1. Create 'users' table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'student'
);

-- 2. Create 'updates' table
CREATE TABLE IF NOT EXISTS updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    posted_on DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. Create 'alumni' table
CREATE TABLE IF NOT EXISTS alumni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    graduation_year YEAR,
    branch VARCHAR(100),
    current_position VARCHAR(100),
    company VARCHAR(100),
    linkedin_url VARCHAR(255),
    photo VARCHAR(255),
    profession VARCHAR(100),
    country VARCHAR(100),
    profile_pic VARCHAR(255),
    linkedin VARCHAR(255)
);

-- 4. Insert predefined admin user
-- Username: admin, Password: adminPassword123 (BCRYPT hashed)
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@example.com', '$2y$10$U/1pMhV6f.N9R9pP0I5.Oe1zXoX1Y3C5Z1f5G7R9T1X.W2E3R4T5Y', 'admin')
ON DUPLICATE KEY UPDATE role = 'admin';
