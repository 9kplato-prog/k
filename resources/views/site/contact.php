<?php
// resources/views/site/contact.php - صفحة تواصل معنا المتكاملة
?>

<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-500 via-green-500 to-emerald-600 min-h-[500px] overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0">
        <div class="absolute top-20 right-20 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-emerald-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-6 h-full flex items-center">
        <div class="grid lg:grid-cols-2 gap-16 items-center text-white max-w-6xl mx-auto">
            <!-- Left Content -->
            <div>
                <div class="inline-flex items-center px-8 py-4 bg-white/30 backdrop-blur-sm rounded-3xl mb-12 border border-white/50 max-w-max">
                    <i class="fas fa-envelope text-2xl mr-4"></i>
                    <span class="text-2xl font-bold">تواصل معنا</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    نحن هنا لمساعدتك
                    <span class="block text-3xl md:text-4xl text-emerald-200">في كل خطوة</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 opacity-90 leading-relaxed max-w-lg">
                    سواء كنت عميل أو صاحب مطعم، فريق الدعم جاهز للرد خلال 24 ساعة
                </p>
                
                <!-- Quick Contact -->
                <div class="space-y-6 mb-16">
                    <div class="flex items-center space-x-4 space-x-reverse p-6 bg-white/20 backdrop-blur-sm rounded-3xl">
                        <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center shadow-2xl">
                            <i class="fas fa-phone text-emerald-600 text-2xl"></i>
                        </div>
                        <div class="text-right">
                            <h4 class="text-2xl font-bold mb-2">الهاتف</h4>
                            <a href="tel:+966112345678" class="text-xl font-semibold hover:text-yellow-300 transition-colors">+966 11 234 5678</a>
                            <p class="text-lg opacity-90">9:00 ص - 10:00 م</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4 space-x-reverse p-6 bg-white/20 backdrop-blur-sm rounded-3xl">
                        <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center shadow-2xl">
                            <i class="fab fa-whatsapp text-emerald-600 text-2xl"></i>
                        </div>
                        <div class="text-right">
                            <h4 class="text-2xl font-bold mb-2">واتساب</h4>
                            <a href="https://wa.me/+966551234567" target="_blank" class="text-xl font-semibold hover:text-yellow-300 transition-colors">+966 55 123 4567</a>
                            <p class="text-lg opacity-90">متاح 24/7</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Preview -->
            <div class="relative">
                <img src="<?= assets_url('images/contact-illustration.png') ?>" alt="تواصل معنا" 
                     class="w-full max-w-lg mx-auto rounded-4xl shadow-2xl drop-shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-20">
                <h2 class="text-5xl md:text-6xl font-black mb-6 bg-gradient-to-r from-gray-800 to-gray-900 bg-clip-text text-transparent">
                    أرسل رسالتك
                </h2>
                <p class="text-2xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    سنرد عليك خلال 24 ساعة. كل الرسائل مهمة لنا!
                </p>
            </div>
            
            <!-- Contact Form -->
            <form id="contact-form" class="bg-white rounded-4xl shadow-2xl p-12 space-y-8">
                <!-- Personal Info -->
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">الاسم الكامل <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required 
                               class="w-full px-6 py-5 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent transition-all text-lg" 
                               placeholder="أدخل اسمك الكامل">
                    </div>
                    
                    <div>
                        <label class="block text-xl font-bold text-gray-900 mb-4">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required 
                               class="w-full px-6 py-5 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent transition-all text-lg" 
                               placeholder="example@email.com">
                    </div>
                </div>
                
                <!-- Contact Type -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">نوع الاستفسار <span class="text-red-500">*</span></label>
                    <select name="inquiry_type" required class="w-full px-6 py-5 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent transition-all text-lg">
                        <option value="">اختر نوع الاستفسار</option>
                        <option value="support">دعم فني</option>
                        <option value="restaurant">استفسار مطعم</option>
                        <option value="partnership">شراكة تجارية</option>
                        <option value="feedback">اقتراحات</option>
                        <option value="other">أخرى</option>
                    </select>
                </div>
                
                <!-- Phone -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">رقم الهاتف (اختياري)</label>
                    <input type="tel" name="phone" 
                           class="w-full px-6 py-5 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent transition-all text-lg" 
                           placeholder="966551234567">
                </div>
                
                <!-- Message -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">رسالتك <span class="text-red-500">*</span></label>
                    <textarea name="message" rows="6" required 
                              class="w-full px-6 py-5 border border-gray-200 rounded-3xl focus:ring-4 focus:ring-emerald-200 focus:border-transparent transition-all text-lg resize-vertical" 
                              placeholder="أخبرنا بتفاصيل استفسارك..."></textarea>
                </div>
                
                <!-- File Upload -->
                <div>
                    <label class="block text-xl font-bold text-gray-900 mb-4">إرفاق ملف (اختياري)</label>
                    <div class="flex items-center justify-center px-8 py-12 border-2 border-dashed border-gray-300 rounded-3xl hover:border-emerald-300 hover:bg-emerald-50 transition-all cursor-pointer group">
                        <input type="file" name="attachment" accept="image/*,.pdf,.doc,.docx" class="hidden" id="file-upload">
                        <label for="file-upload" class="cursor-pointer w-full text-center">
                            <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 group-hover:text-emerald-500 mb-6 transition-all block"></i>
                            <h4 class="text-2xl font-bold text-gray-900 group-hover:text-emerald-600 mb-2 transition-all">ارفع ملف</h4>
                            <p class="text-lg text-gray-600 max-w-md mx-auto">صور أو مستندات (max 5MB)</p>
                        </label>
                        <div id="file-preview" class="flex flex-wrap gap-3 mt-6 hidden"></div>
                    </div>
                </div>
                
                <!-- Submit -->
                <button type="submit" id="submit-btn" class="w-full group px-12 py-8 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all flex items-center justify-center space-x-4 space-x-reverse">
                    <i class="fas fa-paper-plane text-3xl group-hover:translate-x-2 transition-transform"></i>
                    <span>إرسال الرسالة</span>
                    <div class="loading-spinner hidden w-8 h-8 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="py-32 bg-gradient-to-br from-gray-900 to-black text-white">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12 text-center lg:text-right">
            <!-- Office -->
            <div class="group p-12 bg-white/10 backdrop-blur-sm rounded-4xl hover:bg-white/20 transition-all hover:shadow-2xl hover:-translate-y-4">
                <div class="w-24 h-24 bg-gradient-to-r from-emerald-400 to-green-500 rounded-4xl flex items-center justify-center mx-auto lg:mx-0 mb-8 text-3xl text-black font-bold shadow-2xl group-hover:scale-110 transition-all">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h4 class="text-3xl font-black mb-6 text-white">المكتب الرئيسي</h4>
                <p class="text-xl mb-6 opacity-90">حي العليا، الرياض</p>
                <p class="text-2xl font-bold text-emerald-400">الأحد - الخميس 9:00 - 18:00</p>
            </div>
            
            <!-- Email -->
            <div class="group p-12 bg-white/10 backdrop-blur-sm rounded-4xl hover:bg-white/20 transition-all hover:shadow-2xl hover:-translate-y-4">
                <div class="w-24 h-24 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-4xl flex items-center justify-center mx-auto lg:mx-0 mb-8 text-3xl text-black font-bold shadow-2xl group-hover:scale-110 transition-all">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4 class="text-3xl font-black mb-6 text-white">البريد الإلكتروني</h4>
                <div class="space-y-2">
                    <a href="mailto:support@nuqtaha.com" class="block text-xl hover:text-emerald-400 transition-all">support@nuqtaha.com</a>
                    <a href="mailto:owner@nuqtaha.com" class="block text-xl hover:text-emerald-400 transition-all">owner@nuqtaha.com</a>
                </div>
            </div>
            
            <!-- Social -->
            <div class="group p-12 bg-white/10 backdrop-blur-sm rounded-4xl hover:bg-white/20 transition-all hover:shadow-2xl hover:-translate-y-4">
                <div class="w-24 h-24 bg-gradient-to-r from-purple-400 to-pink-500 rounded-4xl flex items-center justify-center mx-auto lg:mx-0 mb-8 text-3xl text-black font-bold shadow-2xl group-hover:scale-110 transition-all">
                    <i class="fas fa-share-alt"></i>
                </div>
                <h4 class="text-3xl font-black mb-6 text-white">تابعنا</h4>
                <div class="flex justify-center lg:justify-start space-x-6 space-x-reverse">
                    <a href="#" class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-2xl hover:scale-110 hover:shadow-xl transition-all shadow-lg">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-2xl hover:scale-110 hover:shadow-xl transition-all shadow-lg">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-2xl hover:scale-110 hover:shadow-xl transition-all shadow-lg">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="bg-white rounded-4xl shadow-2xl overflow-hidden">
            <div id="contact-map" class="h-96 w-full"></div>
        </div>
    </div>
</section>

<script>
// Form Submission with AJAX
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submit-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const originalText = submitBtn.innerHTML;
    
    // Show loading
    submitBtn.disabled = true;
    loadingSpinner.classList.remove('hidden');
    submitBtn.querySelector('span').textContent = 'جاري الإرسال...';
    
    // Simulate form submission
    setTimeout(() => {
        // Success response
        session()->flash('success', 'تم إرسال رسالتك بنجاح! سنرد خلال 24 ساعة.');
        
        // Reset form
        this.reset();
        document.getElementById('file-preview').innerHTML = '';
        
        // Hide loading
        submitBtn.disabled = false;
        loadingSpinner.classList.add('hidden');
        submitBtn.innerHTML = originalText;
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }, 2000);
});

// File Upload Preview
document.getElementById('file-upload').addEventListener('change', function(e) {
    const files = e.target.files;
    const preview = document.getElementById('file-preview');
    preview.classList.remove('hidden');
    preview.innerHTML = '';
    
    Array.from(files).forEach((file, index) => {
        if (index < 3) { // Max 3 previews
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative w-24 h-24 rounded-2xl overflow-hidden bg-gray-100 shadow-lg';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <button type="button" class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-all" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>