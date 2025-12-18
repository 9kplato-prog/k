<?php
// resources/views/partials/footer.php - Footer مشترك متكامل لجميع الصفحات
?>
<!-- Footer Section -->
<footer class="bg-gradient-to-r from-gray-900 via-gray-800 to-black text-white mt-24 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-72 h-72 bg-gradient-to-r from-orange-400 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-t from-orange-500 to-transparent rounded-full blur-3xl"></div>
    </div>
    
    <!-- Main Footer Content -->
    <div class="relative container mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-16">
            <!-- Logo & About -->
            <div class="lg:col-span-1">
                <a href="/" class="flex items-center space-x-3 space-x-reverse mb-8 group">
                    <img src="<?= assets_url('images/logos/nuqtaha-white.png') ?>" alt="نقطها" class="h-12 group-hover:scale-105 transition-transform">
                    <span class="text-2xl font-bold bg-gradient-to-r from-orange-400 to-orange-500 bg-clip-text text-transparent">
                        نقطها
                    </span>
                </a>
                <p class="text-gray-300 leading-relaxed mb-6 max-w-md">
                    أفضل منصة تقييم المطاعم في منطقتك. اكتشف أفضل المطاعم واحصل على مكافآت من خلال تقييماتك الصادقة.
                </p>
                <!-- Social Media -->
                <div class="flex space-x-4 space-x-reverse">
                    <a href="#" class="w-12 h-12 bg-gray-700/50 hover:bg-orange-500 rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-gray-700/50 hover:bg-orange-500 rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-gray-700/50 hover:bg-orange-500 rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-gray-700/50 hover:bg-orange-500 rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-bold mb-8 flex items-center">
                    <i class="fas fa-link mr-3 text-orange-400"></i>
                    الروابط المهمة
                </h4>
                <ul class="space-y-4">
                    <li><a href="/" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>الرئيسية</span>
                    </a></li>
                    <li><a href="/top100" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>أفضل 100 مطعم</span>
                    </a></li>
                    <li><a href="/restaurants" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>جميع المطاعم</span>
                    </a></li>
                    <li><a href="/leaderboard" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>المتصدرون</span>
                    </a></li>
                </ul>
            </div>
            
            <!-- User Services -->
            <div>
                <h4 class="text-lg font-bold mb-8 flex items-center">
                    <i class="fas fa-user text-orange-400 mr-3"></i>
                    للمستخدمين
                </h4>
                <ul class="space-y-4">
                    <li><a href="/dashboard" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>لوحة التحكم</span>
                    </a></li>
                    <li><a href="/points" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>نظام النقاط</span>
                    </a></li>
                    <li><a href="/profile" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>الملف الشخصي</span>
                    </a></li>
                    <li><a href="/rewards" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>المكافآت</span>
                    </a></li>
                </ul>
            </div>
            
            <!-- Restaurant Owners -->
            <div>
                <h4 class="text-lg font-bold mb-8 flex items-center">
                    <i class="fas fa-store text-orange-400 mr-3"></i>
                    لأصحاب المطاعم
                </h4>
                <ul class="space-y-4">
                    <li><a href="/owner/register" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>تسجيل مطعم</span>
                    </a></li>
                    <li><a href="/owner/dashboard" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>لوحة التحكم</span>
                    </a></li>
                    <li><a href="/owner/pricing" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>الأسعار والخدمات</span>
                    </a></li>
                    <li><a href="/owner/support" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-chevron-left text-orange-400"></i>
                        <span>الدعم الفني</span>
                    </a></li>
                </ul>
            </div>
        </div>
        
        <!-- Newsletter Signup -->
        <div class="border-t border-gray-800 mt-16 pt-12">
            <div class="max-w-2xl mx-auto text-center">
                <h3 class="text-2xl font-bold mb-4 bg-gradient-to-r from-orange-400 to-orange-500 bg-clip-text text-transparent">
                    اشترك في النشرة الإخبارية
                </h3>
                <p class="text-gray-300 mb-8 max-w-md mx-auto">
                    احصل على آخر أخبار المطاعم وأفضل العروض حصرياً
                </p>
                <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="أدخل بريدك الإلكتروني" 
                           class="flex-1 px-6 py-4 bg-white/10 border border-white/20 rounded-2xl text-white placeholder-gray-300 focus:ring-2 focus:ring-orange-400 focus:border-transparent transition-all">
                    <button class="px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-200">
                        اشترك الآن
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright & Legal -->
    <div class="border-t border-gray-800">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-center md:text-right text-sm text-gray-400">
                <div>
                    &copy; <?= date('Y') ?> نقطها. جميع الحقوق محفوظة. | 
                    <a href="/privacy" class="hover:text-orange-400 transition-colors">سياسة الخصوصية</a> | 
                    <a href="/terms" class="hover:text-orange-400 transition-colors">شروط الاستخدام</a>
                </div>
                <div class="flex items-center space-x-6 space-x-reverse mt-4 md:mt-0">
                    <span>صُنع بحب في السعودية 🇸🇦</span>
                    <div class="flex space-x-2 space-x-reverse">
                        <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></div>
                        <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                        <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button id="back-to-top" class="fixed bottom-8 right-8 w-14 h-14 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-2xl shadow-xl hover:shadow-2xl hover:scale-110 transition-all duration-300 z-40 hidden">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Scroll Indicator -->
<div class="fixed top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-orange-600 z-50 hidden scroll-indicator">
    <div id="scroll-progress" class="h-full bg-gradient-to-r from-orange-500 to-yellow-500 shadow-lg transition-all duration-300" style="width: 0%"></div>
</div>