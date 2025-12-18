<?php
// api/restaurants.php - RESTful API للمطاعم (نسخة مبسطة بدون DB حقيقي)

// ترويسات عامة
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// إنهاء طلبات OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ========= دوال مساعدة =========
function sendResponse($data, int $status = 200, string $message = 'Success'): void
{
    http_response_code($status);
    echo json_encode([
        'success'   => $status >= 200 && $status < 300,
        'message'   => $message,
        'data'      => $data,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sendError(string $message, int $status = 400, array $errors = []): void
{
    http_response_code($status);
    echo json_encode([
        'success'   => false,
        'message'   => $message,
        'errors'    => $errors,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ========= تحقق توكن بسيط (يمكنك ربطه مع api/auth.php لاحقاً) =========
function validateToken(?string $authHeader): bool
{
    if (!$authHeader || strpos($authHeader, 'Bearer ') !== 0) {
        return false;
    }

    $token = substr($authHeader, 7);
    // هنا فقط محاكاة – غيّرها لما تربطه بـ JWT حقيقي
    return strlen($token) > 20;
}

// ========= بيانات مطاعم تجريبية (استبدلها بـ DB لاحقاً) =========
$restaurants = [
    1 => [
        'id'            => 1,
        'name'          => 'مطعم الزعفران',
        'city'          => 'الرياض',
        'rating'        => 4.95,
        'reviews_count' => 247,
        'image'         => 'zafran.jpg',
    ],
    2 => [
        'id'            => 2,
        'name'          => 'برغر كينج الملقا',
        'city'          => 'جدة',
        'rating'        => 4.87,
        'reviews_count' => 189,
        'image'         => 'burgerking.jpg',
    ],
    3 => [
        'id'            => 3,
        'name'          => 'ستاربكس العليا',
        'city'          => 'الرياض',
        'rating'        => 4.82,
        'reviews_count' => 312,
        'image'         => 'starbucks.jpg',
    ],
    4 => [
        'id'            => 4,
        'name'          => 'مطعم البحر الأحمر',
        'city'          => 'الدمام',
        'rating'        => 4.91,
        'reviews_count' => 156,
        'image'         => 'redsea.jpg',
    ],
];

// ========= قراءة الطلب =========
$method    = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts      = explode('/', trim($requestUri, '/')); // مثال: ['api','restaurants','1']

// نتأكد أن المسار يبدأ بـ api/restaurants
// توقّع: /api/restaurants أو /api/restaurants/{id} أو /api/restaurants/top ...
if (!isset($parts[0]) || $parts[0] !== 'api' || !isset($parts[1]) || $parts[1] !== 'restaurants') {
    sendError('Endpoint not found', 404);
}

// أجزاء بعد restaurants
$segment2 = $parts[2] ?? null; // يمكن أن تكون id أو 'cities' أو 'top'

// ========= حماية للطرق الكتابية (POST/PUT/DELETE) =========
$headers        = function_exists('getallheaders') ? getallheaders() : [];
$authHeader     = $headers['Authorization'] ?? $headers['authorization'] ?? null;
$isAuthenticated = validateToken($authHeader);

if (in_array($method, ['POST', 'PUT', 'DELETE'], true) && !$isAuthenticated) {
    sendError('Unauthorized', 401);
}

// ========= 1) GET /api/restaurants  (قائمة مع فلترة + صفحة) =========
if ($method === 'GET' && $segment2 === null) {
    $page      = max(1, (int)($_GET['page'] ?? 1));
    $perPage   = max(1, (int)($_GET['per_page'] ?? 10));
    $city      = trim($_GET['city'] ?? '');
    $minRating = (float)($_GET['min_rating'] ?? 0);
    $search    = trim($_GET['search'] ?? '');

    $filtered = array_filter($restaurants, function ($r) use ($city, $minRating, $search) {
        $matchCity   = $city === '' || $r['city'] === $city;
        $matchRating = $r['rating'] >= $minRating;
        $matchSearch = $search === '' || mb_stripos($r['name'], $search) !== false;
        return $matchCity && $matchRating && $matchSearch;
    });

    $total  = count($filtered);
    $pages  = (int)ceil($total / $perPage);
    $offset = ($page - 1) * $perPage;
    $paged  = array_slice($filtered, $offset, $perPage, true);

    sendResponse([
        'items'      => array_values($paged),
        'pagination' => [
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'last_page'    => $pages,
            'from'         => $total ? $offset + 1 : 0,
            'to'           => $total ? min($offset + $perPage, $total) : 0,
        ],
        'filters'    => [
            'city'       => $city ?: 'all',
            'min_rating' => $minRating ?: 'all',
            'search'     => $search ?: null,
        ],
    ]);
}

// ========= 2) GET /api/restaurants/cities =========
if ($method === 'GET' && $segment2 === 'cities') {
    $cities = array_values(array_unique(array_column($restaurants, 'city')));
    sendResponse(['cities' => $cities]);
}

// ========= 3) GET /api/restaurants/top =========
if ($method === 'GET' && $segment2 === 'top') {
    $limit = max(1, (int)($_GET['limit'] ?? 10));

    $sorted = $restaurants;
    usort($sorted, function ($a, $b) {
        return $b['rating'] <=> $a['rating'];
    });

    $top = array_slice($sorted, 0, $limit);

    sendResponse(['items' => $top]);
}

// ========= 4) GET /api/restaurants/{id} =========
if ($method === 'GET' && $segment2 !== null && ctype_digit($segment2)) {
    $id = (int)$segment2;

    if (!isset($restaurants[$id])) {
        sendError('Restaurant not found', 404);
    }

    $restaurant = $restaurants[$id];
    $restaurant['tags']    = ['family', 'wifi', 'parking']; // مثال
    $restaurant['reviews'] = $restaurant['reviews_count'];   // تبسيط

    sendResponse($restaurant);
}

// ========= 5) POST /api/restaurants  (إنشاء) =========
if ($method === 'POST' && $segment2 === null) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        sendError('Invalid JSON body', 422);
    }

    $name = trim($input['name'] ?? '');
    $city = trim($input['city'] ?? '');

    $errors = [];
    if ($name === '') {
        $errors['name'] = 'name is required';
    }
    if ($city === '') {
        $errors['city'] = 'city is required';
    }

    if ($errors) {
        sendError('Validation error', 422, $errors);
    }

    $newId = max(array_keys($restaurants)) + 1;

    $restaurants[$newId] = [
        'id'            => $newId,
        'name'          => $name,
        'city'          => $city,
        'rating'        => (float)($input['rating'] ?? 0),
        'reviews_count' => 0,
        'image'         => $input['image'] ?? 'default.jpg',
    ];

    sendResponse($restaurants[$newId], 201, 'Restaurant created successfully');
}

// ========= 6) PUT /api/restaurants/{id}  (تعديل) =========
if ($method === 'PUT' && $segment2 !== null && ctype_digit($segment2)) {
    $id = (int)$segment2;

    if (!isset($restaurants[$id])) {
        sendError('Restaurant not found', 404);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        sendError('Invalid JSON body', 422);
    }

    $allowed = ['name', 'city', 'rating', 'reviews_count', 'image'];
    foreach ($input as $key => $value) {
        if (in_array($key, $allowed, true)) {
            $restaurants[$id][$key] = $value;
        }
    }

    sendResponse($restaurants[$id], 200, 'Restaurant updated successfully');
}

// ========= 7) DELETE /api/restaurants/{id} =========
if ($method === 'DELETE' && $segment2 !== null && ctype_digit($segment2)) {
    $id = (int)$segment2;

    if (!isset($restaurants[$id])) {
        sendError('Restaurant not found', 404);
    }

    unset($restaurants[$id]);
    sendResponse(null, 200, 'Restaurant deleted successfully');
}

// لو ما تطابق أي شرط:
sendError('Endpoint not found', 404);