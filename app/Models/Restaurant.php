<?php
// app/Models/Restaurant.php - نموذج المطاعم الكامل والمتقدم

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class Restaurant {
    private static $table = 'restaurants';
    
    /**
     * إنشاء مطعم جديد
     */
    public static function create(array $data): bool {
        $data['status'] = $data['status'] ?? 'pending';
        $data['average_rating'] = 0;
        $data['total_reviews'] = 0;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO " . self::$table . " ({$columns}) VALUES ({$placeholders})";
        
        return execute($sql, $data);
    }
    
    /**
     * البحث عن مطعم حسب الهوية
     */
    public static function find(int $id): ?array {
        return query_one("
            SELECT r.*, c.name as category_name, c.icon as category_icon, c.color,
                   u.first_name, u.last_name, u.phone as owner_phone, u.avatar as owner_avatar,
                   AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews,
                   COUNT(ri.id) as images_count
            FROM " . self::$table . " r
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN users u ON r.owner_id = u.id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            LEFT JOIN restaurant_images ri ON r.id = ri.restaurant_id
            WHERE r.id = ? AND r.status IN ('active', 'pending')
            GROUP BY r.id
        ", [$id]);
    }
    
    /**
     * جلب جميع المطاعم مع الفلاتر
     */
    public static function all(array $filters = [], int $perPage = RESTAURANTS_PER_PAGE, int $page = 1): array {
        $sql = "
            SELECT r.*, c.name as category_name, c.icon as category_icon,
                   AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews,
                   COUNT(ri.id) as images_count,
                   u.first_name, u.last_name
            FROM " . self::$table . " r
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN users u ON r.owner_id = u.id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            LEFT JOIN restaurant_images ri ON r.id = ri.restaurant_id
        ";
        
        $where = " WHERE r.status = 'active'";
        $params = [];
        
        // فلاتر البحث
        if (!empty($filters['search'])) {
            $where .= " AND (r.name LIKE ? OR r.description LIKE ? OR r.address LIKE ?)";
            $search = "%{$filters['search']}%";
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        if (!empty($filters['city'])) {
            $where .= " AND r.city = ?";
            $params[] = $filters['city'];
        }
        
        if (!empty($filters['category_id'])) {
            $where .= " AND r.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['min_rating'])) {
            $where .= " HAVING average_rating >= ?";
            $params[] = $filters['min_rating'];
        }
        
        $sql .= $where . " GROUP BY r.id ORDER BY average_rating DESC, total_reviews DESC";
        
        $offset = ($page - 1) * $perPage;
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $countSql = "SELECT COUNT(DISTINCT r.id) as total FROM " . self::$table . " r" . $where;
        $total = (int)(query_one($countSql, array_slice($params, 0, -2))['total'] ?? 0);
        
        return [
            'restaurants' => query($sql, $params),
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total,
            'filters' => $filters
        ];
    }
    
    /**
     * أفضل 100 مطعم
     */
    public static function top100(int $limit = TOP_100_LIMIT): array {
        return query("
            SELECT t.*, r.*, c.name as category_name,
                   AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM top_100_restaurants t
            JOIN " . self::$table . " r ON t.restaurant_id = r.id
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE t.week_number = WEEK(CURDATE()) AND t.year = YEAR(CURDATE())
            GROUP BY t.id
            ORDER BY t.position ASC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * تحديث بيانات المطعم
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
     * تغيير حالة المطعم
     */
    public static function toggleStatus(int $id): bool {
        $restaurant = self::find($id);
        if (!$restaurant) return false;
        
        $newStatus = $restaurant['status'] === 'active' ? 'inactive' : 'active';
        return self::update($id, ['status' => $newStatus]);
    }
    
    /**
     * حذف مطعم (مع التحقق من التبعيات)
     */
    public static function delete(int $id): bool {
        $restaurant = self::find($id);
        if (!$restaurant) return false;
        
        // حذف الصور
        execute("DELETE FROM restaurant_images WHERE restaurant_id = ?", [$id]);
        
        // حذف التقييمات
        execute("DELETE FROM reviews WHERE restaurant_id = ?", [$id]);
        
        // حذف من Top 100
        execute("DELETE FROM top_100_restaurants WHERE restaurant_id = ?", [$id]);
        
        // حذف المطعم
        return execute("DELETE FROM " . self::$table . " WHERE id = ?", [$id]);
    }
    
    /**
     * جلب مطاعم المالك
     */
    public static function getByOwner(int $ownerId, array $filters = []): array {
        $sql = "
            SELECT r.*, c.name as category_name,
                   AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM " . self::$table . " r
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE r.owner_id = ?
        ";
        
        $params = [$ownerId];
        
        if (!empty($filters['status'])) {
            $sql .= " AND r.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " GROUP BY r.id ORDER BY r.updated_at DESC";
        
        return query($sql, $params);
    }
    
    /**
     * إحصائيات المطاعم
     */
    public static function stats(): array {
        return [
            'total' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'active' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'active'")['count'] ?? 0),
            'pending' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'pending'")['count'] ?? 0),
            'avg_rating' => (float)(query_one("SELECT AVG(average_rating) as avg FROM " . self::$table)['avg'] ?? 0),
            'top_rated_count' => (int)query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE average_rating >= 4.5")['count'] ?? 0,
            'new_today' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE DATE(created_at) = CURDATE()")['count'] ?? 0)
        ];
    }
    
    /**
     * البحث المتقدم
     */
    public static function search(string $query, array $filters = [], int $limit = 20): array {
        $sql = "
            SELECT r.*, c.name as category_name,
                   AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM " . self::$table . " r
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE r.status = 'active'
              AND (r.name LIKE ? OR r.description LIKE ? OR r.address LIKE ? OR r.city LIKE ?)
        ";
        
        $search = "%{$query}%";
        $params = [$search, $search, $search, $search];
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND r.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['city'])) {
            $sql .= " AND r.city = ?";
            $params[] = $filters['city'];
        }
        
        $sql .= " GROUP BY r.id HAVING average_rating >= 0 ORDER BY average_rating DESC, total_reviews DESC LIMIT ?";
        $params[] = $limit;
        
        return query($sql, $params);
    }
    
    /**
     * تحديث معدل التقييم تلقائياً
     */
    public static function updateRating(int $restaurantId): bool {
        return execute("
            UPDATE " . self::$table . " r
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
        ", [$restaurantId, $restaurantId, $restaurantId]);
    }
    
    /**
     * جلب المطاعم حسب المدينة
     */
    public static function getByCity(string $city, int $limit = 20): array {
        return query("
            SELECT r.*, AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM " . self::$table . " r
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE r.status = 'active' AND r.city = ?
            GROUP BY r.id
            ORDER BY average_rating DESC, total_reviews DESC
            LIMIT ?
        ", [$city, $limit]);
    }
    
    /**
     * جلب المطاعم حسب الفئة
     */
    public static function getByCategory(int $categoryId, int $limit = 20): array {
        return query("
            SELECT r.*, AVG(rev.rating) as average_rating, COUNT(rev.id) as total_reviews
            FROM " . self::$table . " r
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE r.status = 'active' AND r.category_id = ?
            GROUP BY r.id
            ORDER BY average_rating DESC, total_reviews DESC
            LIMIT ?
        ", [$categoryId, $limit]);
    }
    
    /**
     * جلب صور المطعم
     */
    public static function getImages(int $restaurantId): array {
        return query("SELECT * FROM restaurant_images WHERE restaurant_id = ? ORDER BY is_primary DESC, created_at DESC", [$restaurantId]);
    }
    
    /**
     * إضافة صورة للمطعم
     */
    public static function addImage(int $restaurantId, string $filename, bool $isPrimary = false): bool {
        return execute(
            "INSERT INTO restaurant_images (restaurant_id, filename, is_primary, created_at) VALUES (?, ?, ?, NOW())",
            [$restaurantId, $filename, $isPrimary]
        );
    }
    
    /**
     * تعيين صورة رئيسية
     */
    public static function setPrimaryImage(int $restaurantId, int $imageId): bool {
        // إلغاء الرئيسية السابقة
        execute("UPDATE restaurant_images SET is_primary = 0 WHERE restaurant_id = ?", [$restaurantId]);
        // تعيين الجديدة
        return execute("UPDATE restaurant_images SET is_primary = 1 WHERE id = ?", [$imageId]);
    }
    
    /**
     * حذف صورة
     */
    public static function deleteImage(int $imageId): bool {
        $image = query_one("SELECT restaurant_id, filename FROM restaurant_images WHERE id = ?", [$imageId]);
        if (!$image) return false;
        
        // حذف الملف
        $filePath = UPLOADS_PATH . '/restaurants/' . $image['filename'];
        $thumbPath = UPLOADS_PATH . '/restaurants/' . $image['filename'] . '_thumb.jpg';
        
        if (file_exists($filePath)) unlink($filePath);
        if (file_exists($thumbPath)) unlink($thumbPath);
        
        // حذف من قاعدة البيانات
        return execute("DELETE FROM restaurant_images WHERE id = ?", [$imageId]);
    }
    
    /**
     * المطاعم الأكثر تقييماً هذا الأسبوع
     */
    public static function weeklyTop(int $limit = 10): array {
        return query("
            SELECT r.*, COUNT(rev.id) as weekly_reviews,
                   AVG(rev.rating) as avg_rating
            FROM " . self::$table . " r
            JOIN reviews rev ON r.id = rev.restaurant_id
            WHERE rev.status = 'approved' 
              AND rev.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
              AND r.status = 'active'
            GROUP BY r.id
            ORDER BY weekly_reviews DESC, avg_rating DESC
            LIMIT ?
        ", [$limit]);
    }
}