<?php
// app/Models/Review.php - نموذج التقييمات الكامل والمتقدم

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class Review {
    private static $table = 'reviews';
    
    /**
     * إنشاء تقييم جديد
     */
    public static function create(array $data): bool {
        $data['status'] = $data['status'] ?? 'pending';
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // التحقق من عدم وجود تقييم سابق من نفس المستخدم
        if (auth()->check()) {
            $existing = query_one(
                "SELECT id FROM " . self::$table . " WHERE user_id = ? AND restaurant_id = ? AND status != 'deleted'",
                [auth()->id(), $data['restaurant_id']]
            );
            if ($existing) {
                return false; // لا يمكن التقييم أكثر من مرة
            }
        }
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO " . self::$table . " ({$columns}) VALUES ({$placeholders})";
        
        if (execute($sql, $data)) {
            // تحديث معدل التقييم
            Restaurant::updateRating($data['restaurant_id']);
            
            // إضافة نقاط للمستخدم
            if (auth()->check()) {
                User::addPoints(auth()->id(), POINTS_PER_REVIEW);
            }
            
            return true;
        }
        
        return false;
    }
    
    /**
     * البحث عن تقييم حسب الهوية
     */
    public static function find(int $id): ?array {
        return query_one("
            SELECT rev.*, 
                   u.first_name, u.last_name, u.avatar,
                   r.name as restaurant_name
            FROM " . self::$table . " rev
            JOIN users u ON rev.user_id = u.id
            JOIN restaurants r ON rev.restaurant_id = r.id
            WHERE rev.id = ?
        ", [$id]);
    }
    
    /**
     * جلب تقييمات مطعم معين
     */
    public static function getByRestaurant(int $restaurantId, int $perPage = REVIEWS_PER_PAGE, int $page = 1, string $status = 'approved'): array {
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT rev.*, 
                   u.first_name, u.last_name, u.avatar, u.city,
                   COUNT(ri.id) as images_count
            FROM " . self::$table . " rev
            JOIN users u ON rev.user_id = u.id
            LEFT JOIN review_images ri ON rev.id = ri.review_id
            WHERE rev.restaurant_id = ? AND rev.status = ?
            GROUP BY rev.id
            ORDER BY rev.created_at DESC
            LIMIT ? OFFSET ?
        ";
        
        $params = [$restaurantId, $status, $perPage, $offset];
        $reviews = query($sql, $params);
        
        $total = (int)(query_one(
            "SELECT COUNT(*) as total FROM " . self::$table . " WHERE restaurant_id = ? AND status = ?",
            [$restaurantId, $status]
        )['total'] ?? 0);
        
        return [
            'reviews' => $reviews,
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total
        ];
    }
    
    /**
     * جلب التقييمات المعلقة (للأدمن)
     */
    public static function getPending(int $perPage = 10, int $page = 1): array {
        $offset = ($page - 1) * $perPage;
        
        $reviews = query("
            SELECT rev.*, 
                   r.name as restaurant_name, r.city,
                   u.first_name, u.last_name
            FROM " . self::$table . " rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            JOIN users u ON rev.user_id = u.id
            WHERE rev.status = 'pending'
            ORDER BY rev.created_at DESC
            LIMIT ? OFFSET ?
        ", [$perPage, $offset]);
        
        $total = (int)(query_one("SELECT COUNT(*) as total FROM " . self::$table . " WHERE status = 'pending'")['total'] ?? 0);
        
        return [
            'reviews' => $reviews,
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total,
            'pending_count' => $total
        ];
    }
    
    /**
     * تحديث حالة التقييم
     */
    public static function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['approved', 'rejected', 'deleted'])) {
            return false;
        }
        
        $review = self::find($id);
        if (!$review) return false;
        
        $result = execute(
            "UPDATE " . self::$table . " SET status = ?, updated_at = NOW() WHERE id = ?",
            [$status, $id]
        );
        
        if ($result && $status === 'approved') {
            // تحديث معدل المطعم
            Restaurant::updateRating($review['restaurant_id']);
        }
        
        return $result;
    }
    
    /**
     * حذف تقييم
     */
    public static function delete(int $id): bool {
        $review = self::find($id);
        if (!$review) return false;
        
        // حذف الصور
        execute("DELETE FROM review_images WHERE review_id = ?", [$id]);
        
        // حذف التقييم
        $result = execute("DELETE FROM " . self::$table . " WHERE id = ?", [$id]);
        
        if ($result) {
            // تحديث معدل المطعم
            Restaurant::updateRating($review['restaurant_id']);
        }
        
        return $result;
    }
    
    /**
     * إحصائيات التقييمات
     */
    public static function stats(): array {
        return [
            'total' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'approved' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'approved'")['count'] ?? 0),
            'pending' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'pending'")['count'] ?? 0),
            'rejected' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'rejected'")['count'] ?? 0),
            'avg_rating' => (float)(query_one("SELECT AVG(rating) as avg FROM " . self::$table . " WHERE status = 'approved'")['avg'] ?? 0),
            'today' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE DATE(created_at) = CURDATE()")['count'] ?? 0)
        ];
    }
    
    /**
     * أفضل التقييمات لهذا الأسبوع
     */
    public static function weeklyTop(int $limit = 10): array {
        return query("
            SELECT rev.*, 
                   r.name as restaurant_name,
                   u.first_name, u.last_name
            FROM " . self::$table . " rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            JOIN users u ON rev.user_id = u.id
            WHERE rev.status = 'approved'
              AND rev.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            ORDER BY rev.rating DESC, rev.created_at DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * توزيع التقييمات (1-5 نجوم)
     */
    public static function ratingDistribution(int $restaurantId): array {
        return query("
            SELECT 
                rating,
                COUNT(*) as count,
                ROUND((COUNT(*) / (SELECT COUNT(*) FROM " . self::$table . " WHERE restaurant_id = ? AND status = 'approved') * 100), 1) as percentage
            FROM " . self::$table . "
            WHERE restaurant_id = ? AND status = 'approved'
            GROUP BY rating
            ORDER BY rating DESC
        ", [$restaurantId, $restaurantId]);
    }
    
    /**
     * البحث في التقييمات
     */
    public static function search(string $query, array $filters = [], int $limit = 20): array {
        $sql = "
            SELECT rev.*, 
                   r.name as restaurant_name,
                   u.first_name, u.last_name
            FROM " . self::$table . " rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            JOIN users u ON rev.user_id = u.id
            WHERE rev.status = 'approved'
        ";
        
        $params = [];
        
        if (!empty($query)) {
            $sql .= " AND (rev.comment LIKE ? OR r.name LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $search = "%{$query}%";
            $params = [$search, $search, $search, $search];
        }
        
        if (!empty($filters['restaurant_id'])) {
            $sql .= " AND rev.restaurant_id = ?";
            $params[] = $filters['restaurant_id'];
        }
        
        if (!empty($filters['min_rating'])) {
            $sql .= " AND rev.rating >= ?";
            $params[] = $filters['min_rating'];
        }
        
        if (!empty($filters['city'])) {
            $sql .= " AND r.city = ?";
            $params[] = $filters['city'];
        }
        
        $sql .= " ORDER BY rev.created_at DESC LIMIT ?";
        $params[] = $limit;
        
        return query($sql, $params);
    }
    
    /**
     * التحقق من إمكانية التقييم
     */
    public static function canReview(int $userId, int $restaurantId): bool {
        if (!$userId) return false;
        
        $existing = query_one(
            "SELECT id FROM " . self::$table . " WHERE user_id = ? AND restaurant_id = ? AND status != 'deleted'",
            [$userId, $restaurantId]
        );
        
        return !$existing;
    }
    
    /**
     * جلب صور التقييم
     */
    public static function getReviewImages(int $reviewId): array {
        return query("
            SELECT * FROM review_images 
            WHERE review_id = ? 
            ORDER BY created_at DESC
        ", [$reviewId]);
    }
    
    /**
     * إضافة صورة للتقييم
     */
    public static function addImage(int $reviewId, string $filename): bool {
        return execute(
            "INSERT INTO review_images (review_id, filename, created_at) VALUES (?, ?, NOW())",
            [$reviewId, $filename]
        );
    }
    
    /**
     * حذف صورة تقييم
     */
    public static function deleteImage(int $imageId): bool {
        $image = query_one("SELECT review_id, filename FROM review_images WHERE id = ?", [$imageId]);
        if (!$image) return false;
        
        // حذف الملف
        $filePath = UPLOADS_PATH . '/reviews/' . $image['filename'];
        $thumbPath = UPLOADS_PATH . '/reviews/' . $image['filename'] . '_thumb.jpg';
        
        if (file_exists($filePath)) unlink($filePath);
        if (file_exists($thumbPath)) unlink($thumbPath);
        
        // حذف من قاعدة البيانات
        return execute("DELETE FROM review_images WHERE id = ?", [$imageId]);
    }
    
    /**
     * التقييمات الأحدث
     */
    public static function recent(int $limit = 10): array {
        return query("
            SELECT rev.*, 
                   r.name as restaurant_name,
                   u.first_name, u.last_name
            FROM " . self::$table . " rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            JOIN users u ON rev.user_id = u.id
            WHERE rev.status = 'approved'
            ORDER BY rev.created_at DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * متوسط التقييم حسب المستخدم
     */
    public static function userRatingStats(int $userId): array {
        return query("
            SELECT 
                AVG(rating) as avg_rating,
                COUNT(*) as total_reviews,
                MIN(created_at) as first_review,
                MAX(created_at) as last_review
            FROM " . self::$table . "
            WHERE user_id = ? AND status = 'approved'
        ", [$userId])[0] ?? [];
    }
}