<?php
// resources/views/admin/reviews/index.php - قائمة التقييمات
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">إدارة التقييمات</h1>
                    <p class="text-xl text-gray-600 mt-2"><?= $totalReviews ?? 0 ?> تقييم | <?= $pendingReviews ?? 0 ?> في الانتظار</p>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <a href="/admin/reviews/pending" class="px-8 py-4 bg-gradient-to-r from-orange-500 to-yellow-500 text-white font-bold rounded-3xl shadow-xl hover:shadow-2xl">
                        التقييمات المعلقة (<?= $pendingReviews ?? 0 ?>)
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Filters -->
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100 mb-8">
            <form method="GET" class="flex flex-wrap items-end gap-6">
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">البحث</label>
                    <div class="relative">
                        <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></i>
                        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" 
                               class="w-full pl-12 pr-12 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 text-lg"
                               placeholder="المستخدم أو المطعم...">
                    </div>
                </div>
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">الحالة</label>
                    <select name="status" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-blue-200">
                        <option value="">الكل</option>
                        <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>في الانتظار</option>
                        <option value="approved" <?= ($_GET['status'] ?? '') == 'approved' ? 'selected' : '' ?>>معتمد</option>
                        <option value="rejected" <?= ($_GET['status'] ?? '') == 'rejected' ? 'selected' : '' ?>>مرفوض</option>
                    </select>
                </div>
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">التقييم</label>
                    <select name="rating" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-yellow-200">
                        <option value="">الكل</option>
                        <option value="5" <?= ($_GET['rating'] ?? '') == '5' ? 'selected' : '' ?>>⭐⭐⭐⭐⭐ 5 نجوم</option>
                        <option value="4" <?= ($_GET['rating'] ?? '') == '4' ? 'selected' : '' ?>>⭐⭐⭐⭐ 4 نجوم</option>
                        <option value="3" <?= ($_GET['rating'] ?? '') == '3' ? 'selected' : '' ?>>⭐⭐⭐ 3 نجوم</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl">
                        بحث
                    </button>
                    <a href="/admin/reviews" class="px-10 py-4 bg-gray-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:bg-gray-600">مسح</a>
                </div>
            </form>
        </div>

        <!-- Reviews Table -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">#</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المستخدم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المطعم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التقييم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التعليق</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الحالة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التاريخ</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($reviews->count() > 0): ?>
                            <?php foreach ($reviews as $index => $review): ?>
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-8 py-6 font-bold text-xl text-gray-900"><?= $review->id ?></td>
                                
                                <!-- User -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <img src="<?= $review->user->avatar ? assets_url('images/avatars/' . $review->user->avatar) : assets_url('images/avatar-default.jpg') ?>" 
                                             class="w-14 h-14 rounded-2xl object-cover shadow-lg" alt="<?= $review->user->name ?>">
                                        <div>
                                            <h5 class="font-bold text-lg text-gray-900"><?= $review->user->name ?></h5>
                                            <p class="text-sm text-gray-600"><?= $review->user->email ?></p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Restaurant -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <img src="<?= $review->restaurant->image ? assets_url('storage/restaurants/' . $review->restaurant->image) : assets_url('images/restaurant-placeholder.jpg') ?>" 
                                             class="w-14 h-14 rounded-2xl object-cover shadow-lg" alt="<?= $review->restaurant->name ?>">
                                        <div>
                                            <h5 class="font-bold text-lg text-gray-900 truncate max-w-xs"><?= $review->restaurant->name ?></h5>
                                            <p class="text-sm text-gray-600"><?= $review->restaurant->city ?></p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Rating -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <div class="flex text-yellow-400 text-2xl">
                                            <?php for($i=0; $i<5; $i++): ?>
                                                <i class="fas fa-star <?= $i < $review->rating ? '' : 'text-gray-300' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="font-black text-2xl text-gray-900"><?= $review->rating ?></span>
                                    </div>
                                </td>
                                
                                <!-- Comment Preview -->
                                <td class="px-8 py-6 max-w-md">
                                    <p class="text-gray-900 font-medium line-clamp-2"><?= $review->comment ?></p>
                                    <?php if($review->images): ?>
                                    <div class="flex gap-2 mt-2">
                                        <?php foreach(json_decode($review->images, true) as $img): ?>
                                        <img src="<?= assets_url('storage/reviews/' . $img) ?>" class="w-12 h-12 rounded-xl object-cover" alt="صورة">
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Status -->
                                <td class="px-8 py-6">
                                    <?php 
                                    $statusClass = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200'
                                    ];
                                    $status = $review->status ?? 'pending';
                                    ?>
                                    <span class="inline-flex items-center px-6 py-3 bg-white <?= $statusClass[$status] ?? '' ?> border font-bold rounded-2xl shadow-sm">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                
                                <!-- Date -->
                                <td class="px-8 py-6 text-gray-700 font-semibold"><?= $review->created_at->format('Y-m-d H:i') ?></td>
                                
                                <!-- Actions -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <?php if($review->status == 'pending'): ?>
                                        <form method="POST" action="/admin/reviews/<?= $review->id ?>/approve" class="inline">
                                            @csrf
                                            <button type="submit" class="p-3 bg-emerald-100 text-emerald-700 hover:bg-emerald-500 hover:text-white rounded-2xl hover:shadow-xl transition-all" title="موافقة">
                                                <i class="fas fa-check text-xl"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="/admin/reviews/<?= $review->id ?>/reject" class="inline">
                                            @csrf
                                            <button type="submit" class="p-3 bg-red-100 text-red-700 hover:bg-red-500 hover:text-white rounded-2xl hover:shadow-xl transition-all" title="رفض">
                                                <i class="fas fa-times text-xl"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <a href="/admin/reviews/<?= $review->id ?>" class="p-3 bg-indigo-100 text-indigo-700 hover:bg-indigo-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-eye text-xl"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center space-y-4">
                                        <div class="w-24 h-24 bg-gradient-to-r from-gray-200 to-gray-300 rounded-3xl flex items-center justify-center">
                                            <i class="fas fa-star text-3xl text-gray-500"></i>
                                        </div>
                                        <h3 class="text-2xl font-black text-gray-900">لا توجد تقييمات</h3>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>