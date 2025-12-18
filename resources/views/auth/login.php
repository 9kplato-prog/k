<?php
// resources/views/auth/login.php - صفحة تسجيل الدخول المتكاملة والأنيقة
?>
<?php include __DIR__ . '/../partials/alerts.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-orange-400 via-orange-300 to-yellow-400 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-yellow-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="max-w-md w-full space-y-8 bg-white/90 backdrop-blur-xl rounded-4xl shadow-2xl p-10 sm:p-12 border border-white/50 relative z-10 animate-fade-in-up">
        <!-- Logo -->
        <div class="text-center mb-10">
            <a href="/" class="flex items-center justify-center space-x-3 space-x-reverse mb-6 mx-auto">
                <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-16">
            </a>
            <h2 class="text-4xl font-black bg-gradient-to-r from-gray-900 to-gray-800 bg-clip-text text-transparent">
                مرحباً بعودتك
            </h2>
            <p class="text-xl text-gray-600 mt-2">تسجيل الدخول للوحة التحكم الخاصة بك</p>
        </div>
        
        <!-- Login Form -->
        <form method="POST" action="/login" id="login-form" class="space-y-8">
            @csrf
            
            <!-- Email -->
            <div>
                <label for="email" class="block text-xl font-bold text-gray-900 mb-4">
                    البريد الإلكتروني
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400 text-xl"></i>
                    </div>
                    <input id="email" name="email" type="email" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-orange-200 focus:border-orange-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="example@email.com" value="<?= old('email') ?>">
                </div>
            </div>
            
            <!-- Password -->
            <div class="space-y-4">
                <label for="password" class="block text-xl font-bold text-gray-900 mb-4">
                    كلمة المرور
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <i class="fas fa-lock text-gray-400 text-xl" id="password-toggle"></i>
                    </div>
                    <input id="password" name="password" type="password" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-orange-200 focus:border-orange-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="••••••••••••">
                </div>
            </div>
            
            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <label class="flex items-center space-x-3 space-x-reverse cursor-pointer">
                    <input type="checkbox" name="remember" class="w-6 h-6 text-orange-600 rounded border-gray-300 focus:ring-orange-500">
                    <span class="text-lg font-semibold text-gray-700">تذكرني</span>
                </label>
                
                <div class="text-center">
                    <a href="/password/reset" class="text-orange-600 hover:text-orange-700 font-bold text-lg transition-colors group inline-flex items-center">
                        نسيت كلمة المرور؟
                        <i class="fas fa-question-circle ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            
            <!-- Login Button -->
            <button type="submit" id="login-btn" class="w-full group relative overflow-hidden px-12 py-6 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform flex items-center justify-center space-x-4 space-x-reverse">
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-orange-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -skew-x-12"></div>
                <i class="fas fa-sign-in-alt text-3xl relative group-hover:translate-x-1 transition-transform"></i>
                <span class="relative">تسجيل الدخول</span>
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
                <span class="px-4 py-2 bg-white text-gray-500 font-bold tracking-wider">أو</span>
            </div>
        </div>
        
        <!-- Register Link -->
        <div class="text-center space-y-6">
            <p class="text-xl text-gray-700">
                ليس لديك حساب؟
                <a href="/register" class="font-black text-orange-600 hover:text-orange-700 text-2xl ml-2 transition-all group inline-flex items-center">
                    إنشاء حساب جديد
                    <i class="fas fa-user-plus ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </p>
            
            <!-- Social Login (Future) -->
            <div class="grid grid-cols-2 gap-4 pt-8 border-t border-gray-200">
                <button type="button" class="flex items-center justify-center px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-3xl hover:border-gray-400 hover:bg-gray-50 transition-all shadow-lg hover:shadow-xl">
                    <i class="fab fa-google text-2xl mr-3"></i>
                    <span>Google</span>
                </button>
                <button type="button" class="flex items-center justify-center px-8 py-4 border-2 border-blue-400 text-blue-600 font-bold rounded-3xl hover:border-blue-500 hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl">
                    <i class="fab fa-facebook text-2xl mr-3 text-blue-600"></i>
                    <span>Facebook</span>
                </button>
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
// Password Toggle
const passwordToggle = document.getElementById('password-toggle');
const passwordInput = document.getElementById('password');
passwordToggle.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});

// Form Submission
document.getElementById('login-form').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('login-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const icon = submitBtn.querySelector('i');
    const text = submitBtn.querySelector('span');
    
    // Show loading state
    submitBtn.disabled = true;
    icon.style.opacity = '0';
    loadingSpinner.classList.remove('hidden');
    text.textContent = 'جاري تسجيل الدخول...';
    
    // Simulate API call
    setTimeout(() => {
        // Simulate success (remove in production)
        session()->flash('success', 'تم تسجيل الدخول بنجاح!');
        window.location.href = '/dashboard';
    }, 2000);
});

// Enter key submits form
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !document.getElementById('login-btn').disabled) {
        document.getElementById('login-form').dispatchEvent(new Event('submit'));
    }
});
</script>