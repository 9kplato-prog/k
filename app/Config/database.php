<?php

// app/Config/database.php - إدارة قاعدة البيانات الكاملة مع PDO

require_once __DIR__ . '/config.php';

// =========================
// الاتصال الأساسي بقاعدة البيانات
// =========================
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            PDO::ATTR_PERSISTENT => false
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            http_response_code(500);
            die("خطأ في الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.");
        }
    }
    return $pdo;
}

// =========================
// جلب إعدادات النظام
// =========================
function get_system_settings(): array {
    static $settings = null;
    if ($settings === null) {
        try {
            $stmt = db()->prepare("
                SELECT setting_key, setting_value 
                FROM system_settings 
                WHERE is_active = 1
                ORDER BY sort_order ASC, setting_key ASC
            ");
            $stmt->execute();
            $settings = [];
            while ($row = $stmt->fetch()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {
            error_log("Failed to load system settings: " . $e->getMessage());
            $settings = [];
        }
    }
    return $settings;
}

// دالة مساعدة للإعدادات
function setting(string $key, $default = null) {
    $settings = get_system_settings();
    return $settings[$key] ?? $default;
}

// =========================
// استعلامات أساسية محسّنة
// =========================
function query(string $sql, array $params = []): array {
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query failed: " . $sql . " - " . $e->getMessage());
        return [];
    }
}

function query_one(string $sql, array $params = []): ?array {
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        error_log("Query one failed: " . $sql . " - " . $e->getMessage());
        return null;
    }
}

function execute(string $sql, array $params = []): bool {
    try {
        $stmt = db()->prepare($sql);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("Execute failed: " . $sql . " - " . $e->getMessage());
        return false;
    }
}

function last_insert_id(): ?int {
    return (int)db()->lastInsertId();
}

function affected_rows(): int {
    return db()->rowCount();
}

// =========================
// استعلامات مخصصة للمشروع
// =========================
function get_restaurants(array $filters = []): array {
    $sql = "
        SELECT r.*, c.name as category_name, c.icon as category_icon,
               u.first_name, u.last_name, u.avatar as owner_avatar,
               AVG(rev.rating) as average_rating, 
               COUNT(rev.id) as total_reviews,
               COUNT(CASE WHEN rev.status = 'approved' THEN 1 END) as approved_reviews
        FROM restaurants r
        LEFT JOIN categories c ON r.category_id = c.id
        LEFT JOIN users u ON r.owner_id = u.id
        LEFT JOIN reviews rev ON r.id = rev.restaurant_id
        WHERE r.status = 'active'
    ";
    
    $params = [];
    $conditions = [];
    
    if (!empty($filters['city'])) {
        $conditions[] = "r.city = ?";
        $params[] = $filters['city'];
    }
    
    if (!empty($filters['category_id'])) {
        $conditions[] = "r.category_id = ?";
        $params[] = $filters['category_id'];
    }
    
    if (!empty($filters['search'])) {
        $conditions[] = "(r.name LIKE ? OR r.description LIKE ?)";
        $search = "%{$filters['search']}%";
        $params[] = $search;
        $params[] = $search;
    }
    
    if (!empty($conditions)) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }
    
    $sql .= " GROUP BY r.id";
    
    if (!empty($filters['min_rating'])) {
        $sql .= " HAVING average_rating >= ?";
        $params[] = $filters['min_rating'];
    }
    
    $sql .= " ORDER BY average_rating DESC, total_reviews DESC";
    
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT ?";
        $params[] = (int)$filters['limit'];
    }
    
    if (!empty($filters['offset'])) {
        $sql .= " OFFSET ?";
        $params[] = (int)$filters['offset'];
    }
    
    return query($sql, $params);
}

