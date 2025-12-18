// public/assets/js/admin.js - جافا سكريبت لوحة تحكم الأدمن الكامل
'use strict';

document.addEventListener('DOMContentLoaded', function() {
    initAdminDashboard();
    initAdminTables();
    initColorPicker();
    initDesignControls();
    initBulkActions();
    initCharts();
    initQuickEdit();
    initAutoSave();
});

// تهيئة لوحة التحكم
function initAdminDashboard() {
    loadAdminStats();
    setupQuickActions();
    initAdminSearch();
    updateAdminNotifications();
    initDateRangePicker();
}

// تحميل إحصائيات الأدمن الحية
function loadAdminStats() {
    fetch('/api/admin.php?action=stats')
        .then(response => response.json())
        .then(data => {
            updateStatsCards(data);
            if (data.chart_data) {
                updateAdminChart(data.chart_data);
            }
        })
        .catch(error => console.error('خطأ في الإحصائيات:', error));
}

function updateStatsCards(stats) {
    const cards = {
        'total-users': stats.total_users || 0,
        'total-restaurants': stats.total_restaurants || 0,
        'pending-reviews': stats.pending_reviews || 0,
        'new-registrations': stats.new_registrations || 0,
        'top100-count': stats.top100_count || 0
    };
    
    Object.entries(cards).forEach(([key, value]) => {
        const card = document.querySelector(`[data-stat="${key}"]`);
        if (card) {
            const numberEl = card.querySelector('.stat-number');
            const changeEl = card.querySelector('.stat-change');
            
            numberEl.textContent = formatNumber(value);
            
            if (changeEl && stats[`${key}_change`]) {
                changeEl.textContent = `+${formatNumber(stats[`${key}_change`])} اليوم`;
                changeEl.className = `stat-change ${stats[`${key}_change`] > 0 ? 'positive' : 'negative'}`;
            }
        }
    });
}

// إدارة الجداول الإدارية
function initAdminTables() {
    document.querySelectorAll('.admin-table').forEach(table => {
        initTableSorting(table);
        initTableSearch(table);
        initTablePagination(table);
        initTableActions(table);
    });
}

function initTableSorting(table) {
    const headers = table.querySelectorAll('th[data-sort]');
    
    headers.forEach(header => {
        header.addEventListener('click', function() {
            const column = this.dataset.sort;
            const currentDir = this.dataset.direction || 'asc';
            const direction = currentDir === 'asc' ? 'desc' : 'asc';
            
            sortTable(table, column, direction);
            updateSortIndicators(this, direction);
        });
    });
}

function sortTable(table, column, direction) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aVal = a.cells[column].textContent.trim();
        const bVal = b.cells[column].textContent.trim();
        
        if (!isNaN(aVal) && !isNaN(bVal)) {
            return direction === 'asc' ? parseFloat(aVal) - parseFloat(bVal) : parseFloat(bVal) - parseFloat(aVal);
        }
        return direction === 'asc' ? 
            aVal.localeCompare(bVal, 'ar') : bVal.localeCompare(aVal, 'ar');
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

function updateSortIndicators(header, direction) {
    document.querySelectorAll('[data-sort] .sort-indicator').forEach(ind => ind.remove());
    
    header.dataset.direction = direction;
    const icon = document.createElement('i');
    icon.className = `fas fa-sort-${direction === 'asc' ? 'up' : 'down'} sort-indicator ml-1`;
    header.appendChild(icon);
}

// البحث داخل الجداول
function initTableSearch(table) {
    const searchInput = table.parentElement.querySelector('.table-search');
    
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            const query = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            let visibleCount = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            updatePaginationInfo(table, visibleCount);
        }, 300));
    }
}

// التصفح في الجداول
function initTablePagination(table) {
    const pagination = table.parentElement.querySelector('.table-pagination');
    
    if (pagination) {
        pagination.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const pageNum = this.dataset.page;
                loadTablePage(table.dataset.endpoint, pageNum);
            });
        });
    }
}

