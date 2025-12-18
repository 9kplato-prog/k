<?php
// app/Models/Top100.php - نموذج أفضل 100 مطعم أسبوعياً

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class Top100 {
    private static $table = 'top_100_restaurants';
    
    /**
     * إنشاء ترتيب أسبوعي جديد لأفضل 100 مطعم
     */
    public static function generateWeeklyRanking(): bool {
        if (!TOP_100_WEEKLY) return false;
        
        $week = date('W');
        $year = date('Y');
        
        // حذف الترتيب السابق لهذا الأسبوع
        self::clearWeeklyRanking($week, $year);
        
        // حساب أفضل 100 مطعم حسب معايير التقييم
        $topRestaurants = query("
            SELECT r.id, 
                   r.name, r.city, r.average_rating, r.total_reviews,
                   AVG(rev.rating) as confirmed_rating,
                   COUNT(rev.id) as total_reviews_count,
                   COUNT(CASE WHEN rev.status = 'approved' AND rev.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as recent_reviews,
                   (r.average_rating * 0.4 + 
                    LOG(GREATest(1, r.total_reviews)) * 0.3 + 
                    COUNT(CASE WHEN rev.rating >= 4.5 THEN 1 END) * 0.2 + 
                    COUNT(CASE WHEN rev.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) * 0.1) as score
            FROM restaurants r
            LEFT JOIN reviews rev ON r.id = rev.restaurant_id
            WHERE r.status = 'active'
            GROUP BY r.id
            HAVING score > 0
            ORDER BY score DESC
            LIMIT ?
        ", [TOP_100_LIMIT]);
        
        $position = 1;
        foreach ($topRestaurants as $restaurant) {
            execute("
                INSERT INTO " . self::$table . " 
                (restaurant_id, week_number, year, position, score, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())
            ", [
                $restaurant['id'],
                $week,
                $year,
                $position,
                round($restaurant['score'], 2)
            ]);
            $position++;
        }
        
        return true;
    }
    
    /**
     * جلب أفضل 100 مطعم لهذا الأسبوع
     */
    public static function currentWeek(int $limit = TOP_100_LIMIT): array {
        return query("
            SELECT t.*, 
                   r.name, r.city, r.logo, r.address, r.average_rating, r.total_reviews,
                   c.name as category_name, c.icon as category_icon,
                   u.first_name, u.last_name as owner_name
            FROM " . self::$table . " t
            JOIN restaurants r ON t.restaurant_id = r.id
            LEFT JOIN categories c ON r.category_id = c.id
            LEFT JOIN users u ON r.owner_id = u.id
            WHERE t.week_number = ? AND t.year = ?
              AND r.status = 'active'
            ORDER BY t.position ASC
            LIMIT ?
        ", [date('W'), date('Y'), $limit]);
    }
    
    /**
     * جلب أفضل 10 مطاعم (للعرض الرئيسي)
     */
    public static function top10(): array {
        return array_slice(self::currentWeek(10), 0, 10);
    }
    
    /**
     * البحث عن ترتيب مطعم معين
     */
    public static function findRestaurant(int $restaurantId): ?array {
        return query_one("
            SELECT t.*, r.name, r.city
            FROM " . self::$table . " t
            JOIN restaurants r ON t.restaurant_id = r.id
            WHERE t.restaurant_id = ? AND t.week_number = ? AND t.year = ?
            ORDER BY t.position ASC
            LIMIT 1
        ", [$restaurantId, date('W'), date('Y')]);
    }
    
    /**
     * جلب إحصائيات أفضل 100
     */
    public static function stats(): array {
        $currentWeek = date('W');
        $currentYear = date('Y');
        
        return [
            'current_week' => $currentWeek,
            'current_year' => $currentYear,
            'total' => (int)query_one("
                SELECT COUNT(*) as count 
                FROM " . self::$table . " 
                WHERE week_number = ? AND year = ?
            ", [$currentWeek, $currentYear])['count'] ?? 0,
            'generated_at' => query_one("
                SELECT MAX(created_at) as generated_at 
                FROM " . self::$table . " 
                WHERE week_number = ? AND year = ?
            ", [$currentWeek, $currentYear])['generated_at'] ?? null,
            'avg_score' => (float)query_one("
                SELECT AVG(score) as avg 
                FROM " . self::$table . " 
                WHERE week_number = ? AND year = ?
            ", [$currentWeek, $currentYear])['avg'] ?? 0
        ];
    }
    
    /**
     * حذف ترتيب الأسبوع الحالي
     */
    public static function clearWeeklyRanking(int $week = null, int $year = null): bool {
        $week = $week ?? date('W');
        $year = $year ?? date('Y');
        
        return execute(
            "DELETE FROM " . self::$table . " WHERE week_number = ? AND year = ?", 
            [$week, $year]
        );
    }
    
    /**
     * تحديث ترتيب مطعم معين
     */
    public static function updatePosition(int $restaurantId, int $newPosition): bool {
        $currentWeek = date('W');
        $currentYear = date('Y');
        
        // حذف الترتيب الحالي
        execute("DELETE FROM " . self::$table . " WHERE restaurant_id = ? AND week_number = ? AND year = ?", 
            [$restaurantId, $currentWeek, $currentYear]);
        
        // إضافة الترتيب الجديد
        return execute("
            INSERT INTO " . self::$table . " 
            (restaurant_id, week_number, year, position, score, created_at) 
            VALUES (?, ?, ?, ?, 0, NOW())
        ", [$restaurantId, $currentWeek, $currentYear, $newPosition]);
    }
    
    /**
     * جلب تاريخ الترتيبات الأسبوعية
     */
    public static function weeklyHistory(int $limit = 12): array {
        return query("
            SELECT DISTINCT week_number, year, 
                   MIN(position) as min_position,
                   MAX(position) as max_position,
                   COUNT(*) as restaurants_count,
                   MAX(created_at) as generated_at
            FROM " . self::$table . "
            GROUP BY week_number, year
            ORDER BY year DESC, week_number DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * التحقق من وجود ترتيب لهذا الأسبوع
     */
    public static function hasCurrentWeekRanking(): bool {
        $currentWeek = date('W');
        $currentYear = date('Y');
        
        $count = query_one("
            SELECT COUNT(*) as count 
            FROM " . self::$table . " 
            WHERE week_number = ? AND year = ?
        ", [$currentWeek, $currentYear]);
        
        return (int)($count['count'] ?? 0) > 0;
    }
    
    /**
     * جلب المطاعم الجديدة في أفضل 100 هذا الأسبوع
     */
    public static function newEntries(): array {
        $currentWeek = date('W');
        $currentYear = date('Y');
        $prevWeek = $currentWeek - 1;
        $prevYear = $currentYear;
        
        if ($prevWeek < 1) {
            $prevWeek = 52;
            $prevYear--;
        }
        
        return query("
            SELECT t1.*, r.name, r.city
            FROM " . self::$table . " t1
            JOIN restaurants r ON t1.restaurant_id = r.id
            WHERE t1.week_number = ? AND t1.year = ?
              AND NOT EXISTS (
                  SELECT 1 FROM " . self::$table . " t2 
                  WHERE t2.restaurant_id = t1.restaurant_id 
                    AND t2.week_number = ? AND t2.year = ?
              )
            ORDER BY t1.position ASC
        ", [$currentWeek, $currentYear, $prevWeek, $prevYear]);
    }
    
    /**
     * المطاعم التي خرجت من أفضل 100
     */
    public static function droppedOut(): array {
        $currentWeek = date('W');
        $currentYear = date('Y');
        $prevWeek = $currentWeek - 1;
        $prevYear = $currentYear;
        
        if ($prevWeek < 1) {
            $prevWeek = 52;
            $prevYear--;
        }
        
        return query("
            SELECT t2.*, r.name, r.city
            FROM " . self::$table . " t2
            JOIN restaurants r ON t2.restaurant_id = r.id
            WHERE t2.week_number = ? AND t2.year = ?
              AND NOT EXISTS (
                  SELECT 1 FROM " . self::$table . " t1 
                  WHERE t1.restaurant_id = t2.restaurant_id 
                    AND t1.week_number = ? AND t1.year = ?
              )
            ORDER BY t2.position ASC
        ", [$prevWeek, $prevYear, $currentWeek, $currentYear]);
    }
    
    /**
     * إحصائيات المطاعم في أفضل 100 حسب المدينة
     */
    public static function cityStats(): array {
        return query("
            SELECT r.city, 
                   COUNT(t.id) as top100_count,
                   AVG(t.position) as avg_position
            FROM " . self::$table . " t
            JOIN restaurants r ON t.restaurant_id = r.id
            WHERE t.week_number = ? AND t.year = ?
            GROUP BY r.city
            ORDER BY top100_count DESC
            LIMIT 10
        ", [date('W'), date('Y')]);
    }
    
    /**
     * إحصائيات المطاعم في أفضل 100 حسب الفئة
     */
    public static function categoryStats(): array {
        return query("
            SELECT c.name as category_name,
                   COUNT(t.id) as top100_count,
                   AVG(t.position) as avg_position
            FROM " . self::$table . " t
            JOIN restaurants r ON t.restaurant_id = r.id
            LEFT JOIN categories c ON r.category_id = c.id
            WHERE t.week_number = ? AND t.year = ?
            GROUP BY c.id, c.name
            ORDER BY top100_count DESC
            LIMIT 10
        ", [date('W'), date('Y')]);
    }
    
    /**
     * تشغيل تلقائي لتوليد الترتيب كل أحد (اختياري)
     */
    public static function autoGenerateIfNeeded(): bool {
        if (date('N') === 1 && !self::hasCurrentWeekRanking()) { // الإثنين
            return self::generateWeeklyRanking();
        }
        return false;
    }
    
    /**
     * جلب المنافسون الأقرب للمطعم (أفضل 100)
     */
    public static function competitors(int $restaurantId, int $limit = 5): array {
        $currentRanking = self::findRestaurant($restaurantId);
        if (!$currentRanking) return [];
        
        return query("
            SELECT t.*, r.name, r.city, r.average_rating
            FROM " . self::$table . " t
            JOIN restaurants r ON t.restaurant_id = r.id
            WHERE t.week_number = ? AND t.year = ? 
              AND t.position BETWEEN ?-3 AND ?+3
              AND t.restaurant_id != ?
            ORDER BY ABS(t.position - ?) ASC
            LIMIT ?
        ", [
            date('W'), date('Y'),
            $currentRanking['position'], $currentRanking['position'],
            $restaurantId, $currentRanking['position'], $limit
        ]);
    }
}