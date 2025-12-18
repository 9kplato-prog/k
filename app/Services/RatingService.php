<?php
// app/Services/RatingService.php - خدمة التقييمات المتقدمة والذكية

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Models/Restaurant.php';
require_once __DIR__ . '/../Models/Review.php';
require_once __DIR__ . '/../Models/User.php';

class RatingService {
    
    /**
     * إضافة تقييم جديد مع التحقق من الصحة
     */
    public static function addReview(int $restaurantId, int $rating, string $comment = '', ?int $userId = null, array $images = []): array {
        // التحقق من صحة التقييم
        if ($rating < 1 || $rating > MAX_RATING) {
            return ['success' => false, 'message' => 'التقييم يجب أن يكون بين 1-5 نجوم'];
        }
        
        if (strlen($comment) < MIN_REVIEW_LENGTH && empty($images)) {
            return ['success' => false, 'message' => "التعليق يجب أن يكون {$MIN_REVIEW_LENGTH} حرف على الأقل أو أرفق صور"];
        }
        
        // التحقق من عدم وجود تقييم سابق
        if ($userId && !Review::canReview($userId, $restaurantId)) {
            return ['success' => false, 'message' => 'لقد قيّمت هذا المطعم من قبل'];
        }
        
        // التحقق من وجود المطعم
        $restaurant = Restaurant::find($restaurantId);
        if (!$restaurant || $restaurant['status'] !== 'active') {
            return ['success' => false, 'message' => 'المطعم غير موجود أو غير مفعّل'];
        }
        
        // حفظ التقييم
        $reviewData = [
            'restaurant_id' => $restaurantId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => sanitize_input($comment),
            'status' => 'pending' // يحتاج موافقة الأدمن
        ];
        
        if (!Review::create($reviewData)) {
            return ['success' => false, 'message' => 'فشل في حفظ التقييم'];
        }
        
        $reviewId = last_insert_id();
        
        // حفظ الصور
        foreach ($images as $image) {
            if ($filename = upload_image($image, 'reviews', 800, 600)) {
                Review::addImage($reviewId, $filename);
            }
        }
        
        // إضافة نقاط
        if ($userId) {
            User::addPoints($userId, POINTS_PER_REVIEW);
        }
        
        return [
            'success' => true, 
            'message' => 'تم إرسال تقييمك للمراجعة وسيظهر بعد الموافقة',
            'review_id' => $reviewId
        ];
    }
    
    /**
     * حساب معدل التقييم الذكي (Bayesian Average)
     */
    public static function calculateSmartAverage(int $restaurantId): float {
        $reviews = Review::getByRestaurant($restaurantId, 0, 1, 'approved');
        $approvedReviews = $reviews['reviews'];
        
        if (empty($approvedReviews)) {
            return 0.0;
        }
        
        $sum = 0;
        $count = 0;
        foreach ($approvedReviews as $review) {
            $sum += $review['rating'];
            $count++;
        }
        
        $average = $sum / $count;
        
        // Bayesian Average لتحسين الدقة مع عدد قليل من التقييمات
        $minReviews = 10;
        $avgRatingGlobal = 3.5; // متوسط عام افتراضي
        
        if ($count < $minReviews) {
            $bayesianAvg = ($average * $count + $avgRatingGlobal * $minReviews) / ($count + $minReviews);
            return round($bayesianAvg, 2);
        }
        
        return round($average, 2);
    }
    
    /**
     * توزيع التقييمات (1-5 نجوم)
     */
    public static function getRatingDistribution(int $restaurantId): array {
        return Review::ratingDistribution($restaurantId);
    }
    
    /**
     * التحقق من جودة التقييم (Anti-Spam)
     */
    public static function isQualityReview(string $comment, int $rating, array $images = []): bool {
        $textLength = strlen(trim($comment));
        $hasImages = !empty($images);
        
        // شروط الجودة
        if ($textLength >= MIN_REVIEW_LENGTH || $hasImages) {
            return true;
        }
        
        // شروط إضافية للتقييمات القصيرة
        $suspiciousWords = ['بدي', 'لايعجبني', 'سيء', 'ممتاز جداً', 'أفضل مطعم'];
        $commentWords = explode(' ', strtolower($comment));
        
        $suspiciousCount = 0;
        foreach ($suspiciousWords as $word) {
            if (in_array($word, $commentWords)) {
                $suspiciousCount++;
            }
        }
        
        // إذا كان التقييم متطرف (1 أو 5) مع كلمات مشبوهة
        if (($rating == 1 || $rating == 5) && $suspiciousCount >= 1) {
            return false;
        }
        
        return true;
    }
    
