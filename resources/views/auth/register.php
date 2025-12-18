<?php
// resources/views/auth/register.php - صفحة التسجيل المتكاملة والأنيقة
?>
<?php include __DIR__ . '/../partials/alerts.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-emerald-400 via-green-300 to-emerald-500 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-emerald-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="max-w-md w-full space-y-8 bg-white/90 backdrop-blur-xl rounded-4xl shadow-2xl p-10 sm:p-12 border border-white/50 relative z-10 animate-fade-in-up">
        <!-- Logo -->
        <div class="text-center mb-10">
            <a href="/" class="flex items-center justify-center space-x-3 space-x-reverse mb-6 mx-auto">
                <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-16">
            </a>
            <h2 class="text-4xl font-black bg-gradient-to-r from-gray-900 to-gray-800 bg-clip-text text-transparent">
                انضم إلينا الآن
            </h2>
            <p class="text-xl text-gray-600 mt-2">أنشئ حسابك واحصل على 25 نقطة ترحيبية مجاناً!</p>
        </div>
        
        <!-- Register Form -->
        <form method="POST" action="/register" id="register-form" class="space-y-8">
            @csrf
            
            <!-- Name -->
            <div>
                <label for="name" class="block text-xl font-bold text-gray-900 mb-4">
                    الاسم الكامل <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400 text-xl"></i>
                    </div>
                    <input id="name" name="name" type="text" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-emerald-200 focus:border-emerald-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="أدخل اسمك الكامل" value="<?= old('name') ?>">
                </div>
            </div>
            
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
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-emerald-200 focus:border-emerald-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="example@email.com" value="<?= old('email') ?>">
                </div>
            </div>
            
            <!-- Phone -->
            <div>
                <label for="phone" class="block text-xl font-bold text-gray-900 mb-4">
                    رقم الهاتف <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-phone text-gray-400 text-xl"></i>
                    </div>
                    <input id="phone" name="phone" type="tel" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-emerald-200 focus:border-emerald-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="966551234567" value="<?= old('phone') ?>">
                </div>
            </div>
            
            <!-- Password -->
            <div class="space-y-4">
                <label for="password" class="block text-xl font-bold text-gray-900 mb-4">
                    كلمة المرور <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <i class="fas fa-lock text-gray-400 text-xl" id="password-toggle"></i>
                    </div>
                    <input id="password" name="password" type="password" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-emerald-200 focus:border-emerald-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="حد أدنى 8 أحرف">
                    <div class="mt-2 text-sm space-y-1">
                        <div class="flex items-center space-x-2 space-x-reverse text-gray-500">
                            <div class="w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold">!</div>
                            <span>يجب أن تحتوي على 8 أحرف على الأقل</span>
                        </div>
                        <div class="flex items-center space-x-2 space-x-reverse text-gray-500">
                            <div class="w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold">!</div>
                            <span>رقم واحد على الأقل</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xl font-bold text-gray-900 mb-4">
                    تأكيد كلمة المرور <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <i class="fas fa-lock text-gray-400 text-xl" id="confirm-password-toggle"></i>
                    </div>
                    <input id="password_confirmation" name="password_confirmation" type="password" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-emerald-200 focus:border-emerald-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="تأكيد كلمة المرور">
                </div>
            </div>
            
            <!-- Terms Checkbox -->
            <div class="flex items-center space-x-4 space-x-reverse">
                <input type="checkbox" name="terms" id="terms" required class="w-6 h-6 text-emerald-600 rounded border-gray-300 focus:ring-emerald-500">
                <label for="terms" class="text-lg font-semibold text-gray-700 cursor-pointer flex items-center space-x-2 space-x-reverse">
                    <span>أوافق على</span>
                    <a href="/terms" class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors">الشروط والأحكام</a>
                    <span>و</span>
                    <a href="/privacy" class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors">سياسة الخصوصية</a>
                </label>
            </div>
            
            <!-- Register Button -->
            <button type="submit" id="register-btn" class="w-full group relative overflow-hidden px-12 py-6 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform flex items-center justify-center space-x-4 space-x-reverse">
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-emerald-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -skew-x-12"></div>
                <i class="fas fa-user-plus text-3xl relative group-hover:translate-x-1 transition-transform"></i>
                <span class="relative">إنشاء الحساب</span>
                <div class="loading-spinner hidden absolute inset-0 flex items-center justify-center">
                    <div class="w-10 h-10 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                </div>
            </button>
        </form>
        
        <!-- Divider -->
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="px-4 py-2 bg-white text-gray-500 font-bold tracking-wider">لديك حساب؟</span>
            </div>
        </div>
        
        <!-- Login Link -->
        <div class="text-center">
            <a href="/login" class="inline-flex items-center px-12 py-6 border-2 border-emerald-400 text-emerald-600 font-black text-xl rounded-4xl hover:border-emerald-500 hover:bg-emerald-50 hover:shadow-xl transition-all group">
                <i class="fas fa-sign-in-alt mr-3 group-hover:translate-x-1 transition-transform"></i>
                <span>تسجيل الدخول</span>
            </a>
        </div>
        
        <!-- Rewards Preview -->
        <div class="p-8 bg-gradient-to-r from-emerald-500/10 to-green-500/10 border border-emerald-200/50 rounded-3xl text-center">
            <div class="flex items-center justify-center space-x-3 space-x-reverse mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg">25</div>
                <i class="fas fa-coins text-3xl text-emerald-500"></i>
            </div>
            <h4 class="text-2xl font-black text-gray-900 mb-2">نقاط ترحيبية!</h4>
            <p class="text-lg text-gray-700">احصل على 25 نقطة فور إنشاء حسابك</p>
        </div>
        
        <!-- Guest Protection -->
        <?php if (auth()->check()): ?>
        <div class="text-center p-8 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-3xl shadow-2xl">
            <i class="fas fa-check-circle text-4xl mb-4"></i>
            <h3 class="text-2xl font-black mb-2">مرحباً <?= auth()->user()->name ?>!</h3>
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
// Password Toggle
const passwordToggle = document.getElementById('password-toggle');
const passwordInput = document.getElementById('password');
passwordToggle.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});

const confirmPasswordToggle = document.getElementById('confirm-password-toggle');
const confirmPasswordInput = document.getElementById('password_confirmation');
confirmPasswordToggle.addEventListener('click', function() {
    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmPasswordInput.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});

// Real-time Password Match Check
passwordInput.addEventListener('input', checkPasswordMatch);
confirmPasswordInput.addEventListener('input', checkPasswordMatch);

function checkPasswordMatch() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    if (confirmPassword && password !== confirmPassword) {
        confirmPasswordInput.style.borderColor = '#ef4444';
        confirmPasswordInput.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
    } else {
        confirmPasswordInput.style.borderColor = '#d1d5db';
        confirmPasswordInput.style.boxShadow = 'none';
    }
}

// Form Submission
document.getElementById('register-form').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('register-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const icon = submitBtn.querySelector('i');
    const text = submitBtn.querySelector('span');
    
    // Show loading state
    submitBtn.disabled = true;
    icon.style.opacity = '0';
    loadingSpinner.classList.remove('hidden');
    text.textContent = 'جاري إنشاء الحساب...';
    
    // Simulate API call
    setTimeout(() => {
        // Simulate success (remove in production)
        session()->flash('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في نقطها 🎉');
        window.location.href = '/dashboard';
    }, 2500);
});

// Enter key submits form
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !document.getElementById('register-btn').disabled) {
        document.getElementById('register-form').dispatchEvent(new Event('submit'));
    }
});
</script>