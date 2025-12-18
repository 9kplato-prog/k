<?php
// app/Middleware/AuthRequired.php - حماية المسارات المطلوب تسجيل دخول

require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/User.php';

class AuthRequired {
    
    /**
     * التحقق من تسجيل الدخول الأساسي
     */
    public static function handle(): void {
        // التحقق من وجود session
        if (!auth()->check()) {
            // حفظ الرابط الحالي للعودة بعد تسجيل الدخول
            $redirectUrl = current_url();
            if (isset($_GET['redirect'])) {
                $redirectUrl = $_GET['redirect'];
            }
            
            if (is_ajax()) {
                json_response(['error' => 'يجب تسجيل الدخول أولاً'], 401);
            }
            
            // إعادة توجيه لصفحة تسجيل الدخول
            redirect("/login?redirect=" . urlencode($redirectUrl));
            exit;
        }
        
        // تحديث آخر نشاط المستخدم
        User::updateLastActivity(auth()->id());
        
        // التحقق من حالة الحساب
        $user = auth()->user();
        if ($user['status'] !== 'active') {
            if (is_ajax()) {
                json_response(['error' => 'حسابك غير مفعل'], 403);
            }
            
            session()->destroy();
            session()->flash('error', 'حسابك غير مفعل. يرجى التواصل مع الإدارة');
            redirect('/login');
            exit;
        }
        
        // منع الوصول لصفحات الضيوف
        if (starts_with(current_url(), '/login') || starts_with(current_url(), '/register')) {
            redirect('/dashboard');
            exit;
        }
    }
    
    /**
     * التحقق من صلاحية المستخدم (عضو عادي)
     */
    public static function memberOnly(): void {
        self::handle();
        
        $user = auth()->user();
        
        // منع الأدمن وأصحاب المطاعم من الوصول لمسارات الأعضاء
        if ($user['user_type'] === 'admin' || $user['user_type'] === 'super_admin') {
            redirect('/admin/dashboard');
            exit;
        }
        
        if ($user['user_type'] === 'restaurant_owner') {
            redirect('/owner/dashboard');
            exit;
        }
    }
    
    /**
     * التحقق من عدم تسجيل الدخول (لصفحات الضيوف)
     */
    public static function guestOnly(): void {
        if (auth()->check()) {
            $user = auth()->user();
            
            // إعادة توجيه حسب نوع المستخدم
            switch ($user['user_type']) {
                case 'admin':
                case 'super_admin':
                    redirect('/admin/dashboard');
                    break;
                case 'restaurant_owner':
                    redirect('/owner/dashboard');
                    break;
                default:
                    redirect('/dashboard');
            }
            exit;
        }
    }
    
    /**
     * التحقق من الجلسة النشطة (منع Session Hijacking)
     */
    public static function secureSession(): void {
        self::handle();
        
        $user = auth()->user();
        $sessionFingerprint = $_COOKIE['session_fingerprint'] ?? '';
        
        // إعادة إنشاء fingerprint إذا لم يكن موجود
        if (empty($sessionFingerprint)) {
            $fingerprint = hash('sha256', $user['id'] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
            setcookie('session_fingerprint', $fingerprint, time() + 3600 * 24 * 30, '/', '', true, true);
            $_COOKIE['session_fingerprint'] = $fingerprint;
        }
        
        // التحقق من تطابق fingerprint
        $expectedFingerprint = hash('sha256', $user['id'] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
        if (!hash_equals($sessionFingerprint, $expectedFingerprint)) {
            // جلسة مشبوهة - تسجيل خروج فوري
            session()->destroy();
            error_log("Security: Invalid session fingerprint for user {$user['id']} from IP {$_SERVER['REMOTE_ADDR']}");
            
            if (is_ajax()) {
                json_response(['error' => 'جلسة غير صالحة'], 401);
            }
            
            redirect('/login?reason=security');
            exit;
        }
    }
    
    /**
     * حماية متقدمة مع Rate Limiting
     */
    public static function advanced(): void {
        self::secureSession();
        
        // Rate limiting بسيط
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = "auth_attempts_{$ip}";
        $attempts = session()->get($key, 0);
        
        if ($attempts > 10) {
            if (is_ajax()) {
                json_response(['error' => 'تم تجاوز الحد المسموح'], 429);
            }
            session()->flash('error', 'تم تجاوز عدد المحاولات المسموحة');
            redirect('/login');
            exit;
        }
        
        session()->set($key, $attempts + 1);
    }
}