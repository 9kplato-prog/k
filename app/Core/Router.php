<?php
// app/Core/Router.php - نظام التوجيه المتقدم (Front Controller Pattern)

require_once __DIR__ . '/../Config/config.php';
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Auth.php';

class Router {
    private static $routes = [];
    private static $namedRoutes = [];
    private static $currentRoute = null;
    private static $middlewares = [];
    
    /**
     * إضافة مسار GET
     */
    public static function get(string $path, $handler, string $name = null): void {
        self::addRoute('GET', $path, $handler, $name);
    }
    
    /**
     * إضافة مسار POST
     */
    public static function post(string $path, $handler, string $name = null): void {
        self::addRoute('POST', $path, $handler, $name);
    }
    
    /**
     * إضافة أي HTTP Method
     */
    public static function any(string $path, $handler, string $name = null): void {
        self::addRoute('GET', $path, $handler, $name);
        self::addRoute('POST', $path, $handler, $name);
    }
    
    /**
     * إضافة مسار
     */
    private static function addRoute(string $method, string $path, $handler, ?string $name): void {
        $route = [
            'method' => $method,
            'path' => trim($path, '/'),
            'handler' => $handler,
            'name' => $name,
            'middlewares' => []
        ];
        
        self::$routes[] = $route;
        
        if ($name) {
            self::$namedRoutes[$name] = &$self::$routes[count(self::$routes) - 1];
        }
    }
    
    /**
     * إضافة Middleware لمسار معين
     */
    public static function middleware(string $routeName, array $middlewares): void {
        foreach (self::$routes as &$route) {
            if ($route['name'] === $routeName) {
                $route['middlewares'] = array_merge($route['middlewares'], $middlewares);
                break;
            }
        }
    }
    
    /**
     * تشغيل الراوتر (الدالة الرئيسية)
     */
    public static function dispatch(): void {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $path = trim(str_replace('/public', '', $requestUri), '/');
        
        // دعم Method Override للـ HTML Forms
        if ($requestMethod === 'POST' && isset($_POST['_method'])) {
            $requestMethod = strtoupper($_POST['_method']);
        }
        
        // البحث عن المسار المناسب
        foreach (self::$routes as $route) {
            if (self::matchRoute($route, $requestMethod, $path)) {
                self::$currentRoute = $route;
                
                // تنفيذ Middlewares
                foreach ($route['middlewares'] ?? [] as $middleware) {
                    if (!self::runMiddleware($middleware)) {
                        return;
                    }
                }
                
                // تنفيذ Handler
                self::executeHandler($route['handler']);
                return;
            }
        }
        
        // صفحة 404
        self::handle404();
    }
    
    /**
     * مطابقة المسار مع دعم Parameters
     */
    private static function matchRoute(array $route, string $method, string $path): bool {
        if ($route['method'] !== $method && $route['method'] !== 'ANY') {
            return false;
        }
        
        // تحويل {id} إلى regex
        $pattern = preg_replace('#{([w]+)}#', '([^/]+)', $route['path']);
        $pattern = '#^' . ($pattern ?: $route['path']) . '$#';
        
        if (preg_match($pattern, $path, $matches)) {
            // استخراج Parameters
            array_shift($matches);
            $params = [];
            
            if (preg_match_all('#{([w]+)}#', $route['path'], $paramNames)) {
                $paramNames = $paramNames[1];
                foreach ($paramNames as $i => $name) {
                    $_GET[$name] = $matches[$i] ?? null;
                }
            }
            
            return true;
        }
        
        return false;
    }
    
    /**
     * تنفيذ Middleware
     */
    private static function runMiddleware(string $middleware): bool {
        // Middlewares مدمجة
        $builtInMiddlewares = [
            'auth' => function() {
                if (!auth()->check()) {
                    redirect('/login');
                    return false;
                }
                return true;
            },
            'admin' => function() {
                if (!auth()->isAdmin()) {
                    redirect('/login');
                    return false;
                }
                return true;
            },
            'guest' => function() {
                if (auth()->check()) {
                    redirect('/');
                    return false;
                }
                return true;
            },
            'owner' => function() {
                if (!auth()->isRestaurantOwner()) {
                    redirect('/login');
                    return false;
                }
                return true;
            }
        ];
        
        if (isset($builtInMiddlewares[$middleware])) {
            return $builtInMiddlewares[$middleware]();
        }
        
        // Middleware مخصص
        $middlewareFile = APP_PATH . "/Middleware/{$middleware}.php";
        if (file_exists($middlewareFile)) {
            require_once $middlewareFile;
            return call_user_func("{$middleware}::handle");
        }
        
        return true;
    }
    
