<header class="sticky top-0 z-30 flex items-center justify-between h-16 px-6 bg-white border-b border-gray-100">
    <h2 class="text-xl font-bold text-gray-800"><?= e($page_title ?? '') ?></h2>
    <div class="flex items-center space-x-4">
        <button class="text-gray-600 hover:text-cyan-500" @click="rtl = !rtl">EN / AR</button>
        <?php include __DIR__ . '/notification-bell.php'; ?>
        <div class="flex items-center space-x-3 ml-4">
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-900"><?= e(\App\Core\Auth::user()['name'] ?? 'Staff') ?></p>
                <p class="text-xs text-gray-500 uppercase"><?= e(\App\Core\Auth::user()['role'] ?? '') ?></p>
            </div>
            <a href="/logout" class="text-gray-400 hover:text-red-500">Logout</a>
        </div>
    </div>
</header>