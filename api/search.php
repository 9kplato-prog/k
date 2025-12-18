<?php
// api/search.php - محرك بحث شامل لنظام نقطها (مطاعم + تقييمات + مدن)

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// ========== Helper Functions ==========
function sendResponse($data, $status = 200, $message = 'Success') {
    http_response_code($status);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s'),
        'search_time' => microtime(true) - $_SERVER['REQUEST_TIME_FLOAT']
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sendError($message, $status = 400) {
    http_response_code($status);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ========== البيانات التجريبية (استبدل بـ DB query) ==========
$restaurants = [
    ['id' => 1, 'name' => 'مطعم الزعفران', 'city' => 'الرياض', 'rating' => 4.95, 'reviews_count' => 247, 'category' => 'مطاعم سعودية', 'address' => 'العليا', 'image' => 'zafran.jpg'],
    ['id' => 2, 'name' => 'برغر كينج الملقا', 'city' => 'جدة', 'rating' => 4.87, 'reviews_count' => 189, 'category' => 'وجبات سريعة', 'address' => 'الملقا', 'image' => 'burgerking.jpg'],
    ['id' => 3, 'name' => 'ستاربكس العليا', 'city' => 'الرياض', 'rating' => 4.82, 'reviews_count' => 312, 'category' => 'مقاهي', 'address' => 'العليا', 'image' => 'starbucks.jpg'],
    ['id' => 4, 'name' => 'مطعم البحر الأحمر', 'city' => 'الدمام', 'rating' => 4.91, 'reviews_count' => 156, 'category' => 'مأكولات بحرية', 'address' => 'النزهة', 'image' => 'redsea.jpg'],
];

$cities = ['الرياض', 'جدة', 'الدمام', 'الطائف', 'المدينة', 'مكة'];

$reviews = [
    ['id' => 1, 'restaurant_id' => 1, 'user_name' => 'أحمد محمد', 'rating' => 5, 'comment' => 'أفضل مطعم في الرياض!'],
    ['id' => 2, 'restaurant_id' => 2, 'user_name' => 'فاطمة علي', 'rating' => 4, 'comment' => 'برغر لذيذ جداً'],
];

// ========== البحث الرئيسي ==========
$query = $_GET['q'] ?? '';
$type = $_GET['type'] ?? 'all'; // all, restaurants, cities, reviews
$city = $_GET['city'] ?? '';
$min_rating = (float)($_GET['min_rating'] ?? 0);
$category = $_GET['category'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$per_page = (int)($_GET['per_page'] ?? 10);

if (empty($query) && $type === 'all') {
    sendError('البحث مطلوب (قيمة q)');
}

// ========== فلترة المطاعم ==========
$filteredRestaurants = array_filter($restaurants, function($restaurant) use ($query, $city, $min_rating, $category) {
    $nameMatch = empty($query) || (
        stripos($restaurant['name'], $query) !== false ||
        stripos($restaurant['city'], $query) !== false ||
        stripos($restaurant['category'], $query) !== false ||
        stripos($restaurant['address'], $query) !== false
    );
    
    $cityMatch = empty($city) || $restaurant['city'] === $city;
    $ratingMatch = $restaurant['rating'] >= $min_rating;
    $categoryMatch = empty($category) || $restaurant['category'] === $category;
    
    return $nameMatch && $cityMatch && $ratingMatch && $categoryMatch;
});

// ========== ترتيب المطاعم ==========
$sortBy = $_GET['sort'] ?? 'rating';
uasort($filteredRestaurants, function($a, $b) use ($sortBy) {
    switch($sortBy) {
        case 'name': return strcmp($a['name'], $b['name']);
        case 'reviews': return $b['reviews_count'] <=> $a['reviews_count'];
        case 'newest': return strcmp($b['id'], $a['id']); // محاكاة التاريخ
        default: return $b['rating'] <=> $a['rating'];
    }
});

// ========== Pagination ==========
$totalRestaurants = count($filteredRestaurants);
$paginatedRestaurants = array_slice($filteredRestaurants, ($page - 1) * $per_page, $per_page);

// ========== إضافة النجوم ==========
foreach($paginatedRestaurants as &$restaurant) {
    $restaurant['stars'] = str_repeat('⭐', (int)$restaurant['rating']);
}

// ========== بحث المدن ==========
$filteredCities = array_filter($cities, function($cityName) use ($query) {
    return empty($query) || stripos($cityName, $query) !== false;
});

// ========== بحث التقييمات ==========
$filteredReviews = array_filter($reviews, function($review) use ($query) {
    return empty($query) || (
        stripos($review['comment'], $query) !== false ||
        stripos($review['user_name'], $query) !== false
    );
});

// ========== النتيجة النهائية ==========
$result = [];

if ($type === 'all' || $type === 'restaurants') {
    $result['restaurants'] = [
        'data' => array_values($paginatedRestaurants),
        'pagination' => [
            'current_page' => $page,
            'per_page' => $per_page,
            'total' => $totalRestaurants,
            'last_page' => ceil($totalRestaurants / $per_page),
            'from' => ($page - 1) * $per_page + 1,
            'to' => min($page * $per_page, $totalRestaurants)
        ]
    ];
}

if ($type === 'all' || $type === 'cities') {
    $result['cities'] = array_values($filteredCities);
}

if ($type === 'all' || $type === 'reviews') {
    $result['reviews'] = array_values(array_slice($filteredReviews, 0, 5)); // أحدث 5
}

// ========== اقتراحات البحث (Autocomplete) ==========
$suggestions = [];
if (!empty($query)) {
    foreach($restaurants as $restaurant) {
        if (stripos($restaurant['name'], $query) === 0 || stripos($restaurant['city'], $query) === 0) {
            $suggestions[] = $restaurant['name'] . ' - ' . $restaurant['city'];
            if (count($suggestions) >= 5) break;
        }
    }
}

$result['suggestions'] = $suggestions;
$result['search_info'] = [
    'query' => $query,
    'type' => $type,
    'city' => $city,
    'category' => $category,
    'min_rating' => $min_rating,
    'sort' => $sortBy,
    'results_count' => $totalRestaurants
];

sendResponse($result, 200, 'تم العثور على ' . $totalRestaurants . ' مطعم');
?>