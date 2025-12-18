<?php
// app/Middleware/AdminOnly.php - حماية مسارات الأدمن فقط

require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Core/Auth.php';

class AdminOnly {
    
    /**
     * التحقق من صلاحيات الأدمن
     */
    public static function handle(): void {
        // التحقق من تسجيل الدخول
        if (!auth()->check()) {
            redirect('/login?redirect=' . urlencode(current_url()));
            exit;
        }
        
        $user = auth()->user();
        
        // التحقق من نوع المستخدم (admin فقط)
        if ($user['user_type'] !== 'admin') {
            // AJAX requests
            if (is_ajax()) {
                json_response(['error' => 'غير مصرح لك'], 403);
            }
            
            // تسجيل محاولة وصول غير مصرح
            error_log("Unauthorized admin access attempt by user ID: {$user['id']} from IP: {$_SERVER['REMOTE_ADDR']}");
            
            // إعادة توجيه حسب نوع المستخدم
            if ($user['user_type'] === 'restaurant_owner') {
                redirect('/owner/dashboard');
            } elseif ($user['user_type'] === 'member') {
                redirect('/');
            } else {
                redirect('/unauthorized');
            }
            exit;
        }
        
        // تحديث آخر نشاط
        User::updateLastActivity(auth()->id());
    }
    
    /**
     * التحقق من صلاحيات سوبر أدمن (للعمليات الحساسة)
     */
    public static function superAdminOnly(): void {
        self::handle(); // أولاً التحقق من الأدمن العادي
        
        $user = auth()->user();
        
        // التحقق من كون المستخدم سوبر أدمن
        if ($user['user_type'] !== 'super_admin') {
            if (is_ajax()) {
                json_response(['error' => 'صلاحيات سوبر أدمن مطلوبة'], 403);
            }
            
            session()->flash('error', 'هذه العملية تتطلب صلاحيات سوبر أدمن');
            redirect('/admin/dashboard');
            exit;
        }
    }
    
    /**
     * التحقق من مالك المطعم
     */
    public static function ownerOnly(int $restaurantId): bool {
        if (!auth()->check()) {
            return false;
        }
        
        $user = auth()->user();
        $restaurant = Restaurant::find($restaurantId);
        
        return $user['user_type'] === 'restaurant_owner' && 
               $user['id'] == $restaurant['owner_id'];
    }
    
    /**
     * صلاحيات المالك أو الأدمن
     */
    public static function ownerOrAdmin(int $restaurantId): void {
        if (!auth()->check()) {
            redirect('/login?redirect=' . urlencode(current_url()));
            exit;
        }
        
        $user = auth()->user();
        
        // الأدمن لديه صلاحية كاملة
        if ($user['user_type'] === 'admin' || $user['user_type'] === 'super_admin') {
            return;
        }
        
        // التحقق من ملكية المطعم
        $restaurant = Restaurant::find($restaurantId);
        if (!$restaurant || $user['id'] != $restaurant['owner_id']) {
            if (is_ajax()) {
                json_response(['error' => 'غير مصرح لك'], 403);
            }
            redirect('/owner/dashboard');
            exit;
        }
    }
}