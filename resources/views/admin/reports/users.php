<?php // resources/views/admin/reports/users.php ?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المستخدمين - نقطها</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen bg-gray-100">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black text-gray-900">تقرير المستخدمين</h1>
                        <p class="text-xl text-gray-600 mt-2">إحصائيات تفصيلية للمستخدمين والنقاط</p>
                    </div>
                    <a href="/admin/reports" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl shadow-xl hover:bg-gray-600">
                        <i class="fas fa-arrow-right mr-2"></i>التقارير الرئيسية
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto py-12 px-6">
            <!-- User Stats Table -->
            <div class="bg-white rounded-4xl shadow-2xl overflow-hidden border border-gray-100 mb-12">
                <div class="bg-gradient-to-r from-emerald-500 to-green-600 px-8 py-6">
                    <h2 class="text-3xl font-black text-white">توزيع المستخدمين حسب المستوى</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-8 py-6 text-right text-lg font-black text-gray-900">المستوى</th>
                                <th class="px-8 py-6 text-right text-lg font-black text-gray-900">عدد المستخدمين</th>
                                <th class="px-8 py-6 text-right text-lg font-black text-gray-900">إجمالي النقاط</th>
                                <th class="px-8 py-6 text-right text-lg font-black text-gray-900">نسبة %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-8 py-6 font-bold text-xl bg-gradient-to-r from-gray-100 to-gray-200">برونزي</td>
                                <td class="px-8 py-6 text-2xl font-black text-emerald-600">25,670</td>
                                <td class="px-8 py-6 text-xl font-semibold">1,245,000</td>
                                <td class="px-8 py-6">
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-emerald-500 h-4 rounded-full" style="width: 68%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-emerald-600">68%</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-8 py-6 font-bold text-xl bg-gradient-to-r from-yellow-100 to-yellow-200">فضي</td>
                                <td class="px-8 py-6 text-2xl font-black text-blue-600">8,450</td>
                                <td class="px-8 py-6 text-xl font-semibold">2,340,000</td>
                                <td class="px-8 py-6">
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-blue-500 h-4 rounded-full" style="width: 22%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-blue-600">22%</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-8 py-6 font-bold text-xl bg-gradient-to-r from-emerald-100 to-green-100">ذهبي</td>
                                <td class="px-8 py-6 text-2xl font-black text-yellow-600">2,130</td>
                                <td class="px-8 py-6 text-xl font-semibold">1,890,000</td>
                                <td class="px-8 py-6">
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-yellow-500 h-4 rounded-full" style="width: 8%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-yellow-600">8%</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-8 py-6 font-bold text-xl bg-gradient-to-r from-purple-400 to-pink-400 text-white">ألماس</td>
                                <td class="px-8 py-6 text-2xl font-black text-purple-600">45</td>
                                <td class="px-8 py-6 text-xl font-semibold">890,000</td>
                                <td class="px-8 py-6">
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-purple-500 h-4 rounded-full" style="width: 2%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-purple-600">2%</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Points History -->
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-4xl shadow-2xl p-8 border border-gray-100">
                    <h3 class="text-2xl font-black text-gray-900 mb-6">أكثر المستخدمين نقاطاً</h3>
                    <div class="space-y-4">
                        <?php 
                        $topUsers = [
                            ['name' => 'أحمد محمد العتيبي', 'points' => 124,560, 'level' => 'ألماس'],
                            ['name' => 'فاطمة سعود الدوسري', 'points' => 89,230, 'level' => 'ذهبي'],
                            ['name' => 'خالد عبدالله الشمري', 'points' => 67,890, 'level' => 'ذهبي']
                        ];
                        foreach($topUsers as $user): ?>
                        <div class="flex items-center p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-3xl hover:shadow-md transition-all">
                            <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center text-white font-bold text-xl mr-4">#1</div>
                            <div class="flex-1">
                                <h4 class="font-bold text-lg text-gray-900"><?= $user['name'] ?></h4>
                                <span class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-bold rounded-xl"><?= $user['level'] ?></span>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-black text-yellow-600"><?= number_format($user['points']) ?></div>
                                <span class="text-sm text-gray-600">نقطة</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>