    /**
     * اقتراحات التقييم بناءً على بيانات المستخدم
     */
    public static function getRatingSuggestions(int $userId): array {
        if (!$userId) return [];
        
        // المطاعم التي قيّمها المستخدم بتقييم عالي
        $userHighRatings = query("
            SELECT r.id, AVG(rev.rating) as avg_rating
            FROM reviews rev
            JOIN restaurants r ON rev.restaurant_id = r.id
            WHERE rev.user_id = ? AND rev.rating >= 4 AND rev.status = 'approved'
            GROUP BY r.id
            LIMIT 5
        ", [$userId]);
        
        $suggestions = [];
        foreach ($userHighRatings as $highRated) {
            // مطاعم مشابهة في نفس الفئة والمدينة
            $similar = query("
                SELECT r.id, r.name, c.name as category_name
                FROM restaurants r
                JOIN categories c ON r.category_id = c.id
                WHERE r.category_id = (SELECT category_id FROM restaurants WHERE id = ?)
                  AND r.city = (SELECT city FROM restaurants WHERE id = ?)
                  AND r.id != ?
                  AND r.status = 'active'
                ORDER BY RAND()
                LIMIT 3
            ", [$highRated['id'], $highRated['id'], $highRated['id']]);
            
            $suggestions = array_merge($suggestions, $similar);
        }
        
        return array_slice($suggestions, 0, 10);
    }
    
    /**
     * تحليل المشاعر في التعليق (Sentiment Analysis بسيط)
     */
    public static function analyzeSentiment(string $comment): string {
        $positiveWords = ['ممتاز', 'رائع', 'لذيذ', 'أفضل', 'مذهل', 'خيالي', 'ممتع', 'نظيف', 'سريع', 'ودود'];
        $negativeWords = ['سيء', 'رديء', 'قذر', 'بطيء', 'بارد', 'حار', 'غير نظيف', 'مستحيل', 'لا ينصح'];
        $neutralWords = ['عادي', 'مقبول', 'جيد', 'متوسط'];
        
        $commentLower = strtolower($comment);
        $words = explode(' ', $commentLower);
        
        $positiveCount = 0;
        $negativeCount = 0;
        $neutralCount = 0;
        
        foreach ($words as $word) {
            if (in_array($word, $positiveWords)) $positiveCount++;
            if (in_array($word, $negativeWords)) $negativeCount++;
            if (in_array($word, $neutralWords)) $neutralCount++;
        }
        
        if ($positiveCount > $negativeCount + $neutralCount) {
            return 'positive';
        } elseif ($negativeCount > $positiveCount + $neutralCount) {
            return 'negative';
        } else {
            return 'neutral';
        }
    }
    
    /**
     * حساب التقييم المتوقع بناءً على تاريخ المستخدم
     */
    public static function predictUserRating(int $userId, int $restaurantId): float {
        if (!$userId) return 3.5; // متوسط عام
        
        // متوسط تقييمات المستخدم
        $userAvg = query_one("
            SELECT AVG(rating) as avg_rating 
            FROM reviews 
            WHERE user_id = ? AND status = 'approved'
        ", [$userId]);
        
        $userAverage = (float)($userAvg['avg_rating'] ?? 3.5);
        
        // متوسط تقييمات المطعم
        $restaurantAvg = Restaurant::find($restaurantId);
        $restaurantAverage = (float)($restaurantAvg['average_rating'] ?? 3.5);
        
        // المتوسط المرجح
        return round(($userAverage * 0.6 + $restaurantAverage * 0.4), 1);
    }
    
    /**
     * الحصول على أفضل التقييمات للمطعم (Top Reviews)
     */
    public static function getTopReviews(int $restaurantId, int $limit = 5): array {
        return query("
            SELECT rev.*, u.first_name, u.last_name, u.avatar,
                   COUNT(ri.id) as images_count
            FROM reviews rev
            JOIN users u ON rev.user_id = u.id
            LEFT JOIN review_images ri ON rev.id = ri.review_id
            WHERE rev.restaurant_id = ? AND rev.status = 'approved'
            GROUP BY rev.id
            ORDER BY rev.rating DESC, rev.created_at DESC
            LIMIT ?
        ", [$restaurantId, $limit]);
    }
    
    /**
     * التقييمات الأحدث والمفيدة
     */
    public static function getRecentHelpfulReviews(int $restaurantId, int $limit = 5): array {
        return query("
            SELECT rev.*, u.first_name, u.last_name,
                   (LENGTH(rev.comment) / 10 + COUNT(ri.id) * 5) as helpful_score
            FROM reviews rev
            JOIN users u ON rev.user_id = u.id
            LEFT JOIN review_images ri ON rev.id = ri.review_id
            WHERE rev.restaurant_id = ? AND rev.status = 'approved'
            GROUP BY rev.id
            ORDER BY helpful_score DESC, rev.created_at DESC
            LIMIT ?
        ", [$restaurantId, $limit]);
    }
    
    /**
     * إحصائيات التقييم الشاملة للمطعم
     */
    public static function getRestaurantRatingStats(int $restaurantId): array {
        $distribution = self::getRatingDistribution($restaurantId);
        $topReviews = self::getTopReviews($restaurantId, 3);
        
        $stats = [
            'average_rating' => self::calculateSmartAverage($restaurantId),
            'total_reviews' => count($distribution),
            'distribution' => [],
            'top_reviews' => $topReviews,
            'quality_score' => 0
        ];
        
        // توزيع النجوم
        for ($i = 1; $i <= 5; $i++) {
            $found = false;
            foreach ($distribution as $dist) {
                if ((int)$dist['rating'] === $i) {
                    $stats['distribution'][$i] = [
                        'count' => (int)$dist['count'],
                        'percentage' => (float)$dist['percentage']
                    ];
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $stats['distribution'][$i] = ['count' => 0, 'percentage' => 0];
            }
        }
        
        return $stats;
    }
}