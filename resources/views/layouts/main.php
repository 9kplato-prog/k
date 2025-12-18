<?php
// resources/views/layouts/main.php - القالب الرئيسي الكامل والمتجاوب
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="نقطها - أفضل منصة تقييم المطاعم في منطقتك">
    <meta name="keywords" content="مطاعم, تقييمات, أفضل مطاعم, نقطها">
    <meta name="author" content="Nuqtaha">
    
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>نقطها</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= assets_url('images/logos/nuqtaha-icon.png') ?>">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= assets_url('css/main.css') ?>">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="<?= assets_url('manifest.json') ?>">
    
    <?php if (isset($extra_head)): ?>
        <?= $extra_head ?>
    <?php endif; ?>
</head>
<body class="font-cairo">
    <!-- Loading Spinner -->
    <div id="loader" class="fixed inset-0 bg-gradient-to-br from-orange-400 to-orange-600 z-50 flex items-center justify-center">
        <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-white"></div>
    </div>
    
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-40">
        <nav class="container mx-auto px-4 py-3">
            <!-- Logo & Search -->
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center space-x-2 space-x-reverse">
                    <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-12">
                    <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-orange-600 bg-clip-text text-transparent">
                        نقطها
                    </span>
                </a>
                
                <!-- Search Bar -->
                <div class="flex-1 max-w-md mx-8 hidden md:flex">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="ابحث عن مطعم..." 
                               class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                        <i class="fas fa-search absolute right-4 top-3.5 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Auth & Notifications -->
                <div class="flex items-center space-x-2 space-x-reverse">
                    <?php if (auth()->check()): ?>
                        <!-- Notifications -->
                        <div class="relative">
                            <button id="notifications-btn" class="relative p-2 text-gray-600 hover:text-orange-500 hover:bg-orange-50 rounded-xl transition-all">
                                <i class="fas fa-bell text-xl"></i>
                                <span id="unread-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center text-xs font-bold hidden">
                                    0
                                </span>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden z-50">
                                <div class="p-4 border-b border-gray-100">
                                    <h3 class="font-bold text-gray-800">الإشعارات</h3>
                                </div>
                                <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                    <!-- Dynamic content -->
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="relative">
                            <button id="user-menu-btn" class="flex items-center space-x-2 space-x-reverse p-2 text-gray-600 hover:text-orange-500 hover:bg-orange-50 rounded-xl transition-all">
                                <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" alt="Profile" class="w-9 h-9 rounded-full object-cover">
                                <span class="hidden md:block font-medium"><?= auth()->user()['first_name'] ?></span>
                            </button>
                            
                            <!-- User Dropdown -->
                            <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden">
                                <div class="p-4 border-b border-gray-100">
                                    <div class="flex items-center space-x-3 space-x-reverse">
                                        <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" class="w-12 h-12 rounded-full">
                                        <div>
                                            <div class="font-bold"><?= auth()->user()['first_name'] ?> <?= auth()->user()['last_name'] ?></div>
                                            <div class="text-sm text-gray-500"><?= auth()->user()['email'] ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="py-2">
                                    <?php if (auth()->user()['user_type'] === 'member'): ?>
                                        <a href="/dashboard" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 flex items-center space-x-3 space-x-reverse">
                                            <i class="fas fa-tachometer-alt"></i>
                                            <span>لوحة التحكم</span>
                                        </a>
                                    <?php elseif (auth()->user()['user_type'] === 'restaurant_owner'): ?>
                                        <a href="/owner/dashboard" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 flex items-center space-x-3 space-x-reverse">
                                            <i class="fas fa-store"></i>
                                            <span>لوحة المالك</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="/profile" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 flex items-center space-x-3 space-x-reverse">
                                        <i class="fas fa-user"></i>
                                        <span>الملف الشخصي</span>
                                    </a>
                                    
                                    <?php if (auth()->user()['user_type'] === 'admin' || auth()->user()['user_type'] === 'super_admin'): ?>
                                        <a href="/admin/dashboard" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 flex items-center space-x-3 space-x-reverse">
                                            <i class="fas fa-cogs"></i>
                                            <span>لوحة الأدمن</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="/points" class="block px-4 py-3 text-gray-700 hover:bg-orange-50 flex items-center space-x-3 space-x-reverse">
                                        <i class="fas fa-coins"></i>
                                        <span>نقاطي (<?= auth()->user()['points'] ?>)</span>
                                    </a>
                                    
                                    <div class="border-t border-gray-100 mt-2">
                                        <a href="/logout" class="block px-4 py-3 text-red-600 hover:bg-red-50 flex items-center space-x-3 space-x-reverse">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <span>تسجيل الخروج</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/login" class="px-6 py-2 bg-orange-500 text-white rounded-xl hover:bg-orange-600 transition-all font-medium">
                            تسجيل الدخول
                        </a>
                        <a href="/register" class="px-6 py-2 bg-transparent border-2 border-orange-500 text-orange-500 rounded-xl hover:bg-orange-500 hover:text-white transition-all font-medium">
                            إنشاء حساب
                        </a>
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden p-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden mt-4 pb-4 border-t">
                <!-- Mobile search and menu items -->
            </div>
        </nav>
    </header>
    
    <!-- Flash Messages -->
    <?php if (session()->has('success')): ?>
        <div class="bg-green-500 text-white px-6 py-4 mx-4 mt-4 rounded-xl shadow-lg border-r-4 border-green-600 max-w-4xl mx-auto animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <span><?= session()->get('success') ?></span>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (session()->has('error')): ?>
        <div class="bg-red-500 text-white px-6 py-4 mx-4 mt-4 rounded-xl shadow-lg border-r-4 border-red-600 max-w-4xl mx-auto animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
                <span><?= session()->get('error') ?></span>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
        <?= $content ?>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white mt-20">
        <div class="container mx-auto px-4 py-16">
            <div class="grid md:grid-cols-4 gap-12">
                <!-- Logo & Description -->
                <div>
                    <a href="/" class="flex items-center space-x-2 space-x-reverse mb-6">
                        <img src="<?= assets_url('images/logos/nuqtaha-white.png') ?>" alt="نقطها" class="h-10">
                    </a>
                    <p class="text-gray-300 leading-relaxed">
                        أفضل منصة تقييم المطاعم في منطقتك. اكتشف أفضل المطاعم واحصل على مكافآت من خلال تقييماتك.
                    </p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-xl flex items-center justify-center hover:bg-orange-500 transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-xl flex items-center justify-center hover:bg-orange-500 transition-all">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-xl flex items-center justify-center hover:bg-orange-500 transition-all">
                            <i class="fab fa-facebook"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-lg mb-6">الروابط المهمة</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-gray-300 hover:text-white transition-colors">الرئيسية</a></li>
                        <li><a href="/top100" class="text-gray-300 hover:text-white transition-colors">أفضل 100</a></li>
                        <li><a href="/about" class="text-gray-300 hover:text-white transition-colors">عن نقطها</a></li>
                        <li><a href="/contact" class="text-gray-300 hover:text-white transition-colors">تواصل معنا</a></li>
                    </ul>
                </div>
                
                <!-- User Links -->
                <div>
                    <h4 class="font-bold text-lg mb-6">للمستخدمين</h4>
                    <ul class="space-y-3">
                        <li><a href="/dashboard" class="text-gray-300 hover:text-white transition-colors">لوحة التحكم</a></li>
                        <li><a href="/points" class="text-gray-300 hover:text-white transition-colors">نظام النقاط</a></li>
                        <li><a href="/profile" class="text-gray-300 hover:text-white transition-colors">الملف الشخصي</a></li>
                        <li><a href="/rewards" class="text-gray-300 hover:text-white transition-colors">المكافآت</a></li>
                    </ul>
                </div>
                
                <!-- Owner Links -->
                <div>
                    <h4 class="font-bold text-lg mb-6">لأصحاب المطاعم</h4>
                    <ul class="space-y-3">
                        <li><a href="/owner/register" class="text-gray-300 hover:text-white transition-colors">تسجيل مطعم</a></li>
                        <li><a href="/owner/dashboard" class="text-gray-300 hover:text-white transition-colors">لوحة التحكم</a></li>
                        <li><a href="/owner/pricing" class="text-gray-300 hover:text-white transition-colors">الأسعار</a></li>
                        <li><a href="/owner/support" class="text-gray-300 hover:text-white transition-colors">الدعم</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; <?= date('Y') ?> نقطها. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="<?= assets_url('js/main.js') ?>"></script>
    
    <!-- PWA Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js');
        }
    </script>
    
    <?php if (isset($extra_footer)): ?>
        <?= $extra_footer ?>
    <?php endif; ?>
</body>
</html>