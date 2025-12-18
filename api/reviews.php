<?php
// api/reviews.php - RESTful API كاملة للتقييمات مع Authentication و Filtration

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// ========== Simple JWT Token Validation ==========
function validateToken($token) {
    return strpos($token, 'Bearer ') === 0 && strlen($token) > 50;
}

// ========== Helper Functions ==========
function sendResponse($data, $status = 200, $message = 'Success') {
    http_response_code($status);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sendError($message, $status = 400, $errors = []) {
    http_response_code($status);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ========== Simulate Database ==========
$reviews = [
    1 => [
        'id' => 1, 
        'user_id' => 101, 
        'user_name' => 'أحمد محمد', 
        'restaurant_id' => 1, 
        'restaurant_name' => 'مطعم الزعفران',
        'rating' => 5, 
        'comment' => 'أفضل مطعم في الرياض! الطعام رائع والخدمة ممتازة ⭐⭐⭐⭐⭐',
        'images' => ['img1.jpg', 'img2.jpg'],
        'status' => 'approved',
        'created_at' => '2025-12-18 10:30:00'
    ],
    2 => [
        'id' => 2, 
        'user_id' => 102, 
        'user_name' => 'فاطمة علي', 
        'restaurant_id' => 2, 
        'restaurant_name' => 'برغر كينج الملقا',
        'rating' => 4, 
        'comment' => 'برغر لذيذ لكن الانتظار طويل شوي',
        'images' => [],
        'status' => 'pending',
        'created_at' => '2025-12-18 11:15:00'
    ],
    3 => [
        'id' => 3, 
        'user_id' => 103, 
        'user_name' => 'خالد سعود', 
        'restaurant_id' => 1, 
        'restaurant_name' => 'مطعم الزعفران',
        'rating' => 5, 
        'comment' => 'كالعادة ممتاز! أنصح به للجميع',
        'images' => ['zafran1.jpg'],
        'status' => 'approved',
        'created_at' => '2025-12-17 20:45:00'
    ],
];

// ========== Auth Check ==========
$headers = getallheaders();
$token = $headers['Authorization'] ?? '';
$isAuthenticated = validateToken($token);
$isAdmin = strpos($token ?? '', 'admin') !== false; // Simulate admin check

if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE']) && !$isAuthenticated) {
    sendError('Unauthorized - Token required', 401);
}

// ========== ROUTES ==========
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$pathParts = explode('/', trim($requestUri, '/'));

// ========== GET /api/reviews (List All Reviews) ==========
if ($method === 'GET' && $pathParts[1] === 'reviews' && empty($pathParts[2])) {
    $page = $_GET['page'] ?? 1;
    $perPage = $_GET['per_page'] ?? 10;
    $restaurantId = $_GET['restaurant_id'] ?? '';
    $status = $_GET['status'] ?? '';
    $minRating = $_GET['min_rating'] ?? 0;
    $userId = $_GET['user_id'] ?? '';
    $search = $_GET['search'] ?? '';

    $filtered = $reviews;

    // Filters
    if ($restaurantId) {
        $filtered = array_filter($filtered, fn($r) => $r['restaurant_id'] == $restaurantId);
    }
    if ($status) {
        $filtered = array_filter($filtered, fn($r) => $r['status'] === $status);
    }
    if ($minRating > 0) {
        $filtered = array_filter($filtered, fn($r) => $r['rating'] >= $minRating);
    }
    if ($userId) {
        $filtered = array_filter($filtered, fn($r) => $r['user_id'] == $userId);
    }
    if ($search) {
        $filtered = array_filter($filtered, fn($r) => 
            stripos($r['comment'], $search) !== false || 
            stripos($r['user_name'], $search) !== false ||
            stripos($r['restaurant_name'], $search) !== false
        );
    }

    $total = count($filtered);
    $pages = ceil($total / $perPage);
    $paginated = array_slice($filtered, ($page - 1) * $perPage, $perPage, true);

    // Add stars display
    foreach($paginated as &$review) {
        $review['stars'] = str_repeat('⭐', $review['rating']);
    }

    sendResponse([
        'data' => array_values($paginated),
        'pagination' => [
            'current_page' => (int)$page,
            'per_page' => (int)$perPage,
            'total' => $total,
            'last_page' => $pages,
            'from' => ($page - 1) * $perPage + 1,
            'to' => min($page * $perPage, $total)
        ],
        'filters_summary' => [
            'restaurant_id' => $restaurantId ?: 'all',
            'status' => $status ?: 'all',
            'min_rating' => $minRating ?: 'all'
        ]
    ]);
}

// ========== GET /api/reviews/{id} (Single Review) ==========
if ($method === 'GET' && isset($pathParts[2]) && is_numeric($pathParts[2])) {
    $id = (int)$pathParts[2];
    if (!isset($reviews[$id])) {
        sendError('Review not found', 404);
    }
    
    $review = $reviews[$id];
    $review['stars'] = str_repeat('⭐', $review['rating']);
    
    sendResponse($review);
}

// ========== GET /api/reviews/restaurant/{restaurant_id} (Restaurant Reviews) ==========
if ($method === 'GET' && $pathParts[2] === 'restaurant' && isset($pathParts[3]) && is_numeric($pathParts[3])) {
    $restaurantId = (int)$pathParts[3];
    $page = $_GET['page'] ?? 1;
    $perPage = $_GET['per_page'] ?? 5;
    
    $restaurantReviews = array_filter($reviews, fn($r) => $r['restaurant_id'] == $restaurantId);
    $total = count($restaurantReviews);
    
    $paginated = array_slice($restaurantReviews, ($page - 1) * $perPage, $perPage, true);
    
    foreach($paginated as &$review) {
        $review['stars'] = str_repeat('⭐', $review['rating']);
    }
    
    sendResponse([
        'data' => array_values($paginated),
        'restaurant_reviews_count' => $total,
        'average_rating' => array_sum(array_column($restaurantReviews, 'rating')) / max(1, $total)
    ]);
}

// ========== POST /api/reviews (Create New Review) ==========
if ($method === 'POST' && $pathParts[1] === 'reviews') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['restaurant_id']) || !isset($input['rating']) || 
        !isset($input['comment']) || empty(trim($input['comment']))) {
        sendError('Missing required fields', 422, [
            'restaurant_id' => 'required',
            'rating' => 'required|1-5',
            'comment' => 'required|min:10'
        ]);
    }
    
    if ($input['rating'] < 1 || $input['rating'] > 5) {
        sendError('Rating must be between 1 and 5', 422);
    }
    
    $newId = max(array_keys($reviews)) + 1;
    $reviews[$newId] = [
        'id' => $newId,
        'user_id' => $input['user_id'] ?? rand(100, 999),
        'user_name' => $input['user_name'] ?? 'مستخدم جديد',
        'restaurant_id' => (int)$input['restaurant_id'],
        'restaurant_name' => $input['restaurant_name'] ?? 'مطعم',
        'rating' => (int)$input['rating'],
        'comment' => trim($input['comment']),
        'images' => $input['images'] ?? [],
        'status' => 'pending', // يحتاج موافقة الإدارة
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    sendResponse($reviews[$newId], 201, 'Review submitted successfully! Waiting for admin approval.');
}

