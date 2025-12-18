<?php
// app/Core/Helpers.php - الدوال المساعدة الكاملة والأساسية

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Auth.php';

// =========================
// دوال التوجيه والمسارات
// =========================
if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): never {
        header("Location: " . app_url($url), true, $status);
        exit;
    }
}

if (!function_exists('back')) {
    function back(string $message = '', string $type = 'info'): never {
        $_SESSION['back_message'] = $message;
        $_SESSION['back_type'] = $type;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string {
        return app_url($path);
    }
}

// =========================
// دوال الجلسة والمصادقة
// =========================
if (!function_exists('session')) {
    function session(): SessionManager {
        return SessionManager::getInstance();
    }
}

if (!function_exists('auth')) {
    function auth(): AuthManager {
        return AuthManager::getInstance();
    }
}

if (!function_exists('user')) {
    function user(): ?array {
        return auth()->user();
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool {
        return auth()->check();
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool {
        return auth()->isAdmin();
    }
}

// =========================
// دوال عرض الرسائل
// =========================
if (!function_exists('get_flash_messages')) {
    function get_flash_messages(): array {
        return session()->getFlashMessages();
    }
}

if (!function_exists('alert')) {
    function alert(string $message, string $type = 'info'): void {
        session()->flash($type, $message);
    }
}

if (!function_exists('success')) {
    function success(string $message): void {
        alert($message, 'success');
    }
}

if (!function_exists('error')) {
    function error(string $message): void {
        alert($message, 'error');
    }
}

// =========================
// CSRF Protection
// =========================
if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        return session()->generateCsrfToken();
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool {
        return session()->verifyCsrfToken($token);
    }
}

// =========================
// اللغة والترجمة
// =========================
if (!function_exists('load_language')) {
    function load_language(string $lang = 'ar'): void {
        $langFile = RESOURCES_PATH . "/lang/{$lang}.php";
        if (file_exists($langFile)) {
            return include $langFile;
        }
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string {
        global $lang;
        $translation = $lang[$key] ?? $key;
        
        foreach ($replace as $search => $value) {
            $translation = str_replace(":$search", $value, $translation);
        }
        
        return $translation;
    }
}

// =========================
// عرض View مع Layout
// =========================
if (!function_exists('view')) {
    function view(string $path, array $data = []): void {
        extract($data, EXTR_SKIP);
        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $path) . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            error("View not found: {$path}");
        }
    }
}

// =========================
// JSON Response
// =========================
if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

// =========================
// معالجة الصور والملفات
// =========================
if (!function_exists('upload_image')) {
    function upload_image($file, string $path, int $maxWidth = THUMBNAIL_WIDTH, int $maxHeight = THUMBNAIL_HEIGHT): ?string {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $file['tmp_name']);
        finfo_close($fileInfo);
        
        if (!in_array($mimeType, ALLOWED_MIME_TYPES)) {
            return null;
        }
        
        if ($file['size'] > MAX_FILE_SIZE) {
            return null;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = bin2hex(random_bytes(16)) . '.' . strtolower($extension);
        $fullPath = UPLOADS_PATH . '/' . $path . '/' . $filename;
        
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            // إنشاء thumbnail
            create_thumbnail($fullPath, $fullPath . '_thumb.jpg', $maxWidth, $maxHeight);
            return $filename;
        }
        
        return null;
    }
}

