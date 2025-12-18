<?php
// resources/views/site/home.php - الصفحة الرئيسية المتكاملة لنقطها
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-orange-500 via-orange-400 to-yellow-500 pt-32 pb-24 overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-20 right-20 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-yellow-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="container mx-auto px-6 text-center relative z-10">
        <div class="max-w-4xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center px-6 py-2 bg-white/20 backdrop-blur-sm rounded-3xl text-white font-bold mb-8 border border-white/30">
                <i class="fas fa-crown text-yellow-300 mr-2"></i>
                <span>أفضل 100 مطعم هذا الأسبوع</span>
            </div>
            
            <!-- Main Title -->
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 leading-tight animate-hero-slide-up">
                اكتشف <span class="bg-gradient-to-r from-yellow-300 to-orange-200 bg-clip-text text-transparent">أفضل</span><br>
                <span class="block">المطاعم في منطقتك</span>
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-2xl mx-auto leading-relaxed animate-hero-slide-up-delay">
                قيّم المطاعم واحصل على نقاط مجانية 🤑<br>
                شارك رأيك واربح مكافآت حقيقية!
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-16 animate-hero-slide-up-delay2">
                <a href="/top100" class="group relative px-12 py-5 bg-white text-orange-600 font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-2 transition-all duration-500 flex items-center space-x-3 space-x-reverse">
                    <i class="fas fa-trophy group-hover:scale-110 transition-transform"></i>
                    <span>شاهد أفضل 100</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-orange-500 rounded-3xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </a>
                <a href="/register" class="px-12 py-5 border-3 border-white text-white font-bold text-xl rounded-3xl hover:bg-white hover:text-orange-600 transition-all duration-300 shadow-xl hover:shadow-2xl">
                    <i class="fas fa-user-plus mr-2"></i>انضم الآن مجاناً
                </a>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 max-w-3xl mx-auto text-white">
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2 animate-count-up" data-target="<?= Restaurant::count() ?>">0</div>
                    <div class="text-sm opacity-90">مطعم مسجل</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2 animate-count-up" data-target="<?= Review::count() ?>">0</div>
                    <div class="text-sm opacity-90">تقييم حقيقي</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2 animate-count-up" data-target="<?= User::countActive() ?>">0</div>
                    <div class="text-sm opacity-90">عضو نشيط</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-24 bg-white/50 backdrop-blur-sm">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent mb-6">
                ابحث عن مطعمك المفضل
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">ابحث حسب الاسم أو المنطقة أو نوع المأكولات</p>
        </div>
        
        <div class="max-w-5xl mx-auto">
            <form id="hero-search" class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl p-1 border border-gray-200">
                <div class="flex flex-wrap lg:flex-nowrap gap-3">
                    <input type="text" name="query" placeholder="اسم المطعم أو المنطقة..." 
                           class="flex-1 px-6 py-5 text-lg border-none rounded-2xl focus:ring-4 focus:ring-orange-200 focus:outline-none bg-white/50">
                    <select name="category" class="px-6 py-5 text-lg border-none rounded-2xl focus:ring-4 focus:ring-purple-200 focus:outline-none bg-white/50">
                        <option value="">جميع الفئات</option>
                        <option value="arabic">عربي</option>
                        <option value="fastfood">وجبات سريعة</option>
                        <option value="italian">إيطالي</option>
                        <option value="cafe">مقهى</option>
                    </select>
                    <select name="city" class="px-6 py-5 text-lg border-none rounded-2xl focus:ring-4 focus:ring-green-200 focus:outline-none bg-white/50">
                        <option value="">جميع المدن</option>
                        <option value="riyadh">الرياض</option>
                        <option value="jeddah">جدة</option>
                        <option value="dammam">الدمام</option>
                    </select>
                    <button type="submit" class="group px-10 py-5 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-lg rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-search mr-2 group-hover:translate-x-1 transition-transform"></i>
                        ابحث الآن
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent mb-6">
                اكتشف حسب نوع المأكولات
            </h2>
            <p class="text-xl text-gray-600">أفضل المطاعم في كل فئة</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 max-w-7xl mx-auto">
            <?php 
            $categories = [
                ['icon' => 'fa-drumstick-bite', 'name' => 'عربي', 'color' => 'from-red-500 to-orange-500', 'count' => 250],
                ['icon' => 'fa-hamburger', 'name' => 'وجبات سريعة', 'color' => 'from-yellow-500 to-orange-400', 'count' => 180],
                ['icon' => 'fa-pizza-slice', 'name' => 'إيطالي', 'color' => 'from-green-500 to-emerald-500', 'count' => 120],
                ['icon' => 'fa-coffee', 'name' => 'مقهى', 'color' => 'from-brown-500 to-amber-500', 'count' => 300],
                ['icon' => 'fa-fish', 'name' => 'مأكولات بحرية', 'color' => 'from-blue-500 to-cyan-500', 'count' => 85]
            ];
            foreach ($categories as $cat): 
            ?>
            <a href="/categories/<?= strtolower($cat['name']) ?>" class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:-translate-y-3 transition-all duration-500 overflow-hidden h-48 flex flex-col items-center justify-center text-center p-8">
                <div class="w-24 h-24 bg-gradient-to-r <?= $cat['color'] ?> rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-2xl">
                    <i class="fas <?= $cat['icon'] ?> text-3xl text-white"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-gray-900"><?= $cat['name'] ?></h3>
                <div class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full font-medium"><?= $cat['count'] ?> مطعم</div>
                <div class="absolute inset-0 bg-gradient-to-t from-<?= explode(' ', $cat['color'])[0] ?>/0 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Top 100 Preview -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-6">
        <div class="flex justify-between items-center mb-16">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent mb-4">
                    أفضل 10 مطاعم اليوم
                </h2>
                <p class="text-xl text-gray-600">ترتيب مباشر حسب تقييمات اليوم</p>
            </div>
            <a href="/top100" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold text-lg rounded-2xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                شاهد الكل <i class="fas fa-arrow-left ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            <?php 
            $topRestaurants = array_slice([
                ['name' => 'مطعم الزعفران', 'rating' => 4.9, 'image' => 'zafran.jpg', 'position' => 1],
                ['name' => 'برغر كينج', 'rating' => 4.8, 'image' => 'burgerking.jpg', 'position' => 2],
                ['name' => 'ستاربكس', 'rating' => 4.7, 'image' => 'starbucks.jpg', 'position' => 3],
            ], 0, 5);
            foreach ($topRestaurants as $restaurant): 
            ?>
            <a href="/restaurant/<?= rand(100,999) ?>" class="group relative bg-gradient-to-br from-gray-50 to-white rounded-3xl shadow-xl hover:shadow-2xl overflow-hidden transform hover:-translate-y-2 transition-all duration-500 h-64">
                <!-- Position Badge -->
                <div class="absolute top-4 right-4 z-10">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-2xl flex items-center justify-center shadow-2xl font-bold text-2xl border-4 border-white"><?= $restaurant['position'] ?></div>
                </div>
                
                <!-- Image -->
                <div class="h-48 bg-gradient-to-br from-orange-100 to-yellow-100 overflow-hidden relative">
                    <img src="<?= assets_url('images/restaurants/' . $restaurant['image']) ?>" alt="<?= $restaurant['name'] ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent h-24"></div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <h3 class="font-bold text-xl text-gray-900 mb-3 line-clamp-2 group-hover:text-orange-600 transition-colors"><?= $restaurant['name'] ?></h3>
                    <div class="flex items-center space-x-2 space-x-reverse mb-4">
                        <div class="flex text-yellow-400">
                            <?php for($i=0; $i<5; $i++): ?>
                                <i class="fas fa-star <?= $i < round($restaurant['rating']) ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="font-bold text-lg text-gray-900"><?= $restaurant['rating'] ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Points System -->
