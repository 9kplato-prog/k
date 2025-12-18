<?php
// app/Middleware/OwnerOnly.php - حماية مسارات أصحاب المطاعم فقط

require_once __DIR__ . '/../Core/Helpers.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Restaurant.php';

class OwnerOnly {
    
    /**
     * التحقق من صلاحيات صاحب المطعم (للوحة التحكم العامة)
     */
    public static function handle(): void {
        // التحقق من تسجيل الدخول
        if (!auth()->check()) {
            redirect('/login?redirect=' . urlencode(current_url()));
            exit;
        }
        
        $user = auth()->user();
        
        // يجب أن يكون صاحب مطعم فقط
        if ($user['user_type'] !== 'restaurant_owner') {
            if (is_ajax()) {
                json_response(['error' => 'غير مصرح لك - أصحاب المطاعم فقط'], 403);
            }
            
            // إعادة توجيه حسب النوع
            if ($user['user_type'] === 'admin' || $user['user_type'] === 'super_admin') {
                redirect('/admin/dashboard');
            } elseif ($user['user_type'] === 'member') {
                redirect('/');
            } else {
                redirect('/unauthorized');
            }
            exit;
        }
        
        // التحقق من وجود مطاعم للمالك
        $restaurants = Restaurant::getByOwner($user['id']);
        if (empty($restaurants)) {
            if (is_ajax()) {
                json_response(['error' => 'لا تملك أي مطاعم'], 403);
            }
            session()->flash('warning', 'لا تملك أي مطاعم مسجلة');
            redirect('/owner/add-restaurant');
            exit;
        }
        
        // تحديث آخر نشاط
        User::updateLastActivity(auth()->id());
    }
    
    /**
     * التحقق من ملكية مطعم معين
     */
    public static function forRestaurant(int $restaurantId): bool {
        if (!auth()->check()) {
            return false;
        }
        
        $user = auth()->user();
        
        // الأدمن لديه صلاحية كاملة
        if ($user['user_type'] === 'admin' || $user['user_type'] === 'super_admin') {
            return true;
        }
        
        // التحقق من ملكية المطعم
        if ($user['user_type'] !== 'restaurant_owner') {
            return false;
        }
        
        $restaurant = Restaurant::find($restaurantId);
        return $restaurant && $user['id'] == $restaurant['owner_id'];
    }
    
    /**
     * حماية مسار مطعم معين (مع إعادة توجيه)
     */
    public static function protectRestaurant(int $restaurantId): void {
        if (!self::forRestaurant($restaurantId)) {
            if (is_ajax()) {
                json_response(['error' => 'غير مصرح لك بهذا المطعم'], 403);
            }
            
            // تسجيل المحاولة
            error_log("Unauthorized restaurant access: restaurant_id={$restaurantId}, user_id=" . auth()->id() . ", IP={$_SERVER['REMOTE_ADDR']}");
            
            session()->flash('error', 'غير مصرح لك بالوصول لهذا المطعم');
            redirect('/owner/dashboard');
            exit;
        }
    }
    
    /**
     * التحقق من حالة المطعم (نشط فقط)
     */
    public static function activeRestaurantOnly(int $restaurantId): void {
        self::protectRestaurant($restaurantId);
        
        $restaurant = Restaurant::find($restaurantId);
        if ($restaurant['status'] !== 'active') {
            if (is_ajax()) {
                json_response(['error' => 'المطعم غير نشط حالياً'], 403);
            }
            
            session()->flash('warning', 'هذا المطعم غير نشط حالياً');
            redirect('/owner/dashboard');
            exit;
        }
    }
    
    /**
     * صلاحيات أصحاب المطاعم المتقدمة (مع فلترة المطاعم)
     */
    public static function advanced(): array {
        self::handle();
        
        $user = auth()->user();
        $restaurants = Restaurant::getByOwner($user['id'], ['status' => 'active']);
        
        return [
            'user' => $user,
            'restaurants' => $restaurants,
            'default_restaurant' => $restaurants[0]['id'] ?? null,
            'stats' => [
                'total_restaurants' => count($restaurants),
                'active_restaurants' => count(array_filter($restaurants, fn($r) => $r['status'] === 'active'))
            ]
        ];
    }
}