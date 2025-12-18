<?php
// api/admin.php - لوحة الإدارة الكاملة (Admin Only) مع JWT Auth

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// ========== Include Auth & JWT ==========
require_once 'auth.php'; // نفس JWT class من auth.php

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

function sendError($message, $status = 403, $errors = []) {
    http_response_code($status);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ========== Admin Auth Check ==========
$headers = getallheaders();
$auth_header = $headers['Authorization'] ?? '';
if (strpos($auth_header, 'Bearer ') !== 0) {
    sendError('مطلوب توكن الإدارة', 401);
}

$token = substr($auth_header, 7);
$payload = SimpleJWT::verify($token);
if (!$payload || $payload['role'] !== 'admin') {
    sendError('ليس لديك صلاحيات الإدارة', 403);
}

// ========== Simulate Admin Database ==========
$adminRestaurants = [
    ['id' => 1, 'name' => 'مطعم الزعفران', 'city' => 'الرياض', 'status' => 'approved', 'owner_name' => 'أحمد محمد'],
    ['id' => 2, 'name' => 'برغر كينج الملقا', 'city' => 'جدة', 'status' => 'pending', 'owner_name' => 'فاطمة علي'],
];

$adminUsers = [
    ['id' => 1, 'name' => 'أحمد محمد', 'email' => 'ahmed@example.com', 'role' => 'admin', 'points' => 12560, 'status' => 'active'],
    ['id' => 2, 'name' => 'فاطمة علي', 'email' => 'fatima@example.com', 'role' => 'user', 'points' => 8923, 'status' => 'active'],
];

$adminReviews = [
    ['id' => 1, 'user_name' => 'أحمد محمد', 'restaurant' => 'مطعم الزعفران', 'rating' => 5, 'status' => 'pending'],
    ['id' => 2, 'user_name' => 'فاطمة علي', 'restaurant' => 'برغر كينج', 'rating' => 4, 'status' => 'approved'],
];

// ========== ROUTES ==========
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$pathParts = explode('/', trim($requestUri, '/'));
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// ========== GET /api/admin/dashboard (لوحة التحكم) ==========
if ($method === 'GET' && $pathParts[2] === 'dashboard') {
    sendResponse([
        'stats' => [
            'total_restaurants' => count($adminRestaurants),
            'pending_restaurants' => count(array_filter($adminRestaurants, fn($r) => $r['status'] === 'pending')),
            'total_users' => count($adminUsers),
            'active_users' => count(array_filter($adminUsers, fn($u) => $u['status'] === 'active')),
            'pending_reviews' => count(array_filter($adminReviews, fn($r) => $r['status'] === 'pending')),
            'total_reviews' => count($adminReviews),
            'total_points' => array_sum(array_column($adminUsers, 'points'))
        ],
        'recent_activities' => [
            ['action' => 'تمت الموافقة على مطعم الزعفران', 'user' => 'أحمد محمد', 'time' => 'قبل 5 دقائق'],
            ['action' => 'رفض تقييم برغر كينج', 'user' => 'فاطمة علي', 'time' => 'قبل ساعة'],
        ]
    ]);
}

// ========== GET /api/admin/restaurants (إدارة المطاعم) ==========
if ($method === 'GET' && $pathParts[2] === 'restaurants') {
    $page = $_GET['page'] ?? 1;
    $perPage = $_GET['per_page'] ?? 10;
    $status = $_GET['status'] ?? '';
    
    $filtered = $adminRestaurants;
    if ($status) {
        $filtered = array_filter($filtered, fn($r) => $r['status'] === $status);
    }
    
    $total = count($filtered);
    $paginated = array_slice($filtered, ($page - 1) * $perPage, $perPage);
    
    sendResponse([
        'data' => array_values($paginated),
        'pagination' => [
            'current_page' => (int)$page,
            'per_page' => (int)$perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage)
        ]
    ]);
}

