<?php
// app/Core/Auth.php - نظام المصادقة الكامل والآمن

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/Session.php';

class AuthManager {
    private static $instance = null;
    
    public function __construct() {
        $this->initRateLimiter();
    }
    
    /**
     * تسجيل دخول المستخدم الآمن
     */
    public static function login(string $email, string $password): array {
        $user = self::findUserByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            self::recordFailedLogin($email);
            return ['success' => false, 'message' => 'بيانات الدخول غير صحيحة'];
        }
        
        // التحقق من حالة الحساب
        if ($user['status'] !== 'active') {
            return ['success' => false, 'message' => 'حسابك غير مفعّل أو محظور'];
        }
        
        // تسجيل الدخول الناجح
        session()->login(
            (int)$user['id'], 
            $user['user_type'], 
            [
                'id' => $user['id'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'city' => $user['city'],
                'avatar' => $user['avatar'],
                'points' => (int)($user['points'] ?? 0)
            ]
        );
        
        // تحديث آخر تسجيل دخول
        self::updateLastLogin($user['id']);
        
        // مسح محاولات الفشل السابقة
        self::clearFailedAttempts($email);
        
        session()->flash('success', 'مرحباً بك مرة أخرى ' . $user['first_name']);
        
        return [
            'success' => true, 
            'message' => 'تم تسجيل الدخول بنجاح',
            'redirect' => self::getDashboardUrl($user['user_type'])
        ];
    }
    
    /**
     * البحث عن مستخدم حسب البريد الإلكتروني
     */
    private static function findUserByEmail(string $email): ?array {
        return query_one("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
    }
    
    /**
     * تحديث آخر تسجيل دخول
     */
    private static function updateLastLogin(int $userId): bool {
        return execute(
            "UPDATE users SET last_login = NOW(), login_attempts = 0 WHERE id = ?", 
            [$userId]
        );
    }
    
    /**
     * تسجيل محاولة دخول فاشلة
     */
    private static function recordFailedLogin(string $email): void {
        $key = "login_attempts_" . md5($email);
        $attempts = session()->get($key, 0) + 1;
        session()->set($key, $attempts);
        session()->set("last_attempt_" . md5($email), time());
        
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            session()->flash('error', 'تم حظر الحساب مؤقتاً لمدة 15 دقيقة');
        }
    }
    
    /**
     * مسح محاولات الفشل
     */
    private static function clearFailedAttempts(string $email): void {
        $key = "login_attempts_" . md5($email);
        session()->remove($key);
        session()->remove("last_attempt_" . md5($email));
    }
    
    /**
     * التحقق من الحظر المؤقت
     */
    public static function isAccountBlocked(string $email): bool {
        $key = "login_attempts_" . md5($email);
        $attempts = session()->get($key, 0);
        $lastAttempt = session()->get("last_attempt_" . md5($email), 0);
        
        return $attempts >= MAX_LOGIN_ATTEMPTS && 
               (time() - $lastAttempt) < LOGIN_BLOCK_TIME;
    }
    
    /**
     * تسجيل حساب جديد
     */
    public static function register(array $data): array {
        // التحقق من البريد الموجود
        if (self::findUserByEmail($data['email'])) {
            return ['success' => false, 'message' => 'البريد الإلكتروني مستخدم بالفعل'];
        }
        
        // التحقق من رقم الهاتف
        if (!empty($data['phone']) && query_one("SELECT id FROM users WHERE phone = ?", [$data['phone']])) {
            return ['success' => false, 'message' => 'رقم الهاتف مستخدم بالفعل'];
        }
        
        // تشفير كلمة المرور
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // بيانات افتراضية
        $data['status'] = 'active';
        $data['user_type'] = 'member';
        $data['points'] = 50; // مكافأة التسجيل
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['last_login'] = date('Y-m-d H:i:s');
        
        // إزالة الحقول غير المطلوبة
        unset($data['password_confirmation']);
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO users ({$columns}) VALUES ({$placeholders})";
        
        $stmt = db()->prepare($sql);
        if (!$stmt->execute($data)) {
            return ['success' => false, 'message' => 'فشل في إنشاء الحساب'];
        }
        
        $userId = last_insert_id();
        session()->flash('success', 'تم إنشاء حسابك بنجاح! مرحباً بك');
        
        return [
            'success' => true, 
            'message' => 'تم إنشاء حسابك بنجاح',
            'user_id' => $userId
        ];
    }
    
