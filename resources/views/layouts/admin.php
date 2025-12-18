<?php
// resources/views/layouts/admin.php - قالب لوحة تحكم الأدمن المتقدم والمتجاوب
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="لوحة تحكم نقطها - إدارة المطاعم والتقييمات">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>لوحة التحكم - نقطها</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= assets_url('images/logos/nuqtaha-icon.png') ?>">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="<?= assets_url('css/admin.css') ?>">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="font-cairo bg-gray-100">
    <!-- Loading Spinner -->
    <div id="loader" class="fixed inset-0 bg-gradient-to-br from-blue-500 to-indigo-600 z-50 flex items-center justify-center">
        <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-white"></div>
    </div>
    
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="bg-white shadow-2xl w-64 flex-shrink-0 z-40 transform transition-all duration-300 fixed h-full lg:relative lg:translate-x-0">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-100">
                <a href="/admin/dashboard" class="flex items-center space-x-3 space-x-reverse">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tachometer-alt text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-800">نقطها أدمن</span>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="mt-8 px-4">
                <a href="/admin/dashboard" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= current_url() == '/admin/dashboard' ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                    <span>لوحة التحكم</span>
                </a>
                
                <a href="/admin/restaurants" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/restaurants') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-store text-lg"></i>
                    <span>المطاعم</span>
                    <span id="restaurants-count" class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">0</span>
                </a>
                
                <a href="/admin/reviews" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/reviews') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-star text-lg"></i>
                    <span>التقييمات</span>
                    <span id="pending-reviews-count" class="ml-2 bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full font-medium">0</span>
                </a>
                
                <a href="/admin/users" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/users') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-users text-lg"></i>
                    <span>المستخدمون</span>
                    <span id="users-count" class="ml-2 bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">0</span>
                </a>
                
                <a href="/admin/top100" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/top100') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-trophy text-lg"></i>
                    <span>أفضل 100</span>
                </a>
                
                <a href="/admin/notifications" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/notifications') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-bell text-lg"></i>
                    <span>الإشعارات</span>
                </a>
                
                <a href="/admin/settings" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 <?= starts_with(current_url(), '/admin/settings') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-500' : 'text-gray-600 hover:bg-gray-50' ?>">
                    <i class="fas fa-cog text-lg"></i>
                    <span>الإعدادات</span>
                </a>
                
                <!-- Divider -->
                <div class="border-t border-gray-100 my-6"></div>
                
                <!-- Super Admin Links -->
                <?php if (auth()->user()['user_type'] === 'super_admin'): ?>
                    <a href="/admin/super/users" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-user-shield text-lg text-purple-500"></i>
                        <span>إدارة الأدمن</span>
                    </a>
                    
                    <a href="/admin/super/logs" class="admin-nav-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl mb-2 text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-file-alt text-lg text-purple-500"></i>
                        <span>سجلات النظام</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
        
        <!-- Mobile Menu Overlay -->
        <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden hidden"></div>
        
        <!-- Main Content -->
        <div class="flex-1 ml-0 lg:ml-64 transition-all duration-300">
            <!-- Top Navbar -->
            <header class="bg-white shadow-lg border-b border-gray-100 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <!-- Mobile Menu Button -->
                        <button id="mobile-menu-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Breadcrumbs -->
                        <nav class="hidden md:block" aria-label="Breadcrumb">
                            <ol class="flex items-center space-x-2 space-x-reverse text-sm text-gray-500">
                                <li><a href="/admin/dashboard" class="hover:text-blue-600"><i class="fas fa-home mr-1"></i>الرئيسية</a></li>
                                <?php if (isset($breadcrumbs)): ?>
                                    <?php foreach ($breadcrumbs as $crumb): ?>
                                        <li><span class="mx-2">/</span></li>
                                        <li><span><?= $crumb ?></span></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ol>
                        </nav>
                    </div>
                    
                    <!-- Right Side -->
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <!-- Search -->
                        <div class="relative hidden lg:block">
                            <input type="text" id="admin-search" placeholder="بحث سريع..." 
                                   class="w-64 pl-12 pr-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i class="fas fa-search absolute right-4 top-2.5 text-gray-400"></i>
                        </div>
                        
                        <!-- Notifications -->
                        <div class="relative">
                            <button id="admin-notifications" class="p-2 text-gray-600 hover:text-blue-500 hover:bg-blue-50 rounded-xl transition-all relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                            </button>
                        </div>
                        
                        <!-- User Profile -->
                        <div class="flex items-center space-x-3 space-x-reverse cursor-pointer group">
                            <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" alt="Profile" class="w-10 h-10 rounded-full ring-2 ring-gray-200">
                            <div class="hidden md:block text-right">
                                <div class="font-semibold text-gray-800"><?= auth()->user()['first_name'] ?></div>
                                <div class="text-xs text-gray-500"><?= auth()->user()['user_type'] === 'super_admin' ? 'سوبر أدمن' : 'أدمن' ?></div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 group-hover:text-gray-600 transition-all"></i>
                        </div>
                        
                        <!-- Logout -->
                        <a href="/admin/logout" class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition-all">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6 overflow-y-auto h-[calc(100vh-80px)]">
                <!-- Flash Messages -->
                <?php if (session()->has('success')): ?>
                    <div class="bg-green-500 text-white p-4 rounded-xl shadow-lg mb-6 border-r-4 border-green-600 flex items-center">
                        <i class="fas fa-check-circle text-2xl mr-3 flex-shrink-0"></i>
                        <span><?= session()->get('success') ?></span>
                        <button onclick="this.parentElement.remove()" class="ml-auto">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->has('error')): ?>
                    <div class="bg-red-500 text-white p-4 rounded-xl shadow-lg mb-6 border-r-4 border-red-600 flex items-center">
                        <i class="fas fa-exclamation-triangle text-2xl mr-3 flex-shrink-0"></i>
                        <span><?= session()->get('error') ?></span>
                        <button onclick="this.parentElement.remove()" class="ml-auto">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                <?php endif; ?>
                
                <?= $content ?>
            </main>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="<?= assets_url('js/admin.js') ?>"></script>
    
    <?php if (isset($extra_footer)): ?>
        <?= $extra_footer ?>
    <?php endif; ?>
</body>
</html>