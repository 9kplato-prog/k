<?php
// resources/views/site/search.php - صفحة البحث المتقدمة والفلاتر
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<?php
// بيانات البحث (من Controller)
$query = $_GET['query'] ?? '';
$category = $_GET['category'] ?? '';
$city = $_GET['city'] ?? '';
$price_range = $_GET['price'] ?? '';
$rating = $_GET['rating'] ?? '';
$open_now = $_GET['open_now'] ?? '';

// نتائج البحث (محاكاة)
$search_results = [
    [
        'id' => 1, 'name' => 'مطعم الزعفران', 'rating' => 4.9, 'reviews' => 1247, 'category' => 'عربي', 
        'city' => 'الرياض', 'price' => 'متوسط', 'image' => 'zafran.jpg', 'distance' => '2.3 كم', 'open' => true
    ],
    [
        'id' => 2, 'name' => 'برغر كينج - حي الملقا', 'rating' => 4.7, 'reviews' => 892, 'category' => 'وجبات سريعة', 
        'city' => 'الرياض', 'price' => 'رخيص', 'image' => 'burgerking.jpg', 'distance' => '1.8 كم', 'open' => true
    ],
    [
        'id' => 3, 'name' => 'ستاربكس - العليا', 'rating' => 4.6, 'reviews' => 1567, 'category' => 'مقهى', 
        'city' => 'الرياض', 'price' => 'متوسط', 'image' => 'starbucks.jpg', 'distance' => '3.1 كم', 'open' => true
    ],
    // المزيد من النتائج...
];
$total_results = count($search_results);
?>

<!-- Search Hero -->
<section class="bg-gradient-to-br from-blue-500 to-indigo-600 min-h-[400px] relative overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="relative z-10 container mx-auto px-6 h-full flex items-center">
        <div class="text-center text-white max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                نتائج البحث
                <?php if ($query): ?>
                    <span class="block text-3xl text-yellow-300">"<?= htmlspecialchars($query) ?>"</span>
                <?php endif; ?>
            </h1>
            <p class="text-2xl mb-12 opacity-90">
                تم العثور على <span class="font-bold text-yellow-300"><?= $total_results ?></span> نتيجة
                <?php if ($city): ?> في <span class="font-bold"><?= $city ?></span><?php endif; ?>
            </p>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="py-20 bg-white sticky top-[120px] z-20 shadow-sm border-b border-gray-100">
    <div class="container mx-auto px-6">
        <form id="search-filters" method="GET" class="max-w-6xl mx-auto">
            <input type="hidden" name="query" value="<?= htmlspecialchars($query) ?>">
            
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-end">
                <!-- Category Filter -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-bold text-gray-700 mb-3">الفئة</label>
                    <select name="category" class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-orange-200 focus:border-transparent transition-all text-lg">
                        <option value="">جميع الفئات</option>
                        <option value="arabic" <?= $category == 'arabic' ? 'selected' : '' ?>>عربي</option>
                        <option value="fastfood" <?= $category == 'fastfood' ? 'selected' : '' ?>>وجبات سريعة</option>
                        <option value="italian" <?= $category == 'italian' ? 'selected' : '' ?>>إيطالي</option>
                        <option value="cafe" <?= $category == 'cafe' ? 'selected' : '' ?>>مقهى</option>
                        <option value="seafood" <?= $category == 'seafood' ? 'selected' : '' ?>>مأكولات بحرية</option>
                    </select>
                </div>
                
                <!-- City Filter -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-bold text-gray-700 mb-3">المدينة</label>
                    <select name="city" class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-green-200 focus:border-transparent transition-all text-lg">
                        <option value="">جميع المدن</option>
                        <option value="riyadh" <?= $city == 'riyadh' ? 'selected' : '' ?>>الرياض</option>
                        <option value="jeddah" <?= $city == 'jeddah' ? 'selected' : '' ?>>جدة</option>
                        <option value="dammam" <?= $city == 'dammam' ? 'selected' : '' ?>>الدمام</option>
                        <option value="khobar" <?= $city == 'khobar' ? 'selected' : '' ?>>الخبر</option>
                    </select>
                </div>
                
                <!-- Price Filter -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-bold text-gray-700 mb-3">السعر</label>
                    <select name="price" class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-purple-200 focus:border-transparent transition-all text-lg">
                        <option value="">جميع الأسعار</option>
                        <option value="cheap" <?= $price_range == 'cheap' ? 'selected' : '' ?>>رخيص (20-50 ريال)</option>
                        <option value="medium" <?= $price_range == 'medium' ? 'selected' : '' ?>>متوسط (50-100 ريال)</option>
                        <option value="expensive" <?= $price_range == 'expensive' ? 'selected' : '' ?>>غالي (100+ ريال)</option>
                    </select>
                </div>
                
                <!-- Rating Filter -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-bold text-gray-700 mb-3">التقييم</label>
                    <select name="rating" class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-yellow-200 focus:border-transparent transition-all text-lg">
                        <option value="">جميع التقييمات</option>
                        <option value="5">5 نجوم</option>
                        <option value="4.5">4.5+ نجوم</option>
                        <option value="4">4+ نجوم</option>
                    </select>
                </div>
                
                <!-- Actions -->
                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <label class="flex items-center space-x-3 space-x-reverse p-4 border border-gray-200 rounded-2xl hover:border-orange-300 cursor-pointer group transition-all">
                        <input type="checkbox" name="open_now" value="1" <?= $open_now ? 'checked' : '' ?> class="w-5 h-5 text-orange-500 rounded">
                        <span class="font-bold text-lg group-hover:text-orange-600">مفتوح الآن فقط</span>
                    </label>
                    
                    <button type="submit" class="col-span-1 md:col-span-1 lg:col-span-2 group px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-xl rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center space-x-3 space-x-reverse">
                        <i class="fas fa-search group-hover:scale-110 transition-transform"></i>
                        <span>بحث متقدم (<?= $total_results ?> نتيجة)</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Results Section -->
