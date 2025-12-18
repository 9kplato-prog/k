<?php
// app/Models/Category.php - نموذج الفئات الكامل والمتقدم

require_once __DIR__ . '/../Config/config.php';
require_once __Dir__ . '/../Core/Helpers.php';

class Category {
    private static $table = 'categories';
    
    /**
     * إنشاء فئة جديدة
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
     * البحث عن فئة حسب الهوية
     */
    public static function find(int $id): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE id = ? LIMIT 1", [$id]);
    }
    
    /**
     * البحث عن فئة حسب الـ slug
     */
    public static function findBySlug(string $slug): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE slug = ? AND is_active = 1 LIMIT 1", [$slug]);
    }
    
    /**
     * جلب جميع الفئات النشطة
     */
    public static function all(): array {
        return query("
            SELECT c.*, 
                   COUNT(r.id) as restaurant_count,
                   AVG(r.average_rating) as avg_rating,
                   COUNT(rev.id) as total_reviews
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.category_id AND r.status = 'active'
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.name ASC
        ");
    }
    
    /**
     * جلب الفئات مع عدد المطاعم
     */
    public static function withStats(): array {
        return query("
            SELECT c.*, 
                   COUNT(r.id) as restaurant_count,
                   ROUND(AVG(r.average_rating), 1) as avg_rating,
                   COUNT(rev.id) as total_reviews
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.category_id AND r.status = 'active'
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            GROUP BY c.id
            ORDER BY c.sort_order ASC, restaurant_count DESC
        ");
    }
    
    /**
     * تحديث فئة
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
     * تغيير حالة الفئة
     */
    public static function toggleStatus(int $id): bool {
        $category = self::find($id);
        if (!$category) return false;
        
        $newStatus = $category['is_active'] ? 0 : 1;
        return self::update($id, ['is_active' => $newStatus]);
    }
    
    /**
     * حذف فئة (مع التحقق من التبعيات)
     */
    public static function delete(int $id): bool {
        $category = self::find($id);
        if (!$category) return false;
        
        // التحقق من وجود مطاعم مرتبطة
        $restaurantCount = query_one("SELECT COUNT(*) as count FROM restaurants WHERE category_id = ?", [$id]);
        if ((int)($restaurantCount['count'] ?? 0) > 0) {
            return false; // لا يمكن حذف فئة لها مطاعم
        }
        
        return execute("DELETE FROM " . self::$table . " WHERE id = ?", [$id]);
    }
    
    /**
     * إعادة ترتيب الفئات
     */
    public static function reorder(array $order): bool {
        $sortOrder = 1;
        foreach ($order as $categoryId) {
            execute("UPDATE " . self::$table . " SET sort_order = ? WHERE id = ?", [$sortOrder, $categoryId]);
            $sortOrder++;
        }
        return true;
    }
    
    /**
     * إحصائيات الفئات
     */
    public static function stats(): array {
        return [
            'total' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'active' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE is_active = 1")['count'] ?? 0),
            'with_restaurants' => (int)query_one("
                SELECT COUNT(DISTINCT c.id) as count 
                FROM " . self::$table . " c 
                JOIN restaurants r ON c.id = r.category_id 
                WHERE c.is_active = 1 AND r.status = 'active'
            ")['count'] ?? 0,
            'top_category_restaurants' => (int)query_one("
                SELECT COUNT(r.id) as count 
                FROM restaurants r 
                JOIN " . self::$table . " c ON r.category_id = c.id 
                WHERE r.status = 'active' AND c.is_active = 1
            ")['count'] ?? 0
        ];
    }
    
    /**
     * الفئات الأكثر شعبية (عدد مطاعم)
     */
    public static function popular(int $limit = 6): array {
        return query("
            SELECT c.*, COUNT(r.id) as restaurant_count
            FROM " . self::$table . " c
            LEFT JOIN restaurants r ON c.id = r.category_id AND r.status = 'active'
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY restaurant_count DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * الفئات الأعلى تقييماً
     */
    public static function topRated(int $limit = 5): array {
        return query("
            SELECT c.*, 
                   AVG(r.average_rating) as avg_rating,
                   COUNT(r.id) as restaurant_count
            FROM " . self::$table . " c
            JOIN restaurants r ON c.id = r.category_id AND r.status = 'active'
            WHERE c.is_active = 1
            GROUP BY c.id
            HAVING restaurant_count > 0
            ORDER BY avg_rating DESC, restaurant_count DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * البحث في الفئات
     */
    public static function search(string $query, int $limit = 10): array {
        return query("
            SELECT * FROM " . self::$table . " 
            WHERE is_active = 1 
              AND (name LIKE ? OR description LIKE ? OR slug LIKE ?)
            ORDER BY sort_order ASC
            LIMIT ?
        ", ["%{$query}%", "%{$query}%", "%{$query}%", $limit]);
    }
    
    /**
     * إنشاء slug تلقائي من الاسم
     */
    public static function generateSlug(string $name): string {
        $slug = strtolower($name);
        $slug = preg_replace('/[^ا-يa-z0-9s-]/u', '', $slug);
        $slug = preg_replace('/[s_-]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // جعلها فريدة
        $originalSlug = $slug;
        $counter = 1;
        while (self::findBySlug($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * الحصول على أيقونة افتراضية
     */
    public static function getDefaultIcon(string $type = 'food'): string {
        $icons = [
            'food' => 'fa-utensils',
            'fastfood' => 'fa-hamburger',
            'pizza' => 'fa-pizza-slice',
            'coffee' => 'fa-coffee',
            'grill' => 'fa-fire',
            'cafe' => 'fa-mug-hot'
        ];
        
        return $icons[$type] ?? 'fa-utensils';
    }
    
    /**
     * الحصول على لون افتراضي للفئة
     */
    public static function getDefaultColor(string $type = 'food'): string {
        $colors = [
            'food' => '#ff6b35',
            'fastfood' => '#f7931e',
            'pizza' => '#e74c3c',
            'coffee' => '#6c5ce7',
            'grill' => '#00b894',
            'cafe' => '#fdcb6e'
        ];
        
        return $colors[$type] ?? '#ff6b35';
    }
    
    /**
     * جلب الفئات للـ dropdown/select
     */
    public static function forSelect(): array {
        $categories = self::all();
        $options = ['' => 'اختر فئة...'];
        
        foreach ($categories as $category) {
            $options[$category['id']] = $category['name'] . 
                ($category['restaurant_count'] ? " ({$category['restaurant_count']} مطعم)" : '');
        }
        
        return $options;
    }
    
    /**
     * تحديث جميع معدلات الفئة تلقائياً
     */
    public static function updateAllRatings(): bool {
        return execute("
            UPDATE " . self::$table . " c
            SET avg_rating = (
                SELECT AVG(r.average_rating)
                FROM restaurants r
                WHERE r.category_id = c.id AND r.status = 'active'
            )
        ");
    }
}