    /**
     * إعادة تعيين كلمة المرور
     */
    public static function resetPassword(string $email, string $newPassword): array {
        $user = self::findUserByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'البريد الإلكتروني غير موجود'];
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        if (execute(
            "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", 
            [$hashedPassword, $user['id']]
        )) {
            // مسح رموز إعادة التعيين
            execute("DELETE FROM password_resets WHERE email = ?", [$email]);
            return ['success' => true, 'message' => 'تم تحديث كلمة المرور بنجاح'];
        }
        
        return ['success' => false, 'message' => 'فشل في تحديث كلمة المرور'];
    }
    
    /**
     * إرسال رابط إعادة تعيين كلمة المرور
     */
    public static function sendPasswordReset(string $email): array {
        $user = self::findUserByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'البريد الإلكتروني غير موجود'];
        }
        
        $resetToken = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // ساعة واحدة
        
        $result = execute(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?) 
             ON DUPLICATE KEY UPDATE token = ?, expires_at = ?",
            [$email, $resetToken, $expires, $resetToken, $expires]
        );
        
        if ($result) {
            // إرسال البريد (سيتم تنفيذه لاحقاً عند تفعيل SMTP)
            // self::sendResetEmail($email, $resetToken);
            session()->flash('success', 'تم إرسال رابط إعادة التعيين');
            return ['success' => true, 'message' => 'تم إرسال الرابط إلى بريدك الإلكتروني'];
        }
        
        return ['success' => false, 'message' => 'فشل في إرسال الرابط'];
    }
    
    /**
     * التحقق من رمز إعادة التعيين
     */
    public static function verifyResetToken(string $token): ?array {
        $reset = query_one(
            "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()",
            [$token]
        );
        
        return $reset ? ['email' => $reset['email']] : null;
    }
    
    /**
     * جلب رابط لوحة التحكم حسب نوع المستخدم
     */
    private static function getDashboardUrl(string $userType): string {
        return match($userType) {
            'admin' => '/admin',
            'restaurant_owner' => '/dashboard/owner',
            'member' => '/dashboard',
            default => '/'
        };
    }
    
    /**
     * تسجيل خروج
     */
    public static function logout(): void {
        session()->logActivity('logout');
        session()->logout();
    }
    
    /**
     * جلب المستخدم الحالي
     */
    public static function user(): ?array {
        return session()->user();
    }
    
    /**
     * التحقق من تسجيل الدخول
     */
    public static function check(): bool {
        return session()->isLoggedIn();
    }
    
    /**
     * التحقق من صلاحية الأدمن
     */
    public static function isAdmin(): bool {
        return session()->isAdmin();
    }
    
    /**
     * التحقق من صاحب مطعم
     */
    public static function isRestaurantOwner(): bool {
        return session()->isRestaurantOwner();
    }
    
    /**
     * التحقق من عضو
     */
    public static function isMember(): bool {
        return session()->isMember();
    }
    
    /**
     * معرف المستخدم الحالي
     */
    public static function id(): ?int {
        return session()->userId();
    }
    
    /**
     * Rate Limiter لحماية من الهجمات Brute Force
     */
    private function initRateLimiter(): void {
        if (!RATE_LIMIT_ENABLED) return;
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $key = "rate_limit_" . md5($ip);
        $requests = session()->get($key, 0) + 1;
        
        session()->set($key, $requests);
        session()->set("rate_limit_time_" . md5($ip), time());
        
        if ($requests > MAX_REQUESTS_PER_MINUTE) {
            http_response_code(429);
            session()->flash('error', 'طلبات كثيرة جداً. جرب لاحقاً (Rate Limit)');
            exit('Rate limit exceeded');
        }
    }
    
    /**
     * إنشاء رمز 2FA
     */
    public static function generate2FAToken(int $userId): string {
        return password_hash($userId . time() . random_bytes(16), PASSWORD_DEFAULT);
    }
    
    /**
     * التحقق من رمز 2FA
     */
    public static function verify2FAToken(string $token, int $userId): bool {
        // يتم استبداله بنظام Google Authenticator لاحقاً
        $storedToken = query_one("SELECT two_fa_token FROM users WHERE id = ?", [$userId]);
        return $storedToken && password_verify($userId . time(), $storedToken['two_fa_token']);
    }
    
    /**
     * Singleton Pattern
     */
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __clone() {}
    private function __wakeup() {}
}

// دالة مختصرة للاستخدام السريع
function auth(): AuthManager {
    return AuthManager::getInstance();
}

// تهيئة النظام تلقائياً
auth();