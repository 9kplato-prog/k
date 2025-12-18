<?php
// resources/views/admin/restaurants/index.php - صفحة إدارة المطاعم المتكاملة
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">إدارة المطاعم</h1>
                    <p class="text-xl text-gray-600 mt-2">
                        <?= $totalRestaurants ?? 0 ?> مطعم مسجل | 
                        <?= $pendingRestaurants ?? 0 ?> في انتظار الموافقة
                    </p>
                </div>
                <a href="/admin/restaurants/create" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-black text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                    <i class="fas fa-plus mr-3 group-hover:translate-x-1 transition-transform"></i>
                    مطعم جديد
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Filters & Search -->
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100 mb-8">
            <form method="GET" class="flex flex-wrap items-end gap-6">
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">البحث</label>
                    <div class="relative">
                        <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" 
                               class="w-full pl-12 pr-12 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent text-lg shadow-inner" 
                               placeholder="اسم المطعم أو المدينة...">
                    </div>
                </div>
                
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">الحالة</label>
                    <select name="status" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-blue-200 focus:border-transparent text-lg">
                        <option value="">الكل</option>
                        <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>في انتظار المراجعة</option>
                        <option value="approved" <?= ($_GET['status'] ?? '') == 'approved' ? 'selected' : '' ?>>معتمد</option>
                        <option value="rejected" <?= ($_GET['status'] ?? '') == 'rejected' ? 'selected' : '' ?>>مرفوض</option>
                    </select>
                </div>
                
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">المدينة</label>
                    <select name="city" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-purple-200 focus:border-transparent text-lg">
                        <option value="">الكل</option>
                        <option value="riyadh" <?= ($_GET['city'] ?? '') == 'riyadh' ? 'selected' : '' ?>>الرياض</option>
                        <option value="jeddah" <?= ($_GET['city'] ?? '') == 'jeddah' ? 'selected' : '' ?>>جدة</option>
                        <option value="dammam" <?= ($_GET['city'] ?? '') == 'dammam' ? 'selected' : '' ?>>الدمام</option>
                    </select>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>بحث
                    </button>
                    <a href="/admin/restaurants" class="px-10 py-4 bg-gray-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl hover:bg-gray-600 hover:-translate-y-1 transition-all whitespace-nowrap">
                        مسح الفلاتر
                    </a>
                </div>
            </form>
        </div>

        <!-- Restaurants Table -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Table Header -->
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-black text-gray-900">قائمة المطاعم</h2>
                    <div class="flex items-center space-x-3 space-x-reverse text-sm text-gray-600">
                        <span>عرض: <?= $restaurants->count() ?> من <?= $totalRestaurants ?? 0 ?></span>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">#</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المطعم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التقييم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المدينة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الحالة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">التاريخ</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($restaurants->count() > 0): ?>
                            <?php foreach ($restaurants as $index => $restaurant): ?>
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <!-- ID -->
                                <td class="px-8 py-6 font-bold text-xl text-gray-900">
                                    <?= $restaurant->id ?>
                                </td>
                                
                                <!-- Restaurant Info -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <img src="<?= $restaurant->image ? assets_url('images/restaurants/' . $restaurant->image) : assets_url('images/placeholder.jpg') ?>" 
                                             alt="<?= $restaurant->name ?>" class="w-16 h-16 rounded-2xl object-cover shadow-lg">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-black text-xl text-gray-900 truncate group-hover:text-emerald-600 transition-colors"><?= $restaurant->name ?></h4>
                                            <p class="text-gray-600"><?= $restaurant->category ?></p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Rating -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <div class="flex text-yellow-400 text-2xl">
                                            <?php for($i=0; $i<5; $i++): ?>
                                                <i class="fas fa-star <?= $i < $restaurant->rating ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="font-black text-2xl text-gray-900"><?= number_format($restaurant->rating ?? 0, 1) ?></span>
                                        <span class="text-sm text-gray-500">(<?= $restaurant->reviews_count ?? 0 ?>)</span>
                                    </div>
                                </td>
                                
                                <!-- City -->
                                <td class="px-8 py-6">
                                    <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 font-bold rounded-2xl text-lg">
                                        <i class="fas fa-map-marker-alt mr-2"></i>
                                        <?= $restaurant->city ?>
                                    </span>
                                </td>
                                
                                <!-- Status -->
                                <td class="px-8 py-6">
                                    <?php 
                                    $statusClass = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200'
                                    ];
                                    $statusText = [
                                        'pending' => 'في انتظار المراجعة',
                                        'approved' => 'معتمد',
                                        'rejected' => 'مرفوض'
                                    ];
                                    $status = $restaurant->status ?? 'pending';
                                    ?>
                                    <span class="inline-flex items-center px-6 py-3 bg-white <?= $statusClass[$status] ?? 'bg-gray-100 text-gray-800' ?> border font-bold rounded-2xl shadow-sm">
                                        <?= $statusText[$status] ?? 'غير محدد' ?>
                                    </span>
                                </td>
                                
                                <!-- Date -->
                                <td class="px-8 py-6 text-gray-700 font-semibold">
                                    <?= $restaurant->created_at ? $restaurant->created_at->format('Y-m-d') : '-' ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <a href="/admin/restaurants/<?= $restaurant->id ?>/edit" 
                                           class="group p-3 bg-blue-100 text-blue-700 hover:bg-blue-500 hover:text-white rounded-2xl hover:shadow-xl transition-all flex items-center justify-center"
                                           title="تعديل">
                                            <i class="fas fa-edit text-xl group-hover:translate-x-1 transition-transform"></i>
                                        </a>
                                        
                                        <?php if ($restaurant->status == 'pending'): ?>
                                        <form method="POST" action="/admin/restaurants/<?= $restaurant->id ?>/approve" class="inline">
                                            @csrf
                                            <button type="submit" class="p-3 bg-emerald-100 text-emerald-700 hover:bg-emerald-500 hover:text-white rounded-2xl hover:shadow-xl transition-all flex items-center justify-center" title="موافقة">
                                                <i class="fas fa-check text-xl hover:translate-x-1 transition-transform"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        
                                        <button onclick="confirmDelete(<?= $restaurant->id ?>)" 
                                                class="p-3 bg-red-100 text-red-700 hover:bg-red-500 hover:text-white rounded-2xl hover:shadow-xl transition-all flex items-center justify-center" title="حذف">
                                            <i class="fas fa-trash text-xl hover:translate-x-1 transition-transform"></i>
                                        </button>
                                        
                                        <a href="/restaurant/<?= $restaurant->id ?>" target="_blank" class="p-3 bg-gray-100 text-gray-700 hover:bg-gray-500 hover:text-white rounded-2xl hover:shadow-xl transition-all flex items-center justify-center" title="عرض">
                                            <i class="fas fa-eye text-xl hover:translate-x-1 transition-transform"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center space-y-4">
                                        <div class="w-24 h-24 bg-gradient-to-r from-gray-200 to-gray-300 rounded-3xl flex items-center justify-center mx-auto">
                                            <i class="fas fa-restaurant text-3xl text-gray-500"></i>
                                        </div>
                                        <h3 class="text-2xl font-black text-gray-900">لا توجد مطاعم</h3>
                                        <p class="text-lg text-gray-600 max-w-md">لم يتم العثور على مطاعم تطابق شروط البحث</p>
                                        <a href="/admin/restaurants/create" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                                            أضف أول مطعم
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if (isset($restaurants) && $restaurants->hasPages()): ?>
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                <?= $restaurants->appends(request()->query())->links() ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Confirm Delete
function confirmDelete(id) {
    if (confirm('هل أنت متأكد من حذف هذا المطعم؟ هذا الإجراء لا يمكن التراجع عنه.')) {
        fetch(`/admin/restaurants/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

// Search on Enter
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            this.closest('form').submit();
        }
    });
});
</script>