// ========== POST /api/admin/restaurants/{id}/approve ==========
if ($method === 'POST' && $pathParts[2] === 'restaurants' && isset($pathParts[4]) && $pathParts[3] === 'approve') {
    $id = (int)$pathParts[4];
    foreach($adminRestaurants as &$restaurant) {
        if ($restaurant['id'] == $id) {
            $restaurant['status'] = 'approved';
            $restaurant['approved_at'] = date('Y-m-d H:i:s');
            sendResponse($restaurant, 200, 'تمت الموافقة على المطعم');
        }
    }
    sendError('المطعم غير موجود', 404);
}

// ========== GET /api/admin/users ==========
if ($method === 'GET' && $pathParts[2] === 'users') {
    $status = $_GET['status'] ?? '';
    $role = $_GET['role'] ?? '';
    
    $filtered = $adminUsers;
    if ($status) $filtered = array_filter($filtered, fn($u) => $u['status'] === $status);
    if ($role) $filtered = array_filter($filtered, fn($u) => $u['role'] === $role);
    
    sendResponse(['data' => array_values($filtered)]);
}

// ========== POST /api/admin/users/{id}/toggle ==========
if ($method === 'POST' && $pathParts[2] === 'users' && isset($pathParts[4]) && $pathParts[3] === 'toggle') {
    $id = (int)$pathParts[4];
    foreach($adminUsers as &$user) {
        if ($user['id'] == $id) {
            $user['status'] = $user['status'] === 'active' ? 'inactive' : 'active';
            sendResponse($user, 200, 'تم تغيير حالة المستخدم');
        }
    }
    sendError('المستخدم غير موجود', 404);
}

// ========== GET /api/admin/reviews/pending ==========
if ($method === 'GET' && $pathParts[2] === 'reviews' && $pathParts[3] === 'pending') {
    $pendingReviews = array_filter($adminReviews, fn($r) => $r['status'] === 'pending');
    sendResponse(['data' => array_values($pendingReviews)]);
}

// ========== POST /api/admin/reviews/{id}/approve ==========
if ($method === 'POST' && $pathParts[2] === 'reviews' && isset($pathParts[4]) && $pathParts[3] === 'approve') {
    $id = (int)$pathParts[4];
    foreach($adminReviews as &$review) {
        if ($review['id'] == $id) {
            $review['status'] = 'approved';
            sendResponse($review, 200, 'تمت الموافقة على التقييم');
        }
    }
    sendError('التقييم غير موجود', 404);
}

// ========== POST /api/admin/reviews/{id}/reject ==========
if ($method === 'POST' && $pathParts[2] === 'reviews' && isset($pathParts[4]) && $pathParts[3] === 'reject') {
    $id = (int)$pathParts[4];
    foreach($adminReviews as &$review) {
        if ($review['id'] == $id) {
            $review['status'] = 'rejected';
            $review['rejected_at'] = date('Y-m-d H:i:s');
            sendResponse($review, 200, 'تم رفض التقييم');
        }
    }
    sendError('التقييم غير موجود', 404);
}

// ========== GET /api/admin/stats ==========
if ($method === 'GET' && $pathParts[2] === 'stats') {
    sendResponse([
        'today_reviews' => rand(30, 60),
        'today_users' => rand(10, 25),
        'today_restaurants' => rand(2, 5),
        'top_cities' => ['الرياض' => 1247, 'جدة' => 892, 'الدمام' => 456]
    ]);
}

// ========== DELETE /api/admin/restaurants/{id} ==========
if ($method === 'DELETE' && $pathParts[2] === 'restaurants' && isset($pathParts[3]) && is_numeric($pathParts[3])) {
    $id = (int)$pathParts[3];
    $adminRestaurants = array_filter($adminRestaurants, fn($r) => $r['id'] != $id);
    sendResponse(null, 200, 'تم حذف المطعم');
}

// ========== 404 Not Found ==========
sendError('Admin endpoint غير موجود', 404);
?>