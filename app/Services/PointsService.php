<?php
// app/Services/PointsService.php - نظام النقاط الكامل والمتقدم للمستخدمين

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Review.php';
require_once __DIR__ . '/../Models/Restaurant.php';

class PointsService {
    private static $pointsConfig = [
        'review' => POINTS_PER_REVIEW,        // 10 نقاط لكل تقييم
        'photo_upload' => 5,                  // 5 نقاط لكل صورة
        'daily_login' => 2,                   // 2 نقطة تسجيل دخول يومي
        'first_review' => 25,                 // 25 نقطة أول تقييم
        'top_100_owner' => 50,               // 50 نقطة لأصحاب أفضل 100
        'reply_to_review' => 3,              // 3 نقاط رد على تقييم
        'helpful_review' => 15,              // 15 نقطة تقييم مفيد
        'referral' => 20,                    // 20 نقطة دعوة صديق
        'profile_complete' => 10             // 10 نقاط إكمال الملف الشخصي
    ];
    
    /**
     * إضافة نقاط للمستخدم مع تسجيل العملية
     */
    public static function addPoints(int $userId, int $points, string $reason, array $meta = []): array {
        if ($points <= 0 || !$userId) {
            return ['success' => false, 'message' => 'عدد النقاط غير صحيح'];
        }
        
        // التحقق من وجود المستخدم
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'المستخدم غير موجود'];
        }
        
        // تسجيل العملية
        $logData = [
            'user_id' => $userId,
            'points' => $points,
            'reason' => $reason,
            'meta' => json_encode($meta),
            'balance_before' => (int)$user['points'],
            'balance_after' => (int)$user['points'] + $points,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // إضافة النقاط
        if (User::addPoints($userId, $points)) {
            self::logPointsTransaction($logData);
            return [
                'success' => true, 
                'message' => "تم إضافة {$points} نقطة ({$reason})",
                'new_balance' => (int)$user['points'] + $points
            ];
        }
        
        return ['success' => false, 'message' => 'فشل في إضافة النقاط'];
    }
    
    /**
     * خصم نقاط من المستخدم
     */
    public static function deductPoints(int $userId, int $points, string $reason, array $meta = []): array {
        if ($points <= 0 || !$userId) {
            return ['success' => false, 'message' => 'عدد النقاط غير صحيح'];
        }
        
        $user = User::find($userId);
        if (!$user || (int)$user['points'] < $points) {
            return ['success' => false, 'message' => 'رصيد غير كافي'];
        }
        
        $logData = [
            'user_id' => $userId,
            'points' => -$points,
            'reason' => $reason,
            'meta' => json_encode($meta),
            'balance_before' => (int)$user['points'],
            'balance_after' => (int)$user['points'] - $points,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (User::deductPoints($userId, $points)) {
            self::logPointsTransaction($logData);
            return [
                'success' => true,
                'message' => "تم خصم {$points} نقطة ({$reason})",
                'new_balance' => (int)$user['points'] - $points
            ];
        }
        
        return ['success' => false, 'message' => 'فشل في خصم النقاط'];
    }
    
    /**
     * معالجة نقاط التقييم تلقائياً
     */
    public static function processReviewPoints(int $reviewId): array {
        $review = Review::find($reviewId);
        if (!$review || !$review['user_id']) return ['success' => false];
        
        $userId = $review['user_id'];
        $points = self::$pointsConfig['review'];
        
        // مكافأة أول تقييم
        $firstReview = !query_one("SELECT id FROM reviews WHERE user_id = ? AND status = 'approved' LIMIT 1", [$userId]);
        if ($firstReview) {
            $points += self::$pointsConfig['first_review'];
        }
        
        // نقاط الصور
        $imagesCount = count(Review::getReviewImages($reviewId));
        $points += $imagesCount * self::$pointsConfig['photo_upload'];
        
        return self::addPoints($userId, $points, 'تقييم مطعم', [
            'review_id' => $reviewId,
            'restaurant_id' => $review['restaurant_id'],
            'images_count' => $imagesCount,
            'first_review' => $firstReview
        ]);
    }
    
    /**
     * نقاط تسجيل الدخول اليومي
     */
    public static function dailyLoginPoints(int $userId): array {
        $today = date('Y-m-d');
        $key = "daily_login_{$userId}_{$today}";
        
        if (session()->has($key)) {
            return ['success' => false, 'message' => 'لقد حصلت على نقاط اليوم بالفعل'];
        }
        
        session()->set($key, true);
        return self::addPoints($userId, self::$pointsConfig['daily_login'], 'تسجيل دخول يومي');
    }
    
    /**
     * مكافآت أصحاب أفضل 100 مطعم
     */
    public static function top100OwnerRewards(): void {
        $top100 = Top100::currentWeek(100);
        
        foreach ($top100 as $entry) {
            $restaurant = Restaurant::find($entry['restaurant_id']);
            if ($restaurant && $restaurant['owner_id']) {
                self::addPoints(
                    $restaurant['owner_id'], 
                    self::$pointsConfig['top_100_owner'], 
                    'مطعم في أفضل 100',
                    ['position' => $entry['position']]
                );
            }
        }
    }
    
    /**
     * حساب مستوى المستخدم حسب النقاط
     */
    public static function getUserLevel(int $points): array {
        $levels = [
            0 => ['name' => 'مبتدئ', 'color' => '#6c757d', 'badge' => 'fa-star'],
            100 => ['name' => 'محترف', 'color' => '#ffc107', 'badge' => 'fa-star'],
            500 => ['name' => 'خبير', 'color' => '#fd7e14', 'badge' => 'fa-star'],
            1500 => ['name' => 'ناقد', 'color' => '#e67e22', 'badge' => 'fa-trophy'],
            5000 => ['name' => 'أسطورة', 'color' => '#ff6b35', 'badge' => 'fa-crown']
        ];
        
        $level = ['name' => 'مبتدئ', 'color' => '#6c757d', 'badge' => 'fa-star'];
        foreach ($levels as $requiredPoints => $levelData) {
            if ($points >= $requiredPoints) {
                $level = $levelData;
            } else {
                break;
            }
        }
        
        return $level;
    }
    
    /**
     * لوحة إحصائيات النقاط للمستخدم
     */
    public static function userPointsStats(int $userId): array {
        $user = User::find($userId);
        if (!$user) return [];
        
        return [
            'current_points' => (int)$user['points'],
            'level' => self::getUserLevel((int)$user['points']),
            'recent_transactions' => self::getRecentTransactions($userId, 10),
            'top_earners' => self::getTopPointEarners(5),
            'daily_goal' => 50,
            'weekly_goal' => 200,
            'monthly_goal' => 1000
        ];
    }
    
    /**
     * سجل معاملات النقاط الأخيرة
     */
    private static function getRecentTransactions(int $userId, int $limit = 10): array {
        return query("
            SELECT * FROM points_transactions 
            WHERE user_id = ?
            ORDER BY created_at DESC 
            LIMIT ?
        ", [$userId, $limit]);
    }
    
    /**
     * أفضل المستخدمين في النقاط
     */
    private static function getTopPointEarners(int $limit = 5): array {
        return query("
            SELECT u.id, u.first_name, u.last_name, u.points,
                   COUNT(pt.id) as transactions_count
            FROM users u
            LEFT JOIN points_transactions pt ON u.id = pt.user_id
            WHERE u.status = 'active'
            GROUP BY u.id
            ORDER BY u.points DESC
            LIMIT ?
        ", [$limit]);
    }
    
    /**
     * تسجيل معاملة نقاط في قاعدة البيانات
     */
    private static function logPointsTransaction(array $data): bool {
        return execute("
            INSERT INTO points_transactions 
            (user_id, points, reason, meta, balance_before, balance_after, ip_address, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $data['user_id'],
            $data['points'],
            $data['reason'],
            $data['meta'],
            $data['balance_before'],
            $data['balance_after'],
            $data['ip_address'],
            $data['created_at']
        ]);
    }
    
    /**
     * التحقق من صلاحية استبدال النقاط
     */
    public static function canRedeem(int $userId, int $points): bool {
        $user = User::find($userId);
        return $user && (int)$user['points'] >= $points;
    }
    
    /**
     * قائمة المزايا القابلة للاستبدال بالنقاط
     */
    public static function getRewards(): array {
        return [
            ['name' => 'شعار مميز', 'points' => 100, 'description' => 'شعار ملون بجانب اسمك'],
            ['name' => 'تقييم مميز', 'points' => 50, 'description' => 'إبراز تقييمك في الأعلى'],
            ['name' => 'إعلان مطعم', 'points' => 200, 'description' => 'إعلان مطعمك لمدة أسبوع'],
            ['name' => 'إزالة إعلانات', 'points' => 300, 'description' => 'خالي من الإعلانات لشهر'],
            ['name' => 'شارة ذهبية', 'points' => 500, 'description' => 'شارة ذهبية مدى الحياة']
        ];
    }
    
    /**
     * استبدال النقاط بميزة
     */
    public static function redeemReward(int $userId, string $rewardType): array {
        $rewards = self::getRewards();
        $reward = null;
        
        foreach ($rewards as $r) {
            if (strpos(strtolower($r['name']), $rewardType) !== false) {
                $reward = $r;
                break;
            }
        }
        
        if (!$reward || !self::canRedeem($userId, $reward['points'])) {
            return ['success' => false, 'message' => 'النقاط غير كافية أو الميزة غير صحيحة'];
        }
        
        return self::deductPoints($userId, $reward['points'], 'استبدال: ' . $reward['name'], [
            'reward_type' => $rewardType
        ]);
    }
}