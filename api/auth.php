<?php
// api/auth.php - نظام مصادقة JWT كامل (Login + Register + Refresh + Verify)

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// ========== JWT Simple Implementation (بدون مكتبات خارجية) ==========
class SimpleJWT {
    private static $secret = 'nuqtaha-secret-2025-super-secure-key-change-this!';
    
    public static function generate($user_id, $user_name, $role = 'user', $exp_hours = 24) {
        $payload = [
            'user_id' => $user_id,
            'user_name' => $user_name,
            'role' => $role,
            'iat' => time(),
            'exp' => time() + ($exp_hours * 3600)
        ];
        
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload_enc = json_encode($payload);
        
        $base64_header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64_payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload_enc));
        
        $signature = hash_hmac('sha256', $base64_header . "." . $base64_payload, self::$secret, true);
        $base64_signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64_header . "." . $base64_payload . "." . $base64_signature;
    }
    
    public static function verify($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        
        [$header, $payload, $signature] = $parts;
        $expected_signature = hash_hmac('sha256', $header . "." . $payload, self::$secret, true);
        $base64_signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($expected_signature));
        
        if (!hash_equals($base64_signature, $signature)) {
            return false;
        }
        
        $payload_data = json_decode(base64_decode(str_pad(str_replace(['-', '_'], ['+', '/'], $payload), strlen($payload) % 4, '=')), true);
        
        if ($payload_data['exp'] < time()) {
            return false;
        }
        
        return $payload_data;
    }
}

// ========== Simulate Database Users ==========
$users = [
    1 => ['id' => 1, 'name' => 'أحمد محمد', 'email' => 'ahmed@example.com', 'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'role' => 'admin', 'points' => 12560],
    2 => ['id' => 2, 'name' => 'فاطمة علي', 'email' => 'fatima@example.com', 'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'role' => 'user', 'points' => 8923],
    3 => ['id' => 3, 'name' => 'خالد سعود', 'email' => 'khalid@example.com', 'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'role' => 'owner', 'points' => 6789],
];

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

// ========== ROUTES ==========
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// ========== POST /api/auth/login ==========
if ($method === 'POST' && isset($input['email']) && isset($input['password'])) {
    $email = $input['email'];
    $password = $input['password'];
    
    $user = null;
    foreach($users as $u) {
        if ($u['email'] === $email && password_verify($password, $u['password'])) {
            $user = $u;
            break;
        }
    }
    
    if (!$user) {
        sendError('بيانات الدخول غير صحيحة', 401);
    }
    
    $token = SimpleJWT::generate($user['id'], $user['name'], $user['role']);
    $refresh_token = SimpleJWT::generate($user['id'], $user['name'], $user['role'], 168); // 7 days
    
    sendResponse([
        'access_token' => $token,
        'refresh_token' => $refresh_token,
        'token_type' => 'Bearer',
        'expires_in' => 86400, // 24 hours
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'points' => $user['points']
        ]
    ], 200, 'تم تسجيل الدخول بنجاح');
}

// ========== POST /api/auth/register ==========
if ($method === 'POST' && isset($input['name']) && isset($input['email']) && isset($input['password'])) {
    $name = trim($input['name']);
    $email = trim($input['email']);
    $password = $input['password'];
    
    // Validation
    if (strlen($name) < 2) sendError('الاسم قصير جداً', 422);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendError('البريد الإلكتروني غير صحيح', 422);
    if (strlen($password) < 6) sendError('كلمة المرور قصيرة جداً', 422);
    
    // Check if email exists
    foreach($users as $u) {
        if ($u['email'] === $email) {
            sendError('البريد الإلكتروني مستخدم بالفعل', 422);
        }
    }
    
    $new_id = max(array_keys($users)) + 1;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $users[$new_id] = [
        'id' => $new_id,
        'name' => $name,
        'email' => $email,
        'password' => $hashed_password,
        'role' => 'user',
        'points' => 0
    ];
    
    $token = SimpleJWT::generate($new_id, $name, 'user');
    
    sendResponse([
        'access_token' => $token,
        'user' => $users[$new_id]
    ], 201, 'تم إنشاء الحساب بنجاح');
}

// ========== POST /api/auth/refresh ==========
if ($method === 'POST' && isset($input['refresh_token'])) {
    $payload = SimpleJWT::verify($input['refresh_token']);
    if (!$payload) {
        sendError('Refresh token غير صالح أو منتهي الصلاحية', 401);
    }
    
    $user = $users[$payload['user_id']] ?? null;
    if (!$user) {
        sendError('المستخدم غير موجود', 404);
    }
    
    $new_token = SimpleJWT::generate($user['id'], $user['name'], $user['role']);
    
    sendResponse([
        'access_token' => $new_token,
        'token_type' => 'Bearer',
        'expires_in' => 86400
    ]);
}

// ========== GET /api/auth/me (Profile) ==========
if ($method === 'GET') {
    $headers = getallheaders();
    $auth_header = $headers['Authorization'] ?? '';
    
    if (strpos($auth_header, 'Bearer ') !== 0) {
        sendError('مطلوب توكن المصادقة', 401);
    }
    
    $token = substr($auth_header, 7);
    $payload = SimpleJWT::verify($token);
    
    if (!$payload) {
        sendError('التوكن غير صالح أو منتهي الصلاحية', 401);
    }
    
    $user = $users[$payload['user_id']] ?? null;
    if (!$user) {
        sendError('المستخدم غير موجود', 404);
    }
    
    sendResponse([
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'points' => $user['points']
        ],
        'permissions' => $payload['role'] === 'admin' ? ['all'] : ['read', 'write']
    ]);
}

// ========== POST /api/auth/logout ==========
if ($method === 'POST' && isset($_GET['logout'])) {
    // Invalidate token (client-side only)
    sendResponse(['message' => 'تم تسجيل الخروج بنجاح']);
}

// ========== 404 Not Found ==========
sendError('Endpoint غير موجود', 404);
?>