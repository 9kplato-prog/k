<!-- General Settings -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900 border-b border-gray-200 pb-6">الإعدادات العامة</h2>
    
    <div class="grid lg:grid-cols-2 gap-12">
        <!-- Site Info -->
        <div class="space-y-6">
            <h3 class="text-2xl font-bold text-gray-900">معلومات الموقع</h3>
            <div>
                <label class="block text-xl font-bold text-gray-900 mb-4">اسم الموقع <span class="text-red-500">*</span></label>
                <input type="text" id="site-name" value="<?= config('app.name', 'نقطها') ?>" 
                       class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-blue-200 text-xl shadow-xl">
            </div>
            <div>
                <label class="block text-xl font-bold text-gray-900 mb-4">وصف الموقع</label>
                <textarea id="site-description" rows="4" class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-emerald-200 text-xl shadow-xl resize-vertical"><?= config('app.description', 'أفضل منصة تقييم المطاعم في السعودية') ?></textarea>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="space-y-6">
            <h3 class="text-2xl font-bold text-gray-900">بيانات الاتصال</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">رقم الهاتف</label>
                    <input type="tel" id="phone" value="<?= config('settings.phone', '966500000000') ?>" 
                           class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
                </div>
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">الواتساب</label>
                    <input type="tel" id="whatsapp" value="<?= config('settings.whatsapp', '966500000000') ?>" 
                           class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
                </div>
            </div>
            <div>
                <label class="block text-lg font-bold text-gray-900 mb-3">البريد الإلكتروني</label>
                <input type="email" id="contact-email" value="<?= config('settings.email', 'support@nuqtaha.com') ?>" 
                       class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">عنوان الموقع</label>
                    <input type="text" id="address" value="<?= config('settings.address', 'الرياض') ?>" 
                           class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
                </div>
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">سنة التأسيس</label>
                    <input type="number" id="founded-year" value="<?= config('settings.founded_year', '2025') ?>" min="2000" max="2030"
                           class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>

    <!-- Working Hours -->
    <div class="p-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-4xl">
        <h3 class="text-2xl font-bold text-blue-900 mb-8">ساعات العمل</h3>
        <div class="grid md:grid-cols-2 lg:grid-cols-7 gap-6">
            <?php 
            $days = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
            foreach($days as $index => $day): ?>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-gray-700"><?= $day ?></label>
                <div class="flex space-x-2">
                    <input type="time" class="flex-1 px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 text-sm shadow-sm" value="09:00">
                    <span class="px-3 py-3 text-gray-500 font-medium">-</span>
                    <input type="time" class="flex-1 px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 text-sm shadow-sm" value="23:00">
                </div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 text-blue-600 rounded">
                    <span class="text-xs text-gray-600">مغلق</span>
                </label>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>