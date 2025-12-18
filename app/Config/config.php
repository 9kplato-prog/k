<?php
// app/Config/config.php - إعدادات النظام الكاملة لمنصة نقطها

// =========================
// مسارات النظام
// =========================
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('ASSETS_PATH', PUBLIC_PATH . '/assets');
define('RESOURCES_PATH', BASE_PATH . '/resources');
define('VIEWS_PATH', RESOURCES_PATH . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('API_PATH', PUBLIC_PATH . '/api');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// =========================
// قاعدة البيانات
// =========================
define('DB_HOST', 'localhost');
define('DB_NAME', 'nuqtaha_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// =========================
// الأمان والجلسات
// =========================
define('APP_KEY', 'nuqtaha-app-key-2025-x7k9p2m4q8r1t5y9');
define('APP_ENV', 'development'); // production, staging, development
define('SESSION_LIFETIME', 3600 * 24 * 30); // 30 يوم
define('CSRF_TOKEN_LENGTH', 32);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_BLOCK_TIME', 900); // 15 دقيقة

// =========================
// إعدادات الموقع
// =========================
define('SITE_NAME', 'نقطها');
define('SITE_URL', 'http://localhost/nuqtaha-platform');
define('SITE_EMAIL', 'noreply@nuqtaha.com');
define('DEFAULT_LANGUAGE', 'ar');
define('SUPPORTED_LANGUAGES', ['ar', 'en']);

// =========================
// رفع الملفات
// =========================
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_MIME_TYPES', [
    'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'
]);
define('THUMBNAIL_WIDTH', 400);
define('THUMBNAIL_HEIGHT', 300);

// =========================
// الأداء
// =========================
define('CACHE_ENABLED', false);
define('CACHE_TIME', 3600); // 1 ساعة
define('COMPRESSION_ENABLED', true);
define('RATE_LIMIT_ENABLED', true);
define('MAX_REQUESTS_PER_MINUTE', 60);

// =========================
// التقييمات والنقاط
// =========================
define('MAX_RATING', 5);
define('POINTS_PER_REVIEW', 10);
define('MAX_IMAGES_PER_REVIEW', 5);
define('MIN_REVIEW_LENGTH', 20);

// =========================
// البريد الإلكتروني
// =========================
define('MAIL_ENABLED', false);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_FROM_EMAIL', 'noreply@nuqtaha.com');
define('SMTP_FROM_NAME', 'نقطها - منصة تقييم المطاعم');

// =========================
// أفضل 100 مطعم
// =========================
define('TOP_100_WEEKLY', true);
define('TOP_100_LIMIT', 100);

// =========================
// التصفح
// =========================
define('RESTAURANTS_PER_PAGE', 12);
define('REVIEWS_PER_PAGE', 10);
define('USERS_PER_PAGE', 20);

// =========================
// البيانات الافتراضية
// =========================
define('DEFAULT_CITIES', [
    'الرياض', 'جدة', 'الدمام', 'الخبر', 'المدينة المنورة',
    'مكة المكرمة', 'الطائف', 'الأحساء', 'القصيم', 'حائل'
]);

define('DEFAULT_CATEGORIES', [
    ['name' => 'مطاعم شعبية', 'slug' => 'shaabi', 'icon' => 'fa-utensils'],
    ['name' => 'شاورما', 'slug' => 'shawarma', 'icon' => 'fa-drumstick-bite'],
    ['name' => 'برجر', 'slug' => 'burger', 'icon' => 'fa-hamburger'],
    ['name' => 'بيتزا', 'slug' => 'pizza', 'icon' => 'fa-pizza-slice'],
    ['name' => 'مشاوي', 'slug' => 'grill', 'icon' => 'fa-fire'],
    ['name' => 'كافيهات', 'slug' => 'cafe', 'icon' => 'fa-coffee']
]);

// =========================
// دوال مساعدة
// =========================
if (!function_exists('app_url')) {
    function app_url($path = '') {
        $url = rtrim(SITE_URL, '/') . '/';
        return $url . ltrim($path, '/');
    }
}

if (!function_exists('public_url')) {
    function public_url($path = '') {
        return app_url('public/' . ltrim($path, '/'));
    }
}

if (!function_exists('assets_url')) {
    function assets_url($path = '') {
        return public_url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('uploads_url')) {
    function uploads_url($path = '') {
        return public_url('uploads/' . ltrim($path, '/'));
    }
}

if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token) {
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}

if (!function_exists('is_production')) {
    function is_production() {
        return APP_ENV === 'production';
    }
}

if (!function_exists('debug')) {
    function debug($data, $die = false) {
        if (!is_production()) {
            echo '<pre style="background:#f4f4f4;padding:15px;border-radius:8px;font-family:monospace;font-size:13px;margin:20px 0;">';
            print_r($data);
            echo '</pre>';
            if ($die) die();
        }
    }
}

// =========================
// إعدادات الجلسة الآمنة
// =========================
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Strict');
    session_start();
    
    // تجديد الجلسة كل ساعة للأمان
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_regenerate_id(true);
    }
    $_SESSION['last_activity'] = time();
}

// =========================
// اللغة الافتراضية
// =========================
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = DEFAULT_LANGUAGE;
}

// =========================
// الوقت والتوقيت
// =========================
date_default_timezone_set('Asia/Riyadh');

// =========================
// Error Reporting
// =========================
if (!is_production()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// =========================
// إعدادات إضافية
// =========================
define('API_RATE_LIMIT', 100);
define('API_KEY_REQUIRED', false);

// تأكيد تحميل الإعدادات
define('CONFIG_LOADED', true);

return true;