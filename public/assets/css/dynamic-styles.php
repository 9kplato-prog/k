· public/assets/css/dynamic-styles.php
<?php
// public/assets/css/dynamic-styles.php
// CSS ديناميكي يعتمد على إعدادات قاعدة البيانات

header('Content-Type: text/css; charset=UTF-8');

$basePath = dirname(__DIR__); // يعود لمجلد nuqtaha-platform
require_once $basePath . '/app/Config/config.php';
require_once $basePath . '/app/Config/database.php';

// جلب الإعدادات من قاعدة البيانات مع قيم افتراضية
$site_settings = get_system_settings();

function nuqtaha_setting($key, $default = null) {
    global $site_settings;
    return $site_settings[$key] ?? $default;
}

// دالة تعديل سطوع اللون HEX
function adjust_brightness($hex, $steps) {
    $steps = max(-255, min(255, (int)$steps));
    $hex = str_replace('#', '', $hex);
    
    if (strlen($hex) === 3) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $r = max(0, min(255, $r + $steps));
    $g = max(0, min(255, $g + $steps));
    $b = max(0, min(255, $b + $steps));
    
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

// إعدادات الألوان من قاعدة البيانات
$primary = nuqtaha_setting('primary_color', '#ff6b35');
$secondary = nuqtaha_setting('secondary_color', '#2a9d8f');
$dark = nuqtaha_setting('dark_color', '#264653');
$light = nuqtaha_setting('light_color', '#f8f9fa');
$font_family = nuqtaha_setting('font_family', 'Cairo');
$header_bg_type = nuqtaha_setting('header_background', 'gradient');
$footer_bg_type = nuqtaha_setting('footer_background', 'solid');
$enable_dark_mode = nuqtaha_setting('enable_dark_mode', '1') === '1';
$show_best100 = nuqtaha_setting('show_best_100_section', '1') === '1';
$show_city_filter = nuqtaha_setting('show_city_filter', '1') === '1';

// ألوان مشتقة
$primary_dark = adjust_brightness($primary, -30);
$primary_light = adjust_brightness($primary, 30);
$secondary_dark = adjust_brightness($secondary, -25);
?>

/* =========================
   ROOT VARIABLES - ديناميكية من إعدادات الأدمن
========================= */
:root {
    --primary-color: <?= $primary ?>;
    --primary-dark: <?= $primary_dark ?>;
    --primary-light: <?= $primary_light ?>;
    --secondary-color: <?= $secondary ?>;
    --secondary-dark: <?= $secondary_dark ?>;
    --dark-color: <?= $dark ?>;
    --light-color: <?= $light ?>;
    --font-family: '<?= $font_family ?>', sans-serif;
}

/* =========================
   أزرار ديناميكية
========================= */
.btn-primary {
    background-color: <?= $primary ?>;
    border-color: <?= $primary ?>;
    color: #ffffff !important;
}

.btn-primary:hover {
    background-color: <?= $primary_dark ?>;
    border-color: <?= $primary_dark ?>;
    transform: translateY(-2px);
}

.btn-secondary {
    background-color: <?= $secondary ?>;
    border-color: <?= $secondary ?>;
    color: #ffffff !important;
}

.btn-secondary:hover {
    background-color: <?= $secondary_dark ?>;
    border-color: <?= $secondary_dark ?>;
}

/* =========================
   عناصر تستخدم الألوان الرئيسية
========================= */
.section-title::after {
    background: linear-gradient(to left, <?= $primary ?>, <?= $secondary ?>);
}

.restaurant-info h3,
.restaurant-card .name {
    color: <?= $primary ?> !important;
}

.stat-icon,
.feature-icon {
    background: linear-gradient(135deg, <?= $primary ?>, <?= $secondary ?>);
}

.badge-category {
    background-color: <?= $secondary ?>;
    color: #ffffff;
}

.navbar {
    border-bottom: 3px solid <?= $primary ?>;
}

/* =========================
   الهيدر حسب إعدادات الأدمن
========================= */
header {
<?php if ($header_bg_type === 'gradient'): ?>
    background: linear-gradient(135deg, <?= $primary ?>, <?= $secondary ?>);
    color: #ffffff;
<?php else: ?>
    background-color: #ffffff;
    color: <?= $dark ?>;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
<?php endif; ?>
}

/* =========================
   الفوتر حسب إعدادات الأدمن
========================= */
footer {
<?php if ($footer_bg_type === 'gradient'): ?>
    background: linear-gradient(135deg, <?= $dark ?>, <?= $primary ?>);
<?php else: ?>
    background-color: <?= $dark ?>;
<?php endif; ?>
}

/* =========================
   الوضع الداكن (يُفعّل من إعدادات الأدمن)
========================= */
<?php if ($enable_dark_mode): ?>
body.dark-mode {
    --light-color: #0f172a;
    --dark-color: #e2e8f0;
    background-color: #0f172a !important;
    color: #e2e8f0 !important;
}

body.dark-mode .restaurant-card,
body.dark-mode .card,
body.dark-mode .form-container,
body.dark-mode table {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0;
}

body.dark-mode .form-control {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

body.dark-mode header {
    background-color: #1e293b !important;
    border-bottom: 1px solid #334155;
}

body.dark-mode th {
    background-color: rgba(255, 140, 90, 0.15) !important;
}
<?php endif; ?>

/* =========================
   إخفاء أقسام حسب إعدادات الأدمن
========================= */
<?php if (!$show_best100): ?>
.best100-section,
.top100-section {
    display: none !important;
}
<?php endif; ?>

<?php if (!$show_city_filter): ?>
.city-filter-section,
.city-filter {
    display: none !important;
}
<?php endif; ?>

/* =========================
   شعار متحرك حسب الإعداد
========================= */
<?php if (nuqtaha_setting('logo_animation', '1') === '1'): ?>
.animated-logo {
    animation: nuqtaha-pulse 2s infinite;
}

@keyframes nuqtaha-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.06); }
}
<?php endif; ?>

