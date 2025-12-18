<?php
// app/Core/Session.php - إدارة الجلسات الآمنة والمتقدمة

require_once __DIR__ . '/../Config/config.php';

class SessionManager {
    private static $instance = null;
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            self::startSecureSession();
        }
    }
    
    /**
     * بدء جلسة آمنة مع إعدادات أمان متقدمة
     */
    private static function startSecureSession(): void {
        // إعدادات أمان الجلسة
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
        
        if (!session_id()) {
            session_start();
        }
        
        self::regenerateSessionId();
    }
    
    /**
     * تجديد معرف الجلسة للأمان (CSRF Protection)
     */
    public static function regenerateSessionId(bool $deleteOld = true): void {
        session_regenerate_id($deleteOld);
        $_SESSION['session_regenerated'] = time();
        $_SESSION['session_id'] = session_id();
    }
    
    /**
     * تعيين قيمة في الجلسة
     */
    public static function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }
    
    /**
     * جلب قيمة من الجلسة مع قيمة افتراضية
     */
    public static function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * التحقق من وجود قيمة في الجلسة
     */
    public static function has(string $key): bool {
        return isset($_SESSION[$key]);
    }
    
    /**
     * حذف قيمة من الجلسة
     */
    public static function remove(string $key): void {
        unset($_SESSION[$key]);
    }
    
    /**
     * تفريغ الجلسة بالكامل وتسجيل خروج آمن
     */
    public static function destroy(): void {
        // حفظ بيانات تسجيل الخروج للسجلات
        $logoutData = [
            'user_id' => self::userId(),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'logout_time' => time()
        ];
        
        $_SESSION = [];
        
        // حذف الكوكيز الآمنة
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), 
                '', 
                time() - 42000,
                $params["path"], 
                $params["domain"],
                $params["secure"], 
                $params["httponly"]
            );
        }
        
        session_destroy();
        
        // حفظ سجل تسجيل الخروج
        self::set('logout_log', $logoutData);
    }
    
    /**
     * تحديث آخر نشاط للمستخدم
     */
    public static function touch(): void {
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * التحقق من صلاحية الجلسة مع حماية من Session Hijacking
     */
    public static function isValid(): bool {
        // التحقق من وجود بيانات المستخدم
        if (!self::has('user_id')) {
            return false;
        }
        
        // التحقق من صلاحية الجلسة (30 دقيقة بدون نشاط)
        if (self::has('last_activity')) {
            if (time() - self::get('last_activity') > SESSION_LIFETIME) {
                self::destroy();
                return false;
            }
        }
        
        // التحقق من تطابق User Agent و IP (حماية إضافية)
        if (self::has('login_ip') && self::has('user_agent')) {
            $currentIP = $_SERVER['REMOTE_ADDR'] ?? '';
            $currentUA = $_SERVER['HTTP_USER_AGENT'] ?? '';
            
            if ($_SESSION['login_ip'] !== $currentIP || $_SESSION['user_agent'] !== $currentUA) {
                self::destroy();
                return false;
            }
        }
        
        self::touch();
        return true;
    }
    
    /**
     * تسجيل دخول المستخدم الآمن
     */
    public static function login(int $userId, string $userType, array $userData = []): bool {
        if ($userId <= 0 || !in_array($userType, ['admin', 'restaurant_owner', 'member'])) {
            return false;
        }
        
        // بيانات تسجيل الدخول الآمنة
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_type'] = $userType;
        $_SESSION['user_data'] = $userData;
        $_SESSION['login_time'] = time();
        $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $_SESSION['lang'] = self::get('lang', DEFAULT_LANGUAGE);
        $_SESSION['login_attempts'] = 0;
        
        // تجديد الجلسة بعد تسجيل الدخول
        self::regenerateSessionId(true);
        self::touch();
        
        return true;
    }
    
    /**
     * جلب بيانات المستخدم الحالي
     */
    public static function user(): ?array {
        if (!self::isValid()) {
            return null;
        }
        return self::get('user_data', []);
    }
    
    /**
     * التحقق من تسجيل الدخول
     */
    public static function isLoggedIn(): bool {
        return self::isValid() && self::has('user_id');
    }
    
    /**
     * التحقق من صلاحية الأدمن
     */
    public static function isAdmin(): bool {
        return self::isLoggedIn() && self::get('user_type') === 'admin';
    }
    
    /**
     * التحقق من صاحب مطعم
     */
    public static function isRestaurantOwner(): bool {
        return self::isLoggedIn() && self::get('user_type') === 'restaurant_owner';
    }
    
    /**
     * التحقق من عضو عادي
     */
    public static function isMember(): bool {
        return self::isLoggedIn() && self::get('user_type') === 'member';
    }
    
    /**
     * تسجيل خروج آمن
     */
    public static function logout(): void {
        self::destroy();
    }
    
    /**
     * معرف المستخدم الحالي
     */
    public static function userId(): ?int {
        return self::isLoggedIn() ? (int)self::get('user_id') : null;
    }
    
    /**
     * إنشاء CSRF Token آمن
     */
    public static function generateCsrfToken(): string {
        $token = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        self::set('csrf_token', $token);
        self::set('csrf_token_time', time());
        return $token;
    }
    
    /**
     * التحقق من CSRF Token مع timeout
     */
    public static function verifyCsrfToken(string $token): bool {
        $sessionToken = self::get('csrf_token');
        $tokenTime = self::get('csrf_token_time');
        
        // التحقق من التطابق والصلاحية (ساعة واحدة)
        if (hash_equals($sessionToken, $token) && 
            $tokenTime && (time() - $tokenTime) < 3600) {
            self::remove('csrf_token');
            self::remove('csrf_token_time');
            return true;
        }
        
        return false;
    }
    
    /**
     * نظام Flash Messages (رسائل مؤقتة)
     */
    public static function flash(string $type, string $message): void {
        if (!self::has('flash_messages')) {
            self::set('flash_messages', []);
        }
        
        $messages = self::get('flash_messages');
        $messages[] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
        self::set('flash_messages', $messages);
    }
    
    /**
     * جلب رسائل Flash ومسحها
     */
    public static function getFlashMessages(): array {
        $messages = self::get('flash_messages', []);
        
        // تنظيف الرسائل القديمة
        $messages = array_filter($messages, function($msg) {
            return (time() - $msg['timestamp']) < 300; // 5 دقائق
        });
        
        self::remove('flash_messages');
        return array_values($messages);
    }
    
    /**
     * جلب رسائل النجاح فقط
     */
    public static function getSuccessMessages(): array {
        $messages = self::getFlashMessages();
        return array_filter($messages, fn($m) => $m['type'] === 'success');
    }
    
    /**
     * جلب رسائل الخطأ فقط
     */
    public static function getErrorMessages(): array {
        $messages = self::getFlashMessages();
        return array_filter($messages, fn($m) => $m['type'] === 'error');
    }
    
    /**
     * تسجيل نشاط المستخدم للسجلات
     */
    public static function logActivity(string $action, string $details = ''): void {
        if (!self::isLoggedIn()) return;
        
        $log = [
            'user_id' => self::userId(),
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $logs = self::get('activity_logs', []);
        $logs[] = $log;
        
        // الاحتفاظ بآخر 100 نشاط فقط
        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }
        
        self::set('activity_logs', $logs);
    }
    
    /**
     * Singleton Pattern للأداء
     */
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // منع التكرار والـ Unserialize
    private function __clone() {}
    private function __wakeup() {}
}

// دالة مختصرة للاستخدام السريع في كل مكان
function session(): SessionManager {
    return SessionManager::getInstance();
}

// بدء الجلسة تلقائياً
session();

// تسجيل نشاط زيارة الصفحة
session()->logActivity('page_visit', $_SERVER['REQUEST_URI'] ?? 'unknown');