    /**
     * تنفيذ Handler (Controller أو View)
     */
    private static function executeHandler($handler): void {
        if (is_string($handler)) {
            // Controller@method
            if (strpos($handler, '@') !== false) {
                [$controller, $method] = explode('@', $handler);
                $controllerFile = APP_PATH . "/Controllers/{$controller}.php";
                
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controllerInstance = new $controller();
                    if (method_exists($controllerInstance, $method)) {
                        $controllerInstance->$method();
                        return;
                    }
                }
            }
            
            // View مباشر
            self::renderView($handler);
        } elseif (is_callable($handler)) {
            $handler();
        } else {
            self::handle404();
        }
    }
    
    /**
     * عرض View مع Layout
     */
    public static function view(string $path, array $data = []): void {
        extract($data, EXTR_SKIP);
        
        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $path) . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            self::handle404('View not found: ' . $path);
        }
    }
    
    /**
     * عرض Layout مع محتوى
     */
    public static function layout(string $layout, string $content, array $data = []): void {
        $data['__content'] = $content;
        self::view("layouts.{$layout}", $data);
    }
    
    /**
     * إعادة توجيه
     */
    public static function redirect(string $url, int $status = 302): never {
        header("Location: " . app_url($url), true, $status);
        exit;
    }
    
    /**
     * جلب رابط مسار باسمه
     */
    public static function url(string $name, array $params = []): string {
        if (!isset(self::$namedRoutes[$name])) {
            return app_url('#');
        }
        
        $path = self::$namedRoutes[$name]['path'];
        foreach ($params as $key => $value) {
            $path = str_replace("{{$key}}", $value, $path);
        }
        
        return app_url($path);
    }
    
    /**
     * JSON Response
     */
    public static function json(array $data, int $status = 200): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    
    /**
     * معالجة 404
     */
    private static function handle404(string $message = 'الصفحة غير موجودة'): never {
        http_response_code(404);
        $data = [
            'title' => '404 - غير موجود',
            'message' => $message
        ];
        self::view('errors.404', $data);
        exit;
    }
    
    /**
     * جلب المسار الحالي
     */
    public static function current(): ?array {
        return self::$currentRoute;
    }
}

// =========================
// تعريف المسارات الرئيسية
// =========================

// الواجهة العامة
Router::get('/', 'site.home', 'home');
Router::get('/search', 'site.search', 'search');
Router::get('/best100', 'site.best100', 'best100');
Router::get('/about', 'site.about', 'about');
Router::get('/contact', 'site.contact', 'contact');
Router::get('/restaurant/{id}', 'site.restaurant', 'restaurant.show');

// المصادقة
Router::middleware('guest');
Router::get('/login', 'auth.login', 'login');
Router::post('/login', 'auth.loginPost');
Router::get('/register', 'auth.register', 'register');
Router::post('/register', 'auth.registerPost');
Router::post('/logout', 'auth.logout', 'logout');
Router::get('/forgot-password', 'auth.forgot', 'forgot-password');
Router::post('/forgot-password', 'auth.forgotPost');
Router::get('/reset-password/{token}', 'auth.reset', 'reset-password');
Router::post('/reset-password/{token}', 'auth.resetPost');

// لوحة تحكم الأدمن
Router::middleware('admin');
Router::get('/admin', 'admin.dashboard', 'admin.dashboard');
Router::get('/admin/restaurants', 'admin.restaurants.index', 'admin.restaurants');
Router::post('/admin/restaurants', 'admin.restaurants.store');
Router::get('/admin/restaurants/create', 'admin.restaurants.create', 'admin.restaurants.create');
Router::get('/admin/restaurants/{id}/edit', 'admin.restaurants.edit', 'admin.restaurants.edit');
Router::get('/admin/categories', 'admin.categories.index', 'admin.categories');
Router::get('/admin/users', 'admin.users.index', 'admin.users');
Router::get('/admin/reviews', 'admin.reviews.index', 'admin.reviews');
Router::get('/admin/design', 'admin.design', 'admin.design');
Router::get('/admin/settings', 'admin.settings', 'admin.settings');

// لوحة تحكم صاحب المطعم
Router::middleware('owner');
Router::get('/dashboard/owner', 'owner.dashboard', 'owner.dashboard');
Router::get('/dashboard/owner/restaurants', 'owner.restaurants', 'owner.restaurants');

// API Routes
Router::any('/api/{endpoint}', 'api.handle');
Router::get('/api/search', 'api.search');
Router::post('/api/reviews', 'api.reviews');
Router::get('/api/stats', 'api.stats');

// تشغيل الراوتر تلقائياً
Router::dispatch();