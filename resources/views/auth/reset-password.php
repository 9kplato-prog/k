<?php
// resources/views/auth/reset-password.php - صفحة إعادة تعيين كلمة المرور المتكاملة
?>
<?php include __DIR__ . '/../partials/alerts.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-blue-400 via-indigo-400 to-purple-500 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-white/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-200/30 rounded-full blur-3xl animate-float-slow"></div>
    </div>
    
    <div class="max-w-md w-full space-y-8 bg-white/90 backdrop-blur-xl rounded-4xl shadow-2xl p-10 sm:p-12 border border-white/50 relative z-10 animate-fade-in-up">
        <!-- Logo -->
        <div class="text-center mb-10">
            <a href="/" class="flex items-center justify-center space-x-3 space-x-reverse mb-6 mx-auto">
                <img src="<?= assets_url('images/logos/nuqtaha-logo.png') ?>" alt="نقطها" class="h-16">
            </a>
            <h2 class="text-4xl font-black bg-gradient-to-r from-gray-900 to-gray-800 bg-clip-text text-transparent">
                إعادة تعيين كلمة المرور
            </h2>
            <p class="text-xl text-gray-600 mt-2">أدخل كلمة المرور الجديدة لحسابك</p>
        </div>
        
        <!-- Success/Error Messages -->
        <?php if (session('status')): ?>
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-6 rounded-3xl shadow-xl text-center mb-8">
            <i class="fas fa-check-circle text-4xl mb-4"></i>
            <p class="text-lg font-bold"><?= session('status') ?></p>
        </div>
        <?php endif; ?>
        
        <?php if ($errors->any()): ?>
        <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white p-6 rounded-3xl shadow-xl text-center mb-8 space-y-2">
            <i class="fas fa-exclamation-triangle text-4xl"></i>
            <?php foreach ($errors->all() as $error): ?>
            <p class="text-sm font-bold"><?= $error ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Reset Password Form -->
        <form method="POST" action="/reset-password" id="reset-form" class="space-y-8">
            @csrf
            <input type="hidden" name="token" value="<?= $token ?? '' ?>">
            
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
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-blue-200 focus:border-blue-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="example@email.com" value="<?= old('email', request('email')) ?>">
                </div>
            </div>
            
            <!-- New Password -->
            <div class="space-y-4">
                <label for="password" class="block text-xl font-bold text-gray-900 mb-4">
                    كلمة المرور الجديدة <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <i class="fas fa-lock text-gray-400 text-xl" id="password-toggle"></i>
                    </div>
                    <input id="password" name="password" type="password" required 
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-blue-200 focus:border-blue-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="كلمة مرور قوية (8+ أحرف)">
                    <!-- Password Requirements -->
                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center space-x-3 space-x-reverse p-3 bg-blue-50 border border-blue-200 rounded-2xl">
                            <div id="length-req" class="w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold">!</div>
                            <span>8 أحرف على الأقل</span>
                        </div>
                        <div class="flex items-center space-x-3 space-x-reverse p-3 bg-blue-50 border border-blue-200 rounded-2xl">
                            <div id="number-req" class="w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold">!</div>
                            <span>رقم واحد على الأقل</span>
                        </div>
                        <div class="flex items-center space-x-3 space-x-reverse p-3 bg-blue-50 border border-blue-200 rounded-2xl">
                            <div id="special-req" class="w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold">!</div>
                            <span>رمز خاص واحد على الأقل</span>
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
                           class="w-full pr-12 pl-6 py-5 border border-gray-200 rounded-3xl bg-white/50 backdrop-blur-sm focus:ring-4 focus:ring-blue-200 focus:border-blue-300 transition-all text-lg placeholder-gray-500 shadow-inner hover:shadow-md"
                           placeholder="تأكيد كلمة المرور">
                    <div id="password-match" class="mt-2 hidden p-3 bg-green-50 border border-green-200 rounded-2xl text-green-800 font-semibold flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-check-circle"></i>
                        <span>كلمة المرور متطابقة</span>
                    </div>
                    <div id="password-mismatch" class="mt-2 hidden p-3 bg-red-50 border border-red-200 rounded-2xl text-red-800 font-semibold flex items-center space-x-2 space-x-reverse">
                        <i class="fas fa-times-circle"></i>
                        <span>كلمة المرور غير متطابقة</span>
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" id="reset-btn" class="w-full group relative overflow-hidden px-12 py-6 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-black text-2xl rounded-4xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 transform flex items-center justify-center space-x-4 space-x-reverse">
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-blue-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -skew-x-12"></div>
                <i class="fas fa-key text-3xl relative group-hover:translate-x-1 transition-transform"></i>
                <span class="relative">إعادة تعيين كلمة المرور</span>
                <div class="loading-spinner hidden absolute inset-0 flex items-center justify-center">
                    <div class="w-10 h-10 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                </div>
            </button>
        </form>
        
        <!-- Back to Login -->
        <div class="text-center pt-8 border-t border-gray-200">
            <a href="/login" class="inline-flex items-center px-12 py-4 border-2 border-blue-400 text-blue-600 font-black text-xl rounded-3xl hover:border-blue-500 hover:bg-blue-50 hover:shadow-xl transition-all group">
                <i class="fas fa-arrow-right mr-3 group-hover:translate-x-1 transition-transform"></i>
                <span>العودة لتسجيل الدخول</span>
            </a>
        </div>
        
        <!-- Security Info -->
        <div class="p-6 bg-gradient-to-r from-blue-500/10 to-indigo-500/10 border border-blue-200/50 rounded-3xl text-center text-sm space-y-3">
            <div class="flex items-center justify-center space-x-3 space-x-reverse mb-4">
                <i class="fas fa-shield-alt text-blue-500 text-xl"></i>
                <span class="font-bold text-blue-800">كلمة المرور الجديدة مشفرة بأمان</span>
            </div>
            <div class="flex items-center justify-center space-x-3 space-x-reverse">
                <i class="fas fa-clock text-blue-500"></i>
                <span class="text-blue-800">الرابط صالح لمدة ساعة واحدة فقط</span>
            </div>
        </div>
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

