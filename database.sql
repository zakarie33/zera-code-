-- ============================================
-- ZERACODE - Premium Digital Marketplace
-- Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS zeracode CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zeracode;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'blocked') DEFAULT 'active',
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    icon VARCHAR(50) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Projects Table
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    short_description VARCHAR(500) NOT NULL,
    full_description TEXT NOT NULL,
    features TEXT DEFAULT NULL,
    requirements TEXT DEFAULT NULL,
    installation_guide TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    file_size VARCHAR(50) DEFAULT NULL,
    version VARCHAR(20) DEFAULT '1.0',
    technologies VARCHAR(500) DEFAULT NULL,
    tags VARCHAR(500) DEFAULT NULL,
    demo_url VARCHAR(500) DEFAULT NULL,
    live_demo_url VARCHAR(255) DEFAULT NULL,
    youtube_demo_url VARCHAR(255) DEFAULT NULL,
    demo_video_file VARCHAR(255) DEFAULT NULL,
    admin_demo_url VARCHAR(500) DEFAULT NULL,
    admin_demo_user VARCHAR(100) DEFAULT NULL,
    admin_demo_pass VARCHAR(100) DEFAULT NULL,
    user_demo_url VARCHAR(500) DEFAULT NULL,
    user_demo_user VARCHAR(100) DEFAULT NULL,
    user_demo_pass VARCHAR(100) DEFAULT NULL,
    sales_count INT DEFAULT 0,
    download_count INT DEFAULT 0,
    view_count INT DEFAULT 0,
    rating_avg DECIMAL(3,2) DEFAULT 0.00,
    rating_count INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    is_trending TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive', 'draft') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Project Screenshots
CREATE TABLE project_screenshots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    project_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('evc_plus', 'zaad', 'sahal', 'edahab', 'bank_transfer') NOT NULL,
    transaction_id VARCHAR(100) DEFAULT NULL,
    sender_phone VARCHAR(20) DEFAULT NULL,
    payment_screenshot VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    admin_notes TEXT DEFAULT NULL,
    approved_at TIMESTAMP NULL DEFAULT NULL,
    rejected_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Downloads Table
CREATE TABLE downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT NOT NULL,
    order_id INT NOT NULL,
    download_count INT DEFAULT 0,
    max_downloads INT DEFAULT 5,
    last_downloaded_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    UNIQUE KEY unique_order_download (order_id)
) ENGINE=InnoDB;

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT DEFAULT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Notifications Table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('order', 'download', 'review', 'system') DEFAULT 'system',
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Settings Table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Indexes
CREATE INDEX idx_projects_category ON projects(category_id);
CREATE INDEX idx_projects_status ON projects(status);
CREATE INDEX idx_projects_featured ON projects(is_featured);
CREATE INDEX idx_projects_trending ON projects(is_trending);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_reviews_project ON reviews(project_id);
CREATE INDEX idx_notifications_user ON notifications(user_id, is_read);

-- Default Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@zeracode.com', '$2y$10$KnIWSl6Y2B5sQixGvaT8ou48QumqqryVK3ivoCn/.cYuCxy4ZoFYu', 'admin');

-- Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Zeracode'),
('site_tagline', 'Build Faster With Zeracode'),
('site_description', 'Premium source codes and digital systems — code that builds businesses.'),
('whatsapp_number', '+252672024315'),
('evc_number', '252XXXXXXXXX'),
('zaad_number', '252XXXXXXXXX'),
('sahal_number', '252XXXXXXXXX'),
('edahab_number', '252XXXXXXXXX'),
('bank_name', 'Your Bank Name'),
('bank_account', 'XXXX-XXXX-XXXX'),
('contact_email', 'info@zeracode.com'),
('contact_phone', '+252XXXXXXXXX'),
('facebook_url', '#'),
('twitter_url', '#'),
('instagram_url', '#'),
('github_url', '#'),
('footer_text', '© 2026 Zeracode. All rights reserved.'),
('currency', 'USD'),
('currency_symbol', '$');

-- Default Categories
INSERT INTO categories (name, slug, icon, sort_order) VALUES
('PHP Systems', 'php-systems', 'fa-brands fa-php', 1),
('POS Systems', 'pos-systems', 'fa-solid fa-cash-register', 2),
('ERP Systems', 'erp-systems', 'fa-solid fa-building', 3),
('School Systems', 'school-systems', 'fa-solid fa-graduation-cap', 4),
('Hospital Systems', 'hospital-systems', 'fa-solid fa-hospital', 5),
('Inventory Systems', 'inventory-systems', 'fa-solid fa-boxes-stacked', 6),
('Flutter Apps', 'flutter-apps', 'fa-solid fa-mobile-screen', 7),
('Admin Dashboards', 'admin-dashboards', 'fa-solid fa-gauge-high', 8),
('AI Tools', 'ai-tools', 'fa-solid fa-robot', 9),
('Final Year Projects', 'final-year-projects', 'fa-solid fa-award', 10),
('Templates', 'templates', 'fa-solid fa-palette', 11),
('SaaS Starter Kits', 'saas-starter-kits', 'fa-solid fa-rocket', 12);
