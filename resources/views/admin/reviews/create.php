<?php // resources/views/admin/reviews/create.php - إضافة تقييم يدوي (اختياري) ?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <h1 class="text-4xl font-black text-gray-900">إضافة تقييم يدوي</h1>
                <a href="/admin/reviews" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">العودة</a>
            </div>
        </div>
    </header>

    <div class="max-w-2xl mx-auto py-12 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100">
            <form method="POST" action="/admin/reviews" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <div class="grid lg:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">المستخدم</label>
                        <select name="user_id" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4">
                            <!-- Populate from users -->
                            <option value="">اختر المستخدم</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">المطعم</label>
                        <select name="restaurant_id" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4">
                            <!-- Populate from restaurants -->
                            <option value="">اختر المطعم</option>
                        </select>
                    </div>
                </div>
                <div class="grid lg:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">التقييم <span class="text-red-500">*</span></label>
                        <select name="rating" required class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl text-2xl">
                            <option value="5">⭐⭐⭐⭐⭐ ممتاز (5)</option>
                            <option value="4">⭐⭐⭐⭐ جيد جداً (4)</option>
                            <option value="3">⭐⭐⭐ جيد (3)</option>
                            <option value="2">⭐⭐ متوسط (2)</option>
                            <option value="1">⭐ ضعيف (1)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">الحالة</label>
                        <select name="status" class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl text-2xl">
                            <option value="approved">معتمد</option>
                            <option value="pending">في الانتظار</option>
                            <option value="rejected">مرفوض</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">التعليق</label>
                    <textarea name="comment" rows="6" class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 text-xl resize-vertical"></textarea>
                </div>
                <div class="flex gap-6 pt-8 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-12 py-6 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl">
                        حفظ التقييم
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>