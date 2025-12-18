<?php
// app/Models/Setting.php - نموذج إعدادات النظام الكامل والمتقدم

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/../Core/Helpers.php';

class Setting {
    private static $table = 'system_settings';
    
    /**
     * جلب جميع الإعدادات النشطة (Cached)
     */
    public static function all(): array {
        static $settings = null;
        
        if ($settings === null) {
            $settings = query("
                SELECT setting_key, setting_value, setting_type, is_active, description
                FROM " . self::$table . " 
                WHERE is_active = 1
                ORDER BY sort_order ASC, setting_key ASC
            ");
            
            // تحويل إلى array indexed
            $indexed = [];
            foreach ($settings as $setting) {
                $indexed[$setting['setting_key']] = $setting['setting_value'];
            }
            $settings = ['list' => $settings, 'indexed' => $indexed];
        }
        
        return $settings;
    }
    
    /**
     * جلب إعداد واحد
     */
    public static function get(string $key): ?array {
        return query_one("
            SELECT * FROM " . self::$table . " 
            WHERE setting_key = ? LIMIT 1
        ", [$key]);
    }
    
    /**
     * تحديث أو إنشاء إعداد
     */
    public static function set(string $key, string $value, string $type = 'text', string $description = '', bool $isActive = true, int $sortOrder = 999): bool {
        $setting = self::get($key);
        
        $data = [
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_type' => $type,
            'description' => $description,
            'is_active' => $isActive ? 1 : 0,
            'sort_order' => $sortOrder,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($setting) {
            // تحديث
            return execute("
                UPDATE " . self::$table . " 
                SET setting_value = ?, setting_type = ?, description = ?, 
                    is_active = ?, sort_order = ?, updated_at = NOW()
                WHERE setting_key = ?
            ", [$value, $type, $description, $isActive ? 1 : 0, $sortOrder, $key]);
        } else {
            // إنشاء جديد
            return execute("
                INSERT INTO " . self::$table . " 
                (setting_key, setting_value, setting_type, description, is_active, sort_order, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ", [$key, $value, $type, $description, $isActive ? 1 : 0, $sortOrder]);
        }
    }
    
    /**
     * حذف إعداد
     */
    public static function delete(string $key): bool {
        return execute("DELETE FROM " . self::$table . " WHERE setting_key = ?", [$key]);
    }
    
    /**
     * تغيير حالة الإعداد
     */
    public static function toggle(string $key): bool {
        $setting = self::get($key);
        if (!$setting) return false;
        
        $newStatus = $setting['is_active'] ? 0 : 1;
        return execute(
            "UPDATE " . self::$table . " SET is_active = ? WHERE setting_key = ?", 
            [$newStatus, $key]
        );
    }
    
    /**
     * إعدادات الألوان
     */
    public static function getColors(): array {
        return [
            'primary_color' => self::getValue('primary_color', '#ff6b35'),
            'secondary_color' => self::getValue('secondary_color', '#2a9d8f'),
            'dark_color' => self::getValue('dark_color', '#264653'),
            'light_color' => self::getValue('light_color', '#f8f9fa'),
            'header_bg_type' => self::getValue('header_bg_type', 'gradient'),
            'footer_bg_type' => self::getValue('footer_bg_type', 'solid')
        ];
    }
    
    /**
     * إعدادات التصميم
     */
    public static function getDesign(): array {
        return [
            'font_family' => self::getValue('font_family', 'Cairo'),
            'logo_animation' => self::getValue('logo_animation', '1'),
            'enable_dark_mode' => self::getValue('enable_dark_mode', '1'),
            'show_best_100_section' => self::getValue('show_best_100_section', '1'),
            'show_city_filter' => self::getValue('show_city_filter', '1'),
            'restaurants_per_page' => (int)self::getValue('restaurants_per_page', RESTAURANTS_PER_PAGE),
            'reviews_per_page' => (int)self::getValue('reviews_per_page', REVIEWS_PER_PAGE)
        ];
    }
    
    /**
     * إعدادات الموقع الأساسية
     */
    public static function getSite(): array {
        return [
            'site_name' => self::getValue('site_name', SITE_NAME),
            'site_tagline' => self::getValue('site_tagline', 'أفضل منصة تقييم المطاعم في السعودية'),
            'site_email' => self::getValue('site_email', SITE_EMAIL),
            'phone_number' => self::getValue('phone_number', ''),
            'address' => self::getValue('address', ''),
            'facebook_url' => self::getValue('facebook_url', ''),
            'twitter_url' => self::getValue('twitter_url', ''),
            'instagram_url' => self::getValue('instagram_url', ''),
            'whatsapp_number' => self::getValue('whatsapp_number', '')
        ];
    }
    
    /**
     * إعدادات البريد الإلكتروني
     */
    public static function getEmail(): array {
        return [
            'mail_enabled' => self::getValue('mail_enabled', MAIL_ENABLED ? '1' : '0'),
            'smtp_host' => self::getValue('smtp_host', SMTP_HOST),
            'smtp_port' => self::getValue('smtp_port', SMTP_PORT),
            'smtp_user' => self::getValue('smtp_user', SMTP_USER),
            'smtp_pass' => self::getValue('smtp_pass', SMTP_PASS),
            'from_email' => self::getValue('from_email', SMTP_FROM_EMAIL),
            'from_name' => self::getValue('from_name', SMTP_FROM_NAME)
        ];
    }
    
    /**
     * جلب قيمة إعداد مع قيمة افتراضية
     */
    public static function getValue(string $key, $default = null) {
        $settings = self::all();
        return $settings['indexed'][$key] ?? $default;
    }
    
    /**
     * إحصائيات الإعدادات
     */
    public static function stats(): array {
        return [
            'total' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table)['count'] ?? 0),
            'active' => (int)(query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE is_active = 1")['count'] ?? 0),
            'color_settings' => (int)query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE setting_key LIKE 'color_%' AND is_active = 1")['count'] ?? 0,
            'design_settings' => (int)query_one("SELECT COUNT(*) as count FROM " . self::$table . " WHERE setting_key LIKE 'design_%' AND is_active = 1")['count'] ?? 0
        ];
    }
    
    /**
     * إعدادات افتراضية للتثبيت
     */
    public static function installDefaults(): bool {
        $defaults = [
            // إعدادات الموقع
            ['site_name', SITE_NAME, 'text', 'اسم الموقع الرئيسي', 1, 1],
            ['site_tagline', 'أفضل منصة تقييم المطاعم في السعودية', 'text', 'شعار الموقع', 1, 2],
            ['site_email', SITE_EMAIL, 'email', 'البريد الإلكتروني الرسمي', 1, 3],
            
            // إعدادات الألوان
            ['primary_color', '#ff6b35', 'color', 'اللون الأساسي (Primary Color)', 1, 10],
            ['secondary_color', '#2a9d8f', 'color', 'اللون الثانوي (Secondary Color)', 1, 11],
            ['dark_color', '#264653', 'color', 'اللون الداكن', 1, 12],
            ['light_color', '#f8f9fa', 'color', 'اللون الفاتح', 1, 13],
            
            // إعدادات التصميم
            ['font_family', 'Cairo', 'select', 'الخط الافتراضي', 1, 20],
            ['header_bg_type', 'gradient', 'select', 'نوع خلفية الهيدر (solid/gradient)', 1, 21],
            ['footer_bg_type', 'solid', 'select', 'نوع خلفية الفوتر', 1, 22],
            ['enable_dark_mode', '1', 'checkbox', 'تفعيل الوضع الداكن', 1, 23],
            ['logo_animation', '1', 'checkbox', 'تفعيل حركة الشعار', 1, 24],
            
            // إعدادات العرض
            ['show_best_100_section', '1', 'checkbox', 'إظهار قسم أفضل 100 مطعم', 1, 30],
            ['show_city_filter', '1', 'checkbox', 'إظهار فلتر المدن', 1, 31],
            
            // إعدادات التصفح
            ['restaurants_per_page', RESTAURANTS_PER_PAGE, 'number', 'عدد المطاعم لكل صفحة', 1, 40],
            ['reviews_per_page', REVIEWS_PER_PAGE, 'number', 'عدد التقييمات لكل صفحة', 1, 41],
            
            // إعدادات البريد
            ['mail_enabled', MAIL_ENABLED ? '1' : '0', 'checkbox', 'تفعيل البريد الإلكتروني', 1, 50]
        ];
        
        foreach ($defaults as $setting) {
            self::set(...$setting);
        }
        
        return true;
    }
    
    /**
     * تنظيف الكاش بعد تحديث الإعدادات
     */
    public static function clearCache(): void {
        cache_clear('system_settings');
        // إعادة تحميل CSS الديناميكي
        header('Nuqtaha-Cache-Cleared: true');
    }
    
    /**
     * تصدير الإعدادات كـ JSON
     */
    public static function export(): string {
        $settings = self::all();
        return json_encode($settings['indexed'], JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * استيراد الإعدادات من JSON
     */
    public static function import(string $json): bool {
        $settings = json_decode($json, true);
        if (!$settings) return false;
        
        foreach ($settings as $key => $value) {
            self::set($key, $value);
        }
        
        self::clearCache();
        return true;
    }
    
    /**
     * البحث في الإعدادات
     */
    public static function search(string $query): array {
        return query("
            SELECT * FROM " . self::$table . " 
            WHERE (setting_key LIKE ? OR description LIKE ? OR setting_value LIKE ?)
            ORDER BY sort_order ASC
            LIMIT 50
        ", ["%{$query}%", "%{$query}%", "%{$query}%"]);
    }
    
    /**
     * جلب الإعدادات حسب المجموعة
     */
    public static function byGroup(string $group): array {
        $groups = [
            'site' => ["setting_key LIKE 'site_%'"],
            'colors' => ["setting_key LIKE 'color_%' OR setting_key LIKE 'header_%' OR setting_key LIKE 'footer_%'"],
            'design' => ["setting_key LIKE 'design_%' OR setting_key = 'font_family' OR setting_key = 'logo_animation'"],
            'email' => ["setting_key LIKE 'mail_%' OR setting_key LIKE 'smtp_%' OR setting_key LIKE 'from_%'"]
        ];
        
        if (!isset($groups[$group])) return [];
        
        return query("
            SELECT * FROM " . self::$table . " 
            WHERE {$groups[$group][0]} AND is_active = 1
            ORDER BY sort_order ASC
        ");
    }
}