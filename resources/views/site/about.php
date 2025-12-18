<?php
// resources/views/site/about.php - صفحة من نحن المتكاملة
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-orange-500 via-orange-400 to-yellow-500 min-h-[600px] overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute top-20 right-20 w-96 h-96 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 left-20 w-72 h-72 bg-yellow-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-6 h-full flex items-center">
        <div class="grid lg:grid-cols-2 gap-16 items-center text-white max-w-7xl mx-auto">
            <!-- Left Content -->
            <div class="lg:order-2">
                <div class="inline-flex items-center px-8 py-4 bg-white/30 backdrop-blur-sm rounded-3xl mb-12 border border-white/50">
                    <i class="fas fa-heart text-2xl text-red-400 mr-4 animate-pulse"></i>
                    <span class="text-2xl font-bold">قصتنا منذ 2024</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    نحن <span class="bg-gradient-to-r from-yellow-300 via-orange-200 to-transparent bg-clip-text">نقطها</span>
                    <br class="hidden lg:block">
                    <span class="block text-4xl md:text-6xl">نقاط التميز</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 opacity-90 leading-relaxed max-w-lg">
                    أول منصة تقييم مطاعم تعتمد نظام المكافآت. كل تقييم يحسب ويكافأ!
                </p>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-8 mb-16">
                    <div class="text-center">
                        <div class="text-5xl font-black text-yellow-300 mb-2 animate-count-up" data-target="5000">0</div>
                        <div class="text-xl font-bold opacity-90">مطعم مسجل</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-black text-yellow-300 mb-2 animate-count-up" data-target="25000">0</div>
                        <div class="text-xl font-bold opacity-90">تقييم حقيقي</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-black text-yellow-300 mb-2 animate-count-up" data-target="10000">0</div>
                        <div class="text-xl font-bold opacity-90">نقطة مُكافأة</div>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-4">
                    <a href="/register" class="group px-12 py-6 bg-white text-orange-600 font-black text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all flex items-center space-x-4 space-x-reverse">
                        <i class="fas fa-user-plus text-2xl group-hover:scale-110"></i>
                        <span>انضم الآن مجاناً</span>
                    </a>
                    <a href="/top100" class="px-12 py-6 border-3 border-white text-white font-black text-xl rounded-3xl hover:bg-white hover:text-orange-600 transition-all shadow-xl hover:shadow-2xl">
                        أفضل 100 مطعم
                    </a>
                </div>
            </div>
            
            <!-- Team Image -->
            <div class="relative lg:order-1">
                <img src="<?= assets_url('images/team-hero.png') ?>" alt="فريق نقطها" 
                     class="w-full max-w-md mx-auto rounded-4xl shadow-2xl drop-shadow-2xl">
                <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-gradient-to-r from-orange-400 to-yellow-400 rounded-full blur-3xl animate-pulse"></div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-32 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center mb-32">
            <h2 class="text-5xl md:text-6xl font-black mb-8 bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent">
                رُسُلتُنَا
            </h2>
            <p class="text-2xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                نؤمن بأن كل تقييم يستحق مكافأة، وكل مطعم يستحق فرصة عادلة للتألق
            </p>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Mission 1 -->
            <div class="group relative p-12 rounded-4xl bg-gradient-to-br from-blue-50 to-indigo-50 hover:shadow-2xl hover:-translate-y-4 transition-all duration-700 text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="text-3xl font-black mb-6 text-gray-900 group-hover:text-blue-600 transition-colors">تقييمات صادقة</h3>
                <p class="text-xl text-gray-600 leading-relaxed">كل تقييم يتم التحقق منه لضمان الصدق والموضوعية</p>
            </div>
            
            <!-- Mission 2 -->
            <div class="group relative p-12 rounded-4xl bg-gradient-to-br from-emerald-50 to-green-50 hover:shadow-2xl hover:-translate-y-4 transition-all duration-700 text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-emerald-500 to-green-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-coins"></i>
                </div>
                <h3 class="text-3xl font-black mb-6 text-gray-900 group-hover:text-emerald-600 transition-colors">نظام مكافآت</h3>
                <p class="text-xl text-gray-600 leading-relaxed">10 نقاط لكل تقييم + مكافآت خاصة لأفضل 100 مطعم</p>
            </div>
            
            <!-- Mission 3 -->
            <div class="group relative p-12 rounded-4xl bg-gradient-to-br from-purple-50 to-pink-50 hover:shadow-2xl hover:-translate-y-4 transition-all duration-700 text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-pink-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3 class="text-3xl font-black mb-6 text-gray-900 group-hover:text-purple-600 transition-colors">أفضل 100</h3>
                <p class="text-xl text-gray-600 leading-relaxed">تصنيف أسبوعي شفاف يعتمد على تقييمات العملاء فقط</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-32 bg-gradient-to-br from-gray-900 to-black text-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-32">
            <h2 class="text-5xl md:text-6xl font-black mb-8 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 bg-clip-text text-transparent">
                لماذا تختار <span class="text-white drop-shadow-2xl">نقطها؟</span>
            </h2>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-20 items-center max-w-7xl mx-auto mb-24">
            <!-- Features List -->
            <div class="space-y-12">
                <div class="flex items-start space-x-6 space-x-reverse group">
                    <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-yellow-500 rounded-3xl flex items-center justify-center flex-shrink-0 mt-1 shadow-2xl group-hover:scale-110 transition-all">
                        <i class="fas fa-check-double text-2xl text-black font-bold"></i>
                    </div>
                    <div>
                        <h4 class="text-3xl font-black mb-4 text-white">مكافآت حقيقية</h4>
                        <p class="text-xl opacity-90 leading-relaxed max-w-lg">كل تقييم = 10 نقاط، صور = 5 نقاط، أول تقييم = 25 نقطة</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-6 space-x-reverse group">
                    <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-green-600 rounded-3xl flex items-center justify-center flex-shrink-0 mt-1 shadow-2xl group-hover:scale-110 transition-all">
                        <i class="fas fa-shield-alt text-2xl text-white font-bold"></i>
                    </div>
                    <div>
                        <h4 class="text-3xl font-black mb-4 text-white">تقييمات مضمونة</h4>
                        <p class="text-xl opacity-90 leading-relaxed max-w-lg">التحقق التلقائي من الموقع + صور حقيقية + حسابات نشطة</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-6 space-x-reverse group">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-3xl flex items-center justify-center flex-shrink-0 mt-1 shadow-2xl group-hover:scale-110 transition-all">
                        <i class="fas fa-chart-line text-2xl text-white font-bold"></i>
                    </div>
                    <div>
                        <h4 class="text-3xl font-black mb-4 text-white">ترتيب شفاف</h4>
                        <p class="text-xl opacity-90 leading-relaxed max-w-lg">خوارزمية ذكية تعتمد على التقييم + عدد التقييمات + النشاط</p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Image -->
            <div class="relative">
                <img src="<?= assets_url('images/features-illustration.png') ?>" alt="المميزات" 
                     class="w-full max-w-2xl mx-auto rounded-4xl shadow-2xl drop-shadow-2xl">
                <div class="absolute top-10 left-10 w-32 h-32 bg-gradient-to-r from-orange-400 to-yellow-400 rounded-full blur-xl animate-pulse"></div>
                <div class="absolute bottom-20 right-20 w-24 h-24 bg-gradient-to-r from-emerald-400 to-green-400 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-5xl md:text-6xl font-black mb-8 bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent">
                فريقنا
            </h2>
            <p class="text-2xl text-gray-600">مجموعة شغوفة بالطعام والتكنولوجيا</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php 
            $team = [
                ['name' => 'أحمد العتيبي', 'role' => 'المؤسس & المدير التنفيذي', 'image' => 'team1.jpg'],
                ['name' => 'نورة السعدي', 'role' => 'مديرة التسويق', 'image' => 'team2.jpg'],
                ['name' => 'محمد الشمري', 'role' => 'مطور الخلفية', 'image' => 'team3.jpg'],
                ['name' => 'فاطمة الزهراني', 'role' => 'مديرة تجربة المستخدم', 'image' => 'team4.jpg']
            ];
            foreach ($team as $member): 
            ?>
            <div class="group relative bg-white rounded-4xl shadow-xl hover:shadow-2xl overflow-hidden hover:-translate-y-4 transition-all duration-700 text-center">
                <div class="relative overflow-hidden h-80">
                    <img src="<?= assets_url('images/team/' . $member['image']) ?>" 
                         alt="<?= $member['name'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="p-8">
                    <h4 class="font-black text-2xl mb-3 text-gray-900 group-hover:text-orange-600 transition-colors"><?= $member['name'] ?></h4>
                    <p class="text-xl text-gray-600 font-semibold"><?= $member['role'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-32 bg-gradient-to-br from-orange-500 to-yellow-500 text-white text-center relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-yellow-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <i class="fas fa-rocket text-8xl mb-12 animate-bounce"></i>
            <h2 class="text-5xl md:text-6xl font-black mb-8 drop-shadow-2xl">جاهز للانطلاق؟</h2>
            <p class="text-2xl mb-16 opacity-95 max-w-3xl mx-auto leading-relaxed">
                انضم إلى مجتمع نقطها واكتب أول تقييم لك اليوم واحصل على 25 نقطة مجاناً!
            </p>
            <div class="flex flex-col lg:flex-row gap-8 justify-center items-center">
                <a href="/register" class="group px-16 py-8 bg-white text-orange-600 font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-3 transition-all flex items-center space-x-6 space-x-reverse max-w-md mx-auto lg:mx-0">
                    <i class="fas fa-user-plus text-3xl group-hover:scale-110"></i>
                    <span>إنشاء حساب مجاني</span>
                </a>
                <a href="/top100" class="px-16 py-8 border-4 border-white text-white font-black text-2xl rounded-4xl hover:bg-white hover:text-orange-600 transition-all shadow-2xl hover:shadow-3xl max-w-md mx-auto lg:mx-0">
                    شاهد أفضل 100
                </a>
            </div>
        </div>
    </div>
</section>