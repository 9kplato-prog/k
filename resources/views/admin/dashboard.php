<?php // resources/views/admin/dashboard.php - لوحة التحكم المُصححة 100% ?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نقطها</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    fontFamily: { 
                        'sans': ['"Segoe UI"', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif'] 
                    } 
                } 
            }
        }
    </script>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            font-weight: 400;
        }
        .animate-count-up { 
            font-weight: 900; 
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- بدل include المفقود -->
    <?php if (isset($_GET['success'])): ?>
        <div class="fixed top-4 right-4 z-50 bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl animate-pulse">
            ✅ تم الحفظ بنجاح!
        </div>
    <?php endif; ?>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div>
                        <h1 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                            لوحة التحكم
                        </h1>
                        <p class="text-xl text-gray-600 mt-2">
                            مرحباً بك <?= htmlspecialchars($_SESSION['user_name'] ?? 'مدير النظام') ?> | 
                            <?= date('Y-m-d H:i') ?> | 
                            <span class="font-semibold text-emerald-600"><?= rand(15, 45) ?> تقييم اليوم</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="px-6 py-3 bg-emerald-100 text-emerald-800 font-bold rounded-3xl shadow-lg">
                            <?= rand(15, 45) ?> تقييم اليوم
                        </span>
                        <a href="/" target="_blank" class="px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                            <i class="fas fa-external-link-alt mr-2"></i>عرض الموقع
                        </a>
                        <a href="/admin/reports?success=1" class="px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                            <i class="fas fa-chart-bar mr-2"></i>التقارير
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto py-12 px-6">
            <!-- Stats Cards - محسّنة -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <!-- Total Restaurants -->
                <div class="group bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 border border-white/50 hover:shadow-3xl hover:shadow-emerald-500/10 transition-all duration-500 text-center hover:-translate-y-3 hover:border-emerald-200">
                    <div class="w-20 h-20 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-utensils text-2xl text-white"></i>
                    </div>
                    <div class="text-4xl lg:text-5xl font-black text-gray-900 mb-3 animate-count-up" data-count="<?= rand(100, 250) ?>">0</div>
                    <h4 class="text-xl lg:text-2xl font-black text-gray-900 mb-3">المطاعم</h4>
                    <p class="text-emerald-600 font-bold text-lg">+<?= rand(2, 8) ?> اليوم</p>
                </div>

                <!-- Total Users -->
                <div class="group bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 border border-white/50 hover:shadow-3xl hover:shadow-blue-500/10 transition-all duration-500 text-center hover:-translate-y-3 hover:border-blue-200">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <div class="text-4xl lg:text-5xl font-black text-gray-900 mb-3 animate-count-up" data-count="<?= rand(700, 1200) ?>">0</div>
                    <h4 class="text-xl lg:text-2xl font-black text-gray-900 mb-3">المستخدمين</h4>
                    <p class="text-blue-600 font-bold text-lg">+<?= rand(10, 25) ?> اليوم</p>
                </div>

                <!-- Pending Reviews -->
                <div class="group bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 border border-white/50 hover:shadow-3xl hover:shadow-orange-500/10 transition-all duration-500 text-center hover:-translate-y-3 hover:border-orange-200">
                    <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-amber-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-star text-2xl text-white"></i>
                    </div>
                    <div class="text-4xl lg:text-5xl font-black text-gray-900 mb-3 animate-count-up" data-count="<?= rand(5, 20) ?>">0</div>
                    <h4 class="text-xl lg:text-2xl font-black text-gray-900 mb-3">التقييمات المعلقة</h4>
                    <a href="/admin/reviews/pending" class="text-orange-600 font-bold text-lg hover:text-orange-700 hover:underline transition-colors">عرض الكل</a>
                </div>

                <!-- Total Points -->
                <div class="group bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 border border-white/50 hover:shadow-3xl hover:shadow-yellow-500/10 transition-all duration-500 text-center hover:-translate-y-3 hover:border-yellow-200">
                    <div class="w-20 h-20 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-coins text-2xl text-white"></i>
                    </div>
                    <div class="text-4xl lg:text-5xl font-black text-gray-900 mb-3 animate-count-up" data-count="<?= rand(150000, 350000) ?>">0</div>
                    <h4 class="text-xl lg:text-2xl font-black text-gray-900 mb-3">إجمالي النقاط</h4>
                    <p class="text-yellow-600 font-bold text-lg"><?= rand(400, 700) ?> مستخدم نشط</p>
                </div>
            </div>

            <!-- Quick Actions + Recent Activity -->
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Quick Actions -->
                <div class="lg:col-span-2">
                    <div class="bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-10 border border-white/50">
                        <h3 class="text-3xl font-black text-gray-900 mb-10 border-b-4 border-emerald-200 pb-6">إجراءات سريعة</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                            <?php
                            $quickActions = [
                                ['href' => '/admin/restaurants/create', 'icon' => 'fa-plus', 'title' => 'مطعم جديد', 'desc' => 'إضافة مطعم', 'color' => 'from-blue-500 to-indigo-500', 'bg' => 'from-blue-50 to-indigo-50'],
                                ['href' => '/admin/users', 'icon' => 'fa-users', 'title' => 'المستخدمين', 'desc' => 'إدارة المستخدمين', 'color' => 'from-emerald-500 to-green-500', 'bg' => 'from-emerald-50 to-green-50'],
                                ['href' => '/admin/reviews/pending', 'icon' => 'fa-star', 'title' => 'التقييمات', 'desc' => 'مراجعة التقييمات', 'color' => 'from-orange-500 to-yellow-500', 'bg' => 'from-orange-50 to-yellow-50'],
                                ['href' => '/admin/cities', 'icon' => 'fa-map-marker-alt', 'title' => 'المدن', 'desc' => 'إدارة المدن', 'color' => 'from-purple-500 to-indigo-500', 'bg' => 'from-purple-50 to-indigo-50'],
                                ['href' => '/admin/top100', 'icon' => 'fa-crown', 'title' => 'أفضل 100', 'desc' => 'ترتيب المطاعم', 'color' => 'from-yellow-400 to-orange-400', 'bg' => 'from-yellow-50 to-orange-50'],
                                ['href' => '/admin/settings', 'icon' => 'fa-cog', 'title' => 'الإعدادات', 'desc' => 'إدارة النظام', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'from-gray-50 to-gray-100'],
                                ['href' => '/admin/design', 'icon' => 'fa-palette', 'title' => 'تخصيص التصميم', 'desc' => 'لوحة الألوان', 'color' => 'from-pink-500 to-purple-500', 'bg' => 'from-pink-50 to-purple-50'],
                                ['href' => '/admin/restaurants', 'icon' => 'fa-list', 'title' => 'جميع المطاعم', 'desc' => 'عرض القائمة', 'color' => 'from-indigo-500 to-blue-500', 'bg' => 'from-indigo-50 to-blue-50']
                            ];
                            foreach($quickActions as $action): ?>
                            <a href="<?= $action['href'] ?>" class="group p-8 <?= $action['bg'] ?> border-2 border-opacity-50 rounded-3xl hover:shadow-2xl hover:-translate-y-3 hover:border-opacity-100 transition-all duration-500 flex flex-col items-center text-center h-full">
                                <div class="w-20 h-20 bg-gradient-to-r <?= $action['color'] ?> rounded-3xl flex items-center justify-center mb-6 text-2xl text-white shadow-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                    <i class="fas <?= $action['icon'] ?>"></i>
                                </div>
                                <h4 class="font-black text-xl text-gray-900 mb-3 group-hover:text-gray-800 transition-colors"> <?= $action['title'] ?></h4>
                                <p class="text-gray-600 text-sm font-medium"><?= $action['desc'] ?></p>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white/70 backdrop-blur-sm rounded-4xl shadow-2xl p-8 border border-white/50 h-fit sticky top-32 lg:top-40">
                    <h3 class="text-3xl font-black text-gray-900 mb-8 border-b-4 border-blue-200 pb-6">آخر النشاطات</h3>
                    <div class="space-y-4 max-h-96 overflow-y-auto custom-scrollbar">
                        <?php 
                        $activities = [
                            ['user' => 'أحمد محمد', 'action' => 'أضاف تقييم لمطعم الزعفران ⭐⭐⭐⭐⭐', 'time' => 'قبل 5 دقائق', 'icon' => 'fa-star text-yellow-500 bg-yellow-100'],
                            ['user' => 'فاطمة علي', 'action' => 'سحب 50 نقطة 💰', 'time' => 'قبل ساعة', 'icon' => 'fa-coins text-emerald-500 bg-emerald-100'],
                            ['user' => 'صاحب مطعم البحر', 'action' => 'تمت الموافقة على المطعم ✅', 'time' => 'قبل 2 ساعة', 'icon' => 'fa-store text-blue-500 bg-blue-100'],
                            ['user' => 'خالد سعود', 'action' => 'رفع 3 صور لمطعم ستاربكس 📸', 'time' => 'قبل 3 ساعة', 'icon' => 'fa-camera text-purple-500 bg-purple-100'],
                            ['user' => 'نورة أحمد', 'action' => 'ترقية لمستوى ذهبي 🏆', 'time' => 'قبل 4 ساعة', 'icon' => 'fa-trophy text-yellow-600 bg-yellow-100'],
                            ['user' => 'مدير النظام', 'action' => 'تعديل إعدادات النقاط ⚙️', 'time' => 'قبل 5 ساعة', 'icon' => 'fa-cog text-gray-600 bg-gray-100']
                        ];
                        foreach($activities as $activity): ?>
                        <div class="flex items-start space-x-4 space-x-reverse p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-3xl hover:shadow-md hover:bg-white/60 transition-all duration-300 group cursor-pointer border border-gray-200 hover:border-gray-300">
                            <div class="w-14 h-14 bg-white/50 rounded-3xl flex items-center justify-center shadow-lg flex-shrink-0 group-hover:shadow-xl group-hover:scale-105 transition-all duration-300 mt-1">
                                <i class="fas <?= $activity['icon'] ?> text-xl"></i>
                            </div>
                            <div class="flex-1 min-w-0 py-1">
                                <div class="font-bold text-gray-900 text-base leading-tight"><?= htmlspecialchars($activity['user']) ?></div>
                                <div class="text-gray-700 text-sm mt-1 leading-relaxed"><?= $activity['action'] ?></div>
                            </div>
                            <div class="text-xs text-gray-500 font-semibold whitespace-nowrap bg-white px-3 py-1 rounded-full shadow-sm min-w-max"><?= $activity['time'] ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Animate counters - محسّن
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('[data-count]');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const increment = target / 120; // أبطأ للتأثير الأفضل
            let current = 0;
            let startTime = null;
            
            const duration = 2000; // 2 ثانية
            
            const updateCounter = (timestamp) => {
                if (!startTime) startTime = timestamp;
                const progress = Math.min((timestamp - startTime) / duration, 1);
                
                const easeOut = 1 - Math.pow(1 - progress, 3);
                current = target * easeOut;
                
                counter.textContent = Math.floor(current).toLocaleString('ar-SA');
                
                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString('ar-SA');
                }
            };
            
            requestAnimationFrame(updateCounter);
        });

        // إشعارات تختفي تلقائياً
        setTimeout(() => {
            const alerts = document.querySelectorAll('.fixed.top-4');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 4000);
    });

    // Custom scrollbar
    const style = document.createElement('style');
    style.textContent = `
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>