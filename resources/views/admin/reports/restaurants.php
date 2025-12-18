<?php // resources/views/admin/reports/restaurants.php ?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المطاعم - نقطها</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen bg-gray-100">
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black text-gray-900">تقرير المطاعم</h1>
                        <p class="text-xl text-gray-600 mt-2">أداء المطاعم والتقييمات</p>
                    </div>
                    <a href="/admin/reports" class="px-8 py-4 bg-gray-500 text-white font-bold rounded-3xl">
                        <i class="fas fa-arrow-right mr-2"></i>التقارير
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto py-12 px-6">
            <!-- Top Rated Restaurants -->
            <div class="bg-white rounded-4xl shadow-2xl p-8 border border-gray-100 mb-12">
                <h2 class="text-3xl font-black text-gray-900 mb-8">أفضل 10 مطاعم</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-emerald-500 to-green-600 text-white">
                            <tr>
                                <th class="px-8 py-6 text-right text-lg font-black">#</th>
                                <th class="px-8 py-6 text-right text-lg font-black">المطعم</th>
                                <th class="px-8 py-6 text-right text-lg font-black">التقييم</th>
                                <th class="px-8 py-6 text-right text-lg font-black">عدد التقييمات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php 
                            $restaurants = [
                                ['name' => 'مطعم الزعفران - الرياض', 'rating' => 4.95, 'reviews' => 247],
                                ['name' => 'برغر كينج الملقا', 'rating' => 4.87, 'reviews' => 189],
                                ['name' => 'ستاربكس العليا', 'rating' => 4.82, 'reviews' => 312]
                            ];
                            foreach($restaurants as $index => $restaurant): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-8 py-6">
                                    <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-400 text-white font-black text-2xl rounded-2xl flex items-center justify-center"><?= $index + 1 ?></div>
                                </td>
                                <td class="px-8 py-6 font-bold text-xl"><?= $restaurant['name'] ?></td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="flex text-yellow-400 text-2xl">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= $restaurant['rating'] ? '' : 'text-gray-300' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="font-black text-2xl"><?= $restaurant['rating'] ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-2xl font-black text-emerald-600"><?= $restaurant['reviews'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>