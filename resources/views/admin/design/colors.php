<!-- Colors Panel -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900">لوحة الألوان الرئيسية</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Primary Color -->
        <div>
            <label class="block text-xl font-bold text-gray-900 mb-4">اللون الأساسي</label>
            <div class="relative">
                <input type="color" id="primary-color" value="<?= config('design.primary_color', '#8b5cf6') ?>" 
                       class="w-full h-20 rounded-3xl shadow-2xl border-4 border-white cursor-pointer hover:shadow-3xl transition-all absolute inset-0 opacity-80 hover:opacity-100">
                <div class="w-full h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl shadow-xl flex items-center justify-center absolute inset-0">
                    <i class="fas fa-circle text-3xl text-white"></i>
                </div>
            </div>
            <p class="text-sm text-gray-600 mt-3">#8b5cf6</p>
        </div>

        <!-- Secondary Color -->
        <div>
            <label class="block text-xl font-bold text-gray-900 mb-4">اللون الثانوي</label>
            <input type="color" id="secondary-color" value="<?= config('design.secondary_color', '#10b981') ?>" 
                   class="w-full h-20 rounded-3xl shadow-2xl border-4 border-white cursor-pointer hover:shadow-3xl transition-all">
        </div>

        <!-- Background Color -->
        <div>
            <label class="block text-xl font-bold text-gray-900 mb-4">خلفية الصفحة</label>
            <input type="color" id="bg-color" value="<?= config('design.bg_color', '#f8fafc') ?>" 
                   class="w-full h-20 rounded-3xl shadow-2xl border-4 border-white cursor-pointer hover:shadow-3xl transition-all">
        </div>

        <!-- Text Color -->
        <div>
            <label class="block text-xl font-bold text-gray-900 mb-4">لون النص</label>
            <input type="color" id="text-color" value="<?= config('design.text_color', '#1e293b') ?>" 
                   class="w-full h-20 rounded-3xl shadow-2xl border-4 border-white cursor-pointer hover:shadow-3xl transition-all">
        </div>
    </div>

    <!-- Advanced Colors -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 bg-gradient-to-r from-purple-50 to-pink-50 rounded-4xl">
        <div>
            <h4 class="text-xl font-bold text-purple-900 mb-4">ألوان الأزرار</h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-2 block">عادي</label>
                    <input type="color" id="button-normal" value="#6366f1" class="w-full h-16 rounded-2xl shadow-lg">
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-2 block">الضغط</label>
                    <input type="color" id="button-hover" value="#4f46e5" class="w-full h-16 rounded-2xl shadow-lg">
                </div>
            </div>
        </div>
        <div>
            <h4 class="text-xl font-bold text-emerald-900 mb-4">ألوان النجوم</h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-2 block">ملونة</label>
                    <input type="color" id="star-filled" value="#fbbf24" class="w-full h-16 rounded-2xl shadow-lg">
                </div>
                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-2 block">فارغة</label>
                    <input type="color" id="star-empty" value="#d1d5db" class="w-full h-16 rounded-2xl shadow-lg">
                </div>
            </div>
        </div>
    </div>
</div>