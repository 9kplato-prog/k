<?php
// resources/views/partials/alerts.php - نظام التنبيهات المتقدم (Flash Messages + Auto-dismiss)
?>

<?php
// دعم أنواع التنبيهات المختلفة
$alertTypes = [
    'success' => ['bg-green-500', 'border-green-600', 'fa-check-circle', 'نجحت العملية!'],
    'error' => ['bg-red-500', 'border-red-600', 'fa-exclamation-triangle', 'حدث خطأ!'],
    'warning' => ['bg-yellow-500', 'border-yellow-600', 'fa-exclamation-circle', 'تحذير!'],
    'info' => ['bg-blue-500', 'border-blue-600', 'fa-info-circle', 'معلومة'],
    'danger' => ['bg-red-600', 'border-red-700', 'fa-times-circle', 'خطأ خطير!']
];

// التحقق من وجود رسائل في الـSession
$hasAlerts = false;
?>

<!-- Flash Messages (Session-based) -->
<?php foreach (['success', 'error', 'warning', 'info', 'danger'] as $type): ?>
    <?php if (session()->has($type)): ?>
        <?php $hasAlerts = true; ?>
        <div class="alert-box fixed top-20 right-6 z-50 w-96 max-w-sm transform translate-x-full animate-slide-in bg-gradient-to-r <?= $alertTypes[$type][0] ?> text-white shadow-2xl rounded-2xl border-r-8 border-4 <?= $alertTypes[$type][1] ?> p-6 backdrop-blur-sm" 
             data-type="<?= $type ?>" data-autodismiss="5000">
            <!-- Icon -->
            <div class="flex items-center mb-3">
                <i class="fas <?= $alertTypes[$type][2] ?> text-2xl mr-4 flex-shrink-0 animate-pulse"></i>
                <h4 class="font-bold text-lg"><?= $alertTypes[$type][3] ?></h4>
            </div>
            
            <!-- Message -->
            <div class="alert-message prose prose-invert max-w-none leading-relaxed"><?= session()->get($type) ?></div>
            
            <!-- Progress Bar (Auto-dismiss) -->
            <div class="alert-progress w-full h-1 bg-white/30 rounded-full mt-4 overflow-hidden">
                <div class="alert-progress-fill h-full bg-white animate-progress"></div>
            </div>
            
            <!-- Close Button -->
            <button class="alert-close absolute top-4 left-4 p-2 hover:bg-white/20 rounded-xl transition-all group">
                <i class="fas fa-times text-xl group-hover:scale-110"></i>
            </button>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<!-- Inline Alerts (Page-specific) -->
<?php if (isset($alerts) && is_array($alerts)): ?>
    <?php foreach ($alerts as $alert): ?>
        <div class="alert-box mb-6 p-6 rounded-2xl shadow-lg border-r-8 border-4 <?= $alertTypes[$alert['type'] ?? 'info'][1] ?> bg-gradient-to-r <?= $alertTypes[$alert['type'] ?? 'info'][0] ?> text-white relative overflow-hidden">
            <!-- Icon -->
            <div class="flex items-start mb-4">
                <i class="fas <?= $alertTypes[$alert['type'] ?? 'info'][2] ?> text-2xl mr-4 flex-shrink-0 mt-0.5"></i>
                <div>
                    <h4 class="font-bold text-xl mb-1"><?= $alert['title'] ?? $alertTypes[$alert['type'] ?? 'info'][3] ?></h4>
                    <?php if (isset($alert['subtitle'])): ?>
                        <p class="text-sm opacity-90 mb-2"><?= $alert['subtitle'] ?></p>
                    <?php endif; ?>
                    <div class="prose prose-invert max-w-none leading-relaxed"><?= $alert['message'] ?></div>
                </div>
            </div>
            
            <!-- Actions -->
            <?php if (isset($alert['actions']) && !empty($alert['actions'])): ?>
                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-white/20">
                    <?php foreach ($alert['actions'] as $action): ?>
                        <a href="<?= $action['url'] ?>" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-medium rounded-xl transition-all flex items-center space-x-2 space-x-reverse text-sm <?= $action['class'] ?? '' ?>">
                            <i class="<?= $action['icon'] ?? 'fas fa-arrow-right' ?>"></i>
                            <span><?= $action['label'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Close Button -->
            <button class="alert-close absolute top-4 left-4 p-2 hover:bg-white/20 rounded-xl transition-all opacity-75 hover:opacity-100">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Empty State Alerts -->
<?php if (isset($emptyState) && $emptyState): ?>
<div class="alert-box-empty text-center py-16 px-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border-2 border-dashed border-gray-200">
    <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
        <i class="fas fa-inbox text-3xl text-gray-400"></i>
    </div>
    <h3 class="text-2xl font-bold text-gray-800 mb-3"><?= $emptyTitle ?? 'لا توجد بيانات' ?></h3>
    <p class="text-gray-600 mb-8 max-w-md mx-auto leading-relaxed"><?= $emptyMessage ?? 'لم يتم العثور على أي بيانات في هذه الصفحة' ?></p>
    <?php if (isset($emptyAction)): ?>
        <a href="<?= $emptyAction['url'] ?>" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-xl hover:shadow-xl transition-all group">
            <i class="<?= $emptyAction['icon'] ?? 'fas fa-plus' ?> mr-2 group-hover:translate-x-1"></i>
            <?= $emptyAction['label'] ?? 'إضافة جديد' ?>
        </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<style>
.alert-box {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
}

.alert-box-empty {
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes progress {
    0% { width: 0%; }
    100% { width: 100%; }
}
</style>

<script>
// Auto-dismiss functionality
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-box[data-autodismiss]');
    
    alerts.forEach(alert => {
        const dismissTime = parseInt(alert.dataset.autodismiss);
        const progressFill = alert.querySelector('.alert-progress-fill');
        const closeBtn = alert.querySelector('.alert-close');
        
        // Auto-dismiss timer
        const timer = setTimeout(() => {
            slideOut(alert);
        }, dismissTime);
        
        // Manual close
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clearTimeout(timer);
            slideOut(alert);
        });
        
        // Progress animation timing
        const progressDuration = dismissTime / 1000;
        progressFill.style.animationDuration = `${progressDuration}s`;
    });
});

function slideOut(alert) {
    alert.style.transform = 'translateX(100%)';
    alert.style.opacity = '0';
    setTimeout(() => {
        alert.remove();
    }, 300);
}

// Close inline alerts
document.querySelectorAll('.alert-box:not([data-autodismiss]) .alert-close').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        this.closest('.alert-box, .alert-box-empty').remove();
    });
});
</script>