<section class="py-24">
    <div class="container mx-auto px-6">
        <?php if ($total_results > 0): ?>
            <!-- Sort Options -->
            <div class="flex flex-wrap items-center justify-between mb-12 gap-4">
                <div class="flex items-center space-x-2 space-x-reverse text-lg">
                    <span class="font-bold text-gray-800">ترتيب حسب:</span>
                    <select class="px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-200">
                        <option>الأفضل أولاً</option>
                        <option>الأقرب لك</option>
                        <option>الأحدث</option>
                        <option>الأعلى تقييماً</option>
                    </select>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse text-sm text-gray-600">
                    <span>عرض: 1-<?= min(20, $total_results) ?> من <?= $total_results ?></span>
                    <div class="flex space-x-2">
                        <button class="w-12 h-12 border border-gray-200 rounded-xl hover:bg-orange-50 flex items-center justify-center">👈</button>
                        <button class="w-12 h-12 border border-gray-200 rounded-xl hover:bg-orange-50 flex items-center justify-center font-bold">1</button>
                        <button class="w-12 h-12 border border-gray-200 rounded-xl hover:bg-orange-50 flex items-center justify-center">👉</button>
                    </div>
                </div>
            </div>
            
            <!-- Search Results Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php foreach ($search_results as $restaurant): ?>
                <a href="/restaurant/<?= $restaurant['id'] ?>" class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl overflow-hidden transform hover:-translate-y-4 transition-all duration-500 h-96">
                    <!-- Open Now Badge -->
                    <?php if ($restaurant['open']): ?>
                    <div class="absolute top-4 right-4 z-20 bg-green-500 text-white px-4 py-2 rounded-2xl font-bold text-sm shadow-lg flex items-center space-x-2 space-x-reverse">
                        <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                        <span>مفتوح الآن</span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Image -->
                    <div class="h-56 overflow-hidden relative group/image">
                        <img src="<?= assets_url('images/restaurants/' . $restaurant['image']) ?>" 
                             alt="<?= $restaurant['name'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent h-24"></div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8">
                        <h3 class="font-bold text-xl text-gray-900 mb-4 line-clamp-2 group-hover:text-orange-600 transition-colors leading-tight">
                            <?= $restaurant['name'] ?>
                        </h3>
                        
                        <!-- Rating & Reviews -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-2 space-x-reverse">
                                <div class="flex text-yellow-400 text-lg">
                                    <?php for($i=0; $i<5; $i++): ?>
                                        <i class="fas fa-star <?= $i < $restaurant['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="font-bold text-xl"><?= $restaurant['rating'] ?></span>
                            </div>
                            <span class="text-sm text-gray-500 font-medium"><?= $restaurant['reviews'] ?> تقييم</span>
                        </div>
                        
                        <!-- Category & Price -->
                        <div class="flex items-center justify-between mb-6 text-sm">
                            <span class="bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 px-3 py-1 rounded-xl font-medium">
                                <?= $restaurant['category'] ?>
                            </span>
                            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-xl font-medium">
                                <?= $restaurant['price'] ?>
                            </span>
                        </div>
                        
                        <!-- Distance & Action -->
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-gray-900 flex items-center space-x-2 space-x-reverse">
                                <i class="fas fa-map-marker-alt text-red-500"></i>
                                <span><?= $restaurant['distance'] ?></span>
                            </span>
                            <div class="group/btn flex space-x-2 space-x-reverse">
                                <i class="fas fa-arrow-left text-2xl text-gray-400 group-hover/btn:text-orange-500 transition-colors"></i>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            
        <?php else: ?>
            <!-- No Results -->
            <div class="text-center py-32">
                <div class="w-32 h-32 bg-gradient-to-br from-gray-200 to-gray-300 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-xl">
                    <i class="fas fa-search text-5xl text-gray-500"></i>
                </div>
                <h2 class="text-4xl font-bold text-gray-800 mb-6">لا توجد نتائج</h2>
                <p class="text-xl text-gray-600 mb-12 max-w-2xl mx-auto">
                    لم نتمكن من العثور على مطاعم تطابق بحثك. جرب تغيير الفلاتر أو البحث بكلمات أخرى.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/" class="px-12 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold text-xl rounded-2xl hover:shadow-2xl transition-all">
                        العودة للرئيسية
                    </a>
                    <a href="/top100" class="px-12 py-4 border-2 border-orange-500 text-orange-500 font-bold text-xl rounded-2xl hover:bg-orange-500 hover:text-white transition-all">
                        أفضل 100 مطعم
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>