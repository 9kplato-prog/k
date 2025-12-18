<?php
// resources/views/admin/restaurants/edit.php - نموذج تعديل مطعم المتكامل
$restaurant = $restaurant ?? null;
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">تعديل مطعم</h1>
                    <p class="text-xl text-gray-600 mt-2"><?= $restaurant->name ?? '' ?></p>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <a href="/admin/restaurants/<?= $restaurant->id ?? '' ?>" class="px-8 py-4 bg-blue-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl hover:bg-blue-600 hover:-translate-y-1 transition-all">
                        <i class="fas fa-eye mr-2"></i>عرض المطعم
                    </a>
                    <a href="/admin/restaurants" class="group inline-flex items-center px-8 py-4 bg-gray-500 text-white font-bold text-lg rounded-3xl shadow-xl hover:shadow-2xl hover:bg-gray-600 hover:-translate-y-1 transition-all">
                        <i class="fas fa-arrow-right mr-2 group-hover:translate-x-1 transition-transform"></i>
                        العودة للقائمة
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-6">
        <!-- Edit Form -->
        <div class="bg-white rounded-4xl shadow-2xl overflow-hidden border border-gray-100">
            <form method="POST" action="/admin/restaurants/<?= $restaurant->id ?? '' ?>" enctype="multipart/form-data" id="restaurant-form" class="p-12">
                @csrf @method('PUT')
                
                <!-- Basic Info Row -->
                <div class="grid lg:grid-cols-2 gap-12 mb-12">
                    <!-- Restaurant Name -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">اسم المطعم <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                <i class="fas fa-store text-gray-400 text-2xl"></i>
                            </div>
                            <input type="text" name="name" required 
                                   class="w-full pr-16 pl-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition-all text-xl placeholder-gray-500 shadow-xl hover:shadow-2xl"
                                   placeholder="أدخل اسم المطعم بالكامل" value="<?= old('name', $restaurant->name ?? '') ?>">
                            <?php if ($errors->has('name')): ?>
                            <p class="mt-3 text-red-600 text-lg flex items-center space-x-2 space-x-reverse">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?= $errors->first('name') ?></span>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">فئة المطعم <span class="text-red-500">*</span></label>
                        <select name="category" required class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-purple-200 focus:border-purple-400 transition-all text-xl shadow-xl hover:shadow-2xl">
                            <option value="">اختر فئة المطعم</option>
                            <option value="arabic" <?= old('category', $restaurant->category ?? '') == 'arabic' ? 'selected' : '' ?>>عربي</option>
                            <option value="fastfood" <?= old('category', $restaurant->category ?? '') == 'fastfood' ? 'selected' : '' ?>>وجبات سريعة</option>
                            <option value="italian" <?= old('category', $restaurant->category ?? '') == 'italian' ? 'selected' : '' ?>>إيطالي</option>
                            <option value="cafe" <?= old('category', $restaurant->category ?? '') == 'cafe' ? 'selected' : '' ?>>مقهى</option>
                            <option value="seafood" <?= old('category', $restaurant->category ?? '') == 'seafood' ? 'selected' : '' ?>>مأكولات بحرية</option>
                            <option value="asian" <?= old('category', $restaurant->category ?? '') == 'asian' ? 'selected' : '' ?>>آسيوي</option>
                        </select>
                    </div>
                </div>

                <!-- Contact Info Row -->
                <div class="grid lg:grid-cols-2 gap-12 mb-12">
                    <!-- Phone -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">رقم الهاتف <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400 text-2xl"></i>
                            </div>
                            <input type="tel" name="phone" required 
                                   class="w-full pr-16 pl-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-green-200 focus:border-green-400 transition-all text-xl placeholder-gray-500 shadow-xl hover:shadow-2xl"
                                   placeholder="966xxxxxxxxx" value="<?= old('phone', $restaurant->phone ?? '') ?>">
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">واتساب</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                <i class="fab fa-whatsapp text-green-500 text-2xl"></i>
                            </div>
                            <input type="tel" name="whatsapp" 
                                   class="w-full pr-16 pl-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-green-200 focus:border-green-400 transition-all text-xl placeholder-gray-500 shadow-xl hover:shadow-2xl"
                                   placeholder="966xxxxxxxxx" value="<?= old('whatsapp', $restaurant->whatsapp ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Location Row -->
                <div class="grid lg:grid-cols-2 gap-12 mb-12">
                    <!-- City -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">المدينة <span class="text-red-500">*</span></label>
                        <select name="city" required class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-blue-200 focus:border-blue-400 transition-all text-xl shadow-xl hover:shadow-2xl">
                            <option value="">اختر المدينة</option>
                            <option value="riyadh" <?= old('city', $restaurant->city ?? '') == 'riyadh' ? 'selected' : '' ?>>الرياض</option>
                            <option value="jeddah" <?= old('city', $restaurant->city ?? '') == 'jeddah' ? 'selected' : '' ?>>جدة</option>
                            <option value="dammam" <?= old('city', $restaurant->city ?? '') == 'dammam' ? 'selected' : '' ?>>الدمام</option>
                            <option value="khobar" <?= old('city', $restaurant->city ?? '') == 'khobar' ? 'selected' : '' ?>>الخبر</option>
                            <option value="mecca" <?= old('city', $restaurant->city ?? '') == 'mecca' ? 'selected' : '' ?>>مكة</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-2xl font-black text-gray-900 mb-6">العنوان الكامل <span class="text-red-500">*</span></label>
                        <textarea name="address" rows="3" required 
                                  class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 transition-all text-xl placeholder-gray-500 shadow-xl hover:shadow-2xl resize-vertical"
                                  placeholder="الحي، الشارع، رقم المبنى..."><?= old('address', $restaurant->address ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Current Images Preview -->
                <?php if ($restaurant->images ?? false): ?>
                <div class="mb-12">
                    <label class="block text-2xl font-black text-gray-900 mb-6">الصور الحالية</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                        <?php 
                        $images = json_decode($restaurant->images ?? '[]', true);
                        foreach ($images as $index => $image): 
                        ?>
                        <div class="group relative overflow-hidden rounded-3xl shadow-xl hover:shadow-2xl transition-all">
                            <img src="<?= assets_url('storage/' . $image) ?>" 
                                 alt="صورة <?= $index + 1 ?>" class="w-full h-48 object-cover group-hover:scale-110 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="text-white font-bold text-lg bg-black/50 px-4 py-2 rounded-xl">صورة <?= $index + 1 ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- New Images Upload -->
                <div class="mb-12">
                    <label class="block text-2xl font-black text-gray-900 mb-6">صور جديدة (اختياري)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-4xl p-12 text-center hover:border-emerald-400 hover:bg-emerald-50 transition-all cursor-pointer group">
                        <input type="file" name="new_images[]" multiple accept="image/*" id="images-upload" class="hidden">
                        <label for="images-upload" class="cursor-pointer w-full h-full flex flex-col items-center justify-center">
                            <i class="fas fa-cloud-upload-alt text-6xl text-gray-400 group-hover:text-emerald-500 mb-6 transition-all"></i>
                            <h3 class="text-2xl font-black text-gray-900 group-hover:text-emerald-600 mb-4 transition-all">إضافة صور جديدة</h3>
                            <p class="text-xl text-gray-600 max-w-md mx-auto">JPG, PNG - الحد الأقصى 10 صور إضافية</p>
                            <div id="images-preview" class="flex flex-wrap gap-4 mt-8 justify-center hidden"></div>
                        </label>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-16">
                    <label class="block text-2xl font-black text-gray-900 mb-6">وصف المطعم</label>
                    <textarea name="description" rows="8" 
                              class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition-all text-xl placeholder-gray-500 shadow-xl hover:shadow-2xl resize-vertical"
                              placeholder="وصف مفصل عن المطعم، أفضل الأطباق، ساعات العمل، المميزات..."><?= old('description', $restaurant->description ?? '') ?></textarea>
                </div>

                <!-- Additional Info -->
                <div class="grid lg:grid-cols-3 gap-8 mb-16">
                    <!-- Delivery Time -->
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">وقت التوصيل المتوقع</label>
                        <input type="text" name="delivery_time" 
                               class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-yellow-200 focus:border-yellow-400 transition-all text-lg shadow-lg"
                               placeholder="25-35 دقيقة" value="<?= old('delivery_time', $restaurant->delivery_time ?? '') ?>">
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">نطاق الأسعار</label>
                        <select name="price_range" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-pink-200 focus:border-pink-400 transition-all text-lg shadow-lg">
                            <option value="">اختر نطاق الأسعار</option>
                            <option value="cheap" <?= old('price_range', $restaurant->price_range ?? '') == 'cheap' ? 'selected' : '' ?>>رخيص (20-50 ريال)</option>
                            <option value="medium" <?= old('price_range', $restaurant->price_range ?? '') == 'medium' ? 'selected' : '' ?>>متوسط (50-100 ريال)</option>
                            <option value="expensive" <?= old('price_range', $restaurant->price_range ?? '') == 'expensive' ? 'selected' : '' ?>>غالي (100+ ريال)</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">الحالة</label>
                        <select name="status" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition-all text-lg shadow-lg">
                            <option value="pending" <?= old('status', $restaurant->status ?? '') == 'pending' ? 'selected' : '' ?>>في انتظار المراجعة</option>
                            <option value="approved" <?= old('status', $restaurant->status ?? '') == 'approved' ? 'selected' : '' ?>>معتمد</option>
                            <option value="rejected" <?= old('status', $restaurant->status ?? '') == 'rejected' ? 'selected' : '' ?>>مرفوض</option>
                        </select>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-6 pt-8 border-t border-gray-200">
                    <button type="submit" id="submit-btn" class="flex-1 group relative px-12 py-6 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all flex items-center justify-center space-x-4 space-x-reverse">
                        <i class="fas fa-save text-3xl group-hover:translate-x-1 transition-transform"></i>
                        <span>تحديث المطعم</span>
                        <div class="loading-spinner hidden absolute inset-0 flex items-center justify-center">
                            <div class="w-12 h-12 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                        </div>
                    </button>
                    
                    <a href="/admin/restaurants" class="flex-1 inline-flex items-center justify-center px-12 py-6 border-2 border-gray-300 text-gray-900 font-black text-2xl rounded-4xl hover:border-gray-400 hover:bg-gray-50 hover:shadow-xl transition-all">
                        <i class="fas fa-times mr-3"></i>
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Images Preview (New Images)
document.getElementById('images-upload').addEventListener('change', function(e) {
    const files = e.target.files;
    const preview = document.getElementById('images-preview');
    preview.classList.remove('hidden');
    preview.innerHTML = '';
    
    Array.from(files).slice(0, 10).forEach((file, index) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative w-24 h-24 rounded-2xl overflow-hidden bg-gray-100 shadow-lg group cursor-pointer';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    <button type="button" class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-all shadow-lg opacity-0 group-hover:opacity-100" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="absolute bottom-1 left-1 right-1 bg-black/50 text-white text-xs text-center rounded py-1 opacity-0 group-hover:opacity-100 transition-opacity">جديدة <?= index + 1 ?></div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
});

// Form Submission
document.getElementById('restaurant-form').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submit-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const icon = submitBtn.querySelector('i');
    const text = submitBtn.querySelector('span');
    
    submitBtn.disabled = true;
    icon.style.opacity = '0';
    loadingSpinner.classList.remove('hidden');
    text.textContent = 'جاري التحديث...';
});

// Auto-format phone numbers
document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/D/g, '');
        if (value.startsWith('966')) {
            value = '966' + value.substring(3);
        } else if (value.startsWith('05')) {
            value = '9665' + value.substring(2);
        } else if (value.length > 9) {
            value = '9665' + value.substring(value.length - 7);
        }
        e.target.value = value;
    });
});
</script>