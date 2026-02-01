<?php
if (!defined('APP_ACCESS')) {
    die('Direct access not permitted');
}
?>
<!-- القائمة الجانبية -->
<aside id="sidebar" class="fixed right-0 top-0 h-screen w-72 bg-white shadow-2xl z-50 transform transition-transform duration-300 md:translate-x-0 translate-x-full">
    
    <!-- رأس القائمة -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-lg">الأرشفة</h2>
                    <p class="text-xs text-indigo-200">جامعة بغداد</p>
                </div>
            </div>
            <button id="sidebarClose" class="md:hidden text-white hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <!-- معلومات المستخدم -->
        <div class="flex items-center gap-3 p-3 bg-white/10 rounded-lg">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-indigo-600 font-bold">
                <?php echo mb_substr($_SESSION['full_name'], 0, 1); ?>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-sm"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                <p class="text-xs text-indigo-200">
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
        </div>
    </div>
    
    <!-- قائمة التنقل -->
    <nav class="p-4 overflow-y-auto h-[calc(100vh-240px)]">
        <ul class="space-y-1">
            
            <!-- لوحة التحكم -->
            <li>
                <a href="dashboard.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="font-medium">لوحة التحكم</span>
                </a>
            </li>
            
            <!-- الوثائق -->
            <li>
                <a href="documents.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="font-medium">الوثائق</span>
                    <span class="mr-auto bg-indigo-100 text-indigo-600 text-xs font-semibold px-2 py-1 rounded-full">
                        <?php
                        $db = Database::getInstance()->getConnection();
                        $stmt = $db->query("SELECT COUNT(*) as total FROM documents WHERE status = 'نشط'");
                        echo $stmt->fetch()['total'];
                        ?>
                    </span>
                </a>
            </li>
            
            <!-- رفع وثيقة -->
            <?php if ($user->hasPermission('add', 'documents')): ?>
            <li>
                <a href="upload.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <span class="font-medium">رفع وثيقة</span>
                </a>
            </li>
            <?php endif; ?>
            
            <!-- البحث -->
            <li>
                <a href="search.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span class="font-medium">البحث المتقدم</span>
                </a>
            </li>
            
            <li class="pt-2">
                <hr class="border-gray-200">
            </li>
            
            <!-- الفئات -->
            <li>
                <a href="categories.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="font-medium">الفئات</span>
                </a>
            </li>
            
            <!-- المستخدمون -->
            <?php if ($user->hasPermission('view', 'users')): ?>
            <li>
                <a href="users.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="font-medium">المستخدمون</span>
                </a>
            </li>
            <?php endif; ?>
            
            <!-- سجل النشاطات -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <li>
                <a href="activity_log.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span class="font-medium">سجل النشاطات</span>
                </a>
            </li>
            <?php endif; ?>
            
            <!-- التقارير -->
            <?php if ($user->hasPermission('view', 'reports')): ?>
            <li>
                <a href="reports.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="font-medium">التقارير</span>
                </a>
            </li>
            <?php endif; ?>
            
            <li class="pt-2">
                <hr class="border-gray-200">
            </li>
            
            <!-- الإعدادات -->
            <li>
                <a href="settings.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="font-medium">الإعدادات</span>
                </a>
            </li>
            
            <!-- المساعدة -->
            <li>
                <a href="help.php" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">المساعدة</span>
                </a>
            </li>
            
        </ul>
    </nav>
    
    <!-- تذييل القائمة -->
    <div class="absolute bottom-0 left-0 right-0 p-4 bg-gray-50 border-t border-gray-200">
        <a href="index.php?logout=1" class="flex items-center justify-center gap-2 w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg transition font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            تسجيل الخروج
        </a>
    </div>
    
</aside>

<!-- Overlay للموبايل -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<script>
// إغلاق القائمة في الموبايل
document.getElementById('sidebarClose')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.add('translate-x-full');
    document.getElementById('sidebarOverlay').classList.add('hidden');
});

document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.add('translate-x-full');
    this.classList.add('hidden');
});
</script>