<!-- Layout Panel -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900">تخطيط الصفحة الرئيسية</h2>
    
    <!-- Layout Presets -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        <?php 
        $layouts = [
            ['id' => 'modern', 'name' => 'حديث', 'img' => 'modern.jpg', 'colors' => 'from-purple-500 to-pink-500'],
            ['id' => 'classic', 'name' => 'كلاسيكي', 'img' => 'classic.jpg', 'colors' => 'from-blue-500 to-indigo-500'],
            ['id' => 'dark', 'name' => 'داكن', 'img' => 'dark.jpg', 'colors' => 'from-gray-800 to-gray-900'],
            ['id' => 'gradient', 'name' => 'متدرج', 'img' => 'gradient.jpg', 'colors' => 'from-emerald-500 to-green-500'],
            ['id' => 'minimal', 'name' => 'بسيط', 'img' => 'minimal.jpg', 'colors' => 'from-white to-gray-100'],
            ['id' => 'vibrant', 'name' => 'ملون', 'img' => 'vibrant.jpg', 'colors' => 'from-orange-500 to-red-500']
        ];
        foreach($layouts as $layout): ?>
        <div class="group relative overflow-hidden rounded-4xl shadow-2xl hover:shadow-3xl transition-all cursor-pointer border-4 border-transparent hover:border-purple-300" onclick="selectLayout('<?= $layout['id'] ?>')">
            <div class="absolute inset-0 bg-gradient-to-r <?= $layout['colors'] ?> opacity-10 group-hover:opacity-20 transition-opacity"></div>
            <img src="<?= assets_url('images/layouts/' . $layout['img']) ?>" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute bottom-4 left-4 right-4">
                <h3 class="text-2xl font-black text-white drop-shadow-lg bg-black/30 backdrop-blur-sm px-6 py-3 rounded-3xl"><?= $layout['name'] ?></h3>
            </div>
            <div class="absolute top-4 right-4">
                <div class="w-8 h-8 bg-white/90 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-all">
                    <i class="fas fa-check text-emerald-500"></i>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Layout Options -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 p-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-4xl">
        <div class="space-y-4">
            <h4 class="text-xl font-black text-blue-900">عناصر الصفحة الرئيسية</h4>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="hero-slider" checked class="w-5 h-5 text-blue-600 rounded">
                <span class="text-lg font-semibold">سلايدر البطل</span>
            </label>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="featured-restaurants" checked class="w-5 h-5 text-blue-600 rounded">
                <span class="text-lg font-semibold">المطاعم المميزة</span>
            </label>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="top100" checked class="w-5 h-5 text-blue-600 rounded">
                <span class="text-lg font-semibold">أفضل 100</span>
            </label>
        </div>
        
        <div class="space-y-4">
            <h4 class="text-xl font-black text-emerald-900">الشريط الجانبي</h4>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="sidebar-filter" checked class="w-5 h-5 text-emerald-600 rounded">
                <span class="text-lg font-semibold">فلتر المدن</span>
            </label>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="sidebar-categories" checked class="w-5 h-5 text-emerald-600 rounded">
                <span class="text-lg font-semibold">الفئات</span>
            </label>
        </div>
        
        <div class="space-y-4">
            <h4 class="text-xl font-black text-purple-900">المؤثرات البصرية</h4>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="animations" checked class="w-5 h-5 text-purple-600 rounded">
                <span class="text-lg font-semibold">الرسوم المتحركة</span>
            </label>
            <label class="flex items-center space-x-3 cursor-pointer">
                <input type="checkbox" id="particles" class="w-5 h-5 text-purple-600 rounded">
                <span class="text-lg font-semibold">جزيئات الخلفية</span>
            </label>
        </div>
    </div>
</div>

<script>
function selectLayout(layoutId) {
    document.querySelectorAll('[onclick="selectLayout()"]').forEach(el => {
        el.classList.remove('ring-4', 'ring-purple-400');
    });
    event.currentTarget.classList.add('ring-4', 'ring-purple-400');
    console.log('Selected layout:', layoutId);
}
</script>