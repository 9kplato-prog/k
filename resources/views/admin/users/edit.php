<?php // resources/views/admin/users/edit.php ?>
<?php $user = $user ?? null; ?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">تعديل المستخدم</h1>
                    <p class="text-xl text-gray-600"><?= $user->name ?? '' ?></p>
                </div>
                <a href="/admin/users" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">القائمة</a>
            </div>
        </div>
    </header>

    <div class="max-w-2xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100">
            <form method="POST" action="/admin/users/<?= $user->id ?? '' ?>" class="space-y-8">
                @csrf @method('PUT')
                <div class="grid lg:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">الاسم <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required value="<?= old('name', $user->name ?? '') ?>" 
                               class="w-full px-8 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-emerald-200 text-xl shadow-xl">
                    </div>
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required value="<?= old('email', $user->email ?? '') ?>" 
                               class="w-full px-8 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-blue-200 text-xl shadow-xl">
                    </div>
                </div>
                <div class="grid lg:grid-cols-3 gap-8">
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">الدور</label>
                        <select name="role" class="w-full px-8 py-6 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 text-lg shadow-lg">
                            <option value="user" <?= old('role', $user->role ?? '') == 'user' ? 'selected' : '' ?>>مستخدم عادي</option>
                            <option value="owner" <?= old('role', $user->role ?? '') == 'owner' ? 'selected' : '' ?>>مالك مطعم</option>
                            <option value="admin" <?= old('role', $user->role ?? '') == 'admin' ? 'selected' : '' ?>>مدير نظام</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">الحالة</label>
                        <select name="status" class="w-full px-8 py-6 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-green-200 text-lg shadow-lg">
                            <option value="active" <?= old('status', $user->status ?? '') == 'active' ? 'selected' : '' ?>>نشط</option>
                            <option value="inactive" <?= old('status', $user->status ?? '') == 'inactive' ? 'selected' : '' ?>>غير نشط</option>
                            <option value="banned" <?= old('status', $user->status ?? '') == 'banned' ? 'selected' : '' ?>>محظور</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">رصيد النقاط</label>
                        <input type="number" name="points" value="<?= old('points', $user->points ?? 0) ?>" min="0" 
                               class="w-full px-8 py-6 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-yellow-200 text-lg shadow-lg">
                    </div>
                </div>
                <div class="flex gap-6 pt-8 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-12 py-6 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl">
                        تحديث المستخدم
                    </button>
                    <a href="/admin/users" class="flex-1 px-12 py-6 border-2 border-gray-300 text-gray-900 font-black text-xl rounded-4xl hover:bg-gray-50">
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>