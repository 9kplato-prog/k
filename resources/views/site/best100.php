<?php
// resources/views/site/best100.php - صفحة أفضل 100 مطعم مع تصميم تفاعلي
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<?php
// بيانات أفضل 100 (من Controller أو محاكاة)
$top100 = [
    ['id' => 1, 'name' => 'مطعم الزعفران الذهبي', 'rating' => 4.95, 'reviews' => 2456, 'city' => 'الرياض', 'image' => 'zafran.jpg', 'score' => 98.7],
    ['id' => 2, 'name' => 'برغر كينج - الملقا', 'rating' => 4.87, 'reviews' => 1892, 'city' => 'الرياض', 'image' => 'burgerking.jpg', 'score' => 97.2],
    ['id' => 3, 'name' => 'ستاربكس العليا', 'rating' => 4.82, 'reviews' => 3124, 'city' => 'الرياض', 'image' => 'starbucks.jpg', 'score' => 96.8],
    ['id' => 4, 'name' => 'مطعم البحر الأحمر', 'rating' => 4.91, 'reviews' => 876, 'city' => 'جدة', 'image' => 'redsea.jpg', 'score' => 96.1],
    ['id' => 5, 'name' => 'دوناتس كراون', 'rating' => 4.78, 'reviews' => 2345, 'city' => 'الدمام', 'image' => 'donuts.jpg', 'score' => 95.9],
    // ... حتى 100
];
$current_week = date('Y-W');
$total_top100 = count($top100);
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-yellow-400 via-orange-500 to-red-500 min-h-[500px] overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-white/20 rounded-full blur-3xl animate-bounce-slow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-yellow-200/30 rounded-full blur-3xl animate-pulse"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-6 h-full flex items-center">
        <div class="text-center text-white max-w-5xl mx-auto">
            <div class="inline-flex items-center px-8 py-4 bg-black/40 backdrop-blur-sm rounded-3xl mb-8 border border-white/30">
                <i class="fas fa-crown text-2xl text-yellow-300 mr-4"></i>
                <span class="text-2xl font-bold">🏆 أفضل 100 مطعم الأسبوع <?= $current_week ?></span>
            </div>
            
            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-none bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent drop-shadow-2xl">
                TOP
                <br>
                <span class="text-[8rem] md:text-[12rem] leading-none block">100</span>
            </h1>
            
            <p class="text-2xl md:text-3xl mb-12 opacity-95 max-w-3xl mx-auto leading-relaxed">
                أفضل المطاعم حسب تقييمات العملاء الحقيقيين هذا الأسبوع
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <button onclick="scrollToTop10()" class="group px-16 py-6 bg-white/20 backdrop-blur-sm text-white font-black text-2xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all duration-500 flex items-center space-x-4 space-x-reverse">
                    <i class="fas fa-trophy text-3xl group-hover:scale-110"></i>
                    <span>أفضل 10</span>
                </button>
                <a href="#full-list" class="px-16 py-6 border-3 border-white/50 text-white font-black text-2xl rounded-3xl hover:bg-white hover:text-gray-900 transition-all duration-300 shadow-xl hover:shadow-2xl">
                    شاهد الكل
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Top 10 Section -->
<section id="top10" class="py-32 bg-gradient-to-br from-gray-900 to-black text-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-5xl md:text-6xl font-black mb-6 bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent">
                🥇 أفضل 10 مطاعم
            </h2>
            <p class="text-2xl opacity-90">المركز الأول يحصل على 50 نقطة لصاحب المطعم 🎉</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 max-w-7xl mx-auto">
            <?php foreach (array_slice($top100, 0, 10) as $index => $restaurant): ?>
            <div class="group relative bg-gradient-to-br from-gray-800 to-gray-900 rounded-4xl p-8 text-center hover:shadow-2xl hover:-translate-y-6 transition-all duration-700 overflow-hidden h-[420px]">
                <!-- Position Badge -->
                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2">
                    <div class="w-24 h-24 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-black text-3xl rounded-3xl flex items-center justify-center shadow-2xl border-8 border-gray-900 z-20">
                        <?= $index + 1 ?>
                    </div>
                </div>
                
                <!-- Image -->
                <div class="w-32 h-32 mx-auto mb-6 rounded-3xl overflow-hidden shadow-2xl group-hover:scale-110 transition-transform">
                    <img src="<?= assets_url('images/restaurants/' . $restaurant['image']) ?>" 
                         alt="<?= $restaurant['name'] ?>" class="w-full h-full object-cover">
                </div>
                
                <!-- Name -->
                <h3 class="font-black text-2xl mb-4 text-white line-clamp-2 leading-tight group-hover:text-yellow-400 transition-colors">
                    <?= $restaurant['name'] ?>
                </h3>
                
                <!-- Score -->
                <div class="bg-gradient-to-r from-yellow-500 to-orange-400 text-black font-black text-3xl px-6 py-4 rounded-3xl mb-6 shadow-2xl">
                    <?= number_format($restaurant['score'], 1) ?>%
                </div>
                
                <!-- Stats -->
                <div class="space-y-3 mb-8 opacity-80">
                    <div class="flex items-center justify-center space-x-6 space-x-reverse text-lg">
                        <div class="flex items-center">
                            <i class="fas fa-star text-yellow-400 mr-2"></i>
                            <?= $restaurant['rating'] ?>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-comment text-gray-400 mr-2"></i>
                            <?= number_format($restaurant['reviews']) ?>
                        </div>
                    </div>
                    <div class="text-xl font-bold"><?= $restaurant['city'] ?></div>
                </div>
                
                <!-- Action -->
                <a href="/restaurant/<?= $restaurant['id'] ?>" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-black text-xl rounded-3xl hover:shadow-xl hover:-translate-y-1 transition-all group-hover:from-yellow-300 group-hover:to-orange-400">
                    <i class="fas fa-arrow-left mr-2 group-hover:translate-x-1"></i>
                    عرض التفاصيل
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Full List Section -->
<section id="full-list" class="py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-5xl md:text-6xl font-black mb-6 bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent">
                القائمة الكاملة (1-100)
            </h2>
            <p class="text-2xl text-gray-600 mb-8">ترتيب مباشر يُحدّث كل ساعة</p>
            
            <!-- Leaderboard Filters -->
            <div class="flex flex-wrap justify-center gap-4 mb-12 max-w-2xl mx-auto">
                <button class="px-8 py-4 bg-orange-500 text-white font-bold rounded-3xl hover:bg-orange-600 transition-all active">الأسبوعي</button>
                <button class="px-8 py-4 bg-gray-200 text-gray-700 font-bold rounded-3xl hover:bg-gray-300 transition-all">اليومي</button>
                <button class="px-8 py-4 bg-gray-200 text-gray-700 font-bold rounded-3xl hover:bg-gray-300 transition-all">الشهري</button>
            </div>
        </div>
        
        <!-- Leaderboard Table -->
        <div class="bg-white/80 backdrop-blur-sm rounded-4xl shadow-2xl overflow-hidden max-w-5xl mx-auto">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                        <tr>
                            <th class="p-6 text-right text-xl font-black text-gray-800">#</th>
                            <th class="p-6 text-right text-xl font-black text-gray-800">المطعم</th>
                            <th class="p-6 text-right text-xl font-black text-gray-800">التقييم</th>
                            <th class="p-6 text-right text-xl font-black text-gray-800">التقييمات</th>
                            <th class="p-6 text-right text-xl font-black text-gray-800">النقاط</th>
                            <th class="p-6 text-right text-xl font-black text-gray-800">المدينة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($top100, 0, 20) as $index => $restaurant): ?>
                        <tr class="hover:bg-orange-50/50 transition-all border-b border-gray-100 group <?= $index < 3 ? 'bg-gradient-to-r from-yellow-100 to-orange-100' : '' ?>">
                            <td class="p-6 font-black text-2xl text-gray-800 group-hover:text-orange-600 transition-colors">
                                <?= $index + 1 ?>
                                <?php if ($index < 3): ?>
                                    <div class="inline-flex ml-2 px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-500 text-black text-sm font-bold rounded-full">
                                        <?php if ($index == 0): ?>🥇<?php elseif ($index == 1): ?>🥈<?php else: ?>🥉<?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-6">
                                <div class="flex items-center space-x-4 space-x-reverse">
                                    <img src="<?= assets_url('images/restaurants/' . $restaurant['image']) ?>" 
                                         alt="<?= $restaurant['name'] ?>" class="w-16 h-16 rounded-2xl object-cover shadow-lg">
                                    <div>
                                        <h4 class="font-black text-xl text-gray-900 group-hover:text-orange-600 transition-colors"><?= $restaurant['name'] ?></h4>
                                        <a href="/restaurant/<?= $restaurant['id'] ?>" class="text-orange-600 hover:text-orange-700 font-semibold text-sm">عرض التفاصيل →</a>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6">
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    <div class="flex text-yellow-400 text-xl">
                                        <?php for($i=0; $i<5; $i++): ?>
                                            <i class="fas fa-star <?= $i < $restaurant['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="font-black text-2xl"><?= $restaurant['rating'] ?></span>
                                </div>
                            </td>
                            <td class="p-6 font-bold text-xl text-gray-700"><?= number_format($restaurant['reviews']) ?></td>
                            <td class="p-6">
                                <div class="bg-gradient-to-r from-emerald-400 to-green-500 text-white font-black text-xl px-6 py-3 rounded-3xl shadow-lg">
                                    <?= number_format($restaurant['score'], 1) ?>%
                                </div>
                            </td>
                            <td class="p-6">
                                <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 font-bold rounded-2xl text-lg">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <?= $restaurant['city'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Load More -->
            <div class="p-12 text-center bg-gradient-to-r from-gray-50 to-gray-100">
                <button id="load-more" class="px-16 py-6 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all group">
                    <i class="fas fa-plus mr-3 group-hover:translate-x-1 transition-transform"></i>
                    تحميل المزيد (21-50)
                </button>
                <p class="text-gray-600 mt-4 text-lg">تم تحميل أول 20 مطعماً من أصل <?= $total_top100 ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Rewards Section -->
