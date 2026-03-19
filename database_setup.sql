-- CodeIgniter Assignment Database Setup
-- Database: ci_assignment

CREATE DATABASE IF NOT EXISTS ci_assignment;
USE ci_assignment;

-- Users table for storing user information
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('employee', 'dealer') NOT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    zip VARCHAR(20) NULL,
    is_profile_complete TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_user_type ON users(user_type);
CREATE INDEX idx_zip ON users(zip);

-- Insert sample data for testing
INSERT INTO users (first_name, last_name, email, password, user_type, city, state, zip, is_profile_complete) VALUES
('John', 'Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', NULL, NULL, NULL, 1),
('Jane', 'Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dealer', 'New York', 'NY', '10001', 1),
('Bob', 'Johnson', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dealer', 'Los Angeles', 'CA', '90210', 1),
('Alice', 'Brown', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dealer', 'Chicago', 'IL', '60601', 1),
('Charlie', 'Wilson', 'charlie@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dealer', 'Houston', 'TX', '77001', 1);

-- Note: The password hash above is for 'password' - you can use this for testing
-- In a real application, always hash passwords properly