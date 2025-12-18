<!-- Notifications Settings -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900 border-b border-gray-200 pb-6">إعدادات الإشعارات</h2>
    
    <div class="grid lg:grid-cols-2 gap-12">
        <!-- Email Settings -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">إعدادات البريد الإلكتروني</h3>
            <div class="space-y-6">
                <div class="flex items-center p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-4xl">
                    <div class="flex-1">
                        <label class="block text-lg font-bold text-blue-900 mb-2">حالة البريد</label>
                        <p class="text-sm text-gray-600">تشغيل/إيقاف إرسال البريد الإلكتروني</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="email-enabled" checked class="sr-only peer">
                        <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">خادم SMTP</label>
                    <input type="text" id="smtp-host" value="smtp.gmail.com" placeholder="smtp.gmail.com"
                           class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg shadow-lg">
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">المنفذ</label>
                        <input type="number" id="smtp-port" value="587" class="w-full px-4 py-3 border rounded-2xl">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">اسم المستخدم</label>
                        <input type="email" id="smtp-username" value="" class="w-full px-4 py-3 border rounded-2xl">
                    </div>
                </div>
            </div>
        </div>

        <!-- SMS Settings -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">إعدادات الرسائل القصيرة</h3>
            <div class="space-y-6">
                <div class="flex items-center p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-4xl">
                    <div class="flex-1">
                        <label class="block text-lg font-bold text-emerald-900 mb-2">حالة SMS</label>
                        <p class="text-sm text-gray-600">تشغيل/إيقاف رسائل SMS</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="sms-enabled" class="sr-only peer">
                        <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-lg font-bold text-gray-900 mb-3">مزود الخدمة</label>
                        <select id="sms-provider" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg">
                            <option value="twilio">Twilio</option>
                            <option value="nextrway">Nextrway</option>
                            <option value="smsapi">SMS API</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-lg font-bold text-gray-900 mb-3">رقم المرسل</label>
                        <input type="text" id="sms-sender" value="Nuqtaha" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4 text-lg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Types -->
    <div class="grid md:grid-cols-3 gap-8 p-8 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-4xl">
        <?php 
        $notifications = [
            ['id' => 'welcome', 'name' => 'رسائل الترحيب', 'icon' => 'fa-user-plus'],
            ['id' => 'review-approved', 'name' => 'موافقة التقييمات', 'icon' => 'fa-star'],
            ['id' => 'points-earned', 'name' => 'كسب النقاط', 'icon' => 'fa-coins'],
            ['id' => 'level-up', 'name' => 'ترقية المستوى', 'icon' => 'fa-trophy'],
            ['id' => 'withdrawal', 'name' => 'السحوبات', 'icon' => 'fa-wallet'],
            ['id' => 'top100', 'name' => 'أفضل 100', 'icon' => 'fa-crown']
        ];
        foreach($notifications as $notif): ?>
        <div class="text-center p-6 bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all group">
            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-3xl flex items-center justify-center text-2xl text-white shadow-2xl group-hover:scale-110 transition-transform">
                <i class="fas <?= $notif['icon'] ?>"></i>
            </div>
            <h4 class="font-bold text-xl text-gray-900 mb-3"><?= $notif['name'] ?></h4>
            <label class="flex items-center justify-center space-x-2 cursor-pointer">
                <input type="checkbox" checked class="w-5 h-5 text-indigo-600 rounded">
                <span class="text-sm font-semibold text-indigo-700">مفعل</span>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>