// Password Strength Validation
passwordInput.addEventListener('input', validatePassword);
confirmPasswordInput.addEventListener('input', checkPasswordMatch);

function validatePassword() {
    const password = passwordInput.value;
    const lengthReq = document.getElementById('length-req');
    const numberReq = document.getElementById('number-req');
    const specialReq = document.getElementById('special-req');
    
    // Length check
    if (password.length >= 8) {
        lengthReq.className = 'w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        lengthReq.textContent = '✓';
    } else {
        lengthReq.className = 'w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        lengthReq.textContent = '!';
    }
    
    // Number check
    if (/d/.test(password)) {
        numberReq.className = 'w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        numberReq.textContent = '✓';
    } else {
        numberReq.className = 'w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        numberReq.textContent = '!';
    }
    
    // Special character check
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
        specialReq.className = 'w-5 h-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        specialReq.textContent = '✓';
    } else {
        specialReq.className = 'w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold';
        specialReq.textContent = '!';
    }
}

function checkPasswordMatch() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    const matchEl = document.getElementById('password-match');
    const mismatchEl = document.getElementById('password-mismatch');
    
    if (confirmPassword && password === confirmPassword) {
        matchEl.classList.remove('hidden');
        mismatchEl.classList.add('hidden');
        confirmPasswordInput.style.borderColor = '#10b981';
    } else if (confirmPassword) {
        matchEl.classList.add('hidden');
        mismatchEl.classList.remove('hidden');
        confirmPasswordInput.style.borderColor = '#ef4444';
    } else {
        matchEl.classList.add('hidden');
        mismatchEl.classList.add('hidden');
        confirmPasswordInput.style.borderColor = '#d1d5db';
    }
}

// Form Submission
document.getElementById('reset-form').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('reset-btn');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const icon = submitBtn.querySelector('i');
    const text = submitBtn.querySelector('span');
    
    // Show loading state
    submitBtn.disabled = true;
    icon.style.opacity = '0';
    loadingSpinner.classList.remove('hidden');
    text.textContent = 'جاري إعادة التعيين...';
});

// Enter key submits form
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !document.getElementById('reset-btn').disabled) {
        document.getElementById('reset-form').dispatchEvent(new Event('submit'));
    }
});

// Auto-focus email field
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('email').focus();
});
</script>