if (!function_exists('create_thumbnail')) {
    function create_thumbnail(string $source, string $dest, int $maxWidth, int $maxHeight): bool {
        $imageInfo = getimagesize($source);
        if (!$imageInfo) return false;
        
        $sourceImage = null;
        switch ($imageInfo[2]) {
            case IMAGETYPE_JPEG: $sourceImage = imagecreatefromjpeg($source); break;
            case IMAGETYPE_PNG:  $sourceImage = imagecreatefrompng($source); break;
            case IMAGETYPE_GIF:  $sourceImage = imagecreatefromgif($source); break;
            case IMAGETYPE_WEBP: $sourceImage = imagecreatefromwebp($source); break;
        }
        
        if (!$sourceImage) return false;
        
        $width = imagesx($sourceImage);
        $height = imagesy($sourceImage);
        
        $newWidth = $maxWidth;
        $newHeight = $maxHeight;
        
        if ($width > $height) {
            $newHeight = ($height / $width) * $maxWidth;
        } else {
            $newWidth = ($width / $height) * $maxHeight;
        }
        
        $thumb = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($thumb, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        
        $result = imagejpeg($thumb, $dest, 85);
        
        imagedestroy($sourceImage);
        imagedestroy($thumb);
        
        return $result;
    }
}

// =========================
// تنسيق البيانات
// =========================
if (!function_exists('format_rating')) {
    function format_rating(float $rating): string {
        return number_format($rating, 1) . '★';
    }
}

if (!function_exists('format_number')) {
    function format_number(int $number): string {
        return number_format($number);
    }
}

if (!function_exists('format_date')) {
    function format_date(string $date, string $format = 'd M Y'): string {
        $formats = [
            'short' => 'd/m/Y',
            'medium' => 'd M Y, H:i',
            'long' => 'Y-m-d H:i:s',
            'relative' => 'relative'
        ];
        
        if ($format === 'relative') {
            return date_relative($date);
        }
        
        return date($formats[$format] ?? $format, strtotime($date));
    }
}

if (!function_exists('date_relative')) {
    function date_relative(string $date): string {
        $now = time();
        $time = strtotime($date);
        $diff = $now - $time;
        
        if ($diff < 60) return 'الآن';
        if ($diff < 3600) return floor($diff/60) . ' دقيقة';
        if ($diff < 86400) return floor($diff/3600) . ' ساعة';
        if ($diff < 2592000) return floor($diff/86400) . ' يوم';
        if ($diff < 31536000) return floor($diff/2592000) . ' شهر';
        
        return floor($diff/31536000) . ' سنة';
    }
}

// =========================
// التحقق من البيانات
// =========================
if (!function_exists('validate_email')) {
    function validate_email(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('validate_phone')) {
    function validate_phone(string $phone): bool {
        return preg_match('/^(+?966|0)?5[0-9]{8}$/', preg_replace('/s+/', '', $phone));
    }
}

if (!function_exists('sanitize_input')) {
    function sanitize_input(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

// =========================
// نظام التقييمات
// =========================
if (!function_exists('calculate_average_rating')) {
    function calculate_average_rating(int $restaurantId): float {
        $rating = query_one(
            "SELECT AVG(rating) as avg FROM reviews WHERE restaurant_id = ? AND status = 'approved'",
            [$restaurantId]
        );
        return (float)($rating['avg'] ?? 0);
    }
}

// =========================
// إحصائيات سريعة
// =========================
if (!function_exists('get_system_settings')) {
    function get_system_settings(): array {
        return get_system_settings();
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = null) {
        return setting($key, $default);
    }
}

// =========================
// Pagination Helper
// =========================
if (!function_exists('paginate')) {
    function paginate(string $sql, array $params = [], int $perPage = 10, int $page = 1): array {
        $offset = ($page - 1) * $perPage;
        $countSql = "SELECT COUNT(*) as total " . preg_replace('/ORDER BY .*$/i', '', explode('FROM', $sql)[1]);
        
        $total = (int)(query_one($countSql, $params)['total'] ?? 0);
        
        $paginatedSql = $sql . " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        return [
            'items' => query($paginatedSql, $params),
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage
        ];
    }
}

// =========================
// Debug Helper (Development Only)
if (!is_production()) {
    if (!function_exists('dd')) {
        function dd($data): never {
            echo '<pre style="background:#f8f9fa;padding:20px;border-radius:10px;font-family:monospace;font-size:14px;margin:20px 0;border:2px solid #ff6b35;">';
            var_dump($data);
            echo '</pre>';
            die('Debug Stop');
        }
    }
}

// =========================
// Cache Helpers
// =========================
if (!function_exists('cache')) {
    function cache(string $key, ?array $data = null, int $ttl = CACHE_TIME): bool|array {
        if ($data !== null) {
            return cache_set($key, $data, $ttl);
        }
        return cache_get($key);
    }
}

// =========================
// متغيرات عامة متاحة لكل View
// =========================
if (!function_exists('view_globals')) {
    function view_globals(): array {
        return [
            'site_name' => setting('site_name', SITE_NAME),
            'site_url' => SITE_URL,
            'current_user' => user(),
            'flash_messages' => get_flash_messages(),
            'system_settings' => get_system_settings(),
            'is_logged_in' => is_logged_in(),
            'is_admin' => is_admin(),
            'csrf_token' => csrf_token(),
            'current_time' => date('Y-m-d H:i:s'),
            'app_env' => APP_ENV
        ];
    }
}

// استخراج متغيرات View تلقائياً
if (!function_exists('extract_view_globals')) {
    function extract_view_globals(): void {
        extract(view_globals(), EXTR_SKIP);
    }
}

// =========================
// Active Link Helper للـ Navigation
// =========================
if (!function_exists('active_link')) {
    function active_link(string $path, string $class = 'active'): string {
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return strpos($currentPath, trim($path, '/')) !== false ? $class : '';
    }
}

// =========================
// نظام الإشعارات
// =========================
if (!function_exists('show_notification')) {
    function show_notification(string $title, string $message, string $type = 'info'): void {
        session()->flash($type, $message);
        // يمكن إضافة Web Push Notification هنا لاحقاً
    }
}

// تشغيل الدوال التلقائية
load_language();