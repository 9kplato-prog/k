// public/assets/js/auth.js - نظام المصادقة الكامل والآمن
'use strict';

document.addEventListener('DOMContentLoaded', function() {
    initAuthForms();
    initPasswordToggle();
    initAuthValidation();
    initTwoFactor();
    checkAuthStatus();
    initSocialLogin();
});

// تهيئة نماذج المصادقة
function initAuthForms() {
    document.querySelectorAll('.auth-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            const action = form.dataset.action || 'login';
            
            performAuthAction(action, formData, form);
        });
    });
}

// إجراء عملية المصادقة
function performAuthAction(action, formData, form) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Loading state
    showLoading(submitBtn, originalText);
    
    fetch(`/api/auth.php?action=${action}`, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        hideLoading(submitBtn, originalText);
        
        if (data.success) {
            handleAuthSuccess(data, action);
        } else {
            handleAuthError(data.message || 'حدث خطأ غير متوقع', form);
        }
    })
    .catch(error => {
        hideLoading(submitBtn, originalText);
        handleAuthError('خطأ في الاتصال بالخادم', form);
        console.error('Auth error:', error);
    });
}

function handleAuthSuccess(data, action) {
    switch(action) {
        case 'login':
            showAlert('تم تسجيل الدخول بنجاح!', 'success');
            setTimeout(() => {
                window.location.href = data.redirect || '/';
            }, 1500);
            break;
            
        case 'register':
            showAlert('تم إنشاء حسابك بنجاح!', 'success');
            setTimeout(() => {
                window.location.href = '/login';
            }, 2000);
            break;
            
        case 'reset-password':
            showAlert('تم تحديث كلمة المرور بنجاح!', 'success');
            setTimeout(() => {
                window.location.href = '/login';
            }, 1500);
            break;
            
        case 'forgot-password':
            showAlert('تم إرسال رابط إعادة التعيين إلى بريدك', 'success');
            break;
    }
}