<section class="py-32 bg-gradient-to-br from-emerald-500 to-green-600 text-white">
    <div class="container mx-auto px-6 text-center">
        <div class="max-w-4xl mx-auto">
            <i class="fas fa-coins text-8xl mb-8 animate-bounce"></i>
            <h2 class="text-5xl md:text-6xl font-black mb-8 drop-shadow-2xl">مكافآت أصحاب أفضل 100</h2>
            <div class="grid md:grid-cols-3 gap-12 mb-16 max-w-5xl mx-auto">
                <div class="bg-white/20 backdrop-blur-sm rounded-4xl p-12">
                    <div class="text-6xl font-black mb-6">🥇 1-10</div>
                    <div class="text-4xl font-bold mb-4">50 نقطة</div>
                    <p class="text-xl opacity-90">شعار مميز + إعلان أسبوعي</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-4xl p-12">
                    <div class="text-6xl font-black mb-6">🥈 11-50</div>
                    <div class="text-4xl font-bold mb-4">25 نقطة</div>
                    <p class="text-xl opacity-90">شعار مميز مدى الأسبوع</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-4xl p-12">
                    <div class="text-6xl font-black mb-6">🥉 51-100</div>
                    <div class="text-4xl font-bold mb-4">10 نقاط</div>
                    <p class="text-xl opacity-90">شارة أفضل 100 في الملف</p>
                </div>
            </div>
            <a href="/owner/register" class="inline-flex items-center px-12 py-6 bg-white text-emerald-600 font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all group">
                <i class="fas fa-store mr-4 group-hover:scale-110"></i>
                سجل مطعمك الآن
            </a>
        </div>
    </div>
</section>

<script>
function scrollToTop10() {
    document.getElementById('top10').scrollIntoView({ behavior: 'smooth' });
}

document.getElementById('load-more').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>جاري التحميل...';
    // AJAX Load More Logic
    setTimeout(() => {
        this.innerHTML = '<i class="fas fa-check mr-3"></i>تم تحميل 21-50';
        this.disabled = true;
    }, 1500);
});
</script>