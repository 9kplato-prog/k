<?php
// resources/lang/en.php - Complete English translations for Nuqtaha system

return [
    // ========== General / عام ==========
    'app_name' => 'Nuqtaha',
    'dashboard' => 'Dashboard',
    'admin_panel' => 'Admin Panel',
    'welcome' => 'Welcome',
    'logout' => 'Logout',
    'profile' => 'Profile',
    'settings' => 'Settings',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'create' => 'Create',
    'search' => 'Search',
    'all' => 'All',
    'show' => 'Show',
    'back' => 'Back',
    'yes' => 'Yes',
    'no' => 'No',
    'confirm_delete' => 'Are you sure you want to delete?',
    'success' => 'Saved successfully!',
    'error' => 'Something went wrong!',
    'loading' => 'Loading...',

    // ========== Restaurants / المطاعم ==========
    'restaurants' => 'Restaurants',
    'restaurant' => 'Restaurant',
    'new_restaurant' => 'New Restaurant',
    'restaurant_name' => 'Restaurant Name',
    'restaurant_address' => 'Restaurant Address',
    'phone_number' => 'Phone Number',
    'category' => 'Category',
    'city' => 'City',
    'image' => 'Image',
    'add_restaurant' => 'Add Restaurant',
    'total_restaurants' => 'Total Restaurants',
    'today_restaurants' => 'Restaurants Today',

    // ========== Cities / المدن ==========
    'cities' => 'Cities',
    'city_name' => 'City Name',
    'city_code' => 'City Code',
    'city_slug' => 'City Slug',
    'restaurants_count' => 'Restaurants Count',

    // ========== Users / المستخدمين ==========
    'users' => 'Users',
    'user' => 'User',
    'new_user' => 'New User',
    'user_name' => 'Name',
    'email' => 'Email',
    'password' => 'Password',
    'phone' => 'Phone',
    'role' => 'Role',
    'status' => 'Status',
    'points' => 'Points',
    'last_login' => 'Last Login',
    'admin' => 'Admin',
    'owner' => 'Restaurant Owner',
    'user_role' => 'User',
    'active' => 'Active',
    'inactive' => 'Inactive',
    'banned' => 'Banned',

    // ========== Reviews / التقييمات ==========
    'reviews' => 'Reviews',
    'review' => 'Review',
    'pending_reviews' => 'Pending Reviews',
    'rating' => 'Rating',
    'comment' => 'Comment',
    'review_images' => 'Review Images',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'pending' => 'Pending',
    'approve' => 'Approve',
    'reject' => 'Reject',

    // ========== Points / النقاط ==========
    'total_points' => 'Total Points',
    'points_system' => 'Points System',
    'bronze' => 'Bronze',
    'silver' => 'Silver',
    'gold' => 'Gold',
    'diamond' => 'Diamond',
    'points_earned' => 'Points Earned',
    'min_withdrawal' => 'Minimum Withdrawal',

    // ========== Top 100 / أفضل 100 ==========
    'top_100' => 'Top 100',
    'ranking' => 'Ranking',
    'position' => 'Position',

    // ========== Design / التصميم ==========
    'design' => 'Design',
    'customize_design' => 'Customize Design',
    'colors' => 'Colors',
    'primary_color' => 'Primary Color',
    'logo' => 'Logo',
    'site_title' => 'Site Title',

    // ========== Reports / التقارير ==========
    'reports' => 'Reports',
    'statistics' => 'Statistics',
    'export_pdf' => 'Export PDF',
    'export_excel' => 'Export Excel',
    'top_cities' => 'Top Cities',

    // ========== Settings / الإعدادات ==========
    'site_name' => 'Site Name',
    'site_description' => 'Site Description',
    'working_hours' => 'Working Hours',
    'email_settings' => 'Email Settings',
    'sms_settings' => 'SMS Settings',
    'maintenance_mode' => 'Maintenance Mode',

    // ========== Buttons / الأزرار ==========
    'add_new' => 'Add New',
    'view_all' => 'View All',
    'quick_actions' => 'Quick Actions',
    'recent_activity' => 'Recent Activity',

    // ========== Status / الحالات ==========
    'today' => 'Today',
    'this_week' => 'This Week',
    'this_month' => 'This Month',
    'excellent' => 'Excellent',
    'very_good' => 'Very Good',
    'good' => 'Good',
    'average' => 'Average',
    'poor' => 'Poor',

    // ========== Validation / التحقق ==========
    'required' => 'This field is required',
    'email' => 'Must be a valid email address',
    'min' => [
        'string' => ':attribute must be at least :min characters',
        'numeric' => ':attribute must be at least :min',
    ],
    'max' => [
        'string' => ':attribute may not be greater than :max characters',
        'numeric' => ':attribute may not be greater than :max',
    ],
    'confirmed' => 'Password confirmation does not match',
    'unique' => ':attribute has already been taken',

    // ========== Error Messages / رسائل الخطأ ==========
    'page_not_found' => 'Page Not Found',
    'unauthorized' => 'Unauthorized Access',
    'server_error' => 'Server Error',
    'no_data' => 'No Data Found',

    // ========== Stars / النجوم ==========
    'five_stars' => '⭐⭐⭐⭐⭐ Excellent',
    'four_stars' => '⭐⭐⭐⭐ Very Good',
    'three_stars' => '⭐⭐⭐ Good',
    'two_stars' => '⭐⭐ Average',
    'one_star' => '⭐ Poor',

    // ========== Activity / النشاط ==========
    'added_review' => 'Added a review',
    'withdrew_points' => 'Withdrew points',
    'restaurant_approved' => 'Restaurant approved',
    'uploaded_photos' => 'Uploaded photos',
    'level_up' => 'Leveled up',

    // ========== Dashboard Stats / إحصائيات لوحة التحكم ==========
    'active_users' => 'Active Users',
    'new_reviews_today' => 'New Reviews Today',

    // ========== Export / تصدير ==========
    'export_report' => 'Export Report',
    'download' => 'Download',
    'print' => 'Print',

    // ========== Notifications / الإشعارات ==========
    'welcome_email' => 'Welcome Emails',
    'review_approved' => 'Review Approvals',
    'points_earned' => 'Points Earned',
    'level_up_notification' => 'Level Up Notifications',
    'withdrawal_request' => 'Withdrawal Requests',
    'top_100_notification' => 'Top 100 Notifications',

    // ========== Days / أيام الأسبوع ==========
    'sunday' => 'Sunday',
    'monday' => 'Monday',
    'tuesday' => 'Tuesday',
    'wednesday' => 'Wednesday',
    'thursday' => 'Thursday',
    'friday' => 'Friday',
    'saturday' => 'Saturday',

    // ========== Custom Errors / أخطاء خاصة ==========
    'no_restaurants_found' => 'No restaurants found',
    'no_users_found' => 'No users found',
    'no_reviews_found' => 'No reviews found',
    'no_cities_found' => 'No cities found',

    // ========== Admin Actions / أزرار الإدارة ==========
    'toggle_status' => 'Toggle Status',
    'activate' => 'Activate',
    'deactivate' => 'Deactivate',
    'approve_review' => 'Approve Review',
    'reject_review' => 'Reject Review',
];