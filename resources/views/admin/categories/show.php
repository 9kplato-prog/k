<?php // resources/views/admin/categories/show.php ?>
<?php $category = $category ?? null; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900"><?= $category->name ?? '' ?></h1>
                    <p class="text-xl text-gray-600"><?= $category->restaurants_count ?? 0 ?> مطعم في هذه الفئة</p>
                </div>
                <div class="flex gap-4">
                    <a href="/admin/categories/<?= $category->id ?? '' ?>/edit" class="px-8 py-4 bg-blue-500 text-white font-bold rounded-3xl shadow-xl hover:bg-blue-600">تعديل</a>
                    <a href="/admin/categories" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">القائمة</a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100 grid md:grid-cols-2 gap-12">
            <div>
                <h3 class="text-3xl font-black text-gray-900 mb-8">تفاصيل الفئة</h3>
                <div class="space-y-6">
                    <div class="flex items-center space-x-6 space-x-reverse">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-layer-group text-2xl text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-2xl mb-2"><?= $category->name ?></h4>
                            <p class="text-gray-600 text-xl">الرمز: <code class="bg-gray-100 px-3 py-1 rounded-lg font-mono"><?= $category->slug ?></code></p>
                        </div>
                    </div>
                    <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-3xl">
                        <h5 class="font-bold text-xl text-emerald-800 mb-2">عدد المطاعم</h5>
                        <div class="text-4xl font-black text-emerald-600"><?= $category->restaurants_count ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-3xl font-black text-gray-900 mb-8">المطاعم في هذه الفئة</h3>
                <div class="grid grid-cols-2 gap-4 h-96 overflow-y-auto">
                    <!-- Restaurants list here -->
                    <div class="p-4 bg-gray-50 rounded-2xl text-center">قريباً...</div>
                </div>
            </div>
        </div>
    </div>
</div>