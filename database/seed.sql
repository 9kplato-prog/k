-- ========================================
-- نقطها - بيانات تجريبية (Seed Data)
-- للاختبار والتطوير فقط
-- ========================================

-- تنظيف الجداول أولاً
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE user_points;
TRUNCATE TABLE reviews;
TRUNCATE TABLE restaurants;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. مستخدمين تجريبيين (10 مستخدمين)
INSERT INTO users (name, email, phone, city, points, avatar, password, created_at) VALUES
('أحمد محمد', 'ahmed@example.com', '0551234567', 'الرياض', 250, 'avatars/ahmed.jpg', '$2y$10$...', NOW()),
('فاطمة علي', 'fatima@example.com', '0552345678', 'جدة', 180, 'avatars/fatima.jpg', '$2y$10$...', NOW()),
('محمد أحمد', 'mohammed@test.com', '0534455667', 'الرياض', 420, NULL, '$2y$10$...', NOW()),
('نورة سالم', 'nora@example.com', '0567788990', 'الدمام', 95, NULL, '$2y$10$...', NOW()),
('عبدالله خالد', 'abdullah@test.com', '0551122334', 'جدة', 320, 'avatars/abdullah.jpg', '$2y$10$...', NOW()),
('سارة حسن', 'sara@example.com', '0544455667', 'الرياض', 150, NULL, '$2y$10$...', NOW()),
('خالد عبدالرحمن', 'khalid@test.com', '0533344556', 'الخبر', 280, NULL, '$2y$10$...', NOW()),
('مها عبدالله', 'maha@example.com', '0566677889', 'جدة', 75, 'avatars/maha.jpg', '$2y$10$...', NOW()),
('علي سعود', 'ali@test.com', '0555566778', 'الرياض', 500, NULL, '$2y$10$...', NOW()),
('ريم محمد', 'reem@example.com', '0548899001', 'الدمام', 120, NULL, '$2y$10$...', NOW());

-- 2. مطاعم تجريبية (15 مطعم)
INSERT INTO restaurants (name, city, address, phone, rating, review_count, latitude, longitude, image, status, created_at) VALUES
('مطعم الزعفران', 'الرياض', 'حي الملقا', '0112345678', 4.8, 125, 24.7136, 46.6753, 'restaurants/zafran.jpg', 'active', NOW()),
('برغر كينج الرياض', 'الرياض', 'الرياض مول', '0118765432', 4.2, 89, 24.7123, 46.6801, 'restaurants/bk.jpg', 'active', NOW()),
('مطعم الياقوت', 'جدة', 'الساحر', '0123456789', 4.9, 203, 21.4858, 39.1925, 'restaurants/yaqoot.jpg', 'active', NOW()),
('شاورما الخليج', 'الرياض', 'حي العليا', '0555123456', 4.5, 67, 24.7201, 46.6902, NULL, 'active', NOW()),
('مطعم الزيتون', 'الدمام', 'الذرة', '0134567890', 4.7, 154, 26.4219, 50.0928, NULL, 'active', NOW()),
('كنتاكي الرياض', 'الرياض', 'الفيصلية', '0111112222', 4.1, 234, 24.7000, 46.6700, 'restaurants/kfc.jpg', 'active', NOW()),
('مطعم البستان', 'جدة', 'الحمراء', '0122223333', 4.6, 98, 21.5000, 39.2000, NULL, 'active', NOW()),
('بيتزا هت', 'الرياض', 'حي الشفا', '0556677889', 4.3, 76, 24.7300, 46.6850, 'restaurants/pizzahut.jpg', 'active', NOW()),
('مطعم المندي', 'الخبر', 'الأبحر', '0133334444', 4.8, 145, 26.3000, 50.0500, NULL, 'active', NOW()),
('ستاربكس الرياض', 'الرياض', 'العليا', '0112345000', 4.4, 210, 24.7100, 46.6770, NULL, 'active', NOW());

-- 3. تقييمات تجريبية
INSERT INTO reviews (user_id, restaurant_id, rating, comment, points_earned, status, created_at) VALUES
(1, 1, 5, 'أفضل مطعم في الرياض! الطعام لذيذ جداً', 25, 'approved', NOW()),
(2, 3, 5, 'ممتاز! أنصح به بشدة', 25, 'approved', NOW()),
(3, 2, 4, 'جيد جداً، الخدمة ممتازة', 15, 'approved', NOW()),
(4, 5, 5, 'طعام رائع وأسعار مناسبة', 25, 'pending', NOW()),
(5, 7, 4, 'لذيذ، سأعود مرة أخرى', 15, 'approved', NOW());

-- 4. نقاط المستخدمين
INSERT INTO user_points (user_id, points, reason, restaurant_id, created_at) VALUES
(1, 250, 'تقييمات وشراء نقاط', 1, NOW()),
(2, 180, 'تقييمات ومشاركات', 3, NOW()),
(3, 420, 'فائز في المسابقة', NULL, NOW()),
(4, 95, 'تقييمات جديدة', 5, NOW()),
(5, 320, 'شراء نقاط + تقييمات', 7, NOW());

-- إحصائيات سريعة
SELECT 'المستخدمين' as type, COUNT(*) as count FROM users
UNION ALL
SELECT 'المطاعم' , COUNT(*) FROM restaurants
UNION ALL
SELECT 'التقييمات', COUNT(*) FROM reviews;