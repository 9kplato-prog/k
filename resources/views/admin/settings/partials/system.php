<!-- System Settings -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900 border-b border-gray-200 pb-6">إعدادات النظام المتقدمة</h2>
    
    <div class="grid lg:grid-cols-2 gap-12">
        <!-- Admin Permissions -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">صلاحيات الإدارة</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-4xl border border-purple-200">
                    <div>
                        <h4 class="text-xl font-bold text-purple-900">المديرون</h4>
                        <p class="text-sm text-gray-600">عدد المديرين المسجلين: <span class="font-bold text-purple-700">3</span></p>
                    </div>
                    <a href="/admin/users?role=admin" class="px-6 py-3 bg-purple-600 text-white font-bold rounded-3xl hover:bg-purple-700 transition-all">إدارة</a>
                </div>
                <div class="p-6 bg-gradient-to-r from-emerald-50 to-green-50 rounded-4xl border border-emerald-200">
                    <label class="flex items-center justify-between">
                        <span class="font-bold text-lg text-emerald-900">السماح بتسجيل مدير جديد</span>
                        <label class="relative inline-flex items-center cursor-pointer ml-4">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </label>
                </div>
            </div>
        </div>

        <!-- Maintenance Mode -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">وضع الصيانة</h3>
            <div class="space-y-6">
                <div class="flex items-center p-8 bg-gradient-to-r from-orange-50 to-red-50 rounded-4xl border-4 border-orange-200">
                    <div class="flex-1">
                        <h4 class="text-xl font-bold text-orange-900 mb-2">وضع الصيانة</h4>
                        <p class="text-sm text-gray-600">إيقاف النظام مؤقتاً للصيانة</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="maintenance-mode" class="sr-only peer">
                        <div class="w-16 h-8 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-orange-600 shadow-lg"></div>
                    </label>
                </div>
                <div id="maintenance-message" class="hidden p-6 bg-orange-100 border border-orange-300 rounded-4xl">
                    <label class="block text-lg font-bold text-orange-900 mb-4">رسالة الصيانة</label>
                    <textarea rows="4" class="w-full px-6 py-4 border-2 border-orange-300 rounded-3xl focus:ring-4 focus:border-orange-400 text-lg resize-vertical" placeholder="النظام تحت الصيانة... سيتم إعادة التشغيل قريباً"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Backup & Cache -->
    <div class="grid md:grid-cols-3 gap-8 p-8 bg-gradient-to-r from-gray-50 to-gray-100 rounded-4xl">
        <div class="text-center p-8 bg-white rounded-4xl shadow-xl hover:shadow-2xl transition-all group">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-emerald-500 to-green-500 rounded-4xl flex items-center justify-center text-2xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                <i class="fas fa-download"></i>
            </div>
            <h4 class="font-bold text-xl text-gray-900 mb-4">نسخ احتياطي</h4>
            <p class="text-gray-600 mb-6">تصدير قاعدة البيانات</p>
            <button class="px-8 py-3 bg-emerald-600 text-white font-bold rounded-3xl hover:bg-emerald-700 shadow-xl hover:shadow-2xl transition-all">تصدير</button>
        </div>
        <div class="text-center p-8 bg-white rounded-4xl shadow-xl hover:shadow-2xl transition-all group">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-4xl flex items-center justify-center text-2xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                <i class="fas fa-broom"></i>
            </div>
            <h4 class="font-bold text-xl text-gray-900 mb-4">تنظيف الكاش</h4>
            <p class="text-gray-600 mb-6">مسح جميع ملفات الكاش</p>
            <button class="px-8 py-3 bg-blue-600 text-white font-bold rounded-3xl hover:bg-blue-700 shadow-xl hover:shadow-2xl transition-all">تنظيف</button>
        </div>
        <div class="text-center p-8 bg-white rounded-4xl shadow-xl hover:shadow-2xl transition-all group">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-purple-500 to-pink-500 rounded-4xl flex items-center justify-center text-2xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                <i class="fas fa-bolt"></i>
            </div>
            <h4 class="font-bold text-xl text-gray-900 mb-4">تحديث فوري</h4>
            <p class="text-gray-600 mb-6">تطبيق التغييرات فوراً</p>
            <button class="px-8 py-3 bg-purple-600 text-white font-bold rounded-3xl hover:bg-purple-700 shadow-xl hover:shadow-2xl transition-all">تحديث</button>
        </div>
    </div>
</div>

<script>
// Maintenance Mode Toggle
document.getElementById('maintenance-mode')?.addEventListener('change', function(e) {
    document.getElementById('maintenance-message').classList.toggle('hidden', !e.target.checked);
});
</script>