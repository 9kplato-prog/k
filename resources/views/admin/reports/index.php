<?php // resources/views/admin/reports/index.php - لوحة التقارير المُصححة 100% ?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقارير والإحصائيات - نقطها</title>
    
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .chart-container { 
            height: 400px; 
            position: relative;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-indigo-50 min-h-screen">
    <!-- Notification بدل الـ include المفقود -->
    <?php if (isset($_GET['success'])): ?>
        <div class="fixed top-6 right-6 z-50 bg-emerald-500/90 backdrop-blur-md text-white px-8 py-5 rounded-3xl shadow-2xl border border-emerald-300 animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <span class="font-bold text-lg">تم تصدير التقرير بنجاح!</span>
            </div>
        </div>
    <?php endif; ?>

    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white/90 backdrop-blur-md shadow-lg border-b border-gray-200/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div>
                        <h1 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-gray-900 via-gray-800 to-emerald-700 bg-clip-text text-transparent drop-shadow-lg">
                            التقارير والإحصائيات
                        </h1>
                        <p class="text-xl text-gray-700 mt-2 font-semibold">تحليل أداء النظام والمستخدمين في الوقت الفعلي</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <button onclick="exportReport('pdf')" class="px-10 py-5 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-bold rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform">
                            <i class="fas fa-file-pdf mr-2"></i>تصدير PDF
                        </button>
                        <button onclick="exportReport('excel')" class="px-10 py-5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform">
                            <i class="fas fa-file-excel mr-2"></i>تصدير Excel
                        </button>
                        <a href="/admin/dashboard" class="px-10 py-5 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform">
                            <i class="fas fa-arrow-right mr-2"></i>لوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto py-16 px-6">
            <!-- Filters - Glass Effect -->
            <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 mb-16 backdrop-blur-xl">
                <form id="reportFilter" class="grid md:grid-cols-4 gap-8 items-end">
                    <div>
                        <label class="block text-xl font-black text-gray-900 mb-4">📅 الفترة الزمنية</label>
                        <select class="w-full px-8 py-5 border-2 border-gray-200/50 rounded-3xl focus:ring-4 focus:ring-blue-200/50 focus:border-blue-300 text-xl font-semibold bg-white/50 backdrop-blur-sm transition-all duration-300 hover:shadow-lg">
                            <option>اليوم</option>
                            <option>هذا الأسبوع</option>
                            <option>هذا الشهر</option>
                            <option>هذا العام</option>
                            <option>جميع الفترات</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-black text-gray-900 mb-4">🏙 المدينة</label>
                        <select class="w-full px-8 py-5 border-2 border-gray-200/50 rounded-3xl focus:ring-4 focus:ring-emerald-200/50 focus:border-emerald-300 text-xl font-semibold bg-white/50 backdrop-blur-sm transition-all duration-300 hover:shadow-lg">
                            <option>الكل</option>
                            <option>الرياض</option>
                            <option>جدة</option>
                            <option>الدمام</option>
                            <option>الطائف</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xl font-black text-gray-900 mb-4">📊 نوع التقرير</label>
                        <select class="w-full px-8 py-5 border-2 border-gray-200/50 rounded-3xl focus:ring-4 focus:ring-purple-200/50 focus:border-purple-300 text-xl font-semibold bg-white/50 backdrop-blur-sm transition-all duration-300 hover:shadow-lg">
                            <option>جميع التقارير</option>
                            <option>تقييمات</option>
                            <option>مستخدمين</option>
                            <option>نقاط</option>
                            <option>مطاعم</option>
                        </select>
                    </div>
                    <div class="flex gap-4 pt-2">
                        <button type="submit" class="flex-1 px-10 py-6 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-black text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform">
                            <i class="fas fa-search mr-3 text-xl"></i>عرض التقرير
                        </button>
                        <button type="reset" class="flex-1 px-10 py-6 bg-gradient-to-r from-gray-400 to-gray-500 hover:from-gray-500 hover:to-gray-600 text-white font-black text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform">
                            <i class="fas fa-times mr-3 text-xl"></i>مسح الفلاتر
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stats Overview - Animated Numbers -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-20">
                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 text-center group hover:scale-[1.02] transition-all duration-500 hover:shadow-3xl hover:shadow-emerald-500/20">
                    <div class="text-5xl lg:text-6xl font-black bg-gradient-to-r from-emerald-500 to-teal-600 bg-clip-text text-transparent mb-6 animate-pulse">2,847</div>
                    <i class="fas fa-star text-5xl text-emerald-400 mb-6 group-hover:rotate-12 transition-transform duration-500"></i>
                    <h4 class="text-2xl lg:text-3xl font-black text-gray-900 mb-4">إجمالي التقييمات</h4>
                    <p class="text-emerald-600 font-bold text-xl bg-emerald-100 px-4 py-2 rounded-2xl inline-block shadow-lg">+12% هذا الأسبوع</p>
                </div>

                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 text-center group hover:scale-[1.02] transition-all duration-500 hover:shadow-3xl hover:shadow-blue-500/20">
                    <div class="text-5xl lg:text-6xl font-black bg-gradient-to-r from-blue-500 to-indigo-600 bg-clip-text text-transparent mb-6 animate-pulse">847</div>
                    <i class="fas fa-users text-5xl text-blue-400 mb-6 group-hover:rotate-12 transition-transform duration-500"></i>
                    <h4 class="text-2xl lg:text-3xl font-black text-gray-900 mb-4">المستخدمين النشطين</h4>
                    <p class="text-blue-600 font-bold text-xl bg-blue-100 px-4 py-2 rounded-2xl inline-block shadow-lg">+28% هذا الشهر</p>
                </div>

                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 text-center group hover:scale-[1.02] transition-all duration-500 hover:shadow-3xl hover:shadow-yellow-500/20">
                    <div class="text-5xl lg:text-6xl font-black bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent mb-6 animate-pulse">245,670</div>
                    <i class="fas fa-coins text-5xl text-yellow-400 mb-6 group-hover:rotate-12 transition-transform duration-500"></i>
                    <h4 class="text-2xl lg:text-3xl font-black text-gray-900 mb-4">إجمالي النقاط</h4>
                    <p class="text-yellow-600 font-bold text-xl bg-yellow-100 px-4 py-2 rounded-2xl inline-block shadow-lg">+45% هذا الأسبوع</p>
                </div>

                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 text-center group hover:scale-[1.02] transition-all duration-500 hover:shadow-3xl hover:shadow-purple-500/20">
                    <div class="text-5xl lg:text-6xl font-black bg-gradient-to-r from-purple-500 to-pink-600 bg-clip-text text-transparent mb-6 animate-pulse">4.72</div>
                    <i class="fas fa-chart-line text-5xl text-purple-400 mb-6 group-hover:rotate-12 transition-transform duration-500"></i>
                    <h4 class="text-2xl lg:text-3xl font-black text-gray-900 mb-4">متوسط التقييم</h4>
                    <p class="text-purple-600 font-bold text-xl bg-purple-100 px-4 py-2 rounded-2xl inline-block shadow-lg flex items-center justify-center gap-2">
                        ⭐⭐⭐⭐⭐ <span class="text-sm">ممتاز</span>
                    </p>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid lg:grid-cols-2 gap-12 mb-20">
                <!-- Reviews Chart -->
                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 hover:shadow-3xl hover:shadow-emerald-500/20 transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-3xl font-black text-gray-900 mb-2">⭐ توزيع التقييمات</h3>
                            <p class="text-gray-600 font-semibold">توزيع التقييمات حسب عدد النجوم</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-3xl flex items-center justify-center text-white shadow-xl group-hover:scale-110 transition-all">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="reviewsChart"></canvas>
                    </div>
                </div>

                <!-- Users Growth -->
                <div class="glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 hover:shadow-3xl hover:shadow-blue-500/20 transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-3xl font-black text-gray-900 mb-2">📈 نمو المستخدمين</h3>
                            <p class="text-gray-600 font-semibold">عدد المستخدمين الجدد شهرياً</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-3xl flex items-center justify-center text-white shadow-xl group-hover:scale-110 transition-all">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="usersChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Reports -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Top Cities -->
                <div class="lg:col-span-1 glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 hover:shadow-3xl hover:shadow-blue-500/20 transition-all duration-500">
                    <div class="flex items-center mb-8">
                        <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center text-white shadow-2xl mr-4">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900">🏙 أفضل المدن</h3>
                    </div>
                    <div class="space-y-5">
                        <?php 
                        $cities = [
                            ['name' => 'الرياض', 'reviews' => 1247, 'avg' => 4.8, 'color' => 'from-emerald-500 to-teal-500'],
                            ['name' => 'جدة', 'reviews' => 892, 'avg' => 4.6, 'color' => 'from-blue-500 to-indigo-500'],
                            ['name' => 'الدمام', 'reviews' => 456, 'avg' => 4.7, 'color' => 'from-orange-500 to-amber-500']
                        ];
                        foreach($cities as $city): ?>
                        <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-3xl hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                            <div>
                                <h4 class="font-black text-xl text-gray-900 mb-2"><?= $city['name'] ?></h4>
                                <div class="flex items-center gap-3">
                                    <div class="flex text-yellow-400 text-2xl">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="fas fa-star <?= $i <= $city['avg'] ? '' : 'text-gray-300' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="text-lg font-bold text-gray-600">(<?= number_format($city['reviews']) ?>)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl font-black bg-gradient-to-r <?= $city['color'] ?> bg-clip-text text-transparent"><?= number_format($city['reviews']) ?></div>
                                <span class="text-sm text-gray-500 font-medium block">تقييم</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Points Distribution -->
                <div class="lg:col-span-1 glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 hover:shadow-3xl hover:shadow-yellow-500/20 transition-all duration-500">
                    <div class="flex items-center mb-8">
                        <div class="w-14 h-14 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-3xl flex items-center justify-center text-white shadow-2xl mr-4">
                            <i class="fas fa-coins text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900">🏆 توزيع النقاط</h3>
                    </div>
                    <div class="space-y-6 text-center">
                        <div class="p-8 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-default">
                            <div class="text-4xl font-black text-yellow-600 mb-3">25,670</div>
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <div class="w-5 h-5 bg-yellow-400 rounded-full shadow-lg"></div>
                                <span class="text-xl font-bold text-gray-700">مستخدمون برونزي</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3 shadow-inner">
                                <div class="bg-gradient-to-r from-yellow-400 to-orange-400 h-3 rounded-full shadow-lg animate-pulse" style="width: 68%"></div>
                            </div>
                            <span class="text-sm text-yellow-600 font-bold block mt-2">68%</span>
                        </div>
                        <div class="p-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-default">
                            <div class="text-4xl font-black text-gray-700 mb-3">8,450</div>
                            <span class="text-xl font-bold text-gray-600 block mb-2">مستخدمون فضي</span>
                            <div class="w-full bg-gray-200 rounded-full h-3 shadow-inner">
                                <div class="bg-gradient-to-r from-gray-400 to-gray-500 h-3 rounded-full shadow-lg" style="width: 22%"></div>
                            </div>
                            <span class="text-sm text-gray-500 font-bold block mt-2">22%</span>
                        </div>
                        <div class="p-8 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-default">
                            <div class="text-4xl font-black text-emerald-600 mb-3">2,130</div>
                            <span class="text-xl font-bold text-emerald-700 block mb-2">مستخدمون ذهبي</span>
                            <div class="w-full bg-gray-200 rounded-full h-3 shadow-inner">
                                <div class="bg-gradient-to-r from-emerald-400 to-teal-500 h-3 rounded-full shadow-lg" style="width: 8%"></div>
                            </div>
                            <span class="text-sm text-emerald-600 font-bold block mt-2">8%</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Stats -->
                <div class="lg:col-span-1 glass-effect rounded-4xl shadow-2xl p-10 border border-white/30 hover:shadow-3xl hover:shadow-purple-500/20 transition-all duration-500">
                    <div class="flex items-center mb-8">
                        <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-600 rounded-3xl flex items-center justify-center text-white shadow-2xl mr-4">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900">📊 الإحصائيات اليومية</h3>
                    </div>
                    <div class="space-y-5">
                        <?php 
                        $dailyStats = [
                            ['label' => 'التقييمات الجديدة', 'value' => '47', 'color' => 'emerald', 'icon' => 'star'],
                            ['label' => 'مستخدمين جدد', 'value' => '12', 'color' => 'blue', 'icon' => 'user-plus'],
                            ['label' => 'نقاط مُكتسبة', 'value' => '1,240', 'color' => 'yellow', 'icon' => 'coins'],
                            ['label' => 'متوسط التقييم', 'value' => '4.72⭐', 'color' => 'purple', 'icon' => 'chart-line']
                        ];
                        foreach($dailyStats as $stat): ?>
                        <div class="flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-white/60 rounded-3xl hover:shadow-md hover:-translate-y-1 transition-all duration-300 group border border-gray-100 hover:border-gray-200">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-<?= $stat['color'] ?>-400 to-<?= $stat['color'] ?>-500 rounded-2xl flex items-center justify-center text-white shadow-xl group-hover:scale-110 transition-all">
                                    <i class="fas fa-<?= $stat['icon'] ?> text-xl"></i>
                                </div>
                                <span class="text-lg font-semibold text-gray-800"><?= $stat['label'] ?></span>
                            </div>
                            <div class="text-2xl font-black text-<?= $stat['color'] ?>-600 bg-<?= $stat['color'] ?>-100 px-4 py-2 rounded-2xl shadow-lg"><?= $stat['value'] ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Notification Auto-hide
    setTimeout(() => {
        const notifications = document.querySelectorAll('.fixed.top-6');
        notifications.forEach(notification => {
            notification.style.transition = 'all 0.5s ease-out';
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 500);
        });
    }, 5000);

    // Reviews Chart - محسّن
    const reviewsCtx = document.getElementById('reviewsChart').getContext('2d');
    new Chart(reviewsCtx, {
        type: 'doughnut',
        data: {
            labels: ['⭐⭐⭐⭐⭐ 5 نجوم', '⭐⭐⭐⭐ 4 نجوم', '⭐⭐⭐ 3 نجوم', '⭐⭐ 2 نجمة', '⭐ نجمة واحدة'],
            datasets: [{
                data: [1250, 980, 420, 120, 77],
                backgroundColor: [
                    'linear-gradient(45deg, #10b981, #059669)',
                    'linear-gradient(45deg, #f59e0b, #d97706)', 
                    'linear-gradient(45deg, #f97316, #ea580c)',
                    'linear-gradient(45deg, #ef4444, #dc2626)',
                    'linear-gradient(45deg, #6b7280, #4b5563)'
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { 
                        padding: 30, 
                        font: { size: 15, weight: 'bold' },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    } 
                } 
            },
            animation: {
                animateRotate: true,
                duration: 2000
            }
        }
    });

    // Users Chart - محسّن
    const usersCtx = document.getElementById('usersChart').getContext('2d');
    new Chart(usersCtx, {
        type: 'line',
        data: {
            labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'],
            datasets: [{
                label: 'عدد المستخدمين',
                data: [650, 720, 890, 1050, 1240, 847],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.15)',
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 3,
                pointHoverRadius: 8,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            scales: { 
                y: { 
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { font: { size: 14 } }
                },
                x: {
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { font: { size: 14 } }
                }
            },
            plugins: {
                legend: {
                    labels: { font: { size: 16, weight: 'bold' } }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        }
    });

    // Export Function - محسّن
    function exportReport(type) {
        // Simulate loading
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>جاري التصدير...';
        btn.disabled = true;
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            
            // Success animation
            const notification = document.createElement('div');
            notification.className = 'fixed top-6 right-6 z-50 bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-8 py-5 rounded-3xl shadow-2xl border border-emerald-300 animate-bounce';
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-2xl mr-3"></i>
                    <span class="font-bold text-lg">تم تصدير التقرير بصيغة ${type.toUpperCase()} بنجاح!</span>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transition = 'all 0.5s ease-out';
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 500);
            }, 3000);
            
            // Simulate download
            const link = document.createElement('a');
            link.href = '#';
            link.download = `nuqtaha-report-${type}-${new Date().toISOString().split('T')[0]}.${type}`;
            link.click();
        }, 1500);
    }

    // Form interactions
    document.getElementById('reportFilter').addEventListener('submit', function(e) {
        e.preventDefault();
        // Simulate filter application
        const btn = e.target.querySelector('button[type="submit"]');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>جاري التحميل...';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-search mr-3"></i>عرض التقرير';
            // Add success message
            window.location.href = window.location.pathname + '?filtered=1';
        }, 1000);
    });
    </script>
</body>
</html>