function loadTablePage(endpoint, page) {
    fetch(`${endpoint}?page=${page}&ajax=1`)
        .then(response => response.text())
        .then(html => {
            const tbody = document.querySelector(`[data-table="${endpoint.split('/').pop()}"] tbody`);
            if (tbody) {
                tbody.innerHTML = html;
                initTableActions(tbody.closest('.admin-table'));
            }
        });
}

// إجراءات الجدول
function initTableActions(table) {
    // حذف
    table.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const type = this.dataset.type;
            confirmDelete(id, type);
        });
    });
    
    // تعديل سريع
    table.querySelectorAll('.quick-edit').forEach(input => {
        input.addEventListener('blur', function() {
            quickEditSave(this);
        });
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.blur();
            }
        });
    });
}

// Color Picker
function initColorPicker() {
    const colorInputs = document.querySelectorAll('input[type="color"]');
    
    colorInputs.forEach(input => {
        input.addEventListener('input', function() {
            previewColorChange(this);
        });
        
        input.addEventListener('change', function() {
            saveColorSetting(this);
        });
    });
}

function previewColorChange(input) {
    const colorType = input.dataset.colorType;
    const previewElements = document.querySelectorAll(`[data-preview="${colorType}"]`);
    
    previewElements.forEach(el => {
        el.style.backgroundColor = input.value;
        el.style.borderColor = input.value;
    });
    
    // معاينة فورية للـ CSS variables
    document.documentElement.style.setProperty(`--${colorType}`, input.value);
}

function saveColorSetting(input) {
    const colorType = input.dataset.colorType;
    fetch('/api/admin.php?action=update_setting', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            key: `color_${colorType}`,
            value: input.value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAdminAlert('تم حفظ اللون بنجاح', 'success');
            // إعادة تحميل CSS بعد ثانية
            setTimeout(() => location.reload(), 1000);
        }
    });
}

// تحكم التصميم
function initDesignControls() {
    // Sliders
    document.querySelectorAll('input[type="range"]').forEach(slider => {
        slider.addEventListener('input', function() {
            const value = this.value;
            const target = document.querySelector(this.dataset.target);
            const counter = this.parentElement.querySelector('.slider-value');
            
            if (target) {
                target.style[this.dataset.property] = value + (this.dataset.unit || 'px');
            }
            if (counter) {
                counter.textContent = value + (this.dataset.unit || '');
            }
        });
    });
    
    // Toggle switches
    document.querySelectorAll('.toggle-switch').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const knob = this.querySelector('.toggle-knob');
            this.classList.toggle('active');
            knob.style.transform = this.classList.contains('active') ? 
                'translateX(22px)' : 'translateX(0)';
            
            updateSetting(this.dataset.setting, this.classList.contains('active'));
        });
    });
}

// إجراءات جماعية
function initBulkActions() {
    const bulkCheckboxes = document.querySelectorAll('.bulk-checkbox');
    const bulkActions = document.querySelectorAll('.bulk-action');
    
    bulkCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkSelection);
    });
    
    bulkActions.forEach(action => {
        action.addEventListener('click', function() {
            performBulkAction(this.dataset.action);
        });
    });
}

function updateBulkSelection() {
    const checked = document.querySelectorAll('.bulk-checkbox:checked').length;
    const total = document.querySelectorAll('.bulk-checkbox').length;
    const bulkControls = document.querySelector('.bulk-controls');
    
    if (bulkControls) {
        if (checked > 0) {
            bulkControls.classList.add('show');
            bulkControls.querySelector('.selection-count').textContent = checked;
        } else {
            bulkControls.classList.remove('show');
        }
    }
}

function performBulkAction(action) {
    const selectedIds = Array.from(document.querySelectorAll('.bulk-checkbox:checked'))
        .map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        showAdminAlert('لم يتم تحديد أي عناصر', 'warning');
        return;
    }
    
    if (!confirm(`هل أنت متأكد من "${action}" ${selectedIds.length} عنصر؟`)) {
        return;
    }
    
    fetch('/api/admin.php?action=bulk', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action, ids: selectedIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAdminAlert(`${data.message} (${selectedIds.length})`, 'success');
            reloadCurrentTable();
        } else {
            showAdminAlert(data.message, 'error');
        }
    });
}

