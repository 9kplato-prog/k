<?php
// resources/views/partials/sidebar-admin.php - Sidebar لوحة تحكم الأدمن المتقدم
?>
<!-- Admin Sidebar -->
<aside class="bg-gradient-to-b from-gray-50 to-white shadow-2xl w-64 flex-shrink-0 z-40 transform transition-all duration-300 fixed h-full lg:relative lg:translate-x-0 border-r border-gray-100">
    <!-- Logo & Profile -->
    <div class="p-6 border-b border-gray-100 bg-white/80 backdrop-blur-sm">
        <a href="/admin/dashboard" class="flex items-center space-x-3 space-x-reverse mb-4 group">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-105 transition-all">
                <i class="fas fa-shield-alt text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">نقطها أدمن</h2>
                <div class="text-xs text-blue-600 font-medium bg-blue-100 px-2 py-1 rounded-full">إدارة متقدمة</div>
            </div>
        </a>
        
        <!-- Admin Profile -->
        <div class="flex items-center space-x-3 space-x-reverse p-3 bg-blue-50 rounded-xl">
            <img src="<?= user_avatar(auth()->user()['avatar'] ?? '') ?>" alt="Admin" class="w-10 h-10 rounded-full ring-2 ring-blue-200">
            <div class="text-right min-w-0 flex-1">
                <div class="font-semibold text-gray-900 text-sm truncate"><?= auth()->user()['first_name'] ?></div>
                <div class="text-xs text-gray-500 capitalize"><?= auth()->user()['user_type'] ?></div>
            </div>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="mt-8 px-4 pb-4 space-y-1 overflow-y-auto h-[calc(100vh-200px)]">
        <!-- Dashboard -->
        <a href="/admin/dashboard" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 transition-all duration-200 <?= current_url() == '/admin/dashboard' ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg border-r-4 border-white' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600 hover:shadow-md' ?>">
            <i class="fas fa-tachometer-alt text-lg <?= current_url() == '/admin/dashboard' ? 'text-white' : '' ?>"></i>
            <span class="font-medium">لوحة التحكم</span>
            <span class="ml-auto bg-white/20 text-white text-xs px-2 py-1 rounded-full font-bold hidden md:block">الرئيسية</span>
        </a>
        
        <!-- Restaurants -->
        <div class="space-y-1">
            <a href="/admin/restaurants" class="sidebar-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition-all <?= starts_with(current_url(), '/admin/restaurants') ? 'bg-green-50 text-green-600 border-r-3 border-green-500 font-semibold' : '' ?>">
                <i class="fas fa-store text-base"></i>
                <span>المطاعم</span>
            </a>
            <div id="restaurants-count" class="text-xs text-gray-500 text-right mr-8 ml-2 bg-green-100/50 text-green-700 px-2 py-1 rounded-full font-medium hidden animate-pulse">
                <?= Restaurant::countActive() ?> نشط
            </div>
        </div>
        
        <!-- Reviews -->
        <div class="space-y-1">
            <a href="/admin/reviews" class="sidebar-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-orange-50 hover:text-orange-600 transition-all <?= starts_with(current_url(), '/admin/reviews') ? 'bg-orange-50 text-orange-600 border-r-3 border-orange-500 font-semibold' : '' ?>">
                <i class="fas fa-star text-base"></i>
                <span>التقييمات</span>
            </a>
            <div id="pending-reviews-count" class="text-xs text-gray-500 text-right mr-8 ml-2 bg-orange-100/50 text-orange-700 px-2 py-1 rounded-full font-medium">
                <?= Review::pendingCount() ?> قيد الانتظار
            </div>
        </div>
        
        <!-- Users -->
        <div class="space-y-1">
            <a href="/admin/users" class="sidebar-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-purple-50 hover:text-purple-600 transition-all <?= starts_with(current_url(), '/admin/users') ? 'bg-purple-50 text-purple-600 border-r-3 border-purple-500 font-semibold' : '' ?>">
                <i class="fas fa-users text-base"></i>
                <span>المستخدمون</span>
            </a>
            <div id="users-count" class="text-xs text-gray-500 text-right mr-8 ml-2 bg-purple-100/50 text-purple-700 px-2 py-1 rounded-full font-medium">
                <?= User::countActive() ?> عضو
            </div>
        </div>
        
        <!-- Top 100 -->
        <a href="/admin/top100" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 transition-all duration-200 <?= starts_with(current_url(), '/admin/top100') ? 'bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-lg border-r-4 border-white' : 'text-gray-700 hover:bg-yellow-50 hover:text-yellow-600 hover:shadow-md' ?>">
            <i class="fas fa-trophy text-lg <?= starts_with(current_url(), '/admin/top100') ? 'text-white' : '' ?>"></i>
            <span class="font-medium">أفضل 100</span>
            <div class="ml-auto w-2 h-2 bg-yellow-400 rounded-full animate-ping"></div>
        </a>
        
        <!-- Analytics -->
        <a href="/admin/analytics" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 transition-all duration-200 <?= starts_with(current_url(), '/admin/analytics') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg border-r-4 border-white' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 hover:shadow-md' ?>">
            <i class="fas fa-chart-line text-lg <?= starts_with(current_url(), '/admin/analytics') ? 'text-white' : '' ?>"></i>
            <span class="font-medium">الإحصائيات</span>
        </a>
        
        <!-- Notifications -->
        <a href="/admin/notifications" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 transition-all duration-200 <?= starts_with(current_url(), '/admin/notifications') ? 'bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-lg border-r-4 border-white' : 'text-gray-700 hover:bg-teal-50 hover:text-teal-600 hover:shadow-md' ?>">
            <i class="fas fa-bell text-lg <?= starts_with(current_url(), '/admin/notifications') ? 'text-white' : '' ?>"></i>
            <span class="font-medium">الإشعارات</span>
            <span class="ml-auto bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full font-bold">12</span>
        </a>
        
        <!-- Divider -->
        <div class="border-t border-gray-200 my-6"></div>
        
        <!-- Settings -->
        <div class="space-y-1">
            <a href="/admin/settings" class="sidebar-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all">
                <i class="fas fa-cog text-base"></i>
                <span>الإعدادات</span>
            </a>
            <a href="/admin/backup" class="sidebar-item flex items-center space-x-3 space-x-reverse p-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all">
                <i class="fas fa-download text-base"></i>
                <span>نسخ احتياطي</span>
            </a>
        </div>
        
        <!-- Super Admin Section -->
        <?php if (auth()->user()['user_type'] === 'super_admin'): ?>
            <div class="border-t border-orange-200 mt-6 pt-4">
                <div class="px-3 py-2 mb-4">
                    <h5 class="text-xs font-bold text-orange-600 uppercase tracking-wider">صلاحيات سوبر أدمن</h5>
                </div>
                <a href="/admin/super/users" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 bg-gradient-to-r from-orange-500/10 to-red-500/10 text-orange-800 border-r-4 border-orange-400 hover:shadow-lg transition-all">
                    <i class="fas fa-user-shield text-lg"></i>
                    <span class="font-semibold">إدارة الأدمن</span>
                </a>
                <a href="/admin/super/logs" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl mb-2 bg-gradient-to-r from-orange-500/10 to-red-500/10 text-orange-800 border-r-4 border-orange-400 hover:shadow-lg transition-all">
                    <i class="fas fa-file-alt text-lg"></i>
                    <span class="font-semibold">سجلات النظام</span>
                </a>
                <a href="/admin/super/cache" class="sidebar-item flex items-center space-x-3 space-x-reverse p-4 rounded-xl bg-gradient-to-r from-orange-500/10 to-red-500/10 text-orange-800 border-r-4 border-orange-400 hover:shadow-lg transition-all">
                    <i class="fas fa-broom text-lg"></i>
                    <span class="font-semibold">تنظيف الكاش</span>
                </a>
            </div>
        <?php endif; ?>
    </nav>
    
    <!-- Quick Actions -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-100 bg-white/50 backdrop-blur-sm">
        <div class="grid grid-cols-2 gap-2">
            <a href="/admin/restaurants/add" class="p-3 bg-green-50 border-2 border-dashed border-green-200 rounded-xl text-center hover:bg-green-100 transition-all group">
                <i class="fas fa-plus text-green-600 text-lg mb-1 block group-hover:scale-110"></i>
                <span class="text-xs font-medium text-green-800">مطعم جديد</span>
            </a>
            <a href="/admin/reviews/pending" class="p-3 bg-orange-50 border-2 border-dashed border-orange-200 rounded-xl text-center hover:bg-orange-100 transition-all group">
                <i class="fas fa-check text-orange-600 text-lg mb-1 block group-hover:scale-110"></i>
                <span class="text-xs font-medium text-orange-800">التقييمات</span>
            </a>
        </div>
    </div>
</aside>