// ========== PUT /api/reviews/{id} (Update Review - Owner Only) ==========
if ($method === 'PUT' && isset($pathParts[2]) && is_numeric($pathParts[2])) {
    $id = (int)$pathParts[2];
    if (!isset($reviews[$id])) {
        sendError('Review not found', 404);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        sendError('Invalid JSON data', 422);
    }
    
    // Owner can only edit their own review
    $review = $reviews[$id];
    if (!$isAdmin && $input['user_id'] != $review['user_id']) {
        sendError('You can only edit your own reviews', 403);
    }
    
    $reviews[$id] = array_merge($reviews[$id], $input);
    $reviews[$id]['updated_at'] = date('Y-m-d H:i:s');
    
    sendResponse($reviews[$id], 200, 'Review updated successfully');
}

// ========== Admin Only Endpoints ==========

// POST /api/reviews/{id}/approve
if ($method === 'POST' && isset($pathParts[2]) && $pathParts[3] === 'approve' && $isAdmin) {
    $id = (int)$pathParts[2];
    if (!isset($reviews[$id])) {
        sendError('Review not found', 404);
    }
    
    $reviews[$id]['status'] = 'approved';
    $reviews[$id]['approved_at'] = date('Y-m-d H:i:s');
    
    sendResponse($reviews[$id], 200, 'Review approved successfully');
}

// POST /api/reviews/{id}/reject
if ($method === 'POST' && isset($pathParts[2]) && $pathParts[3] === 'reject' && $isAdmin) {
    $id = (int)$pathParts[2];
    if (!isset($reviews[$id])) {
        sendError('Review not found', 404);
    }
    
    $reviews[$id]['status'] = 'rejected';
    $reviews[$id]['rejected_at'] = date('Y-m-d H:i:s');
    $reviews[$id]['reject_reason'] = $_POST['reason'] ?? 'Not specified';
    
    sendResponse($reviews[$id], 200, 'Review rejected');
}

// DELETE /api/reviews/{id} (Owner/Admin only)
if ($method === 'DELETE' && isset($pathParts[2]) && is_numeric($pathParts[2])) {
    $id = (int)$pathParts[2];
    if (!isset($reviews[$id])) {
        sendError('Review not found', 404);
    }
    
    // Check ownership
    $review = $reviews[$id];
    if (!$isAdmin && $input['user_id'] != $review['user_id']) {
        sendError('You can only delete your own reviews', 403);
    }
    
    unset($reviews[$id]);
    sendResponse(null, 200, 'Review deleted successfully');
}

// ========== GET /api/reviews/stats (Statistics) ==========
if ($method === 'GET' && $pathParts[1] === 'reviews' && $pathParts[2] === 'stats') {
    $totalReviews = count($reviews);
    $approved = count(array_filter($reviews, fn($r) => $r['status'] === 'approved'));
    $pending = count(array_filter($reviews, fn($r) => $r['status'] === 'pending'));
    $rejected = count(array_filter($reviews, fn($r) => $r['status'] === 'rejected'));
    
    $avgRating = array_sum(array_column($reviews, 'rating')) / max(1, $totalReviews);
    $ratingDistribution = [];
    for ($i = 1; $i <= 5; $i++) {
        $ratingDistribution[$i] = count(array_filter($reviews, fn($r) => $r['rating'] == $i));
    }
    
    sendResponse([
        'total_reviews' => $totalReviews,
        'approved' => $approved,
        'pending' => $pending,
        'rejected' => $rejected,
        'average_rating' => round($avgRating, 2),
        'rating_distribution' => $ratingDistribution
    ]);
}

// ========== 404 Not Found ==========
sendError('Review endpoint not found', 404);
?>