function handleAuthError(message, form) {
    // إزالة التنبيهات السابقة
    form.querySelectorAll('.error-message').forEach(el => el.remove());
    
    // عرض خطأ في الأعلى
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message alert alert-error';
    errorDiv.innerHTML = `
        <i class="fas fa-exclamation-circle"></i>
        ${escapeHtml(message)}
        <button type="button" class="close-btn" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.parentNode.insertBefore(errorDiv, submitBtn);
    
    // اهتزاز النموذج
    form.style.animation = 'shake 0.5s ease-in-out';
    setTimeout(() => form.style.animation = '', 500);
    
    // التركيز على أول خطأ
    const firstError = form.querySelector('.is-invalid');
    if (firstError) firstError.focus();
}

// إظهار/إخفاء كلمة المرور
function initPasswordToggle() {
    document.querySelectorAll('.password-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const passwordField = document.querySelector(targetId);
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordField.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
    });
}

// التحقق من صحة النماذج في الوقت الحقيقي
function initAuthValidation() {
    document.querySelectorAll('.auth-form input, .auth-form select').forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearFieldError(this);
        });
    });
}

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.dataset.validate;
    
    clearFieldError(field);
    
    let isValid = true;
    let errorMessage = '';
    
    switch(fieldName) {
        case 'email':
            if (!validateEmail(value)) {
                errorMessage = 'البريد الإلكتروني غير صحيح';
                isValid = false;
            }
            break;
            
        case 'password':
            if (value.length < 6) {
                errorMessage = 'كلمة المرور 6 أحرف على الأقل';
                isValid = false;
            }
            break;
            
        case 'confirm-password':
            const passwordField = document.querySelector('input[name="password"]');
            if (value !== passwordField?.value) {
                errorMessage = 'كلمات المرور غير متطابقة';
                isValid = false;
            }
            break;
            
        case 'phone':
            if (!validatePhone(value)) {
                errorMessage = 'رقم الهاتف السعودي غير صحيح';
                isValid = false;
            }
            break;
            
        case 'required':
            if (!value) {
                errorMessage = getFieldLabel(field) + ' مطلوب';
                isValid = false;
            }
            break;
    }
    
    if (!isValid) {
        showFieldError(field, errorMessage);
    }
    
    return isValid;
}

function validateEmail(email) {
    const emailRegex = /^[^s@]+@[^s@]+.[^s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^(+?966|0)?5[0-9]{8}$/;
    return phoneRegex.test(phone.replace(/s/g, ''));
}

function getFieldLabel(field) {
    const labels = {
        'first_name': 'الاسم الأول',
        'last_name': 'الاسم الأخير',
        'email': 'البريد الإلكتروني',
        'phone': 'رقم الهاتف',
        'city': 'المدينة',
        'password': 'كلمة المرور'
    };
    return labels[field.name] || field.placeholder || 'هذا الحقل';
}

function clearFieldError(field) {
    field.classList.remove('is-invalid');
    const errorEl = field.parentElement.querySelector('.field-error');
    if (errorEl) errorEl.remove();
}

function showFieldError(field, message) {
    field.classList.add('is-invalid');
    
    let errorEl = field.parentElement.querySelector('.field-error');
    if (!errorEl) {
        errorEl = document.createElement('div');
        errorEl.className = 'field-error text-danger small mt-1';
        field.parentElement.appendChild(errorEl);
    }
    errorEl.textContent = message;
}

// التحقق بخطوتين (2FA)
function initTwoFactor() {
    const twoFactorToggle = document.getElementById('two-factor-toggle');
    
    if (twoFactorToggle) {
        twoFactorToggle.addEventListener('change', function() {
            fetch('/api/auth.php?action=toggle_2fa', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ enable: this.checked })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    this.checked = !this.checked;
                    showAlert(data.message, 'error');
                } else {
                    showAlert(data.message, 'success');
                }
            });
        });
    }
    
    // OTP Input
    const otpInput = document.getElementById('otp-input');
    if (otpInput) {
        otpInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
            if (this.value.length === 6) {
                document.querySelector('#two-factor-form button[type="submit"]').click();
            }
        });
        otpInput.focus();
    }
}

// التحقق من حالة المصادقة
function checkAuthStatus() {
    fetch('/api/auth.php?action=check_status', { 
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.authenticated && window.location.pathname.includes('login')) {
            window.location.href = '/';
        }
    });
}

// تسجيل الدخول الاجتماعي
function initSocialLogin() {
    document.querySelectorAll('.social-login-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const provider = this.dataset.provider;
            const redirectUrl = encodeURIComponent(window.location.href);
            window.location.href = `/api/auth.php?action=social_login&provider=${provider}&redirect=${redirectUrl}`;
        });
    });
}

// Loading states
function showLoading(button, originalText) {
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>جاري التحميل...';
}

function hideLoading(button, originalText) {
    button.disabled = false;
    button.innerHTML = originalText;
}

// تنبيهات مخصصة للمصادقة
function showAlert(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `auth-toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 
                          type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${escapeHtml(message)}
    `;
    
    document.body.appendChild(toast);
    
    // Animation
    requestAnimationFrame(() => toast.classList.add('show'));
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// نسخ رمز QR أو OTP
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('تم النسخ بنجاح', 'success');
    }).catch(() => {
        // Fallback
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showAlert('تم النسخ', 'success');
    });
}

// منع اللصق في كلمة المرور (أمان)
document.addEventListener('paste', function(e) {
    const activeElement = document.activeElement;
    if (activeElement && activeElement.type === 'password') {
        e.preventDefault();
        showAlert('اللصق غير مسموح في كلمة المرور للأمان', 'warning');
    }
});

// تنظيف النموذج عند إعادة التحميل
window.addEventListener('pageshow', function(e) {
    if (e.persisted) {
        document.querySelectorAll('.auth-form').forEach(form => form.reset());
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && document.activeElement.tagName !== 'TEXTAREA') {
        const submitBtn = document.querySelector('.auth-form button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.click();
        }
    }
});

// أمان إضافي - منع F12 Developer Tools
document.addEventListener('keydown', function(e) {
    if (e.key === 'F12') {
        e.preventDefault();
        showAlert('الأدوات المتطورة غير مسموحة', 'warning');
    }
    
    // Ctrl+Shift+I, F12, Ctrl+U
    if ((e.ctrlKey && e.shiftKey && e.key === 'I') || 
        (e.ctrlKey && e.shiftKey && e.key === 'C') || 
        (e.ctrlKey && e.key === 'u')) {
        e.preventDefault();
        showAlert('الأدوات المتطورة محظورة', 'warning');
    }
}, false);

// Export utilities
window.AuthUtils = {
    validateField,
    validateEmail,
    validatePhone,
    performAuthAction,
    checkAuthStatus,
    showAlert,
    copyToClipboard
};

// CSS Animation للاهتزاز
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .auth-toast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%) translateY(-100%);
        padding: 15px 25px;
        border-radius: 10px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .auth-toast.show {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
    }
    
    .auth-toast.success { background: linear-gradient(135deg, #28a745, #20c997); }
    .auth-toast.error { background: linear-gradient(135deg, #dc3545, #fd7e14); }
    .auth-toast.warning { background: linear-gradient(135deg, #ffc107, #fd7e14); }
    .auth-toast.info { background: linear-gradient(135deg, #17a2b8, #6f42c1); }
`;
document.head.appendChild(style);