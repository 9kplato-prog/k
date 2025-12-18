<?php
// resources/views/partials/header.php - Header مشترك للصفحات العامة
?>
<!-- Header مع Search & Notifications -->
<header class="bg-white shadow-lg sticky top-0 z-40">
    <nav class="container mx-auto px-4 py-3">
        <!-- Desktop & Mobile Logo + Search -->
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-2 space-x-reverse">
                <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-12">
                <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-orange-600 bg-clip-text text-transparent">
                    نقطها
                </span>
            </a>
            
            <!-- Search Bar (Desktop) -->
            <div class="flex-1 max-w-md mx-8 hidden md:flex">
                <div class="relative w-full">
                    <input type="text" id="global-search" placeholder="ابحث عن مطعم، منطقة، أو نوع مأكولات..." 
                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-300">
                    <i class="fas fa-search absolute right-4 top-3.5 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Auth & Actions -->
            <div class="flex items-center space-x-2 space-x-reverse">
                <?php if (auth()->check()): ?>
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="header-notifications" class="relative p-3 text-gray-600 hover:text-orange-500 hover:bg-orange-50 rounded-xl transition-all duration-200 group">
                            <i class="fas fa-bell text-xl"></i>
                            <?php 
                            $unreadCount = NotificationService::getUnreadCount(auth()->id());
                            if ($unreadCount > 0): 
                            ?>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold min-w-[20px]">
                                    <?= $unreadCount > 99 ? '99+' : $unreadCount ?>
                                </span>
                            <?php endif; ?>
                        </button>
                        
                        <!-- Notifications Dropdown -->
                        <div id="notifications-panel" class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden py-2 z-50 max-h-96 overflow-y-auto">
                            <div class="px-6 py-4 border-b border-gray-100 sticky top-0 bg-white">
                                <h4 class="font-bold text-lg text-gray-800 flex items-center">
                                    <i class="fas fa-bell mr-2"></i>الإشعارات
                                </h4>
                                <span id="notifications-total" class="text-sm text-gray-500 ml-6">تحميل...</span>
                            </div>
                            <div id="notifications-content">
                                <!-- Dynamic notifications loaded via AJAX -->
                            </div>
                            <a href="/notifications" class="block px-6 py-3 text-center text-orange-600 hover:bg-orange-50 font-medium border-t border-gray-100 rounded-b-2xl">
                                عرض الكل
                            </a>
                        </div>
                    </div>
                    
                    <!-- Points Display -->
                    <div class="hidden md:flex items-center bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-4 py-2 rounded-xl shadow-lg">
                        <i class="fas fa-coins mr-2"></i>
                        <span class="font-bold"><?= number_format(auth()->user()['points']) ?></span>
                        <span class="text-sm ml-1">نقطة</span>
                    </div>
                    
                    <!-- User Avatar Dropdown -->
                    <div class="relative">
                        <button id="user-menu-toggle" class="flex items-center space-x-2 space-x-reverse p-2 hover:bg-gray-50 rounded-xl transition-all group">
                            <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" 
                                 alt="الملف الشخصي" class="w-10 h-10 rounded-full ring-2 ring-gray-200">
                            <div class="hidden lg:block text-right">
                                <div class="font-semibold text-gray-800 leading-tight"><?= auth()->user()['first_name'] ?></div>
                                <div class="text-xs text-gray-500"><?= ucfirst(auth()->user()['user_type']) ?></div>
                            </div>
                        </button>
                        
                        <!-- User Menu -->
                        <div id="user-menu" class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden py-1 z-50">
                            <!-- Profile Card -->
                            <div class="px-5 py-4 border-b border-gray-100">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" class="w-14 h-14 rounded-full">
                                    <div>
                                        <div class="font-bold text-gray-900"><?= auth()->user()['first_name'] ?> <?= auth()->user()['last_name'] ?></div>
                                        <div class="text-sm text-gray-500"><?= auth()->user()['email'] ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Menu Items -->
                            <div class="py-1">
                                <?php if (auth()->user()['user_type'] === 'member'): ?>
                                    <a href="/dashboard" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3">
                                        <i class="fas fa-tachometer-alt text-orange-500"></i>
                                        <span>لوحة التحكم</span>
                                    </a>
                                <?php elseif (auth()->user()['user_type'] === 'restaurant_owner'): ?>
                                    <a href="/owner/dashboard" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3">
                                        <i class="fas fa-store text-green-500"></i>
                                        <span>لوحة المالك</span>
                                    </a>
                                <?php endif; ?>
                                
                                <a href="/profile" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3">
                                    <i class="fas fa-user-edit"></i>
                                    <span>الملف الشخصي</span>
                                </a>
                                
                                <a href="/points" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3">
                                    <i class="fas fa-coins text-yellow-500"></i>
                                    <span>نظام النقاط</span>
                                </a>
                                
                                <?php if (auth()->user()['user_type'] === 'admin' || auth()->user()['user_type'] === 'super_admin'): ?>
                                    <a href="/admin/dashboard" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3">
                                        <i class="fas fa-cogs text-purple-500"></i>
                                        <span>لوحة الأدمن</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Logout -->
                            <div class="border-t border-gray-100 mt-1">
                                <a href="/logout" class="menu-item flex items-center space-x-3 space-x-reverse px-5 py-3 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>تسجيل الخروج</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Guest Actions -->
                    <a href="/login" class="px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        <i class="fas fa-sign-in-alt mr-1"></i>
                        تسجيل الدخول
                    </a>
                    <a href="/register" class="px-6 py-3 bg-white border-2 border-orange-500 text-orange-500 font-semibold rounded-xl hover:bg-orange-500 hover:text-white transition-all duration-200 ml-2">
                        إنشاء حساب
                    </a>
                <?php endif; ?>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 ml-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Search -->
        <div id="mobile-search" class="md:hidden mt-4 pb-4 border-t border-gray-100 hidden">
            <div class="relative">
                <input type="text" placeholder="ابحث عن مطعم..." class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                <i class="fas fa-search absolute right-4 top-3.5 text-gray-400"></i>
            </div>
        </div>
    </nav>
</header>