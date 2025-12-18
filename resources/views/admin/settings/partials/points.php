<!-- Points System Settings -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900 border-b border-gray-200 pb-6">نظام النقاط والمكافآت</h2>
    
    <div class="grid lg:grid-cols-2 gap-12">
        <!-- Earning Rules -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">قواعد كسب النقاط</h3>
            <div class="space-y-6">
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-4xl border border-yellow-200">
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">تقييم مطعم</h4>
                        <p class="text-sm text-gray-600">لكل تقييم معتمد</p>
                    </div>
                    <input type="number" id="points-review" value="10" class="w-24 px-4 py-3 border-2 border-yellow-300 rounded-2xl font-bold text-2xl text-yellow-700 shadow-lg">
                </div>
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-emerald-50 to-green-50 rounded-4xl border border-emerald-200">
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">إضافة صور</h4>
                        <p class="text-sm text-gray-600">لكل 3 صور</p>
                    </div>
                    <input type="number" id="points-photos" value="5" class="w-24 px-4 py-3 border-2 border-emerald-300 rounded-2xl font-bold text-2xl text-emerald-700 shadow-lg">
                </div>
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-4xl border border-blue-200">
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">دعوة صديق</h4>
                        <p class="text-sm text-gray-600">عند تسجيل صديق</p>
                    </div>
                    <input type="number" id="points-referral" value="25" class="w-24 px-4 py-3 border-2 border-blue-300 rounded-2xl font-bold text-2xl text-blue-700 shadow-lg">
                </div>
            </div>
        </div>

        <!-- Redemption Rules -->
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-8">شروط الاستبدال</h3>
            <div class="space-y-6">
                <div class="p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-4xl border border-purple-200">
                    <div class="grid md:grid-cols-2 gap-6 items-end">
                        <div>
                            <label class="block text-lg font-bold text-purple-900 mb-2">الحد الأدنى للسحب</label>
                            <p class="text-sm text-gray-600">نقاط مطلوبة للاستبدال</p>
                        </div>
                        <input type="number" id="min-withdrawal" value="1000" class="w-full max-w-xs px-6 py-4 border-2 border-purple-300 rounded-3xl font-bold text-xl text-purple-700 shadow-lg">
                    </div>
                </div>
                <div class="p-6 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-4xl border border-indigo-200">
                    <div class="grid md:grid-cols-2 gap-6 items-end">
                        <div>
                            <label class="block text-lg font-bold text-indigo-900 mb-2">قيمة النقطة</label>
                            <p class="text-sm text-gray-600">1 نقطة = ? ريال</p>
                        </div>
                        <input type="number" step="0.01" id="point-value" value="0.05" class="w-full max-w-xs px-6 py-4 border-2 border-indigo-300 rounded-3xl font-bold text-xl text-indigo-700 shadow-lg">
                    </div>
                </div>
                <div class="flex items-center p-6 bg-red-50 border border-red-200 rounded-4xl">
                    <div class="flex-1">
                        <label class="block text-lg font-bold text-red-900 mb-2">رسوم السحب</label>
                        <p class="text-sm text-gray-600">نسبة مئوية من المبلغ</p>
                    </div>
                    <input type="number" step="0.1" id="withdrawal-fee" value="5" class="w-32 px-4 py-3 border-2 border-red-300 rounded-2xl font-bold text-lg text-red-700 shadow-lg">
                    <span class="ml-2 text-lg font-bold text-red-700">%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reward Levels -->
    <div class="p-8 bg-gradient-to-r from-emerald-50 to-green-50 rounded-4xl border border-emerald-200">
        <h3 class="text-2xl font-bold text-emerald-900 mb-8">مستويات المكافآت</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-emerald-100">
                        <th class="p-4 text-right text-lg font-bold text-emerald-900">المستوى</th>
                        <th class="p-4 text-right text-lg font-bold text-emerald-900">النقاط المطلوبة</th>
                        <th class="p-4 text-right text-lg font-bold text-emerald-900">المكافأة</th>
                        <th class="p-4 text-right text-lg font-bold text-emerald-900">مضاعف التقييم</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-200">
                    <tr class="hover:bg-emerald-50">
                        <td class="p-4 font-bold text-xl bg-emerald-200">برونزي</td>
                        <td class="p-4"><input type="number" value="0" class="w-24 px-3 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                        <td class="p-4 font-bold text-emerald-700">شارة برونزية</td>
                        <td class="p-4"><input type="number" step="0.1" value="1.0" class="w-20 px-2 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                    </tr>
                    <tr class="hover:bg-emerald-50">
                        <td class="p-4 font-bold text-xl bg-yellow-200">فضي</td>
                        <td class="p-4"><input type="number" value="5000" class="w-24 px-3 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                        <td class="p-4 font-bold text-yellow-700">شارة فضية</td>
                        <td class="p-4"><input type="number" step="0.1" value="1.2" class="w-20 px-2 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                    </tr>
                    <tr class="hover:bg-emerald-50">
                        <td class="p-4 font-bold text-xl bg-gray-200">ذهبي</td>
                        <td class="p-4"><input type="number" value="25000" class="w-24 px-3 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                        <td class="p-4 font-bold text-yellow-700">شارة ذهبية</td>
                        <td class="p-4"><input type="number" step="0.1" value="1.5" class="w-20 px-2 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                    </tr>
                    <tr class="hover:bg-emerald-50">
                        <td class="p-4 font-bold text-xl bg-gradient-to-r from-purple-400 to-pink-400 text-white rounded-xl shadow-lg">ألماس</td>
                        <td class="p-4"><input type="number" value="100000" class="w-24 px-3 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                        <td class="p-4 font-bold text-purple-400">شارة ألماس</td>
                        <td class="p-4"><input type="number" step="0.1" value="2.0" class="w-20 px-2 py-2 border rounded-xl font-bold text-lg text-center shadow-sm"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>