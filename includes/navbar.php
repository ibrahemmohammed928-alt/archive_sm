<?php
if (!defined('APP_ACCESS')) {
    die('Direct access not permitted');
}
?>
<!-- شريط التنقل العلوي -->
<header class="bg-white shadow-md sticky top-0 z-40">
    <div class="px-6 py-4">
        <div class="flex items-center justify-between">
            
            <!-- الجانب الأيمن -->
            <div class="flex items-center gap-4">
                <!-- زر القائمة للموبايل -->
                <button id="sidebarToggle" class="md:hidden text-gray-600 hover:text-indigo-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                
                <!-- العنوان -->
                <div>
                    <h1 class="text-xl font-bold text-gray-800">
                        <?php 
                        $page_titles = [
                            'dashboard.php' => 'لوحة التحكم',
                            'documents.php' => 'الوثائق',
                            'upload.php' => 'رفع وثيقة',
                            'search.php' => 'البحث المتقدم',
                            'users.php' => 'إدارة المستخدمين',
                            'categories.php' => 'الفئات',
                            'activity_log.php' => 'سجل النشاطات',
                            'reports.php' => 'التقارير',
                            'settings.php' => 'الإعدادات'
                        ];
                        $current_page = basename($_SERVER['PHP_SELF']);
                        echo $page_titles[$current_page] ?? 'نظام الأرشفة';
                        ?>
                    </h1>
                    <p class="text-sm text-gray-500 hidden md:block">
                        <?php echo date('l, d F Y'); ?>
                    </p>
                </div>
            </div>
            
            <!-- الجانب الأيسر -->
            <div class="flex items-center gap-4">
                
                <!-- البحث السريع -->
                <div class="relative hidden lg:block">
                    <input type="text" 
                           id="quickSearch" 
                           placeholder="البحث السريع..." 
                           class="w-64 xl:w-96 px-4 py-2 pr-10 border-2 border-gray-200 rounded-full focus:border-indigo-500 focus:outline-none transition">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <!-- نتائج البحث السريع -->
                    <div id="quickSearchResults" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-lg shadow-xl max-h-96 overflow-y-auto z-50"></div>
                </div>
                
                <!-- الإشعارات -->
                <div class="relative dropdown">
                    <button class="dropdown-toggle relative p-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    <div class="dropdown-menu left-0 mt-2 w-80">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800">الإشعارات</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <?php
                            // جلب الإشعارات (مثال)
                            $notifications = [
                                ['title' => 'وثيقة جديدة', 'message' => 'تم رفع وثيقة جديدة بعنوان "الأمر الإداري 2024"', 'time' => '5 دقائق', 'type' => 'info'],
                                ['title' => 'تنبيه', 'message' => 'يرجى مراجعة الوثيقة رقم 12345', 'time' => '1 ساعة', 'type' => 'warning'],
                                ['title' => 'نجاح', 'message' => 'تم حفظ التغييرات بنجاح', 'time' => '2 ساعة', 'type' => 'success']
                            ];
                            
                            foreach ($notifications as $notif):
                                $colors = [
                                    'info' => 'bg-blue-100 text-blue-600',
                                    'warning' => 'bg-yellow-100 text-yellow-600',
                                    'success' => 'bg-green-100 text-green-600'
                                ];
                            ?>
                            <a href="#" class="block p-4 hover:bg-gray-50 border-b border-gray-100 transition">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 <?php echo $colors[$notif['type']]; ?> rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-sm text-gray-800"><?php echo $notif['title']; ?></h4>
                                        <p class="text-sm text-gray-600 mt-1"><?php echo $notif['message']; ?></p>
                                        <p class="text-xs text-gray-400 mt-1">منذ <?php echo $notif['time']; ?></p>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="p-3 text-center border-t border-gray-200">
                            <a href="notifications.php" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">عرض جميع الإشعارات</a>
                        </div>
                    </div>
                </div>
                
                <!-- الإعدادات السريعة -->
                <div class="relative dropdown">
                    <button class="dropdown-toggle p-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu left-0 mt-2 w-48">
                        <a href="settings.php" class="dropdown-item flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            </svg>
                            الإعدادات
                        </a>
                        <a href="help.php" class="dropdown-item flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            المساعدة
                        </a>
                    </div>
                </div>
                
                <!-- الملف الشخصي -->
                <div class="relative dropdown">
                    <button class="dropdown-toggle flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                            <p class="text-xs text-gray-500">
                                <?php 
                                $roles = [
                                    'admin' => 'مدير النظام',
                                    'manager' => 'مدير',
                                    'employee' => 'موظف',
                                    'viewer' => 'مشاهد'
                                ];
                                echo $roles[$_SESSION['role']] ?? $_SESSION['role'];
                                ?>
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                            <?php echo mb_substr($_SESSION['full_name'], 0, 1); ?>
                        </div>
                    </button>
                    <div class="dropdown-menu left-0 mt-2 w-56">
                        <div class="p-4 border-b border-gray-200">
                            <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        </div>
                        <a href="profile.php" class="dropdown-item flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            الملف الشخصي
                        </a>
                        <a href="my_documents.php" class="dropdown-item flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            وثائقي
                        </a>
                        <a href="my_activity.php" class="dropdown-item flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            نشاطاتي
                        </a>
                        <hr class="my-2">
                        <a href="index.php?logout=1" class="dropdown-item flex items-center gap-2 text-red-600 hover:bg-red-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            تسجيل الخروج
                        </a>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</header>

<script>
// البحث السريع
document.addEventListener('DOMContentLoaded', function() {
    const quickSearch = document.getElementById('quickSearch');
    const searchResults = document.getElementById('quickSearchResults');
    
    if (quickSearch && searchResults) {
        new LiveSearch('quickSearch', 'quickSearchResults', 'api/search.php');
    }
    
    // زر القائمة الجانبية
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.getElementById('sidebar').classList.remove('translate-x-full');
            document.getElementById('sidebarOverlay').classList.remove('hidden');
        });
    }
});
</script>