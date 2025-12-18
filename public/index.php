<?php
// public/index.php - نقطة الدخول الرئيسية لمنصة نقطها (Front Controller)

session_start();

// ✅ المسارات صحيحة
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('RESOURCES_PATH', BASE_PATH . '/resources');
define('VIEWS_PATH', RESOURCES_PATH . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('API_PATH', PUBLIC_PATH . '/api');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// ✅ التحميل صحيح (يتطابق مع هيكلك)
require_once APP_PATH . '/Config/config.php';
require_once APP_PATH . '/Config/database.php';
require_once APP_PATH . '/Core/Helpers.php';
require_once APP_PATH . '/Core/Session.php';
require_once APP_PATH . '/Core/Auth.php';
require_once APP_PATH . '/Core/Router.php';

// ✅ اللغة + المتغيرات صحيحة
$currentLang = session()->get('lang', DEFAULT_LANGUAGE);
load_language($currentLang);

$siteTitle = setting('site_name', SITE_NAME) . ' - منصة تقييم المطاعم';
$currentUser = auth()->user();
$flashMessages = get_flash_messages();
$systemSettings = get_system_settings();

// ✅ Router النهائي
Router::dispatch();
?>