<?php
// resources/views/admin/design/index.php - لوحة تحكم التصميم
?>

<?php include __DIR__ . '/../../partials/alerts.php'; ?>

<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                        تخصيص التصميم
                    </h1>
                    <p class="text-xl text-gray-600 mt-2">خصص شكل وألوان موقع نقطها حسب رغبتك</p>
                </div>
                <button onclick="previewSite()" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-black text-xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all">
                    <i class="fas fa-eye mr-2"></i>معاينة الموقع
                </button>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto py-12 px-6">
        <!-- Design Cards Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <!-- Primary Colors -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border-2 border-transparent hover:border-purple-200 hover:shadow-3xl transition-all cursor-pointer" onclick="openSection('colors')">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-palette text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">الألوان الرئيسية</h3>
                <p class="text-gray-600 mb-4">خصص لوحة الألوان الرئيسية للموقع</p>
                <div class="flex items-center space-x-2 text-sm text-emerald-600 font-semibold">
                    <i class="fas fa-arrow-right"></i>
                    <span>تخصيص فوري</span>
                </div>
            </div>

            <!-- Logo & Branding -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border-2 border-transparent hover:border-emerald-200 hover:shadow-3xl transition-all cursor-pointer" onclick="openSection('branding')">
                <div class="w-20 h-20 bg-gradient-to-r from-emerald-500 to-green-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-crown text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">الشعار والعلامة</h3>
                <p class="text-gray-600 mb-4">ارفع شعارك وخصص خطوط العنوان</p>
                <div class="flex items-center space-x-2 text-sm text-emerald-600 font-semibold">
                    <i class="fas fa-arrow-right"></i>
                    <span>رفع مباشر</span>
                </div>
            </div>

            <!-- Layout & Features -->
            <div class="group bg-white rounded-4xl shadow-2xl p-8 border-2 border-transparent hover:border-blue-200 hover:shadow-3xl transition-all cursor-pointer" onclick="openSection('layout')">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-3xl flex items-center justify-center mb-6 shadow-xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-th-large text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">تخطيط الصفحة</h3>
                <p class="text-gray-600 mb-4">اختر تخطيط الصفحة الرئيسية والقوائم</p>
                <div class="flex items-center space-x-2 text-sm text-emerald-600 font-semibold">
                    <i class="fas fa-arrow-right"></i>
                    <span>16 خيار جاهز</span>
                </div>
            </div>
        </div>

        <!-- Colors Section -->
        <div id="colors-section" class="design-section hidden">
            <?php include __DIR__ . '/partials/colors.php'; ?>
        </div>

        <!-- Branding Section -->
        <div id="branding-section" class="design-section hidden">
            <?php include __DIR__ . '/partials/branding.php'; ?>
        </div>

        <!-- Layout Section -->
        <div id="layout-section" class="design-section hidden">
            <?php include __DIR__ . '/partials/layout.php'; ?>
        </div>

        <!-- Preview & Save -->
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100 mt-12 text-center">
            <div class="flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-16">
                <div class="lg:w-1/3">
                    <div id="live-preview" class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 rounded-4xl flex items-center justify-center shadow-2xl border-4 border-dashed border-gray-400">
                        <div class="text-center">
                            <i class="fas fa-laptop text-6xl text-gray-500 mb-4"></i>
                            <h3 class="text-2xl font-black text-gray-700 mb-2">معاينة مباشرة</h3>
                            <p class="text-gray-500">التغييرات تظهر هنا فوراً</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-2/3 text-right">
                    <div class="space-y-4 mb-8">
                        <button onclick="saveDesign()" class="w-full lg:w-auto px-12 py-6 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all">
                            <i class="fas fa-save mr-3"></i>حفظ جميع التغييرات
                        </button>
                        <button onclick="resetDesign()" class="w-full lg:w-auto px-12 py-6 border-2 border-gray-300 text-gray-900 font-black text-xl rounded-4xl hover:bg-gray-50 hover:shadow-xl transition-all">
                            إعادة الضبط
                        </button>
                    </div>
                    <div class="flex items-center justify-center lg:justify-end space-x-6 space-x-reverse text-sm text-gray-600">
                        <span>آخر حفظ: <span id="last-save" class="font-semibold text-emerald-600">منذ دقيقة</span></span>
                        <span>حالة التغييرات: <span id="changes-status" class="font-bold text-orange-600">5 تغييرات غير محفوظة</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.design-section {
    margin-top: 2rem;
    padding: 2rem;
    background: white;
    border-radius: 2rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
let designChanges = 0;

function openSection(section) {
    document.querySelectorAll('.design-section').forEach(s => s.classList.add('hidden'));
    document.getElementById(section + '-section').classList.remove('hidden');
    
    // Smooth scroll
    document.getElementById(section + '-section').scrollIntoView({ behavior: 'smooth' });
    
    // Update preview
    updateLivePreview();
}

function updateLivePreview() {
    const preview = document.getElementById('live-preview');
    const primaryColor = document.getElementById('primary-color')?.value || '#8b5cf6';
    
    preview.style.background = `linear-gradient(135deg, ${primaryColor}20, #f3f4f6)`;
    preview.innerHTML = `
        <div class="text-center p-8">
            <i class="fas fa-magic text-6xl" style="color: ${primaryColor}"></i>
            <h3 class="text-2xl font-black mt-4" style="color: ${primaryColor}">تصميم جديد!</h3>
            <p class="text-gray-600 mt-2">التغييرات تظهر هنا مباشرة</p>
        </div>
    `;
}

function saveDesign() {
    designChanges = 0;
    document.getElementById('changes-status').textContent = 'تم الحفظ!';
    document.getElementById('changes-status').className = 'font-bold text-emerald-600';
    document.getElementById('last-save').textContent = 'الآن';
}

function resetDesign() {
    if (confirm('هل تريد إعادة ضبط جميع الإعدادات؟')) {
        location.reload();
    }
}

function previewSite() {
    window.open('/preview-design', '_blank');
}

// Listen to color changes
document.addEventListener('DOMContentLoaded', function() {
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(input => {
        input.addEventListener('input', function() {
            designChanges++;
            updateLivePreview();
            document.getElementById('changes-status').textContent = `${designChanges} تغييرات غير محفوظة`;
        });
    });
});
</script>