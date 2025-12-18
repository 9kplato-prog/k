<!-- Branding Panel -->
<div class="space-y-8">
    <h2 class="text-3xl font-black text-gray-900">الشعار والعلامة التجارية</h2>
    
    <!-- Logo Upload -->
    <div class="grid lg:grid-cols-2 gap-8">
        <div class="space-y-6">
            <div class="p-8 border-2 border-dashed border-gray-300 rounded-4xl text-center hover:border-purple-400 hover:bg-purple-50 transition-all cursor-pointer group">
                <input type="file" id="logo-upload" accept="image/*" class="hidden">
                <label for="logo-upload" class="cursor-pointer w-full h-full flex flex-col items-center justify-center py-12">
                    <i class="fas fa-cloud-upload-alt text-6xl text-gray-400 group-hover:text-purple-500 mb-6 transition-all"></i>
                    <h3 class="text-2xl font-black text-gray-900 group-hover:text-purple-600 mb-4 transition-all">ارفع الشعار</h3>
                    <p class="text-xl text-gray-600 max-w-md mx-auto">PNG أو SVG - الحد الأقصى 500x100 بكسل</p>
                    <div class="mt-6 p-4 bg-white rounded-3xl shadow-lg w-full max-w-sm">
                        <img id="logo-preview" src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" class="w-full h-20 object-contain rounded-2xl">
                    </div>
                </label>
            </div>
            
            <!-- Favicon -->
            <div class="p-8 border-2 border-dashed border-gray-300 rounded-4xl text-center hover:border-emerald-400 hover:bg-emerald-50">
                <input type="file" id="favicon-upload" accept="image/*" class="hidden">
                <label for="favicon-upload" class="cursor-pointer w-full h-full flex flex-col items-center justify-center py-12">
                    <i class="fas fa-gem text-6xl text-gray-400 mb-6"></i>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">أيقونة الموقع</h3>
                    <p class="text-lg text-gray-600">32x32 أو 64x64 بكسل</p>
                    <img id="favicon-preview" src="<?= assets_url('images/favicon.ico') ?>" class="w-12 h-12 rounded-full mt-4 shadow-lg">
                </label>
            </div>
        </div>
        
        <!-- Site Title & Fonts -->
        <div class="space-y-6">
            <div>
                <label class="block text-xl font-bold text-gray-900 mb-4">عنوان الموقع</label>
                <input type="text" id="site-title" value="<?= config('app.name', 'نقطها') ?>" 
                       class="w-full px-6 py-6 border-2 border-gray-200 rounded-4xl focus:ring-4 focus:ring-purple-200 text-xl shadow-xl">
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">خط العناوين</label>
                    <select id="title-font" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4">
                        <option value="font-black">Bold Black</option>
                        <option value="font-bold">Bold</option>
                        <option value="font-semibold">Semi Bold</option>
                        <option value="font-medium">Medium</option>
                    </select>
                </div>
                <div>
                    <label class="block text-lg font-bold text-gray-900 mb-3">خط النصوص</label>
                    <select id="body-font" class="w-full px-6 py-4 border-2 border-gray-200 rounded-3xl focus:ring-4">
                        <option value="font-normal">Normal</option>
                        <option value="font-medium">Medium</option>
                        <option value="font-semibold">Semi Bold</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Logo Preview
document.getElementById('logo-upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('logo-preview');
    const reader = new FileReader();
    reader.onload = function(e) {
        preview.src = e.target.result;
    }
    reader.readAsDataURL(file);
});
</script>