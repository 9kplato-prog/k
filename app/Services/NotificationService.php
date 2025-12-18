<?php
// app/Services/NotificationService.php - نظام الإشعارات الكامل (Web + Email + Database)

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Restaurant.php';
require_once __DIR__ . '/../Models/Review.php';

class NotificationService {
    private static $table = 'notifications';
    
    /**
     * إرسال إشعار جديد لمستخدم معين
     */
    public static function send(int $userId, string $title, string $message, string $type = 'info', array $data = []): bool {
        $user = User::find($userId);
        if (!$user) return false;
        
        $notification = [
            'user_id' => $userId,
            'title' => sanitize_input($title),
            'message' => sanitize_input($message),
            'type' => $type,
            'data' => json_encode($data),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // حفظ في قاعدة البيانات
        execute("INSERT INTO " . self::$table . " (" . implode(', ', array_keys($notification)) . ") VALUES (:" . implode(', :', array_keys($notification)) . ")", $notification);
        
        // إشعار Web Push (إذا كان متاح)
        self::sendWebPush($userId, $title, $message, $data);
        
        // إشعار Email (اختياري)
        if (setting('email_notifications', '1') === '1') {
            self::sendEmailNotification($user, $title, $message, $data);
        }
        
        return true;
    }
    
    /**
     * إرسال إشعار جماعي لجميع المستخدمين
     */
    public static function broadcast(string $title, string $message, string $type = 'info', array $userIds = []): bool {
        $users = [];
        if (empty($userIds)) {
            $users = query("SELECT id FROM users WHERE status = 'active'");
        } else {
            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';
            $users = query("SELECT id FROM users WHERE id IN ({$placeholders}) AND status = 'active'", $userIds);
        }
        
        $sent = 0;
        foreach ($users as $user) {
            if (self::send($user['id'], $title, $message, $type)) {
                $sent++;
            }
        }
        
        return $sent > 0;
    }
    
    /**
     * إشعارات أساسية للأحداث المهمة
     */
    
    // إشعار موافقة تقييم
    public static function reviewApproved(int $reviewId): bool {
        $review = Review::find($reviewId);
        if (!$review || !$review['user_id']) return false;
        
        $restaurant = Restaurant::find($review['restaurant_id']);
        return self::send($review['user_id'], '✅ تقييمك تمت الموافقة عليه', 
            "تم نشر تقييمك لمطعم {$restaurant['name']} بنجاح!", 'success', [
                'type' => 'review_approved',
                'review_id' => $reviewId,
                'restaurant_id' => $restaurant['restaurant_id'],
                'rating' => $review['rating']
            ]);
    }
    
    // إشعار رد صاحب المطعم
    public static function ownerReply(int $reviewId, string $reply): bool {
        $review = Review::find($reviewId);
        if (!$review || !$review['user_id']) return false;
        
        return self::send($review['user_id'], '💬 رد من صاحب المطعم', 
            "رد صاحب المطعم على تقييمك: "{$reply}"", 'info', [
                'type' => 'owner_reply',
                'review_id' => $reviewId
            ]);
    }
    
    // إشعار دخول مطعم لأفضل 100
    public static function top100Entry(int $restaurantId, int $position): bool {
        $restaurant = Restaurant::find($restaurantId);
        if (!$restaurant || !$restaurant['owner_id']) return false;
        
        return self::send($restaurant['owner_id'], '🏆 مطعمك في أفضل 100!', 
            "مطعمك {$restaurant['name']} في المركز #{$position} من أفضل 100 مطعم هذا الأسبوع! 🎉", 'success', [
                'type' => 'top100_entry',
                'position' => $position,
                'restaurant_id' => $restaurantId
            ]);
    }
    
    // إشعار انخفاض في الترتيب
    public static function top100Drop(int $restaurantId, int $oldPosition, int $newPosition): bool {
        $restaurant = Restaurant::find($restaurantId);
        if (!$restaurant || !$restaurant['owner_id']) return false;
        
        return self::send($restaurant['owner_id'], '📉 تغيير في ترتيب مطعمك', 
            "مطعمك {$restaurant['name']} تحرك من المركز #{$oldPosition} إلى #{$newPosition}", 'warning', [
                'type' => 'top100_drop',
                'old_position' => $oldPosition,
                'new_position' => $newPosition
            ]);
    }
    
    /**
     * جلب إشعارات المستخدم
     */
    public static function getUserNotifications(int $userId, int $limit = 20, bool $unreadOnly = false): array {
        $sql = "SELECT * FROM " . self::$table . " WHERE user_id = ?";
        $params = [$userId];
        
        if ($unreadOnly) {
            $sql .= " AND is_read = 0";
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ?";
        $params[] = $limit;
        
        $notifications = query($sql, $params);
        
        // تحديث حالة القراءة
        if ($unreadOnly) {
            execute("UPDATE " . self::$table . " SET is_read = 1 WHERE user_id = ? AND is_read = 0", [$userId]);
        }
        
        return [
            'notifications' => $notifications,
            'unread_count' => self::getUnreadCount($userId)
        ];
    }
    
    /**
     * عدد الإشعارات غير المقروءة
     */
    public static function getUnreadCount(int $userId): int {
        $count = query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE user_id = ? AND is_read = 0", [$userId]);
        return (int)($count['count'] ?? 0);
    }
    
    /**
     * حذف جميع إشعارات المستخدم
     */
    public static function clearAll(int $userId): bool {
        return execute("DELETE FROM " . self::$table . " WHERE user_id = ?", [$userId]);
    }
    
    /**
     * Web Push Notifications
     */
    private static function sendWebPush(int $userId, string $title, string $message, array $data): void {
        if (!setting('web_push_enabled', '0')) return;
        
        // جلب subscription tokens للمستخدم
        $subscriptions = query("SELECT push_token FROM user_push_subscriptions WHERE user_id = ?", [$userId]);
        
        foreach ($subscriptions as $sub) {
            if (empty($sub['push_token'])) continue;
            
            $payload = [
                'title' => $title,
                'body' => $message,
                'icon' => assets_url('images/logos/nuqtaha-icon.png'),
                'badge' => assets_url('images/badge.png'),
                'data' => $data,
                'tag' => 'nuqtaha-notification'
            ];
            
            // إرسال عبر Web Push Protocol (يحتاج Service Worker)
            self::sendPushNotification($sub['push_token'], $payload);
        }
    }
    
    /**
     * Email Notifications
     */
    private static function sendEmailNotification(array $user, string $title, string $message, array $data): bool {
        $emailConfig = [
            'host' => setting('smtp_host'),
            'port' => (int)setting('smtp_port'),
            'username' => setting('smtp_user'),
            'password' => setting('smtp_pass'),
            'from_email' => setting('from_email'),
            'from_name' => setting('from_name')
        ];
        
        $subject = "نقطها - {$title}";
        $htmlMessage = self::buildEmailTemplate($user, $title, $message, $data);
        
        return self::sendMail($user['email'], $subject, $htmlMessage, $emailConfig);
    }
    
    /**
     * إرسال بريد إلكتروني باستخدام PHPMailer
     */
    private static function sendMail(string $to, string $subject, string $message, array $config): bool {
        if (!class_exists('PHPMailerPHPMailerPHPMailer')) {
            require_once APP_PATH . '/vendor/PHPMailer/PHPMailer.php';
            require_once APP_PATH . '/vendor/PHPMailer/SMTP.php';
        }
        
        $mail = new PHPMailerPHPMailerPHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = PHPMailerPHPMailerPHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $config['port'];
            $mail->CharSet = 'UTF-8';
            
            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($to);
            
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email failed: {$mail->ErrorInfo}");
            return false;
        }
    }
    
    /**
     * قالب البريد الإلكتروني
     */
    private static function buildEmailTemplate(array $user, string $title, string $message, array $data): string {
        $points = PointsService::getUserLevel((int)$user['points']);
        
        return "
        <!DOCTYPE html>
        <html dir='rtl'>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Cairo', Arial, sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #ff6b35, #2a9d8f); color: white; padding: 30px; text-align: center; }
                .content { padding: 40px; }
                .footer { background: #264653; color: white; padding: 20px; text-align: center; font-size: 14px; }
                .btn { background: #ff6b35; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block; font-weight: bold; }
                .points-badge { background: {$points['color']}; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔔 {$title}</h1>
                    <span class='points-badge'><i class='{$points['badge']}'></i> {$points['name']}</span>
                </div>
                <div class='content'>
                    <p>مرحباً {$user['first_name']} {$user['last_name']},</p>
                    <div style='background: #f8f9fa; padding: 20px; border-radius: 10px; border-right: 4px solid #ff6b35; margin: 20px 0;'>
                        {$message}
                    </div>
                    " . (isset($data['cta_url']) ? "<a href='" . htmlspecialchars($data['cta_url']) . "' class='btn'>عرض التفاصيل</a>" : '') . "
                </div>
                <div class='footer'>
                    <p>منصة <strong>نقطها</strong> | أفضل منصة تقييم المطاعم</p>
                    <p><a href='" . SITE_URL . "' style='color: #ff6b35;'>زيارة الموقع</a></p>
                </div>
            </div>
        </body>
        </html>";
    }
}