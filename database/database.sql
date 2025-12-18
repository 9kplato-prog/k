-- ========================================
-- نقطها - قاعدة البيانات الكاملة
-- تاريخ: 2025-12-18
-- ========================================

-- 1. جدول المستخدمين
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    points INT DEFAULT 0,
    city VARCHAR(100),
    avatar VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. جدول المطاعم
CREATE TABLE restaurants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    city VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. جدول التقييمات
CREATE TABLE reviews (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    restaurant_id BIGINT UNSIGNED,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    points_earned INT DEFAULT 10,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
);

-- 4. جدول نقاط المستخدم
CREATE TABLE user_points (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    points INT DEFAULT 0,
    reason VARCHAR(255),
    restaurant_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 5. بيانات تجريبية
INSERT INTO users (name, email, phone, city, points) VALUES
('أحمد محمد', 'ahmed@example.com', '0551234567', 'الرياض', 250),
('فاطمة علي', 'fatima@example.com', '0552345678', 'جدة', 180);

INSERT INTO restaurants (name, city, rating, review_count) VALUES
('مطعم الزعفران', 'الرياض', 4.8, 125),
('برغر كينج الرياض', 'الرياض', 4.2, 89);