function get_top_100(int $limit = 10): array {
    return query("
        SELECT t.*, r.name, r.city, r.logo, r.address,
               AVG(rev.rating) as average_rating, 
               COUNT(rev.id) as total_reviews,
               c.name as category_name
        FROM top_100_restaurants t
        JOIN restaurants r ON t.restaurant_id = r.id
        LEFT JOIN categories c ON r.category_id = c.id
        LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
        WHERE t.week_number = WEEK(CURDATE()) AND t.year = YEAR(CURDATE())
        GROUP BY t.id
        ORDER BY t.position ASC
        LIMIT ?
    ", [$limit]);
}

function get_restaurant_details(int $id): ?array {
    $restaurant = query_one("
        SELECT r.*, c.name as category_name, c.icon, c.color,
               AVG(rev.rating) as average_rating, 
               COUNT(rev.id) as total_reviews,
               COUNT(CASE WHEN rev.status = 'approved' THEN 1 END) as approved_reviews,
               u.first_name as owner_name, u.phone as owner_phone
        FROM restaurants r
        LEFT JOIN categories c ON r.category_id = c.id
        LEFT JOIN users u ON r.owner_id = u.id
        LEFT JOIN reviews rev ON r.id = rev.restaurant_id
        WHERE r.id = ? AND r.status = 'active'
        GROUP BY r.id
    ", [$id]);
    
    if ($restaurant) {
        $restaurant['recent_reviews'] = query("
            SELECT rev.*, u.first_name, u.last_name, u.avatar
            FROM reviews rev
            JOIN users u ON rev.user_id = u.id
            WHERE rev.restaurant_id = ? AND rev.status = 'approved'
            ORDER BY rev.created_at DESC
            LIMIT 5
        ", [$id]);
        
        $restaurant['images'] = query("
            SELECT * FROM restaurant_images 
            WHERE restaurant_id = ? 
            ORDER BY is_primary DESC, created_at DESC
        ", [$id]);
    }
    
    return $restaurant;
}

function get_categories(): array {
    return query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
}

function get_cities(): array {
    return query("SELECT * FROM cities WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
}

// =========================
// إحصائيات الأدمن
// =========================
function get_admin_stats(): array {
    return [
        'total_users' => (int)(query_one("SELECT COUNT(*) as count FROM users")['count'] ?? 0),
        'total_restaurants' => (int)(query_one("SELECT COUNT(*) as count FROM restaurants WHERE status = 'active'")['count'] ?? 0),
        'pending_reviews' => (int)(query_one("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'")['count'] ?? 0),
        'total_reviews' => (int)(query_one("SELECT COUNT(*) as count FROM reviews")['count'] ?? 0),
        'top100_count' => (int)(query_one("SELECT COUNT(*) as count FROM top_100_restaurants WHERE week_number = WEEK(CURDATE()) AND year = YEAR(CURDATE())")['count'] ?? 0),
        'new_registrations' => (int)(query_one("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE()")['count'] ?? 0),
        'new_restaurants' => (int)(query_one("SELECT COUNT(*) as count FROM restaurants WHERE DATE(created_at) = CURDATE() AND status = 'active'")['count'] ?? 0)
    ];
}

// =========================
// تحديث معدل التقييم
// =========================
function update_restaurant_rating(int $restaurant_id): bool {
    return execute("
        UPDATE restaurants r
        SET average_rating = (
            SELECT AVG(rating) 
            FROM reviews 
            WHERE restaurant_id = ? AND status = 'approved'
        ),
        total_reviews = (
            SELECT COUNT(*) 
            FROM reviews 
            WHERE restaurant_id = ? AND status = 'approved'
        )
        WHERE r.id = ?
    ", [$restaurant_id, $restaurant_id, $restaurant_id]);
}

// =========================
// نظام الكاش البسيط
// =========================
function cache_get(string $key): ?array {
    if (!defined('CACHE_ENABLED') || !CACHE_ENABLED) return null;
    
    $cache_file = STORAGE_PATH . '/cache/' . md5($key) . '.cache';
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < CACHE_TIME) {
        return json_decode(file_get_contents($cache_file), true) ?: null;
    }
    return null;
}

function cache_set(string $key, array $data, int $ttl = CACHE_TIME): bool {
    if (!defined('CACHE_ENABLED') || !CACHE_ENABLED) return true;
    
    $cache_file = STORAGE_PATH . '/cache/' . md5($key) . '.cache';
    if (!is_dir(dirname($cache_file))) {
        mkdir(dirname($cache_file), 0755, true);
    }
    return file_put_contents($cache_file, json_encode($data)) !== false;
}

function cache_clear(string $key = ''): bool {
    if (!defined('CACHE_ENABLED') || !CACHE_ENABLED) return true;
    
    $cache_dir = STORAGE_PATH . '/cache/';
    if (!is_dir($cache_dir)) {
        return true;
    }
    
    if ($key) {
        $file = $cache_dir . md5($key) . '.cache';
        return file_exists($file) ? unlink($file) : true;
    } else {
        $files = glob($cache_dir . '*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
        return true;
    }
}

// =========================
// تحسين الجداول
// =========================
function optimize_tables(): bool {
    $tables = ['users', 'restaurants', 'reviews', 'categories', 'cities', 'system_settings'];
    foreach ($tables as $table) {
        try {
            db()->exec("OPTIMIZE TABLE `{$table}`");
        } catch (PDOException $e) {
            error_log("Optimize table {$table} failed: " . $e->getMessage());
        }
    }
    return true;
}

// =========================
// استعلام التقييمات المعلقة
// =========================
function get_pending_reviews_count(): int {
    return (int)(query_one("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'")['count'] ?? 0);
}

// =========================
// مستخدمين
// =========================
function get_user_by_email(string $email): ?array {
    return query_one("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
}

function get_user_by_id(int $id): ?array {
    return query_one("SELECT * FROM users WHERE id = ? LIMIT 1", [$id]);
}

// =========================
// Pagination Helper (محسّن)
// =========================
function paginate_query(string $sql, array $params = [], int $perPage = 10, int $page = 1): array {
    // حساب الإزاحة
    $offset = ($page - 1) * $perPage;
    
    // إزالة ORDER BY و LIMIT من الاستعلام للحصول على العدد الكلي
    $countSql = preg_replace('/\s+ORDER\s+BY\s+[^)]+(?=$|\s+HAVING|\s+LIMIT)/i', '', $sql);
    $countSql = preg_replace('/\s+LIMIT\s+\d+(?:\s*,\s*\d+)?\s*$/i', '', $countSql);
    $countSql = preg_replace('/\s+OFFSET\s+\d+\s*$/i', '', $countSql);
    
    // بناء استعلام العد (بشكل أكثر أماناً)
    $countSql = "SELECT COUNT(*) as total FROM (" . $countSql . ") as subquery";
    
    $total = (int)(query_one($countSql, $params)['total'] ?? 0);
    
    // إضافة LIMIT و OFFSET للاستعلام الأصلي
    $paginatedSql = $sql . " LIMIT ? OFFSET ?";
    $params[] = $perPage;
    $params[] = $offset;
    
    return [
        'items' => query($paginatedSql, $params),
        'current_page' => $page,
        'total_pages' => ceil($total / $perPage),
        'total' => $total,
        'per_page' => $perPage
    ];
}

// تأكيد تحميل الملف
define('DATABASE_LOADED', true);