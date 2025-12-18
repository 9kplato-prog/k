<?php
// resources/views/auth/forgot-password.php - صفحة نسيت كلمة المرور المتكاملة
?>
<?php include __DIR__ . '/../partials/alerts.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-purple-400 via-pink-300 to-purple-500 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="max-w-md w-full space-y-8 bg-white/90 backdrop-blur-xl rounded-4xl shadow-2xl p-10 sm:p-12 border border-white/50 relative z-10 animate-fade-in-up">
        <!-- Logo -->
        <div class="text-center mb-10">
            <a href="/" class="flex items-center justify-center space-x-3 space-x-reverse mb-6 mx-auto">
                <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-16">
            </a>
            <h2 class="text-4xl font-black bg-gradient-to-r from-gray-900 to-gray-800 bg-clip-text text-transparent">
                استعادة كلمة المرور
            </h2>
            <p class="text-xl text-gray-600 mt-2">أدخل بريدك الإلكتروني لاستعادة كلمة المرور</p>
        </div>
        
        <!-- Success Message -->
        <?php if (session('status')): ?>
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-8 rounded-3xl shadow-2xl text-center animate-pulse">
            <i class="fas fa-check-circle text-5xl mb-6"></i>
            <h3 class="text-2xl font-black mb-4">تم إرسال الرابط!</h3>
            <p class="text-xl leading-relaxed"><?= session('status') ?></p>
            <div class="mt-6 p-4 bg-white/20 rounded-2xl">
                <p class="text-lg font-semibold">تحقق من بريدك الإلكتروني</p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Forgot Password Form -->
        <form method="POST" action="/forgot-password" id="forgot-form" class="space-y-8">
            @csrf
            
            <!-- Email -->
            <div>
                <label for="email" class="block text-xl font-bold text-gray-900 mb-4">
                    البريد الإلكتروني <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400 text-xl"></i>
                    </div>
                    <input id="email" name="email" type="email" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-purple-200 focus:border-purple-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="example@email.com" value="<?= old('email', session('email')) ?>">
                    <?php if ($errors->has('email')): ?>
                    <p class="mt-2 text-sm text-red-600 flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= $errors->first('email') ?></span>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" id="send-btn" class="w-full group relative overflow-hidden px-12 py-6 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform flex items-center justify-center space-x-4 space-x-reverse">
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-purple-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -skew-x-12"></div>
                <i class="fas fa-paper-plane text-3xl relative group-hover:translate-x-1 transition-transform"></i>
                <span class="relative">إرسال رابط الاستعادة</span>
                <div class="loading-spinner hidden absolute inset-0 flex items-center justify-center">
                    <div class="w-10 h-10 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                </div>
            </button>
        </form>
        
        <!-- Back to Login -->
        <div class="text-center pt-8 border-t border-gray-200">
            <a href="/login" class="inline-flex items-center px-12 py-4 border-2 border-purple-400 text-purple-600 font-black text-xl rounded-3xl hover:border-purple-500 hover:bg-purple-50 hover:shadow-xl transition-all group">
                <i class="fas fa-arrow-right mr-3 group-hover:translate-x-1 transition-transform"></i>
                <span>العودة لتسجيل الدخول</span>
            </a>
        </div>
        
        <!-- Additional Info -->
        <div class="p-6 bg-gradient-to-r from-purple-500/10 to-pink-500/10 border border-purple-200/50 rounded-3xl text-center text-sm space-y-3">
            <div class="flex items-center justify-center space-x-3 space-x-reverse mb-4">
                <i class="fas fa-clock text-purple-500 text-xl"></i>
                <span class="font-bold text-purple-800">الرابط صالح لمدة ساعة واحدة</span>
            </div>
            <div class="flex items-center justify-center space-x-3 space-x-reverse">
                <i class="fas fa-shield-alt text-purple-500"></i>
                <span class="text-purple-800">جميع الطلبات آمنة ومشفرة</span>
            </div>
        </div>
        
        <!-- Guest Protection -->
        <?php if (auth()->check()): ?>
        <div class="text-center p-8 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-3xl shadow-2xl">
            <i class="fas fa-check-circle text-4xl mb-4"></i>
            <h3 class="text-2xl font-black mb-2">أنت مسجل الدخول بالفعل!</h3>
            <a href="/dashboard" class="inline-flex items-center px-8 py-3 bg-white text-green-600 font-bold rounded-2xl hover:shadow-xl transition-all">
                <i class="fas fa-tachometer-alt mr-2"></i>
                لوحة التحكم
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes float-slow {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-float-slow {
    animation: float-slow 8s ease-in-out infinite;
}

.loading-spinner {
    pointer-events: none;
}
</style>

<script>
// Form Submission with AJAX-like feedback
document.getElementById('forgot-form').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('send-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const icon = submitBtn.querySelector('i');
    const text = submitBtn.querySelector('span');
    
    // Show loading state
    submitBtn.disabled = true;
    icon.style.opacity = '0';
    loadingSpinner.classList.remove('hidden');
    text.textContent = 'جاري إرسال الرابط...';
    
    // Simulate API call (remove in production)
    setTimeout(() => {
        // Success simulation
        sessionStorage.setItem('status', 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني!');
        window.location.reload();
    }, 2000);
});

// Enter key submits form
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !document.getElementById('send-btn').disabled) {
        document.getElementById('forgot-form').dispatchEvent(new Event('submit'));
    }
});

// Auto-focus email field
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('email').focus();
});
</script>