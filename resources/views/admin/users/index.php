<?php
// resources/views/admin/users/index.php - قائمة المستخدمين
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">إدارة المستخدمين</h1>
                    <p class="text-xl text-gray-600 mt-2"><?= $totalUsers ?? 0 ?> مستخدم | <?= $activeUsers ?? 0 ?> نشط</p>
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
                               placeholder="الاسم أو البريد...">
                    </div>
                </div>
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">الحالة</label>
                    <select name="status" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-blue-200">
                        <option value="">الكل</option>
                        <option value="active" <?= ($_GET['status'] ?? '') == 'active' ? 'selected' : '' ?>>نشط</option>
                        <option value="inactive" <?= ($_GET['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>غير نشط</option>
                        <option value="banned" <?= ($_GET['status'] ?? '') == 'banned' ? 'selected' : '' ?>>محظور</option>
                    </select>
                </div>
                <div class="min-w-[200px]">
                    <label class="block text-lg font-bold text-gray-900 mb-3">الدور</label>
                    <select name="role" class="w-full px-6 py-4 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-purple-200">
                        <option value="">الكل</option>
                        <option value="user" <?= ($_GET['role'] ?? '') == 'user' ? 'selected' : '' ?>>مستخدم</option>
                        <option value="owner" <?= ($_GET['role'] ?? '') == 'owner' ? 'selected' : '' ?>>مالك مطعم</option>
                        <option value="admin" <?= ($_GET['role'] ?? '') == 'admin' ? 'selected' : '' ?>>مدير</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl">
                        بحث
                    </button>
                    <a href="/admin/users" class="px-10 py-4 bg-gray-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:bg-gray-600">مسح</a>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">#</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المستخدم</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">البريد</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الدور</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">النقاط</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الحالة</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">آخر دخول</th>
                            <th class="px-8 py-6 text-right text-lg font-black text-gray-900">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($users->count() > 0): ?>
                            <?php foreach ($users as $index => $user): ?>
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-8 py-6 font-bold text-xl text-gray-900"><?= $user->id ?></td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-4 space-x-reverse">
                                        <img src="<?= $user->avatar ? assets_url('images/avatars/' . $user->avatar) : assets_url('images/avatar-default.jpg') ?>" 
                                             class="w-16 h-16 rounded-3xl object-cover shadow-lg" alt="<?= $user->name ?>">
                                        <div>
                                            <h4 class="font-black text-xl text-gray-900"><?= $user->name ?></h4>
                                            <p class="text-gray-600"><?= $user->phone ?? 'غير محدد' ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 font-semibold text-lg text-gray-900"><?= $user->email ?></td>
                                <td class="px-8 py-6">
                                    <?php 
                                    $roles = [
                                        'admin' => ['bg-purple-100 text-purple-800', 'مدير النظام'],
                                        'owner' => ['bg-emerald-100 text-emerald-800', 'مالك مطعم'],
                                        'user' => ['bg-blue-100 text-blue-800', 'مستخدم']
                                    ];
                                    $roleClass = $roles[$user->role ?? 'user'][0] ?? 'bg-gray-100 text-gray-800';
                                    $roleText = $roles[$user->role ?? 'user'][1] ?? 'غير محدد';
                                    ?>
                                    <span class="inline-flex items-center px-6 py-3 <?= $roleClass ?> font-bold rounded-2xl shadow-sm">
                                        <?= $roleText ?>
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <div class="w-10 h-10 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                            <?= $user->points ?? 0 ?>
                                        </div>
                                        <span class="font-black text-2xl text-gray-900"><?= number_format($user->points ?? 0) ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <?php 
                                    $statusClass = [
                                        'active' => 'bg-emerald-100 text-emerald-800',
                                        'inactive' => 'bg-gray-100 text-gray-800', 
                                        'banned' => 'bg-red-100 text-red-800'
                                    ];
                                    $status = $user->status ?? 'active';
                                    ?>
                                    <span class="inline-flex items-center px-6 py-3 bg-white <?= $statusClass[$status] ?? '' ?> border font-bold rounded-2xl shadow-sm">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-gray-700 font-semibold">
                                    <?= $user->last_login ? $user->last_login->format('Y-m-d H:i') : 'لم يدخل' ?>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <a href="/admin/users/<?= $user->id ?>/edit" class="group p-3 bg-blue-100 text-blue-700 hover:bg-blue-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-edit text-xl group-hover:translate-x-1"></i>
                                        </a>
                                        <a href="/admin/users/<?= $user->id ?>" class="group p-3 bg-indigo-100 text-indigo-700 hover:bg-indigo-500 hover:text-white rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-eye text-xl group-hover:translate-x-1"></i>
                                        </a>
                                        <button onclick="toggleStatus(<?= $user->id ?>, '<?= $user->status ?? 'active' ?>')" 
                                                class="p-3 <?= $user->status == 'active' ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-500 hover:text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-500 hover:text-white' ?> rounded-2xl hover:shadow-xl transition-all">
                                            <i class="fas fa-power-off text-xl"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center space-y-4">
                                        <div class="w-24 h-24 bg-gradient-to-r from-gray-200 to-gray-300 rounded-3xl flex items-center justify-center">
                                            <i class="fas fa-users text-3xl text-gray-500"></i>
                                        </div>
                                        <h3 class="text-2xl font-black text-gray-900">لا يوجد مستخدمين</h3>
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

<script>
function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    if (confirm(`هل تريد ${newStatus === 'active' ? 'تفعيل' : 'تعطيل'} هذا المستخدم؟`)) {
        fetch(`/admin/users/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({status: newStatus})
        }).then(response => response.json()).then(data => {
            if (data.success) location.reload();
        });
    }
}
</script>