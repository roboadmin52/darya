<!DOCTYPE html>
<html lang="ar" dir="rtl" x-data="{ rtl: true }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dayra Space') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="/css/app.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F8FAFC]">
    <div class="flex h-screen overflow-hidden">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
            <?php include __DIR__ . '/partials/header.php'; ?>
            <main class="p-6">
                <?php include __DIR__ . '/partials/alerts.php'; ?>
                <?= $content ?>
            </main>
        </div>
    </div>
    <script src="/js/app.js"></script>
</body>
</html>