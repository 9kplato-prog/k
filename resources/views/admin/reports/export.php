<?php // resources/views/admin/reports/export.php - صفحة تصدير التقارير ?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تصدير التقارير - نقطها</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-50 min-h-screen">
    <div class="max-w-4xl mx-auto py-20 px-6">
        <div class="bg-white rounded-4xl shadow-2xl p-12 border border-gray-100 text-center">
            <div class="w-32 h-32 bg-gradient-to-r from-emerald-500 to-green-600 rounded-4xl flex items-center justify-center mx-auto mb-8 shadow-2xl">
                <i class="fas fa-file-export text-5xl text-white"></i>
            </div>
            <h1 class="text-4xl font-black text-gray-900 mb-4">تم تصدير التقرير بنجاح!</h1>
            <p class="text-xl text-gray-600 mb-8">سيتم تحميل الملف تلقائياً خلال ثوان</p>
            
            <div class="grid md:grid-cols-3 gap-6 mb-12">
                <div class="p-6 bg-emerald-50 border-2 border-emerald-200 rounded-3xl">
                    <i class="fas fa-file-pdf text-4xl text-emerald-600 mb-4 block"></i>
                    <h4 class="font-bold text-xl text-emerald-800">PDF</h4>
                    <p class="text-emerald-700">جودة عالية للطباعة</p>
                </div>
                <div class="p-6 bg-green-50 border-2 border-green-200 rounded-3xl">
                    <i class="fas fa-file-excel text-4xl text-green-600 mb-4 block"></i>
                    <h4 class="font-bold text-xl text-green-800">Excel</h4>
                    <p class="text-green-700">للتحليل والبيانات</p>
                </div>
                <div class="p-6 bg-blue-50 border-2 border-blue-200 rounded-3xl">
                    <i class="fas fa-print text-4xl text-blue-600 mb-4 block"></i>
                    <h4 class="font-bold text-xl text-blue-800">طباعة</h4>
                    <p class="text-blue-700">طباعة مباشرة</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/admin/reports" class="px-12 py-6 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-bold rounded-4xl shadow-2xl hover:shadow-3xl flex-1 text-center">
                    <i class="fas fa-arrow-right mr-2"></i>التقارير الرئيسية
                </a>
                <button onclick="printReport()" class="px-12 py-6 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-4xl shadow-2xl hover:shadow-3xl">
                    <i class="fas fa-print mr-2"></i>طباعة الآن
                </button>
            </div>
        </div>
    </div>

    <script>
    setTimeout(() => {
        // Simulate download
        const link = document.createElement('a');
        link.href = '#';
        link.download = 'nuqtaha-report.pdf';
        link.click();
    }, 2000);

    function printReport() {
        window.print();
    }
    </script>
</body>
</html>