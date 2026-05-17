-- database.sql
CREATE DATABASE influencerhub;
USE influencerhub;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('creator', 'brand', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Creator Profiles
CREATE TABLE creator_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    profile_image VARCHAR(255),
    niche VARCHAR(50),
    followers INT,
    platforms TEXT,
    price DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Deals Table
CREATE TABLE deals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand_id INT,
    title VARCHAR(200) NOT NULL,
    budget DECIMAL(10,2) NOT NULL,
    platform VARCHAR(100),
    description TEXT,
    status ENUM('active', 'closed', 'completed') DEFAULT 'active',
    commission DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES users(id)
);

-- Applications Table
CREATE TABLE applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    deal_id INT,
    creator_id INT,
    message TEXT,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (deal_id) REFERENCES deals(id),
    FOREIGN KEY (creator_id) REFERENCES users(id)
);

-- Insert Admin User
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@influencerhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password