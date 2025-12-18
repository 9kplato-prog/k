<?php // resources/views/admin/cities/show.php ?>
<?php $city = $city ?? null; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900"><?= $city->name ?? '' ?></h1>
                    <p class="text-xl text-gray-600"><?= $city->restaurants_count ?? 0 ?> مطعم في هذه المدينة</p>
                </div>
                <div class="flex gap-4">
                    <a href="/admin/cities/<?= $city->id ?? '' ?>/edit" class="px-8 py-4 bg-blue-500 text-white font-bold rounded-3xl shadow-xl hover:bg-blue-600">تعديل</a>
                    <a href="/admin/cities" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">القائمة</a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100 grid md:grid-cols-2 gap-12">
            <div>
                <h3 class="text-3xl font-black text-gray-900 mb-8">تفاصيل المدينة</h3>
                <div class="space-y-6">
                    <div class="flex items-center space-x-6 space-x-reverse">
                        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-3xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-2xl mb-2"><?= $city->name ?></h4>
                            <p class="text-gray-600 text-xl">الرمز: <span class="font-mono bg-blue-100 px-3 py-1 rounded-lg"><?= $city->code ?></span></p>
                            <p class="text-gray-600 text-xl">URL: <span class="font-mono bg-indigo-100 px-3 py-1 rounded-lg">/cities/<?= $city->slug ?></span></p>
                        </div>
                    </div>
                    <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-3xl">
                        <h5 class="font-bold text-xl text-emerald-800 mb-2">عدد المطاعم</h5>
                        <div class="text-4xl font-black text-emerald-600"><?= $city->restaurants_count ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-3xl font-black text-gray-900 mb-8">أفضل المطاعم في <?= $city->name ?></h3>
                <div class="space-y-4">
                    <!-- Top restaurants preview -->
                    <?php for($i=1; $i<=3; $i++): ?>
                    <div class="flex items-center p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-3xl hover:shadow-xl transition-all">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-black text-xl rounded-2xl flex items-center justify-center mr-4"><?= $i ?></div>
                        <div class="flex-1">
                            <h4 class="font-bold text-xl text-gray-900">مطعم رقم <?= $i ?></h4>
                            <div class="flex items-center space-x-2 text-yellow-400">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</div>