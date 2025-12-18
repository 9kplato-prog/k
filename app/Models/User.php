<?php
// app/Models/User.php - نموذج المستخدم الكامل

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class User {
    private static $table = 'users';
    
    /**
     * إنشاء مستخدم جديد
     */
    public static function create(array $data): bool {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['status'] = $data['status'] ?? 'active';
        $data['user_type'] = $data['user_type'] ?? 'member';
        $data['points'] = $data['points'] ?? 50;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$self::$table} ({$columns}) VALUES ({$placeholders})";
        
        return execute($sql, $data);
    }
    
    /**
     * البحث عن مستخدم حسب البريد الإلكتروني
     */
    public static function findByEmail(string $email): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE email = ? LIMIT 1", [$email]);
    }
    
    /**
     * البحث عن مستخدم حسب الهوية
     */
    public static function find(int $id): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE id = ? AND status = 'active' LIMIT 1", [$id]);
    }
    
    /**
     * البحث عن مستخدم حسب رقم الهاتف
     */
    public static function findByPhone(string $phone): ?array {
        return query_one("SELECT * FROM " . self::$table . " WHERE phone = ? LIMIT 1", [$phone]);
    }
    
    /**
     * تحديث بيانات المستخدم
     */
    public static function update(int $id, array $data): bool {
        if (empty($data)) return false;
        
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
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
     * تحديث آخر تسجيل دخول
     */
    public static function updateLastLogin(int $id): bool {
        return execute(
            "UPDATE " . self::$table . " SET last_login = NOW(), login_attempts = 0 WHERE id = ?", 
            [$id]
        );
    }
    
    /**
     * جلب جميع المستخدمين مع Pagination
     */
    public static function all(int $perPage = 20, int $page = 1): array {
        $offset = ($page - 1) * $perPage;
        
        $users = query("
            SELECT u.*, 
                   COUNT(r.id) as restaurant_count,
                   AVG(rev.rating) as avg_rating
            FROM " . self::$table . " u
            LEFT JOIN restaurants r ON u.id = r.owner_id
            LEFT JOIN reviews rev ON u.id = rev.user_id AND rev.status = 'approved'
            GROUP BY u.id
            ORDER BY u.created_at DESC
            LIMIT ? OFFSET ?
        ", [$perPage, $offset]);
        
        $total = (int)(query_one("SELECT COUNT(*) as total FROM " . self::$table)["total"] ?? 0);
        
        return [
            'users' => $users,
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total
        ];
    }
    
    /**
     * جلب المستخدمين حسب النوع مع فلاتر
     */
    public static function getByType(string $type, array $filters = [], int $limit = 50): array {
        $sql = "
            SELECT u.*, 
                   COUNT(r.id) as restaurant_count
            FROM " . self::$table . " u
            LEFT JOIN restaurants r ON u.id = r.owner_id
            WHERE u.user_type = ? AND u.status = 'active'
        ";
        
        $params = [$type];
        
        if (!empty($filters['city'])) {
            $sql .= " AND u.city = ?";
            $params[] = $filters['city'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $search = "%{$filters['search']}%";
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        $sql .= " GROUP BY u.id ORDER BY u.created_at DESC LIMIT ?";
        $params[] = $limit;
        
        return query($sql, $params);
    }
    
    /**
     * جلب أصحاب المطاعم
     */
    public static function getRestaurantOwners(): array {
        return query("
            SELECT DISTINCT u.*, COUNT(r.id) as restaurant_count,
                   AVG(rev.rating) as avg_rating
            FROM " . self::$table . " u
            JOIN restaurants r ON u.id = r.owner_id
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id AND rev.status = 'approved'
            WHERE u.user_type = 'restaurant_owner' AND u.status = 'active'
            GROUP BY u.id
            HAVING restaurant_count > 0
            ORDER BY restaurant_count DESC, avg_rating DESC
        ");
    }
    
    /**
     * جلب إحصائيات المستخدمين
     */
    public static function stats(): array {
        return [
            'total_users' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'total_admins' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE user_type = 'admin'")['count'] ?? 0),
            'total_owners' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE user_type = 'restaurant_owner'")['count'] ?? 0),
            'total_members' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE user_type = 'member'")['count'] ?? 0),
            'new_today' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE DATE(created_at) = CURDATE()")['count'] ?? 0),
            'active_users' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE status = 'active'")['count'] ?? 0),
            'total_points' => (int)(query_one("SELECT SUM(points) as total FROM " . self::$table)['total'] ?? 0)
        ];
    }
    
    /**
     * أفضل المستخدمين حسب النقاط
     */
    public static function topUsersByPoints(int $limit = 10): array {
        return query("
            SELECT u.*, 
                   COUNT(rev.id) as total_reviews,
                   AVG(rev.rating) as avg_rating
            FROM " . self::$table . " u
            LEFT JOIN reviews rev ON u.id = rev.user_id AND rev.status = 'approved'
            WHERE u.status = 'active'
            GROUP BY u.id
            ORDER BY u.points DESC, total_reviews DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * حذف مستخدم (مع التحقق من التبعيات)
     */
    public static function delete(int $id): bool {
        $user = self::find($id);
        if (!$user || $user['user_type'] === 'admin') {
            return false;
        }
        
        // التحقق من وجود مطاعم مرتبطة
        $restaurantCount = query_one("SELECT COUNT(*) as count FROM restaurants WHERE owner_id = ?", [$id]);
        if ((int)($restaurantCount['count'] ?? 0) > 0) {
            return false; // لا نحذف أصحاب المطاعم
        }
        
        // حذف التقييمات أولاً
        execute("DELETE FROM reviews WHERE user_id = ?", [$id]);
        
        // حذف المستخدم
        return execute("DELETE FROM " . self::$table . " WHERE id = ?", [$id]);
    }
    
    /**
     * تغيير حالة المستخدم
     */
    public static function toggleStatus(int $id): bool {
        $user = self::find($id);
        if (!$user) return false;
        
        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        return self::update($id, ['status' => $newStatus]);
    }
    
    /**
     * إضافة نقاط للمستخدم
     */
    public static function addPoints(int $userId, int $points): bool {
        return execute(
            "UPDATE " . self::$table . " SET points = points + ?, updated_at = NOW() WHERE id = ?", 
            [$points, $userId]
        );
    }
    
    /**
     * خصم نقاط من المستخدم
     */
    public static function deductPoints(int $userId, int $points): bool {
        return execute(
            "UPDATE " . self::$table . " SET points = GREATEST(0, points - ?), updated_at = NOW() WHERE id = ?", 
            [$points, $userId]
        );
    }
    
    /**
     * البحث المتقدم في المستخدمين
     */
    public static function search(string $query, array $filters = [], int $limit = 20): array {
        $sql = "
            SELECT u.*, 
                   COUNT(r.id) as restaurant_count
            FROM " . self::$table . " u
            LEFT JOIN restaurants r ON u.id = r.owner_id
            WHERE (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)
        ";
        
        $search = "%{$query}%";
        $params = [$search, $search, $search, $search];
        
        if (!empty($filters['user_type'])) {
            $sql .= " AND u.user_type = ?";
            $params[] = $filters['user_type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND u.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['city'])) {
            $sql .= " AND u.city = ?";
            $params[] = $filters['city'];
        }
        
        $sql .= " GROUP BY u.id ORDER BY u.created_at DESC LIMIT ?";
        $params[] = $limit;
        
        return query($sql, $params);
    }
    
    /**
     * جلب نشاط المستخدم
     */
    public static function getActivity(int $userId, int $limit = 50): array {
        return query("
            SELECT 'review' as type, rev.created_at, rev.restaurant_id, rev.rating, rev.comment,
                   CONCAT(u2.first_name, ' ', u2.last_name) as restaurant_owner
            FROM reviews rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            JOIN users u2 ON r.owner_id = u2.id
            WHERE rev.user_id = ? AND rev.status = 'approved'
            
            UNION ALL
            
            SELECT 'points' as type, u.updated_at, NULL, u.points, 
                   CONCAT('تم تحديث النقاط إلى ', u.points), NULL
            FROM " . self::$table . " u
            WHERE u.id = ?
            
            ORDER BY created_at DESC
            LIMIT ?
        ", [$userId, $userId, $limit]);
    }
    
    /**
     * التحقق من صلاحية المستخدم
     */
    public static function hasPermission(int $userId, string $permission): bool {
        $user = self::find($userId);
        if (!$user) return false;
        
        $permissions = [
            'admin' => ['admin', 'owner', 'member'],
            'owner' => ['owner'],
            'member' => ['member']
        ];
        
        return in_array($user['user_type'], $permissions[$permission] ?? []);
    }
}