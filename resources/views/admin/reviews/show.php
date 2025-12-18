<?php // resources/views/admin/reviews/show.php ?>
<?php $review = $review ?? null; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6 space-x-reverse">
                    <div class="flex text-yellow-400 text-4xl">
                        <?php for($i=0; $i<5; $i++): ?>
                            <i class="fas fa-star <?= $i < $review->rating ? '' : 'text-gray-300' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-gray-900">تقييم #<?= $review->id ?></h1>
                        <p class="text-xl text-gray-600"><?= $review->created_at->format('Y-m-d H:i') ?></p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <a href="/admin/reviews" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">القائمة</a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100">
            <!-- Review Details -->
            <div class="grid lg:grid-cols-2 gap-12 mb-12">
                <!-- User Info -->
                <div>
                    <h3 class="text-2xl font-black text-gray-900 mb-6">المستخدم</h3>
                    <div class="flex items-center space-x-6 space-x-reverse p-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-4xl">
                        <img src="<?= $review->user->avatar ? assets_url('images/avatars/' . $review->user->avatar) : assets_url('images/avatar-default.jpg') ?>" 
                             class="w-28 h-28 rounded-3xl shadow-2xl" alt="<?= $review->user->name ?>">
                        <div>
                            <h4 class="text-3xl font-black text-gray-900 mb-2"><?= $review->user->name ?></h4>
                            <p class="text-xl text-gray-600"><?= $review->user->email ?></p>
                            <p class="text-lg text-gray-500"><?= $review->user->phone ?? 'غير محدد' ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Restaurant Info -->
                <div>
                    <h3 class="text-2xl font-black text-gray-900 mb-6">المطعم</h3>
                    <div class="flex items-center space-x-6 space-x-reverse p-8 bg-gradient-to-r from-emerald-50 to-green-50 rounded-4xl">
                        <img src="<?= $review->restaurant->image ? assets_url('storage/restaurants/' . $review->restaurant->image) : assets_url('images/restaurant-placeholder.jpg') ?>" 
                             class="w-28 h-28 rounded-3xl shadow-2xl object-cover" alt="<?= $review->restaurant->name ?>">
                        <div>
                            <h4 class="text-3xl font-black text-gray-900 mb-2"><?= $review->restaurant->name ?></h4>
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-2xl font-bold text-emerald-600"><?= $review->restaurant->rating ?? 0 ?></span>
                                <div class="flex text-yellow-400 text-xl">
                                    <?php for($i=0; $i<5; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-lg"><?= $review->restaurant->city ?> • <?= $review->restaurant->category ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Comment & Images -->
            <div class="space-y-8">
                <div>
                    <h3 class="text-2xl font-black text-gray-900 mb-6">التعليق</h3>
                    <div class="p-8 bg-gray-50 rounded-4xl border-2 border-gray-200 prose prose-lg max-w-none">
                        <?= nl2br(e($review->comment)) ?>
                    </div>
                </div>
                
                <?php if($review->images): ?>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 mb-6">الصور</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        <?php foreach(json_decode($review->images, true) as $img): ?>
                        <div class="group relative overflow-hidden rounded-4xl shadow-2xl hover:shadow-3xl transition-all">
                            <img src="<?= assets_url('storage/reviews/' . $img) ?>" 
                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500" alt="صورة">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <i class="fas fa-expand text-3xl text-white"></i>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>