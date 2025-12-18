<?php
// resources/views/admin/cities/index.php - قائمة المدن
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">إدارة المدن</h1>
                    <p class="text-xl text-gray-600 mt-2"><?= $totalCities ?? 0 ?> مدينة مسجلة | <?= $totalRestaurants ?? 0 ?> مطعم</p>
                </div>
                <a href="/admin/cities/create" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-black text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                    <i class="fas fa-plus mr-3 group-hover:translate-x-1 transition-transform"></i>
                    مدينة جديدة
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-10 px-6">
        <!-- Search & Filters -->
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100 mb-8">
            <form method="GET" class="flex flex-wrap items-end gap-6">
                <div class="flex-1 min-w-[300px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">البحث في المدن</label>
                    <div class="relative">
                        <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" 
                               class="w-full pl-12 pr-12 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 text-lg"
                               placeholder="اسم المدينة...">
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl transition-all">
                        <i class="fas fa-search mr-2"></i>بحث
                    </button>
                    <a href="/admin/cities" class="px-10 py-4 bg-gray-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:bg-gray-600 hover:shadow-2xl transition-all">
                        مسح
                    </a>
                </div>
            </form>
        </div>

        <!-- Cities Table -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <h2 class="text-2xl font-black text-gray-900">قائمة المدن</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">#</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المدينة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">عدد المطاعم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الحالة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التاريخ</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($cities->count() > 0): ?>
                            <?php foreach ($cities as $index => $city): ?>
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-8 py-6 font-bold text-xl text-gray-900"><?= $city->id ?></td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-3xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-black text-2xl text-gray-900"><?= $city->name ?></h4>
                                            <p class="text-gray-600 text-lg"><?= $city->code ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="inline-flex items-center px-6 py-3 bg-emerald-100 text-emerald-800 font-bold rounded-2xl shadow-sm">
                                        <i class="fas fa-store mr-2"></i>
                                        <?= $city->restaurants_count ?? 0 ?>
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="inline-flex items-center px-6 py-3 bg-green-100 text-green-800 font-bold rounded-2xl shadow-sm">
                                        نشطة
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-gray-700 font-semibold"><?= $city->created_at->format('Y-m-d') ?></td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <a href="/admin/cities/<?= $city->id ?>/edit" class="group p-3 bg-blue-100 text-blue-700 hover:bg-blue-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-edit text-xl group-hover:translate-x-1"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?= $city->id ?>)" class="p-3 bg-red-100 text-red-700 hover:bg-red-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-trash text-xl hover:translate-x-1"></i>
                                        </button>
                                        <a href="/cities/<?= $city->slug ?>" target="_blank" class="p-3 bg-indigo-100 text-indigo-700 hover:bg-indigo-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-eye text-xl hover:translate-x-1"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center space-y-4">
                                        <div class="w-24 h-24 bg-gradient-to-r from-gray-200 to-gray-300 rounded-3xl flex items-center justify-center">
                                            <i class="fas fa-map-marker-alt text-3xl text-gray-500"></i>
                                        </div>
                                        <h3 class="text-2xl font-black text-gray-900">لا توجد مدن</h3>
                                        <a href="/admin/cities/create" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl transition-all">
                                            أضف أول مدينة
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if (isset($cities) && $cities->hasPages()): ?>
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                <?= $cities->appends(request()->query())->links() ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('هل أنت متأكد من حذف هذه المدينة؟')) {
        fetch(`/admin/cities/${id}`, {
            method: 'DELETE',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
        }).then(() => location.reload());
    }
}
</script>