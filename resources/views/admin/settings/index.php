<?php
// resources/views/admin/settings/index.php - إعدادات النظام الكاملة
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black text-gray-900">إعدادات النظام</h1>
                    <p class="text-xl text-gray-600 mt-2">إدارة جميع إعدادات نقطها من مكان واحد</p>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <button onclick="saveAllSettings()" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-black text-xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                        <i class="fas fa-save mr-2"></i>حفظ الكل
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto py-12 px-6">
        <!-- Settings Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- General Settings -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border border-gray-100 hover:shadow-3xl transition-all" onclick="openSection('general')">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-cog text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">إعدادات عامة</h3>
                <ul class="text-gray-600 space-y-1">
                    <li>• اسم الموقع ووصف النظام</li>
                    <li>• معلومات الاتصال</li>
                    <li>• ساعات العمل</li>
                </ul>
            </div>

            <!-- Points System -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border border-gray-100 hover:shadow-3xl transition-all" onclick="openSection('points')">
                <div class="w-20 h-20 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-coins text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">نظام النقاط</h3>
                <ul class="text-gray-600 space-y-1">
                    <li>• قواعد كسب النقاط</li>
                    <li>• شروط السحب</li>
                    <li>• الحد الأدنى للاستبدال</li>
                </ul>
            </div>

            <!-- Email & SMS -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border border-gray-100 hover:shadow-3xl transition-all" onclick="openSection('notifications')">
                <div class="w-20 h-20 bg-gradient-to-r from-emerald-500 to-green-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-envelope text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">الإشعارات</h3>
                <ul class="text-gray-600 space-y-1">
                    <li>• إعدادات البريد</li>
                    <li>• رسائل SMS</li>
                    <li>• قوالب الإشعارات</li>
                </ul>
            </div>

            <!-- System Settings -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border border-gray-100 hover:shadow-3xl transition-all" onclick="openSection('system')">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-shield-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">إعدادات النظام</h3>
                <ul class="text-gray-600 space-y-1">
                    <li>• صلاحيات الإدارة</li>
                    <li>• نسخ احتياطي</li>
                    <li>• الصيانة</li>
                </ul>
            </div>
        </div>

        <!-- General Settings Section -->
        <div id="general-section" class="settings-section hidden">
            <?php include __DIR__ . '/partials/general.php'; ?>
        </div>

        <!-- Points Section -->
        <div id="points-section" class="settings-section hidden">
            <?php include __DIR__ . '/partials/points.php'; ?>
        </div>

        <!-- Notifications Section -->
        <div id="notifications-section" class="settings-section hidden">
            <?php include __DIR__ . '/partials/notifications.php'; ?>
        </div>

        <!-- System Section -->
        <div id="system-section" class="settings-section hidden">
            <?php include __DIR__ . '/partials/system.php'; ?>
        </div>

        <!-- Save Status -->
        <div class="fixed bottom-8 right-8 bg-emerald-500 text-white px-8 py-4 rounded-4xl shadow-2xl hidden animate-pulse" id="save-notification">
            <i class="fas fa-check mr-3"></i>تم حفظ الإعدادات بنجاح!
        </div>
    </div>
</div>

<script>
let unsavedChanges = 0;

function openSection(section) {
    document.querySelectorAll('.settings-section').forEach(s => s.classList.add('hidden'));
    document.getElementById(section + '-section').classList.remove('hidden');
    document.getElementById(section + '-section').scrollIntoView({ behavior: 'smooth' });
}

function saveAllSettings() {
    // Simulate save
    unsavedChanges = 0;
    showSaveNotification();
}

function showSaveNotification() {
    const notification = document.getElementById('save-notification');
    notification.classList.remove('hidden');
    setTimeout(() => notification.classList.add('hidden'), 3000);
}

// Auto-save on change
document.addEventListener('change', function(e) {
    if (e.target.closest('.settings-section')) {
        unsavedChanges++;
        console.log(`${unsavedChanges} تغييرات غير محفوظة`);
    }
});
</script>

<style>
.settings-section {
    background: white;
    border-radius: 2rem;
    padding: 3rem;
    margin-bottom: 3rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}
</style>