// Quick Edit
function quickEditSave(input) {
    const row = input.closest('tr');
    const id = row.dataset.id;
    const column = input.dataset.column;
    
    fetch('/api/admin.php?action=quick_edit', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, column, value: input.value })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            input.classList.add('saved');
            setTimeout(() => input.classList.remove('saved'), 1500);
        }
    });
}

// Auto-save للفورمات
function initAutoSave() {
    document.querySelectorAll('.auto-save-form').forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            let timeout;
            input.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => autoSaveForm(form), 2000);
            });
        });
    });
}

function autoSaveForm(form) {
    const formData = new FormData(form);
    formData.append('action', 'auto_save');
    
    const statusEl = form.querySelector('.auto-save-status');
    if (statusEl) statusEl.textContent = 'جاري الحفظ...';
    
    fetch(form.action, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success && statusEl) {
                statusEl.textContent = 'تم الحفظ تلقائياً ✓';
                setTimeout(() => statusEl.textContent = '', 3000);
            }
        });
}

// الرسوم البيانية
function initCharts() {
    const ctx = document.getElementById('adminChart')?.getContext('2d');
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'],
            datasets: [{
                label: 'عدد الزوار',
                data: [1200, 1900, 3000, 5000, 2000, 3000, 4500],
                borderColor: '#ff6b35',
                backgroundColor: 'rgba(255, 107, 53, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } },
            plugins: { legend: { position: 'top' } }
        }
    });
}

function updateAdminChart(data) {
    const chart = Chart.getChart('adminChart');
    if (chart) {
        chart.data.labels = data.labels;
        chart.data.datasets[0].data = data.values;
        chart.update();
    }
}

// تنبيهات الأدمن
function showAdminAlert(message, type = 'info') {
    const alertsContainer = document.querySelector('.admin-alerts') || document.querySelector('.content');
    const alert = document.createElement('div');
    alert.className = `admin-alert alert-${type}`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${escapeHtml(message)}
        <button class="close-btn">&times;</button>
    `;
    
    alertsContainer.prepend(alert);
    
    setTimeout(() => {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 400);
    }, 5000);
    
    alert.querySelector('.close-btn').onclick = () => alert.remove();
}

// تحديثات دورية
function updateAdminNotifications() {
    setInterval(() => {
        loadAdminStats();
        updatePendingReviewsCount();
    }, 60000); // كل دقيقة
}

// حذف تأكيد
function confirmDelete(id, type) {
    if (confirm(`هل أنت متأكد من حذف هذا الـ${type}؟`)) {
        fetch(`/api/admin.php?action=delete_${type}&id=${id}`, {
            method: 'DELETE'
        })
        .then(() => {
            showAdminAlert('تم الحذف بنجاح', 'success');
            document.querySelector(`[data-id="${id}"]`).remove();
        })
        .catch(() => showAdminAlert('خطأ في الحذف', 'error'));
    }
}

function reloadCurrentTable() {
    const table = document.querySelector('.admin-table');
    if (table && table.dataset.endpoint) {
        loadTablePage(table.dataset.endpoint, 1);
    } else {
        location.reload();
    }
}

function updateSetting(key, value) {
    fetch('/api/admin.php?action=update_setting', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ key, value: value ? 1 : 0 })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAdminAlert('تم حفظ الإعداد', 'success');
        }
    });
}

function formatNumber(num) {
    return new Intl.NumberFormat('ar-SA').format(num);
}

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function updatePaginationInfo(table, visibleCount) {
    const infoEl = table.parentElement.querySelector('.table-info');
    if (infoEl) {
        infoEl.textContent = visibleCount > 0 ? 
            `يتم عرض ${visibleCount} من أصل ${table.querySelectorAll('tbody tr').length} سجل` : 
            'لا توجد نتائج';
    }
}

// تهيئة Date Range Picker (بسيط)
function initDateRangePicker() {
    document.querySelectorAll('.date-range').forEach(picker => {
        picker.addEventListener('change', function() {
            const form = this.closest('form');
            if (form) form.submit();
        });
    });
}

// Export functions
window.AdminApp = {
    loadAdminStats,
    showAdminAlert,
    confirmDelete,
    reloadCurrentTable
};