/* =========================
   تحكم في عدد العناصر حسب الإعدادات
========================= */
:root {
    --restaurants-per-page: <?= (int)nuqtaha_setting('restaurants_per_page', 12) ?>;
    --reviews-per-page: <?= (int)nuqtaha_setting('reviews_per_page', 10) ?>;
}

/* =========================
   أنميشن مخصص للشعار
========================= */
.logo-img {
    transition: all 0.3s ease;
}

.logo-img:hover {
    transform: scale(1.05);
    filter: drop-shadow(0 4px 8px rgba(255, 107, 53, 0.3));
}

/* =========================
   تحسينات للأزرار الإدارية
========================= */
.btn-admin-primary {
    background: linear-gradient(135deg, <?= $primary ?>, <?= $secondary ?>);
    border: none;
    color: white;
}

.btn-admin-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
}

/* =========================
   تأثيرات للكروت الإدارية
========================= */
.admin-card {
    border-left: 4px solid <?= $primary ?>;
}

.admin-card:hover {
    border-left-color: <?= $secondary ?>;
}

/* =========================
   شريط التقييم الديناميكي
========================= */
.rating-bar {
    width: 100%;
    height: 8px;
    background-color: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
}

.rating-bar .fill {
    height: 100%;
    background: linear-gradient(90deg, <?= $primary ?>, <?= $secondary ?>);
    transition: width 0.5s ease;
    border-radius: 4px;
}

/* =========================
   تحسينات للجدول الإداري
========================= */
.admin-table th {
    background: linear-gradient(135deg, <?= $primary ?>20, <?= $secondary ?>20);
    position: sticky;
    top: 0;
    z-index: 10;
}

/* =========================
   تأثير التمرير للصفحة الرئيسية
========================= */
.scroll-top {
    position: fixed;
    bottom: 30px;
    left: 30px;
    width: 50px;
    height: 50px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
}

.scroll-top.show {
    opacity: 1;
    visibility: visible;
}

/* =========================
   تحسينات للشاشات الصغيرة
========================= */
@media (max-width: 768px) {
    :root {
        --sidebar-width: 280px;
    }
    
    header {
    <?php if ($header_bg_type === 'gradient'): ?>
        background: linear-gradient(90deg, <?= $primary ?>, <?= $secondary ?>);
    <?php endif; ?>
    }
}