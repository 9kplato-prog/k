<?php
// resources/views/site/restaurant-details.php - صفحة تفاصيل المطعم الكاملة
$restaurant = $restaurant ?? [
    'id' => 123,
    'name' => 'مطعم الزعفران الذهبي',
    'description' => 'أفضل مطعم عربي تقليدي في الرياض يقدم أشهى الأطباق العربية الأصيلة بجودة عالية وخدمة ممتازة',
    'rating' => 4.8,
    'reviews_count' => 1247,
    'category' => 'عربي',
    'city' => 'الرياض',
    'address' => 'حي الملقا، شارع الملك فهد',
    'phone' => '+966 11 234 5678',
    'whatsapp' => '+966 55 123 4567',
    'delivery_time' => '25-35 دقيقة',
    'price_range' => 'متوسط',
    'images' => ['zafran1.jpg', 'zafran2.jpg', 'zafran3.jpg'],
    'position' => 1,
    'is_open' => true,
    'open_time' => '9:00 ص',
    'close_time' => '1:00 ص',
    'owner_id' => 456
];
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-orange-500 to-yellow-500 min-h-[500px] overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="<?= assets_url('images/restaurants/' . $restaurant['images'][0]) ?>" 
             alt="<?= $restaurant['name'] ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6 h-full flex items-end pb-16">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-12 items-end">
            <!-- Main Info -->
            <div>
                <!-- Position Badge -->
                <?php if (isset($restaurant['position'])): ?>
                <div class="inline-flex items-center mb-6 px-6 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-bold rounded-2xl shadow-2xl">
                    <i class="fas fa-trophy mr-2"></i>
                    <span>المركز #<?= $restaurant['position'] ?> في أفضل 100</span>
                </div>
                <?php endif; ?>
                
                <!-- Name & Rating -->
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    <?= $restaurant['name'] ?>
                </h1>
                
                <div class="flex items-center space-x-6 space-x-reverse mb-8">
                    <!-- Rating -->
                    <div class="flex items-center space-x-2 space-x-reverse bg-white/20 backdrop-blur-sm px-6 py-3 rounded-2xl">
                        <div class="flex text-yellow-400">
                            <?php for($i=0; $i<5; $i++): ?>
                                <i class="fas fa-star <?= $i < $restaurant['rating'] ? 'filled' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="font-bold text-2xl text-white ml-3"><?= $restaurant['rating'] ?></span>
                        <span class="text-white/80 text-lg">(<?= $restaurant['reviews_count'] ?> تقييم)</span>
                    </div>
                    
                    <!-- Category -->
                    <div class="flex items-center space-x-2 space-x-reverse bg-white/20 backdrop-blur-sm px-6 py-3 rounded-2xl">
                        <div class="w-3 h-3 bg-gradient-to-r from-orange-400 to-yellow-400 rounded-full"></div>
                        <span class="font-bold text-white"><?= $restaurant['category'] ?></span>
                    </div>
                </div>
                
                <!-- Status & Delivery -->
                <div class="flex flex-wrap items-center gap-6 mb-8 text-white">
                    <?php if ($restaurant['is_open']): ?>
                    <div class="flex items-center space-x-2 space-x-reverse bg-green-500/20 border border-green-500/30 px-6 py-3 rounded-2xl backdrop-blur-sm">
                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                        <i class="fas fa-clock text-green-400"></i>
                        <span>مفتوح الآن حتى <?= $restaurant['close_time'] ?></span>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center space-x-2 space-x-reverse bg-gray-500/20 border border-gray-500/30 px-6 py-3 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-times-circle text-gray-400"></i>
                        <span>مغلق حالياً</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center space-x-2 space-x-reverse bg-blue-500/20 border border-blue-500/30 px-6 py-3 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-shipping-fast text-blue-400"></i>
                        <span><?= $restaurant['delivery_time'] ?></span>
                    </div>
                    
                    <div class="flex items-center space-x-2 space-x-reverse bg-purple-500/20 border border-purple-500/30 px-6 py-3 rounded-2xl backdrop-blur-sm">
                        <i class="fas fa-dollar-sign text-purple-400"></i>
                        <span><?= $restaurant['price_range'] ?></span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-4">
                    <a href="#write-review" class="group px-10 py-4 bg-white text-orange-600 font-bold text-lg rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-star group-hover:scale-110"></i>
                        <span>اكتب تقييم</span>
                    </a>
                    <a href="tel:<?= $restaurant['phone'] ?>" class="px-10 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold text-lg rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fas fa-phone"></i>
                        <span>اتصل الآن</span>
                    </a>
                    <a href="https://wa.me/<?= $restaurant['whatsapp'] ?>" target="_blank" class="px-10 py-4 bg-gradient-to-r from-green-500 to-green-600 text-white font-bold text-lg rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all flex items-center space-x-3 space-x-reverse">
                        <i class="fab fa-whatsapp"></i>
                        <span>واتساب</span>
                    </a>
                </div>
            </div>
            
            <!-- Quick Info -->
            <div class="lg:order-first">
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl p-8 shadow-2xl border border-white/50">
                    <div class="space-y-6">
                        <!-- Location -->
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-map-marker-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">العنوان</h4>
                                <p class="text-gray-700 leading-relaxed"><?= $restaurant['address'] ?></p>
                                <p class="text-sm text-gray-500 mt-1"><?= $restaurant['city'] ?></p>
                            </div>
                        </div>
                        
                        <!-- Working Hours -->
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-yellow-500 rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">ساعات العمل</h4>
                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div><span class="font-medium">الأحد - الخميس:</span> <?= $restaurant['open_time'] ?> - <?= $restaurant['close_time'] ?></div>
                                    <div><span class="font-medium">الجمعة - السبت:</span> <?= $restaurant['open_time'] ?> - <?= $restaurant['close_time'] ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact -->
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-phone text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">تواصل معنا</h4>
                                <div class="space-y-2">
                                    <a href="tel:<?= $restaurant['phone'] ?>" class="flex items-center space-x-2 space-x-reverse text-blue-600 hover:text-blue-700 font-medium">
                                        <i class="fas fa-phone"></i>
                                        <span><?= $restaurant['phone'] ?></span>
                                    </a>
                                    <a href="https://wa.me/<?= $restaurant['whatsapp'] ?>" class="flex items-center space-x-2 space-x-reverse text-green-600 hover:text-green-700 font-medium">
                                        <i class="fab fa-whatsapp"></i>
                                        <span><?= $restaurant['whatsapp'] ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-20 bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent">
            صور المطعم
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($restaurant['images'] as $index => $image): ?>
            <div class="group relative overflow-hidden rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <img src="<?= assets_url('images/restaurants/' . $image) ?>" alt="<?= $restaurant['name'] ?>" 
                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 transition-opacity">
                    <h4 class="font-bold text-lg mb-1">صورة <?= $index + 1 ?></h4>
                    <p class="text-sm opacity-90">أطباق مميزة</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-24 bg-white" id="reviews">
    <div class="container mx-auto px-6">
        <div class="flex justify-between items-center mb-16">
            <div>
                <h2 class="text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent mb-4">
                    تقييمات العملاء
                </h2>
                <p class="text-xl text-gray-600"><?= $restaurant['reviews_count'] ?> تقييم حقيقي</p>
            </div>
            <a href="#write-review" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold text-lg rounded-2xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                اقرأ المزيد <i class="fas fa-chevron-left ml-2 group-hover:translate-x-1"></i>
            </a>
        </div>
        
        <!-- Recent Reviews -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <?php 
            $reviews = [
                ['user' => 'أحمد محمد', 'rating' => 5, 'comment' => 'أفضل مطعم عربي جربت في حياتي! الجودة ممتازة والخدمة رائعة', 'date' => 'اليوم'],
                ['user' => 'فاطمة علي', 'rating' => 4, 'comment' => 'الطعام لذيذ جداً، المكان نظيف ومريح', 'date' => 'أمس'],
                ['user' => 'خالد سعود', 'rating' => 5, 'comment' => 'المنافسة صعبة لكن الزعفران يستحق المركز الأول!', 'date' => 'قبل 2 أيام']
            ];
            foreach ($reviews as $review): 
            ?>
            <div class="bg-gray-50 rounded-3xl p-8 hover:shadow-xl transition-all border border-gray-100">
                <div class="flex items-center space-x-3 space-x-reverse mb-4">
                    <img src="<?= assets_url('images/avatars/' . rand(1,6) . '.jpg') ?>" class="w-12 h-12 rounded-full">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-gray-900 truncate"><?= $review['user'] ?></h4>
                        <div class="flex items-center space-x-1 space-x-reverse">
                            <?php for($i=0; $i<5; $i++): ?>
                                <i class="fas fa-star <?= $i < $review['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                            <?php endfor; ?>
                            <span class="text-sm text-gray-500 ml-2"><?= $review['rating'] ?> نجوم</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-4"><?= $review['comment'] ?></p>
                <span class="text-sm text-gray-500"><?= $review['date'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Write Review Section -->
<section id="write-review" class="py-24 bg-gradient-to-br from-blue-50 to-indigo-50">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent mb-6">
                شارك تجربتك
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">اكتب تقييمك واحصل على 10 نقاط + شارك رأيك مع المجتمع</p>
        </div>
        
        <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-4xl mx-auto">
            <form class="space-y-8">
                <!-- Rating -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">قيّم تجربتك</label>
                    <div class="flex items-center space-x-2 space-x-reverse justify-center">
                        <?php for($i=5; $i>=1; $i--): ?>
                        <label class="rating-star cursor-pointer flex flex-col items-center p-4 group hover:scale-110 transition-all">
                            <i class="fas fa-star text-4xl text-gray-300 group-hover:text-yellow-400 <?= auth()->check() ? 'rating-hover' : '' ?>" data-rating="<?= $i ?>"></i>
                            <span class="text-sm text-gray-500 mt-1 font-medium"><?= $i ?> نجوم</span>
                        </label>
                        <?php endfor; ?>
                        <input type="hidden" name="rating" id="rating-input" value="0">
                    </div>
                </div>
                
                <!-- Review -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">شارك تجربتك</label>
                    <textarea name="review" rows="6" placeholder="أخبرنا عن تجربتك مع المطعم... ما الذي أعجبك؟ ما الذي يمكن تحسينه؟" 
                              class="w-full px-6 py-5 border border-gray-200 rounded-2xl resize-vertical focus:ring-4 focus:ring-orange-200 focus:border-transparent transition-all text-lg"></textarea>
                </div>
                
                <!-- Photos -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">أضف صور (اختياري)</label>
                    <div class="flex flex-wrap gap-4 p-6 border-2 border-dashed border-gray-200 rounded-3xl hover:border-orange-300 transition-all bg-gray-50">
                        <input type="file" name="photos[]" multiple accept="image/*" id="photo-upload" class="hidden">
                        <label for="photo-upload" class="upload-area flex-1 flex flex-col items-center py-12 px-6 cursor-pointer hover:bg-orange-50 rounded-2xl transition-all group">
                            <i class="fas fa-camera text-4xl text-gray-400 group-hover:text-orange-500 mb-4 transition-colors"></i>
                            <span class="font-bold text-lg text-gray-700 group-hover:text-gray-900 mb-1">إضافة صور</span>
                            <span class="text-sm text-gray-500">صور عالية الجودة (5 نقاط لكل صورة)</span>
                        </label>
                        <div id="photo-preview" class="flex flex-wrap gap-3"></div>
                    </div>
                </div>
                
                <!-- Submit -->
                <?php if (auth()->check()): ?>
                <button type="submit" class="w-full group px-12 py-6 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all flex items-center justify-center space-x-3 space-x-reverse">
                    <i class="fas fa-paper-plane group-hover:translate-x-1"></i>
                    <span>نشر التقييم (+10 نقاط)</span>
                </button>
                <?php else: ?>
                <div class="text-center py-12">
                    <a href="/login?redirect=<?= urlencode(current_url()) ?>" class="inline-flex items-center px-12 py-6 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        سجل دخولك لكتابة تقييم
                    </a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>