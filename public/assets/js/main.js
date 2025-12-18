// public/assets/js/main.js - الجافا سكريبت الرئيسي لمنصة نقطها
'use strict';

document.addEventListener('DOMContentLoaded', function() {
    initApp();
    initNavigation();
    initSearch();
    initThemeToggle();
    initModals();
    initRatingStars();
    initScrollTop();
});

// تهيئة التطبيق الرئيسية
function initApp() {
    loadTheme();
    loadLanguage();
    updatePendingReviewsCount();
}

// إدارة التنقل والـ Sidebar
function initNavigation() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }
    
    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
        document.body.classList.toggle('sidebar-open');
    }
    
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
    }
    
    // إغلاق sidebar عند النقر على menu-item
    document.querySelectorAll('.menu-item').forEach(item => {
        item.addEventListener('click', closeSidebar);
    });
}

// بحث Ajax
function initSearch() {
    const searchInput = document.querySelector('#searchInput');
    const searchResults = document.querySelector('#searchResults');
    
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                performSearch(query);
            } else if (searchResults) {
                searchResults.innerHTML = '';
            }
        }, 400));
    }
}

function performSearch(query) {
    fetch(`/api/search.php?query=${encodeURIComponent(query)}&limit=6`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        displaySearchResults(data);
    })
    .catch(error => {
        console.error('خطأ في البحث:', error);
    });
}

function displaySearchResults(data) {
    const searchResults = document.querySelector('#searchResults');
    if (!searchResults) return;
    
    if (!data.restaurants || data.restaurants.length === 0) {
        searchResults.innerHTML = `
            <div class="search-result-item no-results">
                <i class="fas fa-search"></i>
                <span>لا توجد نتائج للبحث</span>
            </div>
        `;
        return;
    }
    
    searchResults.innerHTML = data.restaurants.map(restaurant => `
        <a href="/restaurant.php?id=${restaurant.id}" class="search-result-item">
            <div class="restaurant-avatar" style="background: linear-gradient(135deg, #ff6b35, #2a9d8f)">
                ${restaurant.name.charAt(0)}
            </div>
            <div class="search-restaurant-info">
                <h4>${escapeHtml(restaurant.name)}</h4>
                <p>${escapeHtml(restaurant.city)} • ${restaurant.average_rating?.toFixed(1) || 0}★</p>
                <small>${restaurant.total_reviews || 0} تقييم</small>
            </div>
        </a>
    `).join('');
}

// تبديل الثيم
function initThemeToggle() {
    const themeToggle = document.querySelector('.theme-toggle');
    const themeToggleSidebar = document.querySelector('.theme-toggle-sidebar');
    
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        
        // حفظ في السيشن للخادم
        fetch('/api/settings.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ dark_mode: isDark ? 1 : 0 })
        }).catch(console.error);
    }
    
    if (themeToggle) themeToggle.addEventListener('click', toggleTheme);
    if (themeToggleSidebar) themeToggleSidebar.addEventListener('click', toggleTheme);
}

// تحميل الثيم المحفوظ
function loadTheme() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }
}

// تبديل اللغة
function initLanguageSwitcher() {
    document.querySelectorAll('[data-lang]').forEach(btn => {
        btn.addEventListener('click', function() {
            const lang = this.dataset.lang;
            switchLanguage(lang);
        });
    });
}

function switchLanguage(lang) {
    fetch(`/api/auth.php?action=switch_language&lang=${lang}`, {
        method: 'POST',
        credentials: 'same-origin'
    })
    .then(() => location.reload())
    .catch(console.error);
}

function loadLanguage() {
    const savedLang = localStorage.getItem('lang') || 'ar';
    document.documentElement.lang = savedLang;
    document.documentElement.dir = savedLang === 'ar' ? 'rtl' : 'ltr';
}

