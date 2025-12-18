<?php // resources/views/admin/cities/edit.php ?>
<?php $city = $city ?? null; ?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">تعديل المدينة</h1>
                    <p class="text-xl text-gray-600"><?= $city->name ?? '' ?></p>
                </div>
                <a href="/admin/cities" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600 transition-all">القائمة</a>
            </div>
        </div>
    </header>

    <div class="max-w-2xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100">
            <form method="POST" action="/admin/cities/<?= $city->id ?? '' ?>" class="space-y-8">
                @csrf @method('PUT')
                <div>
                    <label class="block text-2xl font-black text-gray-900 mb-6">اسم المدينة <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                            <i class="fas fa-map-marker-alt text-gray-400 text-2xl"></i>
                        </div>
                        <input type="text" name="name" required value="<?= old('name', $city->name ?? '') ?>" 
                               class="w-full pr-16 pl-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-emerald-200 text-xl shadow-xl">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">رمز المدينة</label>
                        <input type="text" name="code" value="<?= old('code', $city->code ?? '') ?>" 
                               class="w-full px-6 py-6 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-blue-200 text-lg shadow-lg">
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">رمز URL (Slug)</label>
                        <input type="text" name="slug" value="<?= old('slug', $city->slug ?? '') ?>" 
                               class="w-full px-6 py-6 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-purple-200 text-lg shadow-lg">
                    </div>
                </div>

                <div class="flex gap-6 pt-8 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-12 py-6 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl transition-all">
                        <i class="fas fa-save mr-3"></i>تحديث المدينة
                    </button>
                    <a href="/admin/cities" class="flex-1 px-12 py-6 border-2 border-gray-300 text-gray-900 font-black text-xl rounded-4xl hover:bg-gray-50 transition-all">
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>