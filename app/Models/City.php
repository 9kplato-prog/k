<?php
// app/Models/City.php - نموذج المدن الكامل والمتقدم

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class City {
    private static $table = 'cities';
    
    /**
     * إنشاء مدينة جديدة
     */
    public static function create(array $data): bool {
        $data['is_active'] = $data['is_active'] ?? 1;
        $data['sort_order'] = $data['sort_order'] ?? 999;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO " . self::$table . " ({$columns}) VALUES ({$placeholders})";
        
        return execute($sql, $data);
    }
    
    /**
     * البحث عن مدينة حسب الهوية
     */
    public static function find(int $id): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE id = ? LIMIT 1", [$id]);
    }
    
    /**
     * البحث عن مدينة حسب الاسم
     */
    public static function findByName(string $name): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE name = ? AND is_active = 1 LIMIT 1", [$name]);
    }
    
    /**
     * جلب جميع المدن النشطة
     */
    public static function all(): array {
        return query("
            SELECT c.*, 
                   COUNT(r.id) as restaurant_count,
                   ROUND(AVG(r.average_rating), 1) as avg_rating,
                   COUNT(rev.id) as total_reviews,
                   COUNT(DISTINCT u.id) as active_users
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.city_id AND r.status = 'active'
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            LEFT JOIN users u ON u.city_id = c.id AND u.status = 'active'
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY c.sort_order ASC, restaurant_count DESC
        ");
    }
    
    /**
     * جلب المدن مع الإحصائيات المتقدمة
     */
    public static function withStats(): array {
        return query("
            SELECT c.*, 
                   COUNT(r.id) as restaurant_count,
                   ROUND(AVG(r.average_rating), 1) as avg_rating,
                   COUNT(rev.id) as total_reviews,
                   COUNT(DISTINCT u.id) as user_count
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.city_id AND r.status = 'active'
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            LEFT JOIN users u ON u.city = c.name AND u.status = 'active'
            GROUP BY c.id
            HAVING restaurant_count > 0 OR user_count > 0
            ORDER BY restaurant_count DESC, avg_rating DESC
        ");
    }
    
    /**
     * تحديث مدينة
     */
    public static function update(int $id, array $data): bool {
        if (empty($data)) return false;
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $setParts = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $setParts[] = "{$key} = :{$key}";
            $params[":{$key}"] = $value;
        }
        
        $params[':id'] = $id;
        $sql = "UPDATE " . self::$table . " SET " . implode(', ', $setParts) . " WHERE id = :id";
        
        return execute($sql, $params);
    }
    
    /**
     * تغيير حالة المدينة
     */
    public static function toggleStatus(int $id): bool {
        $city = self::find($id);
        if (!$city) return false;
        
        $newStatus = $city['is_active'] ? 0 : 1;
        return self::update($id, ['is_active' => $newStatus]);
    }
    
    /**
     * حذف مدينة (مع التحقق من التبعيات)
     */
    public static function delete(int $id): bool {
        $city = self::find($id);
        if (!$city) return false;
        
        // التحقق من وجود مطاعم مرتبطة
        $restaurantCount = query_one("SELECT COUNT(*) as count FROM restaurants WHERE city_id = ?", [$id]);
        if ((int)($restaurantCount['count'] ?? 0) > 0) {
            return false; // لا يمكن حذف مدينة لها مطاعم
        }
        
        return execute("DELETE FROM " . self::$table . " WHERE id = ?", [$id]);
    }
    
    /**
     * إعادة ترتيب المدن
     */
    public static function reorder(array $order): bool {
        $sortOrder = 1;
        foreach ($order as $cityId) {
            execute("UPDATE " . self::$table . " SET sort_order = ? WHERE id = ?", [$sortOrder, $cityId]);
            $sortOrder++;
        }
        return true;
    }
    
    /**
     * إحصائيات المدن
     */
    public static function stats(): array {
        return [
            'total' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'active' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE is_active = 1")['count'] ?? 0),
            'with_restaurants' => (int)query_one("
                SELECT COUNT(DISTINCT c.id) as count 
                FROM " . self::$table . " c 
                JOIN restaurants r ON c.id = r.city_id 
                WHERE c.is_active = 1 AND r.status = 'active'
            ")['count'] ?? 0,
            'top_city_restaurants' => (int)query_one("
                SELECT COUNT(r.id) as count 
                FROM restaurants r 
                JOIN " . self::$table . " c ON r.city_id = c.id 
                WHERE r.status = 'active' AND c.is_active = 1
            ")['count'] ?? 0
        ];
    }
    
    /**
     * المدن الأكثر شعبية (عدد مطاعم)
     */
    public static function popular(int $limit = 10): array {
        return query("
            SELECT c.*, COUNT(r.id) as restaurant_count
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.city_id AND r.status = 'active'
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY restaurant_count DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * المدن الأعلى تقييماً
     */
    public static function topRated(int $limit = 8): array {
        return query("
            SELECT c.*, 
                   AVG(r.average_rating) as avg_rating,
                   COUNT(r.id) as restaurant_count
            FROM " . self::$table . " c
            JOIN restaurants r ON c.id = r.city_id AND r.status = 'active'
            WHERE c.is_active = 1
            GROUP BY c.id
            HAVING restaurant_count > 0
            ORDER BY avg_rating DESC, restaurant_count DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * البحث في المدن
     */
    public static function search(string $query, int $limit = 10): array {
        return query("
            SELECT * FROM " . self::$table . " 
            WHERE is_active = 1 
              AND (name LIKE ? OR name_en LIKE ?)
            ORDER BY sort_order ASC
            LIMIT ?
        ", ["%{$query}%", "%{$query}%", $limit]);
    }
    
    /**
     * جلب المدن للـ dropdown/select
     */
    public static function forSelect(): array {
        $cities = self::all();
        $options = ['' => 'اختر مدينة...'];
        
        foreach ($cities as $city) {
            $options[$city['id']] = $city['name'] . 
                ($city['restaurant_count'] ? " ({$city['restaurant_count']} مطعم)" : '');
        }
        
        return $options;
    }
    
    /**
     * جلب مطاعم المدينة مع Pagination
     */
    public static function restaurants(int $cityId, int $perPage = 12, int $page = 1): array {
        $offset = ($page - 1) * $perPage;
        
        $restaurants = query("
            SELECT r.*, AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM restaurants r
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE r.city_id = ? AND r.status = 'active'
            GROUP BY r.id
            ORDER BY average_rating DESC, total_reviews DESC
            LIMIT ? OFFSET ?
        ", [$cityId, $perPage, $offset]);
        
        $total = (int)(query_one("SELECT COUNT(*) as total FROM restaurants WHERE city_id = ? AND status = 'active'", [$cityId])['total'] ?? 0);
        
        return [
            'restaurants' => $restaurants,
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total
        ];
    }
    
    /**
     * المدن الافتراضية (محملة مسبقاً)
     */
    public static function getDefaults(): array {
        return [
            ['name' => 'الرياض', 'name_en' => 'Riyadh', 'sort_order' => 1],
            ['name' => 'جدة', 'name_en' => 'Jeddah', 'sort_order' => 2],
            ['name' => 'الدمام', 'name_en' => 'Dammam', 'sort_order' => 3],
            ['name' => 'الخبر', 'name_en' => 'Khobar', 'sort_order' => 4],
            ['name' => 'المدينة المنورة', 'name_en' => 'Madinah', 'sort_order' => 5],
            ['name' => 'مكة المكرمة', 'name_en' => 'Makkah', 'sort_order' => 6],
            ['name' => 'الطائف', 'name_en' => 'Taif', 'sort_order' => 7],
            ['name' => 'الأحساء', 'name_en' => 'Ahsa', 'sort_order' => 8],
            ['name' => 'القصيم', 'name_en' => 'Qassim', 'sort_order' => 9],
            ['name' => 'حائل', 'name_en' => 'Hail', 'sort_order' => 10]
        ];
    }
    
    /**
     * تحديث إحصائيات جميع المدن
     */
    public static function updateAllStats(): bool {
        return execute("
            UPDATE " . self::$table . " c
            SET restaurant_count = (
                SELECT COUNT(r.id)
                FROM restaurants r
                WHERE r.city_id = c.id AND r.status = 'active'
            ),
            avg_rating = (
                SELECT AVG(r.average_rating)
                FROM restaurants r
                WHERE r.city_id = c.id AND r.status = 'active'
            )
        ");
    }
    
    /**
     * أفضل المدن هذا الأسبوع (حسب عدد التقييمات الجديدة)
     */
    public static function weeklyTop(int $limit = 5): array {
        return query("
            SELECT c.*, COUNT(rev.id) as weekly_reviews
            FROM " . self::$table . " c
            JOIN restaurants r ON c.id = r.city_id
            JOIN reviews rev ON r.id = rev.restaurant_id
            WHERE rev.status = 'approved' 
              AND rev.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
              AND r.status = 'active'
              AND c.is_active = 1
            GROUP BY c.id
            ORDER BY weekly_reviews DESC
            LIMIT ?
        ", [$limit]);
    }
}