// تحديث عداد التقييمات المعلقة
function updatePendingReviewsCount() {
    fetch('/api/admin.php?action=pending_reviews_count')
        .then(response => response.json())
        .then(data => {
            const badge = document.querySelector('.pending-reviews-badge');
            if (badge) {
                badge.textContent = data.count || 0;
                badge.style.display = data.count > 0 ? 'inline-block' : 'none';
            }
        })
        .catch(console.error);
}

// إدارة النوافذ المنبثقة
function initModals() {
    document.querySelectorAll('[data-modal-toggle]').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.dataset.modalToggle;
            const modal = document.querySelector(targetId);
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    document.querySelectorAll('.modal-close, .modal-overlay').forEach(closer => {
        closer.addEventListener('click', function() {
            document.querySelectorAll('.modal.show').forEach(modal => {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            });
        });
    });
}

// تقييم النجوم التفاعلي
function initRatingStars() {
    document.querySelectorAll('.rating-stars').forEach(container => {
        const inputs = container.querySelectorAll('input[name="rating"]');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const rating = this.value;
                const restaurantId = this.dataset.restaurantId;
                submitRating(restaurantId, rating);
            });
        });
    });
}

function submitRating(restaurantId, rating) {
    const comment = document.querySelector(`#comment-${restaurantId}`)?.value || '';
    
    fetch('/api/reviews.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({
            restaurant_id: restaurantId,
            rating: parseInt(rating),
            comment: comment
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            updateRestaurantRatingDisplay(restaurantId, rating);
            if (comment) document.querySelector(`#comment-${restaurantId}`).value = '';
        } else {
            showAlert(data.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        showAlert('خطأ في الاتصال', 'error');
        console.error('Rating error:', error);
    });
}

function updateRestaurantRatingDisplay(restaurantId, rating) {
    const ratingEl = document.querySelector(`[data-restaurant="${restaurantId}"] .restaurant-rating`);
    if (ratingEl) {
        ratingEl.innerHTML = `${rating}★ (${parseInt(ratingEl.textContent.match(/((d+))/)?.[1] || 0) + 1})`;
    }
}

// زر العودة للأعلى
function initScrollTop() {
    const scrollTopBtn = document.querySelector('.scroll-top');
    if (!scrollTopBtn) {
        createScrollTopButton();
    }
    
    window.addEventListener('scroll', function() {
        const scrollTopBtn = document.querySelector('.scroll-top');
        if (window.scrollY > 400) {
            scrollTopBtn.classList.add('show');
        } else {
            scrollTopBtn.classList.remove('show');
        }
    });
}

function createScrollTopButton() {
    const btn = document.createElement('div');
    btn.className = 'scroll-top';
    btn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    btn.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
    document.body.appendChild(btn);
}

// عرض تنبيهات
function showAlert(message, type = 'info') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} fade-in-up`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${escapeHtml(message)}
        <button class="close-btn" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    document.querySelector('.content')?.prepend(alert) || document.body.prepend(alert);
    
    setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 300);
    }, 5000);
}

// أدوات مساعدة
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function formatNumber(num) {
    return new Intl.NumberFormat('ar-SA').format(num);
}

function formatDate(dateString) {
    return new Intl.DateTimeFormat('ar-SA', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }).format(new Date(dateString));
}

// إشعارات الويب
function initNotifications() {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
}

function showNotification(title, body) {
    if (Notification.permission === 'granted') {
        new Notification(title, { 
            body: body,
            icon: '/public/assets/images/logos/nuqtaha-icon.png'
        });
    }
}

// Auto-hide flash messages
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 6000);
    });
});

// PWA Service Worker (اختياري)
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js')
        .catch(error => console.log('Service Worker registration failed:', error));
}

// Export global functions
window.NuqtahaApp = {
    toggleSidebar,
    performSearch,
    switchLanguage,
    showAlert,
    submitRating
};

// تهيئة اللغة والتبديل
initLanguageSwitcher();
initNotifications();