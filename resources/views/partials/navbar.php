<?php
// resources/views/partials/navbar.php - شريط التنقل الرئيسي للموقع العام
?>
<!-- Main Navigation Bar -->
<nav class="bg-white/80 backdrop-blur-md shadow-lg border-b border-gray-100 sticky top-16 z-30">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center justify-center space-x-1 space-x-reverse md:space-x-8">
            <!-- Home -->
            <a href="/" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= current_url() == '/' ? 'bg-orange-50 text-orange-600 font-semibold border-b-2 border-orange-500' : 'text-gray-700 hover:text-orange-500 hover:bg-orange-50' ?>">
                <i class="fas fa-home text-lg group-hover:-translate-x-0.5 transition-transform"></i>
                <span class="hidden sm:inline">الرئيسية</span>
            </a>
            
            <!-- Top 100 -->
            <a href="/top100" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/top100') ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg' : 'text-gray-700 hover:text-orange-500 hover:bg-orange-50' ?>">
                <i class="fas fa-trophy text-lg group-hover:scale-110 transition-transform"></i>
                <span class="hidden md:inline">أفضل 100</span>
            </a>
            
            <!-- Restaurants -->
            <a href="/restaurants" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/restaurants') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:text-green-500 hover:bg-green-50' ?>">
                <i class="fas fa-utensils text-lg group-hover:rotate-6 transition-transform"></i>
                <span class="hidden lg:inline">المطاعم</span>
            </a>
            
            <!-- Categories -->
            <div class="relative group">
                <a href="/categories" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl text-gray-700 hover:text-purple-500 hover:bg-purple-50 transition-all duration-200">
                    <i class="fas fa-list text-lg"></i>
                    <span class="hidden lg:inline">الفئات</span>
                </a>
                <!-- Categories Dropdown -->
                <div class="absolute top-full right-0 mt-1 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden group-hover:block z-50 py-2 overflow-hidden">
                    <a href="/categories/arabic" class="block px-6 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-drumstick-bite text-purple-500"></i>
                        <span>عربي</span>
                    </a>
                    <a href="/categories/fastfood" class="block px-6 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-hamburger text-purple-500"></i>
                        <span>وجبات سريعة</span>
                    </a>
                    <a href="/categories/italian" class="block px-6 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-pizza-slice text-purple-500"></i>
                        <span>إيطالي</span>
                    </a>
                    <a href="/categories/cafe" class="block px-6 py-3 text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-coffee text-purple-500"></i>
                        <span>مقهى</span>
                    </a>
                </div>
            </div>
            
            <!-- Points & Rewards -->
            <?php if (auth()->check()): ?>
                <a href="/points" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/points') ? 'bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-lg' : 'text-gray-700 hover:text-yellow-500 hover:bg-yellow-50' ?>">
                    <i class="fas fa-coins text-lg group-hover:rotate-180 transition-transform"></i>
                    <span class="hidden xl:inline">النقاط</span>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-bold"><?= number_format(auth()->user()['points']) ?></span>
                </a>
            <?php endif; ?>
            
            <!-- Leaderboard -->
            <a href="/leaderboard" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/leaderboard') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-indigo-500 hover:bg-indigo-50' ?>">
                <i class="fas fa-leaderboard text-lg group-hover:scale-110 transition-transform"></i>
                <span class="hidden xl:inline">الترتيب</span>
            </a>
            
            <!-- For Owners -->
            <div class="relative group hidden lg:block">
                <a href="/owner" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl text-gray-700 hover:text-emerald-500 hover:bg-emerald-50 transition-all duration-200">
                    <i class="fas fa-store text-lg"></i>
                    <span>لأصحاب المطاعم</span>
                </a>
                <!-- Owner Dropdown -->
                <div class="absolute top-full right-0 mt-1 w-64 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden group-hover:block z-50 py-2">
                    <a href="/owner/register" class="block px-6 py-4 text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 transition-all border-b border-gray-100">
                        <i class="fas fa-plus-circle text-emerald-500 mr-3"></i>
                        تسجيل مطعم جديد
                    </a>
                    <a href="/owner/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-tachometer-alt text-emerald-500"></i>
                        <span>لوحة التحكم</span>
                    </a>
                    <a href="/owner/pricing" class="block px-6 py-3 text-gray-700 hover:bg-emerald-50 hover:text-emerald-600 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-dollar-sign text-emerald-500"></i>
                        <span>الأسعار</span>
                    </a>
                </div>
            </div>
            
            <!-- About & Contact -->
            <a href="/about" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/about') ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-500 hover:bg-blue-50' ?>">
                <i class="fas fa-info-circle text-lg group-hover:rotate-12 transition-transform"></i>
                <span class="hidden sm:inline">عن نقطها</span>
            </a>
            
            <a href="/contact" class="nav-link flex items-center space-x-1 space-x-reverse px-4 py-2 rounded-xl transition-all duration-200 group <?= starts_with(current_url(), '/contact') ? 'bg-gradient-to-r from-teal-500 to-teal-600 text-white shadow-lg' : 'text-gray-700 hover:text-teal-500 hover:bg-teal-50' ?>">
                <i class="fas fa-envelope text-lg group-hover:scale-110 transition-transform"></i>
                <span class="hidden sm:inline">تواصل</span>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Bottom Nav (اختياري) -->
<div id="mobile-bottom-nav" class="fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-gray-100 shadow-2xl lg:hidden z-40">
    <div class="grid grid-cols-5 gap-2 px-4 py-2">
        <a href="/" class="flex flex-col items-center py-2 px-1 text-xs rounded-xl transition-all <?= current_url() == '/' ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-500' ?>">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>الرئيسية</span>
        </a>
        <a href="/top100" class="flex flex-col items-center py-2 px-1 text-xs rounded-xl transition-all <?= starts_with(current_url(), '/top100') ? 'text-orange-600 bg-orange-50 font-semibold' : 'text-gray-600 hover:text-orange-500' ?>">
            <i class="fas fa-trophy text-lg mb-1"></i>
            <span>أفضل 100</span>
        </a>
        <a href="/search" class="flex flex-col items-center py-2 px-1 text-xs rounded-xl transition-all bg-orange-500 text-white font-semibold shadow-lg">
            <i class="fas fa-search text-lg mb-1"></i>
            <span>بحث</span>
        </a>
        <?php if (auth()->check()): ?>
            <a href="/points" class="flex flex-col items-center py-2 px-1 text-xs rounded-xl transition-all <?= starts_with(current_url(), '/points') ? 'text-yellow-600 bg-yellow-50 font-semibold' : 'text-gray-600 hover:text-yellow-500' ?>">
                <i class="fas fa-coins text-lg mb-1"></i>
                <span><?= number_format(auth()->user()['points']) ?></span>
            </a>
        <?php endif; ?>
        <a href="<?= auth()->check() ? '/profile' : '/login' ?>" class="flex flex-col items-center py-2 px-1 text-xs rounded-xl transition-all text-gray-600 hover:text-orange-500">
            <i class="fas fa-user text-lg mb-1"></i>
            <span><?= auth()->check() ? 'الملف' : 'دخول' ?></span>
        </a>
    </div>
</div>