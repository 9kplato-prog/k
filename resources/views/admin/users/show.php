<?php // resources/views/admin/users/show.php ?>
<?php $user = $user ?? null; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6 space-x-reverse">
                    <img src="<?= $user->avatar ? assets_url('images/avatars/' . $user->avatar) : assets_url('images/avatar-default.jpg') ?>" 
                         class="w-24 h-24 rounded-3xl shadow-2xl" alt="<?= $user->name ?>">
                    <div>
                        <h1 class="text-4xl font-black text-gray-900"><?= $user->name ?></h1>
                        <p class="text-2xl text-gray-600"><?= $user->email ?></p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <a href="/admin/users/<?= $user->id ?>/edit" class="px-8 py-4 bg-blue-500 text-white font-bold rounded-3xl shadow-xl hover:bg-blue-600">تعديل</a>
                    <a href="/admin/users" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">القائمة</a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- User Stats -->
            <div class="lg:col-span-1 bg-white rounded-4xl shadow-2xl p-8 border border-gray-100">
                <h3 class="text-2xl font-black text-gray-900 mb-8">إحصائيات المستخدم</h3>
                <div class="space-y-6">
                    <div class="p-6 bg-gradient-to-r from-emerald-50 to-green-50 rounded-3xl">
                        <div class="flex items-center space-x-4 space-x-reverse mb-2">
                            <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center text-white font-bold text-lg">Pts</div>
                            <h4 class="font-bold text-xl text-emerald-800">رصيد النقاط</h4>
                        </div>
                        <div class="text-4xl font-black text-emerald-600"><?= number_format($user->points ?? 0) ?></div>
                    </div>
                    <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-3xl">
                        <h4 class="font-bold text-xl text-blue-800 mb-2">التقييمات المقدمة</h4>
                        <div class="text-3xl font-black text-blue-600"><?= $user->reviews_count ?? 0 ?></div>
                    </div>
                    <div class="p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-3xl">
                        <h4 class="font-bold text-xl text-purple-800 mb-2">المطاعم المفضلة</h4>
                        <div class="text-3xl font-black text-purple-600"><?= $user->favorites_count ?? 0 ?></div>
                    </div>
                </div>
            </div>

            <!-- User Details -->
            <div class="lg:col-span-2 bg-white rounded-4xl shadow-2xl p-8 border border-gray-100">
                <h3 class="text-2xl font-black text-gray-900 mb-8">تفاصيل الحساب</h3>
                <div class="grid md:grid-cols-2 gap-8 text-lg">
                    <div>
                        <div class="flex items-center space-x-4 space-x-reverse mb-4 p-4 bg-gray-50 rounded-2xl">
                            <i class="fas fa-user text-2xl text-gray-500"></i>
                            <span class="font-semibold text-gray-900">الاسم:</span>
                            <span class="font-bold text-xl"><?= $user->name ?></span>
                        </div>
                        <div class="flex items-center space-x-4 space-x-reverse mb-4 p-4 bg-gray-50 rounded-2xl">
                            <i class="fas fa-envelope text-2xl text-gray-500"></i>
                            <span class="font-semibold text-gray-900">البريد:</span>
                            <span class="font-bold text-xl"><?= $user->email ?></span>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center space-x-4 space-x-reverse mb-4 p-4 bg-gray-50 rounded-2xl">
                            <i class="fas fa-id-badge text-2xl text-gray-500"></i>
                            <span class="font-semibold text-gray-900">الدور:</span>
                            <span class="font-bold text-xl bg-purple-100 text-purple-800 px-4 py-2 rounded-2xl"><?= ucfirst($user->role ?? 'user') ?></span>
                        </div>
                        <div class="flex items-center space-x-4 space-x-reverse mb-4 p-4 bg-gray-50 rounded-2xl">
                            <i class="fas fa-calendar text-2xl text-gray-500"></i>
                            <span class="font-semibold text-gray-900">تاريخ التسجيل:</span>
                            <span class="font-bold text-xl"><?= $user->created_at->format('Y-m-d') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>