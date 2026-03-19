-- Create Database
CREATE DATABASE IF NOT EXISTS ci_assignment;
USE ci_assignment;

-- Drop existing table if it exists
DROP TABLE IF EXISTS users;

-- Create Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('employee', 'dealer') NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    profile_completion TINYINT DEFAULT 0 COMMENT '0 = incomplete, 1 = complete',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type),
    INDEX idx_zip (zip)
);

-- Sample data for testing
INSERT INTO users (first_name, last_name, email, password, user_type, profile_completion) VALUES
('John', 'Doe', 'john@example.com', MD5('password123'), 'employee', 1),
('Jane', 'Smith', 'jane@example.com', MD5('password123'), 'dealer', 0);
