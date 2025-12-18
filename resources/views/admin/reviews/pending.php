<?php // resources/views/admin/reviews/pending.php - التقييمات المعلقة ?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-yellow-50 to-orange-50">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black bg-gradient-to-r from-yellow-600 to-orange-600 bg-clip-text text-transparent">
                        التقييمات في انتظار الموافقة
                    </h1>
                    <p class="text-xl text-gray-600 mt-2"><?= $pendingReviews ?? 0 ?> تقييم يحتاج مراجعة</p>
                </div>
                <a href="/admin/reviews" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">
                    جميع التقييمات
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Pending Reviews Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if ($pendingReviews && $pendingReviews->count() > 0): ?>
                <?php foreach ($pendingReviews as $review): ?>
                <div class="group bg-white rounded-4xl shadow-2xl hover:shadow-3xl transition-all overflow-hidden border-2 border-yellow-200 hover:border-yellow-300">
                    <!-- Review Header -->
                    <div class="p-8 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4 space-x-reverse">
                                <img src="<?= $review->user->avatar ? assets_url('images/avatars/' . $review->user->avatar) : assets_url('images/avatar-default.jpg') ?>" 
                                     class="w-16 h-16 rounded-3xl shadow-xl" alt="<?= $review->user->name ?>">
                                <div>
                                    <h4 class="font-black text-2xl text-gray-900"><?= $review->user->name ?></h4>
                                    <p class="text-gray-600"><?= $review->user->email ?></p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 space-x-reverse">
                                <div class="flex text-yellow-400 text-3xl">
                                    <?php for($i=0; $i<5; $i++): ?>
                                        <i class="fas fa-star <?= $i < $review->rating ? '' : 'text-gray-300' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="font-black text-3xl text-gray-900"><?= $review->rating ?></span>
                            </div>
                        </div>
                        
                        <!-- Restaurant -->
                        <div class="flex items-center space-x-4 space-x-reverse p-4 bg-white/50 rounded-3xl">
                            <img src="<?= $review->restaurant->image ? assets_url('storage/restaurants/' . $review->restaurant->image) : assets_url('images/restaurant-placeholder.jpg') ?>" 
                                 class="w-20 h-20 rounded-2xl object-cover shadow-lg" alt="<?= $review->restaurant->name ?>">
                            <div class="flex-1 min-w-0">
                                <h5 class="font-bold text-xl text-gray-900 truncate"><?= $review->restaurant->name ?></h5>
                                <p class="text-sm text-gray-600"><?= $review->restaurant->city ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Comment -->
                    <div class="p-8">
                        <p class="text-lg text-gray-900 leading-relaxed mb-6 line-clamp-4"><?= $review->comment ?></p>
                        
                        <?php if($review->images): ?>
                        <div class="grid grid-cols-3 gap-3 mb-6">
                            <?php foreach(json_decode($review->images, true) as $img): ?>
                            <img src="<?= assets_url('storage/reviews/' . $img) ?>" class="w-full h-32 rounded-2xl object-cover shadow-lg hover:scale-105 transition-transform cursor-pointer" alt="صورة">
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Actions -->
                    <div class="p-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                        <div class="flex items-center gap-3">
                            <form method="POST" action="/admin/reviews/<?= $review->id ?>/approve" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                                    <i class="fas fa-check mr-2"></i>موافقة
                                </button>
                            </form>
                            <form method="POST" action="/admin/reviews/<?= $review->id ?>/reject" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                                    <i class="fas fa-times mr-2"></i>رفض
                                </button>
                            </form>
                            <a href="/admin/reviews/<?= $review->id ?>" class="p-3 bg-indigo-100 text-indigo-700 hover:bg-indigo-500 hover:text-white rounded-3xl shadow-xl hover:shadow-2xl transition-all">
                                <i class="fas fa-eye text-xl"></i>
                            </a>
                        </div>
                        <p class="text-xs text-gray-500 mt-3 text-center"><?= $review->created_at->diffForHumans() ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <div class="w-32 h-32 bg-gradient-to-r from-yellow-200 to-orange-200 rounded-4xl flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-check-circle text-5xl text-yellow-500"></i>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 mb-4">لا توجد تقييمات معلقة</h3>
                    <p class="text-xl text-gray-600 mb-8">جميع التقييمات معتمدة أو تمت مراجعتها</p>
                    <a href="/admin/reviews" class="px-12 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-xl rounded-4xl shadow-2xl hover:shadow-3xl">
                        عرض جميع التقييمات
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>