<section class="py-24 bg-gradient-to-br from-emerald-50 to-green-50">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="lg:order-2">
                <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-emerald-600 to-green-700 bg-clip-text text-transparent mb-6">
                    اجمع النقاط واربح!
                </h2>
                <div class="space-y-4 mb-12">
                    <div class="flex items-center space-x-4 space-x-reverse p-4 bg-white rounded-2xl shadow-lg">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center text-white font-bold text-xl flex-shrink-0">10</div>
                        <div>
                            <h4 class="font-bold text-gray-900">تقييم مطعم</h4>
                            <p class="text-gray-600">كل تقييم يساوي 10 نقاط</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 space-x-reverse p-4 bg-white rounded-2xl shadow-lg">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl flex-shrink-0">5</div>
                        <div>
                            <h4 class="font-bold text-gray-900">صور مطعم</h4>
                            <p class="text-gray-600">5 نقاط لكل صورة</p>
                        </div>
                    </div>
                </div>
                <a href="/points" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-lg rounded-2xl hover:shadow-2xl hover:-translate-y-1 transition-all group">
                    <i class="fas fa-coins mr-2 group-hover:translate-x-1 transition-transform"></i>
                    اعرف المزيد عن النقاط
                </a>
            </div>
            <div class="lg:order-1">
                <div class="relative">
                    <img src="<?= assets_url('images/points-illustration.png') ?>" alt="نظام النقاط" class="w-full max-w-md mx-auto rounded-3xl shadow-2xl">
                    <div class="absolute -top-8 -right-8 w-32 h-32 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl blur-xl"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 text-center bg-gradient-to-br from-gray-900 to-black text-white">
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto">
            <i class="fas fa-heart text-6xl text-orange-500 mb-8 animate-bounce"></i>
            <h2 class="text-4xl md:text-5xl font-bold mb-6">هل أنت صاحب مطعم؟</h2>
            <p class="text-xl mb-12 opacity-90 max-w-2xl mx-auto">سجل مطعمك الآن واستفد من تقييمات العملاء وزد مبيعاتك</p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="/owner/register" class="px-12 py-5 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-2 transition-all">
                    <i class="fas fa-store mr-2"></i>سجل مطعمك
                </a>
                <a href="/top100" class="px-12 py-5 border-3 border-white text-white font-bold text-xl rounded-3xl hover:bg-white hover:text-gray-900 transition-all shadow-xl hover:shadow-2xl">
                    شاهد الفائزين
                </a>
            </div>
        </div>
    </div>
</section>